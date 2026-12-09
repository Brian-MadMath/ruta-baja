# S2-T05 — Accessibility feature catalog

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S2-T05 |
| Title | Accessibility feature catalog |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-2/S2-T05-accessibility-feature-catalog.md` |
| Stage or milestone | Stage 2 — [Catalog and taxonomy](../../plans/stage-2-catalog.md) |
| Task type | feature |
| Risk tier | Standard |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (Accessibility features resource in the Taxonomy group; verification of assignments). The Business panel consumes the assignment relation later through the catalog resources of S2-T07…S2-T10; no Business-panel resource is created here. Account and PWA: none |
| Affected application areas and layers | Migrations for `accessibility_features` and `accessibility_featurables`; `AccessibilityFeature` model and the assignment pivot model; morph relation on the four allowed featurable models' conventions; assignment and verification actions in the domain layer; `AccessibilityFeature` policy; Admin `AccessibilityFeature` resource with shared builders and a reusable assignment relation-manager building block; factories |

## Objective and context

- **Desired outcome:** an admin-managed catalog of venue accessibility features (grouped mobility, vision, hearing, cognitive, sensory) and a polymorphic assignment relation to Business, Place, Experience and Event exist; businesses can describe the features of records they are allowed to edit, admins verify assignments as a distinct act, any edit to an assignment clears its verification, and nothing ever presents absent or unknown data as accessible. No traveler-sensitive data is stored here and nothing is published.
- **Relevant existing architecture:** [localization-geography-and-accessibility.md §6](../../architecture/localization-geography-and-accessibility.md#6-venue-accessibility); [data-model.md — accessibility_features](../../architecture/data-model.md#accessibility_features) and [accessibility_featurables](../../architecture/data-model.md#accessibility_featurables); [catalog-and-taxonomy.md §4.11](../../architecture/catalog-and-taxonomy.md#411-accessibility-features); [filament-panels-and-resources.md §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel); [privacy-and-security.md](../../architecture/privacy-and-security.md#sensitive-preferences) (traveler needs are separate).
- **Source authority:** [SPEC][spec] L160 (feature catalog and groups), L162 (assignment, statuses, businesses describe and admins verify, any edit clears verification and goes through approval), L312 (venue data separate from traveler needs), L320–326 (resource conventions).
- **Behaviour that must be preserved:** absent data never implies accessibility; "unknown" and absent are both "not known"; venue accessibility stays separate from encrypted traveler needs; verification is never kept on an edited assignment; Stage 2 exposes no publication path.
- **Applicable approved decisions:** P-D13 (single dictionary), P-D31, A-03 (only actions backed by existing services are exposed), A-08 (initial data source OQ-40), B1-F06, B1-F12.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T17](../stage-1/S1-T17-business-and-category-foundation.md), [S2-T02](S2-T02-translatable-markdown-and-map-fields.md) |
| Own stage entry | STAGE-2-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S2-T07](S2-T07-business-profiles.md), [S2-T08](S2-T08-places.md), [S2-T09](S2-T09-experiences.md), [S2-T10](S2-T10-events-and-occurrences.md), [S3-T10](../stage-3/S3-T10-staged-relations-in-approvals.md), [S4-T07](../stage-4/S4-T07-traveler-profiles-and-sensitive-preferences.md), [S4-T08](../stage-4/S4-T08-anonymous-need-statistics.md), [S5-T03](../stage-5/S5-T03-published-catalog-ai-projection.md), [S5-T08](../stage-5/S5-T08-admin-mcp-server.md) |
| Direct Class B decisions | OQ-40, OQ-55a, OQ-55c, OQ-55h |
| Resolution points | OQ-40: "Ready: S1-T11 for business categories; each other taxonomy by its first consumer" (here: the accessibility-feature data source). OQ-55a: "Before **any** affected table-owning issue becomes Ready. S1-T19 does not depend on S1-T01, so S1-T01 is not assumed to come first". OQ-55c: "Ready: each field's table owner" (here `accessibility_features.sort_order`) OQ-55h: "Before the first affected schema-owning issue becomes Ready"; this issue consumes the answer decided before the first affected owner and never selects its own strategy |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-11 (manual accessibility of the Admin resource); VER-02 does not apply (no package migration) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md) (base resources and builders), [S1-T17](../stage-1/S1-T17-business-and-category-foundation.md) (`businesses`, `Business` model and `BusinessContext`) and S2-T02 (translatable fields) must be accepted and integrated in the authorized base; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-40 | No invented seed values; factories support isolated tests but do not establish production data | The production source of the initial accessibility-feature catalog | Recorded decision naming the data source | Only factories are used; no production feature rows, codes or names are invented; the catalog is functional but empty outside tests |
| OQ-55a | Unique, immutable public ULID | Physical ULID representation for `accessibility_features.public_id` | Recorded decision; migration and uniqueness test | No storage type chosen here |
| OQ-55h | Source-defined `bigint` identifiers preserved; internal `id` distinct from the public ULID (OQ-55a); no rule imposed on upstream package migrations without package verification | The application-owned `bigint` identity-generation strategy (`GENERATED ALWAYS` versus `GENERATED BY DEFAULT`) for the `id` columns of the tables this issue creates | The recorded decision; migrations and tests showing the decided strategy on each created table | The issue cannot become Ready before the decision; no strategy is chosen here |
| OQ-55c | Source-defined fixed types not reopened | Width of `accessibility_features.sort_order` | Recorded decision | No integer width chosen here |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - `accessibility_features` with `code` unique, translated `name`/`description`, `group` constrained to the five source groups, optional `icon`, `sort_order`, `is_active`, soft delete.
  - `accessibility_featurables` with the morph allowlist (Business, Place, Experience, Event), `status` constrained to `yes`/`partial`/`no`/`unknown`, translated `notes`, `verified_at`/`verified_by`, and the unique and lookup indexes. The old pivot name is never used.
  - Assignment write actions (attach, change status or notes, detach) that clear verification on every edit, and a separate admin verification action that sets `verified_at`/`verified_by`.
  - Admin Accessibility features resource: list and view pages, create/edit in slide-overs, group and active filters, the three source statistics (total, active, verification coverage), linked-entities relation, and verify-assignment actions.
  - A reusable assignment relation-manager building block (shared builders) that the catalog resource issues mount on their view pages.
  - Display rule: absent and `unknown` are rendered as "not known", never as accessible.
- **Explicitly excluded:**
  - Traveler accessibility needs and `traveler_need_stats` (S4-T07, S4-T08); any storage of sensitive traveler data.
  - Staging assignment changes in `update` payloads for published content (S3-T10) and any publication (Stage 3).
  - Mounting the relation on each catalog resource: Business (S2-T07), Place (S2-T08), Experience (S2-T09), Event (S2-T10).
  - Production feature data (OQ-40).
  - Search projection and AI use of accessibility data (S5-T03).
- **Preserved behaviour:** `BusinessContext` and policies from S1-T17; base resource and builder contracts from S1-T05; translatable field conventions from S2-T02.
- **Expected deliverables:** migrations, models, actions, policy, Admin resource, assignment relation-manager building block, factories and the tests in the acceptance criteria.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze; none expected beyond recording the OQ-40/OQ-55 answers where the gate directs. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | `accessibility_features` is created per the dictionary: unique `code`, translated `name`, optional translated `description`, `group` CHECK over `mobility`/`vision`/`hearing`/`cognitive`/`sensory`, optional `icon`, `sort_order` (width OQ-55c), `is_active`, soft delete, unique `public_id` (OQ-55a) | [SPEC][spec] L160; [DM](../../architecture/data-model.md#accessibility_features) |
| FR-02 | `accessibility_featurables` is created per the dictionary with FK to `accessibility_features` (RESTRICT), `featurable_type` limited to the Business, Place, Experience and Event morph aliases, `status` CHECK over `yes`/`partial`/`no`/`unknown`, translated `notes`, `verified_at`, `verified_by` (FK → users), unique (feature, type, id) and (type, id) index | [SPEC][spec] L162; [DM](../../architecture/data-model.md#accessibility_featurables) |
| FR-03 | Any edit to an assignment — attach, status change, notes change or detach-and-reattach — by any actor clears `verified_at` and `verified_by` in the same write | [SPEC][spec] L162; [LOC §6](../../architecture/localization-geography-and-accessibility.md#6-venue-accessibility) |
| FR-04 | Verification is a distinct admin action that sets `verified_at` and `verified_by` without changing status or notes; it requires an explicit verify permission and is unavailable to business users | [SPEC][spec] L162 |
| FR-05 | A business user can write assignments only for records it owns through `BusinessContext` and only on subjects whose current state permits direct editing (records not yet published); a forged `featurable_id` or `featurable_type` for another business's record or a non-allowlisted type is rejected | [SPEC][spec] L77, L162; [CAT §4.3](../../architecture/catalog-and-taxonomy.md#43-ownership-and-reference-rules) |
| FR-06 | Assignments to published subjects are not written directly; the action refuses them so that S3-T10 can stage them in the `update` payload | [SPEC][spec] L162; [LOC §6](../../architecture/localization-geography-and-accessibility.md#6-venue-accessibility) |
| FR-07 | Absent assignments and `unknown` status are presented as "not known" and never counted or labelled as accessible, in resources and statistics | [LOC §6](../../architecture/localization-geography-and-accessibility.md#6-venue-accessibility) |
| FR-08 | Only admins with permission create, edit, deactivate or delete catalog features; deleting a feature referenced by an assignment is blocked, and deletion is soft so stale IDs in encrypted traveler arrays are tolerated | [SPEC][spec] L160; [DM](../../architecture/data-model.md#accessibility_features) |
| FR-09 | Inactive features remain valid on existing assignments but cannot be selected for new assignments | [CAT §4.9](../../architecture/catalog-and-taxonomy.md#49-category-taxonomies) (inactive-taxonomy rule applied consistently) |
| FR-10 | The Admin Accessibility features resource provides list and view pages with slide-over create/edit, group and active filters, at least one grouping, the statistics total, active and verification coverage computed from authorized scoped aggregates, and the linked-entities relation | [SPEC][spec] L320–326; [FIL §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel) |
| FR-11 | A reusable assignment relation-manager building block is provided through the shared builders, enforcing the parent scope and the assignment policy on every attach, edit, detach and bulk action | [FIL §5](../../architecture/filament-panels-and-resources.md#5-shared-builders), [§7](../../architecture/filament-panels-and-resources.md#7-authorization-in-panels) |
| FR-12 | No traveler need, preference or sensitive data is stored in these tables or shown on these surfaces | [SPEC][spec] L312 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Created here:** `accessibility_features`, then `accessibility_featurables` (FK order).
- **Created by prerequisites and consumed:** `users` (S1-T01, for `verified_by`), `businesses` (S1-T17, morph target).
- **Morph targets created later:** `places`, `experiences`, `events` (S2-T08…S2-T10); the allowlist names them through the morph aliases of S1-T16, and the relation becomes usable for each as its table lands.
- **Unresolved representations:** `public_id` (OQ-55a), `sort_order` width (OQ-55c). Defaults SPEC does not state (`sort_order`, `is_active`) are set at intake from the dictionary's "not specified" entries by gate decision, not invented here.
- No package migration; additive new tables only.

### Models and casts

`AccessibilityFeature` (translatable `name`, `description`; `group` as a backed value; soft deletes) and the assignment pivot model (translatable `notes`; `status` backed value; `verified_at` datetime; `verified_by` relation). The four subject models declare a morph-many relation when their tables exist.

### Relationships

Feature has many assignments; assignment belongs to a feature, morphs to its featurable and belongs to the verifying user. Subjects morph-many assignments. The `featurable_type` allowlist is enforced in the action and by a CHECK over the four aliases.

### Constraints and indexes

`code` unique; `group` CHECK; `public_id` unique; assignment unique (accessibility_feature_id, featurable_type, featurable_id); index (featurable_type, featurable_id); `status` CHECK; FK RESTRICT on the feature; `verified_by` FK → users (deletion behaviour per OQ-51 anonymization, consumed).

### Services and actions

- **Assign/change/detach feature** — actor: admin with permission, or business user for its own unpublished subject; validates allowlisted type, active feature, ownership through `BusinessContext`; one transaction writing the assignment and clearing verification; refuses published subjects (FR-06); no external side effect.
- **Verify assignment** — actor: admin with verify permission; sets `verified_at`/`verified_by`; refuses business users.
- **Feature catalog management** — create, edit, deactivate, soft delete with referenced-deletion guard.

### Authorization and ownership

`AccessibilityFeature` policy with stable keys (S1-T02 conventions): admins by permission; business users read active features only. Assignment writes check the subject's policy plus `BusinessContext`; posted `business_id`, `featurable_id` or `featurable_type` never establish ownership. Direct routes and Livewire requests are authorized independently of navigation.

### Filament resources and UI behaviour

Admin `AccessibilityFeature` resource on `AdminResource`, Taxonomy group: list and view pages, slide-over create/edit, text badges for group and active state, filters group and active, three stats (total, active, verification coverage), linked-entities relation, verify actions on assignment rows, no bulk verify unless authorized per record. The assignment relation-manager building block is mounted by later resources. Exact component APIs are established from installed Filament 5 at intake.

### Events and jobs

Not applicable — no outbox event; accessibility changes on published content are staged later by S3-T10.

### External integrations

Not applicable — no external service.

### Cache and consistency

Verification coverage statistics are computed from scoped aggregates; no cache is introduced. Verification clearing happens in the same transaction as the edit.

### Privacy and security

Venue accessibility is public-listing data and unencrypted; it is never mixed with traveler needs, which are encrypted and owned by S4-T07. `verified_by` is a user reference subject to OQ-51 anonymization rules. Notes are moderated business text; no traveler data is recorded.

### Accessibility

The Admin resource meets the WCAG 2.2 AA target checks (VER-11): labelled fields, text badges rather than colour, keyboard-operable slide-overs with focus return, reflow on mobile, "not known" rendered as text.

### Localization and formatting

`name`, `description` and `notes` are translated (`es`/`en`/`fr`) with the S1-T16 fallback; group and status labels are translated UI strings.

## Ordered implementation tasks

1. Confirm at intake that OQ-40, OQ-55a and OQ-55c are decided and that S1-T05, S1-T17 and S2-T02 are integrated.
2. Create both migrations with constraints and indexes (FR-01, FR-02).
3. Implement models, casts and morph relations (FR-02, FR-12).
4. Implement the assignment and verification actions with verification clearing and the published-subject refusal (FR-03…FR-06, FR-09).
5. Implement the policy and catalog management guards (FR-05, FR-08).
6. Build the Admin resource and the assignment relation-manager building block (FR-07, FR-10, FR-11).
7. Add factories and the PostgreSQL, feature, Filament and manual accessibility verification in the acceptance criteria.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Both tables match the dictionary column by column, including CHECKs, FKs and indexes, and no table uses the old pivot name; schema inspection shows each application-owned `id` uses the identity generation decided under OQ-55h | Automated (PHP 8.3, SQLite in-memory): migration review. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and inspect the definitions (`\d+`, `pg_constraint`, `pg_indexes`); inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; expected: every column, nullability, default, CHECK, FK and index matches data-model.md (and each application-owned identity column matches the OQ-55h decision record where the criterion names it); each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; evidence: redacted schema listing, redacted psql transcript | Schema listing compared with data-model.md; identity-column definition with the OQ-55h decision reference; operator-recorded redacted schema listing, redacted psql transcript | FR-01, FR-02; OQ-55h |
| AC-02 | A duplicate `code`, an invalid `group`, an invalid `status`, a non-allowlisted `featurable_type` or a duplicate (feature, type, id) assignment is rejected by the database | Automated (PHP 8.3, SQLite in-memory): constraint test (PostgreSQL-only parts skip on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a transaction that is rolled back, insert the duplicate rows the criterion describes; inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; expected: the second row fails with a unique violation (SQLSTATE 23505) naming the expected constraint; each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; evidence: redacted psql transcript with the error, redacted psql transcript | Test output per violation; operator-recorded redacted psql transcript with the error, redacted psql transcript | FR-01, FR-02 |
| AC-03 | After an admin verifies an assignment, a status change, notes change or re-attach by a business user or another admin leaves `verified_at` and `verified_by` null | Domain workflow test | Test output showing values before and after | FR-03 |
| AC-04 | Verification sets both columns without altering status or notes; a business user attempting verification is denied, including through a direct Livewire request | Feature and Livewire tests | Test output | FR-04 |
| AC-05 | Business A's user cannot attach, change or detach an assignment on Business B's subject using a forged `featurable_id`, nor on a non-allowlisted type; nothing is written | Feature tests with two factory businesses | Test output and row counts | FR-05 |
| AC-06 | A write to an assignment of a published subject is refused without changing the live assignment | Domain workflow test with a factory subject in `published` state | Test output | FR-06 |
| AC-07 | A subject with no assignment and a subject with `unknown` status are both shown as "not known", and neither counts towards accessible totals in statistics | Filament test and statistic assertion | Test output | FR-07 |
| AC-08 | Deleting a feature referenced by an assignment fails; an unreferenced feature can be soft deleted; business users cannot manage the catalog | Automated (PHP 8.3, SQLite in-memory): FK test (PostgreSQL-only parts skip on SQLite); policy feature test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, delete the referenced and unreferenced rows the criterion describes; expected: the referenced delete fails with a foreign-key violation (SQLSTATE 23503) or cascades exactly as stated, and the unreferenced delete succeeds; evidence: redacted psql transcript and before/after row counts | Test output; operator-recorded redacted psql transcript and before/after row counts | FR-08 |
| AC-09 | An inactive feature stays on existing assignments but cannot be selected for a new one, through the form or a forged request | Feature test | Test output | FR-09 |
| AC-10 | The Admin resource lists, views, creates and edits features in slide-overs, filters by group and active, and shows total, active and verification-coverage stats from scoped aggregates | Filament/Livewire tests | Test output | FR-10 |
| AC-11 | Through the relation-manager building block, attach, edit, detach and bulk actions are each authorized per record and confined to the parent scope; a hidden action invoked directly is denied | Filament/Livewire tests mounting the block on a factory Business view | Test output | FR-11 |
| AC-12 | No column or surface in this issue stores or shows traveler needs or preferences | Schema and resource review | Review note listing fields | FR-12 |
| AC-13 | Keyboard navigation, screen reader labels, focus trapping and return on slide-overs, contrast and reflow pass on the Admin resource pages | Manual accessibility verification | Per-surface checklist results | FR-07, FR-10; VER-11 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Display rule mapping absent/`unknown` to "not known" (AC-07) |
| Architecture tests | yes | The resource extends `AdminResource` and calls actions; models do not read the panel (supports AC-10, AC-11) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Ownership, verification permission, inactive selection, catalog permissions (AC-04, AC-05, AC-08, AC-09) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Constraints, FKs, unique assignment and CHECKs on real PostgreSQL by the operator (AC-01, AC-02, AC-08) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour introduced |
| Filament / Livewire | yes | Resource behaviour, statistics, relation-manager authorization, direct Livewire calls (AC-04, AC-07, AC-10, AC-11) |
| Concurrency | no | Each assignment write is a single-row transaction; no shared-version contract here (staged changes are S3-T10's) |
| External integration fakes | no | No external service |
| Authorized sandbox | no | No external service |
| Other manual verification | yes | Schema/surface review for traveler data (AC-12) |
| Accessibility | yes | VER-11 manual checks on the Admin resource (AC-13) |
| Dependency acceptance | no | No new package |
| Filament Blueprint | required | The issue creates an Admin resource and a reusable relation-manager building block; Blueprint read-only planning after the scope freeze, or an explicitly approved alternative under P-D25. Large UI work under P-D49: a separate read-only Blueprint prompt |
| Security audit | not required | Standard tier; ownership enforcement is proven by AC-05 and AC-11, and the business-facing surfaces that mount the block are audited with their High-risk owners (S2-T07…S2-T10) |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-40 | B | Ready: S1-T11 for business categories; each other taxonomy by its first consumer | Factories only; no production feature data invented |
| OQ-55a | B | Before any affected table-owning issue becomes Ready | No ULID storage choice here |
| OQ-55h | B | Before the first affected schema-owning issue becomes Ready | No identity-generation strategy chosen here; the earlier approved answer is applied |
| OQ-55c | B | Ready: each field's table owner | No width chosen here |
| OQ-51 (related; not a blocker of this issue) | B | Ready: S1-T14 (first affected) | `verified_by` follows the decided anonymization rule |
| RISK-10 | — | — | Direct decisions tracked to this issue's Ready |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | After `users` and `businesses`; `accessibility_features` before `accessibility_featurables`; independent of the Place/Experience/Event tables, which reference the allowlist by alias |
| Additive changes | New tables only |
| Backfills | Not applicable — no existing data; production feature data only after OQ-40 |
| Data integrity | Constraints created with the tables; no constraint added later against existing rows |
| Environment and configuration | Not applicable |
| Cache and configuration refresh | Permission cache refresh for new permission keys (S1-T02 mechanism) |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Before any assignment exists the migrations can be rolled back; afterwards rollback is non-destructive by default and needs an operator decision |
| Manual operational verification | Confirm the Admin resource renders and the verify action is restricted after deployment |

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
| Architecture references | [localization-geography-and-accessibility.md §6](../../architecture/localization-geography-and-accessibility.md#6-venue-accessibility); [data-model.md](../../architecture/data-model.md#accessibility_featurables); [filament-panels-and-resources.md §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel) |
| Stage plan | [stage-2-catalog.md](../../plans/stage-2-catalog.md) |
| Related issues | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T17](../stage-1/S1-T17-business-and-category-foundation.md), [S2-T02](S2-T02-translatable-markdown-and-map-fields.md) (prerequisites); [S2-T07](S2-T07-business-profiles.md), [S2-T08](S2-T08-places.md), [S2-T09](S2-T09-experiences.md), [S2-T10](S2-T10-events-and-occurrences.md), [S3-T10](../stage-3/S3-T10-staged-relations-in-approvals.md), [S4-T07](../stage-4/S4-T07-traveler-profiles-and-sensitive-preferences.md), [S4-T08](../stage-4/S4-T08-anonymous-need-statistics.md), [S5-T03](../stage-5/S5-T03-published-catalog-ai-projection.md), [S5-T08](../stage-5/S5-T08-admin-mcp-server.md) (dependents) |
| Related specifications | [S1-T17](../stage-1/S1-T17-business-and-category-foundation.md); [`docs/issues/stage-3/S3-T10-staged-relations-in-approvals.md`](../stage-3/S3-T10-staged-relations-in-approvals.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None expected, as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
