<?php

namespace Splicewire\Client\Requests\Intake;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List Run
 *
 * The entity's run timeline (issue 12): every lifecycle CircuitRun parameterized by this
 * entity, newest first — additive read context over the shipped monitoring read model, so
 * "how has this entity's standing moved" is one call.
 */
class ListRun extends Request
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
        return "/api/v1/intake/entities/{$this->entity}/runs";
    }
}
