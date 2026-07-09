<?php

namespace Splicewire\Client\Requests\Intake;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Submit (or re-submit to update) ONE section of an entity's intake. A re-submission supersedes as
 * the section's current answer while the prior stays on the timeline. Rides the connector's tenant
 * bearer — the guest-token path is a browser flow, not this service client.
 */
class SubmitSection extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $fields
     */
    public function __construct(
        protected string $entityId,
        protected string $section,
        protected array $fields,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/intake/entities/'.$this->entityId.'/sections/'.$this->section;
    }

    protected function defaultBody(): array
    {
        return ['fields' => $this->fields];
    }
}
