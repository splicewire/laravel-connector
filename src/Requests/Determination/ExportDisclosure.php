<?php

namespace Splicewire\Client\Requests\Determination;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Disclosure Export
 *
 * Read operation `export` on the `disclosures` resource.
 */
class ExportDisclosure extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The UUID of the disclosure.
     * @param  string  $format  Which representation to deliver — one of `html`, `pdf`, `json`. Defaults to `html`. A value outside that set comes back 422 on `format`, before the operation runs.
     */
    public function __construct(
        protected string $id,
        protected ?string $format = 'html',
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/disclosures/{$this->id}/export";
    }

    protected function defaultQuery(): array
    {
        $query = [
            'format' => $this->format,
        ];

        return array_filter($query, fn ($value) => $value !== null);
    }
}
