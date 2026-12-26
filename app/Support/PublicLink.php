
<?php

namespace App\Support;

class PublicLink
{
    public static function to(string $path): string
    {
        $base = config('services.sos.public_url')
            ?: config('app.url');

        return rtrim($base, '/') . '/' . ltrim($path, '/');
    }
}
