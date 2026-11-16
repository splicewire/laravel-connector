<?php

use Saloon\Exceptions\Request\Statuses\ForbiddenException;
use Saloon\Exceptions\Request\Statuses\NotFoundException;
use Saloon\Exceptions\Request\Statuses\UnprocessableEntityException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\Request;
use Splicewire\Client\GeneratedConnector;
use Splicewire\Client\Requests\SectionRevisions\GetEntitySectionRevision;
use Splicewire\Client\Requests\SectionRevisions\ListEntitySectionRevision;

/*
 * entity-management-build 19 (PL-08): the SectionRevisions domain, an entity's section revision ledger (newest first,
 * each revision's own values, who submitted it). The typed views are checked JSON projections of tower's
 * EntitySectionRevisionData; no package the connector depends on declares that class. The list is read for one entity:
 * the platform refuses it without `filter[entityId]`.
 */

const REVISION_ENTITY = '3e7a9c1b-5d2f-4a6e-8b0c-1f2e3d4c5b6a';
const REVISION_ID = '7b1d3f5a-9c2e-4b6d-8f0a-2c4e6a8b0d1f';
const REVISION_LINK = '5c9e1a3b-7d2f-4e6a-9b0c-3d5f7a9c1e2b';

function revisionConnector(array $mock): GeneratedConnector
{
    $connector = new GeneratedConnector;
    $connector->withTokenAuth('tenant-token');
    $connector->withMockClient(new MockClient($mock));

    return $connector;
}

function sectionRevision(array $overrides = []): array
{
    return array_merge([
        'id' => REVISION_ID,
        'entityId' => REVISION_ENTITY,
        'section' => 'ownership',
        'values' => ['holders' => [['name' => 'Ada', 'percent' => 60, 'effectiveSince' => '2026-03-01']]],
        'submittedAt' => '2026-11-03T10:00:00+00:00',
        'submittedByKind' => 'service',
        'guestLinkId' => null,
    ], $overrides);
}

/*
 * The contract the flagship pins to its route table (splicewire/splicewire-app
 * tests/Boot/SdkSectionRevisionRouteContractTest.php registers exactly these strings as the domain).
 */
dataset('section-revisions requests', [
    'entity-section-revisions.index' => [fn (): Request => new ListEntitySectionRevision, 'GET', '/api/v1/entity-section-revisions'],
    'entity-section-revisions.show' => [fn (): Request => new GetEntitySectionRevision('r1'), 'GET', '/api/v1/entity-section-revisions/r1'],
]);

test('each SectionRevisions request sends the method and path of its flagship route', function (Closure $make, string $method, string $endpoint) {
    $request = $make();

    expect($request->getMethod()->value)->toBe($method)
        ->and($request->resolveEndpoint())->toBe($endpoint)
        ->and($request->headers()->get('Authorization'))->toBeNull()
        ->and($request->getAuthenticator())->toBeNull();
})->with('section-revisions requests');

test('list sends the entity and section facets and returns the revisions newest first', function () {
    $connector = revisionConnector([
        ListEntitySectionRevision::class => MockResponse::make(['data' => [
            sectionRevision(['id' => 'r3', 'submittedByKind' => 'guest_link', 'guestLinkId' => REVISION_LINK]),
            sectionRevision(),
        ]], 200),
    ]);

    $revisions = $connector->sectionRevisions()->list(filter: ['entityId' => REVISION_ENTITY, 'section' => 'ownership']);

    expect(array_column($revisions, 'id'))->toBe(['r3', REVISION_ID])
        ->and($revisions[0])->toMatchArray(['submittedByKind' => 'guest_link', 'guestLinkId' => REVISION_LINK])
        ->and($revisions[1])->toMatchArray(['submittedByKind' => 'service', 'guestLinkId' => null])
        ->and($revisions[1]['values']['holders'][0]['effectiveSince'])->toBe('2026-03-01');

    $sent = $connector->getMockClient()->getLastPendingRequest();
    expect($sent->getRequest())->toBeInstanceOf(ListEntitySectionRevision::class)
        ->and($sent->query()->all())->toBe(['filter[entityId]' => REVISION_ENTITY, 'filter[section]' => 'ownership'])
        ->and($sent->headers()->get('Authorization'))->toBe('Bearer tenant-token');
});

test('show returns one revision with the values it was submitted with', function () {
    $connector = revisionConnector([GetEntitySectionRevision::class => MockResponse::make(['data' => sectionRevision()], 200)]);

    $revision = $connector->sectionRevisions()->show(REVISION_ID);

    expect($revision['entityId'])->toBe(REVISION_ENTITY)
        ->and($revision['values']['holders'][0]['percent'])->toBe(60);
    expect($connector->getMockClient()->getLastPendingRequest()->getUrl())
        ->toEndWith('/api/v1/entity-section-revisions/'.REVISION_ID);
});

test('the raw responses keep every status', function () {
    $connector = revisionConnector([
        ListEntitySectionRevision::class => MockResponse::make(['message' => 'refused', 'errors' => ['filter.entityId' => ['required']]], 422),
    ]);

    expect($connector->sectionRevisions()->listResponse()->status())->toBe(422);
});

test('a typed SectionRevisions view throws on a non-2xx answer', function (string $request, int $status, Closure $call, string $exception) {
    $connector = revisionConnector([$request => MockResponse::make(['message' => 'refused'], $status)]);

    expect(fn () => $call($connector->sectionRevisions()))->toThrow($exception);
})->with([
    'list without entityId 422' => [ListEntitySectionRevision::class, 422, fn ($r) => $r->list(), UnprocessableEntityException::class],
    'list 403' => [ListEntitySectionRevision::class, 403, fn ($r) => $r->list(filter: ['entityId' => 'e1']), ForbiddenException::class],
    'show 404' => [GetEntitySectionRevision::class, 404, fn ($r) => $r->show('r1'), NotFoundException::class],
    'show 403' => [GetEntitySectionRevision::class, 403, fn ($r) => $r->show('r1'), ForbiddenException::class],
]);

test('show refuses an answer missing its identity', function (array $body) {
    $connector = revisionConnector([GetEntitySectionRevision::class => MockResponse::make($body, 200)]);

    expect(fn () => $connector->sectionRevisions()->show('r1'))->toThrow(UnexpectedValueException::class);
})->with([
    'no data' => [[]],
    'no id' => [['data' => sectionRevision(['id' => ''])]],
    'no entityId' => [['data' => sectionRevision(['entityId' => null])]],
]);
