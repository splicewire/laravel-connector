<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Data\Tenant;
use Splicewire\Client\Requests\Tenants\CreateTenant;
use Splicewire\Client\Requests\Tenants\ListChildTenants;
use Splicewire\Client\Requests\Tenants\ShowTenant;
use Splicewire\Client\Resource;

/**
 * The brokered-tenancy surface (ADR-0043): a satellite provisions and tracks the
 * Splicewire tenants it resells to its own customers, the same way it already calls
 * `compositions()`/`studio()`. Authenticated by the satellite's `tenant:provision`
 * service token (set on the connector), so no Root access is required.
 */
class TenantBroker extends Resource
{
    /**
     * @param  array<string, mixed>  $payload  child `slug` plus optional owner/plan/
     *                                          starter-pack/callback fields.
     */
    public function createResponse(array $payload): Response
    {
        return $this->connector->send(new CreateTenant($payload));
    }

    /**
     * Provision a Brokered Tenant; returns the typed (202-accepted) record.
     *
     * @param  array<string, mixed>  $payload
     */
    public function create(array $payload): Tenant
    {
        return Tenant::fromResponse($this->createResponse($payload));
    }

    public function showResponse(string $id): Response
    {
        return $this->connector->send(new ShowTenant($id));
    }

    /**
     * A single Brokered Tenant by id (its current provisioning status).
     */
    public function show(string $id): Tenant
    {
        return Tenant::fromResponse($this->showResponse($id));
    }

    public function listChildrenResponse(string $brokerId): Response
    {
        return $this->connector->send(new ListChildTenants($brokerId));
    }

    /**
     * The Brokered Tenants attributed to a broker, as typed records.
     *
     * @return array<int, Tenant>
     */
    public function listChildren(string $brokerId): array
    {
        $data = $this->listChildrenResponse($brokerId)->json('data');

        return array_map(
            static fn (array $row): Tenant => Tenant::fromArray($row),
            is_array($data) ? $data : [],
        );
    }
}
