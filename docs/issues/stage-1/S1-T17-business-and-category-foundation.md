# S1-T17 — Business and category foundation

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S1-T17 |
| Title | Business and category foundation |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-1/S1-T17-business-and-category-foundation.md` |
| Stage or milestone | Stage 1 — [Identity and authorization](../../plans/stage-1-identity.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None directly: no resource or page is created. `BusinessContext` and the policies are consumed by the Business panel (S1-T04 admission, S1-T05 scoping, S1-T11 registration, S2-T07 profiles) and the Admin panel (S2-T03 category management, S2-T07 business resources) |
| Affected application areas and layers | Migrations for `businesses` and `business_categories`; `Business` and `BusinessCategory` models with casts, translatable fields, slugs and admission state classes; `BusinessContext` (Domain/Support layer); `Business` and `BusinessCategory` policies; category integrity validation in the domain layer; factories for isolated tests |

## Objective and context

- **Desired outcome:** the complete initial, source-defined `businesses` and `business_categories` schemas exist with every constraint and index; one business login owns exactly one business; category hierarchies reject self-parenting and cycles and cannot be deleted while referenced; the admission status values exist with only their source-defined transitions modelled (none executable before their owning issues); `BusinessContext` resolves the business from the authenticated user only; and canonical policies exist for both models. Later issues build behaviour on this foundation without re-creating or splitting the schema.
- **Relevant existing architecture:** [data-model.md — businesses](../../architecture/data-model.md#businesses) and [category tables](../../architecture/data-model.md#category-tables); [catalog-and-taxonomy.md §4.1](../../architecture/catalog-and-taxonomy.md#41-businesses-and-business-profiles), [§4.9](../../architecture/catalog-and-taxonomy.md#49-category-taxonomies); [moderation-and-publication.md — business admission lifecycle](../../architecture/moderation-and-publication.md#business-admission-lifecycle) and [profile publication](../../architecture/moderation-and-publication.md#business-profile-publication); [identity-and-authorization.md §5](../../architecture/identity-and-authorization.md#5-business-registration-vs-admission-vs-publication), [§6](../../architecture/identity-and-authorization.md#6-ownership-and-authorization-rules).
- **Source authority:** [SPEC][spec] L77 (`BusinessContext`), L109 (`businesses`), L154 (category tables), L168 (separate admission status and publication state; Spatie state transitions), L105 (column conventions, referential deletion).
- **Behaviour that must be preserved:** one login, one business (`user_id` unique); `summary` and `description` are NOT NULL and never made nullable, with no invented default content; admission status and profile publication are separate; a posted `business_id` is never trusted; business-category integrity is never deferred to Stage 2; no destinations table exists.
- **Applicable approved decisions:** P-D13 (data-model is the sole dictionary), P-D14 (Stage 1 business and category foundation, complete schema), A-08 (initial taxonomy data, OQ-40), B1-F06, B1-F12.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T01](S1-T01-user-identity.md), [S1-T02](S1-T02-roles-permissions-and-shield.md), [S1-T16](S1-T16-domain-value-types-and-model-conventions.md) |
| Own stage entry | STAGE-1-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S1-T04](S1-T04-panel-providers-and-admission.md), [S1-T05](S1-T05-base-resources-and-shared-builders.md), [S1-T11](S1-T11-business-registration-and-pending-admission.md), [S1-T18](S1-T18-approval-request-schema-and-signup-contract.md), [S2-T03](../stage-2/S2-T03-category-taxonomies.md), [S2-T05](../stage-2/S2-T05-accessibility-feature-catalog.md), [S2-T06](../stage-2/S2-T06-catalog-content-foundation.md), [S2-T07](../stage-2/S2-T07-business-profiles.md), [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S3-T08](../stage-3/S3-T08-media-library-and-image-processing.md) |
| Direct Class B decisions | OQ-55h (application-owned `bigint` identity generation); OQ-08, OQ-11j, OQ-39, OQ-55a, OQ-55c, OQ-55d |
| Resolution points | OQ-08: "Ready: S1-T17 (first affected)". OQ-11j: "Ready: S1-T17 (first affected)". OQ-39: "Ready: S1-T17 (first affected)". OQ-55a: "Before **any** affected table-owning issue becomes Ready". OQ-55c: "Ready: each field's table owner" (here `business_categories.sort_order`). OQ-55d: "Ready: S1-T17". OQ-55h: "Before the first affected schema-owning issue becomes Ready" (this issue is one of several Stage 1 schema owners with no edge between them, so none is assumed to come first and none waits on S1-T16). |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-02 (upstream migration review for `spatie/laravel-sluggable`, which this issue first accepts, and for any translatable/state package migration touched); VER-01 (package acceptance for `spatie/laravel-sluggable`) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL verification environment for the manual checks |
| Prerequisite changes present in the authorized base | S1-T01 (users), S1-T02 (permission foundation used by the policies) and S1-T16 (value types, model conventions, morph aliases, translatable and state foundations) must be accepted and integrated in the authorized base; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-08 | Admission status and profile publication are separate and coordinated (L109, L168) | The `publication_state` value set and its coordination rule with `status`, so the column can be created with its CHECK | Recorded decision; migration CHECK matching it | The column is not created with guessed values; no coordination rule is implemented or assumed |
| OQ-11j | `icon` and `color` are optional (L154) | Physical representation of `icon` and `color` on `business_categories` | Recorded decision; column types matching it | No representation chosen; both stay nullable |
| OQ-39 | `summary` and `description` NOT NULL; never made nullable; no invented default content | The business address field set (the source's `address fields?`) and how registration plus system-derived values satisfy the NOT NULL columns | Recorded field list; migration and validation matching it | Address columns are not invented; the NOT NULL columns are not relaxed |
| OQ-55a | Unique, immutable public ULID | Physical ULID representation for `businesses.public_id` and `business_categories.public_id` | Recorded decision; migration and uniqueness test | No storage type chosen here |
| OQ-55c | Source-defined fixed types not reopened | Width of `business_categories.sort_order` | Recorded decision | No integer width chosen here |
| OQ-55d | Optional altitude | Representation of `businesses.elevation_m` | Recorded decision | Column remains nullable; no representation chosen here |

A documented dependency is not a satisfied dependency.

**OQ-55h detail.** Invariant: source-defined `bigint` internal identifiers are preserved; internal `id` values stay distinct from public ULIDs (OQ-55a, a separate decision); no explicitly source-defined identifier type is reopened; upstream package migrations are not subjected to the application rule without package verification. Component for this issue: the identity-generation strategy (`GENERATED ALWAYS` versus `GENERATED BY DEFAULT`) applied to `businesses` and `business_categories`. Evidence: [data-model.md §3.1](../../architecture/data-model.md#31-source-abbreviations-and-their-postgresql-meaning) (the `id` abbreviation). Required future evidence: the recorded operator decision before Ready, then migration and catalog evidence that the created tables use it. Boundary: no strategy is chosen here; a later schema owner uses the already approved answer instead of choosing independently; no graph edge to S1-T16 exists or is added.

## Scope

- **Included:**
  - The complete initial `businesses` schema exactly as the dictionary defines it, including every source-defined column, NOT NULL rule, FK, unique and ordinary index and the GiST index on `location`.
  - The complete initial `business_categories` schema, with the self-parent CHECK, cycle rejection and deletion guards (referenced by businesses or child categories).
  - `Business` and `BusinessCategory` models: casts, translatable fields, slug generation and stability, soft deletes, protected attributes, morph alias usage defined by S1-T16.
  - Admission status values `pending`/`approved`/`rejected`/`suspended` modelled with only the source-defined transitions (pending → approved/rejected; approved ↔ suspended); reapplication from `rejected` is not modelled (OQ-59) and no transition is executable from any interface in this issue.
  - `BusinessContext`, resolving the current user's business server-side.
  - Canonical `Business` and `BusinessCategory` policies with stable permission keys (S1-T02 conventions), enforcing own-business access for business users and admin permissions for admins.
  - Acceptance of `spatie/laravel-sluggable` (first owner) under the acceptance procedure.
  - Factories for isolated tests (never production data).
- **Explicitly excluded:**
  - The other four category tables and all category management UI (S2-T03).
  - Business profile behaviour, profile management resources, relation managers and statistics (S2-T07).
  - Admission review actions (approve, reject, suspend, reinstate, reapplication) (S3-T04); business-account closure (OQ-21).
  - Registration (S1-T11); panel admission rules (S1-T04); approval-request schema (S1-T18).
  - Media collections (`logo`, `cover`, `gallery`) and their processing (S3-T08); full-text `search_*` columns (S5-T04).
  - Production category data (OQ-40, first consumer S1-T11).
- **Preserved behaviour:** no destinations table; `DestinationCode` CHECK values in source order (S1-T16); referential deletion convention (RESTRICT by default).
- **Expected deliverables:** migrations, models, state classes, `BusinessContext`, policies, factories, tests listed in the acceptance criteria, compatibility-register entry for `spatie/laravel-sluggable`.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze; expected only the compatibility register entry and, if the decisions are recorded there, references to OQ-08/11j/39/55 answers. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour. No split of business-profile columns between this issue and S2-T07.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | `businesses` is created with the complete source-defined column set, nullability, defaults (`content_version` default 0) and indexes of the dictionary, with address fields per the OQ-39 decision and representations per OQ-08, OQ-55a and OQ-55d | [SPEC][spec] L109; [DM businesses](../../architecture/data-model.md#businesses) |
| FR-02 | `businesses.user_id` is unique and references `users`; a second business for the same user is rejected by the database | [SPEC][spec] L109 |
| FR-03 | `summary` and `description` are NOT NULL translated columns; no default content is generated to satisfy them | [SPEC][spec] L109; OQ-39 invariant |
| FR-04 | `businesses.status` is constrained to `pending`/`approved`/`rejected`/`suspended`, and `publication_state` to the OQ-08 values; the two are separate columns | [SPEC][spec] L109, L168; OQ-08 |
| FR-05 | `business_categories` is created with the complete source-defined columns, slug unique within the table, `sort_order` default 0, `is_active` default true, soft delete and the indexes (parent_id, sort_order) and (is_active) | [SPEC][spec] L154; [DM category tables](../../architecture/data-model.md#category-tables) |
| FR-06 | A category cannot be its own parent (database CHECK) and an update that would create a cycle at any depth is rejected; the mechanism is this issue's implementation decision and is recorded | [SPEC][spec] L154; [CAT §4.9](../../architecture/catalog-and-taxonomy.md#49-category-taxonomies) |
| FR-07 | A business category cannot be deleted (soft or hard) while a business or a child category references it | [SPEC][spec] L154 |
| FR-08 | Admission transitions are modelled only as pending → approved, pending → rejected, approved → suspended and suspended → approved; no rejected → approved transition exists; no transition is exposed by this issue | [SPEC][spec] L168; [MOD admission](../../architecture/moderation-and-publication.md#business-admission-lifecycle); OQ-59 |
| FR-09 | Business slugs are generated through the accepted sluggable package and remain stable once the profile is published; no redirect mechanism is introduced (OQ-10 belongs to S3-T13) | [SPEC][spec] L140; [CAT §4.12](../../architecture/catalog-and-taxonomy.md#412-slugs) |
| FR-10 | `BusinessContext` resolves the business only from the authenticated user; any `business_id` supplied by a form, route parameter or tool is ignored for resolution, and a user without a business resolves to none | [SPEC][spec] L77 |
| FR-11 | The `Business` policy lets a business user act only on their own business and lets admins act only with explicit permissions; the `BusinessCategory` policy gives business users read access only to active categories for selection and gives management only to admins with permission | [IDN §4.2](../../architecture/identity-and-authorization.md#42-roles-and-permissions); [CAT §6](../../architecture/catalog-and-taxonomy.md#6-ownership-and-authorization) |
| FR-12 | Policies and models do not read the current panel; scoping does not depend on hidden UI | [repository-conventions.md §5](../../development/repository-conventions.md#5-models-policies-and-filament-resources) |
| FR-13 | `id` is never used in routes or public payloads; `public_id` is unique and immutable after insert | [DM §9](../../architecture/data-model.md#9-behavioural-rules-and-invariants-schema-level) rule 1 |
| FR-14 | `spatie/laravel-sluggable` passes the acceptance procedure before use, with its version recorded | [DEP §6](../../development/dependencies-and-compatibility.md#6-acceptance-procedure) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Created here:** `businesses` and `business_categories`, complete per the dictionary. `business_categories` migrates before `businesses` (FK).
- **Created by prerequisites:** `users` (S1-T01); permission tables (S1-T02).
- **Consumed only:** `users`.
- **Deferred future columns:** `search_es`/`search_en`/`search_fr` on `businesses` (S5-T04, additive). No other column is deferred.
- **Unresolved representations:** `public_id` (OQ-55a), `sort_order` width (OQ-55c), `elevation_m` (OQ-55d), `icon`/`color` (OQ-11j), address fields (OQ-39), `publication_state` values (OQ-08). Defaults that SPEC does not state (`status`, `publication_state`, `timezone`) are not invented.
- Migrations are additive and run forward on an empty schema; no data migration exists.

### Models and casts

- `Business`: translatable `name`, `summary`, `description`; geography cast for `location` per S1-T16 conventions; `status` and `publication_state` as backed values or state classes; soft deletes; `user_id`, `status`, `publication_state`, `approved_at`, `published_at` and `content_version` guarded against mass assignment from user input.
- `BusinessCategory`: translatable `name`, `description`; soft deletes; `parent`/`children` relations.
- State classes for admission use the state foundation accepted by S1-T16.

### Relationships

`Business` belongs to `User` (one-to-one inverse: `User` has one `Business`) and to `BusinessCategory`; `BusinessCategory` belongs to its parent and has many children and many businesses. `Business` is registered with the morph alias S1-T16 defines (it is an approval, accessibility and media morph target later).

### Constraints and indexes

- `businesses`: unique(public_id), unique(user_id), unique(slug), (status, destination), (business_category_id), GiST(location); CHECK on `status`; CHECK on `publication_state` (OQ-08); `DestinationCode` CHECK; FK `business_category_id` RESTRICT; FK `user_id` per the referential convention.
- `business_categories`: unique(public_id), unique(slug), (parent_id, sort_order), (is_active); CHECK `parent_id <> id`; self-FK RESTRICT; cycle rejection at write time.
- Geography validation (longitude/latitude order and bounds) per S1-T16.

### Services and actions

No user-facing action is created. Domain-level guards: category cycle rejection on create and update; deletion guard on categories. Any later action (registration, admission) uses these guards and `BusinessContext`; none is implemented here.

### Authorization and ownership

`BusinessContext` is the only source of the current business. Policies follow the one-policy-per-model rule with stable keys; business users never reach another business through guessed IDs, and admins act only with granted permissions. Super-admin behaviour is S1-T03's and is not altered.

### Filament resources and UI behaviour

Not applicable — no resource, page or action. Category management UI is S2-T03; business resources are S2-T07.

### Events and jobs

Not applicable — no event or job. `business.approved` and `business.suspended` are produced later by S3-T04.

### External integrations

Not applicable — no external service.

### Cache and consistency

Not applicable — no cache is introduced. Later eligibility (S3-T07) reads `status` and `publication_state` from the database.

### Privacy and security

Public contact fields (`public_email`, `public_phone`, `website_url`, `whatsapp`) are public-listing data consented for publication; nothing here exposes them. `website_url` validation for approved protocols is applied when a form writes it (S1-T11, S2-T07); the column itself is plain text. No owner identity data is copied into `businesses`.

### Accessibility

Not applicable — no user interface.

### Localization and formatting

Translated columns use the `es`/`en`/`fr` content languages and fallback conventions of S1-T16. Spanish requirements at publication are enforced later by publication actions.

## Ordered implementation tasks

1. Confirm at intake that OQ-08, OQ-11j, OQ-39, OQ-55a, OQ-55c and OQ-55d are decided and that S1-T01, S1-T02 and S1-T16 are integrated.
2. Accept `spatie/laravel-sluggable` under the acceptance procedure (FR-14).
3. Create the `business_categories` migration with constraints and indexes, then the `businesses` migration (FR-01…FR-05, FR-13).
4. Implement the models, casts, protected attributes and relations (FR-03, FR-04, FR-09, FR-13).
5. Implement category cycle and deletion guards (FR-06, FR-07).
6. Model the admission states with only the source-defined transitions (FR-08).
7. Implement `BusinessContext` and the two policies (FR-10…FR-12).
8. Add factories and the PostgreSQL, feature and architecture tests in the acceptance criteria.
9. Record package and decision references in the authorized documentation.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The migrated `businesses` and `business_categories` schemas match the dictionary column by column, including nullability, defaults and indexes; schema inspection shows each application-owned `id` uses the identity generation decided under OQ-55h | Automated (PHP 8.3, SQLite in-memory): migration review compared with data-model.md. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and inspect the definitions (`\d+`, `pg_constraint`, `pg_indexes`); expected: every column, nullability, default, CHECK, FK and index matches data-model.md (and each application-owned identity column matches the OQ-55h decision record where the criterion names it); evidence: redacted schema listing | Schema listing and comparison table; identity-column definition with the OQ-55h decision reference; operator-recorded redacted schema listing | FR-01, FR-05; OQ-55h |
| AC-02 | Inserting a second business for the same `user_id` fails with a unique violation | Automated (PHP 8.3, SQLite in-memory): constraint test (PostgreSQL-only parts skip on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a transaction that is rolled back, insert the duplicate rows the criterion describes; expected: the second row fails with a unique violation (SQLSTATE 23505) naming the expected constraint; evidence: redacted psql transcript with the error | Test output showing the violation; operator-recorded redacted psql transcript with the error | FR-02 |
| AC-03 | Inserting or updating a business with null `summary` or `description` fails, and no code path supplies placeholder content | Automated (PHP 8.3, SQLite in-memory): constraint test (PostgreSQL-only parts skip on SQLite); code review. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; expected: each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; evidence: redacted psql transcript | Test output; review note; operator-recorded redacted psql transcript | FR-03 |
| AC-04 | A `status` or `publication_state` value outside the approved sets is rejected by the database | Automated (PHP 8.3, SQLite in-memory): constraint test (PostgreSQL-only parts skip on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; expected: each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; evidence: redacted psql transcript | Test output; operator-recorded redacted psql transcript | FR-04 |
| AC-05 | Setting a category's parent to itself fails at the database; creating an A → B → A or longer cycle through updates is rejected and leaves both rows unchanged | Automated (PHP 8.3, SQLite in-memory): constraint test (PostgreSQL-only parts skip on SQLite); domain workflow test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: attempt the self-parent and cycle-forming updates against the verification database; expected: each is rejected and every parent column is unchanged; evidence: transcript and parent values before/after | Test output for self-parent and multi-level cycles; operator-recorded transcript and parent values before/after | FR-06 |
| AC-06 | Deleting (soft or hard) a category referenced by a business or a child category is rejected; an unreferenced category can be deleted | Automated (PHP 8.3, SQLite in-memory): domain workflow and FK test (PostgreSQL-only parts skip on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, delete the referenced and unreferenced rows the criterion describes; expected: the referenced delete fails with a foreign-key violation (SQLSTATE 23503) or cascades exactly as stated, and the unreferenced delete succeeds; evidence: redacted psql transcript and before/after row counts | Test output for both cases; operator-recorded redacted psql transcript and before/after row counts | FR-07 |
| AC-07 | Only the four source-defined admission transitions are possible on the model; attempting rejected → approved fails; no route, resource or action executes a transition | Unit tests on state transitions; route and resource listing | Test output; listing showing no transition endpoints | FR-08 |
| AC-08 | Business slugs are generated, unique, and unchanged when non-slug fields change after `published_at` is set | Feature test | Test output | FR-09 |
| AC-09 | With Business A's user authenticated, a request carrying Business B's `business_id` resolves `BusinessContext` to Business A; a user without a business resolves to none | Feature test with two factory businesses | Test output | FR-10 |
| AC-10 | Business A's user is denied view, update and delete on Business B through the policy; an admin without the permission is denied; an admin with it is allowed; business users cannot manage categories and cannot select inactive ones | Policy feature tests | Test output per case | FR-11 |
| AC-11 | Architecture tests show policies and models do not reference the current panel | Architecture test | Test output | FR-12 |
| AC-12 | `public_id` is unique and an attempt to change it after insert is rejected; no route binds businesses or categories by `id` | Feature test; route listing | Test output; route list | FR-13 |
| AC-13 | `spatie/laravel-sluggable` has resolution, audit and upstream-migration review evidence recorded before use | Dependency acceptance review | Register entry with evidence | FR-14; VER-01, VER-02 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Admission transition rules (AC-07) |
| Architecture tests | yes | Policies and models never read the panel (AC-11) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | `BusinessContext` resolution, policies, slugs, `public_id` (AC-08…AC-10, AC-12) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Constraints, uniqueness, CHECKs, FKs, cycle and deletion guards, GiST and geography columns on real PostgreSQL by the operator (AC-01…AC-06) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour is introduced; permission caching belongs to S1-T02 |
| Filament / Livewire | no | No Filament surface is created |
| Concurrency | yes | Two concurrent parent updates must not jointly create a cycle; the chosen guard is tested under concurrent transactions (AC-05). Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | no | No external service |
| Authorized sandbox | no | No external service |
| Other manual verification | no | No other manual checks beyond review; the manual PostgreSQL and Redis checks are listed above |
| Accessibility | no | No user interface |
| Dependency acceptance | yes | `spatie/laravel-sluggable` (AC-13) |
| Filament Blueprint | not required | No Filament resource, page, schema, table or action is created; category and business resources are planned by S2-T03 and S2-T07 |
| Security audit | required | High-risk ownership boundary: `BusinessContext` and the `Business`/`BusinessCategory` policies, audited after implementation; the audit does not replace AC-09 and AC-10. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-55h | B | Before the first affected schema-owning issue becomes Ready | No identity-generation strategy chosen; the approved answer is applied to `businesses` and `business_categories` |
| OQ-08 | B | Ready: S1-T17 (first affected) | `publication_state` not created with guessed values |
| OQ-11j | B | Ready: S1-T17 (first affected) | Fields remain optional; no representation chosen |
| OQ-39 | B | Ready: S1-T17 (first affected) | No invented address columns; NOT NULL columns kept |
| OQ-55a | B | Before any affected table-owning issue becomes Ready | No ULID storage choice here |
| OQ-55c | B | Ready: each field's table owner | No width chosen here |
| OQ-55d | B | Ready: S1-T17 | No representation chosen here |
| OQ-40 (related; first consumer S1-T11) | B | Ready: S1-T11 for business categories | Factories only; no production category values invented |
| OQ-59, OQ-21 (related; not blockers of this issue) | B | OQ-59: "Ready: S3-T04 (first affected)"; OQ-21: "Resolved or explicitly deferred before S3-T04 becomes Ready" | No reapplication or closure transition modelled |
| RISK-01 | — | — | Early Stage 1 decisions resolved before Ready; no temporary mechanism |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | After `users` (S1-T01) and the permission tables (S1-T02); `business_categories` before `businesses`; before S1-T18's `approval_requests` |
| Additive changes | New tables only |
| Backfills | Not applicable — no existing data |
| Data integrity | The constraints are created with the tables; no constraint is added later against existing rows |
| Environment and configuration | None beyond package configuration for sluggable, if any |
| Cache and configuration refresh | Permission cache refresh if new permission keys are registered (S1-T02 mechanism) |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Before any business row exists, the migration can be rolled back; after registration is activated, rollback is not destructive by default and requires an operator decision |
| Manual operational verification | Not applicable |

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
| Architecture references | [data-model.md](../../architecture/data-model.md#businesses); [catalog-and-taxonomy.md](../../architecture/catalog-and-taxonomy.md#49-category-taxonomies); [moderation-and-publication.md](../../architecture/moderation-and-publication.md#business-admission-lifecycle); [identity-and-authorization.md](../../architecture/identity-and-authorization.md#6-ownership-and-authorization-rules) |
| Stage plan | [stage-1-identity.md](../../plans/stage-1-identity.md) |
| Related issues | [S1-T01](S1-T01-user-identity.md), [S1-T02](S1-T02-roles-permissions-and-shield.md), [S1-T16](S1-T16-domain-value-types-and-model-conventions.md) (prerequisites); [S1-T04](S1-T04-panel-providers-and-admission.md), [S1-T05](S1-T05-base-resources-and-shared-builders.md), [S1-T11](S1-T11-business-registration-and-pending-admission.md), [S1-T18](S1-T18-approval-request-schema-and-signup-contract.md), [S2-T03](../stage-2/S2-T03-category-taxonomies.md), [S2-T05](../stage-2/S2-T05-accessibility-feature-catalog.md), [S2-T06](../stage-2/S2-T06-catalog-content-foundation.md), [S2-T07](../stage-2/S2-T07-business-profiles.md), [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S3-T08](../stage-3/S3-T08-media-library-and-image-processing.md) (dependents); [S3-T04](../stage-3/S3-T04-business-signup-approval-and-suspension.md) (admission actions); [S5-T04](../stage-5/S5-T04-full-text-search.md) (`search_*` columns) |
| Related specifications | [`docs/issues/stage-1/S1-T18-approval-request-schema-and-signup-contract.md`](S1-T18-approval-request-schema-and-signup-contract.md); [`docs/issues/stage-2/S2-T03-category-taxonomies.md`](../stage-2/S2-T03-category-taxonomies.md); [`docs/issues/stage-2/S2-T07-business-profiles.md`](../stage-2/S2-T07-business-profiles.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | Compatibility register entry for `spatie/laravel-sluggable`, as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
