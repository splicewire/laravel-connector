<?php

namespace Splicewire\Client\Requests\Determination;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Declaration Result
 *
 * Read operation `result` on the `declarations` resource.
 */
class ResultDeclaration extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The UUID of the declaration.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/declarations/{$this->id}/result";
    }
}
