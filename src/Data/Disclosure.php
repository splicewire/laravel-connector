<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\Composition\Wire\DisclosureData;

class Disclosure extends DisclosureData
{
    public static function fromResponse(Response $response): self
    {
        $response->throw();

        $data = $response->json() ?? [];

        if (! is_string($data['asOf'] ?? null) || $data['asOf'] === '') {
            throw new \UnexpectedValueException('SDK adapter Disclosure: response requires a nonempty string at asOf.');
        }

        return static::fromArray($data);
    }
}
