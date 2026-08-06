<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Embeddings\ListSimilar;
use Splicewire\Client\Requests\Embeddings\CreateEmbedding;
use Splicewire\Client\Resource;

class Embeddings extends Resource
{
    public function upsertEmbedding(): Response
    {
        return $this->connector->send(new CreateEmbedding);
    }

    public function getSimilarEmbeddings(): Response
    {
        return $this->connector->send(new ListSimilar);
    }
}
