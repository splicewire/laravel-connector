<?php

namespace Splicewire\Client\Requests\Thread;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * listThreads
 *
 * Filter according to
 * [eloquent-filters](https://github.com/mehdi-fathi/eloquent-filter#Simple-Examples)
 */
class ListThreads extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/api/v1/threads';
    }

    public function __construct() {}
}
