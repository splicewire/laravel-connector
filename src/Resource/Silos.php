<?php

namespace SpearGen\Client\Resource;

use Saloon\Contracts\Response;
use SpearGen\Client\Requests\Silos\ListSilosFilterAccordingToeloquentFiltershttpsgithubcommehdiFathieloquentFilterSimpleExamples;
use SpearGen\Client\Resource;

class Silos extends Resource
{
	public function listSilosFilterAccordingToeloquentFiltershttpsgithubcommehdiFathieloquentFilterSimpleExamples(
	): Response
	{
		return $this->connector->send(new ListSilosFilterAccordingToeloquentFiltershttpsgithubcommehdiFathieloquentFilterSimpleExamples());
	}
}
