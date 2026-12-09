# S5-T07 — Question analytics

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S5-T07 |
| Title | Question analytics |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-5/S5-T07-question-analytics.md` |
| Stage or milestone | Stage 5 — [AI readiness](../../plans/stage-5-ai-readiness.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (AI & Embeds / Question analytics: aggregate view) |
| Affected application areas and layers | `question_logs` table created with its nullable `widget_id` FK in the initial schema; transient topic classification; aggregate increment service; suppressed aggregate report |

## Objective and context

- **Desired outcome:** questions are classified transiently into a `topic_code`, the free text is discarded, and aggregate daily counts per bucket are incremented without any person reference, sensitive tag or precise location. `question_logs` is created here with nullable `widget_id` and its FK to `widgets`, applying the OQ-49 behaviour decided at S5-T01. Bucket composition and the low-count suppression threshold follow OQ-60, which sets neither; the need-statistics threshold of 10 is not reused.
- **Relevant existing architecture:** [ai-search-and-mcp.md §9](../../architecture/ai-search-and-mcp.md#9-question-analytics); [data-model.md — question_logs](../../architecture/data-model.md#question_logs); [privacy-and-security.md §4.4](../../architecture/privacy-and-security.md#44-anonymous-aggregates).
- **Source authority:** [SPEC][spec] L255, L266 (question logs, no raw text, low counts suppressed), L236 (`widget_id`); P-D16.
- **Behaviour that must be preserved:** no raw question text, person ID, sensitive tag or precise location; OQ-49 consumed, not reopened; no numeric threshold invented.
- **Applicable approved decisions:** P-D16, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S5-T01](S5-T01-widgets-and-widget-associations.md), [S5-T02](S5-T02-ai-provider-configuration.md) |
| Own stage entry | STAGE-5-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | None |
| Direct Class B decisions | OQ-54, OQ-11g, OQ-60, OQ-55h |
| Resolution points | OQ-54: "Ready: S4-T02 (first affected schema owner)"; OQ-11g: "Ready: S5-T07"; OQ-60: "Ready: S5-T07 (with OQ-11g, OQ-54)". OQ-55h: "Before the first affected schema-owning issue becomes Ready" (consumed here from the earlier Stage 1 decision) |
| Pending operator decisions (not numbered questions) | [P-D53](../../decisions/decision-traceability.md#73-pending-operator-decisions) — ownership of the Widgets aggregate-usage relation. Blocks readiness of the affected relation (FR-08) only; the table, classification, bucket and reporting behaviour are unaffected |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-13 (`NULLS NOT DISTINCT` on real buckets — manual (PostgreSQL)) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S5-T01](S5-T01-widgets-and-widget-associations.md), [S5-T02](S5-T02-ai-provider-configuration.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-60 | Aggregate only; UNIQUE bucket NULLS NOT DISTINCT; low counts suppressed (L255) — SPEC sets **no** numeric threshold, and the need-statistics threshold of 10 (L216, L251) is not transferred | Bucket column composition and the low-count suppression threshold | Decision; bucket and suppression tests | No bucket index and no report until decided; no threshold chosen |
| OQ-11g | Questions classified transiently; free text discarded | The `topic_code` taxonomy | Decision; classification tests | No topic codes invented |
| OQ-54 | Content languages es/en/fr; embeddings per published content locale; no single storage domain preselected | `question_logs.locale` representation | Decision; validation test | No locale domain chosen |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - `question_logs` migration per the dictionary with nullable `widget_id` FK to `widgets` (OQ-49 behaviour from S5-T01) in its initial schema; the decided unique bucket with `NULLS NOT DISTINCT` driver-guarded.
  - Transient classification into decided topic codes; the question text is never persisted or logged.
  - Aggregate increment per decided bucket including `had_results`.
  - Admin aggregate report applying the decided suppression threshold.
- **Explicitly excluded:**
  - The public chatbot and question capture UI (Phase 2).
  - Setting `widget_id` from Phase 1 traffic.
  - Reuse of the need-statistics threshold.
- **Preserved behaviour:** S5-T01 widget FK behaviour; S5-T02 provider interfaces if classification uses them.
- **Expected deliverables:** migration, model, classifier interface, increment service, report, tests, manual check list.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | `question_logs` is created with nullable `widget_id` and its FK to `widgets` applying the OQ-49 behaviour decided at S5-T01 | [SPEC][spec] L236, L266; P-D16; OQ-49 (consumed) |
| FR-02 | Rows hold only day, optional widget, topic code, optional destination, locale, `had_results` and count; no question text, person ID, sensitive tag or precise location | [SPEC][spec] L255, L266 |
| FR-03 | Questions are classified transiently into OQ-11g topic codes and the free text is discarded without persistence or logging | [SPEC][spec] L255; OQ-11g |
| FR-04 | Bucket uniqueness follows the OQ-60 composition with `NULLS NOT DISTINCT` on PostgreSQL; concurrent increments lose no count | [SPEC][spec] L266; OQ-60; VER-13 |
| FR-05 | Reports show aggregates only and suppress buckets below the OQ-60 threshold; the need-statistics threshold of 10 is not applied unless OQ-60 decides it | [SPEC][spec] L255; OQ-60 |
| FR-06 | Only admins with the analytics permission see the report; businesses and travelers have no access | [SPEC][spec] L266 |
| FR-07 | `locale` follows OQ-54 | OQ-54 |
| FR-08 | No aggregate-usage relation on the Admin Widgets resource is implemented until operator decision P-D53 assigns its owner. Whichever issue P-D53 designates implements it only once `question_logs` exists, shows only aggregates that pass the OQ-60 suppression, never shows question text, and applies the widget and analytics permissions | [SPEC][spec] L255, L333; [FIL §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel); OQ-60; P-D53 (pending) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- Migration per the dictionary; `id` per OQ-55h; `widget_id` FK in the initial schema; bucket index PostgreSQL-only and driver-guarded.

### Models and casts

Not applicable.

### Relationships

Not applicable.

### Constraints and indexes

Not applicable.

### Services and actions

- `ClassifyQuestion` (interface; transient); `RecordQuestionAggregate`.

### Authorization and ownership

Not applicable.

### Filament resources and UI behaviour

- Admin aggregate report.

### Events and jobs

Not applicable.

### External integrations

Not applicable.

### Cache and consistency

Not applicable.

### Privacy and security

- No raw text in logs, queues, exceptions or analytics.

### Accessibility

- Report; VER-11.

### Localization and formatting

- Locale per OQ-54.

## Ordered implementation tasks

1. Confirm prerequisites and OQ-60, OQ-11g, OQ-54 decided; confirm the OQ-49 decision from S5-T01.
2. Add the migration with the FK and driver-guarded bucket index (FR-01, FR-02, FR-04).
3. Implement transient classification (FR-03).
4. Implement increments (FR-04).
5. Implement the suppressed report and permissions (FR-05, FR-06).
6. Add tests and the manual check list.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The table exists with nullable `widget_id` and an FK whose action matches the S5-T01 decision | Automated (PHP 8.3, SQLite in-memory): migration test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inspect the `question_logs.widget_id` FK; expected: the FK exists with the OQ-49 action decided at S5-T01; evidence: redacted FK definition | Test output; operator-recorded FK | FR-01 |
| AC-02 | The schema has no text, person, sensitive or location column, and the increment input carries none | Automated (PHP 8.3, SQLite in-memory): migration review and service test | Schema listing; test output | FR-02 |
| AC-03 | After classifying a question containing a sentinel string, the sentinel appears in no table, log line, queue payload or exception | Automated (PHP 8.3, SQLite in-memory): feature test searching all captured outputs | Search assertions | FR-03 |
| AC-04 | Two increments of the same null-bearing bucket produce one row with count 2; concurrent increments lose nothing | Automated (PHP 8.3, SQLite in-memory): service test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, insert duplicate null-bearing buckets (VER-13); then run two increments for one bucket from two sessions, interleaved; expected: the duplicate fails with a unique violation from the `NULLS NOT DISTINCT` index; the final count is the sum; evidence: redacted psql transcript and interleaving transcript | Test output; operator-recorded results | FR-04 |
| AC-05 | A bucket below the decided threshold is hidden and one at the threshold is shown | Automated (PHP 8.3, SQLite in-memory): feature test against the OQ-60 decision | Rendered output | FR-05 |
| AC-06 | A non-permitted admin, a business user and a traveler are denied the report | Automated (PHP 8.3, SQLite in-memory): Filament tests | Test output | FR-06 |
| AC-07 | Locale validation follows OQ-54 | Automated (PHP 8.3, SQLite in-memory): validation test | Test output | FR-07 |
| AC-08 | Before P-D53 is decided, the Widgets resource exposes no `question_logs` data. If P-D53 assigns the relation to this issue: for a widget with aggregates above and below the OQ-60 threshold the relation shows only unsuppressed aggregates, never question text, and denies users without the analytics permission | Automated (PHP 8.3, SQLite in-memory): Filament test asserting no relation before the decision; once assigned here, a Filament test with seeded aggregates and two permission sets | Test output | FR-08 |
| AC-09 | Each application-owned identity column this issue creates (`question_logs.id`) uses exactly the identity generation recorded in the approved OQ-55h decision record; package-owned tables are not inspected or changed; the same inspection shows every index and unique constraint the [dictionary](../../architecture/data-model.md#5-application-owned-tables) lists for these tables | Migration review: each listed migration declares the identity method the OQ-55h decision record names (SQLite in-memory runs cannot establish PostgreSQL identity behaviour). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and query `information_schema.columns` (`is_identity`, `identity_generation`) and `pg_attribute.attidentity` for the `id` column of `question_logs`; expected: every listed column is an identity column with the generation the OQ-55h decision record names, and none is a plain sequence default; evidence: redacted query output citing the decision record | Review record; operator-recorded identity query output with the OQ-55h decision reference | FR-01; OQ-55h |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Suppression rule |
| Architecture tests | yes | No path persists question text |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-07 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | Bucket index test (AC-04) |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | FK action, bucket uniqueness and concurrent increments (AC-01, AC-04; VER-13); identity generation of `question_logs.id` against the OQ-55h decision record (AC-09) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour |
| Filament / Livewire | yes | Admin report |
| Concurrency | yes | Concurrent increments (AC-04). Automated: sequential tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | yes | Classifier fake |
| Authorized sandbox | no | Not applicable |
| Other manual verification | no | No other manual checks |
| Accessibility | yes | VER-11 |
| Dependency acceptance | no | No new package |
| Filament Blueprint | no | Not large UI work |
| Security audit | no | Not an authorization, panel or tenancy change; privacy behaviour is covered by AC-02 and AC-03 |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-54 | B | Ready: S4-T02 (first affected schema owner) | No locale domain |
| OQ-11g | B | Ready: S5-T07 | No topic codes invented |
| OQ-60 | B | Ready: S5-T07 (with OQ-11g, OQ-54) | No bucket, threshold or report until decided |
| [OQ-55h](../../decisions/open-questions-and-risks.md#38-physical-database-representations) | B | Before the first affected schema-owning issue becomes Ready — in practice one of the Stage 1 schema owners (S1-T01, S1-T17, S1-T18, S1-T19); this issue is a direct owner in the register and consumes that earlier answer | This issue owns application bigint identity columns (`question_logs.id`); it applies the approved identity-generation answer and does not choose `GENERATED ALWAYS` or `GENERATED BY DEFAULT` itself; package-owned tables are not affected. Production identity behaviour is verified manually on PostgreSQL by the identity AC |
| OQ-49 (consumed from S5-T01) | B | Ready: S5-T01 | Applied, not reopened |
| [P-D53](../../decisions/decision-traceability.md#73-pending-operator-decisions) (pending operator decision) | Pending | Before this issue becomes Ready for FR-08 | No relation implemented until decided; no fabricated usage |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | After `widgets` (S5-T01) |
| Additive changes | New table |
| Backfills | Not applicable |
| Data integrity | Bucket uniqueness on PostgreSQL |
| Environment and configuration | None |
| Cache and configuration refresh | None |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Disabling recording is safe; data is aggregate |
| Manual operational verification | Operator runs AC-01 and AC-04 checks on PostgreSQL |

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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [ai-search-and-mcp.md §9](../../architecture/ai-search-and-mcp.md#9-question-analytics) |
| Stage plan | [stage-5-ai-readiness.md](../../plans/stage-5-ai-readiness.md) |
| Related issues | [S5-T01](S5-T01-widgets-and-widget-associations.md), [S5-T02](S5-T02-ai-provider-configuration.md), [S4-T08](../stage-4/S4-T08-anonymous-need-statistics.md) (distinct threshold) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
