<?php

// Keys live in .env (never commit them). Read through config() so they work when config is cached.
return [
    'gemini_key'   => env('GEMINI_API_KEY'),
    'gemini_model' => env('GEMINI_MODEL', 'gemini-3.5-flash'),
    'ors_key'      => env('ORS_API_KEY'),

    // Safer Routes: how a route is scored against verified reports.
    'routing' => [
        'corridor_m'      => 150,                      // reports within this many metres of the route count
        'risk_scale'      => 20,                       // bigger = scores drop more slowly as risk grows
        'time_weights'    => [120 => 1.5, 300 => 1.0], // report within 2h of travel time counts x1.5, within 5h x1.0
        'time_weight_far' => 0.5,                      // reports from the opposite part of the day
    ],
];
