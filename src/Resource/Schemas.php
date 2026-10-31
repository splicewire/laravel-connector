<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Data\SchemaDescriptor;
use Splicewire\Client\Requests\Schemas\CreateSchema;
use Splicewire\Client\Requests\Schemas\GetSchema;
use Splicewire\Client\Requests\Schemas\LatestSchema;
use Splicewire\Client\Requests\Schemas\ListVersion;
use Splicewire\Client\Resource;

class Schemas extends Resource
{
    public function storeResponse(array $schema = [], ?array $registrationConfirmation = null): Response
    {
        return $this->connector->send(new CreateSchema($schema, $registrationConfirmation));
    }

    public function store(array $schema = [], ?array $registrationConfirmation = null): string
    {
        $data = $this->storeResponse($schema, $registrationConfirmation)->throw()->json('data.$id');
        if (! is_string($data) || $data === '') {
            throw new \UnexpectedValueException('The schema registry answered without a data.$id — the registration cannot be trusted.');
        }

        return $data;
    }

    public function latestResponse(string $stem): Response
    {
        return $this->connector->send(new LatestSchema($stem));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function latest(string $stem): SchemaDescriptor
    {
        return SchemaDescriptor::fromResponse($this->latestResponse($stem));
    }

    public function versionsResponse(string $stem): Response
    {
        return $this->connector->send(new ListVersion($stem));
    }

    public function versions(string $stem): array
    {
        $data = $this->versionsResponse($stem)->throw()->json('data');

        return array_values(array_map(static fn ($value): int => (int) $value, is_array($data) ? $data : []));
    }

    public function getResponse(string $id): Response
    {
        return $this->connector->send(new GetSchema($id));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function get(string $id): SchemaDescriptor
    {
        return SchemaDescriptor::fromResponse($this->getResponse($id));
    }
}
