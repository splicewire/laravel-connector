<?php

namespace Splicewire\Client\DeviceFlow;

/**
 * The terminal result of a device-flow poll loop — exactly one of these ships back to
 * `splicewire:connect`, which turns it into either a written `SPLICEWIRE_TOKEN` or an operator-
 * facing failure message.
 */
class DeviceFlowOutcome
{
    private function __construct(
        public readonly DeviceFlowStatus $status,
        public readonly ?string $accessToken = null,
    ) {}

    public static function approved(string $accessToken): self
    {
        return new self(DeviceFlowStatus::Approved, $accessToken);
    }

    public static function denied(): self
    {
        return new self(DeviceFlowStatus::Denied);
    }

    public static function expired(): self
    {
        return new self(DeviceFlowStatus::Expired);
    }
}
