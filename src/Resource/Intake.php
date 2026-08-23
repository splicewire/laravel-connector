<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Data\IntakeEntity;
use Splicewire\Client\Requests\Intake\CompletenessEntity;
use Splicewire\Client\Requests\Intake\ListRun;
use Splicewire\Client\Requests\Intake\CreateEntity;
use Splicewire\Client\Requests\Intake\ReassessEntity;
use Splicewire\Client\Requests\Intake\UpdateSection;
use Splicewire\Client\Resource;

/**
 * The entity-intake consumption surface (ADR-0063/0064/0065): a satellite provisions a durable
 * subject Entity, accretes sections, reads completeness and drives lifecycle reassessment — all
 * through the shared client instead of hand-rolling one.
 *
 * Every method here rides the connector's tenant bearer, addressing the tenant on its own
 * subdomain. A satellite relaying a section it collected elsewhere uses `submitSection` with a
 * token for that tenant; there is no central shared-secret path (beam-facade ticket 71 retired
 * `POST /api/schema-forms/relay-section`, whose one shared credential wrote into any tenant by id
 * and therefore bypassed the suspension and write-block guards the tenant's own door enforces).
 */
class Intake extends Resource
{
    public function provisionEntityResponse(string $name, string $definitionRef): Response
    {
        return $this->connector->send(new CreateEntity($name, $definitionRef));
    }

    /**
     * Provision a durable subject Entity; returns the typed (201) record. An unregistered
     * `definitionRef` is rejected 422 by the platform.
     */
    public function provisionEntity(string $name, string $definitionRef): IntakeEntity
    {
        return IntakeEntity::fromResponse($this->provisionEntityResponse($name, $definitionRef));
    }

    /**
     * Submit (or re-submit to update) one section of an entity's intake.
     *
     * @param  array<string, mixed>  $fields
     */
    public function submitSection(string $entityId, string $section, array $fields): Response
    {
        return $this->connector->send(new UpdateSection($entityId, $section, $fields));
    }

    public function completenessResponse(string $entityId): Response
    {
        return $this->connector->send(new CompletenessEntity($entityId));
    }

    /**
     * The entity's completeness report (satisfied/partial/missing per section).
     *
     * @return array<string, mixed>
     */
    public function completeness(string $entityId): array
    {
        $body = $this->completenessResponse($entityId)->json();

        return is_array($body) ? $body : [];
    }

    public function runsResponse(string $entityId): Response
    {
        return $this->connector->send(new ListRun($entityId));
    }

    /**
     * The entity's lifecycle run timeline (newest first) as raw `CircuitRunData` rows — the platform
     * run model is rich and owned platform-side, so it is not re-modelled here.
     *
     * @return array<int, array<string, mixed>>
     */
    public function runs(string $entityId): array
    {
        $data = $this->runsResponse($entityId)->json('data');

        return is_array($data) ? $data : [];
    }

    public function reassessResponse(string $entityId): Response
    {
        return $this->connector->send(new ReassessEntity($entityId));
    }

    /**
     * Re-run the entity's lifecycle assessment; returns the 202 `{entity_id, latest_run_id}` body.
     *
     * @return array<string, mixed>
     */
    public function reassess(string $entityId): array
    {
        $body = $this->reassessResponse($entityId)->json();

        return is_array($body) ? $body : [];
    }

}
