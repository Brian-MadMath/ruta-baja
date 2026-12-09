# S4-T01 — Visitor identity and owner context

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S4-T01 |
| Title | Visitor identity and owner context |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-4/S4-T01-visitor-identity-and-owner-context.md` |
| Stage or milestone | Stage 4 — [Travel and privacy](../../plans/stage-4-travel-and-privacy.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (Travelers / Visitors support metadata, read-only); Account: none directly (the Account panel always uses the authenticated user); public guest flow (no panel) |
| Affected application areas and layers | `visitors` table and model; the guest cookie issuer and resolver; `OwnerContext` value and resolver; the owner-scoped service base every traveler-owned read and write uses; the guest-expiry fields of the Privacy settings class; Admin Visitors support-metadata view |

## Objective and context

- **Desired outcome:** a guest can use traveler features without registering: the application issues a high-entropy guest token in a secure, HttpOnly cookie, persists only its hash in `visitors`, and resolves every traveler-owned request to an explicit server-side `OwnerContext` — the authenticated user, or the unexpired visitor the cookie proves. Posted owner or record identifiers are never trusted. The guest-expiry fields the Privacy settings class needs for this consumer are introduced here, and nothing else of that class.
- **Relevant existing architecture:** [travelers-trips-and-sharing.md §4.2](../../architecture/travelers-trips-and-sharing.md#42-visitor-identity), [§4.3](../../architecture/travelers-trips-and-sharing.md#43-ownercontext), [§4.4](../../architecture/travelers-trips-and-sharing.md#44-ownership-model); [data-model.md — visitors](../../architecture/data-model.md#visitors), [§3.4](../../architecture/data-model.md#34-owner-xor-pattern); [infrastructure-and-integrations.md §6](../../architecture/infrastructure-and-integrations.md#6-persistent-settings); [filament-panels-and-resources.md §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel).
- **Source authority:** [SPEC][spec] L41 (guest usage), L78 (explicit `OwnerContext`), L210 (access-controlled services; owner XOR), L212 (visitor token hash, cookie, no IP/UA/fingerprint/location), L248 (90-day inactive purge, owned by S4-T12), L279 (settings), L397 (traveler isolation).
- **Behaviour that must be preserved:** only the token hash is stored; no IP address, user agent, fingerprint, email or location is persisted for a visitor; the Account panel `OwnerContext` from S1-T05 stays the authenticated user; Phase 1 uses no third-party cookie; S4-T12 owns purging.
- **Applicable approved decisions:** P-D12, P-D18, P-D24, A-05 (first-consumer settings), A-07, P-D49 (verification policy).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S0-T04](../stage-0/S0-T04-redis-separation-and-queue-topology.md), [S0-T06](../stage-0/S0-T06-quality-tooling-and-test-harness.md), [S1-T01](../stage-1/S1-T01-user-identity.md), [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md) |
| Own stage entry | STAGE-4-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S4-T02](S4-T02-trips-days-and-items.md), [S4-T03](S4-T03-saved-items.md), [S4-T05](S4-T05-conversations-storage.md), [S4-T06](S4-T06-consent-ledger.md), [S4-T09](S4-T09-guest-data-claim.md), [S4-T10](S4-T10-privacy-requests-and-export.md), [S4-T12](S4-T12-retention-policy-and-purge-jobs.md), [S5-T01](../stage-5/S5-T01-widgets-and-widget-associations.md), [S6-T14](../stage-6/S6-T14-pwa-shell-and-trip-list.md) |
| Direct Class B decisions | OQ-50, OQ-44b-PRV, OQ-55a, OQ-55h |
| Resolution points | OQ-50: "Ready: each listed issue's admin traveler surface"; OQ-44b-PRV: "Ready: S4-T01 (first affected)"; OQ-55a: "Before **any** affected table-owning issue becomes Ready. S1-T19 does not depend on S1-T01, so S1-T01 is not assumed to come first". OQ-55h: "Before the first affected schema-owning issue becomes Ready" (consumed here from the earlier Stage 1 decision) |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-14 (settings package compatibility for the new fields) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S0-T04](../stage-0/S0-T04-redis-separation-and-queue-topology.md), [S0-T06](../stage-0/S0-T06-quality-tooling-and-test-harness.md), [S1-T01](../stage-1/S1-T01-user-identity.md), [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-50 | Admin authority does not justify exposing traveler data | The support-metadata field set for the Admin Visitors view | Recorded decision listing permitted fields; tests showing excluded fields are absent | No Admin Visitors view beyond an empty, permission-protected shell; no field chosen |
| OQ-44b-PRV | Delivered incrementally by Stage 4 first consumers | Only the guest-expiry fields (for example the inactivity period, source-fixed at 90 days unless the decision makes it editable) and their defaults | Recorded field list and defaults; settings test | No Privacy settings field is added; the 90-day source value is used as a constant only if the decision says so |
| OQ-55a | Unique, immutable public ULID on externally addressable records; `event_id` ULID | The `visitors.public_id` representation | Recorded decision; migration and uniqueness tests | No ULID column type chosen |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - `visitors` migration and model per the dictionary: `public_id`, unique `token_hash`, `created_at`, `last_seen_at`, indexed `expires_at`; no `updated_at`, no `widget_id` (S5-T01 adds it).
  - Guest token issuance: a high-entropy random value in a secure, HttpOnly, path-scoped cookie with a deployment-set SameSite; only its hash is persisted.
  - Visitor resolution: hash the presented cookie, find an unexpired visitor, refresh `last_seen_at` and `expires_at` by the approved rule; an unknown, expired or malformed cookie resolves to no visitor.
  - `OwnerContext`: an immutable value carrying exactly one of user or visitor; a resolver that derives it from the authenticated traveler session or the guest cookie only.
  - An owner-scoped service base that every traveler-owned table service (S4-T02…S4-T10) extends, applying `OwnerContext` to every query and write.
  - The guest-expiry Privacy settings fields approved under OQ-44b-PRV, on the S1-T15 foundation.
  - An Admin Travelers / Visitors read-only support-metadata view limited to the OQ-50 field set.
- **Explicitly excluded:**
  - Purge of inactive visitors and their data (S4-T12).
  - Guest claims and credential invalidation (S4-T09).
  - Widget attribution (`widget_id`, S5-T01).
  - Any traveler-owned table (S4-T02…S4-T07).
  - Other Privacy settings fields (S4-T04, S4-T05, S4-T06, S4-T10) and the administrative Settings cluster (S6-T01).
  - Cross-origin or embedded guest flows (Phase 2).
- **Preserved behaviour:** S1-T05's `AccountResource` scoping; S1-T06 session handling; the S1-T15 settings foundation.
- **Expected deliverables:** migration, model, token service, resolver, `OwnerContext`, owner-scoped service base, settings fields, Admin view, tests, security-audit record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | A guest receives a token generated from a cryptographically secure source with at least the entropy the scope freeze records; only a one-way hash of it is persisted in `visitors.token_hash`, which is unique | [SPEC][spec] L212; [TRV §4.2](../../architecture/travelers-trips-and-sharing.md#42-visitor-identity) |
| FR-02 | The guest cookie is Secure and HttpOnly, scoped to the application path, with SameSite set per deployment configuration; no third-party cookie is used | [SPEC][spec] L212 |
| FR-03 | No IP address, user agent, fingerprint, email or location is persisted for a visitor, in the table or in logs written by this issue | [SPEC][spec] L212, L258 |
| FR-04 | A request presenting a cookie whose hash matches an unexpired visitor resolves to that visitor; an unknown, expired or malformed cookie resolves to no visitor and never to another visitor | [SPEC][spec] L78, L212 |
| FR-05 | `OwnerContext` holds exactly one owner (user or visitor), is resolved server-side only, and an authenticated traveler always resolves to the user, never to a visitor | [SPEC][spec] L78; [TRV §4.3](../../architecture/travelers-trips-and-sharing.md#43-ownercontext) |
| FR-06 | Owner and record identifiers supplied by the client (form fields, route parameters, Livewire properties) never select the owner; every traveler-owned service query is constrained by `OwnerContext` | [SPEC][spec] L210, L397 |
| FR-07 | `last_seen_at` and `expires_at` are updated on use according to the guest-expiry rule; `expires_at` is indexed | [SPEC][spec] L212, L248 |
| FR-08 | The guest-expiry Privacy settings fields approved under OQ-44b-PRV exist on the S1-T15 foundation with their approved defaults; no other Privacy field is introduced | OQ-44b-PRV; A-05 |
| FR-09 | `visitors.public_id` is unique and immutable in the OQ-55a representation | OQ-55a |
| FR-10 | Admins with the visitor-support permission see only the OQ-50 field set; token hashes and any personal content are never shown; businesses and other travelers have no access | [SPEC][spec] L89, L121; OQ-50 |
| FR-11 | The Admin Visitors view offers the source filters (type, status, locale, age, as applicable to visitors) and the stats totals, active and expiring from scoped aggregates, showing only limited owner metadata and never token values or personal content | [SPEC][spec] L329; [FIL §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel); OQ-50 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- Application-owned migration `visitors` per [data-model.md — visitors](../../architecture/data-model.md#visitors); `id` uses the identity generation approved under OQ-55h.
- Unique index on `token_hash`; index on `expires_at`. No `updated_at`, no `widget_id`.

### Models and casts

- `Visitor` model; `token_hash` hidden from serialization; no accessor returns a raw token.

### Relationships

Inverse relations from later traveler-owned models are added by their owning issues; none here.

### Constraints and indexes

- Unique `token_hash` and `public_id`. Portable constraints are tested on SQLite; uniqueness under concurrent issuance is a manual (PostgreSQL) check.

### Services and actions

- `IssueGuestToken`: generates the token, stores the hash, returns the raw value once for the cookie.
- `ResolveOwnerContext`: authenticated traveler → user; otherwise a valid guest cookie → visitor; otherwise none.
- Owner-scoped service base: requires an `OwnerContext` argument; applies `user_id` or `visitor_id` constraints; rejects calls without one.

### Authorization and ownership

- Admin Visitors view: dedicated permission key; read-only; `AdminResource` base.
- Businesses: no access. Account panel: unaffected (authenticated user).

### Filament resources and UI behaviour

- Admin / Travelers / Visitors: list and view of the OQ-50 field set only; no edit, delete or token display.

### Events and jobs

None. No outbox event is source-defined for visitors.

### External integrations

None.

### Cache and consistency

- No visitor or owner data enters shared caches (L258, L295).

### Privacy and security

- Hash algorithm chosen at implementation intake and recorded; the raw token is never logged.
- Cookie attributes reviewed against the deployment's HTTPS and domain configuration.

### Accessibility

- The Admin view follows the S1-T05 conventions; VER-11 manual checks.

### Localization and formatting

- Admin labels translated under the S1-T12 locale rules; no visitor locale is stored.

## Ordered implementation tasks

1. Confirm prerequisites integrated and OQ-50, OQ-44b-PRV and OQ-55a decided; record the hash algorithm, token length and cookie attributes at scope freeze.
2. Add the `visitors` migration and model (FR-01, FR-09).
3. Implement token issuance and the cookie (FR-01…FR-03).
4. Implement visitor resolution and expiry refresh (FR-04, FR-07).
5. Implement `OwnerContext`, its resolver and the owner-scoped service base (FR-05, FR-06).
6. Add the approved guest-expiry settings fields (FR-08).
7. Add the Admin Visitors support-metadata view (FR-10).
8. Add tests, list the manual PostgreSQL checks and run the security audit as the last implementation step.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | A first guest request sets a cookie; the stored `token_hash` differs from the cookie value and equals its hash; the raw value appears in no row or log line | Automated (PHP 8.3, SQLite in-memory): feature test comparing cookie, row and captured log output | Test output | FR-01, FR-03 |
| AC-02 | The guest cookie carries Secure, HttpOnly, the configured path and SameSite attributes | Automated (PHP 8.3, SQLite in-memory): response header assertions | Header assertions | FR-02 |
| AC-03 | The `visitors` schema has no IP, user-agent, fingerprint, email or location column, and visitor creation logs none of those values | Automated (PHP 8.3, SQLite in-memory): migration review and log capture. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and inspect `\d+ visitors`; expected: columns, nullability, defaults, the unique `token_hash` and indexes match data-model.md; evidence: redacted schema listing | Schema listing; log capture; operator-recorded definition | FR-03 |
| AC-04 | A cookie for visitor A resolves to A; a cookie with a tampered value, an unknown hash or an expired visitor resolves to no visitor | Automated (PHP 8.3, SQLite in-memory): feature tests for each case | Test output per case | FR-04 |
| AC-05 | An authenticated traveler who also presents a guest cookie resolves to the user; an admin or business session never resolves to a traveler `OwnerContext` | Automated (PHP 8.3, SQLite in-memory): feature tests across the three session types | Test output | FR-05 |
| AC-06 | A service call that receives a forged owner identifier, or a record identifier owned by another visitor, returns nothing or is denied, and a call without `OwnerContext` is rejected | Automated (PHP 8.3, SQLite in-memory): service and feature tests with two visitors and one user | Test output | FR-06 |
| AC-07 | Using the guest cookie refreshes `last_seen_at` and `expires_at` by the approved rule; an expired visitor is not refreshed | Automated (PHP 8.3, SQLite in-memory): time-controlled feature test | Test output | FR-07 |
| AC-08 | The Privacy settings class contains exactly the approved guest-expiry fields with their approved defaults | Automated (PHP 8.3, SQLite in-memory): settings test against the OQ-44b-PRV decision record | Test output; decision reference | FR-08; VER-14 |
| AC-09 | Duplicate `token_hash` or `public_id` inserts fail; `public_id` cannot be changed through the model | Automated (PHP 8.3, SQLite in-memory): constraint and model tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, insert a duplicate `public_id` and a duplicate `token_hash`; expected: each fails with a unique violation (SQLSTATE 23505); evidence: redacted psql transcript | Test output; operator-recorded constraint and identity output | FR-01, FR-09; OQ-55a |
| AC-10 | An admin without the permission is denied the Visitors view; a permitted admin sees only the OQ-50 fields and never a token hash; a business user receives a denial on direct URL | Automated (PHP 8.3, SQLite in-memory): Filament and feature tests | Test output; rendered field list | FR-10; OQ-50 |
| AC-11 | The Admin Visitors list offers the listed filters and shows the three stats computed from scoped aggregates; no token value, token hash or personal content renders | Automated (PHP 8.3, SQLite in-memory): Filament tests of filters and stats with seeded visitors; render assertions with sentinel values | Test output | FR-11 |
| AC-12 | Each application-owned identity column this issue creates (`visitors.id`) uses exactly the identity generation recorded in the approved OQ-55h decision record; package-owned tables are not inspected or changed; the same inspection shows every index and unique constraint the [dictionary](../../architecture/data-model.md#5-application-owned-tables) lists for these tables | Migration review: each listed migration declares the identity method the OQ-55h decision record names (SQLite in-memory runs cannot establish PostgreSQL identity behaviour). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and query `information_schema.columns` (`is_identity`, `identity_generation`) and `pg_attribute.attidentity` for the `id` column of `visitors`; expected: every listed column is an identity column with the generation the OQ-55h decision record names, and none is a plain sequence default; evidence: redacted query output citing the decision record | Review record; operator-recorded identity query output with the OQ-55h decision reference | FR-01; OQ-55h |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Token generation, hashing and `OwnerContext` invariants |
| Architecture tests | yes | Traveler-owned services extend the owner-scoped base; controllers and Livewire components never read owner IDs from input |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Cookie, resolution, isolation and settings behaviour (AC-01…AC-08, AC-10) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | Uniqueness of `token_hash` and `public_id` (AC-09) |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Duplicate-insert rejection and the production identity column (AC-03, AC-09); identity generation of `visitors.id` against the OQ-55h decision record (AC-12) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour beyond S1-T06 sessions, which this issue only reads |
| Filament / Livewire | yes | Admin Visitors view field set and denial (AC-10) |
| Concurrency | no | Issuance collisions are prevented by the unique index; no shared mutable state beyond it |
| External integration fakes | no | No external integration |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | Cookie attributes reviewed against the deployment configuration |
| Accessibility | yes | Admin view checks (VER-11) |
| Dependency acceptance | no | No new package |
| Filament Blueprint | no | Not large UI work: one read-only Admin view; the Blueprint guidelines apply during implementation |
| Security audit | yes | High-risk ownership boundary: `OwnerContext` resolution, forged identifiers and the Admin view; the last step of the implementation run, folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-50 | B | Ready: each listed issue's admin traveler surface | No support field shown before the decision |
| OQ-44b-PRV | B | Ready: S4-T01 (first affected) | Only this issue's guest-expiry fields; no other Privacy field |
| OQ-55a | B | Before **any** affected table-owning issue becomes Ready. S1-T19 does not depend on S1-T01, so S1-T01 is not assumed to come first | No ULID representation chosen before the decision |
| [OQ-55h](../../decisions/open-questions-and-risks.md#38-physical-database-representations) | B | Before the first affected schema-owning issue becomes Ready — in practice one of the Stage 1 schema owners (S1-T01, S1-T17, S1-T18, S1-T19); this issue is a direct owner in the register and consumes that earlier answer | This issue owns application bigint identity columns (`visitors.id`); it applies the approved identity-generation answer and does not choose `GENERATED ALWAYS` or `GENERATED BY DEFAULT` itself; package-owned tables are not affected. Production identity behaviour is verified manually on PostgreSQL by the identity AC |
| RISK-05 | — | — | Owner isolation proved per service; forged-identifier tests are part of acceptance |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | `visitors` before every traveler-owned table migration (S4-T02…S4-T07) |
| Additive changes | New table and settings fields only |
| Backfills | Not applicable — new table |
| Data integrity | Unique hashes from the first deployment |
| Environment and configuration | Cookie domain, SameSite and HTTPS configuration set per environment |
| Cache and configuration refresh | Configuration cache refreshed after settings migration |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Disabling guest issuance is safe; dropping `visitors` is not a rollback step once traveler data references it |
| Manual operational verification | Operator confirms cookie attributes on the deployed host |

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
| AC-11 | Method stated in AC-11 | Not run | — | — | Not yet implemented | Not applicable |
| AC-12 | Method stated in AC-12 | Not run | — | — | Not yet implemented | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [travelers-trips-and-sharing.md §4.2–§4.4](../../architecture/travelers-trips-and-sharing.md#42-visitor-identity); [data-model.md — visitors](../../architecture/data-model.md#visitors) |
| Stage plan | [stage-4-travel-and-privacy.md](../../plans/stage-4-travel-and-privacy.md) |
| Related issues | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md) (Account `OwnerContext`), [S4-T02](S4-T02-trips-days-and-items.md)…[S4-T10](S4-T10-privacy-requests-and-export.md) (owner-scoped consumers), [S4-T09](S4-T09-guest-data-claim.md) (claims), [S4-T12](S4-T12-retention-policy-and-purge-jobs.md) (purge), [S5-T01](../stage-5/S5-T01-widgets-and-widget-associations.md) (`widget_id`), [S6-T14](../stage-6/S6-T14-pwa-shell-and-trip-list.md) (PWA) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
