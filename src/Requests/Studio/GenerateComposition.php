<?php

namespace Splicewire\Client\Requests\Studio;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Generate a Composition from an Idea
 *
 * Promote an Idea into a Composition, shaped by its active Brief (or one you name), recording the
 * lineage between them and optionally publishing the result.
 *
 * `grounding` is the single grounding input: an ordered list of typed sources —
 * `{context_scope: "id"}` (saved scope), `{context_scope: {silos?, tags?, query?, limit?}}`
 * (ad-hoc selector), `{webhook: {endpoint, token?, input?}}` (pulled at generation time),
 * `{facts: {group: [entries]}}` (inline push). By default these JOIN whatever the schema already
 * declares, with later sources refining earlier ones and collisions resolving last-write-wins in list
 * order; send `{replace: true, sources: [...]}` to substitute the set entirely.
 *
 * Each source is resolved, the results fused, and the resulting `{strategy, sources, snapshot}`
 * record frozen onto the Composition, so what grounded a generation stays inspectable afterwards.
 *
 * `schema` supplies an inline generation schema that overrides the profile's own grammar for this
 * run, generating into structured data instead. `fact_policy` decides how the model may source facts
 * for prose: `strict` (the default — write only from the grounding pool) or `editorial` (draw on its
 * own subject knowledge for prose, while commercial slots stay grounded).
 */
class GenerateComposition extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $ideaId  The ID of the idea.
     * @param  array<string, mixed>  $options
     */
    public function __construct(
        protected string $ideaId,
        protected array $options = [],
    ) {}

    public function resolveEndpoint(): string
    {
        return "/splice/tower/studio/ideas/{$this->ideaId}/generate-composition";
    }

    protected function defaultBody(): array
    {
        return $this->options;
    }
}
