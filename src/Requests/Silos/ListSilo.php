<?php

namespace Splicewire\Client\Requests\Silos;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List Silos
 *
 * Filter according to [eloquent-filters](https://github.com/mehdi-fathi/eloquent-filter#Simple-Examples)
 */
class ListSilo extends Request
{
    protected Method $method = Method::GET;

    public function __construct() {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/silos';
    }
}
