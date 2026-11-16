<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Evidence\CreateEntityEvidence;
use Splicewire\Client\Requests\Evidence\ListEntityEvidence;
use Splicewire\Client\Resource;

class Evidence extends Resource
{
    public function listResponse(
        ?int $page = null,
        ?int $perPage = null,
        ?string $filterVariant = null,
        ?string $cursor = null,
        array $filter = [],
    ): Response {
        return $this->connector->send(new ListEntityEvidence($page, $perPage, $filterVariant, $cursor, $filter));
    }

    public function list(
        ?int $page = null,
        ?int $perPage = null,
        ?string $filterVariant = null,
        ?string $cursor = null,
        array $filter = [],
    ): array {
        $data = $this->listResponse($page, $perPage, $filterVariant, $cursor, $filter)->throw()->json('data');

        return is_array($data) ? $data : [];
    }

    public function createResponse(
        string $entityId,
        string $category,
        string $title,
        string $jurisdiction,
        string $reference,
        ?string $registrationId = null,
        ?string $effectiveDate = null,
        ?string $validUntil = null,
        ?string $mediaId = null,
        ?string $note = null,
        ?array $registryObservation = null,
    ): Response {
        return $this->connector->send(new CreateEntityEvidence($entityId, $category, $title, $jurisdiction, $reference, $registrationId, $effectiveDate, $validUntil, $mediaId, $note, $registryObservation));
    }

    public function create(
        string $entityId,
        string $category,
        string $title,
        string $jurisdiction,
        string $reference,
        ?string $registrationId = null,
        ?string $effectiveDate = null,
        ?string $validUntil = null,
        ?string $mediaId = null,
        ?string $note = null,
        ?array $registryObservation = null,
    ): array {
        $data = $this->createResponse($entityId, $category, $title, $jurisdiction, $reference, $registrationId, $effectiveDate, $validUntil, $mediaId, $note, $registryObservation)->throw()->json('data');
        if (! is_string($data['id'] ?? null) || $data['id'] === '') {
            throw new \UnexpectedValueException('The platform did not return the evidence record.');
        }
        if (! is_string($data['category'] ?? null) || $data['category'] === '') {
            throw new \UnexpectedValueException('The platform did not return the evidence record.');
        }

        return is_array($data) ? $data : [];
    }
}
