<?php

namespace Splicewire\Client\Requests\Models;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List Thread Models
 */
class ListModel extends Request
{
    protected Method $method = Method::GET;

    public function __construct() {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/models';
    }
}
