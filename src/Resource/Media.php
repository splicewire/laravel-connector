<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Data\AnalysisResult;
use Splicewire\Client\Data\SeparationDispatchData;
use Splicewire\Client\Data\SeparationRunData;
use Splicewire\Client\Requests\Media\AnalyzeMedium;
use Splicewire\Client\Requests\Media\DownloadMedium;
use Splicewire\Client\Requests\Media\SeparateMedium;
use Splicewire\Client\Requests\Media\SeparationMedium;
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

    public function separateMedium(
        string $id,
        ?string $stemSet = 'two_stem',
        array $params = [],
        ?string $binding = null,
    ): Response {
        return $this->connector->send(new SeparateMedium($id, $stemSet, $params, $binding, true));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function separate(
        string $id,
        ?string $stemSet = 'two_stem',
        array $params = [],
        ?string $binding = null,
    ): SeparationDispatchData {
        return SeparationDispatchData::fromResponse($this->separateMedium($id, $stemSet, $params, $binding));
    }

    public function separationMedium(
        string $id,
        ?string $stemSet = 'two_stem',
        ?string $params = null,
        ?string $binding = null,
    ): Response {
        return $this->connector->send(new SeparationMedium($id, $stemSet, $params, $binding));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function separation(
        string $id,
        ?string $stemSet = 'two_stem',
        ?string $params = null,
        ?string $binding = null,
    ): SeparationRunData {
        return SeparationRunData::fromResponse($this->separationMedium($id, $stemSet, $params, $binding));
    }
}
