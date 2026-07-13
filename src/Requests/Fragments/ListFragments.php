<?php

namespace Splicewire\Client\Requests\Fragments;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * listFragments
 *
 * Refer to [query builder
 * documentation](https://spatie.be/docs/laravel-query-builder/v5/features/filtering) for filtering and
 * sorting parameters.
 */
class ListFragments extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/api/v1/fragments';
    }

    public function __construct() {}
}
