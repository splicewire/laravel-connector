<?php

use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Splicewire\Client\GeneratedConnector;
use Splicewire\Client\Requests\Extensions\ReportExtensionsHeartbeat;
use Splicewire\Client\Requests\Extensions\ReportExtensionUninstall;

/**
 * Ticket 09 — `laravel-connector` had no heartbeat before this: this proves the new
 * `extensions()` resource sends the paired-site identity + installed-extension payload the
 * receiving side (`Splicewire\Beam\Market\Http\Controllers\Api\V1\ExtensionHeartbeatController`)
 * expects, and that the immediate-uninstall report hits its own distinct endpoint.
 */
function extensionsConnector(array $mock): GeneratedConnector
{
    $connector = new GeneratedConnector;
    $connector->withTokenAuth('antenna-token');
    $connector->withMockClient(new MockClient($mock));

    return $connector;
}

test('extensions()->reportHeartbeat posts the site id and installed-extension payload', function () {
    // The receiving side answers on the standard `{data: …}` envelope
    // (Splicewire\Beam\Market\Data\ExtensionHeartbeatReceiptData) — mirrored here so the mock
    // matches the live contract; the SDK itself treats the report as fire-and-forget.
    $connector = extensionsConnector([
        ReportExtensionsHeartbeat::class => MockResponse::make(['data' => ['recorded' => 1]], 200),
    ]);

    $response = $connector->extensions()->reportHeartbeat('acme-site', [
        ['product_id' => 42, 'package' => 'acme/beam-ext-foo', 'version' => '1.2.0'],
    ]);

    expect($response->status())->toBe(200)
        ->and($response->json('data.recorded'))->toBe(1);

    $connector->getMockClient()->assertSent(function (ReportExtensionsHeartbeat $request): bool {
        $body = $request->body()->all();

        return $request->resolveEndpoint() === '/api/beam-market/reporting/heartbeat'
            && $body['site_id'] === 'acme-site'
            && $body['extensions'][0]['product_id'] === 42;
    });
});

test('extensions()->reportUninstall posts the immediate-decay payload to its own endpoint', function () {
    $connector = extensionsConnector([
        ReportExtensionUninstall::class => MockResponse::make([], 204),
    ]);

    $connector->extensions()->reportUninstall('acme-site', 42);

    $connector->getMockClient()->assertSent(function (ReportExtensionUninstall $request): bool {
        $body = $request->body()->all();

        return $request->resolveEndpoint() === '/api/beam-market/reporting/uninstall'
            && $body === ['site_id' => 'acme-site', 'product_id' => 42];
    });
});
