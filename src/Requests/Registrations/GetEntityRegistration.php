<?php

namespace Splicewire\Client\Requests\Registrations;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Show Registration
 *
 * A single registration by id.
 */
class GetEntityRegistration extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The identifier of the entity registration.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/entity-registrations/{$this->id}";
    }
}
