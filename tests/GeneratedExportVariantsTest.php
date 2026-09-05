<?php

use Saloon\Enums\Method;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\Response;
use Splicewire\Client\Data\ExportResult;
use Splicewire\Client\Data\StructuredExport;
use Splicewire\Client\GeneratedConnector;
use Splicewire\Client\Requests\Compositions\ExportComposition;
use Splicewire\Client\Requests\Renderings\ExportComposition as LegacyExportComposition;

// Exercise the emitted resource through Saloon, so a generator snapshot cannot
// hide a wrong query, response unwrap, or inherited DTO factory return type.
test('generated export methods deliver the selected raw or typed representation', function (string $method, string $format, bool $typed) {
    $html = '<article><h1>Export fixture</h1></article>';
    $structured = [
        'schema' => ['type' => 'object', 'properties' => ['heading' => ['type' => 'string']]],
        'nodes' => [[
            'type' => 'heading',
            'fields' => ['text' => 'Export fixture'],
            'groundingTokens' => ['source-1'],
            'path' => '0',
        ]],
        'cost_usd' => 0.125,
        'cost_by_meter' => ['generation' => 0.125],
    ];
    $payload = $format === 'html' ? $html : $structured;
    $contentType = $format === 'html' ? 'text/html; charset=UTF-8' : 'application/json';
    $mock = new MockClient([
        MockResponse::make($payload, 200, ['Content-Type' => $contentType]),
    ]);
    $connector = new GeneratedConnector;
    $connector->withMockClient($mock);

    $result = $connector->compositions()->{$method}('comp-export');

    $mock->assertSentCount(1);
    $mock->assertSent(fn ($request): bool => $request instanceof ExportComposition
        && $request->getMethod() === Method::GET
        && $request->resolveEndpoint() === '/api/v1/splice/compositions/comp-export/export'
        && $request->query()->all() === ['format' => $format]);

    if (! $typed) {
        expect($result)->toBeInstanceOf(Response::class)
            ->and($result->status())->toBe(200)
            ->and($result->header('Content-Type'))->toBe($contentType);

        if ($format === 'html') {
            expect($result->body())->toBe($html);
        } else {
            expect($result->json())->toBe($structured);
        }

        return;
    }

    if ($format === 'html') {
        expect($result)->toBeInstanceOf(ExportResult::class)
            ->and($result->body)->toBe($html)
            ->and($result->contentType)->toBe($contentType);
    } else {
        expect($result)->toBeInstanceOf(StructuredExport::class)
            ->and($result->schema)->toBe($structured['schema'])
            ->and($result->nodes)->toBe($structured['nodes'])
            ->and($result->costUsd)->toBe(0.125)
            ->and($result->costByMeter)->toBe(['generation' => 0.125]);
    }
})->with([
    'default html raw' => ['exportComposition', 'html', false],
    'default html typed' => ['export', 'html', true],
    'structured raw' => ['exportStructuredResponse', 'structured', false],
    'structured typed' => ['exportStructured', 'structured', true],
]);

test('the legacy rendering request alias sends the canonical export wire', function (string $format) {
    $mock = new MockClient([MockResponse::make('export fixture')]);
    $connector = new GeneratedConnector;
    $connector->withMockClient($mock);

    $response = $connector->send(new LegacyExportComposition('comp-alias', $format));

    expect($response->body())->toBe('export fixture');
    $mock->assertSentCount(1);
    $mock->assertSent(fn ($request): bool => $request instanceof ExportComposition
        && $request->getMethod() === Method::GET
        && $request->resolveEndpoint() === '/api/v1/splice/compositions/comp-alias/export'
        && $request->query()->all() === ['format' => $format]);
})->with(['html', 'structured']);

test('typed generated exports reject refused responses before hydration', function (string $method, int $status) {
    $mock = new MockClient([
        MockResponse::make(['schema' => ['type' => 'object'], 'nodes' => []], $status),
    ]);
    $connector = new GeneratedConnector;
    $connector->withMockClient($mock);

    expect(fn () => $connector->compositions()->{$method}('comp-refused'))
        ->toThrow(RequestException::class);
    $mock->assertSentCount(1);
})->with(['export', 'exportStructured'])->with([403, 422, 500]);
