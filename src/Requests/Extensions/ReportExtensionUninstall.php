<?php

namespace Splicewire\Client\Requests\Extensions;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Hand-residue (spec-excluded domain — see {@see ReportExtensionsHeartbeat}'s own docblock for
 * why). The immediate-decay counterpart to the recurring heartbeat: `{site_id, product_id}`, fired
 * synchronously by `Splicewire\Beam\Market\Extensions\RemoveInstalledListing` so the paired site's
 * `install_count` contribution drops right away rather than waiting for its heartbeat to simply
 * stop and age past the recency window.
 */
class ReportExtensionUninstall extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected string $siteId,
        protected int $productId,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/beam-market/reporting/uninstall';
    }

    protected function defaultBody(): array
    {
        return [
            'site_id' => $this->siteId,
            'product_id' => $this->productId,
        ];
    }
}
