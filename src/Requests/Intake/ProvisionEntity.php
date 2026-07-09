<?php

namespace Splicewire\Client\Requests\Intake;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Provision a durable subject Entity over the intake seam (EDW-06), so a satellite can bring its
 * own subject into being over the API and then submit/relay sections and reassess without a
 * platform deploy. Authenticated by the satellite's tenant service token (the connector's bearer);
 * the server scopes the Entity to that token's tenant. The `definition_ref` must already be
 * registered (tenants self-register schemas) — an unknown ref is rejected 422.
 */
class ProvisionEntity extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected string $name,
        protected string $definitionRef,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/intake/entities';
    }

    protected function defaultBody(): array
    {
        return [
            'name' => $this->name,
            'definition_ref' => $this->definitionRef,
        ];
    }
}
