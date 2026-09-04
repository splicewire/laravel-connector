<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\Composition\Wire\CoherenceAnalysis as SpineCoherenceAnalysis;

/**
 * Connector-side Saloon adapter over the shared spine {@see SpineCoherenceAnalysis} (ADR-0093): the wire
 * vocabulary + its `fromArray` live in the licensed spine tier; this thin subclass adds ONLY the
 * Saloon Response->DTO unwrap, so there is no drift-prone second field copy here.
 */
class CoherenceAnalysis extends SpineCoherenceAnalysis
{
    public static function fromResponse(Response $response): self
    {
        // A refused write must not hydrate. Saloon returns a well-formed Response on a 4xx/5xx,
        // so without this the caller receives a DTO with an empty id and NO exception — a save
        // that never happened, indistinguishable from one that did. throw() no-ops on a 2xx.
        $response->throw();

        return static::fromArray($response->json('data') ?? []);
    }
}
