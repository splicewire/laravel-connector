<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\Composition\Music\Transcription\TranscriptionRunData as SpineTranscriptionRunData;

class TranscriptionRunData extends SpineTranscriptionRunData
{
    public static function fromResponse(Response $response): self
    {
        $response->throw();

        return static::from($response->json('data') ?? []);
    }
}
