<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\Composition\Music\Augmentation\AugmentationDispatchData as SpineAugmentationDispatchData;

class AugmentationDispatchData extends SpineAugmentationDispatchData
{
    public static function fromResponse(Response $response): self
    {
        $response->throw();

        return static::from($response->json('data') ?? []);
    }
}
