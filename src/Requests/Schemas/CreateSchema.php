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
class CreateSchema extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $schema  The full JSON Schema document (MUST carry an absolute versioned `$id`).
     * @param  array<string, mixed>  $registrationConfirmation  Optional confirmation of the exact proposed schema fingerprint and published entry/version pins returned by the registration impact check.
     */
    public function __construct(
        protected array $schema = [],
        protected ?array $registrationConfirmation = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/beam/schemas';
    }

    protected function defaultBody(): array
    {
        return [
            'schema' => $this->schema,
            'registrationConfirmation' => $this->registrationConfirmation,
        ];
    }
}
