<?php

use Illuminate\Cache\ArrayStore;
use Illuminate\Cache\Repository;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Splicewire\Client\Requests\Auth\Login;
use Splicewire\Client\Requests\Models\ListModels;
use Splicewire\Client\SplicewireConnector;

// The connector is token-only (ADR-0108): constructed with a base URL and a
// pre-minted PAT, it bears that exact token on the wire and makes no login
// round-trip. We assert observable wire behavior, not private connector state.
test('a token-constructed connector bears that token and makes no login request', function () {
    $mock = new MockClient([
        ListModels::class => MockResponse::make(['data' => []], 200),
        // A login should never be attempted; fail loudly if the connector tries.
        Login::class => MockResponse::make(['error' => 'login must not be called'], 500),
    ]);

    $cache = new Repository(new ArrayStore);
    $connector = new SplicewireConnector('https://acme.app.splicewire.test', 'my-pat-token', $cache);
    $connector->withMockClient($mock);

    $connector->models()->listModels();

    // The request went out bearing exactly the supplied token...
    $mock->assertSent(function ($request): bool {
        return $request instanceof ListModels;
    });
    expect($mock->getLastPendingRequest()->headers()->get('Authorization'))
        ->toBe('Bearer my-pat-token');

    // ...and no credential exchange happened.
    $mock->assertNotSent(Login::class);
});
