<?php

namespace Splicewire\Client\DeviceFlow;

use Splicewire\Client\SplicewireConnector;

/**
 * RFC 8628 device-authorization-grant orchestration — the engine `splicewire:connect` drives.
 * Pure PHP, no console/container dependency, so it is unit-testable against Saloon's MockClient
 * exactly like the rest of this package's suite (see {@see SplicewireConnector}
 * itself, exercised the same way in ConnectionTest). The Artisan command stays a thin I/O shell
 * around this class.
 *
 * Own, purpose-built device-code state lives entirely server-side (Tower's
 * `device_authorization_grants` table) — this class holds no state of its own beyond the
 * in-memory device code/interval it is currently polling with. It never touches Passport's
 * `oauth_device_codes` table, which is unrelated infrastructure this ticket does not read or
 * write.
 */
class DeviceFlowConnector
{
    public function __construct(private readonly SplicewireConnector $connector) {}

    /** RFC 8628 §3.1 — request a device code + user code for the given pairing label. */
    public function requestCode(string $label): DeviceCodeIssued
    {
        return DeviceCodeIssued::fromResponse(
            $this->connector->auth()->requestDeviceCode($label)
        );
    }

    /**
     * RFC 8628 §3.4/§3.5 — poll the token endpoint until the operator approves/denies in-browser,
     * the device code expires, or the client-side `$timeoutSeconds` ceiling is hit (a defensive
     * backstop; the server's own `expires_in` is authoritative and returns `expired_token` first
     * in the ordinary case).
     *
     * `$sleep` is injected so tests can drive the loop without a real wall-clock wait.
     *
     * @param  callable(int): void  $sleep
     */
    public function poll(
        string $deviceCode,
        int $interval,
        int $timeoutSeconds,
        callable $sleep,
    ): DeviceFlowOutcome {
        $elapsed = 0;

        while ($elapsed < $timeoutSeconds) {
            $response = $this->connector->auth()->pollDeviceToken($deviceCode);
            $body = $response->json() ?? [];

            if ($response->status() === 200 && isset($body['access_token'])) {
                return DeviceFlowOutcome::approved((string) $body['access_token']);
            }

            $error = $body['error'] ?? null;

            if ($error === 'access_denied') {
                return DeviceFlowOutcome::denied();
            }

            if ($error === 'expired_token') {
                return DeviceFlowOutcome::expired();
            }

            if ($error === 'slow_down') {
                // RFC 8628 §3.5: back off by 5s and keep polling on the widened interval.
                $interval += 5;
            } elseif ($error !== 'authorization_pending') {
                // An unrecognized shape (network blip, malformed body): treat as pending rather
                // than aborting the whole pairing over one bad poll.
            }

            $sleep($interval);
            $elapsed += $interval;
        }

        return DeviceFlowOutcome::expired();
    }
}
