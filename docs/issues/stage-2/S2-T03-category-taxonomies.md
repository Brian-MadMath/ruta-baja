# S2-T03 — Category taxonomies

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S2-T03 |
| Title | Category taxonomies |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-2/S2-T03-category-taxonomies.md` |
| Stage or milestone | Stage 2 — [Catalog and taxonomy](../../plans/stage-2-catalog.md) |
| Task type | feature |
| Risk tier | Standard |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (Taxonomy cluster: five category resources). Business: no category resource; business users only select existing active categories in forms owned by S2-T07…S2-T11, governed by the policies here and in S1-T17. Account: none |
| Affected application areas and layers | Migrations for `place_categories`, `experience_categories`, `offer_categories`, `event_categories`; their models, policies and integrity guards; five Admin category resources built on `AdminResource` with shared builders (including the resource for the existing `business_categories`); scoped stat widgets; Filament/Livewire, PostgreSQL and policy tests |

## Objective and context

- **Desired outcome:** the four remaining category tables exist with exactly the shared source-defined definition and integrity rules already applied to `business_categories`; admins manage all five taxonomies through list and view pages with slide-over create and edit, parent and active filters, scoped total/active/usage statistics and children/usage relations; self-parenting, cycles and deletion of referenced categories are rejected for every table; inactive categories stay valid for existing references but cannot be newly selected.
- **Relevant existing architecture:** [catalog-and-taxonomy.md §4.9](../../architecture/catalog-and-taxonomy.md#49-category-taxonomies), [§8](../../architecture/catalog-and-taxonomy.md#8-failure-and-concurrency-boundaries); [data-model.md — category tables](../../architecture/data-model.md#category-tables), [§3.6](../../architecture/data-model.md#36-unresolved-physical-representations-oq-55); [filament-panels-and-resources.md §6](../../architecture/filament-panels-and-resources.md#6-page-and-interaction-conventions), [§9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel).
- **Source authority:** [SPEC][spec] L154 (five category tables, columns, indexes, self-parent and cycle rejection, deletion blocked while referenced, one primary category), L99–101 (list/view pages, slide-overs, stats, labels), L316 (filters within permission boundaries; scoped stats), L326 ("Categories / tags": parent or type, active; total, active, usage; children, usage records).
- **Behaviour that must be preserved:** `business_categories` and its integrity rules belong to S1-T17 and are reused, never recreated or redefined; no production category data is invented (OQ-40); SPEC sets no depth limit; one primary category per record.
- **Applicable approved decisions:** P-D13, P-D14 (business and category foundation in Stage 1), A-08 (initial taxonomy data, OQ-40), B1-F06, B1-F12.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T17](../stage-1/S1-T17-business-and-category-foundation.md), [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S2-T02](S2-T02-translatable-markdown-and-map-fields.md) |
| Own stage entry | STAGE-2-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S2-T07](S2-T07-business-profiles.md), [S2-T08](S2-T08-places.md), [S2-T09](S2-T09-experiences.md), [S2-T10](S2-T10-events-and-occurrences.md), [S2-T11](S2-T11-offers.md), [S5-T03](../stage-5/S5-T03-published-catalog-ai-projection.md), [S5-T08](../stage-5/S5-T08-admin-mcp-server.md) |
| Direct Class B decisions | OQ-11j, OQ-40, OQ-55a, OQ-55c, OQ-55h |
| Resolution points | OQ-11j: "Ready: S1-T17 (first affected)" — the representation decided there is applied here to the four new tables. OQ-40: "Ready: S1-T11 for business categories; each other taxonomy by its first consumer". OQ-55a: "Before **any** affected table-owning issue becomes Ready". OQ-55c: "Ready: each field's table owner" (here `sort_order` on the four new tables) OQ-55h: "Before the first affected schema-owning issue becomes Ready"; this issue consumes the answer decided before the first affected owner and never selects its own strategy |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-11 (manual accessibility of the five resources) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL verification environment for the manual checks |
| Prerequisite changes present in the authorized base | S1-T17 (`business_categories`, its guards and policy), S1-T05 (base resources, shared builders, stat contract) and S2-T02 (translatable fields) must be accepted and integrated in the authorized base; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-11j | `icon` and `color` optional (L154) | The representation already decided at S1-T17, applied unchanged to the four new tables and shown in the five resources | Decision reference; migrations and form fields matching it | No different representation is introduced; fields remain optional |
| OQ-40 | No production category data invented; factories do not establish production data | Confirmation of the approved initial-data source for the place, experience, offer and event taxonomies, so that the management UI (and any loading path the decision requires this issue to provide) matches it. Actual data presence is required by the first consumers S2-T08…S2-T11 | Recorded decision; if it assigns a loading path to this issue, evidence of that path on a disposable database | No seed values are written; verification uses factories only |
| OQ-55a | Unique, immutable public ULID | Physical ULID representation for the four new tables' `public_id` | Recorded decision; uniqueness and immutability tests | No storage type chosen here |
| OQ-55h | Source-defined `bigint` identifiers preserved; internal `id` distinct from the public ULID (OQ-55a); no rule imposed on upstream package migrations without package verification | The application-owned `bigint` identity-generation strategy (`GENERATED ALWAYS` versus `GENERATED BY DEFAULT`) for the `id` columns of the tables this issue creates | The recorded decision; migrations and tests showing the decided strategy on each created table | The issue cannot become Ready before the decision; no strategy is chosen here |
| OQ-55c | Source-defined fixed types not reopened | Width of `sort_order` on the four new tables | Recorded decision | No width chosen here |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Migrations for `place_categories`, `experience_categories`, `offer_categories` and `event_categories` exactly per the shared dictionary definition: columns, defaults (`sort_order` 0, `is_active` true), soft delete, unique `public_id` and `slug` (within each table), indexes (parent_id, sort_order) and (is_active), CHECK `parent_id <> id`, self-FK RESTRICT.
  - Models with translatable `name` and `description`, slug generation via the accepted sluggable package (S1-T17), parent/children relations, soft deletes and protected attributes.
  - Cycle rejection on create and parent change in the same transaction, and deletion guards (soft or hard) against child categories and, once content tables reference a category, against those references; the mechanism is this issue's implementation decision for the four tables and is recorded.
  - Policies for the four new models with stable permission keys (S1-T02 conventions): admins manage by permission; business users may only read active categories for selection.
  - The rule that inactive categories remain valid for existing references but are rejected when newly selected (implementation rule consistent with `is_active`, confirmed here per CAT §4.9), as a reusable validation for content owners.
  - Five Admin resources in the Taxonomy cluster (business, place, experience, offer, event categories) on `AdminResource`: list and view pages, slide-over create and edit, parent and active filters, at least one meaningful grouping, three scoped stats (total, active, usage), relation managers for children and usage records.
  - A usage contract: a category's usage counts children plus records referencing it; content owners S2-T08…S2-T11 register their reference counts and usage relations against this contract when they create their category FKs.
- **Explicitly excluded:**
  - Recreating, re-migrating or redefining `business_categories` or its guards (S1-T17).
  - Content tables and their `category_id` FKs (S2-T06 shared columns, S2-T08…S2-T11).
  - Production category data or seeders (OQ-40); tags (S2-T04); accessibility features (S2-T05).
  - Any business-facing category management; any publication behaviour.
- **Preserved behaviour:** S1-T17's business-category guards, policy and slugs; S1-T05 base scope and stat contract.
- **Expected deliverables:** four migrations, models, policies, guards, the reusable active-selection validation, five resources with stats and relation managers, tests, manual accessibility results.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze; expected only references to the OQ-11j/OQ-40/OQ-55 answers and the recorded cycle-prevention mechanism. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | The four category tables are created with the complete shared definition: columns, nullability, defaults, soft delete, unique `public_id`, unique `slug` within each table and the (parent_id, sort_order) and (is_active) indexes | [SPEC][spec] L154; [DM category tables](../../architecture/data-model.md#category-tables) |
| FR-02 | For each of the four tables a category cannot be its own parent (database CHECK), and a parent change creating a cycle of any depth is rejected in the same transaction, leaving all rows unchanged | [SPEC][spec] L154; [CAT §8](../../architecture/catalog-and-taxonomy.md#8-failure-and-concurrency-boundaries) |
| FR-03 | A category of any of the four tables cannot be deleted, soft or hard, while it has child categories or is referenced by a record; an unreferenced category can be deleted | [SPEC][spec] L154 |
| FR-04 | Inactive categories remain valid for existing references, and a reusable validation rejects selecting an inactive category for new or changed references | [CAT §4.9](../../architecture/catalog-and-taxonomy.md#49-category-taxonomies) |
| FR-05 | Slugs are generated, unique within their table and stable; `public_id` is unique and immutable, and routes use `public_id`, never `id` | [SPEC][spec] L154; [DM §9](../../architecture/data-model.md#9-behavioural-rules-and-invariants-schema-level) rule 1 |
| FR-06 | Policies for the four models allow management only to admins holding the permission; business users can only read active categories; direct routes, Livewire requests and bulk actions are authorized per record | [SPEC][spec] L118, L124; [FIL §7](../../architecture/filament-panels-and-resources.md#7-authorization-in-panels) |
| FR-07 | The Admin panel provides one resource per category table, all five including `business_categories`, with list and view pages and slide-over create and edit, using the translatable fields of S2-T02 | [SPEC][spec] L99–101; [FIL §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel) |
| FR-08 | Each category resource offers parent and active filters, at least one meaningful grouping, sorting, pagination and search, and three scoped stats: total, active and usage | [SPEC][spec] L316, L326 |
| FR-09 | Each category view page has relation managers for children and usage records; usage counts children plus referencing records through a contract that content owners extend when they add category FKs | [SPEC][spec] L326 |
| FR-10 | Deleting a referenced category, or saving a cycle, from the resource shows a text error and changes nothing; the restriction is enforced in the domain guard, not only in the UI | [FIL §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel) (Restricted: delete while referenced; cycles) |
| FR-11 | The business-category resource uses S1-T17's model, policy and guards unchanged | [DM category tables](../../architecture/data-model.md#category-tables) |
| FR-12 | `icon`, `color`, `public_id` and `sort_order` follow the recorded OQ-11j, OQ-55a and OQ-55c decisions, and no unapproved production category data is created: category rows are created only through the authorized Admin resource or the initial-data route approved under OQ-40, and factories are used only in tests | OQ-11j, OQ-40, OQ-55a, OQ-55c |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Created here:** `place_categories`, `experience_categories`, `offer_categories`, `event_categories`.
- **Created by prerequisites:** `business_categories` (S1-T17).
- **Consumed only:** `business_categories` (resource), `businesses` (usage counts for business categories).
- **Deferred future columns and references:** content `category_id` FKs with RESTRICT are created by S2-T08…S2-T11 applying the S2-T06 column convention; the deletion guard and usage contract cover them once they exist.
- **Unresolved representations:** `icon`/`color` (OQ-11j, decided at S1-T17), `public_id` (OQ-55a), `sort_order` width (OQ-55c).
- Migrations are additive and run on tables with no rows.

### Models and casts

`PlaceCategory`, `ExperienceCategory`, `OfferCategory`, `EventCategory` (names follow repository conventions): translatable `name`, `description`; boolean `is_active`; soft deletes; protected `public_id`; slug via the accepted sluggable package.

### Relationships

Each model belongs to its parent and has many children within the same table. Content relations (`hasMany` places, experiences, offers, events) are added by the content owners.

### Constraints and indexes

Per table: unique(public_id), unique(slug), (parent_id, sort_order), (is_active); CHECK `parent_id <> id`; self-FK RESTRICT; cycle rejection at write time. SPEC sets no depth limit; none is imposed.

### Services and actions

- Create, update (including parent change), activate/deactivate and delete category actions for the four tables, each authorizing through the policy, validating translations and parent, running the cycle check and deletion guard inside its transaction.
- The reusable active-selection validation for content owners.
- Failures (cycle, referenced deletion, inactive selection) abort the transaction and leave data unchanged.

### Authorization and ownership

Admin-only management by explicit permission; business users read active categories only. Policies never read the current panel. Per-record authorization for bulk actions (for example bulk deactivate) is enforced.

### Filament resources and UI behaviour

- Five resources in the Admin Taxonomy cluster on `AdminResource`, built with shared builders: list and view pages, slide-over create/edit (focus trapped and returned), text badges for active state, accessible labels.
- Filters: parent, active; grouping (for example by parent); stats: total, active, usage — scoped and cheap; relation managers: children, usage records.
- Default-visible columns, search fields, sort keys and stat wording are this issue's presentation decisions, recorded at the scope freeze.
- Component APIs are verified against the installed Filament 5 version.

### Events and jobs

Not applicable — taxonomy changes emit no outbox event; category changes affecting the AI projection are consumed later by S5-T03.

### External integrations

Not applicable — no external service.

### Cache and consistency

Not applicable — no cache. Stats are computed from scoped queries; expensive aggregates may be batched (L316).

### Privacy and security

Categories are public taxonomy data managed by admins. Translated text is never rendered as HTML. No traveler data.

### Accessibility

VER-11 manual checks on the five resources: keyboard operation of cluster tabs, filters, slide-overs and relation managers; focus return; text active badges; screen-reader labels; long translated names on mobile widths.

### Localization and formatting

Names and descriptions in `es`/`en`/`fr` via S2-T02's tabs; Spanish name expected by convention for admin data, with public publication rules applying only to content.

## Ordered implementation tasks

1. Confirm at intake that OQ-11j, OQ-40 (component above), OQ-55a and OQ-55c are decided and that S1-T17, S1-T05 and S2-T02 are integrated.
2. Create the four category migrations and models (FR-01, FR-05, FR-12).
3. Implement the cycle check, deletion guard and active-selection validation, and record the cycle-prevention mechanism (FR-02…FR-04).
4. Implement the four policies and the category actions (FR-06, FR-10).
5. Build the five Admin resources with filters, grouping, stats and relation managers, and the usage contract (FR-07…FR-09, FR-11).
6. Add PostgreSQL, policy, Filament/Livewire and concurrency tests; perform the manual accessibility checks.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Each of the four migrated tables matches the shared dictionary definition column by column, with its indexes and constraints; schema inspection shows each application-owned `id` uses the identity generation decided under OQ-55h | Automated (PHP 8.3, SQLite in-memory): migration review. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and inspect the definitions (`\d+`, `pg_constraint`, `pg_indexes`); expected: every column, nullability, default, CHECK, FK and index matches data-model.md (and each application-owned identity column matches the OQ-55h decision record where the criterion names it); evidence: redacted schema listing | Schema listings compared with data-model.md; identity-column definition with the OQ-55h decision reference; operator-recorded redacted schema listing | FR-01, FR-12; OQ-55h |
| AC-02 | In each new table, setting a category's parent to itself fails at the database, and a two-level and a three-level cycle created by parent updates are rejected with all rows unchanged | Automated (PHP 8.3, SQLite in-memory): constraint test (PostgreSQL-only parts skip on SQLite); domain workflow test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: attempt the self-parent and cycle-forming updates against the verification database; expected: each is rejected and every parent column is unchanged; evidence: transcript and parent values before/after | Test output per table; operator-recorded transcript and parent values before/after | FR-02 |
| AC-03 | Two concurrent transactions whose parent changes would jointly form a cycle cannot both commit | Automated (PHP 8.3, SQLite in-memory): sequential guard test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: attempt the self-parent and cycle-forming updates against the verification database; run the competing operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: each is rejected and every parent column is unchanged; the invariant stated in the criterion holds: one operation commits and the other blocks, fails or is rejected as stale, with no partial state; evidence: transcript and parent values before/after, interleaving transcript and final rows | Test output; operator-recorded transcript and parent values before/after, interleaving transcript and final rows | FR-02 |
| AC-04 | Deleting (soft or hard) a category with a child is rejected; deleting a leaf with no references succeeds; for `business_categories`, deletion is rejected while a business references it | Domain workflow and FK tests | Test output | FR-03, FR-11 |
| AC-05 | Selecting an inactive category for a new reference is rejected by the reusable validation, while an existing reference to a category that later becomes inactive remains valid | Unit or feature test with factories | Test output | FR-04 |
| AC-06 | Slugs are unique within each table (the same slug may exist in two different category tables); an attempt to change `public_id` is rejected; category routes resolve by `public_id` | Feature test; route listing | Test output; route list | FR-05 |
| AC-07 | An admin without the category permission is denied list, view, create, edit and delete, including through direct URLs and Livewire requests; a business user cannot reach any category resource and receives only active categories in selection queries | Feature and Livewire authorization tests | Test output | FR-06 |
| AC-08 | A bulk deactivate or bulk delete including a record the admin may not modify processes none of the unauthorized records, and a bulk delete never removes a referenced category | Filament bulk-action test | Test output | FR-06, FR-10 |
| AC-09 | All five resources show list and view pages with slide-over create and edit, parent and active filters, a grouping, and three stats whose counts match scoped queries on factory data | Filament/Livewire tests | Test output | FR-07, FR-08 |
| AC-10 | The view page lists children and usage records; usage equals children plus referencing records for factory data (businesses for `business_categories`) | Filament/Livewire test | Test output | FR-09 |
| AC-11 | Attempting to delete a referenced category or save a cycle from the resource shows a text error and leaves the database unchanged | Filament/Livewire test | Test output with database assertions | FR-10 |
| AC-12 | No migration or seeder writes unapproved production category data; any initial-data route matches the OQ-40 decision; factories are referenced only from tests | Code review; repository search compared with the OQ-40 decision | Review note; search result; decision reference | FR-12; OQ-40 |
| AC-13 | Manual keyboard, screen-reader, focus and contrast checks pass on one category resource's list, filters, slide-over and relation managers, and cluster tabs reflow on mobile | Manual accessibility verification | Per-check results | FR-07; VER-11 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Behaviour depends on the database constraints and policies, covered by integration and feature tests |
| Architecture tests | yes | Resources extend `AdminResource`; models and policies do not read the panel (S0-T06 suite applied to the new classes) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Policies, direct routes, active-selection validation, slugs and `public_id` (AC-05…AC-07) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Table definitions, CHECKs, FK RESTRICT, cycle and deletion guards on real PostgreSQL by the operator (AC-01, AC-02, AC-04) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour beyond the permission cache owned by S1-T02 |
| Filament / Livewire | yes | Five resources, filters, stats, relation managers, bulk actions and Livewire authorization (AC-07…AC-11) |
| Concurrency | yes | Concurrent parent changes cannot jointly form a cycle (AC-03). Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | no | No external service |
| Authorized sandbox | no | No external service |
| Other manual verification | yes | VER-11 accessibility checks (AC-13) and the data-creation review (AC-12) |
| Accessibility | yes | VER-11 on the Taxonomy cluster resources |
| Dependency acceptance | no | No new package; sluggable and translatable were accepted by S1-T17 and S1-T16 |
| Filament Blueprint | required | Five new Admin resources with filters, stats, relation managers and actions; read-only Blueprint planning after the scope freeze, or an explicitly approved alternative under P-D25 if Blueprint cannot run. Large UI work under P-D49: a separate read-only Blueprint prompt |
| Security audit | not required | Standard tier and admin-only management; authorization is proved by AC-07 and AC-08. The release-wide authorization review (S7-T01) covers these resources |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-11j | B | Ready: S1-T17 (first affected) | Applied unchanged; no new representation |
| OQ-40 | B | Ready: S1-T11 for business categories; each other taxonomy by its first consumer | Factories only; real data presence is required of S2-T08…S2-T11 and production activation |
| OQ-55a | B | Before any affected table-owning issue becomes Ready | No ULID storage choice here |
| OQ-55h | B | Before the first affected schema-owning issue becomes Ready | No identity-generation strategy chosen here; the earlier approved answer is applied |
| OQ-55c | B | Ready: each field's table owner | No width chosen here |
| Usage counts for content (observation) | — | — | Content tables do not exist when this issue lands; content owners extend the usage contract with their FKs, without new graph edges |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | After S1-T17's `business_categories`; before any content table that references a category (S2-T08…S2-T11) |
| Additive changes | Four new tables, new policies and resources |
| Backfills | Not applicable — no data |
| Data integrity | Constraints are created with the tables; no constraint is added later against existing rows |
| Environment and configuration | None |
| Cache and configuration refresh | Permission cache refresh for the new permission keys (S1-T02 mechanism) |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Before content references exist, the four tables can be rolled back; afterwards rollback is not destructive by default and needs an operator decision |
| Manual operational verification | Admin with and without permission opens the Taxonomy cluster after deployment |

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
| Architecture references | [catalog-and-taxonomy.md §4.9](../../architecture/catalog-and-taxonomy.md#49-category-taxonomies); [data-model.md — category tables](../../architecture/data-model.md#category-tables); [filament-panels-and-resources.md §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel) |
| Stage plan | [stage-2-catalog.md](../../plans/stage-2-catalog.md) |
| Related issues | [S1-T17](../stage-1/S1-T17-business-and-category-foundation.md), [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S2-T02](S2-T02-translatable-markdown-and-map-fields.md) (prerequisites); [S2-T07](S2-T07-business-profiles.md), [S2-T08](S2-T08-places.md), [S2-T09](S2-T09-experiences.md), [S2-T10](S2-T10-events-and-occurrences.md), [S2-T11](S2-T11-offers.md), [S5-T03](../stage-5/S5-T03-published-catalog-ai-projection.md), [S5-T08](../stage-5/S5-T08-admin-mcp-server.md) (dependents); [S1-T11](../stage-1/S1-T11-business-registration-and-pending-admission.md) (business-category data consumer) |
| Related specifications | [S1-T17](../stage-1/S1-T17-business-and-category-foundation.md); [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md); [`docs/issues/stage-2/S2-T02-translatable-markdown-and-map-fields.md`](S2-T02-translatable-markdown-and-map-fields.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | Decision references and the recorded cycle-prevention mechanism, as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
