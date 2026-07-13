<?php

namespace Splicewire\Client\Requests\Thread;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * deleteThreadMessages
 */
class DeleteThreadMessages extends Request
{
    protected Method $method = Method::DELETE;

    public function resolveEndpoint(): string
    {
        return "/api/v1/threads/{$this->id}/messages";
    }

    /**
     * @param  string  $id  The ID of the thread.
     */
    public function __construct(
        protected string $id,
    ) {}
}
