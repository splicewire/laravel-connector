<?php

namespace Splicewire\Client\DeviceFlow;

/**
 * Upserts `SPLICEWIRE_TOKEN=` into a `.env` file — shared by both the device-flow happy path
 * (`splicewire:connect`, once approved) and the manual PAT-paste fallback (`splicewire:connect
 * --token=`) for headless/scripted provisioning with no interactive terminal/browser, so the two
 * paths converge on identical on-disk state.
 *
 * Deliberately dependency-light (no `Illuminate\Support\Str`/framework env-file package): a
 * straight line-level upsert, matching how a human would hand-edit the file. Never touches any
 * other key.
 */
class EnvFileTokenWriter
{
    public function __construct(private readonly string $envPath, private readonly string $key = 'SPLICEWIRE_TOKEN') {}

    /** Write (or replace) the token line. Returns false if the target file does not exist. */
    public function write(string $token): bool
    {
        if (! is_file($this->envPath)) {
            return false;
        }

        $contents = file_get_contents($this->envPath) ?: '';
        $escaped = $this->escape($token);
        $line = "{$this->key}={$escaped}";

        $pattern = '/^'.preg_quote($this->key, '/').'=.*$/m';

        if (preg_match($pattern, $contents) === 1) {
            $contents = preg_replace($pattern, $line, $contents, 1);
        } else {
            $contents = rtrim($contents, "\n")."\n".$line."\n";
        }

        file_put_contents($this->envPath, $contents);

        return true;
    }

    /** Quote the value only when it needs it (whitespace/#), mirroring vlucas/phpdotenv's own rules. */
    private function escape(string $value): string
    {
        if ($value === '' || preg_match('/[\s#"]/', $value) === 1) {
            return '"'.str_replace('"', '\\"', $value).'"';
        }

        return $value;
    }
}
