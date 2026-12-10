# Local Environment and Verification Environments

> **Status: approved planned contract.** No application or environment file exists in this repository, and no project-specific PostgreSQL database, Redis instance or verification service has been provisioned or verified. This is an absence of verified project infrastructure, not a verified absence of services: no PostgreSQL or Redis service has been contacted. No infrastructure provider (container tooling, local service manager or hosted service) has been chosen. Nothing here has been provisioned or verified.
>
> **Supersession (operator decision P-D49, [decision-traceability.md §9.1](../decisions/decision-traceability.md#91-updated-decision-gate-guidelines-p-d49)).** The supported runtime baseline and the only agent test version is PHP 8.3. Agents test only on SQLite in-memory with in-process drivers and never connect to PostgreSQL or Redis; the operator verifies PostgreSQL and Redis behaviour manually after cherry-picking. The historical requirement for agent-provisioned, disposable PostgreSQL and Redis test services is superseded.

## 1. Purpose and scope

Defines the local development environment and the verification environments: runtime targets, the production PostgreSQL and Redis requirements, the automated agent test environment, the operator's manual verification environment, isolation between environments, dependency installation in worktrees, environment-file and key handling, the evidence required before any migration or test run, destructive-operation boundaries, storage and external-integration defaults.

It does not choose a PostgreSQL or Redis version, a client library, a provider, a CI platform or a credential. Commands appear only as planned procedures with their prerequisites.

## 2. Source authority

[SPEC][spec] §1 L29–35, §14 L293; [TPL][tpl] PROJECT SETTINGS, C3, C5, C6, C7; P-D5 (production services; its agent-testing part superseded by P-D49), P-D9, P-D49; [overview.md](../architecture/overview.md#32-runtime-stack-expected-not-verified); [infrastructure-and-integrations.md](../architecture/infrastructure-and-integrations.md).

## 3. Runtime targets

These are architectural targets, not installed or verified versions (TPL PROJECT SETTINGS). Actual versions are established only from `composer.lock`, installed sources and non-destructive service checks.

| Component | Target | Verification |
| --- | --- | --- |
| PHP | 8.3 — minimum supported version and the only version agents test with (P-D49; supersedes SPEC L29 "PHP 8.4"). No PHP 8.4+ syntax or function is used | S0-T01 resolution; S0-T02 discovery |
| Laravel | 13.x | VER-01 |
| Filament | 5.x | VER-01 |
| Livewire | 4.x, as resolved by Filament | VER-06 — v4.4.12 resolved by Filament v5.12.5 (S0-T05, [§11.19](dependencies-and-compatibility.md#1119-filament-and-frontend-toolchain-acceptance-s0-t05-ver-06)) |
| Tailwind CSS | 4.x | VER-06 — 4.3.5 with Vite 8.4.2 (S0-T05, [§11.19](dependencies-and-compatibility.md#1119-filament-and-frontend-toolchain-acceptance-s0-t05-ver-06)) |
| Pest, Larastan, Pint | Pest v4.7.8 (PHPUnit 12.5.33), Larastan v3.16.0 (PHPStan 2.4.0), Pint v1.32.3 — installed as development dependencies (S0-T06, [§11.20](dependencies-and-compatibility.md#1120-quality-tooling-and-test-harness-acceptance-s0-t06)) | S0-T06 |
| Laravel Boost, Filament Blueprint | Expected development tools | S0-T07; OQ-04 |

## 4. Data services

**Contract** (P-D5, P-D49; TPL §7 Data services, C7; [SPEC][spec] L30, L293):

| Service | Requirement |
| --- | --- |
| PostgreSQL | The **only** production database; the application is coded for it. Required extensions: PostGIS, pgvector (`vector`), unaccent. Required feature: `NULLS NOT DISTINCT` unique constraints (VER-13). PostgreSQL features (CHECK, partial unique indexes, JSONB, identity generation, transactions and locking, PostGIS, pgvector, full-text and accent-insensitive search) are used where the design calls for them |
| Redis | Production runtime service for cache, queue, session and permission cache, each with its own database and prefix; queues `default`, `webhooks`, `media`, `ai`, `maintenance` share the queue database |
| SQLite in-memory | The **agent test database only** (`DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`). Never a production, staging or development database, never file-based, and never evidence of PostgreSQL behaviour |
| In-process drivers | Agent tests only: `CACHE_STORE=array`, `SESSION_DRIVER=array`, `QUEUE_CONNECTION=sync`, `MAIL_MAILER=array`, `null` broadcaster (or the repository's equivalents). Never evidence of Redis behaviour |
| PHP extensions | Production: `pdo_pgsql` and the Redis client selected under OQ-02. Agent tests: `pdo_sqlite` |

PostgreSQL application baseline: **18.x** with extensions **postgis**, **vector**, **unaccent** (**OQ-01** resolved at S0-T03 / D23). Live server version and extension verification remain operator manual checks ([postgresql-operator-verification.md](postgresql-operator-verification.md)).

Redis baseline: **8.2.x** with **PhpRedis** (non-clustered logical databases **0–3** for queue, cache, session and permission cache) — **OQ-02** resolved at S0-T04 / **D27**; operator manual checks in [redis-operator-verification.md](redis-operator-verification.md). Failed-job persistence: PostgreSQL `failed_jobs` with `database-uuids` provider — **OQ-31** resolved at S0-T04 / **D28** (job monitor UI remains S6-T03). Hosting and supervision (**OQ-27**) remains open.

No database-backed substitute is introduced for a Redis-required production service. The in-process test drivers are not production substitutes.

## 5. Environment separation and isolation

| Environment | Isolation requirement |
| --- | --- |
| Local development (operator) | Own database, Redis instance or database set, storage roots, application key and credentials |
| Automated agent tests | PHP 8.3; SQLite in-memory and in-process drivers only; no network database or cache server is contacted |
| CI (automated) | PHP 8.3 with SQLite in-memory and in-process drivers, as for agent tests (S0-T08; platform under OQ-03) |
| Operator manual verification | A PostgreSQL and Redis verification environment the operator approves, after cherry-picking; destructive checks only where the operator has approved it as disposable |
| Staging, production | Never used by development or tests; never reached from a worktree |

Rules (TPL C6, C7):

- Development, tests, CI, manual verification, staging and production never share a database, Redis instance, storage bucket or credential.
- Agents never connect to PostgreSQL, Redis or any other database or cache server; the PostgreSQL and Redis environments belong to the operator.
- For operator checks, a Redis key prefix or logical database number **alone** is not sufficient isolation for destructive checks, and `APP_ENV=testing` or a database name ending in `_test` is never evidence of isolation.
- Production, staging, shared and unverified environments are always non-disposable.

## 6. Worktree dependencies and environment files

| Topic | Contract (TPL C5, C6) |
| --- | --- |
| Installation | Dependencies are installed inside the task worktree only, and only when the task scope authorizes it: `composer install --no-interaction`; `npm ci` only when a frontend build or test is needed. Documentation and discovery tasks never install |
| Credentialed packages | `filament/blueprint` is licensed. No credential is requested, searched for, created, read or used, and `composer.json`, `composer.lock` and `auth.json` are never edited to work around it. Fallback: copy (never symlink) the primary checkout's `vendor/` only if its `composer.lock` is byte-identical; otherwise continue without the package and report the affected verification |
| Frontend toolchain (S0-T05) | Node.js satisfying the locked engine requirements (at least 22.13.0; S0-T05 verified with v22.23.2 and npm 10.9.8). `npm ci` installs from the committed `package-lock.json` (repository `.npmrc` disables lifecycle scripts); `npm run build` writes `public/build` (Git-ignored). `composer install` runs `filament:upgrade`, which republishes the precompiled Filament assets into the Git-ignored `public/css/filament`, `public/js/filament` and `public/fonts/filament`. No Vite development server is part of agent verification |
| Generated files | Files regenerated by package hooks (Boost guidelines, `boost.json`, MCP configuration) are restored to their committed state and never committed |
| Environment files | Created only when the task needs one, only from an approved non-secret template; for tests, configured only for SQLite in-memory and the in-process drivers |
| Git-ignore check | Every real environment file is confirmed ignored by Git before it is used |
| Application key | Generated separately inside the worktree (`php artisan key:generate`); the primary checkout's `.env` is never copied |
| Secrets | Never printed, copied, disclosed or committed; connection details redacted in reports |

## 7. Preflight before migrations or integration tests

The heading keeps its historical name so existing links remain valid; the content is the P-D49 preflight. No agent migration, seeding or test run happens until all of the following evidence exists (TPL C7 items 4–8):

1. **PHP 8.3:** `php -v` reports 8.3.x, or the `php8.3` binary is used; `pdo_sqlite` is loaded.
2. **Effective configuration inspected:** `phpunit.xml` and `phpunit.xml.dist` (including `<env force="true">` entries), forced environment variables, `.env.testing`, cached configuration, `config/database.php`, base test classes and traits, runtime connection overrides and parallel-testing configuration.
3. **Resolution confirmed:** the default connection resolves to SQLite `:memory:`, and cache, session, queue, mail and broadcasting resolve to the in-process drivers.
4. **Configuration cache cleared** in the task worktree when one exists (`php artisan config:clear`).

Since S0-T06, items 1, 3 and the cached-configuration check are enforced automatically by the test harness before any test, migration or database operation ([testing-and-quality-gates.md §5.5](testing-and-quality-gates.md#55-test-harness-and-postgresql-only-test-group-s0-t06)); item 2 remains the agent's inspection duty.

If anything resolves to PostgreSQL, Redis or another server, no test runs; command-line environment variables may set the values only when no `force="true"` entry overrides them. Committed configuration is never edited to force a connection unless the scope authorizes it. Agents never inspect a server database's identity, schema or data — not through Boost, tinker or direct queries; the schema is read from migrations and approved documentation.

## 8. Provisioning, destructive operations and cleanup

- Agents provision no database or cache service. The operator owns the PostgreSQL and Redis verification environments.
- Agent-run destructive commands (`migrate:fresh`, `db:wipe`, `db:seed`, destructive SQL) target only the in-memory SQLite test database. Redis `FLUSHDB`/`FLUSHALL` and equivalents are never run by an agent.
- Operator manual checks that are destructive run only in an environment the operator has approved as disposable; another task's or developer's infrastructure is never modified or removed.
- No migration, constraint, authorization rule or valid test is weakened to accommodate SQLite; PostgreSQL-only DDL is driver-guarded instead ([testing-and-quality-gates.md §5.2](testing-and-quality-gates.md#52-postgresql-only-behaviour-on-sqlite)).

## 9. Storage, external integrations and processes

| Topic | Contract |
| --- | --- |
| Media storage | Local disk mirrors the production public/private boundary ([SPEC][spec] L202): private staging, separate public area, no traveler data in public paths ([media-and-storage.md](../architecture/media-and-storage.md)) |
| External services | Fakes or mocks by default for AI providers, Bunny, Google OAuth, Turnstile, mail, webhooks and analytics. A real sandbox needs explicit authorization of that integration and a provider test environment; production endpoints are never used (TPL C6) |
| AI providers | No real provider call until the Phase 1 provider review (OQ-33) and an explicit authorization |
| Workers and scheduler | Agent tests use the `sync` queue and invoke scheduled commands directly; real workers and the scheduler run only in operator-verified environments (manual (Redis) checks) |

## 10. Prior workstation observations

An earlier discovery observed PHP 8.4.16, Node 24.14.0 and PostgreSQL and Redis command-line tools on one workstation; a later documentation run observed PHP 8.5.3 and `pdo_sqlite`, with no `php8.3` binary. These observations establish neither an installed application nor an approved verification environment, are not installation requirements, and do not satisfy the PHP 8.3 requirement for agent tests.

## 11. Planned verification

VER-03 (extensions, manual (PostgreSQL)), VER-04 (test isolation: automated tests never reach Redis; manual (Redis) environment isolation), VER-06 (Livewire/Tailwind), VER-13 (`NULLS NOT DISTINCT`, manual (PostgreSQL)), established by S0-T02…S0-T08. VER-06 was verified by S0-T05 ([dependencies-and-compatibility.md §11.19](dependencies-and-compatibility.md#1119-filament-and-frontend-toolchain-acceptance-s0-t05-ver-06)); the manual PostgreSQL and Redis parts of VER-03, VER-04 and VER-13 remain pending.

## 12. Related documents

Specifications citing this document (8): [S0-T01](../issues/stage-0/S0-T01-dependency-compatibility-register.md), [S0-T02](../issues/stage-0/S0-T02-laravel-application-skeleton.md), [S0-T03](../issues/stage-0/S0-T03-postgresql-baseline-and-extensions.md), [S0-T04](../issues/stage-0/S0-T04-redis-separation-and-queue-topology.md), [S0-T05](../issues/stage-0/S0-T05-filament-and-frontend-toolchain.md), [S0-T06](../issues/stage-0/S0-T06-quality-tooling-and-test-harness.md), [S0-T07](../issues/stage-0/S0-T07-boost-and-blueprint-tooling.md), [S0-T08](../issues/stage-0/S0-T08-continuous-integration.md). All specifications: [issue index](../issues/README.md); documentation map: [docs/README.md](../README.md).

[postgresql-operator-verification.md](postgresql-operator-verification.md) · [testing-and-quality-gates.md](testing-and-quality-gates.md) · [dependencies-and-compatibility.md](dependencies-and-compatibility.md) · [repository-conventions.md](repository-conventions.md) · [infrastructure-and-integrations.md](../architecture/infrastructure-and-integrations.md) · [open-questions-and-risks.md](../decisions/open-questions-and-risks.md)

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../decision-gate-template.md>
