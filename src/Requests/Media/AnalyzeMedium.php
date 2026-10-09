<?php

namespace Splicewire\Client\Requests\Media;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Analyze Media
 *
 * Task operation `analyze` on the `media` resource — honours the `?async` flag to run queued or inline.
 */
class AnalyzeMedium extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $id  The UUID of the media.
     * @param  string  $measurement  The capability wanted, e.g. f0_range. Never the analyser — the platform resolves that.
     * @param  array<string, mixed>  $params  Opaque per-binding parameters, carried and digested, never interpreted here.
     * @param  string  $binding  Optional binding name that MUST serve this request (a profile recomputed for comparison). Not the default path.
     * @param  bool  $async  Run the operation queued (the default) or inline. Pass `false` to dispatch synchronously and receive the outcome in the same request.
     */
    public function __construct(
        protected string $id,
        protected string $measurement,
        protected array $params = [],
        protected ?string $binding = null,
        protected ?bool $async = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/media/{$this->id}/analyze";
    }

    protected function defaultBody(): array
    {
        return [
            'measurement' => $this->measurement,
            'params' => $this->params,
            'binding' => $this->binding,
        ];
    }

    protected function defaultQuery(): array
    {
        $query = [
            'async' => $this->async,
        ];

        return array_filter($query, fn ($value) => $value !== null);
    }
}
