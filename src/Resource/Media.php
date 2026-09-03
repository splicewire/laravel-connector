<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Data\AnalysisResult;
use Splicewire\Client\Requests\Media\AnalyzeMedium;
use Splicewire\Client\Requests\Media\DownloadMedium;
use Splicewire\Client\Resource;

/**
 * Hand Resource (denied in the flagship's `config/codegen.php`, the Grounding hybrid ruling): the two
 * REQUESTS regenerate from the spec; this class adds the typed `analyze(): AnalysisResult` over the raw
 * send, riding the hand `Data/AnalysisResult` adapter the spine data-map cannot emit.
 */
class Media extends Resource
{
    public function downloadMedium(string $id): Response
    {
        return $this->connector->send(new DownloadMedium($id));
    }

    /**
     * Analyse the audio a media uuid holds — `POST media/{id}/analyze`, raw response. Sent with
     * `?async=false` so the Task answers in-band: praat over a stem is seconds, and the caller hands
     * the result straight to its recorder.
     *
     * @param  array<string, mixed>  $params  opaque per-binding parameters
     * @param  string|null  $binding  a binding that MUST serve this request; null for the default path
     */
    public function analyzeMedium(string $id, string $measurement, array $params = [], ?string $binding = null): Response
    {
        return $this->connector->send(new AnalyzeMedium($id, $measurement, $params, $binding, async: false));
    }

    /**
     * Analyse the audio a media uuid holds, typed (voice-profile 34). The result's `artifactRef` is a
     * platform media uuid; fetch the dense body with {@see downloadMedium()}.
     *
     * @param  array<string, mixed>  $params
     */
    public function analyze(string $id, string $measurement, array $params = [], ?string $binding = null): AnalysisResult
    {
        return AnalysisResult::fromResponse($this->analyzeMedium($id, $measurement, $params, $binding));
    }
}
