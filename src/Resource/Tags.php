<?php

namespace SpearGen\Client\Resource;

use Saloon\Contracts\Response;
use SpearGen\Client\Requests\Tags\ListTags;
use SpearGen\Client\Resource;

class Tags extends Resource
{
	public function listTags(): Response
	{
		return $this->connector->send(new ListTags());
	}
}
