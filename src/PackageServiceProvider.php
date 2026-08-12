<?php

namespace Splicewire\Client;

use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\ServiceProvider;
use Splicewire\Client\Console\ConnectCommand;

class PackageServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Canonical config lives under the `splicewire.*` namespace. Merge the
        // package default so consumers that haven't published it still resolve.
        $this->mergeConfigFrom(__DIR__.'/../config/splicewire.php', 'splicewire');

        $this->app->singleton(SplicewireConnector::class, function ($app) {
            // Token-only wiring (ADR-0108): base URL + a pre-minted PAT. There is
            // no password path — the connector bears the supplied bearer token.
            return new SplicewireConnector(
                // Canonical `splicewire.*` first, falling back to the legacy
                // `services.splicewire.*` keys so existing antennas keep working.
                baseUrl: config('splicewire.base_url')
                    ?? config('services.splicewire.url', env('SPLICEWIRE_BASE_URL', env('SPLICEWIRE_URL', ''))),
                token: config('splicewire.token')
                    ?? config('services.splicewire.token', env('SPLICEWIRE_TOKEN', env('SPLICEWIRE_API_TOKEN'))),
                cache: $app->make(Repository::class),
            );
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/splicewire.php' => $this->app->configPath('splicewire.php'),
            ], 'splicewire-config');

            $this->commands([
                ConnectCommand::class,
            ]);
        }
    }
}
