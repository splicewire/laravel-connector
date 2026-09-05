<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\Composition\Music\Analysis\AnalysisResult as SpineAnalysisResult;

class AnalysisResult extends SpineAnalysisResult
{
    public static function fromResponse(Response $response): self
    {
        $response->throw();

        $data = $response->json('data') ?? [];

        if (! is_string($data['artifactRef'] ?? null) || $data['artifactRef'] === '') {
            throw new \UnexpectedValueException('SDK adapter AnalysisResult: response requires a nonempty string at artifactRef.');
        }

        if (! is_array($data)) {
            throw new \UnexpectedValueException('SDK constructor adapter requires a JSON object.');
        }

        if (! array_key_exists('artifactRef', $data)) {
            throw new \UnexpectedValueException('SDK constructor adapter: missing artifactRef.');
        }

        if (! array_key_exists('analyser', $data)) {
            throw new \UnexpectedValueException('SDK constructor adapter: missing analyser.');
        }

        if (! array_key_exists('analyserVersion', $data)) {
            throw new \UnexpectedValueException('SDK constructor adapter: missing analyserVersion.');
        }

        if (! array_key_exists('paramsDigest', $data)) {
            throw new \UnexpectedValueException('SDK constructor adapter: missing paramsDigest.');
        }

        if (! array_key_exists('analysedSeconds', $data)) {
            throw new \UnexpectedValueException('SDK constructor adapter: missing analysedSeconds.');
        }

        return new static(
            artifactRef: (string) $data['artifactRef'],
            analyser: (string) $data['analyser'],
            analyserVersion: (string) $data['analyserVersion'],
            paramsDigest: (string) $data['paramsDigest'],
            analysedSeconds: (float) $data['analysedSeconds'],
            summary: (is_array($data['summary'] ?? null) ? $data['summary'] : [
            ]),
            wallSeconds: (array_key_exists('wallSeconds', $data) ? ($data['wallSeconds'] === null ? null : (float) $data['wallSeconds']) : null),
        );
    }
}
