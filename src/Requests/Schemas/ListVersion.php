<?php

namespace Splicewire\Client\Requests\Schemas;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List Version
 *
 * The ascending version integers registered for a stem, so a client can pick a
 * specific version deliberately. Unknown stem → 404.
 */
class ListVersion extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $stem  The UUID of the schema.
     */
    public function __construct(
        protected string $stem,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/beam/schemas/{$this->stem}/versions";
    }
}
