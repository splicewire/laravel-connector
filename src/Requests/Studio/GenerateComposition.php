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
 * `grounding` pushes an inline grounding snapshot; `schema` pushes an inline generation schema
 * (ADR-0041 / ADR-0039 Rung 3) that overrides the profile's static grammar for this run, generating
 * profile-blind into structured data (`export?format=structured`). `fact_policy` selects how the model
 * may source facts for prose: "strict" (default, write only from the grounding snapshot) or "editorial"
* (draw on own subject knowledge for prose while commercial slots stay grounded + host-rehydrated).
 *
 * Grounding can also come from the platform's OWN corpus instead of an inline `grounding` push:
 * `context_scope_id` names a saved ContextScope (reusable), and `grounding_ref`
 * ({silos?, tags?, query?, limit?}) selects Fragments ad-hoc for a one-off run. Platform precedence,
 * highest to lowest: `context_scope_id` › `grounding_webhook` › `grounding_ref` › inline `grounding`.
 */
class GenerateComposition extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $ideaId  The Idea to promote.
     * @param  array{brief_id?: string, context_scope_id?: string, grounding_ref?: array{silos?: array<int, string>, tags?: array<int, string>, query?: string, limit?: int}, provider?: string, model?: string, pause?: bool, publish?: bool, grounding?: array<string, mixed>, schema?: array<string, mixed>, fact_policy?: string}  $options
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
