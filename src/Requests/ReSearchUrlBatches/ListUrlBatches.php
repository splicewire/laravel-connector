<?php

namespace Splicewire\Client\Requests\ReSearchUrlBatches;

use DateTime;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * listUrlBatches
 *
 * Filter according to
 * [eloquent-filters](https://github.com/mehdi-fathi/eloquent-filter#Simple-Examples)
 */
class ListUrlBatches extends Request
{
	protected Method $method = Method::GET;


	public function resolveEndpoint(): string
	{
		return "/api/v1/research/url-batches";
	}


	public function __construct()
	{
	}
}
