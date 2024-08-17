<?php

use Splicewire\Client\SplicewireConnector;
use Illuminate\Cache\Repository;

$cache = new Repository(new \Illuminate\Cache\ArrayStore());
$splicewire = new SplicewireConnector(env('SPLICEWIRE_URL'), env('SPLICEWIRE_USER'), env('SPLICEWIRE_PASSWORD'), $cache);
$authToken = $splicewire->getStoredAuthToken();

test('SplicewireConnector can get auth token', function () use ($authToken) {
    expect($authToken['status'])->toBe('success');
    expect($authToken['data']['access_token'])->toBeString();
});
