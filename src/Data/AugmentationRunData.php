<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\Composition\Music\Augmentation\AugmentationRunData as SpineAugmentationRunData;

class AugmentationRunData extends SpineAugmentationRunData
{
    public static function fromResponse(Response $response): self
    {
        $response->throw();

        return static::from($response->json('data') ?? []);
    }
}
