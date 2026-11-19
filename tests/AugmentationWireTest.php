<?php

/**
 * music-capability-lift 35 — the augmentation pair and the satellite's own bind calls on the wire. All requests, the
 * Resource methods, the two `Data/*` adapters and `Exceptions/AugmentationErrorDataException` are GENERATED (flagship
 * `config/codegen.php`, `options.splicewire-client`).
 *
 * - `compositions()->augment()` (`POST compositions/{id}/augment`, a Task that only acknowledges) always sends
 *   `async=true` (ticket 03 Q5); the host configuration binds it, so the facade has no `$async`.
 * - `compositions()->augmentation()` (`GET compositions/{id}/augmentation?brief_digest=&binding_revision=`) answers the
 *   exact run's state.
 * - Both ops declare their bare 422 (`errors: [422 => AugmentationErrorData::class]`, README open question 36): the
 *   typed facade throws `AugmentationErrorDataException` (a Saloon `RequestException`) carrying the spine error and the
 *   status, BEFORE the success path's generic throw. A validation 422 (`{success, message, errors}`) stays generic.
 * - `satelliteInvocables()->bind()` / `activate()` / `unbind()` (issue 32's routes) answer tower's camelCase binding
 *   Data, which no package the connector depends on declares, so their typed views are generated JSON projections of
 *   `data`. `bind` requires the one-time `secret`. Their 422 (`SatelliteInvocableRefusalData`, tower-owned) is generic.
 *
 * The fixtures under `Fixtures/Augmentation/` are HAND-BUILT, NOT RECORDED: build issue 34 (the host ops) is
 * source-only and no host has answered these routes yet. Each is 34's (32's for the bind calls) declared Data rendered
 * as the host renders it in 34's worktree flagship — a 200 through the bound beam `ResponseEnvelope`, an op-entry
 * refusal through tower's own `AugmentationRefused::render()` / `SatelliteInvocableRefused::render()`, the validation
 * 422 through the host's exception handler — with the run key from tower's own `AugmentationRunKey::for()` over the
 * brief in `brief.json`; the values are invented (builder: `evidence/35-fixtures.php` in the ecosystem tracker). Each
 * response fixture says so in its `provenance` member. A host run must replace them.
 */

use Illuminate\Foundation\Bootstrap\HandleExceptions;
use Orchestra\Testbench\Foundation\Application;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Spatie\LaravelData\Mappers\CamelCaseMapper;
use Spatie\LaravelData\Support\DataConfig;
use Splicewire\Client\Data\AugmentationDispatchData;
use Splicewire\Client\Data\AugmentationRunData;
use Splicewire\Client\Exceptions\AugmentationErrorDataException;
use Splicewire\Client\GeneratedConnector;
use Splicewire\Client\Requests\Compositions\AugmentationComposition;
use Splicewire\Client\Requests\Compositions\AugmentComposition;
use Splicewire\Client\Requests\SatelliteInvocables\ActivateSatelliteInvocable;
use Splicewire\Client\Requests\SatelliteInvocables\CreateSatelliteInvocable;
use Splicewire\Client\Requests\SatelliteInvocables\UnbindSatelliteInvocable;
use Splicewire\Client\Resource\Compositions;
use Splicewire\Composition\Music\Augmentation\AugmentationBriefData;
use Splicewire\Composition\Music\Augmentation\AugmentationDispatchData as SpineAugmentationDispatchData;
use Splicewire\Composition\Music\Augmentation\AugmentationErrorCode;
use Splicewire\Composition\Music\Augmentation\AugmentationErrorData;
use Splicewire\Composition\Music\Augmentation\AugmentationRunData as SpineAugmentationRunData;
use Splicewire\Composition\Music\Augmentation\AugmentationRunState;

const AUGMENTATION_COMPOSITION = '01a18c58-4615-725e-bec3-6464aecd597d';
const AUGMENTATION_CONDUIT = '01a18d02-7c3e-7a41-9b0d-2f6e1c4a8b90';
const AUGMENTATION_REVISION = '01JBK7Q3M5V8XWZ2C4D6F8H0JK';
const AUGMENTATION_ENDPOINT = 'https://audiostud.test/api/splicewire/invocables/music.render.midi';

function augmentationFixture(string $name): array
{
    return json_decode((string) file_get_contents(__DIR__."/Fixtures/Augmentation/{$name}.json"), true, flags: JSON_THROW_ON_ERROR);
}

function augmentationResponse(string $name): MockResponse
{
    $fixture = augmentationFixture($name);

    return MockResponse::make($fixture['body'], $fixture['status'], $fixture['headers']);
}

function augmentationBody(string $name): array
{
    return json_decode(augmentationFixture($name)['body'], true, flags: JSON_THROW_ON_ERROR);
}

function augmentationConnector(array $mock): GeneratedConnector
{
    $connector = new GeneratedConnector;
    $connector->withMockClient(new MockClient($mock));

    return $connector;
}

function augmentationHost(?string $inputMapper): void
{
    $app = Application::create(options: ['extra' => ['providers' => [LaravelDataServiceProvider::class], 'dont-discover' => ['*']]]);
    $app['config']->set('data.name_mapping_strategy.input', $inputMapper);
    $app->forgetInstance(DataConfig::class);
}

/** The thrown exception, or a failure when nothing was thrown. */
function augmentationThrown(callable $call): Throwable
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

dataset('augmentation host input mappers', [
    'laravel-data default' => [null],
    'flagship CamelCaseMapper' => [CamelCaseMapper::class],
]);

test('every augmentation fixture says it is hand-built, not recorded', function (string $name) {
    expect(augmentationFixture($name)['provenance'])->toStartWith('HAND-BUILT, not recorded');
})->with([
    'augment-queued', 'run-none', 'run-pending', 'run-completed', 'run-failed', 'run-failed-stale',
    'augment-refused-binding-absent', 'augment-refused-budget-exceeded', 'augmentation-refused-binding-inactive',
    'augment-validation-422', 'bind-created', 'bind-activated', 'unbound', 'bind-refused-not-bindable',
    'activate-refused-probe-failed',
]);

test('augment posts the brief as the body, always with async=true, and decodes the acknowledgement', function (?string $mapper) {
    augmentationHost($mapper);
    $brief = augmentationFixture('brief');
    $connector = augmentationConnector([AugmentComposition::class => augmentationResponse('augment-queued')]);

    $dispatch = $connector->compositions()->augment(AUGMENTATION_COMPOSITION, $brief);

    expect($dispatch)->toBeInstanceOf(AugmentationDispatchData::class)
        ->and($dispatch)->toBeInstanceOf(SpineAugmentationDispatchData::class)
        ->and($dispatch->queued)->toBeTrue();
    $connector->getMockClient()->assertSent(fn ($sent): bool => $sent instanceof AugmentComposition
        && $sent->getMethod()->value === 'POST'
        && $sent->resolveEndpoint() === '/splice/tower/compositions/'.AUGMENTATION_COMPOSITION.'/augment'
        && $sent->query()->all() === ['async' => true]
        && $sent->body()->all() === ['brief' => $brief]);
})->with('augmentation host input mappers');

test('the raw augmentComposition sends async=true too, and neither facade can pass another value', function () {
    $connector = augmentationConnector([AugmentComposition::class => augmentationResponse('augment-queued')]);

    $response = $connector->compositions()->augmentComposition(AUGMENTATION_COMPOSITION, augmentationFixture('brief'));

    expect($response->status())->toBe(200)
        ->and($response->json('data.queued'))->toBeTrue();
    $connector->getMockClient()->assertSent(fn ($sent): bool => $sent instanceof AugmentComposition
        && $sent->query()->get('async') === true);

    foreach (['augment', 'augmentComposition'] as $method) {
        $parameters = array_map(fn (ReflectionParameter $p): string => $p->getName(), (new ReflectionMethod(Compositions::class, $method))->getParameters());
        expect($parameters)->toBe(['id', 'brief']);
    }
});

test('augmentation reads the exact run by brief digest and decodes each state', function (?string $mapper, string $fixture, AugmentationRunState $state, ?string $revision) {
    augmentationHost($mapper);
    $connector = augmentationConnector([AugmentationComposition::class => augmentationResponse($fixture)]);
    $wire = augmentationBody($fixture)['data'];
    $digest = AugmentationBriefData::from(augmentationFixture('brief'))->digest();

    $run = $connector->compositions()->augmentation(AUGMENTATION_COMPOSITION, $digest, $revision);

    expect($run)->toBeInstanceOf(AugmentationRunData::class)
        ->and($run)->toBeInstanceOf(SpineAugmentationRunData::class)
        ->and($run->state)->toBe($state)
        ->and($run->runKey)->toBe($wire['run_key'])
        ->and($run->briefDigest)->toBe($digest)
        ->and($run->bindingRevision)->toBe(AUGMENTATION_REVISION)
        ->and($run->at)->toBe($wire['at']);
    $connector->getMockClient()->assertSent(fn ($sent): bool => $sent instanceof AugmentationComposition
        && $sent->getMethod()->value === 'GET'
        && $sent->resolveEndpoint() === '/splice/tower/compositions/'.AUGMENTATION_COMPOSITION.'/augmentation'
        && $sent->query()->all() === array_filter(['brief_digest' => $digest, 'binding_revision' => $revision]));

    match ($state) {
        AugmentationRunState::None => expect($run->result)->toBeNull()->and($run->error)->toBeNull()->and($run->at)->toBeNull(),
        AugmentationRunState::Pending => expect($run->result)->toBeNull()->and($run->error)->toBeNull()->and($run->at)->not->toBeNull(),
        AugmentationRunState::Completed => expect($run->error)->toBeNull()
            ->and($run->result->take->mixMediaId)->toBe($wire['result']['take']['mix_media_id'])
            ->and($run->result->take->stemMediaIds)->toBe($wire['result']['take']['stem_media_ids'])
            ->and($run->result->take->midiMediaId)->toBe($wire['result']['take']['midi_media_id'])
            ->and($run->result->policySatisfied)->toBeTrue()
            ->and($run->result->verdict->mandatory)->toBe([])
            ->and($run->result->verdict->advisory)->toBe($wire['result']['verdict']['advisory'])
            ->and(count($run->result->iterations))->toBe(2)
            ->and($run->result->iterations[1]->best)->toBeTrue()
            ->and($run->result->iterations[1]->stagesRun)->toBe($wire['result']['iterations'][1]['stages_run'])
            ->and($run->result->arranger->conduitId)->toBe(AUGMENTATION_CONDUIT)
            ->and($run->result->arranger->bindingRevision)->toBe($run->bindingRevision)
            ->and($run->result->arranger->version)->toBe('2.1.0'),
        AugmentationRunState::Failed => expect($run->result)->toBeNull()
            ->and($run->error)->toBeInstanceOf(AugmentationErrorData::class)
            ->and($run->error->code->value)->toBe($wire['error']['code'])
            ->and($run->error->detail)->toBe($wire['error']['detail'])
            ->and($run->error->refusalReason)->toBe($wire['error']['refusal_reason'])
            ->and($run->error->members)->toBe($wire['error']['members'])
            ->and($run->error->code->atRunTime())->toBeTrue(),
    };
})->with('augmentation host input mappers')->with([
    'none' => ['run-none', AugmentationRunState::None, null],
    'pending' => ['run-pending', AugmentationRunState::Pending, null],
    'completed (earlier revision named)' => ['run-completed', AugmentationRunState::Completed, AUGMENTATION_REVISION],
    'failed (arranger_refused)' => ['run-failed', AugmentationRunState::Failed, null],
    'failed (stale)' => ['run-failed-stale', AugmentationRunState::Failed, null],
]);

test('a declared op-entry refusal is thrown typed, with its code and its original status', function (?string $mapper, string $method, string $request, string $fixture, AugmentationErrorCode $code) {
    augmentationHost($mapper);
    $connector = augmentationConnector([$request => augmentationResponse($fixture)]);
    $wire = augmentationBody($fixture);
    $call = $method === 'augment'
        ? fn () => $connector->compositions()->augment(AUGMENTATION_COMPOSITION, augmentationFixture('brief'))
        : fn () => $connector->compositions()->augmentation(AUGMENTATION_COMPOSITION, str_repeat('b', 64));

    $thrown = augmentationThrown($call);

    expect($thrown)->toBeInstanceOf(AugmentationErrorDataException::class)
        // Still a Saloon RequestException: a caller's existing catch keeps catching it.
        ->and($thrown)->toBeInstanceOf(RequestException::class)
        ->and($thrown->status)->toBe(422)
        ->and($thrown->getResponse()->status())->toBe(422)
        ->and($thrown->error)->toBeInstanceOf(AugmentationErrorData::class)
        ->and($thrown->error->code)->toBe($code)
        ->and($thrown->error->code->atOpEntry())->toBeTrue()
        ->and($thrown->error->detail)->toBe($wire['detail'])
        ->and($thrown->error->stage)->toBeNull()
        ->and($thrown->error->members)->toBe([]);
})->with('augmentation host input mappers')->with([
    'augment, binding_absent' => ['augment', AugmentComposition::class, 'augment-refused-binding-absent', AugmentationErrorCode::BindingAbsent],
    'augment, budget_exceeded' => ['augment', AugmentComposition::class, 'augment-refused-budget-exceeded', AugmentationErrorCode::BudgetExceeded],
    'augmentation, binding_inactive' => ['augmentation', AugmentationComposition::class, 'augmentation-refused-binding-inactive', AugmentationErrorCode::BindingInactive],
]);

test('a validation 422 stays the generic RequestException, never hydrated as the refusal', function (?string $mapper) {
    augmentationHost($mapper);
    $connector = augmentationConnector([AugmentComposition::class => augmentationResponse('augment-validation-422')]);

    $thrown = augmentationThrown(fn () => $connector->compositions()->augment(AUGMENTATION_COMPOSITION, ['intent' => [], 'max_iterations' => 9]));

    expect($thrown)->toBeInstanceOf(RequestException::class)
        ->and($thrown)->not->toBeInstanceOf(AugmentationErrorDataException::class)
        ->and($thrown->getResponse()->status())->toBe(422)
        ->and($thrown->getResponse()->json('errors'))->toHaveKey('brief.max_iterations');
})->with('augmentation host input mappers');

test('bind creates a pending binding and returns it with the one-time secret', function () {
    $connector = augmentationConnector([CreateSatelliteInvocable::class => augmentationResponse('bind-created')]);

    $binding = $connector->satelliteInvocables()->bind('music.render.midi', AUGMENTATION_ENDPOINT);

    expect($binding['conduitId'])->toBe(AUGMENTATION_CONDUIT)
        ->and($binding['state'])->toBe('pending')
        ->and($binding['secret'])->toMatch('/^[0-9a-f]{64}$/')
        ->and($binding['expiresAt'])->not->toBeNull()
        ->and($binding['revision'])->toBeNull()
        ->and(array_keys($binding))->toBe(['conduitId', 'capability', 'endpoint', 'state', 'secret', 'expiresAt', 'revision', 'verifiedAt']);
    $connector->getMockClient()->assertSent(fn ($sent): bool => $sent instanceof CreateSatelliteInvocable
        && $sent->getMethod()->value === 'POST'
        && $sent->resolveEndpoint() === '/splice/tower/conduits/satellite-invocables'
        && $sent->query()->all() === []
        // The generated request (85fa949) always sends `alias`, null for a capability that is not aliased; the server
        // reads null and absent the same (tower SatelliteInvocableBindingInputData: `public ?string $alias = null`).
        && $sent->body()->all() === ['capability' => 'music.render.midi', 'endpoint' => AUGMENTATION_ENDPOINT, 'alias' => null]);
});

test('bind refuses an answer without the one-time secret', function () {
    $connector = augmentationConnector([CreateSatelliteInvocable::class => augmentationResponse('bind-activated')]);

    expect(fn () => $connector->satelliteInvocables()->bind('music.render.midi', AUGMENTATION_ENDPOINT))
        ->toThrow(UnexpectedValueException::class, 'one-time secret');
});

test('activate returns the active binding with its revision and no secret', function () {
    $connector = augmentationConnector([ActivateSatelliteInvocable::class => augmentationResponse('bind-activated')]);

    $binding = $connector->satelliteInvocables()->activate(AUGMENTATION_CONDUIT);

    expect($binding['state'])->toBe('active')
        ->and($binding['secret'])->toBeNull()
        ->and($binding['revision'])->toBe(AUGMENTATION_REVISION)
        ->and($binding['verifiedAt'])->not->toBeNull();
    $connector->getMockClient()->assertSent(fn ($sent): bool => $sent instanceof ActivateSatelliteInvocable
        && $sent->getMethod()->value === 'POST'
        && $sent->resolveEndpoint() === '/splice/tower/conduits/satellite-invocables/'.AUGMENTATION_CONDUIT.'/activate');
});

test('unbind deletes the binding and returns its id', function () {
    $connector = augmentationConnector([UnbindSatelliteInvocable::class => augmentationResponse('unbound')]);

    expect($connector->satelliteInvocables()->unbind(AUGMENTATION_CONDUIT))
        ->toBe(['conduitId' => AUGMENTATION_CONDUIT, 'unbound' => true]);
    $connector->getMockClient()->assertSent(fn ($sent): bool => $sent instanceof UnbindSatelliteInvocable
        && $sent->getMethod()->value === 'DELETE'
        && $sent->resolveEndpoint() === '/splice/tower/conduits/satellite-invocables/'.AUGMENTATION_CONDUIT.'/unbind');
});

test('a refused bind call is the generic RequestException; its code is on the response', function (string $request, string $fixture, string $code, ?string $reason) {
    $connector = augmentationConnector([$request => augmentationResponse($fixture)]);
    $call = $request === CreateSatelliteInvocable::class
        ? fn () => $connector->satelliteInvocables()->bind('music.separate', AUGMENTATION_ENDPOINT)
        : fn () => $connector->satelliteInvocables()->activate(AUGMENTATION_CONDUIT);

    $thrown = augmentationThrown($call);

    expect($thrown)->toBeInstanceOf(RequestException::class)
        ->and($thrown->getResponse()->status())->toBe(422)
        ->and($thrown->getResponse()->json('code'))->toBe($code)
        ->and($thrown->getResponse()->json('reason'))->toBe($reason);
})->with([
    'bind, capability_not_bindable' => [CreateSatelliteInvocable::class, 'bind-refused-not-bindable', 'capability_not_bindable', null],
    'activate, probe_failed' => [ActivateSatelliteInvocable::class, 'activate-refused-probe-failed', 'probe_failed', 'signature_rejected'],
]);
