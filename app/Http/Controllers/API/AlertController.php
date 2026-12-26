<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\SosAlert;
use App\Models\Trip;
use App\Support\PublicLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\TelegramService;

class AlertController extends Controller
{
    /**
     * Record a standard SOS alert for all verified contacts
     * selected in the user's SOS preferences.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $user = $request->user();

        $message = $validated['message']
            ?? $user->sosPreference?->preset_message;

        if (blank($message)) {
            $message = 'This is an SOS alert. I may need assistance. Please contact me.';
        }

        [$alert, $acknowledgementLinks] = DB::transaction(
            function () use ($user, $validated, $message) {

                $alert = SosAlert::create([
                    'user_id' => $user->id,
                    'alert_type' => 'sos',
                    'latitude' => $validated['latitude'] ?? null,
                    'longitude' => $validated['longitude'] ?? null,
                    'message' => $message,
                    'status' => 'active',
                    'triggered_at' => now(),
                ]);

                $contacts = $user->trustedContacts()
                    ->where('is_selected_for_sos', true)
                    ->whereNotNull('phone_verified_at')
                    ->orderBy('priority_order')
                    ->orderBy('id')
                    ->get();

                $links = [];

                foreach ($contacts as $contact) {
                    $acknowledgement = $this->createAcknowledgementDetails();

                    $personalizedMessage = $message
                        . "\n\nPlease confirm that you received this SOS alert:\n"
                        . $acknowledgement['url'];

                    Notification::create([
                        'user_id' => $user->id,
                        'sos_alert_id' => $alert->id,
                        'trusted_contact_id' => $contact->id,
                        'type' => 'sms',
                        'recipient' => $contact->phone,
                        'message' => $personalizedMessage,
                        'status' => 'pending',
                        'acknowledgement_token_hash' => $acknowledgement['hash'],
                    ]);

                    $links[] = [
                        'contact_id' => $contact->id,
                        'contact_name' => $contact->name,
                        'recipient' => $contact->phone,
                        'message' => $personalizedMessage,
                        'acknowledgement_url' => $acknowledgement['url'],
                    ];
                }

                return [$alert, $links];
            }
        );

        $alert->load('notifications.trustedContact');

        $alert->notifications->each(function ($notification) {
            $notification->makeHidden('acknowledgement_token_hash');
        });

        return response()->json([
            'message' => 'SOS alert recorded successfully. Notification delivery is not configured.',
            'alert' => $alert,
            'notifications_created' => $alert->notifications->count(),
            'acknowledgement_links' => $acknowledgementLinks,
        ], 201);
    }

    /**
     * Retrieve all alerts belonging to the logged-in user.
     */
    public function index(Request $request)
    {
        $alerts = SosAlert::where('user_id', $request->user()->id)
            ->with('notifications.trustedContact')
            ->orderBy('triggered_at', 'desc')
            ->get();

        return response()->json([
            'message' => 'Alert history retrieved successfully',
            'alerts' => $alerts,
        ], 200);
    }

    /**
     * Retrieve one alert belonging to the logged-in user.
     */
    public function show(Request $request,int $id)
    {
        $alert = SosAlert::where('user_id', $request->user()->id)
            ->with('notifications.trustedContact')
            ->find($id);

        if (!$alert) {
            return response()->json([
                'message' => 'Alert not found',
            ], 404);
        }

        return response()->json([
            'message' => 'Alert details retrieved successfully',
            'alert' => $alert,
        ], 200);
    }

    /**
     * Admin: Retrieve alerts belonging to ALL users.
     */
    public function adminIndex()
    {
        $alerts = SosAlert::with(['user', 'trip', 'notifications.trustedContact'])
            ->orderBy('triggered_at', 'desc')
            ->get();

        return response()->json([
            'message' => 'All users alert history retrieved successfully',
            'alerts' => $alerts,
        ], 200);
    }

    /**
     * Admin: Retrieve analytics across ALL users.
     */
    public function adminAnalytics()
    {
        $totalAlerts = SosAlert::count();

        $sosAlerts = SosAlert::where('alert_type', 'sos')->count();

        $missedCheckins = SosAlert::where('alert_type', 'missed_checkin')->count();

        $driver = DB::connection()->getDriverName();

        $responseExpression = $driver === 'sqlite'
            ? '(julianday(notifications.acknowledged_at) - julianday(sos_alerts.triggered_at)) * 86400'
            : 'TIMESTAMPDIFF(SECOND, sos_alerts.triggered_at, notifications.acknowledged_at)';

        $averageResponseTime = DB::table('notifications')
            ->join('sos_alerts', 'notifications.sos_alert_id', '=', 'sos_alerts.id')
            ->where('sos_alerts.alert_type', 'sos')
            ->whereNotNull('notifications.acknowledged_at')
            ->selectRaw("AVG($responseExpression) as average_seconds")
            ->value('average_seconds');

        return response()->json([
            'message' => 'Global alert analytics retrieved successfully',
            'analytics' => [
                'total_alerts' => $totalAlerts,
                'sos_alerts' => $sosAlerts,
                'missed_checkins' => $missedCheckins,
                'average_response_time_seconds' => $averageResponseTime !== null
                    ? round($averageResponseTime, 2)
                    : null,
            ],
        ], 200);
    }

    /**
     * Admin: Retrieve alert timeline across ALL users.
     */
    public function adminTimeline()
    {
        $timeline = SosAlert::selectRaw(
            'DATE(triggered_at) as alert_date, COUNT(*) as total_alerts'
        )
            ->groupBy('alert_date')
            ->orderBy('alert_date')
            ->get();

        return response()->json([
            'message' => 'Global alert timeline retrieved successfully',
            'timeline' => $timeline,
        ], 200);
    }

    /**
     * Retrieve alert summary statistics.
     */
    public function analytics(Request $request)
    {
        $userId = $request->user()->id;

        $totalAlerts = SosAlert::where('user_id', $userId)->count();

        $sosAlerts = SosAlert::where('user_id', $userId)
            ->where('alert_type', 'sos')
            ->count();

        $missedCheckins = SosAlert::where('user_id', $userId)
            ->where('alert_type', 'missed_checkin')
            ->count();

        $driver = DB::connection()->getDriverName();

        $responseExpression = $driver === 'sqlite'
            ? '(julianday(notifications.acknowledged_at) - julianday(sos_alerts.triggered_at)) * 86400'
            : 'TIMESTAMPDIFF(SECOND, sos_alerts.triggered_at, notifications.acknowledged_at)';

        $averageResponseTime = DB::table('notifications')
            ->join('sos_alerts', 'notifications.sos_alert_id', '=', 'sos_alerts.id')
            ->where('sos_alerts.user_id', $userId)
            ->where('sos_alerts.alert_type', 'sos')
            ->whereNotNull('notifications.acknowledged_at')
            ->selectRaw("AVG($responseExpression) as average_seconds")
            ->value('average_seconds');

        return response()->json([
            'message' => 'Alert analytics retrieved successfully',
            'analytics' => [
                'total_alerts' => $totalAlerts,
                'sos_alerts' => $sosAlerts,
                'missed_checkins' => $missedCheckins,
                'average_response_time_seconds' => $averageResponseTime !== null
                    ? round($averageResponseTime, 2)
                    : null,
            ],
        ], 200);
    }

    /**
     * Retrieve alert counts grouped by date.
     */
    public function timeline(Request $request)
    {
        $timeline = SosAlert::where('user_id', $request->user()->id)
            ->selectRaw('DATE(triggered_at) as alert_date, COUNT(*) as total_alerts')
            ->groupBy('alert_date')
            ->orderBy('alert_date')
            ->get();

        return response()->json([
            'message' => 'Alert timeline retrieved successfully',
            'timeline' => $timeline,
        ], 200);
    }

    /**
     * Record one WhatsApp SOS alert.
     */
    public function storeWhatsApp(Request $request)
    {
        return $this->recordPlatformAlert($request, 'whatsapp');
    }
    /**
 * Record one SMS SOS alert.
 */
public function storeSms(Request $request)
{
    return $this->recordPlatformAlert($request, 'sms');
}

    /**
     * Record one Messenger SOS alert.
     */
    public function storeMessenger(Request $request)
    {
        return $this->recordPlatformAlert($request, 'messenger');
    }

    /**
     * Shared recording logic for WhatsApp and Messenger.
     *
     * This records intended recipients only.
     * It does not send messages or confirm delivery.
     */
    private function recordPlatformAlert(Request $request, string $platform)
    {
        $validated = $request->validate([
            'contact_ids' => ['required', 'array', 'min:1'],
            'contact_ids.*' => ['required', 'integer', 'distinct'],
            'message' => ['required', 'string', 'max:2000'],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
        ]);

        $user = $request->user();
        $latitude = $validated['latitude'] ?? null;
        $longitude = $validated['longitude'] ?? null;
        $baseMessage = $validated['message'];

        $contacts = $user->trustedContacts()
            ->whereIn('id', $validated['contact_ids'])
            ->where('is_selected_for_sos', true)
            ->whereNotNull('phone_verified_at')
            ->orderBy('priority_order')
            ->orderBy('id')
            ->get();

        if ($contacts->count() !== count($validated['contact_ids'])) {
            return response()->json([
                'message' => 'One or more selected contacts are unavailable, unverified, or not selected for SOS.',
            ], 422);
        }

        // SOS Button with SMS Alert: mark the current trip as Emergency and add
        // the commuter's name, last known location and live tracking link.
        [$trip, $trackingUrl] = $this->markTripEmergency($user, $latitude, $longitude);
        $latitude = $latitude ?? $trip?->last_latitude;
        $longitude = $longitude ?? $trip?->last_longitude;
        $message = $this->buildSosMessage($user, $baseMessage, $latitude, $longitude, $trackingUrl);

        [$alert, $acknowledgementLinks, $pushQueue] = DB::transaction(
            function () use ($user, $contacts, $message, $latitude, $longitude, $platform, $trip) {

                $alert = SosAlert::create([
                    'user_id' => $user->id,
                    'trip_id' => $trip?->id,
                    'alert_type' => 'sos',
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'message' => $message,
                    'status' => 'active',
                    'triggered_at' => now(),
                ]);

                $links = [];
                $pushQueue = [];

                foreach ($contacts as $contact) {
                    $acknowledgement = $this->createAcknowledgementDetails();

                    $personalizedMessage = $message
                        . "\n\nPlease confirm that you received this SOS alert:\n"
                        . $acknowledgement['url'];

                    $notification = $alert->notifications()->create([
                        'user_id' => $user->id,
                        'trip_id' => $trip?->id,
                        'trusted_contact_id' => $contact->id,
                        'type' => $platform,
                        'recipient' => $contact->phone,
                        'message' => $personalizedMessage,
                        // Delivery status only: message is ready and handed to the app.
                        // (Acknowledgement is tracked separately in acknowledged_at.)
                        'status' => 'prepared',
                        'acknowledgement_token_hash' => $acknowledgement['hash'],
                    ]);

                    $pushQueue[] = [$contact, $notification];

                    $links[] = [
                        'contact_id' => $contact->id,
                        'contact_name' => $contact->name,
                        'recipient' => $contact->phone,
                        'message' => $personalizedMessage,
                        'acknowledgement_url' => $acknowledgement['url'],
                    ];
                }

                return [$alert, $links, $pushQueue];
            }
        );

        // Also push to every selected contact who has connected Telegram.
        // Their button answer is logged on this same notification row.
        $pushedCount = $this->pushToTelegramContacts($user, $pushQueue, $message, $latitude, $longitude);

        return response()->json([
            'message' => ucfirst($platform)
                . ' SOS activity recorded. Message delivery is not confirmed.'
                . ($pushedCount > 0 ? " Telegram push sent to {$pushedCount} contact(s)." : ''),
            'telegram_pushed' => $pushedCount,
            'alert_id' => $alert->id,
            'trip_id' => $trip?->id,
            'trip_status' => $trip?->status,
            'tracking_url' => $trackingUrl,
            'notifications_created' => count($acknowledgementLinks),
            'acknowledgement_links' => $acknowledgementLinks,
        ], 201);
    }

    /**
     * Send a Telegram push for each [contact, notification] pair whose contact
     * has connected Telegram. Used by SMS / WhatsApp / Messenger alerts.
     * Returns how many pushes Telegram accepted.
     */
    private function pushToTelegramContacts($user, array $pushQueue, string $message, $latitude, $longitude): int
    {
        $telegram = app(TelegramService::class);

        $pushText = "🚨 {$message}\n\n"
            . 'Sent ' . now()->format('d M Y, g:i A') . ' via SafeRoute';

        $pushed = 0;

        foreach ($pushQueue as [$contact, $notification]) {
            if (!$contact->telegram_chat_id) {
                continue;
            }

            $sent = $telegram->sendSos($contact->telegram_chat_id, $pushText, $notification->id);

            // Telegram is the only channel we can confirm, so record its result.
            $notification->forceFill([
                'status' => $sent ? 'sent' : 'failed',
                'sent_at' => $sent ? now() : $notification->sent_at,
            ])->save();

            if ($sent) {
                $pushed++;

                if ($latitude !== null && $longitude !== null) {
                    $telegram->sendLocation($contact->telegram_chat_id, (float) $latitude, (float) $longitude);
                }
            }
        }

        return $pushed;
    }

    /**
     * Generate a unique acknowledgement token.
     * Only the token hash is stored in the database.
     */
    private function createAcknowledgementDetails(): array
    {
        $token = bin2hex(random_bytes(32));

        return [
            'hash' => hash('sha256', $token),
            // Contact page with "I'm tracking you" / "I'm on my way"
            'url' => PublicLink::to('/respond/' . $token),
        ];
    }

    public function storeTelegram(Request $request, TelegramService $telegram)
    {
        $validated = $request->validate([
            'contact_ids' => ['required', 'array', 'min:1'],
            'contact_ids.*' => ['required', 'integer', 'distinct'],
            'message' => ['required', 'string', 'max:2000'],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
        ]);

        $user = $request->user();
        $latitude = $validated['latitude'] ?? null;
        $longitude = $validated['longitude'] ?? null;

        $contacts = $user->trustedContacts()
            ->whereIn('id', $validated['contact_ids'])
            ->where('is_selected_for_sos', true)
            ->whereNotNull('phone_verified_at')
            ->orderBy('priority_order')
            ->orderBy('id')
            ->get();

        $linked = $contacts->whereNotNull('telegram_chat_id');
        $notLinked = $contacts->whereNull('telegram_chat_id')->pluck('name')->values();

        if ($linked->isEmpty()) {
            return response()->json([
                'message' => 'None of the selected contacts has connected Telegram yet. '
                    . 'Use "Connect Telegram" on the Trusted Contacts page first.',
            ], 422);
        }

        [$trip, $trackingUrl] = $this->markTripEmergency($user, $latitude, $longitude);
        $latitude = $latitude ?? $trip?->last_latitude;
        $longitude = $longitude ?? $trip?->last_longitude;
        $message = $this->buildSosMessage($user, $validated['message'], $latitude, $longitude, $trackingUrl);

        $pushText = "🚨 {$message}\n\n"
            . 'Sent ' . now()->format('d M Y, g:i A') . ' via SafeRoute';

        // 1) Record the alert + one notification row per contact
        [$alert, $rows] = DB::transaction(function () use ($user, $linked, $message, $pushText, $latitude, $longitude, $trip) {
            $alert = SosAlert::create([
                'user_id' => $user->id,
                'trip_id' => $trip?->id,
                'alert_type' => 'sos',
                'latitude' => $latitude,
                'longitude' => $longitude,
                'message' => $message,
                'status' => 'active',
                'triggered_at' => now(),
            ]);

            $rows = [];
            foreach ($linked as $contact) {
                // Keep a token hash so the column stays filled like your other platforms
                $acknowledgement = $this->createAcknowledgementDetails();

                $rows[] = [$contact, $alert->notifications()->create([
                    'user_id' => $user->id,
                    'trip_id' => $trip?->id,
                    'trusted_contact_id' => $contact->id,
                    'type' => 'telegram',
                    'recipient' => $contact->phone,
                    'message' => $pushText,
                    'status' => 'prepared', // becomes sent / failed right after the push
                    'acknowledgement_token_hash' => $acknowledgement['hash'],
                ])];
            }

            return [$alert, $rows];
        });

        // 2) Push via Telegram (outside the transaction; one failure doesn't stop the others)
        $results = [];
        foreach ($rows as [$contact, $notification]) {
            $sent = $telegram->sendSos($contact->telegram_chat_id, $pushText, $notification->id);

            if ($sent && $latitude !== null && $longitude !== null) {
                $telegram->sendLocation($contact->telegram_chat_id, (float) $latitude, (float) $longitude);
            }

            $notification->update([
                'status' => $sent ? 'sent' : 'failed',
                'sent_at' => $sent ? now() : null,
            ]);

            $results[] = [
                'contact_id' => $contact->id,
                'contact_name' => $contact->name,
                'recipient' => $contact->phone,
                'message' => $pushText,
                'delivered' => (bool) $sent,
            ];
        }

        $deliveredCount = collect($results)->where('delivered', true)->count();

        return response()->json([
            'message' => "Telegram SOS pushed to {$deliveredCount} of " . count($results) . ' contact(s).'
                . ($notLinked->isNotEmpty() ? ' Not on Telegram yet: ' . $notLinked->implode(', ') . '.' : ''),
            'alert_id' => $alert->id,
            'trip_id' => $trip?->id,
            'trip_status' => $trip?->status,
            'tracking_url' => $trackingUrl,
            'notifications_created' => count($results),
            'acknowledgement_links' => $results, // same key the existing JS reads
            'not_linked' => $notLinked,
        ], 201);
    }

    /**
     * Mark the commuter's current (unfinished) trip as Emergency and save the
     * last known location. Returns [trip|null, live tracking url|null].
     */
    private function markTripEmergency($user, $latitude, $longitude): array
    {
        return DB::transaction(function () use ($user, $latitude, $longitude) {
            $trip = Trip::where('user_id', $user->id)
                ->whereNull('ended_at')->whereIn('status', ['active', 'emergency'])
                ->latest('id')->lockForUpdate()->first();
            if (!$trip) {
                return [null, null];
            }
            $trip->forceFill([
                'status' => 'emergency',
                'last_latitude' => $latitude ?? $trip->last_latitude,
                'last_longitude' => $longitude ?? $trip->last_longitude,
                'last_location_at' => $latitude !== null && $longitude !== null ? now() : $trip->last_location_at,
            ])->save();
            return [$trip, $trip->trackingUrl()];
        });
    }

    /**
     * SOS text: commuter's name + their message + last known location + live tracking link.
     */
    private function buildSosMessage( $user, string $message, ?float $latitude, ?float $longitude, ?string $trackingUrl): string
    {
        $text = "SOS ALERT from {$user->name}:\n" . $message;

        if ($latitude !== null && $longitude !== null) {
            $text .= "\n\nMy last known location:\nhttps://www.google.com/maps?q={$latitude},{$longitude}";
        }

        if ($trackingUrl) {
            $text .= "\n\nLive tracking:\n{$trackingUrl}";
        }

        return $text;
    }
}
