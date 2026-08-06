<?php

namespace Splicewire\Client\Requests\Intake;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * The entity's completeness read: satisfied/partial/missing per section, so a satellite can drive
 * its own "what's left" UI without duplicating the platform's completeness rules.
 */
class CompletenessEntity extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $entityId,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/intake/entities/'.$this->entityId.'/completeness';
    }
}
