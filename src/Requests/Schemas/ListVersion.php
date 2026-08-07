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

    public function __construct(
        protected string $stem,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/schema-registry/{$this->stem}/versions";
    }
}
