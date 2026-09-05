<?php

namespace Splicewire\Client\Requests\Auth;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * The `Request` rides alongside the typed `LoginInputData` for the User-Agent (token name) and the
 * remember flag; `LoginInputData` carries + validates the credentials.
 */
class CreateLogin extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $credentials
     */
    public function __construct(
        protected array $credentials = [],
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/login';
    }

    protected function defaultBody(): array
    {
        return $this->credentials;
    }
}
