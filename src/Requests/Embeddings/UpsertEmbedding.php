<?php

namespace Splicewire\Client\Requests\Embeddings;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * upsertEmbedding
 *
 * Create or update an embedding.
 */
class UpsertEmbedding extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function resolveEndpoint(): string
    {
        return '/api/v1/embeddings';
    }

    public function __construct() {}
}
