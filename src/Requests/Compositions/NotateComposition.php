<?php

namespace Splicewire\Client\Requests\Compositions;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Engrave a composition's notation (queued)
 *
 * Queues a notation run of the request — MusicXML, SVG pages, PDF and the chord chart, as `formats` names — against this composition and answers {queued} only. Identical requests are one run: the run key is the composition, the request digest (every member but `source`) and the binding's name and version. Read the run with GET compositions/{id}/notation?request_digest=…; a failed run is retried by posting again.
 */
class NotateComposition extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $id  The UUID of the composition.
     * @param  array<string, mixed>  $request
     * @param  bool  $async  Run the operation queued (the default) or inline. Pass `false` to dispatch synchronously and receive the outcome in the same request.
     */
    public function __construct(
        protected string $id,
        protected array $request = [],
        protected ?bool $async = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/splice/compositions/{$this->id}/notate";
    }

    protected function defaultBody(): array
    {
        return $this->request;
    }

    protected function defaultQuery(): array
    {
        $query = [
            'async' => $this->async,
        ];

        return array_filter($query, fn ($value) => $value !== null);
    }
}
