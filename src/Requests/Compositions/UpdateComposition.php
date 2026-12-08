<?php

namespace Splicewire\Client\Requests\Compositions;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update Composition
 *
 * An `expectedRevision` the composition has moved past answers 409 `tower_composition_revision_stale` with its current
 * `revision`, nothing written (particle-editor G4, owner ruling B); without one the write is not checked.
 */
class UpdateComposition extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $id  The UUID of the composition.
     * @param  array<string, mixed>  $payload
     */
    public function __construct(
        protected string $id,
        protected array $payload = [],
    ) {}

    public function resolveEndpoint(): string
    {
        return "/splice/tower/compositions/{$this->id}";
    }

    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
