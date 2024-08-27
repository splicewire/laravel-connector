<?php

namespace Splicewire\Client\Requests\ReSearchUrlBatches;

use DateTime;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * deleteReSearchUrlBatch
 */
class DeleteReSearchUrlBatch extends Request
{
	protected Method $method = Method::DELETE;


	public function resolveEndpoint(): string
	{
		return "/api/v1/research/url-batches/{$this->id}";
	}


	/**
	 * @param string $id The ID of the url batch.
	 */
	public function __construct(
		protected string $id,
	) {
	}
}
