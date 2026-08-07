<?php

namespace Splicewire\Client\Requests\TenantBroker;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List the children a broker provisioned (ADR-0043), so it can reconcile its local
 * registry against the platform. Scoped strictly to the caller's own children by
 * `parent_tenant_id`; Root may list any broker's. Returns a flat `data` list mirroring
 * {@see self::index()} — the typed client `listChildren()` maps over `data` and cannot
 * consume a paginator envelope.
 */
class ListChild extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $broker,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/broker/tenants/{$this->broker}/children";
    }
}
