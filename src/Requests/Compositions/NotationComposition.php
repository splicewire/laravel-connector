<?php

namespace Splicewire\Client\Requests\Compositions;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Read a composition's notation run
 *
 * Answers the exact notation run for request_digest under the default binding (or under binding, a registered binding name; the Task always runs the default): none, pending, completed with the NotationResult whose artifacts are media uuids to download, or failed with the named error. A pending run whose lock expired reads failed (stale). Never starts a run.
 */
class NotationComposition extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The UUID of the composition.
     * @param  string  $requestDigest  NotationRequest::digest() of the request whose run is asked for (sha256, lower-case hex).
     * @param  string  $binding  A registered notation binding name to key the run under; absent means the default binding, which is the one the Task runs.
     */
    public function __construct(
        protected string $id,
        protected ?string $requestDigest = null,
        protected ?string $binding = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/splice/compositions/{$this->id}/notation";
    }

    protected function defaultQuery(): array
    {
        $query = [
            'request_digest' => $this->requestDigest,
            'binding' => $this->binding,
        ];

        return array_filter($query, fn ($value) => $value !== null);
    }
}
