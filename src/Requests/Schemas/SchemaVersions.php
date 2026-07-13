<?php

namespace Splicewire\Client\Requests\Schemas;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List the ascending version integers registered for a stem (`<base>/<name>`),
 * so a satellite can pin a specific version deliberately. Unknown stem → 404.
 */
class SchemaVersions extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $stem,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/schema-registry/'.ltrim($this->stem, '/').'/versions';
    }
}
