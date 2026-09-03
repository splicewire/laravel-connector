<?php

/**
 * voice-profile 34/35 — the analysis leg of the wire: `media()->analyze()` against the platform's
 * `POST media/{uuid}/analyze` (`AnalyzeMediaOp`, a Task answered in-band with `?async=false`), typed as
 * the spine's `AnalysisResult` through the connector-side adapter. `AnalyzeMedium` is GENERATED (registered under `domains.Media` in the flagship's `config/codegen.php`, named by `SdkNaming`); the Resource is hand — the `Grounding::analyzeCoherence` /
 * `CoherenceAnalysis::fromResponse` idiom, verbatim. Mocked payloads mirror the platform suite
 * (tower `tests/Feature/Composition/AnalyzeMediaOpTest.php`): the envelope carries the spine result and
 * `artifactRef` is a PLATFORM MEDIA UUID holding the sidecar, fetched back through `downloadMedium()`.
 */

use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Splicewire\Client\Data\AnalysisResult;
use Splicewire\Client\GeneratedConnector;
use Splicewire\Client\Requests\Media\AnalyzeMedium;
use Splicewire\Client\Requests\Media\DownloadMedium;
use Splicewire\Composition\Music\Analysis\AnalysisResult as SpineAnalysisResult;

function analysisWireConnector(array $mock): GeneratedConnector
{
    $connector = new GeneratedConnector;
    $connector->withMockClient(new MockClient($mock));

    return $connector;
}

function analysisEnvelope(): array
{
    return ['data' => [
        'artifactRef' => '01a06380-2a02-7a1b-9c8f-0c3f86262a60',
        'analyser' => 'music.analyze.praat',
        'analyserVersion' => '1.0.0',
        'paramsDigest' => 'c2f7c9a0f1d2e3b4',
        'analysedSeconds' => 12.5,
        'summary' => ['f0_hz' => ['p50' => 155.6], 'voiced_seconds' => 9.0],
        'wallSeconds' => 1.25,
    ]];
}

test('media()->analyze posts the measurement to the op, in-band, and returns the typed spine result', function () {
    $connector = analysisWireConnector([
        AnalyzeMedium::class => MockResponse::make(analysisEnvelope(), 200),
    ]);

    $result = $connector->media()->analyze('11111111-2222-7333-8444-555555555555', 'f0_range', ['f0min' => 60]);

    expect($result)->toBeInstanceOf(AnalysisResult::class)
        ->and($result)->toBeInstanceOf(SpineAnalysisResult::class)
        ->and($result->artifactRef)->toBe('01a06380-2a02-7a1b-9c8f-0c3f86262a60')
        ->and($result->analyser)->toBe('music.analyze.praat')
        ->and($result->analyserVersion)->toBe('1.0.0')
        ->and($result->paramsDigest)->toBe('c2f7c9a0f1d2e3b4')
        ->and($result->analysedSeconds)->toBe(12.5)
        ->and($result->summary['f0_hz']['p50'])->toBe(155.6)
        ->and($result->wallSeconds)->toBe(1.25);

    $connector->getMockClient()->assertSent(fn ($request): bool => $request instanceof AnalyzeMedium
        && $request->resolveEndpoint() === '/api/v1/media/11111111-2222-7333-8444-555555555555/analyze'
        && $request->query()->get('async') === false
        && $request->body()->all() === ['measurement' => 'f0_range', 'params' => ['f0min' => 60], 'binding' => null]);
});

test('a pinned binding rides the body by name; unnamed it is the null the spec declares', function () {
    $connector = analysisWireConnector([
        AnalyzeMedium::class => MockResponse::make(analysisEnvelope(), 200),
    ]);

    $connector->media()->analyze('11111111-2222-7333-8444-555555555555', 'f0_range', [], 'music.analyze.praat');

    $connector->getMockClient()->assertSent(fn ($request): bool => $request instanceof AnalyzeMedium
        && $request->body()->all() === ['measurement' => 'f0_range', 'params' => [], 'binding' => 'music.analyze.praat']);
});

test('the sidecar comes back BY REFERENCE: artifactRef is a media uuid the existing download request fetches', function () {
    $connector = analysisWireConnector([
        AnalyzeMedium::class => MockResponse::make(analysisEnvelope(), 200),
        DownloadMedium::class => MockResponse::make('{"anchor":{"hop":0.01},"series":[220.0,221.5]}', 200, ['Content-Type' => 'application/octet-stream']),
    ]);

    $result = $connector->media()->analyze('11111111-2222-7333-8444-555555555555', 'f0_range');
    $body = $connector->media()->downloadMedium($result->artifactRef)->body();

    expect($body)->toBe('{"anchor":{"hop":0.01},"series":[220.0,221.5]}');

    $connector->getMockClient()->assertSent(fn ($request): bool => $request instanceof DownloadMedium
        && $request->resolveEndpoint() === '/api/v1/media/01a06380-2a02-7a1b-9c8f-0c3f86262a60/download');
});

test('an empty envelope hydrates to nothing rather than a half-result', function () {
    $connector = analysisWireConnector([
        AnalyzeMedium::class => MockResponse::make(['data' => []], 200),
    ]);

    expect(fn () => $connector->media()->analyze('11111111-2222-7333-8444-555555555555', 'f0_range'))
        ->toThrow(UnexpectedValueException::class, 'artifactRef');
});
