<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Determination\CreateCheck;
use Splicewire\Client\Requests\Determination\CreateRecordDiligence;
use Splicewire\Client\Requests\Determination\ExportDisclosure;
use Splicewire\Client\Requests\Determination\GetDeclaration;
use Splicewire\Client\Requests\Determination\GetResource;
use Splicewire\Client\Requests\Determination\RecheckDeclaration;
use Splicewire\Client\Requests\Determination\ResultDeclaration;
use Splicewire\Client\Requests\Determination\ReviseDeclaration;
use Splicewire\Client\Resource;

class Determination extends Resource
{
    public function recordDiligenceDisclosureResponse(
        string $entityId,
        array $jurisdictions,
        ?string $asOf = null,
    ): Response {
        return $this->connector->send(new CreateRecordDiligence($entityId, $jurisdictions, $asOf));
    }

    public function recordDiligenceDisclosure(string $entityId, array $jurisdictions, ?string $asOf = null): array
    {
        $data = $this->recordDiligenceDisclosureResponse($entityId, $jurisdictions, $asOf)->throw()->json('data');
        if (! is_string($data['id'] ?? null) || $data['id'] === '') {
            throw new \UnexpectedValueException('The platform did not return the recorded diligence Disclosure.');
        }
        if (! is_string($data['recordedAt'] ?? null) || $data['recordedAt'] === '') {
            throw new \UnexpectedValueException('The platform did not return the recorded diligence Disclosure.');
        }
        if (! is_string($data['contentHash'] ?? null) || $data['contentHash'] === '') {
            throw new \UnexpectedValueException('The platform did not return the recorded diligence Disclosure.');
        }

        return is_array($data) ? $data : [];
    }

    public function exportDisclosureResponse(string $disclosureId, ?string $format = 'html'): Response
    {
        return $this->connector->send(new ExportDisclosure($disclosureId, $format));
    }

    public function exportDisclosureJsonResponse(string $disclosureId): Response
    {
        return $this->connector->send(new ExportDisclosure($disclosureId, 'json'));
    }

    public function exportDisclosure(string $disclosureId): array
    {
        $data = $this->exportDisclosureJsonResponse($disclosureId)->throw()->json(null);
        if (! is_string($data['asOf'] ?? null) || $data['asOf'] === '') {
            throw new \UnexpectedValueException('The platform did not return the Disclosure as JSON.');
        }

        return is_array($data) ? $data : [];
    }

    public function checkDeclarationResponse(string $name, array $declaration): Response
    {
        return $this->connector->send(new CreateCheck($name, $declaration));
    }

    public function checkDeclaration(string $name, array $declaration): array
    {
        $data = $this->checkDeclarationResponse($name, $declaration)->throw()->json('data');
        if (! is_string($data['id'] ?? null) || $data['id'] === '') {
            throw new \UnexpectedValueException('The platform did not return the checked declaration with its Disclosure.');
        }
        if (! is_string($data['disclosureId'] ?? null) || $data['disclosureId'] === '') {
            throw new \UnexpectedValueException('The platform did not return the checked declaration with its Disclosure.');
        }

        return is_array($data) ? $data : [];
    }

    public function getDeclarationResponse(string $declarationId): Response
    {
        return $this->connector->send(new GetDeclaration($declarationId));
    }

    public function getDeclaration(string $declarationId): array
    {
        $data = $this->getDeclarationResponse($declarationId)->throw()->json('data');
        if (! is_string($data['id'] ?? null) || $data['id'] === '') {
            throw new \UnexpectedValueException('The platform did not return the declaration.');
        }
        if (! is_string($data['declarationHash'] ?? null) || $data['declarationHash'] === '') {
            throw new \UnexpectedValueException('The platform did not return the declaration.');
        }

        return is_array($data) ? $data : [];
    }

    public function recheckDeclarationResponse(string $declarationId): Response
    {
        return $this->connector->send(new RecheckDeclaration($declarationId));
    }

    public function recheckDeclaration(string $declarationId): array
    {
        $data = $this->recheckDeclarationResponse($declarationId)->throw()->json('data');
        if (! is_string($data['id'] ?? null) || $data['id'] === '') {
            throw new \UnexpectedValueException('The platform did not return the rechecked declaration with its Disclosure.');
        }
        if (! is_string($data['disclosureId'] ?? null) || $data['disclosureId'] === '') {
            throw new \UnexpectedValueException('The platform did not return the rechecked declaration with its Disclosure.');
        }

        return is_array($data) ? $data : [];
    }

    public function declarationResultResponse(string $declarationId): Response
    {
        return $this->connector->send(new ResultDeclaration($declarationId));
    }

    public function declarationResult(string $declarationId): array
    {
        $data = $this->declarationResultResponse($declarationId)->throw()->json('data');
        if (! is_string($data['id'] ?? null) || $data['id'] === '') {
            throw new \UnexpectedValueException('The platform did not return the declaration\'s latest answer.');
        }
        if (! is_string($data['disclosureId'] ?? null) || $data['disclosureId'] === '') {
            throw new \UnexpectedValueException('The platform did not return the declaration\'s latest answer.');
        }

        return is_array($data) ? $data : [];
    }

    public function reviseDeclarationResponse(string $declarationId, array $declaration): Response
    {
        return $this->connector->send(new ReviseDeclaration($declarationId, $declaration));
    }

    public function reviseDeclaration(string $declarationId, array $declaration): array
    {
        $data = $this->reviseDeclarationResponse($declarationId, $declaration)->throw()->json('data');
        if (! is_string($data['id'] ?? null) || $data['id'] === '') {
            throw new \UnexpectedValueException('The platform did not return the revised declaration with its facts revision and Disclosure.');
        }
        if (! is_string($data['disclosureId'] ?? null) || $data['disclosureId'] === '') {
            throw new \UnexpectedValueException('The platform did not return the revised declaration with its facts revision and Disclosure.');
        }
        if (! is_string($data['factsRevisionId'] ?? null) || $data['factsRevisionId'] === '') {
            throw new \UnexpectedValueException('The platform did not return the revised declaration with its facts revision and Disclosure.');
        }
        if (! is_string($data['declarationHash'] ?? null) || $data['declarationHash'] === '') {
            throw new \UnexpectedValueException('The platform did not return the revised declaration with its facts revision and Disclosure.');
        }

        return is_array($data) ? $data : [];
    }

    public function listRulesResponse(
        ?string $filterVariant = null,
        ?int $page = null,
        ?int $perPage = null,
        ?string $cursor = null,
    ): Response {
        return $this->connector->send(new GetResource('rules', $filterVariant, $page, $perPage, $cursor));
    }

    public function listRules(
        ?string $filterVariant = null,
        ?int $page = null,
        ?int $perPage = null,
        ?string $cursor = null,
    ): array {
        $data = $this->listRulesResponse($filterVariant, $page, $perPage, $cursor)->throw()->json('data');

        return is_array($data) ? $data : [];
    }
}
