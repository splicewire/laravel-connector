<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Data\AnalysisResult;
use Splicewire\Client\Requests\Media\AnalyzeMedium;
use Splicewire\Client\Requests\Media\DownloadMedium;
use Splicewire\Client\Resource;

class Media extends Resource
{
    public function downloadMedium(string $id): Response
    {
        return $this->connector->send(new DownloadMedium($id));
    }

    public function analyzeMedium(
        string $id,
        string $measurement,
        array $params = [],
        ?string $binding = null,
    ): Response {
        return $this->connector->send(new AnalyzeMedium($id, $measurement, $params, $binding, false));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function analyze(
        string $id,
        string $measurement,
        array $params = [],
        ?string $binding = null,
    ): AnalysisResult {
        return AnalysisResult::fromResponse($this->analyzeMedium($id, $measurement, $params, $binding));
    }
}
