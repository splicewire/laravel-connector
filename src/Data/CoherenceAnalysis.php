<?php

namespace Splicewire\Client\Data;

use Saloon\Http\Response;

/**
 * The analyzed grounding pool the coherence read returns: the fused `snapshot`, grouped by the
 * caller's configured dimension. Each group is the list of contributing sources' retained entries,
 * every entry stamped with its dimension's `coherence_state` (`agreement` / `conflict` / `gap`) —
 * nothing blended, so a consumer can quote and attribute each source and honestly say the sources
 * disagree where they do.
 */
class CoherenceAnalysis
{
    /**
     * @param  array<string, array<int, array<string, mixed>>>  $snapshot  dimension => retained entries (each carrying coherence_state)
     */
    public function __construct(
        public array $snapshot = [],
    ) {}

    public static function fromResponse(Response $response): self
    {
        return new self(
            snapshot: (array) ($response->json('data.snapshot') ?? []),
        );
    }

    /**
     * The retained entries for one dimension, or an empty list when the pool named none.
     *
     * @return array<int, array<string, mixed>>
     */
    public function dimension(string $dimension): array
    {
        return $this->snapshot[$dimension] ?? [];
    }

    /**
     * The cross-source state for one dimension (read off any retained entry), or null when absent.
     */
    public function stateFor(string $dimension): ?string
    {
        $state = $this->snapshot[$dimension][0]['coherence_state'] ?? null;

        return is_string($state) ? $state : null;
    }
}
