<?php

namespace Splicewire\Client\Requests\Fragments;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get Fragment
 */
class GetFragment extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The UUID of the fragment.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/splice/tower/fragments/{$this->id}";
    }
}
