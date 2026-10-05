<?php

namespace Splicewire\Client\Console;

use Illuminate\Console\Command;
use Illuminate\Contracts\Cache\Repository;
use Splicewire\Client\DeviceFlow\DeviceFlowConnector;
use Splicewire\Client\DeviceFlow\DeviceFlowStatus;
use Splicewire\Client\DeviceFlow\EnvFileTokenWriter;
use Splicewire\Client\SplicewireConnector;

/**
 * RFC 8628 device-authorization-grant pairing: request a device code + user code, present the
 * verification URL and code to the operator, and poll the token endpoint until approval or
 * expiry (issue 10). `--token` bypasses the whole interactive flow — the explicit fallback path
 * for headless/scripted provisioning where no interactive terminal/browser pairing is possible
 * (a CI box, a Docker build step, an operator who already has a PAT from the Tokens page).
 *
 * Own, purpose-built device-code state lives on Tower, never Passport's `oauth_device_codes`
 * table (unrelated infrastructure this command never touches).
 */
class ConnectCommand extends Command
{
    protected $signature = 'splicewire:connect
        {--token= : Paste a pre-minted Personal Access Token directly instead of pairing interactively}
        {--label= : Label shown on the browser approval screen (defaults to this machine\'s hostname)}
        {--timeout= : Override the poll timeout in seconds (defaults to config splicewire.device_flow.poll_timeout)}
        {--check : Check the existing pairing and list what it can reach, instead of pairing}';

    protected $description = 'Pair this beam site with Splicewire via the device-authorization-grant flow (or paste a PAT manually)';

    public function handle(Repository $cache): int
    {
        if ($this->option('check')) {
            return $this->check();
        }

        $envPath = base_path('.env');
        $writer = new EnvFileTokenWriter($envPath);

        if ($manualToken = $this->option('token')) {
            return $this->writeToken($writer, $manualToken, $envPath, 'Pasted');
        }

        $centralUrl = config('splicewire.connector.device_flow.central_url') ?? config('splicewire.connector.base_url');

        if (! $centralUrl) {
            $this->components->error(
                'No central URL configured. Set SPLICEWIRE_CENTRAL_URL (or SPLICEWIRE_BASE_URL), '
                .'or run with --token=<pat> to paste a Personal Access Token manually.'
            );

            return self::FAILURE;
        }

        $label = $this->option('label') ?: (gethostname() ?: 'beam-site');
        $timeout = (int) ($this->option('timeout') ?: config('splicewire.connector.device_flow.poll_timeout', 600));

        $connector = new SplicewireConnector($centralUrl, null, $cache);
        $flow = new DeviceFlowConnector($connector);

        $issued = $flow->requestCode($label);

        $this->components->info('To finish pairing, open the URL below and enter the code:');
        $this->line('');
        $this->line('  Verification URL: <fg=cyan>'.$issued->verificationUri.'</>');
        $this->line('  Code:             <fg=cyan;options=bold>'.$issued->userCode.'</>');
        if ($issued->verificationUriComplete) {
            $this->line('  (or open directly: <fg=cyan>'.$issued->verificationUriComplete.'</>)');
        }
        $this->line('');
        $this->components->task('Waiting for approval', fn () => true);

        $outcome = $flow->poll(
            deviceCode: $issued->deviceCode,
            interval: $issued->interval,
            timeoutSeconds: min($timeout, $issued->expiresIn),
            sleep: fn (int $seconds) => sleep($seconds),
        );

        return match ($outcome->status) {
            DeviceFlowStatus::Approved => $this->writeToken($writer, $outcome->accessToken, $envPath, 'Approved'),
            DeviceFlowStatus::Denied => $this->failWith('Pairing was denied in the browser.'),
            DeviceFlowStatus::Expired => $this->failWith('The device code expired before it was approved. Run the command again.'),
        };
    }

    private function writeToken(EnvFileTokenWriter $writer, string $token, string $envPath, string $verb): int
    {
        if ($writer->write($token)) {
            $this->components->info("{$verb}. SPLICEWIRE_TOKEN written to {$envPath}.");

            return self::SUCCESS;
        }

        $this->components->warn("{$verb}, but {$envPath} does not exist — set it manually:");
        $this->line('  SPLICEWIRE_TOKEN='.$token);

        return self::SUCCESS;
    }

    private function check(): int
    {
        if (! $this->laravel->bound(ConnectionCheck::class)) {
            return $this->failWith('Nothing to check: no installed package binds a connection check.');
        }

        $result = $this->laravel->make(ConnectionCheck::class)->check();

        if (! $result->ok) {
            return $this->failWith($result->summary);
        }

        $this->components->info($result->summary);
        if ($result->rows !== []) {
            $this->table($result->headers, $result->rows);
        }

        return self::SUCCESS;
    }

    private function failWith(string $message): int
    {
        $this->components->error($message);

        return self::FAILURE;
    }
}
