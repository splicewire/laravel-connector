<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\Composition\Music\Separation\SeparationDispatchData as SpineSeparationDispatchData;

class SeparationDispatchData extends SpineSeparationDispatchData
{
    public static function fromResponse(Response $response): self
    {
        $response->throw();

        return static::from($response->json('data') ?? []);
    }
}
