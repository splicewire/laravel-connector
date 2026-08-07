<?php

namespace Splicewire\Client\Requests\Embeddings;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get Similar Embeddings
 *
 * Find embeddings similar to an input.
 */
class ListSimilar extends Request
{
    protected Method $method = Method::GET;

    public function __construct() {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/embeddings/similar';
    }
}
