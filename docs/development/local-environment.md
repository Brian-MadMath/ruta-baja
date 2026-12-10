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
| CI (automated) | GitHub Actions on GitHub-hosted Linux runners (OQ-03, D45): `.github/workflows/ci.yml` runs PHP 8.3 with SQLite in-memory and in-process drivers, as for agent tests; no database or cache service, no secret and no deployment (D46; [testing-and-quality-gates.md §5.8](testing-and-quality-gates.md#58-continuous-integration-s0-t08)) |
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
| Generated files | Files regenerated by package hooks (Boost guidelines, `boost.json`, MCP configuration) are restored to their committed state and never committed. Boost-generated files change only through an authorized Boost run (§6.1) |
| Environment files | Created only when the task needs one, only from an approved non-secret template; for tests, configured only for SQLite in-memory and the in-process drivers |
| Git-ignore check | Every real environment file is confirmed ignored by Git before it is used |
| Application key | Generated separately inside the worktree (`php artisan key:generate`); the primary checkout's `.env` is never copied |
| Secrets | Never printed, copied, disclosed or committed; connection details redacted in reports |

### 6.1 Laravel Boost and agent guidelines (S0-T07)

Laravel Boost **v2.11.1** is a `require-dev` package (D41; [dependencies-and-compatibility.md §11.21](dependencies-and-compatibility.md#1121-boost-and-blueprint-tooling-acceptance-s0-t07)). Production installs exclude it. Filament Blueprint is **not installed** (D42, §11.21). Under D44 Boost supplies generated guidelines and skills only; its MCP server is **not registered** for any agent and is never started by default.

**Files and ownership.**

| File | Owner | Changed by |
| --- | --- | --- |
| `.ai/guidelines/decision-gate-contract.md` | Hand-maintained. The only source of the Standing Agent Contract installed for agents: precedence, permanent amendments D20, D38 and D44, the approved verification contract, this repository's Boost tool policy, then C1–C14 verbatim from [`decision-gate-template.md`](../../decision-gate-template.md) §12 | A task that authorizes a contract change, followed by regeneration |
| `CLAUDE.md` preamble (before the Boost block) | Hand-maintained | Hand edit; it must never contain Boost's block tag literally, because Boost replaces everything between the tags |
| `CLAUDE.md` Boost block (`laravel-boost-guidelines` tags) | Generated: custom guideline, then `foundation`, `boost`, `php`, `tests`, `laravel/core`, `pint/core`, `pest/core` | `boost:install` / `boost:update` only |
| `.claude/skills/` (`filament-development`, `laravel-best-practices`, `tailwindcss-development`, `testing-best-practices`) | Generated | `boost:install` / `boost:update` only |
| `boost.json` (agent `claude_code`, package `filament/filament`, features `guidelines` and skills; the MCP feature is not enabled, D44) | Generated | `boost:install` / `boost:update` only |
| `.mcp.json` | **Absent by design (D44).** No agent MCP registration is committed | Only a future task that approves a safe startup procedure |
| `config/boost.php` | Hand-maintained Boost configuration | A task that authorizes it |
| `AGENTS.md` | Hand-maintained pointer for other agents | Hand edit |

Claude Code is the only configured agent. Hand edits to generated files are prohibited; a package hook or command that regenerates them outside an authorized run is restored (C5).

**Configuration enforcement (`config/boost.php`).** The `tinker`, `database-query` and `database-schema` tools are excluded from the MCP server and refused by Boost's tool executor (installed source: `Laravel\Boost\Mcp\Boost::filterPrimitives()` and `Laravel\Boost\Mcp\ToolRegistry`, key `boost.mcp.tools.exclude`). Boost project rules are disabled, which removes the `record-rule` tool. The `deployments` guideline (hosting is open, OQ-27) and the `infer-conventions` skill (it records rules) are excluded. The browser logger, which would inject a script into every `web` response and write `storage/logs/browser.log`, is off unless `BOOST_BROWSER_LOGS_WATCHER=true` is set locally. `enforce_tests` is fixed so that generation does not depend on a local test run.

**MCP state (D44).**

| Aspect | State |
| --- | --- |
| Installed and verified Boost functionality | Package v2.11.1, generated guidelines (with the installed contract) and skills, tool exclusions in `config/boost.php`: installed and verified on PHP 8.3 (S0-T07) |
| Historical isolated MCP verification | S0-T07 started `php artisan boost:mcp` from the task worktree twice under a macOS sandbox that denied outbound IP traffic (once with process-environment configuration, once with a temporary worktree `.env` created from `.env.example`, since deleted), with no PostgreSQL or Redis reachable. Initialization succeeded; `tools/list` exposed `browser-logs`, `database-connections`, `get-absolute-url`, `last-error`, `read-log-entries`, `search-docs` (no `tinker`, `database-query`, `database-schema` or `record-rule`); `application-info` reported this worktree's `laravel/boost` 2.11.1. Accepted by D44 as evidence that the tooling works; it is not an authorization to run MCP |
| Historical observation, not to be repeated | A third startup ran **without** the sandbox to execute one `search-docs` call (HTTPS to `boost.laravel.com`; the `.invalid` database and Redis hosts still could not resolve). Boost v2.11.1 (`Laravel\Boost\Concerns\MakesHttpRequests::client()`) disables TLS certificate verification when `APP_ENV` is `local` or `testing`, so that request ran without certificate verification. D44 forbids repeating it |
| Default MCP activation | **Disabled.** `boost.json` does not enable the MCP feature, the repository contains no `.mcp.json`, and supported regeneration (below) does not recreate one. No global agent setting was changed |
| Future activation | Pending: requires explicit operator approval of a verified safe startup procedure (PHP 8.3, application root verified as the task worktree, no PostgreSQL or Redis connection, forbidden tools excluded, an enforced network restriction, no documentation search without TLS verification) |
| `search-docs` | Forbidden while TLS certificate verification is disabled, which is always the case in the only environments where Boost runs here. Verify APIs from installed `vendor/` source and official documentation instead |
| Filament Blueprint | Not installed: licensed repository, no approved anonymous installation (D42) |

Unresolvable `.invalid` hostnames are a configuration safeguard only; they are not an enforced network sandbox. The tool policy (allowed and forbidden tools, application-root check) is part of the installed contract. Generated skills that mention `search-docs` do not override D44.

**Runtime prerequisites for authorized Boost commands.**

- PHP **8.3** must be the `php` that runs Boost: generation writes the running PHP version into the guidelines. A newer default `php` (for example the Herd default) is not acceptable. No absolute PHP path is committed.
- Boost registers nothing when `APP_ENV` is `testing`, nor outside `local` unless debug is on. The accepted S0-T04 runtime policy refuses to boot a non-testing environment unless the database and failed-job store are `pgsql` and cache, session and queue are `redis`; it is not weakened for Boost (D44). Boost commands therefore run only with a configuration-only PostgreSQL and Redis selection whose hosts never resolve, supplied for that command only:

  ```text
  APP_ENV=local DB_CONNECTION=pgsql QUEUE_FAILED_DATABASE=pgsql
  DB_HOST=pgsql.boost-no-connection.invalid (empty credentials)
  CACHE_STORE=redis SESSION_DRIVER=redis QUEUE_CONNECTION=redis
  REDIS_HOST=redis.boost-no-connection.invalid (empty password)
  MAIL_MAILER=array BROADCAST_CONNECTION=null
  ```

  Never copy the primary checkout's `.env`, and never use a real PostgreSQL or Redis host. No PostgreSQL or Redis connection is authorized.
- Agent tests are unaffected: they load `tests/fixtures/testing.env`, run with `APP_ENV=testing`, SQLite `:memory:` and in-process drivers, and the S0-T06 preflight still refuses anything else. Never export the Boost values in the shell that runs tests.

**Agent session startup (task worktree).**

1. Start the agent from the designated task worktree root. No MCP server is registered or approved; do not add one at project or global scope.
2. Confirm the installed contract: section **C1** of the Standing Agent Contract, and the D44 amendment, must appear in the loaded `CLAUDE.md` guidelines. Guideline files are read when a session starts: a session that was running when they changed must be restarted.
3. Verify package APIs from installed `vendor/` source and official documentation.

**Regeneration (only when a task authorizes it).** Edit the contract in `.ai/guidelines/`, then run on PHP 8.3, from the task worktree, with the configuration above and outbound network denied:

```text
php artisan boost:update --no-discover                      # guidelines and skills, agents and features from boost.json
php artisan boost:install --guidelines --skills --no-interaction   # same result, explicit features
```

Neither command enables MCP: `boost:update` passes only `--guidelines` and `--skills` to the installer, and an explicit-feature install writes only the features it names. The corrective round of S0-T07 verified that both leave every generated file byte-identical and create no `.mcp.json`. Review the diff of every generated file before committing it. Never select a global installation mode or additional agents without a decision.

**Commands that require prior operator authorization (D44).** `php artisan boost:install --mcp`, an interactive `php artisan boost:install` with the "Boost MCP Server Configuration" feature selected, and `php artisan boost:mcp`. The first two write an active `.mcp.json` and set `"mcp": true` in `boost.json`. For reference only, the configuration Boost v2.11.1 generated for Claude Code in S0-T07 (now removed) was:

```text
{"mcpServers":{"laravel-boost":{"command":"php","args":["artisan","boost:mcp"]}}}
```

The S0-T07 corrective round disabled MCP with the supported interactive `boost:install` (features `AI Guidelines` and `Agent Skills` only, agent Claude Code, package `filament/filament`), which rewrote `boost.json` without the MCP feature, and removed the previously generated `.mcp.json`, which Boost does not delete itself.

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

VER-03 (extensions, manual (PostgreSQL)), VER-04 (test isolation: automated tests never reach Redis; manual (Redis) environment isolation), VER-06 (Livewire/Tailwind), VER-13 (`NULLS NOT DISTINCT`, manual (PostgreSQL)), established by S0-T02…S0-T08. VER-06 was verified by S0-T05 ([dependencies-and-compatibility.md §11.19](dependencies-and-compatibility.md#1119-filament-and-frontend-toolchain-acceptance-s0-t05-ver-06)); the manual PostgreSQL and Redis parts of VER-03, VER-04 and VER-13 remain pending. S0-T08 adds the CI part of VER-04's automated isolation (no CI job defines or reaches Redis; [testing-and-quality-gates.md §5.8](testing-and-quality-gates.md#58-continuous-integration-s0-t08)); actual hosted CI runs are recorded by the operator.

## 12. Related documents

Specifications citing this document (8): [S0-T01](../issues/stage-0/S0-T01-dependency-compatibility-register.md), [S0-T02](../issues/stage-0/S0-T02-laravel-application-skeleton.md), [S0-T03](../issues/stage-0/S0-T03-postgresql-baseline-and-extensions.md), [S0-T04](../issues/stage-0/S0-T04-redis-separation-and-queue-topology.md), [S0-T05](../issues/stage-0/S0-T05-filament-and-frontend-toolchain.md), [S0-T06](../issues/stage-0/S0-T06-quality-tooling-and-test-harness.md), [S0-T07](../issues/stage-0/S0-T07-boost-and-blueprint-tooling.md), [S0-T08](../issues/stage-0/S0-T08-continuous-integration.md). All specifications: [issue index](../issues/README.md); documentation map: [docs/README.md](../README.md).

[postgresql-operator-verification.md](postgresql-operator-verification.md) · [testing-and-quality-gates.md](testing-and-quality-gates.md) · [dependencies-and-compatibility.md](dependencies-and-compatibility.md) · [repository-conventions.md](repository-conventions.md) · [infrastructure-and-integrations.md](../architecture/infrastructure-and-integrations.md) · [open-questions-and-risks.md](../decisions/open-questions-and-risks.md)

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../decision-gate-template.md>
