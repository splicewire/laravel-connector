<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\Composition\Music\Notation\NotationRunData as SpineNotationRunData;

class NotationRunData extends SpineNotationRunData
{
    public static function fromResponse(Response $response): self
    {
        $response->throw();

        return static::from($response->json('data') ?? []);
    }
}
