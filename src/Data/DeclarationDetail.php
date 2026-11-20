<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\Composition\Wire\DeclarationDetailData;

class DeclarationDetail extends DeclarationDetailData
{
    public static function fromResponse(Response $response): self
    {
        $response->throw();

        $data = $response->json('data') ?? [];

        if (! is_string($data['id'] ?? null) || $data['id'] === '') {
            throw new \UnexpectedValueException('SDK adapter DeclarationDetail: response requires a nonempty string at id.');
        }

        if (! is_string($data['declarationHash'] ?? null) || $data['declarationHash'] === '') {
            throw new \UnexpectedValueException('SDK adapter DeclarationDetail: response requires a nonempty string at declarationHash.');
        }

        return static::fromArray($data);
    }
}
