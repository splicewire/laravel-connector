<?php

namespace Splicewire\Client\Requests\Evidence;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create Entity Evidence
 *
 * Create an entity evidence.
 */
class CreateEntityEvidence extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $entityId  The entity this record is evidence for.
     * @param  string  $category  formation_charter | good_standing_certificate | governing_document | tax_receipt | ownership_ledger | registry_observation. A filing receipt is recorded through the obligation's record-receipt.
     * @param  string  $title  A short name for the record, e.g. "Certificate of formation".
     * @param  string  $jurisdiction  TX | TN | federal
     * @param  string  $reference  Where the record can be found: a file number, a document name, a registry handle.
     * @param  string  $registrationId  The registration this record speaks for, {entityId}:{state}:{kind}, one of the entity's current registrations answers. Required for a registry observation.
     * @param  string  $effectiveDate  The date the record took effect, YYYY-MM-DD.
     * @param  string  $validUntil  The date the record stops being current, YYYY-MM-DD, when it has one.
     * @param  string  $mediaId  A stored media id for the document, when it was uploaded. A reference only: no bytes ride this record.
     * @param  string  $note  Anything worth saying about the record.
     * @param  array<string, mixed>  $registryObservation  What the registry showed. Required with, and only with, a registry observation.
     */
    public function __construct(
        protected string $entityId,
        protected string $category,
        protected string $title,
        protected string $jurisdiction,
        protected string $reference,
        protected ?string $registrationId = null,
        protected ?string $effectiveDate = null,
        protected ?string $validUntil = null,
        protected ?string $mediaId = null,
        protected ?string $note = null,
        protected ?array $registryObservation = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/entity-evidence';
    }

    protected function defaultBody(): array
    {
        return [
            'entityId' => $this->entityId,
            'category' => $this->category,
            'title' => $this->title,
            'jurisdiction' => $this->jurisdiction,
            'reference' => $this->reference,
            'registrationId' => $this->registrationId,
            'effectiveDate' => $this->effectiveDate,
            'validUntil' => $this->validUntil,
            'mediaId' => $this->mediaId,
            'note' => $this->note,
            'registryObservation' => $this->registryObservation,
        ];
    }
}
