<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\Composition\Music\Transcription\TranscriptionDispatchData as SpineTranscriptionDispatchData;

class TranscriptionDispatchData extends SpineTranscriptionDispatchData
{
    public static function fromResponse(Response $response): self
    {
        $response->throw();

        return static::from($response->json('data') ?? []);
    }
}
