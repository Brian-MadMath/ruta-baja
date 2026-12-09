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
| Affected application areas and layers | Pest configuration and base test classes, architecture test suite, Larastan configuration, Pint configuration, PostgreSQL and Redis integration test base, test configuration files (`phpunit.xml` or its equivalent), baseline integration tests for the S0-T03 and S0-T04 foundations |

## Objective and context

- **Desired outcome:** Pest, Larastan and Pint run in the task worktree; an architecture test suite enforces the approved layer rules; a PostgreSQL and Redis integration base refuses to run unless the effective configuration and the identity of disposable, task-owned services have been verified; and baseline integration tests prove the S0-T03 PostgreSQL extensions and `NULLS NOT DISTINCT` support and the S0-T04 Redis separation on those real services. No SQLite path exists anywhere in the harness.
- **Relevant existing architecture:** [testing-and-quality-gates.md §4–§5](../../development/testing-and-quality-gates.md#4-verification-layers); [local-environment.md §4–§8](../../development/local-environment.md#4-data-services); [repository-conventions.md §3](../../development/repository-conventions.md#3-architecture-and-layer-responsibility), [§8](../../development/repository-conventions.md#8-quality-localization-accessibility-and-secrets) and [§11](../../development/repository-conventions.md#11-tooling-ownership); [infrastructure-and-integrations.md §4–§5](../../architecture/infrastructure-and-integrations.md#4-postgresql).
- **Source authority:** [SPEC][spec] §1 L35 (Pest, Larastan, Pint, strict Eloquent mode; integration tests on real PostgreSQL), L30 and L293 (PostgreSQL extensions; Redis separation), §18 L386; [TPL][tpl] C7 (isolated PostgreSQL and Redis only).
- **Behaviour that must be preserved:** S0-T02's strict model configuration, S0-T03's PostgreSQL-only database configuration and extension initialization, S0-T04's Redis separation and queue topology. The harness verifies them; it does not redefine them.
- **Applicable approved decisions:** P-D5 (PostgreSQL and Redis only; SQLite prohibited), PRE-001 (TPL C7 isolation contract), P-D9.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | S0-T02, S0-T03, S0-T04, S0-T05 |
| Own stage entry | STAGE-0-ENTRY (see [roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | S0-T08, S1-T01, S1-T14, S1-T15, S1-T16, S1-T19, S4-T01 |
| Direct Class B decisions | None in the register. It consumes, without reopening, the OQ-01 decision made at S0-T03 and the OQ-02, OQ-31 and OQ-53 decisions made at S0-T02/S0-T04 |
| Resolution points | Not applicable — no direct decision |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-04 (Redis test isolation); backfilled integration evidence for VER-03 (extensions) and VER-13 (`NULLS NOT DISTINCT`) established non-destructively by S0-T03 |
| Other readiness prerequisites | Explicitly authorized, verified, task-owned disposable PostgreSQL (with PostGIS, pgvector and unaccent available) and Redis services for the implementation task (TPL C7) |
| Prerequisite changes present in the authorized base | S0-T02, S0-T03, S0-T04 and S0-T05 changes must be accepted and present in the actual authorized implementation base; confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Pest with unit, feature and architecture suites; Larastan at the analysis level and Pint with the preset determined at implementation intake from the installed tooling and approved conventions and approved at the scope freeze ([repository-conventions.md §8](../../development/repository-conventions.md#8-quality-localization-accessibility-and-secrets) leaves the exact level and style rules to this issue).
  - Architecture tests for the approved layer rules that can be expressed before domain code exists (for example models never reading panel state; resources calling actions), designed so later issues extend them.
  - A PostgreSQL and Redis integration test base implementing the C7 preflight: effective configuration inspection and non-destructive service identity, version, extension and permission checks, failing closed when isolation is not proven.
  - Baseline integration tests backfilling S0-T03 (PostGIS, `vector`, unaccent present; `NULLS NOT DISTINCT` unique constraint behaviour on null buckets) and S0-T04 (cache, queue, session and permission cache on separated databases and prefixes; the five source-defined queues).
  - Verification that strict Eloquent mode, configured by S0-T02, is active under test.
- **Explicitly excluded:**
  - CI platform and pipeline (S0-T08).
  - Provisioning shared or persistent services; the harness only connects to services the implementation prompt authorizes.
  - Domain tests, factories or fixtures for later issues.
  - Boost and Blueprint (S0-T07).
- **Preserved behaviour:** no migration, constraint, valid test or application behaviour is weakened to accommodate the harness or another engine.
- **Expected deliverables:** tool configuration, base test classes and traits, architecture suite, integration base, baseline integration tests, a documented run procedure for local disposable services, register entries for Pest, Larastan and Pint.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. Expected: the run procedure in [testing-and-quality-gates.md](../../development/testing-and-quality-gates.md) or [local-environment.md](../../development/local-environment.md), and register updates. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Pest, Larastan and Pint are installed and runnable; their resolved versions are recorded in the register | [SPEC][spec] L35; [DEP §4.3](../../development/dependencies-and-compatibility.md#43-expected-tooling) |
| FR-02 | The exact Larastan analysis level and Pint preset are determined at this issue's implementation intake according to the actually installed tooling and the approved repository conventions — proposed at the scope freeze and approved by the gate, never taken from an illustrative example — then recorded and applied to the existing code without suppressing genuine findings through blanket ignores | [repository-conventions.md §8](../../development/repository-conventions.md#8-quality-localization-accessibility-and-secrets) |
| FR-03 | An architecture suite encodes the approved layer rules available at Stage 0 and fails when a rule is violated | [repository-conventions.md §3](../../development/repository-conventions.md#3-architecture-and-layer-responsibility); [TQG §4](../../development/testing-and-quality-gates.md#4-verification-layers) |
| FR-04 | The test configuration defines no SQLite connection, in-memory database or fallback; any attempt to run service-dependent tests against a non-PostgreSQL connection fails | P-D5; [TPL][tpl] C7 items 3, 16 |
| FR-05 | Before any service-dependent test runs, the integration base inspects the effective configuration (test configuration `<env>` entries including forced ones, environment files, cached configuration, database and Redis configuration, runtime overrides, parallel-testing configuration) and fails closed on an unexpected target | [local-environment.md §7](../../development/local-environment.md#7-preflight-before-migrations-or-integration-tests); [TPL][tpl] C7 item 8 |
| FR-06 | The integration base verifies PostgreSQL identity non-destructively — server version, database name, connected role, required extensions, applicable permissions — and Redis availability and instance identity; `APP_ENV=testing`, a `_test` suffix or a key prefix alone are not accepted as isolation evidence | [TPL][tpl] C7 items 9–11; [local-environment.md §5](../../development/local-environment.md#5-environment-separation-and-isolation) |
| FR-07 | Destructive test operations (database refresh, Redis flush) execute only after FR-05 and FR-06 succeed and only against the disposable services the task authorizes | [local-environment.md §8](../../development/local-environment.md#8-provisioning-destructive-operations-and-cleanup) |
| FR-08 | Baseline PostgreSQL integration tests prove PostGIS, `vector` and unaccent are available and that a `NULLS NOT DISTINCT` unique constraint rejects a second row with the same null-bearing bucket | [SPEC][spec] L30, L216, L266; VER-03, VER-13 |
| FR-09 | Baseline Redis integration tests prove cache, queue, session and permission cache use separate databases and prefixes, that the queues `default`, `webhooks`, `media`, `ai` and `maintenance` are configured on the queue connection, and that the worker timeout is shorter than `retry_after` | [SPEC][spec] L293; [INF §5](../../architecture/infrastructure-and-integrations.md#5-redis); VER-04 |
| FR-10 | Strict Eloquent mode, as configured by S0-T02, is active in the test environment (for example, lazy loading of an unloaded relation is reported) | [SPEC][spec] L35 |
| FR-11 | The documented procedure runs the focused baseline before changes and the focused and broader suites after, and reports isolation evidence, versions, extensions, commands, exit status and failures verbatim | [TQG §5](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

No application table is created. Baseline integration tests may create and drop **test-local** objects (for example a temporary table carrying a `NULLS NOT DISTINCT` unique constraint) inside the disposable database only. Extension initialization remains owned by S0-T03; the harness does not add competing extension migrations.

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

1. Confirm at intake that all four prerequisites are integrated and that disposable PostgreSQL and Redis services are authorized and task-owned.
2. Install and configure Pest, Larastan and Pint; record versions and apply the level and preset approved at the scope freeze (FR-01, FR-02).
3. Remove or prevent any SQLite default in test configuration (FR-04).
4. Build the integration base with the effective-configuration and service-identity preflight (FR-05, FR-06, FR-07).
5. Add the architecture suite (FR-03).
6. Add baseline PostgreSQL and Redis integration tests and the strict-mode check (FR-08, FR-09, FR-10).
7. Run the baseline and full suites per the documented procedure, including the negative isolation checks; record results (FR-11).

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Pest, Larastan and Pint each run to completion in the worktree and their versions are recorded | Run each tool | Commands, exit status, versions | FR-01 |
| AC-02 | The gate-approved Larastan level and Pint preset are recorded with their approval reference; Larastan reports no finding on the existing code, and no blanket ignore suppresses genuine findings | Configuration review and tool run | Configuration excerpt; tool output; ignore list (if any) with reasons | FR-02 |
| AC-03 | A deliberately violating test fixture makes the architecture suite fail, and the suite passes once it is removed | Temporary negative check, reverted | Failure output and subsequent pass | FR-03 |
| AC-04 | No SQLite connection or in-memory database exists in any test configuration, and running the service-dependent suite with the database connection pointed at a non-PostgreSQL driver fails before any test executes | Configuration search; temporary negative run | Search output; failure message | FR-04 |
| AC-05 | With a forced test environment variable pointing at an unexpected database name, the preflight fails closed and no test or migration runs | Temporary negative run against the disposable service | Failure message; evidence no table was created | FR-05, FR-07 |
| AC-06 | The preflight output reports PostgreSQL version, database identity, role, extensions and Redis identity (redacted), and refuses a run when an identity check fails | Run with valid services; negative run with Redis unreachable | Redacted preflight output for both runs | FR-06; VER-04 |
| AC-07 | Baseline PostgreSQL tests show PostGIS, `vector` and unaccent available and a second row with the same null-bearing bucket rejected by a `NULLS NOT DISTINCT` unique constraint | Integration tests on disposable PostgreSQL | Test names, results, PostgreSQL version | FR-08; VER-03, VER-13 |
| AC-08 | Baseline Redis tests show four separated database/prefix pairs, the five queues configured, and worker timeout shorter than `retry_after` | Integration tests on disposable Redis plus configuration assertion | Test names, results | FR-09; VER-04 |
| AC-09 | Accessing an unloaded relation on a test model raises the strict-mode violation | Feature or unit test | Test result | FR-10 |
| AC-10 | The run procedure, when followed, yields baseline and final results with isolation evidence and verbatim failures | Execute the documented procedure | Report containing all fields in FR-11 | FR-11 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Proves the strict-mode check and harness helpers that need no service (AC-09 where unit-level) |
| Architecture tests | yes | Proves the layer rules are enforced and that a violation fails (AC-03) |
| Feature tests | no | No HTTP surface exists |
| PostgreSQL integration | yes | Proves extensions and `NULLS NOT DISTINCT` on real, disposable PostgreSQL, and that the preflight fails closed (AC-04…AC-07) |
| Redis integration | yes | Proves separation, queue topology and timeout ordering on real, disposable Redis, and Redis identity checks (AC-06, AC-08) |
| Filament / Livewire | no | No component exists |
| Concurrency | no | No concurrent behaviour is introduced |
| External integration fakes | no | No external integration |
| Authorized sandbox | no | Not applicable |
| Manual verification | yes | Review of configuration for SQLite remnants and redaction of reported connection details (AC-04, AC-06) |
| Accessibility | no | No UI |
| Dependency acceptance | yes | Pest, Larastan and Pint resolution, review and audit under the acceptance procedure (AC-01) |
| Filament Blueprint | not required | No Filament resource, page, schema, table or action is planned |
| Security audit | not required | Standard tier; no authorization, panel access or tenancy surface |

PostgreSQL and Redis verification requires evidence from verified, isolated, disposable services ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-01 (consumed; decided at S0-T03) | B | Ready: S0-T03 | Harness asserts the approved version and features; it does not reopen the choice |
| OQ-02, OQ-31 (consumed; decided at S0-T04) | B | Ready: S0-T04 (first affected) | Harness uses the approved Redis client and failed-job persistence |
| RISK-07 | — | — | Harness contract documented so later issues reuse rather than reinvent it |

Remaining assumptions: None. This issue has no direct Class B decision; the consumed decisions above block it only by inheritance through its prerequisites. This specification settles no decision.

Batch 6 observation (not changed here): [repository-conventions.md §11](../../development/repository-conventions.md#11-tooling-ownership) lists "strict mode" under S0-T06, while the [Stage 0 plan](../../plans/stage-0-foundation.md#6-responsibilities) assigns enabling strict model mode to S0-T02. This specification follows the stage plan: S0-T02 enables it and S0-T06 verifies it (FR-10).

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Not applicable — no application migration |
| Additive changes | Development dependencies and test configuration only |
| Backfills | Not applicable |
| Data integrity | Test-local objects exist only in disposable services and are removed with them |
| Environment and configuration | Test environment values come from an approved non-secret template; real environment files stay git-ignored |
| Cache and configuration refresh | Cached application configuration is cleared or inspected before test runs, because cached values can override test configuration (FR-05) |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Reverting the commit removes tooling and tests; no application state depends on them |
| Manual operational verification | Not applicable — no deployment in Stage 0 |

## Verification evidence

Filled in only when a task authorizes it, with executed results. Allowed outcomes: **Not run**, **Passed**, **Failed**, **Unverified**, **Accepted limitation**.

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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [infrastructure-and-integrations.md §4–§5](../../architecture/infrastructure-and-integrations.md#4-postgresql); [testing-and-quality-gates.md](../../development/testing-and-quality-gates.md); [local-environment.md](../../development/local-environment.md) |
| Stage plan | [stage-0-foundation.md](../../plans/stage-0-foundation.md) |
| Related issues | S0-T02, S0-T03, S0-T04, S0-T05 (prerequisites); S0-T08 (runs the harness in CI); S1-T01, S1-T14, S1-T15, S1-T16, S1-T19, S4-T01 (first service-dependent consumers) |
| Related specifications | `docs/issues/stage-0/S0-T03-postgresql-baseline-and-extensions.md`; `docs/issues/stage-0/S0-T04-redis-separation-and-queue-topology.md`; [S0-T08](S0-T08-continuous-integration.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | Test run procedure and register entries, as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template-filament5-boost.md>
