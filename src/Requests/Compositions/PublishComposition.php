<?php

namespace Splicewire\Client\Requests\Compositions;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Publish a Composition — status -> published, export the deliverable, snapshot the lineage.
 */
class PublishComposition extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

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
        return "/api/v1/splice/compositions/{$this->id}/publish";
    }

    protected function defaultBody(): array
    {
        return ['format' => $this->format];
    }
}
