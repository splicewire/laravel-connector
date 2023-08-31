<?php

namespace SpearGen\Client\Resource;

use Saloon\Contracts\Response;
use SpearGen\Client\Requests\Models\ListModels;
use SpearGen\Client\Resource;

class Models extends Resource
{
	public function listModels(): Response
	{
		return $this->connector->send(new ListModels());
	}
}
