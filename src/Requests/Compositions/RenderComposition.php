<?php

namespace Splicewire\Client\Requests\Compositions;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Trigger the whole-composition generative render (music-render-wire). Async:
 * responds immediately with the composition envelope carrying
 * `renderStatus: "pending"`; the terminal state + artifact land on the
 * composition and are read back via GetComposition (webhook sync-down + poll
 * reconcile is the standing return path).
 */
class RenderComposition extends Request
{
    protected Method $method = Method::POST;

    /**
     * @param  string  $id  The Composition id.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/splice/compositions/{$this->id}/render";
    }
}
