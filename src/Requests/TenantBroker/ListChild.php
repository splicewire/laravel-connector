<?php

namespace Splicewire\Client\Requests\TenantBroker;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List brokered children
 *
 * Every child tenant you provisioned, so you can reconcile your own registry against the platform.
 * Strictly scoped to your own children.
 *
 * Returns a flat list rather than a paginated envelope.
 */
class ListChild extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $broker  The identifier of the tenant.
     */
    public function __construct(
        protected string $broker,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/broker/tenants/{$this->broker}/children";
    }
}
