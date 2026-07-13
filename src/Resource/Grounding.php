<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Data\CoherenceAnalysis;
use Splicewire\Client\Requests\Grounding\AnalyzeCoherence;
use Splicewire\Client\Resource;

/**
 * Grounding — the antenna-facing read over the platform's grounding fusion seam (ADR-0076). Today
 * it exposes the compute-on-demand coherence analysis: hand it a grounding source-set (the same
 * typed sources you'd ground a generation from) plus a `config` naming the coherence-bearing
 * fields, and it returns the analyzed pool (per-dimension agree/conflict/gap, cited facts retained).
 */
class Grounding extends Resource
{
    /**
     * Analyze a grounding source-set for cross-source coherence (raw response).
     *
     * @param  array<int, array<string, mixed>>  $sources  the ordered grounding source-set
     * @param  array{dimension: string, token: string, source: string, concept?: string, provenance?: string, state_key?: string}  $config
     */
    public function coherence(array $sources, array $config): Response
    {
        return $this->connector->send(new AnalyzeCoherence($sources, $config));
    }

    /**
     * Analyze a grounding source-set for cross-source coherence, typed.
     *
     * @param  array<int, array<string, mixed>>  $sources
     * @param  array{dimension: string, token: string, source: string, concept?: string, provenance?: string, state_key?: string}  $config
     */
    public function analyzeCoherence(array $sources, array $config): CoherenceAnalysis
    {
        return CoherenceAnalysis::fromResponse($this->coherence($sources, $config));
    }
}
