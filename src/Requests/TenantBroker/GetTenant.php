<?php

namespace Splicewire\Client\Requests\TenantBroker;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Show one Brokered Tenant (ADR-0043), chiefly its provisioning status. A broker's
 * `tenant:provision` token may read only its own children (wrong broker → 404, so
 * existence never leaks); Root reads any tenant unchanged.
 */
class GetTenant extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The ID of the tenant.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/broker/tenants/{$this->id}";
    }
}
