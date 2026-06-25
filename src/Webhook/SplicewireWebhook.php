<?php

declare(strict_types=1);

namespace Splicewire\Client\Webhook;

use Splicewire\Client\Data\GroundingQuery;
use Splicewire\Client\Data\GroundingSnapshot;
use Splicewire\Client\Data\PublishNotification;

/**
 * Framework-light helper for the INBOUND Splicewire webhook an antenna must answer.
 *
 * Splicewire calls back into the tenant for two flows (ADR-0039):
 *  - grounding: the platform POSTs a `{type, ...}` query during generation and
 *    drains a grouped `['type' => [{token, ...}], ...]` snapshot the antenna owns.
 *  - publish: the platform notifies the antenna of a published/NeedsReview
 *    composition deliverable.
 *
 * Both are authenticated by a shared secret sent as a bearer token. This helper
 * lets antennas stop hand-rolling the `hash_equals` check and the payload shapes.
 *
 * Dependency-light by design — no Laravel/Saloon imports; takes plain strings/arrays.
 */
final class SplicewireWebhook
{
    /**
     * Constant-time verification of the inbound webhook bearer token against the
     * configured shared secret.
     *
     * @param  string|null  $bearerToken  the token Splicewire sent (e.g. $request->bearerToken()).
     * @param  string|null  $secret  the configured shared secret (config('splicewire.webhook_secret')).
     */
    public static function verify(?string $bearerToken, ?string $secret): bool
    {
        if ($secret === null || $secret === '' || $bearerToken === null || $bearerToken === '') {
            return false;
        }

        return hash_equals($secret, $bearerToken);
    }

    /**
     * Parse an inbound grounding query payload (`{type, ...}`) into a value object.
     *
     * @param  array<string, mixed>  $payload
     */
    public static function groundingQuery(array $payload): GroundingQuery
    {
        return GroundingQuery::fromArray($payload);
    }

    /**
     * Build the grouped grounding snapshot response the interpreter drains.
     *
     * @param  array<string, array<int, array<string, mixed>>>  $grouped
     */
    public static function groundingSnapshot(array $grouped): GroundingSnapshot
    {
        return new GroundingSnapshot($grouped);
    }

    /**
     * Parse an inbound publish notification payload into a value object.
     *
     * @param  array<string, mixed>  $payload
     */
    public static function publishNotification(array $payload): PublishNotification
    {
        return PublishNotification::fromArray($payload);
    }
}
