<?php

use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Splicewire\Client\GeneratedConnector;
use Splicewire\Client\Requests\ContextScopes\CreateContextScope;
use Splicewire\Client\Requests\ContextScopes\GetContextScope;
use Splicewire\Client\Requests\ContextScopes\ListContextScopes;

/**
 * Issue 08 (client seam) — the scope-authoring path: a satellite composes a reusable corpus
 * subset it then grounds generations from by id (`context_scope_id`).
 */
function contextScopeConnector(array $mock): GeneratedConnector
{
    $connector = new GeneratedConnector;
    $connector->withTokenAuth('tenant-token');
    $connector->withMockClient(new MockClient($mock));

    return $connector;
}

test('contextScopes()->createContextScope posts the scope attributes', function () {
    $connector = contextScopeConnector([
        CreateContextScope::class => MockResponse::make(['data' => ['id' => 'scope_1', 'name' => 'HotD facts']], 201),
    ]);

    $response = $connector->contextScopes()->createContextScope([
        'name' => 'HotD facts',
        'silos' => ['house-of-the-dragon'],
        'tags' => ['watch-guide'],
        'input' => 'where to watch',
    ]);

    expect($response->json('data.id'))->toBe('scope_1');

    $connector->getMockClient()->assertSent(function ($request): bool {
        return $request instanceof CreateContextScope
            && $request->resolveEndpoint() === '/api/v1/context-scopes'
            && $request->body()->all() === [
                'name' => 'HotD facts',
                'silos' => ['house-of-the-dragon'],
                'tags' => ['watch-guide'],
                'input' => 'where to watch',
            ];
    });
});

test('contextScopes()->getContextScope fetches by id', function () {
    $connector = contextScopeConnector([
        GetContextScope::class => MockResponse::make(['data' => ['id' => 'scope_1']]),
    ]);

    $connector->contextScopes()->getContextScope('scope_1');

    $connector->getMockClient()->assertSent(function ($request): bool {
        return $request instanceof GetContextScope
            && $request->resolveEndpoint() === '/api/v1/context-scopes/scope_1';
    });
});

test('contextScopes()->listContextScopes hits the index', function () {
    $connector = contextScopeConnector([
        ListContextScopes::class => MockResponse::make(['data' => []]),
    ]);

    $connector->contextScopes()->listContextScopes();

    $connector->getMockClient()->assertSent(function ($request): bool {
        return $request instanceof ListContextScopes
            && $request->resolveEndpoint() === '/api/v1/context-scopes';
    });
});
