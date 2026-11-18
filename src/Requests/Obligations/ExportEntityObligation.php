<?php

namespace Splicewire\Client\Requests\Obligations;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Export an obligation's determination
 *
 * One obligation's determination as json or pdf: the obligation, its entity, the facts the rule read with the values the determining run read, the run, and the decision-support notice. The platform files and pays nothing.
 */
class ExportEntityObligation extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The identifier of the entity obligation.
     * @param  string  $format  Which representation to deliver — one of `json`, `pdf`. Defaults to `json`. A value outside that set comes back 422 on `format`, before the operation runs.
     */
    public function __construct(
        protected string $id,
        protected ?string $format = 'json',
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/entity-obligations/{$this->id}/export";
    }

    protected function defaultQuery(): array
    {
        $query = [
            'format' => $this->format,
        ];

        return array_filter($query, fn ($value) => $value !== null);
    }
}
