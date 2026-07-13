<?php

namespace Splicewire\Client\Requests\Models;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * listModels
 */
class ListModels extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/api/v1/models';
    }

    public function __construct() {}
}
