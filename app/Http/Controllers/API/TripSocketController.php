<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use Illuminate\Http\Request;

class TripSocketController extends Controller
{
    public function owner(Request $request)
    {
        return $this->authorizeChannel($request, 'private-trip-owner.' . $request->user()->id);
    }

    public function tracking(Request $request, string $token)
    {
        $trip = Trip::where('tracking_token', $token)->whereNull('ended_at')
            ->whereIn('status', ['active', 'emergency'])->first(['id', 'tracking_token']);
        // Also compare the original token exactly (some MySQL collations ignore case).
        abort_unless($trip && hash_equals($trip->tracking_token, $token), 410);
        return $this->authorizeChannel($request, 'private-trip-tracking.' . hash('sha256', $token));
    }

    private function authorizeChannel(Request $request, string $expectedChannel)
    {
        $data = $request->validate([
            'socket_id' => ['required', 'string', 'max:64', 'regex:/^\d+\.\d+$/D'],
            'channel_name' => ['required', 'string', 'max:200'],
        ]);
        abort_unless(hash_equals($expectedChannel, $data['channel_name']), 403);

        abort_unless(config('broadcasting.default') === 'reverb', 503);
        $key = config('broadcasting.connections.reverb.key');
        $secret = config('broadcasting.connections.reverb.secret');
        abort_unless($key && $secret, 503);

        // Reverb implements the Pusher private channel authorization protocol.
        $signature = hash_hmac('sha256', $data['socket_id'] . ':' . $expectedChannel, $secret);
        return response()->json(['auth' => $key . ':' . $signature])
            ->header('Cache-Control', 'no-store');
    }
}
