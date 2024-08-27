<?php

namespace Splicewire\Client\Requests\ReSearch;

use DateTime;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * webSearch
 *
 * Search the web
 */
class WebSearch extends Request
{
	protected Method $method = Method::GET;


	public function resolveEndpoint(): string
	{
		return "/api/v1/research/web-search";
	}


	public function __construct()
	{
	}
}
