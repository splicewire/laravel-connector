# splicewire/laravel-connector

The PHP API client for Splicewire — a [Saloon](https://docs.saloon.dev) connector over the
HTTP API, each request at its own root (tier `splice/tower/*` and `beam/*`, host `api/*`; `api/v1` only where its row has no twin yet), with domain-grouped request classes, resource accessors, and typed DTOs.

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
XDEBUG_MODE=off php -d memory_limit=1536M artisan scribe:generate --config=scribe-sdk

# 2. Emit into storage/app/codegen/splicewire-client in the host.
XDEBUG_MODE=off php -d memory_limit=1536M artisan codegen:generate --stack=splicewire-client
```

Review the emitted files, then adopt them into this package's `src/`. The default output directory
is staging; generation alone does not update this checkout.

One command does both steps and the adoption, from a spec it generates itself:

```bash
XDEBUG_MODE=off php -d memory_limit=1536M artisan sdk:adopt --env=testing           # what would change
XDEBUG_MODE=off php -d memory_limit=1536M artisan sdk:adopt --write --env=testing   # change it
```

It writes every generated file under this checkout's `src/` (hand-written files are left alone) and commits
nothing: read the diff, run `composer test`, and commit here. The same run regenerates the Go and Rust clients,
`splicewire/go-connector` and `splicewire/rust-connector`, from the same spec and adopts each into its own
checkout; `--stack=splicewire-client` keeps it to this package. The host finds the three checkouts beside its
own under `~/Workspaces`, or where `CODEGEN_POLYGLOT_PHP_REPO`, `CODEGEN_POLYGLOT_GO_REPO` and
`CODEGEN_POLYGLOT_RUST_REPO` say (`config/codegen-polyglot.php`).

The stack (domains, per-domain op inclusion, DTO spine mapping, PHP compatibility bindings) is configured in
`config/codegen.php` under `options.splicewire-client`; the spec-hydration source is
`App\Codegen\OpenApiModelSource`, and the emitter is `Splicewire\Beam\Codegen\SplicewireClientGenerator`.

> **Historical note:** an earlier revision of this SDK was hand-generated with a Saloon SDK-generator
> (crescat `sdkgenerator`). That path is **retired** — running it now would clobber the
> generated-from-spec package. Use `codegen:generate --stack=splicewire-client` instead.

## Contract surface and infrastructure

Every PHP file under `Requests/`, `Resource/`, and `Data/`, plus `GeneratedConnector.php`,
is generated. Controller/operation declarations own the wire shapes. The host configuration
maps those declarations to spine types and preserves PHP method names, response projections,
and legacy request aliases. Adapters inherit the spine's fields and normalization.

`SplicewireConnector`, the base `Resource`, authentication/device-flow orchestration, and
webhook verification are infrastructure. They are not generated API contracts.

The dedicated Scribe configuration writes `storage/app/scribe-sdk/openapi.yaml`; it includes
session login, device flow, and extension reporting without adding first-party authentication
to the public API reference. Generate this artifact before checking SDK drift.

## Drift protection

Two CI guards in the host keep the committed SDK from silently drifting from the spec:

- **Regenerate-and-diff** (`tests/Feature/SdkRegenDriftGuardTest.php`) — re-runs the generator into an
  isolated dir, requires every shipped contract file to be emitted, and compares PHP tokens.
  A denied or otherwise omitted contract fails coverage; an emitted file must also be adopted.
  The same class holds the Go and Rust checkouts to the generated files byte for byte, and their
  surface to this package's requests and methods.
- **Endpoint-drift** (`SdkEndpointDriftAudit` / `SdkEndpointDriftGuardTest` in `splicewire/laravel-beam`)
  — asserts each request's `resolveEndpoint()` literal still matches a real host route.

## Development

```bash
composer test   # Pest 4
composer pint   # code style
```
