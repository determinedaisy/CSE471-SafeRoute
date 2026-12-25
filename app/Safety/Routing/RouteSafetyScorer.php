<?php

namespace App\Safety\Routing;

use App\Models\SafetyReport;
use Illuminate\Support\Collection;

// Scores a route against VERIFIED safety reports.
//   risk  = sum over nearby reports of: severity x closeness x time-of-day match
//   score = 100 when no risk, falling towards 0 as risk grows (higher = safer)
// All numbers come from config('safety.routing') so they can be tuned without touching code.
class RouteSafetyScorer
{
    private array $cfg;

    public function __construct()
    {
        $this->cfg = config('safety.routing');
    }

    /**
     * One query for every route: verified reports inside the combined bounding box.
     *
     * @param array<int, array<int, array{0: float, 1: float}>> $routes decoded routes
     */
    public function reportsFor(array $routes): Collection
    {
        $lats = [];
        $lngs = [];
        foreach ($routes as $points) {
            foreach ($points as $p) {
                $lats[] = $p[0];
                $lngs[] = $p[1];
            }
        }
        if (! $lats) {
            return collect();
        }

        $corridor = (float) $this->cfg['corridor_m'];
        $padLat = $corridor / 110540;
        $padLng = $corridor / (111320 * max(0.2, cos(deg2rad((min($lats) + max($lats)) / 2))));

        return SafetyReport::query()
            ->with('category:id,name')
            ->where('status', 'verified')
            ->whereBetween('latitude', [min($lats) - $padLat, max($lats) + $padLat])
            ->whereBetween('longitude', [min($lngs) - $padLng, max($lngs) + $padLng])
            ->get();
    }

    /**
     * @param array<int, array{0: float, 1: float}> $points decoded route
     * @param string $travelTime "HH:MM" Dhaka time the person will travel
     */
    public function score(array $points, Collection $reports, string $travelTime): array
    {
        $corridor = (float) $this->cfg['corridor_m'];
        $risk = 0.0;
        $hits = [];

        if (count($points) >= 2) {
            foreach ($reports as $r) {
                $distance = $this->distanceToPath((float) $r->latitude, (float) $r->longitude, $points);
                if ($distance > $corridor) {
                    continue;
                }

                $closeness = 1 - 0.5 * ($distance / $corridor);          // 1.0 on the route, 0.5 at the edge
                $weight = (int) $r->severity * $closeness * $this->timeWeight((string) $r->incident_time, $travelTime);
                $risk += $weight;

                $name = $r->category->name ?? '';
                $hits[] = [
                    'id'       => $r->id,
                    'lat'      => (float) $r->latitude,
                    'lng'      => (float) $r->longitude,
                    'severity' => (int) $r->severity,
                    'category' => $name === 'Other' ? ($r->custom_category ? 'Others: ' . $r->custom_category : 'Others') : $name,
                    'time'     => $r->incident_time,
                    'distance' => (int) round($distance),
                    'weight'   => round($weight, 2),
                ];
            }
        }

        usort($hits, fn ($a, $b) => $b['weight'] <=> $a['weight']);

        $scale = max(1.0, (float) $this->cfg['risk_scale']);
        $score = (int) round(100 / (1 + $risk / $scale));

        return [
            'risk'         => round($risk, 1),
            'score'        => $score,
            'level'        => $score >= 75 ? 'safer' : ($score >= 50 ? 'moderate' : 'risky'),
            'report_count' => count($hits),
            'reports'      => array_slice($hits, 0, 40),
        ];
    }

    // Reports from a similar time of day count for more than ones from the opposite part of the day.
    private function timeWeight(string $reportTime, string $travelTime): float
    {
        $diff = abs($this->minutes($reportTime) - $this->minutes($travelTime));
        $diff = min($diff, 1440 - $diff);                                  // clock wraps at midnight

        foreach ($this->cfg['time_weights'] as $withinMinutes => $weight) {
            if ($diff <= $withinMinutes) {
                return (float) $weight;
            }
        }

        return (float) $this->cfg['time_weight_far'];
    }

    private function minutes(string $hhmm): int
    {
        $parts = explode(':', $hhmm);

        return ((int) ($parts[0] ?? 0)) * 60 + (int) ($parts[1] ?? 0);
    }

    // Shortest distance in metres from a point to a polyline (flat-earth maths is plenty at city scale).
    private function distanceToPath(float $lat, float $lng, array $pts): float
    {
        $kx = 111320 * cos(deg2rad($lat));
        $ky = 110540;
        $best = INF;
        $ax = ($pts[0][1] - $lng) * $kx;
        $ay = ($pts[0][0] - $lat) * $ky;

        for ($i = 1, $n = count($pts); $i < $n; $i++) {
            $bx = ($pts[$i][1] - $lng) * $kx;
            $by = ($pts[$i][0] - $lat) * $ky;
            $dx = $bx - $ax;
            $dy = $by - $ay;
            $len2 = $dx * $dx + $dy * $dy;
            $t = $len2 > 0 ? max(0.0, min(1.0, -($ax * $dx + $ay * $dy) / $len2)) : 0.0;
            $px = $ax + $t * $dx;
            $py = $ay + $t * $dy;
            $d = sqrt($px * $px + $py * $py);
            if ($d < $best) {
                $best = $d;
            }
            $ax = $bx;
            $ay = $by;
        }

        return $best;
    }
}
