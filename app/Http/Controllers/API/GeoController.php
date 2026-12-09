<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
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

    // GET /geo/reverse?lat=23.78&lng=90.41
    public function reverse(Request $request)
    {
        $v   = $request->validate(['lat' => 'required|numeric|between:-90,90', 'lng' => 'required|numeric|between:-180,180']);
        $ors = config('safety.ors_key');
        $fallback = round((float) $v['lat'], 5) . ', ' . round((float) $v['lng'], 5);

        try {
            if ($ors) {
                $r = Http::timeout(10)->acceptJson()->get(self::ORS . '/reverse', [
                    'api_key' => $ors, 'point.lon' => $v['lng'], 'point.lat' => $v['lat'], 'size' => 1,
                ]);
                $label = $r->successful() ? data_get($r->json(), 'features.0.properties.label') : null;
                if ($label) {
                    return response()->json(['label' => $label, 'source' => 'openrouteservice']);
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
