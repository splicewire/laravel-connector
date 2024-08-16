<?php

namespace Splicewire\Client\Requests\Chat;

use DateTime;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * getChat
 */
class GetChat extends Request
{
	protected Method $method = Method::GET;


	public function resolveEndpoint(): string
	{
		return "/api/v1/chats/{$this->id}";
	}


	/**
	 * @param string $id The ID of the chat.
	 */
	public function __construct(
		protected string $id,
	) {
	}
}
