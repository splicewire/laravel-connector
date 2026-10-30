<?php

namespace Splicewire\Client\Requests\Compositions;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Read a composition's augmentation run
 *
 * Answers the exact augmentation run for brief_digest under the tenant's active Arranger binding revision, or under binding_revision to read an earlier run: none, pending, completed with the AugmentationResultData whose take members are media uuids to download, or failed with an AugmentationErrorData from the closed code set. A pending run whose lock expired reads failed (stale). With no binding_revision and no active Arranger binding it answers 422 binding_absent or binding_inactive. Never starts a run.
 */
class AugmentationComposition extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The UUID of the composition.
     * @param  string  $briefDigest  AugmentationBriefData::digest() of the brief whose run is asked for (sha256, lower-case hex).
     * @param  string  $bindingRevision  The Arranger binding revision the run was pinned to; absent means the tenant's active revision.
     */
    public function __construct(
        protected string $id,
        protected ?string $briefDigest = null,
        protected ?string $bindingRevision = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/splice/compositions/{$this->id}/augmentation";
    }

    protected function defaultQuery(): array
    {
        $query = [
            'brief_digest' => $this->briefDigest,
            'binding_revision' => $this->bindingRevision,
        ];

        return array_filter($query, fn ($value) => $value !== null);
    }
}
