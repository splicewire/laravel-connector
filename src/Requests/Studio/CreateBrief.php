<?php

namespace Splicewire\Client\Requests\Studio;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Attach an editorial Brief to an Idea — the active directive that frames generation.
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
        protected string $ideaId,
        protected array $payload = [],
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/studio/briefs';
    }

    protected function defaultBody(): array
    {
        return [
            'idea_id' => $this->ideaId,
            'payload' => $this->payload,
        ];
    }
}
