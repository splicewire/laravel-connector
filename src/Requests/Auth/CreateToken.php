<?php

namespace Splicewire\Client\Requests\Auth;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Device Token
 */
class CreateToken extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $deviceCode  The opaque device code handed back by `POST api/device/code`. Never displayed to the operator — the operator types the short user code instead.
     * @param  string  $grantType  RFC 8628 grant type. The receiver ignores this field; clients should send the declared default.
     */
    public function __construct(
        protected string $deviceCode,
        protected ?string $grantType = 'urn:ietf:params:oauth:grant-type:device_code',
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/device/token';
    }

    protected function defaultBody(): array
    {
        return [
            'device_code' => $this->deviceCode,
            'grant_type' => $this->grantType,
        ];
    }
}
