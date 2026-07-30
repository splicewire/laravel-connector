<?php

namespace Splicewire\Client\Requests\Compositions;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a Composition (with its cells).
 */
class GetComposition extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The Composition id.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/splice/compositions/{$this->id}";
    }
}
