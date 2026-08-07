<?php

namespace Splicewire\Client\Requests\Endpoints;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * chatMessageAgentCompletion
 */
class ChatMessageAgentCompletion extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function resolveEndpoint(): string
    {
        return "/api/v1/threads/{$this->id}/completions";
    }

    /**
     * @param  string  $id  The ID of the chat.
     */
    public function __construct(
        protected string $id,
    ) {}
}
