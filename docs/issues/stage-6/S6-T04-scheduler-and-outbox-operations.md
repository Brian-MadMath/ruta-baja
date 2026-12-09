# S6-T04 — Scheduler and outbox operations

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S6-T04 |
| Title | Scheduler and outbox operations |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-6/S6-T04-scheduler-and-outbox-operations.md` |
| Stage or milestone | Stage 6 — [Operations and PWA](../../plans/stage-6-operations-and-pwa.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None (scheduler); visibility through S6-T03 and S6-T08 |
| Affected application areas and layers | Centralized scheduling of the source-defined responsibilities (expiry purges, backups, health, orphan media, embedding repair, outbox, GeoLite refresh, need-stat rollups); operational outbox integration — sweeps, retention and dead-letter visibility under OQ-43 |

## Objective and context

- **Desired outcome:** every source-defined scheduled responsibility runs from one schedule definition with overlap protection, invoking jobs owned by their domain issues. Outbox operations (sweep, retention, failed-event visibility) follow the OQ-43 lifecycle. S6-T04 is not the first outbox recovery mechanism: S1-T19 already discovers committed undispatched events.
- **Relevant existing architecture:** [infrastructure-and-integrations.md §12](../../architecture/infrastructure-and-integrations.md#12-scheduled-tasks); [queues-scheduler-and-monitoring.md §4](../../operations/queues-scheduler-and-monitoring.md#4-outbox-operations), [§5](../../operations/queues-scheduler-and-monitoring.md#5-scheduled-responsibilities).
- **Source authority:** [SPEC][spec] L293 (scheduled tasks), L297 (outbox).
- **Behaviour that must be preserved:** domain jobs keep their own semantics; no event name added; at-least-once processing; no rollup invented beyond OQ-23.
- **Applicable approved decisions:** P-D15, P-D20, A-01, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S3-T09](../stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S4-T08](../stage-4/S4-T08-anonymous-need-statistics.md), [S4-T12](../stage-4/S4-T12-retention-policy-and-purge-jobs.md), [S5-T05](../stage-5/S5-T05-dual-provider-embeddings.md), [S6-T03](S6-T03-queue-workers-and-job-monitoring.md), [S6-T07](S6-T07-backups-and-restore.md), [S6-T08](S6-T08-health-checks-and-environment-indicator.md), [S6-T09](S6-T09-geoip-city-detection.md) |
| Own stage entry | STAGE-6-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S6-T16](S6-T16-deployment-and-recovery-rehearsal.md) |
| Direct Class B decisions | OQ-43, OQ-23 |
| Resolution points | OQ-43: "Lifecycle: Ready: S1-T19. Each mapping: Ready of its producer or consumer"; OQ-23: "Ready: S4-T08 (first affected)" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S3-T09](../stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S4-T08](../stage-4/S4-T08-anonymous-need-statistics.md), [S4-T12](../stage-4/S4-T12-retention-policy-and-purge-jobs.md), [S5-T05](../stage-5/S5-T05-dual-provider-embeddings.md), [S6-T03](S6-T03-queue-workers-and-job-monitoring.md), [S6-T07](S6-T07-backups-and-restore.md), [S6-T08](S6-T08-health-checks-and-environment-indicator.md), [S6-T09](S6-T09-geoip-city-detection.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-43 | Only the five source event names; events never silently discarded; at-least-once processing, never exactly-once external delivery | Outbox retention, status lifecycle and dead-letter handling for operations | Decision; outbox tests | Only the S1-T19 sweep runs |
| OQ-23 | Anonymous; buckets under 10 hidden; UNIQUE bucket NULLS NOT DISTINCT; exact composition unresolved | Whether need-stat rollups exist and their schedule | Decision | No rollup scheduled |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - One schedule definition registering: visitor and conversation purges and archived trash purge (S4-T12), backups (S6-T07), health (S6-T08), orphan media (S3-T09), embedding repair (S5-T05), outbox sweep and retention (S1-T19, OQ-43), GeoLite refresh (S6-T09), need-stat rollups (S4-T08, if OQ-23 requires).
  - Overlap protection and single-server execution where required.
  - Outbox operational tasks per OQ-43.
- **Explicitly excluded:**
  - The jobs themselves (owned by their domain issues).
- **Preserved behaviour:** Domain job contracts.
- **Expected deliverables:** schedule definition, outbox operations, tests, manual check list.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Each source-defined scheduled responsibility is registered once and invokes its owning job | [SPEC][spec] L293 |
| FR-02 | Scheduled tasks do not overlap themselves and run on one server where required | [OPS-Q §5](../../operations/queues-scheduler-and-monitoring.md#5-scheduled-responsibilities) |
| FR-03 | Outbox sweep, retention and failed-event visibility follow OQ-43; no event is silently discarded | OQ-43 |
| FR-04 | Need-stat rollups are scheduled only if OQ-23 requires them | OQ-23 |
| FR-05 | Schedule failures are visible through the jobs monitor and health checks | [INF §13](../../architecture/infrastructure-and-integrations.md#13-health-jobs-and-environment-indicator) |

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

- Schedule definition in the console kernel or routes file.

### Authorization and ownership

Not applicable.

### Filament resources and UI behaviour

Not applicable.

### Events and jobs

- Outbox operations only; no new event.

### External integrations

Not applicable.

### Cache and consistency

Not applicable.

### Privacy and security

Not applicable.

### Accessibility

No UI.

### Localization and formatting

Not applicable.

## Ordered implementation tasks

1. Confirm OQ-43 and OQ-23 decided.
2. Register responsibilities (FR-01, FR-04).
3. Add overlap protection (FR-02).
4. Implement outbox operations (FR-03).
5. Wire failure visibility (FR-05).
6. Add tests and the manual check list.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The schedule list contains each responsibility with its decided frequency and target job | Automated (PHP 8.3, SQLite in-memory): schedule inspection test | Test output | FR-01 |
| AC-02 | Each task is configured without overlap and, where required, on one server | Automated (PHP 8.3, SQLite in-memory): schedule inspection test. Manual (Redis), operator, isolated verification environment after cherry-pick: start the scheduler on two processes and let an overlap-protected task fire; expected: the task runs once, holding its Redis lock; evidence: scheduler logs and lock key listing | Test output; operator-recorded run | FR-02 |
| AC-03 | An outbox event past its retry limit is visible as failed and retained per OQ-43; retention removes only events allowed by the decision | Automated (PHP 8.3, SQLite in-memory): feature tests | Row state | FR-03 |
| AC-04 | No rollup is scheduled unless the OQ-23 decision requires one | Automated (PHP 8.3, SQLite in-memory): schedule inspection test | Test output | FR-04 |
| AC-05 | A failing scheduled job appears in the monitor and health status | Automated (PHP 8.3, SQLite in-memory): feature test. Manual, operator, verification environment after cherry-pick: run the scheduler for one cycle with one task forced to fail; expected: the failure appears in the jobs monitor and health status; evidence: monitor and health screenshots | Test output; operator record | FR-05 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Covered by schedule tests |
| Architecture tests | no | No new layer rule |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-05 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | No PostgreSQL-only behaviour |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Outbox retention on PostgreSQL |
| Manual Redis verification (operator, after cherry-pick) | yes | Scheduler locks and real queue dispatch (AC-02) |
| Filament / Livewire | no | No UI |
| Concurrency | yes | Overlap protection (AC-02). Automated: inspection; Manual (Redis): the operator checks the real lock |
| External integration fakes | no | None |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | One scheduler cycle (AC-05) |
| Accessibility | no | No UI |
| Dependency acceptance | no | No new package |
| Filament Blueprint | no | No UI |
| Security audit | no | Not an authorization or tenancy change |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-43 | B | Lifecycle: Ready: S1-T19. Each mapping: Ready of its producer or consumer | Only the S1-T19 sweep |
| OQ-23 | B | Ready: S4-T08 (first affected) | No rollup |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | None |
| Additive changes | Schedule |
| Backfills | Not applicable |
| Data integrity | Overlap protection |
| Environment and configuration | Scheduler cron entry on the server |
| Cache and configuration refresh | Lock store |
| Workers and scheduler | Workers for dispatched jobs |
| External side-effect recovery | Jobs own their side effects |
| Safe rollback boundary | Removing the cron entry stops scheduling |
| Manual operational verification | Operator installs the cron entry and runs one cycle |

## Verification evidence

Filled in only when a task authorizes it, with executed results. Allowed outcomes: **Not run**, **Passed**, **Failed**, **Unverified**, **Accepted limitation**. An agent reports a manual part as **manual (PostgreSQL)** or **manual (Redis)** — neither an automated pass nor an automated failure — and the operator later records Passed or Failed for it.

| Criterion | Command or manual procedure | Outcome | Result detail | Evidence reference | Remaining limitation | Limitation decision |
| --- | --- | --- | --- | --- | --- | --- |
| AC-01 | Method stated in AC-01 | Not run | — | — | Not yet implemented | Not applicable |
| AC-02 | Method stated in AC-02 | Not run | — | — | Not yet implemented | Not applicable |
| AC-03 | Method stated in AC-03 | Not run | — | — | Not yet implemented | Not applicable |
| AC-04 | Method stated in AC-04 | Not run | — | — | Not yet implemented | Not applicable |
| AC-05 | Method stated in AC-05 | Not run | — | — | Not yet implemented | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [queues-scheduler-and-monitoring.md §5](../../operations/queues-scheduler-and-monitoring.md#5-scheduled-responsibilities) |
| Stage plan | [stage-6-operations-and-pwa.md](../../plans/stage-6-operations-and-pwa.md) |
| Related issues | [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S3-T09](../stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S4-T08](../stage-4/S4-T08-anonymous-need-statistics.md), [S4-T12](../stage-4/S4-T12-retention-policy-and-purge-jobs.md), [S5-T05](../stage-5/S5-T05-dual-provider-embeddings.md), [S6-T03](S6-T03-queue-workers-and-job-monitoring.md), [S6-T07](S6-T07-backups-and-restore.md), [S6-T08](S6-T08-health-checks-and-environment-indicator.md), [S6-T09](S6-T09-geoip-city-detection.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
