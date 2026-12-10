# Testing and Quality Gates

> **Status: approved verification policy.** The automated test harness and the developer quality gates were established by S0-T06 (§5.5–§5.6). S0-T08 established the GitHub Actions CI workflow (§5.8); its hosted runs are verified by the operator, and no verification service exists. The rows of §6 remain **Unverified** until their owning issues run them. PRE-003 performed documentation checks only.
>
> **Supersession (operator decision P-D49, recorded in [decision-traceability.md §9.1](../decisions/decision-traceability.md#91-updated-decision-gate-guidelines-p-d49)).** Automated agent verification runs only on PHP 8.3 with SQLite in-memory and Laravel's in-process drivers. PostgreSQL and Redis behaviour is verified **manually by the operator** after cherry-picking. This replaces the historical policy that required agents to run integration tests against isolated, disposable PostgreSQL and Redis services. PostgreSQL remains the only production database and Redis the production runtime service.

## 1. Purpose and scope

The canonical policy for future verification: the verification layers, the vocabulary for test status, the automated agent test environment and the operator's manual PostgreSQL and Redis checks, the source-required verification matrix with owners, accessibility acceptance, when Blueprint planning or a security audit is required, and the release gate.

## 2. Source authority

[SPEC][spec] §18 L395–403 (required tests), L312 (accessibility), L380 (dependency gates); [TPL][tpl] §5, §7 Data services and Testing, §8.5, §8.6, §10, §11, C7; operator decision P-D49; the accepted architecture documents.

SPEC L380 requires testing on real PostgreSQL and Redis rather than SQLite. Under P-D49 that requirement is met by the operator's manual PostgreSQL and Redis checks after cherry-picking (§5.3), not by agent-run integration tests. SQLite in-memory is an isolated agent test environment, never a supported production database, and it never establishes PostgreSQL or Redis semantics.

## 3. Verification status vocabulary

| Status | Meaning |
| --- | --- |
| **Proposed** | Suggested during analysis; not yet part of any acceptance criteria |
| **Required** | Named by SPEC, an architecture contract or an issue's acceptance criteria |
| **Executed** | Actually run, with command, environment and exit status recorded |
| **Passed** | Executed and met its expected result |
| **Failed** | Executed and did not meet its expected result |
| **Unverified** | Required but not executed — never reported as passed |
| **Accepted limitation** | Not executed, and the operator explicitly accepted the limitation. Acceptance does **not** establish that the untested behaviour works (TPL §11) |
| **manual (PostgreSQL)** | Reporting status for an acceptance criterion, or the part of one, that depends on PostgreSQL behaviour. The agent lists the exact operator check; it is neither an automated pass nor an automated failure. The operator records Passed or Failed after running it |
| **manual (Redis)** | The same for behaviour that depends on Redis |

Describing a test, writing it, or listing it here never makes it passed. An acceptance criterion with an automated part and a manual part is reported part by part, and is not Passed until the operator has recorded a passing result for its manual part (TPL §10, C7 items 10–11).

## 4. Verification layers

| Layer | Purpose | Automated agent environment (PHP 8.3) | Operator manual verification after cherry-pick |
| --- | --- | --- | --- |
| Pure unit | Value types, enums, pure functions | No services | — |
| Architecture | Layer rules (models never read the panel; resources call actions) | No services | — |
| Migration | Every migration runs up and down | SQLite in-memory; PostgreSQL-only DDL is skipped by its driver guard | **manual (PostgreSQL)**: the complete production schema migrates on PostgreSQL |
| PostgreSQL constraint and behaviour | CHECK, FK actions, partial and expression unique indexes, XOR, `NULLS NOT DISTINCT`, JSONB operators, identity generation, PostGIS, pgvector, tsvector, unaccent | Tests skip unless the driver is `pgsql`; the application-level part (validation, actions) is tested on SQLite | **manual (PostgreSQL)**: each issue lists its checks |
| Redis behaviour | Queues and workers, sessions and their revocation, permission cache, rate limits, cache invalidation, separated databases and prefixes | In-process drivers (`array` cache and session, `sync` queue); never presented as Redis evidence | **manual (Redis)**: each issue lists its checks |
| HTTP and authorization feature | Direct routes, policies, scopes, panel admission | SQLite in-memory, in-process drivers | — unless the behaviour depends on PostgreSQL or Redis |
| Filament / Livewire interaction | Resources, relation managers, bulk actions, Livewire requests | SQLite in-memory, in-process drivers | — unless the behaviour depends on PostgreSQL or Redis |
| Domain workflow | Actions, state transitions, transactions, outbox persistence | SQLite in-memory transactions and rollback | **manual (PostgreSQL)** where the behaviour depends on PostgreSQL constraints, locking or isolation |
| Concurrency | Locking, stale versions, competing approvals, claim races | Deterministic sequential tests of the application guard (for example a stale `base_version`); never a claim of real concurrency on SQLite | **manual (PostgreSQL)**: real concurrent transactions and row locks |
| Job, event and listener | Idempotency, version-awareness, retries | `sync` queue and fakes; duplicate delivery simulated by invoking a handler twice | **manual (Redis)**: real workers, retries, `retry_after` and recovery |
| Integration fakes | AI providers, Bunny, OAuth, Turnstile, mail, webhooks | Fakes; sandbox only when authorized | — |
| Manual accessibility | WCAG 2.2 AA target checks (§7) | — | Running UI |
| Operational rehearsal | Deployment, worker restart, backup restore, deletion replay | Never run by an agent | Operator-run procedure in an approved environment |
| Static analysis and formatting | Larastan, Pint | No services | — |
| Dependency acceptance | Resolution, audit, review ([dependencies-and-compatibility.md](dependencies-and-compatibility.md#6-acceptance-procedure)) | Disposable project, PHP 8.3 | — |
| Documentation-only | Link, anchor, table, identifier and scope checks | No application test | — |

## 5. Isolation and baseline rules

The heading keeps its historical name so existing links remain valid. Its content is the P-D49 policy.

### 5.1 Automated agent environment

**Contract** ([TPL][tpl] C7; [local-environment.md](local-environment.md)):

1. PostgreSQL is the only production database and Redis the production runtime service. Agents never connect to PostgreSQL, MySQL, MariaDB, Redis or any other database or cache server — not for tests, migrations, seeding, tinker or inspection.
2. Every agent test and migration run uses PHP 8.3 (`php -v` reports 8.3.x, or the `php8.3` binary), with `pdo_sqlite`, and this configuration: `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`, `CACHE_STORE=array`, `SESSION_DRIVER=array`, `QUEUE_CONNECTION=sync`, `MAIL_MAILER=array`, and the `null` broadcaster (or the repository's equivalents). File-based SQLite is never used. If PHP 8.3 is unavailable the run stops; if `pdo_sqlite` is missing the affected verification stops.
3. Before any migration or test run, the effective configuration is inspected and must resolve to SQLite `:memory:` and the in-process drivers ([local-environment.md](local-environment.md#7-preflight-before-migrations-or-integration-tests)). If anything resolves to PostgreSQL, Redis or another server, no test runs. There is no fallback to a real service.
4. Destructive commands (`migrate:fresh`, `db:wipe`, `db:seed`, destructive SQL) may target only the in-memory SQLite test database.
5. **Baseline first:** run the relevant focused tests before changing code, so pre-existing failures are distinguishable.
6. Afterwards run the focused tests, then the broader suite the scope requires. Fixing every failure the change causes is part of the task.
7. Never skip, delete or weaken a valid test, apart from the driver-based skips in §5.2. Never weaken a migration, constraint, authorization rule or application behaviour to accommodate SQLite.
8. Report the PHP version, the effective test configuration, exact commands, baseline and final results (pass/fail counts, failing test names and messages verbatim), the tests skipped on SQLite and why, and the manual PostgreSQL and Redis checks for the operator.

Pure unit tests need no database. Documentation-only tasks never run application tests.

### 5.2 PostgreSQL-only behaviour on SQLite

1. Migrations must run on SQLite. PostgreSQL-only DDL — extensions, PostGIS and pgvector columns, partial or expression indexes, CHECK constraints, generated identity options and similar — is guarded by the connection driver so it runs only on `pgsql`. The PostgreSQL branch stays complete and is the production schema; no constraint or index is dropped from it to make SQLite pass.
2. PostgreSQL behaviour is never faked on SQLite. A test that needs PostgreSQL-specific SQL, extensions, constraints or concurrency skips unless the driver is `pgsql`, using the repository's mechanism (for example a Pest group). The operator can run it against the approved PostgreSQL verification environment, and it becomes a **manual (PostgreSQL)** check.
3. Mocks never substitute for database semantics. Where a fake proves only the application's handling, the acceptance criterion names the remaining manual check.
4. Where a portable migration representation is materially unresolved, its design belongs to the owning issue's intake; no compatibility schema or duplicate migration is invented in advance. Package-owned migrations remain subject to actual discovery (VER-02).

### 5.3 Operator manual PostgreSQL and Redis verification

1. Every issue specification lists its issue-specific **manual (PostgreSQL)** and **manual (Redis)** checks: what to run, against which approved verification environment, and what result proves the behaviour.
2. The operator runs them after cherry-picking. An agent report lists them; it never reports them as passed.
3. An issue is not **Done** until its required manual checks have passed, and a stage or release gate that requires that evidence is not satisfied without it (TPL §7.1, §11).
4. Manual checks of destructive behaviour run only in an environment the operator has approved as disposable.

### 5.4 Fail-closed behaviour

Running tests with in-process drivers never relaxes fail-closed authorization or integrity behaviour. Where the production behaviour depends on Redis (for example session revocation that must fail closed), the automated test proves the application's fail-closed handling with a failing fake, and the real Redis behaviour is a manual check.

### 5.5 Test harness and PostgreSQL-only test group (S0-T06)

The harness implements §5.1 and §5.2 in the repository. Every later issue writes its tests on top of it and never bypasses the preflight.

| Component | Contract |
| --- | --- |
| Runner | Pest **4.7.8** on PHPUnit **12.5.33** ([dependencies-and-compatibility.md §11.20](dependencies-and-compatibility.md#1120-quality-tooling-and-test-harness-acceptance-s0-t06)). `phpunit.xml` defines the suites `Unit`, `Feature`, `Architecture` and `PostgreSql`. Class-based PHPUnit tests run unchanged under Pest; new tests may be Pest closures. `tests/Pest.php` binds closure tests in `tests/Feature` to `Tests\TestCase` |
| Test configuration | `phpunit.xml` `<env>` entries (none forced) and the non-secret fixture `tests/fixtures/testing.env`, which `Tests\TestCase` loads instead of any application-root `.env` or `.env.testing`: `APP_ENV=testing`, `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`, `DB_URL=` (empty), `QUEUE_FAILED_DATABASE=sqlite`, `CACHE_STORE=array`, `SESSION_DRIVER=array`, `QUEUE_CONNECTION=sync`, `MAIL_MAILER=array`, `BROADCAST_CONNECTION=null` |
| Suite preflight | `tests/bootstrap.php` runs once per test process before any test. It requires PHP 8.3, `pdo_sqlite` and no cached configuration (`bootstrap/cache/config.php` or `APP_CONFIG_CACHE`). It installs the guards on a probe application, boots it from the fixture and checks its effective configuration. On any failure the run stops with exit status 1 and the message `No test, migration or database operation was run.` |
| Guards, installed before bootstrap | `Tests\TestCase::createApplication()` calls `Tests\Support\TestEnvironmentPreflight::protect()` on every test application **before its kernel bootstraps**, then repeats the effective-configuration check. The guards are: (1) the effective configuration is checked as soon as it loads (`afterBootstrapping(LoadConfiguration)`), before any service provider registers or boots, and a refusal stops the bootstrap; (2) every connection is authorized by `Tests\Support\GuardedConnectionFactory` (the extended `db.factory`) before any connection object, connector or PDO exists. Only SQLite `:memory:` is authorized, plus the identified target in operator mode, so a refused connection is never cached and is refused again on every retry, including after the caller catches the exception; read/write split configurations are refused; (3) a `ConnectionEstablished` backstop covers resolvers added through `DB::extend()`: it removes the refused instance from the database manager, then refuses; (4) resolving the Redis manager (`redis`, `redis.connection`, Redis cache stores and queue connections) is refused on every attempt, and no manager or connection is ever built; (5) destructive commands (`migrate*`, `db:wipe`, `db:seed`, `schema:dump`) and migration runs are refused unless the default connection is SQLite `:memory:` (FR-07) |
| Effective configuration checked | `app.env`; `database.default` and its connection (driver `sqlite`, database `:memory:`, empty URL — file-based SQLite and URLs refused); `queue.failed.database`; `cache.default` and its store driver; `session.driver`; `queue.default` and its connection driver; `mail.default` and its transport; `broadcasting.default`; cached configuration |
| Inherited variables | Laravel reads `$_SERVER` before `$_ENV`, so a variable exported by the shell wins over a PHPUnit `<env force="true">` entry. The harness therefore never relies on forced entries or on the shell: any inherited override that changes a checked value makes the preflight refuse |
| Subprocess isolation | Subprocesses (the S0-T04 Redis configuration probe and the nested negative runs) start with a scrubbed environment. Symfony Process merges the parent environment, so every inherited variable is explicitly unset and only `PATH`, `HOME`, `TMPDIR` and the case under test are passed. Server addresses in negative tests use the non-routable documentation address `192.0.2.10` (RFC 5737) and are never contacted |
| Test-only models | `tests/Support/StrictMode` (strict-mode verification); test-local tables exist only in the SQLite in-memory database |

**PostgreSQL-only group.** Tests in `tests/PostgreSql` belong to the Pest group `pgsql`. `skipUnlessPostgreSql()` (in `tests/Pest.php`) reads configuration only and skips the test unless the default connection's driver is `pgsql`. On SQLite each is reported as **skipped** with the reason, never as passed, and remains a **manual (PostgreSQL)** check. The S0-T06 group holds the S0-T03 baseline checks: PostgreSQL major version 18, the `postgis`, `vector` and `unaccent` extensions and their functions, and rejection (SQLSTATE `23505`) of a second row with the same null-bearing bucket under a `NULLS NOT DISTINCT` unique constraint (VER-03, VER-13). Later issues add their PostgreSQL-specific tests to this directory or group.

**Operator PostgreSQL mode (operator only; never run by an agent).** The same group runs against PostgreSQL only when every condition holds; otherwise the preflight refuses before any test:

1. `RUTABAJA_OPERATOR_PGSQL_VERIFICATION=1` is set in the process environment (it never appears in committed test configuration);
2. the run selects only `--group=pgsql`;
3. `DB_CONNECTION=pgsql` and no `DB_URL`;
4. `RUTABAJA_OPERATOR_PGSQL_TARGET` names the configured target exactly as `<host>/<database>`;
5. cache, session, queue, mail and broadcasting still resolve to the in-process drivers; Redis stays refused; destructive commands and migration runs stay refused (the group uses read-only queries and a temporary table inside a rolled-back transaction).

The target must be an operator-approved disposable verification database on which the S0-T03 migrations have run ([postgresql-operator-verification.md §2](postgresql-operator-verification.md#2-application-migrations-on-empty-database-ac-02-ac-08-consolidates-s0-t02)). The target variable is a positive operator acknowledgement, not evidence of isolation (§5.3; [local-environment.md §5](local-environment.md#5-environment-separation-and-isolation)). Procedure and evidence: [postgresql-operator-verification.md §7](postgresql-operator-verification.md#7-pgsql-only-test-group-s0-t06).

### 5.6 Quality gates and run procedure (S0-T06)

| Tool | Installed version | Configuration |
| --- | --- | --- |
| Pest | 4.7.8 (PHPUnit 12.5.33) | `phpunit.xml`, `tests/Pest.php`, `tests/bootstrap.php` |
| Larastan | 3.16.0 (PHPStan 2.4.0) | `phpstan.neon`: **level 5**, `phpVersion: 80300`, paths `app`, `bootstrap/app.php`, `bootstrap/providers.php`, `config`, `database`, `routes` |
| Pint | 1.32.3 | `pint.json`: preset **`laravel`** |

**Larastan level and exceptions (D39).** The operator approved level 5 and the `laravel` preset at the S0-T06 Decision Gate ([decision-traceability.md §8.18](../decisions/decision-traceability.md#818-static-analysis-level-formatting-preset-and-normalization-d39-d40-s0-t06)). Level 5 is the strictest level at which the accepted code shows no finding other than Larastan's `env()`-outside-configuration rule. Higher levels report findings in accepted S0-T04 code (level 6: one; levels 7–8: three more; levels 9–10: 40 in total, mostly `mixed` configuration values). Raising the level needs typed changes to that code and a new decision.

Exactly two exceptions exist, each limited to the rule `larastan.noEnvCallsOutsideOfConfig`, one file and its existing number of occurrences:

| File | Count | Justification |
| --- | --- | --- |
| `app/Support/RedisConnectionDefinitions.php` | 17 | `configure()` is called only from `config/database.php` while configuration loads, so `config:cache` captures its values |
| `app/Support/RedisRuntimeConfigurationPolicy.php` | 1 | `env('APP_NAME')` is only the fallback of `config('app.name')`, which `config/app.php` always defines |

A new `env()` call in either file is reported (`ignore.count`), as is one in any other file and an exception that stops matching. There is no baseline file and no wildcard. Tests are not analysed in S0-T06.

**Pint (D40).** `composer lint` checks the whole repository without changing files. Under D40 the 28 files in accepted S0-T02…S0-T05 code that did not match the `laravel` preset were normalized once, formatting only, in S0-T06's commit. No exclusion or custom rule hides a finding. `composer lint` passes on all 63 files. From now on, files a task changes must pass `vendor/bin/pint --test <files>`, and the whole-repository check must stay green.

| Command | Runs | Notes |
| --- | --- | --- |
| `composer test` | `php artisan config:clear`, then `php artisan test` (Pest, all suites) | The `pgsql` group is reported as skipped |
| `composer test:arch` | `pest --testsuite=Architecture` | §5.7 rules |
| `composer analyse` | `phpstan analyse` with the testing environment and in-process drivers set through `@putenv` | Larastan boots the application without opening a connection |
| `composer lint` | `pint --test` | Non-mutating |
| `composer deps:audit` | `composer audit --locked` | |
| `composer quality` | `deps:audit`, `analyse`, `test`, `lint`, in that order | Stops at the first failure and returns its non-zero exit status; exits 0 on the S0-T06 commit |

Every gate runs on PHP 8.3 (`php -v` reports 8.3.x, or the `php8.3` binary invokes Composer) with `pdo_sqlite` and no service. S0-T08 runs the same commands in CI after `composer install` (§5.8); the harness refuses any other configuration.

**Run procedure (FR-11).**

1. Confirm PHP 8.3 and `pdo_sqlite`; run `php artisan config:clear` in the task worktree.
2. Before changing code, run the focused baseline (`vendor/bin/pest <paths>` or `--filter`) and record pre-existing failures.
3. After the change, run the focused tests, then `composer test`, `composer analyse`, `vendor/bin/pint --test <changed files>` and `composer deps:audit`.
4. Report the PHP version, the effective configuration (the suite preflight accepted it; `Tests\Feature\Harness\TestEnvironmentGuardTest` asserts it), each command with its exit status, pass, fail and skip counts, every skipped test with its reason, failures verbatim, and the manual (PostgreSQL) and manual (Redis) checks for the operator (§5.3).

### 5.7 Architecture rules (S0-T06)

`tests/Architecture/LayerDependencyTest.php` encodes the Stage 0 layer rules of [overview.md §4.1](../architecture/overview.md#41-layer-responsibilities-and-dependency-direction):

- `App\Models`, `App\States`, `App\Enums`, `App\Observers` and `App\Domain` never read the current Filament panel (`Filament\Facades\Filament`, `filament()`, `App\Filament\Support\PanelContext`).
- `App\Actions`, `App\Domain`, `App\Models`, `App\States`, `App\Enums` and `App\Observers` never depend on `Filament` or `App\Filament`.
- Dependency direction is inward: the model layer never uses `App\Actions`, `App\Domain`, `App\Http` or `App\Filament`; `App\Domain` never uses `App\Actions`, `App\Http` or `App\Filament`; `App\Actions` never uses `App\Http` or `App\Filament`.

Each rule is declared per namespace, because with Pest 4.7.8 an expectation over an array of namespaces passes vacuously when one of them has no classes. A companion test proves the selection includes the accepted `App\Models\User`. "Resources call actions" cannot be encoded before the base resources exist; S1-T05 extends the suite. No exception is authorized.

### 5.8 Continuous integration (S0-T08)

The CI platform is **GitHub Actions** on GitHub-hosted Linux runners (OQ-03, decision D45; [decision-traceability.md §8.21](../decisions/decision-traceability.md#821-continuous-integration-platform-and-verification-boundary-d45d48-s0-t08)). CI runs the same gates as §5.6 in the same environment as agent tests (D46): PHP 8.3, SQLite `:memory:` and Laravel's in-process drivers. A CI pass is never PostgreSQL or Redis evidence; those checks stay the operator's (§5.3).

**Workflow.** `.github/workflows/ci.yml`, workflow `CI`, a single job `quality` named "Quality gates (PHP 8.3, SQLite in-memory)".

| Topic | Configuration |
| --- | --- |
| Triggers | `pull_request` (every pull request, from the repository's own branches and from forks) and `push` to `main`. No manual, scheduled, release or `pull_request_target` trigger |
| Runner | `ubuntu-24.04` (GitHub-hosted); `timeout-minutes: 20`; no matrix, no job container, no service containers |
| Runtime | `shivammathur/setup-php` with `php-version: '8.3'`, `coverage: none`, the `fail-fast` flag, and extensions `ctype, dom, fileinfo, iconv, intl, mbstring, openssl, pdo_sqlite, redis, simplexml, sqlite3, tokenizer, xml, xmlreader, xmlwriter, zip` (the locked graph's `ext-*` requirements, `pdo_sqlite` for the harness, PhpRedis per D27; nothing connects to Redis) |
| Composer | 2.10.2, pinned with its SHA-256 checksum (`5ee7125f…d28027`, the published `composer.phar.sha256sum`), the version agents verify with |
| Shell | `bash` for every `run` step (`bash --noprofile --norc -eo pipefail`) |
| Caching | None. Dependencies are downloaded on every run from the public registries |
| Frontend | No `npm ci` or `npm run build`: the S0-T08 scope freeze does not add a frontend build check, and the test suite needs no built assets |

**Steps, in order.** Each step must succeed before the next runs.

| # | Step | Command or action | Fails when |
| --- | --- | --- | --- |
| 1 | Check out repository | `actions/checkout`, `persist-credentials: false` | Checkout fails |
| 2 | Set up PHP 8.3 | `shivammathur/setup-php` (above) | PHP, an extension or Composer cannot be set up, or the Composer checksum does not match |
| 3 | Assert PHP 8.3 runtime and clean workspace | `php -v`, `composer --version`; PHP major.minor must be 8.3; `pdo_sqlite` and `redis` loaded; no application-root `.env`; no `bootstrap/cache/config.php` | Any assertion fails |
| 4 | Validate Composer manifest and lockfile | `composer validate --strict` | The manifest is invalid or the lockfile is out of date |
| 5 | Install locked dependencies | `composer install --no-interaction --no-progress --prefer-dist`, with step environment `APP_ENV=testing`, `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`, `DB_URL=` (empty), `QUEUE_FAILED_DATABASE=sqlite`, `CACHE_STORE=array`, `SESSION_DRIVER=array`, `QUEUE_CONNECTION=sync`, `MAIL_MAILER=array`, `BROADCAST_CONNECTION=null` | A locked package cannot be installed, or a `post-autoload-dump` hook (`package:discover`, `filament:upgrade`) fails |
| 6 | Check platform requirements | `composer check-platform-reqs` and `composer check-platform-reqs --lock` | The runtime does not satisfy the installed or locked graph |
| 7 | Test-environment preflight (fail-closed) | `composer test -- tests/Feature/TestingEnvironmentConfigurationTest.php` | The S0-T06 bootstrap preflight refuses (§5.5) or the effective-configuration assertion fails |
| 8 | Run quality gates | `composer quality`: `deps:audit`, `analyse`, `test`, `lint` (§5.6) | Any gate returns non-zero |

**Test isolation.** No step defines or contacts a PostgreSQL, Redis or other database or cache server. The step 5 environment exists only so that the Composer hooks, which boot the application, run under the testing environment with in-process drivers (the S0-T06 and S0-T07 install procedure, [dependencies-and-compatibility.md §11.20](dependencies-and-compatibility.md#1120-quality-tooling-and-test-harness-acceptance-s0-t06)); it is not set for any later step. Steps 7 and 8 use only the committed test configuration: `phpunit.xml` `<env>` entries (which take precedence over `tests/fixtures/testing.env`), the fixture, and the harness guards. The `pgsql`-group tests (eleven: four from S0-T06, seven from S1-T01) are reported as skipped; they are manual (PostgreSQL) checks. The operator PostgreSQL mode (`RUTABAJA_OPERATOR_PGSQL_VERIFICATION`) is never set in CI. No application-root `.env` is created and nothing persists after the job: there is no cache, no artefact and no database file.

**Preflight placement.** Step 7 runs the preflight in its own process before any other test or migration. It is needed because, inside `composer quality`, the `analyse` script's `@putenv` values (the same safe testing values) remain in Composer's environment and reach the subsequent `test` script, overriding a misconfigured test environment instead of letting the preflight refuse it. That interaction only ever forces the safe configuration; step 7 is the check that proves the committed configuration itself.

**Failure behaviour.** Every step fails the job on a non-zero exit status; there is no `continue-on-error` or other suppression. `composer quality` stops at its first failing gate and returns that gate's status. `composer audit --locked` fails on any security advisory and, with Composer 2.10's default policy, on abandoned packages; no advisory is ignored (no `audit.ignore` configuration exists). The job is the only job, so its result is the workflow conclusion. A timeout cancels and fails the run.

**Security boundaries.**

- `permissions: contents: read` at workflow level; no job widens it. The automatic `GITHUB_TOKEN` is therefore read-only. It is not persisted in the checkout (`persist-credentials: false`) and is otherwise used only by `setup-php` for its downloads (the action's default `github-token` input).
- No repository, organization or environment secret or variable is used. CI variables documented here: **none**. No credential is shared with development, staging or production.
- No workflow expression (`${{ … }}`) appears in the workflow, so no pull-request metadata is interpolated into a shell command. Pull requests run with the `pull_request` event's restricted fork permissions; `pull_request_target` is not used.
- Every action is pinned to a full commit SHA with its release in a comment; Composer is pinned to a version and checksum. Pins at S0-T08:

| Action | Release | Commit SHA | Provenance check |
| --- | --- | --- | --- |
| `actions/checkout` | v7.0.1 (2026-07-20) | `3d3c42e5aac5ba805825da76410c181273ba90b1` | Lightweight tag → commit; GitHub reports the commit signature as verified |
| `shivammathur/setup-php` | 2.40.0 (2026-10-08) | `eb7c497e18156a6bbabfef1d3a82760b9eda3962` | Annotated tag → commit; GitHub reports the commit signature as verified |

- No deployment, release, publishing or artefact-upload step, no external reporting and no telemetry integration.

**Hosted verification procedure (operator).** Agents never push, open pull requests or dispatch workflows (D47). After the gate authorizes integration:

1. Integrate the accepted commit into `main` and push it. The push to `main` starts the `CI` workflow.
2. In the repository's Actions tab, open the run and record: run ID and URL; the commit SHA it reports; the runner image and version printed in the "Set up job" step; the PHP and Composer versions from step 3; step 5's install summary; step 7's preflight result; the step 8 output for the audit (`No security vulnerability advisories found.`), Larastan (`[OK] No errors`), Pest (pass and skip counts, with the `pgsql` skips — four before S1-T01, eleven after it) and Pint (`PASS` with the number of files checked); and the workflow conclusion.
3. Deliberately failing runs (S0-T08 AC-03, AC-04) use a scratch branch and a pull request against `main`, never `main` itself, and are closed without merging. For AC-03, change one `<env>` value in `phpunit.xml` to a server store (for example `DB_CONNECTION` to `pgsql`); step 7 must fail with `[S0-T06 test preflight] … No test, migration or database operation was run.` For AC-04, add a Pint violation to a PHP file; step 8 must fail at `lint`. Delete the scratch branch afterwards.
4. Record the evidence in the S0-T08 specification's verification evidence table.

**Troubleshooting.**

| Symptom | Likely cause and action |
| --- | --- |
| Step 2 fails on the Composer checksum | The pinned phar changed or the pin was edited; never remove the checksum to make it pass |
| Step 3 reports a PHP version other than 8.3 | The `php-version` input or the runner image changed; restore PHP 8.3 (no version matrix) |
| Step 4 reports the lock file is not up to date | `composer.json` changed without an approved lockfile update; fix it in the owning task, never by running `composer update` in CI |
| Step 5 asks for credentials or receives HTTP 401/403 | A private or licensed repository (for example Blueprint) entered the graph; this violates FR-08 and needs a decision, never CI credentials |
| Step 7 prints `[S0-T06 test preflight]` | The committed test configuration no longer resolves to SQLite `:memory:` and in-process drivers; fix the configuration, never the harness |
| Step 8 fails in `deps:audit` | A new advisory or an abandoned package; assess it under VER-01 and update through an approved dependency decision |
| Step 8 fails in `analyse`, `test` or `lint` | Reproduce locally with the same `composer` script on PHP 8.3 (§5.6) |
| An action needs updating | Resolve the new release tag to its commit SHA from the action's own repository, review the release, and update the pin and comment together |

Reproducing CI locally means running the step 3–8 commands in the task worktree on PHP 8.3 (§5.6 run procedure); no workflow emulator or container is used.

## 6. Source-required verification matrix

Every row is **Required** and **Unverified**. The listed issues own the verification; later release issues re-verify across the system. In the Layer column, **manual (PostgreSQL)** and **manual (Redis)** mark the part the operator verifies after cherry-picking (§5.3); every other layer runs in the automated agent environment (§5.1).

| Area | Architecture contract | Owning issues | Layer | Expected observable behaviour | Open questions | VER |
| --- | --- | --- | --- | --- | --- | --- |
| Cross-business isolation | [IDN §11](../architecture/identity-and-authorization.md#11-planned-verification) | S1-T05, S2-T07…S2-T11, S3-T08, S7-T01 | HTTP, Filament | Business A cannot view, edit, delete, attach or export Business B's records (L397) | — | — |
| Cross-traveler isolation | [TRV §11](../architecture/travelers-trips-and-sharing.md#11-planned-verification) | S4-T01…S4-T05, S4-T10, S7-T01 | HTTP, Filament | Traveler A cannot reach Traveler B or guest data | — | — |
| Direct-route authorization | [FIL §7](../architecture/filament-panels-and-resources.md#7-authorization-in-panels) | S1-T04, S1-T05, S7-T01 | HTTP | Hidden navigation never grants access | — | — |
| Relation managers | [FIL §7](../architecture/filament-panels-and-resources.md#7-authorization-in-panels) | S1-T05, resource owners | Filament | Parent scope plus policies enforced | — | — |
| Bulk actions | [FIL §7](../architecture/filament-panels-and-resources.md#7-authorization-in-panels) | Resource owners, S7-T01 | Filament | Per-record policy enforced | — | — |
| Guessed IDs | [IDN §11](../architecture/identity-and-authorization.md#11-planned-verification) | Resource owners, S7-T01 | HTTP | Foreign IDs rejected | OQ-55a | — |
| Livewire requests | [FIL §7](../architecture/filament-panels-and-resources.md#7-authorization-in-panels) | Resource owners, S7-T01 | Filament | Livewire calls authorized independently | — | — |
| Media endpoints | [MED §6](../architecture/media-and-storage.md#6-ownership-and-authorization) | S3-T08, S3-T09, S7-T01 | HTTP | No cross-owner or unapproved media access | OQ-14b | VER-12 |
| Role and type drift | [IDN §4.2](../architecture/identity-and-authorization.md#42-roles-and-permissions) | S1-T02, S1-T04, S1-T13 | HTTP | Drift grants no panel access | — | VER-05, VER-17 |
| Super-admin protected field | [IDN §4.4](../architecture/identity-and-authorization.md#44-super-admin-authority) | S1-T03, S1-T13, S5-T08 | Feature | Not writable through UI, API or MCP | — | — |
| No publication leakage | [MOD](../architecture/moderation-and-publication.md#publishedcatalog-eligibility) | S3-T05, S3-T07, S5-T04, S5-T05, S5-T08, S6-T02, S6-T05 | Workflow, integration | Drafts and pending edits never reach catalog, cache, media, full-text, embeddings, sitemap, share pages, MCP or webhooks (L398) | OQ-17, OQ-25b | — |
| Non-disruptive moderation | [MOD §3](../architecture/moderation-and-publication.md#catalog-content-lifecycle) | S3-T05, S3-T06 | Workflow | Live row stays published while an edit is pending | — | — |
| Rejected updates | [MOD §4.4](../architecture/moderation-and-publication.md#44-rejection) | S3-T04, S3-T05, S3-T06 | Workflow | Rejection by kind; a rejected update keeps the live version and URL | OQ-59 | — |
| Stale approvals | [MOD §4.3](../architecture/moderation-and-publication.md#43-moderation-concurrency-and-instant-edits) | S3-T03, S3-T05, S3-T06 | Feature (sequential stale-version guard); manual (PostgreSQL) for real concurrent transactions | Stale `base_version` fails; newer edits never overwritten | OQ-56 | — |
| Concurrent instant edits | [MOD §4.3](../architecture/moderation-and-publication.md#43-moderation-concurrency-and-instant-edits) | S3-T06 | Feature; manual (PostgreSQL) for real concurrent transactions | Instant-edited availability neither lost nor overwritten | OQ-56 | — |
| Stale asynchronous jobs | [AI §7.2](../architecture/ai-search-and-mcp.md#72-eligibility-events-and-index-lifecycle) | S3-T09, S5-T05, S6-T02 | Job (`sync` queue, simulated duplicates); manual (Redis) for real worker retries | Version-aware jobs cannot overwrite newer versions | OQ-43 | — |
| Immediate suspension | [MOD §5.2](../architecture/moderation-and-publication.md#52-admission-review-approval-rejection-reapplication-suspension-stage-3) | S3-T04, S3-T07, S6-T02 | Workflow; manual (Redis) for real cached results | Suspension removes all content from eligibility immediately, including cached results | OQ-25b | — |
| Media direct-URL protection | [MED §5](../architecture/media-and-storage.md#promotion-invariants) | S3-T08, S3-T09 | Integration | Unapproved objects unreachable, even by direct URL | OQ-14a, OQ-14b | VER-12 |
| Guest claim single use and idempotency | [TRV](../architecture/travelers-trips-and-sharing.md#guest-claims) | S4-T09 | Workflow (sequential retry and replay); manual (PostgreSQL) for concurrent claims | Single transfer; idempotent retry; replay transfers nothing | OQ-24, OQ-24b | — |
| Owner XOR | [DM §3.4](../architecture/data-model.md#34-owner-xor-pattern) | S4-T02, S4-T03, S4-T05, S4-T06, S4-T09 | Feature (application validation); manual (PostgreSQL) for the CHECK constraint | Exactly one owner on trips, saved items, conversations, consents; none assumed on privacy requests | OQ-22 | — |
| Same-owner trip references | [TRV §4.4](../architecture/travelers-trips-and-sharing.md#44-ownership-model) | S4-T05, S4-T09 | Workflow | A conversation's linked trip has the same owner | — | — |
| Session and token revocation | [IDN §4.6](../architecture/identity-and-authorization.md#46-abuse-protection-and-session-security) | S1-T06, S1-T13, S4-T11 | Feature with in-process drivers and a failing fake (fail-closed handling); manual (Redis) | Revoked on role, type or status change; fail-closed | OQ-46 | VER-16 |
| Erasure and anonymization | [PRV §6](../architecture/privacy-and-security.md#6-account-deletion-and-erasure) | S4-T11, S4-T12, S7-T02 | Workflow | Child rows deleted, sessions and caches invalidated, logs anonymized (L399) | OQ-41, OQ-51 | VER-10, VER-15 |
| Sensitive data exclusion | [PRV §4.3](../architecture/privacy-and-security.md#sensitive-preferences) | S4-T07, S4-T10, S5-T05, S6-T05, S7-T02 | Workflow, integration | Never in persisted prompts, indexes, analytics, webhooks, debug output, admin views, audits or backups beyond policy | OQ-58 | VER-15 |
| Share revocation and expiry | [TRV §5](../architecture/travelers-trips-and-sharing.md#5-trip-sharing) | S4-T04, S6-T15 | HTTP | Revoked or expired tokens return 404 immediately; hash-only storage; field exclusions (L400) | — | VER-19 |
| Owner export isolation | [PRV §5](../architecture/privacy-and-security.md#5-privacy-requests-and-export) | S4-T10, S5-T01 | Workflow | Only the requesting owner's records | OQ-22, OQ-58 | — |
| Consent withdrawal | [PRV §4.3](../architecture/privacy-and-security.md#43-consent) | S4-T06, S4-T07 | Workflow | Encrypted needs nulled on withdrawal in the same transaction | — | — |
| Need- and question-stat privacy | [PRV §4.4](../architecture/privacy-and-security.md#44-anonymous-aggregates) | S4-T08, S5-T07 | Feature; manual (PostgreSQL) for `NULLS NOT DISTINCT` | No person reference; NULLS NOT DISTINCT buckets. Need statistics: buckets under 10 hidden in reports (L216, L251). Question analytics: low counts suppressed (L255) at a threshold not set by SPEC (OQ-60); no number is assumed | OQ-23, OQ-60 | VER-13 |
| Authentication, activity and audit log privacy | [IDN §4.8](../architecture/identity-and-authorization.md#48-authentication-event-logging) | S1-T10, S1-T14, S3-T02 | Configuration review, integration | No IP or user agent persisted; approved redaction boundaries | OQ-05c, OQ-20a | VER-15 |
| Currency and amount constraints | [LOC §5.2](../architecture/localization-geography-and-accessibility.md#52-money) | S2-T01, S2-T09…S2-T11 | Unit, feature; manual (PostgreSQL) for CHECK constraints | Paired amount and currency; amount ≥ 0 | OQ-55b | — |
| Timezones and DST | [LOC §5.1](../architecture/localization-geography-and-accessibility.md#51-timezones-and-schedules) | S2-T01, S2-T10, S4-T02 | Unit, feature; manual (PostgreSQL) for database-side timestamp behaviour | IANA names; correct DST conversion | OQ-55g | — |
| Occurrence materialization | [CAT §4.6](../architecture/catalog-and-taxonomy.md#46-events-and-occurrences) | S2-T10 | Workflow | Concrete occurrences; unique (event_id, start_at) | OQ-12 | — |
| PostGIS distances | [LOC §4.2](../architecture/localization-geography-and-accessibility.md#42-geographic-storage-and-validation) | S2-T01 | Manual (PostgreSQL); tests skip on SQLite | `ST_DWithin` on geography in meters | — | VER-03 |
| Translation fallback | [LOC §3](../architecture/localization-geography-and-accessibility.md#32-translatable-content) | S1-T12, S2-T02 | Feature | Fallback chain; missing Spanish blocks publication | OQ-54 | VER-18 |
| Safe Markdown | [LOC §3.3](../architecture/localization-geography-and-accessibility.md#33-markdown) | S2-T02 | Unit | Raw HTML and unsafe links stripped | — | — |
| Upload attacks | [MED §4.3](../architecture/media-and-storage.md#43-upload-validation-and-processing) | S3-T08 | Integration | MIME/decode validation; no HTML or SVG; oversized pixels rejected | OQ-44b-MED | VER-08 |
| Dual-provider indexing and fallback | [AI §7–§8](../architecture/ai-search-and-mcp.md#8-retrieval-and-provider-switching) | S5-T05, S5-T06 | Integration (fakes) | Both indexes built; missing vectors fall back to keyword | OQ-15, OQ-33 | VER-07 |
| Version-specific vector retrieval | [AI §7](../architecture/ai-search-and-mcp.md#7-embeddings) | S5-T05, S5-T06 | Feature (profile selection); manual (PostgreSQL) for pgvector queries | Different profiles never compared | OQ-15 | — |
| Existing-catalog initial indexing | [AI §7.1](../architecture/ai-search-and-mcp.md#71-initial-indexing-amendment) | S5-T05 | Job | Pre-existing eligible content, businesses included, is indexed | OQ-43 | — |
| Cache eligibility | [INF §8](../architecture/infrastructure-and-integrations.md#8-caching) | S6-T02 | Feature (`array` cache); manual (Redis) | No personal or ineligible content served from cache | OQ-25, OQ-25b | — |
| Offline owner isolation and purge | [PWA §4](../architecture/pwa-and-offline-storage.md#44-purge-triggers) | S6-T14, S6-T15 | Manual, automated | Purge on owner switch (L402); no share pages cached | OQ-48 | VER-19 |
| Restore and deletion replay | [PRV §8](../architecture/privacy-and-security.md#8-backups-and-deletion-replay) | S4-T11 (approved OQ-41 design and erasure-design evidence; no backup infrastructure required), S6-T07, S6-T16 (actual restore and replay verification) | Design review (Stage 4); operational rehearsal (Stage 6) | Erasure design survives restoration (S4-T11); erased data not re-exposed after an actual restore (S6-T07, S6-T16) | OQ-41 | VER-10 |
| Worker restart and recovery | [INF §5.1](../architecture/infrastructure-and-integrations.md#51-queues-and-workers) | S6-T03, S6-T16 | Operational rehearsal; manual (Redis) | No lost or duplicated effects beyond at-least-once | OQ-27, OQ-31 | — |
| MCP tool allowlist | [AI §11](../architecture/ai-search-and-mcp.md#11-admin-mcp-boundary) | S5-T08, S7-T01 | Feature | Prohibited tools unavailable, even to super-admin tokens | OQ-18 | — |
| Production admin hardening | [IDN §4.11](../architecture/identity-and-authorization.md#411-production-admin-hardening) | S7-T04 | Feature, review | The decided hardening is enforced | OQ-28 | — |
| Outbox atomicity | [INF](../architecture/infrastructure-and-integrations.md#transactional-outbox) | S1-T19 | Workflow | Event row commits or rolls back with the domain change | OQ-11h, OQ-43 | — |
| Dependency and package audit | [DEP §6](dependencies-and-compatibility.md#6-acceptance-procedure) | S0-T01, S7-T04 | Dependency acceptance | Audit passes before release | — | VER-01 |
| Manual checks | [LOC §7](../architecture/localization-geography-and-accessibility.md#7-accessible-interfaces-wcag-22-aa-target) | UI owners, S6-T16, S7-T03 | Manual, rehearsal | Keyboard, screen reader, contrast, mobile, localized forms; restore, worker restart, expired tokens, failover (L403) | — | VER-10, VER-11 |

## 7. Accessibility acceptance

WCAG 2.2 AA is an **implementation target, not a certification** ([SPEC][spec] L312). Each UI-owning issue and S7-T03 perform manual verification (VER-11) of:

- keyboard navigation, including cluster tabs;
- screen-reader behaviour;
- focus trapping on slide-overs and focus return on close;
- visible focus;
- mobile layouts and reflow;
- long translated strings;
- labels on every form field;
- errors described in text;
- text state indicators, never colour alone;
- meaningful headings;
- sufficient contrast;
- map coordinates editable without dragging;
- alt text, including localized cover alt text before publication;
- reduced-motion support;
- the accessible offline fallback page.

Package defaults are never relied on. A manual check that did not run is unverified.

## 8. Blueprint, security audit and decision triggers

From [TPL][tpl] §5, §8.5, §8.6, §10 (updated guidelines, P-D49):

| Situation | Requirement |
| --- | --- |
| Large Filament UI work: a new resource with several pages or relation managers, a new panel, or a multi-screen flow — or the operator asks | A separate read-only Filament Blueprint prompt after the scope freeze, before implementation |
| Other Filament work | No separate Blueprint prompt; the agent applies the Blueprint guidelines while implementing |
| High-risk task touching authorization, panel access or tenancy | Security audit (Blueprint's security-audit skill, by the name the installed version uses) as the **last step of the implementation run**, not a separate prompt; in-scope defects in code the task changed are fixed and folded into the task's commit |
| A source-specific audit or review requirement recorded in an issue specification | Kept: it is not removed merely because the issue is not an authorization issue |
| High-risk tier (existing-data migrations, destructive operations, authorization, ownership or tenancy, external integrations, workflow state machines, queue behaviour) | Explicit operator approval of the scope freeze; deployment sequencing and rollback notes; broader test run; a discovery prompt only when an open decision depends on repository facts |
| Repository facts needed | Numbered assumptions in the prompt (adapt if false / stop if false); a read-only discovery prompt only when an operator decision depends on them |
| A blueprint or finding chooses between materially different behaviours or exceeds the scope freeze | New operator decision |
| A required check cannot run | Verification limitation; the issue cannot be accepted unless the operator explicitly accepts the limitation (TPL §11). Acceptance does not establish that the untested behaviour works |
| Required Blueprint planning or audit cannot run (OQ-04) | Specific rule (P-D25): an **explicitly approved alternative verification workflow** is required before the affected work is accepted. A generic acceptance of a limitation is not a silent waiver of this requirement |

No Blueprint command is prescribed here. **S0-T07 outcome (D42):** `filament/blueprint` is **not installed** — its licensed repository requires authentication and no approved anonymous channel exists ([dependencies-and-compatibility.md §11.21](dependencies-and-compatibility.md#1121-boost-and-blueprint-tooling-acceptance-s0-t07)). Its planning guidelines and the name of its security-audit skill are therefore not available or verified, and Boost-generated guidance does not replace them. Every issue whose scope freeze requires Blueprint planning or a Blueprint security audit needs an **explicitly approved alternative verification workflow** before acceptance (P-D25, OQ-04); no Blueprint-required verification is satisfied by S0-T07. A plan produced through the Decision Gate's ordinary blueprint workflow (TPL §8.5) is not execution of Filament Blueprint. When the operator activates a licence, a separately approved task installs the package and records the installed skill names here.

## 9. Release gate

Phase 1 is released only when the critical source tests (§6) have **actually run and passed** in the automated agent environment, the required **manual (PostgreSQL)** and **manual (Redis)** checks have been run by the operator and passed, the dependency and security checks (VER-01, S7-T04) have run and passed, and the release reviews S7-T01…S7-T04 are accepted ([SPEC][spec] L403). A legal or accessibility target is not evidence of external certification (OQ-34, RISK-09).

No PRE-003 application verification has occurred.

## 10. Related documents

Specifications citing this document (94): [S0-T01](../issues/stage-0/S0-T01-dependency-compatibility-register.md), [S0-T02](../issues/stage-0/S0-T02-laravel-application-skeleton.md), [S0-T03](../issues/stage-0/S0-T03-postgresql-baseline-and-extensions.md), [S0-T04](../issues/stage-0/S0-T04-redis-separation-and-queue-topology.md), [S0-T05](../issues/stage-0/S0-T05-filament-and-frontend-toolchain.md), [S0-T06](../issues/stage-0/S0-T06-quality-tooling-and-test-harness.md), [S0-T07](../issues/stage-0/S0-T07-boost-and-blueprint-tooling.md), [S0-T08](../issues/stage-0/S0-T08-continuous-integration.md), [S1-T01](../issues/stage-1/S1-T01-user-identity.md), [S1-T02](../issues/stage-1/S1-T02-roles-permissions-and-shield.md), [S1-T03](../issues/stage-1/S1-T03-super-admin-authority.md), [S1-T04](../issues/stage-1/S1-T04-panel-providers-and-admission.md), [S1-T05](../issues/stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T06](../issues/stage-1/S1-T06-core-authentication-and-abuse-protection.md), [S1-T07](../issues/stage-1/S1-T07-google-sign-in.md), [S1-T08](../issues/stage-1/S1-T08-passkeys.md), [S1-T09](../issues/stage-1/S1-T09-magic-link-sign-in.md), [S1-T10](../issues/stage-1/S1-T10-authentication-event-log.md), [S1-T11](../issues/stage-1/S1-T11-business-registration-and-pending-admission.md), [S1-T12](../issues/stage-1/S1-T12-locale-resolution.md), [S1-T13](../issues/stage-1/S1-T13-admin-user-and-role-management.md), [S1-T14](../issues/stage-1/S1-T14-activity-logging-foundation.md), [S1-T15](../issues/stage-1/S1-T15-persistent-settings-foundation.md), [S1-T16](../issues/stage-1/S1-T16-domain-value-types-and-model-conventions.md), [S1-T17](../issues/stage-1/S1-T17-business-and-category-foundation.md), [S1-T18](../issues/stage-1/S1-T18-approval-request-schema-and-signup-contract.md), [S1-T19](../issues/stage-1/S1-T19-transactional-outbox.md), [S2-T01](../issues/stage-2/S2-T01-money-schedules-and-geospatial-queries.md), [S2-T02](../issues/stage-2/S2-T02-translatable-markdown-and-map-fields.md), [S2-T03](../issues/stage-2/S2-T03-category-taxonomies.md), [S2-T04](../issues/stage-2/S2-T04-tag-dictionary.md), [S2-T05](../issues/stage-2/S2-T05-accessibility-feature-catalog.md), [S2-T06](../issues/stage-2/S2-T06-catalog-content-foundation.md), [S2-T07](../issues/stage-2/S2-T07-business-profiles.md), [S2-T08](../issues/stage-2/S2-T08-places.md), [S2-T09](../issues/stage-2/S2-T09-experiences.md), [S2-T10](../issues/stage-2/S2-T10-events-and-occurrences.md), [S2-T11](../issues/stage-2/S2-T11-offers.md), [S3-T02](../issues/stage-3/S3-T02-field-auditing-and-log-surfaces.md), [S3-T03](../issues/stage-3/S3-T03-approval-request-lifecycle.md), [S3-T04](../issues/stage-3/S3-T04-business-signup-approval-and-suspension.md), [S3-T05](../issues/stage-3/S3-T05-content-submission-and-first-publication.md), [S3-T06](../issues/stage-3/S3-T06-published-content-updates-and-instant-edits.md), [S3-T07](../issues/stage-3/S3-T07-published-catalog-eligibility.md), [S3-T08](../issues/stage-3/S3-T08-media-library-and-image-processing.md), [S3-T09](../issues/stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S3-T10](../issues/stage-3/S3-T10-staged-relations-in-approvals.md), [S3-T11](../issues/stage-3/S3-T11-moderation-review-interfaces.md), [S3-T12](../issues/stage-3/S3-T12-internal-admin-notes.md), [S3-T13](../issues/stage-3/S3-T13-unpublish-archive-restore-and-slug-redirects.md), [S4-T01](../issues/stage-4/S4-T01-visitor-identity-and-owner-context.md), [S4-T02](../issues/stage-4/S4-T02-trips-days-and-items.md), [S4-T03](../issues/stage-4/S4-T03-saved-items.md), [S4-T04](../issues/stage-4/S4-T04-trip-sharing.md), [S4-T05](../issues/stage-4/S4-T05-conversations-storage.md), [S4-T06](../issues/stage-4/S4-T06-consent-ledger.md), [S4-T07](../issues/stage-4/S4-T07-traveler-profiles-and-sensitive-preferences.md), [S4-T08](../issues/stage-4/S4-T08-anonymous-need-statistics.md), [S4-T09](../issues/stage-4/S4-T09-guest-data-claim.md), [S4-T10](../issues/stage-4/S4-T10-privacy-requests-and-export.md), [S4-T11](../issues/stage-4/S4-T11-account-deletion-and-erasure.md), [S4-T12](../issues/stage-4/S4-T12-retention-policy-and-purge-jobs.md), [S5-T01](../issues/stage-5/S5-T01-widgets-and-widget-associations.md), [S5-T02](../issues/stage-5/S5-T02-ai-provider-configuration.md), [S5-T03](../issues/stage-5/S5-T03-published-catalog-ai-projection.md), [S5-T04](../issues/stage-5/S5-T04-full-text-search.md), [S5-T05](../issues/stage-5/S5-T05-dual-provider-embeddings.md), [S5-T06](../issues/stage-5/S5-T06-hybrid-retrieval-and-provider-switching.md), [S5-T07](../issues/stage-5/S5-T07-question-analytics.md), [S5-T08](../issues/stage-5/S5-T08-admin-mcp-server.md), [S6-T01](../issues/stage-6/S6-T01-settings-cluster.md), [S6-T02](../issues/stage-6/S6-T02-caching-and-invalidation.md), [S6-T03](../issues/stage-6/S6-T03-queue-workers-and-job-monitoring.md), [S6-T04](../issues/stage-6/S6-T04-scheduler-and-outbox-operations.md), [S6-T05](../issues/stage-6/S6-T05-outgoing-webhooks.md), [S6-T06](../issues/stage-6/S6-T06-notifications-and-mail-log.md), [S6-T07](../issues/stage-6/S6-T07-backups-and-restore.md), [S6-T08](../issues/stage-6/S6-T08-health-checks-and-environment-indicator.md), [S6-T09](../issues/stage-6/S6-T09-geoip-city-detection.md), [S6-T10](../issues/stage-6/S6-T10-consent-gated-analytics.md), [S6-T11](../issues/stage-6/S6-T11-watchdog-security-review.md), [S6-T12](../issues/stage-6/S6-T12-facehash-avatar-review.md), [S6-T13](../issues/stage-6/S6-T13-administrative-impersonation-decision.md), [S6-T14](../issues/stage-6/S6-T14-pwa-shell-and-trip-list.md), [S6-T15](../issues/stage-6/S6-T15-offline-trip-caching-and-purge.md), [S6-T16](../issues/stage-6/S6-T16-deployment-and-recovery-rehearsal.md), [S6-T17](../issues/stage-6/S6-T17-administrative-impersonation.md), [S6-T18](../issues/stage-6/S6-T18-watchdog-read-only-installation.md), [S6-T19](../issues/stage-6/S6-T19-generated-avatars.md), [S7-T01](../issues/stage-7/S7-T01-authorization-isolation-verification.md), [S7-T02](../issues/stage-7/S7-T02-privacy-and-data-exposure-verification.md), [S7-T03](../issues/stage-7/S7-T03-accessibility-conformance-review.md), [S7-T04](../issues/stage-7/S7-T04-dependency-and-production-security-review.md), [S7-T05](../issues/stage-7/S7-T05-release-bootstrap-and-runbook-finalization.md). All specifications: [issue index](../issues/README.md); documentation map: [docs/README.md](../README.md).

[local-environment.md](local-environment.md) · [issue-driven-development.md](issue-driven-development.md) · [dependencies-and-compatibility.md](dependencies-and-compatibility.md) · [open-questions-and-risks.md](../decisions/open-questions-and-risks.md)

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../decision-gate-template.md>
