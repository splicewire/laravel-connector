<?php

namespace Splicewire\Client\Requests\Obligations;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Show Obligation
 *
 * A single obligation by id.
 */
class GetEntityObligation extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The identifier of the entity obligation.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/entity-obligations/{$this->id}";
    }
}
