<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Splicewire Antenna Seam
    |--------------------------------------------------------------------------
    |
    | Canonical configuration for a Splicewire "antenna" app. An antenna drives
    | a Splicewire tenant API (subdomain = tenant, `auth:sanctum` bearer token,
    | `api/v1` prefix) to run the Studio + Compositions lifecycle, and answers
    | an INBOUND grounding/publish webhook the platform calls back into.
    |
    | This namespace (`config('splicewire.*')`) is the canonical source. The
    | service provider keeps backward-compatibility with the older
    | `services.splicewire.*` keys, but prefers these.
    |
    */

    // Base URL of the tenant API, e.g. https://{tenant}.app.splicewire.test
    'base_url' => env('SPLICEWIRE_BASE_URL'),

    // Pre-issued tenant sanctum bearer token (outbound auth).
    'token' => env('SPLICEWIRE_TOKEN'),

    // The Splicewire site/tenant this antenna is bound to.
    'site_id' => env('SPLICEWIRE_SITE_ID'),

    // Shared secret the inbound grounding/publish webhook is verified against
    // (Splicewire sends it as a bearer token; verify with hash_equals).
    'webhook_secret' => env('SPLICEWIRE_WEBHOOK_SECRET'),

    // Master switch — antennas short-circuit while this is false (the default).
    'enabled' => env('SPLICEWIRE_ENABLED', false),

];
