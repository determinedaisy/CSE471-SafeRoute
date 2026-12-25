<?php

// Report Verification: how confirmation requests work.
return [
    'confirmations_needed'   => (int) env('SAFETY_CONFIRMATIONS_NEEDED', 2),   // independent confirmations that verify a report
    'request_radius_m'       => 1000,   // ask people who were within this distance of the incident...
    'request_window_minutes' => 120,    // ...within this long before or after it
    'max_requests'           => 20,     // most people asked per report
    'ping_retention_hours'   => 48,     // location pings are deleted after this long
];
