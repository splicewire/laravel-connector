<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\Composition\Wire\ComplianceCheckData;

class ComplianceCheck extends ComplianceCheckData
{
    public static function fromResponse(Response $response): self
    {
        $response->throw();

        $data = $response->json('data') ?? [];

        if (! is_string($data['id'] ?? null) || $data['id'] === '') {
            throw new \UnexpectedValueException('SDK adapter ComplianceCheck: response requires a nonempty string at id.');
        }

        if (! is_string($data['disclosureId'] ?? null) || $data['disclosureId'] === '') {
            throw new \UnexpectedValueException('SDK adapter ComplianceCheck: response requires a nonempty string at disclosureId.');
        }

        return static::fromArray($data);
    }
}
