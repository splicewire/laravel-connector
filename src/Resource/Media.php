<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Data\AnalysisResult;
use Splicewire\Client\Requests\Media\CreateAnalysis;
use Splicewire\Client\Requests\Media\DownloadMedium;
use Splicewire\Client\Resource;

class Media extends Resource
{
    public function downloadMedium(string $id): Response
    {
        return $this->connector->send(new DownloadMedium($id));
    }

    /**
     * Analyse the audio a media uuid holds — `POST media/{id}/analyze`, in-band (raw response).
     *
     * @param  array<string, mixed>  $params  opaque per-binding parameters
     * @param  string|null  $binding  a binding that MUST serve this request; null for the default path
     */
    public function createAnalysis(string $id, string $measurement, array $params = [], ?string $binding = null): Response
    {
        return $this->connector->send(new CreateAnalysis($id, $measurement, $params, $binding));
    }

    /**
     * Analyse the audio a media uuid holds, typed (voice-profile 34). The result's `artifactRef` is a
     * platform media uuid; fetch the dense body with {@see downloadMedium()}.
     *
     * @param  array<string, mixed>  $params
     */
    public function analyze(string $id, string $measurement, array $params = [], ?string $binding = null): AnalysisResult
    {
        return AnalysisResult::fromResponse($this->createAnalysis($id, $measurement, $params, $binding));
    }
}
