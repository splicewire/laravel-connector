<?php

namespace Splicewire\Client\Requests\Studio;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create an Idea
 *
 * Create the seed a Composition is later realized from. The `profile` decides what kind of work
 * this is and therefore what shape `payload` takes.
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
        protected ?string $profile = null,
        protected ?array $payload = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/splice/tower/studio/ideas';
    }

    protected function defaultBody(): array
    {
        return [
            'profile' => $this->profile,
            'payload' => $this->payload,
        ];
    }
}
