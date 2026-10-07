<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Data\Tenant;
use Splicewire\Client\Requests\TenantBroker\CreateTenant;
use Splicewire\Client\Requests\TenantBroker\GetTenant;
use Splicewire\Client\Requests\TenantBroker\ListChild;
use Splicewire\Client\Resource;

class TenantBroker extends Resource
{
    public function createResponse(array $payload): Response
    {
        return $this->connector->send(new CreateTenant($payload['slug'], $payload['name'] ?? null, $payload['ownerEmail'] ?? null, $payload['planSlug'] ?? null, $payload['storage'] ?? null, $payload['scaffoldPackSlugs'] ?? [
        ], $payload['commitmentMonths'] ?? null, $payload['callbackUrl'] ?? null, $payload['callbackToken'] ?? null, $payload['parentTenantId'] ?? null));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function create(array $payload): Tenant
    {
        return Tenant::fromResponse($this->createResponse($payload));
    }

    public function showResponse(string $id): Response
    {
        return $this->connector->send(new GetTenant($id));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function show(string $id): Tenant
    {
        return Tenant::fromResponse($this->showResponse($id));
    }

    public function listChildrenResponse(string $brokerId): Response
    {
        return $this->connector->send(new ListChild($brokerId));
    }

    /**
     * Typed response view through the generated transport adapter.
     *
     * @return array<int, Tenant>
     */
    public function listChildren(string $brokerId): array
    {
        $data = $this->listChildrenResponse($brokerId)->throw()->json('data');

        return array_map(static fn (array $row): Tenant => Tenant::fromArray($row), is_array($data) ? $data : []);
    }
}
