<?php

use Splicewire\Client\SplicewireConnector;
use Illuminate\Cache\Repository;

// Live integration test — only runs when real credentials are present in .env.
test('SplicewireConnector can get auth token', function () {
    $url = env('SPLICEWIRE_URL') ?? env('SPLICEWIRE_BASE_URL');
    $user = env('SPLICEWIRE_USER');
    $password = env('SPLICEWIRE_PASSWORD');

    if (! $url || ! $user || ! $password) {
        $this->markTestSkipped('Live Splicewire credentials not configured (.env).');
    }

    $cache = new Repository(new \Illuminate\Cache\ArrayStore());
    $splicewire = new SplicewireConnector($url, $user, $password, $cache);
    $authToken = $splicewire->getStoredAuthToken();

    expect($authToken['status'])->toBe('success');
    expect($authToken['data']['access_token'])->toBeString();
});
