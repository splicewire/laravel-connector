<?php

namespace Splicewire\Client;

use Illuminate\Contracts\Cache\Repository;
use Saloon\RateLimitPlugin\Contracts\RateLimitStore;
use Saloon\RateLimitPlugin\Limit;
use Saloon\RateLimitPlugin\Stores\LaravelCacheStore;
use Saloon\RateLimitPlugin\Traits\HasRateLimits;

// https://docs.saloon.dev/the-basics/connectors
class SplicewireConnector extends GeneratedConnector
{
    use HasRateLimits;

    /**
     * Token-only connector.
     *
     * Construct with a base URL and a pre-minted Personal Access Token; the
     * connector bears that token on every request. There is no password path and
     * no login round-trip — the first call goes straight out with the bearer.
     * The PAT is obtained through the first-party UI's Tokens page (the GitHub-PAT
     * model); a human's password never leaves the browser. See ADR-0108.
     */
    public function __construct(protected string $baseUrl, ?string $token, public Repository $cache)
    {
        if ($token) {
            $this->withTokenAuth($token);
        }
    }

    public function resolveBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function defaultConfig(): array
    {
        return [
            // TLS verification defaults by posture (fail-closed-guards ticket 03, A6-6): production
            // verifies — the old unconditional `false` shipped TLS-off to all 13 declaring consumers —
            // while every non-production host (the `.test` fleet, self-signed Herd certs) keeps the
            // old behavior byte-for-byte. Posture reads APP_ENV via env(), not app(): this class is
            // also constructed in harnesses with no booted container, and env() is already this
            // method's idiom. Override either way with SPLICEWIRE_HTTP_VERIFY; the recorded
            // end-state flips the default to always-true once fleet envs carry the key.
            'verify' => filter_var(
                env('SPLICEWIRE_HTTP_VERIFY', env('APP_ENV') === 'production'),
                FILTER_VALIDATE_BOOL,
            ),
            // Generation is synchronous and can fan out into many LLM calls (a model-decided,
            // multi-section article with embeds), so the request can legitimately run well past
            // Saloon's 30s default. Allow a long ceiling; override via SPLICEWIRE_HTTP_TIMEOUT.
            'timeout' => (int) env('SPLICEWIRE_HTTP_TIMEOUT', 180),
            'connect_timeout' => 10,
        ];
    }

    protected function defaultHeaders(): array
    {
        return [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }

    protected function defaultQuery(): array
    {
        // Only trigger a platform-side Xdebug session when explicitly debugging. Sending it on every
        // call forces Xdebug on the platform (and stalls when no debugger is listening), which made
        // multi-call generation time out. Opt in via SPLICEWIRE_XDEBUG=1.
        if (filter_var(env('SPLICEWIRE_XDEBUG', false), FILTER_VALIDATE_BOOL)) {
            return ['XDEBUG_SESSION_START' => 'SPLICEWIRECONNECTOR'];
        }

        return [];
    }

    protected function resolveLimits(): array
    {
        return [
            Limit::allow(500)->everyMinute(),
            Limit::allow(5000)->everyDay(),
        ];
    }

    protected function resolveRateLimitStore(): RateLimitStore
    {
        return new LaravelCacheStore($this->cache);
    }

    public function enableRateLimiting($bool = true)
    {
        $this->rateLimitingEnabled = $bool;
    }
}
