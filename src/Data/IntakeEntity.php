<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\Composition\Wire\IntakeEntity as SpineIntakeEntity;

class IntakeEntity extends SpineIntakeEntity
{
    public static function fromResponse(Response $response): self
    {
        $response->throw();

        return static::fromArray($response->json('data') ?? []);
    }
}
