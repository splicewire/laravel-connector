<?php

namespace Splicewire\Client\Requests\Fragments;

use DateTime;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * listFragments
 *
 * Refer to [eloquent-filter documentation](https://github.com/mehdi-fathi/eloquent-filter) for
 * filtering parameters.
 */
class ListFragments extends Request
{
	protected Method $method = Method::GET;


	public function resolveEndpoint(): string
	{
		return "/api/v1/fragments";
	}


	public function __construct()
	{
	}
}
