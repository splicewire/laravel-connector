<?php

namespace SpearGen\Client\Resource;

use Saloon\Contracts\Response;
use SpearGen\Client\Requests\Fragments\CreateFragment;
use SpearGen\Client\Requests\Fragments\DeleteFragment;
use SpearGen\Client\Requests\Fragments\GetFragment;
use SpearGen\Client\Requests\Fragments\GetUploadStatus;
use SpearGen\Client\Requests\Fragments\ListFragments;
use SpearGen\Client\Requests\Fragments\UpdateFragment;
use SpearGen\Client\Requests\Fragments\UploadSpreadsheet;
use SpearGen\Client\Resource;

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
}
