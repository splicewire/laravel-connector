<?php

namespace Splicewire\Client\Requests\Media;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Read a media file's transcription run
 *
 * Answers the exact transcription run for the POST's members (binding, stages and params JSON-encoded, tempo_prior, plan) on this media — or, with run_key alone, the exact run a previous answer named, even after the pipeline changed: none, pending, completed with the result (the chart draft in draft coordinates, per-role note MIDI and the melody as media uuids, plan conformance, transcribed seconds, gated, the pipeline that ran), or failed with the named error. A pending run whose lock expired reads failed (stale); a new POST retries. Never starts a run.
 */
class TranscriptionMedium extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The UUID of the media.
     * @param  string  $runKey  A run_key a previous answer carried: reads that exact run of this media, without recomputing today's pipeline, stage, separation or plan identity — so a completed run stays readable after a version or policy change. Sent alone.
     * @param  string  $binding  The pipeline binding name the POST pinned, if any; absent means the default pipeline.
     * @param  string  $stages  The POST body's stages object, JSON-encoded (e.g. {"notes.bass":"music.transcribe.stage.notes.pyin"}). Absent means {}.
     * @param  int  $tempoPrior  The tempo prior the POST sent, if any.
     * @param  string  $params  The POST body's params object, JSON-encoded. JSON because the run key digests typed values and a query string carries only strings. Absent means {}.
     * @param  string  $plan  The plan composition uuid the POST named, if any.
     */
    public function __construct(
        protected string $id,
        protected ?string $runKey = null,
        protected ?string $binding = null,
        protected ?string $stages = null,
        protected ?int $tempoPrior = null,
        protected ?string $params = null,
        protected ?string $plan = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/media/{$this->id}/transcription";
    }

    protected function defaultQuery(): array
    {
        $query = [
            'run_key' => $this->runKey,
            'binding' => $this->binding,
            'stages' => $this->stages,
            'tempo_prior' => $this->tempoPrior,
            'params' => $this->params,
            'plan' => $this->plan,
        ];

        return array_filter($query, fn ($value) => $value !== null);
    }
}
