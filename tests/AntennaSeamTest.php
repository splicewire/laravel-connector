<?php

use Splicewire\Client\Data\Composition;
use Splicewire\Client\Data\ExportResult;
use Splicewire\Client\Data\GroundingQuery;
use Splicewire\Client\Data\GroundingSnapshot;
use Splicewire\Client\Data\PublishNotification;
use Splicewire\Client\Webhook\SplicewireWebhook;
use Splicewire\CompositionSpineData\Io\StructuredExport;

test('webhook verify is constant-time and rejects mismatches', function () {
    expect(SplicewireWebhook::verify('s3cr3t', 's3cr3t'))->toBeTrue();
    expect(SplicewireWebhook::verify('wrong', 's3cr3t'))->toBeFalse();
    expect(SplicewireWebhook::verify('', 's3cr3t'))->toBeFalse();
    expect(SplicewireWebhook::verify('s3cr3t', null))->toBeFalse();
    expect(SplicewireWebhook::verify(null, 's3cr3t'))->toBeFalse();
});

test('grounding query parses {type, ...} and exposes selectors', function () {
    $q = SplicewireWebhook::groundingQuery(['type' => 'tv', 'ref' => '42']);

    expect($q)->toBeInstanceOf(GroundingQuery::class);
    expect($q->type)->toBe('tv');
    expect($q->get('ref'))->toBe('42');
    expect($q->get('missing', 'fallback'))->toBe('fallback');
});

test('grounding query defaults type when absent', function () {
    expect(SplicewireWebhook::groundingQuery([])->type)->toBe('default');
});

test('grounding snapshot builds the grouped response shape', function () {
    $snap = SplicewireWebhook::groundingSnapshot([])
        ->withGroup('series', [['token' => 'tv-1']])
        ->withGroup('series', [['token' => 'tv-2']]);

    expect($snap)->toBeInstanceOf(GroundingSnapshot::class);
    expect($snap->toArray())->toBe([
        'series' => [['token' => 'tv-1'], ['token' => 'tv-2']],
    ]);
});

test('publish notification parses id, status and deliverable', function () {
    $pn = SplicewireWebhook::publishNotification([
        'id' => 'c1',
        'status' => 'NeedsReview',
        'content_type' => 'text/html',
        'body' => '<p>hi</p>',
    ]);

    expect($pn)->toBeInstanceOf(PublishNotification::class);
    expect($pn->compositionId)->toBe('c1');
    expect($pn->contentType)->toBe('text/html');
    expect($pn->body)->toBe('<p>hi</p>');
    expect($pn->needsReview())->toBeTrue();
});

test('composition DTO unwraps fields and status helpers', function () {
    $comp = Composition::fromArray([
        'id' => 'c1',
        'status' => 'published',
        'profile' => 'content',
        'title' => 'Hello',
    ]);

    expect($comp->id)->toBe('c1');
    expect($comp->profile)->toBe('content');
    expect($comp->title)->toBe('Hello');
    expect($comp->isPublished())->toBeTrue();
    expect($comp->get('status'))->toBe('published');
});

test('export result pairs raw body with content type', function () {
    $r = new ExportResult('text/html', '<h1>doc</h1>');

    expect($r->contentType)->toBe('text/html');
    expect($r->body)->toBe('<h1>doc</h1>');
});

test('structured export decodes the filled schema and normalizes nodes', function () {
    $export = StructuredExport::fromArray([
        'schema' => ['properties' => ['soulUrge' => [], 'lifePath' => []]],
        'nodes' => [
            ['type' => 'soulUrge', 'fields' => ['number' => 7], 'groundingTokens' => ['fact:soul-7']],
            ['type' => 'lifePath'], // missing fields/groundingTokens default to []
        ],
    ]);

    expect($export->schema['properties'])->toHaveKeys(['soulUrge', 'lifePath'])
        ->and($export->nodes)->toHaveCount(2)
        ->and($export->node('soulUrge')['fields'])->toBe(['number' => 7])
        ->and($export->node('soulUrge')['groundingTokens'])->toBe(['fact:soul-7'])
        ->and($export->node('lifePath')['fields'])->toBe([])
        ->and($export->node('lifePath')['groundingTokens'])->toBe([])
        ->and($export->node('missing'))->toBeNull();
});

test('structured export tolerates an empty/garbage payload', function () {
    $export = StructuredExport::fromArray([]);

    expect($export->schema)->toBeNull()
        ->and($export->nodes)->toBe([]);
});
