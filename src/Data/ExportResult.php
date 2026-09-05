<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\Composition\Wire\ExportResult as SpineExportResult;

class ExportResult extends SpineExportResult
{
    public static function fromResponse(Response $response): self
    {
        $response->throw();

        return new static(
            body: $response->body(),
            contentType: $response->header('Content-Type') ?? 'text/plain',
        );
    }
}
