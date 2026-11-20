<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\Composition\Wire\ComplianceCheckData;

class ComplianceCheckRevised extends ComplianceCheckData
{
    public static function fromResponse(Response $response): self
    {
        $response->throw();

        $data = $response->json('data') ?? [];

        if (! is_string($data['id'] ?? null) || $data['id'] === '') {
            throw new \UnexpectedValueException('SDK adapter ComplianceCheckRevised: response requires a nonempty string at id.');
        }

        if (! is_string($data['disclosureId'] ?? null) || $data['disclosureId'] === '') {
            throw new \UnexpectedValueException('SDK adapter ComplianceCheckRevised: response requires a nonempty string at disclosureId.');
        }

        if (! is_string($data['factsRevisionId'] ?? null) || $data['factsRevisionId'] === '') {
            throw new \UnexpectedValueException('SDK adapter ComplianceCheckRevised: response requires a nonempty string at factsRevisionId.');
        }

        if (! is_string($data['declarationHash'] ?? null) || $data['declarationHash'] === '') {
            throw new \UnexpectedValueException('SDK adapter ComplianceCheckRevised: response requires a nonempty string at declarationHash.');
        }

        return static::fromArray($data);
    }
}
