# S4-T08 — Anonymous need statistics

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S4-T08 |
| Title | Anonymous need statistics |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-4/S4-T08-anonymous-need-statistics.md` |
| Stage or milestone | Stage 4 — [Travel and privacy](../../plans/stage-4-travel-and-privacy.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (AI & Embeds / Need analytics: aggregate view) |
| Affected application areas and layers | `traveler_need_stats` table and model; the anonymous increment service; the aggregate report with suppression of buckets under 10 |

## Objective and context

- **Desired outcome:** when a consenting traveler plans, anonymous daily counts of accessibility features, sensitive diets and destinations are incremented without any link to a person; administrators see only aggregate buckets, and any bucket under 10 is hidden. Bucket composition and increment or rollup semantics follow the OQ-23 decision.
- **Relevant existing architecture:** [privacy-and-security.md §4.4](../../architecture/privacy-and-security.md#44-anonymous-aggregates); [data-model.md — traveler_need_stats](../../architecture/data-model.md#traveler_need_stats).
- **Source authority:** [SPEC][spec] L216 (need stats, NULLS NOT DISTINCT bucket, buckets under 10 hidden), L251, L401.
- **Behaviour that must be preserved:** no person reference; the threshold of 10 is source-defined for need statistics and is distinct from the unresolved OQ-60 question-analytics threshold.
- **Applicable approved decisions:** AD29, AD50, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S2-T05](../stage-2/S2-T05-accessibility-feature-catalog.md), [S4-T06](S4-T06-consent-ledger.md), [S4-T07](S4-T07-traveler-profiles-and-sensitive-preferences.md) |
| Own stage entry | STAGE-4-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S6-T04](../stage-6/S6-T04-scheduler-and-outbox-operations.md) |
| Direct Class B decisions | OQ-23, OQ-55h |
| Resolution points | OQ-23: "Ready: S4-T08 (first affected)". OQ-55h: "Before the first affected schema-owning issue becomes Ready" (consumed here from the earlier Stage 1 decision) |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-13 (`NULLS NOT DISTINCT` behaviour on real buckets — manual (PostgreSQL)) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S2-T05](../stage-2/S2-T05-accessibility-feature-catalog.md), [S4-T06](S4-T06-consent-ledger.md), [S4-T07](S4-T07-traveler-profiles-and-sensitive-preferences.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-23 | Anonymous; buckets under 10 hidden; UNIQUE bucket NULLS NOT DISTINCT; exact composition unresolved | Bucket column composition, the increment trigger and any rollup | Decision; unique-bucket and increment tests | No bucket index or increment trigger defined |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - `traveler_need_stats` migration and model per the dictionary with the decided bucket uniqueness (`NULLS NOT DISTINCT` on PostgreSQL).
  - Anonymous increment service invoked only for travelers with active `sensitive_preferences` consent, by the decided trigger.
  - Aggregate Admin report hiding buckets under 10.
- **Explicitly excluded:**
  - Scheduled rollups (S6-T04 schedules them if OQ-23 requires any).
  - Question analytics (S5-T07) and the OQ-60 threshold.
- **Preserved behaviour:** S4-T06 consent and S4-T07 sensitive arrays.
- **Expected deliverables:** migration, model, service, report, tests, manual check list.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Rows contain only day, optional accessibility feature, optional diet code, optional destination and a count; no user, visitor, trip or session reference | [SPEC][spec] L216 |
| FR-02 | Bucket uniqueness follows the OQ-23 composition and treats nulls as equal (`NULLS NOT DISTINCT`) in PostgreSQL | [SPEC][spec] L216; OQ-23; VER-13 |
| FR-03 | Counts increment only for travelers with active `sensitive_preferences` consent, by the decided trigger, and concurrent increments to one bucket lose no count | [SPEC][spec] L216; OQ-23 |
| FR-04 | Reports show only aggregates and hide every bucket whose count is under 10 | [SPEC][spec] L216, L401 |
| FR-05 | Only admins with the analytics permission see the report; businesses and travelers have no access | [SPEC][spec] L216 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- Migration per the dictionary; `id` per OQ-55h; the unique bucket index with `NULLS NOT DISTINCT` is PostgreSQL-only and driver-guarded; on SQLite the service enforces bucket identity and the index is absent.

### Models and casts

- `TravelerNeedStat`; no relation to users or visitors.

### Relationships

Not applicable.

### Constraints and indexes

- Decided unique bucket; FK to `accessibility_features`; `count` bigint.

### Services and actions

- `IncrementNeedStats`: upsert per decided bucket inside one statement or transaction.

### Authorization and ownership

- Admin permission for the report.

### Filament resources and UI behaviour

- Admin aggregate report with suppression applied in the query.

### Events and jobs

Not applicable.

### External integrations

Not applicable.

### Cache and consistency

- Aggregates only.

### Privacy and security

- No person reference; suppression before rendering and export.

### Accessibility

- Report table accessible; VER-11.

### Localization and formatting

- Feature and diet labels translated.

## Ordered implementation tasks

1. Confirm prerequisites and OQ-23 decided.
2. Add migration with the driver-guarded bucket index (FR-01, FR-02).
3. Implement the consent-gated increment (FR-03).
4. Implement the suppressed report (FR-04, FR-05).
5. Add tests and the manual PostgreSQL check list.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The table has no person, trip or session column, and the increment input carries none | Automated (PHP 8.3, SQLite in-memory): migration review and service test | Schema listing; test output | FR-01 |
| AC-02 | Two increments for the same bucket with null destination produce one row with count 2 | Automated (PHP 8.3, SQLite in-memory): service test on SQLite (service-level bucket identity). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, insert two rows for the same bucket whose optional columns are null (VER-13); expected: the second fails with a unique violation from the `NULLS NOT DISTINCT` index; evidence: redacted psql transcript | Test output; operator-recorded violation | FR-02 |
| AC-03 | A traveler without consent increments nothing; with consent, the decided trigger increments the decided buckets; two concurrent increments yield count 2 | Automated (PHP 8.3, SQLite in-memory): feature tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run two increments for one bucket from two database sessions, interleaved; expected: the final count is the sum of both increments; evidence: interleaving transcript and final count | Row state; operator-recorded count | FR-03 |
| AC-04 | Buckets with counts 9 and 10 render as hidden and visible respectively | Automated (PHP 8.3, SQLite in-memory): feature test | Rendered output | FR-04 |
| AC-05 | An admin without the permission, a business user and a traveler are denied the report | Automated (PHP 8.3, SQLite in-memory): Filament tests | Test output | FR-05 |
| AC-06 | Each application-owned identity column this issue creates (`traveler_need_stats.id`) uses exactly the identity generation recorded in the approved OQ-55h decision record; package-owned tables are not inspected or changed; the same inspection shows every index and unique constraint the [dictionary](../../architecture/data-model.md#5-application-owned-tables) lists for these tables | Migration review: each listed migration declares the identity method the OQ-55h decision record names (SQLite in-memory runs cannot establish PostgreSQL identity behaviour). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and query `information_schema.columns` (`is_identity`, `identity_generation`) and `pg_attribute.attidentity` for the `id` column of `traveler_need_stats`; expected: every listed column is an identity column with the generation the OQ-55h decision record names, and none is a plain sequence default; evidence: redacted query output citing the decision record | Review record; operator-recorded identity query output with the OQ-55h decision reference | FR-01; OQ-55h |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Suppression rule |
| Architecture tests | no | No new layer rule |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-05 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | `NULLS NOT DISTINCT` bucket test (AC-02) |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Bucket uniqueness and concurrent increments (AC-02, AC-03; VER-13); identity generation of `traveler_need_stats.id` against the OQ-55h decision record (AC-06) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour |
| Filament / Livewire | yes | Admin report |
| Concurrency | yes | Concurrent increments (AC-03). Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | no | None |
| Authorized sandbox | no | Not applicable |
| Other manual verification | no | No other manual checks |
| Accessibility | yes | Report (VER-11) |
| Dependency acceptance | no | No new package |
| Filament Blueprint | no | Not large UI work |
| Security audit | no | Not an authorization, panel or tenancy change; privacy behaviour is covered by AC-01 and AC-04 |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-23 | B | Ready: S4-T08 (first affected) | No bucket composition or trigger invented |
| [OQ-55h](../../decisions/open-questions-and-risks.md#38-physical-database-representations) | B | Before the first affected schema-owning issue becomes Ready — in practice one of the Stage 1 schema owners (S1-T01, S1-T17, S1-T18, S1-T19); this issue is a direct owner in the register and consumes that earlier answer | This issue owns application bigint identity columns (`traveler_need_stats.id`); it applies the approved identity-generation answer and does not choose `GENERATED ALWAYS` or `GENERATED BY DEFAULT` itself; package-owned tables are not affected. Production identity behaviour is verified manually on PostgreSQL by the identity AC |
| OQ-60 (S5-T07; distinct) | B | Ready: S5-T07 | The source threshold of 10 here is not reused as the question-analytics threshold |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | After S2-T05 and S4-T07 |
| Additive changes | New table |
| Backfills | Not applicable — counts start at deployment |
| Data integrity | Bucket uniqueness on PostgreSQL |
| Environment and configuration | None |
| Cache and configuration refresh | None |
| Workers and scheduler | Rollups, if any, scheduled by S6-T04 |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Disabling increments is safe; aggregates are anonymous |
| Manual operational verification | Operator runs the VER-13 check on PostgreSQL |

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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [privacy-and-security.md §4.4](../../architecture/privacy-and-security.md#44-anonymous-aggregates) |
| Stage plan | [stage-4-travel-and-privacy.md](../../plans/stage-4-travel-and-privacy.md) |
| Related issues | [S4-T06](S4-T06-consent-ledger.md), [S4-T07](S4-T07-traveler-profiles-and-sensitive-preferences.md), [S6-T04](../stage-6/S6-T04-scheduler-and-outbox-operations.md), [S5-T07](../stage-5/S5-T07-question-analytics.md) (distinct threshold) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
