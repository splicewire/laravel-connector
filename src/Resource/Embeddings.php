<?php

namespace SpearGen\Client\Resource;

use Saloon\Contracts\Response;
use SpearGen\Client\Requests\Embeddings\GetSimilarEmbeddings;
use SpearGen\Client\Requests\Embeddings\UpsertEmbedding;
use SpearGen\Client\Resource;

class Embeddings extends Resource
{
	public function upsertEmbedding(): Response
	{
		return $this->connector->send(new UpsertEmbedding());
	}


	public function getSimilarEmbeddings(): Response
	{
		return $this->connector->send(new GetSimilarEmbeddings());
	}
}
