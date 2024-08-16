<?php

namespace Splicewire\Client\Requests\Chat;

use DateTime;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * deleteChatMessage
 */
class DeleteChatMessage extends Request
{
	protected Method $method = Method::DELETE;


	public function resolveEndpoint(): string
	{
		return "/api/v1/chat-messages/{$this->id}";
	}


	/**
	 * @param string $id The ID of the chat message.
	 */
	public function __construct(
		protected string $id,
	) {
	}
}
