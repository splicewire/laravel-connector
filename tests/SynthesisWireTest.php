<?php

/**
 * Music lift52: HAND-BUILT fixtures, not recorded HTTP. Generated85fa request/resource/Data bytes remain unchanged.
 * Pin the declared51/49 wire:202, one data envelope, no body, fixed admitted key and the exact four states.
 * This connector proof does not establish the platform worker, synthesis, meter or preview journey.
 */

use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response as PsrResponse;
use Illuminate\Cache\ArrayStore;
use Illuminate\Cache\Repository;
use Illuminate\Foundation\Bootstrap\HandleExceptions;
use Orchestra\Testbench\Foundation\Application;
use Saloon\Exceptions\Request\RequestException;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Spatie\LaravelData\Mappers\CamelCaseMapper;
use Spatie\LaravelData\Support\DataConfig;
use Splicewire\Client\Data\SynthesisDispatchData;
use Splicewire\Client\Data\SynthesisRunData;
use Splicewire\Client\Resource\Media;
use Splicewire\Client\SplicewireConnector;
use Splicewire\Composition\Music\Synthesis\SynthesisRunState;

const SYNTHESIS_MEDIA = '01a18c70-2b4e-7d11-9f3a-5c0e8a1b2c3d';
const SYNTHESIS_RUN = SYNTHESIS_MEDIA.'|music.synthesize|frozen-binding-version';
const SYNTHESIS_AUDIO = '01a18c70-2b4e-7d11-9f3a-5c0e8a1b2c3e';

function synthesisWireHost(?string $mapper): void
{
    $app = Application::create(options: ['extra' => ['providers' => [LaravelDataServiceProvider::class], 'dont-discover' => ['*']]]);
    $app['config']->set('data.name_mapping_strategy.input', $mapper);
    $app->forgetInstance(DataConfig::class);
}

function synthesisWireConnector(array $bodies): array
{
    $history = new ArrayObject;
    $connector = new SplicewireConnector('https://tenant.example.test', 'test-token', new Repository(new ArrayStore));
    $stack = $connector->sender()->getHandlerStack();
    $stack->setHandler(new MockHandler(array_map(
        fn (array $item): PsrResponse => new PsrResponse($item[0], ['Content-Type' => 'application/json'], json_encode($item[1], JSON_THROW_ON_ERROR)),
        $bodies,
    )));
    $stack->push(Middleware::history($history));

    return [$connector, $history];
}

function synthesisRunBody(SynthesisRunState $state): array
{
    return ['data' => [
        'run_key' => SYNTHESIS_RUN,
        'state' => $state->value,
        'audio_ref' => $state === SynthesisRunState::Completed ? SYNTHESIS_AUDIO : null,
        'result' => $state === SynthesisRunState::Completed ? [
            'targetUrl' => 'https://tenant.example.test/composite.mp3?signature=fresh',
            'renderSeconds' => 12.5,
            'wallSeconds' => null,
        ] : null,
        'error' => $state === SynthesisRunState::Failed ? 'environment_unavailable: soundfont is unset' : null,
        'at' => $state === SynthesisRunState::None ? null : '2026-10-30T21:02:00+00:00',
    ]];
}

afterEach(function () {
    HandleExceptions::flushState($this);
});

dataset('synthesis input mappers', ['default' => [null], 'flagship' => [CamelCaseMapper::class]]);

test('synthesize sends an empty async202 POST and keeps the admitted key on replay', function (?string $mapper) {
    synthesisWireHost($mapper);
    $body = ['data' => ['queued' => true, 'run_key' => SYNTHESIS_RUN]];
    [$connector, $history] = synthesisWireConnector([[202, $body], [202, $body]]);

    $response = $connector->media()->synthesizeMedium(SYNTHESIS_MEDIA);
    $dispatch = $connector->media()->synthesize(SYNTHESIS_MEDIA);

    expect($response->status())->toBe(202)
        ->and($response->json())->toBe($body)
        ->and($dispatch)->toBeInstanceOf(SynthesisDispatchData::class)
        ->and($dispatch->queued)->toBeTrue()
        ->and($dispatch->runKey)->toBe(SYNTHESIS_RUN)
        ->and($history)->toHaveCount(2);
    foreach ($history as $exchange) {
        $request = $exchange['request'];
        parse_str($request->getUri()->getQuery(), $query);
        expect($request->getMethod())->toBe('POST')
            ->and($request->getUri()->getPath())->toBe('/api/v1/media/'.SYNTHESIS_MEDIA.'/synthesize')
            ->and($query)->toBe(['async' => '1'])
            ->and((string) $request->getBody())->toBe('');
    }
    foreach (['synthesize', 'synthesizeMedium'] as $method) {
        expect(array_map(fn (ReflectionParameter $p): string => $p->getName(), (new ReflectionMethod(Media::class, $method))->getParameters()))->toBe(['id']);
    }
})->with('synthesis input mappers');

test('synthesis reads each declared state with only the exact admitted key and exact nested names', function (?string $mapper, SynthesisRunState $state) {
    synthesisWireHost($mapper);
    $body = synthesisRunBody($state);
    [$connector, $history] = synthesisWireConnector([[200, $body]]);

    $run = $connector->media()->synthesis(SYNTHESIS_MEDIA, runKey: SYNTHESIS_RUN);

    expect($run)->toBeInstanceOf(SynthesisRunData::class)
        ->and($run->state)->toBe($state)
        ->and($run->runKey)->toBe(SYNTHESIS_RUN)
        ->and($run->audioRef)->toBe($body['data']['audio_ref'])
        ->and($run->error)->toBe($body['data']['error'])
        ->and($run->at)->toBe($body['data']['at'])
        ->and($history)->toHaveCount(1);
    $request = $history[0]['request'];
    parse_str($request->getUri()->getQuery(), $query);
    expect($request->getMethod())->toBe('GET')
        ->and($request->getUri()->getPath())->toBe('/api/v1/media/'.SYNTHESIS_MEDIA.'/synthesis')
        ->and($query)->toBe(['run_key' => SYNTHESIS_RUN])
        ->and((string) $request->getBody())->toBe('');
    if ($state === SynthesisRunState::Completed) {
        expect($run->result->targetUrl)->toBe($body['data']['result']['targetUrl'])
            ->and($run->result->renderSeconds)->toBe(12.5)
            ->and($run->result->wallSeconds)->toBeNull();
    } else {
        expect($run->result)->toBeNull();
    }
})->with('synthesis input mappers')->with(SynthesisRunState::cases());

test('synthesis does not swallow an authorization refusal or issue another request', function () {
    synthesisWireHost(CamelCaseMapper::class);
    [$connector, $history] = synthesisWireConnector([[403, ['message' => 'Forbidden.']]]);
    expect(fn () => $connector->media()->synthesis(SYNTHESIS_MEDIA, runKey: SYNTHESIS_RUN))->toThrow(RequestException::class);
    expect($history)->toHaveCount(1);
});
