<?php

namespace SpearGen\Client\Requests\Endpoints;

use DateTime;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * getApiV1FragmentsUploadId
 */
class GetApiV1fragmentsUploadId extends Request
{
	protected Method $method = Method::GET;


	public function resolveEndpoint(): string
	{
		return "/api/v1/fragments/upload/{$this->id}";
	}


	/**
	 * @param string $id The ID of the upload.
	 */
	public function __construct(
		protected string $id,
	) {
	}
}
