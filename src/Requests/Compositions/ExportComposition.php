<?php

namespace Splicewire\Client\Requests\Compositions;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * `$id` is nullable because the URL's coordinates are the declared subject's, not the mount's
 * (particle-operation-surface 20): an `ActorSubject`, `NoSubject` or `ParentSubject` op mounts with
 * no `{id}` at all, and a two-coordinate resolver reads its own names off the parameter bag. The
 * whole bag — path parameters plus the route defaults an edge stamped — is what `resolve()` gets.
 */
class ExportComposition extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The UUID of the composition.
     * @param  string  $format  Which representation to deliver — one of `raw`, `markdown`, `html`, `fountain`, `ics`, `rss`, `structured`. Defaults to `html`. A value outside that set comes back 422 on `format`, before the operation runs.
     */
    public function __construct(
        protected string $id,
        protected ?string $format = 'html',
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/splice/compositions/{$this->id}/export";
    }

    protected function defaultQuery(): array
    {
        $query = [
            'format' => $this->format,
        ];

        return array_filter($query, fn ($value) => $value !== null);
    }
}
