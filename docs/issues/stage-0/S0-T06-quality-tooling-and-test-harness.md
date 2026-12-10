# S0-T06 — Quality tooling and test harness

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S0-T06 |
| Title | Quality tooling and test harness |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-0/S0-T06-quality-tooling-and-test-harness.md` |
| Stage or milestone | Stage 0 — [Foundation](../../plans/stage-0-foundation.md) |
| Task type | chore |
| Risk tier | Standard |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None. The harness is consumed by every later issue's tests; no panel exists yet |
| Affected application areas and layers | Pest configuration and base test classes, architecture test suite, Larastan configuration, Pint configuration, the SQLite in-memory test base and effective-configuration preflight, the pgsql-only skip mechanism, test configuration files (`phpunit.xml` or its equivalent), baseline tests and the manual PostgreSQL and Redis check lists for the S0-T03 and S0-T04 foundations |

## Objective and context

- **Desired outcome:** Pest, Larastan and Pint run in the task worktree on PHP 8.3; an architecture test suite enforces the approved layer rules; the test configuration runs every automated test on SQLite in-memory with in-process drivers (`DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`, `CACHE_STORE=array`, `SESSION_DRIVER=array`, `QUEUE_CONNECTION=sync`, `MAIL_MAILER=array`, null broadcaster) and refuses to run unless the effective configuration proves it; PostgreSQL-specific tests skip unless the driver is `pgsql`; and the manual PostgreSQL and Redis check lists for the S0-T03 extensions and `NULLS NOT DISTINCT` support and the S0-T04 Redis separation are written for the operator. No test ever reaches PostgreSQL, Redis or any other server (P-D49).
- **Relevant existing architecture:** [testing-and-quality-gates.md §4–§5](../../development/testing-and-quality-gates.md#4-verification-layers); [local-environment.md §4–§8](../../development/local-environment.md#4-data-services); [repository-conventions.md §3](../../development/repository-conventions.md#3-architecture-and-layer-responsibility), [§8](../../development/repository-conventions.md#8-quality-localization-accessibility-and-secrets) and [§11](../../development/repository-conventions.md#11-tooling-ownership); [infrastructure-and-integrations.md §4–§5](../../architecture/infrastructure-and-integrations.md#4-postgresql).
- **Source authority:** [SPEC][spec] §1 L35 (Pest, Larastan, Pint, strict Eloquent mode; integration tests on real PostgreSQL — satisfied by the operator's manual checks under P-D49), L30 and L293 (PostgreSQL extensions; Redis separation), §18 L386; [TPL][tpl] C7 (SQLite in-memory and in-process drivers for agent tests).
- **Behaviour that must be preserved:** S0-T02's strict model configuration, S0-T03's PostgreSQL-only database configuration and extension initialization, S0-T04's Redis separation and queue topology. The harness verifies them; it does not redefine them.
- **Applicable approved decisions:** P-D5 (production services; its agent-testing part superseded), PRE-001 (TPL C7), P-D9, P-D49 ([decision-traceability.md §9.1](../../decisions/decision-traceability.md#91-updated-decision-gate-guidelines-p-d49)).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S0-T02](S0-T02-laravel-application-skeleton.md), [S0-T03](S0-T03-postgresql-baseline-and-extensions.md), [S0-T04](S0-T04-redis-separation-and-queue-topology.md), [S0-T05](S0-T05-filament-and-frontend-toolchain.md) |
| Own stage entry | STAGE-0-ENTRY (see [roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S0-T08](S0-T08-continuous-integration.md), [S1-T01](../stage-1/S1-T01-user-identity.md), [S1-T14](../stage-1/S1-T14-activity-logging-foundation.md), [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md), [S1-T16](../stage-1/S1-T16-domain-value-types-and-model-conventions.md), [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S4-T01](../stage-4/S4-T01-visitor-identity-and-owner-context.md) |
| Direct Class B decisions | None in the register. It consumes, without reopening, the OQ-01 decision made at S0-T03 and the OQ-02, OQ-31 and OQ-53 decisions made at S0-T02/S0-T04 |
| Resolution points | Not applicable — no direct decision |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-04 (automated part: effective test configuration resolves to in-process drivers; manual (Redis) part listed for the operator); the permanent manual check lists for VER-03 (extensions) and VER-13 (`NULLS NOT DISTINCT`) first written by S0-T03 |
| Other readiness prerequisites | An authorized task worktree with PHP 8.3 and the `pdo_sqlite` extension, where development dependencies may be installed (P-D49); no PostgreSQL or Redis service is needed for Ready. For the manual checks after cherry-pick: the operator's PostgreSQL and Redis verification environment |
| Prerequisite changes present in the authorized base | S0-T02, S0-T03, S0-T04 and S0-T05 changes must be accepted and present in the actual authorized implementation base; confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Pest with unit, feature and architecture suites; Larastan at the analysis level and Pint with the preset determined at implementation intake from the installed tooling and approved conventions and approved at the scope freeze ([repository-conventions.md §8](../../development/repository-conventions.md#8-quality-localization-accessibility-and-secrets) leaves the exact level and style rules to this issue).
  - Architecture tests for the approved layer rules that can be expressed before domain code exists (for example models never reading panel state; resources calling actions), designed so later issues extend them.
  - A test base implementing the C7 preflight: effective configuration inspection (PHP 8.3, `sqlite` with `:memory:`, in-process drivers, no cached configuration), failing closed on any other target.
  - A driver-based skip mechanism for PostgreSQL-specific tests (for example a Pest group or helper that skips unless the driver is `pgsql`), so the same tests can be run by the operator against PostgreSQL.
  - Baseline automated tests for S0-T04's configuration (separated databases and prefixes, the five queues, timeout ordering) and the manual PostgreSQL and Redis check lists for S0-T03 (PostGIS, `vector`, unaccent; `NULLS NOT DISTINCT` on null buckets) and S0-T04 (live separation).
  - Verification that strict Eloquent mode, configured by S0-T02, is active under test.
- **Explicitly excluded:**
  - CI platform and pipeline (S0-T08).
  - Provisioning or connecting to any PostgreSQL, Redis or other server; the operator's verification environment is outside the harness.
  - Domain tests, factories or fixtures for later issues.
  - Boost and Blueprint (S0-T07).
- **Preserved behaviour:** no production migration, constraint, valid test or application behaviour is weakened to run on SQLite; PostgreSQL-only DDL is driver-guarded, never removed, and PostgreSQL-only behaviour is never faked on SQLite.
- **Expected deliverables:** tool configuration, base test classes and traits, architecture suite, test base with preflight, pgsql-only skip mechanism, baseline tests, the manual PostgreSQL and Redis check lists, a documented run procedure, register entries for Pest, Larastan and Pint.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. Expected: the run procedure in [testing-and-quality-gates.md](../../development/testing-and-quality-gates.md) or [local-environment.md](../../development/local-environment.md), and register updates. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Pest, Larastan and Pint are installed and runnable; their resolved versions are recorded in the register | [SPEC][spec] L35; [DEP §4.3](../../development/dependencies-and-compatibility.md#43-expected-tooling) |
| FR-02 | The exact Larastan analysis level and Pint preset are determined at this issue's implementation intake according to the actually installed tooling and the approved repository conventions — proposed at the scope freeze and approved by the gate, never taken from an illustrative example — then recorded and applied to the existing code without suppressing genuine findings through blanket ignores | [repository-conventions.md §8](../../development/repository-conventions.md#8-quality-localization-accessibility-and-secrets) |
| FR-03 | An architecture suite encodes the approved layer rules available at Stage 0 and fails when a rule is violated | [repository-conventions.md §3](../../development/repository-conventions.md#3-architecture-and-layer-responsibility); [TQG §4](../../development/testing-and-quality-gates.md#4-verification-layers) |
| FR-04 | The test configuration sets `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`, `CACHE_STORE=array`, `SESSION_DRIVER=array`, `QUEUE_CONNECTION=sync`, `MAIL_MAILER=array` and the null broadcaster; no test configuration names a PostgreSQL, Redis or other server, and SQLite appears in no production, staging or development configuration | [TPL][tpl] C7; P-D49 |
| FR-05 | Before any service-dependent test runs, the integration base inspects the effective configuration (test configuration `<env>` entries including forced ones, environment files, cached configuration, database and Redis configuration, runtime overrides, parallel-testing configuration) and fails closed on any target other than SQLite in-memory and the in-process drivers, and on cached configuration | [local-environment.md §7](../../development/local-environment.md#7-preflight-before-migrations-or-integration-tests); [TPL][tpl] C7 item 8 |
| FR-06 | PostgreSQL-specific tests are marked so they skip unless the driver is `pgsql`; a skipped test is reported as skipped, never as passed, and its behaviour is listed as a manual (PostgreSQL) check | [TPL][tpl] C7; P-D49 |
| FR-07 | Destructive test operations (database refresh) execute only after FR-05 succeeds and only against the SQLite in-memory database | [local-environment.md §8](../../development/local-environment.md#8-provisioning-destructive-operations-and-cleanup) |
| FR-08 | The manual (PostgreSQL) check list states how the operator proves PostGIS, `vector` and unaccent are available and that a `NULLS NOT DISTINCT` unique constraint rejects a second row with the same null-bearing bucket | [SPEC][spec] L30, L216, L266; VER-03, VER-13 |
| FR-09 | Automated tests prove the production configuration gives cache, queue, session and permission cache separate databases and prefixes, configures the queues `default`, `webhooks`, `media`, `ai` and `maintenance` on the queue connection and keeps the worker timeout shorter than `retry_after`; the manual (Redis) check list proves live separation | [SPEC][spec] L293; [INF §5](../../architecture/infrastructure-and-integrations.md#5-redis); VER-04 |
| FR-10 | Strict Eloquent mode, as configured by S0-T02, is active in the test environment (for example, lazy loading of an unloaded relation is reported) | [SPEC][spec] L35 |
| FR-11 | The documented procedure runs the focused baseline before changes and the focused and broader suites after, and reports the effective-configuration evidence, PHP version, commands, exit status, skips and failures verbatim, and lists the manual checks for the operator | [TQG §5](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

No application table is created. Baseline tests may create and drop **test-local** objects inside the SQLite in-memory database only; the `NULLS NOT DISTINCT` check is a pgsql-only test and a manual (PostgreSQL) check. Extension initialization remains owned by S0-T03; the harness does not add competing extension migrations.

### Models and casts

Not applicable — no domain model. Strict mode verification (FR-10) may use a test-only model or fixture that is never shipped as application code.

### Relationships

Not applicable — no domain relationships.

### Constraints and indexes

The `NULLS NOT DISTINCT` behaviour and the presence of PostGIS geography, `vector` and unaccent are verified on real PostgreSQL (FR-08). No production constraint is defined here.

### Services and actions

Not applicable — no application services. The integration base is test infrastructure.

### Authorization and ownership

Not applicable at runtime. Ownership: this issue owns the harness contract; later issues add tests on top of it and never bypass its preflight.

### Filament resources and UI behaviour

Not applicable — no Filament surface. Livewire/Filament test helpers are configured only to the extent the installed versions require for later use; no component test is written.

### Events and jobs

Not applicable — no jobs. Queue configuration is asserted (FR-09) without dispatching domain jobs.

### External integrations

Not applicable — no external service is contacted. The harness establishes that external services are faked by default for later issues.

### Cache and consistency

Tests that write to Redis use the authorized disposable instance only; permission-cache and application-cache separation is asserted (FR-09).

### Privacy and security

- Service connection details are never printed in test output or committed; reports redact hosts, ports, users, passwords and connection strings.
- No real environment file is committed; any test environment file is git-ignored and created only from an approved non-secret template.

### Accessibility

Not applicable — no user interface.

### Localization and formatting

Not applicable — no user-facing text.

## Ordered implementation tasks

1. Confirm at intake that all four prerequisites are integrated and that PHP 8.3 with `pdo_sqlite` is available.
2. Install and configure Pest, Larastan and Pint; record versions and apply the level and preset approved at the scope freeze (FR-01, FR-02).
3. Set the SQLite in-memory and in-process-driver test configuration (FR-04).
4. Build the test base with the effective-configuration preflight and the pgsql-only skip mechanism (FR-05, FR-06, FR-07).
5. Add the architecture suite (FR-03).
6. Add the baseline configuration tests, the strict-mode check and the manual PostgreSQL and Redis check lists (FR-08, FR-09, FR-10).
7. Run the baseline and full suites per the documented procedure, including the negative isolation checks; record results (FR-11).

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Pest, Larastan and Pint each run to completion in the worktree and their versions are recorded | Run each tool | Commands, exit status, versions | FR-01 |
| AC-02 | The gate-approved Larastan level and Pint preset are recorded with their approval reference; Larastan reports no finding on the existing code, and no blanket ignore suppresses genuine findings | Configuration review and tool run | Configuration excerpt; tool output; ignore list (if any) with reasons | FR-02 |
| AC-03 | A deliberately violating test fixture makes the architecture suite fail, and the suite passes once it is removed | Temporary negative check, reverted | Failure output and subsequent pass | FR-03 |
| AC-04 | The effective test configuration is `sqlite` with `:memory:`, `array` cache and session, `sync` queue, `array` mail and the null broadcaster; no test configuration names a server, and no production, staging or development configuration uses SQLite | Automated (PHP 8.3, SQLite in-memory): preflight output; configuration search | Preflight output; search output | FR-04; P-D49 |
| AC-05 | With a forced test environment variable pointing at a server database or a Redis store, or with cached configuration present, the preflight fails closed and no test or migration runs | Automated: temporary negative runs, reverted; no server is contacted | Failure messages; evidence no connection was attempted | FR-05, FR-07 |
| AC-06 | A test marked PostgreSQL-specific is skipped on SQLite and reported as skipped; the same test runs when the operator points the suite at PostgreSQL | Automated (PHP 8.3, SQLite in-memory): suite output showing the skip. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the pgsql-only test group against the verification database; expected: the group runs rather than skips and passes; evidence: suite output | Suite output; operator-recorded run | FR-06 |
| AC-07 | PostGIS, `vector` and unaccent are available and a second row with the same null-bearing bucket is rejected by a `NULLS NOT DISTINCT` unique constraint | Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the pgsql-only baseline tests and the check list; expected: the extensions are present and the null-bearing duplicate is rejected; evidence: test names, results and PostgreSQL version | Operator-recorded test names, results and PostgreSQL version | FR-08; VER-03, VER-13 |
| AC-08 | The production configuration shows four separated database/prefix pairs, the five queues and a worker timeout shorter than `retry_after`; live separation holds on Redis | Automated (PHP 8.3, SQLite in-memory): configuration assertions. Manual (Redis), operator, isolated verification environment after cherry-pick: write a key through each of the four uses and list keys per database; expected: each lands in its own database and prefix; evidence: key listing | Test names and results; operator-recorded key listing | FR-09; VER-04 |
| AC-09 | Accessing an unloaded relation on a test model raises the strict-mode violation | Feature or unit test | Test result | FR-10 |
| AC-10 | The run procedure, when followed, yields baseline and final results with isolation evidence and verbatim failures | Execute the documented procedure | Report containing all fields in FR-11 | FR-11 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Proves the strict-mode check and harness helpers that need no service (AC-09 where unit-level) |
| Architecture tests | yes | Proves the layer rules are enforced and that a violation fails (AC-03) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Preflight, fail-closed negative runs and configuration assertions (AC-04, AC-05, AC-08) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The skip mechanism itself and the baseline extension and `NULLS NOT DISTINCT` tests (AC-06, AC-07) |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Runs the pgsql-only group and the S0-T03 check list (AC-06, AC-07) |
| Manual Redis verification (operator, after cherry-pick) | yes | Live separation and queue placement (AC-08); VER-04 manual part |
| Filament / Livewire | no | No component exists |
| Concurrency | no | No concurrent behaviour is introduced |
| External integration fakes | no | No external integration |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | Review that SQLite appears only in the test configuration and that reported configuration is redacted (AC-04) |
| Accessibility | no | No UI |
| Dependency acceptance | yes | Pest, Larastan and Pint resolution, review and audit under the acceptance procedure (AC-01) |
| Filament Blueprint | not required | No Filament resource, page, schema, table or action is planned |
| Security audit | not required | Standard tier; no authorization, panel access or tenancy surface |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-01 (consumed; decided at S0-T03) | B | Ready: S0-T03 | Harness asserts the approved version and features; it does not reopen the choice |
| OQ-02, OQ-31 (consumed; decided at S0-T04) | B | Ready: S0-T04 (first affected) | Harness uses the approved Redis client and failed-job persistence |
| RISK-07 | — | — | Harness contract documented so later issues reuse rather than reinvent it |

Remaining assumptions: None. This issue has no direct Class B decision; the consumed decisions above block it only by inheritance through its prerequisites. This specification settles no decision.

Ownership ([P-D44](../../decisions/decision-traceability.md#813-p-d43-and-p-d44--register-additions-refinements-and-ownership-clarifications)): S0-T02 enables strict model mode and this issue verifies it through the harness (FR-10), as recorded in [repository-conventions.md §11](../../development/repository-conventions.md#11-tooling-ownership) and the [Stage 0 plan](../../plans/stage-0-foundation.md#6-responsibilities).

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Not applicable — no application migration |
| Additive changes | Development dependencies and test configuration only |
| Backfills | Not applicable |
| Data integrity | Test-local objects exist only in the SQLite in-memory database and disappear with the process |
| Environment and configuration | Test environment values come from an approved non-secret template; real environment files stay git-ignored |
| Cache and configuration refresh | Cached application configuration is cleared or inspected before test runs, because cached values can override test configuration (FR-05) |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Reverting the commit removes tooling and tests; no application state depends on them |
| Manual operational verification | Not applicable — no deployment in Stage 0 |

## Verification evidence

Filled in only when a task authorizes it, with executed results. Allowed outcomes: **Not run**, **Passed**, **Failed**, **Unverified**, **Accepted limitation**. An agent reports a manual part as **manual (PostgreSQL)** or **manual (Redis)** — neither an automated pass nor an automated failure — and the operator later records Passed or Failed for it.

| Criterion | Command or manual procedure | Outcome | Result detail | Evidence reference | Remaining limitation | Limitation decision |
| --- | --- | --- | --- | --- | --- | --- |
| AC-01 | `vendor/bin/pest`; `composer analyse`; `composer lint` (PHP 8.3.37, S0-T06 worktree, 2026-12-10, corrective run) | Passed | Pest v4.7.8 (PHPUnit 12.5.33): 103 passed, 4 skipped, exit 0. Larastan v3.16.0 (PHPStan 2.4.0): `[OK] No errors`, exit 0. Pint v1.32.3: PASS, 63 files, exit 0 | S0-T06 implementation report; [dependencies-and-compatibility.md §11.20](../../development/dependencies-and-compatibility.md#1120-quality-tooling-and-test-harness-acceptance-s0-t06) | None | Not applicable |
| AC-02 | Review of `phpstan.neon` and `pint.json`; `composer analyse`; `composer lint`; count-limit check | Passed | Larastan level 5 and Pint preset `laravel` approved by the operator (D39, [decision-traceability.md §8.18](../../decisions/decision-traceability.md#818-static-analysis-level-formatting-preset-and-normalization-d39-d40-s0-t06)). `composer analyse`: no findings, exit 0, with no baseline and no wildcard; only the two approved exceptions (`larastan.noEnvCallsOutsideOfConfig`, one file each, count 17 and count 1). A copy with count 16 fails with `ignore.count`, so the limit is enforced. `composer lint`: 63 files pass, exit 0, after the D40 formatting-only normalization of 28 accepted files | S0-T06 implementation report | None | D39, D40 |
| AC-03 | Temporary `app/Models` class reading `Filament::getCurrentPanel()` and `app/Domain` class using `App\Http`, then removed; `vendor/bin/pest --testsuite=Architecture` | Passed | With the fixtures: 3 failed, 15 passed, exit 1 (`Expecting 'App\Models' not to use 'Filament\Facades\Filament'.`, `… not to use 'Filament'.`, `Expecting 'App\Domain' not to use 'App\Http'.`). After removal and in the corrective run: 18 passed, exit 0 | S0-T06 implementation report | "Resources call actions" not encodable before S1-T05 | Not applicable |
| AC-04 | Suite preflight and guards installed before bootstrap; `tests/Feature/Harness/TestEnvironmentGuardTest.php`; `tests/Feature/Harness/TestConfigurationSearchTest.php` | Passed | Effective configuration `sqlite` / `:memory:`, `array` cache and session, `sync` queue, `array` mail, null broadcaster, failed-job store on SQLite `:memory:`. `phpunit.xml` and the testing fixture name no server and force no entry. `.env.example` and every production-style fixture use `pgsql`. Only `.env.example` is tracked (25 + 4 tests passed, exit 0) | S0-T06 implementation report | None | Not applicable |
| AC-05 | `tests/Feature/Harness/PreflightFailClosedTest.php` (nested runs, scrubbed environment); `TestEnvironmentGuardTest.php` (guards) | Passed | Nested runs: forced `pgsql`, `mysql`, file-based SQLite, SQLite URL, failed-job `pgsql`, Redis cache, session and queue, `database` queue, SMTP mail, log broadcaster, inherited `pgsql` and cached configuration each stop the run with exit 1 and `No test, migration or database operation was run.` (19 passed). Guards: an unauthorized connection is refused before any connection object exists and is refused again on every retry after the exception is caught. It is never cached or retrievable, and its connector is never resolved. The same holds for MySQL, MariaDB, SQL Server, file-based SQLite and connections built by `DB::extend()`, and for Redis. A connection opened by a service provider during bootstrap is refused, and an unsafe configuration stops the bootstrap before any provider registers (25 passed). Server targets used the non-routable 192.0.2.10; no SQLite file was created | S0-T06 implementation report | None | Not applicable |
| AC-06 | `vendor/bin/pest --testsuite=PostgreSql` (automated); operator procedure [postgresql-operator-verification.md §7](../../development/postgresql-operator-verification.md#7-pgsql-only-test-group-s0-t06) (manual) | Passed (automated part); manual (PostgreSQL) | On SQLite the four `pgsql` group tests are reported as skipped with the reason (`4 skipped`, exit 0). The operator run against PostgreSQL has not been performed | S0-T06 implementation report | Operator run after cherry-pick | Not applicable |
| AC-07 | Operator procedure [postgresql-operator-verification.md §7](../../development/postgresql-operator-verification.md#7-pgsql-only-test-group-s0-t06) and §1–§5 | manual (PostgreSQL) | Not run by the agent (P-D49) | — | Operator run after cherry-pick | Not applicable |
| AC-08 | `tests/Feature/ProductionQueueTopologyTest.php`, `tests/Feature/RedisConfigurationProbeTest.php` (automated); [redis-operator-verification.md §2–§3](../../development/redis-operator-verification.md#2-logical-database-and-prefix-separation-ac-02-ac-03) (manual) | Passed (automated part); manual (Redis) | Four distinct database/prefix pairs (0–3) for local and staging fixtures, the five source queues on the `queue` connection, worker timeout 60 s < `retry_after` 90 s, all passing (exit 0). Live separation not run by the agent | S0-T06 implementation report | Operator key listing after cherry-pick | Not applicable |
| AC-09 | `tests/Feature/Harness/StrictEloquentModeTest.php` | Passed | Lazy loading of an unloaded relation raises `LazyLoadingViolationException`; silently discarded and missing attributes are refused (5 passed, exit 0) | S0-T06 implementation report | None | Not applicable |
| AC-10 | [testing-and-quality-gates.md §5.6](../../development/testing-and-quality-gates.md#56-quality-gates-and-run-procedure-s0-t06) run procedure, followed by S0-T06 | Passed | Baseline before changes: 28 tests, 182 assertions, exit 0. Final: 103 passed, 4 skipped, 727 assertions, exit 0. The original 28 tests still pass with 182 assertions. `composer quality` exits 0. Isolation evidence, PHP version, commands, exit statuses, skips and manual checks are reported | S0-T06 implementation report | None | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [infrastructure-and-integrations.md §4–§5](../../architecture/infrastructure-and-integrations.md#4-postgresql); [testing-and-quality-gates.md](../../development/testing-and-quality-gates.md); [local-environment.md](../../development/local-environment.md) |
| Stage plan | [stage-0-foundation.md](../../plans/stage-0-foundation.md) |
| Related issues | [S0-T02](S0-T02-laravel-application-skeleton.md), [S0-T03](S0-T03-postgresql-baseline-and-extensions.md), [S0-T04](S0-T04-redis-separation-and-queue-topology.md), [S0-T05](S0-T05-filament-and-frontend-toolchain.md) (prerequisites); [S0-T08](S0-T08-continuous-integration.md) (runs the harness in CI); [S1-T01](../stage-1/S1-T01-user-identity.md), [S1-T14](../stage-1/S1-T14-activity-logging-foundation.md), [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md), [S1-T16](../stage-1/S1-T16-domain-value-types-and-model-conventions.md), [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S4-T01](../stage-4/S4-T01-visitor-identity-and-owner-context.md) (first service-dependent consumers) |
| Related specifications | [`docs/issues/stage-0/S0-T03-postgresql-baseline-and-extensions.md`](S0-T03-postgresql-baseline-and-extensions.md); [`docs/issues/stage-0/S0-T04-redis-separation-and-queue-topology.md`](S0-T04-redis-separation-and-queue-topology.md); [S0-T08](S0-T08-continuous-integration.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | Test run procedure and register entries, as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
