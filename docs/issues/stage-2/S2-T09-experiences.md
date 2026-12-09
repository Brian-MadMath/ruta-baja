# S2-T09 — Experiences

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S2-T09 |
| Title | Experiences |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-2/S2-T09-experiences.md` |
| Stage or milestone | Stage 2 — [Catalog and taxonomy](../../plans/stage-2-catalog.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (Experiences resource: all experiences) and Business (Experiences resource: own experiences, approved businesses only). Not the Account panel |
| Affected application areas and layers | Migration for `experiences`; `Experience` model (casts, translatable fields, meeting-point geography, local schedule, money pair, shared catalog conventions from S2-T06); `Experience` policy; draft create/update actions with ownership and Place-reference validation; Admin and Business Experiences resources; a Place-view relation surface for experiences; factories for isolated tests |

## Objective and context

- **Desired outcome:** the source-defined `experiences` table exists with every constraint and index; admins and approved businesses can create and edit experience drafts within their ownership; meeting point, schedule, group size and price are validated; the optional `place_id` accepts only a reference that satisfies the source rule (same-owner or public **and eligible**) — and because no eligibility authority exists before Stage 3, the reference is refused rather than accepted through any temporary bypass; nothing is published.
- **Relevant existing architecture:** [data-model.md — experiences](../../architecture/data-model.md#experiences) and [shared catalog content columns](../../architecture/data-model.md#shared-catalog-content-columns); [catalog-and-taxonomy.md §4.3](../../architecture/catalog-and-taxonomy.md#43-ownership-and-reference-rules), [§4.7](../../architecture/catalog-and-taxonomy.md#47-availability-and-schedules), [§4.8](../../architecture/catalog-and-taxonomy.md#48-monetary-and-price-fields); [Stage 2 plan §8](../../plans/stage-2-catalog.md#8-approved-s2-t09-constraint); [localization-geography-and-accessibility.md §5](../../architecture/localization-geography-and-accessibility.md#5-time-schedules-and-money); [filament-panels-and-resources.md §9](../../architecture/filament-panels-and-resources.md#9-resource-matrix).
- **Source authority:** [SPEC][spec] L140 (shared columns), L144 (experiences; "A linked Place must be eligible and owned by the same business, or be a public Place"), L158 (geography), L164 (money and schedules), L323 (resource groups, filters, stats, relations), L397, L402.
- **Behaviour that must be preserved:** the eligible-reference rule of L144 is never weakened: no temporary eligibility bypass and no ineligible Place accepted as a placeholder; `place_id` may stay null; no Stage 3 prerequisite is added to this issue; integer minor units with paired currency; Stage 2 content stays non-public.
- **Applicable approved decisions:** the approved S2-T09 constraint ([Stage 2 plan §8](../../plans/stage-2-catalog.md#8-approved-s2-t09-constraint)), P-D13, A-03, A-08, B1-F06, B1-F12.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S2-T03](S2-T03-category-taxonomies.md), [S2-T04](S2-T04-tag-dictionary.md), [S2-T05](S2-T05-accessibility-feature-catalog.md), [S2-T06](S2-T06-catalog-content-foundation.md), [S2-T08](S2-T08-places.md) |
| Own stage entry | STAGE-2-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue. The eligible-Place behaviour is **activated later** by S3-T05 and S3-T07 without any graph edge from this issue to Stage 3 |
| Directly blocked issues | [S2-T11](S2-T11-offers.md), [S3-T05](../stage-3/S3-T05-content-submission-and-first-publication.md), [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S3-T08](../stage-3/S3-T08-media-library-and-image-processing.md), [S3-T12](../stage-3/S3-T12-internal-admin-notes.md), [S4-T02](../stage-4/S4-T02-trips-days-and-items.md), [S4-T03](../stage-4/S4-T03-saved-items.md), [S5-T08](../stage-5/S5-T08-admin-mcp-server.md) |
| Direct Class B decisions | OQ-11a, OQ-11b, OQ-40, OQ-55a, OQ-55b, OQ-55c, OQ-55d, OQ-55h |
| Resolution points | OQ-11a: "Ready: S2-T06 (first affected)". OQ-11b: "Ready: S2-T09". OQ-40: "Ready: S1-T11 for business categories; each other taxonomy by its first consumer" — S2-T03, a prerequisite of this issue, takes the data-source decision for experience categories; this issue consumes it for readiness and additionally requires approved active experience-category data before real activation. OQ-55a: "Before **any** affected table-owning issue becomes Ready". OQ-55b: "Ready: S2-T01 (first affected value-type contract)". OQ-55c: "Ready: each field's table owner" (here `duration_minutes`, `min_group_size`, `max_group_size`). OQ-55d: "Ready: S1-T17" OQ-55h: "Before the first affected schema-owning issue becomes Ready"; this issue consumes the answer decided before the first affected owner and never selects its own strategy |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-11 (manual accessibility of both Experiences resources) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | S2-T03, S2-T04, S2-T05, S2-T06 and S2-T08 accepted and integrated, with S2-T01 (money, schedule, geography contracts) and S2-T02 (map and translatable fields) through them; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-11a | Availability is on the instant-edit allowlist | The `availability_status` value set decided at S2-T06, consumed for `experiences.availability_status` (NOT NULL) | S2-T06 decision reference; CHECK matching it | No value set invented |
| OQ-11b | Integer minor units | The `price_basis` value set | Recorded decision; CHECK matching it | `price_basis` is not created with guessed values |
| OQ-40 | No invented seed values; factories are not production data | Data source for initial **experience categories** | Recorded decision; approved data for real activation | Factories only in tests |
| OQ-55a | Unique, immutable public ULID | Representation of `experiences.public_id` | Recorded decision; migration and uniqueness test | No storage type chosen |
| OQ-55h | Source-defined `bigint` identifiers preserved; internal `id` distinct from the public ULID (OQ-55a); no rule imposed on upstream package migrations without package verification | The application-owned `bigint` identity-generation strategy (`GENERATED ALWAYS` versus `GENERATED BY DEFAULT`) for the `id` columns of the tables this issue creates | The recorded decision; migrations and tests showing the decided strategy on each created table | The issue cannot become Ready before the decision; no strategy is chosen here |
| OQ-55b | Integer minor units; source types preserved | Width of `price_amount_minor`, decided at S2-T01 and consumed | S2-T01 decision reference; column matching it | No width chosen here |
| OQ-55c | Source-defined fixed types not reopened | Width of `duration_minutes`, `min_group_size`, `max_group_size` | Recorded decision | No width chosen here |
| OQ-55d | Optional altitude | Representation of `elevation_m`, decided at S1-T17 and consumed | S1-T17 decision reference | Column stays nullable |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - The `experiences` table: shared catalog columns under S2-T06 conventions plus every experience-specific column, CHECK and index from the dictionary (GiST on `meeting_point`; (place_id, state); (destination, availability_status); shared indexes).
  - `Experience` model with casts and the S2-T06 conventions; canonical `Experience` policy.
  - Draft create and update actions for admins and approved businesses (own experiences only), with server-side ownership, category, tag, accessibility, schedule, group-size and price validation.
  - The **Place-reference validation boundary**: a non-null `place_id` must reference a Place that is same-owner or public **and** eligible; until the Stage 3 eligibility authority exists no Place can satisfy eligibility, so a non-null reference is refused (fail closed) and `place_id` stays null.
  - Admin and Business Experiences resources and an experiences relation surface on the Place view page (Place resource from S2-T08).
- **Explicitly excluded:**
  - Live public eligible-reference behaviour and its verification (S3-T07 eligibility authority; S3-T05 publication, which activates and verifies linking an eligible Place).
  - Submission, publication, updates, instant edits, archive/restore (S3-T03, S3-T05, S3-T06, S3-T13).
  - Booking, payment and inventory; media (`cover`, `gallery`) and processing (S3-T08); full-text search columns (S5-T04).
  - Any temporary eligibility bypass, placeholder Place or eligibility stub that accepts references.
- **Preserved behaviour:** S2-T08 Place ownership and public-place protection; S1-T04 admission; S2-T06 shared semantics.
- **Expected deliverables:** migration, model, policy, draft actions, resources, relation surface, factories, tests in the acceptance criteria.
- **Authorized documentation changes:** to be fixed by the scope freeze; none expected beyond recording the OQ-11b, OQ-55c and min/max decisions where the gate directs. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | `experiences` is created with the shared columns and every experience-specific column, NOT NULL rule, CHECK and index from the dictionary | [SPEC][spec] L140, L144; [DM — experiences](../../architecture/data-model.md#experiences) |
| FR-02 | `business_id` is NOT NULL and set server-side from `BusinessContext` for business users; admins choose an existing business; a posted `business_id` is never trusted | [SPEC][spec] L77, L140 |
| FR-03 | A non-null `place_id` is accepted only when the Place is owned by the same business or is a public Place **and** is eligible; a cross-owner, deleted or non-eligible Place is rejected | [SPEC][spec] L144; [CAT §4.3](../../architecture/catalog-and-taxonomy.md#43-ownership-and-reference-rules) |
| FR-04 | No temporary eligibility bypass exists: before the Stage 3 eligibility authority exists, every non-null `place_id` is refused and `place_id` stays null; no stub, flag or placeholder accepts a reference | [Stage 2 plan §8](../../plans/stage-2-catalog.md#8-approved-s2-t09-constraint) |
| FR-05 | `meeting_point` is a `geography(Point,4326)` longitude first with latitude/longitude bounds; it can be typed without dragging | [SPEC][spec] L158 |
| FR-06 | `timezone` is a required IANA name; `schedule` holds local weekly hours plus exceptions validated through the S2-T01 contract | [SPEC][spec] L144, L164 |
| FR-07 | `duration_minutes`, `min_group_size` and `max_group_size` are non-negative; whether a `min_group_size ≤ max_group_size` CHECK is added is proposed at this issue's scope freeze and applied only if approved (the dictionary leaves it to this issue) | [SPEC][spec] L105; [DM — experiences](../../architecture/data-model.md#experiences) |
| FR-08 | `price_amount_minor` is an integer ≥ 0 and is paired with `currency` (MXN/USD/EUR): both null or both set; no floats | [SPEC][spec] L164; [LOC §5.2](../../architecture/localization-geography-and-accessibility.md#52-money) |
| FR-09 | `price_basis` accepts only the OQ-11b values | OQ-11b |
| FR-10 | Category (active experience category only), tags (existing dictionary only) and accessibility assignments (S2-T05 contract) are validated server-side | [SPEC][spec] L154, L156 |
| FR-11 | Every experience stays non-public: no submit, publish, archive, restore or state-edit action | [CAT §7](../../architecture/catalog-and-taxonomy.md#7-workflow-responsibilities-by-stage); A-03 |
| FR-12 | Admin and Business lists provide groups and filters for destination, category, state and availability and stats total, published and pending, scoped per panel; relation surfaces for Place, accessibility and tags are scoped by parent and policy | [SPEC][spec] L322; [FIL §9](../../architecture/filament-panels-and-resources.md#9-resource-matrix) |
| FR-13 | Business A cannot view, edit, attach or bulk-act on Business B's experiences through any vector; pending, rejected and suspended businesses cannot reach the resource | [SPEC][spec] L77, L397 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Created here:** `experiences` per [data-model.md — experiences](../../architecture/data-model.md#experiences), with shared columns per S2-T06 conventions.
- **Consumed:** `places` (S2-T08) via nullable FK `place_id`; experience category table (S2-T03); tags (S2-T04); accessibility tables (S2-T05); `businesses` (S1-T17).
- **Deferred:** `search_*` columns (S5-T04).
- **Unresolved representations:** `public_id` (OQ-55a), `price_amount_minor` (OQ-55b), `duration_minutes`/`min_group_size`/`max_group_size` (OQ-55c), `elevation_m` (OQ-55d). `price_basis` values (OQ-11b).

### Models and casts

Shared conventions from S2-T06; translatable `name`, `summary`, `description`, `meeting_instructions`, `requirements`; geography cast for `meeting_point`; schedule cast validated by the S2-T01 contract; money pair through the S2-T01 money contract (brick/money in casts and services); availability values from OQ-11a. Protected attributes: `business_id`, `state`, `published_at`, `content_version`.

### Relationships

Belongs to `Business`, an experience category and an optional `Place`; has tags and accessibility features. Inverse relations (offers, media, approvals, comments, trip and saved items) are added by their owners.

### Constraints and indexes

Per dictionary: `price_amount_minor ≥ 0`; paired-null CHECK for amount and currency; currency values; non-negative group sizes and duration; `price_basis` values (OQ-11b); unique `public_id`/`slug`; GiST(`meeting_point`); (place_id, state); (destination, availability_status); shared indexes; FK `place_id` → `places` under the referential deletion convention. The eligible-reference rule is enforced in the action (it depends on eligibility, which a CHECK cannot express).

### Services and actions

- **Create/update experience draft.** Actor: admin (permission) or approved business user. Authorization: policy and action check. Validation: FR-03…FR-10. **Place reference:** ownership check (same business or public) and an eligibility check; the eligibility check fails closed until the S3-T07 authority provides it, and the action never substitutes a weaker rule. Transaction: experience row plus tag and accessibility assignments atomically. Failure: rejection with a text error and no partial rows. No outbox event, no external effect.
- **Later activation (named, not implemented here):** S3-T07 provides the single eligibility authority; S3-T05 publication activates and verifies linking an eligible Place, and eligibility is rechecked at approval time ([CAT §8](../../architecture/catalog-and-taxonomy.md#8-failure-and-concurrency-boundaries)).

### Authorization and ownership

Canonical `Experience` policy shared by both panels. Business scope via `BusinessContext`; admins by permission. Ownership is checked in the action for the experience and for the referenced Place; posted IDs are never ownership evidence.

### Filament resources and UI behaviour

Admin and Business Experiences resources per [filament-panels-and-resources.md §9](../../architecture/filament-panels-and-resources.md#9-resource-matrix): list and view pages, slide-over create/edit, text badges, groups and filters (destination, category, state, availability), three stats (total, published, pending), relation surfaces for Place, accessibility and tags, and an experiences relation manager on the S2-T08 Place view page. The Place selector offers no option that the action would accept only through a bypass; while no Place is eligible, the field explains that a Place can be linked once eligible Places exist. Open presentation details are settled at the scope freeze; component APIs are verified against the installed version.

### Events and jobs

Not applicable — no outbox event or job.

### External integrations

Not applicable — no external service.

### Cache and consistency

No public cache. Eligibility is never cached by this issue; Stage 3 owns eligibility-safe caching (OQ-25b).

### Privacy and security

Business A/B isolation for experiences and for the Place reference; no cross-owner Place link except public Places; booking URLs restricted to the link-protocol allowlist recorded at S2-T02's scope freeze (consumed, not redefined).

### Accessibility

VER-11 manual checks: labels, typed meeting-point coordinates, schedule input operable by keyboard, money and currency fields labelled, slide-over focus handling, errors in text.

### Localization and formatting

Translatable text fields (es/en/fr); Spanish not enforced at draft time (S3-T05 enforces at publication). Money is displayed by currency with integer minor units; schedule displayed in the experience timezone.

## Ordered implementation tasks

1. Confirm prerequisites integrated and OQ-11a, OQ-11b, OQ-40, OQ-55a–d decided; obtain the gate's decision on the min ≤ max CHECK at the scope freeze.
2. Create the `experiences` migration and verify constraints with automated tests on SQLite in-memory, listing the PostgreSQL-only constraints as manual (PostgreSQL) checks (FR-01, FR-07, FR-08, FR-09).
3. Implement model, casts and policy (FR-02, FR-05, FR-06).
4. Implement draft actions with ownership and the fail-closed Place-reference validation (FR-03, FR-04, FR-10, FR-11).
5. Build the Admin and Business resources and the Place-view relation surface (FR-12, FR-13).
6. Add constraint, isolation, reference-denial and Filament tests; perform manual accessibility checks.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The migrated table has every dictionary column, CHECK and index; a negative price, an amount without currency, a currency without amount, an unknown currency, a negative group size and an unknown `price_basis` each fail at the database; schema inspection shows each application-owned `id` uses the identity generation decided under OQ-55h | Automated (PHP 8.3, SQLite in-memory): constraint test (PostgreSQL-only parts skip on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and inspect the definitions (`\d+`, `pg_constraint`, `pg_indexes`); inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; expected: every column, nullability, default, CHECK, FK and index matches data-model.md (and each application-owned identity column matches the OQ-55h decision record where the criterion names it); each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; evidence: redacted schema listing, redacted psql transcript | Schema listing; failing-insert output; identity-column definition with the OQ-55h decision reference; operator-recorded redacted schema listing, redacted psql transcript | FR-01, FR-07, FR-08, FR-09; OQ-55h |
| AC-02 | A business user's experience is stored with its own `business_id` regardless of a posted value | Feature test with forged `business_id` | Test output; stored value | FR-02 |
| AC-03 | A `place_id` referencing another business's Place is rejected | Feature test | Test output; `place_id` remains null | FR-03 |
| AC-04 | With no eligible Place in the system, a `place_id` referencing a same-owner draft Place and one referencing a public draft Place are both rejected; no configuration, flag or input makes the action accept them | Feature tests plus code and configuration review for any bypass path | Test output; review notes | FR-03, FR-04 |
| AC-05 | An experience with `place_id` null is created and edited as a draft successfully | Feature test | Test output | FR-04 |
| AC-06 | Meeting-point bounds and typed entry behave as for places; a non-IANA timezone or malformed schedule is rejected | Unit and feature tests | Test output | FR-05, FR-06 |
| AC-07 | Inactive category, forged tag ID, free-text tag and invalid tag type are rejected; accessibility edits clear verification per S2-T05 | Feature tests | Test output | FR-10 |
| AC-08 | No submit, publish, archive or state-edit action exists; a direct request to change `state` is rejected | Filament action inventory; feature test | Test output | FR-11 |
| AC-09 | Lists show the source groups, filters and three stats scoped per panel; the Place view page lists only experiences the viewer may see | Filament interaction tests with two businesses | Test output with counts | FR-12 |
| AC-10 | Business A cannot reach Business B's experiences via guessed IDs, direct routes, Livewire requests, relation managers or bulk actions; pending, rejected and suspended businesses are denied | HTTP and Livewire tests | Test output per vector | FR-13; L397 |
| AC-11 | Manual accessibility checks pass on both resources | Manual verification (VER-11) | Checklist results | FR-05, FR-12 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Money pairing, schedule and coordinate validation (AC-06) |
| Architecture tests | yes | Policy and model independence from the current panel; the Place-reference rule lives in the action, not the UI |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Ownership, fail-closed Place reference, taxonomy validation, state protection (AC-02…AC-05, AC-07, AC-08) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Real CHECKs, paired-null constraints, FKs and GiST index on real PostgreSQL by the operator (AC-01) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis-dependent behaviour introduced |
| Filament / Livewire | yes | Scoping, relation surfaces and direct Livewire calls (AC-09, AC-10) |
| Concurrency | no | No source-defined concurrent workflow before Stage 3 |
| External integration fakes | no | No external service |
| Authorized sandbox | no | No external service |
| Other manual verification | yes | Accessibility (AC-11) and the bypass review in AC-04 |
| Accessibility | yes | VER-11 (AC-11) |
| Dependency acceptance | no | No new package |
| Filament Blueprint | required | Two substantive resources and a relation manager; read-only planning after the scope freeze, or the P-D25 approved alternative. Large UI work under P-D49: a separate read-only Blueprint prompt |
| Security audit | required | High-risk: Admin and Business Experiences resources, `Experience` policy, Place-reference ownership and eligibility boundary, direct routes and Livewire. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-11a | B | Ready: S2-T06 (first affected) | Consumed |
| OQ-11b | B | Ready: S2-T09 | `price_basis` values not invented |
| OQ-40 | B | Ready: S1-T11 for business categories; each other taxonomy by its first consumer | Factories only in tests |
| OQ-55a | B | Before **any** affected table-owning issue becomes Ready | No ULID storage choice |
| OQ-55h | B | Before the first affected schema-owning issue becomes Ready | No identity-generation strategy chosen here; the earlier approved answer is applied |
| OQ-55b | B | Ready: S2-T01 (first affected value-type contract) | Consumed |
| OQ-55c | B | Ready: each field's table owner | No widths chosen |
| OQ-55d | B | Ready: S1-T17 | Consumed |
| OQ-17 (related; scope refined by P-D43; not a blocker of this issue) | B | Ready: S3-T07 (first affected) | The behaviour when a validly linked Place later loses eligibility (exposure of the Place and the parent experience) is decided under the refined OQ-17 for S3-T07 and consumed by S3-T05; this issue stays draft-only with a nullable, unset `place_id`, no bypass and no Stage 3 edge |
| Eligible-reference sequencing | — | — | `place_id` stays null until S3-T07 and S3-T05 activate eligible linking; no bypass |

Remaining assumptions: the min ≤ max group-size CHECK is a scope-freeze decision (the dictionary assigns it to this issue). An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; this specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | After `places` (S2-T08) and the taxonomy, tag and accessibility migrations |
| Additive changes | New table only |
| Backfills | Not applicable |
| Data integrity | Database constraints; Place references only through the fail-closed action |
| Environment and configuration | None |
| Cache and configuration refresh | Clear route/configuration caches so the resources register |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Roll back the migration only before production experiences exist; afterwards forward fixes only |
| Manual operational verification | Confirm both resources load and Place linking is refused while no Place is eligible |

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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [data-model.md — experiences](../../architecture/data-model.md#experiences); [catalog-and-taxonomy.md §4.3](../../architecture/catalog-and-taxonomy.md#43-ownership-and-reference-rules); [moderation-and-publication.md — PublishedCatalog eligibility](../../architecture/moderation-and-publication.md#publishedcatalog-eligibility) |
| Stage plan | [stage-2-catalog.md §8](../../plans/stage-2-catalog.md#8-approved-s2-t09-constraint) |
| Related issues | [S2-T08](S2-T08-places.md) (places); [S2-T11](S2-T11-offers.md) (offers targeting experiences); [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md) (eligibility authority); [S3-T05](../stage-3/S3-T05-content-submission-and-first-publication.md) (activation and verification of eligible Place linking) |
| Related specifications | [`docs/issues/stage-2/S2-T08-places.md`](S2-T08-places.md); [`docs/issues/stage-3/S3-T07-published-catalog-eligibility.md`](../stage-3/S3-T07-published-catalog-eligibility.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None expected; as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
