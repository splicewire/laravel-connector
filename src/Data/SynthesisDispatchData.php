<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\Composition\Music\Synthesis\SynthesisDispatchData as SpineSynthesisDispatchData;

class SynthesisDispatchData extends SpineSynthesisDispatchData
{
    public static function fromResponse(Response $response): self
    {
        $response->throw();

        return static::from($response->json('data') ?? []);
    }
}
