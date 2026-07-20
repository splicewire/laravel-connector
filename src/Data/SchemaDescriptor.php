<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\CompositionSpineData\Wire\SchemaDescriptor as SpineSchemaDescriptor;

/**
 * Connector-side Saloon adapter over the shared spine {@see SpineSchemaDescriptor} (ADR-0093): the wire
 * vocabulary + its `fromArray` live in the licensed spine tier; this thin subclass adds ONLY the
 * Saloon Response->DTO unwrap, so there is no drift-prone second field copy here.
 */
class SchemaDescriptor extends SpineSchemaDescriptor
{
    public static function fromResponse(Response $response): self
    {
        return static::fromArray($response->json('data') ?? []);
    }
}
