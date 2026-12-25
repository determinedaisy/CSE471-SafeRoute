<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\SafetyReport;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HeatmapController extends Controller
{
    // Grid size in degrees (~550 m). Reports in the same cell form one hotspot.
    private const CELL = 0.005;
    private const TZ = 'Asia/Dhaka';

    // Verified reports only, with optional category, date range and time-of-day filters.
    private function reports(Request $request, ?callable $scope = null)
    {
        $request->validate([
            'category_id' => 'nullable|exists:safety_categories,id',
            'time_from'   => 'nullable|required_with:time_to|date_format:H:i',
            'time_to'     => 'nullable|required_with:time_from|date_format:H:i',
            'date_from'   => 'nullable|date_format:Y-m-d',
            'date_to'     => 'nullable|date_format:Y-m-d',
        ]);

        $q = SafetyReport::with('category:id,name')->where('status', 'verified');

        if ($request->filled('category_id')) {
            $q->where('category_id', $request->category_id);
        }

        if ($scope) {
            $scope($q);
        }

        $rows = $q->get();

        if ($request->filled('date_from') || $request->filled('date_to')) {
            $from = $request->filled('date_from') ? $request->date_from : $request->date_to;
            $to   = $request->filled('date_to') ? $request->date_to : $request->date_from;
            if ($to < $from) {
                [$from, $to] = [$to, $from];
            }
            $rows = $rows->filter(fn ($r) => $r->incident_date >= $from && $r->incident_date <= $to)->values();
        }

        if ($request->filled('time_from')) {
            $from = $request->time_from;
            $to   = $request->time_to;
            $rows = $rows->filter(function ($r) use ($from, $to) {
                $t = $r->incident_time;
                return $from <= $to ? ($t >= $from && $t <= $to)
                                    : ($t >= $from || $t <= $to); // range crosses midnight
            })->values();
        }

        return $rows->sortByDesc(fn ($r) => $r->incident_at?->timestamp)->values();
    }

    // GET /heatmap?category_id=&time_from=21:00&time_to=05:00&date_from=&date_to=
    public function index(Request $request)
    {
        $cells = $this->reports($request)
            ->groupBy(fn ($r) => floor($r->latitude / self::CELL) . '_' . floor($r->longitude / self::CELL))
            ->map(fn ($g) => [
                'latitude'         => round($g->avg('latitude'), 6),
                'longitude'        => round($g->avg('longitude'), 6),
                'report_count'     => $g->count(),
                'severity_score'   => $g->sum('severity'),
                'average_severity' => round($g->avg('severity'), 2),
                'categories'       => $g->pluck('category.name')->unique()->values(),
            ])
            ->values();

        $max = max(1, (int) $cells->max('severity_score'));
        $cells = $cells->map(fn ($c) => $c + ['intensity' => round($c['severity_score'] / $max, 2)]);

        return response()->json([
            'total_cells'   => $cells->count(),
            'total_reports' => $cells->sum('report_count'),
            'cells'         => $cells,
        ]);
    }

    // GET /heatmap/area?lat=23.81&lng=90.41&radius=500  (tap a hotspot)
    public function area(Request $request)
    {
        $request->validate([
            'lat'    => 'required|numeric|between:-90,90',
            'lng'    => 'required|numeric|between:-180,180',
            'radius' => 'sometimes|integer|between:50,5000',
        ]);

        $lat    = (float) $request->lat;
        $lng    = (float) $request->lng;
        $radius = (int) $request->input('radius', 500);

        $dLat = $radius / 111000;
        $dLng = $radius / (111000 * max(0.01, cos(deg2rad($lat))));

        $reports = $this->reports($request, fn ($q) => $q
                ->whereBetween('latitude', [$lat - $dLat, $lat + $dLat])
                ->whereBetween('longitude', [$lng - $dLng, $lng + $dLng]))
            ->map(function ($r) use ($lat, $lng) {
                $r->distance_m = (int) round($this->distance($lat, $lng, (float) $r->latitude, (float) $r->longitude));
                return $r->makeHidden(['user_id', 'original_description', 'ai_edited']);
            })
            ->filter(fn ($r) => $r->distance_m <= $radius)
            ->take(20)
            ->values();

        return response()->json([
            'center'       => ['lat' => $lat, 'lng' => $lng],
            'radius_m'     => $radius,
            'report_count' => $reports->count(),
            'reports'      => $reports,
        ]);
    }

    // GET /heatmap/overview?by=month|category|daypart  (incidents overview chart)
    public function overview(Request $request)
    {
        $by = $request->input('by', 'month');
        abort_unless(in_array($by, ['month', 'category', 'daypart'], true), 422, 'by must be month, category or daypart.');

        $rows = $this->reports($request);

        if ($by === 'month') {
            $year   = (int) $request->input('year', Carbon::now(self::TZ)->year);
            $counts = array_fill(1, 12, 0);
            foreach ($rows as $r) {
                $d = $r->incident_at;
                if ($d->year === $year) {
                    $counts[$d->month]++;
                }
            }
            return response()->json([
                'by'     => 'month',
                'year'   => $year,
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                'counts' => array_values($counts),
            ]);
        }

        if ($by === 'category') {
            $g = $rows->groupBy(fn ($r) => $r->category->name ?? 'Other')->map(fn ($x) => $x->count())->sortDesc();
            return response()->json(['by' => 'category', 'labels' => $g->keys()->values(), 'counts' => $g->values()]);
        }

        $parts = ['Morning' => 0, 'Afternoon' => 0, 'Evening' => 0, 'Night' => 0];
        foreach ($rows as $r) {
            $h = (int) substr($r->incident_time, 0, 2);
            $key = $h >= 5 && $h < 12 ? 'Morning' : ($h >= 12 && $h < 17 ? 'Afternoon' : ($h >= 17 && $h < 21 ? 'Evening' : 'Night'));
            $parts[$key]++;
        }

        return response()->json(['by' => 'daypart', 'labels' => array_keys($parts), 'counts' => array_values($parts)]);
    }

    // Haversine distance in metres
    private function distance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $a = sin(deg2rad($lat2 - $lat1) / 2) ** 2
           + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin(deg2rad($lng2 - $lng1) / 2) ** 2;

        return 6371000 * 2 * asin(sqrt($a));
    }
}
