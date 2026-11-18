<?php

namespace Splicewire\Client\Requests\Studio;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create a Brief
 *
 * Attach an editorial Brief to an Idea — the directive that frames how generation should treat it:
 * angle, audience, tone, constraints.
 */
class CreateBrief extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $ideaId  The Idea this Brief frames.
     * @param  array<string, mixed>  $payload  The profile-typed brief payload (angle/audience/tone/constraints).
     */
    public function __construct(
        protected ?string $ideaId = null,
        protected ?array $payload = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/splice/tower/studio/briefs';
    }

    protected function defaultBody(): array
    {
        return [
            'ideaId' => $this->ideaId,
            'payload' => $this->payload,
        ];
    }
}
