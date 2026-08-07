<?php

namespace Splicewire\Client\Requests\Schemas;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Latest Schema Registry
 *
 * The LATEST registered version of a stem: its absolute `$id` plus the frozen
 * artifact. Lets a downstream client discover a spine's current version over
 * HTTP without already knowing an exact `$id`. Unknown stem → 404, consistent
 * with the exact-`$id` `show`.
 *
 * The `{stem}` route param arrives URL-decoded, the same way `show` handles the
 * absolute `$id`.
 */
class LatestSchemaRegistry extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $stem,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/schema-registry/{$this->stem}/latest";
    }
}
