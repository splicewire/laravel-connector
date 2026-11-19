<?php

namespace Splicewire\Client\Requests\Grounding;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create Coherence
 *
 * Analyze how well a set of grounding sources agree with one another. Send the same typed sources
 * generation would ground from; get back an analyzed pool reporting, per dimension, whether they
 * agree, conflict, or leave a gap.
 *
 * Every source's cited fact is retained rather than blended, so a conflict stays visible instead of
 * being averaged away.
 *
 * Vocabulary-neutral: name the coherence-bearing fields yourself in `config` (`dimension`, `token`,
 * `source`, and optionally `concept` and `provenance`).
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
        protected array $sources = [],
        protected array $configField = [],
    ) {}

    public function resolveEndpoint(): string
    {
        return '/splice/tower/grounding/coherence';
    }

    protected function defaultBody(): array
    {
        return [
            'sources' => $this->sources,
            'config' => $this->configField,
        ];
    }
}
