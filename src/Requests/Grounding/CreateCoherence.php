<?php

namespace Splicewire\Client\Requests\Grounding;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create Coherence
 *
 * Analyze the cross-source coherence of a grounding source-set (ADR-0076 fusion seam's second plug).
 * Compute-on-demand: a source-set in — the same typed sources generation grounds from — an analyzed
 * pool out, reporting per configured dimension whether the sources agree/conflict/leave a gap, every
 * source's cited fact retained (never blended). The endpoint is vocab-neutral: the caller names the
 * coherence-bearing fields in `config` (`dimension`, `token`, `source`, optional `concept`/`provenance`).
 */
class CreateCoherence extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $sources  The ordered grounding source-set (at least one).
     * @param  array<string, mixed>  $configField  The coherence config (dimension, token, source, ...).
     */
    public function __construct(
        protected array $sources,
        protected array $configField,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/grounding/coherence';
    }

    protected function defaultBody(): array
    {
        return [
            'sources' => $this->sources,
            'config' => $this->configField,
        ];
    }
}
