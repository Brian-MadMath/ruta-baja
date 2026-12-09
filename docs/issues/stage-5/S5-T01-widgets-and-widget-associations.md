# S5-T01 — Widgets and widget associations

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S5-T01 |
| Title | Widgets and widget associations |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-5/S5-T01-widgets-and-widget-associations.md` |
| Stage or milestone | Stage 5 — [AI readiness](../../plans/stage-5-ai-readiness.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (AI & Embeds / Widgets: CRUD, logo and cover media); no business widgets; no public embed in Phase 1 |
| Affected application areas and layers | `widgets` table and model; additive nullable `widget_id` columns and FKs on the existing `visitors`, `trips` and `conversations`; widget policy and Admin resource; extensions of the guest-claim, export and erasure contracts to the new associations |

## Objective and context

- **Desired outcome:** admins can manage widget records (name, public key, exact HTTPS allowed origins, destination filters, theme tokens, default locale, rate limit, active flag, logo and cover) for later Phase 2 embeds. The existing `visitors`, `trips` and `conversations` tables gain nullable `widget_id` foreign keys through additive migrations with the OQ-49 delete behaviour. Claims preserve `widget_id` on transferred rows, exports include only the owner's own widget attribution metadata, and erasure handles the associations. No widget is embeddable or attributes anything in Phase 1 traffic.
- **Relevant existing architecture:** [ai-search-and-mcp.md §10](../../architecture/ai-search-and-mcp.md#10-widgets); [data-model.md — widgets](../../architecture/data-model.md#widgets); [travelers-trips-and-sharing.md — Guest claims](../../architecture/travelers-trips-and-sharing.md#guest-claims); [privacy-and-security.md §5](../../architecture/privacy-and-security.md#5-privacy-requests-and-export).
- **Source authority:** [SPEC][spec] L236 (widgets), L212, L218, L232 (`widget_id` columns), L23, L268 (no public embeds in Phase 1); P-D16.
- **Behaviour that must be preserved:** admin-only widgets; `public_key` is not a secret; origin checks are defence in depth, not authentication; S5-T01 does not create `question_logs` (S5-T07 does); no Stage 4 attribution exists before this issue; Phase 2 embed security (CSP frame-ancestors, CORS, signed initialization) is not enabled.
- **Applicable approved decisions:** P-D16, A-07, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S3-T08](../stage-3/S3-T08-media-library-and-image-processing.md), [S4-T01](../stage-4/S4-T01-visitor-identity-and-owner-context.md), [S4-T02](../stage-4/S4-T02-trips-days-and-items.md), [S4-T05](../stage-4/S4-T05-conversations-storage.md), [S4-T09](../stage-4/S4-T09-guest-data-claim.md), [S3-T09](../stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S4-T10](../stage-4/S4-T10-privacy-requests-and-export.md), [S4-T11](../stage-4/S4-T11-account-deletion-and-erasure.md) |
| Own stage entry | STAGE-5-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S5-T07](S5-T07-question-analytics.md) |
| Direct Class B decisions | OQ-54, OQ-49, OQ-55a, OQ-55c, OQ-55h |
| Resolution points | OQ-54: "Ready: S4-T02 (first affected schema owner)"; OQ-49: "Ready: S5-T01"; OQ-55a: "Before **any** affected table-owning issue becomes Ready. S1-T19 does not depend on S1-T01, so S1-T01 is not assumed to come first"; OQ-55c: "Ready: each field's table owner". OQ-55h: "Before the first affected schema-owning issue becomes Ready" (consumed here from the earlier Stage 1 decision) |
| Pending operator decisions (not numbered questions) | [P-D53](../../decisions/decision-traceability.md#73-pending-operator-decisions) — ownership of the Widgets aggregate-usage relation. Not a readiness blocker for this issue, which implements no such relation |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None owned |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S3-T08](../stage-3/S3-T08-media-library-and-image-processing.md), [S4-T01](../stage-4/S4-T01-visitor-identity-and-owner-context.md), [S4-T02](../stage-4/S4-T02-trips-days-and-items.md), [S4-T05](../stage-4/S4-T05-conversations-storage.md), [S4-T09](../stage-4/S4-T09-guest-data-claim.md), [S3-T09](../stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S4-T10](../stage-4/S4-T10-privacy-requests-and-export.md), [S4-T11](../stage-4/S4-T11-account-deletion-and-erasure.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-49 | Additive nullable FKs in Stage 5 | The delete behaviour of every `widget_id` FK (decided here, consumed by S5-T07) | Decision; FK behaviour tests | No FK added until decided |
| OQ-54 | Content languages es/en/fr; embeddings per published content locale; no single storage domain preselected | `widgets.default_locale` representation | Decision; validation test | No locale domain chosen |
| OQ-55a | Unique, immutable public ULID on externally addressable records; `event_id` ULID | `widgets.public_id` | Decision; uniqueness test | No ULID type chosen |
| OQ-55c | Source-defined `bigint` counters and fixed types not reopened | `widgets.rate_limit_per_minute` width | Decision; migration | No width chosen |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - `widgets` migration and model per the dictionary (soft deletes; `logo` and `cover` media).
  - Additive migrations adding nullable `widget_id` with FKs to `visitors`, `trips` and `conversations`, with the OQ-49 delete behaviour.
  - Widget policy and Admin CRUD resource; validation of exact HTTPS origins and allowlisted theme tokens.
  - Claim extension: `widget_id` preserved on transferred rows.
  - Export extension: the owner's own widget attribution metadata only, never widget configuration or other owners' data.
  - Erasure extension: associations handled so erased rows leave no attribution behind.
- **Explicitly excluded:**
  - `question_logs` and its `widget_id` (S5-T07).
  - Public embeds, CSP frame-ancestors, CORS, signed initialization and session credentials (Phase 2).
  - Business widgets.
  - Setting `widget_id` from any Phase 1 request.
- **Preserved behaviour:** S4-T09 claim, S4-T10 export and S4-T11 erasure contracts, which this issue extends rather than replaces.
- **Expected deliverables:** migrations, model, policy, Admin resource, contract extensions, tests, security-audit record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | `widgets` matches the dictionary: unique `public_id` and `public_key`, `allowed_origins`, `destination_filters`, `theme`, `default_locale`, non-negative `rate_limit_per_minute`, `is_active`, soft deletes | [SPEC][spec] L236; [DM](../../architecture/data-model.md#widgets) |
| FR-02 | `allowed_origins` accepts only exact HTTPS origins (scheme, host and optional port; no path, wildcard or `http`) | [SPEC][spec] L236 |
| FR-03 | `theme` accepts only allowlisted tokens; unknown keys or raw CSS are rejected | [SPEC][spec] L236 |
| FR-04 | Only admins with widget permissions manage widgets; businesses and travelers have no access; there is no business widget | [SPEC][spec] L236 |
| FR-05 | Widget `logo` and `cover` media are admin-only and follow the media publication boundary | [SPEC][spec] L236; S3-T08, S3-T09 |
| FR-06 | Nullable `widget_id` columns with FKs to `widgets` are added to `visitors`, `trips` and `conversations` by additive migrations, with the OQ-49 delete behaviour | [SPEC][spec] L212, L218, L232; P-D16; OQ-49 |
| FR-07 | No Phase 1 request path sets `widget_id`; existing rows keep null | P-D16; [SPEC][spec] L23 |
| FR-08 | A guest claim preserves `widget_id` on every transferred row | [travelers-trips-and-sharing.md — Guest claims](../../architecture/travelers-trips-and-sharing.md#guest-claims) |
| FR-09 | An owner export includes only that owner's own widget attribution metadata (for example the widget public ID on their rows), never widget configuration or other owners' data | A-07; [PRV §5](../../architecture/privacy-and-security.md#5-privacy-requests-and-export) |
| FR-10 | Erasure removes or anonymizes attributed rows with the rest of the account; deleting a widget follows the OQ-49 behaviour without deleting traveler data unless that is the decision | [SPEC][spec] L253; OQ-49 |
| FR-11 | `default_locale` follows OQ-54; `public_id` follows OQ-55a; `rate_limit_per_minute` follows OQ-55c | OQ-54, OQ-55a, OQ-55c |
| FR-12 | The Admin Widgets resource foundation offers the status filter and the active stat. The coverage, failed-or-stale and job-status figures of the source row come from the embedding status resource (S5-T05 FR-11). The aggregate-usage relation is not implemented by this issue: it needs an approved analytics data source (`question_logs`, created by S5-T07), and its ownership is pending operator decision P-D53 | [SPEC][spec] L333; [FIL §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel); P-D53 (pending) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- `widgets` migration; `id` per OQ-55h.
- Three additive migrations on existing tables; nullable columns; FK actions per OQ-49; indexes on `widget_id`.

### Models and casts

- `Widget` with json casts and validation; relations from `Visitor`, `Trip`, `Conversation`.

### Relationships

- Widget has many visitors, trips and conversations (nullable).

### Constraints and indexes

- Unique `public_key` and `public_id`; FKs per OQ-49.

### Services and actions

- Widget CRUD actions; claim, export and erasure extension points in S4-T09, S4-T10 and S4-T11 services.

### Authorization and ownership

- Admin-only permissions; policy denies business and traveler guards.

### Filament resources and UI behaviour

- Admin AI & Embeds / Widgets resource with origin and theme validation and media fields.

### Events and jobs

None.

### External integrations

Not applicable.

### Cache and consistency

- No widget data in shared caches beyond configuration needed for Phase 2 (none in Phase 1).

### Privacy and security

- Exports carry only the owner's attribution; widget configuration never exported to travelers.

### Accessibility

- Admin resource; VER-11.

### Localization and formatting

- Default locale per OQ-54.

## Ordered implementation tasks

1. Confirm prerequisites and OQ-49, OQ-54, OQ-55a, OQ-55c decided.
2. Add the `widgets` migration and model (FR-01, FR-11).
3. Add validation for origins and theme (FR-02, FR-03).
4. Add policy, Admin resource and media (FR-04, FR-05).
5. Add the three additive `widget_id` migrations (FR-06, FR-07).
6. Extend claim, export and erasure (FR-08…FR-10).
7. Add tests and manual checks; run the security audit last.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Duplicate `public_key` or `public_id` fails; a negative rate limit is rejected; soft-deleted widgets disappear from the default list | Automated (PHP 8.3, SQLite in-memory): constraint and Filament tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, insert a duplicate `public_key` and a duplicate `public_id`; expected: each fails with a unique violation (SQLSTATE 23505); evidence: redacted psql transcript | Test output; operator-recorded definition | FR-01, FR-11 |
| AC-02 | `https://a.example` is accepted; `http://a.example`, `https://*.example`, `https://a.example/path` are rejected | Automated (PHP 8.3, SQLite in-memory): validation tests | Test output | FR-02 |
| AC-03 | A theme with an unknown key or raw CSS is rejected | Automated (PHP 8.3, SQLite in-memory): validation test | Test output | FR-03 |
| AC-04 | An admin without permission, a business user and a traveler are denied every widget page and action, including by direct URL and Livewire | Automated (PHP 8.3, SQLite in-memory): Filament and feature tests | Test output | FR-04 |
| AC-05 | Logo and cover uploads follow the media pipeline and are not reachable by non-admins before publication | Automated (PHP 8.3, SQLite in-memory): feature test with storage fakes | Test output | FR-05 |
| AC-06 | After migration, the three tables have nullable `widget_id` FKs with the decided delete behaviour; existing rows are null | Automated (PHP 8.3, SQLite in-memory): migration test with pre-existing rows. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the three additive migrations on a copy of populated `visitors`, `trips` and `conversations` and inspect the FKs; expected: existing rows keep null `widget_id`, the FKs exist with the OQ-49 delete action, and no row is rewritten; evidence: redacted FK definitions and before/after row counts | Test output; operator-recorded FK definitions | FR-06 |
| AC-07 | Creating visitors, trips and conversations through every Phase 1 path leaves `widget_id` null | Automated (PHP 8.3, SQLite in-memory): feature tests | Row state | FR-07 |
| AC-08 | A claimed guest trip with a `widget_id` keeps it under the new owner | Automated (PHP 8.3, SQLite in-memory): feature test extending the S4-T09 suite | Row state | FR-08 |
| AC-09 | Owner A's export lists A's widget attribution only and contains no widget configuration or B's data | Automated (PHP 8.3, SQLite in-memory): feature test extending the S4-T10 suite | Export assertions | FR-09 |
| AC-10 | After erasure, no attributed row of the user remains; deleting a widget applies the OQ-49 behaviour | Automated (PHP 8.3, SQLite in-memory): feature tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, delete a widget referenced by a visitor, trip and conversation; expected: the referencing rows follow the OQ-49 action exactly (set null, restrict or as decided); evidence: redacted psql transcript and before/after rows | Row state; operator-recorded result | FR-10 |
| AC-11 | A permitted admin filters widgets by status and sees the active count; the resource shows no coverage, usage or question-derived figure and no aggregate-usage relation; a user without widget permission is denied | Automated (PHP 8.3, SQLite in-memory): Filament tests with and without widget permission | Test output | FR-12 |
| AC-12 | Each application-owned identity column this issue creates (`widgets.id`) uses exactly the identity generation recorded in the approved OQ-55h decision record; package-owned tables are not inspected or changed; the same inspection shows every index and unique constraint the [dictionary](../../architecture/data-model.md#5-application-owned-tables) lists for these tables | Migration review: each listed migration declares the identity method the OQ-55h decision record names (SQLite in-memory runs cannot establish PostgreSQL identity behaviour). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and query `information_schema.columns` (`is_identity`, `identity_generation`) and `pg_attribute.attidentity` for the `id` column of `widgets`; expected: every listed column is an identity column with the generation the OQ-55h decision record names, and none is a plain sequence default; evidence: redacted query output citing the decision record | Review record; operator-recorded identity query output with the OQ-55h decision reference | FR-01; OQ-55h |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Origin and theme validators |
| Architecture tests | no | No new layer rule |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-10 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | FK actions are portable; PostgreSQL behaviour verified manually |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Additive migrations on populated tables, FK actions and identity (AC-01, AC-06, AC-10); identity generation of `widgets.id` against the OQ-55h decision record (AC-12) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour |
| Filament / Livewire | yes | Admin Widgets resource |
| Concurrency | no | No concurrent write behaviour introduced |
| External integration fakes | yes | Storage fakes |
| Authorized sandbox | no | Not applicable |
| Other manual verification | no | No other manual checks |
| Accessibility | yes | VER-11 |
| Dependency acceptance | no | No new package |
| Filament Blueprint | no | Not large UI work (one Admin resource without relation managers) |
| Security audit | yes | High-risk: admin-only boundary and extensions of claim, export and erasure; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-54 | B | Ready: S4-T02 (first affected schema owner) | No locale domain chosen |
| OQ-49 | B | Ready: S5-T01 | No FK until decided |
| OQ-55a | B | Before **any** affected table-owning issue becomes Ready. S1-T19 does not depend on S1-T01, so S1-T01 is not assumed to come first | No ULID type chosen |
| OQ-55c | B | Ready: each field's table owner | No width chosen |
| [OQ-55h](../../decisions/open-questions-and-risks.md#38-physical-database-representations) | B | Before the first affected schema-owning issue becomes Ready — in practice one of the Stage 1 schema owners (S1-T01, S1-T17, S1-T18, S1-T19); this issue is a direct owner in the register and consumes that earlier answer | This issue owns application bigint identity columns (`widgets.id`); it applies the approved identity-generation answer and does not choose `GENERATED ALWAYS` or `GENERATED BY DEFAULT` itself; package-owned tables are not affected. Production identity behaviour is verified manually on PostgreSQL by the identity AC |
| [P-D53](../../decisions/decision-traceability.md#73-pending-operator-decisions) (pending operator decision; related, not a blocker of this issue) | Pending | Before the issue that implements the aggregate-usage relation becomes Ready | No relation or usage figure here; no fabricated metrics |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | `widgets` first, then the three additive migrations; each additive migration is online-safe for nullable columns |
| Additive changes | New table and nullable columns |
| Backfills | None — existing rows stay null |
| Data integrity | FK actions per OQ-49 |
| Environment and configuration | None |
| Cache and configuration refresh | None |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Dropping the nullable columns is possible only before any attribution exists; in Phase 1 none exists |
| Manual operational verification | Operator runs the PostgreSQL checks of AC-01, AC-06, AC-10 |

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
| Architecture references | [ai-search-and-mcp.md §10](../../architecture/ai-search-and-mcp.md#10-widgets) |
| Stage plan | [stage-5-ai-readiness.md](../../plans/stage-5-ai-readiness.md) |
| Related issues | [S4-T01](../stage-4/S4-T01-visitor-identity-and-owner-context.md), [S4-T02](../stage-4/S4-T02-trips-days-and-items.md), [S4-T05](../stage-4/S4-T05-conversations-storage.md), [S4-T09](../stage-4/S4-T09-guest-data-claim.md), [S4-T10](../stage-4/S4-T10-privacy-requests-and-export.md), [S4-T11](../stage-4/S4-T11-account-deletion-and-erasure.md), [S5-T07](S5-T07-question-analytics.md) (`question_logs.widget_id`) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
