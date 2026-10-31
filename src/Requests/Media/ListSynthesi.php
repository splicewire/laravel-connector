<?php

namespace Splicewire\Client\Requests\Media;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Read a MIDI media file's synthesis run
 *
 * Answers one synthesis run of this media: with run_key (the POST's answer), that exact run; without it, the run under today's binding version. none, pending, completed with audio_ref (the composite's media uuid) and result {targetUrl (freshly signed), renderSeconds, wallSeconds: null}, or failed with the named error (environment_unavailable, not_midi, synthesize_failed, stale, composite_gone). none on an exact run_key is terminal; a failed run is retried by posting again. Never starts a run.
 */
class ListSynthesi extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The UUID of the media.
     * @param  string  $runKey  The run_key the POST answered: reads that exact run of this media, so it stays readable after a binding version change. Absent reads the run under today's version.
     */
    public function __construct(
        protected string $id,
        protected ?string $runKey = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/media/{$this->id}/synthesis";
    }

    protected function defaultQuery(): array
    {
        $query = [
            'run_key' => $this->runKey,
        ];

        return array_filter($query, fn ($value) => $value !== null);
    }
}
