<?php

namespace Splicewire\Client\Requests\Studio;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Run the Studio lifecycle from an Idea: promote it into a Composition shaped by its
 * active (or given) Brief, record the Idea->Composition lineage, and optionally publish.
 *
 * `grounding` is the ONE grounding input (ADR-0076): an ordered typed source list —
 * `{context_scope: "id"}` (saved scope), `{context_scope: {silos?, tags?, query?, limit?}}`
 * (ad-hoc selector), `{webhook: {endpoint, token?, input?}}` (pulled at generation time),
 * `{facts: {group: [entries]}}` (inline push) — that JOINS the schema-declared set by default
 * (later sources refine earlier ones; token collisions resolve last-write-wins in list order),
 * or `{replace: true, sources: [...]}` to substitute it entirely. The platform resolves each
 * source, fuses the results (`composition.fuse.*`), and freezes the self-describing
 * `{strategy, sources, snapshot}` record on the Composition. The retired `context_scope_id` /
 * `grounding_ref` keys are still accepted for one deprecation cycle and shim into the list.
 *
 * `schema` pushes an inline generation schema (ADR-0041 / ADR-0039 Rung 3) that overrides the
 * profile's static grammar for this run, generating profile-blind into structured data
 * (`export?format=structured`). `fact_policy` selects how the model may source facts for prose:
 * "strict" (default, write only from the grounding pool) or "editorial" (draw on own subject
 * knowledge for prose while commercial slots stay grounded + host-rehydrated).
 */
class GenerateComposition extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $ideaId  The Idea to promote.
     * @param  array{brief_id?: string, grounding?: array<int|string, mixed>, provider?: string, model?: string, pause?: bool, publish?: bool, schema?: array<string, mixed>, fact_policy?: string}  $options
     */
    public function __construct(
        protected string $ideaId,
        protected array $options = [],
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/studio/ideas/{$this->ideaId}/generate-composition";
    }

    protected function defaultBody(): array
    {
        return $this->options;
    }
}
