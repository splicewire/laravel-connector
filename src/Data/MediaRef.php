<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\Composition\Wire\MediaRef as SpineMediaRef;

class MediaRef extends SpineMediaRef
{
    public static function fromResponse(Response $response): self
    {
        $response->throw();

        return static::fromArray($response->json('data.media.0') ?? []);
    }
}
