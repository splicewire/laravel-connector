<?php

namespace SpearGen\Client\Resource;

use Saloon\Contracts\Response;
use SpearGen\Client\Requests\Fragment\DeleteAfragment;
use SpearGen\Client\Resource;

class Fragment extends Resource
{
	/**
	 * @param string $id The ID of the fragment.
	 */
	public function deleteAfragment(string $id): Response
	{
		return $this->connector->send(new DeleteAfragment($id));
	}
}
