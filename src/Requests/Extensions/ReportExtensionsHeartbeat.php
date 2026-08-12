<?php

namespace Splicewire\Client\Requests\Extensions;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Hand-residue (spec-excluded domain, mirroring `Requests/Auth/Login`'s own precedent — see this
 * package's README "Generated surface vs. hand residue"): `splicewire-app` does not yet
 * composer-require `splicewire/laravel-beam-market` at all as of this ticket (ticket 09,
 * manual-install-detection & install_count), so there is no live host route to derive an OpenAPI
 * spec entry from yet. The receiving side is fully implemented package-side
 * (`Splicewire\Beam\Market\Http\Controllers\Api\V1\ExtensionHeartbeatController`, self-registered
 * under `config('beam.market.reporting.route_prefix')`, default `api/beam-market/reporting`) —
 * once a host wires that package in as its central marketplace, re-run
 * `codegen:generate --stack=splicewire-client` and adopt whatever the generator emits in place of
 * this hand-authored request.
 *
 * POSTs the paired site's own current install manifest — `{site_id, extensions: [{product_id,
 * package?, version?}]}` — on a recurring interval, driven by `laravel-beam-market`'s own
 * `Splicewire\Beam\Market\Reporting\ReportInstalledExtensionsHeartbeatJob` (deliberately not
 * `@see`-referenced here — this package never depends on `laravel-beam-market`, only the reverse).
 */
class ReportExtensionsHeartbeat extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  list<array{product_id: int, package?: ?string, version?: ?string}>  $extensions
     */
    public function __construct(
        protected string $siteId,
        protected array $extensions,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/beam-market/reporting/heartbeat';
    }

    protected function defaultBody(): array
    {
        return [
            'site_id' => $this->siteId,
            'extensions' => $this->extensions,
        ];
    }
}
