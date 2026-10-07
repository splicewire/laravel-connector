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
        return $this->connector->send(new CreateTenant($payload['slug'], $payload['name'] ?? null, $payload['owner_email'] ?? null, $payload['plan_slug'] ?? null, $payload['storage'] ?? null, $payload['scaffold_pack_slugs'] ?? [
        ], $payload['commitment_months'] ?? null, $payload['callback_url'] ?? null, $payload['callback_token'] ?? null, $payload['parent_tenant_id'] ?? null));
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
