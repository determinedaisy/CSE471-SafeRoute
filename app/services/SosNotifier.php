<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\SosAlert;
use App\Models\TrustedContact;
use App\Support\PublicLink;
use Illuminate\Support\Facades\DB;

/**
 * Shared SOS logic:
 *  - notifyContact(): create the per-contact SMS record (+ unique acknowledge link) and Telegram push
 *  - escalate():      nobody acknowledged in time -> re-send to everyone + notify next contact by priority
 */
class SosNotifier
{
    public function __construct(private TelegramService $telegram)
    {
    }

    /** Minutes to wait for an acknowledgement before escalating. */
    public static function waitMinutes(): int
    {
        return (int) config('services.sos.escalation_minutes', 2);
    }

    /**
     * Notify ONE contact about an alert. Returns a summary row for the API response.
     */
    public function notifyContact(SosAlert $alert, TrustedContact $contact, string $baseText): array
    {
        $token = bin2hex(random_bytes(32));
        $ackUrl = PublicLink::to('/respond/' . $token);            // page the contact opens
        $ackApiUrl = url('/api/acknowledge/' . $token); // JSON API that page uses

        $text = $baseText . "\nTap to respond: {$ackUrl}";

        $notification = Notification::create([
            'user_id' => $alert->user_id,
            'trip_id' => $alert->trip_id,
            'sos_alert_id' => $alert->id,
            'trusted_contact_id' => $contact->id,
            'type' => 'sms',
            'recipient' => $contact->phone,
            'message' => $text,
            'status' => 'prepared', // SMS gateway not connected; becomes sent/failed if Telegram push runs
            'acknowledgement_token_hash' => hash('sha256', $token),
        ]);

        $pushed = $this->push($contact, $baseText, $notification->id, $alert);

        $emailSent = false;
        if (! empty($contact->email)) {
            try {
                \Illuminate\Support\Facades\Mail::to($contact->email)->send(
                    new \App\Mail\SosAlertBackupMail($alert, $contact, $ackUrl)
                );
                $emailSent = true;
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('SOS backup email failed: ' . $e->getMessage());
            }
        }

        return [
            'notification_id' => $notification->id,
            'contact_id' => $contact->id,
            'name' => $contact->name,
            'phone' => $contact->phone,
            'priority_order' => $contact->priority_order,
            'sms_status' => 'prepared',
            'telegram_push_sent' => $pushed,
            'email_sent' => $emailSent,
            'acknowledgement_url' => $ackUrl,
            'acknowledgement_api_url' => $ackApiUrl,
        ];
    }

    /**
     * Re-send to everyone already notified, then notify the next contact in priority order.
     */
    public function escalate(SosAlert $alert): array
    {
        // Stop two re-sends of the same alert from running at the same time
        if (! \Illuminate\Support\Facades\Cache::lock('sos-escalate-' . $alert->id, 30)->get()) {
            return [
                'resent_to' => [],
                'next_contact_notified' => null,
                'no_more_contacts' => false,
                'escalation_count' => $alert->escalation_count ?? 0,
            ];
        }

        $alert->loadMissing('notifications');

        $notifiedIds = $alert->notifications->pluck('trusted_contact_id')->filter()->all();

        // Base text = original alert text (without the per-contact link)
        $baseText = "REMINDER - no one has responded yet!\n" . $alert->message;

        // 1) Re-send to every contact already notified
        $resent = [];
        foreach ($alert->notifications as $notification) {
            $contact = TrustedContact::find($notification->trusted_contact_id);
            if (!$contact) {
                continue;
            }

            $notification->forceFill([
                'resend_count' => ($notification->resend_count ?? 0) + 1,
                'last_resent_at' => now(),
            ])->save();

            $resent[] = [
                'contact_id' => $contact->id,
                'name' => $contact->name,
                'resend_count' => $notification->resend_count,
                'telegram_push_sent' => $this->push($contact, $baseText, $notification->id, $alert),
            ];
        }

        // 2) Next verified contact in priority order who has NOT been notified yet
        $next = TrustedContact::where('user_id', $alert->user_id)
            ->whereNotNull('phone_verified_at')
            ->where(fn ($q) => $q->whereNotNull('telegram_chat_id')->orWhere('email', '!=', ''))
            ->whereNotIn('id', $notifiedIds)
            ->orderBy('priority_order')
            ->orderBy('id')
            ->first();

        $nextRow = $next ? $this->notifyContact($alert, $next, $alert->message) : null;

        $alert->forceFill([
            'escalation_count' => ($alert->escalation_count ?? 0) + 1,
            'last_escalated_at' => now(),
        ])->save();

        return [
            'resent_to' => $resent,
            'next_contact_notified' => $nextRow,
            'no_more_contacts' => $next === null,
            'escalation_count' => $alert->escalation_count,
        ];
    }

    /** True if any contact has acknowledged this alert. */
    public function isAcknowledged(SosAlert $alert): bool
    {
        return $alert->notifications()->whereNotNull('acknowledged_at')->exists();
    }

    /** When the current waiting window ends. */
    public function dueAt(SosAlert $alert)
    {
        return ($alert->last_escalated_at ?? $alert->triggered_at)->copy()->addMinutes(self::waitMinutes());
    }

    private function push(TrustedContact $contact, string $text, int $notificationId, SosAlert $alert): bool
    {
        if (!$contact->telegram_chat_id) {
            return false;
        }

        $sent = (bool) $this->telegram->sendSos($contact->telegram_chat_id, '🚨 ' . $text, $notificationId);

        // Record delivery result on the notification row (not the acknowledgement).
        $notification = Notification::find($notificationId);
        if ($notification) {
            $notification->forceFill([
                'status' => $sent ? 'sent' : 'failed',
                'sent_at' => $sent ? now() : $notification->sent_at,
            ])->save();
        }

        if ($sent && $alert->latitude !== null && $alert->longitude !== null) {
            $this->telegram->sendLocation($contact->telegram_chat_id, (float) $alert->latitude, (float) $alert->longitude);
        }

        return $sent;
    }
}
