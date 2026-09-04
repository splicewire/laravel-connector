<?php

/**
 * A REFUSED RESPONSE MUST NOT HYDRATE.
 *
 * Saloon hands back a well-formed `Response` on a 4xx/5xx rather than raising, so a `Data\*` adapter
 * whose unwrap goes straight to `fromArray($response->json('data') ?? [])` turns a refusal into a DTO
 * with an empty id and NO exception — a save that never happened, shaped exactly like one that did.
 *
 * Measured 2026-09-03 at `~/Herd/entreport`, twice in this one connector: a refused provision was
 * STORED as an entity with an empty id, and a section submit returned `void` so the page redirected as
 * though it had saved. Both were then guarded by hand at the HOST, which is the wrong tier for a defect
 * the generator reproduces into every adapter it emits.
 *
 * ⚠️ THIS FILE EXISTS BECAUSE THE SUITE COULD NOT SEE THE FIX. Measured 2026-09-04: reverting the
 * `throw()` out of `Data/Composition.php` left the suite at 59 passed / 200 assertions — byte-identical
 * to the fixed tree. Nothing here exercised a non-2xx through `fromResponse`, so the repair had no
 * guard and one regeneration or one edit would have removed it in silence.
 *
 * The generator-side proof lives in `splicewire/laravel-beam`
 * (`tests/Codegen/SplicewireClientGeneratorTest::test_the_data_adapter_throws_before_it_hydrates`);
 * this is the runtime half, asserting the emitted code actually behaves.
 */

use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Splicewire\Client\Data\Composition;
use Splicewire\Client\GeneratedConnector;
use Splicewire\Client\Requests\Compositions\GetComposition;

function refusalConnector(int $status, array $body = []): GeneratedConnector
{
    $connector = new GeneratedConnector;
    $connector->withMockClient(new MockClient([
        GetComposition::class => MockResponse::make($body, $status),
    ]));

    return $connector;
}

test('a 403 refusal throws rather than hydrating an empty Composition', function () {
    $connector = refusalConnector(403, ['message' => 'This action is unauthorized.']);

    expect(fn () => $connector->compositions()->get('comp-1'))
        ->toThrow(RequestException::class);
});

test('a 500 refusal throws rather than hydrating an empty Composition', function () {
    $connector = refusalConnector(500, ['message' => 'Server Error']);

    expect(fn () => $connector->compositions()->get('comp-1'))
        ->toThrow(RequestException::class);
});

test('a 422 whose body IS a well-formed envelope still throws', function () {
    // The nastiest shape: the refusal carries a `data` key, so `json('data') ?? []` would hydrate a
    // perfectly plausible DTO and the caller would never know the write was rejected.
    $connector = refusalConnector(422, ['data' => ['id' => '', 'profile' => 'music', 'status' => 'draft']]);

    expect(fn () => $connector->compositions()->get('comp-1'))
        ->toThrow(RequestException::class);
});

test('a 200 still hydrates — the guard must not break the happy path', function () {
    $connector = refusalConnector(200, ['data' => ['id' => 'comp-1', 'profile' => 'music', 'status' => 'draft']]);

    $composition = $connector->compositions()->get('comp-1');

    expect($composition)->toBeInstanceOf(Composition::class)
        ->and($composition->id)->toBe('comp-1');
});
