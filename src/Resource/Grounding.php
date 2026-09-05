<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Data\CoherenceAnalysis;
use Splicewire\Client\Requests\Grounding\CreateCoherence;
use Splicewire\Client\Resource;

class Grounding extends Resource
{
    public function coherence(array $sources = [], array $config = []): Response
    {
        return $this->connector->send(new CreateCoherence($sources, $config));
    }

    /**
     * Typed response view through the generated transport adapter.
     */
    public function analyzeCoherence(array $sources = [], array $config = []): CoherenceAnalysis
    {
        return CoherenceAnalysis::fromResponse($this->coherence($sources, $config));
    }
}
