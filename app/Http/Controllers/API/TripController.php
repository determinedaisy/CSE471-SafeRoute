<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use App\Models\SosAlert;
use App\Models\SavedRoute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\User;
use App\Services\TelegramService;
use Illuminate\Validation\ValidationException;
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
            'start_latitude' => 'required|numeric|between:-90,90',
            'start_longitude' => 'required|numeric|between:-180,180',
            'destination_latitude' => 'required|numeric|between:-90,90',
            'destination_longitude' => 'required|numeric|between:-180,180',
            'travel_mode' => 'required|in:walking,cng,car',
        ]);

        // CNG uses the driving profile as an approximation, not a dedicated CNG route.
        $profiles = [
            'walking' => 'foot-walking',
            'cng' => 'driving-car',
            'car' => 'driving-car',
        ];

        $key = config('saferoute.routing_key') ?: config('services.openrouteservice.key');
        if (!$key) {
            return response()->json([
                'message' => 'OpenRouteService API key is missing'
            ], 503);
        }

        $profile = $profiles[$data['travel_mode']];
        $url = 'https://api.heigit.org/openrouteservice/v2/directions/' . $profile . '/json';
        // OpenRouteService requires longitude before latitude.
        $payload = [
            'coordinates' => [
                [(float) $data['start_longitude'], (float) $data['start_latitude']],
                [(float) $data['destination_longitude'], (float) $data['destination_latitude']],
            ],
            'units' => 'm',
            'geometry' => true,
            'elevation' => false,
            'instructions' => false,
            'alternative_routes' => [
                'target_count' => 3,
                'share_factor' => 0.6,
                'weight_factor' => 1.4,
            ],
        ];

        try {
            $client = Http::timeout(15)->connectTimeout(5)
                ->acceptJson()->withHeaders(['Authorization' => $key]);
            $response = $client->post($url, $payload);

            // Alternative routing has extra service restrictions. Try the default
            // route once if the provider rejects the alternative-route request.
            if ($response->status() === 400) {
                unset($payload['alternative_routes']);
                $response = $client->post($url, $payload);
            }
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return response()->json([
                'message' => 'Could not connect to OpenRouteService'
            ], 502);
        }

        if ($response->failed()) {
            return response()->json([
                'message' => 'OpenRouteService request failed',
                'routing_status' => $response->status(),
            ], 502);
        }

        $routes = [];
        foreach ($response->json('routes', []) as $route) {
            $summary = $route['summary'] ?? [];
            $geometry = $route['geometry'] ?? null;
            if (!is_numeric($summary['distance'] ?? null)
                || !is_numeric($summary['duration'] ?? null)
                || $summary['distance'] < 0 || $summary['duration'] < 0
                || !is_string($geometry) || $geometry === '') {
                continue;
            }

            $minutes = max(1, (int) ceil($summary['duration'] / 60));
            $routes[] = [
                'route' => 'Route ' . chr(65 + count($routes)),
                'distance_km' => round($summary['distance'] / 1000, 2),
                'estimated_duration_minutes' => $minutes,
                'expected_arrival' => now()->addMinutes($minutes)->toIso8601String(),
                'polyline' => $geometry,
            ];
        }

        if (empty($routes)) {
            return response()->json(['message' => 'No routes found'], 404);
        }

        return response()->json([
            'message' => 'Routes retrieved successfully',
            'start_location' => $data['start_location'],
            'destination' => $data['destination'],
            'travel_mode' => $data['travel_mode'],
            'routes' => $routes,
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
        'route_polyline' => 'nullable|string|max:100000',
        'contact_ids' => 'sometimes|array|max:20',
        'contact_ids.*' => 'integer|distinct',
        'checkin_minutes' => 'nullable|integer|min:1|max:10085',
        'checkin_demo' => 'sometimes|boolean',
    ]);

    $userId = $request->user()->id;

    $contactIds = $data['contact_ids'] ?? [];
    $demo = app()->environment('local') && ($data['checkin_demo'] ?? false);
    $checkinMinutes = $demo ? 0 : ( $data['checkin_minutes'] ?? ((int) $data['estimated_duration_minutes'] + 5) );
    unset($data['contact_ids'], $data['checkin_minutes'], $data['checkin_demo']);
    $contacts = $request->user()->trustedContacts()
        ->whereIn('id', $contactIds)
        ->whereNotNull('phone_verified_at')
        ->whereNotNull('telegram_chat_id')->get();
    if ($contacts->count() !== count($contactIds)) {
        throw ValidationException::withMessages([
            'contact_ids' => 'Choose only your verified, Telegram-connected trusted contacts.',
        ]);
    }

    $result = DB::transaction(function () use ($data, $userId, $contactIds, $checkinMinutes, $demo) {

        // Prevent simultaneous trip creation by the same user.
        User::whereKey($userId)
            ->lockForUpdate()
            ->firstOrFail();

        $activeTrip = Trip::where('user_id', $userId)
            ->whereIn('status', ['active', 'emergency'])->whereNull('ended_at')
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

        $data['expected_arrival'] = $data['started_at']->copy()->addMinutes($checkinMinutes);
        // Persist the selected contacts and grace duration for the scheduler.
        $data['checkin_contact_ids'] = array_map('intval', $contactIds);
        $data['checkin_grace_seconds'] = $demo ? 30 : 300;

        $data['status'] = 'active';

        $trip = Trip::create($data);

        $url = $trip->trackingUrl();
        return ['trip' => $trip, 'tracking_url' => $url];
    });

    if ($result instanceof \Illuminate\Http\JsonResponse) {
        return $result;
    }
    // Network requests happen after the trip transaction commits.
    
$delivery = [];
$url = $result['tracking_url'];

$host = parse_url((string) $url, PHP_URL_HOST);
$scheme = parse_url((string) $url, PHP_URL_SCHEME);

$isLocal = in_array(
    $host,
    ['localhost', '127.0.0.1', '::1', '[::1]'],
    true
);

$public = $scheme === 'https' && $host && !$isLocal;

$localDemo = app()->environment('local') && $isLocal;

$telegram = app(TelegramService::class);

foreach ($contacts as $contact) {

    if (!$public && !$localDemo) {
        $status = 'skipped_local_url';
    } else {

        $commuter = $request->user()->name;
        $trip = $result['trip'];

        $text = "📍 LIVE TRIP SHARING\n\n"
            . "Hi {$contact->name}!\n\n"
            . "{$commuter} has started a trip "
            . "and wants you to track their journey.\n\n"
            . "📌 From: {$trip->start_location}\n"
            . "🏁 To: {$trip->destination}\n"
            . "⏱ Estimated duration: "
            . "{$trip->estimated_duration_minutes} minutes\n\n"
            . "Track me live:\n"
            . "{$url}\n\n"
            . "This link expires when the trip ends.";

        if ($demo) {
            $text .= "\n\nCheck-in demo: a missed check-in alert may follow after 30 seconds (plus scheduler delay).";
        }

        if ($localDemo) {
            $text .= "\n\nDevelopment demo: "
                . "This link only works on the host computer.";
        }

        try {
            $status = $telegram->sendMessage(
                $contact->telegram_chat_id,
                $text
            ) !== null ? 'accepted' : 'failed';
        } catch (\Exception $e) {
            $status = 'failed';
        }
    }

    $delivery[] = [
        'name' => $contact->name,
        'status' => $status
    ];
}


    if ($request->user()?->email) {
        try {
            \Illuminate\Support\Facades\Mail::to($request->user()->email)->send(new \App\Mail\TripStartedMail($result['trip']));
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Trip started email failed: ' . $e->getMessage());
        }
    }

    return response()->json([
        'success' => true,
        'message' => 'Trip started successfully',
        'data' => $result['trip'],
        'tracking_url' => $url,
        'sharing_delivery' => $delivery,
    ], 201)->header('Cache-Control', 'no-store');
}
    public function getActiveTrip(Request $request)
{
    $trip = Trip::where('user_id', $request->user()->id)
        ->whereIn('status', ['active', 'emergency'])->whereNull('ended_at')
        ->orderByDesc('started_at')
        ->orderByDesc('id')
        ->first();

    return response()->json([
        'success' => true,
        'data' => $trip,
        'tracking_url' => $trip?->tracking_token ? $trip->trackingUrl() : null,
    ], 200)->header('Cache-Control', 'no-store');
}

    public function completeTrip(Request $request,int $id)
    {
        return DB::transaction(function () use ($request, $id) {
            $trip = Trip::where('user_id', $request->user()->id)
                ->lockForUpdate()->findOrFail($id);

            if (!in_array($trip->status, ['active', 'emergency'], true) || $trip->ended_at || !$trip->started_at) {
                return response()->json(['message' => 'This trip is not active'], 409);
            }

            $trip->forceFill([
                'ended_at' => now(),
                'status' => 'completed',
                'tracking_token' => null,
                'last_latitude' => null,
                'last_longitude' => null,
                'last_location_at' => null,
                'route_polyline' => null,
            ])->save();
            // Close only this feature's alert, never the manual SOS alert.
            SosAlert::where('trip_id', $trip->id)
                ->where('alert_type', 'missed_checkin')
                ->where('status', 'active')
                ->update(['status' => 'resolved', 'resolved_at' => now()]);

            DB::table('trip_locations')->where('trip_id', $trip->id)->delete();
            DB::table('trip_shares')->where('trip_id', $trip->id)
                ->whereNull('revoked_at')->update(['revoked_at' => now()]);

            $duration = round($trip->started_at->diffInSeconds($trip->ended_at) / 60, 2);

            if ($request->user()?->email) {
                try {
                    \Illuminate\Support\Facades\Mail::to($request->user()->email)->send(new \App\Mail\TripCompletedMail($trip));
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning('Trip completed email failed: ' . $e->getMessage());
                }
            }

            return response()->json([
                'message' => 'Trip completed successfully',
                'actual_duration_minutes' => $duration,
                'data' => $trip,
            ]);
        });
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
