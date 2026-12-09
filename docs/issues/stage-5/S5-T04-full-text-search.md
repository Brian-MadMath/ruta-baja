# S5-T04 — Full text search

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S5-T04 |
| Title | Full text search |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-5/S5-T04-full-text-search.md` |
| Stage or milestone | Stage 5 — [AI readiness](../../plans/stage-5-ai-readiness.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None (database and search service) |
| Affected application areas and layers | Trigger-maintained `search_es`, `search_en`, `search_fr` tsvector columns with matching dictionaries and unaccent normalization; GIN indexes; parameterized full-text query service with indexed filters; eligibility applied at query time through `PublishedCatalog` |

## Objective and context

- **Desired outcome:** published catalog records are searchable by keyword in Spanish, English and French with accent-insensitive matching. Each row's `search_*` columns are maintained synchronously by PostgreSQL triggers from the row's own committed text, indexed with GIN, and queried with parameterized SQL that applies `PublishedCatalog` eligibility at query time. Which tables carry the columns and the exact configurations follow OQ-16.
- **Relevant existing architecture:** [ai-search-and-mcp.md §6](../../architecture/ai-search-and-mcp.md#6-full-text-search); [infrastructure-and-integrations.md §4](../../architecture/infrastructure-and-integrations.md#4-postgresql).
- **Source authority:** [SPEC][spec] L271 (tsvector columns, unaccent, triggers, GIN), L391, L398.
- **Behaviour that must be preserved:** triggers decide no eligibility; eligibility changes take effect without reindexing; unaccent is not immutable, so no generated column; PostgreSQL search semantics are never claimed from SQLite.
- **Applicable approved decisions:** P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S5-T03](S5-T03-published-catalog-ai-projection.md) |
| Own stage entry | STAGE-5-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S5-T06](S5-T06-hybrid-retrieval-and-provider-switching.md) |
| Direct Class B decisions | OQ-16 |
| Resolution points | OQ-16: "Ready: S5-T04" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-03 (unaccent availability, consumed) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S5-T03](S5-T03-published-catalog-ai-projection.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-16 | Trigger-maintained tsvector columns for es/en/fr; GIN | The tables that carry `search_*` columns and the exact text-search configurations | Decision; trigger and query tests on PostgreSQL | No column or configuration added |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Driver-guarded migrations adding `search_es`, `search_en`, `search_fr`, triggers and GIN indexes on the OQ-16 tables; the PostgreSQL branch is complete.
  - `KeywordSearch` service: parameterized queries, eligibility through `PublishedCatalog`, indexed filters for destination, state, ownership, dates, price, accessibility and location.
  - A SQLite-compatible test double for the query service interface so callers can be tested; it is not evidence of PostgreSQL behaviour.
- **Explicitly excluded:**
  - Embeddings and hybrid ranking (S5-T05, S5-T06).
  - Dependent refresh of text from other rows beyond what OQ-16 assigns to triggers (S5-T03 mapping).
- **Preserved behaviour:** S3-T07 eligibility.
- **Expected deliverables:** migrations, triggers, query service, test double, tests, manual PostgreSQL check list.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | The OQ-16 tables carry `search_es`, `search_en` and `search_fr` tsvector columns with matching dictionaries and unaccent normalization | [SPEC][spec] L271; OQ-16 |
| FR-02 | The columns are maintained by triggers on insert and update of the row's text, synchronously and without outbox events; no generated column is used | [SPEC][spec] L271 |
| FR-03 | Each `search_*` column has a GIN index | [SPEC][spec] L271 |
| FR-04 | Queries are parameterized; user input never reaches SQL text | [SPEC][spec] L260, L271 |
| FR-05 | Results include only records eligible through `PublishedCatalog` at query time, so suspension or unpublication removes results without reindexing | [SPEC][spec] L391; [AI §6](../../architecture/ai-search-and-mcp.md#6-full-text-search) |
| FR-06 | Indexed filters for destination, state, ownership, dates, price, accessibility and location are available | [SPEC][spec] L271 |
| FR-07 | Migrations are driver-guarded: on SQLite the full-text DDL is skipped and the PostgreSQL branch remains complete | P-D49 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- PostgreSQL-only DDL (`tsvector`, triggers, GIN, unaccent configurations) inside driver guards.

### Models and casts

Not applicable.

### Relationships

Not applicable.

### Constraints and indexes

Not applicable.

### Services and actions

- `KeywordSearch` with a PostgreSQL implementation and a test double.

### Authorization and ownership

Not applicable.

### Filament resources and UI behaviour

Not applicable.

### Events and jobs

Not applicable.

### External integrations

Not applicable.

### Cache and consistency

Not applicable.

### Privacy and security

- Only published catalog text is indexed.

### Accessibility

No UI.

### Localization and formatting

- Spanish, English and French configurations per OQ-16.

## Ordered implementation tasks

1. Confirm prerequisites and OQ-16 decided.
2. Add driver-guarded columns, triggers and indexes (FR-01…FR-03, FR-07).
3. Implement the query service with eligibility and filters (FR-04…FR-06).
4. Add automated tests, pgsql-only tests and the manual check list.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | On PostgreSQL, the decided tables have the three columns with the decided configurations and unaccent | pgsql-only migration test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inspect the decided tables (`\d+`) and their text-search configurations; expected: each has `search_es`, `search_en` and `search_fr` with the decided configurations and unaccent; evidence: redacted schema listing | Operator-recorded definitions | FR-01 |
| AC-02 | Updating a record's Spanish text updates `search_es` in the same transaction; no outbox row is written by the trigger | pgsql-only test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: update a row's Spanish text and read `search_es` in the same transaction; then check `outbox_events`; expected: the column reflects the new text and the trigger wrote no outbox row; evidence: before/after query output | Operator-recorded before/after | FR-02 |
| AC-03 | Each column has a GIN index used by a representative query plan | Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run `EXPLAIN` on a representative full-text query per language; expected: each plan uses the GIN index; evidence: redacted plans | Operator-recorded plan | FR-03 |
| AC-04 | A query containing quotes and SQL fragments is treated as text and returns safely | Automated (PHP 8.3, SQLite in-memory): unit test of query construction against the test double; pgsql-only test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run a query containing quotes and SQL fragments through the search service; expected: it returns safely, treating the input as text, and the SQL log shows bound parameters; evidence: results and SQL log | Test output; operator-recorded result | FR-04 |
| AC-05 | `café` matches `cafe`; a suspended business's records disappear from results immediately without reindexing | pgsql-only tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: query `cafe` against a record containing `café`; then suspend its business and repeat; expected: the first query matches; the second returns none of the business's records with no reindex; evidence: query results before and after | Operator-recorded results | FR-05 |
| AC-06 | Each filter narrows results correctly | Automated (PHP 8.3, SQLite in-memory): filter-composition tests on the test double; pgsql-only tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run each filter on seeded data; expected: each filter narrows results to the matching records only; evidence: query results | Test output; operator-recorded results | FR-06 |
| AC-07 | Migrations run on SQLite in-memory without the full-text DDL and on PostgreSQL with it | Automated (PHP 8.3, SQLite in-memory): migration run. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the full migration set on an empty verification database; expected: the full-text DDL is created and the migration completes; evidence: migration output | Test output; operator-recorded output | FR-07 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Query construction and filter composition |
| Architecture tests | yes | Search reads eligibility through `PublishedCatalog` |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Migration run and service interface tests (AC-04, AC-06, AC-07) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | Trigger, unaccent, GIN and eligibility tests that skip on SQLite (AC-01, AC-02, AC-04…AC-06) |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | All full-text semantics: AC-01…AC-07; SQLite never establishes PostgreSQL search behaviour |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour |
| Filament / Livewire | no | No UI |
| Concurrency | no | Triggers run in the writing transaction |
| External integration fakes | yes | Test double for callers only |
| Authorized sandbox | no | Not applicable |
| Other manual verification | no | No other manual checks |
| Accessibility | no | No UI |
| Dependency acceptance | no | No new package |
| Filament Blueprint | no | No UI |
| Security audit | yes | High-risk exposure: parameterization and eligibility at query time; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-16 | B | Ready: S5-T04 | No column or configuration invented |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | After catalog tables and S0-T03 extensions; trigger creation then a one-time column population |
| Additive changes | Columns, triggers, indexes |
| Backfills | Populate `search_*` for existing rows once after trigger creation (batched) |
| Data integrity | Triggers keep columns consistent |
| Environment and configuration | unaccent available (VER-03) |
| Cache and configuration refresh | None |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Dropping triggers and columns is safe; eligibility is unaffected |
| Manual operational verification | Operator runs AC-01…AC-07 manual checks on PostgreSQL |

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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [ai-search-and-mcp.md §6](../../architecture/ai-search-and-mcp.md#6-full-text-search) |
| Stage plan | [stage-5-ai-readiness.md](../../plans/stage-5-ai-readiness.md) |
| Related issues | [S0-T03](../stage-0/S0-T03-postgresql-baseline-and-extensions.md), [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S5-T03](S5-T03-published-catalog-ai-projection.md), [S5-T06](S5-T06-hybrid-retrieval-and-provider-switching.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
