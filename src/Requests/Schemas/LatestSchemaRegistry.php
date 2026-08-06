<?php

namespace Splicewire\Client\Requests\Schemas;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Resolve a bare stem (`<base>/<name>`) to its LATEST registered version:
 * `{$id, version, schema}`. Unknown stem → 404.
 */
class LatestSchemaRegistry extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $stem,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/schema-registry/'.ltrim($this->stem, '/').'/latest';
    }
}
