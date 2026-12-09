# S2-T06 — Catalog content foundation

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S2-T06 |
| Title | Catalog content foundation |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-2/S2-T06-catalog-content-foundation.md` |
| Stage or milestone | Stage 2 — [Catalog and taxonomy](../../plans/stage-2-catalog.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None directly: no resource or page is created. The conventions are consumed by the Admin and Business catalog resources of S2-T08…S2-T11 |
| Affected application areas and layers | Shared catalog-content migration conventions (column set, CHECKs and indexes applied by each content table's owner), shared model behaviour (traits or base classes) for translations, slugs, state, `content_version`, actor columns and ownership; the catalog content state classes; the shared availability value domain; shared form/table/infolist fragments for the shared columns in the shared builders; test-only fixture schema |

## Objective and context

- **Desired outcome:** one canonical, reusable foundation exists for the four catalog content types (places, experiences, offers, events): the source-defined shared columns and indexes, translated and Markdown fields, stable unique slugs, the `draft` → `in_review` → `published` | `rejected` and `published` → `archived` state model executable only through actions, `content_version` behaviour as approved under OQ-56, the availability value domain approved under OQ-11a, server-set `created_by`/`updated_by`, and server-side ownership through `BusinessContext`. In Stage 2 every record remains draft or internal: no transition beyond `draft` is exposed and nothing becomes public.
- **Relevant existing architecture:** [data-model.md — Shared catalog content columns](../../architecture/data-model.md#shared-catalog-content-columns) and [§3.3 shared value domains](../../architecture/data-model.md#33-shared-value-domains); [catalog-and-taxonomy.md §4.2](../../architecture/catalog-and-taxonomy.md#42-shared-content-fields-and-states), [§4.3](../../architecture/catalog-and-taxonomy.md#43-ownership-and-reference-rules), [§4.7](../../architecture/catalog-and-taxonomy.md#47-availability-and-schedules), [§4.12](../../architecture/catalog-and-taxonomy.md#412-slugs); [moderation-and-publication.md — Catalog content lifecycle](../../architecture/moderation-and-publication.md#catalog-content-lifecycle) and [§4.3](../../architecture/moderation-and-publication.md#43-moderation-concurrency-and-instant-edits).
- **Source authority:** [SPEC][spec] L140 (shared columns, slugs), L142–150 (availability on every content type), L168 (states, `content_version` advances only when live data changes; Spatie state transitions), L176 (never direct state editing), L180 (stale versions rejected), L186 (instant-edit allowlist), L398 (no publication leakage; newer edits never overwritten).
- **Behaviour that must be preserved:** a published record stays published while an edit is pending; `content_version` advances only when live data changes; transitions are executed only by actions; posted `business_id` is never trusted; no duplicate base table is created to share implementation.
- **Applicable approved decisions:** P-D13, P-D31, A-03 (no publication controls before their Stage 3 services), B1-F01 (OQ-56 scope), B1-F06, B1-F12.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T16](../stage-1/S1-T16-domain-value-types-and-model-conventions.md), [S1-T17](../stage-1/S1-T17-business-and-category-foundation.md), [S2-T01](S2-T01-money-schedules-and-geospatial-queries.md), [S2-T02](S2-T02-translatable-markdown-and-map-fields.md) |
| Own stage entry | STAGE-2-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S2-T08](S2-T08-places.md), [S2-T09](S2-T09-experiences.md), [S2-T10](S2-T10-events-and-occurrences.md), [S2-T11](S2-T11-offers.md), [S3-T02](../stage-3/S3-T02-field-auditing-and-log-surfaces.md), [S3-T03](../stage-3/S3-T03-approval-request-lifecycle.md) |
| Direct Class B decisions | OQ-11a, OQ-56, OQ-55a |
| Resolution points | OQ-11a: "Ready: S2-T06 (first affected)". OQ-56: "Before the first affected issue establishes versioning behaviour: Ready: S2-T06. Stage 7 release verification consumes the approved decision; it does not reopen it". OQ-55a: "Before **any** affected table-owning issue becomes Ready. S1-T19 does not depend on S1-T01, so S1-T01 is not assumed to come first" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None direct. VER-11 applies to the consuming resources, not to this foundation |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T16](../stage-1/S1-T16-domain-value-types-and-model-conventions.md), [S1-T17](../stage-1/S1-T17-business-and-category-foundation.md), S2-T01 (money, schedules, geospatial) and S2-T02 (translatable, Markdown, map fields) accepted and integrated in the authorized base; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-11a | Availability is on the instant-edit allowlist (L186) | The `availability_status` value set shared by all four content types | Recorded value set; the shared value domain and CHECK convention matching it | No value set chosen; the shared domain is not created with guessed values |
| OQ-56 | Stale versions rejected; newer edits never silently overwritten; approval never overwrites instant-edited availability; no stale-version merge or extra version field authorized | Whether an instant edit advances `content_version`, and how an availability-only intervening change is treated, as far as the `content_version` convention must encode it | Recorded decision; `content_version` behaviour and tests matching it | The issue cannot become Ready. No additional version counter, snapshot or rebase is introduced; the interim rule "a `base_version` mismatch fails as stale" stays in force unless and until the OQ-56 decision explicitly approves an availability-only exception; this issue approves none |
| OQ-55a | Unique, immutable public ULID | Physical ULID representation used by the shared `public_id` convention for the four content tables | Recorded decision; convention and uniqueness test | No storage type chosen here |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - The shared column convention of the dictionary (`public_id`, `business_id` with places-only nullability, model-specific category FK, translated `name`/`summary`/`description`, unique `slug`, `destination`, `state`, `published_at`, `content_version` default 0, `created_by`, `updated_by`, timestamps, soft delete) and its indexes, as a reusable migration convention that each content table's owner applies.
  - The concrete per-table category column naming rule (the dictionary leaves the name to this issue) recorded once for S2-T08…S2-T11.
  - Shared model behaviour: translations (S2-T02 fields, S1-T16 fallback), Markdown `description`, slug generation through the sluggable package accepted by S1-T17 with stability rules, soft deletes, protected attributes.
  - Catalog content state classes with only the source-defined transitions, executable only through actions; in Stage 2 no action executes any transition out of `draft`.
  - `content_version` convention: starts at 0, advances only when live data changes, behaviour exactly as the approved OQ-56 decision states.
  - Shared `availability_status` value domain per OQ-11a, with `availability_updated_at` semantics, for each type's own column.
  - Server-side actor and ownership rules: `created_by`/`updated_by` from the authenticated actor; `business_id` from `BusinessContext` for business users; posted values ignored.
  - Shared form/table/infolist fragments for the shared columns, with state shown as text badges.
- **Explicitly excluded:**
  - Creating any content table (S2-T08 places, S2-T09 experiences, S2-T10 events, S2-T11 offers); no generic or duplicate base table.
  - Submission, approval, publication, archive or restore actions and any public transition (S3-T03, S3-T05, S3-T06, S3-T13); `PublishedCatalog` (S3-T07).
  - The instant-edit allowlist enumeration per model and instant-edit actions (S3-T06).
  - Slug redirects (OQ-10, S3-T13); trash purge (S4-T12).
  - Field auditing (S3-T02); media collections (S3-T08).
- **Preserved behaviour:** `BusinessContext` and policies (S1-T17); base resources (S1-T05); value types and translation fallback (S1-T16); money, schedule and geography contracts (S2-T01); field components (S2-T02).
- **Expected deliverables:** migration convention, shared model behaviour, state classes, value domain, ownership and actor conventions, shared builder fragments, test-only fixture schema and the tests in the acceptance criteria.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze; expected only recording the category-column naming rule and the OQ-11a/OQ-56 answers where the gate directs. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | The shared column convention reproduces the dictionary's shared catalog columns, nullability, defaults and indexes exactly, with `business_id` nullable for places only and `content_version` bigint default 0 | [SPEC][spec] L140; [DM shared columns](../../architecture/data-model.md#shared-catalog-content-columns) |
| FR-02 | The convention is applied by each content table's owner to its own table; no generic, base or duplicate table is created | [DM shared columns](../../architecture/data-model.md#shared-catalog-content-columns); [CAT §3](../../architecture/catalog-and-taxonomy.md#3-components) |
| FR-03 | One recorded naming rule fixes the concrete model-specific category FK column name for all four tables, without changing its semantics (RESTRICT FK to the type's category table) | [DM shared columns](../../architecture/data-model.md#shared-catalog-content-columns) note |
| FR-04 | `state` is constrained to `draft`/`in_review`/`published`/`rejected`/`archived`; the state classes allow only draft → in_review, in_review → published, in_review → rejected and published → archived plus the controlled republication path, and a direct state write outside an action is rejected | [SPEC][spec] L168, L176; [MOD lifecycle](../../architecture/moderation-and-publication.md#catalog-content-lifecycle) |
| FR-05 | In Stage 2 no action, route, resource or bulk action executes a transition out of `draft`; new records start in `draft` | [CAT §7](../../architecture/catalog-and-taxonomy.md#7-workflow-responsibilities-by-stage); A-03 |
| FR-06 | `content_version` starts at 0 and advances only when live data changes; edits to a record that has never been published do not advance it; its behaviour for instant edits follows the approved OQ-56 decision exactly | [SPEC][spec] L168; OQ-56 |
| FR-07 | No additional version counter, snapshot column, rebase or merge mechanism is introduced, and nothing in this foundation lets a request with a mismatched `base_version` succeed while no OQ-56 exception is approved | [MOD §4.3](../../architecture/moderation-and-publication.md#43-moderation-concurrency-and-instant-edits); OQ-56 invariant |
| FR-08 | Slugs are generated from the translated name through the accepted sluggable package, unique per table, and unchanged by later edits once `published_at` is set; no redirect is created | [SPEC][spec] L140; [CAT §4.12](../../architecture/catalog-and-taxonomy.md#412-slugs) |
| FR-09 | `name`, `summary` and `description` are translated (`es`/`en`/`fr`) with the S1-T16 fallback; `description` is Markdown rendered only through the S2-T02 safe renderer | [SPEC][spec] L140; [LOC §3](../../architecture/localization-geography-and-accessibility.md#32-translatable-content) |
| FR-10 | `created_by` and `updated_by` are set server-side from the authenticated actor and are not mass-assignable from input | [DM shared columns](../../architecture/data-model.md#shared-catalog-content-columns) |
| FR-11 | For business users the owning `business_id` is always the `BusinessContext` business; a posted or forged `business_id` neither selects nor assigns another business's record, and only admins can create records with null `business_id` (public places) | [SPEC][spec] L77, L142; [CAT §4.3](../../architecture/catalog-and-taxonomy.md#43-ownership-and-reference-rules) |
| FR-12 | The shared `availability_status` value domain is exactly the OQ-11a set, each type's column carries its CHECK, and `availability_updated_at` records when availability last changed | [SPEC][spec] L142–150, L186; OQ-11a |
| FR-13 | `destination` uses the `DestinationCode` CHECK from S1-T16 | [DM §3.3](../../architecture/data-model.md#33-shared-value-domains) |
| FR-14 | Shared builder fragments render the shared columns with labelled fields and text state badges, and never authorize through visibility | [FIL §5](../../architecture/filament-panels-and-resources.md#5-shared-builders), [§6](../../architecture/filament-panels-and-resources.md#6-page-and-interaction-conventions) |
| FR-15 | The `content_version` convention supports three distinct outcomes that consumers apply: (1) a stale moderated change is always rejected; (2) while no approved exception exists, any `base_version` mismatch is rejected (interim strict rule); (3) an availability-only preservation behaviour applies only if the OQ-56 decision explicitly approves it. This issue approves no exception, and (2) and (3) are never mandatory at the same time | [MOD §4.3](../../architecture/moderation-and-publication.md#43-moderation-concurrency-and-instant-edits); [SPEC][spec] L180, L186; OQ-56 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Created here:** no application table. The shared column convention (columns, CHECKs, FKs, indexes) is delivered as a reusable migration convention.
- **Created by the consuming issues:** `places` (S2-T08), `experiences` (S2-T09), `events` (S2-T10), `offers` (S2-T11), each applying the convention plus its own columns.
- **Consumed:** `users` (actor FKs, OQ-51 anonymization consumed), `businesses` (S1-T17), category tables (S1-T17, S2-T03).
- **Unresolved representations:** `public_id` (OQ-55a); `availability_status` values (OQ-11a); `content_version` instant-edit behaviour (OQ-56). The `state` default is not stated by SPEC; `draft` is the entry state set by creation actions.
- **Test-only fixture schema:** a fixture table and model, created only inside the test suite on the SQLite in-memory test database, prove the convention before the first real consumer; it is never a production migration.

### Models and casts

Shared behaviour (traits or base classes, named at intake by repository conventions): translatable casts, Markdown description, slug options, soft deletes, state casting to the content state classes, `content_version` as integer, actor columns guarded, `public_id` generation and immutability (S1-T16 convention).

### Relationships

Belongs to `Business` (nullable for places), to the type's category, and to `User` through `created_by`/`updated_by`. Morph aliases from S1-T16.

### Constraints and indexes

Indexes (business_id, state), (destination, state), (category_id-equivalent, state), (published_at), unique(public_id), unique(slug); `state` CHECK; `destination` CHECK; `availability_status` CHECK per OQ-11a; FK RESTRICT to categories.

### Services and actions

- **Create draft / update draft** conventions used by the content actions of S2-T08…S2-T11: actor admin or business user; authorization by policy; `business_id` from `BusinessContext`; validation of translations and references in the action; one transaction; no external side effect.
- No submission, approval, publication, archive, restore or instant-edit action is introduced.

### Authorization and ownership

Ownership is resolved server-side for every write and read scope; public places (null `business_id`) are admin-only and cannot be claimed by editing. Policies are per model (owners S2-T08…S2-T11) and follow this convention.

### Filament resources and UI behaviour

No resource or page. Shared builder fragments for the shared columns (translated fields, Markdown editor, destination, category select, state badge, availability) are provided for the consuming resources; state is never editable as a field.

### Events and jobs

Not applicable — no outbox event is produced in Stage 2; `content.*` events are produced by Stage 3 actions.

### External integrations

Not applicable — no external service.

### Cache and consistency

Not applicable — no cache. `content_version` is the concurrency token later consumed by S3-T03, S3-T05, S3-T06 and S3-T13.

### Privacy and security

No traveler data on catalog records. Actor columns follow OQ-51 anonymization. Markdown is stored as text and rendered only by the safe renderer, so raw HTML or unsafe links never reach a page.

### Accessibility

Not applicable directly — no page. The fragments provide labels and text badges so consuming resources can meet VER-11.

### Localization and formatting

Translated columns use `es`/`en`/`fr`; Spanish is required at publication time, which is enforced later by S3-T05, not at draft time.

## Ordered implementation tasks

1. Confirm at intake that OQ-11a, OQ-56 and OQ-55a are decided and the prerequisites are integrated.
2. Record the category-column naming rule (FR-03).
3. Implement the shared column convention and indexes (FR-01, FR-02, FR-13).
4. Implement the state classes with the source transitions and the Stage 2 draft-only boundary (FR-04, FR-05).
5. Implement `content_version` per the OQ-56 decision with no extra mechanism (FR-06, FR-07).
6. Implement slugs, translations, Markdown and actor columns (FR-08…FR-10).
7. Implement the ownership convention and the availability value domain (FR-11, FR-12).
8. Provide the shared builder fragments (FR-14).
9. Add the test-only fixture schema and the tests in the acceptance criteria.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | A fixture table built with the convention matches the dictionary's shared columns, nullability, defaults and indexes, and an unknown `destination` value is rejected by the `DestinationCode` CHECK | Automated (PHP 8.3, SQLite in-memory): migration review. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and inspect the definitions (`\d+`, `pg_constraint`, `pg_indexes`); inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; expected: every column, nullability, default, CHECK, FK and index matches data-model.md (and each application-owned identity column matches the OQ-55h decision record where the criterion names it); each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; evidence: redacted schema listing, redacted psql transcript | Schema listing compared with data-model.md; operator-recorded redacted schema listing, redacted psql transcript | FR-01, FR-13 |
| AC-02 | The production migration set contains no generic, base or duplicate catalog table | Migration review | Migration listing | FR-02 |
| AC-03 | The recorded category-column naming rule exists and the fixture applies it with a RESTRICT FK | Documentation and schema review | Rule reference; FK listing | FR-03 |
| AC-04 | Invalid `state` values are rejected by the database; disallowed transitions (for example draft → published, rejected → published) fail; a direct attribute write of `state` outside an action is refused | Automated (PHP 8.3, SQLite in-memory): CHECK test (PostgreSQL-only parts skip on SQLite); unit tests on state classes; feature test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; expected: each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; evidence: redacted psql transcript | Test output; operator-recorded redacted psql transcript | FR-04 |
| AC-05 | New records start in `draft`; no route, resource action or bulk action exposes submit, approve, publish, archive or restore | Feature test; route and action listing | Test output; listing | FR-05 |
| AC-06 | Editing a never-published record leaves `content_version` at 0; the version behaviour for the OQ-56-decided cases matches the recorded decision | Domain workflow tests on the fixture | Test output with decision reference | FR-06 |
| AC-07 | The schema has no extra version or snapshot column, and no code path accepts a mismatched `base_version` | Schema and code review; architecture test | Review note; test output | FR-07 |
| AC-08 | Slugs are generated and unique; changing the name after `published_at` is set leaves the slug unchanged | Feature test on the fixture | Test output | FR-08 |
| AC-09 | Missing translations fall back per S1-T16; a description containing raw HTML or a `javascript:` link renders without them | Feature tests | Test output | FR-09 |
| AC-10 | `created_by` and `updated_by` equal the authenticated actor even when input supplies other values | Feature test | Test output | FR-10 |
| AC-11 | Business A's user creating or updating with Business B's `business_id`, or with a null `business_id`, ends with Business A's ownership or a denial, and Business B's records are never selected | Feature tests with two factory businesses | Test output | FR-11 |
| AC-12 | `availability_status` accepts exactly the OQ-11a values and rejects others; `availability_updated_at` changes only when availability changes | Automated (PHP 8.3, SQLite in-memory): CHECK test (PostgreSQL-only parts skip on SQLite); feature test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; expected: each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; evidence: redacted psql transcript | Test output; operator-recorded redacted psql transcript | FR-12 |
| AC-13 | The shared fragments render labelled fields and text state badges, and a resource using them gains no access through hidden fields | Filament test on a test resource using the fixture | Test output | FR-14 |
| AC-14 | On the fixture: a moderated change based on a stale `content_version` is rejected; while no exception is approved, any `base_version` mismatch is rejected; an availability-only preservation case is tested only if the OQ-56 decision approves it; in every case the approved live data is unchanged after rejection and the version check and write are atomic | Domain workflow tests on the fixture against the recorded OQ-56 decision | Test output with decision reference | FR-07, FR-15; OQ-56 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | State transition rules (AC-04) |
| Architecture tests | yes | No direct state writes and no extra version mechanism; models do not read the panel (AC-04, AC-07) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Ownership, actors, slugs, translations, draft-only boundary (AC-05, AC-08…AC-11); stale, strict-mismatch and (only if approved) availability-only outcomes with preserved live data (AC-14) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Shared columns, CHECKs, FKs and indexes on a test-only fixture on real PostgreSQL by the operator (AC-01, AC-03, AC-04, AC-12) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour |
| Filament / Livewire | yes | Shared fragments on a test resource (AC-13) |
| Concurrency | no | No concurrent write path exists in Stage 2; the convention's outcomes are proven sequentially on the fixture (AC-14), and concurrent stale-version, strict-mismatch and (if approved) availability-only behaviour with atomicity are verified by S3-T03 and S3-T06 against this convention |
| External integration fakes | no | No external service |
| Authorized sandbox | no | No external service |
| Other manual verification | yes | Migration and schema reviews (AC-02, AC-07) |
| Accessibility | no | No page; consuming resources perform VER-11 |
| Dependency acceptance | no | No new package (sluggable accepted by S1-T17, translatable and states by S1-T16) |
| Filament Blueprint | not required | No resource, page or action is created; the fragments are planned within the consuming resources' Blueprint runs (S2-T08…S2-T11) |
| Security audit | required | High-risk tenancy boundary ([testing-and-quality-gates.md §8](../../development/testing-and-quality-gates.md#8-blueprint-security-audit-and-decision-triggers)): audit the shared ownership and actor convention — server-derived `business_id` through BusinessContext, `created_by`/`updated_by`, protected attributes against mass assignment. AC-10 and AC-11 remain the concrete proof; the resources applying it (S2-T08…S2-T11) are audited again where exposed. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-11a | B | Ready: S2-T06 (first affected) | No availability values guessed |
| OQ-56 | B | Before the first affected issue establishes versioning behaviour: Ready: S2-T06 | Interim stale rule never relaxed; no extra version field |
| OQ-55a | B | Before any affected table-owning issue becomes Ready | No ULID storage choice here |
| OQ-17 (related; not a blocker of this issue) | B | Ready: S3-T07 (first affected) | Availability's effect on eligibility not decided here |
| OQ-10 (related; not a blocker of this issue) | B | Ready: S3-T13 | No redirect mechanism introduced |
| RISK-10 | — | — | OQ-56 tracked to this issue's Ready; Stage 3 consumes the answer |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | No production migration of its own; consuming tables migrate after `businesses` and their category tables |
| Additive changes | Conventions only |
| Backfills | Not applicable — no data |
| Data integrity | Constraints are applied when each consuming table is created |
| Environment and configuration | Not applicable |
| Cache and configuration refresh | Not applicable |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Reverting the convention before any consuming table exists has no data effect; afterwards changes go through the consuming issues |
| Manual operational verification | Not applicable |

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
| AC-14 | Method stated in AC-14 | Not run | — | — | Not yet implemented | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [data-model.md](../../architecture/data-model.md#shared-catalog-content-columns); [catalog-and-taxonomy.md §4.2](../../architecture/catalog-and-taxonomy.md#42-shared-content-fields-and-states); [moderation-and-publication.md §4.3](../../architecture/moderation-and-publication.md#43-moderation-concurrency-and-instant-edits) |
| Stage plan | [stage-2-catalog.md](../../plans/stage-2-catalog.md) |
| Related issues | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T16](../stage-1/S1-T16-domain-value-types-and-model-conventions.md), [S1-T17](../stage-1/S1-T17-business-and-category-foundation.md), [S2-T01](S2-T01-money-schedules-and-geospatial-queries.md), [S2-T02](S2-T02-translatable-markdown-and-map-fields.md) (prerequisites); [S2-T08](S2-T08-places.md), [S2-T09](S2-T09-experiences.md), [S2-T10](S2-T10-events-and-occurrences.md), [S2-T11](S2-T11-offers.md), [S3-T02](../stage-3/S3-T02-field-auditing-and-log-surfaces.md), [S3-T03](../stage-3/S3-T03-approval-request-lifecycle.md) (dependents); [S3-T05](../stage-3/S3-T05-content-submission-and-first-publication.md), [S3-T06](../stage-3/S3-T06-published-content-updates-and-instant-edits.md), [S3-T13](../stage-3/S3-T13-unpublish-archive-restore-and-slug-redirects.md) (consume the OQ-56 answer) |
| Related specifications | [S1-T16](../stage-1/S1-T16-domain-value-types-and-model-conventions.md); [`docs/issues/stage-3/S3-T03-approval-request-lifecycle.md`](../stage-3/S3-T03-approval-request-lifecycle.md); [`docs/issues/stage-3/S3-T06-published-content-updates-and-instant-edits.md`](../stage-3/S3-T06-published-content-updates-and-instant-edits.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | Category-column naming rule and decision references, as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
