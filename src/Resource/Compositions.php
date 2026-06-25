<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Compositions\ExportComposition;
use Splicewire\Client\Requests\Compositions\GetComposition;
use Splicewire\Client\Requests\Compositions\PublishComposition;
use Splicewire\Client\Resource;

class Compositions extends Resource
{
	public function getComposition(string $id): Response
	{
		return $this->connector->send(new GetComposition($id));
	}

	public function publishComposition(string $id, string $format = 'html'): Response
	{
		return $this->connector->send(new PublishComposition($id, $format));
	}

	/**
	 * Returns the RAW deliverable body (html|markdown|raw), not a JSON envelope.
	 */
	public function exportComposition(string $id, string $format = 'html'): Response
	{
		return $this->connector->send(new ExportComposition($id, $format));
	}
}
