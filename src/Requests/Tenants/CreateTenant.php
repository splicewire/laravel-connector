<?php

namespace Splicewire\Client\Requests\Tenants;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Provision a Brokered Tenant for one of the broker's own customers (ADR-0043),
 * authenticated by the satellite's `tenant:provision` service token. The server
 * attributes the child to the token's home tenant and composes the parent-prefixed
 * slug; the caller supplies the child's local `slug` plus optional owner/plan/
 * starter-pack/callback fields. Returns 202 — provisioning is async.
 */
class CreateTenant extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $payload
     */
    public function __construct(
        protected array $payload,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/admin/tenants';
    }

    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
