> You are in **splicewire/laravel-connector** — API Client for Splicewire.

This is the PHP API client for Splicewire: a [Saloon](https://docs.saloon.dev) connector over the
`/api/v1` HTTP surface, with domain-grouped request classes, resource accessors, and typed DTOs.
The request/resource surface is generated from the app's OpenAPI spec, not hand-maintained — see
the README for the regen path.

## Vendored family-package conventions

Any repo that vendors another family repo's code (composer `vendor/<vendor>/<pkg>/`, npm
`node_modules/<vendor>/<pkg>/`) checks that vendored repo's own `AGENTS.md` for conventions it
ships with itself before editing through into it.
