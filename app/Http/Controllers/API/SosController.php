<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\SosAlert;
use App\Models\Trip;
use App\Services\SosNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * SOS Button with SMS Alert + Contact Acknowledgment
 *
 * POST  /api/sos/trigger                  press the SOS button
 * GET   /api/sos/active                   the commuter's current active SOS (or null)
 * GET   /api/sos/{id}                     one SOS alert + who was notified
 * GET   /api/sos/{id}/acknowledgements    who has responded and when
 * POST  /api/sos/{id}/escalate            re-send + notify next contact if nobody responded
 * PATCH /api/sos/{id}/resolve             end the emergency
 * POST  /api/trips/{id}/location          live tracking: send current location
 * GET   /api/track/{token}                PUBLIC live-tracking data (link inside the SMS)
 */
class SosController extends Controller
{
    public function trigger(Request $request, SosNotifier $notifier)
    {
        $validated = $request->validate([
            'trip_id' => ['nullable', 'integer'],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = $request->user();

        // 1) Which trip? (given trip_id, or the user's current unfinished trip)
        $trip = isset($validated['trip_id'])
            ? Trip::where('user_id', $user->id)->whereNull('ended_at')->whereIn('status', ['active', 'emergency'])->find($validated['trip_id'])
            : Trip::where('user_id', $user->id)->whereNull('ended_at')->whereIn('status', ['active', 'emergency'])->latest('id')->first();

        if (isset($validated['trip_id']) && !$trip) {
            return response()->json(['message' => 'Trip not found.'], 404);
        }

        // 2) Selected + verified trusted contacts, in priority order
        $contacts = $user->trustedContacts()
            ->where('is_selected_for_sos', true)
            ->whereNotNull('phone_verified_at')
            ->orderBy('priority_order')
            ->orderBy('id')
            ->get();

        if ($contacts->isEmpty()) {
            return response()->json([
                'message' => 'No verified trusted contacts are selected for SOS. Add and verify a contact first.',
            ], 422);
        }

        $presetMessage = $validated['message']
            ?? $user->sosPreference?->preset_message
            ?? 'I may be in danger and need help.';

        [$alert, $recipients, $smsText, $trackingUrl, $trip, $latitude, $longitude, $mapsLink] = DB::transaction(
            function () use ($user, $trip, $contacts, $validated, $presetMessage, $notifier) {
                $trackingUrl = null;

                // 4) Mark the trip as Emergency + save last known location
                if ($trip) {
                    $trip = Trip::whereKey($trip->id)->whereNull('ended_at')
                        ->whereIn('status', ['active', 'emergency'])->lockForUpdate()->first();
                }
                $latitude = $validated['latitude'] ?? $trip?->last_latitude;
                $longitude = $validated['longitude'] ?? $trip?->last_longitude;
                $mapsLink = $latitude !== null && $longitude !== null
                    ? "https://www.google.com/maps?q={$latitude},{$longitude}" : null;
                if ($trip) {
                    $trip->forceFill([
                        'status' => 'emergency',
                        'last_latitude' => $latitude,
                        'last_longitude' => $longitude,
                        'last_location_at' => isset($validated['latitude'], $validated['longitude'])
                            ? now() : $trip->last_location_at,
                    ])->save();

                    $trackingUrl = $trip->trackingUrl();
                }

                // 5) SMS text: name + message + last known location + live tracking link
                $smsText = "SOS ALERT from {$user->name} (SafeRoute)\n"
                    . $presetMessage . "\n"
                    . ($mapsLink ? "Last known location: {$mapsLink}\n" : "Last known location: unavailable\n")
                    . ($trackingUrl ? "Live tracking: {$trackingUrl}\n" : '')
                    . 'Time: ' . now()->format('d M Y, g:i A');

                // 6) Record in the alert log
                $alert = SosAlert::create([
                    'user_id' => $user->id,
                    'trip_id' => $trip?->id,
                    'alert_type' => 'sos',
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'message' => $smsText,
                    'status' => 'active',
                    'triggered_at' => now(),
                ]);

                // 7) One SMS record per contact (own respond link) + Telegram push
                $recipients = [];
                foreach ($contacts as $contact) {
                    $recipients[] = $notifier->notifyContact($alert, $contact, $smsText);
                }

                return [$alert, $recipients, $smsText, $trackingUrl, $trip, $latitude, $longitude, $mapsLink];
            }
        );

        return response()->json([
            'message' => 'SOS triggered. Alert recorded and ' . count($recipients) . ' trusted contact(s) notified.',
            'alert' => [
                'id' => $alert->id,
                'status' => $alert->status,
                'triggered_at' => $alert->triggered_at,
            ],
            'trip' => $trip ? [
                'id' => $trip->id,
                'status' => $trip->status,
                'tracking_url' => $trackingUrl,
                'tracking_api_url' => $trip->trackingApiUrl(),
            ] : null,
            'last_known_location' => [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'maps_link' => $mapsLink,
            ],
            'sms_message' => $smsText,
            'acknowledge_within_minutes' => SosNotifier::waitMinutes(),
            'recipients' => $recipients,
        ], 201);
    }

    public function active(Request $request)
    {
        $alert = SosAlert::where('user_id', $request->user()->id)
            ->where('alert_type', 'sos')
            ->where('status', 'active')
            ->whereNull('resolved_at')
            ->latest('id')
            ->first();

        $trip = $alert?->trip_id ? Trip::find($alert->trip_id) : null;

        return response()->json([
            'active' => (bool) $alert,
            'alert' => $alert ? [
                'id' => $alert->id,
                'triggered_at' => $alert->triggered_at,
                'trip_id' => $alert->trip_id,
                'tracking_url' => $trip?->tracking_token ? $trip->trackingUrl() : null,
            ] : null,
        ]);
    }

    public function show(Request $request, $id)
    {
        $alert = SosAlert::where('user_id', $request->user()->id)
            ->with('notifications.trustedContact')
            ->find($id);

        if (!$alert) {
            return response()->json(['message' => 'SOS alert not found.'], 404);
        }

        return response()->json([
            'message' => 'SOS alert retrieved successfully.',
            'alert' => $alert,
        ]);
    }

    public function acknowledgements(Request $request, $id, SosNotifier $notifier)
    {
        $alert = SosAlert::where('user_id', $request->user()->id)
            ->with('notifications.trustedContact')
            ->find($id);

        if (!$alert) {
            return response()->json(['message' => 'SOS alert not found.'], 404);
        }

        $labels = AcknowledgementApiController::RESPONSES + [
            'received' => 'Received',
            'responding' => 'Responding',
        ];

        $contacts = $alert->notifications
            ->sortBy(fn ($n) => $n->trustedContact?->priority_order ?? 999)
            ->values()
            ->map(fn ($n) => [
                'contact_id' => $n->trusted_contact_id,
                'name' => $n->trustedContact?->name,
                'priority_order' => $n->trustedContact?->priority_order,
                'notified_at' => $n->created_at,
                'telegram_connected' => ! empty($n->trustedContact?->telegram_chat_id),
                'resend_count' => (int) ($n->resend_count ?? 0),
                'has_responded' => $n->acknowledged_at !== null,
                'response' => $n->acknowledgement_response,
                'response_label' => $labels[$n->acknowledgement_response] ?? null,
                'responded_at' => $n->acknowledged_at,
                'response_time_seconds' => $n->acknowledged_at
                    ? (int) $alert->triggered_at->diffInSeconds($n->acknowledged_at, true)
                    : null,
            ]);

        $responded = $contacts->where('has_responded', true);

        return response()->json([
            'alert_id' => $alert->id,
            'alert_status' => $alert->status,
            'triggered_at' => $alert->triggered_at,
            'summary' => [
                'notified' => $contacts->count(),
                'responded' => $responded->count(),
                'waiting' => $contacts->count() - $responded->count(),
                'escalation_count' => (int) ($alert->escalation_count ?? 0),
                'next_escalation_at' => ($alert->status === 'active' && $responded->isEmpty())
                    ? $notifier->dueAt($alert)
                    : null,
            ],
            'contacts' => $contacts,
        ]);
    }

    public function escalate(Request $request, $id, SosNotifier $notifier)
    {
        $alert = SosAlert::where('user_id', $request->user()->id)->find($id);

        if (!$alert) {
            return response()->json(['message' => 'SOS alert not found.'], 404);
        }

        if ($alert->status !== 'active') {
            return response()->json(['message' => 'This SOS alert is no longer active.'], 422);
        }

        if ($notifier->isAcknowledged($alert)) {
            return response()->json(['message' => 'A contact has already acknowledged this alert. No re-send needed.'], 422);
        }

        $dueAt = $notifier->dueAt($alert);

        if (!$request->boolean('force') && now()->lt($dueAt)) {
            return response()->json([
                'message' => 'Still waiting for an acknowledgement.',
                'escalates_in_seconds' => (int) now()->diffInSeconds($dueAt, true),
            ], 422);
        }

        return response()->json([
            'message' => 'Nobody responded in time. Alert re-sent and next contact notified.',
            ...$notifier->escalate($alert),
        ]);
    }

    public function resolve(Request $request, $id)
    {
        $alert = SosAlert::where('user_id', $request->user()->id)->find($id);

        if (!$alert) {
            return response()->json(['message' => 'SOS alert not found.'], 404);
        }

        if ($alert->status !== 'active') {
            return response()->json(['message' => 'This SOS alert is already resolved.'], 422);
        }

        $alert->update(['status' => 'resolved', 'resolved_at' => now()]);

        $trip = $alert->trip_id ? Trip::find($alert->trip_id) : null;

        if ($trip && $trip->status === 'emergency') {
            $changed = Trip::whereKey($trip->id)->whereNull('ended_at')->where('status', 'emergency')->update(['status' => 'active']);
            if ($changed) {
                $trip->publishTripChange(true, [$trip->tracking_token]);
            }
        }

        return response()->json([
            'message' => 'SOS alert resolved.',
            'alert' => $alert->fresh(),
            'trip' => $trip?->only(['id', 'status']),
        ]);
    }

    public function updateLocation(Request $request, $id)
    {
        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        return DB::transaction(function () use ($request, $id, $validated) {
            $trip = Trip::where('user_id', $request->user()->id)->lockForUpdate()->find($id);
            if (!$trip) {
                return response()->json(['message' => 'Trip not found.'], 404);
            }
            if ($trip->ended_at || !in_array($trip->status, ['active', 'emergency'], true)) {
                return response()->json(['message' => 'Trip has ended.'], 410);
            }
            $trip->forceFill([
                'last_latitude' => $validated['latitude'],
                'last_longitude' => $validated['longitude'],
                'last_location_at' => now(),
            ])->save();
            return response()->json([
                'message' => 'Location updated.',
                'trip_id' => $trip->id,
                'status' => $trip->status,
                'last_location_at' => $trip->last_location_at,
                'tracking_url' => $trip->trackingUrl(),
            ])->header('Cache-Control', 'no-store');
        });
    }

    public function track(string $token)
    {
        $trip = Trip::with('user:id,name')->where('tracking_token', $token)
            ->whereNull('ended_at')->whereIn('status', ['active', 'emergency'])->first();

        if (!$trip || !hash_equals($trip->tracking_token, $token)) {
            return response()->json(['message' => 'Tracking link expired or invalid.'], 410)->header('Cache-Control', 'no-store');
        }

        $hasLocation = $trip->last_latitude !== null && $trip->last_longitude !== null;

        return response()->json([
            'commuter' => $trip->user?->name,
            'trip_status' => $trip->status,
            'is_emergency' => $trip->status === 'emergency',
            'from' => $trip->start_location,
            'to' => $trip->destination,
            'route_polyline' => $trip->route_polyline,
            'last_known_location' => [
                'latitude' => $trip->last_latitude,
                'longitude' => $trip->last_longitude,
                'updated_at' => $trip->last_location_at,
                'maps_link' => $hasLocation
                    ? "https://www.openstreetmap.org/?mlat={$trip->last_latitude}&mlon={$trip->last_longitude}#map=16/{$trip->last_latitude}/{$trip->last_longitude}"
                    : null,
            ],
        ])->header('Cache-Control', 'no-store');
    }
}
