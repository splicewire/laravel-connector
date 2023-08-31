<?php

namespace SpearGen\Client\Requests\Notion;

use DateTime;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * updateAFragment
 */
class UpdateAfragment extends Request
{
	protected Method $method = Method::PUT;


	public function resolveEndpoint(): string
	{
		return "/api/v1/notion/fragment";
	}


	public function __construct()
	{
	}
}
