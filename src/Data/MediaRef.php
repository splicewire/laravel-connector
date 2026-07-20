<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\CompositionSpineData\Wire\MediaRef as SpineMediaRef;

/**
 * Connector-side Saloon adapter over the shared spine {@see SpineMediaRef} (ADR-0093): the wire
 * vocabulary lives in spine; this adds only the Saloon Response->DTO unwrap (the first attached
 * media record).
 */
class MediaRef extends SpineMediaRef
{
    public static function fromResponse(Response $response): self
    {
        return static::fromArray($response->json('data.media.0') ?? []);
    }
}
