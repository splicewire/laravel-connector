<?php

namespace Splicewire\Client\Requests\Determination;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Record a diligence disclosure
 *
 * Records an immutable entity-governance Disclosure of what the platform holds for the entity in the requested registration states: charter and authority, tax and standing, equity and governance, with every gap listed. A record, not a submission: the platform files and pays nothing, and a tax reads "CPA determines". Export it with disclosures/{id}/export.
 */
class CreateRecordDiligence extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $entityId  The entity the record is about. Authorized in the handler: naming an entity grants nothing.
     * @param  array<string, mixed>  $jurisdictions  The states to cover; the record covers those of them the entity holds a registration in.
     * @param  string  $asOf  YYYY-MM-DD; today when omitted or null. A record speaks to what the platform holds now, so only today is accepted.
     */
    public function __construct(
        protected string $entityId,
        protected array $jurisdictions,
        protected ?string $asOf = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/disclosures/record-diligence';
    }

    protected function defaultBody(): array
    {
        return [
            'entityId' => $this->entityId,
            'jurisdictions' => $this->jurisdictions,
            'asOf' => $this->asOf,
        ];
    }
}
