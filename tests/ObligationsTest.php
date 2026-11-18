<?php

use Saloon\Exceptions\Request\Statuses\ForbiddenException;
use Saloon\Exceptions\Request\Statuses\InternalServerErrorException;
use Saloon\Exceptions\Request\Statuses\NotFoundException;
use Saloon\Exceptions\Request\Statuses\UnprocessableEntityException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\Request;
use Splicewire\Client\GeneratedConnector;
use Splicewire\Client\Requests\Obligations\CreatePreview;
use Splicewire\Client\Requests\Obligations\ExportEntityObligation;
use Splicewire\Client\Requests\Obligations\GetEntityObligation;
use Splicewire\Client\Requests\Obligations\ListEntityObligation;
use Splicewire\Client\Requests\Obligations\RecordReceipt;

/*
 * entity-management-build 15 (PL-02, PL-05), 21 (PL-04) and 25 (PL-03): the Obligations domain. An entity's obligations,
 * registration × rule × period, with their read-time status, recording that one was filed elsewhere (a filing receipt,
 * returned as the entity-evidence row it wrote), exporting one obligation's determination (json|pdf), and previewing what
 * one section edit would do to them (written nowhere). The platform files and pays nothing. The typed views are checked JSON projections of
 * tower's EntityObligationData and EntityEvidenceData; no package the connector depends on declares those classes.
 */

const OBLIGATION_ENTITY = '3e7a9c1b-5d2f-4a6e-8b0c-1f2e3d4c5b6a';
const OBLIGATION_ID = OBLIGATION_ENTITY.':TN:domestic:TN-ANN-0001:2027';

function obligationsConnector(array $mock): GeneratedConnector
{
    $connector = new GeneratedConnector;
    $connector->withTokenAuth('tenant-token');
    $connector->withMockClient(new MockClient($mock));

    return $connector;
}

function obligationRecord(array $overrides = []): array
{
    return array_merge([
        'id' => OBLIGATION_ID,
        'entityId' => OBLIGATION_ENTITY,
        'registrationId' => OBLIGATION_ENTITY.':TN:domestic',
        'jurisdiction' => 'TN',
        'registrationKind' => 'domestic',
        'ruleKey' => 'TN-ANN-0001',
        'requirementKey' => 'annual_report',
        'rulePeriod' => '2027',
        'title' => 'Llc Annual Report Member Scaled Fee',
        'filingBody' => 'Tennessee Secretary of State',
        'formCode' => null,
        'dueDate' => '2027-04-01',
        'dueRuleSummary' => 'The 1st day of the 4th month after the fiscal year ends.',
        'status' => 'ready_for_export',
        'exportable' => true,
        'freshness' => 'current',
        'amount' => ['kind' => 'fee_by_rule', 'cents' => 40_000, 'display' => '$400.00', 'inputs' => ['tn-annual-report.member_count'], 'currency' => 'USD', 'thresholdKey' => null, 'citation' => null],
        'feeFormula' => '$50.00 per member, minimum $300.00, maximum $3,000.00.',
        'feeSchedule' => ['kind' => 'per_unit_floor_cap', 'perUnitCents' => 5_000, 'floorCents' => 30_000, 'capCents' => 300_000, 'unitLabel' => 'member'],
        'citations' => [['citation' => 'T.C.A. § 48-249-1017', 'sourceStatus' => 'unverified', 'sourceUrl' => null, 'fidelity' => 'paraphrase', 'checkedAt' => null]],
        'ruleSummary' => 'Tennessee LLCs file an annual report.',
        'consequence' => 'An LLC that does not file its annual report may be administratively dissolved by the Secretary of State.',
        'consequenceCitations' => [],
        'blockingFacts' => [],
        'handoffCategory' => 'report',
        'sourceStatus' => 'unverified',
        'determinedByRunId' => '9f1c2d3e-4b5a-6c7d-8e9f-0a1b2c3d4e5f',
        'determinedAt' => '2026-11-16T12:00:00+00:00',
        'disclosureId' => null,
        'receipt' => null,
    ], $overrides);
}

function receiptEvidence(): array
{
    return [
        'id' => 'ent-7b1d3f5a-9c2e-4b6d-8f0a-2c4e6a8b0d1f',
        'entityId' => OBLIGATION_ENTITY,
        'registrationId' => OBLIGATION_ENTITY.':TN:domestic',
        'associationKey' => 'obligation:'.OBLIGATION_ID,
        'category' => 'filing_receipt',
        'title' => 'Llc Annual Report Member Scaled Fee 2027: filing receipt',
        'reference' => 'TN-AR-0042',
        'jurisdiction' => 'TN',
        'effectiveDate' => null,
        'validFrom' => '2026-11-10',
        'validUntil' => null,
        'recordedAt' => '2026-11-16T12:00:00+00:00',
        'freshness' => 'current',
        'provenanceTier' => 1,
        'mediaId' => null,
        'note' => null,
        'receipt' => ['obligationId' => OBLIGATION_ID, 'receiptRef' => 'TN-AR-0042', 'filedOn' => '2026-11-10', 'filedBy' => 'provider'],
        'registryObservation' => null,
        'document' => null,
    ];
}

/*
 * The contract the flagship pins to its route table (splicewire/splicewire-app
 * tests/Boot/SdkEntityObligationsRouteContractTest.php registers exactly these strings as the domain).
 */
dataset('obligations requests', [
    'entity-obligations.index' => [fn (): Request => new ListEntityObligation, 'GET', '/api/v1/entity-obligations'],
    'entity-obligations.show' => [fn (): Request => new GetEntityObligation(OBLIGATION_ID), 'GET', '/api/v1/entity-obligations/'.OBLIGATION_ID],
    'entity-obligations.record-receipt' => [fn (): Request => new RecordReceipt(OBLIGATION_ID, 'TN-AR-0042', '2026-11-10', 'provider'), 'POST', '/api/v1/entity-obligations/'.OBLIGATION_ID.'/record-receipt'],
    'entity-obligations.preview' => [fn (): Request => new CreatePreview(OBLIGATION_ENTITY, 'tn_annual_report', ['member_count' => 12]), 'POST', '/api/v1/entity-obligations/preview'],
]);

test('each Obligations request sends the method and path of its flagship route', function (Closure $make, string $method, string $endpoint) {
    $request = $make();

    expect($request->getMethod()->value)->toBe($method)
        ->and($request->resolveEndpoint())->toBe($endpoint)
        ->and($request->headers()->get('Authorization'))->toBeNull()
        ->and($request->getAuthenticator())->toBeNull();
})->with('obligations requests');

test('list sends several entities in one entityId facet and returns the rows', function () {
    $other = '8c1d2e3f-4a5b-6c7d-8e9f-0a1b2c3d4e5f';
    $connector = obligationsConnector([
        ListEntityObligation::class => MockResponse::make(['data' => [
            obligationRecord(),
            obligationRecord(['id' => "{$other}:TX:domestic:TX-ENT-0001:2027", 'entityId' => $other, 'jurisdiction' => 'TX', 'status' => 'blocked_by_open_question', 'exportable' => false,
                'amount' => ['kind' => 'tax_withheld', 'cents' => null, 'display' => 'CPA determines', 'inputs' => ['tx-franchise-pir.total_revenue'], 'currency' => 'USD', 'thresholdKey' => null, 'citation' => null]]),
        ]], 200),
    ]);

    $rows = $connector->obligations()->list(filter: ['entityId' => OBLIGATION_ENTITY.','.$other, 'status' => 'ready_for_export']);

    expect(array_column($rows, 'entityId'))->toBe([OBLIGATION_ENTITY, $other])
        ->and($rows[0]['amount']['cents'])->toBe(40_000)
        ->and($rows[1]['amount'])->toMatchArray(['kind' => 'tax_withheld', 'cents' => null, 'display' => 'CPA determines']);

    $sent = $connector->getMockClient()->getLastPendingRequest();
    expect($sent->getRequest())->toBeInstanceOf(ListEntityObligation::class)
        ->and($sent->query()->all())->toBe(['filter[entityId]' => OBLIGATION_ENTITY.','.$other, 'filter[status]' => 'ready_for_export'])
        ->and($sent->headers()->get('Authorization'))->toBe('Bearer tenant-token');
});

test('show returns one obligation by its registration × rule × period id', function () {
    $connector = obligationsConnector([GetEntityObligation::class => MockResponse::make(['data' => obligationRecord()], 200)]);

    $row = $connector->obligations()->show(OBLIGATION_ID);

    expect($row['id'])->toBe(OBLIGATION_ID)->and($row['status'])->toBe('ready_for_export');
    expect($connector->getMockClient()->getLastPendingRequest()->getUrl())->toEndWith('/api/v1/entity-obligations/'.OBLIGATION_ID);
});

test('recordReceipt posts the receipt, never an association, and returns the evidence row it wrote', function () {
    $connector = obligationsConnector([RecordReceipt::class => MockResponse::make(['data' => receiptEvidence()], 200)]);

    $row = $connector->obligations()->recordReceipt(OBLIGATION_ID, receiptRef: 'TN-AR-0042', filedOn: '2026-11-10', filedBy: 'provider');

    expect($row['category'])->toBe('filing_receipt')
        ->and($row['associationKey'])->toBe('obligation:'.OBLIGATION_ID)
        ->and($row['receipt']['filedBy'])->toBe('provider');

    $sent = $connector->getMockClient()->getLastPendingRequest();
    expect($sent->getRequest())->toBeInstanceOf(RecordReceipt::class)
        ->and($sent->body()->all())->toBe(['receiptRef' => 'TN-AR-0042', 'filedOn' => '2026-11-10', 'filedBy' => 'provider', 'note' => null, 'mediaId' => null])
        ->and($sent->headers()->get('Authorization'))->toBe('Bearer tenant-token');
});

test('the raw responses keep every status', function () {
    $connector = obligationsConnector([
        RecordReceipt::class => MockResponse::make(['message' => 'refused', 'errors' => ['obligation' => ['not yet determined']]], 422),
    ]);

    expect($connector->obligations()->recordReceiptResponse(OBLIGATION_ID, 'R-1', '2026-11-10', 'provider')->status())->toBe(422);
});

test('a typed Obligations view throws on a non-2xx answer', function (string $request, int $status, Closure $call, string $exception) {
    $connector = obligationsConnector([$request => MockResponse::make(['message' => 'refused'], $status)]);

    expect(fn () => $call($connector->obligations()))->toThrow($exception);
})->with([
    'list 403' => [ListEntityObligation::class, 403, fn ($r) => $r->list(filter: ['entityId' => OBLIGATION_ENTITY]), ForbiddenException::class],
    'list 500' => [ListEntityObligation::class, 500, fn ($r) => $r->list(), InternalServerErrorException::class],
    'show 404' => [GetEntityObligation::class, 404, fn ($r) => $r->show(OBLIGATION_ID), NotFoundException::class],
    'record-receipt not_determined 422' => [RecordReceipt::class, 422, fn ($r) => $r->recordReceipt(OBLIGATION_ID, 'R-1', '2026-11-10', 'provider'), UnprocessableEntityException::class],
    'record-receipt 403' => [RecordReceipt::class, 403, fn ($r) => $r->recordReceipt(OBLIGATION_ID, 'R-1', '2026-11-10', 'provider'), ForbiddenException::class],
    'export 404' => [ExportEntityObligation::class, 404, fn ($r) => $r->export(OBLIGATION_ID), NotFoundException::class],
    'export 403' => [ExportEntityObligation::class, 403, fn ($r) => $r->export(OBLIGATION_ID), ForbiddenException::class],
    'preview 403' => [CreatePreview::class, 403, fn ($r) => $r->preview(OBLIGATION_ENTITY, 'tn_annual_report', ['member_count' => 12]), ForbiddenException::class],
    'preview 404' => [CreatePreview::class, 404, fn ($r) => $r->preview(OBLIGATION_ENTITY, 'tn_annual_report', ['member_count' => 12]), NotFoundException::class],
    'preview 422' => [CreatePreview::class, 422, fn ($r) => $r->preview(OBLIGATION_ENTITY, 'no_such_section', []), UnprocessableEntityException::class],
]);

test('the typed views refuse an answer missing its identity', function (string $request, array $body, Closure $call) {
    $connector = obligationsConnector([$request => MockResponse::make($body, 200)]);

    expect(fn () => $call($connector->obligations()))->toThrow(UnexpectedValueException::class);
})->with([
    'show, no data' => [GetEntityObligation::class, [], fn ($r) => $r->show(OBLIGATION_ID)],
    'show, no status' => [GetEntityObligation::class, ['data' => obligationRecord(['status' => null])], fn ($r) => $r->show(OBLIGATION_ID)],
    'receipt, no id' => [RecordReceipt::class, ['data' => ['id' => '', 'category' => 'filing_receipt']], fn ($r) => $r->recordReceipt(OBLIGATION_ID, 'R-1', '2026-11-10', 'provider')],
    'receipt, no category' => [RecordReceipt::class, ['data' => ['id' => 'ent-1']], fn ($r) => $r->recordReceipt(OBLIGATION_ID, 'R-1', '2026-11-10', 'provider')],
    'export, no data' => [ExportEntityObligation::class, [], fn ($r) => $r->export(OBLIGATION_ID)],
    'export, no run' => [ExportEntityObligation::class, ['data' => obligationExport(['runId' => ''])], fn ($r) => $r->export(OBLIGATION_ID)],
    'preview, no data' => [CreatePreview::class, [], fn ($r) => $r->preview(OBLIGATION_ENTITY, 'tn_annual_report', ['member_count' => 12])],
    'preview, no outcome' => [CreatePreview::class, ['data' => ['after' => []]], fn ($r) => $r->preview(OBLIGATION_ENTITY, 'tn_annual_report', ['member_count' => 12])],
]);

test('preview sends the section edit as a JSON body and returns the before/after band', function () {
    $connector = obligationsConnector([CreatePreview::class => MockResponse::make(['data' => [
        'entityId' => OBLIGATION_ENTITY,
        'sectionKey' => 'tn_annual_report',
        'asOf' => '2027-01-01',
        'outcome' => 'undetermined',
        'pausedBy' => [],
        'before' => [['obligationKey' => OBLIGATION_ENTITY.':TN:domestic:TN-ANN-0001', 'amount' => ['kind' => 'fee_by_rule', 'cents' => 40_000, 'display' => '$400.00']]],
        'after' => [['obligationKey' => OBLIGATION_ENTITY.':TN:domestic:TN-ANN-0001', 'amount' => ['kind' => 'fee_by_rule', 'cents' => 60_000, 'display' => '$600.00'], 'deltaKind' => 'fee_increase']],
        'annualCostBefore' => ['kind' => 'tax_withheld', 'cents' => null, 'display' => 'CPA determines'],
        'annualCostAfter' => ['kind' => 'tax_withheld', 'cents' => null, 'display' => 'CPA determines'],
        'netDelta' => ['kind' => 'tax_withheld', 'cents' => null, 'display' => 'CPA determines'],
    ]], 200)]);

    $preview = $connector->obligations()->preview(OBLIGATION_ENTITY, 'tn_annual_report', ['member_count' => 12], '2027-01-01');

    expect($preview['outcome'])->toBe('undetermined')
        ->and($preview['after'][0]['deltaKind'])->toBe('fee_increase')
        ->and($preview['netDelta']['display'])->toBe('CPA determines');

    $sent = $connector->getMockClient()->getLastPendingRequest();
    expect($sent->getRequest())->toBeInstanceOf(CreatePreview::class)
        ->and($sent->getRequest()->getMethod()->value)->toBe('POST')
        ->and($sent->query()->all())->toBe([])
        ->and($sent->body()->all())->toBe(['entityId' => OBLIGATION_ENTITY, 'sectionKey' => 'tn_annual_report', 'fields' => ['member_count' => 12], 'effectiveDate' => '2027-01-01'])
        ->and($sent->headers()->get('Authorization'))->toBe('Bearer tenant-token')
        ->and($sent->getUri()->getQuery())->toBe('');
});

// compliance-build review F1: a GET query dropped an empty `fields` (http_build_query(['fields' => []]) is ''), so clearing
// a section previewed as a 422. The JSON body carries an empty object and a nested empty array as sent.
test('preview carries a cleared section and a nested empty array in the serialized body', function () {
    $connector = obligationsConnector([CreatePreview::class => MockResponse::make(['data' => ['outcome' => 'complete', 'before' => [], 'after' => []]], 200)]);

    $connector->obligations()->preview(OBLIGATION_ENTITY, 'registrations', []);
    $cleared = (string) $connector->getMockClient()->getLastPendingRequest()->body();
    expect($cleared)->toContain('"fields":[]')
        ->and(json_decode($cleared, true))->toHaveKey('fields');

    $connector->obligations()->preview(OBLIGATION_ENTITY, 'registrations', ['registrations' => [], 'note' => 'x']);
    $nested = (string) $connector->getMockClient()->getLastPendingRequest()->body();
    expect($nested)->toContain('"fields":{"registrations":[],"note":"x"}')
        ->and(json_decode($nested, true)['fields'])->toBe(['registrations' => [], 'note' => 'x']);
});

function obligationExport(array $overrides = []): array
{
    return array_merge([
        'obligation' => obligationRecord(),
        'entity' => ['id' => OBLIGATION_ENTITY, 'legalName' => 'Volunteer Holdings LLC'],
        'facts' => [['sectionKey' => 'tn-annual-report', 'fieldKey' => 'member_count', 'label' => 'Member count', 'value' => 8]],
        'determinedAt' => '2026-11-16T12:00:00+00:00',
        'runId' => '9f1c2d3e-4b5a-6c7d-8e9f-0a1b2c3d4e5f',
        'disclosureId' => null,
        'notice' => 'Decision support only. Your provider owns drafting, filing and billing.',
        'coverage' => ['TX', 'TN'],
    ], $overrides);
}

test('export reads one obligation\'s determination as json, the format bound, with the bearer', function () {
    $connector = obligationsConnector([ExportEntityObligation::class => MockResponse::make(['data' => obligationExport()], 200)]);

    $export = $connector->obligations()->export(OBLIGATION_ID);

    expect($export['runId'])->toBe('9f1c2d3e-4b5a-6c7d-8e9f-0a1b2c3d4e5f')
        ->and($export['obligation']['id'])->toBe(OBLIGATION_ID)
        ->and($export['facts'][0]['value'])->toBe(8)
        ->and($export['notice'])->toBe('Decision support only. Your provider owns drafting, filing and billing.');

    $sent = $connector->getMockClient()->getLastPendingRequest();
    expect($sent->getRequest())->toBeInstanceOf(ExportEntityObligation::class)
        ->and($sent->getUrl())->toEndWith('/api/v1/entity-obligations/'.OBLIGATION_ID.'/export')
        ->and($sent->query()->all())->toBe(['format' => 'json'])
        ->and($sent->headers()->get('Authorization'))->toBe('Bearer tenant-token');
});

test('the raw export keeps the pdf format and every status', function () {
    $connector = obligationsConnector([ExportEntityObligation::class => MockResponse::make('%PDF-1.4', 200, ['Content-Type' => 'application/pdf'])]);

    $response = $connector->obligations()->exportResponse(OBLIGATION_ID, 'pdf');
    expect($response->status())->toBe(200)
        ->and($response->body())->toBe('%PDF-1.4')
        ->and($connector->getMockClient()->getLastPendingRequest()->query()->all())->toBe(['format' => 'pdf']);

    $refused = obligationsConnector([ExportEntityObligation::class => MockResponse::make(['message' => 'format'], 422)]);
    expect($refused->obligations()->exportResponse(OBLIGATION_ID, 'xml')->status())->toBe(422);
});
