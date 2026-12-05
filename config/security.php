<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Content Security Policy
    |--------------------------------------------------------------------------
    |
    | The policy is built in App\Http\Middleware\SecurityHeaders. Inline
    | scripts and styles need the per-request nonce: nonce="{{ Vite::cspNonce() }}".
    | Set CSP_REPORT_ONLY=true to try a change without blocking anything, and
    | CSP_REPORT_URI to collect violation reports.
    |
    */

    'csp' => [
        'enabled' => (bool) env('CSP_ENABLED', true),
        'report_only' => (bool) env('CSP_REPORT_ONLY', false),
        'report_uri' => env('CSP_REPORT_URI'),
    ],

    /*
    | Strict-Transport-Security max-age in seconds (sent over HTTPS only).
    */
    'hsts_max_age' => (int) env('HSTS_MAX_AGE', 31536000),

];
