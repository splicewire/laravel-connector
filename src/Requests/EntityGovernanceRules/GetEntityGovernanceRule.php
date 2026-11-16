<?php

namespace Splicewire\Client\Requests\EntityGovernanceRules;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Show Entity Governance Rule
 *
 * A single entity governance rule by id.
 */
class GetEntityGovernanceRule extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The UUID of the entity governance rule.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/entity-governance-rules/{$this->id}";
    }
}
