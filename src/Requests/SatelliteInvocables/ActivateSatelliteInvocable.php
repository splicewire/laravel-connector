<?php

namespace Splicewire\Client\Requests\SatelliteInvocables;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Activate a satellite binding
 *
 * Phase two of a satellite binding: the platform sends a signed probe to your endpoint with the binding's secret. When it answers correctly the binding becomes active, gets a new revision and replaces any binding that was active for the capability. When the probe fails the binding is unchanged and the answer is 422 `probe_failed` with a reason. Activating an active binding probes again and mints a new revision only when your satellite reports a different version.
 */
class ActivateSatelliteInvocable extends Request
{
    protected Method $method = Method::POST;

    /**
     * @param  string  $id  The UUID of the conduit.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/splice/tower/conduits/satellite-invocables/{$this->id}/activate";
    }
}
