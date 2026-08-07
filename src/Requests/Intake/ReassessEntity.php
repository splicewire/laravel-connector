<?php

namespace Splicewire\Client\Requests\Intake;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Reassess Entity
 *
 * Re-run the entity's lifecycle assessment on demand, appending to its timeline. Wraps the same
 * {@see ReassessEntityJob} the artisan command dispatches (ops pattern: one Job, two surfaces).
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
        return "/api/v1/intake/entities/{$this->entity}/reassess";
    }
}
