<?php

namespace App\Safety\Notifications;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

// MAIL: the one place where Report Verification emails leave the app.
//
// If BREVO_API_KEY is set in .env, mail goes through Brevo's web API over HTTPS (port 443), which works on
// networks that block the normal email ports. Otherwise it uses Laravel's own mailer (MAIL_MAILER in .env).
// Sending never throws: a mail problem is logged and send() returns false, so verification keeps working.
class SafetyMailer
{
    public function send(string $to, string $subject, string $html, ?string $text = null): bool
    {
        try {
            $cfg = config('safety_mail');

            if (! filter_var($to, FILTER_VALIDATE_EMAIL)) {
                Log::warning('Safety email skipped: invalid recipient address.');

                return false;
            }

            if (! empty($cfg['brevo_key'])) {
                return $this->viaBrevo($cfg, $to, $subject, $html, $text);
            }

            Mail::html($html, fn ($m) => $m->to($to)->subject($subject));

            return true;
        } catch (Throwable $e) {
            Log::warning("Safety email to {$to} failed: " . $e->getMessage());

            return false;
        }
    }

    private function viaBrevo(array $cfg, string $to, string $subject, string $html, ?string $text): bool
    {
        if (empty($cfg['from_email'])) {
            Log::warning('Safety email not sent: SAFETY_MAIL_FROM is not set in .env.');

            return false;
        }

        $body = [
            'sender'      => ['name' => $cfg['from_name'], 'email' => $cfg['from_email']],
            'to'          => [['email' => $to]],
            'subject'     => $subject,
            'htmlContent' => $html,
        ];
        if ($text) {
            $body['textContent'] = $text;
        }

        $response = Http::timeout(15)
            ->withHeaders(['api-key' => $cfg['brevo_key'], 'accept' => 'application/json'])
            ->post('https://api.brevo.com/v3/smtp/email', $body);

        if ($response->failed()) {
            Log::warning("Safety email to {$to} failed (Brevo {$response->status()}): " . $response->body());

            return false;
        }

        return true;
    }
}
