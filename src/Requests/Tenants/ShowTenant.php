<?php

namespace Splicewire\Client\Requests\Tenants;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Read a Brokered Tenant's current record — chiefly its provisioning status, so a
 * satellite can poll a child to terminal `active`/`failed` when it doesn't await the
 * status webhook (ADR-0043).
 */
class ShowTenant extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/admin/tenants/'.$this->id;
    }
}
