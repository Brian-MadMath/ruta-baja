# S1-T01 — User identity

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S1-T01 |
| Title | User identity |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-1/S1-T01-user-identity.md` |
| Stage or milestone | Stage 1 — [Identity](../../plans/stage-1-identity.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None directly. No panel exists yet; the `users` table and `User` model are later consumed by all three panels (admission by S1-T04, management by S1-T13) |
| Affected application areas and layers | Migrations (`users` table), the `User` model with casts and mass-assignment guarding, the public-identifier convention for externally addressable records, the backed enum for `type`, PostgreSQL constraint tests |

## Objective and context

- **Desired outcome:** a single canonical `users` table and `User` model exist for admins, business logins and travelers, distinguished by `type`, with database-enforced type and locale domains, a normalized unique email, an immutable unique public ULID, and a protected `is_super_admin` flag that ordinary writes cannot change. No authentication flow, permission or panel is introduced.
- **Relevant existing architecture:** [data-model.md — users](../../architecture/data-model.md#users), [§3.1](../../architecture/data-model.md#31-source-abbreviations-and-their-postgresql-meaning), [§3.6](../../architecture/data-model.md#36-unresolved-physical-representations-oq-55), [§7.2](../../architecture/data-model.md#72-authentication-tables), [§9](../../architecture/data-model.md#9-behavioural-rules-and-invariants-schema-level); [identity-and-authorization.md §4.1](../../architecture/identity-and-authorization.md#41-one-identity-model), [§4.4](../../architecture/identity-and-authorization.md#44-super-admin-authority).
- **Source authority:** [SPEC][spec] L40, L43, L105 (conventions), L107 (`users`), L111 (framework tables), L126 (super-admin flag); P-D13 (canonical dictionary).
- **Behaviour that must be preserved:** one identity table for every user type; no legal name required; `type` and `is_super_admin` change only through the authorized admin or CLI flow; routes and payloads use `public_id`, never `id`; PostgreSQL only.
- **Applicable approved decisions:** P-D5, P-D13, PRE-001 (TPL C7); the Stage 0 skeleton disposition of default migrations under OQ-53 (decided at S0-T02).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S0-T03](../stage-0/S0-T03-postgresql-baseline-and-extensions.md), [S0-T06](../stage-0/S0-T06-quality-tooling-and-test-harness.md) |
| Own stage entry | STAGE-1-ENTRY (see [roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S1-T02](S1-T02-roles-permissions-and-shield.md), [S1-T03](S1-T03-super-admin-authority.md), [S1-T04](S1-T04-panel-providers-and-admission.md), [S1-T06](S1-T06-core-authentication-and-abuse-protection.md), [S1-T12](S1-T12-locale-resolution.md), [S1-T14](S1-T14-activity-logging-foundation.md), [S1-T17](S1-T17-business-and-category-foundation.md), [S4-T01](../stage-4/S4-T01-visitor-identity-and-owner-context.md), [S4-T06](../stage-4/S4-T06-consent-ledger.md), [S6-T12](../stage-6/S6-T12-facehash-avatar-review.md) |
| Direct Class B decisions | OQ-55h (application-owned `bigint` identity generation); OQ-53 (component: the `users` table's place in the skeleton migration disposition); OQ-55a (physical ULID representation) |
| Resolution points | OQ-53: "Ready: S0-T02 (first affected)" — this issue consumes the recorded disposition for the `users` migration. OQ-55a: "Before **any** affected table-owning issue becomes Ready. S1-T19 does not depend on S1-T01, so S1-T01 is not assumed to come first". OQ-55h: "Before the first affected schema-owning issue becomes Ready" (this issue is one of several Stage 1 schema owners with no edge between them, so none is assumed to come first and none waits on S1-T16). |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None owned. PostgreSQL constraint behaviour is verified by the operator's manual (PostgreSQL) checks; automated tests use the S0-T06 PHP 8.3 / SQLite in-memory harness |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL verification environment for the manual checks |
| Prerequisite changes present in the authorized base | S0-T03 (PostgreSQL baseline) and S0-T06 (harness) must be accepted and integrated in the actual authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while S0-T03 or S0-T06 is not accepted and integrated; their own decisions (OQ-01 and others) are not listed here as direct decisions |

A documented dependency is not a satisfied dependency.

**OQ-53 detail.** Invariant: cache, queue and sessions are Redis-backed with no database replacement. Component for this issue: whether the default skeleton `users` migration is kept and amended or replaced by this issue's migration, as recorded by S0-T02. `password_reset_tokens` belongs to S1-T06 ([data-model.md §7.2](../../architecture/data-model.md#72-authentication-tables)) and is not created here. Required evidence: the S0-T02 disposition record and a migration listing showing exactly one `users` migration. Boundary: this issue does not create, remove or alter any other skeleton table.

**OQ-55a detail.** Invariant: unique, immutable public ULID on externally addressable records. Component: the physical storage of `public_id` (the choice applies to every ULID-bearing table; this issue is its first table-owning consumer, but S1-T19 may be Ready independently). Required evidence: the recorded operator decision before Ready, then migration and constraint evidence. Boundary: no physical type is selected by this specification; until the decision the issue cannot become Ready.

**OQ-55h detail.** Invariant: source-defined `bigint` internal identifiers are preserved; internal `id` values stay distinct from public ULIDs (OQ-55a, a separate decision); no explicitly source-defined identifier type is reopened; upstream package migrations are not subjected to the application rule without package verification. Component for this issue: the identity-generation strategy (`GENERATED ALWAYS` versus `GENERATED BY DEFAULT`) applied to `users`. Evidence: [data-model.md §3.1](../../architecture/data-model.md#31-source-abbreviations-and-their-postgresql-meaning) (the `id` abbreviation). Required future evidence: the recorded operator decision before Ready, then migration and catalog evidence that the created tables use it. Boundary: no strategy is chosen here; a later schema owner uses the already approved answer instead of choosing independently; no graph edge to S1-T16 exists or is added.

## Scope

- **Included:**
  - The `users` table exactly as the dictionary defines it, with its CHECK constraints for `type` and `locale`, unique email, unique public ID and the `(type, disabled_at)` index.
  - The `User` model: casts (timestamps as `timestamptz`, `is_super_admin` boolean, hashed password), a backed enum for `type`, guarded `type` and `is_super_admin` against mass assignment, and route-key/public-identifier behaviour using `public_id`.
  - The email normalization rule the dictionary assigns to this issue, applied before persistence and before uniqueness checks.
  - Immutability of `public_id` after insert.
  - A model factory sufficient for isolated tests (test data only; never production bootstrap).
- **Explicitly excluded:**
  - Roles, permissions, Shield and base-role synchronization (S1-T02).
  - Super-admin grant/revoke command and `Gate::before` (S1-T03).
  - Panel providers and admission (S1-T04); authentication, verification, password reset, registration, the default-admin seeder (S1-T06) and `password_reset_tokens` (S1-T06).
  - Locale resolution behaviour and the default locale value (S1-T12; OQ-44b-LOC).
  - Account deletion workflow behind `deletion_requested_at` (S4-T11; OQ-20d), avatar media (S3-T08), visitors and travelers' data (Stage 4).
- **Preserved behaviour:** S0-T02's migration disposition; S0-T06's PHP 8.3 / SQLite in-memory test harness; SQLite is never a production database.
- **Expected deliverables:** migration, model, enum, factory, PostgreSQL constraint and model tests, updates to the dictionary if the normalization rule must be recorded there.
- **Authorized documentation changes:** determined by this issue's scope freeze; expected: record the email normalization rule in [data-model.md — users](../../architecture/data-model.md#users).
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | A single `users` table holds admins, business logins and travelers; `type` is NOT NULL and restricted by a database CHECK to `admin`, `business`, `user` | [SPEC][spec] L107; [IDN §4.1](../../architecture/identity-and-authorization.md#41-one-identity-model) |
| FR-02 | `locale` is NOT NULL and restricted by a database CHECK to `es`, `es_MX`, `es_419`, `en`, `en_US`, `fr`, `fr_FR`; this issue sets no default value (OQ-44b-LOC is decided at S1-T12), so every insert supplies a valid locale until a default is approved | [SPEC][spec] L107; [DM §3.3](../../architecture/data-model.md#33-shared-value-domains) |
| FR-03 | Email is normalized by the rule this issue records before it is stored or compared, and is unique at the database level, so two emails that normalize to the same value cannot both exist | [SPEC][spec] L107; [DM — users](../../architecture/data-model.md#users) |
| FR-04 | Every user receives a unique `public_id` ULID at insert; it never changes afterwards, and externally addressable references use it instead of `id` | [SPEC][spec] L43, L105; [DM §9](../../architecture/data-model.md#9-behavioural-rules-and-invariants-schema-level) item 1; OQ-55a |
| FR-05 | `is_super_admin` is NOT NULL, defaults to `false`, and is guarded so that mass assignment, model fill and ordinary update payloads cannot set or change it | [SPEC][spec] L126; [IDN §4.4](../../architecture/identity-and-authorization.md#44-super-admin-authority) |
| FR-06 | `type` is guarded against mass assignment; it is set only by the fixed type of a creating flow or by the authorized admin/CLI flows that later issues deliver | [SPEC][spec] L107, L136 |
| FR-07 | `password` is nullable and, when present, stored only as a hash; `name` is an optional display alias and no legal-name column exists | [SPEC][spec] L107 |
| FR-08 | `disabled_at`, `email_verified_at` and `deletion_requested_at` exist as nullable `timestamptz`, and `remember_token` exists as nullable `text`; "active" means `disabled_at` is null. No behaviour beyond storage is added for `deletion_requested_at` | [SPEC][spec] L107; [DM — users](../../architecture/data-model.md#users) |
| FR-09 | The table has unique(email), unique(public_id) and an index on (type, disabled_at), and is not soft-deletable | [SPEC][spec] L107, L111 |
| FR-10 | Exactly one migration defines `users`, consistent with the S0-T02 OQ-53 disposition; no other skeleton or authentication table is created by this issue | OQ-53; [DM §7.2](../../architecture/data-model.md#72-authentication-tables) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Created here:** `users` per [data-model.md — users](../../architecture/data-model.md#users). `public_id` physical type per OQ-55a; `id` is a `bigint` identity key. Its identity-generation strategy (`ALWAYS` vs `BY DEFAULT`) is the OQ-55h decision, settled before the first affected schema-owning issue is Ready; this issue does not wait on S1-T16.
- **Created by prerequisites:** none relevant (S0-T02 owns the skeleton disposition).
- **Consumed later:** by S1-T02 (role assignment), S1-T17 (`businesses.user_id`), S1-T06 (authentication) and all later owners.
- **Deferred columns:** none — every source column is created here; their behaviour belongs to later issues.
- **Migration ordering:** after the S0-T02 baseline; must precede S1-T02, S1-T14 and S1-T17 migrations.

### Models and casts

`User` model with a backed `UserType` enum (`admin`, `business`, `user`) mapped to the CHECK values, timestamp casts, hashed password cast, `is_super_admin` boolean cast. Strict model mode from Stage 0 applies. The model never reads the current panel ([repository-conventions.md §5](../../development/repository-conventions.md#5-models-policies-and-filament-resources)).

### Relationships

None created here. Later issues add `business` (S1-T17), roles (S1-T02) and traveler relationships (Stage 4).

### Constraints and indexes

CHECK on `type`; CHECK on `locale`; unique(email) on the normalized value; unique(public_id); index (type, disabled_at). No partial indexes are introduced.

### Services and actions

No user-creation action is introduced; creating flows belong to S1-T06, S1-T11 and the CLI/admin flows. A normalization function used by the model before persistence is part of this issue.

### Authorization and ownership

No policy or gate is introduced (S1-T02 owns the foundation). The model-level guard on `type` and `is_super_admin` is a defence layer, not authorization.

### Filament resources and UI behaviour

Not applicable — no panel exists; the admin Users resource is S1-T13's.

### Events and jobs

Not applicable — no domain events or jobs.

### External integrations

Not applicable.

### Cache and consistency

Users are never model-cached ([SPEC][spec] L295); this issue introduces no caching.

### Privacy and security

Email and name are personal data ([DM — users](../../architecture/data-model.md#users)); passwords are only hashes; `is_super_admin` and `type` are protected fields; `public_id` must not reveal sequence or count.

### Accessibility

Not applicable — no user interface.

### Localization and formatting

The `locale` domain is enforced; resolution, fallback and default selection are S1-T12's.

## Ordered implementation tasks

1. Confirm at intake: S0-T03 and S0-T06 integrated; OQ-55a decided; the S0-T02 OQ-53 disposition for `users`; OQ-55h decided.
2. Record the email normalization rule in the scope freeze.
3. Create the `users` migration with its constraints and indexes (FR-01…FR-04, FR-07…FR-10).
4. Implement the `User` model, enum, casts, guarding and public-identifier behaviour (FR-04…FR-06).
5. Implement normalization before persistence (FR-03).
6. Add PostgreSQL constraint tests and model tests, including negative cases.
7. Update the dictionary entry as authorized and run documentation checks.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Inserting a user with a `type` outside `admin`/`business`/`user`, or a NULL `type`, is rejected by PostgreSQL | Automated (PHP 8.3, SQLite in-memory): constraint test (PostgreSQL-only parts skip on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; expected: each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; evidence: redacted psql transcript | Test name and failing-insert assertion output; operator-recorded redacted psql transcript | FR-01 |
| AC-02 | Inserting a `locale` outside the seven allowed values, or NULL, is rejected by PostgreSQL; no column default exists | Automated (PHP 8.3, SQLite in-memory): constraint test (PostgreSQL-only parts skip on SQLite); migration review. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; insert a row through SQL without the column; expected: each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; the stored value follows the documented default (or the insert fails where no default exists); evidence: redacted psql transcript, query output | Test output; column definition listing; operator-recorded redacted psql transcript, query output | FR-02; OQ-44b-LOC boundary |
| AC-03 | Two users whose emails differ only in ways the recorded rule normalizes cannot both be stored; the second write fails on the unique constraint | Automated (PHP 8.3, SQLite in-memory): model and pgsql-group tests that skip on SQLite and run in the operator's manual PostgreSQL check. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a transaction that is rolled back, insert the duplicate rows the criterion describes; expected: the second row fails with a unique violation (SQLSTATE 23505) naming the expected constraint; evidence: redacted psql transcript with the error | Test output showing the stored normalized value and the uniqueness violation; operator-recorded redacted psql transcript with the error | FR-03 |
| AC-04 | A created user has a non-null `public_id` in the OQ-55a representation; an attempt to change it (model update or direct SQL update path used by the application) is rejected or has no effect, and a duplicate `public_id` insert fails | Automated (PHP 8.3, SQLite in-memory): model and pgsql-group tests that skip on SQLite and run in the operator's manual PostgreSQL check. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a transaction that is rolled back, insert the duplicate rows the criterion describes; inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; expected: the second row fails with a unique violation (SQLSTATE 23505) naming the expected constraint; each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; evidence: redacted psql transcript with the error, redacted psql transcript | Test output; operator-recorded redacted psql transcript with the error, redacted psql transcript | FR-04; OQ-55a |
| AC-05 | Filling or updating a `User` with `is_super_admin=true` or a different `type` through mass assignment leaves both values unchanged | Model test with forged attributes | Test output | FR-05, FR-06 |
| AC-06 | A new user's `is_super_admin` is `false` when not explicitly set by an authorized path | Automated (PHP 8.3, SQLite in-memory): default test (PostgreSQL-only parts skip on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: insert a row through SQL without the column; expected: the stored value follows the documented default (or the insert fails where no default exists); evidence: query output | Test output; operator-recorded query output | FR-05 |
| AC-07 | A stored password is a hash and never the plain value; a user with NULL password can be stored | Model test | Test output | FR-07 |
| AC-08 | Schema inspection shows the nullable timestamps, the nullable `remember_token`, the unique and composite indexes, no `deleted_at` column and no legal-name column; schema inspection shows each application-owned `id` uses the identity generation decided under OQ-55h | Automated (PHP 8.3, SQLite in-memory): migration review. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and inspect the definitions (`\d+`, `pg_constraint`, `pg_indexes`); inside a transaction that is rolled back, insert the duplicate rows the criterion describes; expected: every column, nullability, default, CHECK, FK and index matches data-model.md (and each application-owned identity column matches the OQ-55h decision record where the criterion names it); the second row fails with a unique violation (SQLSTATE 23505) naming the expected constraint; evidence: redacted schema listing, redacted psql transcript with the error | Redacted `\d users`-equivalent output; identity-column definition with the OQ-55h decision reference; operator-recorded redacted schema listing, redacted psql transcript with the error | FR-08, FR-09; OQ-55h |
| AC-09 | The migration directory contains exactly one `users` migration and no `password_reset_tokens`, sessions, cache or jobs migration introduced by this issue | Migration listing compared with the OQ-53 disposition | Listing and decision reference | FR-10; OQ-53 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Email normalization function and enum mapping (AC-03) |
| Architecture tests | yes | The `User` model does not read the current panel; protected fields are not in fillable lists (AC-05) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | no | No HTTP surface is introduced |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Proves the CHECK, unique and index constraints and defaults on real PostgreSQL (AC-01…AC-04, AC-06, AC-08) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour is introduced |
| Filament / Livewire | no | No panel or resource |
| Concurrency | yes | Two concurrent inserts of emails that normalize to the same value: exactly one succeeds (AC-03). Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | no | No external integration |
| Authorized sandbox | no | No provider |
| Other manual verification | yes | Review of the recorded normalization rule and OQ-53/OQ-55a decision references (AC-03, AC-09) |
| Accessibility | no | No user interface |
| Dependency acceptance | no | No package is added |
| Filament Blueprint | not required | No Filament resource, page, schema, table or action |
| Security audit | not required | High-risk because it defines identity and protected authority fields, but it adds no panel access, authorization rule or tenancy; protected-field guarding is verified by AC-05. The security audits of these authority fields' use run with S1-T03 and S1-T13 (and panel access with S1-T04, S1-T05), which require them; AC-05 here proves mass-assignment protection of `is_super_admin` and `type` |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-55h | B | Before the first affected schema-owning issue becomes Ready | No identity-generation strategy chosen; the approved answer is applied to `users` |
| OQ-55a | B | Before any affected table-owning issue becomes Ready | No physical ULID type is selected before the decision |
| OQ-53 | B | Ready: S0-T02 (first affected) | Consumed; exactly one `users` migration |
| OQ-44b-LOC (related; decided at S1-T12) | B | Ready: S1-T12 (first affected) | No default locale set here |
| OQ-20d (related; S4-T11) | B | Ready: S4-T11 | Column stored only; no deletion behaviour |
| RISK-01 | — | — | Early decisions resolved before Ready; no temporary mechanism |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; this specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | After the Stage 0 baseline; before S1-T02, S1-T14 and S1-T17 migrations |
| Additive changes | New table in an empty application database; no existing data |
| Backfills | Not applicable — no existing users. Implemented precondition: the migration fails, and PostgreSQL rolls it back, on a `users` table with rows; operator pre-migration check in [postgresql-operator-verification.md §8.1](../../development/postgresql-operator-verification.md#81-pre-migration-check-before-running-the-s1-t01-migration-on-any-existing-database) |
| Data integrity | Constraints enforced from the first insert; no relaxed interim constraint |
| Environment and configuration | None |
| Cache and configuration refresh | Not applicable |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Before any dependent table exists, the migration may be rolled back in the operator's verification environment; once dependents or real users exist, rollback is a forward fix, never a table drop. Implemented: `down()` refuses while `users` has any row, so the values of the added columns cannot be lost by accident ([§8.6](../../development/postgresql-operator-verification.md#86-rollback)) |
| Manual operational verification | Schema inspection after migration in the target environment |

## Verification evidence

Filled in only when a task authorizes it, with executed results. Allowed outcomes: **Not run**, **Passed**, **Failed**, **Unverified**, **Accepted limitation**. An agent reports a manual part as **manual (PostgreSQL)** or **manual (Redis)** — neither an automated pass nor an automated failure — and the operator later records Passed or Failed for it.

| Criterion | Command or manual procedure | Outcome | Result detail | Evidence reference | Remaining limitation | Limitation decision |
| --- | --- | --- | --- | --- | --- | --- |
| AC-01 | Automated: `composer quality` (Pest); `tests/Feature/UserIdentityTest.php` (enum cast refuses unknown type; NOT NULL type). Manual: [postgresql-operator-verification.md §8.3, §8.5](../../development/postgresql-operator-verification.md#83-constraint-behaviour-ac-01ac-04-ac-06) | Passed (automated part); manual (PostgreSQL) | Unknown `type` refused by the `UserType` cast (`ValueError`); NULL `type` refused (NOT NULL). `users_type_check` test skipped on SQLite | S1-T01 implementation report (PHP 8.3.37, SQLite `:memory:`) | CHECK behaviour not exercised on SQLite | Operator manual check after cherry-pick |
| AC-02 | Automated: `UserIdentityMigrationTest` (no `locale` default), `UserIdentityTest` (NOT NULL locale). Manual: §8.3, §8.5 | Passed (automated part); manual (PostgreSQL) | NULL `locale` refused; no column default (OQ-44b-LOC boundary). `users_locale_check` test skipped on SQLite | S1-T01 implementation report (PHP 8.3.37, SQLite `:memory:`) | CHECK behaviour not exercised on SQLite | Operator manual check after cherry-pick |
| AC-03 | Automated: `UserIdentityTest` (normalized storage, update normalization, collision on `users_email_unique`), `tests/Unit/EmailNormalizerTest.php`. Manual: §8.3, §8.4 (concurrency), §8.5 | Passed (automated part); manual (PostgreSQL) | Rule D54 recorded in [data-model.md — users](../../architecture/data-model.md#users); `' ANA.Ruiz@Example.com '` collides with `ana.ruiz@example.com` (`UniqueConstraintViolationException`) | S1-T01 implementation report (PHP 8.3.37, SQLite `:memory:`) | PostgreSQL unique-violation naming and two-session race not exercised on SQLite | Operator manual check after cherry-pick |
| AC-04 | Automated: `UserIdentityTest` (lowercase ULID at insert, distinct values, duplicate refused, immutability on save / `saveQuietly` / partial model, route binding). Manual: §8.3, §8.5 | Passed (automated part); manual (PostgreSQL) | `public_id` matches `^[0-7][0-9a-hjkmnp-tv-z]{25}$` (D52); a change raises `LogicException` and the stored value is unchanged; duplicate insert fails on the unique index. `users_public_id_format_check` test skipped on SQLite | S1-T01 implementation report (PHP 8.3.37, SQLite `:memory:`) | Format CHECK and constraint naming not exercised on SQLite; query-builder writes bypass the model guard (audit finding L-02) | Operator manual check after cherry-pick |
| AC-05 | Automated: `UserIdentityTest` (forged `is_super_admin`, `type`, `public_id`, `disabled_at` on create and update; strict mode relaxed), `tests/Architecture/UserProtectedAttributesTest.php` | Passed | Strict mode raises `MassAssignmentException` with nothing stored or changed; with discarding allowed the forged values are dropped and both stay unchanged | S1-T01 implementation report (PHP 8.3.37, SQLite `:memory:`) | None | Not applicable |
| AC-06 | Automated: `UserIdentityTest` (model default and direct insert without the column). Manual: §8.3, §8.5 | Passed (automated part); manual (PostgreSQL) | `is_super_admin` is `false` on a new model, after save, and on a direct insert that omits it | S1-T01 implementation report (PHP 8.3.37, SQLite `:memory:`) | PostgreSQL default not exercised on SQLite | Operator manual check after cherry-pick |
| AC-07 | Automated: `UserIdentityTest` (hashed password, passwordless user) | Passed | Stored value differs from the plain value and verifies with `Hash::check`; NULL password stored | S1-T01 implementation report (PHP 8.3.37, SQLite `:memory:`) | None | Not applicable |
| AC-08 | Automated: `UserIdentityMigrationTest` (column set, nullability, unique and composite indexes, no `deleted_at` or legal-name column). Manual: [§8.2](../../development/postgresql-operator-verification.md#82-schema-inspection-ac-08-d52-d53), §8.5 | Passed (automated part); manual (PostgreSQL) | SQLite schema matches the dictionary's columns and indexes. `timestamptz`, `text` types and `GENERATED BY DEFAULT AS IDENTITY` (D53) are PostgreSQL-only | S1-T01 implementation report (PHP 8.3.37, SQLite `:memory:`) | Types and identity generation not exercised on SQLite | Operator manual check after cherry-pick |
| AC-09 | Automated: `UserIdentityMigrationTest` (exactly one migration creates `users`; the S1-T01 migration creates and drops no table), `SkeletonMigrationSchemaTest` (table set unchanged) | Passed | Only `0001_01_01_000000_create_users_table.php` creates `users` (D16); S1-T01 adds `2026_12_10_000000_add_identity_columns_to_users_table.php`, an additive alteration approved by D50; tables remain `failed_jobs`, `migrations`, `password_reset_tokens`, `users` | S1-T01 implementation report (PHP 8.3.37, SQLite `:memory:`) | None | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [data-model.md — users](../../architecture/data-model.md#users); [identity-and-authorization.md](../../architecture/identity-and-authorization.md) |
| Stage plan | [stage-1-identity.md](../../plans/stage-1-identity.md) |
| Related issues | [S0-T02](../stage-0/S0-T02-laravel-application-skeleton.md), [S0-T03](../stage-0/S0-T03-postgresql-baseline-and-extensions.md), [S0-T06](../stage-0/S0-T06-quality-tooling-and-test-harness.md) (foundation); [S1-T02](S1-T02-roles-permissions-and-shield.md), [S1-T03](S1-T03-super-admin-authority.md), [S1-T04](S1-T04-panel-providers-and-admission.md), [S1-T06](S1-T06-core-authentication-and-abuse-protection.md), [S1-T12](S1-T12-locale-resolution.md), [S1-T14](S1-T14-activity-logging-foundation.md), [S1-T16](S1-T16-domain-value-types-and-model-conventions.md), [S1-T17](S1-T17-business-and-category-foundation.md) (Stage 1 consumers and conventions) |
| Related specifications | [S0-T03](../stage-0/S0-T03-postgresql-baseline-and-extensions.md), [S0-T06](../stage-0/S0-T06-quality-tooling-and-test-harness.md); [`docs/issues/stage-1/S1-T02-roles-permissions-and-shield.md`](S1-T02-roles-permissions-and-shield.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | [data-model.md — users](../../architecture/data-model.md#users), as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
