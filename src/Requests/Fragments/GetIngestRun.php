<?php

namespace Splicewire\Client\Requests\Fragments;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Show Ingest Run
 *
 * A single ingest run by id.
 */
class GetIngestRun extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string  $id  The UUID of the ingest run.
     */
    public function __construct(
        protected string $id,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/splice/tower/ingest-runs/{$this->id}";
    }
}
