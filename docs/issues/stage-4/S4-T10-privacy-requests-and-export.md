# S4-T10 — Privacy requests and export

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S4-T10 |
| Title | Privacy requests and export |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-4/S4-T10-privacy-requests-and-export.md` |
| Stage or milestone | Stage 4 — [Travel and privacy](../../plans/stage-4-travel-and-privacy.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Account (Profile & privacy / Exports: request own export; privacy-request list only if decided); Admin (Travelers / Privacy requests: restricted processing through actions) |
| Affected application areas and layers | `privacy_requests` table and model; request creation and verification; owner-isolated export builder; private expiring export storage; Admin processing actions with redacted case notes; the privacy-request Privacy settings fields |

## Objective and context

- **Desired outcome:** a verified requester can submit access, export, rectification, deletion, objection, restriction and withdrawal requests, which restricted admins process through actions. An export contains only the requesting owner's records, is stored as a private expiring object referenced by `result_ref` and is never delivered through the public CDN. No owner XOR is assumed on `privacy_requests`; ownership semantics follow OQ-22. Sensitive arrays in owner exports follow OQ-58 and are never exported to administrators.
- **Relevant existing architecture:** [privacy-and-security.md §5](../../architecture/privacy-and-security.md#5-privacy-requests-and-export); [data-model.md — privacy_requests](../../architecture/data-model.md#privacy_requests); [backup-restore-and-data-lifecycle.md](../../operations/backup-restore-and-data-lifecycle.md#1-purpose-and-scope).
- **Source authority:** [SPEC][spec] L240 (privacy requests, private expiring results), L260, L214 (never exported to admins), L401; A-07 (export isolation).
- **Behaviour that must be preserved:** no XOR on `privacy_requests`; exports exclude third-party data and internal secrets; claimed data appears under its new owner only; erased data is never resurrected; no Stage 4 widget attribution in exports (S5-T01 extends later); no legal compliance claimed.
- **Applicable approved decisions:** A-05, A-07, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S3-T09](../stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S4-T01](S4-T01-visitor-identity-and-owner-context.md), [S4-T02](S4-T02-trips-days-and-items.md), [S4-T03](S4-T03-saved-items.md), [S4-T05](S4-T05-conversations-storage.md), [S4-T06](S4-T06-consent-ledger.md), [S4-T07](S4-T07-traveler-profiles-and-sensitive-preferences.md), [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md) |
| Own stage entry | STAGE-4-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S4-T09](S4-T09-guest-data-claim.md), [S4-T11](S4-T11-account-deletion-and-erasure.md), [S5-T01](../stage-5/S5-T01-widgets-and-widget-associations.md) |
| Direct Class B decisions | OQ-11k, OQ-20c, OQ-22, OQ-58, OQ-57, OQ-44b-PRV, OQ-55a, OQ-55h |
| Resolution points | OQ-11k: "Ready: S4-T10"; OQ-20c: "Ready: S4-T10"; OQ-22: "Ready: S4-T10 (first affected)"; OQ-58: "Ready: S4-T10 (coordinated with S4-T07 and OQ-34)"; OQ-57: "Ready: S4-T05 (first affected). Release verification (S7-T02, S7-T04) consumes the approved decision; it does not reopen it"; OQ-44b-PRV: "Ready: S4-T01 (first affected)"; OQ-55a: "Before **any** affected table-owning issue becomes Ready. S1-T19 does not depend on S1-T01, so S1-T01 is not assumed to come first". OQ-55h: "Before the first affected schema-owning issue becomes Ready" (consumed here from the earlier Stage 1 decision) |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None owned |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S3-T09](../stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S4-T01](S4-T01-visitor-identity-and-owner-context.md), [S4-T02](S4-T02-trips-days-and-items.md), [S4-T03](S4-T03-saved-items.md), [S4-T05](S4-T05-conversations-storage.md), [S4-T06](S4-T06-consent-ledger.md), [S4-T07](S4-T07-traveler-profiles-and-sensitive-preferences.md), [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-11k | Restricted access; case notes redacted | `status` values | Decision; CHECK and workflow tests | No status set chosen |
| OQ-20c | Legal deadlines validated by counsel | Due-date rules | Decision; due-date tests | `due_at` left null |
| OQ-22 | No XOR constraint assumed on `privacy_requests` | Requester ownership semantics (user, visitor, both) and verification | Decision; isolation tests | Only authenticated users may request until decided; no ownership constraint added |
| OQ-58 | Unconditional administrator exclusion; owner isolation; authorized request handling | Whether verified owner access and export requests include the owner's own sensitive arrays, and how | Decision; export tests | Owner exports omit sensitive arrays until decided |
| OQ-57 | Source-required provenance fields kept; provider/model selection environment-only; secrets never exposed; no visibility or redaction policy preselected | Whether provider/model provenance appears in owner exports | Decision; export tests | Provenance omitted from exports until decided |
| OQ-44b-PRV | Delivered incrementally by Stage 4 first consumers | Only privacy-request Privacy fields (for example export link lifetime) | Decision; settings test | No field added |
| OQ-55a | Unique, immutable public ULID on externally addressable records; `event_id` ULID | `privacy_requests.public_id` | Decision; uniqueness test | No ULID type chosen |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - `privacy_requests` migration and model per the dictionary; ownership constraints only as the OQ-22 decision approves (no owner XOR).
  - Request creation with verification of the requester; the seven request types.
  - Export builder: profile, trips with destinations, days and items, saved items, conversations with decrypted messages, consents, own privacy requests; nothing else.
  - Private, expiring storage of the export and `result_ref`; download only by the verified requester.
  - Admin restricted processing actions with redacted case notes; Account export action.
  - Approved privacy-request Privacy fields.
- **Explicitly excluded:**
  - Deletion execution (S4-T11 performs it when a deletion request is processed).
  - Widget attribution in exports (S5-T01).
  - Legal deadline interpretation beyond the OQ-20c decision; full legal review (S7-T02, OQ-34).
- **Preserved behaviour:** S3-T09 private storage; S4-T01…S4-T07 ownership.
- **Expected deliverables:** migration, model, services, export builder, storage integration, surfaces, tests, security-audit record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | `request_type` is one of the seven source types; `status` uses the OQ-11k values; `requested_at` is set on creation | [SPEC][spec] L240; OQ-11k |
| FR-02 | Requester ownership semantics, and any ownership constraint on `privacy_requests`, are exactly those the OQ-22 decision approves; the accepted architecture defines no owner XOR for this table and this issue adds none, nor any other ownership constraint, unless OQ-22 approves it | [SPEC][spec] L240; OQ-22; [DM](../../architecture/data-model.md#privacy_requests) |
| FR-03 | Access and export requests are verified before processing and `verified_at` is recorded | [SPEC][spec] L240 |
| FR-04 | An export contains only the requesting owner's profile, trips with children, saved items, conversations, consents and own privacy requests | A-07; [PRV §5](../../architecture/privacy-and-security.md#5-privacy-requests-and-export) |
| FR-05 | Exports exclude third-party data, other owners' records, internal secrets, admin notes, and token hashes | [SPEC][spec] L240 |
| FR-06 | Sensitive arrays are never in any admin-visible output (request views, case notes, processing actions, logs or admin-side files); their treatment in the verified owner's own access or export output is exactly what the approved OQ-58 decision specifies | [SPEC][spec] L214, L401; OQ-58 |
| FR-07 | Provider/model provenance in owner exports is exactly what the approved OQ-57 decision specifies | OQ-57 |
| FR-08 | The export is stored as a private, expiring object; `result_ref` never contains a public CDN URL; expired links fail | [SPEC][spec] L240 |
| FR-09 | Only admins with the restricted permission process requests; case notes are redacted; businesses and other travelers have no access | [SPEC][spec] L240 |
| FR-10 | `due_at` follows OQ-20c; claimed data appears under its new owner only; erased data never appears | OQ-20c; A-07 |
| FR-11 | Approved privacy-request Privacy fields exist with defaults; `public_id` follows OQ-55a | OQ-44b-PRV; OQ-55a |
| FR-12 | The Admin Privacy requests resource offers the source filters type, status and due date, the stats open, due soon and completed and the workflow events, to admins with the restricted permission only; whether the Account panel also lists the requester's own requests is not decided here (Open per the panel architecture; ownership per OQ-22) | [SPEC][spec] L334; [FIL §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel); OQ-22 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- Migration per the dictionary; `id` per OQ-55h; index (status, due_at); ownership constraints only as OQ-22 approves.

### Models and casts

- `PrivacyRequest`; case notes redacted on display.

### Relationships

Not applicable.

### Constraints and indexes

Not applicable.

### Services and actions

- `SubmitPrivacyRequest`, `VerifyPrivacyRequest`, `BuildOwnerExport` (queued on `default` or `maintenance` as decided), `ProcessPrivacyRequest` actions.

### Authorization and ownership

- Requester verification; Admin restricted permission; Account export action for the owner.

### Filament resources and UI behaviour

- Account export action; Admin Privacy requests resource with processing actions.

### Events and jobs

Export build is a queued job dispatched after commit.

### External integrations

- Private storage through S3-T09; never the public CDN.

### Cache and consistency

- Exports never cached.

### Privacy and security

- Exports encrypted at rest by the storage layer; links expire; no export content in logs.

### Accessibility

- Account and Admin surfaces; VER-11.

### Localization and formatting

- Export labels in the owner's locale.

## Ordered implementation tasks

1. Confirm prerequisites and the seven direct decisions.
2. Add migration and model (FR-01, FR-02, FR-11).
3. Implement submission and verification (FR-03).
4. Implement the export builder and exclusions (FR-04…FR-07, FR-10).
5. Integrate private expiring storage (FR-08).
6. Build Admin processing and Account export surfaces (FR-09).
7. Add tests and manual checks; run the security audit last.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Invalid request types or statuses are rejected; `requested_at` is set | Automated (PHP 8.3, SQLite in-memory): validation tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, write an invalid `request_type` and `status` directly with SQL; expected: each fails with a CHECK violation (SQLSTATE 23514); evidence: redacted psql transcript | Test output; operator-recorded violations | FR-01 |
| AC-02 | The constraints on `privacy_requests` are exactly those in the dictionary plus any the OQ-22 decision approves; no owner XOR exists | Migration review against data-model.md and the OQ-22 decision record. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: list the table's constraints (`\d+ privacy_requests`); expected: exactly the dictionary constraints plus any OQ-22-approved one, and no owner XOR; evidence: redacted constraint listing | Review record; operator-recorded constraint listing | FR-02 |
| AC-03 | An unverified export request cannot be processed; verification sets `verified_at` | Automated (PHP 8.3, SQLite in-memory): feature test | Row state | FR-03 |
| AC-04 | With two owners seeded, owner A's export contains every A record listed and none of B's | Automated (PHP 8.3, SQLite in-memory): feature test parsing the export | Export content assertions | FR-04 |
| AC-05 | The export contains no token hashes, admin notes, secrets or other owners' data | Automated (PHP 8.3, SQLite in-memory): feature test searching for sentinel values | Search assertions | FR-05 |
| AC-06 | The owner's access and export output treats `accessibility_needs` and `sensitive_diets` exactly as the OQ-58 decision record specifies (inclusion, form and any extra verification); no admin-visible surface for the request, including case notes, processing actions and logs, ever shows them | Automated (PHP 8.3, SQLite in-memory): feature tests driven by the OQ-58 decision record with sentinel values; Filament tests of every admin surface for the request; log capture | Export assertions against the decision record; render and log assertions | FR-06 |
| AC-07 | Provider and model values appear in the owner export exactly as the OQ-57 decision record specifies | Automated (PHP 8.3, SQLite in-memory): feature test driven by the OQ-57 decision record | Export assertions against the decision record | FR-07 |
| AC-08 | `result_ref` points to private storage; the link fails after expiry; no public CDN URL appears | Automated (PHP 8.3, SQLite in-memory): feature test with storage fakes and controlled time. Manual, operator, verification environment after cherry-pick: request the stored export object by its storage path without authorization, and request `result_ref` after expiry; expected: both requests are refused and no public CDN URL exists for the object; evidence: refused-request records | Test output; operator-recorded check | FR-08 |
| AC-09 | An admin without the restricted permission is denied; case notes render redacted; a business user is denied | Automated (PHP 8.3, SQLite in-memory): Filament tests | Test output | FR-09 |
| AC-10 | After a claim, the user's export includes claimed trips; erased records never appear; `due_at` follows the decided rule | Automated (PHP 8.3, SQLite in-memory): feature tests | Export assertions | FR-10 |
| AC-11 | The Privacy class gains only the approved fields; duplicate `public_id` fails | Automated (PHP 8.3, SQLite in-memory): settings and constraint tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, insert a duplicate `public_id`; expected: it fails with a unique violation (SQLSTATE 23505); evidence: redacted psql transcript | Test output | FR-11 |
| AC-12 | A permitted admin sees the listed filters, the three stats from scoped aggregates and the workflow events; an admin without the restricted permission is denied; no Account list is added by this issue | Automated (PHP 8.3, SQLite in-memory): Filament tests with and without the permission | Test output | FR-12 |
| AC-13 | Each application-owned identity column this issue creates (`privacy_requests.id`) uses exactly the identity generation recorded in the approved OQ-55h decision record; package-owned tables are not inspected or changed; the same inspection shows every index and unique constraint the [dictionary](../../architecture/data-model.md#5-application-owned-tables) lists for these tables | Migration review: each listed migration declares the identity method the OQ-55h decision record names (SQLite in-memory runs cannot establish PostgreSQL identity behaviour). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and query `information_schema.columns` (`is_identity`, `identity_generation`) and `pg_attribute.attidentity` for the `id` column of `privacy_requests`; expected: every listed column is an identity column with the generation the OQ-55h decision record names, and none is a plain sequence default; evidence: redacted query output citing the decision record | Review record; operator-recorded identity query output with the OQ-55h decision reference | FR-01; OQ-55h |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Export exclusion filters |
| Architecture tests | yes | Export builder reads only owner-scoped services |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-11 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | No PostgreSQL-only behaviour |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Constraints and identity (AC-01, AC-02, AC-11); identity generation of `privacy_requests.id` against the OQ-55h decision record (AC-13) |
| Manual Redis verification (operator, after cherry-pick) | yes | Export job dispatched to the real queue and processed by a worker |
| Filament / Livewire | yes | Admin and Account surfaces |
| Concurrency | no | Requests processed by single actions |
| External integration fakes | yes | Storage fakes |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | Deployed private-storage reachability check (AC-08) |
| Accessibility | yes | VER-11 |
| Dependency acceptance | no | No new package |
| Filament Blueprint | no | Not large UI work |
| Security audit | yes | High-risk export isolation and admin access; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-11k | B | Ready: S4-T10 | No status set chosen |
| OQ-20c | B | Ready: S4-T10 | `due_at` left null |
| OQ-22 | B | Ready: S4-T10 (first affected) | Not Ready until decided; no ownership constraint or requester rule is invented |
| OQ-58 | B | Ready: S4-T10 (coordinated with S4-T07 and OQ-34) | The export behaviour is not Ready until decided; no inclusion rule is invented, and the admin prohibition holds regardless |
| OQ-57 | B | Ready: S4-T05 (first affected). Release verification (S7-T02, S7-T04) consumes the approved decision; it does not reopen it | The export behaviour is not Ready until decided; no provenance rule is invented |
| OQ-44b-PRV | B | Ready: S4-T01 (first affected) | Only privacy-request fields |
| OQ-55a | B | Before **any** affected table-owning issue becomes Ready. S1-T19 does not depend on S1-T01, so S1-T01 is not assumed to come first | No ULID type chosen |
| [OQ-55h](../../decisions/open-questions-and-risks.md#38-physical-database-representations) | B | Before the first affected schema-owning issue becomes Ready — in practice one of the Stage 1 schema owners (S1-T01, S1-T17, S1-T18, S1-T19); this issue is a direct owner in the register and consumes that earlier answer | This issue owns application bigint identity columns (`privacy_requests.id`); it applies the approved identity-generation answer and does not choose `GENERATED ALWAYS` or `GENERATED BY DEFAULT` itself; package-owned tables are not affected. Production identity behaviour is verified manually on PostgreSQL by the identity AC |
| OQ-34 | B | Release: S7-T02 | No legal compliance claimed by this issue |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | After S4-T07 |
| Additive changes | New table and settings fields |
| Backfills | Not applicable |
| Data integrity | Owner isolation in the export builder |
| Environment and configuration | Private storage configured (S3-T09) |
| Cache and configuration refresh | None |
| Workers and scheduler | Export jobs need running workers |
| External side-effect recovery | Expired exports deleted by the storage lifecycle or a purge decided with S4-T12 |
| Safe rollback boundary | Disabling the export action is safe |
| Manual operational verification | Operator verifies private-object non-reachability and runs the export job through a real worker |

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
| AC-13 | Method stated in AC-13 | Not run | — | — | Not yet implemented | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [privacy-and-security.md §5](../../architecture/privacy-and-security.md#5-privacy-requests-and-export) |
| Stage plan | [stage-4-travel-and-privacy.md](../../plans/stage-4-travel-and-privacy.md) |
| Related issues | [S3-T09](../stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S4-T01](S4-T01-visitor-identity-and-owner-context.md)…[S4-T07](S4-T07-traveler-profiles-and-sensitive-preferences.md), [S4-T09](S4-T09-guest-data-claim.md) (claim effects), [S4-T11](S4-T11-account-deletion-and-erasure.md), [S5-T01](../stage-5/S5-T01-widgets-and-widget-associations.md) (widget extension), [S7-T02](../stage-7/S7-T02-privacy-and-data-exposure-verification.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
