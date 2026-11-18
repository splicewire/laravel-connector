<?php

namespace Splicewire\Client\Requests\Intake;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Completeness Entity
 *
 * The entity's completeness read: satisfied/partial/missing per section.
 */
class CompletenessEntity extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $entity  The entity.
     */
    public function __construct(
        protected string $entity,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/splice/tower/intake/entities/{$this->entity}/completeness";
    }
}
