<?php

namespace Splicewire\Client\Console;

/**
 * One connection check, ready to print: whether it succeeded, a one-line summary, and an optional table.
 */
final class ConnectionCheckResult
{
    /**
     * @param  list<string>  $headers
     * @param  list<list<string>>  $rows
     */
    public function __construct(
        public readonly bool $ok,
        public readonly string $summary,
        public readonly array $headers = [],
        public readonly array $rows = [],
    ) {}
}
