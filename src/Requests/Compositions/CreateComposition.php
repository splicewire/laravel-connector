<?php

namespace Splicewire\Client\Requests\Compositions;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create Composition
 */
class CreateComposition extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $payload
     */
    public function __construct(
        protected array $payload = [],
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/splice/compositions';
    }

    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
