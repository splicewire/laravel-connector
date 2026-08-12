<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Extensions\ReportExtensionsHeartbeat;
use Splicewire\Client\Requests\Extensions\ReportExtensionUninstall;
use Splicewire\Client\Resource;

/**
 * Hand-residue (spec-excluded domain — see {@see ReportExtensionsHeartbeat}'s own docblock).
 * `laravel-beam-market`'s own genuinely-new heartbeat machinery (ticket 09): a paired site reports
 * its currently-installed Beam Extensions back to Splicewire on a recurring interval, and reports
 * an explicit uninstall immediately.
 */
class Extensions extends Resource
{
    /**
     * @param  list<array{product_id: int, package?: ?string, version?: ?string}>  $extensions
     */
    public function reportHeartbeat(string $siteId, array $extensions): Response
    {
        return $this->connector->send(new ReportExtensionsHeartbeat($siteId, $extensions));
    }

    public function reportUninstall(string $siteId, int $productId): Response
    {
        return $this->connector->send(new ReportExtensionUninstall($siteId, $productId));
    }
}
