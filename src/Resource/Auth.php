<?php

namespace SpearGen\Client\Resource;

use Saloon\Contracts\Response;
use SpearGen\Client\Requests\Auth\Login;
use SpearGen\Client\Resource;

class Auth extends Resource
{
	public function login(): Response
	{
		return $this->connector->send(new Login());
	}
}
