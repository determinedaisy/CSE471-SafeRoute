<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SafetyReport;
use App\Models\SosAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class AiBackupController extends Controller
{
    private function stateKey(Request $request): string
    {
        return 'ai_backup_admin_' . $request->user()->id;
    }

    private function state(Request $request): array
    {
        return Cache::store('file')->get($this->stateKey($request), [
            'enabled' => false,
            'last_seen' => null,
            'delay_minutes' => 1,
            'selected_control' => null,
        ]);
    }

    private function save(Request $request, array $state): void
    {
        Cache::store('file')->put(
            $this->stateKey($request),
            $state,
            now()->addDays(7)
        );
    }

    public function status(Request $request)
    {
        $state = $this->state($request);
        $lastSeen = $state['last_seen'];
        $elapsed = $lastSeen ? now()->timestamp - $lastSeen : null;
        $delay = max(1, min(30, (int) $state['delay_minutes'])) * 60;

        return response()->json([
            'enabled' => $state['enabled'],
            'last_seen' => $lastSeen,
            'delay_minutes' => (int) $state['delay_minutes'],
            'selected_control' => $state['selected_control'] ?? null,
            'elapsed_seconds' => $elapsed,
            'assistance_due' => $state['enabled']
                && $elapsed !== null
                && $elapsed >= $delay,
        ]);
    }

    public function enable(Request $request)
    {
        $state = $this->state($request);
        $state['enabled'] = true;
        $state['selected_control'] = 'enableAgent';
        $state['last_seen'] = now()->timestamp;
        $this->save($request, $state);

        return response()->json(['message' => 'AI Backup Agent enabled.']);
    }

    public function disable(Request $request)
    {
        $state = $this->state($request);
        $state['enabled'] = false;
        $state['selected_control'] = 'disableAgent';
        $this->save($request, $state);

        return response()->json(['message' => 'AI Backup Agent disabled.']);
    }

    public function touch(Request $request)
    {
        $state = $this->state($request);
        $state['last_seen'] = now()->timestamp;
        $state['selected_control'] = 'imHere';
        $this->save($request, $state);

        return response()->json(['message' => 'Attendance updated.']);
    }

    public function configure(Request $request)
    {
        $validated = $request->validate([
            'delay_minutes' => ['required', 'integer', 'min:1', 'max:30'],
        ]);

        $state = $this->state($request);
        $state['delay_minutes'] = (int) $validated['delay_minutes'];
        $this->save($request, $state);

        return response()->json(['message' => 'Inactivity delay updated.']);
    }

    public function analyze(Request $request)
    {
        set_time_limit(90);
        $state = $this->state($request);
        $lastSeen = $state['last_seen'];

        $delay = max(1, min(30, (int) $state['delay_minutes'])) * 60;
        $elapsed = $lastSeen ? now()->timestamp - $lastSeen : 0;

        if (!$state['enabled'] || !$lastSeen || $elapsed < $delay) {
            return response()->json([
                'message' => 'AI analysis is not due yet.',
                'ready' => false,
            ], 409);
        }

        $cache = Cache::store('file');
        $baseKey = 'ai_backup_analysis_' . $request->user()->id . '_' . $lastSeen;
        $resultKey = $baseKey . '_result';
        $lockKey = $baseKey . '_lock';

        if ($cached = $cache->get($resultKey)) {
            return response()->json([
                'ready' => true,
                'cached' => true,
                'analysis' => $cached,
            ]);
        }

        if (!$cache->add($lockKey, true, now()->addMinutes(3))) {
            return response()->json([
                'ready' => false,
                'processing' => true,
                'message' => 'Analysis is already running.',
            ], 202);
        }

        try {
            $since = now()->subDays(7);

            $reports = SafetyReport::query()
                ->where('created_at', '>=', $since)
                ->with('category:id,name')
                ->get(['id', 'category_id', 'severity', 'status', 'created_at']);

            $reportMetrics = [
                'total' => $reports->count(),
                'by_category' => $reports->groupBy(
                    fn ($report) => $report->category?->name ?? 'Uncategorised'
                )->map->count()->all(),
                'by_status' => $reports->groupBy(
                    fn ($report) => $report->status ?? 'Unknown'
                )->map->count()->all(),
                'severity_distribution' => $reports->groupBy(
                    fn ($report) => (string) $report->severity
                )->map->count()->all(),
            ];

            $sosAlerts = SosAlert::query()
                ->where('triggered_at', '>=', $since)
                ->get(['id', 'status', 'alert_type']);

            $sosMetrics = [
                'total' => $sosAlerts->count(),
                'by_status' => $sosAlerts->groupBy(
                    fn ($alert) => $alert->status ?? 'Unknown'
                )->map->count()->all(),
                'by_type' => $sosAlerts->groupBy(
                    fn ($alert) => $alert->alert_type ?? 'Unknown'
                )->map->count()->all(),
            ];

            $metrics = [
                'period' => 'Last 7 days',
                'safety_reports' => $reportMetrics,
                'sos_alerts' => $sosMetrics,
            ];

            $key = config('safety.gemini_key');
            $model = config('safety.gemini_model');

            if (!$key || !$model) {
                throw new \RuntimeException('Gemini API configuration is missing.');
            }

            $prompt = "You are a read-only safety operations analysis assistant.
Analyze these aggregated platform statistics for the last 7 days.

Return:
1. A short executive summary.
2. Important patterns or unusual observations.
3. Potential operational concerns.
4. Three practical recommendations for an administrator.

Be factual. Do not invent causes or claim certainty unsupported by the data.
If the data is insufficient, say so.
Clearly distinguish verified reports from pending reports.
Never treat pending reports as confirmed incidents.
Recommendations must be advisory and require human review.
You may recommend reviewing pending reports, but never recommend changing
their status without reviewing the evidence.
Do not request or suggest modifying individual records.
You have no authority to approve, reject, verify, publish, resolve, delete,
or modify anything.

Statistics:
" . json_encode($metrics, JSON_PRETTY_PRINT);

            $response = Http::timeout(45)
                ->acceptJson()
                ->withHeaders(['x-goog-api-key' => $key])
                ->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                    [
                        'contents' => [
                            ['parts' => [['text' => $prompt]]],
                        ],
                    ]
                );

            if (!$response->successful()) {
                throw new \RuntimeException(
                    'Gemini API error (' . $response->status() . '): '
                    . substr($response->body(), 0, 500)
                );
            }

            $parts = $response->json('candidates.0.content.parts', []);
            $analysis = collect($parts)
                ->pluck('text')
                ->filter()
                ->implode("\n");

            if (!$analysis) {
                throw new \RuntimeException('Gemini returned an empty analysis.');
            }

            $result = [
                'generated_at' => now()->toDateTimeString(),
                'analysis' => $analysis,
                'metrics' => $metrics,
            ];

            $cache->put($resultKey, $result, now()->addDays(7));

            return response()->json([
                'ready' => true,
                'cached' => false,
                'analysis' => $result,
            ]);
        } catch (ConnectionException $e) {
            return response()->json([
                'message' => 'Could not connect to Gemini. Check the server connection.',
            ], 502);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 502);
        } finally {
            $cache->forget($lockKey);
        }
    }
}
