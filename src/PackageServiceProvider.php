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
                baseUrl: config('services.splicewire.base_url', env('SPLICEWIRE_API_URL', '')),
                user: config('services.splicewire.user', env('SPLICEWIRE_API_USER', '')),
                password: config('services.splicewire.password', env('SPLICEWIRE_API_PASSWORD', '')),
                cache: $app->make(Repository::class),
            );
        });
    }
}
