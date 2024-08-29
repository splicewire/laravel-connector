<?php

namespace Splicewire\Client\Resource;

use Saloon\Contracts\Response;
use Splicewire\Client\Requests\ReSearchUrlBatches\CreateUrlBatch;
use Splicewire\Client\Requests\ReSearchUrlBatches\DeleteUrlBatch;
use Splicewire\Client\Requests\ReSearchUrlBatches\GetUrlBatch;
use Splicewire\Client\Requests\ReSearchUrlBatches\ListUrlBatches;
use Splicewire\Client\Requests\ReSearchUrlBatches\RunUrlBatch;
use Splicewire\Client\Requests\ReSearchUrlBatches\UpdateUrlBatch;
use Splicewire\Client\Resource;

class ReSearchUrlBatches extends Resource
{
	public function listUrlBatches(): Response
	{
		return $this->connector->send(new ListUrlBatches());
	}


	public function createUrlBatch(): Response
	{
		return $this->connector->send(new CreateUrlBatch());
	}


	/**
	 * @param string $id The ID of the url batch.
	 */
	public function getUrlBatch(string $id): Response
	{
		return $this->connector->send(new GetUrlBatch($id));
	}


	/**
	 * @param string $id The ID of the url batch.
	 */
	public function updateUrlBatch(string $id): Response
	{
		return $this->connector->send(new UpdateUrlBatch($id));
	}


	/**
	 * @param string $id The ID of the url batch.
	 */
	public function deleteUrlBatch(string $id): Response
	{
		return $this->connector->send(new DeleteUrlBatch($id));
	}


	/**
	 * @param string $id The ID of the url batch.
	 */
	public function runUrlBatch(string $id): Response
	{
		return $this->connector->send(new RunUrlBatch($id));
	}
}
