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
 */
class GenerateComposition extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $ideaId  The Idea to promote.
     * @param  array{brief_id?: string, context_scope_id?: string, provider?: string, model?: string, pause?: bool, publish?: bool, grounding?: array<string, mixed>, schema?: array<string, mixed>, fact_policy?: string}  $options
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
