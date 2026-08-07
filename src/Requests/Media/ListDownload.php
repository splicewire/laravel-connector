<?php

namespace Splicewire\Client\Requests\Media;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class ListDownload extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The ID of the medium.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/media/{$this->id}/op/download";
    }
}
