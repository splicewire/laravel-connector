<?php

declare(strict_types=1);

namespace Splicewire\Client\Data;

/**
 * Inbound publish notification — the platform tells the antenna a composition was
 * published (or flagged NeedsReview) and hands it the compiled deliverable.
 *
 * Mirrors the export payload shape: an id + status + the raw deliverable body and
 * its content type. Unmodelled fields are preserved in {@see $attributes}.
 */
final class PublishNotification
{
    /**
     * @param  array<string, mixed>  $attributes  the full raw payload.
     */
    public function __construct(
        public readonly string $compositionId,
        public readonly ?string $status = null,
        public readonly ?string $contentType = null,
        public readonly ?string $body = null,
        public readonly array $attributes = [],
    ) {
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromArray(array $payload): self
    {
        return new self(
            compositionId: (string) ($payload['composition_id'] ?? $payload['id'] ?? ''),
            status: isset($payload['status']) ? (string) $payload['status'] : null,
            contentType: isset($payload['content_type']) ? (string) $payload['content_type'] : null,
            body: isset($payload['body']) ? (string) $payload['body'] : null,
            attributes: $payload,
        );
    }

    public function needsReview(): bool
    {
        return $this->status === 'NeedsReview' || $this->status === 'needs_review';
    }
}
