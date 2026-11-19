<?php

namespace Splicewire\Client\Requests\Intake;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create Entity
 *
 * Provision a subject Entity over the seam (EDW-06) — phase 2 of provisioning,
 * so a satellite can bring its own subject into being over the API and then
 * submit/relay sections and reassess without a platform deploy. Tenant-scoped
 * and authorized by the route's auth:sanctum guard, so a satellite service token
 * creates only within its own tenant. The `definitionRef` must already be
 * registered (tenants self-register schemas via the schema-registry surface); an
 * unknown ref is rejected.
 */
class CreateEntity extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $name  The subject Entity's display name. Example: Acme LLC
     * @param  string  $definitionRef  The registered intake definition ref. Example: merchant.v1
     */
    public function __construct(
        protected ?string $name = null,
        protected ?string $definitionRef = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/splice/tower/intake/entities';
    }

    protected function defaultBody(): array
    {
        return [
            'name' => $this->name,
            'definitionRef' => $this->definitionRef,
        ];
    }
}
