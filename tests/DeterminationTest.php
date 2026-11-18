<?php

use Saloon\Exceptions\Request\Statuses\ForbiddenException;
use Saloon\Exceptions\Request\Statuses\NotFoundException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\Request;
use Splicewire\Client\GeneratedConnector;
use Splicewire\Client\Requests\Determination\CreateCheck;
use Splicewire\Client\Requests\Determination\CreateRecordDiligence;
use Splicewire\Client\Requests\Determination\ExportDisclosure;
use Splicewire\Client\Requests\Determination\GetDeclaration;
use Splicewire\Client\Requests\Determination\GetResource;
use Splicewire\Client\Requests\Determination\RecheckDeclaration;
use Splicewire\Client\Requests\Determination\ResultDeclaration;
use Splicewire\Client\Requests\Determination\ReviseDeclaration;

/*
 * gap-assessment-build 03 (PN01): the Determination domain. A satellite reaches every platform-sourced verdict,
 * citation and Disclosure through these requests, under the per-child satellite token its caller injects (T08).
 * The typed views are checked JSON projections of the platform's ComplianceCheckData, DeclarationDetailData (with
 * its Disclosure timeline) and DisclosureData; no package the connector depends on declares those classes.
 */

const DETERMINATION_DECLARATION = '0b6f5e1c-6d8e-4c39-9a52-3f1d2e4b7a10';
const DETERMINATION_DISCLOSURE = '9a1c2b3d-4e5f-4a6b-8c7d-0e1f2a3b4c5d';

function determinationConnector(array $mock): GeneratedConnector
{
    $connector = new GeneratedConnector;
    // The caller injects the per-child satellite token; no request class carries a credential.
    $connector->withTokenAuth('satellite-child-token');
    $connector->withMockClient(new MockClient($mock));

    return $connector;
}

function complianceCheck(array $overrides = []): array
{
    return array_merge([
        'id' => DETERMINATION_DECLARATION,
        'business' => 'Acme Botanicals',
        'disclosureId' => DETERMINATION_DISCLOSURE,
        'checkedAt' => '2026-11-15T21:00:00Z',
        'standing' => 'ignored-by-satellites',
        'changed' => null,
        'recheckedAt' => null,
        'checks' => 3,
        'facts' => [],
        'products' => [],
        'claims' => [['claim' => 'cbd.thc_limit']],
        'requirements' => [],
        'gaps' => [],
        'warnings' => [],
    ], $overrides);
}

/*
 * The contract the flagship pins to its route table (splicewire/splicewire-app
 * tests/Boot/SdkDeterminationRouteContractTest.php registers exactly these strings as the domain).
 */
dataset('determination requests', [
    'declarations.check' => [fn (): Request => new CreateCheck('Acme', []), 'POST', '/api/v1/declarations/check'],
    'declarations.recheck' => [fn (): Request => new RecheckDeclaration('d1'), 'POST', '/api/v1/declarations/d1/recheck'],
    'declarations.result' => [fn (): Request => new ResultDeclaration('d1'), 'GET', '/api/v1/declarations/d1/result'],
    'declarations.show' => [fn (): Request => new GetDeclaration('d1'), 'GET', '/api/v1/declarations/d1'],
    'disclosures.export' => [fn (): Request => new ExportDisclosure('x1'), 'GET', '/api/v1/disclosures/x1/export'],
    'declarations.revise' => [fn (): Request => new ReviseDeclaration('d1', []), 'POST', '/api/v1/declarations/d1/revise'],
    'disclosures.record-diligence' => [fn (): Request => new CreateRecordDiligence('e1', ['TX']), 'POST', '/api/v1/disclosures/record-diligence'],
    'stud.frame.resources.index' => [fn (): Request => new GetResource('rules'), 'GET', '/api/v1/stud/frame/resources/rules'],
]);

test('each Determination request sends the method and path of its flagship route', function (Closure $make, string $method, string $endpoint) {
    $request = $make();

    expect($request->getMethod()->value)->toBe($method)
        ->and($request->resolveEndpoint())->toBe($endpoint);
})->with('determination requests');

test('no Determination request carries a credential of its own', function (Closure $make) {
    $request = $make();

    expect($request->headers()->get('Authorization'))->toBeNull()
        ->and($request->getAuthenticator())->toBeNull();
})->with('determination requests');

test('checkDeclaration posts the business and its facts and returns the compliance check', function () {
    $connector = determinationConnector([
        CreateCheck::class => MockResponse::make(['data' => complianceCheck()], 200),
    ]);

    $check = $connector->determination()->checkDeclaration('Acme Botanicals', ['vertical' => 'cbd', 'states' => ['TX']]);

    expect($check['id'])->toBe(DETERMINATION_DECLARATION)
        ->and($check['disclosureId'])->toBe(DETERMINATION_DISCLOSURE)
        ->and($check['claims'][0]['claim'])->toBe('cbd.thc_limit');

    $sent = $connector->getMockClient()->getLastPendingRequest();
    expect($sent->getRequest())->toBeInstanceOf(CreateCheck::class)
        ->and($sent->body()->all())->toBe(['name' => 'Acme Botanicals', 'declaration' => ['vertical' => 'cbd', 'states' => ['TX']]])
        ->and($sent->headers()->get('Authorization'))->toBe('Bearer satellite-child-token');
});

test('recheckDeclaration sends no body and returns the recheck answer', function () {
    $connector = determinationConnector([
        RecheckDeclaration::class => MockResponse::make(['data' => complianceCheck([
            'changed' => false,
            'recheckedAt' => '2026-11-15T22:00:00Z',
        ])], 200),
    ]);

    $check = $connector->determination()->recheckDeclaration(DETERMINATION_DECLARATION);

    expect($check['changed'])->toBeFalse()
        ->and($check['recheckedAt'])->toBe('2026-11-15T22:00:00Z');

    $sent = $connector->getMockClient()->getLastPendingRequest();
    expect($sent->getUrl())->toEndWith('/api/v1/declarations/'.DETERMINATION_DECLARATION.'/recheck')
        ->and($sent->getRequest())->not->toBeInstanceOf(Saloon\Contracts\Body\HasBody::class);
});

test('reviseDeclaration posts the whole revised facts and returns the answer with its facts revision', function () {
    // gap-assessment-build 26 (PN09): a rescan's fresh facts for a declaration the satellite already added.
    $connector = determinationConnector([
        ReviseDeclaration::class => MockResponse::make(['data' => complianceCheck([
            'changed' => true,
            'checks' => 4,
            'factsRevisionId' => '5d2c7a10-1b3e-4f6a-9c8d-7e6f5a4b3c2d',
            'declarationHash' => str_repeat('e', 64),
        ])], 200),
    ]);

    $facts = ['listings' => ['Vitamin C'], 'mccs' => [5122], 'labeling' => 'other', 'acceptsCrypto' => false];
    $check = $connector->determination()->reviseDeclaration(DETERMINATION_DECLARATION, $facts);

    expect($check['id'])->toBe(DETERMINATION_DECLARATION)
        ->and($check['changed'])->toBeTrue()
        ->and($check['factsRevisionId'])->toBe('5d2c7a10-1b3e-4f6a-9c8d-7e6f5a4b3c2d')
        ->and($check['declarationHash'])->toBe(str_repeat('e', 64));

    $sent = $connector->getMockClient()->getLastPendingRequest();
    expect($sent->getRequest())->toBeInstanceOf(ReviseDeclaration::class)
        ->and($sent->getUrl())->toEndWith('/api/v1/declarations/'.DETERMINATION_DECLARATION.'/revise')
        ->and($sent->body()->all())->toBe(['declaration' => $facts])
        ->and($sent->headers()->get('Authorization'))->toBe('Bearer satellite-child-token');
});

test('declarationResult reads the latest answer', function () {
    $connector = determinationConnector([
        ResultDeclaration::class => MockResponse::make(['data' => complianceCheck()], 200),
    ]);

    expect($connector->determination()->declarationResult(DETERMINATION_DECLARATION)['disclosureId'])
        ->toBe(DETERMINATION_DISCLOSURE);
    expect($connector->getMockClient()->getLastPendingRequest()->getUrl())
        ->toEndWith('/api/v1/declarations/'.DETERMINATION_DECLARATION.'/result');
});

test('getDeclaration returns the detail with its Disclosure timeline', function () {
    $connector = determinationConnector([
        GetDeclaration::class => MockResponse::make(['data' => [
            'id' => DETERMINATION_DECLARATION,
            'label' => 'Acme Botanicals',
            'subVertical' => 'cbd',
            'declarationHash' => str_repeat('a', 64),
            'declaredAt' => '2026-11-01T00:00:00Z',
            'latestStatus' => 'determined',
            'redetermined' => false,
            'declaration' => ['vertical' => 'cbd'],
            'disclosures' => [
                ['id' => DETERMINATION_DISCLOSURE, 'asOf' => '2026-11-15T21:00:00Z', 'corpusHash' => str_repeat('b', 64)],
            ],
        ]], 200),
    ]);

    $detail = $connector->determination()->getDeclaration(DETERMINATION_DECLARATION);

    expect($detail['declarationHash'])->toBe(str_repeat('a', 64))
        ->and($detail['subVertical'])->toBe('cbd')
        ->and($detail['disclosures'][0]['id'])->toBe(DETERMINATION_DISCLOSURE);
});

test('exportDisclosure binds format=json and returns the unenveloped Disclosure', function () {
    $connector = determinationConnector([
        ExportDisclosure::class => MockResponse::make([
            'asOf' => '2026-11-15T21:00:00Z',
            'subject' => 'Acme Botanicals',
            'verdicts' => [],
            'awareness' => [['kind' => 'not_examined']],
            'referenceHash' => str_repeat('c', 64),
            'assertionHash' => str_repeat('d', 64),
        ], 200, ['Content-Type' => 'application/json']),
    ]);

    $disclosure = $connector->determination()->exportDisclosure(DETERMINATION_DISCLOSURE);

    expect($disclosure['referenceHash'])->toBe(str_repeat('c', 64))
        ->and($disclosure['awareness'][0]['kind'])->toBe('not_examined');

    $sent = $connector->getMockClient()->getLastPendingRequest();
    expect($sent->query()->all())->toBe(['format' => 'json'])
        ->and($sent->getUrl())->toEndWith('/api/v1/disclosures/'.DETERMINATION_DISCLOSURE.'/export');
});

/*
 * entreport entity-management-build 27 (PL-09): record an entity's diligence dossier as an immutable Disclosure, then
 * export it with exportDisclosure* (PL-22). A record, never a filing.
 */
test('recordDiligenceDisclosure posts the entity and states and returns the recorded Disclosure', function () {
    $recorded = [
        'id' => DETERMINATION_DISCLOSURE,
        'entityId' => 'e1',
        'recordedAt' => '2026-11-16T12:00:00+00:00',
        'contentHash' => 'sha256:'.str_repeat('f', 64),
        'sections' => ['charter', 'tax_and_standing', 'equity'],
    ];
    $connector = determinationConnector([
        CreateRecordDiligence::class => MockResponse::make(['data' => $recorded], 201),
    ]);

    expect($connector->determination()->recordDiligenceDisclosure('e1', ['TX', 'TN']))->toBe($recorded);

    $sent = $connector->getMockClient()->getLastPendingRequest();
    expect($sent->getUrl())->toEndWith('/api/v1/disclosures/record-diligence')
        ->and($sent->body()->all())->toBe(['entityId' => 'e1', 'jurisdictions' => ['TX', 'TN'], 'asOf' => null])
        ->and($sent->headers()->get('Authorization'))->toBe('Bearer satellite-child-token');
});

test('the raw export keeps the html default and every status', function () {
    $connector = determinationConnector([
        ExportDisclosure::class => MockResponse::make('<html>disclosure</html>', 200, ['Content-Type' => 'text/html']),
    ]);

    $response = $connector->determination()->exportDisclosureResponse(DETERMINATION_DISCLOSURE);

    expect($response->body())->toBe('<html>disclosure</html>')
        ->and($connector->getMockClient()->getLastPendingRequest()->query()->all())->toBe(['format' => 'html']);
});

test('listRules reads one page of the rules index, the key bound once and the paging sent as query', function () {
    $rule = ['id' => 'r1', 'requirementKey' => 'fda.labeling', 'ruleKey' => 'FDA-0001', 'versionId' => 'v1', 'sourceAuthority' => 'fda'];
    $connector = determinationConnector([
        GetResource::class => MockResponse::make(['data' => [$rule], 'page' => 2, 'perPage' => 100, 'total' => 101], 200),
    ]);

    expect($connector->determination()->listRules(page: 2, perPage: 100))->toBe([$rule]);

    $connector->getMockClient()->assertSent(function (Request $request): bool {
        return $request instanceof GetResource
            && $request->resolveEndpoint() === '/api/v1/stud/frame/resources/rules'
            && $request->query()->all() === ['page' => 2, 'per_page' => 100];
    });
});

test('the raw listRules keeps the frame list\'s page, perPage and total', function () {
    // The flagship's frame list answers `{data, page, perPage, total}` (measured, gap-assessment-build 35).
    $connector = determinationConnector([GetResource::class => MockResponse::make(['data' => [], 'page' => 1, 'perPage' => 25, 'total' => 17], 200)]);

    $response = $connector->determination()->listRulesResponse(page: 1);
    expect($response->json('total'))->toBe(17)->and($response->json('perPage'))->toBe(25);
});

test('a typed Determination view throws on a refusal', function (string $request, Closure $call, string $exception) {
    $connector = determinationConnector([
        $request => MockResponse::make(['message' => 'refused'], $exception === ForbiddenException::class ? 403 : 404),
    ]);

    expect(fn () => $call($connector->determination()))->toThrow($exception);
})->with([
    'check 403' => [CreateCheck::class, fn ($d) => $d->checkDeclaration('Acme', []), ForbiddenException::class],
    'recheck 404' => [RecheckDeclaration::class, fn ($d) => $d->recheckDeclaration('d1'), NotFoundException::class],
    'revise 403' => [ReviseDeclaration::class, fn ($d) => $d->reviseDeclaration('d1', []), ForbiddenException::class],
    'result 404' => [ResultDeclaration::class, fn ($d) => $d->declarationResult('d1'), NotFoundException::class],
    'show 404' => [GetDeclaration::class, fn ($d) => $d->getDeclaration('d1'), NotFoundException::class],
    'export 404' => [ExportDisclosure::class, fn ($d) => $d->exportDisclosure('x1'), NotFoundException::class],
    'record-diligence 403' => [CreateRecordDiligence::class, fn ($d) => $d->recordDiligenceDisclosure('e1', ['TX']), ForbiddenException::class],
    'rules 403' => [GetResource::class, fn ($d) => $d->listRules(), ForbiddenException::class],
]);

test('a typed Determination view refuses an answer missing its identity', function (string $request, array $body, Closure $call) {
    $connector = determinationConnector([$request => MockResponse::make($body, 200)]);

    expect(fn () => $call($connector->determination()))->toThrow(UnexpectedValueException::class);
})->with([
    'check without disclosureId' => [CreateCheck::class, ['data' => complianceCheck(['disclosureId' => null])], fn ($d) => $d->checkDeclaration('Acme', [])],
    'recheck without id' => [RecheckDeclaration::class, ['data' => complianceCheck(['id' => ''])], fn ($d) => $d->recheckDeclaration('d1')],
    'revise without factsRevisionId' => [ReviseDeclaration::class, ['data' => complianceCheck(['declarationHash' => str_repeat('e', 64)])], fn ($d) => $d->reviseDeclaration('d1', [])],
    'revise without declarationHash' => [ReviseDeclaration::class, ['data' => complianceCheck(['factsRevisionId' => 'r2'])], fn ($d) => $d->reviseDeclaration('d1', [])],
    'result without data' => [ResultDeclaration::class, [], fn ($d) => $d->declarationResult('d1')],
    'show without declarationHash' => [GetDeclaration::class, ['data' => ['id' => 'd1']], fn ($d) => $d->getDeclaration('d1')],
    'export without asOf' => [ExportDisclosure::class, ['verdicts' => []], fn ($d) => $d->exportDisclosure('x1')],
    'record-diligence without contentHash' => [CreateRecordDiligence::class, ['data' => ['id' => 'x1', 'recordedAt' => '2026-11-16T12:00:00+00:00']], fn ($d) => $d->recordDiligenceDisclosure('e1', ['TX'])],
]);
