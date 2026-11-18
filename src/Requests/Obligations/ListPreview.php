<?php

namespace Splicewire\Client\Requests\Obligations;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Preview a change's obligations
 *
 * What one proposed section edit would do to the entity's obligations: before and after from the same evaluator an assessment run records with, with delta kinds, annual cost before and after ("CPA determines" when a tax is part of it), one-time costs, posture notes and provenance. Nothing is written, submitted or run. Decision support only: the platform files and pays nothing.
 */
class ListPreview extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $entityId  The entity whose obligations the edit would change. Authorized in the handler: naming an entity grants nothing.
     * @param  string  $sectionKey  The intake section the edit replaces.
     * @param  array<string, mixed>  $fields  The section's proposed answer, whole, as a submit would send it.
     * @param  string  $effectiveDate  The date the change takes effect, YYYY-MM-DD; today when omitted.
     */
    public function __construct(
        protected ?string $entityId = null,
        protected ?string $sectionKey = null,
        protected array $fields = [],
        protected ?string $effectiveDate = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/entity-obligations/preview';
    }

    protected function defaultQuery(): array
    {
        $query = [
            'entityId' => $this->entityId,
            'sectionKey' => $this->sectionKey,
            'fields' => $this->fields,
            'effectiveDate' => $this->effectiveDate,
        ];

        return array_filter($query, fn ($value) => $value !== null);
    }
}
