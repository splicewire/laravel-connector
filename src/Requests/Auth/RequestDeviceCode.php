<?php

namespace Splicewire\Client\Requests\Auth;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * RFC 8628 §3.1 device authorization request. Spec-excluded (no OpenAPI entry — same residue
 * boundary as {@see Login}): unauthenticated, called before this site holds any token at all.
 */
class RequestDeviceCode extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function resolveEndpoint(): string
    {
        return '/api/device/code';
    }

    /**
     * @param  string  $label  A human-readable identifier for the pairing beam site (e.g. its
     *                         hostname), shown on the browser approval screen so the operator
     *                         knows what they're approving.
     */
    public function __construct(protected string $label) {}

    protected function defaultBody(): array
    {
        return ['label' => $this->label];
    }
}
