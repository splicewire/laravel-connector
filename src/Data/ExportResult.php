<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\CompositionSpineData\Wire\ExportResult as SpineExportResult;

/**
 * Connector-side Saloon adapter over the shared spine {@see SpineExportResult} (ADR-0093). The
 * export returns a RAW body (not a JSON envelope), so this reads the body + Content-Type header.
 */
class ExportResult extends SpineExportResult
{
    public static function fromResponse(Response $response): self
    {
        return new static(
            contentType: $response->header('Content-Type') ?? 'text/plain',
            body: $response->body(),
        );
    }
}
