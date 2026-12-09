<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class FirebaseTokenService
{
    public function verify(string $token): ?array
    {
        $parts = explode('.', $token);

        if (count($parts) !== 3) {
            return null;
        }

        [$encodedHeader, $encodedPayload, $encodedSignature] = $parts;

        $header = $this->decodeJson($encodedHeader);
        $payload = $this->decodeJson($encodedPayload);

        if (!$header || !$payload) {
            return null;
        }

        if (($header['alg'] ?? null) !== 'RS256') {
            return null;
        }

        $kid = $header['kid'] ?? null;

        if (!$kid || !is_string($kid)) {
            return null;
        }

        $projectId = config('services.firebase.project_id');

        if (!$projectId) {
            return null;
        }

        $keys = Cache::remember(
            'firebase_public_keys',
            now()->addHour(),
            function () {
                $response = Http::timeout(10)->get(
                    'https://www.googleapis.com/robot/v1/metadata/x509/securetoken@system.gserviceaccount.com'
                );

                return $response->successful()
                    ? $response->json()
                    : [];
            }
        );

        $certificate = $keys[$kid] ?? null;

        if (!$certificate) {
            return null;
        }

        $publicKey = openssl_pkey_get_public($certificate);

        if (!$publicKey) {
            return null;
        }

        $signature = $this->decodeBase64($encodedSignature);

        if ($signature === null) {
            return null;
        }

        $signedContent = $encodedHeader . '.' . $encodedPayload;

        $verified = openssl_verify(
            $signedContent,
            $signature,
            $publicKey,
            OPENSSL_ALGO_SHA256
        );

        if ($verified !== 1) {
            return null;
        }

        $now = time();

        // Validate Firebase project audience.
        if (($payload['aud'] ?? null) !== $projectId) {
            return null;
        }

        // Validate Firebase issuer.
        if (($payload['iss'] ?? null) !==
            "https://securetoken.google.com/{$projectId}") {
            return null;
        }

        // Validate Firebase user ID.
        if (
            empty($payload['sub']) ||
            !is_string($payload['sub']) ||
            strlen($payload['sub']) > 128
        ) {
            return null;
        }

        // Validate token timestamps.
        if (
            !isset($payload['exp'], $payload['iat'], $payload['auth_time']) ||
            !is_numeric($payload['exp']) ||
            !is_numeric($payload['iat']) ||
            !is_numeric($payload['auth_time'])
        ) {
            return null;
        }

        if (
            $payload['exp'] < $now - 60 ||
            $payload['iat'] > $now + 60 ||
            $payload['auth_time'] > $now + 60
        ) {
            return null;
        }

        // Ensure the token contains a verified phone number.
        if (
            empty($payload['phone_number']) ||
            !is_string($payload['phone_number'])
        ) {
            return null;
        }

        // Ensure authentication happened through phone provider.
        if (
            ($payload['firebase']['sign_in_provider'] ?? null) !== 'phone'
        ) {
            return null;
        }

        return $payload;
    }

    private function decodeJson(string $value): ?array
    {
        $decoded = $this->decodeBase64($value);

        if ($decoded === null) {
            return null;
        }

        $result = json_decode($decoded, true);

        return is_array($result) ? $result : null;
    }

    private function decodeBase64(string $value): ?string
    {
        $value = strtr($value, '-_', '+/');
        $value .= str_repeat('=', (4 - strlen($value) % 4) % 4);

        $decoded = base64_decode($value, true);

        return $decoded === false ? null : $decoded;
    }
}
