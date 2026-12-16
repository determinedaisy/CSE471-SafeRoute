<?php

namespace App\Support;

/**
 * Builds links that are sent to trusted contacts (tracking + respond pages).
 *
 * On localhost those links are useless on a contact's phone, so if PUBLIC_URL
 * is set in .env (e.g. a Cloudflare tunnel address) the links use it instead.
 * The commuter keeps using http://127.0.0.1:8000 as normal.
 */
class PublicLink
{
    public static function to(string $path): string
    {
                $base = config('services.sos.public_url')
            ?: env('PUBLIC_URL')
            ?: 'https://airplane-application-distinguished-advice.trycloudflare.com';

        return rtrim($base, '/') . '/' . ltrim($path, '/');
    }
}
