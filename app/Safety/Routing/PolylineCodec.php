<?php

namespace App\Safety\Routing;

// Decodes Google's encoded polyline format into [lat, lng] pairs.
class PolylineCodec
{
    /** @return array<int, array{0: float, 1: float}> */
    public static function decode(string $encoded): array
    {
        $points = [];
        $index = 0;
        $length = strlen($encoded);
        $lat = 0;
        $lng = 0;

        while ($index < $length) {
            foreach ([0, 1] as $axis) {
                $shift = 0;
                $result = 0;
                do {
                    if ($index >= $length) {
                        break 3;   // truncated input: stop with what we have
                    }
                    $byte = ord($encoded[$index++]) - 63;
                    $result |= ($byte & 0x1f) << $shift;
                    $shift += 5;
                } while ($byte >= 0x20);

                $delta = ($result & 1) ? ~($result >> 1) : ($result >> 1);
                if ($axis === 0) {
                    $lat += $delta;
                } else {
                    $lng += $delta;
                }
            }
            $points[] = [$lat / 1e5, $lng / 1e5];
        }

        return $points;
    }
}
