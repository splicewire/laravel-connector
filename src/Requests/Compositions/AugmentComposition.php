<?php

namespace Splicewire\Client\Requests\Compositions;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Augment a composition through the music loop (queued)
 *
 * Queues a run of the music augmentation loop over the brief — the tenant's bound Arranger arranges each pass, the platform samples, mixes and measures, and the best candidate is kept — and answers {queued} only. The run key is the composition, the brief digest, the loop version and the Arranger binding revision pinned now. Read the run with GET compositions/{id}/augmentation?brief_digest=…; a failed run is retried by posting again. Refused with 422 and an AugmentationErrorData body, creating no run, when no Arranger is bound (binding_absent), the binding is pending or paused (binding_inactive), or the brief's worst case exceeds the job timeout (budget_exceeded: lower max_iterations, or turn the AI listener off).
 */
class AugmentComposition extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $id  The UUID of the composition.
     * @param  array<string, mixed>  $brief  The music to realise and how many passes the loop may run (1 to 3), with optional mix overrides and the AI listener flag.
     * @param  bool  $async  Run the operation queued (the default) or inline. Pass `false` to dispatch synchronously and receive the outcome in the same request.
     */
    public function __construct(
        protected string $id,
        protected array $brief,
        protected ?bool $async = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/splice/compositions/{$this->id}/augment";
    }

    protected function defaultBody(): array
    {
        return [
            'brief' => $this->brief,
        ];
    }

    protected function defaultQuery(): array
    {
        $query = [
            'async' => $this->async,
        ];

        return array_filter($query, fn ($value) => $value !== null);
    }
}
