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

    // Report Verification: who may report, and how reporters earn points and badges.
    'verification' => [
        'min_account_age_days' => (int) env('SAFETY_MIN_ACCOUNT_AGE_DAYS', 2),   // set 0 in .env to skip the wait while testing
        'exempt_roles'         => ['admin'],
        'top_n'                => 5,                                              // only the top N reporters hold badges / verify instantly
        'points'               => ['report_verified' => 50, 'confirmation_given' => 10],
        'badge_tiers'          => ['gold' => 1500, 'silver' => 1000, 'bronze' => 500],   // highest first
        'suspension'           => ['strikes' => 3, 'days' => 7],                  // used when admins mark reports as false
    ],
];
