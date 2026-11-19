<?php

use Illuminate\Container\Container;
use Illuminate\Support\Arr;
use Splicewire\Client\SplicewireConnector;

/*
 * fail-closed-guards ticket 03 (A6-6): TLS verification defaults by posture — production verifies,
 * every non-production host keeps the old byte-identical behavior, `splicewire.connector.http_verify`
 * (SPLICEWIRE_HTTP_VERIFY, read in config/splicewire/connector.php) overrides either way. The old
 * unconditional `'verify' => false` shipped TLS-off to all 13 declaring consumers with no key to turn it on.
 *
 * env-inventory 03: the connector reads env() only in its config file, so every case here sets CONFIG on a
 * bound container — the way a booted (or `config:cache`d) host delivers it — not the process environment.
 */

function connectorProbe(): SplicewireConnector
{
    return new class('https://probe.test', null, new \Illuminate\Cache\Repository(new \Illuminate\Cache\ArrayStore)) extends SplicewireConnector
    {
        public function exposedDefaultConfig(): array
        {
            return $this->defaultConfig();
        }

        public function exposedDefaultQuery(): array
        {
            return $this->defaultQuery();
        }
    };
}

/** Run $probe with a container whose `config` holds $items; restores the previous container. */
function withConnectorConfig(array $items, Closure $probe): mixed
{
    $previous = Container::getInstance();
    $container = new Container;
    $container->instance('config', new class($items)
    {
        public function __construct(private array $items) {}

        public function get(string $key, mixed $default = null): mixed
        {
            return Arr::get($this->items, $key, $default);
        }
    });
    Container::setInstance($container);

    try {
        return $probe();
    } finally {
        Container::setInstance($previous);
    }
}

function connectorVerify(?string $appEnv, mixed $override = null): bool
{
    return withConnectorConfig(
        ['app' => ['env' => $appEnv], 'splicewire' => ['connector' => ['http_verify' => $override]]],
        fn () => connectorProbe()->exposedDefaultConfig()['verify'],
    );
}

it('does not verify on a non-production host — the .test fleet keeps its behavior', function () {
    expect(connectorVerify('local'))->toBeFalse();
});

it('verifies in production', function () {
    expect(connectorVerify('production'))->toBeTrue();
});

it('honours the config override in both directions', function () {
    expect(connectorVerify('local', 'true'))->toBeTrue()
        ->and(connectorVerify('production', 'false'))->toBeFalse();
});

// review-r1 (HIGH): FILTER_VALIDATE_BOOL reads '' and unparseable text as false, so an emptied or mistyped key switched
// verification off in production. Only an explicit boolean overrides; anything else falls back to the posture.
it('keeps verifying in production when the override is blank, whitespace or unparseable', function (string $override) {
    expect(connectorVerify('production', $override))->toBeTrue();
})->with(['empty' => '', 'whitespace' => '   ', 'garbage' => 'verify-please', 'typo' => 'flase']);

it('keeps the old non-production behavior when the override is blank or unparseable', function (string $override) {
    expect(connectorVerify('local', $override))->toBeFalse();
})->with(['empty' => '', 'whitespace' => '   ', 'garbage' => 'verify-please']);

it('accepts every boolean spelling as an explicit override', function (string $env, string $override, bool $verify) {
    expect(connectorVerify($env, $override))->toBe($verify);
})->with([
    ['production', '0', false], ['production', 'off', false], ['production', 'no', false], ['production', ' FALSE ', false],
    ['local', '1', true], ['local', 'on', true], ['local', 'yes', true], ['local', ' True ', true],
]);

// Under `config:cache`, env() outside a config file reads null, so an env-only posture took a production host for a
// non-production one and shipped TLS-off. The booted config is the only source.
it('reads the booted config, so a cached production config keeps verifying', function (mixed $override, bool $verify) {
    expect(connectorVerify('production', $override))->toBe($verify);
})->with(['unset' => [null, true], 'empty' => ['', true], 'explicit false' => [false, false], 'explicit "false"' => ['false', false]]);

// env-inventory 03: the process environment is never read outside config/. A planted SPLICEWIRE_HTTP_VERIFY or APP_ENV
// with no config behind it changes nothing; a harness with no booted container gets the unset-key posture.
it('ignores the process environment outside config/', function () {
    $_SERVER['APP_ENV'] = $_ENV['APP_ENV'] = 'production';
    $_SERVER['SPLICEWIRE_HTTP_VERIFY'] = $_ENV['SPLICEWIRE_HTTP_VERIFY'] = 'true';
    $_SERVER['SPLICEWIRE_HTTP_TIMEOUT'] = $_ENV['SPLICEWIRE_HTTP_TIMEOUT'] = '7';
    $_SERVER['SPLICEWIRE_XDEBUG'] = $_ENV['SPLICEWIRE_XDEBUG'] = '1';

    try {
        $config = withConnectorConfig([], fn () => connectorProbe()->exposedDefaultConfig());
        $query = withConnectorConfig([], fn () => connectorProbe()->exposedDefaultQuery());

        expect($config['verify'])->toBeFalse()
            ->and($config['timeout'])->toBe(180)
            ->and($query)->toBe([]);
    } finally {
        unset($_SERVER['APP_ENV'], $_ENV['APP_ENV'], $_SERVER['SPLICEWIRE_HTTP_VERIFY'], $_ENV['SPLICEWIRE_HTTP_VERIFY'],
            $_SERVER['SPLICEWIRE_HTTP_TIMEOUT'], $_ENV['SPLICEWIRE_HTTP_TIMEOUT'], $_SERVER['SPLICEWIRE_XDEBUG'], $_ENV['SPLICEWIRE_XDEBUG']);
    }
});

it('honours splicewire.connector.http_timeout, and defaults to 180 s', function () {
    expect(withConnectorConfig(['splicewire' => ['connector' => ['http_timeout' => 42]]], fn () => connectorProbe()->exposedDefaultConfig()['timeout']))->toBe(42)
        ->and(withConnectorConfig([], fn () => connectorProbe()->exposedDefaultConfig()['timeout']))->toBe(180);
});

it('honours splicewire.connector.xdebug, and sends no Xdebug session by default', function () {
    expect(withConnectorConfig(['splicewire' => ['connector' => ['xdebug' => true]]], fn () => connectorProbe()->exposedDefaultQuery()))
        ->toBe(['XDEBUG_SESSION_START' => 'SPLICEWIRECONNECTOR'])
        ->and(withConnectorConfig(['splicewire' => ['connector' => ['xdebug' => false]]], fn () => connectorProbe()->exposedDefaultQuery()))->toBe([])
        ->and(withConnectorConfig([], fn () => connectorProbe()->exposedDefaultQuery()))->toBe([]);
});

// The shipped config file is where the env names live: SPLICEWIRE_HTTP_TIMEOUT / SPLICEWIRE_XDEBUG reach the class only
// through it.
it('declares http_timeout and xdebug in config/splicewire/connector.php, reading their env keys', function () {
    $_SERVER['SPLICEWIRE_HTTP_TIMEOUT'] = $_ENV['SPLICEWIRE_HTTP_TIMEOUT'] = '33';
    $_SERVER['SPLICEWIRE_XDEBUG'] = $_ENV['SPLICEWIRE_XDEBUG'] = 'true';

    try {
        $config = require __DIR__.'/../config/splicewire/connector.php';
    } finally {
        unset($_SERVER['SPLICEWIRE_HTTP_TIMEOUT'], $_ENV['SPLICEWIRE_HTTP_TIMEOUT'], $_SERVER['SPLICEWIRE_XDEBUG'], $_ENV['SPLICEWIRE_XDEBUG']);
    }

    expect($config['http_timeout'])->toBe(33)->and($config['xdebug'])->toBeTrue();
});
