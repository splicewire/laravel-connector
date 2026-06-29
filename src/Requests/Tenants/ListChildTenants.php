<?php

namespace Splicewire\Client\Requests\Tenants;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List the Brokered Tenants attributed to a broker (`parent_tenant_id` = broker),
 * so a satellite can reconcile its own records against the platform (ADR-0043).
 */
class ListChildTenants extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $brokerId,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/admin/tenants/'.$this->brokerId.'/children';
    }
}
