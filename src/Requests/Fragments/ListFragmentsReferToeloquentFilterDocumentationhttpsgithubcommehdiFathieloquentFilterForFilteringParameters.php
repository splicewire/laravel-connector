<?php

namespace SpearGen\Client\Requests\Fragments;

use DateTime;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * listFragmentsReferToeloquentFilterDocumentationhttpsgithubcommehdiFathieloquentFilterForFilteringParameters
 */
class ListFragmentsReferToeloquentFilterDocumentationhttpsgithubcommehdiFathieloquentFilterForFilteringParameters extends Request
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
