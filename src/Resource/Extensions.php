<?php

namespace Splicewire\Client\Resource;

use Saloon\Http\Response;
use Splicewire\Client\Requests\Extensions\ReportExtensionsHeartbeat;
use Splicewire\Client\Requests\Extensions\ReportExtensionUninstall;
use Splicewire\Client\Resource;

class Extensions extends Resource
{
    public function reportHeartbeat(?string $siteId, array $extensions): Response
    {
        return $this->connector->send(new ReportExtensionsHeartbeat($siteId, $extensions));
    }

    public function reportUninstall(?string $siteId, int $productId): Response
    {
        return $this->connector->send(new ReportExtensionUninstall($siteId, $productId));
    }
}
