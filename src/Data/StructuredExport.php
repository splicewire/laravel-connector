<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\Composition\Io\StructuredExport as SpineStructuredExport;

class StructuredExport extends SpineStructuredExport
{
    public static function fromResponse(Response $response): self
    {
        $response->throw();

        return static::fromArray($response->json() ?? []);
    }
}
