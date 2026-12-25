<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

// Location search and address lookup for the map pages.
// Works for any place in the world. Uses OpenRouteService when ORS_API_KEY is set, otherwise falls back to OpenStreetMap Nominatim.
class GeoController extends Controller
{
    private const UA = 'SafeRoute-CSE471/1.0';

    // OpenRouteService geocoding (Pelias). The old api.openrouteservice.org address was removed in Nov 2026.
    private const ORS = 'https://api.heigit.org/pelias/v1';

    // Bounding boxes come back as [south, west, north, east] so the map can zoom to fit the place.
    private function orsBox($b): ?array
    {
        return is_array($b) && count($b) === 4 ? [(float) $b[1], (float) $b[0], (float) $b[3], (float) $b[2]] : null;
    }

    private function osmBox($b): ?array
    {
        return is_array($b) && count($b) === 4 ? [(float) $b[0], (float) $b[2], (float) $b[1], (float) $b[3]] : null;
    }

    // GET /geo/search?q=Brac University Main Gate
    public function search(Request $request)
    {
        $q   = $request->validate(['q' => 'required|string|min:2|max:200'])['q'];
        $ors = config('safety.ors_key');

        try {
            if ($ors) {
                try {
                    $r = Http::timeout(10)->acceptJson()->get(self::ORS . '/search', [
                        'api_key' => $ors, 'text' => $q, 'size' => 1,
                    ]);
                    $f = $r->successful() ? data_get($r->json(), 'features.0') : null;
                    if ($f) {
                        return response()->json([
                            'lat'    => (float) data_get($f, 'geometry.coordinates.1'),
                            'lng'    => (float) data_get($f, 'geometry.coordinates.0'),
                            'label'  => data_get($f, 'properties.label', $q),
                            'bbox'   => $this->orsBox(data_get($f, 'bbox')),
                            'source' => 'openrouteservice',
                        ]);
                    }
                } catch (ConnectionException $e) {
                    // Try Nominatim if ORS is unavailable.
                }
            }

            $r = Http::timeout(10)->acceptJson()->withHeaders(['User-Agent' => self::UA])
                ->get('https://nominatim.openstreetmap.org/search', [
                    'format' => 'jsonv2', 'limit' => 1, 'q' => $q,
                ]);
            $f = $r->successful() ? data_get($r->json(), '0') : null;
            if ($f) {
                return response()->json([
                    'lat'    => (float) $f['lat'],
                    'lng'    => (float) $f['lon'],
                    'label'  => $f['display_name'] ?? $q,
                    'bbox'   => $this->osmBox($f['boundingbox'] ?? null),
                    'source' => 'nominatim',
                ]);
            }
        } catch (ConnectionException $e) {
            abort(502, 'Location search is unavailable. Check your internet connection.');
        }

        abort(404, 'Location not found.');
    }

    // GET /geo/suggest?q=brac uni&lat=23.78&lng=90.41
    // Up to 5 probable places for the search-as-you-type dropdown. lat/lng only bias the order, they never limit it.
    public function suggest(Request $request)
    {
        $v = $request->validate([
            'q'   => 'required|string|min:3|max:200',
            'lat' => 'nullable|numeric|between:-90,90',
            'lng' => 'nullable|numeric|between:-180,180',
        ]);
        $q   = trim($v['q']);
        $lat = isset($v['lat']) ? round((float) $v['lat'], 1) : null;   // rounded so nearby map positions share a cache entry
        $lng = isset($v['lng']) ? round((float) $v['lng'], 1) : null;
        $ors = config('safety.ors_key');

        $results = Cache::remember('geo-suggest:' . md5(mb_strtolower($q) . "|$lat|$lng|" . ($ors ? 'ors' : 'osm')), 600, function () use ($q, $lat, $lng, $ors) {
            $out = [];
            try {
                if ($ors) {
                    try {
                        $params = ['api_key' => $ors, 'text' => $q, 'size' => 5];
                        if ($lat !== null && $lng !== null) {
                            $params['focus.point.lat'] = $lat;
                            $params['focus.point.lon'] = $lng;
                        }
                        $r = Http::timeout(8)->acceptJson()->get(self::ORS . '/autocomplete', $params);
                        foreach ($r->successful() ? (data_get($r->json(), 'features') ?? []) : [] as $f) {
                            $out[] = [
                                'label' => data_get($f, 'properties.label'),
                                'lat'   => (float) data_get($f, 'geometry.coordinates.1'),
                                'lng'   => (float) data_get($f, 'geometry.coordinates.0'),
                                'bbox'  => $this->orsBox(data_get($f, 'bbox')),
                            ];
                        }
                    } catch (ConnectionException $e) {
                        // Try Nominatim if ORS is unavailable.
                    }
                }

                if (! $out) {
                    $params = ['format' => 'jsonv2', 'limit' => 5, 'q' => $q, 'dedupe' => 1];
                    if ($lat !== null && $lng !== null) {
                        $params['viewbox'] = ($lng - 1) . ',' . ($lat + 1) . ',' . ($lng + 1) . ',' . ($lat - 1);
                    }
                    $r = Http::timeout(8)->acceptJson()->withHeaders(['User-Agent' => self::UA])
                        ->get('https://nominatim.openstreetmap.org/search', $params);
                    foreach ($r->successful() ? ($r->json() ?? []) : [] as $f) {
                        $out[] = [
                            'label' => $f['display_name'] ?? null,
                            'lat'   => (float) $f['lat'],
                            'lng'   => (float) $f['lon'],
                            'bbox'  => $this->osmBox($f['boundingbox'] ?? null),
                        ];
                    }
                }
            } catch (ConnectionException $e) {
                return [];
            }

            return collect($out)->filter(fn ($p) => ! empty($p['label']))->unique('label')->values()->all();
        });

        return response()->json(['results' => $results]);
    }

    // GET /geo/reverse?lat=23.78&lng=90.41
    public function reverse(Request $request)
    {
        $v   = $request->validate(['lat' => 'required|numeric|between:-90,90', 'lng' => 'required|numeric|between:-180,180']);
        $ors = config('safety.ors_key');
        $fallback = round((float) $v['lat'], 5) . ', ' . round((float) $v['lng'], 5);

        try {
            if ($ors) {
                try {
                    $r = Http::timeout(10)->acceptJson()->get(self::ORS . '/reverse', [
                        'api_key' => $ors, 'point.lon' => $v['lng'], 'point.lat' => $v['lat'], 'size' => 1,
                    ]);
                    $label = $r->successful() ? data_get($r->json(), 'features.0.properties.label') : null;
                    if ($label) {
                        return response()->json(['label' => $label, 'source' => 'openrouteservice']);
                    }
                } catch (ConnectionException $e) {
                    // Try Nominatim if ORS is unavailable.
                }
            }

            $r = Http::timeout(10)->acceptJson()->withHeaders(['User-Agent' => self::UA])
                ->get('https://nominatim.openstreetmap.org/reverse', [
                    'format' => 'jsonv2', 'lat' => $v['lat'], 'lon' => $v['lng'],
                ]);
            $label = $r->successful() ? data_get($r->json(), 'display_name') : null;
            if ($label) {
                return response()->json(['label' => $label, 'source' => 'nominatim']);
            }
        } catch (ConnectionException $e) {
            // fall through to coordinates
        }

        return response()->json(['label' => $fallback, 'source' => 'coordinates']);
    }
}
