<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Data\Tenant;
use Splicewire\Client\Requests\TenantBroker\CreateTenant;
use Splicewire\Client\Requests\TenantBroker\GetTenant;
use Splicewire\Client\Requests\TenantBroker\ListChild;
use Splicewire\Client\Resource;

/**
 * The brokered-tenancy surface (ADR-0043): a satellite provisions and tracks the
 * Splicewire tenants it resells to its own customers, the same way it already calls
 * `compositions()`/`studio()`. Authenticated by the satellite's `tenant:provision`
 * service token (set on the connector), so no Root access is required.
 *
 * Promoted to the versioned contract at `/api/v1/broker/tenants*` (ADR-0182): the
 * request classes now regenerate from the spec. This Resource stays a HAND HYBRID —
 * it adds typed `Tenant`-returning methods over the raw sends the generator emits,
 * because the broker ops carry no `->returns()` DTO the spec can map (same hybrid
 * ruling as Studio/Compositions/Schemas/Intake). Only this file is deny-listed; the
 * three requests are generated.
 */
class TenantBroker extends Resource
{
    /**
     * @param  array<string, mixed>  $payload  child `slug` plus optional owner/plan/
     *                                         starter-pack/callback fields.
     */
    public function createResponse(array $payload): Response
    {
        return $this->connector->send(new CreateTenant(
            slug: $payload['slug'],
            name: $payload['name'] ?? null,
            ownerEmail: $payload['owner_email'] ?? null,
            planSlug: $payload['plan_slug'] ?? null,
            scaffoldPackSlugs: $payload['scaffold_pack_slugs'] ?? [],
            commitmentMonths: $payload['commitment_months'] ?? null,
            callbackUrl: $payload['callback_url'] ?? null,
            callbackToken: $payload['callback_token'] ?? null,
        ));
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
        return $this->connector->send(new GetTenant($id));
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
        return $this->connector->send(new ListChild($brokerId));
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
