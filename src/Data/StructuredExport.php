<?php

declare(strict_types=1);

namespace Splicewire\Client\Data;

use Saloon\Http\Response;

/**
 * Typed view over the schema-driven structured export
 * (`GET /api/v1/compositions/{id}/export?format=structured`, ADR-0041).
 *
 * Unlike {@see ExportResult} (a raw html|markdown deliverable), this is the
 * filled schema as JSON: the host-supplied generation `schema` echoed back
 * alongside the generated `nodes` — one per beat, each `{type, fields,
 * groundingTokens}` in grid order. The antenna renders these nodes itself
 * (a React page, a generated video, …); the platform never renders them.
 */
final class StructuredExport
{
    /**
     * @param  array<string, mixed>|null  $schema  the host-supplied generation schema, echoed back.
     * @param  array<int, array{type: ?string, fields: array<string, mixed>, groundingTokens: array<int, string>}>  $nodes
     */
    public function __construct(
        public readonly ?array $schema,
        public readonly array $nodes,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data  the decoded `{schema, nodes}` payload.
     */
    public static function fromArray(array $data): self
    {
        $nodes = array_values(array_map(static fn (array $node): array => [
            'type' => isset($node['type']) ? (string) $node['type'] : null,
            'fields' => is_array($node['fields'] ?? null) ? $node['fields'] : [],
            'groundingTokens' => is_array($node['groundingTokens'] ?? null) ? array_values($node['groundingTokens']) : [],
        ], is_array($data['nodes'] ?? null) ? $data['nodes'] : []));

        return new self(
            schema: is_array($data['schema'] ?? null) ? $data['schema'] : null,
            nodes: $nodes,
        );
    }

    /**
     * Build from a Saloon response, decoding the raw JSON deliverable body.
     */
    public static function fromResponse(Response $response): self
    {
        $data = json_decode($response->body(), true);

        return self::fromArray(is_array($data) ? $data : []);
    }

    /**
     * The first node of a given type, or null. Node `type` mirrors the property
     * key of the supplied schema (e.g. "soulUrge", "lifePath").
     *
     * @return array{type: ?string, fields: array<string, mixed>, groundingTokens: array<int, string>}|null
     */
    public function node(string $type): ?array
    {
        foreach ($this->nodes as $node) {
            if ($node['type'] === $type) {
                return $node;
            }
        }

        return null;
    }
}
