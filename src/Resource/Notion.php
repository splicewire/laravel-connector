<?php

namespace SpearGen\Client\Resource;

use Saloon\Contracts\Response;
use SpearGen\Client\Requests\Notion\CreateAfragment;
use SpearGen\Client\Requests\Notion\UpdateAfragment;
use SpearGen\Client\Resource;

class Notion extends Resource
{
	public function updateAfragment(): Response
	{
		return $this->connector->send(new UpdateAfragment());
	}


	public function createAfragment(): Response
	{
		return $this->connector->send(new CreateAfragment());
	}
}
