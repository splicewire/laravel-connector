<?php

namespace Splicewire\Client\Requests\Embeddings;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Upsert Embedding
 *
 * Create or update an embedding.
 */
class CreateEmbedding extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected ?string $input = null,
        protected ?string $model = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/splice/tower/embeddings';
    }

    protected function defaultBody(): array
    {
        return [
            'input' => $this->input,
            'model' => $this->model,
        ];
    }
}
