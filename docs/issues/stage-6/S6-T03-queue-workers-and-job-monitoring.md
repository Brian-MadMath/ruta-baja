# S6-T03 — Queue workers and job monitoring

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S6-T03 |
| Title | Queue workers and job monitoring |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-6/S6-T03-queue-workers-and-job-monitoring.md` |
| Stage or milestone | Stage 6 — [Operations and PWA](../../plans/stage-6-operations-and-pwa.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (System / Jobs monitor: admin-only) |
| Affected application areas and layers | Worker supervision configuration per OQ-27; queue definitions (`default`, `media`, `ai`, `webhooks`, `maintenance`, as defined in the queue architecture); timeouts shorter than `retry_after`; failed-job and job-monitor persistence per OQ-31; Admin jobs monitor |

## Objective and context

- **Desired outcome:** queued work runs under supervised workers whose timeouts stay below `retry_after`; failed jobs are visible to permitted administrators with safe metadata; job-monitor persistence follows OQ-31 and never makes Redis a system of record. Restart, pause and recovery procedures are documented for the operator.
- **Relevant existing architecture:** [infrastructure-and-integrations.md §5.1](../../architecture/infrastructure-and-integrations.md#51-queues-and-workers), [§13](../../architecture/infrastructure-and-integrations.md#13-health-jobs-and-environment-indicator); [queues-scheduler-and-monitoring.md §3](../../operations/queues-scheduler-and-monitoring.md#3-redis-queues-and-workers).
- **Source authority:** [SPEC][spec] L293 (queues and worker timeouts), L310 (jobs monitor admin-only).
- **Behaviour that must be preserved:** Redis is not a system of record; failures are visible; agents never run real worker or queue commands (P-D49).
- **Applicable approved decisions:** P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S0-T04](../stage-0/S0-T04-redis-separation-and-queue-topology.md), [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md) |
| Own stage entry | STAGE-6-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S6-T04](S6-T04-scheduler-and-outbox-operations.md), [S6-T05](S6-T05-outgoing-webhooks.md), [S6-T06](S6-T06-notifications-and-mail-log.md), [S6-T07](S6-T07-backups-and-restore.md), [S6-T08](S6-T08-health-checks-and-environment-indicator.md), [S6-T16](S6-T16-deployment-and-recovery-rehearsal.md) |
| Direct Class B decisions | OQ-27, OQ-31 |
| Resolution points | OQ-27: "Ready: S6-T03 (first affected)"; OQ-31: "Ready: S0-T04 (first affected)" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S0-T04](../stage-0/S0-T04-redis-separation-and-queue-topology.md), [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-27 | Secrets in env only; supervised workers; timeouts shorter than `retry_after` | Hosting, secret management and worker supervision | Decision; supervision configuration | No supervisor configuration written |
| OQ-31 | Visible failures; Redis is not a system of record | Failed-job and job-monitor persistence | Decision; migration and monitor tests | No monitor persistence added |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Queue and worker configuration with timeouts below `retry_after` per queue.
  - Supervisor configuration per OQ-27 (documented and committed as configuration, run by the operator).
  - Failed-job storage and job monitor per OQ-31.
  - Admin jobs monitor with explicit permission; safe metadata only.
  - Operator runbook for restart, pause and recovery.
- **Explicitly excluded:**
  - Scheduling (S6-T04); health checks (S6-T08).
- **Preserved behaviour:** S0-T04 queue foundation.
- **Expected deliverables:** configuration, monitor, runbook entries, tests, manual check list.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Every queue's worker timeout is shorter than its connection `retry_after` | [SPEC][spec] L293; OQ-27 |
| FR-02 | Workers run under the OQ-27 supervision approach with automatic restart | OQ-27 |
| FR-03 | Failed jobs persist per OQ-31 outside Redis and are visible in the Admin monitor | OQ-31 |
| FR-04 | The monitor shows job class, queue, attempts, timestamps and a redacted exception summary, never payload secrets or personal data | [SPEC][spec] L310 |
| FR-05 | Only admins with the monitor permission see the monitor and its retry action | [SPEC][spec] L310 |
| FR-06 | The operator runbook documents restart, pause, drain and recovery for each queue | [OPS-Q §3.1](../../operations/queues-scheduler-and-monitoring.md#31-restart-pause-and-recovery) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

Monitor persistence per OQ-31 only.

### Models and casts

Not applicable.

### Relationships

Not applicable.

### Constraints and indexes

Not applicable.

### Services and actions

- Queue configuration; monitor integration.

### Authorization and ownership

- Admin permission.

### Filament resources and UI behaviour

- Admin System / Jobs.

### Events and jobs

Not applicable.

### External integrations

Not applicable.

### Cache and consistency

Not applicable.

### Privacy and security

- Payloads redacted.

### Accessibility

- Monitor table; VER-11.

### Localization and formatting

- Labels translated.

## Ordered implementation tasks

1. Confirm OQ-27, OQ-31 decided.
2. Configure queues and timeouts (FR-01).
3. Write supervision configuration (FR-02).
4. Add failed-job persistence and monitor (FR-03…FR-05).
5. Write the runbook entries (FR-06).
6. Add tests and the manual check list.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | A configuration test asserts each queue's timeout is below its `retry_after` | Automated (PHP 8.3, SQLite in-memory): configuration test | Test output | FR-01 |
| AC-02 | After killing a worker on the verification environment, the supervisor restarts it | Manual (Redis), operator, isolated verification environment after cherry-pick: run the supervised workers and kill one worker process; expected: the supervisor restarts it and queued work continues; evidence: supervisor and worker logs | Operator-recorded log | FR-02 |
| AC-03 | A job failing in the `sync` driver is recorded in the OQ-31 store and visible in the monitor | Automated (PHP 8.3, SQLite in-memory): feature test. Manual (Redis), operator, isolated verification environment after cherry-pick: dispatch a failing job to the real queue and let it exhaust its attempts; expected: it appears in the OQ-31 store and in the monitor; evidence: monitor screenshot and failed-job record | Test output; operator-recorded screen | FR-03 |
| AC-04 | A failed job whose payload contains a sentinel secret shows no sentinel in the monitor | Automated (PHP 8.3, SQLite in-memory): Filament test | Render assertions | FR-04 |
| AC-05 | An admin without permission, a business user and a traveler are denied the monitor and retry | Automated (PHP 8.3, SQLite in-memory): Filament tests | Test output | FR-05 |
| AC-06 | The runbook entries exist and were followed once by the operator on the verification environment | Manual, operator, verification environment after cherry-pick: follow the restart, pause, drain and recovery runbook entries once per queue; expected: each step completes as written; evidence: step-by-step operator record | Operator record | FR-06 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Timeout configuration |
| Architecture tests | no | No new layer rule |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01, AC-03…AC-05 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | No PostgreSQL-only behaviour |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Monitor persistence migrations if OQ-31 uses tables |
| Manual Redis verification (operator, after cherry-pick) | yes | Supervised workers and real failures (AC-02, AC-03) |
| Filament / Livewire | yes | Jobs monitor |
| Concurrency | no | None beyond queue semantics |
| External integration fakes | no | None |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | Runbook walkthrough (AC-06) |
| Accessibility | yes | VER-11 |
| Dependency acceptance | yes | Monitor package per OQ-31, if any |
| Filament Blueprint | no | Not large UI work |
| Security audit | no | Not an authorization or tenancy change beyond one admin page covered by AC-05 |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-27 | B | Ready: S6-T03 (first affected) | No supervisor configuration |
| OQ-31 | B | Ready: S0-T04 (first affected) | No monitor persistence |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Monitor persistence per OQ-31 |
| Additive changes | Configuration and monitor |
| Backfills | Not applicable |
| Data integrity | Not applicable |
| Environment and configuration | Queue and supervisor configuration per environment |
| Cache and configuration refresh | None |
| Workers and scheduler | Supervisor installed by the operator |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Previous worker configuration restorable |
| Manual operational verification | Operator runs AC-02, AC-03 and AC-06 |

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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [queues-scheduler-and-monitoring.md §3](../../operations/queues-scheduler-and-monitoring.md#3-redis-queues-and-workers) |
| Stage plan | [stage-6-operations-and-pwa.md](../../plans/stage-6-operations-and-pwa.md) |
| Related issues | [S0-T04](../stage-0/S0-T04-redis-separation-and-queue-topology.md), [S6-T04](S6-T04-scheduler-and-outbox-operations.md), [S6-T08](S6-T08-health-checks-and-environment-indicator.md), [S6-T16](S6-T16-deployment-and-recovery-rehearsal.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
