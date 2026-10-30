<?php

namespace Splicewire\Client\Exceptions;

use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Response;
use Splicewire\Composition\Music\Augmentation\AugmentationErrorData as SpineAugmentationErrorData;

/**
 * The operation's declared refusal: it answered with a typed AugmentationErrorData body.
 */
class AugmentationErrorDataException extends RequestException
{
    public function __construct(
        Response $response,
        public readonly SpineAugmentationErrorData $error,
        public readonly int $status,
    ) {
        parent::__construct($response, "The request was refused ({$status}).");
    }
}
