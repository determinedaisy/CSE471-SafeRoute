<?php

return [
    'routing_key' => env('ORS_API_KEY') ?: env('OPENROUTESERVICE_API_KEY'),
    'tile_url' => env('SAFEROUTE_TILE_URL', 'https://tile.openstreetmap.org/{z}/{x}/{y}.png'),
    'tile_attribution' => env('SAFEROUTE_TILE_ATTRIBUTION', '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap contributors</a>'),
    // Browser-facing host/port may differ from Laravel's internal Reverb endpoint.
    'ws_host' => env('SAFEROUTE_WS_HOST'),
    'ws_port' => env('SAFEROUTE_WS_PORT'),
    'ws_scheme' => env('SAFEROUTE_WS_SCHEME'),
];
