# S4-T04 — Trip sharing

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S4-T04 |
| Title | Trip sharing |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-4/S4-T04-trip-sharing.md` |
| Stage or milestone | Stage 4 — [Travel and privacy](../../plans/stage-4-travel-and-privacy.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Account (Trips: share, rotate, revoke, expiry, show-budget toggle); public read-only share page `/t/{token}`; guest flow (visitors share too) |
| Affected application areas and layers | Share columns on `trips`; `ShareTrip`, `RotateTripShare`, `RevokeTripShare` actions; the public share route, controller and view; rate limiting; response-cache exclusion; `noindex`; the sharing fields of the Privacy settings class |

## Objective and context

- **Desired outcome:** a trip owner — user or visitor — can create a read-only share link, rotate it, set an optional expiry and revoke it. Only the token hash is stored. Revoked, rotated-away and expired links return 404 immediately. The share page shows days, items and published catalog details only — never notes, conversations, owner identity, or budget unless the owner enabled it — is `noindex`, rate limited and excluded from every cache, including the owner's own view.
- **Relevant existing architecture:** [travelers-trips-and-sharing.md §5](../../architecture/travelers-trips-and-sharing.md#5-trip-sharing); [privacy-and-security.md §4.1a](../../architecture/privacy-and-security.md#41a-caches); [data-model.md — trips](../../architecture/data-model.md#trips); [pwa-and-offline-storage.md §4.2](../../architecture/pwa-and-offline-storage.md#42-cache-eligibility-and-exclusions).
- **Source authority:** [SPEC][spec] L228 (sharing), L400 (share tests), L295 (response cache exclusions), L258, L303–305; AD28; P-D12.
- **Behaviour that must be preserved:** hash-only tokens; immediate revocation; no share-page caching anywhere, including offline and the owner's own shares; share pages read through `PublishedCatalog`.
- **Applicable approved decisions:** AD28, P-D12, A-05, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S4-T02](S4-T02-trips-days-and-items.md), [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md) |
| Own stage entry | STAGE-4-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S4-T09](S4-T09-guest-data-claim.md), [S4-T11](S4-T11-account-deletion-and-erasure.md), [S6-T02](../stage-6/S6-T02-caching-and-invalidation.md), [S6-T15](../stage-6/S6-T15-offline-trip-caching-and-purge.md) |
| Direct Class B decisions | OQ-44b-PRV |
| Resolution points | OQ-44b-PRV: "Ready: S4-T01 (first affected)" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-19 (service-worker exclusions; verified by S6-T15 — this issue provides the route marking it relies on) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S4-T02](S4-T02-trips-days-and-items.md), [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-44b-PRV | Delivered incrementally by Stage 4 first consumers | Only sharing-related Privacy fields (for example a default expiry), if the decision approves any | Decision record; settings test | No sharing setting introduced; per-share expiry stays owner-chosen |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Share columns on `trips` (`share_token_hash` unique, `share_enabled_at`, `share_expires_at`, `share_show_budget` default false) if not already created with the table by S4-T02.
  - Owner-scoped `ShareTrip` (create or rotate: new random token, hash replaces the old, raw token returned once), `RevokeTripShare` (clears hash and `share_enabled_at`), expiry and budget toggle.
  - Public `/t/{token}` route: hash lookup, enabled and unexpired check, 404 otherwise; render days, items and eligible catalog details through `PublishedCatalog`.
  - Rate limiting, `noindex`, cache-control headers that forbid storage, and exclusion from the response cache.
  - Approved sharing Privacy settings fields, if any.
- **Explicitly excluded:**
  - Offline storage and service-worker rules (S6-T14, S6-T15) beyond marking the route uncacheable.
  - Share-page analytics (S6-T10 decides analytics scope).
  - Claim effects on share tokens (S4-T09, OQ-24).
  - Share invalidation on account deletion (S4-T11 invokes revocation).
- **Preserved behaviour:** S4-T02 trip ownership; S3-T07 eligibility; S6-T02 later owns cache configuration and must keep this exclusion.
- **Expected deliverables:** actions, route, view, headers, rate limiter, settings fields if approved, tests, security-audit record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Only the owner (user or visitor) through `OwnerContext` can share, rotate, revoke or change expiry and budget visibility | [SPEC][spec] L228 |
| FR-02 | Sharing generates a high-entropy token, stores only its hash in the unique `share_token_hash`, sets `share_enabled_at` and returns the raw token once | [SPEC][spec] L228, L400 |
| FR-03 | Rotation replaces the hash so the previous link returns 404 from the next request | [SPEC][spec] L228 |
| FR-04 | Revocation clears `share_token_hash` and `share_enabled_at` and the link returns 404 from the next request | [SPEC][spec] L228, L400 |
| FR-05 | An expired share (`share_expires_at` in the past) returns 404 | [SPEC][spec] L228, L400 |
| FR-06 | The share page shows trip days, items and published catalog details only, read through `PublishedCatalog`; ineligible targets show the snapshot title without live details | [SPEC][spec] L228, L224 |
| FR-07 | The share page never shows private notes, item notes, conversations or transcripts, owner identity, or budget unless `share_show_budget` is true | [SPEC][spec] L228, L400 |
| FR-08 | The share page sends `noindex`, is rate limited, and sends headers forbidding shared and browser storage; no server-side, response, CDN or offline cache stores it, including for the owner | [SPEC][spec] L228, L295; P-D12 |
| FR-09 | Approved sharing Privacy fields, if any, exist with approved defaults and no other field is added | OQ-44b-PRV; A-05 |
| FR-10 | The Account Trips resource gains the source `shared` filter, the `shared` stat and the share-link relation (share status, expiry and actions; the raw token is shown only once at creation), narrowed to the current owner | [SPEC][spec] L228, L330; [FIL §9.3](../../architecture/filament-panels-and-resources.md#93-account-panel) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- Additive share columns on `trips` if S4-T02 did not create them; unique index on `share_token_hash` (nullable; multiple nulls allowed).

### Models and casts

- `share_token_hash` hidden from serialization.

### Relationships

None new.

### Constraints and indexes

- Unique `share_token_hash`; `share_show_budget` NOT NULL default false.

### Services and actions

- `ShareTrip`, `RevokeTripShare`; token comparison by hash lookup only.

### Authorization and ownership

- Owner-only actions; the public route requires no authentication and grants no write.

### Filament resources and UI behaviour

- Account Trips: share action with copy-once display of the link, rotate, revoke, expiry and budget toggle; public share view with accessible structure.

### Events and jobs

None.

### External integrations

Not applicable.

### Cache and consistency

- Route excluded from the response cache and marked `Cache-Control: no-store`; S6-T02 and S6-T15 must preserve this.

### Privacy and security

- No owner identity or notes in the view model; tokens never logged.

### Accessibility

- Share page meets WCAG 2.2 AA target checks (VER-11).

### Localization and formatting

- Share page uses the trip locale or the request locale per S1-T12; no owner data in the URL.

## Ordered implementation tasks

1. Confirm prerequisites and the OQ-44b-PRV sharing component decided.
2. Add share columns if needed (FR-02).
3. Implement share, rotate, revoke and expiry actions (FR-01…FR-05).
4. Implement the public route and view with field exclusions (FR-06, FR-07).
5. Add headers, `noindex`, rate limiting and cache exclusion (FR-08).
6. Add approved settings fields (FR-09).
7. Add tests and manual checks; run the security audit last.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | A non-owner (other user, other visitor, admin, business) cannot share, rotate or revoke the trip through any path | Automated (PHP 8.3, SQLite in-memory): feature and Livewire tests | Test output | FR-01 |
| AC-02 | After sharing, the stored hash differs from the returned token and matches its hash; the token is shown once and never retrievable later | Automated (PHP 8.3, SQLite in-memory): feature test | Test output | FR-02 |
| AC-03 | After rotation, the old URL returns 404 and the new URL returns 200 on the next request | Automated (PHP 8.3, SQLite in-memory): feature test | Response codes | FR-03 |
| AC-04 | After revocation, the URL returns 404 on the next request and `share_token_hash` and `share_enabled_at` are null | Automated (PHP 8.3, SQLite in-memory): feature test | Response code; row state | FR-04 |
| AC-05 | A share whose expiry passed returns 404 | Automated (PHP 8.3, SQLite in-memory): time-controlled feature test | Response code | FR-05 |
| AC-06 | The share page lists days and items; an eligible item shows published details; an ineligible item shows only its snapshot title | Automated (PHP 8.3, SQLite in-memory): feature test with eligible and ineligible items | Rendered output assertions | FR-06 |
| AC-07 | Notes, item notes, conversation text, owner name or email, and budget are absent from the HTML; budget appears only with `share_show_budget` true | Automated (PHP 8.3, SQLite in-memory): feature test searching the response body for seeded sentinel values | Response body assertions | FR-07 |
| AC-08 | The response carries `noindex` and `Cache-Control: no-store`; repeated requests beyond the limit are throttled; a revoked link is not served from any cache in a deployed stack | Automated (PHP 8.3, SQLite in-memory): header and rate-limit tests with in-process drivers. Manual, operator, verification environment after cherry-pick: revoke a share link on a deployed stack with the response cache, proxy or CDN in front and request the link at once; expected: the first request after revocation returns 404 and no cached copy is served; evidence: response log with timestamps and cache headers | Header assertions; operator-recorded deployed check | FR-08 |
| AC-09 | The Privacy settings class gains only the approved sharing fields | Automated (PHP 8.3, SQLite in-memory): settings test against the decision record | Test output | FR-09 |
| AC-10 | For owner A the `shared` filter returns only A's shared trips, the `shared` stat counts only them, and the share-link relation shows status and expiry without ever re-displaying a raw token; owner B's shares never appear | Automated (PHP 8.3, SQLite in-memory): Filament tests with shared and unshared trips of two owners | Test output | FR-10 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Token generation and expiry evaluation |
| Architecture tests | yes | Share controller reads catalog data only through `PublishedCatalog` |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-09 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | Unique nullable index behaves the same on both drivers |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Unique `share_token_hash` on PostgreSQL |
| Manual Redis verification (operator, after cherry-pick) | yes | Rate limiting with the production Redis limiter store; the response cache never holds a share page (AC-08) |
| Filament / Livewire | yes | Account share actions |
| Concurrency | no | Rotation and revocation are single-row updates; the next request sees the committed state |
| External integration fakes | no | None |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | Deployed-stack revocation check through any cache or proxy (AC-08) |
| Accessibility | yes | Share page and share actions (VER-11) |
| Dependency acceptance | no | No new package |
| Filament Blueprint | no | Not large UI work (actions on an existing resource and one public view) |
| Security audit | yes | High-risk exposure boundary: public route, field exclusions and caching; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-44b-PRV | B | Ready: S4-T01 (first affected) | Only sharing fields; none invented |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Additive columns after S4-T02 |
| Additive changes | Columns and route only |
| Backfills | Existing trips start unshared (`share_show_budget` false) |
| Data integrity | Unique hash index |
| Environment and configuration | Rate-limit values per environment |
| Cache and configuration refresh | Response-cache exclusion list deployed with the route |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Disabling the route makes every link 404, which is safe |
| Manual operational verification | Operator verifies revocation through the deployed cache and proxy layers |

## Verification evidence

Filled in only when a task authorizes it, with executed results. Allowed outcomes: **Not run**, **Passed**, **Failed**, **Unverified**, **Accepted limitation**. An agent reports a manual part as **manual (PostgreSQL)** or **manual (Redis)** — neither an automated pass nor an automated failure — and the operator later records Passed or Failed for it.

| Criterion | Command or manual procedure | Outcome | Result detail | Evidence reference | Remaining limitation | Limitation decision |
| --- | --- | --- | --- | --- | --- | --- |
| AC-01 | Method stated in AC-01 | Not run | — | — | Not yet implemented | Not applicable |
| AC-02 | Method stated in AC-02 | Not run | — | — | Not yet implemented | Not applicable |
| AC-03 | Method stated in AC-03 | Not run | — | — | Not yet implemented | Not applicable |
| AC-04 | Method stated in AC-04 | Not run | — | — | Not yet implemented | Not applicable |
| AC-05 | Method stated in AC-05 | Not run | — | — | Not yet implemented | Not applicable |
| AC-06 | Method stated in AC-06 | Not run | — | — | Not yet implemented | Not applicable |
| AC-07 | Method stated in AC-07 | Not run | — | — | Not yet implemented | Not applicable |
| AC-08 | Method stated in AC-08 | Not run | — | — | Not yet implemented | Not applicable |
| AC-09 | Method stated in AC-09 | Not run | — | — | Not yet implemented | Not applicable |
| AC-10 | Method stated in AC-10 | Not run | — | — | Not yet implemented | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [travelers-trips-and-sharing.md §5](../../architecture/travelers-trips-and-sharing.md#5-trip-sharing) |
| Stage plan | [stage-4-travel-and-privacy.md](../../plans/stage-4-travel-and-privacy.md) |
| Related issues | [S4-T02](S4-T02-trips-days-and-items.md), [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S4-T09](S4-T09-guest-data-claim.md) (OQ-24 effects), [S4-T11](S4-T11-account-deletion-and-erasure.md) (revocation on deletion), [S6-T02](../stage-6/S6-T02-caching-and-invalidation.md) (cache), [S6-T15](../stage-6/S6-T15-offline-trip-caching-and-purge.md) (offline exclusion), [S7-T02](../stage-7/S7-T02-privacy-and-data-exposure-verification.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
