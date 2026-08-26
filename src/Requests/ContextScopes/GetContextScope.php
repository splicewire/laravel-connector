<?php

namespace Splicewire\Client\Requests\ContextScopes;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get Context Scope
 */
class GetContextScope extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The UUID of the context scope.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/context-scopes/{$this->id}";
    }
}
