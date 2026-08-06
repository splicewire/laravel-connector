<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Data\SchemaDescriptor;
use Splicewire\Client\Requests\Schemas\GetSchemaRegistry;
use Splicewire\Client\Requests\Schemas\LatestSchemaRegistry;
use Splicewire\Client\Requests\Schemas\CreateSchemaRegistry;
use Splicewire\Client\Requests\Schemas\ListVersion;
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
        return $this->connector->send(new LatestSchemaRegistry($stem));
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
        return $this->connector->send(new ListVersion($stem));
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
        return $this->connector->send(new GetSchemaRegistry($id));
    }

    /**
     * A single registered schema by absolute `$id`, as a typed descriptor.
     */
    public function get(string $id): SchemaDescriptor
    {
        return SchemaDescriptor::fromResponse($this->getResponse($id));
    }

    /**
     * Register (freeze) a versioned generation schema into the tenant registry — the WRITE
     * half of the schema-spine (ADR-0039 Rung 2). A satellite promotes its inline schema to a
     * registered, versioned one once, then references it by `schema_ref` on subsequent generates.
     * The schema MUST carry an absolute versioned `$id`. Idempotent for an identical re-post;
     * a changed shape under the same `$id` is rejected server-side (409).
     *
     * @param  array<string, mixed>  $schema  The full JSON Schema document (carrying its `$id`).
     */
    public function storeResponse(array $schema): Response
    {
        return $this->connector->send(new CreateSchemaRegistry($schema));
    }

    /**
     * Register a versioned schema and return its absolute `$id` (echoed back by the server).
     *
     * @param  array<string, mixed>  $schema  The full JSON Schema document (carrying its `$id`).
     */
    public function store(array $schema): string
    {
        $id = $this->storeResponse($schema)->json('data.$id');

        return is_string($id) ? $id : (string) ($schema['$id'] ?? '');
    }
}
