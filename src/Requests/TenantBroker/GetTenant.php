<?php

namespace Splicewire\Client\Requests\TenantBroker;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Show a brokered tenant
 *
 * One child tenant, chiefly its provisioning status.
 *
 * A broker may read only its own children; asking about someone else's returns 404 rather than 403,
 * so the existence of another broker's tenants never leaks.
 */
class GetTenant extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The identifier of the tenant.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/broker/tenants/{$this->id}";
    }
}
