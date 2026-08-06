<?php

namespace Splicewire\Client\Requests\Schemas;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Register (freeze) a versioned generation schema into the tenant registry
 * (`POST /api/v1/schema-registry`), so a satellite can promote an inline schema to a
 * REGISTERED, versioned one (ADR-0039 Rung 2) and thereafter reference it by `schema_ref`
 * instead of shipping the full JSON each generate. The body is `{schema}`; the schema MUST
 * carry an absolute versioned `$id`. Re-posting the identical shape is an idempotent no-op;
 * a changed shape under the same `$id` is rejected 409 (write-once immutability).
 */
class CreateSchemaRegistry extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $schema  The full JSON Schema document (MUST carry an absolute versioned `$id`).
     */
    public function __construct(
        protected array $schema,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/schema-registry';
    }

    protected function defaultBody(): array
    {
        return ['schema' => $this->schema];
    }
}
