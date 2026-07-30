<?php

namespace Splicewire\Client\Requests\Compositions;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Schema-driven, grounded generation of an EXISTING Composition's cells
 * (POST /api/v1/splice/compositions/{id}/generate). Distinct from the Studio flow
 * (idea → composition): this generates directly against a composition already created.
 *
 * The body carries the same generation inputs the endpoint accepts: `grounding` (ADR-0076
 * ordered source list), `schema`/`schema_ref` (inline or registered grammar override),
 * `beat_guidance`, `fact_policy`, `provider`/`model`, and — for the first-party dogfood
 * loopback (ADR-0093) — `system_prompt` and `seed`, so a host self-call loses no fidelity
 * versus the in-process path.
 */
class GenerateComposition extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $id  The Composition to generate into.
     * @param  array<string, mixed>  $options
     */
    public function __construct(
        protected string $id,
        protected array $options = [],
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/splice/compositions/{$this->id}/generate";
    }

    protected function defaultBody(): array
    {
        return $this->options;
    }
}
