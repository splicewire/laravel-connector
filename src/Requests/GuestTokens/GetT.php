<?php

namespace Splicewire\Client\Requests\GuestTokens;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Resolve guest token
 *
 * Validate a guest token and return its current landing destination.
 */
class GetT extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $token,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/t/{$this->token}";
    }
}
