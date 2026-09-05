<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\Composition\Wire\Composition as SpineComposition;

class Composition extends SpineComposition
{
    public static function fromResponse(Response $response): self
    {
        $response->throw();

        return static::fromArray($response->json('data') ?? []);
    }
}
