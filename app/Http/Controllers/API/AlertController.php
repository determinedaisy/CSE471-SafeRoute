<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\SosAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

        $alert = DB::transaction(function () use ($user, $validated, $message) {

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

            foreach ($contacts as $contact) {
                Notification::create([
                    'user_id' => $user->id,
                    'sos_alert_id' => $alert->id,
                    'trusted_contact_id' => $contact->id,
                    'type' => 'sms',
                    'recipient' => $contact->phone,
                    'message' => $message,
                    'status' => 'pending',
                ]);
            }

            return $alert;
        });

        return response()->json([
            'message' => 'SOS alert recorded successfully. Notification delivery is not configured.',
            'alert' => $alert->load('notifications.trustedContact'),
            'notifications_created' => $alert->notifications()->count(),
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
    public function show(Request $request, $id)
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
        $alerts = SosAlert::with(['user', 'notifications.trustedContact'])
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
            ? '(julianday(notifications.acknowledged_at) - julianday(notifications.sent_at)) * 86400'
            : 'TIMESTAMPDIFF(SECOND, notifications.sent_at, notifications.acknowledged_at)';

        $averageResponseTime = DB::table('notifications')
            ->join('sos_alerts', 'notifications.sos_alert_id', '=', 'sos_alerts.id')
            ->whereNotNull('notifications.sent_at')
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
            ? '(julianday(notifications.acknowledged_at) - julianday(notifications.sent_at)) * 86400'
            : 'TIMESTAMPDIFF(SECOND, notifications.sent_at, notifications.acknowledged_at)';

        $averageResponseTime = DB::table('notifications')
            ->join('sos_alerts', 'notifications.sos_alert_id', '=', 'sos_alerts.id')
            ->where('sos_alerts.user_id', $userId)
            ->whereNotNull('notifications.sent_at')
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
     * Record one WhatsApp SOS alert with a notification
     * for every selected, verified contact.
     */
    public function storeWhatsApp(Request $request)
    {
        return $this->recordPlatformAlert($request, 'whatsapp');
    }

    /**
     * Record one Messenger SOS alert with a notification
     * for every selected, verified contact.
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
        ]);

        $user = $request->user();

        $contacts = $user->trustedContacts()
            ->whereIn('id', $validated['contact_ids'])
            ->where('is_selected_for_sos', true)
            ->whereNotNull('phone_verified_at')
            ->orderBy('priority_order')
            ->orderBy('id')
            ->get();

        // Reject the request if any submitted contact is unavailable.
        if ($contacts->count() !== count($validated['contact_ids'])) {
            return response()->json([
                'message' => 'One or more selected contacts are unavailable, unverified, or not selected for SOS.',
            ], 422);
        }

        $alert = DB::transaction(function () use ($user, $contacts, $validated, $platform) {

            // Exactly one SOS alert for this button action.
            $alert = SosAlert::create([
                'user_id' => $user->id,
                'alert_type' => 'sos',
                'message' => $validated['message'],
                'status' => 'active',
                'triggered_at' => now(),
            ]);

            // One notification record per selected contact.
            foreach ($contacts as $contact) {
                $alert->notifications()->create([
                    'user_id' => $user->id,
                    'trusted_contact_id' => $contact->id,
                    'type' => $platform,
                    'recipient' => $contact->phone,
                    'message' => $validated['message'],
                    'status' => 'pending',
                ]);
            }

            return $alert;
        });

        return response()->json([
            'message' => ucfirst($platform) . ' SOS activity recorded. Message delivery is not confirmed.',
            'alert_id' => $alert->id,
            'notifications_created' => $alert->notifications()->count(),
        ], 201);
    }
}
