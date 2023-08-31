<?php

namespace SpearGen\Client\Resource;

use Saloon\Contracts\Response;
use SpearGen\Client\Requests\Endpoints\GetApiV1fragmentsUploadId;
use SpearGen\Client\Resource;

class Endpoints extends Resource
{
	/**
	 * @param string $id The ID of the upload.
	 */
	public function getApiV1fragmentsUploadId(string $id): Response
	{
		return $this->connector->send(new GetApiV1fragmentsUploadId($id));
	}
}
