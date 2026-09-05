<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Auth\Login;
use Splicewire\Client\Requests\Auth\PollDeviceToken;
use Splicewire\Client\Requests\Auth\RequestDeviceCode;
use Splicewire\Client\Resource;

class Auth extends Resource
{
    public function requestDeviceCode(?string $label = null): Response
    {
        return $this->connector->send(new RequestDeviceCode($label));
    }

    public function pollDeviceToken(string $deviceCode): Response
    {
        return $this->connector->send(new PollDeviceToken($deviceCode, 'urn:ietf:params:oauth:grant-type:device_code'));
    }

    public function login(array $credentials = []): Response
    {
        return $this->connector->send(new Login($credentials));
    }
}
