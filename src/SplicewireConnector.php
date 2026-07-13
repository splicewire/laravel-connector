<?php

namespace Splicewire\Client;

// use Saloon\Http\Connector;

use Carbon\Carbon;
use Illuminate\Contracts\Cache\Repository;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\RateLimitPlugin\Contracts\RateLimitStore;
use Saloon\RateLimitPlugin\Limit;
use Saloon\RateLimitPlugin\Stores\LaravelCacheStore;
use Saloon\RateLimitPlugin\Traits\HasRateLimits;
use Splicewire\Client\Requests\Auth\Login;

// https://docs.saloon.dev/the-basics/connectors
class SplicewireConnector extends GeneratedConnector
{
    use HasRateLimits;

    protected $httpClient;

    protected $loginData;

    /**
     * SplicewireClient constructor.
     *
     * @param  string  $url
     * @param  string  $uri
     * @param  string  $method
     */
    public function __construct(protected string $baseUrl, protected string $user, protected string $password, public Repository $cache, ?string $token = null)
    {
        if ($token) {
            $this->withTokenAuth($token);
        }
    }

    /**
     * Authenticate lazily before sending requests.
     */
    public function send(Request $request, ?MockClient $mockClient = null, ?callable $handleRetry = null): Response
    {
        $this->ensureAuthenticated();

        return parent::send($request, $mockClient, $handleRetry);
    }

    /**
     * Ensure the connector is authenticated, logging in if needed.
     */
    protected function ensureAuthenticated(): void
    {
        if ($this->getAuthenticator()) {
            return;
        }

        $login = $this->cache->remember(
            "$this->baseUrl:$this->user",
            Carbon::now()->addMinutes(120),
            fn () => $this->login()
        );

        $this->withTokenAuth(data_get($login, 'data.access_token'));
    }

    public function resolveBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function defaultConfig(): array
    {
        return [
            'verify' => false,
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

    public function login()
    {
        $request = new Login;
        $request->body()->merge([
            'email' => $this->user,
            'password' => $this->password,
        ]);
        $response = parent::send($request);

        return $response->json();
    }

    public function getStoredAuthToken(?string $user = null)
    {
        if (! $user) {
            $user = $this->user;
        }

        return $this->cache->get("$this->baseUrl:$user");
    }
}
