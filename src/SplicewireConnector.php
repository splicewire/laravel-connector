<?php

namespace Splicewire\Client;

use Illuminate\Container\Container;
use Illuminate\Contracts\Cache\Repository;
use InvalidArgumentException;
use LogicException;
use Saloon\Contracts\Authenticator;
use Saloon\RateLimitPlugin\Contracts\RateLimitStore;
use Saloon\RateLimitPlugin\Limit;
use Saloon\RateLimitPlugin\Stores\LaravelCacheStore;
use Saloon\RateLimitPlugin\Traits\HasRateLimits;

// https://docs.saloon.dev/the-basics/connectors
class SplicewireConnector extends GeneratedConnector
{
    use HasRateLimits;

    /** The header a guest-only request carries its platform guest token in. */
    public const GUEST_TOKEN_HEADER = 'X-Guest-Token';

    /** Set only by {@see guest()}: this instance speaks as a guest link and can never carry a bearer. */
    protected bool $guestOnly = false;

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

    /**
     * Guest-only connector: a second instance that speaks as a platform guest link (ADR-0031), never as the satellite.
     *
     * It is built with a null token, so no `Authorization` bearer is installed, and every call carries the link in
     * `X-Guest-Token` and nothing else. Keep it separate from the service connector: with a bearer present the platform
     * unions the service principal's authority with the link, so an expired or revoked link stops refusing and the
     * write is attributed to the service principal instead of the guest. For the same reason the guest header is never
     * added to a service connector, and this instance refuses any authenticator.
     *
     * `$tenantBaseUrl` is the tenant's own host (`https://{tenant}.app.splicewire.test`): with no bearer the platform
     * resolves the tenant from the subdomain, so a central base URL cannot reach the guest leg.
     */
    public static function guest(string $tenantBaseUrl, string $guestToken, Repository $cache): static
    {
        if (trim($guestToken) === '') {
            throw new InvalidArgumentException('A guest-only connector needs a guest token.');
        }

        $connector = new static($tenantBaseUrl, null, $cache);
        $connector->guestOnly = true;
        $connector->headers()->add(self::GUEST_TOKEN_HEADER, $guestToken);

        return $connector;
    }

    public function isGuestOnly(): bool
    {
        return $this->guestOnly;
    }

    public function authenticate(Authenticator $authenticator): static
    {
        if ($this->guestOnly) {
            throw new LogicException('A guest-only connector never carries a bearer: the platform would union it with the guest link.');
        }

        return parent::authenticate($authenticator);
    }

    public function resolveBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function defaultConfig(): array
    {
        return [
            // TLS verification by posture (fail-closed-guards ticket 03, A6-6): the old unconditional
            // `false` shipped TLS-off to all 13 declaring consumers. See verifiesTls().
            'verify' => static::verifiesTls(
                static::setting('app.env'),
                static::setting('splicewire.connector.http_verify'),
            ),
            // Generation is synchronous and can fan out into many LLM calls (a model-decided,
            // multi-section article with embeds), so the request can legitimately run well past
            // Saloon's 30s default. Allow a long ceiling: `splicewire.connector.http_timeout`.
            'timeout' => (int) static::setting('splicewire.connector.http_timeout', 180),
            'connect_timeout' => 10,
        ];
    }

    /**
     * Whether outbound TLS is verified. Production verifies; every other environment keeps the old `false` (the `.test`
     * fleet's self-signed Herd certs). Only an explicit boolean override changes that (true/false, 1/0, on/off, yes/no).
     * A blank, whitespace-only or unparseable override falls back to the posture, so an emptied or mistyped
     * SPLICEWIRE_HTTP_VERIFY can never switch verification off in production. The recorded end-state flips the default
     * to always-true once fleet envs carry the key.
     */
    protected static function verifiesTls(mixed $environment, mixed $override): bool
    {
        $posture = $environment === 'production';

        if (is_bool($override)) {
            return $override;
        }

        if (! is_scalar($override) || trim((string) $override) === '') {
            return $posture;
        }

        return filter_var(trim((string) $override), FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE) ?? $posture;
    }

    /**
     * A setting from the booted container's config, which survives `config:cache`. env() is read only in
     * `config/splicewire/connector.php` (env-inventory 03): under `config:cache` an env() call anywhere else reads null
     * and takes a production host for a non-production one. A harness with no booted container gets `$default`, the
     * same value an unset key gives: TLS by non-production posture (off), the 180 s ceiling, no Xdebug. The old env()
     * fallback for that case is gone; a harness that needs a value binds a `config` repository on the container.
     */
    protected static function setting(string $config, mixed $default = null): mixed
    {
        if (class_exists(Container::class) && Container::getInstance()->bound('config')) {
            return Container::getInstance()->make('config')->get($config, $default);
        }

        return $default;
    }

    /**
     * No connector-wide Content-Type: each request's body trait (HasJsonBody, HasMultipartBody) sets its own, and saloon
     * merges these headers over it, so a default here relabelled every multipart upload as JSON (the platform then
     * answered `fragments()->attach()` with 422 "The file field is required.").
     */
    protected function defaultHeaders(): array
    {
        return [
            'Accept' => 'application/json',
        ];
    }

    protected function defaultQuery(): array
    {
        // Only trigger a platform-side Xdebug session when explicitly debugging. Sending it on every
        // call forces Xdebug on the platform (and stalls when no debugger is listening), which made
        // multi-call generation time out. Opt in via `splicewire.connector.xdebug` (SPLICEWIRE_XDEBUG=1).
        if (filter_var(static::setting('splicewire.connector.xdebug', false), FILTER_VALIDATE_BOOL)) {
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
