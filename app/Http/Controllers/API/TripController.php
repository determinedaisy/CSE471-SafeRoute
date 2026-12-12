<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use App\Models\SavedRoute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\User;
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

    $userId = $request->user()->id;

    return DB::transaction(function () use ($data, $userId) {

        // Prevent simultaneous trip creation by the same user.
        User::whereKey($userId)
            ->lockForUpdate()
            ->firstOrFail();

        $activeTrip = Trip::where('user_id', $userId)
            ->where('status', 'active')
            ->latest('started_at')
            ->first();

        if ($activeTrip) {
            return response()->json([
                'success' => false,
                'message' => 'Complete your active trip before starting another.',
                'active_trip' => $activeTrip,
            ], 409);
        }

        $data['user_id'] = $userId;
        $data['started_at'] = now();

        $data['expected_arrival'] = now()->addMinutes(
            (int) $data['estimated_duration_minutes']
        );

        $data['status'] = 'active';

        $trip = Trip::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Trip started successfully',
            'data' => $trip,
        ], 201);

    });
}
    public function getActiveTrip(Request $request)
{
    $trip = Trip::where('user_id', $request->user()->id)
        ->where('status', 'active')
        ->orderByDesc('started_at')
        ->orderByDesc('id')
        ->first();

    return response()->json([
        'success' => true,
        'data' => $trip,
    ], 200);
}

    public function completeTrip(Request $request,int $id)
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


   public function gethistory(Request $request)
{
    $request->validate([
        'status' => 'nullable|string|max:50',
        'travel_mode' => 'nullable|string|max:50',
        'from_date' => 'nullable|date_format:Y-m-d',
        'to_date' => 'nullable|date_format:Y-m-d',
        'per_page' => 'nullable|integer|min:1|max:100',
    ]);

    if ($request->filled('from_date') &&
        $request->filled('to_date') &&
        $request->from_date > $request->to_date) {
        return response()->json([
            'message' => 'The ending date must not precede the starting date.',
        ], 422);
    }

    $query = Trip::where('user_id', $request->user()->id);

    if ($request->filled('status')) {
        $query->where('status', $request->input('status'));
    }

    if ($request->filled('travel_mode')) {
        $query->where('travel_mode', $request->input('travel_mode'));
    }

    if ($request->filled('from_date')) {
        $query->whereDate('started_at', '>=', $request->input('from_date'));
    }

    if ($request->filled('to_date')) {
        $query->whereDate('started_at', '<=', $request->input('to_date'));
    }

    $trips = $query
        ->orderByDesc('started_at')
        ->orderByDesc('id')
        ->paginate($request->input('per_page') ?? 10)
        ->withQueryString();

    return response()->json([
        'success' => true,
        'trips' => $trips,
    ], 200);
} public function getStatistics(Request $request)
{
    $userId = $request->user()->id;

    $totalTrips = Trip::where('user_id', $userId)->count();

    $completedQuery = Trip::where('user_id', $userId)
        ->where('status', 'completed');

    $completedTrips = (clone $completedQuery)->count();

    $totalDistance = (clone $completedQuery)
        ->sum('distance_km');

    $averageDistance = (clone $completedQuery)
        ->avg('distance_km') ?? 0;

    $totalDuration = (clone $completedQuery)
        ->sum('estimated_duration_minutes');

    $averageDuration = (clone $completedQuery)
        ->avg('estimated_duration_minutes') ?? 0;

    return response()->json([
        'success' => true,
        'statistics' => [
            'total_trips' => $totalTrips,
            'completed_trips' => $completedTrips,
            'total_distance_km' => round($totalDistance, 2),
            'average_distance_km' => round($averageDistance, 2),
            'total_estimated_duration_minutes' => $totalDuration,
            'average_estimated_duration_minutes' => round($averageDuration, 2),
        ],
    ], 200);
}
public function getFrequentRoutes(Request $request)
{
    $routes = Trip::where('user_id', $request->user()->id)
        ->where('status', 'completed')
        ->select('start_location', 'destination')
        ->selectRaw('COUNT(*) as trip_count')
        ->selectRaw('ROUND(AVG(distance_km), 2) as average_distance_km')
        ->selectRaw('ROUND(AVG(estimated_duration_minutes), 2) as average_duration_minutes')
        ->groupBy('start_location', 'destination')
        ->orderByDesc('trip_count')
        ->orderBy('start_location')
        ->orderBy('destination')
        ->limit(5)
        ->get();

    return response()->json([
        'success' => true,
        'frequent_routes' => $routes,
    ], 200);
}
public function deleteTrip(Request $request, int $id)
{
    $trip = Trip::where('user_id', $request->user()->id)
        ->where('id', $id)
        ->firstOrFail();

    if ($trip->status !== 'completed') {
        return response()->json([
            'success' => false,
            'message' => 'Only completed trips can be deleted.',
        ], 422);
    }

    $trip->delete();

    return response()->json([
        'success' => true,
        'message' => 'Trip deleted successfully.',
    ], 200);
}
}
