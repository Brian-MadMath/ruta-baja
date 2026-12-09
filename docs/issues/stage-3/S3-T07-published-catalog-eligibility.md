# S3-T07 — Published catalog eligibility

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S3-T07 |
| Title | Published catalog eligibility |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-3/S3-T07-published-catalog-eligibility.md` |
| Stage or milestone | Stage 3 — [Moderation and media](../../plans/stage-3-moderation-and-media.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None. `PublishedCatalog` is a domain read authority with no panel surface; internal panel queries deliberately stay separate from it |
| Affected application areas and layers | Domain read layer (`PublishedCatalog` query/projection over businesses, places, experiences, events and occurrences, offers); eligibility rule set; architecture tests that pin public readers to it; the eligibility side of the eligibility-safe caching contract (OQ-25b) |

## Objective and context

- **Desired outcome:** one canonical, tested public-read eligibility authority, `PublishedCatalog`, exists. It returns a catalog record only when the record is in live published state, its owner business is approved and not suspended (or it is a public Place), it is not soft-deleted, and its dates and availability are valid under the OQ-17 rules; business-profile eligibility additionally follows the OQ-08 coordination. Every later public reader (pages, AI projection and retrieval, the deferred sitemap, trip share pages, public-scope MCP reads, the future API) is required to read through it, and internal administrative queries stay separate. Implementing these rules does **not** activate public eligibility for any real record: that happens only through the publication actions of S3-T04 and S3-T05, once their safeguards exist.
- **Relevant existing architecture:** [moderation-and-publication.md — PublishedCatalog eligibility](../../architecture/moderation-and-publication.md#publishedcatalog-eligibility), [§6 ownership and action sequencing](../../architecture/moderation-and-publication.md#6-ownership-and-action-sequencing), [§7 failure and concurrency](../../architecture/moderation-and-publication.md#7-failure-and-concurrency-boundaries); [catalog-and-taxonomy.md §4.3](../../architecture/catalog-and-taxonomy.md#43-ownership-and-reference-rules); [infrastructure-and-integrations.md §8](../../architecture/infrastructure-and-integrations.md#8-caching); [Stage 3 plan §6](../../plans/stage-3-moderation-and-media.md#6-responsibilities).
- **Source authority:** [SPEC][spec] L79 (`PublishedCatalog` as the one public query), L184 (only approved, business-owned or public records are eligible; suspension hides all content immediately), L272 (online retrieval rechecks eligibility and version), L295 (caching), L398 (drafts and pending edits never leak).
- **Behaviour that must be preserved:** drafts, pending edits, rejected, archived and soft-deleted records never reach a public reader; suspension takes effect at read time, never deferred to cache or index invalidation; admin-managed public Places are eligible without an owning business; the Stage 2 draft-only behaviour of S2-T06…S2-T11 is not altered.
- **Applicable approved decisions:** P-D22 / A-03 (interface vs action sequencing), P-D23 / A-04 (no public eligibility before media safety), B1-F08 (eligibility-safe caching recorded as OQ-25b); the Stage 3 plan rule that S3-T07 implements the rules without an S3-T09 prerequisite.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T17](../stage-1/S1-T17-business-and-category-foundation.md), [S2-T07](../stage-2/S2-T07-business-profiles.md), [S2-T08](../stage-2/S2-T08-places.md), [S2-T09](../stage-2/S2-T09-experiences.md), [S2-T10](../stage-2/S2-T10-events-and-occurrences.md), [S2-T11](../stage-2/S2-T11-offers.md) |
| Own stage entry | STAGE-3-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S3-T04](S3-T04-business-signup-approval-and-suspension.md), [S3-T05](S3-T05-content-submission-and-first-publication.md), [S4-T02](../stage-4/S4-T02-trips-days-and-items.md), [S4-T03](../stage-4/S4-T03-saved-items.md), [S4-T04](../stage-4/S4-T04-trip-sharing.md), [S5-T03](../stage-5/S5-T03-published-catalog-ai-projection.md), [S5-T04](../stage-5/S5-T04-full-text-search.md), [S5-T06](../stage-5/S5-T06-hybrid-retrieval-and-provider-switching.md), [S6-T02](../stage-6/S6-T02-caching-and-invalidation.md) |
| Direct Class B decisions | OQ-08, OQ-11a, OQ-17, OQ-25b |
| Resolution points | OQ-08: "Ready: S1-T17 (first affected)" — consumed here for profile eligibility. OQ-11a: "Ready: S2-T06 (first affected)" — consumed here for the availability component of eligibility. OQ-17: "Ready: S3-T07 (first affected)" — including the refined related-record component (refinement P-D43), resolved before S3-T07 becomes Ready for the affected eligibility behaviour. OQ-25b: "Before the affected eligibility or caching contract is implemented: Ready: S3-T07 (first affected); S7 issues verify" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None directly; VER-11 not applicable (no UI) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | The complete catalog and business schemas and their draft behaviour (S1-T17, S2-T07…S2-T11) accepted and integrated; to be confirmed at intake. S3-T09 is **not** a prerequisite |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-08 | Admission status and profile publication are separate and coordinated | The decided `publication_state` values and their coordination with admission, applied to business-profile eligibility | The recorded decision (made at S1-T17) and tests showing profile eligibility follows it | Profile eligibility is not implemented beyond "approved, not suspended, not deleted" until the decision exists; no profile state is invented |
| OQ-11a | Availability is on the instant-edit allowlist | The decided `availability_status` values (made at S2-T06), as an input to the availability part of eligibility | Decision reference; tests covering each decided value | No availability value is invented; the availability rule is not implemented before the decision |
| OQ-17 | One eligibility projection for every public reader; no unauthorized related data is ever exposed; no temporary ownership or eligibility bypass | The exact date and availability eligibility rules for each content type (for example offer validity windows, event occurrence dates); and, under the refined scope approved by the gate (P-D43), the behaviour when a related catalog record that was valid when linked later becomes ineligible, keeping four cases distinct: an invalid cross-owner reference at creation or update; a valid reference that later loses eligibility; the eligibility of the parent record; and exposure of the now-ineligible related record | The recorded decision, per-type eligibility tests and related-record tests | The issue cannot become Ready for the affected behaviour; no date or availability rule and no parent-record outcome is chosen here |
| OQ-25b | Stale cached results never bypass suspension, unpublication or access restrictions | The eligibility side of the decided mechanism: what the eligibility contract exposes so that caches and indexes honour loss of eligibility immediately | The recorded decision and tests showing a cached eligible result is not served after suspension or unpublication | No caching mechanism, invalidation algorithm or cache package configuration is chosen; S6-T02 owns the caching implementation |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - The single `PublishedCatalog` eligibility authority for businesses (profiles), places, experiences, events with their occurrences, and offers.
  - Rules: live published state; owner business approved and not suspended, or admin-managed public Place; not soft-deleted; valid dates and availability per OQ-17 and OQ-11a; profile eligibility per OQ-08.
  - Cross-record rules required for public reads: a related record shown with an eligible record (for example an experience's Place, an offer's target, an event's venue) is itself filtered through `PublishedCatalog`.
  - Architecture tests pinning public read paths to `PublishedCatalog` and keeping internal admin queries separate.
  - The eligibility-side contract of OQ-25b.
- **Explicitly excluded:**
  - Any publication action or state transition (S3-T04, S3-T05, S3-T06, S3-T13); activating eligibility for real records.
  - Media safety, staging and promotion (S3-T08, S3-T09).
  - Response and model caching implementation and invalidation (S6-T02); AI projection, full-text and vector retrieval (S5-T03…S5-T06); share pages (S4-T04); sitemap (deferred).
  - Public routes or a public API.
- **Preserved behaviour:** Stage 2 content remains draft/internal; panel resources keep their own scoped queries.
- **Expected deliverables:** the eligibility authority and rule set, tests, architecture tests, the OQ-25b eligibility contract documented for S6-T02.
- **Authorized documentation changes:** to be fixed by the scope freeze; expected: the OQ-17 and OQ-25b decision references recorded in the affected architecture documents if the gate authorizes it.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | `PublishedCatalog` is the only component that decides public eligibility for businesses, places, experiences, events, occurrences and offers | [SPEC][spec] L79; [MOD — eligibility](../../architecture/moderation-and-publication.md#publishedcatalog-eligibility) |
| FR-02 | A record is eligible only in its live published state; draft, pending, rejected and archived records are excluded | [SPEC][spec] L79, L398 |
| FR-03 | A business-owned record is eligible only while its owner business is approved and not suspended; a suspended owner removes all its records from eligibility at read time | [SPEC][spec] L184 |
| FR-04 | An admin-managed public Place (null owner) is eligible on its own published state, without an owner condition | [SPEC][spec] L79, L184; [CAT §4.3](../../architecture/catalog-and-taxonomy.md#43-ownership-and-reference-rules) |
| FR-05 | Soft-deleted records are never eligible | [SPEC][spec] L79 |
| FR-06 | Date and availability eligibility follow the decided OQ-17 rules, using the OQ-11a availability values; no rule is applied before those decisions | OQ-17; OQ-11a |
| FR-07 | Business-profile eligibility follows the decided OQ-08 coordination of admission and publication state | OQ-08; [SPEC][spec] L109 |
| FR-08 | A related record returned with an eligible record is itself eligible: a related record that is not eligible through `PublishedCatalog` is never exposed. Four cases stay distinct: (a) an invalid cross-owner reference is refused at write time by the owning write path (S2-T09 refuses every non-null `place_id`; S3-T05 accepts only an eligible same-owner or public Place), and this issue supplies the eligibility check those paths call; (b) a reference valid when linked whose target later loses eligibility (for example an unpublished Place) is never exposed; (c) whether the parent stays eligible without the relation or itself becomes ineligible follows the OQ-17 decision and is not chosen here; (d) owner suspension is handled independently by FR-03 | [SPEC][spec] L144, L398 |
| FR-09 | Eligibility is decided from committed data at read time; it never depends on asynchronous index, cache or CDN state | [MOD — eligibility](../../architecture/moderation-and-publication.md#publishedcatalog-eligibility); A-04 invariant 6 |
| FR-10 | The eligibility contract exposes what OQ-25b decides caches and indexes must honour, so that loss of eligibility (suspension, unpublication) is never extended by a cached result | OQ-25b; [INF §8](../../architecture/infrastructure-and-integrations.md#8-caching) |
| FR-11 | Internal administrative and business-panel queries do not use `PublishedCatalog`, and `PublishedCatalog` does not read panel or session context | [SPEC][spec] L79; [repository-conventions.md §5](../../development/repository-conventions.md#5-models-policies-and-filament-resources) |
| FR-12 | Implementing the rules activates nothing: with no publication action available, no real record becomes eligible through this issue | Stage 3 plan §6; A-03 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Created here:** none expected. If the OQ-17 or OQ-25b decision needs a supporting index, it is proposed at the scope freeze as an additive migration; no table or column is invented.
- **Consumed:** `businesses` (admission status, `publication_state` per OQ-08, `deleted_at`) from S1-T17; `places`, `experiences`, `events`, `event_occurrences`, `offers` and their shared state, availability and soft-delete columns from S2-T06…S2-T11 ([data-model.md](../../architecture/data-model.md)).
- **Unresolved representations:** none owned here.

### Models and casts

Uses the existing models, state classes and availability enum. No new state or enum value.

### Relationships

Reads owner business, Place references (experiences, events as venue, offers as target) and occurrences to apply FR-03, FR-04 and FR-08.

### Constraints and indexes

No new constraint. Query performance indexes, if needed, are additive and proposed at the scope freeze.

### Services and actions

- `PublishedCatalog` (name from the source): read-only. Actor: any public reader component; no user authorization because it returns only eligible data. Input: content type and filters. Failure: an unknown type or invalid filter fails closed (no data).
- No write, transaction or external side effect.

### Authorization and ownership

Eligibility is not authorization: panel access keeps its own policies and scopes. `PublishedCatalog` must not use the panel's `PanelContext` or `BusinessContext`.

### Filament resources and UI behaviour

Not applicable — no Filament surface; panel lists stay on their own scoped queries (FR-11).

### Events and jobs

None produced. Later consumers (S5-T03, S5-T05, S6-T02) re-check eligibility through this authority before acting.

### External integrations

Not applicable — no external service.

### Cache and consistency

No cache is introduced here. The OQ-25b eligibility contract (FR-10) is the input S6-T02 must honour; until S6-T02 exists no public response is cached.

### Privacy and security

Prevents publication leakage across all public readers (L398); prevents cross-business exposure through related records (FR-08); suspension is immediate (L184).

### Accessibility

Not applicable — no user interface.

### Localization and formatting

Eligibility is language-independent; translation presence for publication (Spanish required) is a publication prerequisite owned by S3-T05, not an eligibility rule here.

## Ordered implementation tasks

1. Confirm at intake that prerequisites are integrated and that OQ-17 and OQ-25b are decided and OQ-08 and OQ-11a decisions are recorded.
2. Implement the base rules: published state, owner status or public Place, not deleted (FR-01…FR-05).
3. Implement date and availability rules per the decisions (FR-06) and profile eligibility (FR-07).
4. Apply eligibility to related records (FR-08) and keep it read-time over committed data (FR-09).
5. Expose the OQ-25b eligibility contract (FR-10).
6. Add architecture tests separating public and internal reads (FR-11) and confirm no activation path (FR-12).
7. Run the focused and required broader tests and record evidence.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Fixtures in draft, pending, rejected and archived states are absent from `PublishedCatalog` results; a published fixture of an approved business is present | Automated (PHP 8.3, SQLite in-memory): feature test (PostgreSQL-only parts skip on SQLite) with factory fixtures (test-only states). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: seed the listed fixtures on the verification database and run the read or approval the criterion describes; expected: results match the criterion under PostgreSQL query semantics (time zones, JSON, soft-delete scopes, version comparison); evidence: redacted query output | Test output listing included and excluded IDs; operator-recorded redacted query output | FR-01, FR-02 |
| AC-02 | Suspending the owner business removes all of its published fixtures from the next `PublishedCatalog` read, with no job or cache step in between | Automated (PHP 8.3, SQLite in-memory): feature test (PostgreSQL-only parts skip on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: seed the listed fixtures on the verification database and run the read or approval the criterion describes; expected: results match the criterion under PostgreSQL query semantics (time zones, JSON, soft-delete scopes, version comparison); evidence: redacted query output | Before/after result sets; operator-recorded redacted query output | FR-03, FR-09 |
| AC-03 | A published admin-managed public Place is eligible; a published business Place of a pending or rejected business is not | Automated (PHP 8.3, SQLite in-memory): feature test (PostgreSQL-only parts skip on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: seed the listed fixtures on the verification database and run the read or approval the criterion describes; expected: results match the criterion under PostgreSQL query semantics (time zones, JSON, soft-delete scopes, version comparison); evidence: redacted query output | Test output; operator-recorded redacted query output | FR-03, FR-04 |
| AC-04 | A soft-deleted published fixture is excluded | Automated (PHP 8.3, SQLite in-memory): feature test | Test output | FR-05 |
| AC-05 | For each decided OQ-17 rule and OQ-11a value, a fixture inside the valid window is eligible and one outside it is not | Automated (PHP 8.3, SQLite in-memory): feature test (PostgreSQL-only parts skip on SQLite) driven by the decided rules. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: seed the listed fixtures on the verification database and run the read or approval the criterion describes; expected: results match the criterion under PostgreSQL query semantics (time zones, JSON, soft-delete scopes, version comparison); evidence: redacted query output | Per-rule test output; operator-recorded redacted query output | FR-06 |
| AC-06 | Business-profile eligibility follows each decided OQ-08 state combination | Feature tests | Per-combination test output | FR-07 |
| AC-07 | Scenario B: an eligible experience whose same-owner (or public) Place was eligible when linked, after that Place is unpublished, is never returned together with that Place; the parent's own outcome (returned without the Place, or excluded) matches the OQ-17 decision | Automated (PHP 8.3, SQLite in-memory): feature test (PostgreSQL-only parts skip on SQLite) with an ownership-respecting fixture, asserted against the decided OQ-17 outcome. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: seed the listed fixtures on the verification database and run the read or approval the criterion describes; expected: results match the criterion under PostgreSQL query semantics (time zones, JSON, soft-delete scopes, version comparison); evidence: redacted query output | Result payload before and after unpublication; operator-recorded redacted query output | FR-08; OQ-17 |
| AC-08 | A test that simulates a cached eligible result shows that, after suspension or unpublication, the eligibility contract reports the record ineligible and the cached result is not served by a consumer honouring the contract | Feature test with a fake consumer honouring the OQ-25b contract | Test output | FR-10; OQ-25b |
| AC-09 | Architecture tests fail if a public read path bypasses `PublishedCatalog`, if panel resources use it, or if it reads panel or session context | Architecture tests | Test output | FR-11 |
| AC-10 | With the code of this issue integrated and no publication action available, no real record can become eligible: a search for code paths setting a live published state outside the owning action services finds none | Code review and architecture test | Review record; test output | FR-12; A-03 |
| AC-11 | An unknown content type or invalid filter returns no data rather than an unfiltered set | Feature test | Test output | FR-01 |
| AC-12 | Scenario A: the eligibility check used by the write paths reports another business's private Place as not linkable, so a cross-owner Place reference is refused (confirmed end-to-end by S3-T05 AC-11); a same-owner eligible Place and an eligible admin-managed public Place are reported linkable | Automated (PHP 8.3, SQLite in-memory): feature test (PostgreSQL-only parts skip on SQLite) of the check; cross-reference to S3-T05 AC-11. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: seed the listed fixtures on the verification database and run the read or approval the criterion describes; expected: results match the criterion under PostgreSQL query semantics (time zones, JSON, soft-delete scopes, version comparison); evidence: redacted query output | Test output; operator-recorded redacted query output | FR-08; L144 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Rule composition for date and availability decisions where expressible without a database (AC-05) |
| Architecture tests | yes | Public readers pinned to `PublishedCatalog`; panels and session context excluded (AC-09, AC-10) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Eligibility results per state, owner status and type (AC-01…AC-07, AC-11, AC-12) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Real queries over the catalog schema, soft deletes and joins on real PostgreSQL by the operator (AC-01…AC-07, AC-12) |
| Manual Redis verification (operator, after cherry-pick) | no | No cache is implemented here; OQ-25b behaviour is proven with a fake consumer (AC-08) and with real Redis in S6-T02 |
| Filament / Livewire | no | No Filament surface |
| Concurrency | yes | Suspension committed concurrently with a read: the read after commit excludes the content (AC-02). Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | yes | A fake cache consumer for the OQ-25b contract (AC-08); it never replaces S6-T02's real cache tests |
| Authorized sandbox | no | No external provider |
| Other manual verification | no | No other manual checks; the manual PostgreSQL and Redis checks are listed above |
| Accessibility | no | No user interface |
| Dependency acceptance | no | No package introduced |
| Filament Blueprint | not required | No Filament resource, page, schema, table or action |
| Security audit | required | High-risk public data-exposure boundary: audit that every public read path uses `PublishedCatalog`, that suspension and unpublication are immediate, and that related records cannot leak other businesses' ineligible content. AC-01…AC-09 remain the concrete proof. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-17 | B | Ready: S3-T07 (first affected); refined related-record component refined under P-D43 | No date, availability or parent-record rule invented |
| OQ-25b | B | Before the affected eligibility or caching contract is implemented: Ready: S3-T07 (first affected); S7 issues verify | Eligibility is read-time over committed data; no cache added |
| OQ-08 | B | Ready: S1-T17 (first affected) | Consumed; no profile state invented |
| OQ-11a | B | Ready: S2-T06 (first affected) | Consumed; no availability value invented |
| OQ-25 (related; Class C, owned by S6-T02) | C | Verified before S6-T02 acceptance; does not block Ready | Not a blocker here |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; this specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | None expected; any approved additive index precedes the code that relies on it |
| Additive changes | Code and, at most, additive indexes |
| Backfills | Not applicable |
| Data integrity | Not applicable — read-only |
| Environment and configuration | None |
| Cache and configuration refresh | Configuration cache refresh only if configuration changes |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable — no side effects |
| Safe rollback boundary | Reverting the code is safe while no publication action depends on it; once S3-T04/S3-T05 exist, rollback would remove the only public-read authority and is not safe |
| Manual operational verification | After deployment, confirm no public route serves catalog data outside `PublishedCatalog` |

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
| Architecture references | [moderation-and-publication.md](../../architecture/moderation-and-publication.md#publishedcatalog-eligibility); [catalog-and-taxonomy.md](../../architecture/catalog-and-taxonomy.md); [infrastructure-and-integrations.md §8](../../architecture/infrastructure-and-integrations.md#8-caching) |
| Stage plan | [stage-3-moderation-and-media.md](../../plans/stage-3-moderation-and-media.md) |
| Related issues | Prerequisites [S1-T17](../stage-1/S1-T17-business-and-category-foundation.md), [S2-T07](../stage-2/S2-T07-business-profiles.md), [S2-T08](../stage-2/S2-T08-places.md), [S2-T09](../stage-2/S2-T09-experiences.md), [S2-T10](../stage-2/S2-T10-events-and-occurrences.md), [S2-T11](../stage-2/S2-T11-offers.md); later activation by [S3-T04](S3-T04-business-signup-approval-and-suspension.md) and [S3-T05](S3-T05-content-submission-and-first-publication.md); caching by [S6-T02](../stage-6/S6-T02-caching-and-invalidation.md) |
| Related specifications | [`docs/issues/stage-3/S3-T05-content-submission-and-first-publication.md`](S3-T05-content-submission-and-first-publication.md); [`docs/issues/stage-6/S6-T02-caching-and-invalidation.md`](../stage-6/S6-T02-caching-and-invalidation.md) |
| Pull requests | Unassigned |
| Documentation affected | As fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
