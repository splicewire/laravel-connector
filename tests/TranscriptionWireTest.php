<?php

/**
 * music-capability-lift 21 — the transcription pair on the wire: `media()->transcribe()` (`POST media/{id}/transcribe`,
 * a Task that only acknowledges) and `media()->transcription()` (`GET media/{id}/transcription`, the exact run's state).
 * Both requests, the Resource methods and the two `Data/*` adapters are GENERATED (flagship `config/codegen.php`,
 * `options.splicewire-client`).
 *
 * `transcribe` always sends `async=true` (ticket 03 Q5): a run takes minutes (its six_stem separation first) and the
 * connector times out at 180 s. The host configuration binds the flag, so the facade has no `$async` to pass.
 *
 * The Read's `stages` and `params` are the POST body's objects JSON-encoded, as the host declares them (tower
 * `TranscriptionQueryData`): the run key's digest is type-sensitive, and a query string carries only strings. The caller
 * encodes; the generated request carries the strings as declared. `run_key` alone reads an exact earlier run.
 *
 * The fixtures under `Fixtures/Transcription/` are HAND-BUILT, NOT RECORDED: build issue 20 (the host ops) is source-only
 * and no host has answered these routes yet. Each is 20's declared output Data — the spine's `TranscriptionDispatchData`
 * / `TranscriptionRunData` — rendered in 20's worktree flagship through the bound beam `ResponseEnvelope`, with the run
 * key from tower's own `TranscriptionRunKey::for()` and the pipeline and stages from that key's engine identity; the two
 * 422s are tower's own refusals on that host rendered by the host's exception handler (builder:
 * `evidence/21-fixtures.php` in the ecosystem tracker). The values are invented. Two completed fixtures carry a plan's
 * outcome, which 20's cut cannot produce (any `plan` 422s pending map question P1); they pin the decoding only. Each
 * fixture says so in its `provenance` member. A host run must replace them.
 */

use Illuminate\Foundation\Bootstrap\HandleExceptions;
use Orchestra\Testbench\Foundation\Application;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Spatie\LaravelData\Mappers\CamelCaseMapper;
use Spatie\LaravelData\Support\DataConfig;
use Splicewire\Client\Data\TranscriptionDispatchData;
use Splicewire\Client\Data\TranscriptionRunData;
use Splicewire\Client\GeneratedConnector;
use Splicewire\Client\Requests\Media\TranscribeMedium;
use Splicewire\Client\Requests\Media\TranscriptionMedium;
use Splicewire\Client\Resource\Media;
use Splicewire\Composition\Music\Transcription\TempoPriorSource;
use Splicewire\Composition\Music\Transcription\TranscriptionDispatchData as SpineTranscriptionDispatchData;
use Splicewire\Composition\Music\Transcription\TranscriptionNotesData;
use Splicewire\Composition\Music\Transcription\TranscriptionResult;
use Splicewire\Composition\Music\Transcription\TranscriptionRunData as SpineTranscriptionRunData;
use Splicewire\Composition\Music\Transcription\TranscriptionRunState;
use Splicewire\Composition\Music\Transcription\TranscriptionStageData;

const TRANSCRIPTION_MEDIA = '01a18c70-2b4e-7d11-9f3a-5c0e8a1b2c3d';
const TRANSCRIPTION_PARAMS = ['hop' => 512, 'onset_floor' => 0.35];
const TRANSCRIPTION_STAGES = ['notes.bass' => 'music.transcribe.stage.notes.basic_pitch'];

function transcriptionFixture(string $name): array
{
    return json_decode((string) file_get_contents(__DIR__."/Fixtures/Transcription/{$name}.json"), true, flags: JSON_THROW_ON_ERROR);
}

function transcriptionWire(string $name): array
{
    return json_decode(transcriptionFixture($name)['body'], true, flags: JSON_THROW_ON_ERROR);
}

function transcriptionResponse(string $name): MockResponse
{
    $fixture = transcriptionFixture($name);

    return MockResponse::make($fixture['body'], $fixture['status'], $fixture['headers']);
}

function transcriptionConnector(array $mock): GeneratedConnector
{
    $connector = new GeneratedConnector;
    $connector->withMockClient(new MockClient($mock));

    return $connector;
}

function transcriptionHost(?string $inputMapper): void
{
    $app = Application::create(options: ['extra' => ['providers' => [LaravelDataServiceProvider::class], 'dont-discover' => ['*']]]);
    $app['config']->set('data.name_mapping_strategy.input', $inputMapper);
    $app->forgetInstance(DataConfig::class);
}

function transcriptionThrown(callable $call): Throwable
{
    try {
        $call();
    } catch (Throwable $e) {
        return $e;
    }

    throw new RuntimeException('Expected the call to throw; it returned.');
}

// The booted application installs Laravel's error and exception handlers; hand PHPUnit its own back.
afterEach(function () {
    HandleExceptions::flushState($this);
});

dataset('transcription host input mappers', [
    'laravel-data default' => [null],
    'flagship CamelCaseMapper' => [CamelCaseMapper::class],
]);

test('every transcription fixture says it is hand-built, not recorded', function (string $name) {
    expect(transcriptionFixture($name)['provenance'])->toStartWith('HAND-BUILT, not recorded');
})->with([
    'dispatch-queued', 'run-none', 'run-pending', 'run-completed', 'run-completed-ungated-no-melody',
    'run-completed-plan-conformance', 'run-failed', 'run-failed-stale', 'transcribe-refused-not-operational',
    'transcribe-refused-tempo-prior',
]);

test('the plan-outcome fixtures say 20\'s cut cannot produce them', function (string $name) {
    expect(transcriptionFixture($name)['provenance'])->toContain('NOT REACHABLE at 20\'s cut');
})->with(['run-completed-ungated-no-melody', 'run-completed-plan-conformance']);

test('transcribe posts binding, stages, tempo_prior, params and plan as the body, always with async=true, and decodes the acknowledgement', function (?string $mapper) {
    transcriptionHost($mapper);
    $connector = transcriptionConnector([TranscribeMedium::class => transcriptionResponse('dispatch-queued')]);

    $dispatch = $connector->media()->transcribe(TRANSCRIPTION_MEDIA, stages: TRANSCRIPTION_STAGES, tempoPrior: 96, params: TRANSCRIPTION_PARAMS);

    expect($dispatch)->toBeInstanceOf(TranscriptionDispatchData::class)
        ->and($dispatch)->toBeInstanceOf(SpineTranscriptionDispatchData::class)
        ->and($dispatch->queued)->toBeTrue();
    $connector->getMockClient()->assertSent(fn ($sent): bool => $sent instanceof TranscribeMedium
        && $sent->getMethod()->value === 'POST'
        && $sent->resolveEndpoint() === '/api/v1/media/'.TRANSCRIPTION_MEDIA.'/transcribe'
        && $sent->query()->all() === ['async' => true]
        && $sent->body()->all() === [
            'binding' => null,
            'stages' => TRANSCRIPTION_STAGES,
            'tempo_prior' => 96,
            'params' => TRANSCRIPTION_PARAMS,
            'plan' => null,
        ]
        // The JSON body keeps params typed: the host digests 512, not "512".
        && str_contains((string) $sent->body(), '"params":{"hop":512,"onset_floor":0.35}'));
})->with('transcription host input mappers');

test('the raw transcribeMedium sends async=true too, and neither facade can pass another value', function () {
    $connector = transcriptionConnector([TranscribeMedium::class => transcriptionResponse('dispatch-queued')]);

    $response = $connector->media()->transcribeMedium(TRANSCRIPTION_MEDIA);

    expect($response->status())->toBe(200)
        ->and($response->json('data.queued'))->toBeTrue();
    $connector->getMockClient()->assertSent(fn ($sent): bool => $sent instanceof TranscribeMedium
        && $sent->query()->get('async') === true
        && $sent->body()->all() === ['binding' => null, 'stages' => [], 'tempo_prior' => null, 'params' => [], 'plan' => null]);

    foreach (['transcribe', 'transcribeMedium'] as $method) {
        $parameters = array_map(fn (ReflectionParameter $p): string => $p->getName(), (new ReflectionMethod(Media::class, $method))->getParameters());
        expect($parameters)->toBe(['id', 'binding', 'stages', 'tempoPrior', 'params', 'plan']);
    }
});

test('transcription reads the exact run with stages and params JSON-encoded and decodes each state', function (?string $mapper, string $fixture, TranscriptionRunState $state) {
    transcriptionHost($mapper);
    $connector = transcriptionConnector([TranscriptionMedium::class => transcriptionResponse($fixture)]);
    $wire = transcriptionWire($fixture)['data'];

    $run = $connector->media()->transcription(TRANSCRIPTION_MEDIA, stages: json_encode(TRANSCRIPTION_STAGES), tempoPrior: 96, params: json_encode(TRANSCRIPTION_PARAMS));

    expect($run)->toBeInstanceOf(TranscriptionRunData::class)
        ->and($run)->toBeInstanceOf(SpineTranscriptionRunData::class)
        ->and($run->state)->toBe($state)
        ->and($run->runKey)->toBe($wire['run_key'])
        ->and($run->at)->toBe($wire['at']);
    $connector->getMockClient()->assertSent(fn ($sent): bool => $sent instanceof TranscriptionMedium
        && $sent->getMethod()->value === 'GET'
        && $sent->resolveEndpoint() === '/api/v1/media/'.TRANSCRIPTION_MEDIA.'/transcription'
        && $sent->query()->all() === [
            'stages' => '{"notes.bass":"music.transcribe.stage.notes.basic_pitch"}',
            'tempo_prior' => 96,
            'params' => '{"hop":512,"onset_floor":0.35}',
        ]);

    match ($state) {
        TranscriptionRunState::None => expect($run->result)->toBeNull()->and($run->error)->toBeNull()->and($run->at)->toBeNull(),
        TranscriptionRunState::Pending => expect($run->result)->toBeNull()->and($run->error)->toBeNull()->and($run->at)->not->toBeNull(),
        TranscriptionRunState::Completed => expect($run->error)->toBeNull()
            ->and($run->result)->toBeInstanceOf(TranscriptionResult::class)
            ->and($run->result->separationRunKey)->toBe($wire['result']['separation_run_key'])
            ->and($run->result->separationRunKey)->toContain('|six_stem|')
            ->and($run->result->pipeline->name)->toBe($wire['result']['pipeline']['name'])
            ->and($run->result->pipeline->version)->toBe($wire['result']['pipeline']['version'])
            ->and($run->result->pipeline->policyDigest)->toBe($wire['result']['pipeline']['policy_digest'])
            ->and($run->runKey)->toContain('|'.$run->result->pipeline->name.'|'.$run->result->pipeline->version.'|')
            ->and(array_map(fn (TranscriptionStageData $s): array => [$s->stage, $s->name, $s->version], $run->result->stages))
            ->toBe(array_map(fn (array $s): array => [$s['stage'], $s['name'], $s['version']], $wire['result']['stages']))
            ->and(array_map(fn (TranscriptionNotesData $n): array => [$n->role, $n->mediaRef, $n->gated], $run->result->notes))
            ->toBe(array_map(fn (array $n): array => [$n['role'], $n['media_ref'], $n['gated']], $wire['result']['notes']))
            ->and($run->result->melodyRef)->toBe($wire['result']['melody_ref'])
            ->and($run->result->melodyReason)->toBe($wire['result']['melody_reason'])
            ->and($run->result->planConformanceReason)->toBe($wire['result']['plan_conformance_reason'])
            ->and($run->result->transcribedSeconds)->toBe((float) $wire['result']['transcribed_seconds'])
            ->and($run->result->gated)->toBe($wire['result']['gated'])
            ->and($run->result->draft->key->tonic)->toBe($wire['result']['draft']['key']['tonic'])
            ->and($run->result->draft->meter)->toBe($wire['result']['draft']['meter'])
            ->and(count($run->result->draft->bars))->toBe(count($wire['result']['draft']['bars']))
            ->and(array_map(fn ($c): array => [$c->symbol, $c->start], $run->result->draft->changes))
            ->toBe(array_map(fn (array $c): array => [$c['symbol'], (float) $c['start']], $wire['result']['draft']['changes']))
            ->and($run->result->draft->reviewOrder)->toBe($wire['result']['draft']['review_order']),
        TranscriptionRunState::Failed => expect($run->result)->toBeNull()
            ->and($run->error)->toBe($wire['error'])
            ->and($run->error)->not->toBe(''),
    };
})->with('transcription host input mappers')->with([
    'none' => ['run-none', TranscriptionRunState::None],
    'pending' => ['run-pending', TranscriptionRunState::Pending],
    'completed (no plan)' => ['run-completed', TranscriptionRunState::Completed],
    'completed (plan ungated, no melody; not reachable at 20\'s cut)' => ['run-completed-ungated-no-melody', TranscriptionRunState::Completed],
    'completed (plan conformance; not reachable at 20\'s cut)' => ['run-completed-plan-conformance', TranscriptionRunState::Completed],
    'failed (separation failed)' => ['run-failed', TranscriptionRunState::Failed],
    'failed (stale)' => ['run-failed-stale', TranscriptionRunState::Failed],
]);

test('a completed run names its MIDI as media uuids: notes[].media_ref per transcribed role, null for a gated stem, and melody_ref', function (?string $mapper) {
    transcriptionHost($mapper);
    $run = transcriptionConnector([TranscriptionMedium::class => transcriptionResponse('run-completed')])
        ->media()->transcription(TRANSCRIPTION_MEDIA);
    $notes = array_column(array_map(fn (TranscriptionNotesData $n): array => [$n->role, $n], $run->result->notes), 1, 0);

    expect(array_keys($notes))->toBe(['bass', 'guitar', 'piano', 'other', 'vocals'])
        ->and($notes['piano']->gated)->toBeTrue()
        ->and($notes['piano']->mediaRef)->toBeNull()
        ->and($notes['bass']->mediaRef)->toMatch('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/')
        ->and($run->result->melodyRef)->toMatch('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/')
        ->and($run->result->melodyReason)->toBeNull()
        // A run with no plan carries neither plan_conformance nor its reason.
        ->and($run->result->planConformance)->toBeNull()
        ->and($run->result->planConformanceReason)->toBeNull()
        ->and($run->result->draft->tempoPrior->bpm)->toBe(96)
        ->and($run->result->draft->tempoPrior->source)->toBe(TempoPriorSource::Owner);
})->with('transcription host input mappers');

test('JSON integers in a completed draft decode to float (pickup_beats 1, a pickup chord at -1, relative_db 0)', function () {
    transcriptionHost(CamelCaseMapper::class);
    $body = transcriptionFixture('run-completed')['body'];
    $run = transcriptionConnector([TranscriptionMedium::class => transcriptionResponse('run-completed')])
        ->media()->transcription(TRANSCRIPTION_MEDIA);

    expect($body)->toContain('"pickup_beats":1,')
        ->and($body)->toContain('{"symbol":"D","start":-1}')
        ->and($run->result->draft->pickupBeats)->toBe(1.0)
        ->and($run->result->draft->changes[0]->start)->toBe(-1.0)
        ->and($run->result->notes[4]->relativeDb)->toBe(0.0);
});

test('the plan-outcome fixtures decode plan conformance, its withheld reason and a missing melody\'s reason', function (?string $mapper) {
    transcriptionHost($mapper);
    $ungated = SpineTranscriptionRunData::from(transcriptionWire('run-completed-ungated-no-melody')['data']);
    $scored = SpineTranscriptionRunData::from(transcriptionWire('run-completed-plan-conformance')['data']);

    expect($ungated->result->planConformance)->toBeNull()
        ->and($ungated->result->planConformanceReason)->toBe(TranscriptionResult::CONFORMANCE_UNGATED)
        ->and($ungated->result->melodyRef)->toBeNull()
        ->and($ungated->result->melodyReason)->not->toBeNull()
        ->and($ungated->result->draft->tempoPrior->source)->toBe(TempoPriorSource::Plan)
        ->and($scored->result->planConformance->overall)->toBe(0.75)
        ->and(array_map(fn ($s): array => [$s->label, $s->conformance, $s->reason, count($s->aligned)], $scored->result->planConformance->sections))
        ->toBe([['verse', 0.75, null, 2], ['chorus', null, 'unalignable', 0]])
        ->and($scored->result->planConformance->sections[0]->aligned[1]->chord)->toBe('Em')
        ->and($scored->result->planConformance->sections[0]->freeRootAgreement)->toBe(0.875);
})->with('transcription host input mappers');

test('run_key alone reads an exact earlier run: the query carries only run_key', function () {
    transcriptionHost(CamelCaseMapper::class);
    $key = transcriptionWire('run-completed')['data']['run_key'];
    $connector = transcriptionConnector([TranscriptionMedium::class => transcriptionResponse('run-completed')]);

    $run = $connector->media()->transcription(TRANSCRIPTION_MEDIA, runKey: $key);

    expect($run->runKey)->toBe($key);
    $connector->getMockClient()->assertSent(fn ($sent): bool => $sent instanceof TranscriptionMedium
        && $sent->query()->all() === ['run_key' => $key]);
});

test('an op-entry refusal is the generic RequestException; the member it names is on the response', function (string $fixture, string $member, string $prefix) {
    transcriptionHost(CamelCaseMapper::class);
    $connector = transcriptionConnector([TranscribeMedium::class => transcriptionResponse($fixture)]);

    $thrown = transcriptionThrown(fn () => $connector->media()->transcribe(TRANSCRIPTION_MEDIA, tempoPrior: 96));

    expect($thrown)->toBeInstanceOf(RequestException::class)
        ->and($thrown->getResponse()->status())->toBe(422)
        ->and($thrown->getResponse()->json('success'))->toBeFalse()
        ->and($thrown->getResponse()->json("errors.{$member}.0"))->toStartWith($prefix);
})->with([
    'not operational (the gate has not admitted a pipeline)' => ['transcribe-refused-not-operational', 'binding', 'Transcription is unavailable: '],
    'unsupported tempo prior (08 Q4)' => ['transcribe-refused-tempo-prior', 'tempo_prior', 'tempo prior unsupported: '],
]);
