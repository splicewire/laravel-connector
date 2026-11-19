# ADR-0201 — Device-authorization-grant pairing is a new Tower/laravel-connector surface, never Passport's `oauth_device_codes`; the device-flow token is scoped to the approving user's live permission snapshot, never `['*']`

Status: **accepted** — implemented (`.scratch/splicewire/splicewire-app/splicewire-marketplace-build/issues/10-satellite-tower-device-flow-pairing.md`).
Date: 2026-08-11
Builds on: **ADR-0108** (external API login is token-first — the model this pairing flow reuses:
a PAT "acts as" its user, no password ever leaves the browser), **ADR-0109** (PAT scope is the
permission cascade carried on Sanctum's ability channel; `CredentialScopeResolver` + the default-off
`splicewire.account.api.scope_enforcement` toggle).

## Context

A beam site wants to install a `requires_splicewire`-gated Extension (splicewire-marketplace-build
ticket 09's Installed panel). It needs a `SPLICEWIRE_TOKEN` — today, obtaining one meant hand-copying
a PAT from the first-party Tokens page into `.env`. This ticket adds a guided, interactive pairing
command: `splicewire:connect`, implementing RFC 8628 (OAuth 2.0 Device Authorization Grant) — request
a device code + user code, present them to the operator, poll until the operator approves in-browser
or the code expires.

An earlier research note assumed this flow could reuse `oauth_device_codes`, the table Laravel
Passport's own `DeviceCode` model owns (present in splicewire-app because Passport is installed for
the *operator console's* OAuth2-provider surface). **That assumption was wrong.** Passport's device
grant is a distinct, unrelated authorization-server implementation serving a different actor (a
third-party OAuth client authorizing against the operator console). Reusing its table would couple
two independent credential lifecycles for no benefit and risk one flow's expiry/cleanup semantics
silently breaking the other's rows.

## Decision

**This is genuinely new command/endpoint/approval-UI work, with its own purpose-built storage —
Passport's `oauth_device_codes` is never created, migrated, read, or written by this feature.**

1. **Storage**: a new `device_authorization_grants` table (Tower, central-only — a device-flow
   pairing has no tenant scope until a token is minted for a central User). Tower ships it as a
   publish-only stub (`create_device_authorization_grants_table`), landing in the host exactly like
   `federation_grants`/`corpus_revisions`/etc.
2. **Satellite side** (`splicewire/laravel-connector`): `splicewire:connect` is the RFC 8628 client —
   requests a device code (`RequestDeviceCode`), presents the verification URL + user code, and polls
   (`PollDeviceToken`) until `approved`/`access_denied`/`expired_token`, backing off on `slow_down`.
   The polling engine (`DeviceFlow\DeviceFlowConnector`) is pure PHP with no console/container
   dependency, so it is unit-tested directly against Saloon's `MockClient` — the happy path (pending →
   pending → approved) and two failure modes (denied, expired), plus a client-side timeout backstop.
   `--token=<pat>` bypasses the whole round trip — the explicit fallback for headless/scripted
   provisioning with no interactive terminal/browser (issue 10's acceptance checklist).
3. **Tower side** (platform/browser surface): `laravel-connector` is a pure Saloon *client* — no HTTP
   server of its own, so it cannot host the approval screen. Tower is Splicewire's actual backend
   package (installed into `splicewire-app`, the host that owns route-wiring for every other Tower
   controller — `ApiTokenController`, `GuestTokenController`, etc., mirroring this ticket's own
   naming: "Satellite/Tower"). Two new central (unauthenticated, throttled) endpoints —
   `POST /api/device/code`, `POST /api/device/token` — plus one session-authenticated browser pair
   (`GET`/`POST /device`) land there, wired into `splicewire-app`'s existing `routes/api.php`/
   `routes/web.php` the same way every other Tower controller already is.

## The `scope_enforcement` toggle — resolved, not left ambiguous

**Already on, for the deciding host.** `splicewire-app`'s `config/beam/accounts.php` sets
`'scope_enforcement' => env('ACCOUNT_API_SCOPE_ENFORCEMENT', true)` — **default true**, overriding
the engine's own default-off (`splicewire/laravel-beam-accounts`'s `false`). This is proven live,
not just configured: `tests/Feature/ScopedTokenEnforcementTest.php` already exercises real 403s for
an under-scoped token against a real tenant route. Tower is the *only* consumer of this feature (it
is Splicewire's own singular central backend, not a distributable multi-host package), so "is
enforcement on for this path" has one honest answer, and it is yes.

Given that, the device-flow approval endpoint (`DeviceApprovalController::approve`) mints the token
with `abilities` set to the **approving central user's current permission-cascade names**
(`$user->getAllPermissions()->pluck('name')->all()`) — never `['*']`. This is deliberately narrower
than "unscoped," not a fictional label: it is the same list `ApiTokenController::store()`'s
`clampAbilities()` would accept if the operator picked "everything I hold" on the Tokens page, just
auto-populated instead of hand-picked. Concretely:

- The minted token **can** do everything the pairing operator could do interactively at mint time —
  a satellite genuinely needs to drive `/api/v1` Compositions/Fragments/Studio/etc. on the user's
  behalf, so scoping to a fabricated single "connector" ability that isn't a real cascade permission
  name would silently break every real call (every cascade-gated route would deny it).
- The minted token **cannot** exceed that snapshot even if the user's own permissions later grow —
  narrower than `['*']`, which would keep tracking the user's *live* permissions forever. This is the
  blast-radius property the ticket asked for: a leaked `SPLICEWIRE_TOKEN` is bounded by what the
  pairing operator could do the moment they clicked Approve.

## `SPLICEWIRE_TOKEN` never substitutes for composer-package access

Confirmed by construction, not just by convention: `laravel-beam-market-packages`'s Composer-protocol
endpoints authenticate via `AuthenticateComposerLicense` — HTTP Basic, password = a
`laravel-beam-licenser` **license key**, verified against `License::findByKey()`. A Sanctum PAT
(however minted — device-flow or manual-paste) is a different credential shape entirely; presented as
that endpoint's Basic-auth password it simply fails `License::findByKey()` and is denied. No code
path this ticket introduces touches `AuthenticateComposerLicense`, `LicenseIssuer`, or any
license-key minting — the two credential families stay architecturally disjoint, exercised by a test
in `laravel-beam-market-packages`'s own suite (`ComposerRegistryProtocolTest.php`).

## Consequences

- Tower/`splicewire-app` grow their first RFC 8628 surface; any future OAuth-shaped grant Splicewire
  adds should default to this pattern (own storage, never Passport's operator-console tables) unless
  it is genuinely serving Passport's own actor.
- The browser approval screen is a plain session-authenticated Blade page, not the built SPA — a
  deliberate scope limitation (no "return to `/device` after login" intended-URL wiring through the
  SPA's own auth flow). Acceptable because pairing is a rare, operator-initiated action, not a
  day-to-day surface; revisit if that changes.

---

## Amended 2026-11-19 by a fleet ADR (the pairing decision stands)

`rushing/splicewire-beam-runbook docs/adr/0006-a-credential-scope-fails-closed-and-machine-tokens-are-never-unscoped.md`
generalizes this ADR's "never `['*']`" from the device-flow token to every non-login token. It also changes what the
snapshot must contain: under its fail-closed rule, a token carrying only `getAllPermissions()` names is refused at the
decisions its user reaches through ownership or membership. The device-flow token therefore moves onto the
machine-token issuer's widest-set computation (credential-scope tickets 03 and 04), and its consumer proof is that
map's ticket 06.
