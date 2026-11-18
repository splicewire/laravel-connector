<?php

use Saloon\Exceptions\Request\Statuses\ForbiddenException;
use Saloon\Exceptions\Request\Statuses\InternalServerErrorException;
use Saloon\Exceptions\Request\Statuses\NotFoundException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\Request;
use Splicewire\Client\GeneratedConnector;
use Splicewire\Client\Requests\Assessments\GetEntityAssessment;
use Splicewire\Client\Requests\Assessments\ListEntityAssessment;

/*
 * entity-management-build 17 (PL-06): the Assessments domain. An entity's checks, one per run on its timeline, newest
 * first: the run's status (queued | running | complete | failed | paused; only complete means finished), why it ran
 * (section_updated with the section key, manual; unknown for runs recorded before triggers were), and once complete the
 * obligation and open-question counts and what changed against the previous complete check. Read-only. The typed views
 * are checked JSON projections of tower's EntityAssessmentData; no package the connector depends on declares that class.
 */

const ASSESSMENT_ENTITY = '3e7a9c1b-5d2f-4a6e-8b0c-1f2e3d4c5b6a';
const ASSESSMENT_ID = '9f0e1d2c-3b4a-5968-8776-655443322110';

function assessmentsConnector(array $mock): GeneratedConnector
{
    $connector = new GeneratedConnector;
    $connector->withTokenAuth('tenant-token');
    $connector->withMockClient(new MockClient($mock));

    return $connector;
}

function assessmentRecord(array $overrides = []): array
{
    return array_merge([
        'id' => ASSESSMENT_ID,
        'entityId' => ASSESSMENT_ENTITY,
        'status' => 'complete',
        'triggerKind' => 'section_updated',
        'triggerSectionKey' => 'tn_annual_report',
        'triggerActor' => 'guest',
        'triggerSummary' => 'Tn annual report updated by a guest',
        'startedAt' => '2026-11-16T12:01:00+00:00',
        'completedAt' => '2026-11-16T12:01:00+00:00',
        'obligationCount' => 6,
        'openQuestionCount' => 3,
        'changes' => [
            ['obligationKey' => ASSESSMENT_ENTITY.':TN:domestic:TN-ANN-0001:2027', 'title' => 'Llc Annual Report Member Scaled Fee', 'change' => 'amount_changed', 'note' => '$400.00 (was Not yet determined)'],
            ['obligationKey' => ASSESSMENT_ENTITY.':TN:domestic:TN-ANN-0001:2027', 'title' => 'Llc Annual Report Member Scaled Fee', 'change' => 'unblocked', 'note' => 'Its open questions are answered'],
        ],
    ], $overrides);
}

/*
 * The contract the flagship pins to its route table (splicewire/splicewire-app
 * tests/Boot/SdkEntityAssessmentsRouteContractTest.php registers exactly these strings as the domain).
 */
dataset('assessments requests', [
    'entity-assessments.index' => [fn (): Request => new ListEntityAssessment, 'GET', '/api/v1/entity-assessments'],
    'entity-assessments.show' => [fn (): Request => new GetEntityAssessment(ASSESSMENT_ID), 'GET', '/api/v1/entity-assessments/'.ASSESSMENT_ID],
]);

test('each Assessments request sends the method and path of its flagship route', function (Closure $make, string $method, string $endpoint) {
    $request = $make();

    expect($request->getMethod()->value)->toBe($method)
        ->and($request->resolveEndpoint())->toBe($endpoint)
        ->and($request->headers()->get('Authorization'))->toBeNull()
        ->and($request->getAuthenticator())->toBeNull();
})->with('assessments requests');

test('list sends several entities in one entityId facet and returns the checks with their trigger and counts', function () {
    $other = '8c1d2e3f-4a5b-6c7d-8e9f-0a1b2c3d4e5f';
    $connector = assessmentsConnector([
        ListEntityAssessment::class => MockResponse::make(['data' => [
            assessmentRecord(),
            assessmentRecord(['id' => 'b1c2d3e4-0000-4000-8000-000000000001', 'entityId' => $other, 'status' => 'paused', 'triggerKind' => 'manual', 'triggerSectionKey' => null, 'triggerActor' => 'operator', 'completedAt' => null, 'obligationCount' => null, 'openQuestionCount' => null, 'changes' => []]),
        ]], 200),
    ]);

    $rows = $connector->assessments()->list(filter: ['entityId' => ASSESSMENT_ENTITY.','.$other]);

    expect(array_column($rows, 'entityId'))->toBe([ASSESSMENT_ENTITY, $other])
        ->and(array_column($rows, 'status'))->toBe(['complete', 'paused'])
        ->and(array_column($rows, 'triggerKind'))->toBe(['section_updated', 'manual'])
        ->and(array_column($rows, 'obligationCount'))->toBe([6, null])
        ->and(array_column($rows[0]['changes'], 'change'))->toBe(['amount_changed', 'unblocked']);

    $sent = $connector->getMockClient()->getLastPendingRequest();
    expect($sent->getRequest())->toBeInstanceOf(ListEntityAssessment::class)
        ->and($sent->query()->all())->toBe(['filter[entityId]' => ASSESSMENT_ENTITY.','.$other])
        ->and($sent->headers()->get('Authorization'))->toBe('Bearer tenant-token');
});

test('show returns one check by its run id', function () {
    $connector = assessmentsConnector([GetEntityAssessment::class => MockResponse::make(['data' => assessmentRecord()], 200)]);

    $row = $connector->assessments()->show(ASSESSMENT_ID);

    expect($row['id'])->toBe(ASSESSMENT_ID)->and($row['status'])->toBe('complete');
    expect($connector->getMockClient()->getLastPendingRequest()->getUrl())->toEndWith('/api/v1/entity-assessments/'.ASSESSMENT_ID);
});

test('the raw responses keep every status', function () {
    $connector = assessmentsConnector([GetEntityAssessment::class => MockResponse::make(['message' => 'Not found'], 404)]);

    expect($connector->assessments()->showResponse(ASSESSMENT_ID)->status())->toBe(404);
});

test('a typed Assessments view throws on a non-2xx answer', function (string $request, int $status, Closure $call, string $exception) {
    $connector = assessmentsConnector([$request => MockResponse::make(['message' => 'refused'], $status)]);

    expect(fn () => $call($connector->assessments()))->toThrow($exception);
})->with([
    'list 403' => [ListEntityAssessment::class, 403, fn ($r) => $r->list(filter: ['entityId' => ASSESSMENT_ENTITY]), ForbiddenException::class],
    'list 500' => [ListEntityAssessment::class, 500, fn ($r) => $r->list(), InternalServerErrorException::class],
    'show 404' => [GetEntityAssessment::class, 404, fn ($r) => $r->show(ASSESSMENT_ID), NotFoundException::class],
    'show 403' => [GetEntityAssessment::class, 403, fn ($r) => $r->show(ASSESSMENT_ID), ForbiddenException::class],
]);

test('show refuses an answer missing its identity or its status', function (array $body) {
    $connector = assessmentsConnector([GetEntityAssessment::class => MockResponse::make($body, 200)]);

    expect(fn () => $connector->assessments()->show(ASSESSMENT_ID))->toThrow(UnexpectedValueException::class);
})->with([
    'no data' => [[]],
    'no id' => [['data' => assessmentRecord(['id' => ''])]],
    'no status' => [['data' => assessmentRecord(['status' => null])]],
]);
