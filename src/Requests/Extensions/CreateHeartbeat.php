<?php

namespace Splicewire\Client\Requests\Extensions;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * `{site_id: string, extensions: [{product_id, package?, version?}]}` — available at ANY
 * paired tier, nothing here reads Platform Tier / connection level at all.
 *
 * The rules mirror exactly what {@see RecordExtensionHeartbeat} assumes: a non-empty site
 * identity to key rows by, and one integer `product_id` per entry (the upsert key). `package`
 * and `version` stay optional/nullable because the paired-site SDK
 * (`Splicewire\Client\Requests\Extensions\ReportExtensionsHeartbeat`) declares them optional —
 * permissive where the SDK is, strict only where the handler genuinely requires the field.
 */
class CreateHeartbeat extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $extensions
     */
    public function __construct(
        protected ?string $siteId,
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
