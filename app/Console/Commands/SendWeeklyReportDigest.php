<?php

namespace App\Console\Commands;

use App\Mail\WeeklyRouteDigestMail;
use App\Models\SafetyReport;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendWeeklyReportDigest extends Command
{
    protected $signature = 'saferoute:send-weekly-digest';

    protected $description = 'Send weekly safety report digest emails for users who opted in';

    public function handle(): int
    {
        $since = now()->subDays(7);
        $recentReports = SafetyReport::with('category')
            ->where('status', 'verified')
            ->where('created_at', '>=', $since)
            ->get();

        if ($recentReports->isEmpty()) {
            $this->info('No verified reports in the last 7 days.');
            return self::SUCCESS;
        }

        $sentCount = 0;

        User::where('weekly_digest_enabled', true)
            ->whereNotNull('email')
            ->with('savedRoutes')
            ->chunkById(100, function ($users) use ($recentReports, &$sentCount) {
                foreach ($users as $user) {
                    if ($user->savedRoutes->isEmpty()) {
                        continue;
                    }

                    $routeDigests = collect();

                    foreach ($user->savedRoutes as $route) {
                        $matching = $recentReports->filter(function (SafetyReport $report) use ($route) {
                            $nearStart = $this->haversineKm(
                                (float) $route->start_lat,
                                (float) $route->start_lng,
                                (float) $report->latitude,
                                (float) $report->longitude
                            ) <= 1.0;

                            $nearEnd = $this->haversineKm(
                                (float) $route->end_lat,
                                (float) $route->end_lng,
                                (float) $report->latitude,
                                (float) $report->longitude
                            ) <= 1.0;

                            return $nearStart || $nearEnd;
                        })->values();

                        if ($matching->isNotEmpty()) {
                            $routeDigests->push([
                                'route_name' => $route->name ?? "{$route->start_address} to {$route->end_address}",
                                'reports' => $matching,
                            ]);
                        }
                    }

                    if ($routeDigests->isEmpty()) {
                        continue;
                    }

                    try {
                        Mail::to($user->email)->send(new WeeklyRouteDigestMail($user, $routeDigests));
                        $sentCount++;
                    } catch (\Throwable $e) {
                        Log::warning("Weekly digest email failed for user {$user->id}: " . $e->getMessage());
                    }
                }
            });

        $this->info("Sent {$sentCount} weekly digest email(s).");
        return self::SUCCESS;
    }

    private function haversineKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadiusKm = 6371.0088;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return $earthRadiusKm * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
