<?php

namespace App\Console\Commands;

use App\Models\Notification;
use App\Models\SosAlert;
use App\Models\TrustedContact;
use App\Services\TelegramService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Run in its own terminal while demoing:  php artisan telegram:poll
 *
 * Handles two things coming back from Telegram:
 *  1. "/start <token>"  -> links a trusted contact's Telegram chat
 *  2. "ack:<id>:<response>" button -> records acknowledgement_response +
 *                          acknowledged_at (same as AcknowledgementController),
 *                          which the analytics already use for response time
 */
class TelegramPoll extends Command
{
    protected $signature = 'telegram:poll {--once : Process one batch and exit}';

    protected $description = 'Poll Telegram for contact linking and SOS acknowledgements';

    private const OFFSET_KEY = 'telegram_update_offset';

    public function handle(TelegramService $telegram): int
    {
        $this->info('Listening for Telegram updates... (Ctrl+C to stop)');

        do {
            $offset = (int) Cache::get(self::OFFSET_KEY, 0);

            foreach ($telegram->getUpdates($offset) as $update) {
                Cache::forever(self::OFFSET_KEY, $update['update_id'] + 1);

                try {
                    if (isset($update['message'])) {
                        $this->handleMessage($telegram, $update['message']);
                    } elseif (isset($update['callback_query'])) {
                        $this->handleCallback($telegram, $update['callback_query']);
                    }
                } catch (\Throwable $e) {
                    $this->error('Update ' . $update['update_id'] . ' failed: ' . $e->getMessage());
                    report($e);
                }
            }
        } while (!$this->option('once'));

        return self::SUCCESS;
    }

    private function handleMessage(TelegramService $telegram, array $message): void
    {
        $chatId = (string) $message['chat']['id'];
        $text = trim($message['text'] ?? '');

        if (!str_starts_with($text, '/start')) {
            $telegram->sendMessage($chatId, 'This bot only delivers SafeRoute SOS alerts. Ask your contact for a new link if you need to connect.');
            return;
        }

        $token = trim(substr($text, strlen('/start')));

        $contact = $token === '' ? null : TrustedContact::where('telegram_link_token_hash', hash('sha256', $token))
            ->where('telegram_link_expires_at', '>', now())
            ->first();

        if (!$contact) {
            $telegram->sendMessage($chatId, 'This SafeRoute link is invalid or has expired. Ask your contact to generate a new one.');
            return;
        }

        $contact->forceFill([
            'telegram_chat_id' => $chatId,
            'telegram_linked_at' => now(),
            'telegram_link_token_hash' => null,
            'telegram_link_expires_at' => null,
        ])->save();

        $ownerName = $contact->user?->name ?? 'a SafeRoute user';

        $telegram->sendMessage(
            $chatId,
            "✅ Connected!\n\nYou are now a trusted contact for {$ownerName} on SafeRoute. "
            . "If they trigger an SOS, you'll get an alert here with their message and location. "
            . "Tap a button under the alert to let them know you saw it."
        );

        $this->line("Linked contact #{$contact->id} ({$contact->name}) to chat {$chatId}");
    }

    private const RESPONSES = [
        'tracking' => "👀 I'm tracking you",
        'on_my_way' => "🏃 I'm on my way",
        'unable_to_help' => "❌ Can't help",
        // older buttons, still accepted
        'received' => '👀 Received',
        'responding' => '🏃 Responding',
    ];

    /**
     * Same rules as AcknowledgementController::store():
     * one response per notification, only while the alert is active and unresolved.
     */
    private function handleCallback(TelegramService $telegram, array $callback): void
    {
        $chatId = (string) ($callback['message']['chat']['id'] ?? '');
        $messageId = $callback['message']['message_id'] ?? null;
        $parts = explode(':', $callback['data'] ?? '');

        if (count($parts) !== 3 || $parts[0] !== 'ack' || !isset(self::RESPONSES[$parts[2]])) {
            $telegram->answerCallback($callback['id'], 'You have already responded to this alert.');
            return;
        }

        [, $notificationId, $response] = $parts;

        $result = DB::transaction(function () use ($notificationId, $response, $chatId) {
            $notification = Notification::query()->lockForUpdate()->find((int) $notificationId);
            $contact = $notification ? TrustedContact::find($notification->trusted_contact_id) : null;

            // Only the contact the SOS was sent to may answer it.
            if (!$notification || !$contact || (string) $contact->telegram_chat_id !== $chatId) {
                return ['state' => 'invalid'];
            }

            $alert = SosAlert::query()->whereKey($notification->sos_alert_id)->lockForUpdate()->first();

            if ($notification->acknowledged_at !== null || $notification->acknowledgement_response !== null) {
                return ['state' => 'already_responded', 'notification' => $notification, 'alert' => $alert, 'contact' => $contact];
            }

            if (!$alert || $alert->status !== 'active' || $alert->resolved_at !== null) {
                return ['state' => 'closed'];
            }

            $notification->acknowledgement_response = $response;
            $notification->acknowledged_at = now();
            $notification->save();

            return ['state' => 'success', 'notification' => $notification, 'alert' => $alert, 'contact' => $contact];
        });

        if ($result['state'] === 'invalid') {
            $telegram->answerCallback($callback['id'], 'This alert could not be found.');
            return;
        }

        if ($result['state'] === 'closed') {
            $telegram->answerCallback($callback['id'], 'This SOS alert has already been closed.');
            if ($messageId) {
                $telegram->markButtonDone($chatId, $messageId, 'Alert closed');
            }
            return;
        }

        $notification = $result['notification'];
        $alert = $result['alert'];
        $seconds = $alert?->triggered_at
            ? (int) $alert->triggered_at->diffInSeconds($notification->acknowledged_at, true)
            : null;

        $label = (self::RESPONSES[$notification->acknowledgement_response] ?? '✅ Acknowledged')
            . ' · ' . $notification->acknowledged_at->format('g:i A')
            . ($seconds !== null ? " ({$seconds}s)" : '');

        $telegram->answerCallback(
            $callback['id'],
            $result['state'] === 'success' ? 'Thanks! SafeRoute has logged your response.' : 'You have already responded to this alert.'
        );

        if ($messageId) {
            $telegram->markButtonDone($chatId, $messageId, $label);
        }

        if ($result['state'] === 'success') {
            $this->line("Notification #{$notification->id}: {$result['contact']->name} -> {$response}" . ($seconds !== null ? " after {$seconds}s" : ''));
        }
    }
}
