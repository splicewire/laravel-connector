<?php

namespace Splicewire\Client\Requests\Compositions;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Export a Composition's cells to a single deliverable document. Returns the RAW compiled
 * body with its content type (not the JSON envelope) — html|markdown|raw.
 */
class ExportComposition extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The Composition id.
     * @param  string  $format  Deliverable format (markdown|html|raw).
     */
    public function __construct(
        protected string $id,
        protected string $format = 'html',
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/splice/compositions/{$this->id}/export";
    }

    protected function defaultQuery(): array
    {
        return ['format' => $this->format];
    }
}
