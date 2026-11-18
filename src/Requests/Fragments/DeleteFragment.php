<?php

namespace Splicewire\Client\Requests\Fragments;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete Fragment
 */
class DeleteFragment extends Request
{
    protected Method $method = Method::DELETE;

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
