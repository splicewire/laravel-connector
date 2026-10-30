<?php

namespace Splicewire\Client\Requests\Media;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Separate a media file into stems (queued)
 *
 * Queues a separation run of this media into a stem set — two_stem (vocals, instrumental; the default) or six_stem (vocals, drums, bass, guitar, piano, other, instrumental) — and answers {queued} only. One run per key: media, stem_set, binding name and version, params digest. Each stem is stored losslessly as a media row on the source media's owner with its levels. Read the run with GET media/{id}/separation?stem_set=…; a failed run is retried by posting again. Always call with async=true: a run takes minutes.
 */
class SeparateMedium extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $id  The UUID of the media.
     * @param  string  $stemSet  two_stem (vocals, instrumental; the default) or six_stem (vocals, drums, bass, guitar, piano, other, instrumental).
     * @param  array<string, mixed>  $params  Opaque per-binding parameters, carried and digested into the run key, never interpreted here.
     * @param  string  $binding  Optional separation binding name that MUST serve this request; a pin fails rather than falls back.
     * @param  bool  $async  Run the operation queued (the default) or inline. Pass `false` to dispatch synchronously and receive the outcome in the same request.
     */
    public function __construct(
        protected string $id,
        protected ?string $stemSet = 'two_stem',
        protected array $params = [],
        protected ?string $binding = null,
        protected ?bool $async = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/media/{$this->id}/separate";
    }

    protected function defaultBody(): array
    {
        return [
            'stem_set' => $this->stemSet,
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
