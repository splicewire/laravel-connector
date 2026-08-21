<?php

namespace Splicewire\Client;

use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\ServiceProvider;
use Splicewire\Client\Console\ConnectCommand;

class PackageServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Canonical config is `splicewire.connector.*` — a package sub-key of the product root, the
        // same shape every other splicewire package uses (`splicewire.composition`,
        // `splicewire.knowledge`, …). It previously sat on the ROOT itself (`splicewire.base_url`),
        // which put six generic names in a namespace sites also add their own keys to.
        $this->mergeConfigFrom(__DIR__.'/../config/splicewire/connector.php', 'splicewire.connector');

        $this->app->singleton(SplicewireConnector::class, function ($app) {
            // Token-only wiring (ADR-0108): base URL + a pre-minted PAT. There is
            // no password path — the connector bears the supplied bearer token.
            // One key each, no fallback chain. The `services.splicewire.*` legacy path is gone: a
            // reader that silently accepts an old key is how a half-finished rename survives, and the
            // config file's own defaults already read the same SPLICEWIRE_* env vars that path did.
            return new SplicewireConnector(
                baseUrl: (string) config('splicewire.connector.base_url', ''),
                token: config('splicewire.connector.token'),
                cache: $app->make(Repository::class),
            );
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/splicewire/connector.php' => $this->app->configPath('splicewire/connector.php'),
            ], 'splicewire-config');

            $this->commands([
                ConnectCommand::class,
            ]);
        }
    }
}
