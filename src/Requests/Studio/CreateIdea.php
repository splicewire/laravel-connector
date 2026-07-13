<?php

namespace Splicewire\Client\Requests\Studio;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create a Studio Idea — the profile-discriminated seed a Composition is realized from.
 */
class CreateIdea extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $profile  The composition profile discriminator (e.g. "content").
     * @param  array<string, mixed>  $payload  The profile-typed idea payload.
     */
    public function __construct(
        protected string $profile,
        protected array $payload = [],
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/studio/ideas';
    }

    protected function defaultBody(): array
    {
        return [
            'profile' => $this->profile,
            'payload' => $this->payload,
        ];
    }
}
