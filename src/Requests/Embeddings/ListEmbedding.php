<?php

namespace Splicewire\Client\Requests\Embeddings;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List Embeddings
 *
 * Paginate the tenant's stored fragment embeddings. Filter with `filter[embeddingable_id]`,
 * `filter[silos]`, `filter[tags]` or `filter[by_chat]`, include the embedded record with
 * `include=embeddingable`, and sort on `created_at`, `updated_at` or `neighbor_distance`.
 * Passing `filter[input]` additionally scores every row against that text and orders by
 * distance, which is the same read `GET embeddings/similar` names explicitly. That one filter
 * requires the `embeddings.embed` ability — it is the only branch here that spends provider
 * budget; the plain listing is open to any tenant member.
 */
class ListEmbedding extends Request
{
    protected Method $method = Method::GET;

    public function __construct() {}

    public function resolveEndpoint(): string
    {
        return '/splice/tower/embeddings';
    }
}
