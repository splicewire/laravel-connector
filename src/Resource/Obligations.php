<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Obligations\ExportEntityObligation;
use Splicewire\Client\Requests\Obligations\GetEntityObligation;
use Splicewire\Client\Requests\Obligations\ListEntityObligation;
use Splicewire\Client\Requests\Obligations\ListPreview;
use Splicewire\Client\Requests\Obligations\RecordReceipt;
use Splicewire\Client\Resource;

class Obligations extends Resource
{
    public function previewResponse(
        ?string $entityId = null,
        ?string $sectionKey = null,
        array $fields = [],
        ?string $effectiveDate = null,
    ): Response {
        return $this->connector->send(new ListPreview($entityId, $sectionKey, $fields, $effectiveDate));
    }

    public function preview(
        ?string $entityId = null,
        ?string $sectionKey = null,
        array $fields = [],
        ?string $effectiveDate = null,
    ): array {
        $data = $this->previewResponse($entityId, $sectionKey, $fields, $effectiveDate)->throw()->json('data');
        if (! is_string($data['outcome'] ?? null) || $data['outcome'] === '') {
            throw new \UnexpectedValueException('The platform did not return the change preview.');
        }

        return is_array($data) ? $data : [];
    }

    public function listResponse(
        ?string $sort = null,
        ?int $page = null,
        ?int $perPage = null,
        ?string $filterVariant = null,
        ?string $cursor = null,
        array $filter = [],
    ): Response {
        return $this->connector->send(new ListEntityObligation($sort, $page, $perPage, $filterVariant, $cursor, $filter));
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

    public function showResponse(string $obligationId): Response
    {
        return $this->connector->send(new GetEntityObligation($obligationId));
    }

    public function show(string $obligationId): array
    {
        $data = $this->showResponse($obligationId)->throw()->json('data');
        if (! is_string($data['id'] ?? null) || $data['id'] === '') {
            throw new \UnexpectedValueException('The platform did not return the obligation.');
        }
        if (! is_string($data['status'] ?? null) || $data['status'] === '') {
            throw new \UnexpectedValueException('The platform did not return the obligation.');
        }

        return is_array($data) ? $data : [];
    }

    public function recordReceiptResponse(
        string $obligationId,
        string $receiptRef,
        string $filedOn,
        string $filedBy,
        ?string $note = null,
        ?string $mediaId = null,
    ): Response {
        return $this->connector->send(new RecordReceipt($obligationId, $receiptRef, $filedOn, $filedBy, $note, $mediaId));
    }

    public function recordReceipt(
        string $obligationId,
        string $receiptRef,
        string $filedOn,
        string $filedBy,
        ?string $note = null,
        ?string $mediaId = null,
    ): array {
        $data = $this->recordReceiptResponse($obligationId, $receiptRef, $filedOn, $filedBy, $note, $mediaId)->throw()->json('data');
        if (! is_string($data['id'] ?? null) || $data['id'] === '') {
            throw new \UnexpectedValueException('The platform did not return the filing receipt.');
        }
        if (! is_string($data['category'] ?? null) || $data['category'] === '') {
            throw new \UnexpectedValueException('The platform did not return the filing receipt.');
        }

        return is_array($data) ? $data : [];
    }

    public function exportResponse(string $obligationId, ?string $format = 'json'): Response
    {
        return $this->connector->send(new ExportEntityObligation($obligationId, $format));
    }

    public function exportJsonResponse(string $obligationId): Response
    {
        return $this->connector->send(new ExportEntityObligation($obligationId, 'json'));
    }

    public function export(string $obligationId): array
    {
        $data = $this->exportJsonResponse($obligationId)->throw()->json('data');
        if (! is_string($data['runId'] ?? null) || $data['runId'] === '') {
            throw new \UnexpectedValueException('The platform did not return the obligation\'s determination.');
        }

        return is_array($data) ? $data : [];
    }
}
