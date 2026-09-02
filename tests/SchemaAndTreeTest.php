<?php

use Saloon\Exceptions\Request\ClientException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\Request;
use Splicewire\Client\Data\SchemaDescriptor;
use Splicewire\Client\GeneratedConnector;
use Splicewire\Client\Requests\Schemas\CreateSchema;
use Splicewire\Client\Requests\Schemas\GetSchema;
use Splicewire\Client\Requests\Schemas\LatestSchema;
use Splicewire\Client\Requests\Schemas\ListVersion;
use Splicewire\Composition\Io\StructuredExport;
use Splicewire\Composition\Io\StructuredNode;

test('tree() reconstructs a multi-level grid from node paths', function () {
    $export = StructuredExport::fromArray([
        'schema' => null,
        'nodes' => [
            ['type' => 'root', 'fields' => ['t' => 'A'], 'groundingTokens' => [], 'path' => '0'],
            ['type' => 'sec', 'fields' => ['t' => 'B'], 'groundingTokens' => [], 'path' => '1'],
            ['type' => 'sub', 'fields' => ['t' => 'C'], 'groundingTokens' => ['g:1'], 'path' => '1.0'],
            ['type' => 'subsub', 'fields' => ['t' => 'D'], 'groundingTokens' => [], 'path' => '1.0.0'],
        ],
    ]);

    $tree = $export->tree();

    expect($tree)->toHaveCount(2)
        ->and($tree[0])->toBeInstanceOf(StructuredNode::class)
        ->and($tree[0]->type)->toBe('root')
        ->and($tree[0]->children)->toBe([])
        ->and($tree[1]->type)->toBe('sec')
        ->and($tree[1]->children)->toHaveCount(1)
        ->and($tree[1]->children[0]->type)->toBe('sub')
        ->and($tree[1]->children[0]->groundingTokens)->toBe(['g:1'])
        ->and($tree[1]->children[0]->children)->toHaveCount(1)
        ->and($tree[1]->children[0]->children[0]->type)->toBe('subsub');
});

test('tree() yields a flat forest for a depth-1 export and tolerates missing paths', function () {
    // No `path` keys at all (older server) → fromArray falls back to the flat index.
    $export = StructuredExport::fromArray([
        'nodes' => [
            ['type' => 'soulUrge', 'fields' => ['number' => 7]],
            ['type' => 'lifePath', 'fields' => ['number' => 3]],
        ],
    ]);

    $tree = $export->tree();

    expect($tree)->toHaveCount(2)
        ->and($tree[0]->path)->toBe('0')
        ->and($tree[1]->path)->toBe('1')
        ->and($tree[0]->children)->toBe([])
        ->and($tree[1]->children)->toBe([]);
});

test('schemas()->latest returns a typed descriptor from the registry', function () {
    $mock = new MockClient([
        LatestSchema::class => MockResponse::make(['data' => [
            '$id' => 'numero/person-reading/2',
            'version' => 2,
            'schema' => ['$id' => 'numero/person-reading/2', 'type' => 'object'],
        ]], 200),
    ]);

    $connector = new GeneratedConnector;
    $connector->withMockClient($mock);

    $descriptor = $connector->schemas()->latest('numero/person-reading');

    expect($descriptor)->toBeInstanceOf(SchemaDescriptor::class)
        ->and($descriptor->id)->toBe('numero/person-reading/2')
        ->and($descriptor->version)->toBe(2)
        ->and($descriptor->document['type'])->toBe('object');
});

test('schemas()->versions returns the ascending version integers', function () {
    $mock = new MockClient([
        ListVersion::class => MockResponse::make(['data' => [1, 2, 3]], 200),
    ]);

    $connector = new GeneratedConnector;
    $connector->withMockClient($mock);

    expect($connector->schemas()->versions('numero/person-reading'))->toBe([1, 2, 3]);
});

test('schemas()->get returns a single schema by absolute id', function () {
    $mock = new MockClient([
        GetSchema::class => MockResponse::make(['data' => [
            '$id' => 'numero/person-reading/1',
            'type' => 'object',
            'properties' => ['soulUrge' => []],
        ]], 200),
    ]);

    $connector = new GeneratedConnector;
    $connector->withMockClient($mock);

    $descriptor = $connector->schemas()->get('numero/person-reading/1');

    expect($descriptor->id)->toBe('numero/person-reading/1')
        ->and($descriptor->version)->toBeNull()
        ->and($descriptor->document['properties'])->toHaveKey('soulUrge');
});

test('schemas()->store registers a versioned schema and returns the $id', function () {
    $mock = new MockClient([
        CreateSchema::class => MockResponse::make([
            'data' => ['$id' => 'thingsontv/tv-article/4'],
            'message' => 'Schema version frozen; instance migration enqueued.',
        ], 201),
    ]);

    $connector = new GeneratedConnector;
    $connector->withMockClient($mock);

    $schema = ['$id' => 'thingsontv/tv-article/4', 'type' => 'object', 'properties' => ['outline' => []]];
    $id = $connector->schemas()->store($schema);

    expect($id)->toBe('thingsontv/tv-article/4');

    // The POST body wraps the full schema document under `schema`, as the server's store() expects.
    $mock->assertSent(function (Request $request) use ($schema): bool {
        return $request instanceof CreateSchema
            && ($request->body()?->all()['schema'] ?? null) === $schema;
    });
});

/**
 * composition-dialect-gaps 14 — a 4xx is not an `$id`. store() used to fall back to the request's own `$id`
 * on every non-2xx, so a registration the platform REJECTED (422: relative `$id`) came back as the string
 * the caller sent, and the satellite generated against a `schema_ref` that resolved to nothing.
 */
test('schemas()->store throws the typed 4xx instead of echoing the request $id back as success', function () {
    $mock = new MockClient([
        CreateSchema::class => MockResponse::make([
            'message' => 'The schema $id must be an absolute URI naming a scheme and a host.',
            'errors' => ['schema.$id' => ['The schema $id must be an absolute URI naming a scheme and a host.']],
        ], 422),
    ]);

    $connector = new GeneratedConnector;
    $connector->withMockClient($mock);

    $schema = ['$id' => 'audiostud/song/2', 'type' => 'object', 'properties' => []];

    $thrown = null;
    try {
        $connector->schemas()->store($schema);
    } catch (ClientException $e) {
        $thrown = $e;
    }

    expect($thrown)->toBeInstanceOf(ClientException::class)
        ->and($thrown->getResponse()->status())->toBe(422)
        ->and($thrown->getResponse()->json('message'))->toContain('absolute URI');
});

test('schemas()->store refuses a 2xx that carries no data.$id', function () {
    $mock = new MockClient([
        CreateSchema::class => MockResponse::make(['message' => 'ok'], 201),
    ]);

    $connector = new GeneratedConnector;
    $connector->withMockClient($mock);

    expect(fn () => $connector->schemas()->store(['$id' => 'https://x.test/schemas/a/1', 'type' => 'object']))
        ->toThrow(UnexpectedValueException::class);
});
