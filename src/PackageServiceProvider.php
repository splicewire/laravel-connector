<?php

namespace Splicewire\Client;

use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\ServiceProvider;

class PackageServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SplicewireConnector::class, function ($app) {
            return new SplicewireConnector(
                baseUrl: config('services.splicewire.url', env('SPLICEWIRE_URL', '')),
                user: config('services.splicewire.user', env('SPLICEWIRE_USER', '')),
                password: config('services.splicewire.password', env('SPLICEWIRE_PASSWORD', '')),
                cache: $app->make(Repository::class),
                token: config('services.splicewire.token', env('SPLICEWIRE_API_TOKEN')),
            );
        });
    }
}
