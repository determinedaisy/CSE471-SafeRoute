<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use App\Models\SavedRoute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class TripController extends Controller
{
    public function saveRoute(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'start_location' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'travel_mode' => 'required|in:walking,bus,cng,car',
            'distance_km' => 'required|numeric|min:0',
            'estimated_duration_minutes' => 'required|integer|min:1',
        ]);

        $data['user_id'] = $request->user()->id;

        $route = SavedRoute::create($data);

        return response()->json([
            'message' => 'Route saved successfully',
            'data' => $route
        ], 201);
    }
    public function getSavedRoutes(Request $request)
{
    $routes = SavedRoute::where('user_id', $request->user()->id)
        ->latest()
        ->get();

    return response()->json([
        'message' => 'Saved routes retrieved successfully',
        'data' => $routes
    ], 200);
}


public function findRoutes(Request $request)
{
    $data = $request->validate([
        'start_location' => 'required|string|max:255',
        'destination' => 'required|string|max:255',
        'travel_mode' => 'required|in:walking,bus,cng,car',
    ]);

    $modes = [
        'walking' => 'WALK',
        'bus' => 'TRANSIT',
        'cng' => 'DRIVE',
        'car' => 'DRIVE',
    ];

    $key = config('services.google_maps.key');

    if (!$key) {
        return response()->json([
            'message' => 'Google Maps API key is missing'
        ], 503);
    }

    $payload = [
        'origin' => [
            'address' => $data['start_location']
        ],
        'destination' => [
            'address' => $data['destination']
        ],
        'travelMode' => $modes[$data['travel_mode']],
        'computeAlternativeRoutes' => true,
    ];

    if ($data['travel_mode'] === 'bus') {
        $payload['transitPreferences'] = [
            'allowedTravelModes' => ['BUS']
        ];
    }

    try {
        $response = Http::timeout(20)->withHeaders([
            'X-Goog-Api-Key' => $key,
            'X-Goog-FieldMask' =>
                'routes.distanceMeters,routes.duration,routes.polyline.encodedPolyline',
        ])->post(
            'https://routes.googleapis.com/directions/v2:computeRoutes',
            $payload
        );
    } catch (\Illuminate\Http\Client\ConnectionException $e) {
        return response()->json([
            'message' => 'Could not connect to Google Maps'
        ], 502);
    }

    if ($response->failed()) {
        return response()->json([
            'message' => 'Google Maps request failed',
            'google_status' => $response->status(),
            'google_error' => $response->json('error.status'),
        ], 502);
    }

    $routes = [];

    foreach ($response->json('routes', []) as $index => $route) {
        $minutes = (int) ceil(
            (float) rtrim($route['duration'], 's') / 60
        );

        $routes[] = [
            'route' => 'Route ' . chr(65 + $index),
            'distance_km' => round(
                ($route['distanceMeters'] ?? 0) / 1000, 2
            ),
            'estimated_duration_minutes' => $minutes,
            'expected_arrival' => now()->addMinutes($minutes)->toIso8601String(),
            'polyline' => $route['polyline']['encodedPolyline'] ?? null,
        ];
    }

    if (empty($routes)) {
        return response()->json([
            'message' => 'No routes found'
        ], 404);
    }

    return response()->json([
        'message' => 'Routes retrieved successfully',
        'start_location' => $data['start_location'],
        'destination' => $data['destination'],
        'travel_mode' => $data['travel_mode'],
        'routes' => $routes
    ], 200);
}
public function startTrip(Request $request)
{
    $data = $request->validate([
        'start_location' => 'required|string|max:255',
        'destination' => 'required|string|max:255',
        'travel_mode' => 'required|in:walking,bus,cng,car',
        'distance_km' => 'required|numeric|min:0|max:99999999.99',
        'estimated_duration_minutes' => 'required|integer|min:1|max:10080',
    ]);

    $data['user_id'] = $request->user()->id;

    $data['started_at'] = now();

    $data['expected_arrival'] = now()->addMinutes(
        (int) $data['estimated_duration_minutes']
    );

    $data['status'] = 'active';

    $trip = Trip::create($data);

    return response()->json([
        'message' => 'Trip started successfully',
        'data' => $trip
    ], 201);
}
public function completeTrip(Request $request, $id)
{
    $trip = Trip::where('user_id', $request->user()->id)
        ->findOrFail($id);

    if ($trip->status !== 'active' || !$trip->started_at) {
        return response()->json([
            'message' => 'This trip is not active'
        ], 409);
    }

    $trip->ended_at = now();
    $trip->status = 'completed';
    $trip->save();

    $duration = round(
        $trip->started_at->diffInSeconds($trip->ended_at) / 60,
        2
    );

    return response()->json([
        'message' => 'Trip completed successfully',
        'actual_duration_minutes' => $duration,
        'data' => $trip
    ], 200);
}
public function getTripHistory(Request $request)
{
    $data = $request->validate([
        'start_date' => 'nullable|date_format:Y-m-d',
        'end_date' => 'nullable|date_format:Y-m-d|after_or_equal:start_date',
    ]);
 $query = Trip::where('user_id', $request->user()->id)
        ->whereNotNull('ended_at');
 if (!empty($data['start_date'])) {
        $query->whereDate('started_at', '>=', $data['start_date']);
    }
if (!empty($data['end_date'])) {
        $query->whereDate('started_at', '<=', $data['end_date']);
    }

    $trips = $query->orderByDesc('started_at')->get();

    $trips->each(function ($trip) {
        $trip->actual_duration_minutes =
            $trip->started_at && $trip->ended_at
            ? round(
                $trip->started_at->diffInSeconds($trip->ended_at) / 60,
                2
            )
            : null;
    });
return response()->json([
        'message' => 'Trip history retrieved successfully',
        'total_trips' => $trips->count(),
        'data' => $trips
    ], 200);
}
public function getTripStatistics(Request $request)
{
    $data = $request->validate([
        'start_date' => 'nullable|date_format:Y-m-d',
        'end_date' => 'nullable|date_format:Y-m-d|after_or_equal:start_date',
    ]);

    $userId = $request->user()->id;

    $query = Trip::where('user_id', $userId)
        ->whereNotNull('started_at')
        ->whereNotNull('ended_at');

    if (!empty($data['start_date'])) {
        $query->whereDate('started_at', '>=', $data['start_date']);
    }

    if (!empty($data['end_date'])) {
        $query->whereDate('started_at', '<=', $data['end_date']);
    }

    $trips = $query->get();

    $totalTrips = $trips->count();

    $averageDuration = $trips->avg(function ($trip) {
        return $trip->started_at
            ->diffInSeconds($trip->ended_at) / 60;
    });

    $alertTripIds = DB::table('sos_alerts')
        ->where('user_id', $userId)
        ->whereNotNull('trip_id')
        ->pluck('trip_id')
        ->unique();

    $tripsWithoutAlerts = $trips
        ->where('status', 'completed')
        ->whereNotIn('id', $alertTripIds)
        ->count();

    $weekStart = now()->startOfWeek();
    $weekEnd = now()->endOfWeek();

    $monthStart = now()->startOfMonth();
    $monthEnd = now()->endOfMonth();

    $weeklyTrips = $trips->filter(function ($trip) use ($weekStart, $weekEnd) {
        return $trip->started_at->between($weekStart, $weekEnd);
    });

    $monthlyTrips = $trips->filter(function ($trip) use ($monthStart, $monthEnd) {
        return $trip->started_at->between($monthStart, $monthEnd);
    });

    $tripsPerDay = [
        'Monday' => 0,
        'Tuesday' => 0,
        'Wednesday' => 0,
        'Thursday' => 0,
        'Friday' => 0,
        'Saturday' => 0,
        'Sunday' => 0,
    ];

    foreach ($weeklyTrips as $trip) {
        $day = $trip->started_at->format('l');
        $tripsPerDay[$day]++;
    }

    return response()->json([
        'message' => 'Trip statistics retrieved successfully',
        'data' => [
            'total_trips' => $totalTrips,
            'average_duration_minutes' => round($averageDuration ?? 0, 2),
            'trips_without_alerts' => $tripsWithoutAlerts,
            'trips_this_week' => $weeklyTrips->count(),
            'trips_this_month' => $monthlyTrips->count(),
            'trips_per_day' => $tripsPerDay,
        ]
    ], 200);
}

public function getFrequentRoutes(Request $request)
{ $data = $request->validate([
        'start_date' => 'nullable|date_format:Y-m-d',
        'end_date' => 'nullable|date_format:Y-m-d|after_or_equal:start_date',
    ]);

    $query = Trip::where('user_id', $request->user()->id)
        ->whereNotNull('started_at')
        ->whereNotNull('ended_at');

    if (!empty($data['start_date'])) {
        $query->whereDate('started_at', '>=', $data['start_date']);
    }

    if (!empty($data['end_date'])) {
        $query->whereDate('started_at', '<=', $data['end_date']);
    }

    $routes = $query
        ->select('start_location', 'destination')
        ->selectRaw('COUNT(*) as trip_count')
        ->groupBy('start_location', 'destination')
        ->orderByDesc('trip_count')
        ->orderBy('start_location')
        ->orderBy('destination')
        ->limit(5)
        ->get();
          return response()->json([
        'message' => 'Frequent routes retrieved successfully',
        'data' => $routes
    ], 200);
}
public function deleteTrip(Request $request, $id)
{
    $trip = Trip::where('user_id', $request->user()->id)
        ->findOrFail($id);

    if (!$trip->ended_at) {
        return response()->json([
            'message' => 'An ongoing or unfinished trip cannot be deleted'
        ], 409);
    }

    $trip->delete();

    return response()->json([
        'message' => 'Trip deleted successfully',
        'deleted_trip_id' => $id
    ], 200);
}
}

