<?php

namespace Splicewire\Client\Requests\Compositions;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Studio Export
 *
 * Read operation `export` on the `compositions` resource.
 */
class ExportComposition extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The UUID of the composition.
     * @param  string  $format  Which representation to deliver — one of `raw`, `markdown`, `html`, `fountain`, `ics`, `rss`, `structured`. Defaults to `html`. A value outside that set comes back 422 on `format`, before the operation runs.
     */
    public function __construct(
        protected string $id,
        protected ?string $format = 'html',
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/splice/compositions/{$this->id}/export";
    }

    protected function defaultQuery(): array
    {
        $query = [
            'format' => $this->format,
        ];

        return array_filter($query, fn ($value) => $value !== null);
    }
}
