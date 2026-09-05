<?php

namespace Splicewire\Client\Requests\Media;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * `$id` is nullable because the URL's coordinates are the declared subject's, not the mount's
 * (particle-operation-surface 20): an `ActorSubject`, `NoSubject` or `ParentSubject` op mounts with
 * no `{id}` at all, and a two-coordinate resolver reads its own names off the parameter bag. The
 * whole bag — path parameters plus the route defaults an edge stamped — is what `resolve()` gets.
 */
class DownloadMedium extends Request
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
        return "/api/v1/media/{$this->id}/download";
    }
}
