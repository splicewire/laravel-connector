<?php

use Splicewire\Client\SplicewireConnector;

/*
 * fail-closed-guards ticket 03 (A6-6): TLS verification defaults by posture — production verifies,
 * every non-production host keeps the old byte-identical behavior, SPLICEWIRE_HTTP_VERIFY overrides
 * either way. The old unconditional `'verify' => false` shipped TLS-off to all 13 declaring
 * consumers with no key to turn it on.
 */

function connectorVerify(): bool
{
    $probe = new class('https://probe.test', null, new \Illuminate\Cache\Repository(new \Illuminate\Cache\ArrayStore)) extends SplicewireConnector
    {
        public function exposedDefaultConfig(): array
        {
            return $this->defaultConfig();
        }
    };

    return $probe->exposedDefaultConfig()['verify'];
}

beforeEach(function () {
    unset($_SERVER['SPLICEWIRE_HTTP_VERIFY'], $_SERVER['APP_ENV'], $_ENV['SPLICEWIRE_HTTP_VERIFY'], $_ENV['APP_ENV']);
});

afterEach(function () {
    unset($_SERVER['SPLICEWIRE_HTTP_VERIFY'], $_SERVER['APP_ENV'], $_ENV['SPLICEWIRE_HTTP_VERIFY'], $_ENV['APP_ENV']);
});

it('does not verify on a non-production host — the .test fleet keeps its behavior', function () {
    $_SERVER['APP_ENV'] = 'local';

    expect(connectorVerify())->toBeFalse();
});

it('verifies in production', function () {
    // env() reads $_SERVER first (the estate's spend-guard lesson), so plant the posture there.
    $_SERVER['APP_ENV'] = 'production';

    expect(connectorVerify())->toBeTrue();
});

it('honours the env override in both directions', function () {
    $_SERVER['APP_ENV'] = 'local';
    $_SERVER['SPLICEWIRE_HTTP_VERIFY'] = 'true';
    expect(connectorVerify())->toBeTrue();

    $_SERVER['APP_ENV'] = 'production';
    $_SERVER['SPLICEWIRE_HTTP_VERIFY'] = 'false';
    expect(connectorVerify())->toBeFalse();
});
