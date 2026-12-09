# S5-T06 — Hybrid retrieval and provider switching

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S5-T06 |
| Title | Hybrid retrieval and provider switching |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-5/S5-T06-hybrid-retrieval-and-provider-switching.md` |
| Stage or milestone | Stage 5 — [AI readiness](../../plans/stage-5-ai-readiness.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None (retrieval service) |
| Affected application areas and layers | Hybrid retrieval combining keyword (S5-T04) and vector (S5-T05) candidates; eligibility and version recheck on every retrieval; provider switching procedure; keyword fallback; readiness checks |

## Objective and context

- **Desired outcome:** a retrieval service embeds the query with the live provider's profile, combines vector candidates with keyword results, rechecks eligibility and version on every call and returns only eligible content. Missing or stale vectors, an unready index or a provider outage fall back to keyword search, never to another vector space. Switching providers is a configuration change followed by readiness verification. Ranking parameters are not chosen by this specification.
- **Relevant existing architecture:** [ai-search-and-mcp.md §8](../../architecture/ai-search-and-mcp.md#8-retrieval-and-provider-switching); [§12](../../architecture/ai-search-and-mcp.md#12-failure-and-concurrency).
- **Source authority:** [SPEC][spec] L272–275 (retrieval, switching, fallback), L391 (no private or pending retrieval), L402 (dual-provider fallback tests).
- **Behaviour that must be preserved:** vectors from different profiles never compared; eligibility recheck on every online retrieval; no invented ranking weights; no booking or payment tools; "no results" is valid.
- **Applicable approved decisions:** P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S5-T04](S5-T04-full-text-search.md), [S5-T05](S5-T05-dual-provider-embeddings.md) |
| Own stage entry | STAGE-5-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | None |
| Direct Class B decisions | None |
| Resolution points | Not applicable |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S5-T04](S5-T04-full-text-search.md), [S5-T05](S5-T05-dual-provider-embeddings.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - `HybridRetrieval` service: query embedding with the live profile, HNSW candidates, keyword candidates, fusion with parameters recorded at scope freeze (not chosen here), eligibility and version recheck.
  - Keyword fallback when the live provider's index is missing or not ready, or the provider fails.
  - Provider-switch procedure: configuration change, configuration cache refresh, worker restart, readiness check, degrade to keyword otherwise.
- **Explicitly excluded:**
  - Phase 2 chat, planner and tools.
  - Response caching (S6-T02, OQ-25b).
- **Preserved behaviour:** S5-T04 and S5-T05 contracts; S3-T07 eligibility.
- **Expected deliverables:** service, switch procedure documentation, tests, manual check list.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | The query is embedded with the same provider, model and profile version as the index searched | [SPEC][spec] L272 |
| FR-02 | Vector candidates come only from the live provider's profile; vectors of other providers, models or dimensions are never compared | [SPEC][spec] L272–273 |
| FR-03 | Keyword and vector candidates are combined with fusion parameters recorded at scope freeze; no parameter is invented here | [SPEC][spec] L272 |
| FR-04 | Every retrieval rechecks eligibility and `content_version` before returning; suspended, unpublished, draft and pending content never appears | [SPEC][spec] L272, L391 |
| FR-05 | Missing or stale vectors, an unready index or a provider failure degrade to keyword search, reported as degraded | [SPEC][spec] L274; L402 |
| FR-06 | Switching `AI_PROVIDER` is followed by configuration refresh, worker restart and a readiness check; if the other index is not ready, retrieval degrades to keyword | [SPEC][spec] L274 |
| FR-07 | No traveler context is sent to providers; results name only retrieved eligible content | [SPEC][spec] L273, L275 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

Not applicable.

### Models and casts

Not applicable.

### Relationships

Not applicable.

### Constraints and indexes

Not applicable.

### Services and actions

- `HybridRetrieval`; `ProviderReadiness` (from S5-T05).

### Authorization and ownership

Not applicable.

### Filament resources and UI behaviour

Not applicable.

### Events and jobs

Not applicable.

### External integrations

- Query embedding through S5-T02 interfaces.

### Cache and consistency

- No result caching here.

### Privacy and security

- Queries are not logged in raw form (question analytics are S5-T07).

### Accessibility

No UI.

### Localization and formatting

- Locale-aware keyword search per S5-T04.

## Ordered implementation tasks

1. Confirm prerequisites; record fusion parameters at scope freeze.
2. Implement profile-matched query embedding and candidate retrieval (FR-01, FR-02).
3. Implement fusion and recheck (FR-03, FR-04).
4. Implement fallback and readiness (FR-05).
5. Document and test the switch procedure (FR-06).
6. Add tests and the manual check list.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | With the live provider set to Gemini, the query is embedded with the Gemini profile used by the searched index | Automated (PHP 8.3, SQLite in-memory): unit test with provider fakes | Test output | FR-01 |
| AC-02 | Seeded OpenAI vectors are never returned when Gemini is live | Automated (PHP 8.3, SQLite in-memory): feature test with a test double for the vector store. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: with vectors for both providers stored and Gemini live, run a retrieval; expected: no result derives from OpenAI-profile vectors; the SQL log shows only the live profile's index; evidence: results and SQL log | Test output; operator-recorded results | FR-02 |
| AC-03 | Fusion uses exactly the recorded parameters | Automated (PHP 8.3, SQLite in-memory): unit test | Test output | FR-03 |
| AC-04 | A record suspended after indexing never appears, even while its embeddings still exist | Automated (PHP 8.3, SQLite in-memory): feature test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: suspend a business whose records still have embeddings and run a retrieval; expected: none of its records is returned; evidence: results and SQL log | Test output; operator-recorded result | FR-04 |
| AC-05 | With the live index empty or the provider fake failing, results come from keyword search and are flagged degraded | Automated (PHP 8.3, SQLite in-memory): fallback-selection tests with an index-readiness fake, a failing provider fake and the keyword-search test double: the keyword path is chosen, the result is flagged degraded, and no other profile is queried. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: on a verification database with keyword columns populated and no vectors for the live profile (vectors for the other provider present), run the query; repeat with the provider fake set to fail; expected: results come from tsvector keyword search, are flagged degraded, and contain no result derived from the other provider's vectors; evidence: query results, the retrieval log and the SQL statements issued | Test output; operator-recorded results and SQL log | FR-05 |
| AC-06 | After switching providers with the other index not ready, retrieval degrades to keyword; once ready, vector retrieval resumes | Automated (PHP 8.3, SQLite in-memory): switch-orchestration tests with fakes: configuration change, readiness check, degrade, resume. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: with only the first profile indexed, set `AI_PROVIDER` to the other provider, refresh the configuration cache and run queries; then backfill the other profile and query again; expected: keyword-degraded results and a not-ready report first, then vector results drawn only from the new profile's rows; evidence: readiness output, query results and SQL log. Manual (Redis), operator, isolated verification environment after cherry-pick: restart the Redis-backed workers after the switch and dispatch a test embedding job; expected: the job runs with the new provider configuration and no worker uses the old one; evidence: worker logs with configuration timestamps | Test output; operator-recorded readiness output, results, SQL log and worker logs | FR-06 |
| AC-07 | Provider fakes receive only the query text and no traveler context; each returned item maps to a retrieved eligible record | Automated (PHP 8.3, SQLite in-memory): feature test inspecting fake inputs | Test output | FR-07 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Fusion and fallback decisions |
| Architecture tests | yes | Retrieval uses S5-T04 and S5-T05 services only |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-07 with fakes and test doubles |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | Real vector and full-text retrieval tests (AC-02, AC-04) |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Hybrid retrieval on real pgvector and tsvector (AC-02, AC-04); SQLite never establishes search semantics |
| Manual Redis verification (operator, after cherry-pick) | yes | Worker restart and configuration refresh during a switch (AC-06) |
| Filament / Livewire | no | No UI |
| Concurrency | no | Read-only service |
| External integration fakes | yes | Provider fakes |
| Authorized sandbox | no | No real provider calls |
| Other manual verification | yes | Provider switch procedure (AC-06) |
| Accessibility | no | No UI |
| Dependency acceptance | no | No new package |
| Filament Blueprint | no | No UI |
| Security audit | yes | High-risk exposure: eligibility recheck and provider isolation; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-25b (related; owned by S6-T02) | B | As registered | No retrieval cache is added; S6-T02 must preserve the recheck |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | None |
| Additive changes | Service |
| Backfills | Not applicable |
| Data integrity | Not applicable |
| Environment and configuration | `AI_PROVIDER` per environment |
| Cache and configuration refresh | Configuration cache refreshed on switch |
| Workers and scheduler | Restart workers on switch |
| External side-effect recovery | Provider failure degrades to keyword |
| Safe rollback boundary | Keyword-only mode is always available |
| Manual operational verification | Operator performs the switch procedure and real-index checks |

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
| Architecture references | [ai-search-and-mcp.md §8](../../architecture/ai-search-and-mcp.md#8-retrieval-and-provider-switching) |
| Stage plan | [stage-5-ai-readiness.md](../../plans/stage-5-ai-readiness.md) |
| Related issues | [S5-T02](S5-T02-ai-provider-configuration.md), [S5-T04](S5-T04-full-text-search.md), [S5-T05](S5-T05-dual-provider-embeddings.md), [S6-T02](../stage-6/S6-T02-caching-and-invalidation.md), [S7-T02](../stage-7/S7-T02-privacy-and-data-exposure-verification.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
