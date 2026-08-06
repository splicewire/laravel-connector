<?php

namespace Splicewire\Client\Requests\Schemas;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Fetch a single registered schema by its absolute `$id`
 * (`<base>/<name>/<version>`). The `$id` is embedded raw — the server route
 * captures the whole tail (`->where('id', '.*')`).
 */
class GetSchemaRegistry extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/schema-registry/'.ltrim($this->id, '/');
    }
}
