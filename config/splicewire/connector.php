<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Splicewire Antenna Seam
    |--------------------------------------------------------------------------
    |
    | Canonical configuration for a Splicewire "antenna" app. An antenna drives
    | a Splicewire tenant API (subdomain = tenant, `auth:sanctum` bearer token,
    | requests at their tier and host roots) to run the Studio + Compositions lifecycle, and answers
    | an INBOUND grounding/publish webhook the platform calls back into.
    |
    | This namespace (`config('splicewire.connector.*')`) is the canonical and
    | ONLY source. It is a package sub-key of the product root, matching every
    | other splicewire package (`splicewire.composition`, `splicewire.knowledge`,
    | …) — the six keys below used to sit on the root itself, in a namespace
    | sites also add their own keys to.
    |
    | The legacy `services.splicewire.*` fallback is GONE. The env vars each key
    | reads below are unchanged, so a host configured by env needs no edit; a
    | host that had published `config/splicewire.php` moves its connector keys
    | into `config/splicewire/connector.php` and leaves its own keys behind.
    |
    */

    // Base URL of the tenant API, e.g. https://{tenant}.app.splicewire.test
    'base_url' => env('SPLICEWIRE_BASE_URL'),

    // Pre-issued tenant sanctum bearer token (outbound auth).
    'token' => env('SPLICEWIRE_TOKEN'),

    // Outbound TLS verification override. Unset, blank or unparseable: verify in production, keep the old
    // `false` elsewhere. Only an explicit boolean (true/false, 1/0, on/off, yes/no) overrides either way.
    'http_verify' => env('SPLICEWIRE_HTTP_VERIFY'),

    // The Splicewire site/tenant this antenna is bound to.
    'site_id' => env('SPLICEWIRE_SITE_ID'),

    // Shared secret the inbound grounding/publish webhook is verified against
    // (Splicewire sends it as a bearer token; verify with hash_equals).
    'webhook_secret' => env('SPLICEWIRE_WEBHOOK_SECRET'),

    // Master switch — antennas short-circuit while this is false (the default).
    'enabled' => env('SPLICEWIRE_ENABLED', false),

    // Outbound request ceiling, in seconds. Generation is synchronous and can fan out into many LLM calls, so a
    // request can legitimately run well past Saloon's 30 s default.
    'http_timeout' => (int) env('SPLICEWIRE_HTTP_TIMEOUT', 180),

    // Opt in to a platform-side Xdebug session on every call (XDEBUG_SESSION_START). Off by default: sending it
    // always forces Xdebug on the platform and stalls when no debugger is listening.
    'xdebug' => filter_var(env('SPLICEWIRE_XDEBUG', false), FILTER_VALIDATE_BOOL),

    /*
    |--------------------------------------------------------------------------
    | Device-authorization-grant pairing (RFC 8628)
    |--------------------------------------------------------------------------
    |
    | `splicewire:connect` requests a device code from Splicewire's CENTRAL
    | (landlord) host — never a tenant subdomain — since device-code issuance
    | and the browser approval screen are unauthenticated/session-authed
    | central concerns, resolved before this site has a token at all. Falls
    | back to `base_url` (with any tenant subdomain stripped is the operator's
    | job, not ours) only for a single-domain/local setup where central and
    | tenant coincide.
    */
    'device_flow' => [
        'central_url' => env('SPLICEWIRE_CENTRAL_URL'),

        // Hard client-side polling ceiling in seconds, mirroring (never exceeding) the
        // server's own device-code `expires_in`. The server's expiry is authoritative;
        // this just stops the command from hanging forever if a response is malformed.
        'poll_timeout' => (int) env('SPLICEWIRE_DEVICE_FLOW_TIMEOUT', 600),
    ],

];
