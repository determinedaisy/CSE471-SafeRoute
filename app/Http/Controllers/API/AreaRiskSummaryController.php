<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\SafetyReport;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AreaRiskSummaryController extends Controller
{
    private const DISCLAIMER = 'Based on community reports, not official crime data.';

    private const TIME_BUCKETS = [
        'morning (06:00-11:59)',
        'afternoon (12:00-17:59)',
        'evening (18:00-20:59)',
        'late_night (21:00-05:59)',
    ];

    /**
     * Generate an AI area risk summary from verified community reports.
     */
    public function summarize(Request $request): JsonResponse
    {
        $validated = $this->validateRequest($request);

        $areaLabel = $this->areaLabel($validated);
        $reports = $this->fetchAreaReports($validated);
        $breakdown = $this->buildBreakdown($reports);
        $assessment = $this->assess($reports, $breakdown);
        $pending = $this->pendingCount($validated);

        if ($reports->isEmpty()) {
            $this->logRequest($request, $areaLabel, 0);

            return response()->json([
                'area' => $areaLabel,
                'total_reports' => 0,
                'pending_reports' => $pending,
                'risk_level' => 'unknown',
                'breakdown' => $breakdown,
                'summary' => 'No verified community reports were found for this area yet. Stay alert and follow standard late-night travel precautions.',
                'source' => 'no_reports',
                'disclaimer' => self::DISCLAIMER,
            ]);
        }

        [$summary, $source] = $this->generateGeminiSummary($areaLabel, $breakdown, $assessment, $reports->count());

        $this->logRequest($request, $areaLabel, $reports->count());

        return response()->json([
            'area' => $areaLabel,
            'total_reports' => $reports->count(),
            'pending_reports' => $pending,
            'risk_level' => $assessment['risk_level'],
            'risk_score' => $assessment['risk_score'],
            'peak_time' => $assessment['peak_time'],
            'avoid_times' => $assessment['avoid_times'],
            'most_recent_incident' => $assessment['most_recent_incident'],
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
        $validated = $this->validateRequest($request);

        $reports = $this->fetchAreaReports($validated);
        $breakdown = $this->buildBreakdown($reports);
        $assessment = $this->assess($reports, $breakdown);

        return response()->json([
            'area' => $this->areaLabel($validated),
            'total_reports' => $reports->count(),
            'pending_reports' => $this->pendingCount($validated),
            'risk_level' => $assessment['risk_level'],
            'risk_score' => $assessment['risk_score'],
            'peak_time' => $assessment['peak_time'],
            'breakdown' => $breakdown,
            'disclaimer' => self::DISCLAIMER,
        ]);
    }

    private function validateRequest(Request $request): array
    {
        return $request->validate([
            'area' => ['required_without_all:latitude,longitude', 'nullable', 'string', 'max:255'],
            // Optional display name when the page geocoded a typed place name into coordinates.
            'area_label' => ['nullable', 'string', 'max:255'],
            'latitude' => ['required_with:longitude', 'nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['required_with:latitude', 'nullable', 'numeric', 'between:-180,180'],
            'radius_km' => ['nullable', 'numeric', 'min:0.1', 'max:20'],
        ]);
    }

    private function areaLabel(array $filters): string
    {
        if (! empty($filters['area_label'])) {
            return $filters['area_label'];
        }

        if (! empty($filters['area'])) {
            return $filters['area'];
        }

        return "{$filters['latitude']}, {$filters['longitude']}";
    }

    /**
     * Base query for reports in the requested area, for one status.
     */
    private function areaQuery(array $filters, string $status): Builder
    {
        $query = SafetyReport::query()
            ->with('category:id,name')
            ->where('status', $status);

        if (! empty($filters['area'])) {
            // A typed place name is matched against the report address and description.
            $area = $filters['area'];
            $query->where(function (Builder $q) use ($area) {
                $q->where('address', 'like', "%{$area}%")
                    ->orWhere('description', 'like', "%{$area}%");
            });
        } elseif (isset($filters['latitude'], $filters['longitude'])) {
            $radiusKm = (float) ($filters['radius_km'] ?? 2.0);
            $latDelta = $radiusKm / 111.0;
            $lngDelta = $radiusKm / (111.0 * max(cos(deg2rad((float) $filters['latitude'])), 0.01));

            $query->whereBetween('latitude', [$filters['latitude'] - $latDelta, $filters['latitude'] + $latDelta])
                ->whereBetween('longitude', [$filters['longitude'] - $lngDelta, $filters['longitude'] + $lngDelta]);
        }

        return $query;
    }

    /**
     * Only VERIFIED reports feed the summary (project requirement).
     */
    private function fetchAreaReports(array $filters): Collection
    {
        return $this->areaQuery($filters, 'verified')->get();
    }

    /**
     * Reports still waiting for community verification. They are not part of the summary;
     * the count is shown so users know more reports exist.
     */
    private function pendingCount(array $filters): int
    {
        return $this->areaQuery($filters, 'pending')->count();
    }

    /**
     * Group reports by category and time-of-day bucket.
     */
    private function buildBreakdown(Collection $reports): array
    {
        $byCategory = $reports
            ->groupBy(fn (SafetyReport $r) => $r->category?->name ?? 'Other')
            ->map->count()
            ->sortDesc()
            ->toArray();

        $byTimeOfDay = array_fill_keys(self::TIME_BUCKETS, 0);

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
     * Rule-based risk level, peak time and times to avoid. Computed here (not by the AI)
     * so the numbers are always consistent with the database.
     *
     * risk_score = sum of report severities (1 low .. 5 high)
     *   0         -> unknown, 1-6 -> low, 7-18 -> moderate, 19+ -> high
     */
    private function assess(Collection $reports, array $breakdown): array
    {
        $total = $reports->count();
        $score = (int) $reports->sum(fn (SafetyReport $r) => $r->severity);

        $level = match (true) {
            $total === 0 => 'unknown',
            $score <= 6 => 'low',
            $score <= 18 => 'moderate',
            default => 'high',
        };

        $times = $breakdown['by_time_of_day'];
        arsort($times);
        $peak = $total > 0 ? array_key_first($times) : null;

        // A time window is worth avoiding when it holds at least 30% of the incidents.
        $avoid = [];
        foreach ($times as $bucket => $count) {
            if ($total > 0 && $count > 0 && ($count / $total) >= 0.30) {
                $avoid[] = $bucket;
            }
        }

        $latest = $reports->map(fn (SafetyReport $r) => $r->incident_date)->filter()->max();

        return [
            'risk_level' => $level,
            'risk_score' => $score,
            'peak_time' => $peak,
            'avoid_times' => $avoid,
            'most_recent_incident' => $latest,
        ];
    }

    /**
     * Call Gemini if a key is configured, otherwise (or on any failure) build a deterministic summary.
     *
     * @return array{0: string, 1: string}
     */
    private function generateGeminiSummary(string $areaLabel, array $breakdown, array $assessment, int $total): array
    {
        $apiKey = config('safety.gemini_key') ?: env('GEMINI_API_KEY');
        $model = config('safety.gemini_model') ?: 'gemini-2.0-flash';

        if (! empty($apiKey)) {
            $prompt = sprintf(
                "You are a commute safety assistant for people travelling around Dhaka.\n"
                . "Using ONLY the data below, write 4 to 5 plain-language sentences that:\n"
                . "1. say how safe the area looks and name the risk level,\n"
                . "2. state how many verified incidents were reported and the main types,\n"
                . "3. name the time of day to avoid (if any),\n"
                . "4. give one or two practical tips.\n"
                . "Say once that this is based on community reports, not official crime data. Do not invent numbers or places.\n\n"
                . "Area: %s\nVerified reports: %d\nRisk level: %s (severity score %d)\nBy category: %s\nBy time of day: %s\nMost recent incident: %s",
                $areaLabel,
                $total,
                $assessment['risk_level'],
                $assessment['risk_score'],
                json_encode($breakdown['by_category']),
                json_encode($breakdown['by_time_of_day']),
                $assessment['most_recent_incident'] ?? 'unknown'
            );

            try {
                $response = Http::timeout(15)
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
                    Log::warning('Gemini returned no text for the risk summary.', ['model' => $model]);
                } else {
                    // Check storage/logs/laravel.log: a wrong model name or key shows up here.
                    Log::warning('Gemini request failed for the risk summary.', [
                        'model' => $model,
                        'status' => $response->status(),
                        'body' => Str::limit($response->body(), 300),
                    ]);
                }
            } catch (\Throwable $e) {
                Log::warning('Gemini was unreachable for the risk summary.', ['error' => $e->getMessage()]);
            }
        }

        return [$this->fallbackSummary($areaLabel, $breakdown, $assessment, $total), 'community_stats_fallback'];
    }

    /**
     * Plain-language summary built from the numbers only (no AI).
     */
    private function fallbackSummary(string $areaLabel, array $breakdown, array $assessment, int $total): string
    {
        $categories = $breakdown['by_category'];
        arsort($categories);
        $topCategory = array_key_first($categories) ?? 'general safety concerns';

        $parts = [];
        $parts[] = "{$areaLabel} has {$total} verified community report" . ($total === 1 ? '' : 's')
            . " and looks {$assessment['risk_level']} risk. Reports mostly mention {$topCategory}.";

        if (! empty($assessment['avoid_times'])) {
            $windows = implode(' and ', array_map(
                fn (string $bucket) => Str::before(str_replace('_', ' ', $bucket), ' ('),
                $assessment['avoid_times']
            ));
            $parts[] = "Most incidents happened in the {$windows}, so try to avoid the area then if you can.";
        }

        $parts[] = 'Prefer well-lit main roads, travel with others when possible, and share your live trip with a trusted contact.';
        $parts[] = self::DISCLAIMER;

        return implode(' ', $parts);
    }

    /**
     * Record the request so admins can monitor activity. Never allowed to break the response.
     */
    private function logRequest(Request $request, string $areaLabel, int $total): void
    {
        try {
            DB::table('activity_logs')->insert([
                'user_id' => $request->user()?->id,
                'action' => 'risk_summary',
                'description' => Str::limit("Risk summary for {$areaLabel} ({$total} verified reports)", 250),
                'ip_address' => $request->ip(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Log::debug('Could not write risk summary activity log.', ['error' => $e->getMessage()]);
        }
    }
}
