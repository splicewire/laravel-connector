<?php

use Illuminate\Cache\ArrayStore;
use Illuminate\Cache\Repository;
use Saloon\Exceptions\Request\Statuses\ForbiddenException;
use Saloon\Exceptions\Request\Statuses\NotFoundException;
use Saloon\Exceptions\Request\Statuses\UnauthorizedException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Splicewire\Client\Requests\GuestTokens\DeleteGuestToken;
use Splicewire\Client\Requests\GuestTokens\GetT;
use Splicewire\Client\Requests\Intake\FormSection;
use Splicewire\Client\Requests\Intake\UpdateSection;
use Splicewire\Client\SplicewireConnector;

// entity-management-build 03: the connector half of the existing intake and guest routes. Two request contexts:
// the satellite's service connector (bearer, never `X-Guest-Token`) and the guest-only connector (`X-Guest-Token`,
// never a bearer). The platform unions a bearer with a guest link, so a guest call that leaked the service bearer
// would stop refusing an expired link and would attribute the write to the service principal.

const GUEST_TENANT_HOST = 'https://acme.app.splicewire.test';
const GUEST_ENTITY = '70bd159c-e971-4532-b175-6dd49d2ea2c8';

function serviceIntakeConnector(array $mock): SplicewireConnector
{
    $connector = new SplicewireConnector(GUEST_TENANT_HOST, 'service-token', new Repository(new ArrayStore));
    $connector->withMockClient(new MockClient($mock));

    return $connector;
}

function guestIntakeConnector(array $mock, string $token = 'guest-link-token'): SplicewireConnector
{
    $connector = SplicewireConnector::guest(GUEST_TENANT_HOST, $token, new Repository(new ArrayStore));
    $connector->withMockClient(new MockClient($mock));

    return $connector;
}

function lastSent(SplicewireConnector $connector): PendingRequest
{
    return $connector->getMockClient()->getLastPendingRequest();
}

$sectionForm = [
    'id' => GUEST_ENTITY,
    'name' => 'Acme LLC',
    'sections' => [['key' => 'registered_agent', 'schema' => ['type' => 'object']]],
];

// --- the service connector -----------------------------------------------------------------------------------------

test('intake()->sectionForm reads one section form under the service bearer', function () use ($sectionForm) {
    $connector = serviceIntakeConnector([FormSection::class => MockResponse::make($sectionForm, 200)]);

    $form = $connector->intake()->sectionForm(GUEST_ENTITY, 'registered_agent');

    expect($form)->toBe($sectionForm);

    $sent = lastSent($connector);
    expect($sent->getMethod()->value)->toBe('GET')
        ->and($sent->getUrl())->toBe(GUEST_TENANT_HOST.'/api/v1/intake/entities/'.GUEST_ENTITY.'/sections/registered_agent/form')
        ->and($sent->headers()->get('Authorization'))->toBe('Bearer service-token')
        ->and($sent->headers()->get(SplicewireConnector::GUEST_TOKEN_HEADER))->toBeNull();
});

test('intake()->sectionForm throws on a refused or unknown section', function (int $status, string $exception) {
    $connector = serviceIntakeConnector([FormSection::class => MockResponse::make(['message' => 'refused'], $status)]);

    expect(fn () => $connector->intake()->sectionForm(GUEST_ENTITY, 'registered_agent'))->toThrow($exception);
})->with([
    // 02 measured 403 on an entity the service principal does not steward, and 404 for the dashed key.
    'not the steward' => [403, ForbiddenException::class],
    'dashed section key' => [404, NotFoundException::class],
]);

test('guestTokens()->revoke deletes the link by id under the service bearer', function () {
    // The fresh host answers 204 with no body (the spec still declares a 200 list).
    $connector = serviceIntakeConnector([DeleteGuestToken::class => MockResponse::make('', 204)]);

    expect($connector->guestTokens()->revoke('8d0f1f0e-3c1b-4b8e-9a51-1f6f1c0d2a11'))->toBe([]);

    $sent = lastSent($connector);
    expect($sent->getMethod()->value)->toBe('DELETE')
        ->and($sent->getUrl())->toBe(GUEST_TENANT_HOST.'/splice/tower/guest-tokens/8d0f1f0e-3c1b-4b8e-9a51-1f6f1c0d2a11')
        ->and($sent->headers()->get('Authorization'))->toBe('Bearer service-token')
        ->and($sent->headers()->get(SplicewireConnector::GUEST_TOKEN_HEADER))->toBeNull();
});

test('guestTokens()->revoke throws on a link the caller may not manage (404, never an empty record)', function () {
    $connector = serviceIntakeConnector([DeleteGuestToken::class => MockResponse::make(['message' => 'Not found.'], 404)]);

    expect(fn () => $connector->guestTokens()->revoke('8d0f1f0e-3c1b-4b8e-9a51-1f6f1c0d2a11'))
        ->toThrow(NotFoundException::class);
});

// --- the guest-only connector --------------------------------------------------------------------------------------

test('the guest-only connector carries X-Guest-Token and no Authorization on every guest method', function (string $request, Closure $call) use ($sectionForm) {
    $connector = guestIntakeConnector([
        FormSection::class => MockResponse::make($sectionForm, 200),
        UpdateSection::class => MockResponse::make(['submissionId' => 'sub_1'], 201),
        GetT::class => MockResponse::make(['landingUrl' => '/intake', 'scope' => 'entity:intake:x', 'role' => 'submitter'], 200),
    ]);

    $call($connector);

    $sent = lastSent($connector);
    expect($sent->getRequest())->toBeInstanceOf($request)
        ->and($sent->headers()->get('Authorization'))->toBeNull()
        ->and($sent->headers()->get(SplicewireConnector::GUEST_TOKEN_HEADER))->toBe('guest-link-token')
        ->and($connector->isGuestOnly())->toBeTrue();
})->with([
    'guestSectionForm' => [FormSection::class, fn (SplicewireConnector $c) => $c->intake()->guestSectionForm(GUEST_ENTITY, 'registered_agent')],
    'guestSubmitSection' => [UpdateSection::class, fn (SplicewireConnector $c) => $c->intake()->guestSubmitSection(GUEST_ENTITY, 'registered_agent', ['name' => 'Agent Co'])],
    'resolve' => [GetT::class, fn (SplicewireConnector $c) => $c->guestTokens()->resolve('guest-link-token')],
]);

test('intake()->guestSectionForm reads the section form on the tenant host', function () use ($sectionForm) {
    $connector = guestIntakeConnector([FormSection::class => MockResponse::make($sectionForm, 200)]);

    expect($connector->intake()->guestSectionForm(GUEST_ENTITY, 'registered_agent'))->toBe($sectionForm);

    $sent = lastSent($connector);
    expect($sent->getMethod()->value)->toBe('GET')
        // 02: with no bearer the platform resolves the tenant from the subdomain host.
        ->and($sent->getUrl())->toBe(GUEST_TENANT_HOST.'/api/v1/intake/entities/'.GUEST_ENTITY.'/sections/registered_agent/form');
});

test('intake()->guestSubmitSection posts the fields and returns the submission', function () {
    $connector = guestIntakeConnector([UpdateSection::class => MockResponse::make(['submissionId' => 'sub_1'], 201)]);

    $body = $connector->intake()->guestSubmitSection(GUEST_ENTITY, 'registered_agent', ['name' => 'Agent Co']);

    expect($body)->toBe(['submissionId' => 'sub_1']);

    $sent = lastSent($connector);
    expect($sent->getMethod()->value)->toBe('POST')
        ->and($sent->getUrl())->toBe(GUEST_TENANT_HOST.'/api/v1/intake/entities/'.GUEST_ENTITY.'/sections/registered_agent')
        ->and($sent->body()->all())->toBe(['fields' => ['name' => 'Agent Co']]);
});

test('guest methods throw when the platform refuses the link', function (Closure $call, int $status, string $exception, string $request) {
    $connector = guestIntakeConnector([
        $request => MockResponse::make(['message' => 'refused'], $status),
    ]);

    expect(fn () => $call($connector))->toThrow($exception);
})->with([
    // PX-5 guest test 2: an expired or revoked link is a 401 (`Invalid or expired guest token.`).
    'expired form read' => [fn (SplicewireConnector $c) => $c->intake()->guestSectionForm(GUEST_ENTITY, 'registered_agent'), 401, UnauthorizedException::class, FormSection::class],
    'expired submit' => [fn (SplicewireConnector $c) => $c->intake()->guestSubmitSection(GUEST_ENTITY, 'registered_agent', []), 401, UnauthorizedException::class, UpdateSection::class],
    'expired resolve' => [fn (SplicewireConnector $c) => $c->guestTokens()->resolve('guest-link-token'), 401, UnauthorizedException::class, GetT::class],
    // PX-5 guest test 3: a delegate link aimed at another section is a 403.
    'other section form read' => [fn (SplicewireConnector $c) => $c->intake()->guestSectionForm(GUEST_ENTITY, 'tax_posture'), 403, ForbiddenException::class, FormSection::class],
    'other section submit' => [fn (SplicewireConnector $c) => $c->intake()->guestSubmitSection(GUEST_ENTITY, 'tax_posture', []), 403, ForbiddenException::class, UpdateSection::class],
]);

test('guestTokens()->resolve returns the landing destination', function () {
    $connector = guestIntakeConnector([
        // The fresh host answers the resolve unenveloped (the spec still declares `data`).
        GetT::class => MockResponse::make([
            'landingUrl' => '/intake/entities/'.GUEST_ENTITY.'/sections/registered_agent',
            'scope' => 'entity:intake:'.GUEST_ENTITY.':registered_agent',
            'role' => 'submitter',
        ], 200),
    ]);

    $resolved = $connector->guestTokens()->resolve('guest-link-token');

    expect($resolved['scope'])->toBe('entity:intake:'.GUEST_ENTITY.':registered_agent');
    expect(lastSent($connector)->getUrl())->toBe(GUEST_TENANT_HOST.'/api/v1/t/guest-link-token');
});

test('a guest-only connector refuses a bearer, and the service connector never carries the guest header', function () {
    $guest = SplicewireConnector::guest(GUEST_TENANT_HOST, 'guest-link-token', new Repository(new ArrayStore));

    expect(fn () => $guest->withTokenAuth('service-token'))->toThrow(LogicException::class, 'never carries a bearer');

    $service = new SplicewireConnector(GUEST_TENANT_HOST, 'service-token', new Repository(new ArrayStore));
    expect($service->isGuestOnly())->toBeFalse()
        ->and($service->headers()->get(SplicewireConnector::GUEST_TOKEN_HEADER))->toBeNull();
});

test('a guest-only connector needs a guest token', function () {
    expect(fn () => SplicewireConnector::guest(GUEST_TENANT_HOST, '  ', new Repository(new ArrayStore)))
        ->toThrow(InvalidArgumentException::class);
});
