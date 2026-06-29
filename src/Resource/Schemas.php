<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Data\SchemaDescriptor;
use Splicewire\Client\Requests\Schemas\GetSchema;
use Splicewire\Client\Requests\Schemas\LatestSchema;
use Splicewire\Client\Requests\Schemas\SchemaVersions;
use Splicewire\Client\Resource;

/**
 * The tenant schema registry surface: discover and pin the versioned generation
 * schemas a satellite generates against, backed by the server's
 * `SchemaRegistryController` (`/api/v1/schema-registry/...`). This is the remote
 * half of the satellite schema-spine — a satellite resolves a stem's current
 * version over HTTP rather than already knowing an exact `$id`.
 */
class Schemas extends Resource
{
	public function latestResponse(string $stem): Response
	{
		return $this->connector->send(new LatestSchema($stem));
	}

	/**
	 * The latest registered version of a stem as a typed descriptor
	 * (`{$id, version, schema}`).
	 */
	public function latest(string $stem): SchemaDescriptor
	{
		return SchemaDescriptor::fromResponse($this->latestResponse($stem));
	}

	public function versionsResponse(string $stem): Response
	{
		return $this->connector->send(new SchemaVersions($stem));
	}

	/**
	 * The ascending version integers registered for a stem.
	 *
	 * @return array<int, int>
	 */
	public function versions(string $stem): array
	{
		$data = $this->versionsResponse($stem)->json('data');

		return array_values(array_map(static fn ($v): int => (int) $v, is_array($data) ? $data : []));
	}

	public function getResponse(string $id): Response
	{
		return $this->connector->send(new GetSchema($id));
	}

	/**
	 * A single registered schema by absolute `$id`, as a typed descriptor.
	 */
	public function get(string $id): SchemaDescriptor
	{
		return SchemaDescriptor::fromResponse($this->getResponse($id));
	}
}
