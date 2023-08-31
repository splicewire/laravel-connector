<?php

namespace SpearGen\Client\Resource;

use Saloon\Contracts\Response;
use SpearGen\Client\Requests\Auth\GetAccessToken;
use SpearGen\Client\Resource;

class Auth extends Resource
{
	public function getAccessToken(): Response
	{
		return $this->connector->send(new GetAccessToken());
	}
}
