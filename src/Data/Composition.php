<?php

declare(strict_types=1);

namespace Splicewire\Client\Data;

use Saloon\Http\Response;

/**
 * Typed view over the Compositions `GET /api/v1/compositions/{id}` JSON envelope
 * (`{data: {...composition...}}`), so consumers stop array-poking `->json('data')`.
 *
 * Only the fields the generate/publish/export flow actually returns are surfaced
 * as properties; the full record is kept in {@see $attributes} for anything else.
 */
final class Composition
{
    /**
     * @param  array<string, mixed>  $attributes  the raw `data` record.
     */
    public function __construct(
        public readonly string $id,
        public readonly ?string $status = null,
        public readonly ?string $profile = null,
        public readonly ?string $title = null,
        public readonly array $attributes = [],
    ) {
    }

    /**
     * @param  array<string, mixed>  $data  the unwrapped `data` record.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            status: isset($data['status']) ? (string) $data['status'] : null,
            profile: isset($data['profile']) ? (string) $data['profile'] : null,
            title: isset($data['title']) ? (string) $data['title'] : null,
            attributes: $data,
        );
    }

    /**
     * Build from a Saloon response, unwrapping the `{data: {...}}` envelope.
     */
    public static function fromResponse(Response $response): self
    {
        $data = $response->json('data');

        return self::fromArray(is_array($data) ? $data : []);
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->attributes[$key] ?? $default;
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }
}
