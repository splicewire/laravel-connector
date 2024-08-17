<?php
namespace Splicewire\Client;

// use Saloon\Http\Connector;
use Illuminate\Support\Facades\Cache;
use Saloon\RateLimitPlugin\Limit;
use Saloon\RateLimitPlugin\Traits\HasRateLimits;
use Splicewire\Client\Requests\Auth\Login;
use Saloon\RateLimitPlugin\Contracts\RateLimitStore;
use Saloon\RateLimitPlugin\Stores\LaravelCacheStore;

// https://docs.saloon.dev/the-basics/connectors
class SplicewireConnector extends GeneratedConnector
{
    use HasRateLimits;

    protected $baseUrl;
    protected $user;
    protected $password;
    protected $httpClient;
    protected $loginData;

     /**
     * SplicewireClient constructor.
     * @param string $url
     * @param string $uri
     * @param string $method
     */
    public function __construct(string $baseUrl, string $user, string $password)
    {
        $this->baseUrl = $baseUrl;
        $this->user = $user;
        $this->password = $password;

        $login = Cache::remember("$baseUrl:$user", now()->addMinutes(120), fn() => $this->login());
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
        return [
            'XDEBUG_SESSION_START' => 'SPLICEWIRECONNECTOR',
        ];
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
        return new LaravelCacheStore(Cache::store());
    }

    public function login()
    {
        $request = new Login();
        $request->body()->merge([
            'email' => $this->user,
            'password' => $this->password,
        ]);
        $response = $this->send($request);

        return $response->json();
    }
}
