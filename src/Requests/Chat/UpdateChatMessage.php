<?php

namespace Splicewire\Client\Requests\Chat;

use DateTime;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * updateChatMessage
 */
class UpdateChatMessage extends Request implements HasBody
{
	use HasJsonBody;

	protected Method $method = Method::POST;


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
