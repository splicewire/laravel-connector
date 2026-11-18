<?php

namespace Splicewire\Client\Requests\SatelliteInvocables;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Bind a satellite to a capability
 *
 * Phase one of a satellite binding: records your satellite's endpoint for one bindable platform capability as a pending binding and mints its signing secret, returned in this response only. Install the secret on your satellite, then activate the binding. A pending binding is never called and expires after 24 hours. Creating again while one is pending replaces it with a new secret; creating while one is active starts a rotation beside it. A circuit remote (`remote-invocable`) also takes an `alias`, which names its step `satellite.invocable:<alias>.remote-invocable`; its slot is the alias. A grounding pull (`grounding.pull.<name>`) is called, signed, when a generation pulls `<name>`; a name the platform registers itself is refused with `capability_reserved`.
 */
class CreateSatelliteInvocable extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $capability  The platform capability your satellite answers, e.g. `music.render.midi` (the Arranger), `remote-invocable` (a circuit remote) or `grounding.pull.<name>` (a grounding pull; `<name>` is up to 64 lower-case letters and digits, in groups joined by a single `-` or `_`). Only capabilities on the platform's bindable allow-list are accepted; any other is refused with `capability_not_bindable`.
     * @param  string  $endpoint  The URL on your satellite the platform will POST signed calls to, e.g. `https://studio.example/api/splicewire/invocables/music.render.midi`.
     * @param  string  $alias  The name the binding is saved by, for a capability whose bindings are aliased (the circuit remote `remote-invocable`): its step is `satellite.invocable:<alias>.remote-invocable`. Required there and must not be `default`; refused with `alias_invalid` for any other capability. Letters, digits, `_` and `-`, starting with a letter or digit (ADR-0110). Creating again with the same alias while one is active starts a rotation.
     */
    public function __construct(
        protected string $capability,
        protected string $endpoint,
        protected ?string $alias = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/splice/tower/conduits/satellite-invocables';
    }

    protected function defaultBody(): array
    {
        return [
            'capability' => $this->capability,
            'endpoint' => $this->endpoint,
            'alias' => $this->alias,
        ];
    }
}
