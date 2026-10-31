<?php

namespace Splicewire\Client\Requests\Media;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Synthesize a MIDI media file to audio (queued)
 *
 * Queues a synthesis of this MIDI media into a mastered MP3 by the platform's one FluidSynth binding, and answers 202 with {queued, run_key}: the exact run admitted or found. Takes no body. One run per key: media, binding name and binding version, so a repeat POST of unchanged MIDI runs and charges nothing. Read the run with GET media/{id}/synthesis?run_key=… until completed or failed; none on that exact key is terminal. A failed run — including one whose binding version changed while it was queued (synthesize_failed) — is retried only by posting again, which keys the current version. Always call with async=true.
 */
class SynthesizeMedium extends Request
{
    protected Method $method = Method::POST;

    /**
     * @param  string  $id  The UUID of the media.
     * @param  bool  $async  Run the operation queued (the default) or inline. Pass `false` to dispatch synchronously and receive the outcome in the same request.
     */
    public function __construct(
        protected string $id,
        protected ?bool $async = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/media/{$this->id}/synthesize";
    }

    protected function defaultQuery(): array
    {
        $query = [
            'async' => $this->async,
        ];

        return array_filter($query, fn ($value) => $value !== null);
    }
}
