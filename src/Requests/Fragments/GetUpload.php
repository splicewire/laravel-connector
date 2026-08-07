<?php

namespace Splicewire\Client\Requests\Fragments;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get Upload Status
 */
class GetUpload extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The ID of the upload.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/fragments/upload/{$this->id}";
    }
}
