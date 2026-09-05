# splicewire/laravel-connector

The PHP API client for Splicewire — a [Saloon](https://docs.saloon.dev) connector over the
`/api/v1` HTTP surface, with domain-grouped request classes, resource accessors, and typed DTOs.

```php
use Splicewire\Client\SplicewireConnector;

$client = new SplicewireConnector($baseUrl, $token, $cache);

$composition = $client->compositions()->create($payload);
$client->studio()->createBrief($ideaId, $payload);
```

## This package is generated from the OpenAPI spec

The **request/resource surface is regenerated from the app's OpenAPI spec** — it is not
hand-maintained. Do not hand-edit the generated classes: a route rename, a new endpoint, or a
changed DTO is reflected by re-running the generator against a fresh spec, then adopting the output.

The regen path (run in the `splicewire-app` host, which owns the spec + the generator config):

```bash
# 1. Produce the OpenAPI spec from the annotated controllers (Scribe).
php artisan scribe:generate

# 2. Emit into storage/app/codegen/splicewire-client in the host.
php artisan codegen:generate --stack=splicewire-client
```

Review the emitted files, then adopt them into this package's `src/`. The default output directory
is staging; generation alone does not update this checkout.

The stack (domains, per-domain op inclusion, DTO spine mapping, residue deny-list) is configured in
`config/codegen.php` under `options.splicewire-client`; the spec-hydration source is
`App\Codegen\OpenApiModelSource`, and the emitter is `Splicewire\Beam\Codegen\SplicewireClientGenerator`.

> **Historical note:** an earlier revision of this SDK was hand-generated with a Saloon SDK-generator
> (crescat `sdkgenerator`). That path is **retired** — running it now would clobber the
> generated-from-spec package. Use `codegen:generate --stack=splicewire-client` instead.

## Generated surface vs. hand residue

Not every file is regenerated. The generator emits the convention-clean **request** and **resource**
classes and thin **DTO adapters**; a small set of hand-authored files with no derivable spec home is
preserved (the residue deny-list drops them from the regen so it never stomps them):

- **`SplicewireConnector`** — the hand connector subclass extending the generated `GeneratedConnector`
  (token auth, timeouts, rate limits).
- **`Webhook/*`** — the dependency-light webhook signature verifier.
- **Non-trivial DTO adapters** — DTOs whose `fromResponse` is not a plain `{data: …}` unwrap
  (e.g. `ExportResult`, `MediaRef`).
- **Hybrid resources** — resource classes carrying hand method names / typed convenience methods the
  spec can't derive (bound by the package's Pest suite).
- **Spec-excluded domains** — e.g. `Auth` (`Login`), which has no spec entry.

The precise residue set (and why each is preserved) is documented inline in the host's
`config/codegen.php` `deny` block.

## Drift protection

Two CI guards in the host keep the committed SDK from silently drifting from the spec:

- **Regenerate-and-diff** (`tests/Feature/SdkRegenDriftGuardTest.php`) — re-runs the generator into an
  isolated dir and asserts the committed generated surface matches, meaning-only.
- **Endpoint-drift** (`SdkEndpointDriftAudit` / `SdkEndpointDriftGuardTest` in `splicewire/laravel-beam`)
  — asserts each request's `resolveEndpoint()` literal still matches a real host route.

## Development

```bash
composer test   # Pest
composer pint   # code style
```
