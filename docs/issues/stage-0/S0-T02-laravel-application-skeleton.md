# S0-T02 — Laravel application skeleton

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S0-T02 |
| Title | Laravel application skeleton |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-0/S0-T02-laravel-application-skeleton.md` |
| Stage or milestone | Stage 0 — [Foundation](../../plans/stage-0-foundation.md) |
| Task type | chore |
| Risk tier | Standard |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None. No panel provider is created (S1-T04); Filament itself is integrated by S0-T05 |
| Affected application areas and layers | Application skeleton: `composer.json`, `composer.lock`, the approved directory structure, framework configuration, the non-secret environment template, `.gitignore`, the default skeleton migrations (OQ-53 disposition), the strict Eloquent configuration hook in an application service provider |

## Objective and context

- **Desired outcome:** the repository contains a Laravel 13 application running on PHP 8.3, created from the foundation versions resolved by S0-T01, with a committed lockfile, the approved directory structure, strict Eloquent mode enabled, a non-secret environment template, Git-ignore protection for real environment files, PostgreSQL and Redis as the only configured data services (no SQLite anywhere), and the default skeleton migrations disposed of exactly as the OQ-53 decision states. The skeleton contains no domain schema, panel or feature package.
- **Relevant existing architecture:** [overview.md §3.3](../../architecture/overview.md#33-planned-application-directory-structure) (directory structure); [repository-conventions.md §4](../../development/repository-conventions.md#4-directory-structure), [§5](../../development/repository-conventions.md#5-models-policies-and-filament-resources), [§7](../../development/repository-conventions.md#7-database-conventions); [data-model.md §7.6](../../architecture/data-model.md#76-operational-tables) and [§8](../../architecture/data-model.md#8-explicit-exclusions) (skeleton tables not used; Redis-backed services); [local-environment.md §4](../../development/local-environment.md#4-data-services) and [§6](../../development/local-environment.md#6-worktree-dependencies-and-environment-files); [infrastructure-and-integrations.md §7](../../architecture/infrastructure-and-integrations.md#7-environment-and-secrets).
- **Source authority:** [SPEC][spec] §1 L29–35 (runtime stack, strict Eloquent mode, PostgreSQL and Redis), L48–69 (directory structure), L111 (framework tables), L282–290 (source-listed environment variables), L293 (Redis-backed cache, queues, sessions), §18 L386 (Stage 0: lockfile, environments); [TPL][tpl] C4–C6.
- **Behaviour that must be preserved:** PostgreSQL is the only production, staging and development relational database (P-D5); SQLite in-memory is used only by the test environment (P-D49), and the code uses no PHP 8.4+ syntax or functions; cache, queue and session are Redis-backed and receive no database replacement; table ownership in the canonical dictionary is not pre-empted (`users` belongs to S1-T01, `password_reset_tokens` to S1-T06, `notifications` to S6-T06; the early failed-job persistence contract to S0-T04 under OQ-31 and OQ-53, with operational monitoring and worker supervision later in S6-T03); secrets never enter the repository.
- **Applicable approved decisions:** P-D5, P-D9, P-D13 (data-model is the sole dictionary), PRE-001 (TPL C3–C7).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S0-T01](S0-T01-dependency-compatibility-register.md) |
| Own stage entry | STAGE-0-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S0-T03](S0-T03-postgresql-baseline-and-extensions.md), [S0-T04](S0-T04-redis-separation-and-queue-topology.md), [S0-T05](S0-T05-filament-and-frontend-toolchain.md), [S0-T06](S0-T06-quality-tooling-and-test-harness.md), [S0-T07](S0-T07-boost-and-blueprint-tooling.md), [S5-T02](../stage-5/S5-T02-ai-provider-configuration.md), [S6-T09](../stage-6/S6-T09-geoip-city-detection.md) |
| Direct Class B decisions | OQ-53 — Laravel skeleton migration ownership (users, password reset, notifications, failed jobs, cache/queue/session tables). This issue is the **first affected** owner and needs the complete disposition: for each default skeleton migration, whether it is kept, removed or never created, and which issue owns any kept table |
| Resolution points | OQ-53: "Ready: S0-T02 (first affected)" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-01 (consumes S0-T01's foundation resolution; records the committed lockfile versions) |
| Other readiness prerequisites | An explicitly authorized implementation environment for the task worktree with PHP 8.3; dependency installation authorized by the implementation prompt |
| Prerequisite changes present in the authorized base | S0-T01's register and foundation resolution evidence must be accepted and integrated in the authorized base; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while S0-T01 is not accepted and integrated |

**OQ-53 detail.** Invariant: cache, queue and sessions are Redis-backed with no database replacement (register row; [SPEC][spec] L30, L293). Unresolved component for this issue: the disposition of each default skeleton migration (users, password reset tokens, notifications, failed jobs, cache, jobs, sessions). Required future evidence: the recorded decision, then a migration listing showing exactly the decided set. Implementation boundary pending the decision: no default skeleton migration may be committed, deleted or modified until OQ-53 is decided; the decision itself is not taken here.

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Creating the Laravel 13 / PHP 8.3 application from the foundation versions S0-T01 resolved, and committing `composer.json` and `composer.lock` with only those foundation packages the skeleton itself requires.
  - Establishing the approved top-level directory structure (namespaces and directories from [overview.md §3.3](../../architecture/overview.md#33-planned-application-directory-structure)) without domain classes.
  - Enabling strict Eloquent mode (lazy-loading prevention, missing-attribute and silently-discarded-attribute protection as the installed framework provides them), verified against installed framework source.
  - A non-secret environment template listing the source-defined variables with empty or placeholder values, and Git-ignore rules covering every real environment file.
  - Configuring PostgreSQL as the default and only database connection and Redis as the cache, queue and session driver at configuration level (no live Redis connection is required at this stage; the Redis client and version decision under OQ-02, the connection, database and prefix separation and the actual Redis verification belong to S0-T04, which is not a prerequisite of this issue), removing the SQLite default from the production configuration and environment template; the test configuration's SQLite in-memory and in-process-driver settings are S0-T06's.
  - Applying the OQ-53 disposition to the default skeleton migrations.
- **Explicitly excluded:**
  - The `users` table schema and User model contract (S1-T01); `password_reset_tokens` ownership (S1-T06); `notifications` (S6-T06); failed-job persistence (S0-T04 under OQ-31, monitoring S6-T03).
  - PostgreSQL extension verification (S0-T03); Redis database and prefix separation and queue topology (S0-T04).
  - Filament, Livewire, Tailwind and the frontend build (S0-T05); Pest, Larastan, Pint, architecture tests and the integration harness (S0-T06); Boost and Blueprint (S0-T07); CI (S0-T08).
  - Any domain schema, panel, resource, seeder or feature package.
- **Preserved behaviour:** the foundation versions recorded by S0-T01 are not changed without a new resolution recorded in the register.
- **Expected deliverables:** the application skeleton and lockfile; the environment template; Git-ignore rules; strict-mode configuration; the OQ-53-compliant migration set; a discovery note listing installed PHP and framework versions from the lockfile.
- **Authorized documentation changes:** to be fixed by the scope freeze. Expected: the compatibility register entry for `laravel/framework` (lockfile version), and [local-environment.md](../../development/local-environment.md) only if the skeleton changes a documented setup step.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | The application runs on PHP 8.3 with `laravel/framework` resolved under `^13` at the stable version recorded by S0-T01, and `composer.lock` is committed | [SPEC][spec] L29, L386; VER-01 |
| FR-02 | The approved directory structure exists without domain classes; no structure outside the approved hierarchy is introduced without a recorded decision | [SPEC][spec] L48–69; [repository-conventions.md §4](../../development/repository-conventions.md#4-directory-structure) |
| FR-03 | Strict Eloquent mode is enabled for the application and is not disabled for any environment without an approved decision | [SPEC][spec] L35; [repository-conventions.md §5](../../development/repository-conventions.md#5-models-policies-and-filament-resources) |
| FR-04 | The committed environment template contains no secret values, includes the source-listed variable names, and every real environment file pattern is ignored by Git | [SPEC][spec] L282–290; [TPL][tpl] C4, C6 |
| FR-05 | PostgreSQL is the default relational connection in every non-test configuration; no SQLite database file, default or fallback remains in the production configuration or the environment template; SQLite appears only as the in-memory test connection | P-D5; P-D49; [local-environment.md §4](../../development/local-environment.md#4-data-services) |
| FR-06 | Cache, queue and session drivers are configured for Redis at the configuration level; no database-backed driver is configured for them. This selects the drivers only: acceptance requires no live Redis connection, and the Redis client and version (OQ-02, decided at S0-T04), connection settings, separation and verification are S0-T04's | [SPEC][spec] L30, L293; [data-model.md §8](../../architecture/data-model.md#8-explicit-exclusions) |
| FR-07 | The default skeleton migrations are kept, removed or never created exactly as the OQ-53 decision states; no kept migration is attributed to an owner different from the canonical dictionary | OQ-53; [data-model.md §4.2](../../architecture/data-model.md#42-package-owned-persistence-and-application-extensions) |
| FR-08 | The skeleton does not create the `users` domain schema beyond what OQ-53 assigns, nor any domain, panel or package table | [data-model.md](../../architecture/data-model.md); stage plan §6 |
| FR-09 | No feature package outside the foundation is required by `composer.json` | [DEP §5](../../development/dependencies-and-compatibility.md#5-layered-delivery) |
| FR-10 | The skeleton's committed dependency set (`composer.lock` in the authorized worktree) has an actual `composer audit` result recorded. This is distinct from S0-T01's resolution and audit in a disposable project, and it does not replace the incremental acceptance procedure each later package owner follows | [DEP §6](../../development/dependencies-and-compatibility.md#6-acceptance-procedure) item 5; [SPEC][spec] L380; VER-01 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- Owns only the disposition of the framework's default migrations (OQ-53). It creates no application-owned table from the [table inventory](../../architecture/data-model.md#4-table-inventory).
- Tables owned elsewhere: `users` (S1-T01), `password_reset_tokens` (S1-T06), `notifications` (S6-T06), failed jobs (S0-T04 persistence choice under OQ-31; S6-T03 monitoring). Cache, jobs and sessions tables are not used ([data-model.md §7.6](../../architecture/data-model.md#76-operational-tables)).
- If OQ-53 keeps a default migration whose canonical owner is a later issue, the scope freeze records which issue reviews and extends it; this issue does not alter its columns.
- The kept migrations must run on SQLite in-memory for agent tests and on PostgreSQL in production; the agent runs them only on SQLite in-memory, and the operator verifies them on PostgreSQL. Extension verification is S0-T03's.

### Models and casts

The framework's default `User` model, if the skeleton keeps it, is not extended with domain attributes here; its contract belongs to S1-T01. Strict mode applies to all models from this point.

### Relationships

Not applicable — no domain models.

### Constraints and indexes

Not applicable — no application schema is defined.

### Services and actions

Not applicable — no domain services. Only framework bootstrapping and the application service provider hook that enables strict mode.

### Authorization and ownership

Not applicable — no authorization surface exists. Ownership rule: configuration files created here are later extended by their owning issues (Redis separation S0-T04, Filament S0-T05) without duplicating their responsibility.

### Filament resources and UI behaviour

Not applicable — Filament is not installed by this issue.

### Events and jobs

Not applicable — the queue driver is configured; queue names and worker timing belong to S0-T04.

### External integrations

None. Package installation uses the public repositories only, from the authorized worktree (TPL C5).

### Cache and consistency

The cache driver is configured for Redis; Redis database and prefix separation is S0-T04's.

### Privacy and security

- The environment template carries variable names only; `APP_KEY` is generated per environment and never committed.
- `.gitignore` covers real environment files (for example `.env`, `.env.testing` and variants), `vendor/`, `node_modules/` and build output not tracked by decision.
- Debug mode defaults off in the template; no credential appears in configuration defaults.

### Accessibility

Not applicable — no user interface beyond the framework default page, which is not part of any approved surface.

### Localization and formatting

The template records the source-defined default application locale only if the skeleton requires a value; locale resolution belongs to S1-T12 and is not implemented here.

## Ordered implementation tasks

1. Confirm at intake that S0-T01 evidence is integrated and that OQ-53 is decided.
2. Create the Laravel application with the recorded foundation versions; commit `composer.json` and `composer.lock` (FR-01, FR-09).
3. Establish the approved directory structure (FR-02).
4. Configure PostgreSQL as the only connection and Redis drivers for cache, queue and session; remove SQLite defaults (FR-05, FR-06).
5. Enable strict Eloquent mode against the installed framework API (FR-03).
6. Write the non-secret environment template and Git-ignore rules (FR-04).
7. Apply the OQ-53 migration disposition (FR-07, FR-08).
8. Run `composer audit` on the committed lockfile and record the result (FR-10).
9. Record installed versions in the compatibility register and run the documentation checks the scope freeze names.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | `composer.lock` pins `laravel/framework` at a stable `^13` version and `php -v` in the agent environment reports 8.3.x (P-D49), and `composer.json` declares a PHP requirement that admits 8.3 | Lockfile and runtime inspection | Lockfile excerpt; PHP version output; framework version command output | FR-01 |
| AC-02 | The approved directories exist and contain no domain classes | Repository listing review | Directory listing compared with [overview.md §3.3](../../architecture/overview.md#33-planned-application-directory-structure) | FR-02 |
| AC-03 | Accessing an undefined attribute or lazy-loading a relation on a model raises the strict-mode exception | Configuration review plus a one-off check in the authorized worktree that needs no S0-T06 harness | Configuration excerpt and the check's command output; the permanent test is S0-T06's | FR-03 |
| AC-04 | The template contains no secret value; `git check-ignore` confirms each real environment file pattern is ignored | Template review; `git check-ignore` | Template diff; `git check-ignore` output | FR-04 |
| AC-05 | A repository-wide search finds no SQLite default, `database.sqlite` file or SQLite reference in the production configuration or environment template; SQLite appears only in the test configuration as `:memory:` | Repository search | Search command and result | FR-05 |
| AC-06 | Effective configuration reports Redis as the cache, queue and session driver and PostgreSQL as the default connection, without any live Redis connection being needed for this check | Inspection of effective configuration (for example the framework's configuration display command), with no Redis service required | Redacted configuration output | FR-05, FR-06 |
| AC-07 | The migration directory contains exactly the default migrations OQ-53 keeps, and none it removes | Migration listing compared with the recorded decision | Listing and decision reference | FR-07; OQ-53 |
| AC-08 | No application-owned or package table outside the OQ-53 disposition is created by the skeleton's migrations | Automated (PHP 8.3, SQLite in-memory): migration run and table listing. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the skeleton migrations on an empty verification database and list its tables (`\dt`); expected: only the tables the OQ-53 disposition allows exist; evidence: redacted table listing | Migration review notes; test output; operator-recorded table listing | FR-08 |
| AC-09 | `composer.json` requires no feature package from the inventory | `composer.json` review against [DEP §4](../../development/dependencies-and-compatibility.md#4-source-manifest) | Require list | FR-09 |
| AC-10 | `composer audit` run against the committed skeleton lockfile in the authorized worktree reports no advisory, or each reported advisory is recorded as a finding for an operator decision; the result is recorded separately from S0-T01's disposable-project evidence | `composer audit` in the authorized worktree | Audit command, exit status and output; finding entries if any | FR-10; VER-01 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | No harness exists yet; strict mode is checked by configuration review and a one-off check (AC-03), and the permanent strict-mode test belongs to S0-T06 |
| Architecture tests | no | Introduced by S0-T06 |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | no | No HTTP surface beyond the framework default |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | The skip mechanism is S0-T06's |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | The OQ-53 set migrates cleanly on PostgreSQL (AC-08). Extension checks belong to S0-T03 |
| Manual Redis verification (operator, after cherry-pick) | no | Driver selection is verified by configuration inspection (AC-06); Redis behaviour and isolation are S0-T04 and S0-T06 |
| Filament / Livewire | no | Not installed here |
| Concurrency | no | No concurrent behaviour |
| External integration fakes | no | No integrations |
| Authorized sandbox | no | No provider integration |
| Other manual verification | yes | Environment template, Git-ignore and SQLite-confinement review (AC-04, AC-05) |
| Accessibility | no | No approved UI surface |
| Dependency acceptance | yes | Lockfile matches S0-T01's resolved foundation; actual `composer audit` on the committed skeleton lockfile (AC-10; VER-01), separate from S0-T01's disposable-project evidence |
| Filament Blueprint | not required | No Filament resource, page, schema, table or action is planned |
| Security audit | not required | Standard tier with no authorization, panel or tenancy surface |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-55h (related; not a blocker of this issue) | B | Before the first affected schema-owning issue becomes Ready | Coordinated with OQ-53 only for any default skeleton migration that OQ-53 keeps; the application identity strategy is not imposed on framework or package migrations without verification |
| OQ-53 | B | Ready: S0-T02 (first affected) | No skeleton migration is committed, removed or modified before the decision |
| OQ-31 (related; owned at S0-T04) | B | Ready: S0-T04 (first affected) | Failed-job persistence is not configured here |
| RISK-07 | — | — | Table ownership checked against the canonical dictionary |

Ownership ([P-D44](../../decisions/decision-traceability.md#813-p-d43-and-p-d44--register-additions-refinements-and-ownership-clarifications)): S0-T02 enables strict model mode; S0-T06 verifies it through the harness, as recorded in the [Stage 0 plan](../../plans/stage-0-foundation.md#6-responsibilities) and [repository-conventions.md §11](../../development/repository-conventions.md#11-tooling-ownership).

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Only the OQ-53-kept default migrations exist; later issues add migrations after them |
| Additive changes | The skeleton is the first application commit; nothing pre-exists to alter |
| Backfills | Not applicable — no data |
| Data integrity | Not applicable — no domain data |
| Environment and configuration | Each environment creates its own environment file from the template and generates its own `APP_KEY`; no shared credentials |
| Cache and configuration refresh | Configuration caching, if used, is refreshed after configuration changes |
| Workers and scheduler | Not applicable — no workers or scheduler are defined |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Reverting the skeleton commit removes the application; no environment holds data at this point |
| Manual operational verification | Not applicable — no deployment occurs in Stage 0 |

## OQ-53 / D16 — skeleton migration disposition (recorded)

Operator decision **D16** resolves **OQ-53** (recorded **Resolved** in [open-questions-and-risks.md](../../decisions/open-questions-and-risks.md) and [decision-traceability.md §8.14](../../decisions/decision-traceability.md#814-oq-53-skeleton-migration-disposition-d16-s0-t02)). Filament package migrations are not installed here (S0-T05); they will be published and reconciled when Filament integrates.

| Identity | Table(s) | Class | Owner | Disposition | Reason | Verification |
| --- | --- | --- | --- | --- | --- | --- |
| `0001_01_01_000000_create_users_table` (adapted) | `users` | Laravel | S1-T01 reviews/extends | **retain** (adapted: `sessions` DDL removed) | Minimum identity foundation for a future Filament admin panel; Redis is the session store ([data-model.md §8](../../architecture/data-model.md#8-explicit-exclusions)) | SQLite in-memory migration run (AC-08); manual (PostgreSQL) after cherry-pick |
| same migration | `password_reset_tokens` | Laravel | S1-T06 owns behaviour | **retain** | Password-reset persistence required by the authentication architecture; columns unchanged here | same as above |
| stock `0001_01_01_000000` sessions block | `sessions` | Laravel | — | **omit** | Sessions are Redis-backed; no database session fallback | Migration listing (AC-07) |
| `0001_01_01_000001_create_cache_table` | `cache`, `cache_locks` | Laravel | — | **never created** (file omitted) | Cache is Redis-backed (P-D5; [data-model.md §8](../../architecture/data-model.md#8-explicit-exclusions)) | AC-07 listing |
| `0001_01_01_000002_create_jobs_table` | `jobs`, `job_batches`, `failed_jobs` | Laravel | S0-T04 (persistence OQ-31), S6-T03 (monitoring) | **defer** (stock migration omitted in S0-T02) | Redis-backed queues; database job/failed-job tables are not part of the skeleton. If a later owner adds them, it follows OQ-31 and the approved architecture — not a permanent prohibition | AC-07 listing; S0-T04+ |
| Filament database notifications | `notifications` | Filament | S6-T06 | **defer** | Optional Filament feature; package not installed in S0-T02 | Documented for S0-T05/S6-T06 |

## Verification evidence

Filled in only when a task authorizes it, with executed results. Allowed outcomes: **Not run**, **Passed**, **Failed**, **Unverified**, **Accepted limitation**. An agent reports a manual part as **manual (PostgreSQL)** or **manual (Redis)** — neither an automated pass nor an automated failure — and the operator later records Passed or Failed for it.

| Criterion | Command or manual procedure | Outcome | Result detail | Evidence reference | Remaining limitation | Limitation decision |
| --- | --- | --- | --- | --- | --- | --- |
| AC-01 | `php83 -v`; `composer.lock` grep `laravel/framework`; `php83 artisan about` | Passed | PHP 8.3.37; `laravel/framework` v13.46.0; `composer.json` requires `php: ^8.3` | [DEP §11.17](../../development/dependencies-and-compatibility.md#1117-application-skeleton-lockfile-audit-s0-t02-ver-01); task worktree execution | — | — |
| AC-02 | Directory listing vs [overview §3.3](../../architecture/overview.md#33-planned-application-directory-structure) | Passed | Approved namespaces and placeholders present; only stock `User` model and framework providers | Repository tree under `app/`, `config/`, `database/`, `tests/` | Panel resource PHP classes deferred to owning issues | — |
| AC-03 | `AppServiceProvider` review; `php83 artisan tinker` strict probes | Passed | `Model::shouldBeStrict()` enabled; `MissingAttributeException` on hydrated `User`; `preventsLazyLoading()` true | `app/Providers/AppServiceProvider.php`; tinker output in implementation report | Permanent automated strict-mode test is S0-T06's | — |
| AC-04 | `.env.example` review; `git check-ignore` | Passed | No secrets; source-listed env keys present; `.env`, `.env.testing`, `.env.production` ignored | `.env.example`; `.gitignore` | — | — |
| AC-05 | Search `.env.example`, production defaults; confirm `phpunit.xml` `:memory:` only; effective connection keys after bootstrap | Passed | `config/database.php` defines pgsql/sqlite; CW#5 `AppServiceProvider` removes framework-merged mysql/mariadb/sqlsrv (D21/B12) | `.env.example`; `config/database.php`; `AppServiceProvider` | — | — |
| AC-06 | `php83 artisan config:show` with Redis/PostgreSQL driver env (no live services); FR-06 store review | Passed | CW#4: `database.default=pgsql`; cache/queue/session drivers redis; no `database` cache store or queue connection; batching/failed blocks retained for S0-T04 | `config/cache.php`, `config/queue.php`, `config/session.php`; implementation report | Redis behaviour verification is S0-T04/S0-T06 | — |
| AC-07 | `database/migrations` listing vs D16 table above | Passed | Single adapted Laravel migration only | OQ-53 / D16 table in this specification | — | — |
| AC-08 | Safe test suite + isolated schema test; negative probe without phpunit `DB_*` overrides (CW#5 report) | Passed | CW#3 migration safety; CW#5 negative probe exit 1 before migrate with effective `database.default=pgsql` | `SkeletonMigrationSchemaTest`; implementation report negative-probe section | **manual (PostgreSQL):** operator runs migrations on empty PostgreSQL and confirms the same table set | Not applicable |
| AC-09 | `composer.json` require review vs [DEP §4.1](../../development/dependencies-and-compatibility.md#41-packages) | Passed | `require`: `php`, `laravel/framework`, `laravel/tinker` only; `require-dev`: Faker, Mockery, Collision, PHPUnit (boot/smoke); Pint/Pail/Pao removed (S0-T06 / not authorized) | `composer.json`; [DEP §11.17](../../development/dependencies-and-compatibility.md#1117-application-skeleton-lockfile-audit-s0-t02-ver-01) | — | — |
| AC-10 | `composer audit --locked` in task worktree | Passed | Exit 0; no advisories | [DEP §11.17](../../development/dependencies-and-compatibility.md#1117-application-skeleton-lockfile-audit-s0-t02-ver-01) | — | — |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [overview.md §3.3](../../architecture/overview.md#33-planned-application-directory-structure); [data-model.md §7](../../architecture/data-model.md#7-other-package-and-framework-persistence); [infrastructure-and-integrations.md §7](../../architecture/infrastructure-and-integrations.md#7-environment-and-secrets) |
| Stage plan | [stage-0-foundation.md](../../plans/stage-0-foundation.md) |
| Related issues | [S0-T01](S0-T01-dependency-compatibility-register.md) (prerequisite); [S0-T03](S0-T03-postgresql-baseline-and-extensions.md), [S0-T04](S0-T04-redis-separation-and-queue-topology.md), [S0-T05](S0-T05-filament-and-frontend-toolchain.md), [S0-T06](S0-T06-quality-tooling-and-test-harness.md), [S0-T07](S0-T07-boost-and-blueprint-tooling.md) (foundation integration); [S1-T01](../stage-1/S1-T01-user-identity.md), [S1-T06](../stage-1/S1-T06-core-authentication-and-abuse-protection.md) (owners of `users`, `password_reset_tokens`); [S5-T02](../stage-5/S5-T02-ai-provider-configuration.md), [S6-T09](../stage-6/S6-T09-geoip-city-detection.md) (later direct dependents) |
| Related specifications | [S0-T01](S0-T01-dependency-compatibility-register.md); [`docs/issues/stage-0/S0-T03-postgresql-baseline-and-extensions.md`](S0-T03-postgresql-baseline-and-extensions.md); [`docs/issues/stage-0/S0-T04-redis-separation-and-queue-topology.md`](S0-T04-redis-separation-and-queue-topology.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | [dependencies-and-compatibility.md](../../development/dependencies-and-compatibility.md) register entry; others only as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
