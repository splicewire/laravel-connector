<?php

namespace Splicewire\Client\Requests\Thread;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a message
 *
 * Remove a message from a thread, along with everything that followed from it. The conversation is
 * repaired around the gap, so the remaining thread always reads as a continuous exchange rather
 * than pointing at something that no longer exists.
 *
 * Returns the deleted message.
 */
class DeleteThreadMessage extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  string  $id  The ID of the thread message.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/splice/tower/thread-messages/{$this->id}";
    }
}
