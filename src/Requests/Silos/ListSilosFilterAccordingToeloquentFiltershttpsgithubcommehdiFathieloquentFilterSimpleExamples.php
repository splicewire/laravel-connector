<?php

namespace SpearGen\Client\Requests\Silos;

use DateTime;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * listSilosFilterAccordingToeloquentFiltershttpsgithubcommehdiFathieloquentFilterSimpleExamples
 */
class ListSilosFilterAccordingToeloquentFiltershttpsgithubcommehdiFathieloquentFilterSimpleExamples extends Request
{
	protected Method $method = Method::GET;


	public function resolveEndpoint(): string
	{
		return "/api/v1/silos";
	}


	public function __construct()
	{
	}
}
