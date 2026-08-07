<?php

namespace Splicewire\Client\Requests\Thread;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * DELETE a message (substrate-native): a lineage-consistent prune of the substrate message + its
 * downstream subtree, repairing the selection pointer that referenced it so the linear conversation never
 * dangles ({@see SubstrateMessage::pruneVariant()}). Returns the deleted message's wire shape.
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
        return "/api/v1/thread-messages/{$this->id}";
    }
}
