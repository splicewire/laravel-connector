<?php

namespace Splicewire\Client\Requests\Compositions;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update a Composition over the same profile-blind body as create — inline
 * `cells` ride the profile's intake composer and upsert by canonical cell_key,
 * so an unchanged re-projection never duplicates cells or clobbers rendered
 * neighbours.
 */
class UpdateComposition extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $id  The Composition id.
     * @param  array<string, mixed>  $payload  The composition body (title?, cells?, ...).
     */
    public function __construct(
        protected string $id,
        protected array $payload,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/splice/compositions/{$this->id}";
    }

    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
