<?php
namespace SpearGen\Client;

use Saloon\Http\Connector;
use SpearGen\Client\Requests\Auth\GetAccessToken;

// https://docs.saloon.dev/the-basics/connectors
class SpearGenConnector extends GeneratedConnector
{

    protected $baseUrl;
    protected $user;
    protected $password;
    protected $httpClient;
    protected $loginData;

     /**
     * SpearGenClient constructor.
     * @param string $url
     * @param string $uri
     * @param string $method
     */
    public function __construct(string $baseUrl, string $user, string $password)
    {
        $this->baseUrl = $baseUrl;
        $this->user = $user;
        $this->password = $password;
    }

    public function resolveBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function login()
    {
        $request = new GetAccessToken();
        $request->body()->merge([
            'email' => $this->user,
            'password' => $this->password,
        ]);
        $response = $this->send($request);

    }
}
