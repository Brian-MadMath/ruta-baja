# S2-T04 — Tag dictionary

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S2-T04 |
| Title | Tag dictionary |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-2/S2-T04-tag-dictionary.md` |
| Stage or milestone | Stage 2 — [Catalog and taxonomy](../../plans/stage-2-catalog.md) |
| Task type | feature |
| Risk tier | Standard |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (Taxonomy cluster: Tags resource managing the dictionary). Business: no tag resource; business users select existing tags in content forms owned by S2-T08…S2-T11 through the selection rule delivered here. Account: no surface here; curated traveler `interest` and `diet` tags are consumed by S4-T07 |
| Affected application areas and layers | Acceptance and configuration of `spatie/laravel-tags` and `filament/spatie-laravel-tags-plugin`; any application migration needed for the source constraints over the package tables (decided by VER-02 review); the tag-type allowlist; the server-side existing-tag selection rule; the Admin Tags resource on `AdminResource`; tag policy; PostgreSQL, policy and Filament/Livewire tests |

## Objective and context

- **Desired outcome:** an admin-managed, translated tag dictionary exists with exactly the six source-defined types, unique normalized (type, slug) and a composite unique pivot; admins manage tags through an accessible Tags resource; every write path that attaches tags to content accepts only existing tag IDs of a type allowed for that use, rejecting new IDs, free text and invalid types server-side; and `diet` tags hold only lifestyle choices, never medical or religious diets.
- **Relevant existing architecture:** [catalog-and-taxonomy.md §4.10](../../architecture/catalog-and-taxonomy.md#410-tags); [data-model.md — tags and taggables](../../architecture/data-model.md#tags-and-taggables); [privacy-and-security.md — sensitive preferences](../../architecture/privacy-and-security.md#sensitive-preferences); [filament-panels-and-resources.md §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel); [dependencies-and-compatibility.md §4.1](../../development/dependencies-and-compatibility.md#41-selected-packages).
- **Source authority:** [SPEC][spec] L156 (upstream Spatie tables with translated name/slug, type and order; unique normalized type/slug; composite unique pivot; six types; lifestyle-only `diet`; businesses select existing tags only; server rejects new IDs, free text and invalid types; travelers use curated non-sensitive interest and diet tags), L214 (sensitive diets as encrypted traveler data), L99–101 and L316 (resource conventions), L326 (tags: type and active filters; total, active, usage stats; usage records).
- **Behaviour that must be preserved:** businesses never create tags; sensitive diets (celiac, allergies, halal, kosher and the rest of OQ-11f's list) are never tags; tag changes on published content are staged in the approval payload later (S3-T10), never applied directly by this issue; no production tag data is invented.
- **Applicable approved decisions:** P-D13, B1-F06; A-03 (no premature publication paths).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T16](../stage-1/S1-T16-domain-value-types-and-model-conventions.md), [S2-T02](S2-T02-translatable-markdown-and-map-fields.md) |
| Own stage entry | STAGE-2-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S2-T08](S2-T08-places.md), [S2-T09](S2-T09-experiences.md), [S2-T10](S2-T10-events-and-occurrences.md), [S2-T11](S2-T11-offers.md), [S3-T10](../stage-3/S3-T10-staged-relations-in-approvals.md), [S4-T07](../stage-4/S4-T07-traveler-profiles-and-sensitive-preferences.md), [S5-T03](../stage-5/S5-T03-published-catalog-ai-projection.md), [S5-T08](../stage-5/S5-T08-admin-mcp-server.md) |
| Direct Class B decisions | OQ-63 — tag active state and deletion (Class B; added by P-D43) |
| Resolution points | OQ-63: "Before S2-T04 becomes Ready for the affected implementation", with package discovery and upstream migration inspection at intake |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-01 (acceptance of `spatie/laravel-tags` and `filament/spatie-laravel-tags-plugin`); VER-02 (upstream tag migrations reviewed against the dictionary, including whether the source constraints need an application migration); VER-11 (manual accessibility of the Tags resource) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL verification environment for the manual checks |
| Prerequisite changes present in the authorized base | S1-T05 (base resources, shared builders, stat contract), S1-T16 (translatable foundation, morph alias convention) and S2-T02 (translatable fields) must be accepted and integrated in the authorized base; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Acceptance of `spatie/laravel-tags` and `filament/spatie-laravel-tags-plugin` (first owner of both), including review of their upstream migrations (VER-02).
  - The source constraints over the package persistence: unique normalized (type, slug) and a composite unique pivot (tag, taggable type, taggable id); if the upstream schema lacks them, an additive application migration adds them, as determined by the VER-02 review.
  - The type allowlist `interest`, `amenity`, `audience`, `cuisine`, `activity`, `diet`, enforced at the action boundary and, where practical, at the database.
  - The lifestyle-only rule for `diet`: the source-listed lifestyle choices (vegetarian, vegan, pescatarian, no seafood) are the diet tags; a medical or religious diet is never created as a tag. Whether the source list is exhaustive is confirmed at intake.
  - A reusable server-side existing-tag selection rule for content write paths: accepts only existing tag IDs of the types allowed for that field, and rejects unknown or forged IDs, free text and tags of other types.
  - Taggable morph types limited to allowlisted aliases (S1-T16 convention).
  - An Admin Tags resource in the Taxonomy cluster: list and view pages, slide-over create and edit with translated name and slug, type and order; type filter, and an active filter only as the OQ-63 decision determines; grouping by type; three scoped stats (total, active — represented only as the OQ-63 decision determines — and usage); usage-records relation manager; CRUD restricted to allowed types.
  - A tag policy: admins manage by permission; business and traveler users can only read tags for selection.
- **Explicitly excluded:**
  - Tag selection fields inside content forms (S2-T08…S2-T11 compose the rule delivered here); staged tag changes on published content (S3-T10).
  - Traveler tag preferences and sensitive diets (S4-T07; sensitive diets are encrypted traveler data, OQ-11f).
  - Unapproved production tag data or seeders (authorized admin creation remains in scope); categories (S2-T03); accessibility features (S2-T05).
- **Preserved behaviour:** the translatable foundation of S1-T16 and the fields of S2-T02; base resource scope of S1-T05.
- **Expected deliverables:** package acceptance records, any constraint migration, the allowlist and selection rule, the Tags resource and policy, tests, manual accessibility results.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze; expected only the compatibility register and the VER-02 review record. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | `spatie/laravel-tags` and `filament/spatie-laravel-tags-plugin` pass the acceptance procedure, and their upstream migrations are reviewed against the dictionary before use | [DEP §6](../../development/dependencies-and-compatibility.md#6-acceptance-procedure); VER-01, VER-02 |
| FR-02 | Tags have translated name and slug, a type and an order; (type, normalized slug) is unique, and the pivot is unique per (tag, taggable type, taggable id), enforced by the database | [SPEC][spec] L156 |
| FR-03 | A tag's type is one of `interest`, `amenity`, `audience`, `cuisine`, `activity`, `diet`; any other type is rejected on create and update | [SPEC][spec] L156 |
| FR-04 | `diet` tags represent lifestyle choices only; creating a medical or religious diet (for example celiac, an allergy, halal or kosher) as a tag is rejected | [SPEC][spec] L156, L214; [PRV — sensitive preferences](../../architecture/privacy-and-security.md#sensitive-preferences) |
| FR-05 | Only admins with the tag permission can create, edit, reorder or delete tags; business and traveler users can never create a tag through any path | [SPEC][spec] L156 |
| FR-06 | The selection rule accepts only existing tag IDs of the types allowed for the target field; unknown or forged IDs, free-text values and tags of a disallowed type are rejected server-side and nothing is attached | [SPEC][spec] L156 |
| FR-07 | Taggable morph types are limited to the allowlisted aliases; attaching a tag to an unmapped model fails | [SPEC][spec] L170, L226; [DM §3.5](../../architecture/data-model.md#35-morph-aliases) |
| FR-08 | The Admin Tags resource provides list and view pages, slide-over create and edit with translated fields, type filtering and grouping, three scoped stats (total, active — represented only as the OQ-63 decision determines — and usage) and a usage-records relation manager | [SPEC][spec] L99–101, L316, L325; [FIL §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel) |
| FR-09 | Direct routes, Livewire requests and bulk actions on the Tags resource are authorized per record; hidden navigation never grants access | [FIL §7](../../architecture/filament-panels-and-resources.md#7-authorization-in-panels) |
| FR-10 | Deleting a tag removes no content row; the behaviour for a tag in use (for example blocked deletion or transactional detachment) follows the OQ-63 decision and is tested; neither option is chosen here | [SPEC][spec] L156 (composite pivot); [CAT §4.10](../../architecture/catalog-and-taxonomy.md#410-tags) |
| FR-11 | Tag rows are created only through the authorized admin management path (FR-05) or an approved initial-data route; no migration or seeder writes unapproved production tag data, factories are used only in tests, and no business-side or other unauthorized path creates tags | [CAT §4.9](../../architecture/catalog-and-taxonomy.md#49-category-taxonomies) (no invented seed data); [SPEC][spec] L156 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Package-owned:** the upstream `tags` and `taggables` tables (names as the installed version defines them), installed through the package's migrations after VER-02 review.
- **Additive application migration (only if VER-02 shows it is needed):** unique normalized (type, slug), composite unique pivot, and a CHECK or equivalent on the six types.
- **Consumed only:** none. Content taggables are added by S2-T08…S2-T11.
- **Deferred:** traveler tag usage (S4-T07); staged tag membership (S3-T10).
- **OQ-63 — active state and deletion.** SPEC's resource matrix gives tags an "active" filter and stat, but the source schema (L156) lists no active flag. Unresolved under OQ-63: whether and how the selected package represents active/inactive tags; how permitted tag selection excludes disallowed or inactive tags; what happens when an admin attempts to delete an in-use tag; whether package extensions or schema changes are required. Invariant: authorized admin management, businesses selecting only existing permitted tags, server-side rejection of forged IDs and invalid types, source tag-type boundaries, sensitive preferences never stored as lifestyle tags, and no catalog content deleted by a tag deletion. Required evidence: the recorded OQ-63 decision, informed by package discovery and the VER-02 upstream migration review at intake. Boundary pending the decision: no active column, pivot or competing dictionary is added, and neither blocked deletion nor transactional detachment is chosen here.

### Models and casts

The package's tag model (or an application subclass, per installed-version review) with translated name and slug and the type allowlist; content models later use the package's taggable behaviour.

### Relationships

Tag ↔ taggable models through the polymorphic pivot, restricted to allowlisted morph aliases.

### Constraints and indexes

Unique (type, normalized slug); unique pivot (tag, taggable type, taggable id); type allowlist. Index choices beyond these follow the upstream schema.

### Services and actions

- Admin create, update, reorder and delete tag actions: policy check, translated-field validation, type allowlist, lifestyle-only `diet` validation; one transaction each.
- The selection rule (validation used by every content action that writes tags): resolves IDs server-side, checks existence and allowed type, and rejects anything else before any attach.

### Authorization and ownership

Admin-only dictionary management by explicit permission; read-only selection for business and traveler users. Policies never read the current panel. Bulk actions authorize each record.

### Filament resources and UI behaviour

- Admin Tags resource on `AdminResource` with shared builders: list and view pages; slide-over create/edit with translated name/slug (S2-T02 tabs), type select limited to the allowlist, order; type filter and grouping; stats total, active (only as the OQ-63 decision determines) and usage; usage-records relation manager; text badges.
- Presentation details (visible columns, search fields, sort keys, stat wording) are recorded at the scope freeze. Component APIs are verified against installed versions.

### Events and jobs

Not applicable — tag dictionary changes emit no outbox event. Later projection consumers (S5-T03) read tags when they exist.

### External integrations

Not applicable — no external service.

### Cache and consistency

Not applicable — no cache.

### Privacy and security

- The dictionary contains only non-sensitive descriptors; sensitive diets are never representable as tags, so they can never appear in public collections, indexes or analytics through tagging.
- Server-side rejection of forged or free-text tags prevents businesses from creating vocabulary or attaching hidden labels.

### Accessibility

VER-11 manual checks on the Tags resource: keyboard operation of filters, slide-over and relation manager; screen-reader labels for translated fields and type select; text badges; long translated names on mobile widths.

### Localization and formatting

Name and slug translated in `es`/`en`/`fr`; slug normalization applies per language as the installed package defines, verified at intake.

## Ordered implementation tasks

1. Confirm at intake that S1-T05, S1-T16 and S2-T02 are integrated.
2. Accept both tag packages; review their migrations (FR-01) and determine whether a constraint migration is needed, and provide the package discovery and upstream migration evidence the OQ-63 decision requires; any schema change needs that decision.
3. Install the package schema and any approved constraint migration (FR-02, FR-03, FR-07).
4. Implement the type allowlist, lifestyle-only diet validation and admin actions (FR-03…FR-05, FR-10, FR-11).
5. Implement the reusable selection rule (FR-06).
6. Build the Tags resource and policy (FR-08, FR-09).
7. Add PostgreSQL, policy, selection and Filament/Livewire tests; perform manual accessibility checks.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Both packages have resolution, review and audit evidence, and a recorded review of upstream migrations against the dictionary | Dependency acceptance review | Register entries; migration review record | FR-01; VER-01, VER-02 |
| AC-02 | Inserting two tags with the same type and normalized slug fails at the database; the same slug under two different types succeeds; attaching the same tag twice to the same record fails | Automated (PHP 8.3, SQLite in-memory): constraint test (PostgreSQL-only parts skip on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a transaction that is rolled back, insert the duplicate rows the criterion describes; expected: the second row fails with a unique violation (SQLSTATE 23505) naming the expected constraint; evidence: redacted psql transcript with the error | Test output; operator-recorded redacted psql transcript with the error | FR-02 |
| AC-03 | Creating or updating a tag with type `location` (or any type outside the six) is rejected and nothing is saved | Feature test through the admin action | Test output | FR-03 |
| AC-04 | Creating a `diet` tag for celiac, an allergy, halal or kosher is rejected; creating a lifestyle diet tag such as vegan succeeds | Feature test | Test output | FR-04 |
| AC-05 | A business user and a traveler cannot create, edit or delete a tag through any route, Livewire request or action; an admin without the permission is denied; an admin with it succeeds | Feature and Livewire authorization tests | Test output | FR-05, FR-09 |
| AC-06 | Through the selection rule, a non-existent tag ID, an ID copied from a tag of a disallowed type and a free-text value are each rejected and nothing is attached; existing allowed tags are accepted | Feature tests calling the rule from a fixture action | Test output with pivot-row assertions | FR-06 |
| AC-07 | Attaching a tag to a model without an allowlisted morph alias fails | Feature test | Test output | FR-07 |
| AC-08 | The Tags resource shows list and view pages, slide-over create/edit with translated fields, a type filter and grouping, stats whose counts match scoped queries on factory data, and usage records | Filament/Livewire tests | Test output | FR-08 |
| AC-09 | A bulk delete including a record the admin may not modify processes none of the unauthorized records; hidden navigation does not prevent the direct-URL authorization check from denying access | Filament bulk-action and direct-route tests | Test output | FR-09 |
| AC-10 | Deleting an in-use tag follows the OQ-63 decision and never deletes a content row | Feature test | Test output with row-count assertions | FR-10 |
| AC-11 | An authorized admin can create, edit and (subject to OQ-63) delete a tag through the Tags resource; a business user's attempt to create a tag by free text, a forged ID, a direct route or a Livewire request is refused and writes no row; no migration or seeder contains unapproved production tag data, and factories are referenced only from tests | Feature and Livewire tests; repository search of migrations, seeders and factories | Test output; row-count assertions; search result | FR-05, FR-11 |
| AC-12 | Manual keyboard, screen-reader, focus and contrast checks pass on the Tags resource list, filters, slide-over and relation manager | Manual accessibility verification | Per-check results | FR-08; VER-11 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Validation depends on database lookups; covered by feature tests |
| Architecture tests | yes | Tags resource extends `AdminResource`; policy does not read the panel (S0-T06 suite applied to new classes) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Type allowlist, diet rule, selection rule, morph aliases, deletion behaviour and authorization (AC-03…AC-07, AC-10, AC-11) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Unique (type, slug) and pivot constraints on real PostgreSQL by the operator (AC-02) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour beyond S1-T02's permission cache |
| Filament / Livewire | yes | Tags resource, filters, stats, relation manager, bulk actions and Livewire authorization (AC-05, AC-08, AC-09) |
| Concurrency | no | Concurrent duplicate creation is resolved by the unique constraints proved in AC-02 |
| External integration fakes | no | No external service |
| Authorized sandbox | no | No external service |
| Other manual verification | yes | VER-11 accessibility (AC-12) and the migration/seeder review for unapproved production tag data (AC-11) |
| Accessibility | yes | VER-11 on the Tags resource |
| Dependency acceptance | yes | Both tag packages, with VER-02 migration review (AC-01) |
| Filament Blueprint | required | New Admin resource with filters, stats, relation manager and actions; read-only Blueprint planning after the scope freeze, or an explicitly approved alternative under P-D25 if Blueprint cannot run. Large UI work under P-D49: a separate read-only Blueprint prompt |
| Security audit | not required | Standard tier and admin-only management; server-side rejection is proved by AC-05 and AC-06, and S7-T01 reviews authorization release-wide |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-11f (related; owned by S4-T07; not a blocker of this issue) | B | Ready: S4-T07 | Sensitive diets are never tags here, whatever the final code list |
| OQ-63 | B | Before S2-T04 becomes Ready for the affected implementation | Active-state representation and in-use deletion follow the decision; no column, pivot or deletion mechanism chosen here |
| VER-02 | — | This issue's intake | Upstream schema reviewed; constraint migration and the evidence OQ-63 requires recorded |

Remaining assumptions: None. OQ-63 is this issue's direct Class B decision; an unresolved direct Class B decision component that the register assigns to an issue blocks its readiness until its resolution point. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Package migrations, then any approved constraint migration; before content owners attach tags (S2-T08…S2-T11) |
| Additive changes | New package tables and constraints only |
| Backfills | Not applicable — no data |
| Data integrity | Constraints exist before any tag row is written |
| Environment and configuration | Package configuration only; no secret |
| Cache and configuration refresh | Permission cache refresh for new keys (S1-T02 mechanism); frontend assets rebuilt if the plugin ships assets |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Before content attaches tags, the package tables can be rolled back; afterwards rollback is not destructive by default and needs an operator decision |
| Manual operational verification | Admin with and without permission opens the Tags resource after deployment |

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
| Architecture references | [catalog-and-taxonomy.md §4.10](../../architecture/catalog-and-taxonomy.md#410-tags); [data-model.md — tags and taggables](../../architecture/data-model.md#tags-and-taggables); [privacy-and-security.md](../../architecture/privacy-and-security.md#sensitive-preferences) |
| Stage plan | [stage-2-catalog.md](../../plans/stage-2-catalog.md) |
| Related issues | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T16](../stage-1/S1-T16-domain-value-types-and-model-conventions.md), [S2-T02](S2-T02-translatable-markdown-and-map-fields.md) (prerequisites); [S2-T08](S2-T08-places.md), [S2-T09](S2-T09-experiences.md), [S2-T10](S2-T10-events-and-occurrences.md), [S2-T11](S2-T11-offers.md), [S3-T10](../stage-3/S3-T10-staged-relations-in-approvals.md), [S4-T07](../stage-4/S4-T07-traveler-profiles-and-sensitive-preferences.md), [S5-T03](../stage-5/S5-T03-published-catalog-ai-projection.md), [S5-T08](../stage-5/S5-T08-admin-mcp-server.md) (dependents) |
| Related specifications | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md); [S1-T16](../stage-1/S1-T16-domain-value-types-and-model-conventions.md); [`docs/issues/stage-2/S2-T02-translatable-markdown-and-map-fields.md`](S2-T02-translatable-markdown-and-map-fields.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | Compatibility register entries; VER-02 review record, as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
