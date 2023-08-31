<?php

namespace SpearGen\Client\Requests\Fragment;

use DateTime;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * deleteAFragment
 */
class DeleteAfragment extends Request
{
	protected Method $method = Method::DELETE;


	public function resolveEndpoint(): string
	{
		return "/api/v1/fragments/{$this->id}";
	}


	/**
	 * @param string $id The ID of the fragment.
	 */
	public function __construct(
		protected string $id,
	) {
	}
}
