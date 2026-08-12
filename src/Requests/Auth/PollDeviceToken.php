<?php

namespace Splicewire\Client\Requests\Auth;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * RFC 8628 §3.4 device access token request. Spec-excluded (no OpenAPI entry — same residue
 * boundary as {@see Login}/{@see RequestDeviceCode}): unauthenticated, polled repeatedly until
 * the operator approves/denies in-browser or the device code expires.
 */
class PollDeviceToken extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function resolveEndpoint(): string
    {
        return '/api/device/token';
    }

    public function __construct(protected string $deviceCode) {}

    protected function defaultBody(): array
    {
        return [
            'device_code' => $this->deviceCode,
            'grant_type' => 'urn:ietf:params:oauth:grant-type:device_code',
        ];
    }
}
