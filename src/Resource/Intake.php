<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Data\IntakeEntity;
use Splicewire\Client\Requests\Intake\CompletenessEntity;
use Splicewire\Client\Requests\Intake\ListRun;
use Splicewire\Client\Requests\Intake\CreateEntity;
use Splicewire\Client\Requests\Intake\ReassessEntity;
use Splicewire\Client\Requests\Intake\RelaySection;
use Splicewire\Client\Requests\Intake\UpdateSection;
use Splicewire\Client\Resource;

/**
 * The entity-intake consumption surface (ADR-0063/0064/0065): a satellite provisions a durable
 * subject Entity, accretes sections, reads completeness, drives lifecycle reassessment, and relays
 * externally-collected sections — all through the shared client instead of hand-rolling one.
 *
 * Two auth contexts ride one connector: `provisionEntity`/`submitSection`/`completeness`/`runs`/
 * `reassess` use the connector's tenant bearer; `relaySection` carries the central `central_relay`
 * M2M token per-request (see {@see RelaySection}).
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

    /**
     * Relay a section collected on the satellite's own site to the central receiver, which boots the
     * target tenant and accretes it. Authenticated by the central `central_relay` M2M token, not the
     * connector's tenant bearer.
     *
     * @param  array<string, mixed>  $payload  `{tenant, entity_id, section, payload, origin?,
     *                                         submission_id?}`.
     */
    public function relaySection(array $payload, string $token): Response
    {
        return $this->connector->send(new RelaySection($payload, $token));
    }
}
