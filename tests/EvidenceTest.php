<?php

use Saloon\Exceptions\Request\Statuses\ForbiddenException;
use Saloon\Exceptions\Request\Statuses\InternalServerErrorException;
use Saloon\Exceptions\Request\Statuses\UnprocessableEntityException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\Request;
use Splicewire\Client\GeneratedConnector;
use Splicewire\Client\Requests\Evidence\CreateEntityEvidence;
use Splicewire\Client\Requests\Evidence\ListEntityEvidence;

/*
 * entity-management-build 18 (PL-07): the Evidence domain, an entity's evidence records with one typed payload per
 * category (receipt, registryObservation, document). The typed views are checked JSON projections of tower's
 * EntityEvidenceData; no package the connector depends on declares that class. Create takes any category but
 * filing_receipt (the platform refuses that, 422; receipts arrive through record-receipt).
 */

const EVIDENCE_ENTITY = '3e7a9c1b-5d2f-4a6e-8b0c-1f2e3d4c5b6a';
const EVIDENCE_ID = 'ent-7b1d3f5a-9c2e-4b6d-8f0a-2c4e6a8b0d1f';

function evidenceConnector(array $mock): GeneratedConnector
{
    $connector = new GeneratedConnector;
    $connector->withTokenAuth('tenant-token');
    $connector->withMockClient(new MockClient($mock));

    return $connector;
}

function evidenceRecord(array $overrides = []): array
{
    $registration = EVIDENCE_ENTITY.':TN:foreign_qualification';

    return array_merge([
        'id' => EVIDENCE_ID,
        'entityId' => EVIDENCE_ENTITY,
        'registrationId' => $registration,
        'associationKey' => "registration:{$registration}",
        'category' => 'registry_observation',
        'title' => 'TN Secretary of State status',
        'reference' => 'TN SOS control 001234567',
        'jurisdiction' => 'TN',
        'effectiveDate' => null,
        'validFrom' => '2026-11-01',
        'validUntil' => '2027-11-01',
        'recordedAt' => '2026-11-16T10:00:00+00:00',
        'freshness' => 'current',
        'provenanceTier' => 1,
        'mediaId' => null,
        'note' => null,
        'receipt' => null,
        'registryObservation' => [
            'status' => 'confirmed',
            'observedAt' => '2026-11-01',
            'source' => 'TN Secretary of State business search',
            'sourceUrl' => null,
            'sourceStatus' => 'unverified',
        ],
        'document' => null,
    ], $overrides);
}

/*
 * The contract the flagship pins to its route table (splicewire/splicewire-app
 * tests/Boot/SdkEntityEvidenceRouteContractTest.php registers exactly these strings as the domain).
 */
dataset('evidence requests', [
    'entity-evidence.index' => [fn (): Request => new ListEntityEvidence, 'GET', '/api/v1/entity-evidence'],
    'entity-evidence.store' => [fn (): Request => new CreateEntityEvidence(EVIDENCE_ENTITY, 'tax_receipt', 'Receipt', 'federal', 'IRS 2025'), 'POST', '/api/v1/entity-evidence'],
]);

test('each Evidence request sends the method and path of its flagship route', function (Closure $make, string $method, string $endpoint) {
    $request = $make();

    expect($request->getMethod()->value)->toBe($method)
        ->and($request->resolveEndpoint())->toBe($endpoint)
        ->and($request->headers()->get('Authorization'))->toBeNull()
        ->and($request->getAuthenticator())->toBeNull();
})->with('evidence requests');

test('list sends the entity and category facets and returns the records with their typed payloads', function () {
    $connector = evidenceConnector([
        ListEntityEvidence::class => MockResponse::make(['data' => [
            evidenceRecord(),
            evidenceRecord(['id' => 'ent-2', 'category' => 'registry_observation', 'freshness' => 'stale']),
        ]], 200),
    ]);

    $records = $connector->evidence()->list(filter: ['entityId' => EVIDENCE_ENTITY, 'category' => 'registry_observation']);

    expect(array_column($records, 'id'))->toBe([EVIDENCE_ID, 'ent-2'])
        ->and($records[0]['registryObservation']['status'])->toBe('confirmed')
        ->and($records[0]['receipt'])->toBeNull()
        ->and($records[1]['freshness'])->toBe('stale');

    $sent = $connector->getMockClient()->getLastPendingRequest();
    expect($sent->getRequest())->toBeInstanceOf(ListEntityEvidence::class)
        ->and($sent->query()->all())->toBe(['filter[entityId]' => EVIDENCE_ENTITY, 'filter[category]' => 'registry_observation'])
        ->and($sent->headers()->get('Authorization'))->toBe('Bearer tenant-token');
});

test('create posts the record, its registration and its observation, and returns the stored record', function () {
    $connector = evidenceConnector([CreateEntityEvidence::class => MockResponse::make(['data' => evidenceRecord()], 201)]);
    $observation = ['status' => 'confirmed', 'observedAt' => '2026-11-01', 'source' => 'TN Secretary of State business search', 'sourceStatus' => 'unverified'];

    $record = $connector->evidence()->create(
        entityId: EVIDENCE_ENTITY,
        category: 'registry_observation',
        title: 'TN Secretary of State status',
        jurisdiction: 'TN',
        reference: 'TN SOS control 001234567',
        registrationId: EVIDENCE_ENTITY.':TN:foreign_qualification',
        validUntil: '2027-11-01',
        registryObservation: $observation,
    );

    expect($record['id'])->toBe(EVIDENCE_ID)
        ->and($record['associationKey'])->toBe('registration:'.EVIDENCE_ENTITY.':TN:foreign_qualification');

    $sent = $connector->getMockClient()->getLastPendingRequest();
    expect($sent->getRequest())->toBeInstanceOf(CreateEntityEvidence::class)
        ->and($sent->body()->all())->toMatchArray([
            'entityId' => EVIDENCE_ENTITY,
            'category' => 'registry_observation',
            'registrationId' => EVIDENCE_ENTITY.':TN:foreign_qualification',
            'validUntil' => '2027-11-01',
            'registryObservation' => $observation,
            'note' => null,
        ])
        ->and($sent->headers()->get('Authorization'))->toBe('Bearer tenant-token');
});

test('the raw responses keep every status', function () {
    $connector = evidenceConnector([
        CreateEntityEvidence::class => MockResponse::make(['message' => 'refused', 'errors' => ['category' => ['filing receipts are recorded through record-receipt']]], 422),
    ]);

    expect($connector->evidence()->createResponse(EVIDENCE_ENTITY, 'filing_receipt', 'R', 'TX', 'R-1')->status())->toBe(422);
});

test('a typed Evidence view throws on a non-2xx answer', function (string $request, int $status, Closure $call, string $exception) {
    $connector = evidenceConnector([$request => MockResponse::make(['message' => 'refused'], $status)]);

    expect(fn () => $call($connector->evidence()))->toThrow($exception);
})->with([
    'list 403' => [ListEntityEvidence::class, 403, fn ($r) => $r->list(filter: ['entityId' => 'e1']), ForbiddenException::class],
    'list 500' => [ListEntityEvidence::class, 500, fn ($r) => $r->list(), InternalServerErrorException::class],
    'create filing_receipt 422' => [CreateEntityEvidence::class, 422, fn ($r) => $r->create(EVIDENCE_ENTITY, 'filing_receipt', 'R', 'TX', 'R-1'), UnprocessableEntityException::class],
    'create 403' => [CreateEntityEvidence::class, 403, fn ($r) => $r->create(EVIDENCE_ENTITY, 'tax_receipt', 'R', 'federal', 'R-1'), ForbiddenException::class],
]);

test('create refuses an answer missing its identity', function (array $body) {
    $connector = evidenceConnector([CreateEntityEvidence::class => MockResponse::make($body, 201)]);

    expect(fn () => $connector->evidence()->create(EVIDENCE_ENTITY, 'tax_receipt', 'R', 'federal', 'R-1'))->toThrow(UnexpectedValueException::class);
})->with([
    'no data' => [[]],
    'no id' => [['data' => evidenceRecord(['id' => ''])]],
    'no category' => [['data' => evidenceRecord(['category' => null])]],
]);
