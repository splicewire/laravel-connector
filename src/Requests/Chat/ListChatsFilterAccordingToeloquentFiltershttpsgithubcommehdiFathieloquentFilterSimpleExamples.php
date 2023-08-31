<?php

namespace SpearGen\Client\Requests\Chat;

use DateTime;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * listChatsFilterAccordingToeloquentFiltershttpsgithubcommehdiFathieloquentFilterSimpleExamples
 */
class ListChatsFilterAccordingToeloquentFiltershttpsgithubcommehdiFathieloquentFilterSimpleExamples extends Request
{
	protected Method $method = Method::GET;


	public function resolveEndpoint(): string
	{
		return "/api/v1/chats";
	}


	public function __construct()
	{
	}
}
