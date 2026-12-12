<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use Illuminate\Http\Request;

class AdminTripController extends Controller
{
    public function getStatistics(Request $request)
    {
        $request->validate([
            'days' => 'nullable|integer|in:7,30,90,365',
        ]);

        $days = (int) $request->input('days', 30);

        $from = now()->subDays($days - 1)->startOfDay();
        $to = now()->endOfDay();

        // All users' trips within the selected period
        $query = Trip::whereBetween('started_at', [
            $from, $to
        ]);

        // Completed trips
        $completedQuery = (clone $query)
            ->where('status', 'completed');

        $totalTrips = (clone $query)->count();

        $completedTrips = (clone $completedQuery)
            ->count();

        $activeTrips = (clone $query)
            ->where('status', 'active')
            ->count();

        $totalDistance = (clone $completedQuery)
            ->sum('distance_km');

        $averageDistance = (clone $completedQuery)
            ->avg('distance_km') ?? 0;

        $uniqueTravelers = (clone $query)
            ->distinct()
            ->count('user_id');

        $averageDuration = (clone $completedQuery)
            ->avg('estimated_duration_minutes') ?? 0;

        // Trip activity chart
        $dailyTrips = (clone $query)
            ->selectRaw('DATE(started_at) as date')
            ->selectRaw('COUNT(*) as total')
            ->groupByRaw('DATE(started_at)')
            ->orderBy('date')
            ->pluck('total', 'date');

        $tripActivity = [];

        // Include dates with zero trips
        for ($i = 0; $i < $days; $i++) {
            $date = $from->copy()
                ->addDays($i)
                ->format('Y-m-d');

            $tripActivity[] = [
                'date' => $date,
                'total' => (int) ($dailyTrips[$date] ?? 0),
            ];
        }

        // Travel mode distribution chart
        $modeCounts = (clone $query)
            ->select('travel_mode')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('travel_mode')
            ->pluck('total', 'travel_mode');

        $travelModes = [];

        foreach (['walking', 'bus', 'cng', 'car'] as $mode) {

            $count = (int) ($modeCounts[$mode] ?? 0);

            $travelModes[] = [
                'mode' => $mode,
                'total' => $count,
                'percentage' => $totalTrips > 0
                    ? round(($count / $totalTrips) * 100, 2)
                    : 0,
            ];
        }

        return response()->json([
            'success' => true,

            'period' => [
                'days' => $days,
                'from_date' => $from->toDateString(),
                'to_date' => $to->toDateString(),
            ],

            'statistics' => [
                'total_trips' => $totalTrips,
                'completed_trips' => $completedTrips,
                'active_trips' => $activeTrips,
                'total_distance_km' => round($totalDistance, 2),
                'average_distance_km' => round($averageDistance, 2),
                'unique_travelers' => $uniqueTravelers,
                'average_estimated_duration_minutes' =>
                    round($averageDuration, 2),
            ],

            'trip_activity' => $tripActivity,

            'travel_mode_distribution' => $travelModes,

        ], 200);
    }
}
