<?php

namespace Splicewire\Client\Requests\ContextScopes;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Fetch a single ContextScope by id.
 */
class GetContextScope extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return "/api/v1/context-scopes/{$this->id}";
    }

    /**
     * @param  string  $id  The ID of the context scope.
     */
    public function __construct(
        protected string $id,
    ) {}
}
