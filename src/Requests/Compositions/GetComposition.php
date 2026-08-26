<?php

namespace Splicewire\Client\Requests\Compositions;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get Composition
 */
class GetComposition extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The UUID of the composition.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/splice/compositions/{$this->id}";
    }
}
