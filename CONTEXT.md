# laravel-connector

The PHP API client for Splicewire (`Splicewire\Client\SplicewireConnector`) — a Saloon connector
over the tenant HTTP API, each request at its own root (tier `splice/tower/*` and `beam/*`, host `api/*`; `api/v1` only where its row has no twin yet), generated from the host's OpenAPI spec (see README). This
file carries hand-authored vocabulary that isn't itself spec-derived: how a beam site first obtains
the bearer token the generated SDK then carries on every call.

## Language

**Device code**:
The long, opaque, machine-held credential RFC 8628 §3.1 issues alongside a **user code** — never
shown to a human. `splicewire:connect` holds it in memory only for the lifetime of one pairing
attempt and polls Tower's token endpoint with it (`PollDeviceToken`). Not persisted by this
package; the operator never sees it or types it.

**User code**:
The short, human-typeable code (e.g. `ABCD-EFGH`) issued alongside the device code and displayed by
`splicewire:connect` for the operator to enter on the **verification URL**. This is the only part
of the pairing exchange a human ever handles.

**Verification URL / verification URL (complete)**:
The browser-side approval screen's address (Tower, central/landlord host — never a tenant
subdomain). `verification_uri` is the bare URL the operator navigates to and types the user code
into by hand; `verification_uri_complete`, when the server supplies it, pre-fills the code via query
string for a one-click approval.

**Narrowly-scoped token**:
The Sanctum PAT the approval screen mints once the operator approves, carrying the approving
central user's *current* permission-cascade names as its `abilities` (ADR-0109's
`CredentialScopeResolver` seam) — never the `['*']` wildcard. A device-flow pairing is deliberately
least-privilege: a leaked `SPLICEWIRE_TOKEN` from a satellite site's env is bounded by exactly what
the pairing user could do at mint time, not full account access. This is orthogonal to and never a
substitute for composer-package access — see `laravel-connector`'s own ADR-0201.

**Manual PAT-paste (fallback)**:
`splicewire:connect --token=<pat>` — writes a pre-minted PAT (obtained through the first-party
Tokens page, or any other legitimate mint path) directly to `SPLICEWIRE_TOKEN`, bypassing the
device-authorization-grant round trip entirely. The explicit path for headless/scripted
provisioning where no interactive terminal/browser pairing is possible (issue 10).

_Avoid_: "antenna token" (the config docblock's older informal name for the same `SPLICEWIRE_TOKEN`
— keep using that literal env var name so grep finds every reference); `oauth_device_codes` (a
Laravel Passport table, unrelated infrastructure this package's own device-code state never reads
or writes — see ADR-0201).
