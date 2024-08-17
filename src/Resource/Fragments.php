<?php

namespace Splicewire\Client\Resource;

use Saloon\Contracts\Response;
use Splicewire\Client\Requests\Fragments\CreateFragment;
use Splicewire\Client\Requests\Fragments\DeleteFragment;
use Splicewire\Client\Requests\Fragments\GetFragment;
use Splicewire\Client\Requests\Fragments\GetUploadStatus;
use Splicewire\Client\Requests\Fragments\ListFragments;
use Splicewire\Client\Requests\Fragments\UpdateFragment;
use Splicewire\Client\Requests\Fragments\UploadSpreadsheet;
use Splicewire\Client\Resource;

class Fragments extends Resource
{
	public function uploadSpreadsheet(): Response
	{
		return $this->connector->send(new UploadSpreadsheet());
	}


	/**
	 * @param string $id The ID of the upload.
	 */
	public function getUploadStatus(string $id): Response
	{
		return $this->connector->send(new GetUploadStatus($id));
	}


	/**
	 * @param string $id The ID of the fragment.
	 */
	public function getFragment(string $id): Response
	{
		return $this->connector->send(new GetFragment($id));
	}


	/**
	 * @param string $id The ID of the fragment.
	 */
	public function updateFragment(string $id): Response
	{
		return $this->connector->send(new UpdateFragment($id));
	}


	/**
	 * @param string $id The ID of the fragment.
	 */
	public function deleteFragment(string $id): Response
	{
		return $this->connector->send(new DeleteFragment($id));
	}


	public function listFragments(): Response
	{
		return $this->connector->send(new ListFragments());
	}


	public function createFragment(): Response
	{
		return $this->connector->send(new CreateFragment());
	}


	/**
	 * @todo Fix duplicated method name
	 */
	public function uploadSpreadsheetDuplicate1(): Response
	{
		return $this->connector->send(new UploadSpreadsheet());
	}
}
