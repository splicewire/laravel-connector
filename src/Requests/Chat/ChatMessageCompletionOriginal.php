<?php

namespace Splicewire\Client\Requests\Chat;

use DateTime;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * chatMessageCompletionOriginal
 *
 * If you post an assistant message, it will regenerate the message using the thread up to the previous
 * user message.
 */
class ChatMessageCompletionOriginal extends Request implements HasBody
{
	use HasJsonBody;

	protected Method $method = Method::POST;


	public function resolveEndpoint(): string
	{
		return "/api/v1/chats/{$this->id}/completions-orig";
	}


	/**
	 * @param string $id The ID of the chat.
	 */
	public function __construct(
		protected string $id,
	) {
	}
}
