<?php

namespace Splicewire\Client\Requests\Fragments;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * getUploadStatus
 */
class GetUploadStatus extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return "/api/v1/fragments/upload/{$this->id}";
    }

    /**
     * @param  string  $id  The ID of the upload.
     */
    public function __construct(
        protected string $id,
    ) {}
}
