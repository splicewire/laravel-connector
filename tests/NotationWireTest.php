<?php

/**
 * music-capability-lift 06 — the notation pair on the wire: `compositions()->notate()` (`POST
 * splice/compositions/{id}/notate`, a Task that only acknowledges) and `compositions()->notation()` (`GET
 * splice/compositions/{id}/notation?request_digest=`, the exact run's state). Both requests, the Resource methods and
 * the two `Data/*` adapters are GENERATED (flagship `config/codegen.php`, `options.splicewire-client`).
 *
 * `notate` always sends `async=true` (ticket 03 Q5): a run takes minutes and the connector times out at 180 s. The
 * host configuration binds the flag, so the facade has no `$async` to pass.
 *
 * The fixtures under `Fixtures/Notation/` are RECORDED: status, Content-Type and the exact body bytes of each response
 * the worktree flagship answered to this connector (the recorder is `evidence/06-record.php` in the ecosystem tracker).
 *
 * The spine's notation Data are laravel-data classes: they hydrate inside a Laravel host, so this file boots a
 * testbench application with laravel-data's provider, and decodes under both the package default input mapper and
 * the flagship's global CamelCaseMapper (the spine maps `run_key`/`request_digest` per property for that host).
 */

use Illuminate\Foundation\Bootstrap\HandleExceptions;
use Orchestra\Testbench\Foundation\Application;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Spatie\LaravelData\Mappers\CamelCaseMapper;
use Spatie\LaravelData\Support\DataConfig;
use Splicewire\Client\Data\NotationDispatchData;
use Splicewire\Client\Data\NotationRunData;
use Splicewire\Client\GeneratedConnector;
use Splicewire\Client\Requests\Compositions\NotateComposition;
use Splicewire\Client\Requests\Compositions\NotationComposition;
use Splicewire\Client\Resource\Compositions;
use Splicewire\Composition\Music\Notation\NotationArtifact;
use Splicewire\Composition\Music\Notation\NotationDispatchData as SpineNotationDispatchData;
use Splicewire\Composition\Music\Notation\NotationFormat;
use Splicewire\Composition\Music\Notation\NotationRunData as SpineNotationRunData;
use Splicewire\Composition\Music\Notation\NotationRunState;

const NOTATION_COMPOSITION = '01a18c58-4615-725e-bec3-6464aecd597d';
const NOTATION_BASE_DIGEST = 'cea312c17b31b5c148c09008e85d5c586f7b794fef9a7e0ef993441f3cec3354';
const NOTATION_REFUSED_DIGEST = 'c1656fab4963eabd3f52b5f5e0645aa71724666c4721d0ada109dfec9d754858';

function notationFixture(string $name): array
{
    return json_decode((string) file_get_contents(__DIR__."/Fixtures/Notation/{$name}.json"), true, flags: JSON_THROW_ON_ERROR);
}

function notationRecorded(string $name): MockResponse
{
    $fixture = notationFixture($name);

    return MockResponse::make($fixture['body'], $fixture['status'], $fixture['headers']);
}

function notationConnector(array $mock): GeneratedConnector
{
    $connector = new GeneratedConnector;
    $connector->withMockClient(new MockClient($mock));

    return $connector;
}

function notationHost(?string $inputMapper): void
{
    $app = Application::create(options: ['extra' => ['providers' => [LaravelDataServiceProvider::class], 'dont-discover' => ['*']]]);
    $app['config']->set('data.name_mapping_strategy.input', $inputMapper);
    $app->forgetInstance(DataConfig::class);
}

// The booted application installs Laravel's error and exception handlers; hand PHPUnit its own back.
afterEach(function () {
    HandleExceptions::flushState($this);
});

dataset('host input mappers', [
    'laravel-data default' => [null],
    'flagship CamelCaseMapper' => [CamelCaseMapper::class],
]);

test('notate posts the request as the body, always with async=true, and decodes the recorded acknowledgement', function (?string $mapper) {
    notationHost($mapper);
    $request = ['title' => 'Here She Comes', 'formats' => ['musicxml', 'pdf'], 'intent' => ['version' => 2]];
    $connector = notationConnector([NotateComposition::class => notationRecorded('dispatch-queued')]);

    $dispatch = $connector->compositions()->notate(NOTATION_COMPOSITION, $request);

    expect($dispatch)->toBeInstanceOf(NotationDispatchData::class)
        ->and($dispatch)->toBeInstanceOf(SpineNotationDispatchData::class)
        ->and($dispatch->queued)->toBeTrue();
    $connector->getMockClient()->assertSent(fn ($sent): bool => $sent instanceof NotateComposition
        && $sent->getMethod()->value === 'POST'
        && $sent->resolveEndpoint() === '/api/v1/splice/compositions/'.NOTATION_COMPOSITION.'/notate'
        && $sent->query()->all() === ['async' => true]
        && $sent->body()->all() === $request);
})->with('host input mappers');

test('the raw notateComposition sends async=true too, and neither facade can pass another value', function () {
    $connector = notationConnector([NotateComposition::class => notationRecorded('dispatch-queued')]);

    $response = $connector->compositions()->notateComposition(NOTATION_COMPOSITION, ['title' => 't']);

    expect($response->status())->toBe(200)
        ->and($response->json('data.queued'))->toBeTrue();
    $connector->getMockClient()->assertSent(fn ($sent): bool => $sent instanceof NotateComposition
        && $sent->query()->get('async') === true);

    foreach (['notate', 'notateComposition'] as $method) {
        $parameters = array_map(fn (ReflectionParameter $p): string => $p->getName(), (new ReflectionMethod(Compositions::class, $method))->getParameters());
        expect($parameters)->toBe(['id', 'request']);
    }
});

test('notation reads the exact run by request_digest and decodes each recorded state', function (?string $mapper, string $fixture, string $digest, NotationRunState $state) {
    notationHost($mapper);
    $connector = notationConnector([NotationComposition::class => notationRecorded($fixture)]);
    $wire = json_decode(notationFixture($fixture)['body'], true)['data'];

    $run = $connector->compositions()->notation(NOTATION_COMPOSITION, $digest);

    expect($run)->toBeInstanceOf(NotationRunData::class)
        ->and($run)->toBeInstanceOf(SpineNotationRunData::class)
        ->and($run->state)->toBe($state)
        ->and($run->runKey)->toBe($wire['run_key'])
        ->and($run->requestDigest)->toBe($digest)
        ->and($run->at)->toBe($wire['at']);
    $connector->getMockClient()->assertSent(fn ($sent): bool => $sent instanceof NotationComposition
        && $sent->getMethod()->value === 'GET'
        && $sent->resolveEndpoint() === '/api/v1/splice/compositions/'.NOTATION_COMPOSITION.'/notation'
        && $sent->query()->all() === ['request_digest' => $digest]);

    match ($state) {
        NotationRunState::None => expect($run->result)->toBeNull()->and($run->error)->toBeNull()->and($run->at)->toBeNull(),
        NotationRunState::Pending => expect($run->result)->toBeNull()->and($run->error)->toBeNull()->and($run->at)->not->toBeNull(),
        NotationRunState::Completed => expect($run->error)->toBeNull()
            ->and($run->result->runKey)->toBe($run->runKey)
            ->and($run->result->requestDigest)->toBe($digest)
            ->and(array_map(fn (NotationArtifact $a): NotationFormat => $a->format, $run->result->artifacts))
            ->toBe([NotationFormat::MusicXml, NotationFormat::Svg, NotationFormat::Pdf, NotationFormat::Chart])
            ->and(array_map(fn (NotationArtifact $a): string => $a->artifactRef, $run->result->artifacts))
            ->toBe(array_column($wire['result']['artifacts'], 'artifactRef'))
            ->and($run->result->summary->pages)->toBe(1),
        NotationRunState::Failed => expect($run->result)->toBeNull()
            ->and($run->error)->toStartWith('chord_symbol_unreadable: '),
    };
})->with('host input mappers')->with([
    'none' => ['run-none', NOTATION_BASE_DIGEST, NotationRunState::None],
    'pending' => ['run-pending', NOTATION_BASE_DIGEST, NotationRunState::Pending],
    'completed' => ['run-completed', NOTATION_BASE_DIGEST, NotationRunState::Completed],
    'failed' => ['run-failed', NOTATION_REFUSED_DIGEST, NotationRunState::Failed],
]);
