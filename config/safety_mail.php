<?php

// Where Report Verification emails come from. Real values live in .env only, never in code.
return [
    'brevo_key'  => env('BREVO_API_KEY'),
    'from_email' => env('SAFETY_MAIL_FROM', env('MAIL_FROM_ADDRESS')),   // must be a sender you verified in Brevo
    'from_name'  => env('SAFETY_MAIL_FROM_NAME', 'SafeRoute'),
];
