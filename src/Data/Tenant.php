<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\Composition\Wire\Tenant as SpineTenant;

class Tenant extends SpineTenant
{
    public static function fromResponse(Response $response): self
    {
        $response->throw();

        return static::fromArray($response->json('data') ?? []);
    }
}
