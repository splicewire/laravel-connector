<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;

/**
 * Typed view over the Compositions `GET /api/v1/compositions/{id}` JSON envelope
 * (`{data: {...composition...}}`), so consumers stop array-poking `->json('data')`.
 *
 * Only the fields the generate/publish/export flow actually returns are surfaced
 * as properties; the full record is kept in {@see $attributes} for anything else.
 */
class Composition
{
    /**
     * @param  array<string, mixed>  $attributes  the raw `data` record.
     */
    /**
     * @param  array<string, mixed>  $attributes  the raw `data` record.
     * @param  float|null  $costUsd  this generation's LLM cost-of-goods in USD (issue 06).
     * @param  array<string, float>  $costByMeter  cost-of-goods broken down per Meter.
     * @param  string|null  $renderStatus  whole-composition render lifecycle: pending|completed|failed; null when never rendered.
     * @param  array<string, mixed>|null  $render  render detail: `{artifact: {target_url}, stems, mixed_stems, completed_at}` on success, `{error, detail, failed_at}` on failure.
     */
    public function __construct(
        public string $id,
        public ?string $status = null,
        public ?string $profile = null,
        public ?string $title = null,
        public array $attributes = [],
        public ?float $costUsd = null,
        public array $costByMeter = [],
        public ?string $renderStatus = null,
        public ?array $render = null,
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
            // The server stamps cost on the generate response under either the
            // snake-cased model shape (cost_usd) or the camelCased DTO shape (costUsd).
            costUsd: isset($data['cost_usd']) ? (float) $data['cost_usd']
                : (isset($data['costUsd']) ? (float) $data['costUsd'] : null),
            costByMeter: is_array($data['cost_by_meter'] ?? null) ? $data['cost_by_meter']
                : (is_array($data['costByMeter'] ?? null) ? $data['costByMeter'] : []),
            renderStatus: isset($data['renderStatus']) ? (string) $data['renderStatus']
                : (isset($data['render_status']) ? (string) $data['render_status'] : null),
            render: is_array($data['render'] ?? null) ? $data['render'] : null,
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
