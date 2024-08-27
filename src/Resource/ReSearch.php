<?php

namespace Splicewire\Client\Resource;

use Saloon\Contracts\Response;
use Splicewire\Client\Requests\ReSearch\WebSearch;
use Splicewire\Client\Resource;

class ReSearch extends Resource
{
	public function webSearch(): Response
	{
		return $this->connector->send(new WebSearch());
	}
}
