<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Embeddings\GetSimilarEmbeddings;
use Splicewire\Client\Requests\Embeddings\UpsertEmbedding;
use Splicewire\Client\Resource;

class Embeddings extends Resource
{
    public function upsertEmbedding(): Response
    {
        return $this->connector->send(new UpsertEmbedding);
    }

    public function getSimilarEmbeddings(): Response
    {
        return $this->connector->send(new GetSimilarEmbeddings);
    }
}
