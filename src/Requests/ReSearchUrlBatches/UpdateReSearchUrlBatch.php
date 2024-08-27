<?php

namespace Splicewire\Client\Requests\ReSearchUrlBatches;

use DateTime;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * updateReSearchUrlBatch
 */
class UpdateReSearchUrlBatch extends Request implements HasBody
{
	use HasJsonBody;

	protected Method $method = Method::POST;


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
