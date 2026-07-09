<?php

namespace Splicewire\Client\Requests\Intake;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Re-run the entity's lifecycle assessment on demand (ADR-0065), appending to its timeline.
 * Returns 202 `{entity_id, latest_run_id}`. No body — the entity is identified by the path.
 */
class ReassessEntity extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected string $entityId,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/intake/entities/'.$this->entityId.'/reassess';
    }

    protected function defaultBody(): array
    {
        return [];
    }
}
