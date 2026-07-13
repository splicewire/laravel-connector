<?php

namespace Splicewire\Client\Requests\Fragments;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * updateFragment
 */
class UpdateFragment extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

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
