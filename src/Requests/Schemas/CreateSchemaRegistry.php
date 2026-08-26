<?php

namespace Splicewire\Client\Requests\Schemas;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create Schema Registry
 *
 * Register a new schema version at runtime and auto-enqueue the drain.
 *
 * Immutability is enforced by the registry: an in-place overwrite of an
 * existing `$id` whose structural fingerprint DIFFERS is rejected with 409 —
 * a changed shape MUST be a new `$id`. Re-posting the identical shape is an
 * idempotent no-op.
 */
class CreateSchemaRegistry extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $schema  The full JSON Schema document (MUST carry an absolute versioned `$id`).
     */
    public function __construct(
        protected array $schema = [],
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/schema-registry';
    }

    protected function defaultBody(): array
    {
        return [
            'schema' => $this->schema,
        ];
    }
}
