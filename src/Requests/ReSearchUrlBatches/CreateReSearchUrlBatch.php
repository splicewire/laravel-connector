<?php

namespace Splicewire\Client\Requests\ReSearchUrlBatches;

use DateTime;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * createReSearchUrlBatch
 */
class CreateReSearchUrlBatch extends Request implements HasBody
{
	use HasJsonBody;

	protected Method $method = Method::POST;


	public function resolveEndpoint(): string
	{
		return "/api/v1/research/url-batches";
	}


	public function __construct()
	{
	}
}
