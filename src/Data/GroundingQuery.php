<?php

namespace Splicewire\Client\Data;

/**
 * Inbound grounding query the platform POSTs during generation: `{type, ...}`.
 *
 * `type` selects which grounding source the antenna answers from; everything
 * else (e.g. `ref`) is preserved in {@see $attributes} so an antenna can read
 * arbitrary selectors without this DTO modelling every vertical's shape.
 */
class GroundingQuery
{
    /**
     * @param  array<string, mixed>  $attributes  the full raw query (incl. `type`).
     */
    public function __construct(
        public string $type,
        public array $attributes = [],
    ) {
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromArray(array $payload): self
    {
        return new self(
            type: (string) ($payload['type'] ?? 'default'),
            attributes: $payload,
        );
    }

    /**
     * Read an arbitrary selector from the query (e.g. ->get('ref')).
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return $this->attributes[$key] ?? $default;
    }
}
