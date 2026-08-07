<?php

namespace Splicewire\Client\Requests\Schemas;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get Schema Registry
 *
 * Fetch a single registered schema by its absolute `$id` (`<base>/<name>/<version>`). The `$id` is
 * embedded raw — the server route captures the whole tail.
 */
class GetSchemaRegistry extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The ID of the schema registry.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/schema-registry/{$this->id}";
    }
}
