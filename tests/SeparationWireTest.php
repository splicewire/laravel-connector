<?php

/**
 * music-capability-lift 13 — the separation pair on the wire: `media()->separate()` (`POST media/{id}/separate`, a
 * Task that only acknowledges) and `media()->separation()` (`GET media/{id}/separation?stem_set=&params=&binding=`, the
 * exact run's state). Both requests, the Resource methods and the two `Data/*` adapters are GENERATED (flagship
 * `config/codegen.php`, `options.splicewire-client`).
 *
 * `separate` always sends `async=true` (ticket 03 Q5): a run takes minutes and the connector times out at 180 s. The
 * host configuration binds the flag, so the facade has no `$async` to pass.
 *
 * The Read's `params` is the POST body's `params` object JSON-encoded, as the host declares it (tower
 * `SeparationQueryData`): the run key's params digest is type-sensitive, and a query string carries only strings. The
 * caller encodes; the generated request carries the string as declared.
 *
 * The fixtures under `Fixtures/Separation/` are HAND-BUILT, NOT RECORDED: build issue 12 (the host ops) is source-only
 * and no host has answered these routes yet. Each is 12's declared output Data — the spine's `SeparationDispatchData` /
 * `SeparationRunData` — serialized through the flagship's bound beam `ResponseEnvelope` in 12's worktree flagship, with
 * the run key from tower's own `SeparationRunKey::for()`; the values are invented (builder: `evidence/13-fixtures.php`
 * in the ecosystem tracker). Each fixture says so in its `provenance` member. A host run must replace them.
 *
 * The spine's separation Data are laravel-data classes: they hydrate inside a Laravel host, so this file boots a
 * testbench application with laravel-data's provider, and decodes under both the package default input mapper and
 * the flagship's global CamelCaseMapper (the spine maps `run_key`, `media_ref`, … per property for that host).
 */

use Illuminate\Foundation\Bootstrap\HandleExceptions;
use Orchestra\Testbench\Foundation\Application;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Spatie\LaravelData\Mappers\CamelCaseMapper;
use Spatie\LaravelData\Support\DataConfig;
use Splicewire\Client\Data\SeparationDispatchData;
use Splicewire\Client\Data\SeparationRunData;
use Splicewire\Client\GeneratedConnector;
use Splicewire\Client\Requests\Media\SeparateMedium;
use Splicewire\Client\Requests\Media\SeparationMedium;
use Splicewire\Client\Resource\Media;
use Splicewire\Composition\Music\Separation\SeparationDispatchData as SpineSeparationDispatchData;
use Splicewire\Composition\Music\Separation\SeparationRequest;
use Splicewire\Composition\Music\Separation\SeparationRunData as SpineSeparationRunData;
use Splicewire\Composition\Music\Separation\SeparationRunState;
use Splicewire\Composition\Music\Separation\StemData;

const SEPARATION_MEDIA = '01a18c70-2b4e-7d11-9f3a-5c0e8a1b2c3d';
const SEPARATION_PARAMS = ['segment' => 8];

function separationFixture(string $name): array
{
    return json_decode((string) file_get_contents(__DIR__."/Fixtures/Separation/{$name}.json"), true, flags: JSON_THROW_ON_ERROR);
}

function separationResponse(string $name): MockResponse
{
    $fixture = separationFixture($name);

    return MockResponse::make($fixture['body'], $fixture['status'], $fixture['headers']);
}

function separationConnector(array $mock): GeneratedConnector
{
    $connector = new GeneratedConnector;
    $connector->withMockClient(new MockClient($mock));

    return $connector;
}

function separationHost(?string $inputMapper): void
{
    $app = Application::create(options: ['extra' => ['providers' => [LaravelDataServiceProvider::class], 'dont-discover' => ['*']]]);
    $app['config']->set('data.name_mapping_strategy.input', $inputMapper);
    $app->forgetInstance(DataConfig::class);
}

// The booted application installs Laravel's error and exception handlers; hand PHPUnit its own back.
afterEach(function () {
    HandleExceptions::flushState($this);
});

dataset('separation host input mappers', [
    'laravel-data default' => [null],
    'flagship CamelCaseMapper' => [CamelCaseMapper::class],
]);

test('every separation fixture says it is hand-built, not recorded', function (string $name) {
    expect(separationFixture($name)['provenance'])->toStartWith('HAND-BUILT, not recorded');
})->with(['dispatch-queued', 'run-none', 'run-pending', 'run-completed', 'run-completed-six-stem', 'run-failed', 'run-failed-stale']);

test('separate posts stem_set, params and binding as the body, always with async=true, and decodes the acknowledgement', function (?string $mapper) {
    separationHost($mapper);
    $connector = separationConnector([SeparateMedium::class => separationResponse('dispatch-queued')]);

    $dispatch = $connector->media()->separate(SEPARATION_MEDIA, 'six_stem', SEPARATION_PARAMS);

    expect($dispatch)->toBeInstanceOf(SeparationDispatchData::class)
        ->and($dispatch)->toBeInstanceOf(SpineSeparationDispatchData::class)
        ->and($dispatch->queued)->toBeTrue();
    $connector->getMockClient()->assertSent(fn ($sent): bool => $sent instanceof SeparateMedium
        && $sent->getMethod()->value === 'POST'
        && $sent->resolveEndpoint() === '/api/v1/media/'.SEPARATION_MEDIA.'/separate'
        && $sent->query()->all() === ['async' => true]
        && $sent->body()->all() === ['stem_set' => 'six_stem', 'params' => SEPARATION_PARAMS, 'binding' => null]
        // The JSON body keeps params typed: the host digests 8, not "8".
        && str_contains((string) $sent->body(), '"params":{"segment":8}'));
})->with('separation host input mappers');

test('the raw separateMedium sends async=true too, and neither facade can pass another value', function () {
    $connector = separationConnector([SeparateMedium::class => separationResponse('dispatch-queued')]);

    $response = $connector->media()->separateMedium(SEPARATION_MEDIA);

    expect($response->status())->toBe(200)
        ->and($response->json('data.queued'))->toBeTrue();
    $connector->getMockClient()->assertSent(fn ($sent): bool => $sent instanceof SeparateMedium
        && $sent->query()->get('async') === true
        && $sent->body()->all() === ['stem_set' => 'two_stem', 'params' => [], 'binding' => null]);

    foreach (['separate', 'separateMedium'] as $method) {
        $parameters = array_map(fn (ReflectionParameter $p): string => $p->getName(), (new ReflectionMethod(Media::class, $method))->getParameters());
        expect($parameters)->toBe(['id', 'stemSet', 'params', 'binding']);
    }
});

test('separation reads the exact run with params JSON-encoded and decodes each state', function (?string $mapper, string $fixture, string $stemSet, SeparationRunState $state) {
    separationHost($mapper);
    $connector = separationConnector([SeparationMedium::class => separationResponse($fixture)]);
    $wire = json_decode(separationFixture($fixture)['body'], true)['data'];
    $params = json_encode(SEPARATION_PARAMS);

    $run = $connector->media()->separation(SEPARATION_MEDIA, $stemSet, $params);

    expect($run)->toBeInstanceOf(SeparationRunData::class)
        ->and($run)->toBeInstanceOf(SpineSeparationRunData::class)
        ->and($run->state)->toBe($state)
        ->and($run->runKey)->toBe($wire['run_key'])
        ->and($run->at)->toBe($wire['at']);
    $connector->getMockClient()->assertSent(fn ($sent): bool => $sent instanceof SeparationMedium
        && $sent->getMethod()->value === 'GET'
        && $sent->resolveEndpoint() === '/api/v1/media/'.SEPARATION_MEDIA.'/separation'
        && $sent->query()->all() === ['stem_set' => $stemSet, 'params' => '{"segment":8}']);

    match ($state) {
        SeparationRunState::None => expect($run->result)->toBeNull()->and($run->error)->toBeNull()->and($run->at)->toBeNull(),
        SeparationRunState::Pending => expect($run->result)->toBeNull()->and($run->error)->toBeNull()->and($run->at)->not->toBeNull(),
        SeparationRunState::Completed => expect($run->error)->toBeNull()
            ->and($run->result->stemSet)->toBe($stemSet)
            ->and($run->result->separator)->toBe($wire['result']['separator'])
            ->and($run->result->separatorVersion)->toBe($wire['result']['separator_version'])
            ->and($run->result->separatedSeconds)->toBe((float) $wire['result']['separated_seconds'])
            ->and($run->result->allSilent)->toBeFalse()
            ->and(array_map(fn (StemData $s): string => $s->name, $run->result->stems))
            ->toBe($stemSet === 'two_stem'
                ? ['vocals', 'instrumental']
                : ['vocals', 'drums', 'bass', 'guitar', 'piano', 'other', 'instrumental'])
            ->and(array_map(fn (StemData $s): string => $s->mediaRef, $run->result->stems))
            ->toBe(array_column($wire['result']['stems'], 'media_ref'))
            ->and(array_map(fn (StemData $s): ?float => $s->relativeDb, $run->result->stems))
            ->toBe(array_map(fn (array $s): ?float => $s['relative_db'] === null ? null : (float) $s['relative_db'], $wire['result']['stems']))
            ->and(array_map(fn (StemData $s): bool => $s->silent, $run->result->stems))
            ->toBe(array_column($wire['result']['stems'], 'silent'))
            // The run key's last member is the params digest the GET's JSON decodes to.
            ->and($run->result->paramsDigest)->toBe((new SeparationRequest(audioRef: SEPARATION_MEDIA, params: json_decode($params, true)))->paramsDigest())
            ->and($run->runKey)->toEndWith('|'.$run->result->paramsDigest),
        SeparationRunState::Failed => expect($run->result)->toBeNull()
            ->and($run->error)->toBe($wire['error'])
            ->and($run->error)->toMatch('/^(environment_unavailable|separate_failed|stale): /'),
    };
})->with('separation host input mappers')->with([
    'none' => ['run-none', 'two_stem', SeparationRunState::None],
    'pending' => ['run-pending', 'two_stem', SeparationRunState::Pending],
    'completed two_stem' => ['run-completed', 'two_stem', SeparationRunState::Completed],
    'completed six_stem' => ['run-completed-six-stem', 'six_stem', SeparationRunState::Completed],
    'failed (named refusal)' => ['run-failed', 'two_stem', SeparationRunState::Failed],
    'failed (stale)' => ['run-failed-stale', 'two_stem', SeparationRunState::Failed],
]);

test('the six-stem result reuses the two-stem run\'s vocals and instrumental rows', function () {
    separationHost(CamelCaseMapper::class);
    $two = SeparationRunData::from(json_decode(separationFixture('run-completed')['body'], true)['data']);
    $six = SeparationRunData::from(json_decode(separationFixture('run-completed-six-stem')['body'], true)['data']);
    $refs = fn (SpineSeparationRunData $run): array => array_column(array_map(fn (StemData $s): array => [$s->name, $s->mediaRef], $run->result->stems), 1, 0);

    expect($refs($six)['vocals'])->toBe($refs($two)['vocals'])
        ->and($refs($six)['instrumental'])->toBe($refs($two)['instrumental']);
});

test('a bracketed or string-typed params map names a different run than the POST\'s', function () {
    $digest = fn (array $params): string => (new SeparationRequest(audioRef: SEPARATION_MEDIA, params: $params))->paramsDigest();

    expect($digest(json_decode(json_encode(SEPARATION_PARAMS), true)))->toBe($digest(SEPARATION_PARAMS))
        ->and($digest(['segment' => '8']))->not->toBe($digest(SEPARATION_PARAMS));
});
