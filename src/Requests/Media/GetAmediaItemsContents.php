<?php

namespace Splicewire\Client\Requests\Media;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * getAMediaItemsContents
 */
class GetAmediaItemsContents extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return "/api/v1/media/{$this->id}/op/download";
    }

    /**
     * @param  string  $id  The ID of the medium.
     */
    public function __construct(
        protected string $id,
    ) {}
}
