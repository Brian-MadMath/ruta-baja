# S2-T08 — Places

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S2-T08 |
| Title | Places |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-2/S2-T08-places.md` |
| Stage or milestone | Stage 2 — [Catalog and taxonomy](../../plans/stage-2-catalog.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (Places resource: all places, including admin-managed public places) and Business (Places resource: own places only, approved businesses only). Not the Account panel |
| Affected application areas and layers | Migration for `places`; `Place` model (casts, translatable fields, geography and schedule handling, shared catalog conventions from S2-T06); `Place` policy; draft create/update actions with server-side ownership; Admin and Business Places resources (list and view pages, slide-over create/edit, stats, filters, groups, accessibility and tag relation surfaces); factories for isolated tests |

## Objective and context

- **Desired outcome:** the source-defined `places` table exists with every constraint and index; admins can create and edit admin-managed **public places** (`business_id IS NULL`) and any draft within their permissions; an approved business can create and edit only its **own** place drafts; no business can claim, edit or attach a public place or another business's place; every place exists only in a non-public state, and no submission or publication path exists in this issue.
- **Relevant existing architecture:** [data-model.md — places](../../architecture/data-model.md#places) and [shared catalog content columns](../../architecture/data-model.md#shared-catalog-content-columns); [catalog-and-taxonomy.md §4.3](../../architecture/catalog-and-taxonomy.md#43-ownership-and-reference-rules), [§4.4](../../architecture/catalog-and-taxonomy.md#44-place-types), [§4.7](../../architecture/catalog-and-taxonomy.md#47-availability-and-schedules); [localization-geography-and-accessibility.md §4.2](../../architecture/localization-geography-and-accessibility.md#42-geographic-storage-and-validation), [§5.1](../../architecture/localization-geography-and-accessibility.md#51-timezones-and-schedules); [filament-panels-and-resources.md §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel), [§9.2](../../architecture/filament-panels-and-resources.md#92-business-panel).
- **Source authority:** [SPEC][spec] L140 (shared columns, ownership checks), L142 (places), L158 (geography), L164 (schedules), L320–322 (resource groups, filters, stats, relations), L397 (Business A/B isolation), L402 (PostGIS, DST tests).
- **Behaviour that must be preserved:** public places have a null `business_id`, are admin-managed and cannot be claimed by a business editing a row; all references are ownership-checked server-side and a posted `business_id` is never trusted; Stage 2 content stays in non-public states; no temporary eligibility or ownership bypass.
- **Applicable approved decisions:** P-D13 (canonical dictionary), P-D31, A-03 (an action is exposed only by the issue that owns its service), A-08 (initial taxonomy data, OQ-40), B1-F06, B1-F12.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S2-T03](S2-T03-category-taxonomies.md), [S2-T04](S2-T04-tag-dictionary.md), [S2-T05](S2-T05-accessibility-feature-catalog.md), [S2-T06](S2-T06-catalog-content-foundation.md), [S2-T07](S2-T07-business-profiles.md) |
| Own stage entry | STAGE-2-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S2-T09](S2-T09-experiences.md), [S2-T10](S2-T10-events-and-occurrences.md), [S2-T11](S2-T11-offers.md), [S3-T05](../stage-3/S3-T05-content-submission-and-first-publication.md), [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S3-T08](../stage-3/S3-T08-media-library-and-image-processing.md), [S3-T12](../stage-3/S3-T12-internal-admin-notes.md), [S4-T02](../stage-4/S4-T02-trips-days-and-items.md), [S4-T03](../stage-4/S4-T03-saved-items.md), [S5-T08](../stage-5/S5-T08-admin-mcp-server.md) |
| Direct Class B decisions | OQ-11a, OQ-40, OQ-55a, OQ-55d, OQ-55h |
| Resolution points | OQ-11a: "Ready: S2-T06 (first affected)". OQ-40: "Ready: S1-T11 for business categories; each other taxonomy by its first consumer" — this issue is the first consumer of place categories. OQ-55a: "Before **any** affected table-owning issue becomes Ready". OQ-55d: "Ready: S1-T17" OQ-55h: "Before the first affected schema-owning issue becomes Ready"; this issue consumes the answer decided before the first affected owner and never selects its own strategy |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-11 (manual accessibility of both Places resources, including typed coordinate entry) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | S2-T03 (place categories), S2-T04 (tag dictionary), S2-T05 (accessibility catalog and featurables), S2-T06 (shared content conventions and `content_version` behaviour) and S2-T07 (business profiles) accepted and integrated, together with their own prerequisites (S1-T05 base resources, S1-T17 businesses, S2-T01 geography and schedule contracts, S2-T02 map and translatable fields); to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-11a | Availability is on the instant-edit allowlist (L186) | The `availability_status` value set decided at S2-T06, consumed for `places.availability_status` (NOT NULL) | The S2-T06 decision reference; the `places` CHECK matching it | No value set is invented; the column is not created with guessed values |
| OQ-40 | No invented seed values; factories support isolated tests but do not establish production data | The data source for initial **place categories** is decided for S2-T03, a prerequisite of this issue; this issue consumes that decision for readiness | Recorded decision; for real activation, approved active place-category data loaded by the approved route | Tests use factories only; no production place category is invented or seeded |
| OQ-55a | Unique, immutable public ULID | Physical representation of `places.public_id` | Recorded decision; migration and uniqueness test | No storage type chosen here |
| OQ-55h | Source-defined `bigint` identifiers preserved; internal `id` distinct from the public ULID (OQ-55a); no rule imposed on upstream package migrations without package verification | The application-owned `bigint` identity-generation strategy (`GENERATED ALWAYS` versus `GENERATED BY DEFAULT`) for the `id` columns of the tables this issue creates | The recorded decision; migrations and tests showing the decided strategy on each created table | The issue cannot become Ready before the decision; no strategy is chosen here |
| OQ-55d | Optional altitude | Representation of `places.elevation_m`, decided at S1-T17 and consumed here | The S1-T17 decision reference; column matching it | Column stays nullable; no representation chosen here |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - The `places` table: the shared catalog columns as S2-T06 conventions define them, plus every place-specific column, default, CHECK and index from the dictionary (GiST on `location`; (destination, price_level); the shared indexes).
  - `Place` model with casts (translatable fields, geography point, local `opening_hours`, `price_level`, availability), the S2-T06 shared conventions and the morph alias defined by S1-T16.
  - Draft create and update actions for admins (any place, including public places) and approved businesses (own places only), with server-side ownership and reference validation.
  - `Place` policy (canonical, shared by both panels) with stable permission keys.
  - Admin and Business Places resources: list and view pages, slide-over create/edit, source groups and filters, three scoped stats, tag selection from the existing dictionary and accessibility assignment through the S2-T05 contract.
  - Typed (non-drag) coordinate entry through the S2-T02 map field, with latitude/longitude bounds.
- **Explicitly excluded:**
  - Submission, approval, first publication, updates of published content, instant edits, archive/restore, slug redirects (S3-T03, S3-T05, S3-T06, S3-T13).
  - `PublishedCatalog` eligibility (S3-T07); public reads of any kind.
  - Media collections (`cover`, `gallery`) and media processing (S3-T08, S3-T09).
  - Relation managers for experiences, offers and events on the Place view page (added by S2-T09, S2-T11 and S2-T10 when those models exist); media and approvals relation managers (S3-T08, S3-T11); internal notes (S3-T12).
  - Full-text `search_*` columns (S5-T04); trip and saved-item references (S4-T02, S4-T03); MCP tools (S5-T08).
  - Tag dictionary management (S2-T04); accessibility-feature catalog and verification (S2-T05); category management (S2-T03).
- **Preserved behaviour:** S2-T06 shared column semantics (`state` entry value `draft`, `content_version`, `created_by`/`updated_by`); S1-T04 admission (pending businesses never reach catalog management); S1-T05 base resource scoping.
- **Expected deliverables:** migration, model, policy, draft actions, two resources, factories, the tests in the acceptance criteria.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze; none expected beyond recording the OQ-40 place-category data decision where the gate directs. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | `places` is created with the shared catalog columns and every place-specific column, NOT NULL rule, default (`country_code` `MX`, `timezone` `America/Tijuana`), CHECK (`price_level` 1–4, `destination` values, state values) and index from the dictionary | [SPEC][spec] L140, L142; [DM — places](../../architecture/data-model.md#places) |
| FR-02 | `business_id` is nullable only on places: a null `business_id` marks an admin-managed public place | [SPEC][spec] L140, L142 |
| FR-03 | An admin with permission can create a public place (null `business_id`) and create or edit any place draft; a business can never create a public place | [FIL §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel); L142 |
| FR-04 | A business user creates and edits only its own places: `business_id` is set server-side from `BusinessContext`; a posted `business_id`, or an attempt to clear it, is ignored or rejected | [SPEC][spec] L77, L140 |
| FR-05 | A business cannot claim a public place or another business's place by editing a row, through any form, direct request, Livewire call, relation manager or bulk action | [SPEC][spec] L142, L397 |
| FR-06 | `location` is stored as `geography(Point,4326)` longitude first; latitude outside [-90, 90] or longitude outside [-180, 180] is rejected; coordinates can be entered by typing without dragging | [SPEC][spec] L158; [LOC §4.2](../../architecture/localization-geography-and-accessibility.md#42-geographic-storage-and-validation) |
| FR-07 | `timezone` accepts only IANA names; `opening_hours` holds local weekly hours plus exceptions and is validated through the approved opening-hours contract (S2-T01) | [SPEC][spec] L105, L164 |
| FR-08 | Contact fields are optional; URL fields accept only the protocols in the link-protocol allowlist recorded at S2-T02's scope freeze (consumed, not redefined), and invalid values are rejected with a text error | [SPEC][spec] L142; [CAT §10](../../architecture/catalog-and-taxonomy.md#10-security-and-privacy) |
| FR-09 | `category_id` references an existing, **active** place category; selecting an inactive or non-place category for new content is rejected | [CAT §4.9](../../architecture/catalog-and-taxonomy.md#49-category-taxonomies) |
| FR-10 | Tags are selected from the existing dictionary only, through the S2-T04 contract; new IDs, free text and invalid types are rejected server-side | [SPEC][spec] L156 |
| FR-11 | Accessibility assignments use the S2-T05 contract; an assignment edit clears verification as that contract defines | [LOC §6](../../architecture/localization-geography-and-accessibility.md#6-venue-accessibility) |
| FR-12 | Every place created or edited in this issue stays in a non-public state; no submit, approve, publish, archive, restore or direct state-editing action is exposed | [CAT §7](../../architecture/catalog-and-taxonomy.md#7-workflow-responsibilities-by-stage); A-03 |
| FR-13 | Admin Places list: groups and filters for destination, category, state and business; stats total, published and pending; Business Places list: the same narrowed to own records without the business filter | [SPEC][spec] L322; [FIL §9](../../architecture/filament-panels-and-resources.md#9-resource-matrix) |
| FR-14 | Every query, select option, global search result, stat aggregate and relation surface is scoped server-side; direct routes and Livewire requests are authorized independently of navigation | [FIL §7](../../architecture/filament-panels-and-resources.md#7-authorization-in-panels); L397 |
| FR-15 | A pending, rejected or suspended business cannot reach the Places resource | [SPEC][spec] L77; S1-T04 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Created here:** `places` per [data-model.md — places](../../architecture/data-model.md#places), with the shared columns per [shared catalog content columns](../../architecture/data-model.md#shared-catalog-content-columns) under the S2-T06 conventions (including the concrete category column name S2-T06 settles).
- **Created by prerequisites (consumed):** `businesses` (S1-T17), place category table (S2-T03), tag tables (S2-T04), `accessibility_features` and `accessibility_featurables` (S2-T05), `users` (S1-T01).
- **Deferred columns:** `search_*` full-text columns (S5-T04, additive).
- **Unresolved physical representations:** `public_id` (OQ-55a); `elevation_m` (OQ-55d, decided at S1-T17).
- Migration is additive and runs after its prerequisites' migrations. The PostGIS extension is a Stage 0 prerequisite (S0-T03), not created here.

### Models and casts

`Place` uses the S2-T06 shared content conventions (state classes, `content_version`, actor references, slug generation and stability, soft deletes), translatable `name`/`summary`/`description`, a geography point cast with longitude-first ordering, an IANA timezone value, an opening-hours cast validated by the S2-T01 contract, and the `availability_status` values from OQ-11a. Protected attributes include `business_id`, `state`, `published_at` and `content_version`, which are never mass-assignable from input.

### Relationships

`Place` belongs to an optional `Business` and a place category; has tags (S2-T04) and accessibility features (S2-T05). Later inverse relations (experiences, offers, events, media, approvals, comments, trip items, saved items, embeddings) are added by their owning issues.

### Constraints and indexes

Per the dictionary: `price_level` CHECK 1–4; `destination` CHECK over `DestinationCode`; state CHECK; unique `public_id` and `slug`; GiST(`location`); (destination, price_level); (business_id, state), (destination, state), (category_id, state), (published_at). FK to the category table with RESTRICT; FK to `businesses` per the referential deletion convention ([DM §3.2](../../architecture/data-model.md#32-referential-deletion-convention)).

### Services and actions

- **Create/update place draft.** Actor: admin (permission) or approved business user. Authorization: policy plus action-level check. Input: validated fields; ownership derived from `BusinessContext` for business users; for admins, `business_id` is either null (public place) or an existing business chosen by the admin. Validation: FR-06…FR-11. Transaction: one database transaction for the place row, its tag and accessibility assignments and the S2-T06 actor fields. Failure: any validation or ownership failure aborts with no partial row or assignment. No external side effect and no outbox event (nothing is published).
- No submission, approval or state-transition action is created.

### Authorization and ownership

The canonical `Place` policy (S1-T02 key conventions) is shared by both panels. Admin scope: all places by permission. Business scope: `business_id` equals the `BusinessContext` business; public places and other businesses' places are invisible and unmodifiable. Ownership is checked in the action as well as the policy, so a forged request that bypasses the form still fails. Panel admission (S1-T04) keeps pending, rejected and suspended businesses out.

### Filament resources and UI behaviour

Admin Places (`AdminResource`) and Business Places (`BusinessResource`) per [filament-panels-and-resources.md §9](../../architecture/filament-panels-and-resources.md#9-resource-matrix): list and view pages; create and edit in slide-overs; text state badges; the source groups, filters and three stats; accessibility and tag surfaces scoped by parent and policy. Default-visible columns, search fields and stat wording are **Open** presentation decisions settled at this issue's scope freeze. No bulk action that changes state or ownership is offered. Exact Filament component APIs are confirmed against the installed version (S0-T05, S0-T07), never assumed.

### Events and jobs

Not applicable — no outbox event is written (nothing is published) and no job is introduced.

### External integrations

Not applicable — no external service. Map tiles and the map field come from the S2-T02 contract; no geocoding service is called.

### Cache and consistency

No public cache exists. Stats use cheap, scoped aggregates; any caching of them must be scoped per panel and business and never cross owners.

### Privacy and security

- Business A/B isolation on every read and write path (L397).
- Public contact details are business-provided listing data, never traveler data.
- URL fields restricted to the link-protocol allowlist recorded at S2-T02's scope freeze (consumed, not redefined), preventing script or unsafe schemes.
- No precise traveler location is involved; place coordinates are business or admin listing data.

### Accessibility

WCAG 2.2 AA target, manual verification (VER-11): labels on every field, typed coordinate entry as the non-drag alternative, focus trapping and return in slide-overs, text state badges, errors described in text, mobile reflow, long translated strings.

### Localization and formatting

`name`, `summary` and `description` are translatable (es/en/fr) under the S1-T16 and S2-T02 contracts; Spanish is not enforced at draft time (it is required at publication, S3-T05). Times and opening hours are displayed in the place's IANA timezone; stored timestamps are UTC.

## Ordered implementation tasks

1. Confirm at intake that prerequisites are integrated and OQ-11a (from S2-T06), OQ-40 (place categories), OQ-55a and OQ-55d are decided.
2. Create the `places` migration with every constraint and index and verify it with automated tests on SQLite in-memory, listing the PostgreSQL-only constraints as manual (PostgreSQL) checks (FR-01, FR-02).
3. Implement the `Place` model, casts and policy (FR-06, FR-07, FR-14).
4. Implement the draft create/update actions with server-side ownership and reference validation (FR-03…FR-12).
5. Build the Admin and Business Places resources with groups, filters, stats and the tag and accessibility surfaces (FR-13…FR-15).
6. Add isolation, constraint, geography and Filament interaction tests; perform manual accessibility checks.
7. Record decisions consumed and evidence for the scope-freeze documentation.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The migrated `places` table has every dictionary column, default, CHECK and index; inserting `price_level` 0 or 5, an unknown destination or an unknown state fails at the database; schema inspection shows each application-owned `id` uses the identity generation decided under OQ-55h | Automated (PHP 8.3, SQLite in-memory): migration review and constraint tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and inspect the definitions (`\d+`, `pg_constraint`, `pg_indexes`); inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; expected: every column, nullability, default, CHECK, FK and index matches data-model.md (and each application-owned identity column matches the OQ-55h decision record where the criterion names it); each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; evidence: redacted schema listing, redacted psql transcript | Schema listing; failing-insert test output; identity-column definition with the OQ-55h decision reference; operator-recorded redacted schema listing, redacted psql transcript | FR-01; OQ-55h |
| AC-02 | An admin creates a public place with null `business_id`; a business user's create request carrying a null or foreign `business_id` produces a place owned by its own business or is rejected | Feature tests per panel | Test output with stored `business_id` values | FR-02, FR-03, FR-04 |
| AC-03 | Business A cannot view, edit, attach to or bulk-act on Business B's place or a public place via guessed IDs, direct routes, Livewire requests, relation managers or bulk actions; each attempt returns a denial and changes nothing | HTTP and Filament/Livewire interaction tests | Test output per vector; unchanged row snapshot | FR-05, FR-14; L397 |
| AC-04 | A business attempt to set `business_id` on a public place (claiming it) is rejected and the place keeps `business_id IS NULL` | Feature test with forged request | Test output; row snapshot | FR-05 |
| AC-05 | Typed coordinates within bounds are stored longitude first; latitude 91 or longitude -181 is rejected with a text error; `ST_DWithin` on the stored point returns the expected place for a meter radius | Automated (PHP 8.3, SQLite in-memory): feature test plus pgsql-group geography query that skips on SQLite. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the stated coordinate round trip and `ST_DWithin` query on PostGIS; expected: stored order, bounds and distances behave as the criterion states; evidence: query output and `EXPLAIN` showing the geography predicate | Test output; query result; operator-recorded query output and `EXPLAIN` showing the geography predicate | FR-06; L158, L402 |
| AC-06 | A non-IANA timezone and malformed opening hours are rejected; valid local hours with an exception are accepted and read back unchanged | Unit and feature tests | Test output | FR-07 |
| AC-07 | A URL with a disallowed protocol (for example `javascript:`) is rejected; an approved-protocol URL is accepted | Feature test | Test output | FR-08 |
| AC-08 | Selecting an inactive place category or a category from another taxonomy is rejected | Feature test | Test output | FR-09 |
| AC-09 | A forged tag ID, a free-text tag and a tag of a disallowed type are rejected and no taggable row is written | Feature test | Test output; pivot row count | FR-10 |
| AC-10 | Editing a place's accessibility assignments through this resource clears verification as S2-T05 defines | Feature test | Test output | FR-11 |
| AC-11 | No submit, approve, publish, archive or state-edit action is available on either Places resource, and a direct request to change `state` is rejected; every place remains `draft` | Filament action inventory test; feature test | Test output; state values | FR-12 |
| AC-12 | Admin and Business lists show the source groups, filters and three stats scoped to the panel; the Business stats count only own places | Filament interaction test with two businesses | Test output with counts | FR-13, FR-14 |
| AC-13 | A pending, a rejected and a suspended business user each receive a denial on the Places list, view and create routes | HTTP feature tests | Test output | FR-15 |
| AC-14 | A failed create (for example an invalid tag) leaves no place row and no tag or accessibility assignment | Feature test asserting row counts after failure | Test output | FR-04, FR-10, FR-11 |
| AC-15 | Manual keyboard, screen-reader, focus, contrast and mobile checks pass on both resources, including typed coordinate entry | Manual accessibility verification (VER-11) | Per-surface checklist results | FR-06, FR-13 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Coordinate bounds, timezone and opening-hours validation logic (AC-05, AC-06) |
| Architecture tests | yes | Policies and models do not read the current panel; resources call actions rather than writing models directly |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Ownership derivation, public-place protection, reference and URL validation, admission denial (AC-02…AC-04, AC-07…AC-11, AC-13, AC-14) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Real CHECKs, FKs, unique and GiST indexes and `ST_DWithin` in meters on real PostgreSQL by the operator (AC-01, AC-05) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis-dependent behaviour is introduced; Filament tests may need the session store configured, which S0-T04/S0-T06 already verify |
| Filament / Livewire | yes | Resource scoping, direct Livewire calls, relation surfaces, bulk-action absence and stats (AC-03, AC-11, AC-12) |
| Concurrency | no | No contended workflow; draft edits by one owner have no source-defined concurrency rule before Stage 3 |
| External integration fakes | no | No external service |
| Authorized sandbox | no | No external service |
| Other manual verification | yes | Accessibility checks (AC-15) |
| Accessibility | yes | VER-11 on both resources (AC-15) |
| Dependency acceptance | no | No new package; opening-hours and map packages are accepted by S2-T01 and S2-T02 |
| Filament Blueprint | required | Two substantive resources with forms, tables, stats and relation surfaces; read-only Blueprint planning after the scope freeze, or the P-D25 explicitly approved alternative if Blueprint cannot run. Large UI work under P-D49: a separate read-only Blueprint prompt |
| Security audit | required | High-risk ownership boundary: Admin and Business Places resources, the `Place` policy, `BusinessContext` scoping, public-place protection and every direct-route and Livewire path. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-11a | B | Ready: S2-T06 (first affected) | Consumed; no availability values invented |
| OQ-40 | B | Ready: S1-T11 for business categories; each other taxonomy by its first consumer | Factories only in tests; real activation needs approved place-category data |
| OQ-55a | B | Before **any** affected table-owning issue becomes Ready | No ULID storage choice here |
| OQ-55h | B | Before the first affected schema-owning issue becomes Ready | No identity-generation strategy chosen here; the earlier approved answer is applied |
| OQ-55d | B | Ready: S1-T17 | Consumed for `elevation_m` |
| OQ-09 (related; not a blocker of this issue) | B | Ready: S3-T03 (first affected) | Admin-authored and public-place publication workflow is not built here |
| OQ-17 (related; not a blocker of this issue) | B | Ready: S3-T07 (first affected) | Availability does not affect eligibility in this issue |

Remaining assumptions: the approved URL protocol list is confirmed at intake if no source fixes it. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; this specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | After S1-T17, S2-T03, S2-T04, S2-T05 and S2-T06 migrations; PostGIS already enabled by S0-T03 |
| Additive changes | New table only; no existing table altered |
| Backfills | Not applicable — no existing place data |
| Data integrity | Constraints enforced at the database; no production place categories are seeded without the OQ-40 decision |
| Environment and configuration | None beyond the existing database configuration |
| Cache and configuration refresh | Clear route/configuration caches after deployment so the new resources register |
| Workers and scheduler | Not applicable — no jobs |
| External side-effect recovery | Not applicable — no external effects |
| Safe rollback boundary | Before any production place exists, the migration can be rolled back; once places exist, rollback is by forward fix, never by dropping data |
| Manual operational verification | Confirm both resources load and a pending business is denied in the target environment |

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
| AC-15 | Method stated in AC-15 | Not run | — | — | Not yet implemented | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [data-model.md — places](../../architecture/data-model.md#places); [catalog-and-taxonomy.md](../../architecture/catalog-and-taxonomy.md); [localization-geography-and-accessibility.md](../../architecture/localization-geography-and-accessibility.md); [filament-panels-and-resources.md](../../architecture/filament-panels-and-resources.md) |
| Stage plan | [stage-2-catalog.md](../../plans/stage-2-catalog.md) |
| Related issues | [S2-T03](S2-T03-category-taxonomies.md), [S2-T04](S2-T04-tag-dictionary.md), [S2-T05](S2-T05-accessibility-feature-catalog.md), [S2-T06](S2-T06-catalog-content-foundation.md), [S2-T07](S2-T07-business-profiles.md) (prerequisites); [S2-T09](S2-T09-experiences.md), [S2-T10](S2-T10-events-and-occurrences.md), [S2-T11](S2-T11-offers.md) (reference places); [S3-T05](../stage-3/S3-T05-content-submission-and-first-publication.md), [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S3-T08](../stage-3/S3-T08-media-library-and-image-processing.md) (publication, eligibility, media) |
| Related specifications | [S1-T17](../stage-1/S1-T17-business-and-category-foundation.md); [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md); [`docs/issues/stage-2/S2-T06-catalog-content-foundation.md`](S2-T06-catalog-content-foundation.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None expected; as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
