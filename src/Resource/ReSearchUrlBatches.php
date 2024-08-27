<?php

namespace Splicewire\Client\Resource;

use Saloon\Contracts\Response;
use Splicewire\Client\Requests\ReSearchUrlBatches\CreateReSearchUrlBatch;
use Splicewire\Client\Requests\ReSearchUrlBatches\DeleteReSearchUrlBatch;
use Splicewire\Client\Requests\ReSearchUrlBatches\GetReSearchUrlBatch;
use Splicewire\Client\Requests\ReSearchUrlBatches\ListBatches;
use Splicewire\Client\Requests\ReSearchUrlBatches\RunReSearchUrlBatch;
use Splicewire\Client\Requests\ReSearchUrlBatches\UpdateReSearchUrlBatch;
use Splicewire\Client\Resource;

class ReSearchUrlBatches extends Resource
{
	public function listBatches(): Response
	{
		return $this->connector->send(new ListBatches());
	}


	public function createReSearchUrlBatch(): Response
	{
		return $this->connector->send(new CreateReSearchUrlBatch());
	}


	/**
	 * @param string $id The ID of the url batch.
	 */
	public function getReSearchUrlBatch(string $id): Response
	{
		return $this->connector->send(new GetReSearchUrlBatch($id));
	}


	/**
	 * @param string $id The ID of the url batch.
	 */
	public function updateReSearchUrlBatch(string $id): Response
	{
		return $this->connector->send(new UpdateReSearchUrlBatch($id));
	}


	/**
	 * @param string $id The ID of the url batch.
	 */
	public function deleteReSearchUrlBatch(string $id): Response
	{
		return $this->connector->send(new DeleteReSearchUrlBatch($id));
	}


	/**
	 * @param string $id The ID of the url batch.
	 */
	public function runReSearchUrlBatch(string $id): Response
	{
		return $this->connector->send(new RunReSearchUrlBatch($id));
	}
}
