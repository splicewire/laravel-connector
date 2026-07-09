<?php

namespace Splicewire\Client\Requests\Intake;

use Saloon\Contracts\Authenticator;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Auth\TokenAuthenticator;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Satellite→central section relay: a satellite collected a section on its own site and forwards it
 * to the central relay receiver, which boots the target tenant and accretes the section onto the
 * intended Entity (fragments/silo/provenance in the tenant's schema).
 *
 * Machine-to-machine: guarded by the shared `central_relay` token, NOT the tenant `auth:sanctum`
 * bearer. That token is passed per-request here so this request authenticates with the central
 * secret while the same connector's other intake calls keep using the tenant bearer — the two auth
 * contexts stay distinct on one connector via {@see defaultAuth()} (request auth overrides connector
 * auth).
 */
class RelaySection extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $payload  `{tenant, entity_id, section, payload, origin?,
     *                                         submission_id?}` per the central relay contract.
     */
    public function __construct(
        protected array $payload,
        protected string $token,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/schema-forms/relay-section';
    }

    protected function defaultBody(): array
    {
        return $this->payload;
    }

    protected function defaultAuth(): ?Authenticator
    {
        return new TokenAuthenticator($this->token);
    }
}
