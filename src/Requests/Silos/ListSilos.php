<?php

namespace Splicewire\Client\Requests\Silos;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * listSilos
 *
 * Filter according to
 * [eloquent-filters](https://github.com/mehdi-fathi/eloquent-filter#Simple-Examples)
 */
class ListSilos extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/api/v1/silos';
    }

    public function __construct() {}
}
