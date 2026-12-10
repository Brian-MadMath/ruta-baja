# S0-T04 — Redis separation and queue topology

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S0-T04 |
| Title | Redis separation and queue topology |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-0/S0-T04-redis-separation-and-queue-topology.md` |
| Stage or milestone | Stage 0 — [Foundation](../../plans/stage-0-foundation.md) |
| Task type | chore |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None. Later consumers: permission cache (S1-T02), sessions (S1-T06), queued work in every stage |
| Affected application areas and layers | Redis connection configuration, cache, queue and session configuration, the permission-cache store configuration hook, queue connection and named queues, failed-job persistence configuration (OQ-31), environment template Redis variables, the PHP Redis client (OQ-02) |

## Objective and context

- **Desired outcome:** Redis is configured, with the PHP client approved under OQ-02, as the backend for cache, queue, session and permission cache, each using its own Redis database and key prefix, with no collision across environments. The queue connection defines the source queues `default`, `webhooks`, `media`, `ai` and `maintenance`; worker timeout configuration is shorter than the queue's `retry_after`; failed jobs persist as OQ-31 decides. Under P-D49 the agent never connects to Redis: automated tests on PHP 8.3 verify the production Redis configuration as configuration and run with in-process drivers (`array` cache and session, `sync` queue), and the operator runs the non-destructive manual (Redis) checks of availability, identity and separation after cherry-picking.
- **Relevant existing architecture:** [infrastructure-and-integrations.md §5](../../architecture/infrastructure-and-integrations.md#5-redis) and [§5.1](../../architecture/infrastructure-and-integrations.md#51-queues-and-workers); [queues-scheduler-and-monitoring.md §3](../../operations/queues-scheduler-and-monitoring.md#3-redis-queues-and-workers); [local-environment.md §4–§5](../../development/local-environment.md#4-data-services); [data-model.md §7.6](../../architecture/data-model.md#76-operational-tables) and [§8](../../architecture/data-model.md#8-explicit-exclusions); [deployment-and-configuration.md §7](../../operations/deployment-and-configuration.md#7-database-and-redis-prerequisites).
- **Source authority:** [SPEC][spec] L30 (Redis for cache, queues, sessions), L293 (separate Redis databases and prefixes for cache, queue, session and permission cache; the five queues; timeouts shorter than `retry_after`; visible failures), L111 (sessions in Redis), L365 (jobs monitor), §18 L386; [TPL][tpl] C7.
- **Behaviour that must be preserved:** Redis is not a system of record and receives no database-backed replacement for cache, queue or session; idempotency of jobs remains required regardless of worker timing; a key prefix or logical database alone is never test isolation.
- **Applicable approved decisions:** P-D5, PRE-001 (TPL C7), P-D49 ([decision-traceability.md §9.1](../../decisions/decision-traceability.md#91-updated-decision-gate-guidelines-p-d49)).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S0-T02](S0-T02-laravel-application-skeleton.md) |
| Own stage entry | STAGE-0-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S0-T06](S0-T06-quality-tooling-and-test-harness.md), [S1-T02](../stage-1/S1-T02-roles-permissions-and-shield.md), [S1-T06](../stage-1/S1-T06-core-authentication-and-abuse-protection.md), [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S3-T08](../stage-3/S3-T08-media-library-and-image-processing.md), [S4-T01](../stage-4/S4-T01-visitor-identity-and-owner-context.md), [S6-T02](../stage-6/S6-T02-caching-and-invalidation.md), [S6-T03](../stage-6/S6-T03-queue-workers-and-job-monitoring.md), [S6-T08](../stage-6/S6-T08-health-checks-and-environment-indicator.md) |
| Direct Class B decisions | OQ-02 (Redis version and PHP client); OQ-31 (failed-job and job-monitor persistence — this issue needs the failed-job persistence component, as first affected; the job-monitor UI is S6-T03's); OQ-53 (consumed component — see below) |
| Resolution points | OQ-02: "Ready: S0-T04". OQ-31: "Ready: S0-T04 (first affected)". OQ-53: "Ready: S0-T02 (first affected)" — decided before S0-T02 and consumed here without being reopened |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-04 (Redis isolation — the operator's manual check here; the automated in-process-driver configuration is S0-T06 and CI is S0-T08); VER-16 (Redis session revocation — the session store established here; revocation behaviour is verified by S1-T06) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no Redis service is needed for Ready. For the manual checks after cherry-pick: the operator's isolated Redis verification environment at the OQ-02 version |
| Prerequisite changes present in the authorized base | S0-T02's skeleton, including the OQ-53 migration disposition, must be accepted and integrated in the authorized base; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while S0-T02 (and through it S0-T01) is not accepted and integrated |

**OQ-02.** Invariant: Redis for cache, queues, sessions and permission cache with separated databases and prefixes. Unresolved component: the Redis server version and the PHP client. Required evidence: the decision, then client and server version output. Boundary: no client extension or package is installed and no server version is assumed before the decision.

**OQ-31.** Invariant: failures are visible; Redis is not a system of record. Unresolved component for this issue: where failed jobs persist (the job-monitor's own persistence and UI belong to S6-T03 under the same question). Required evidence: the decision, then configuration showing the decided store and a failed test job recorded there. Boundary: failed-job persistence is not configured before the decision; if the decision selects the framework's database-backed failed-job table, its migration ownership follows the OQ-53 disposition.

**OQ-53 (consumed).** What this issue needs: confirmation that no database table is used for cache, queue jobs or sessions (they are Redis-backed — [data-model.md §7.6](../../architecture/data-model.md#76-operational-tables)), and the disposition of the default failed-jobs migration. This issue does not create cache, jobs or sessions tables.

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Redis connection configuration with the OQ-02 client, and environment-template variables (names only).
  - Separate Redis database and key prefix for each of cache, queue, session and permission cache, with an environment-specific prefix component so environments sharing nothing still cannot collide by misconfiguration.
  - The queue connection on Redis with the five source queues; all five share the queue database ([local-environment.md §4](../../development/local-environment.md#4-data-services)) — no separate Redis logical database per queue name.
  - Worker timeout configuration shorter than the queue connection's `retry_after`, recorded as a configuration invariant.
  - Session driver on Redis; cache store on Redis; a named cache store for the permission cache that S1-T02 points the permission package at.
  - Failed-job persistence per OQ-31.
  - A written, non-destructive manual (Redis) check procedure for the operator; the agent never runs it.
  - The failed-job persistence contract: the OQ-31-decided store and the failure behaviour every queued job relies on, testable with the `sync` queue where the store is database-backed.
- **Explicitly excluded:**
  - Worker supervision, supervisor product, restart procedures and monitoring UI (S6-T03; OQ-27).
  - Scheduler and scheduled tasks (S6-T03 and owning issues).
  - Job classes, outbox dispatch (S1-T19), response and model caching (S6-T02), health checks (S6-T08).
  - The permission package itself (S1-T02) and session revocation behaviour (S1-T06).
  - The test harness and in-process-driver configuration (S0-T06) and CI (S0-T08).
- **Preserved behaviour:** S0-T02's production driver selection stays intact; the testing environment's in-process drivers never reach production configuration.
- **Expected deliverables:** Redis, cache, queue and session configuration; the named permission-cache store; failed-job configuration and contract; the environment template update; the manual (Redis) check procedure.
- **Authorized documentation changes:** to be fixed by the scope freeze. Expected: [local-environment.md](../../development/local-environment.md) records the decided Redis version and client; [queues-scheduler-and-monitoring.md](../../operations/queues-scheduler-and-monitoring.md) only if a recorded configuration value must be documented.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Redis is reached through the PHP client approved under OQ-02 | OQ-02; [SPEC][spec] L30 |
| FR-02 | Cache, queue, session and permission cache each use a distinct Redis database and a distinct key prefix, and each prefix includes an environment component | [SPEC][spec] L293; [infrastructure-and-integrations.md §5](../../architecture/infrastructure-and-integrations.md#5-redis) |
| FR-03 | The queue connection defines exactly the source queues `default`, `webhooks`, `media`, `ai` and `maintenance`, all in the queue database | [SPEC][spec] L293 |
| FR-04 | The configured worker timeout is strictly shorter than `retry_after`; the configuration documents that this reduces, but does not prevent, duplicate execution, so jobs remain idempotent | [queues-scheduler-and-monitoring.md §3](../../operations/queues-scheduler-and-monitoring.md#3-redis-queues-and-workers) |
| FR-05 | Sessions are stored in Redis; no sessions table is created | [SPEC][spec] L111; [data-model.md §7.2](../../architecture/data-model.md#72-authentication-tables) |
| FR-06 | No database table is used for cache or queue jobs, per the OQ-53 disposition | OQ-53; [data-model.md §8](../../architecture/data-model.md#8-explicit-exclusions) |
| FR-07 | Failed jobs persist in the store decided under OQ-31 and are visible after a job fails permanently | OQ-31; [SPEC][spec] L293 |
| FR-08 | A named cache store exists for the permission cache on its own database and prefix, ready for S1-T02 to use | [SPEC][spec] L293; [data-model.md §7.1](../../architecture/data-model.md#71-roles-and-permissions) |
| FR-09 | A documented non-destructive manual (Redis) check procedure, run by the operator after cherry-picking, records availability, server version, instance identity and the separation of the four uses; the agent never connects to Redis (P-D49) | [local-environment.md §7](../../development/local-environment.md#7-preflight-before-migrations-or-integration-tests); [TPL][tpl] C7 items 9, 11 |
| FR-10 | No procedure the issue delivers runs `FLUSHDB`, `FLUSHALL` or equivalent against any non-disposable or unverified instance, and the agent runs none at all | [TPL][tpl] C7 item 12 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- Creates no cache, jobs or sessions table (FR-05, FR-06).
- Failed-job persistence: if OQ-31 selects a PostgreSQL table, its migration follows the OQ-53 disposition and the table is listed in the dictionary's operational section ([data-model.md §7.6](../../architecture/data-model.md#76-operational-tables)); this issue does not invent its columns.

### Models and casts

Not applicable — no models.

### Relationships

Not applicable.

### Constraints and indexes

Not applicable, unless OQ-31 selects a database table, in which case the framework's upstream schema is used unchanged.

### Services and actions

Not applicable — no application services. Configuration only.

### Authorization and ownership

Not applicable at runtime. The permission-cache store is configured here; permission semantics are S1-T02's.

### Filament resources and UI behaviour

Not applicable — no UI. The jobs monitor is S6-T03's.

### Events and jobs

- Queue names are fixed by source; no additional queue is introduced without approval.
- Retry and backoff values for individual jobs belong to the issues that create those jobs; this issue defines the connection-level `retry_after` and the timeout invariant.
- Job payloads carry identifiers, not personal content, secrets or tokens ([queues-scheduler-and-monitoring.md §3](../../operations/queues-scheduler-and-monitoring.md#3-redis-queues-and-workers)); this is a convention recorded for later job owners.

### External integrations

None. The agent contacts no Redis or database server; the operator's Redis verification environment is used only for the manual checks.

### Cache and consistency

- Cache is a performance layer, never a system of record.
- Database and prefix separation prevents a cache clear from deleting sessions, queued jobs or permission caches; clearing one use must not clear another (AC-04).

### Privacy and security

- Redis host, port and password are environment values only and redacted in reports.
- Environment-specific prefixes and separate instances per environment prevent cross-environment collisions; a prefix alone is not accepted as test isolation.

### Accessibility

Not applicable — no user interface.

### Localization and formatting

Not applicable.

## Ordered implementation tasks

1. Confirm at intake that OQ-02 and OQ-31 are decided and OQ-53 is decided and applied by S0-T02; run the effective-configuration preflight (PHP 8.3, SQLite in-memory, in-process drivers).
2. Write the manual (Redis) check procedure: availability, version, identity, key placement, cache-clear isolation, queue placement and sessions (FR-09, FR-10).
3. Install and configure the approved client (FR-01).
4. Configure separate databases and prefixes for cache, queue, session and permission cache (FR-02, FR-08).
5. Configure the queue connection, the five queues and `retry_after` with the timeout invariant (FR-03, FR-04).
6. Configure the Redis session driver and confirm no database tables for cache, jobs or sessions (FR-05, FR-06).
7. Configure failed-job persistence per OQ-31 (FR-07).
8. Run the automated configuration and failed-job tests; record the manual check procedure; update documentation named by the scope freeze. The operator runs the manual checks after cherry-picking.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The installed client matches the OQ-02 decision and connects to the operator's isolated verification service | Automated (PHP 8.3, SQLite in-memory): client and configuration inspection without connecting. Manual (Redis), operator, isolated verification environment after cherry-pick: connect with the installed client to the isolated verification service and run `PING`; expected: the client version matches OQ-02 and the reply is `PONG`; evidence: redacted connection result | Version output; operator-recorded redacted connection result | FR-01; OQ-02 |
| AC-02 | Effective configuration shows four distinct database numbers and four distinct environment-qualified prefixes for cache, queue, session and permission cache | Automated (PHP 8.3, SQLite in-memory): configuration test of the production Redis configuration | Redacted configuration listing | FR-02, FR-08 |
| AC-03 | Writing a key through each of the four uses lands only in its own database with its own prefix | Manual (Redis), operator, isolated verification environment after cherry-pick: write and read one test key through each of cache, session, queue and permission cache, then list keys per database; expected: each key is in its own database with its own prefix and nowhere else; evidence: key listing per database | Operator-recorded key listing per database | FR-02 |
| AC-04 | Clearing the cache store on the verification instance leaves a queued test job, a test session and a permission-cache key intact | Manual (Redis), operator, isolated verification environment after cherry-pick: with a queued test job, a test session and a permission-cache key present, clear the cache store; expected: the job, session and permission-cache key remain; evidence: key listings before and after | Operator-recorded before and after key listings | FR-02; [SPEC][spec] L293 |
| AC-05 | The queue configuration lists exactly `default`, `webhooks`, `media`, `ai`, `maintenance`, and a test job dispatched to each lands in the queue database | Automated (PHP 8.3, SQLite in-memory): configuration test of the five queues. Manual (Redis), operator, isolated verification environment after cherry-pick: dispatch one test job to each of the five queues; expected: each job appears under its queue in the queue database only; evidence: key listing | Queue listing; operator-recorded key placement | FR-03 |
| AC-06 | The configured worker timeout is less than `retry_after`; the recorded configuration states that idempotency remains required | Configuration review | Configuration values and the recorded note | FR-04 |
| AC-07 | A test session is stored in the Redis session database and no sessions, cache or jobs table exists in PostgreSQL | Automated (PHP 8.3, SQLite in-memory): the migration set creates no sessions, cache or jobs table (table listing after `migrate` on SQLite); configuration test that the production configuration selects the Redis session and cache drivers and the Redis queue connection. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the full migration set on an empty verification database and list tables (`\dt`); expected: no `sessions`, `cache`, `cache_locks`, `jobs` or `job_batches` table exists (any table the OQ-53 decision approves is listed as such); evidence: redacted table listing. Manual (Redis), operator, isolated verification environment after cherry-pick: sign in once, then list keys in the session database and its prefix; expected: the session key exists only in the session database, with the decided prefix and TTL, and in no cache or queue database; evidence: redacted key listing with database numbers | Test output; operator-recorded table listing; operator-recorded key listing | FR-05, FR-06; OQ-53 |
| AC-08 | A deliberately failing test job, after its final attempt, appears in the OQ-31-decided failed-job store | Automated (PHP 8.3, SQLite in-memory): the configured failed-job store contract (driver and table or store name per OQ-31), the job's `tries`/backoff configuration, and the application's failure handling when the job throws (the `failed` hook and the record written through the decided store's interface on the `sync` connection). This does not establish supervised-worker retry behaviour. Manual (Redis), operator, isolated verification environment after cherry-pick: dispatch the failing test job to the real Redis queue with a supervised worker; expected: the worker attempts it exactly the configured number of times with the configured backoff, the job leaves the queue after the final attempt, and one failed-job record is written; evidence: worker log with attempt timestamps and redacted queue listing. Manual (PostgreSQL), applies only if the OQ-31 store is database-backed, operator, isolated verification environment after cherry-pick: query the failed-job table after the run; expected: exactly one record with the job class, queue and a redacted exception, and no payload secret; evidence: redacted query output | Test output; operator-recorded worker log; operator-recorded failed-job record | FR-07; OQ-31 |
| AC-09 | The manual check procedure records availability, server version and instance identity before any write | Review of the committed procedure; manual (Redis) record | Procedure; operator's redacted record | FR-09; VER-04 |
| AC-10 | The agent's command log shows no connection to Redis or any database server and no `FLUSHDB`/`FLUSHALL`; the committed procedure contains none against a non-disposable instance | Command log and procedure review | Command log; procedure | FR-10; P-D49 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | No application logic |
| Architecture tests | no | Introduced by S0-T06 |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Configuration tests and the failed-job contract on the `sync` queue (AC-01, AC-02, AC-05, AC-07, AC-08) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | No PostgreSQL-only behaviour |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Confirms no cache, jobs or sessions tables exist on PostgreSQL and, if OQ-31 selects it, that the failed-job table receives failures |
| Manual Redis verification (operator, after cherry-pick) | yes | Separation (AC-01, AC-03, AC-04), queue placement (AC-05), sessions (AC-07) and failed-job visibility (AC-08); VER-04 manual part |
| Filament / Livewire | no | No UI |
| Concurrency | no | Worker concurrency is not exercised here; idempotency is required of each job owner |
| External integration fakes | no | Redis behaviour is never faked as evidence; the in-process drivers only keep automated tests off Redis |
| Authorized sandbox | no | Not a provider integration |
| Other manual verification | yes | Configuration review (AC-06) and command-log review (AC-10) |
| Accessibility | no | No UI |
| Dependency acceptance | yes | The OQ-02 client (PHP extension or Composer package) passes the acceptance procedure ([DEP §6](../../development/dependencies-and-compatibility.md#6-acceptance-procedure)); VER-01 for any Composer package |
| Filament Blueprint | not required | No Filament resource, page, schema, table or action |
| Security audit | not required | The Blueprint security audit targets authorization, panel access and tenancy, none of which this issue touches. As a High-risk issue (queue behaviour), mandatory discovery, deployment sequencing and rollback notes and a broader test run apply instead |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-02 | B | Ready: S0-T04 | No client or server version assumed before the decision |
| OQ-31 | B | Ready: S0-T04 (first affected) | Failed-job persistence configured only after the decision |
| OQ-53 | B | Ready: S0-T02 (first affected) | Consumed; no cache, jobs or sessions tables |
| OQ-27 (related; not a blocker of this issue) | B | Ready: S6-T03 (first affected) | Supervisor and restart procedures not chosen here |
| RISK-04 | — | — | Timeout invariant does not replace idempotency; at-least-once delivery assumed |
| Failed-job ownership ([P-D44](../../decisions/decision-traceability.md#813-p-d43-and-p-d44--register-additions-refinements-and-ownership-clarifications)) | — | — | S0-T04 configures failed-job persistence as decided under OQ-31; S6-T03 later adds operational monitoring (job-monitor persistence and UI) on top of it, as recorded in [data-model.md §7.6](../../architecture/data-model.md#76-operational-tables) and the [Stage 0 plan](../../plans/stage-0-foundation.md#6-responsibilities). No migration is duplicated and no Stage 6 dependency is introduced |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Only if OQ-31 selects a failed-job table: its migration precedes any worker start |
| Additive changes | Configuration is additive to the S0-T02 skeleton |
| Backfills | Not applicable |
| Data integrity | Not applicable — no persisted domain data; Redis holds no system-of-record data |
| Environment and configuration | Each environment uses its own Redis instance or database set and its own prefixes; Redis variables come from the environment, never committed |
| Cache and configuration refresh | Configuration cache refreshed after Redis configuration changes |
| Workers and scheduler | Workers, when later introduced, must be restarted after configuration changes so they load the new timeout and connection (S6-T03 owns the procedure) |
| External side-effect recovery | Not applicable — no external side effects |
| Safe rollback boundary | Reverting configuration is safe before any consumer exists; once sessions or queued jobs exist, changing database numbers or prefixes orphans them, so such changes are planned as drained, sequenced deployments, never a casual rollback |
| Manual operational verification | Non-destructive check of database and prefix separation in each target environment |

## Verification evidence

Filled in only when a task authorizes it, with executed results. Allowed outcomes: **Not run**, **Passed**, **Failed**, **Unverified**, **Accepted limitation**. An agent reports a manual part as **manual (PostgreSQL)** or **manual (Redis)** — neither an automated pass nor an automated failure — and the operator later records Passed or Failed for it.

| Criterion | Command or manual procedure | Outcome | Result detail | Evidence reference | Remaining limitation | Limitation decision |
| --- | --- | --- | --- | --- | --- | --- |
| AC-01 | `RedisConfigurationProbeTest`; PhpRedis inspection without connect | Passed (automated config) | `database.redis.client=phpredis` | S0-T04 implementation report · command log | Live PING/version: manual (Redis) | Operator runs [redis-operator-verification.md](../../development/redis-operator-verification.md) |
| AC-02 | `RedisConfigurationProbeTest` (isolated probes) | Passed | Four DB numbers and distinct prefixes | Implementation report · probe JSON | — | — |
| AC-03 | Manual procedure §2 | manual (Redis) | — | [redis-operator-verification.md](../../development/redis-operator-verification.md) §2 | Not executed by agent | Pending operator |
| AC-04 | Manual procedure §4 (`cache:clear` on disposable instance) | manual (Redis) | — | [redis-operator-verification.md](../../development/redis-operator-verification.md) §4 | Mandatory disposable instance; not executed by agent | Pending operator |
| AC-05 | `RedisConfigurationProbeTest` (queue map); manual §3 | Passed (config) | Five source queues in snapshot | Implementation report · probe JSON; operator §3 | Live UUID placement: manual (Redis) | Pending operator |
| AC-06 | Configuration review; `RedisConfigurationProbeTest` timing fields | Passed | timeout 60 &lt; retry_after 90 | `config/redis-topology.php`; probe snapshot | — | — |
| AC-07 | Migration/schema tests; `RedisConfigurationProbeTest` drivers | Passed (automated) | `failed_jobs` present; no sessions/jobs tables | Implementation report command log | Live PostgreSQL/Redis: manual | Pending operator |
| AC-08 | `FailedJobPersistenceTest`, `FailedJobsMigrationTest` | Passed (sync contract) | One `failed_jobs` row on synthetic failure | Report command log | Supervised worker: manual (Redis/PostgreSQL) | Pending operator |
| AC-09 | Procedure review | Passed | [redis-operator-verification.md](../../development/redis-operator-verification.md) committed | Procedure file | Live record: manual (Redis) | Pending operator |
| AC-10 | Agent command log | Passed | No Redis/PostgreSQL connections; no FLUSH | Report command log | — | — |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [infrastructure-and-integrations.md §5](../../architecture/infrastructure-and-integrations.md#5-redis); [queues-scheduler-and-monitoring.md §3](../../operations/queues-scheduler-and-monitoring.md#3-redis-queues-and-workers); [data-model.md §7](../../architecture/data-model.md#7-other-package-and-framework-persistence) |
| Stage plan | [stage-0-foundation.md](../../plans/stage-0-foundation.md) |
| Related issues | [S0-T02](S0-T02-laravel-application-skeleton.md) (prerequisite); [S0-T06](S0-T06-quality-tooling-and-test-harness.md), [S0-T08](S0-T08-continuous-integration.md) (harness and CI); [S1-T02](../stage-1/S1-T02-roles-permissions-and-shield.md) (permission cache), [S1-T06](../stage-1/S1-T06-core-authentication-and-abuse-protection.md) (sessions and revocation), [S1-T19](../stage-1/S1-T19-transactional-outbox.md) (outbox dispatch), [S3-T08](../stage-3/S3-T08-media-library-and-image-processing.md) (`media` queue), [S4-T01](../stage-4/S4-T01-visitor-identity-and-owner-context.md), [S6-T02](../stage-6/S6-T02-caching-and-invalidation.md), [S6-T03](../stage-6/S6-T03-queue-workers-and-job-monitoring.md), [S6-T08](../stage-6/S6-T08-health-checks-and-environment-indicator.md) (direct dependents) |
| Related specifications | [S0-T02](S0-T02-laravel-application-skeleton.md); [`docs/issues/stage-0/S0-T06-quality-tooling-and-test-harness.md`](S0-T06-quality-tooling-and-test-harness.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | [local-environment.md](../../development/local-environment.md); [queues-scheduler-and-monitoring.md](../../operations/queues-scheduler-and-monitoring.md) only if needed, as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
