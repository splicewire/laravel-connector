<?php

namespace Splicewire\Client\Requests\Compositions;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create a Composition, optionally carrying inline cells for the profile's
 * intake composer (music-render-wire): `{profile, title, status?, slots?,
 * metadata?, order?, cells?: [{lane, slots: {...}, order?}]}`. Cells are typed
 * through the host Kind registry and upserted by canonical cell_key server-side.
 */
class CreateComposition extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $payload  The composition body (profile, title, cells?, ...).
     */
    public function __construct(
        protected array $payload,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/splice/compositions';
    }

    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
