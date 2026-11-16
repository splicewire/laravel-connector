<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\EntityGovernanceRules\GetEntityGovernanceRule;
use Splicewire\Client\Requests\EntityGovernanceRules\ListEntityGovernanceRule;
use Splicewire\Client\Resource;

class EntityGovernanceRules extends Resource
{
    public function listResponse(
        ?int $page = null,
        ?int $perPage = null,
        ?string $filterVariant = null,
        ?string $cursor = null,
    ): Response {
        return $this->connector->send(new ListEntityGovernanceRule($page, $perPage, $filterVariant, $cursor));
    }

    public function list(
        ?int $page = null,
        ?int $perPage = null,
        ?string $filterVariant = null,
        ?string $cursor = null,
    ): array {
        $data = $this->listResponse($page, $perPage, $filterVariant, $cursor)->throw()->json('data');

        return is_array($data) ? $data : [];
    }

    public function showResponse(string $ruleId): Response
    {
        return $this->connector->send(new GetEntityGovernanceRule($ruleId));
    }

    public function show(string $ruleId): array
    {
        $data = $this->showResponse($ruleId)->throw()->json('data');
        if (! is_string($data['id'] ?? null) || $data['id'] === '') {
            throw new \UnexpectedValueException('The platform did not return the entity-governance rule.');
        }
        if (! is_string($data['ruleKey'] ?? null) || $data['ruleKey'] === '') {
            throw new \UnexpectedValueException('The platform did not return the entity-governance rule.');
        }

        return is_array($data) ? $data : [];
    }
}
