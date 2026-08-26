<?php

namespace Splicewire\Client\Requests\Media;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Media Download
 *
 * Read operation `download` on the `media` resource.
 */
class ListDownload extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The UUID of the media.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/media/{$this->id}/op/download";
    }
}
