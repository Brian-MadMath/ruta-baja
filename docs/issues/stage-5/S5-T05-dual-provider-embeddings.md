# S5-T05 — Dual provider embeddings

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S5-T05 |
| Title | Dual provider embeddings |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-5/S5-T05-dual-provider-embeddings.md` |
| Stage or milestone | Stage 5 — [AI readiness](../../plans/stage-5-ai-readiness.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (AI & Embeds / Embedding status: status, coverage, failed or stale, reindex and repair actions) |
| Affected application areas and layers | `embeddings` table and model with pgvector; dual-provider generation on queue `ai`; profile and version isolation (OQ-15); outbox consumers for the source events; initial backfill of existing eligible content; reindex, repair and provider-readiness reporting; Admin embedding-status resource |

## Objective and context

- **Desired outcome:** for every eligible published record, locale and chunk, embeddings are generated asynchronously with both providers, stored with provider, model, dimensions, profile version, source hash and content version, and indexed per fixed-dimension profile. Already-existing eligible content is indexed by an initial backfill; events keep the index fresh; repair detects missing, stale and orphaned vectors; stale jobs never overwrite newer vectors. Real external processing runs only after the OQ-33 review and explicit authorization.
- **Relevant existing architecture:** [ai-search-and-mcp.md §7](../../architecture/ai-search-and-mcp.md#7-embeddings), [§7.1](../../architecture/ai-search-and-mcp.md#71-initial-indexing-amendment), [§7.2](../../architecture/ai-search-and-mcp.md#72-eligibility-events-and-index-lifecycle); [data-model.md — embeddings](../../architecture/data-model.md#embeddings).
- **Source authority:** [SPEC][spec] L264 (embeddings), L272–273 (dual providers, never mixed), L293 (embedding repair), L297, L333 (admin status), L402; A-07 (initial indexing).
- **Behaviour that must be preserved:** no traveler data in embeddings; vectors from different models, versions or dimensions are never compared; only the five source events; no model, dimension or profile invented; at-least-once, idempotent processing.
- **Applicable approved decisions:** A-07, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S0-T03](../stage-0/S0-T03-postgresql-baseline-and-extensions.md), [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S5-T02](S5-T02-ai-provider-configuration.md), [S5-T03](S5-T03-published-catalog-ai-projection.md), [S3-T05](../stage-3/S3-T05-content-submission-and-first-publication.md), [S3-T06](../stage-3/S3-T06-published-content-updates-and-instant-edits.md), [S3-T13](../stage-3/S3-T13-unpublish-archive-restore-and-slug-redirects.md) |
| Own stage entry | STAGE-5-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S5-T06](S5-T06-hybrid-retrieval-and-provider-switching.md), [S6-T04](../stage-6/S6-T04-scheduler-and-outbox-operations.md), [S7-T02](../stage-7/S7-T02-privacy-and-data-exposure-verification.md) |
| Direct Class B decisions | OQ-54, OQ-43, OQ-15, OQ-33, OQ-57, OQ-55c, OQ-55h |
| Resolution points | OQ-54: "Ready: S4-T02 (first affected schema owner)"; OQ-43: "Lifecycle: Ready: S1-T19. Each mapping: Ready of its producer or consumer"; OQ-15: "Ready: S5-T05"; OQ-33: "Recorded by S5-T02; required before any authorized real external processing by S5-T05"; OQ-57: "Ready: S4-T05 (first affected). Release verification (S7-T02, S7-T04) consumes the approved decision; it does not reopen it"; OQ-55c: "Ready: each field's table owner". OQ-55h: "Before the first affected schema-owning issue becomes Ready" (consumed here from the earlier Stage 1 decision) |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-07; VER-03 (pgvector, consumed) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S0-T03](../stage-0/S0-T03-postgresql-baseline-and-extensions.md), [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S5-T02](S5-T02-ai-provider-configuration.md), [S5-T03](S5-T03-published-catalog-ai-projection.md), [S3-T05](../stage-3/S3-T05-content-submission-and-first-publication.md), [S3-T06](../stage-3/S3-T06-published-content-updates-and-instant-edits.md), [S3-T13](../stage-3/S3-T13-unpublish-archive-restore-and-slug-redirects.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-15 | Vectors from different profiles never compared; config verified before index creation | Embedding models, dimensions, profile version scheme and vector storage strategy | Decision; migration and index tests on PostgreSQL | No model, dimension or index created |
| OQ-33 | Mandatory before authorized real catalog embedding processing; a Phase 1 requirement; mocks do not establish acceptance; no real provider calls in PRE-003 | Recorded provider review before any authorized real processing | S5-T02 record and operator authorization | Fakes only; backfill runs only against fakes |
| OQ-43 | Only the five source event names; events never silently discarded; at-least-once processing, never exactly-once external delivery | Consumer registration, late-consumer handling and mappings for this consumer | Decision; consumer tests | Only source events consumed |
| OQ-57 | Source-required provenance fields kept; provider/model selection environment-only; secrets never exposed; no visibility or redaction policy preselected | Display and filtering of provider and model in the Admin status resource | Decision; Filament tests | Status shown without provider/model filters |
| OQ-54 | Content languages es/en/fr; embeddings per published content locale; no single storage domain preselected | `embeddings.locale` representation | Decision; validation test | No locale domain chosen |
| OQ-55c | Source-defined `bigint` counters and fixed types not reopened | `chunk_index` and `dimensions` width | Decision; migration | No width chosen |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - `embeddings` migration and model per the dictionary; pgvector and HNSW DDL driver-guarded.
  - Generation jobs on queue `ai` for both providers per locale and chunk from the S5-T03 projection; `content_version` and `source_hash` checks before write.
  - Outbox consumers for the five source events and decided signals.
  - Initial backfill walking `PublishedCatalog`, including businesses.
  - Reindex, repair (missing, stale, orphaned), discard of unpublished and stale embeddings, provider-readiness reporting.
  - Admin embedding-status resource with reindex and repair actions.
- **Explicitly excluded:**
  - Retrieval and switching (S5-T06).
  - Scheduling of repair (S6-T04).
  - Any traveler or conversation embedding.
- **Preserved behaviour:** S5-T02 provider configuration; S5-T03 projection; S1-T19 outbox.
- **Expected deliverables:** migration, model, jobs, consumers, backfill, repair, Admin resource, tests, manual check list.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Embeddings are unique per (type, id, locale, chunk_index, provider, model, profile_version) and store dimensions, source hash, content version and `indexed_at` | [SPEC][spec] L264 |
| FR-02 | Embeddable types are only published Business, Place, Experience, Offer and Event; no traveler data is ever embedded | [SPEC][spec] L264 |
| FR-03 | Each eligible record, locale and chunk is embedded with both providers asynchronously on queue `ai` | [SPEC][spec] L272–273 |
| FR-04 | One HNSW cosine index exists per fixed-dimension profile; with variable storage, `vector_dims(embedding) = dimensions` is enforced and indexes are dimension-specific | [SPEC][spec] L264; OQ-15 |
| FR-05 | Jobs compare `content_version` and `source_hash` before writing; a stale job is a no-op and cannot overwrite a newer vector | [SPEC][spec] L273; [AI §12](../../architecture/ai-search-and-mcp.md#12-failure-and-concurrency) |
| FR-06 | Unpublished, suspended and stale embeddings are discarded through the source events | [SPEC][spec] L273; [AI §7.2](../../architecture/ai-search-and-mcp.md#72-eligibility-events-and-index-lifecycle) |
| FR-07 | An initial backfill indexes all already-eligible content, including businesses, without relying only on later events | A-07; [AI §7.1](../../architecture/ai-search-and-mcp.md#71-initial-indexing-amendment) |
| FR-08 | Repair detects and fixes missing, stale and orphaned vectors; provider readiness is reported per provider and profile | [SPEC][spec] L293 |
| FR-09 | Consumers handle events at least once and idempotently; events committed before the consumer existed are not silently discarded | OQ-43 |
| FR-10 | Real external processing runs only after the OQ-33 review is recorded and the operator authorizes it; otherwise jobs use fakes or refuse | OQ-33; A-07 |
| FR-11 | The Admin status resource shows status, coverage and failed or stale counts and offers reindex and repair to permitted admins; vector values are never exposed; provider/model display follows OQ-57 | [SPEC][spec] L333; OQ-57 |
| FR-12 | `locale` follows OQ-54; widths follow OQ-55c | OQ-54, OQ-55c |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- Migration per the dictionary; `id` per OQ-55h; `vector` column, CHECK and HNSW indexes PostgreSQL-only and driver-guarded.

### Models and casts

- `Embedding`; vector attribute hidden.

### Relationships

Not applicable.

### Constraints and indexes

Not applicable.

### Services and actions

- `GenerateEmbeddings` job; `EmbeddingConsumer`; `BackfillEmbeddings`; `RepairEmbeddings`; `ProviderReadiness`; all persistence through an embedding repository interface, whose test double supports portable orchestration tests only.

### Authorization and ownership

- Admin permissions for status, reindex and repair.

### Filament resources and UI behaviour

- Admin AI & Embeds / Embedding status.

### Events and jobs

- Consumes the five source events and decided signals; jobs on `ai`.

### External integrations

- Embedding provider calls through S5-T02 interfaces only.

### Cache and consistency

Not applicable.

### Privacy and security

- Only projection text is sent; no traveler context.

### Accessibility

- Admin resource; VER-11.

### Localization and formatting

- Per published content locale.

## Ordered implementation tasks

1. Confirm prerequisites and the six direct decisions; confirm OQ-33 status.
2. Add the driver-guarded migration and model (FR-01, FR-02, FR-04, FR-12).
3. Implement generation jobs with version checks (FR-03, FR-05).
4. Implement consumers and discard (FR-06, FR-09).
5. Implement backfill, repair and readiness (FR-07, FR-08).
6. Add the kill-switch integration (FR-10).
7. Build the Admin resource (FR-11).
8. Add tests and the manual check list; run the security audit last.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Rows store every required field; the write path upserts on the identity tuple so a repeated write for the same tuple never creates a second row; on PostgreSQL a direct duplicate insert fails | Automated (PHP 8.3, SQLite in-memory): model validation tests and write-path tests against the embedding repository test double (portable identity handling only; no vector semantics). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations, inspect `\d+ embeddings` (vector column, unique index on the identity tuple, CHECKs) and, inside a rolled-back transaction, insert a duplicate identity tuple; expected: the definition matches data-model.md and the duplicate fails with a unique violation (SQLSTATE 23505) | Test output; operator-recorded schema listing and psql transcript | FR-01 |
| AC-02 | Requests to embed a trip, conversation or draft are refused | Automated (PHP 8.3, SQLite in-memory): feature tests | Test output | FR-02 |
| AC-03 | Publishing a record dispatches jobs for each locale and chunk for both providers | Automated (PHP 8.3, SQLite in-memory): feature test with the `sync` queue and provider fakes. Manual (Redis), operator, isolated verification environment after cherry-pick: publish a record and process the dispatched jobs with a supervised `ai` worker using the provider fakes bound in the verification build; expected: one job per locale, chunk and provider runs on `ai` and completes; evidence: worker log and queue listing | Test output; operator-recorded worker log | FR-03 |
| AC-04 | On PostgreSQL, each profile has its HNSW index and a vector of the wrong dimension is rejected | pgsql-only tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inspect the HNSW indexes per profile and, inside a rolled-back transaction, insert a vector of the wrong dimension; expected: one index exists per profile and the wrong-dimension insert fails; evidence: redacted index listing and redacted psql transcript | Operator-recorded definitions and violation | FR-04 |
| AC-05 | A job carrying an older `content_version` after a newer one has been written leaves the newer vector unchanged | Automated (PHP 8.3, SQLite in-memory): version-comparison unit tests and job tests with ordered provider fakes against the embedding repository test double (the stale write is never attempted). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: with the provider fakes bound in the verification build (real providers only after the OQ-33 review and operator authorization), process the newer job and then the older job for one record through the `ai` worker; expected: the stored row keeps the newer `content_version`, `source_hash` and vector (compared by checksum), and the older job ends as a no-op; evidence: query output before and after, worker log | Test output; operator-recorded query output and worker log | FR-05 |
| AC-06 | `content.unpublished` and `business.suspended` remove the affected embeddings | Automated (PHP 8.3, SQLite in-memory): consumer tests asserting the removal requests sent to the embedding repository test double. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: with persisted vectors for a record and a business, deliver each event and run the consumer through the worker; expected: no `embeddings` row remains for the unpublished record or for the suspended business and its content, and other rows are untouched; evidence: row counts before and after | Test output; operator-recorded row counts | FR-06 |
| AC-07 | With eligible records existing before installation, the backfill indexes all of them, businesses included | Automated (PHP 8.3, SQLite in-memory): orchestration test: the backfill enumerates every eligible record through `PublishedCatalog` (businesses included) and dispatches one job per record, locale, chunk and provider (queue fake). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: seed eligible and ineligible records on the verification database before installing the consumer, run the backfill with the provider fakes bound in the verification build (real providers only after the OQ-33 review and operator authorization) and a supervised `ai` worker; expected: the coverage query shows exactly one row per eligible (record, locale, chunk, provider, model, profile_version) and none for ineligible records; evidence: coverage query output, worker log | Test output; operator-recorded coverage query and worker log | FR-07 |
| AC-08 | Repair recreates a deleted vector, replaces a stale one and removes an orphan; readiness reports per provider | Automated (PHP 8.3, SQLite in-memory): detection tests against the embedding repository test double (missing, stale and orphaned cases) and readiness-report tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: on persisted vectors, delete one row, change one row's `source_hash` to a stale value and insert an orphan row for a deleted record, then run repair through the worker; expected: the deleted row is recreated, the stale row replaced, the orphan removed, and readiness reports each provider and profile correctly; evidence: before/after queries and the readiness output | Test output; operator-recorded queries and readiness output | FR-08 |
| AC-09 | Delivering the same event twice yields one set of vectors; an event committed before consumer registration is processed per the OQ-43 lifecycle | Automated (PHP 8.3, SQLite in-memory): consumer idempotency tests against the embedding repository test double and late-consumer tests with the S1-T19 outbox. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: deliver the same event twice and run two `ai` workers concurrently on one record; expected: one row per identity tuple, no lost or duplicated row, any unique conflict absorbed by the upsert or retried without a failed job; evidence: row counts per identity tuple, worker logs. Manual (Redis), operator, isolated verification environment after cherry-pick: confirm both deliveries were consumed from the real queue; expected: no job remains and none is recorded as failed; evidence: queue and failed-job listings | Test output; operator-recorded row counts, worker logs and queue listings | FR-09 |
| AC-10 | With the kill switch off, jobs make no real call and report not authorized | Automated (PHP 8.3, SQLite in-memory): feature test | Test output | FR-10 |
| AC-11 | A permitted admin sees status counts and can trigger reindex and repair; vector values are never rendered; a non-permitted admin and a business user are denied | Automated (PHP 8.3, SQLite in-memory): Filament tests | Test output | FR-11 |
| AC-12 | Locale and width validations follow the decisions | Automated (PHP 8.3, SQLite in-memory): validation tests | Test output | FR-12 |
| AC-13 | Each application-owned identity column this issue creates (`embeddings.id`) uses exactly the identity generation recorded in the approved OQ-55h decision record; package-owned tables are not inspected or changed; the same inspection shows every index and unique constraint the [dictionary](../../architecture/data-model.md#5-application-owned-tables) lists for these tables | Migration review: each listed migration declares the identity method the OQ-55h decision record names (SQLite in-memory runs cannot establish PostgreSQL identity behaviour). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and query `information_schema.columns` (`is_identity`, `identity_generation`) and `pg_attribute.attidentity` for the `id` column of `embeddings`; expected: every listed column is an identity column with the generation the OQ-55h decision record names, and none is a plain sequence default; evidence: redacted query output citing the decision record | Review record; operator-recorded identity query output with the OQ-55h decision reference | FR-01; OQ-55h |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Version comparison and repair detection |
| Architecture tests | yes | Embedding providers reached only through S5-T02 interfaces |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-03, AC-05…AC-12 with provider fakes and an embedding repository test double for portable orchestration; the SQLite migration path skips the vector DDL and never establishes vector storage behaviour |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | pgvector, CHECK and HNSW tests (AC-04) |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Vector storage, uniqueness, dimension enforcement and indexes (AC-01, AC-04); version-aware writes (AC-05); removal (AC-06); backfill (AC-07); repair (AC-08); concurrent idempotent processing (AC-09). No alternative vector store or emulated vector semantics is used; identity generation of `embeddings.id` against the OQ-55h decision record (AC-13) |
| Manual Redis verification (operator, after cherry-pick) | yes | Real `ai` queue processing and retries (AC-03) |
| Filament / Livewire | yes | Admin status resource |
| Concurrency | yes | Out-of-order jobs (AC-05). Automated: ordered fakes on SQLite; Manual (PostgreSQL): the operator runs concurrent jobs for one record |
| External integration fakes | yes | Provider fakes throughout; fakes never establish provider acceptance |
| Authorized sandbox | no | No real provider processing without the OQ-33 review and operator authorization |
| Other manual verification | no | No other manual checks |
| Accessibility | yes | VER-11 |
| Dependency acceptance | no | pgvector is S0-T03; the SDK is S5-T02 |
| Filament Blueprint | no | Not large UI work |
| Security audit | yes | High-risk data-exposure boundary to external providers; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-54 | B | Ready: S4-T02 (first affected schema owner) | No locale domain |
| OQ-43 | B | Lifecycle: Ready: S1-T19. Each mapping: Ready of its producer or consumer | Only source events |
| OQ-15 | B | Ready: S5-T05 | No model, dimension or index invented |
| OQ-33 | B | Recorded by S5-T02; required before any authorized real external processing by S5-T05 | Fakes only until authorized |
| OQ-57 | B | Ready: S4-T05 (first affected). Release verification (S7-T02, S7-T04) consumes the approved decision; it does not reopen it | No provider/model display |
| OQ-55c | B | Ready: each field's table owner | No width chosen |
| [OQ-55h](../../decisions/open-questions-and-risks.md#38-physical-database-representations) | B | Before the first affected schema-owning issue becomes Ready — in practice one of the Stage 1 schema owners (S1-T01, S1-T17, S1-T18, S1-T19); this issue is a direct owner in the register and consumes that earlier answer | This issue owns application bigint identity columns (`embeddings.id`); it applies the approved identity-generation answer and does not choose `GENERATED ALWAYS` or `GENERATED BY DEFAULT` itself; package-owned tables are not affected. Production identity behaviour is verified manually on PostgreSQL by the identity AC |
| OQ-25b (S6-T02; related) | B | As registered | Retrieval caching is not added here |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | After S5-T03 and S0-T03; indexes created after model configuration is verified |
| Additive changes | New table and jobs |
| Backfills | Initial backfill after authorization; batched; resumable |
| Data integrity | Version checks prevent stale overwrite |
| Environment and configuration | Model names and dimensions per OQ-15 in the environment |
| Cache and configuration refresh | Configuration cache refreshed |
| Workers and scheduler | `ai` workers required; repair scheduled by S6-T04 |
| External side-effect recovery | Provider failures retried with backoff; keyword fallback in S5-T06 |
| Safe rollback boundary | Disabling generation leaves keyword search working |
| Manual operational verification | Operator runs PostgreSQL vector checks and real-queue processing |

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
| Architecture references | [ai-search-and-mcp.md §7](../../architecture/ai-search-and-mcp.md#7-embeddings) |
| Stage plan | [stage-5-ai-readiness.md](../../plans/stage-5-ai-readiness.md) |
| Related issues | [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S3-T05](../stage-3/S3-T05-content-submission-and-first-publication.md), [S3-T06](../stage-3/S3-T06-published-content-updates-and-instant-edits.md), [S3-T13](../stage-3/S3-T13-unpublish-archive-restore-and-slug-redirects.md), [S5-T02](S5-T02-ai-provider-configuration.md), [S5-T03](S5-T03-published-catalog-ai-projection.md), [S5-T06](S5-T06-hybrid-retrieval-and-provider-switching.md), [S6-T04](../stage-6/S6-T04-scheduler-and-outbox-operations.md), [S7-T02](../stage-7/S7-T02-privacy-and-data-exposure-verification.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
