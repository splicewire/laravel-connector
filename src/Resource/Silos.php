<?php

namespace SpearGen\Client\Resource;

use Saloon\Contracts\Response;
use SpearGen\Client\Requests\Silos\ListSilos;
use SpearGen\Client\Resource;

class Silos extends Resource
{
	public function listSilos(): Response
	{
		return $this->connector->send(new ListSilos());
	}
}
