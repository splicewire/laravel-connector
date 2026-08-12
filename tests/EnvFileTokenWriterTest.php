<?php

use Splicewire\Client\DeviceFlow\EnvFileTokenWriter;

function tempEnvFile(string $contents): string
{
    $path = tempnam(sys_get_temp_dir(), 'splicewire-env-');
    file_put_contents($path, $contents);

    return $path;
}

test('appends SPLICEWIRE_TOKEN when the key is absent', function () {
    $path = tempEnvFile("APP_NAME=Test\nAPP_ENV=local\n");

    $writer = new EnvFileTokenWriter($path);
    expect($writer->write('sat_abc123'))->toBeTrue();

    $contents = file_get_contents($path);
    expect($contents)->toContain('APP_NAME=Test')
        ->and($contents)->toContain('SPLICEWIRE_TOKEN=sat_abc123');

    unlink($path);
});

test('replaces an existing SPLICEWIRE_TOKEN line in place — device-flow and manual paste converge on the same on-disk state', function () {
    $path = tempEnvFile("APP_NAME=Test\nSPLICEWIRE_TOKEN=old-stale-token\nAPP_ENV=local\n");

    $writer = new EnvFileTokenWriter($path);
    $writer->write('sat_fresh456');

    $contents = file_get_contents($path);
    expect(substr_count($contents, 'SPLICEWIRE_TOKEN='))->toBe(1)
        ->and($contents)->toContain('SPLICEWIRE_TOKEN=sat_fresh456')
        ->and($contents)->not->toContain('old-stale-token')
        // Untouched neighbouring keys.
        ->and($contents)->toContain('APP_NAME=Test')
        ->and($contents)->toContain('APP_ENV=local');

    unlink($path);
});

test('quotes a value containing whitespace', function () {
    $path = tempEnvFile("APP_NAME=Test\n");

    (new EnvFileTokenWriter($path))->write('token with spaces');

    expect(file_get_contents($path))->toContain('SPLICEWIRE_TOKEN="token with spaces"');

    unlink($path);
});

test('returns false and writes nothing when the .env file does not exist', function () {
    $missing = sys_get_temp_dir().'/splicewire-does-not-exist-'.uniqid().'.env';

    $writer = new EnvFileTokenWriter($missing);

    expect($writer->write('sat_abc123'))->toBeFalse()
        ->and(is_file($missing))->toBeFalse();
});
