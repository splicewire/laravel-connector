<?php

namespace Splicewire\Client\Requests\Compositions;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Generate Composition cells
 *
 * Runs the schema-driven, grounded interpreter for the composition's profile,
 * freezes the grounding snapshot onto the composition, and persists the realized
 * grid as cells. Synchronous; the work is bounded per composition.
 */
class GenerateComposition extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $id  The UUID of the composition.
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
