<?php

namespace SpearGen\Client\Requests\Embeddings;

use DateTime;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * similarEmbeddingsFindEmbeddingsSimilarToAnInput
 */
class SimilarEmbeddingsFindEmbeddingsSimilarToAnInput extends Request
{
	protected Method $method = Method::GET;


	public function resolveEndpoint(): string
	{
		return "/api/v1/embeddings/similar";
	}


	public function __construct()
	{
	}
}
