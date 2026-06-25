<?php

declare(strict_types=1);

namespace Splicewire\Client\Data;

/**
 * Outbound grounding snapshot the antenna returns to the platform: the grouped
 * `['type' => [{token, ...}, ...], ...]` shape the interpreter drains. A remotely
 * pulled snapshot is interchangeable with a local or inline-pushed one.
 */
final class GroundingSnapshot
{
    /**
     * @param  array<string, array<int, array<string, mixed>>>  $groups
     */
    public function __construct(
        public readonly array $groups = [],
    ) {
    }

    /**
     * Add (or append to) a group of grounding records keyed by type.
     *
     * @param  array<int, array<string, mixed>>  $records
     */
    public function withGroup(string $type, array $records): self
    {
        $groups = $this->groups;
        $groups[$type] = array_merge($groups[$type] ?? [], $records);

        return new self($groups);
    }

    /**
     * The grouped array shape the webhook responds with.
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    public function toArray(): array
    {
        return $this->groups;
    }
}
