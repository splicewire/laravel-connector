<?php

namespace Splicewire\Client\Requests\Thread;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * EDIT a message (substrate-native): an edit is a NEW SIBLING VARIANT of the substrate message, selected
 * as the active path (TH-04 {@see SubstrateMessage::editInto()}) — never an in-place mutation, so edit
 * history is retained for free. Authorship stays the edited message's own participant (a human user-turn
 * edit keeps its author). Returns the new variant in the frontend's wire shape.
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
        return "/api/v1/thread-messages/{$this->id}";
    }

    protected function defaultBody(): array
    {
        return [
            'content' => $this->content,
        ];
    }
}
