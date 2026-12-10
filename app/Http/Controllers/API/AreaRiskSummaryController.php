<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\SafetyReport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

class AreaRiskSummaryController extends Controller
{
    private const DISCLAIMER = 'Based on community reports, not official crime data.';

    /**
     * Generate an AI area risk summary from verified community reports.
     */
    public function summarize(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'area' => ['required_without_all:latitude,longitude', 'nullable', 'string', 'max:255'],
            'latitude' => ['required_with:longitude', 'nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['required_with:latitude', 'nullable', 'numeric', 'between:-180,180'],
            'radius_km' => ['nullable', 'numeric', 'min:0.1', 'max:20'],
        ]);

        $reports = $this->fetchAreaReports($validated);
        $breakdown = $this->buildBreakdown($reports);

        if ($reports->isEmpty()) {
            return response()->json([
                'area' => $validated['area'] ?? 'Selected Coordinates',
                'total_reports' => 0,
                'breakdown' => $breakdown,
                'summary' => 'No verified community reports were found for this area yet. Stay alert and follow standard late-night travel precautions.',
                'source' => 'no_reports',
                'disclaimer' => self::DISCLAIMER,
            ]);
        }

        $areaLabel = ! empty($validated['area'])
            ? $validated['area']
            : "{$validated['latitude']}, {$validated['longitude']}";

        [$summary, $source] = $this->generateGeminiSummary($areaLabel, $breakdown);

        return response()->json([
            'area' => $areaLabel,
            'total_reports' => $reports->count(),
            'breakdown' => $breakdown,
            'summary' => $summary,
            'source' => $source,
            'disclaimer' => self::DISCLAIMER,
        ]);
    }

    /**
     * Get raw aggregated report statistics for an area or coordinate radius.
     */
    public function stats(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'area' => ['required_without_all:latitude,longitude', 'nullable', 'string', 'max:255'],
            'latitude' => ['required_with:longitude', 'nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['required_with:latitude', 'nullable', 'numeric', 'between:-180,180'],
            'radius_km' => ['nullable', 'numeric', 'min:0.1', 'max:20'],
        ]);

        $reports = $this->fetchAreaReports($validated);
        $areaLabel = ! empty($validated['area'])
            ? $validated['area']
            : "{$validated['latitude']}, {$validated['longitude']}";

        return response()->json([
            'area' => $areaLabel,
            'total_reports' => $reports->count(),
            'breakdown' => $this->buildBreakdown($reports),
            'disclaimer' => self::DISCLAIMER,
        ]);
    }

    /**
     * Fetch verified reports matching an area name or coordinate bounding box.
     */
    private function fetchAreaReports(array $filters): Collection
    {
        $query = SafetyReport::query()
            ->with('category:id,name')
            ->where('status', 'verified');

        if (! empty($filters['area'])) {
            $area = $filters['area'];
            $query->where('address', 'like', "%{$area}%");
        } elseif (isset($filters['latitude'], $filters['longitude'])) {
            $radiusKm = (float) ($filters['radius_km'] ?? 2.0);
            $latDelta = $radiusKm / 111.0;
            $lngDelta = $radiusKm / (111.0 * max(cos(deg2rad((float) $filters['latitude'])), 0.01));

            $query->whereBetween('latitude', [$filters['latitude'] - $latDelta, $filters['latitude'] + $latDelta])
                ->whereBetween('longitude', [$filters['longitude'] - $lngDelta, $filters['longitude'] + $lngDelta]);
        }

        return $query->get();
    }

    /**
     * Group reports by category and time-of-day bucket.
     */
    private function buildBreakdown(Collection $reports): array
    {
        $byCategory = $reports
            ->groupBy(fn (SafetyReport $r) => $r->category?->name ?? 'Other')
            ->map->count()
            ->toArray();

        $byTimeOfDay = [
            'morning (06:00-11:59)' => 0,
            'afternoon (12:00-17:59)' => 0,
            'evening (18:00-20:59)' => 0,
            'late_night (21:00-05:59)' => 0,
        ];

        foreach ($reports as $report) {
            $moment = $report->incident_at ?? $report->created_at;
            $hour = (int) $moment?->format('H');
            if ($hour >= 6 && $hour < 12) {
                $byTimeOfDay['morning (06:00-11:59)']++;
            } elseif ($hour >= 12 && $hour < 18) {
                $byTimeOfDay['afternoon (12:00-17:59)']++;
            } elseif ($hour >= 18 && $hour < 21) {
                $byTimeOfDay['evening (18:00-20:59)']++;
            } else {
                $byTimeOfDay['late_night (21:00-05:59)']++;
            }
        }

        return [
            'by_category' => $byCategory,
            'by_time_of_day' => $byTimeOfDay,
        ];
    }

    /**
     * Call Gemini API if configured, otherwise build a deterministic fallback summary.
     *
     * @return array{0: string, 1: string}
     */
    private function generateGeminiSummary(string $areaLabel, array $breakdown): array
    {
        $apiKey = config('safety.gemini_key') ?: env('GEMINI_API_KEY');
        $model = config('safety.gemini_model') ?: 'gemini-2.0-flash';

        if (! empty($apiKey)) {
            $prompt = sprintf(
                'You are a commute safety assistant. Summarize these verified community reports for %s in 3-4 plain-language sentences with practical safety tips. Data: %s. Note: clearly state this is based on community reports, not official crime data.',
                $areaLabel,
                json_encode($breakdown)
            );

            try {
                $response = Http::timeout(10)
                    ->acceptJson()
                    ->withHeaders(['x-goog-api-key' => $apiKey])
                    ->post(
                        "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                        ['contents' => [['parts' => [['text' => $prompt]]]]]
                    );

                if ($response->successful()) {
                    $text = data_get($response->json(), 'candidates.0.content.parts.0.text');
                    if (is_string($text) && trim($text) !== '') {
                        return [trim($text), 'gemini_ai'];
                    }
                }
            } catch (\Throwable) {
                // Fall through to deterministic summary when Gemini is unreachable.
            }
        }

        arsort($breakdown['by_category']);
        $topCategory = array_key_first($breakdown['by_category']) ?? 'General';
        $total = array_sum($breakdown['by_category']);

        $fallback = "Community reports for {$areaLabel} ({$total} verified) most frequently mention {$topCategory}. "
            . 'Exercise extra caution during evening and late-night hours, prefer well-lit main roads, and share your live trip with a trusted contact.';

        return [$fallback, 'community_stats_fallback'];
    }
}
