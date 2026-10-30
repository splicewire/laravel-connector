<?php

namespace Splicewire\Client\Requests\SatelliteInvocables;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Bind a satellite to a capability
 *
 * Phase one of a satellite binding: records your satellite's endpoint for one bindable platform capability as a pending binding and mints its signing secret, returned in this response only. Install the secret on your satellite, then activate the binding. A pending binding is never called and expires after 24 hours. Creating again while one is pending replaces it with a new secret; creating while one is active starts a rotation beside it.
 */
class CreateSatelliteInvocable extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $capability  The platform capability your satellite answers, e.g. `music.render.midi` (the Arranger). Only capabilities on the platform's bindable allow-list are accepted; any other is refused with `capability_not_bindable`.
     * @param  string  $endpoint  The URL on your satellite the platform will POST signed calls to, e.g. `https://studio.example/api/splicewire/invocables/music.render.midi`.
     */
    public function __construct(
        protected string $capability,
        protected string $endpoint,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/conduits/satellite-invocables';
    }

    protected function defaultBody(): array
    {
        return [
            'capability' => $this->capability,
            'endpoint' => $this->endpoint,
        ];
    }
}
