<?php

namespace Splicewire\Client\Requests\Compositions;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Render Composition
 *
 * Render the whole composition: an asynchronous job walks every stale cell through the profile's
 * per-cell render, then mixes the results into a single artifact.
 *
 * Returns immediately with a `pending` render state. The terminal state — completed or failed, with
 * the artifact target and per-part provenance — is read back off the composition.
 */
class RenderComposition extends Request
{
    protected Method $method = Method::POST;

    /**
     * @param  string  $id  The UUID of the composition.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/splice/compositions/{$this->id}/render";
    }
}
