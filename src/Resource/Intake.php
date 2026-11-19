<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Data\IntakeEntity;
use Splicewire\Client\Requests\Intake\CompletenessEntity;
use Splicewire\Client\Requests\Intake\CreateEntity;
use Splicewire\Client\Requests\Intake\CreateGuestToken;
use Splicewire\Client\Requests\Intake\DefinitionEntity;
use Splicewire\Client\Requests\Intake\FormSection;
use Splicewire\Client\Requests\Intake\ListRun;
use Splicewire\Client\Requests\Intake\ReassessEntity;
use Splicewire\Client\Requests\Intake\UpdateSection;
use Splicewire\Client\Resource;

class Intake extends Resource
{
    public function redefineResponse(string $entityId, ?string $definitionRef = null): Response
    {
        return $this->connector->send(new DefinitionEntity($entityId, $definitionRef));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function redefine(string $entityId, ?string $definitionRef = null): IntakeEntity
    {
        return IntakeEntity::fromResponse($this->redefineResponse($entityId, $definitionRef));
    }

    public function provisionEntityResponse(?string $name = null, ?string $definitionRef = null): Response
    {
        return $this->connector->send(new CreateEntity($name, $definitionRef));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function provisionEntity(?string $name = null, ?string $definitionRef = null): IntakeEntity
    {
        return IntakeEntity::fromResponse($this->provisionEntityResponse($name, $definitionRef));
    }

    public function completenessResponse(string $entityId): Response
    {
        return $this->connector->send(new CompletenessEntity($entityId));
    }

    public function completeness(string $entityId): array
    {
        $data = $this->completenessResponse($entityId)->throw()->json();

        return is_array($data) ? $data : [];
    }

    public function runsResponse(string $entityId): Response
    {
        return $this->connector->send(new ListRun($entityId));
    }

    public function runs(string $entityId): array
    {
        $data = $this->runsResponse($entityId)->throw()->json('data');

        return is_array($data) ? $data : [];
    }

    public function reassessResponse(string $entityId): Response
    {
        return $this->connector->send(new ReassessEntity($entityId));
    }

    public function reassess(string $entityId): array
    {
        $data = $this->reassessResponse($entityId)->throw()->json();

        return is_array($data) ? $data : [];
    }

    public function issueSectionLinkResponse(
        string $entityId,
        ?string $section = null,
        ?string $label = null,
        ?string $expiresAt = null,
        ?array $params = null,
    ): Response {
        return $this->connector->send(new CreateGuestToken($entityId, $section, $label, $expiresAt, $params));
    }

    public function issueSectionLink(
        string $entityId,
        ?string $section = null,
        ?string $label = null,
        ?string $expiresAt = null,
        ?array $params = null,
    ): array {
        $data = $this->issueSectionLinkResponse($entityId, $section, $label, $expiresAt, $params)->throw()->json('data');
        if (! is_string($data['token'] ?? null) || $data['token'] === '') {
            throw new \UnexpectedValueException('The platform did not return an issued guest link.');
        }

        return is_array($data) ? $data : [];
    }

    public function sectionFormResponse(string $entityId, string $section): Response
    {
        return $this->connector->send(new FormSection($entityId, $section));
    }

    public function sectionForm(string $entityId, string $section): array
    {
        $data = $this->sectionFormResponse($entityId, $section)->throw()->json();

        return is_array($data) ? $data : [];
    }

    public function guestSectionFormResponse(string $entityId, string $section): Response
    {
        return $this->connector->send(new FormSection($entityId, $section));
    }

    public function guestSectionForm(string $entityId, string $section): array
    {
        $data = $this->guestSectionFormResponse($entityId, $section)->throw()->json();

        return is_array($data) ? $data : [];
    }

    public function submitSection(string $entityId, string $section, ?array $fields = null): Response
    {
        return $this->connector->send(new UpdateSection($entityId, $section, $fields));
    }

    public function guestSubmitSectionResponse(string $entityId, string $section, ?array $fields = null): Response
    {
        return $this->connector->send(new UpdateSection($entityId, $section, $fields));
    }

    public function guestSubmitSection(string $entityId, string $section, ?array $fields = null): array
    {
        $data = $this->guestSubmitSectionResponse($entityId, $section, $fields)->throw()->json();

        return is_array($data) ? $data : [];
    }
}
