<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Auth\Login;
use Splicewire\Client\Resource;

class Auth extends Resource
{
    public function login(): Response
    {
        return $this->connector->send(new Login);
    }
}
