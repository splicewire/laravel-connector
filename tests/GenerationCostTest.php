<?php

use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Splicewire\Client\Data\Composition;
use Splicewire\Client\GeneratedConnector;
use Splicewire\Client\Requests\Studio\GenerateComposition;
use Splicewire\CompositionSpineData\Io\StructuredExport;

test('the Composition DTO surfaces the generation cost-of-goods from the generate response', function () {
    $connector = new GeneratedConnector;
    $connector->withMockClient(new MockClient([
        GenerateComposition::class => MockResponse::make([
            'data' => [
                'id' => 'comp-1',
                'status' => 'draft',
                'cost_usd' => 0.0234,
                'cost_by_meter' => ['openai.tokens' => 0.0184, 'google.cse.query' => 0.005],
            ],
        ], 200),
    ]));

    $composition = Composition::fromResponse($connector->studio()->generateComposition('idea-1'));

    expect($composition->costUsd)->toBe(0.0234)
        ->and($composition->costByMeter['openai.tokens'])->toBe(0.0184)
        ->and($composition->costByMeter['google.cse.query'])->toBe(0.005);
});

test('the StructuredExport DTO surfaces cost alongside the filled nodes', function () {
    $export = StructuredExport::fromArray([
        'schema' => ['type' => 'object'],
        'nodes' => [
            ['type' => 'soulUrge', 'fields' => ['number' => 7], 'groundingTokens' => [], 'path' => '0'],
        ],
        'cost_usd' => 0.0123,
        'cost_by_meter' => ['openai.tokens' => 0.0123],
    ]);

    expect($export->nodes)->toHaveCount(1)
        ->and($export->costUsd)->toBe(0.0123)
        ->and($export->costByMeter['openai.tokens'])->toBe(0.0123);
});

test('cost fields default safely when the server reports no cost', function () {
    $composition = Composition::fromArray(['id' => 'comp-2', 'status' => 'draft']);

    expect($composition->costUsd)->toBeNull()
        ->and($composition->costByMeter)->toBe([]);
});
