<?php

namespace Splicewire\Client\Requests\Intake;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * The entity's lifecycle run timeline (`{data: CircuitRunData[]}`, newest first) — "how has this
 * entity's standing moved" in one call.
 */
class ListRun extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $entityId,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/intake/entities/'.$this->entityId.'/runs';
    }
}
