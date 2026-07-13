<?php

namespace Splicewire\Client\Requests\Fragments;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * getFragment
 */
class GetFragment extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return "/api/v1/fragments/{$this->id}";
    }

    /**
     * @param  string  $id  The ID of the fragment.
     */
    public function __construct(
        protected string $id,
    ) {}
}
