<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\SosAlert;
use App\Models\Trip;
use App\Support\PublicLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * PUBLIC (no login) - the trusted contact opens the link from the SOS message.
 *
 * GET  /api/acknowledge/{token}   see the alert (who, where, live tracking link)
 * POST /api/acknowledge/{token}   respond: tracking | on_my_way | unable_to_help
 */
class AcknowledgementApiController extends Controller
{
    public const RESPONSES = [
        'tracking' => "I'm tracking you",
        'on_my_way' => "I'm on my way",
        'unable_to_help' => "I can't help right now",
    ];

    public function show(string $token)
    {
        $notification = $this->findNotification($token);

        if (!$notification) {
            return response()->json(['message' => 'This alert link is invalid.'], 404);
        }

        $alert = SosAlert::with('user:id,name')->find($notification->sos_alert_id);
        $trip = $alert?->trip_id ? Trip::find($alert->trip_id) : null;

        return response()->json([
            'commuter' => $alert?->user?->name,
            'alert_status' => $alert?->status,
            'triggered_at' => $alert?->triggered_at,
            'message' => $alert?->message,
            'last_known_location' => $alert && $alert->latitude !== null ? [
                'latitude' => $alert->latitude,
                'longitude' => $alert->longitude,
                'maps_link' => "https://www.google.com/maps?q={$alert->latitude},{$alert->longitude}",
            ] : null,
            'live_tracking_url' => $trip?->tracking_token ? PublicLink::to('/track/' . $trip->tracking_token) : null,
            'you_already_responded' => $notification->acknowledged_at !== null,
            'your_response' => $notification->acknowledgement_response,
            'response_options' => self::RESPONSES,
        ]);
    }

    public function store(Request $request, string $token)
    {
        $validated = $request->validate([
            'response' => ['required', 'in:' . implode(',', array_keys(self::RESPONSES))],
        ]);

        $result = DB::transaction(function () use ($token, $validated) {
            $notification = Notification::where('acknowledgement_token_hash', hash('sha256', $token))
                ->lockForUpdate()
                ->first();

            if (!$notification) {
                return [404, ['message' => 'This alert link is invalid.']];
            }

            if ($notification->acknowledged_at !== null) {
                return [409, [
                    'message' => 'You have already responded to this alert.',
                    'response' => $notification->acknowledgement_response,
                    'acknowledged_at' => $notification->acknowledged_at,
                ]];
            }

            $alert = SosAlert::whereKey($notification->sos_alert_id)->lockForUpdate()->first();

            if (!$alert || $alert->status !== 'active' || $alert->resolved_at !== null) {
                return [410, ['message' => 'This SOS alert has already been closed.']];
            }

            $notification->acknowledgement_response = $validated['response'];
            $notification->acknowledged_at = now();
            $notification->save();

            return [200, [
                'message' => 'Thank you. The commuter can now see your response.',
                'response' => $validated['response'],
                'response_label' => self::RESPONSES[$validated['response']],
                'acknowledged_at' => $notification->acknowledged_at,
                'response_time_seconds' => (int) $alert->triggered_at->diffInSeconds($notification->acknowledged_at, true),
            ]];
        });

        return response()->json($result[1], $result[0]);
    }

    private function findNotification(string $token): ?Notification
    {
        return Notification::where('acknowledgement_token_hash', hash('sha256', $token))->first();
    }
}
