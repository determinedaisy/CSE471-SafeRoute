<?php

namespace App\Safety\Routing;

use Carbon\Carbon;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

// Asks Google Routes for alternative routes. Uses its own request (the trip planner's is left alone) so it can
// ask for traffic-aware driving times for a chosen departure time. Walking and bus can't be traffic-aware.
class GoogleRouteFinder
{
    private const MODES = ['walking' => 'WALK', 'bus' => 'TRANSIT', 'cng' => 'DRIVE', 'car' => 'DRIVE'];

    /**
     * @return array{routes: array<int, array{duration_s: int, static_s: int, distance_m: int, polyline: string}>, traffic_aware: bool}
     *
     * @throws RuntimeException message is safe to show; code is the HTTP status to return
     */
    public function find(float $sLat, float $sLng, float $dLat, float $dLng, string $mode, ?Carbon $depart): array
    {
        $key = config('services.google_maps.key');
        if (! $key) {
            throw new RuntimeException('Google Maps API key is missing.', 503);
        }

        $payload = [
            'origin'                   => ['location' => ['latLng' => ['latitude' => $sLat, 'longitude' => $sLng]]],
            'destination'              => ['location' => ['latLng' => ['latitude' => $dLat, 'longitude' => $dLng]]],
            'travelMode'               => self::MODES[$mode],
            'computeAlternativeRoutes' => true,
        ];
        $departure = $depart ? $depart->copy()->utc()->format('Y-m-d\TH:i:s\Z') : null;

        if ($mode === 'bus') {
            $payload['transitPreferences'] = ['allowedTravelModes' => ['BUS']];
            if ($departure) {
                $payload['departureTime'] = $departure;
            }
        }

        // Driving: ask for live/predicted traffic. If Google refuses that, retry once without it.
        if (self::MODES[$mode] === 'DRIVE') {
            $traffic = $payload + ['routingPreference' => 'TRAFFIC_AWARE'];
            if ($departure) {
                $traffic['departureTime'] = $departure;
            }
            $response = $this->call($key, $traffic);
            if ($response->successful()) {
                return ['routes' => $this->parse($response->json('routes', [])), 'traffic_aware' => true];
            }
        }

        $response = $this->call($key, $payload);
        if ($response->failed()) {
            throw new RuntimeException('Google Maps request failed (' . ($response->json('error.status') ?? $response->status()) . ').', 502);
        }

        return ['routes' => $this->parse($response->json('routes', [])), 'traffic_aware' => false];
    }

    private function call(string $key, array $payload)
    {
        try {
            return Http::timeout(20)->withHeaders([
                'X-Goog-Api-Key'   => $key,
                'X-Goog-FieldMask' => 'routes.distanceMeters,routes.duration,routes.staticDuration,routes.polyline.encodedPolyline',
            ])->post('https://routes.googleapis.com/directions/v2:computeRoutes', $payload);
        } catch (ConnectionException $e) {
            throw new RuntimeException('Could not connect to Google Maps.', 502);
        }
    }

    private function parse(array $routes): array
    {
        $out = [];
        foreach ($routes as $route) {
            $polyline = $route['polyline']['encodedPolyline'] ?? null;
            if (! $polyline) {
                continue;
            }
            $duration = (int) rtrim((string) ($route['duration'] ?? '0s'), 's');
            $out[] = [
                'duration_s' => $duration,
                'static_s'   => (int) rtrim((string) ($route['staticDuration'] ?? $duration . 's'), 's'),
                'distance_m' => (int) ($route['distanceMeters'] ?? 0),
                'polyline'   => $polyline,
            ];
        }

        return $out;
    }
}
