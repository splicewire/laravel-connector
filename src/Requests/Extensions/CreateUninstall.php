<?php

namespace Splicewire\Client\Requests\Extensions;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * `{site_id: string, product_id: int}` — the immediate-decay path. Same honest-mirror rules as
 * {@see heartbeat()}. Answers a bare 204 with no body — `#[ResponseFromData]` requires a real
 * Data class, so only the status is documented for this bodyless response.
 */
class CreateUninstall extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected ?string $siteId,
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
