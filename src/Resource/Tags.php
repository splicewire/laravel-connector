<?php

namespace Splicewire\Client\Resource;

use Saloon\Contracts\Response;
use Splicewire\Client\Requests\Tags\ListTags;
use Splicewire\Client\Resource;

class Tags extends Resource
{
	public function listTags(): Response
	{
		return $this->connector->send(new ListTags());
	}
}
