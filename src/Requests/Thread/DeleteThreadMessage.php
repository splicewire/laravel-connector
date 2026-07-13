<?php

namespace Splicewire\Client\Requests\Thread;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * deleteThreadMessage
 */
class DeleteThreadMessage extends Request
{
    protected Method $method = Method::DELETE;

    public function resolveEndpoint(): string
    {
        return "/api/v1/thread-messages/{$this->id}";
    }

    /**
     * @param  string  $id  The ID of the thread message.
     */
    public function __construct(
        protected string $id,
    ) {}
}
