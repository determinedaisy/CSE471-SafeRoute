<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\SafePlace;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SafePlaceController extends Controller
{
    /**
     * List safe places with optional category, area and status filters.
     *
     * When latitude and longitude are supplied, every place gets a distance_km value
     * (Haversine) and the list is sorted nearest first. Optional radius_km drops places
     * that are farther away than that.
     */
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
            'radius_km' => ['nullable', 'numeric', 'min:0.1', 'max:1000'],
        ]);

        $query = SafePlace::query()->with(['approver:id,name,role', 'suggester:id,name']);
        $isAdmin = $request->user()?->role === 'admin';

        $status = $request->query('status', 'approved');
        if (! $isAdmin) {
            $query->where('status', 'approved');
        } elseif ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($request->filled('category') && $request->query('category') !== 'all') {
            $query->where('category', $request->query('category'));
        }

        if ($request->filled('area')) {
            $area = $request->query('area');
            $query->where(function ($q) use ($area) {
                $q->where('address', 'like', "%{$area}%")
                    ->orWhere('name', 'like', "%{$area}%")
                    ->orWhere('description', 'like', "%{$area}%");
            });
        }

        $places = $query->get();

        $hasOrigin = $request->filled('latitude') && $request->filled('longitude');

        if ($hasOrigin) {
            $lat = (float) $request->query('latitude');
            $lng = (float) $request->query('longitude');

            $places->each(function (SafePlace $place) use ($lat, $lng) {
                $place->setAttribute(
                    'distance_km',
                    round(self::haversineKm($lat, $lng, (float) $place->latitude, (float) $place->longitude), 2)
                );
            });

            if ($request->filled('radius_km')) {
                $radius = (float) $request->query('radius_km');
                $places = $places->filter(fn (SafePlace $p) => $p->distance_km <= $radius);
            }

            $places = $places->sortBy('distance_km')->values();
        } else {
            $places = $places->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)->values();
        }

        // Only admins may see who suggested a place and why.
        if (! $isAdmin) {
            $places->each->makeHidden(['reason', 'suggested_by', 'suggester']);
        }

        $response = [
            'count' => $places->count(),
            'data' => $places,
        ];

        if ($isAdmin) {
            $response['pending_count'] = SafePlace::where('status', 'pending')->count();
        }

        return response()->json($response);
    }

    /**
     * Show a single safe place by ID.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $place = SafePlace::with(['approver:id,name,role', 'suggester:id,name'])->find($id);

        if (! $place) {
            return response()->json(['message' => 'Safe place not found.'], 404);
        }

        $isAdmin = $request->user()?->role === 'admin';

        if ($place->status !== 'approved' && ! $isAdmin) {
            return response()->json(['message' => 'Safe place not found.'], 404);
        }

        if (! $isAdmin) {
            $place->makeHidden(['reason', 'suggested_by', 'suggester']);
        }

        return response()->json(['data' => $place]);
    }

    /**
     * Suggest a new safe place. It waits in the admin queue (status = pending) until approved.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'phone' => ['nullable', 'string', 'max:30'],
            'opening_hours' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'reason' => ['required', 'string', 'min:15', 'max:1000'],
        ], [
            'reason.required' => 'Please explain why this is a safe place.',
            'reason.min' => 'Please explain why this is a safe place (at least 15 characters).',
            'latitude.required' => 'Please drop a pin on the map to choose the location.',
            'longitude.required' => 'Please drop a pin on the map to choose the location.',
        ]);

        $place = SafePlace::create([
            ...$validated,
            'suggested_by' => $request->user()->id,
            'status' => 'pending',
            'approved_by' => null,
        ]);

        return response()->json([
            'message' => 'Safe place suggestion submitted for admin approval.',
            'data' => $place,
        ], 201);
    }

    /**
     * Update a safe place or approve/reject a pending suggestion (admin only).
     */
    public function update(Request $request, int $id): JsonResponse
    {
        if ($request->user()?->role !== 'admin') {
            return response()->json(['message' => 'Forbidden. Admin access required.'], 403);
        }

        $place = SafePlace::find($id);

        if (! $place) {
            return response()->json(['message' => 'Safe place not found.'], 404);
        }

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'category' => ['sometimes', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'reason' => ['nullable', 'string', 'max:1000'],
            'address' => ['sometimes', 'string', 'max:255'],
            'latitude' => ['sometimes', 'numeric', 'between:-90,90'],
            'longitude' => ['sometimes', 'numeric', 'between:-180,180'],
            'phone' => ['nullable', 'string', 'max:30'],
            'opening_hours' => ['nullable', 'string', 'max:255'],
            'status' => ['sometimes', 'in:pending,approved,rejected'],
        ]);

        if (($validated['status'] ?? null) === 'approved') {
            $validated['approved_by'] = $request->user()->id;
        } elseif (isset($validated['status']) && $validated['status'] !== 'approved') {
            $validated['approved_by'] = null;
        }

        $place->update($validated);

        return response()->json([
            'message' => 'Safe place updated successfully.',
            'data' => $place->fresh(['approver:id,name,role', 'suggester:id,name']),
        ]);
    }

    /**
     * Delete a safe place by ID (admin only).
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        if ($request->user()?->role !== 'admin') {
            return response()->json(['message' => 'Forbidden. Admin access required.'], 403);
        }

        $place = SafePlace::find($id);

        if (! $place) {
            return response()->json(['message' => 'Safe place not found.'], 404);
        }

        $place->delete();

        return response()->json([
            'message' => 'Safe place deleted successfully.',
        ]);
    }

    /**
     * Great-circle distance between two coordinates, in kilometres.
     */
    private static function haversineKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadiusKm = 6371.0088;

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return $earthRadiusKm * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

// FILE: app/Http/Controllers/API/SafePlaceController.php
// ACTION: replace the whole nearbyAlongRoute() method (the last method in the class)
//         with the two methods below. Keep haversineKm() and everything else as it is.

    /**
     * Suggest approved safe places within a short distance (default 300m) of a planned route or active trip.
     * Distance is measured to the route LINE (every segment between two points), not just to the points,
     * so a place beside a long straight road is still found.
     */
    public function nearbyAlongRoute(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'points' => ['required', 'array', 'min:1', 'max:2000'],
            'points.*.lat' => ['required', 'numeric', 'between:-90,90'],
            'points.*.lng' => ['required', 'numeric', 'between:-180,180'],
            'radius_meters' => ['nullable', 'numeric', 'min:50', 'max:5000'],
        ]);

        $radiusMeters = (float) ($validated['radius_meters'] ?? 300);
        $points = array_values($validated['points']);

        $places = SafePlace::where('status', 'approved')
            ->get(['id', 'name', 'category', 'address', 'latitude', 'longitude', 'phone', 'opening_hours'])
            ->map(function (SafePlace $place) use ($points) {
                $meters = self::distanceToRouteMeters((float) $place->latitude, (float) $place->longitude, $points);

                $place->setAttribute('distance_meters', (int) round($meters));
                $place->setAttribute('distance_km', round($meters / 1000, 3));

                return $place;
            })
            ->filter(fn (SafePlace $p) => $p->distance_meters <= $radiusMeters)
            ->sortBy('distance_meters')
            ->values();

        return response()->json([
            'count' => $places->count(),
            'radius_meters' => $radiusMeters,
            'data' => $places,
        ]);
    }

    /**
     * Shortest distance in metres from a place to a route made of [lat,lng] points,
     * measured to the line segments between the points (flat-earth maths is accurate at city scale).
     *
     * @param  array<int, array{lat: float|string, lng: float|string}>  $points
     */
    private static function distanceToRouteMeters(float $lat, float $lng, array $points): float
    {
        $metersPerDegLat = 111320.0;
        $metersPerDegLng = 111320.0 * cos(deg2rad($lat));

        $min = INF;
        $prevX = null;
        $prevY = null;

        foreach ($points as $point) {
            // Local x/y in metres with the place at (0, 0).
            $x = ((float) $point['lng'] - $lng) * $metersPerDegLng;
            $y = ((float) $point['lat'] - $lat) * $metersPerDegLat;

            $min = min($min, hypot($x, $y));

            if ($prevX !== null) {
                $dx = $x - $prevX;
                $dy = $y - $prevY;
                $lengthSquared = $dx * $dx + $dy * $dy;

                if ($lengthSquared > 0) {
                    $t = max(0.0, min(1.0, -($prevX * $dx + $prevY * $dy) / $lengthSquared));
                    $min = min($min, hypot($prevX + $t * $dx, $prevY + $t * $dy));
                }
            }

            $prevX = $x;
            $prevY = $y;
        }

        return $min;
    }
}