<?php

namespace App\Http\Controllers\Safety;

use App\Http\Controllers\Controller;
use App\Safety\Routing\GoogleRouteFinder;
use App\Safety\Routing\PolylineCodec;
use App\Safety\Routing\RouteSafetyScorer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use RuntimeException;

// POST /safety/data/safer-routes
// Gets the alternative routes, scores each against verified reports, and names the fastest and the safest.
class SaferRouteController extends Controller
{
    public function compare(Request $request, GoogleRouteFinder $finder, RouteSafetyScorer $scorer)
    {
        $d = $request->validate([
            'start_latitude'        => 'required|numeric|between:-90,90',
            'start_longitude'       => 'required|numeric|between:-180,180',
            'destination_latitude'  => 'required|numeric|between:-90,90',
            'destination_longitude' => 'required|numeric|between:-180,180',
            'travel_mode'           => 'required|in:walking,bus,cng,car',
            'depart_time'           => 'nullable|date_format:H:i',
        ]);

        // "Leave now" unless a time of day was picked. A picked time earlier than now means tomorrow.
        $tz = 'Asia/Dhaka';
        $now = Carbon::now($tz);
        $depart = null;
        $travelTime = $now->format('H:i');

        if (! empty($d['depart_time'])) {
            $picked = Carbon::createFromFormat('H:i', $d['depart_time'], $tz)->setDate($now->year, $now->month, $now->day);
            if ($picked->diffInMinutes($now, true) > 2) {
                $depart = $picked->lt($now) ? $picked->addDay() : $picked;
                $travelTime = $d['depart_time'];
            }
        }

        try {
            $found = $finder->find(
                (float) $d['start_latitude'], (float) $d['start_longitude'],
                (float) $d['destination_latitude'], (float) $d['destination_longitude'],
                $d['travel_mode'], $depart
            );
        } catch (RuntimeException $e) {
            $status = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 502;

            return response()->json(['message' => $e->getMessage()], $status);
        }

        if (! $found['routes']) {
            return response()->json(['message' => 'No routes found between those places.'], 404);
        }

        $decoded = array_map(fn ($r) => PolylineCodec::decode($r['polyline']), $found['routes']);
        $reports = $scorer->reportsFor($decoded);

        $routes = [];
        foreach ($found['routes'] as $i => $r) {
            $routes[] = [
                'id'           => $i,
                'name'         => 'Route ' . chr(65 + $i),
                'duration_min' => (int) ceil($r['duration_s'] / 60),
                'static_min'   => (int) ceil($r['static_s'] / 60),
                'distance_km'  => round($r['distance_m'] / 1000, 2),
                'polyline'     => $r['polyline'],
                'safety'       => $scorer->score($decoded[$i], $reports, $travelTime),
            ];
        }

        $fastest = collect($routes)->sortBy([['duration_min', 'asc'], ['distance_km', 'asc']])->first()['id'];
        $safest = collect($routes)->sortBy([['safety.risk', 'asc'], ['duration_min', 'asc']])->first()['id'];

        $mode = $d['travel_mode'];
        $note = match (true) {
            $mode === 'walking'          => 'Walking times are based on walking speed, not traffic.',
            $mode === 'bus'              => 'Bus times come from Google\'s transit schedules.',
            $found['traffic_aware']      => 'Driving times include traffic for ' . ($depart ? $travelTime : 'right now') . '.',
            default                      => 'Live traffic was not available, so these are typical driving times.',
        };

        return response()->json([
            'routes'        => $routes,
            'fastest'       => $fastest,
            'safest'        => $safest,
            'same_route'    => $fastest === $safest,
            'travel_time'   => $travelTime,
            'time_note'     => $note,
            'reports_known' => $reports->count(),
        ]);
    }
}
