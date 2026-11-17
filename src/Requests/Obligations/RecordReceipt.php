<?php

namespace Splicewire\Client\Requests\Obligations;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Record a filing receipt
 *
 * Records that the obligation was filed elsewhere, by the customer's provider, the customer or a professional, as an entity-evidence filing receipt. The platform files and pays nothing.
 */
class RecordReceipt extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $id  The identifier of the entity obligation.
     * @param  string  $receiptRef  The filing body's receipt or confirmation reference.
     * @param  string  $filedOn  The date it was filed, YYYY-MM-DD; not after today.
     * @param  string  $filedBy  Who filed it: provider | customer | professional.
     * @param  string  $note  Anything worth saying about the filing.
     * @param  string  $mediaId  A stored media id for the receipt document, when it was uploaded. A reference only.
     */
    public function __construct(
        protected string $id,
        protected string $receiptRef,
        protected string $filedOn,
        protected string $filedBy,
        protected ?string $note = null,
        protected ?string $mediaId = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/entity-obligations/{$this->id}/record-receipt";
    }

    protected function defaultBody(): array
    {
        return [
            'receiptRef' => $this->receiptRef,
            'filedOn' => $this->filedOn,
            'filedBy' => $this->filedBy,
            'note' => $this->note,
            'mediaId' => $this->mediaId,
        ];
    }
}
