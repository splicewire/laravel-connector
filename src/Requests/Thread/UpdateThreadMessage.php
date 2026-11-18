<?php

namespace Splicewire\Client\Requests\Thread;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Edit a message
 *
 * Revise a message in a thread. An edit never mutates the original: it records a new variant alongside
 * it and selects that variant as the active one, so the earlier wording stays recoverable.
 *
 * Authorship is preserved — editing a user's turn leaves it attributed to that user. Returns the new
 * variant.
 */
class UpdateThreadMessage extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $id  The ID of the thread message.
     */
    public function __construct(
        protected string $id,
        protected ?string $content = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/splice/tower/thread-messages/{$this->id}";
    }

    protected function defaultBody(): array
    {
        return [
            'content' => $this->content,
        ];
    }
}
