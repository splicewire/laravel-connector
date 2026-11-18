<?php

namespace Splicewire\Client\Requests\Thread;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete Thread
 */
class DeleteThread extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  string  $id  The UUID of the thread.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/splice/tower/threads/{$this->id}";
    }
}
