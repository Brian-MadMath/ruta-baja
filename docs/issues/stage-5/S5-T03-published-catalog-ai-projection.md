# S5-T03 — Published catalog AI projection

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S5-T03 |
| Title | Published catalog AI projection |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-5/S5-T03-published-catalog-ai-projection.md` |
| Stage or milestone | Stage 5 — [AI readiness](../../plans/stage-5-ai-readiness.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None (domain service) |
| Affected application areas and layers | Deterministic published-catalog projection built through `PublishedCatalog`: approved text, taxonomy, accessibility, approved media AI descriptions and second-admin-approved internal notes; multilingual chunks with source hashes, provenance, locale and `content_version`; dependent-refresh signals |

## Objective and context

- **Desired outcome:** a deterministic projection produces, for each eligible published Business, Place, Experience, Offer and Event and each published locale, ordered chunks with source hashes, locale and `content_version`, containing approved text, taxonomy names, accessibility features, approved media descriptions and only second-admin-approved, sanitized internal notes. It never contains traveler data, drafts, pending edits, private or unapproved notes. Changes that affect a projection map onto source events or approved refresh signals as OQ-43 decides.
- **Relevant existing architecture:** [ai-search-and-mcp.md §5](../../architecture/ai-search-and-mcp.md#5-published-catalog-projection), [§7.2](../../architecture/ai-search-and-mcp.md#72-eligibility-events-and-index-lifecycle); [moderation-and-publication.md §4.5](../../architecture/moderation-and-publication.md#45-internal-notes-and-ai-approved-notes).
- **Source authority:** [SPEC][spec] L270 (projection), L264 (never private or unapproved notes), L204 (second-admin review), L391, L398.
- **Behaviour that must be preserved:** `PublishedCatalog` is the only eligibility path; a changed note leaves the projection until re-approved; only the five source event names.
- **Applicable approved decisions:** A-07, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S2-T03](../stage-2/S2-T03-category-taxonomies.md), [S2-T04](../stage-2/S2-T04-tag-dictionary.md), [S2-T05](../stage-2/S2-T05-accessibility-feature-catalog.md), [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S3-T12](../stage-3/S3-T12-internal-admin-notes.md) |
| Own stage entry | STAGE-5-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S5-T04](S5-T04-full-text-search.md), [S5-T05](S5-T05-dual-provider-embeddings.md) |
| Direct Class B decisions | OQ-43 |
| Resolution points | OQ-43: "Lifecycle: Ready: S1-T19. Each mapping: Ready of its producer or consumer" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S2-T03](../stage-2/S2-T03-category-taxonomies.md), [S2-T04](../stage-2/S2-T04-tag-dictionary.md), [S2-T05](../stage-2/S2-T05-accessibility-feature-catalog.md), [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S3-T12](../stage-3/S3-T12-internal-admin-notes.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-43 | Only the five source event names; events never silently discarded; at-least-once processing, never exactly-once external delivery | Mapping of profile, taxonomy, accessibility and AI-approved-note changes onto source events or approved refresh signals for this consumer, and handling of events committed before the consumer existed | Decision; consumer tests | No event name invented; only the source events are consumed |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - `BuildCatalogProjection(record, locale)` returning ordered chunks with `source_hash`, locale, `content_version` and provenance of the text.
  - Inclusion rules: approved published text fields, taxonomy names, accessibility features, approved media `ai_description`, AI-approved note content as approved.
  - Exclusion rules: traveler data, guest data, sensitive needs, drafts, pending edits, private and unapproved notes.
  - Dependent-refresh detection for the OQ-43-decided changes.
- **Explicitly excluded:**
  - Full-text columns (S5-T04); embeddings (S5-T05); retrieval (S5-T06).
- **Preserved behaviour:** S3-T07 eligibility; S3-T12 note approval; S3-T06 update semantics.
- **Expected deliverables:** projection service, refresh mapping, tests.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Only records eligible through `PublishedCatalog` are projected, for each published locale | [SPEC][spec] L270 |
| FR-02 | Identical input produces identical chunks and source hashes (deterministic ordering and chunking) | [SPEC][spec] L270 |
| FR-03 | Chunks contain approved published text, taxonomy names, accessibility features and approved media AI descriptions | [SPEC][spec] L270 |
| FR-04 | An internal note is included only with second-admin approval and only in its approved content; a note changed after approval is excluded until re-approved | [SPEC][spec] L204, L264; [AI §5](../../architecture/ai-search-and-mcp.md#5-published-catalog-projection) |
| FR-05 | Traveler data, guest data, sensitive needs, drafts, pending edits, private notes and unapproved notes never appear | [SPEC][spec] L264, L391, L398 |
| FR-06 | Each chunk carries locale, `content_version` and a source hash; chunk identity is (embeddable, locale, chunk_index) | [SPEC][spec] L270 |
| FR-07 | Projection-affecting changes produce refresh work only through source events or the OQ-43-decided signals; events committed before the consumer existed are not silently discarded | OQ-43 |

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

- `BuildCatalogProjection`; `ProjectionInvalidationMap` per OQ-43.

### Authorization and ownership

Not applicable.

### Filament resources and UI behaviour

Not applicable.

### Events and jobs

- Consumes `content.published`, `content.updated`, `content.unpublished`, `business.approved`, `business.suspended` and decided signals; produces no new event name.

### External integrations

Not applicable.

### Cache and consistency

Not applicable.

### Privacy and security

- Projection never reads traveler tables.

### Accessibility

No UI.

### Localization and formatting

- One projection per published content locale (es, en, fr as published).

## Ordered implementation tasks

1. Confirm prerequisites and OQ-43 mappings decided.
2. Implement eligibility-bound selection (FR-01).
3. Implement deterministic chunking with source hashes (FR-02, FR-06).
4. Implement inclusion and exclusion rules including notes (FR-03…FR-05).
5. Implement the refresh mapping (FR-07).
6. Add tests.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | An unpublished, pending or suspended-owner record produces no projection; a published record produces one per published locale | Automated (PHP 8.3, SQLite in-memory): feature tests with eligibility fixtures | Test output | FR-01 |
| AC-02 | Two builds of the same record produce byte-identical chunks and hashes; a text change changes only affected hashes | Automated (PHP 8.3, SQLite in-memory): unit tests | Test output | FR-02, FR-06 |
| AC-03 | Chunks include seeded approved text, taxonomy names, accessibility features and an approved media description | Automated (PHP 8.3, SQLite in-memory): feature test | Chunk assertions | FR-03 |
| AC-04 | An approved note appears; after an edit it disappears until a second admin approves the new content; an unapproved note never appears | Automated (PHP 8.3, SQLite in-memory): feature test using S3-T12 actions | Chunk assertions | FR-04 |
| AC-05 | Seeded sentinel values in trips, conversations, profiles, drafts, pending update payloads and private notes are absent from every chunk | Automated (PHP 8.3, SQLite in-memory): feature test | Search assertions | FR-05 |
| AC-06 | Each source event and each decided signal produces refresh work; an event committed before the consumer was registered is processed under the OQ-43 lifecycle | Automated (PHP 8.3, SQLite in-memory): feature tests with the outbox from S1-T19 | Test output | FR-07 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Chunking and hashing |
| Architecture tests | yes | Projection reads catalog data only through `PublishedCatalog` |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-06 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | No PostgreSQL-only behaviour |
| Manual PostgreSQL verification (operator, after cherry-pick) | no | No PostgreSQL-specific behaviour in this issue |
| Manual Redis verification (operator, after cherry-pick) | no | Refresh work is dispatched by consumers in S5-T05 |
| Filament / Livewire | no | No UI |
| Concurrency | no | Deterministic read-only service |
| External integration fakes | no | None |
| Authorized sandbox | no | Not applicable |
| Other manual verification | no | No other manual checks |
| Accessibility | no | No UI |
| Dependency acceptance | no | No new package |
| Filament Blueprint | no | No UI |
| Security audit | yes | High-risk data-exposure boundary into AI processing; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-43 | B | Lifecycle: Ready: S1-T19. Each mapping: Ready of its producer or consumer | No event name invented; only source events consumed |
| OQ-17 (refined by P-D43; related, not a direct blocker) | B | As registered | Related records that become ineligible never contribute data; parent behaviour stays with OQ-17 |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | None |
| Additive changes | Service only |
| Backfills | Initial backfill is S5-T05 |
| Data integrity | Not applicable |
| Environment and configuration | None |
| Cache and configuration refresh | None |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Safe; nothing persisted |
| Manual operational verification | None beyond S5-T05 |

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
| Architecture references | [ai-search-and-mcp.md §5](../../architecture/ai-search-and-mcp.md#5-published-catalog-projection) |
| Stage plan | [stage-5-ai-readiness.md](../../plans/stage-5-ai-readiness.md) |
| Related issues | [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S3-T12](../stage-3/S3-T12-internal-admin-notes.md), [S5-T04](S5-T04-full-text-search.md), [S5-T05](S5-T05-dual-provider-embeddings.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
