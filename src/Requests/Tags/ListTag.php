<?php

namespace Splicewire\Client\Requests\Tags;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class ListTag extends Request
{
    protected Method $method = Method::GET;

    public function __construct() {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/tags';
    }
}
