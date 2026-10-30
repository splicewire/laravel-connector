<?php

namespace Splicewire\Client\Requests\Media;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Transcribe a media file into a chart draft and MIDI (queued)
 *
 * Queues a transcription of this media — its six_stem separation (composed by run key, run first when not yet completed), then beats, chords and per-role notes — and answers {queued} only. One run per key: media, separation run key, pipeline name, version and policy digest, resolved stages, params digest, and the plan digest and tempo_prior when sent. Refused (422, by name, nothing queued) for a tempo_prior the beat stage cannot honour and while no transcription pipeline is admitted. Note and melody MIDI are stored as media on the source media's owner. Read the run with GET media/{id}/transcription; a failed run is retried by posting again. Always call with async=true.
 */
class TranscribeMedium extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $id  The UUID of the media.
     * @param  string  $binding  Optional transcription pipeline binding name (music.transcribe.pipeline) that MUST serve this request; a pin fails rather than falls back.
     * @param  array<string, mixed>  $stages  Optional overrides of the pipeline's default stages by stage key (beats, chords, notes.<role>) → stage binding name. A run with any override is answered with gated: false.
     * @param  int  $tempoPrior  The owner's tempo prior, a positive integer BPM. It outranks the plan's; a prior whose band the beat stage cannot honour is refused (422) before anything is queued.
     * @param  array<string, mixed>  $params  Opaque per-pipeline parameters, carried and digested into the run key, never interpreted here.
     * @param  string  $plan  Optional uuid of the composition whose rendered plan produced this take (its frozen render_brief.composition_plan), for plan conformance and as a tempo prior source; its digest enters the run key. Refused (422) until the plan conversion is settled.
     * @param  bool  $async  Run the operation queued (the default) or inline. Pass `false` to dispatch synchronously and receive the outcome in the same request.
     */
    public function __construct(
        protected string $id,
        protected ?string $binding = null,
        protected array $stages = [],
        protected ?int $tempoPrior = null,
        protected array $params = [],
        protected ?string $plan = null,
        protected ?bool $async = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/media/{$this->id}/transcribe";
    }

    protected function defaultBody(): array
    {
        return [
            'binding' => $this->binding,
            'stages' => $this->stages,
            'tempo_prior' => $this->tempoPrior,
            'params' => $this->params,
            'plan' => $this->plan,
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
