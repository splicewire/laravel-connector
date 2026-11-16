<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\SectionRevisions\GetEntitySectionRevision;
use Splicewire\Client\Requests\SectionRevisions\ListEntitySectionRevision;
use Splicewire\Client\Resource;

class SectionRevisions extends Resource
{
    public function listResponse(
        ?int $page = null,
        ?int $perPage = null,
        ?string $filterVariant = null,
        ?string $cursor = null,
        array $filter = [],
    ): Response {
        return $this->connector->send(new ListEntitySectionRevision($page, $perPage, $filterVariant, $cursor, $filter));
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

    public function showResponse(string $revisionId): Response
    {
        return $this->connector->send(new GetEntitySectionRevision($revisionId));
    }

    public function show(string $revisionId): array
    {
        $data = $this->showResponse($revisionId)->throw()->json('data');
        if (! is_string($data['id'] ?? null) || $data['id'] === '') {
            throw new \UnexpectedValueException('The platform did not return the section revision.');
        }
        if (! is_string($data['entityId'] ?? null) || $data['entityId'] === '') {
            throw new \UnexpectedValueException('The platform did not return the section revision.');
        }

        return is_array($data) ? $data : [];
    }
}
