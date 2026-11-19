<?php

namespace Splicewire\Client\Requests\Intake;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List Run
 *
 * Every lifecycle run recorded against this entity, newest first — how its standing has moved over
 * time, in one call.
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
        return "/splice/tower/intake/entities/{$this->entity}/runs";
    }
}
