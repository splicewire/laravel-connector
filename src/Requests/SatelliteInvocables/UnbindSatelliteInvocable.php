<?php

namespace Splicewire\Client\Requests\SatelliteInvocables;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Remove a satellite binding
 *
 * Removes one of your satellite's bindings, pending, expired or active, and retires its signing secret. The platform stops calling the endpoint at once; the capability it answered is refused until the satellite binds again.
 */
class UnbindSatelliteInvocable extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  string  $id  The UUID of the conduit.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/splice/tower/conduits/satellite-invocables/{$this->id}/unbind";
    }
}
