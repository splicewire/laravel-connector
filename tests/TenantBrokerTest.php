<?php

use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Splicewire\Client\Data\Tenant;
use Splicewire\Client\GeneratedConnector;
use Splicewire\Client\Requests\TenantBroker\CreateTenant;
use Splicewire\Client\Requests\TenantBroker\GetTenant;
use Splicewire\Client\Requests\TenantBroker\ListChild;

function brokerConnector(array $mock): GeneratedConnector
{
    $connector = new GeneratedConnector;
    // The satellite's tenant:provision service token authenticates the broker surface.
    $connector->withTokenAuth('service-token');
    $connector->withMockClient(new MockClient($mock));

    return $connector;
}

test('tenants()->create provisions a brokered child and returns a typed 202 record', function () {
    $connector = brokerConnector([
        CreateTenant::class => MockResponse::make([
            'data' => [
                'id' => 'acme-shop',
                'slug' => 'acme-shop',
                'provisioningStatus' => 'pending',
                'parentTenantId' => 'acme',
            ],
        ], 202),
    ]);

    $tenant = $connector->tenants()->create(['slug' => 'shop', 'callback_url' => 'https://acme.test/hook']);

    expect($tenant)->toBeInstanceOf(Tenant::class)
        ->and($tenant->id)->toBe('acme-shop')
        ->and($tenant->parentTenantId)->toBe('acme')
        ->and($tenant->status)->toBe('pending')
        ->and($tenant->isActive())->toBeFalse();

    $connector->getMockClient()->assertSent(function ($request): bool {
        return $request instanceof CreateTenant
            && $request->body()->all()['slug'] === 'shop';
    });

    // The service token authenticates the broker surface (applied at send time).
    expect($connector->getMockClient()->getLastPendingRequest()->headers()->get('Authorization'))
        ->toBe('Bearer service-token');
});

test('tenants()->create sends the complete provisioning contract in camel case', function () {
    $connector = brokerConnector([
        CreateTenant::class => MockResponse::make([
            'data' => [
                'id' => 'acme-shop',
                'slug' => 'acme-shop',
                'provisioningStatus' => 'pending',
                'parentTenantId' => 'acme',
            ],
        ], 202),
    ]);

    $connector->tenants()->create([
        'slug' => 'shop',
        'name' => 'Acme Shop',
        'ownerEmail' => 'owner@acme.test',
        'planSlug' => 'growth',
        'storage' => 'schema',
        'scaffoldPackSlugs' => ['commerce', 'support'],
        'commitmentMonths' => 12,
        'callbackUrl' => 'https://acme.test/provisioning',
        'callbackToken' => 'callback-secret',
        'parentTenantId' => 'acme',
    ]);

    expect($connector->getMockClient()->getLastPendingRequest()->body()->all())->toBe([
        'slug' => 'shop',
        'name' => 'Acme Shop',
        'ownerEmail' => 'owner@acme.test',
        'planSlug' => 'growth',
        'storage' => 'schema',
        'scaffoldPackSlugs' => ['commerce', 'support'],
        'commitmentMonths' => 12,
        'callbackUrl' => 'https://acme.test/provisioning',
        'callbackToken' => 'callback-secret',
        'parentTenantId' => 'acme',
    ]);
});

test('tenants()->show reports a brokered child current status', function () {
    $connector = brokerConnector([
        GetTenant::class => MockResponse::make([
            'data' => ['id' => 'acme-shop', 'slug' => 'acme-shop', 'provisioningStatus' => 'active'],
        ], 200),
    ]);

    $tenant = $connector->tenants()->show('acme-shop');

    expect($tenant->isActive())->toBeTrue()
        ->and($tenant->slug)->toBe('acme-shop');
});

test('tenants()->listChildren returns the brokered children as typed records', function () {
    $connector = brokerConnector([
        ListChild::class => MockResponse::make([
            'data' => [
                ['id' => 'acme-shop', 'slug' => 'acme-shop', 'parentTenantId' => 'acme', 'provisioningStatus' => 'active'],
                ['id' => 'acme-cafe', 'slug' => 'acme-cafe', 'parentTenantId' => 'acme', 'provisioningStatus' => 'pending'],
            ],
        ], 200),
    ]);

    $children = $connector->tenants()->listChildren('acme');

    expect($children)->toHaveCount(2)
        ->and($children[0])->toBeInstanceOf(Tenant::class)
        ->and($children[0]->id)->toBe('acme-shop')
        ->and($children[1]->parentTenantId)->toBe('acme');

    $connector->getMockClient()->assertSent(fn ($request): bool => $request instanceof ListChild
        && $request->resolveEndpoint() === '/api/v1/broker/tenants/acme/children');
});

test('a full server-shaped tenant envelope deserializes into an active typed record', function () {
    // Mirrors the real `TenantData` output (camelCase, `output => null` in the platform's
    // config/data.php): `provisioningStatus`, `parentTenantId`, `primaryHost`. The platform's
    // own contract test guards that the live response keeps these keys, so this stays honest.
    $connector = brokerConnector([
        GetTenant::class => MockResponse::make([
            'data' => [
                'id' => 'acme-shop',
                'slug' => 'acme-shop',
                'name' => 'Acme Shop',
                'provisioningStatus' => 'active',
                'parentTenantId' => 'acme',
                'ownerEmail' => null,
                'primaryHost' => 'acme-shop.app.splicewire.test',
                'isSuspended' => false,
                'isBusy' => false,
                'entitlements' => [],
                'domains' => [],
            ],
        ], 200),
    ]);

    $tenant = $connector->tenants()->show('acme-shop');

    expect($tenant->isActive())->toBeTrue()
        ->and($tenant->parentTenantId)->toBe('acme')
        ->and($tenant->host)->toBe('acme-shop.app.splicewire.test');
});

// gap-assessment-build 02/03: the broker create 202 is BrokeredTenantAckData, which hands the brokered child's
// per-child satellite token over once. The typed view is the Tenant spine, so the token rides `attributes`.
test('tenants()->create carries the once-only satelliteToken from the 202 ack', function () {
    $connector = brokerConnector([
        CreateTenant::class => MockResponse::make([
            'data' => [
                'id' => 'acme-shop',
                'slug' => 'acme-shop',
                'provisioningStatus' => 'pending',
                'satelliteToken' => '17|child-scoped-plaintext',
            ],
        ], 202),
    ]);

    $tenant = $connector->tenants()->create(['slug' => 'shop']);

    expect($tenant)->toBeInstanceOf(Tenant::class)
        ->and($tenant->get('satelliteToken'))->toBe('17|child-scoped-plaintext')
        ->and($tenant->attributes)->toHaveKey('satelliteToken')
        ->and($tenant->status)->toBe('pending');
});

test('tenants()->create leaves satelliteToken null when the ack carries none', function () {
    $connector = brokerConnector([
        CreateTenant::class => MockResponse::make([
            'data' => [
                'id' => 'direct',
                'slug' => 'direct',
                'provisioningStatus' => 'pending',
                'satelliteToken' => null,
            ],
        ], 202),
    ]);

    expect($connector->tenants()->create(['slug' => 'direct'])->get('satelliteToken'))->toBeNull();
});
