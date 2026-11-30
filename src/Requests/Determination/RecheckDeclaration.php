<?php

namespace Splicewire\Client\Requests\Determination;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Recheck Declaration
 *
 * Write operation `recheck` on the `declarations` resource.
 */
class RecheckDeclaration extends Request
{
    protected Method $method = Method::POST;

    /**
     * @param  string  $id  The UUID of the declaration.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/splice/tower/declarations/{$this->id}/recheck";
    }
}
