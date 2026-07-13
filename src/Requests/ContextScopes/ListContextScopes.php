<?php

namespace Splicewire\Client\Requests\ContextScopes;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List the tenant's ContextScopes.
 */
class ListContextScopes extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/api/v1/context-scopes';
    }

    public function __construct() {}
}
