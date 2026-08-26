<?php

namespace Splicewire\Client\Requests\Embeddings;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get Similar Embeddings
 *
 * Find embeddings similar to an input. Pass the text as `filter[input]` — it is embedded with
 * the tenant's default model, every row is scored against it, and the page is ordered nearest
 * first. Bound the neighbourhood with `filter[max_distance]` (ignored unless `filter[input]`
 * is present). Without `filter[input]` this degrades to the plain index at `GET embeddings`.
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
