<?php

namespace Splicewire\Client\Requests\Grounding;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Analyze the cross-source coherence of a grounding source-set (ADR-0076 fusion seam's second
 * plug). Compute-on-demand: a source-set in — the same typed sources generation grounds from
 * (`{context_scope: …}`, `{facts: …}`, `{webhook: …}`) — an analyzed pool out, reporting per
 * configured dimension whether the sources agree/conflict/leave a gap, every source's cited fact
 * retained (never blended). No fetch-by-id, no recorded artifact.
 *
 * The endpoint is vocab-neutral: the caller names the coherence-bearing fields in `config`
 * (`dimension`, `token`, `source`, optional `concept`/`provenance`) — a numerology antenna passes
 * `meta.context` / `meta.archetype`; a different vertical passes its own.
 */
class AnalyzeCoherence extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * `$coherenceConfig` (not `$config`) because Saloon's base Request reserves a `$config`
     * property (its per-request ArrayStore) — a promoted `$config` here would fatally redeclare it.
     *
     * @param  array<int, array<string, mixed>>  $sources  the ordered grounding source-set
     * @param  array{dimension: string, token: string, source: string, concept?: string, provenance?: string, state_key?: string}  $coherenceConfig
     */
    public function __construct(
        protected array $sources,
        protected array $coherenceConfig,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/grounding/coherence';
    }

    protected function defaultBody(): array
    {
        return [
            'sources' => $this->sources,
            'config' => $this->coherenceConfig,
        ];
    }
}
