<?php

namespace Splicewire\Client\Requests\Compositions;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Publish Composition
 *
 * Mark a Composition published and compile its deliverable through the profile's renderer.
 *
 * The Composition itself remains the durable, editable source — its cells are untouched — and the
 * compiled deliverable is captured in a lineage snapshot recording the exported body, its format,
 * a content hash, and which cells produced it.
 *
 * `meta` says what the publish recorded: where the piece went (`destination`), whether it went
 * straight from draft without review (`reviewSkipped`), and who published it (`publishedBy`). A
 * publish the workflow refuses answers 422 `{code, message, errors}`: the refusing guard's key (or
 * `composition.nothing_to_publish` for a piece that compiles no document) and a one-sentence reason.
 */
class PublishComposition extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $id  The UUID of the composition.
     * @param  string  $format  The deliverable format the profile renderer compiles. Defaults to `html`.
     */
    public function __construct(
        protected string $id,
        protected ?string $format = 'html',
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/splice/compositions/{$this->id}/publish";
    }

    protected function defaultBody(): array
    {
        return [
            'format' => $this->format,
        ];
    }
}
