<?php

use Illuminate\Cache\ArrayStore;
use Illuminate\Cache\Repository;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Splicewire\Client\DeviceFlow\DeviceFlowConnector;
use Splicewire\Client\DeviceFlow\DeviceFlowStatus;
use Splicewire\Client\Requests\Auth\PollDeviceToken;
use Splicewire\Client\Requests\Auth\RequestDeviceCode;
use Splicewire\Client\SplicewireConnector;

/**
 * RFC 8628 device-authorization-grant flow, exercised the same way ConnectionTest exercises the
 * connector: real Saloon request/response wiring over MockClient, no Laravel app booted (this
 * package's suite is plain PHPUnit). `poll()`'s `$sleep` is injected so the loop advances without
 * a real wall-clock wait — we assert the recorded sleep intervals instead.
 */
function deviceFlow(): array
{
    $cache = new Repository(new ArrayStore);
    $connector = new SplicewireConnector('https://central.splicewire.test', null, $cache);
    $flow = new DeviceFlowConnector($connector);

    return [$connector, $flow];
}

test('happy path: requests a code, presents it, and returns the token once approved', function () {
    [$connector, $flow] = deviceFlow();

    $mock = new MockClient([
        RequestDeviceCode::class => MockResponse::make([
            'device_code' => 'dc_123',
            'user_code' => 'ABCD-EFGH',
            'verification_uri' => 'https://central.splicewire.test/device',
            'verification_uri_complete' => 'https://central.splicewire.test/device?user_code=ABCD-EFGH',
            'expires_in' => 600,
            'interval' => 5,
        ], 200),
        // Two pending polls, then approved.
        MockResponse::make(['error' => 'authorization_pending'], 400),
        MockResponse::make(['error' => 'authorization_pending'], 400),
        MockResponse::make(['access_token' => 'sat_narrow_scope_token', 'token_type' => 'Bearer'], 200),
    ]);
    $connector->withMockClient($mock);

    $issued = $flow->requestCode('acme-beam-site');

    expect($issued->deviceCode)->toBe('dc_123')
        ->and($issued->userCode)->toBe('ABCD-EFGH')
        ->and($issued->verificationUri)->toBe('https://central.splicewire.test/device')
        ->and($issued->interval)->toBe(5);

    $slept = [];
    $outcome = $flow->poll(
        deviceCode: $issued->deviceCode,
        interval: $issued->interval,
        timeoutSeconds: 60,
        sleep: function (int $seconds) use (&$slept) {
            $slept[] = $seconds;
        },
    );

    expect($outcome->status)->toBe(DeviceFlowStatus::Approved)
        ->and($outcome->accessToken)->toBe('sat_narrow_scope_token')
        ->and($slept)->toBe([5, 5]); // slept once per pending poll before the approved one

    $mock->assertSent(RequestDeviceCode::class);
    $mock->assertSentCount(3, PollDeviceToken::class);
});

test('failure mode: a denied device code stops the loop immediately', function () {
    [$connector, $flow] = deviceFlow();

    $mock = new MockClient([
        MockResponse::make(['error' => 'authorization_pending'], 400),
        MockResponse::make(['error' => 'access_denied'], 400),
        // If polling continued past denial, this would be consumed too — it must not be.
        MockResponse::make(['access_token' => 'should-not-be-reached'], 200),
    ]);
    $connector->withMockClient($mock);

    $slept = [];
    $outcome = $flow->poll('dc_denied', 5, 60, function (int $s) use (&$slept) {
        $slept[] = $s;
    });

    expect($outcome->status)->toBe(DeviceFlowStatus::Denied)
        ->and($outcome->accessToken)->toBeNull()
        ->and($slept)->toBe([5]);

    $mock->assertSentCount(2, PollDeviceToken::class);
});

test('failure mode: an expired device code is reported distinctly from denial', function () {
    [$connector, $flow] = deviceFlow();

    $mock = new MockClient([
        MockResponse::make(['error' => 'expired_token'], 400),
    ]);
    $connector->withMockClient($mock);

    $outcome = $flow->poll('dc_expired', 5, 60, fn (int $s) => null);

    expect($outcome->status)->toBe(DeviceFlowStatus::Expired);
});

test('a client-side timeout ceiling also surfaces as expired, even with no server signal', function () {
    [$connector, $flow] = deviceFlow();

    // Every poll comes back pending forever — only the timeout ceiling ends the loop. 15s
    // ceiling / 5s interval → polls at elapsed 0, 5, 10 (all < 15) before elapsed hits 15.
    $mock = new MockClient([
        MockResponse::make(['error' => 'authorization_pending'], 400),
        MockResponse::make(['error' => 'authorization_pending'], 400),
        MockResponse::make(['error' => 'authorization_pending'], 400),
    ]);
    $connector->withMockClient($mock);

    $slept = [];
    $outcome = $flow->poll('dc_stuck', 5, 15, function (int $s) use (&$slept) {
        $slept[] = $s;
    });

    expect($outcome->status)->toBe(DeviceFlowStatus::Expired)
        ->and($slept)->toBe([5, 5, 5]);

    $mock->assertSentCount(3, PollDeviceToken::class);
});

test('slow_down widens the poll interval rather than aborting', function () {
    [$connector, $flow] = deviceFlow();

    $mock = new MockClient([
        MockResponse::make(['error' => 'slow_down'], 400),
        MockResponse::make(['access_token' => 'sat_after_slowdown'], 200),
    ]);
    $connector->withMockClient($mock);

    $slept = [];
    $outcome = $flow->poll('dc_slow', 5, 60, function (int $s) use (&$slept) {
        $slept[] = $s;
    });

    expect($outcome->status)->toBe(DeviceFlowStatus::Approved)
        ->and($outcome->accessToken)->toBe('sat_after_slowdown')
        // slow_down bumps the interval by 5 before the (single) recorded sleep.
        ->and($slept)->toBe([10]);
});
