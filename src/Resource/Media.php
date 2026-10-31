<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Data\AnalysisResult;
use Splicewire\Client\Data\SeparationDispatchData;
use Splicewire\Client\Data\SeparationRunData;
use Splicewire\Client\Data\SynthesisDispatchData;
use Splicewire\Client\Data\SynthesisRunData;
use Splicewire\Client\Data\TranscriptionDispatchData;
use Splicewire\Client\Data\TranscriptionRunData;
use Splicewire\Client\Requests\Media\AnalyzeMedium;
use Splicewire\Client\Requests\Media\DownloadMedium;
use Splicewire\Client\Requests\Media\ListSynthesi;
use Splicewire\Client\Requests\Media\SeparateMedium;
use Splicewire\Client\Requests\Media\SeparationMedium;
use Splicewire\Client\Requests\Media\SynthesizeMedium;
use Splicewire\Client\Requests\Media\TranscribeMedium;
use Splicewire\Client\Requests\Media\TranscriptionMedium;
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

    public function transcribeMedium(
        string $id,
        ?string $binding = null,
        array $stages = [],
        ?int $tempoPrior = null,
        array $params = [],
        ?string $plan = null,
    ): Response {
        return $this->connector->send(new TranscribeMedium($id, $binding, $stages, $tempoPrior, $params, $plan, true));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function transcribe(
        string $id,
        ?string $binding = null,
        array $stages = [],
        ?int $tempoPrior = null,
        array $params = [],
        ?string $plan = null,
    ): TranscriptionDispatchData {
        return TranscriptionDispatchData::fromResponse($this->transcribeMedium($id, $binding, $stages, $tempoPrior, $params, $plan));
    }

    public function transcriptionMedium(
        string $id,
        ?string $runKey = null,
        ?string $binding = null,
        ?string $stages = null,
        ?int $tempoPrior = null,
        ?string $params = null,
        ?string $plan = null,
    ): Response {
        return $this->connector->send(new TranscriptionMedium($id, $runKey, $binding, $stages, $tempoPrior, $params, $plan));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function transcription(
        string $id,
        ?string $runKey = null,
        ?string $binding = null,
        ?string $stages = null,
        ?int $tempoPrior = null,
        ?string $params = null,
        ?string $plan = null,
    ): TranscriptionRunData {
        return TranscriptionRunData::fromResponse($this->transcriptionMedium($id, $runKey, $binding, $stages, $tempoPrior, $params, $plan));
    }

    public function synthesizeMedium(string $id): Response
    {
        return $this->connector->send(new SynthesizeMedium($id, true));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function synthesize(string $id): SynthesisDispatchData
    {
        return SynthesisDispatchData::fromResponse($this->synthesizeMedium($id));
    }

    public function synthesisMedium(string $id, ?string $runKey = null): Response
    {
        return $this->connector->send(new ListSynthesi($id, $runKey));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function synthesis(string $id, ?string $runKey = null): SynthesisRunData
    {
        return SynthesisRunData::fromResponse($this->synthesisMedium($id, $runKey));
    }
}
