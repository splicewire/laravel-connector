<?php

use Saloon\Exceptions\Request\Statuses\ForbiddenException;
use Saloon\Exceptions\Request\Statuses\InternalServerErrorException;
use Saloon\Exceptions\Request\Statuses\NotFoundException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\Request;
use Splicewire\Client\GeneratedConnector;
use Splicewire\Client\Requests\Registrations\GetEntityRegistration;
use Splicewire\Client\Requests\Registrations\ListEntityRegistration;

/*
 * entity-management-build 16 (PL-01): the Registrations domain. An entity's jurisdiction registrations, each with a
 * standing derived at read time (good_standing | at_risk | not_in_good_standing | unknown; unknown with no current
 * registry observation), its reasons, next obligation and open-question count. Read-only. The typed views are checked
 * JSON projections of tower's EntityRegistrationData; no package the connector depends on declares that class.
 */

const REGISTRATION_ENTITY = '3e7a9c1b-5d2f-4a6e-8b0c-1f2e3d4c5b6a';
const REGISTRATION_ID = REGISTRATION_ENTITY.':TN:domestic';

function registrationsConnector(array $mock): GeneratedConnector
{
    $connector = new GeneratedConnector;
    $connector->withTokenAuth('tenant-token');
    $connector->withMockClient(new MockClient($mock));

    return $connector;
}

function registrationRecord(array $overrides = []): array
{
    return array_merge([
        'id' => REGISTRATION_ID,
        'entityId' => REGISTRATION_ENTITY,
        'jurisdiction' => 'TN',
        'registrationType' => 'domestic',
        'fileNumber' => '001234567',
        'authority' => 'Tennessee Secretary of State',
        'effectiveDate' => '2019-03-04',
        'agentName' => 'Jane Agent',
        'agentAddress' => '1 Commerce St, Nashville, TN',
        'agentConfirmation' => 'confirmed',
        'standing' => 'unknown',
        'standingReasons' => [[
            'kind' => 'no_registry_evidence',
            'standing' => 'unknown',
            'obligationId' => null,
            'ruleKey' => 'EGOV-GOODSTANDING-0001',
            'citation' => 'State Secretary-of-State good-standing / certificate-of-existence rules',
            'summary' => 'No registry observation is recorded for this registration, so its standing is not known. Record what the state registry shows.',
            'sourceStatus' => 'unverified',
        ]],
        'registryObservation' => null,
        'nextObligation' => [
            'obligationId' => REGISTRATION_ID.':TN-ANN-0001:2027',
            'title' => 'Llc Annual Report Member Scaled Fee',
            'dueDate' => '2027-04-01',
            'citation' => 'T.C.A. § 48-249-1017',
            'sourceStatus' => 'unverified',
        ],
        'openQuestionCount' => 2,
    ], $overrides);
}

/*
 * The contract the flagship pins to its route table (splicewire/splicewire-app
 * tests/Boot/SdkEntityRegistrationsRouteContractTest.php registers exactly these strings as the domain).
 */
dataset('registrations requests', [
    'entity-registrations.index' => [fn (): Request => new ListEntityRegistration, 'GET', '/api/v1/entity-registrations'],
    'entity-registrations.show' => [fn (): Request => new GetEntityRegistration(REGISTRATION_ID), 'GET', '/api/v1/entity-registrations/'.REGISTRATION_ID],
]);

test('each Registrations request sends the method and path of its flagship route', function (Closure $make, string $method, string $endpoint) {
    $request = $make();

    expect($request->getMethod()->value)->toBe($method)
        ->and($request->resolveEndpoint())->toBe($endpoint)
        ->and($request->headers()->get('Authorization'))->toBeNull()
        ->and($request->getAuthenticator())->toBeNull();
})->with('registrations requests');

test('list sends several entities in one entityId facet and returns the rows with their standing', function () {
    $other = '8c1d2e3f-4a5b-6c7d-8e9f-0a1b2c3d4e5f';
    $connector = registrationsConnector([
        ListEntityRegistration::class => MockResponse::make(['data' => [
            registrationRecord(),
            registrationRecord(['id' => "{$other}:TX:foreign_qualification", 'entityId' => $other, 'jurisdiction' => 'TX', 'registrationType' => 'foreign_qualification', 'standing' => 'not_in_good_standing']),
        ]], 200),
    ]);

    $rows = $connector->registrations()->list(filter: ['entityId' => REGISTRATION_ENTITY.','.$other, 'jurisdiction' => 'TN']);

    expect(array_column($rows, 'entityId'))->toBe([REGISTRATION_ENTITY, $other])
        ->and(array_column($rows, 'standing'))->toBe(['unknown', 'not_in_good_standing'])
        ->and($rows[0]['standingReasons'][0]['kind'])->toBe('no_registry_evidence')
        ->and($rows[0]['openQuestionCount'])->toBe(2);

    $sent = $connector->getMockClient()->getLastPendingRequest();
    expect($sent->getRequest())->toBeInstanceOf(ListEntityRegistration::class)
        ->and($sent->query()->all())->toBe(['filter[entityId]' => REGISTRATION_ENTITY.','.$other, 'filter[jurisdiction]' => 'TN'])
        ->and($sent->headers()->get('Authorization'))->toBe('Bearer tenant-token');
});

test('show returns one registration by its entity × jurisdiction × type id', function () {
    $connector = registrationsConnector([GetEntityRegistration::class => MockResponse::make(['data' => registrationRecord()], 200)]);

    $row = $connector->registrations()->show(REGISTRATION_ID);

    expect($row['id'])->toBe(REGISTRATION_ID)->and($row['standing'])->toBe('unknown');
    expect($connector->getMockClient()->getLastPendingRequest()->getUrl())->toEndWith('/api/v1/entity-registrations/'.REGISTRATION_ID);
});

test('the raw responses keep every status', function () {
    $connector = registrationsConnector([GetEntityRegistration::class => MockResponse::make(['message' => 'Not found'], 404)]);

    expect($connector->registrations()->showResponse(REGISTRATION_ID)->status())->toBe(404);
});

test('a typed Registrations view throws on a non-2xx answer', function (string $request, int $status, Closure $call, string $exception) {
    $connector = registrationsConnector([$request => MockResponse::make(['message' => 'refused'], $status)]);

    expect(fn () => $call($connector->registrations()))->toThrow($exception);
})->with([
    'list 403' => [ListEntityRegistration::class, 403, fn ($r) => $r->list(filter: ['entityId' => REGISTRATION_ENTITY]), ForbiddenException::class],
    'list 500' => [ListEntityRegistration::class, 500, fn ($r) => $r->list(), InternalServerErrorException::class],
    'show 404' => [GetEntityRegistration::class, 404, fn ($r) => $r->show(REGISTRATION_ID), NotFoundException::class],
    'show 403' => [GetEntityRegistration::class, 403, fn ($r) => $r->show(REGISTRATION_ID), ForbiddenException::class],
]);

test('show refuses an answer missing its identity or its standing', function (array $body) {
    $connector = registrationsConnector([GetEntityRegistration::class => MockResponse::make($body, 200)]);

    expect(fn () => $connector->registrations()->show(REGISTRATION_ID))->toThrow(UnexpectedValueException::class);
})->with([
    'no data' => [[]],
    'no id' => [['data' => registrationRecord(['id' => ''])]],
    'no standing' => [['data' => registrationRecord(['standing' => null])]],
]);
