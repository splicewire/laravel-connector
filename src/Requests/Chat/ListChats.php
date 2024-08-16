<?php

namespace Splicewire\Client\Requests\Chat;

use DateTime;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * listChats
 *
 * Filter according to
 * [eloquent-filters](https://github.com/mehdi-fathi/eloquent-filter#Simple-Examples)
 */
class ListChats extends Request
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
