<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Embeddings\CreateEmbedding;
use Splicewire\Client\Requests\Embeddings\ListEmbedding;
use Splicewire\Client\Requests\Embeddings\ListSimilar;
use Splicewire\Client\Resource;

class Embeddings extends Resource
{
    public function listSimilar(): Response
    {
        return $this->connector->send(new ListSimilar);
    }

    public function createEmbedding(?string $input = null, ?string $model = null): Response
    {
        return $this->connector->send(new CreateEmbedding($input, $model));
    }

    public function listEmbedding(): Response
    {
        return $this->connector->send(new ListEmbedding);
    }
}
