<?php

use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Splicewire\Client\Data\IntakeEntity;
use Splicewire\Client\GeneratedConnector;
use Splicewire\Client\Requests\Intake\GetCompleteness;
use Splicewire\Client\Requests\Intake\GetRuns;
use Splicewire\Client\Requests\Intake\ProvisionEntity;
use Splicewire\Client\Requests\Intake\ReassessEntity;
use Splicewire\Client\Requests\Intake\RelaySection;
use Splicewire\Client\Requests\Intake\SubmitSection;

function intakeConnector(array $mock): GeneratedConnector
{
    $connector = new GeneratedConnector;
    // The satellite's tenant service token authenticates the intake surface.
    $connector->withTokenAuth('tenant-token');
    $connector->withMockClient(new MockClient($mock));

    return $connector;
}

test('intake()->provisionEntity provisions a durable Entity and returns a typed record', function () {
    $connector = intakeConnector([
        ProvisionEntity::class => MockResponse::make([
            'data' => [
                'id' => 'ent_1',
                'name' => 'Acme LLC',
                'definition_ref' => 'merchant.v1',
                'silo_id' => 'silo_1',
            ],
        ], 201),
    ]);

    $entity = $connector->intake()->provisionEntity('Acme LLC', 'merchant.v1');

    expect($entity)->toBeInstanceOf(IntakeEntity::class)
        ->and($entity->id)->toBe('ent_1')
        ->and($entity->name)->toBe('Acme LLC')
        ->and($entity->definitionRef)->toBe('merchant.v1')
        ->and($entity->siloId)->toBe('silo_1');

    $connector->getMockClient()->assertSent(function ($request): bool {
        return $request instanceof ProvisionEntity
            && $request->resolveEndpoint() === '/api/v1/intake/entities'
            && $request->body()->all() === ['name' => 'Acme LLC', 'definition_ref' => 'merchant.v1'];
    });

    expect($connector->getMockClient()->getLastPendingRequest()->headers()->get('Authorization'))
        ->toBe('Bearer tenant-token');
});

test('intake()->submitSection posts fields to the entity+section path', function () {
    $connector = intakeConnector([
        SubmitSection::class => MockResponse::make(['submission_id' => 'sub_1'], 201),
    ]);

    $response = $connector->intake()->submitSection('ent_1', 'ownership', ['owner' => 'Jane']);

    expect($response->json('submission_id'))->toBe('sub_1');

    $connector->getMockClient()->assertSent(function ($request): bool {
        return $request instanceof SubmitSection
            && $request->resolveEndpoint() === '/api/v1/intake/entities/ent_1/sections/ownership'
            && $request->body()->all() === ['fields' => ['owner' => 'Jane']];
    });
});

test('intake()->completeness reads the completeness report', function () {
    $connector = intakeConnector([
        GetCompleteness::class => MockResponse::make([
            'sections' => ['ownership' => 'satisfied', 'banking' => 'missing'],
        ], 200),
    ]);

    $report = $connector->intake()->completeness('ent_1');

    expect($report)->toBe(['sections' => ['ownership' => 'satisfied', 'banking' => 'missing']]);

    $connector->getMockClient()->assertSent(fn ($request): bool => $request instanceof GetCompleteness
        && $request->resolveEndpoint() === '/api/v1/intake/entities/ent_1/completeness');
});

test('intake()->runs returns the lifecycle timeline rows', function () {
    $connector = intakeConnector([
        GetRuns::class => MockResponse::make([
            'data' => [
                ['id' => 'run_2', 'status' => 'complete'],
                ['id' => 'run_1', 'status' => 'complete'],
            ],
        ], 200),
    ]);

    $runs = $connector->intake()->runs('ent_1');

    expect($runs)->toHaveCount(2)
        ->and($runs[0]['id'])->toBe('run_2');

    $connector->getMockClient()->assertSent(fn ($request): bool => $request instanceof GetRuns
        && $request->resolveEndpoint() === '/api/v1/intake/entities/ent_1/runs');
});

test('intake()->reassess dispatches a re-run and returns the accepted body', function () {
    $connector = intakeConnector([
        ReassessEntity::class => MockResponse::make(['entity_id' => 'ent_1', 'latest_run_id' => 'run_3'], 202),
    ]);

    $body = $connector->intake()->reassess('ent_1');

    expect($body)->toBe(['entity_id' => 'ent_1', 'latest_run_id' => 'run_3']);

    $connector->getMockClient()->assertSent(fn ($request): bool => $request instanceof ReassessEntity
        && $request->resolveEndpoint() === '/api/v1/intake/entities/ent_1/reassess');
});

test('intake()->relaySection posts to central relay authenticated by the central token, not the tenant bearer', function () {
    $connector = intakeConnector([
        RelaySection::class => MockResponse::make(['ok' => true, 'submission_id' => 'sub_9'], 201),
    ]);

    $payload = [
        'tenant' => 'acme',
        'entity_id' => 'ent_1',
        'section' => 'ownership',
        'payload' => ['owner' => 'Jane'],
        'origin' => 'standwell',
    ];

    $response = $connector->intake()->relaySection($payload, 'central-secret');

    expect($response->json('ok'))->toBeTrue();

    $connector->getMockClient()->assertSent(function ($request) use ($payload): bool {
        return $request instanceof RelaySection
            && $request->resolveEndpoint() === '/api/schema-forms/relay-section'
            && $request->body()->all() === $payload;
    });

    // The distinct auth context: the relay rides the central M2M token, overriding the connector's
    // tenant bearer.
    expect($connector->getMockClient()->getLastPendingRequest()->headers()->get('Authorization'))
        ->toBe('Bearer central-secret');
});
