<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;

/**
 * The Compositions export (`GET /api/v1/compositions/{id}/export?format=...`) returns
 * a RAW deliverable body, not a JSON envelope. This small DTO pairs that body with
 * its content type so consumers don't have to reach into the underlying response.
 */
class ExportResult
{
    public function __construct(
        public string $contentType,
        public string $body,
    ) {
    }

    /**
     * Build from a Saloon response, reading the raw body and its Content-Type header.
     */
    public static function fromResponse(Response $response): self
    {
        return new self(
            contentType: $response->header('Content-Type') ?? 'text/plain',
            body: $response->body(),
        );
    }
}
