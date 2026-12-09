# S6-T08 — Health checks and environment indicator

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S6-T08 |
| Title | Health checks and environment indicator |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-6/S6-T08-health-checks-and-environment-indicator.md` |
| Stage or milestone | Stage 6 — [Operations and PWA](../../plans/stage-6-operations-and-pwa.md) |
| Task type | feature |
| Risk tier | Standard |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (System / Health: admin-only); environment indicator on every panel in non-production |
| Affected application areas and layers | shuvroroy/filament-spatie-laravel-health checks (database, Redis, queues, scheduler, storage, extensions, disk); environment indicator per OQ-05e |

## Objective and context

- **Desired outcome:** permitted administrators see health results for the production dependencies, and non-production environments are visibly marked on every panel without exposing secrets or connection details.
- **Relevant existing architecture:** [infrastructure-and-integrations.md §13](../../architecture/infrastructure-and-integrations.md#13-health-jobs-and-environment-indicator); [queues-scheduler-and-monitoring.md §7](../../operations/queues-scheduler-and-monitoring.md#7-monitoring-and-incident-response).
- **Source authority:** [SPEC][spec] L310 (health, environment indicator, admin-only).
- **Behaviour that must be preserved:** health output shows status, never credentials or connection strings; admin-only.
- **Applicable approved decisions:** P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S0-T03](../stage-0/S0-T03-postgresql-baseline-and-extensions.md), [S0-T04](../stage-0/S0-T04-redis-separation-and-queue-topology.md), [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S6-T03](S6-T03-queue-workers-and-job-monitoring.md) |
| Own stage entry | STAGE-6-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S6-T04](S6-T04-scheduler-and-outbox-operations.md), [S6-T16](S6-T16-deployment-and-recovery-rehearsal.md) |
| Direct Class B decisions | OQ-05e |
| Resolution points | OQ-05e: "Ready: S6-T08" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S0-T03](../stage-0/S0-T03-postgresql-baseline-and-extensions.md), [S0-T04](../stage-0/S0-T04-redis-separation-and-queue-topology.md), [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S6-T03](S6-T03-queue-workers-and-job-monitoring.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-05e | Marks non-production without exposing secrets | Environment-indicator package | Decision; package acceptance | No indicator |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Health checks: database connectivity and required extensions (PostGIS, pgvector, unaccent), Redis, queue backlog, scheduler heartbeat, storage, disk.
  - Admin health page with permission.
  - Environment indicator on all panels outside production.
- **Explicitly excluded:**
  - Alerting integrations beyond approved ones.
- **Preserved behaviour:** S0-T03 extensions; S6-T03 monitor.
- **Expected deliverables:** checks, page, indicator, tests, manual check list.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Health checks cover database, required extensions, Redis, queues, scheduler, storage and disk | [SPEC][spec] L310 |
| FR-02 | Health output never contains credentials, hostnames with secrets or connection strings | [SPEC][spec] L310 |
| FR-03 | Only permitted admins see the health page | [SPEC][spec] L310 |
| FR-04 | Non-production environments show the indicator on every panel; production shows none | [SPEC][spec] L310; OQ-05e |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

Not applicable.

### Models and casts

Not applicable.

### Relationships

Not applicable.

### Constraints and indexes

Not applicable.

### Services and actions

- Health check classes.

### Authorization and ownership

- Admin permission.

### Filament resources and UI behaviour

- Admin System / Health; indicator.

### Events and jobs

Not applicable.

### External integrations

Not applicable.

### Cache and consistency

Not applicable.

### Privacy and security

- Redacted output.

### Accessibility

- Indicator has text, not colour only; VER-11.

### Localization and formatting

- Labels translated.

## Ordered implementation tasks

1. Confirm OQ-05e; run package acceptance.
2. Implement checks (FR-01, FR-02).
3. Add page and permission (FR-03).
4. Add the indicator (FR-04).
5. Add tests and the manual check list.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | With fakes, each check reports ok and failed states | Automated (PHP 8.3, SQLite in-memory): unit tests with fakes. Manual (PostgreSQL) and manual (Redis), operator, isolated verification environment after cherry-pick: run every health check against the verification PostgreSQL and Redis, then stop Redis briefly; expected: all checks are green, then the Redis and queue checks turn red without exposing connection details; evidence: health page screenshots | Test output; operator-recorded results | FR-01 |
| AC-02 | A failing database check output contains no password or connection string | Automated (PHP 8.3, SQLite in-memory): unit test | Output assertions | FR-02 |
| AC-03 | Non-permitted admins, businesses and travelers are denied | Automated (PHP 8.3, SQLite in-memory): Filament tests | Test output | FR-03 |
| AC-04 | In `local` and `staging` the indicator renders with text on each panel; in `production` it does not | Automated (PHP 8.3, SQLite in-memory): Filament tests per environment | Render assertions | FR-04 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Checks with fakes |
| Architecture tests | no | No new layer rule |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-04 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | No PostgreSQL-only behaviour |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Real database and extension checks (AC-01) |
| Manual Redis verification (operator, after cherry-pick) | yes | Real Redis and queue checks (AC-01) |
| Filament / Livewire | yes | Health page and indicator |
| Concurrency | no | None |
| External integration fakes | yes | Dependency fakes |
| Authorized sandbox | no | Not applicable |
| Other manual verification | no | No other manual checks |
| Accessibility | yes | Indicator text (VER-11) |
| Dependency acceptance | yes | Health and indicator packages |
| Filament Blueprint | no | Not large UI work |
| Security audit | no | Not an authorization or tenancy change beyond one admin page covered by AC-03 |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-05e | B | Ready: S6-T08 | No indicator |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Package migrations if any |
| Additive changes | Checks and page |
| Backfills | Not applicable |
| Data integrity | Not applicable |
| Environment and configuration | Environment name set correctly per environment |
| Cache and configuration refresh | None |
| Workers and scheduler | Health checks scheduled by S6-T04 |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Disabling checks is safe |
| Manual operational verification | Operator runs AC-01 manual checks |

## Verification evidence

Filled in only when a task authorizes it, with executed results. Allowed outcomes: **Not run**, **Passed**, **Failed**, **Unverified**, **Accepted limitation**. An agent reports a manual part as **manual (PostgreSQL)** or **manual (Redis)** — neither an automated pass nor an automated failure — and the operator later records Passed or Failed for it.

| Criterion | Command or manual procedure | Outcome | Result detail | Evidence reference | Remaining limitation | Limitation decision |
| --- | --- | --- | --- | --- | --- | --- |
| AC-01 | Method stated in AC-01 | Not run | — | — | Not yet implemented | Not applicable |
| AC-02 | Method stated in AC-02 | Not run | — | — | Not yet implemented | Not applicable |
| AC-03 | Method stated in AC-03 | Not run | — | — | Not yet implemented | Not applicable |
| AC-04 | Method stated in AC-04 | Not run | — | — | Not yet implemented | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [infrastructure-and-integrations.md §13](../../architecture/infrastructure-and-integrations.md#13-health-jobs-and-environment-indicator) |
| Stage plan | [stage-6-operations-and-pwa.md](../../plans/stage-6-operations-and-pwa.md) |
| Related issues | [S0-T03](../stage-0/S0-T03-postgresql-baseline-and-extensions.md), [S6-T03](S6-T03-queue-workers-and-job-monitoring.md), [S6-T04](S6-T04-scheduler-and-outbox-operations.md), [S6-T16](S6-T16-deployment-and-recovery-rehearsal.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
