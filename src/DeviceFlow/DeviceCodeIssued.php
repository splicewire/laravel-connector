<?php

namespace Splicewire\Client\DeviceFlow;

use Saloon\Http\Response;

/**
 * RFC 8628 §3.2 device authorization response — the wire shape `splicewire:connect` presents to
 * the operator (verification URL + user code) and holds onto for the poll loop.
 */
class DeviceCodeIssued
{
    public function __construct(
        public readonly string $deviceCode,
        public readonly string $userCode,
        public readonly string $verificationUri,
        public readonly ?string $verificationUriComplete,
        public readonly int $expiresIn,
        public readonly int $interval,
    ) {}

    public static function fromResponse(Response $response): self
    {
        $data = $response->json();

        return new self(
            deviceCode: (string) $data['device_code'],
            userCode: (string) $data['user_code'],
            verificationUri: (string) $data['verification_uri'],
            verificationUriComplete: $data['verification_uri_complete'] ?? null,
            expiresIn: (int) ($data['expires_in'] ?? 600),
            interval: (int) ($data['interval'] ?? 5),
        );
    }
}
