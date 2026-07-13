<?php

namespace Splicewire\Client\Requests\Embeddings;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * getSimilarEmbeddings
 *
 * Find embeddings similar to an input.
 */
class GetSimilarEmbeddings extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/api/v1/embeddings/similar';
    }

    public function __construct() {}
}
