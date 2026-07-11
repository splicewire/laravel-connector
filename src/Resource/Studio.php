<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Studio\CreateBrief;
use Splicewire\Client\Requests\Studio\CreateIdea;
use Splicewire\Client\Requests\Studio\GenerateComposition;
use Splicewire\Client\Resource;

class Studio extends Resource
{
	/**
	 * @param array<string, mixed> $payload
	 */
	public function createIdea(string $profile, array $payload = []): Response
	{
		return $this->connector->send(new CreateIdea($profile, $payload));
	}

	/**
	 * @param array<string, mixed> $payload
	 */
	public function createBrief(string $ideaId, array $payload = []): Response
	{
		return $this->connector->send(new CreateBrief($ideaId, $payload));
	}

	/**
	 * @param array{brief_id?: string, context_scope_id?: string, grounding_ref?: array{silos?: array<int, string>, tags?: array<int, string>, query?: string, limit?: int}, provider?: string, model?: string, pause?: bool, publish?: bool} $options
	 */
	public function generateComposition(string $ideaId, array $options = []): Response
	{
		return $this->connector->send(new GenerateComposition($ideaId, $options));
	}
}
