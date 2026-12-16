<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Thin wrapper around the Telegram Bot API (external API).
 * Docs: https://core.telegram.org/bots/api
 *
 * Every call is an OUTGOING request from Laravel to api.telegram.org,
 * so this works on localhost with no public URL or tunnel.
 */
class TelegramService
{
    private function url(string $method): string
    {
        return 'https://api.telegram.org/bot' . config('services.telegram.bot_token') . '/' . $method;
    }

    /**
     * Call a Bot API method. Returns the "result" field, or null on failure.
     */
    public function call(string $method, array $params = [], int $timeout = 15): mixed
    {
        try {
            $response = Http::timeout($timeout)
                ->asJson()
                ->post($this->url($method), $params);

            if (!$response->successful() || !$response->json('ok')) {
                Log::warning('Telegram API error', [
                    'method' => $method,
                    'status' => $response->status(),
                    'description' => $response->json('description'),
                ]);

                return null;
            }

            return $response->json('result');
        } catch (\Throwable $e) {
            Log::error('Telegram API request failed', [
                'method' => $method,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Deep link the trusted contact taps to connect their Telegram.
     */
    public function deepLink(string $token): string
    {
        return 'https://t.me/' . config('services.telegram.bot_username') . '?start=' . $token;
    }

    public function sendMessage(string|int $chatId, string $text, ?array $replyMarkup = null): ?array
    {
        $params = [
            'chat_id' => $chatId,
            'text' => $text,
            'disable_web_page_preview' => true,
        ];

        if ($replyMarkup) {
            $params['reply_markup'] = $replyMarkup;
        }

        return $this->call('sendMessage', $params);
    }

    public function sendLocation(string|int $chatId, float $latitude, float $longitude): ?array
    {
        return $this->call('sendLocation', [
            'chat_id' => $chatId,
            'latitude' => $latitude,
            'longitude' => $longitude,
        ]);
    }

    /**
     * Sends the SOS with the same three choices as the web acknowledgement page.
     * callback_data = "ack:<notification id>:<response>"
     */
    public function sendSos(string|int $chatId, string $text, int $notificationId): ?array
    {
        return $this->sendMessage($chatId, $text, [
            'inline_keyboard' => [
                [
                    ['text' => "👀 I'm tracking you", 'callback_data' => "ack:{$notificationId}:tracking"],
                    ['text' => "🏃 I'm on my way", 'callback_data' => "ack:{$notificationId}:on_my_way"],
                ],
                [
                    ['text' => "❌ Can't help right now", 'callback_data' => "ack:{$notificationId}:unable_to_help"],
                ],
            ],
        ]);
    }

    public function answerCallback(string $callbackQueryId, string $text): void
    {
        $this->call('answerCallbackQuery', [
            'callback_query_id' => $callbackQueryId,
            'text' => $text,
        ]);
    }

    /**
     * Replace the button under a sent SOS with a plain "Acknowledged" label.
     */
    public function markButtonDone(string|int $chatId, int $messageId, string $label): void
    {
        $this->call('editMessageReplyMarkup', [
            'chat_id' => $chatId,
            'message_id' => $messageId,
            'reply_markup' => [
                'inline_keyboard' => [[
                    ['text' => $label, 'callback_data' => 'noop'],
                ]],
            ],
        ]);
    }

    /**
     * Long-poll for new updates (messages and button taps).
     */
    public function getUpdates(int $offset, int $timeout = 25): array
    {
        return $this->call('getUpdates', [
            'offset' => $offset,
            'timeout' => $timeout,
            'allowed_updates' => ['message', 'callback_query'],
        ], $timeout + 10) ?? [];
    }
}
