<?php
namespace SpearGen\Client;
use GuzzleHttp\Client as GuzzleClient;
use Sametsahindogan\GuzzleWrapper\Builder\ApiCallBuilder;

class SpearGenClient {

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
        $this->httpClient = new GuzzleClient();
    }

    public function httpClient() {
        return $this->httpClient;
    }

    public function builder()
    {
        $builder = new ApiCallBuilder($this->baseUrl, '', ApiCallBuilder::HTTP_GET);
        $builder->bearerToken($this->getAccessToken());
        return $builder;
    }

    public function getAccessToken() {
        return data_get($this->loginData ?: $this->login(), 'access_token');
    }

    public function login() {
        $builder = new ApiCallBuilder($this->baseUrl, '/api/v1/login', ApiCallBuilder::HTTP_POST);
        $response = $builder->body([
            'email' => $this->username,
            'password' => $this->password,
        ])->call();

        $this->loginData = json_decode($response->getBody()->getContents());
        return $this->loginData;
    }

}
