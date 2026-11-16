<?php

namespace Splicewire\Client\Requests\SectionRevisions;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Show Entity Section Revision
 *
 * A single entity section revision by id.
 */
class GetEntitySectionRevision extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The UUID of the entity section revision.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/entity-section-revisions/{$this->id}";
    }
}
