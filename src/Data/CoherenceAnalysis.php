<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\Composition\Wire\CoherenceAnalysis as SpineCoherenceAnalysis;

class CoherenceAnalysis extends SpineCoherenceAnalysis
{
    public static function fromResponse(Response $response): self
    {
        $response->throw();

        return static::fromArray($response->json('data') ?? []);
    }
}
