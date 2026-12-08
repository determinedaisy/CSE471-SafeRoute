<?php

// Keys live in .env (never commit them). Read through config() so they work when config is cached.
return [
    'gemini_key'   => env('GEMINI_API_KEY'),
    'gemini_model' => env('GEMINI_MODEL', 'gemini-3.5-flash'),
    'ors_key'      => env('ORS_API_KEY'),
];
