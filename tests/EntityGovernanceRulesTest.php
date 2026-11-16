<?php

use Saloon\Exceptions\Request\Statuses\ForbiddenException;
use Saloon\Exceptions\Request\Statuses\InternalServerErrorException;
use Saloon\Exceptions\Request\Statuses\NotFoundException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\Request;
use Splicewire\Client\GeneratedConnector;
use Splicewire\Client\Requests\EntityGovernanceRules\GetEntityGovernanceRule;
use Splicewire\Client\Requests\EntityGovernanceRules\ListEntityGovernanceRule;

/*
 * entity-management-build 05 (PL-24): the EntityGovernanceRules domain, Entreport's read of the entity-governance
 * rules' machine fields for the coverage states. The typed views are checked JSON projections of tower's
 * EntityGovernanceRuleData; no package the connector depends on declares that class.
 */

const EGOV_RULE = '1c9e2f4a-7b3d-4e5f-8a6b-2d4c6e8f0a1b';

function egovConnector(array $mock): GeneratedConnector
{
    $connector = new GeneratedConnector;
    $connector->withTokenAuth('tenant-token');
    $connector->withMockClient(new MockClient($mock));

    return $connector;
}

function egovRule(array $overrides = []): array
{
    return array_merge([
        'id' => EGOV_RULE,
        'ruleKey' => 'TN-ANN-0001',
        'requirementKey' => 'annual_report',
        'jurisdiction' => 'TN',
        'jurisdictions' => ['TN'],
        'title' => 'Llc Annual Report Member Scaled Fee',
        'body' => null,
        'source' => null,
        'hasMachine' => true,
        'filingBody' => 'Tennessee Secretary of State',
        'formCode' => null,
        'handoffCategory' => 'report',
        'periodCadence' => 'annual',
        'dueRule' => ['kind' => 'fiscal_year_offset', 'clock' => null],
        'feeSchedule' => ['kind' => 'per_member', 'amountCents' => 5000, 'minimumCents' => 30000, 'maximumCents' => 300000],
        'thresholds' => [],
        'inputs' => [['key' => 'member_count']],
        'citations' => [['label' => 'T.C.A. § 48-249-1017', 'sourceStatus' => 'unverified']],
        'consequence' => null,
        'consequenceCitations' => [],
        'sourceStatus' => 'unverified',
        'fidelity' => 'paraphrase',
        'checkedAt' => null,
    ], $overrides);
}

/*
 * The contract the flagship pins to its route table (splicewire/splicewire-app
 * tests/Boot/SdkEntityGovernanceRuleRouteContractTest.php registers exactly these strings as the domain).
 */
dataset('entity-governance-rules requests', [
    'entity-governance-rules.index' => [fn (): Request => new ListEntityGovernanceRule, 'GET', '/api/v1/entity-governance-rules'],
    'entity-governance-rules.show' => [fn (): Request => new GetEntityGovernanceRule('r1'), 'GET', '/api/v1/entity-governance-rules/r1'],
]);

test('each EntityGovernanceRules request sends the method and path of its flagship route', function (Closure $make, string $method, string $endpoint) {
    $request = $make();

    expect($request->getMethod()->value)->toBe($method)
        ->and($request->resolveEndpoint())->toBe($endpoint)
        ->and($request->headers()->get('Authorization'))->toBeNull()
        ->and($request->getAuthenticator())->toBeNull();
})->with('entity-governance-rules requests');

test('list returns the coverage rules, a rule without machine fields included', function () {
    $connector = egovConnector([
        ListEntityGovernanceRule::class => MockResponse::make(['data' => [
            egovRule(),
            egovRule(['id' => 'r2', 'ruleKey' => 'EGOV-GOODSTANDING-0001', 'jurisdiction' => null, 'jurisdictions' => ['TX', 'TN'], 'hasMachine' => false, 'feeSchedule' => null, 'citations' => []]),
        ], 'meta' => ['total' => 2]], 200),
    ]);

    $rules = $connector->entityGovernanceRules()->list(perPage: 50);

    expect($rules)->toHaveCount(2)
        ->and($rules[0]['ruleKey'])->toBe('TN-ANN-0001')
        ->and($rules[0]['feeSchedule']['amountCents'])->toBe(5000)
        ->and($rules[1]['hasMachine'])->toBeFalse()
        ->and($rules[1]['jurisdictions'])->toBe(['TX', 'TN']);

    $sent = $connector->getMockClient()->getLastPendingRequest();
    expect($sent->getRequest())->toBeInstanceOf(ListEntityGovernanceRule::class)
        ->and($sent->query()->all())->toBe(['perPage' => 50])
        ->and($sent->headers()->get('Authorization'))->toBe('Bearer tenant-token');
});

test('list returns an empty list when the page carries no data', function () {
    $connector = egovConnector([ListEntityGovernanceRule::class => MockResponse::make(['data' => []], 200)]);

    expect($connector->entityGovernanceRules()->list())->toBe([]);
});

test('show returns one rule with its machine fields', function () {
    $connector = egovConnector([
        GetEntityGovernanceRule::class => MockResponse::make(['data' => egovRule()], 200),
    ]);

    $rule = $connector->entityGovernanceRules()->show(EGOV_RULE);

    expect($rule['id'])->toBe(EGOV_RULE)
        ->and($rule['sourceStatus'])->toBe('unverified')
        ->and($rule['citations'][0]['label'])->toBe('T.C.A. § 48-249-1017');
    expect($connector->getMockClient()->getLastPendingRequest()->getUrl())
        ->toEndWith('/api/v1/entity-governance-rules/'.EGOV_RULE);
});

test('the raw responses keep every status', function () {
    $connector = egovConnector([GetEntityGovernanceRule::class => MockResponse::make(['message' => 'Not found'], 404)]);

    expect($connector->entityGovernanceRules()->showResponse('missing')->status())->toBe(404);
});

test('a typed EntityGovernanceRules view throws on a non-2xx answer', function (string $request, int $status, Closure $call, string $exception) {
    $connector = egovConnector([$request => MockResponse::make(['message' => 'refused'], $status)]);

    expect(fn () => $call($connector->entityGovernanceRules()))->toThrow($exception);
})->with([
    'list 403' => [ListEntityGovernanceRule::class, 403, fn ($r) => $r->list(), ForbiddenException::class],
    'list 500' => [ListEntityGovernanceRule::class, 500, fn ($r) => $r->list(), InternalServerErrorException::class],
    'show 404' => [GetEntityGovernanceRule::class, 404, fn ($r) => $r->show('r1'), NotFoundException::class],
    'show 403' => [GetEntityGovernanceRule::class, 403, fn ($r) => $r->show('r1'), ForbiddenException::class],
]);

test('show refuses an answer missing its identity', function (array $body) {
    $connector = egovConnector([GetEntityGovernanceRule::class => MockResponse::make($body, 200)]);

    expect(fn () => $connector->entityGovernanceRules()->show('r1'))->toThrow(UnexpectedValueException::class);
})->with([
    'no data' => [[]],
    'no id' => [['data' => egovRule(['id' => ''])]],
    'no ruleKey' => [['data' => egovRule(['ruleKey' => null])]],
]);
