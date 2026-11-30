<?php

use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Splicewire\Client\Data\IntakeEntity;
use Splicewire\Client\GeneratedConnector;
use Splicewire\Client\Requests\Intake\CompletenessEntity;
use Splicewire\Client\Requests\Intake\CreateEntity;
use Splicewire\Client\Requests\Intake\CreateGuestToken;
use Splicewire\Client\Requests\Intake\DefinitionEntity;
use Splicewire\Client\Requests\Intake\ListRun;
use Splicewire\Client\Requests\Intake\ReassessEntity;
use Splicewire\Client\Requests\Intake\UpdateSection;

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
        CreateEntity::class => MockResponse::make([
            'data' => [
                'id' => 'ent_1',
                'name' => 'Acme LLC',
                'definitionRef' => 'merchant.v1',
                'siloId' => 'silo_1',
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
        return $request instanceof CreateEntity
            && $request->resolveEndpoint() === '/splice/tower/intake/entities'
            && $request->body()->all() === ['name' => 'Acme LLC', 'definitionRef' => 'merchant.v1'];
    });

    expect($connector->getMockClient()->getLastPendingRequest()->headers()->get('Authorization'))
        ->toBe('Bearer tenant-token');
});

test('intake()->submitSection posts fields to the entity+section path', function () {
    $connector = intakeConnector([
        UpdateSection::class => MockResponse::make(['submissionId' => 'sub_1'], 201),
    ]);

    $response = $connector->intake()->submitSection('ent_1', 'ownership', ['owner' => 'Jane']);

    expect($response->json('submissionId'))->toBe('sub_1');

    $connector->getMockClient()->assertSent(function ($request): bool {
        return $request instanceof UpdateSection
            && $request->resolveEndpoint() === '/api/v1/intake/entities/ent_1/sections/ownership'
            && $request->body()->all() === ['fields' => ['owner' => 'Jane']];
    });
});

test('intake()->completeness reads the completeness report', function () {
    $connector = intakeConnector([
        CompletenessEntity::class => MockResponse::make([
            'sections' => ['ownership' => 'satisfied', 'banking' => 'missing'],
        ], 200),
    ]);

    $report = $connector->intake()->completeness('ent_1');

    expect($report)->toBe(['sections' => ['ownership' => 'satisfied', 'banking' => 'missing']]);

    $connector->getMockClient()->assertSent(fn ($request): bool => $request instanceof CompletenessEntity
        && $request->resolveEndpoint() === '/splice/tower/intake/entities/ent_1/completeness');
});

test('intake()->runs returns the lifecycle timeline rows', function () {
    $connector = intakeConnector([
        ListRun::class => MockResponse::make([
            'data' => [
                ['id' => 'run_2', 'status' => 'complete'],
                ['id' => 'run_1', 'status' => 'complete'],
            ],
        ], 200),
    ]);

    $runs = $connector->intake()->runs('ent_1');

    expect($runs)->toHaveCount(2)
        ->and($runs[0]['id'])->toBe('run_2');

    $connector->getMockClient()->assertSent(fn ($request): bool => $request instanceof ListRun
        && $request->resolveEndpoint() === '/splice/tower/intake/entities/ent_1/runs');
});

test('intake()->reassess dispatches a re-run and returns the accepted body', function () {
    $connector = intakeConnector([
        ReassessEntity::class => MockResponse::make(['entityId' => 'ent_1', 'latestRunId' => 'run_3'], 202),
    ]);

    $body = $connector->intake()->reassess('ent_1');

    expect($body)->toBe(['entityId' => 'ent_1', 'latestRunId' => 'run_3']);

    $connector->getMockClient()->assertSent(fn ($request): bool => $request instanceof ReassessEntity
        && $request->resolveEndpoint() === '/splice/tower/intake/entities/ent_1/reassess');
});

// beam-facade ticket 71 retired `relaySection` and the central shared-secret door behind it. The
// intake surface is single-auth now: every request rides the connector's tenant bearer, which is
// what this asserts by construction — a second auth context would have to reappear as a new test.
test('the whole intake surface rides one auth context: the connector tenant bearer', function () {
    $connector = intakeConnector([
        UpdateSection::class => MockResponse::make(['submissionId' => 'sub_9'], 201),
    ]);

    $connector->intake()->submitSection('ent_1', 'ownership', ['owner' => 'Jane']);

    expect($connector->getMockClient()->getLastPendingRequest()->headers()->get('Authorization'))
        ->toBe('Bearer tenant-token');

    expect(class_exists('Splicewire\\Client\\Requests\\Intake\\RelaySection'))->toBeFalse();
    expect(method_exists(Splicewire\Client\Resource\Intake::class, 'relaySection'))->toBeFalse();
});

// entity-management-ux 08 — the section-scoped SHARE link. `issueSectionLink` deliberately breaks
// the permissive contract its siblings keep (`is_array($body) ? $body : []`), because an issuance
// is a write whose whole product is the string it returns: a refusal collapsing to an empty record
// would be shown to an operator as a link. These three assert the discrimination, not the happy path.
test('intake()->issueSectionLink mints a link narrowed to one section, naming no grant of its own', function () {
    $connector = intakeConnector([
        CreateGuestToken::class => MockResponse::make([
            'data' => [
                'id' => 'gt_1',
                'token' => 'tok_abc',
                'url' => 'https://app.splicewire.test/t/tok_abc',
                'scope' => 'entity:intake:ent_1:tax-posture',
                'role' => 'submitter',
            ],
        ], 201),
    ]);

    $link = $connector->intake()->issueSectionLink('ent_1', 'tax-posture', 'For our CPA');

    expect($link['token'])->toBe('tok_abc')
        ->and($link['scope'])->toBe('entity:intake:ent_1:tax-posture');

    $connector->getMockClient()->assertSent(function ($request): bool {
        $body = $request->body()->all();

        // The subject is in the PATH and the grant is derived from it server-side — a `scope` or a
        // `role` in the body would be the client naming its own authority.
        return $request instanceof CreateGuestToken
            && $request->resolveEndpoint() === '/splice/tower/intake/entities/ent_1/guest-tokens'
            && $body['section'] === 'tax-posture'
            && $body['label'] === 'For our CPA'
            && ! array_key_exists('scope', $body)
            && ! array_key_exists('role', $body);
    });
});

test('intake()->issueSectionLink throws on a refused mint instead of returning an empty record', function () {
    $connector = intakeConnector([
        CreateGuestToken::class => MockResponse::make(['message' => 'This action is unauthorized.'], 403),
    ]);

    expect(fn () => $connector->intake()->issueSectionLink('ent_1', 'tax-posture'))
        ->toThrow(Saloon\Exceptions\Request\Statuses\ForbiddenException::class);
});

test('intake()->issueSectionLink throws on a 201 that carries no token', function () {
    $connector = intakeConnector([
        CreateGuestToken::class => MockResponse::make(['data' => ['id' => 'gt_1']], 201),
    ]);

    expect(fn () => $connector->intake()->issueSectionLink('ent_1', 'tax-posture'))
        ->toThrow(RuntimeException::class, 'did not return an issued guest link');
});

/*
 * entity-management-build 11 (PL-10): re-point an entity's composed definition. The flagship pins the route to the
 * string in the Intake domain (splicewire/splicewire-app tests/Boot/SdkIntakeRedefineRouteContractTest.php).
 */
test('intake()->redefine posts the new definition ref and returns the re-pointed record', function () {
    $record = [
        'id' => 'ent_1',
        'name' => 'Acme LLC',
        'definitionRef' => 'https://acme.app.splicewire.com/schemas/entity-management/llc-tn-foreign-tx',
        'siloId' => 'silo_1',
    ];
    $connector = intakeConnector([
        DefinitionEntity::class => MockResponse::make(['data' => $record], 200),
    ]);

    $entity = $connector->intake()->redefine('ent_1', $record['definitionRef']);

    // The typed view is the provision adapter; its field mapping is the composition spine's.
    expect($entity)->toBeInstanceOf(IntakeEntity::class)
        ->and($entity->id)->toBe('ent_1')
        ->and($entity->name)->toBe('Acme LLC')
        ->and($connector->intake()->redefineResponse('ent_1', $record['definitionRef'])->json('data'))->toBe($record);

    $connector->getMockClient()->assertSent(function ($request) use ($record): bool {
        return $request instanceof DefinitionEntity
            && $request->getMethod()->value === 'POST'
            && $request->resolveEndpoint() === '/splice/tower/intake/entities/ent_1/definition'
            && $request->body()->all() === ['definitionRef' => $record['definitionRef']];
    });
});

test('intake()->redefine throws on a refused re-point instead of returning an empty record', function (int $status, string $exception) {
    $connector = intakeConnector([
        DefinitionEntity::class => MockResponse::make(['message' => 'refused'], $status),
    ]);

    expect(fn () => $connector->intake()->redefine('ent_1', 'https://acme.app.splicewire.com/schemas/entity-management/unknown'))
        ->toThrow($exception);
})->with([
    'unknown definition' => [422, Saloon\Exceptions\Request\Statuses\UnprocessableEntityException::class],
    'no update on the entity' => [403, Saloon\Exceptions\Request\Statuses\ForbiddenException::class],
    'no session' => [401, Saloon\Exceptions\Request\Statuses\UnauthorizedException::class],
]);
