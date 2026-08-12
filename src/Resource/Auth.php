<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Auth\Login;
use Splicewire\Client\Requests\Auth\PollDeviceToken;
use Splicewire\Client\Requests\Auth\RequestDeviceCode;
use Splicewire\Client\Resource;

class Auth extends Resource
{
    public function login(): Response
    {
        return $this->connector->send(new Login);
    }

    /**
     * RFC 8628 §3.1 — the device-authorization-grant pairing flow's first leg
     * (`splicewire:connect`). Unauthenticated: the connector this resource hangs off is
     * constructed with no token yet.
     */
    public function requestDeviceCode(string $label): Response
    {
        return $this->connector->send(new RequestDeviceCode($label));
    }

    /** RFC 8628 §3.4 — poll once for the outcome of a previously-issued device code. */
    public function pollDeviceToken(string $deviceCode): Response
    {
        return $this->connector->send(new PollDeviceToken($deviceCode));
    }
}
