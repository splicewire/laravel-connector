<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Assessments\GetEntityAssessment;
use Splicewire\Client\Requests\Assessments\ListEntityAssessment;
use Splicewire\Client\Resource;

class Assessments extends Resource
{
    public function listResponse(
        ?string $sort = null,
        ?int $page = null,
        ?int $perPage = null,
        ?string $filterVariant = null,
        ?string $cursor = null,
        array $filter = [],
    ): Response {
        return $this->connector->send(new ListEntityAssessment($sort, $page, $perPage, $filterVariant, $cursor, $filter));
    }

    public function list(
        ?string $sort = null,
        ?int $page = null,
        ?int $perPage = null,
        ?string $filterVariant = null,
        ?string $cursor = null,
        array $filter = [],
    ): array {
        $data = $this->listResponse($sort, $page, $perPage, $filterVariant, $cursor, $filter)->throw()->json('data');

        return is_array($data) ? $data : [];
    }

    public function showResponse(string $assessmentId): Response
    {
        return $this->connector->send(new GetEntityAssessment($assessmentId));
    }

    public function show(string $assessmentId): array
    {
        $data = $this->showResponse($assessmentId)->throw()->json('data');
        if (! is_string($data['id'] ?? null) || $data['id'] === '') {
            throw new \UnexpectedValueException('The platform did not return the assessment.');
        }
        if (! is_string($data['status'] ?? null) || $data['status'] === '') {
            throw new \UnexpectedValueException('The platform did not return the assessment.');
        }

        return is_array($data) ? $data : [];
    }
}
