<?php

use Illuminate\Container\Container;
use Illuminate\Support\Arr;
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

// review-r1 (HIGH): FILTER_VALIDATE_BOOL reads '' and unparseable text as false, so an emptied or mistyped key switched
// verification off in production. Only an explicit boolean overrides; anything else falls back to the posture.
it('keeps verifying in production when the override is blank, whitespace or unparseable', function (string $override) {
    $_SERVER['APP_ENV'] = 'production';
    $_SERVER['SPLICEWIRE_HTTP_VERIFY'] = $override;

    expect(connectorVerify())->toBeTrue();
})->with(['empty' => '', 'whitespace' => '   ', 'garbage' => 'verify-please', 'typo' => 'flase']);

it('keeps the old non-production behavior when the override is blank or unparseable', function (string $override) {
    $_SERVER['APP_ENV'] = 'local';
    $_SERVER['SPLICEWIRE_HTTP_VERIFY'] = $override;

    expect(connectorVerify())->toBeFalse();
})->with(['empty' => '', 'whitespace' => '   ', 'garbage' => 'verify-please']);

it('accepts every boolean spelling as an explicit override', function (string $env, string $override, bool $verify) {
    $_SERVER['APP_ENV'] = $env;
    $_SERVER['SPLICEWIRE_HTTP_VERIFY'] = $override;

    expect(connectorVerify())->toBe($verify);
})->with([
    ['production', '0', false], ['production', 'off', false], ['production', 'no', false], ['production', ' FALSE ', false],
    ['local', '1', true], ['local', 'on', true], ['local', 'yes', true], ['local', ' True ', true],
]);

// Under `config:cache`, env() outside a config file reads null, so an env-only posture took a production host for a
// non-production one and shipped TLS-off. A booted container's config is read first; env() is only the harness path.
it('reads the booted config first, so a cached production config keeps verifying', function (mixed $override, bool $verify) {
    $previous = Container::getInstance();
    $container = new Container;
    $container->instance('config', new class(['app' => ['env' => 'production'], 'splicewire' => ['connector' => ['http_verify' => $override]]])
    {
        public function __construct(private array $items) {}

        public function get(string $key, mixed $default = null): mixed
        {
            return Arr::get($this->items, $key, $default);
        }
    });
    Container::setInstance($container);

    try {
        expect(connectorVerify())->toBe($verify);
    } finally {
        Container::setInstance($previous);
    }
})->with(['unset' => [null, true], 'empty' => ['', true], 'explicit false' => [false, false], 'explicit "false"' => ['false', false]]);
