<?php

namespace Splicewire\Client\Requests\Intake;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Reassess Entity
 *
 * Re-run an entity's lifecycle assessment on demand. The result is appended to the entity's
 * timeline rather than replacing the previous assessment.
 */
class ReassessEntity extends Request
{
    protected Method $method = Method::POST;

    /**
     * @param  string  $entity  The entity.
     */
    public function __construct(
        protected string $entity,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/splice/tower/intake/entities/{$this->entity}/reassess";
    }
}
