<?php

namespace SpearGen\Client\Resource;

use Saloon\Contracts\Response;
use SpearGen\Client\Requests\Embeddings\SimilarEmbeddingsFindEmbeddingsSimilarToAnInput;
use SpearGen\Client\Requests\Embeddings\UpsertEmbeddingCreateOrUpdateAnEmbedding;
use SpearGen\Client\Resource;

class Embeddings extends Resource
{
	public function upsertEmbeddingCreateOrUpdateAnEmbedding(): Response
	{
		return $this->connector->send(new UpsertEmbeddingCreateOrUpdateAnEmbedding());
	}


	public function similarEmbeddingsFindEmbeddingsSimilarToAnInput(): Response
	{
		return $this->connector->send(new SimilarEmbeddingsFindEmbeddingsSimilarToAnInput());
	}
}
