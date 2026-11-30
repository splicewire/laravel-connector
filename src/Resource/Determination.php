<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Data\ComplianceCheck;
use Splicewire\Client\Data\ComplianceCheckRevised;
use Splicewire\Client\Data\DeclarationDetail;
use Splicewire\Client\Data\Disclosure;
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

    /**
     * Typed response view through the generated transport adapter.
     */
    public function exportDisclosure(string $disclosureId): Disclosure
    {
        return Disclosure::fromResponse($this->exportDisclosureJsonResponse($disclosureId));
    }

    public function getDeclarationResponse(string $declarationId): Response
    {
        return $this->connector->send(new GetDeclaration($declarationId));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function getDeclaration(string $declarationId): DeclarationDetail
    {
        return DeclarationDetail::fromResponse($this->getDeclarationResponse($declarationId));
    }

    public function checkDeclarationResponse(string $name, array $declaration): Response
    {
        return $this->connector->send(new CreateCheck($name, $declaration));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function checkDeclaration(string $name, array $declaration): ComplianceCheck
    {
        return ComplianceCheck::fromResponse($this->checkDeclarationResponse($name, $declaration));
    }

    public function recheckDeclarationResponse(string $declarationId): Response
    {
        return $this->connector->send(new RecheckDeclaration($declarationId));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function recheckDeclaration(string $declarationId): ComplianceCheck
    {
        return ComplianceCheck::fromResponse($this->recheckDeclarationResponse($declarationId));
    }

    public function declarationResultResponse(string $declarationId): Response
    {
        return $this->connector->send(new ResultDeclaration($declarationId));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function declarationResult(string $declarationId): ComplianceCheck
    {
        return ComplianceCheck::fromResponse($this->declarationResultResponse($declarationId));
    }

    public function reviseDeclarationResponse(string $declarationId, array $declaration): Response
    {
        return $this->connector->send(new ReviseDeclaration($declarationId, $declaration));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function reviseDeclaration(string $declarationId, array $declaration): ComplianceCheckRevised
    {
        return ComplianceCheckRevised::fromResponse($this->reviseDeclarationResponse($declarationId, $declaration));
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
