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
class GetSchema extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The UUID of the schema.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/beam/schemas/{$this->id}";
    }
}
