<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;
use Splicewire\Composition\Music\Analysis\AnalysisResult as SpineAnalysisResult;
use UnexpectedValueException;

/**
 * Connector-side Saloon adapter over the shared spine {@see SpineAnalysisResult} (ADR-0093, the
 * {@see CoherenceAnalysis} idiom): the wire vocabulary lives in the licensed music spine, which a
 * satellite already requires for the request/result pair; this thin subclass adds ONLY the Saloon
 * Response->DTO unwrap, so there is no drift-prone second field copy here.
 *
 * The unwrap is the spine constructor called by name rather than `Data::from()`: this package runs
 * container-less (a bare PHPUnit suite, no `config('data')`), and the spine class IS the declaration —
 * a field added there without a value here is an `ArgumentCountError` at the first call, which is the
 * drift surfacing rather than hiding. An envelope with no `artifactRef` is refused outright.
 *
 * `artifactRef` on the wire is a PLATFORM MEDIA UUID (voice-profile 34): the dense body is fetched
 * through `media()->downloadMedium($result->artifactRef)`, never inlined.
 */
class AnalysisResult extends SpineAnalysisResult
{
    public static function fromResponse(Response $response): self
    {
        $data = $response->json('data') ?? [];

        // The platform answers a 404 in its own JSON envelope (voice-profile 28's finding), so an
        // unhydratable body is refused by name rather than deserialized to an empty result.
        if (! is_string($data['artifactRef'] ?? null) || $data['artifactRef'] === '') {
            throw new UnexpectedValueException('media.analyze: the platform answered without an analysis result — no artifactRef in the envelope.');
        }

        return new static(
            artifactRef: $data['artifactRef'],
            analyser: $data['analyser'],
            analyserVersion: $data['analyserVersion'],
            paramsDigest: $data['paramsDigest'],
            analysedSeconds: (float) $data['analysedSeconds'],
            summary: is_array($data['summary'] ?? null) ? $data['summary'] : [],
            wallSeconds: isset($data['wallSeconds']) ? (float) $data['wallSeconds'] : null,
        );
    }
}
