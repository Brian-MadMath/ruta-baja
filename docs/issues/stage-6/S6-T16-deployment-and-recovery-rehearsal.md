# S6-T16 — Deployment and recovery rehearsal

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S6-T16 |
| Title | Deployment and recovery rehearsal |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-6/S6-T16-deployment-and-recovery-rehearsal.md` |
| Stage or milestone | Stage 6 — [Operations and PWA](../../plans/stage-6-operations-and-pwa.md) |
| Task type | chore |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None (operator rehearsal) |
| Affected application areas and layers | Operator-run deployment and recovery rehearsal on a verification environment: deployment with migrations and activation sequence, rollback, worker restart, scheduler, backup, restore into isolation with OQ-41 deletion replay, reconciliation, release gating; evidence record |

## Objective and context

- **Desired outcome:** the operator rehearses deployment, rollback and recovery end to end on a non-production verification environment, including a restore with deletion replay, and records evidence that erased data is not re-exposed, revocations hold and derived data is reconciled. Agents prepare the checklist and evidence template; they never run real deployment, backup, restore, replay, queue, scheduler, migration or Redis commands.
- **Relevant existing architecture:** [deployment-and-configuration.md §8](../../operations/deployment-and-configuration.md#8-deployment-and-rollback-contract); [backup-restore-and-data-lifecycle.md §5](../../operations/backup-restore-and-data-lifecycle.md#5-restore-runbook), [§6](../../operations/backup-restore-and-data-lifecycle.md#6-deletion-replay-sequencing).
- **Source authority:** [SPEC][spec] L310 (tested restores; deletions replayed), L403 (manual backup restore, worker restart, expired tokens, failover); A-07.
- **Behaviour that must be preserved:** rehearsal on non-production only; no claim of a tested restore before the operator records it; active conditional implementations are included.
- **Applicable approved decisions:** A-07, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S6-T01](S6-T01-settings-cluster.md), [S6-T02](S6-T02-caching-and-invalidation.md), [S6-T03](S6-T03-queue-workers-and-job-monitoring.md), [S6-T04](S6-T04-scheduler-and-outbox-operations.md), [S6-T05](S6-T05-outgoing-webhooks.md), [S6-T06](S6-T06-notifications-and-mail-log.md), [S6-T07](S6-T07-backups-and-restore.md), [S6-T08](S6-T08-health-checks-and-environment-indicator.md), [S6-T09](S6-T09-geoip-city-detection.md), [S6-T10](S6-T10-consent-gated-analytics.md), [S6-T14](S6-T14-pwa-shell-and-trip-list.md), [S6-T15](S6-T15-offline-trip-caching-and-purge.md) |
| Own stage entry | STAGE-6-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S7-T01](../stage-7/S7-T01-authorization-isolation-verification.md), [S7-T02](../stage-7/S7-T02-privacy-and-data-exposure-verification.md), [S7-T03](../stage-7/S7-T03-accessibility-conformance-review.md), [S7-T04](../stage-7/S7-T04-dependency-and-production-security-review.md) |
| Direct Class B decisions | OQ-27, OQ-41 |
| Resolution points | OQ-27: "Ready: S6-T03 (first affected)"; OQ-41: "Ready: S4-T11 — a Stage 4 erasure-design prerequisite, not deferred to Stage 6" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-10 (restore and deletion replay — operator evidence); VER-16 |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S6-T01](S6-T01-settings-cluster.md), [S6-T02](S6-T02-caching-and-invalidation.md), [S6-T03](S6-T03-queue-workers-and-job-monitoring.md), [S6-T04](S6-T04-scheduler-and-outbox-operations.md), [S6-T05](S6-T05-outgoing-webhooks.md), [S6-T06](S6-T06-notifications-and-mail-log.md), [S6-T07](S6-T07-backups-and-restore.md), [S6-T08](S6-T08-health-checks-and-environment-indicator.md), [S6-T09](S6-T09-geoip-city-detection.md), [S6-T10](S6-T10-consent-gated-analytics.md), [S6-T14](S6-T14-pwa-shell-and-trip-list.md), [S6-T15](S6-T15-offline-trip-caching-and-purge.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-27 | Secrets in env only; supervised workers; timeouts shorter than `retry_after` | Hosting and supervision used in the rehearsal | Decision (S6-T03) | Rehearsal not scheduled |
| OQ-41 | Restored snapshots never re-expose erased data; no journal, ledger, table or storage system preselected | Deletion-replay design exercised | Approved design (S4-T11) | Rehearsal not scheduled |

Active conditional implementations (S6-T17, S6-T18, S6-T19 when activated by their evaluations) are prerequisites of this issue; inactive ones are not.

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Rehearsal checklist and evidence template covering deployment, rollback and recovery.
  - Operator execution on the verification environment.
  - Evidence for each restore-runbook step, including deletion replay and reconciliation.
- **Explicitly excluded:**
  - Production execution.
  - Any agent-run infrastructure command.
- **Preserved behaviour:** All Stage 6 contracts.
- **Expected deliverables:** checklist, evidence template, operator evidence record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | A deployment following the activation sequence completes on the verification environment, including migrations and worker restarts; failover is rehearsed where the OQ-27 hosting decision provides it, otherwise its absence is recorded | [OPS-D §6](../../operations/deployment-and-configuration.md#6-activation-sequence); [SPEC][spec] L403 |
| FR-02 | A rollback to the previous release is rehearsed and its limits recorded | [OPS-D §8](../../operations/deployment-and-configuration.md#8-deployment-and-rollback-contract) |
| FR-03 | A backup is restored into an isolated environment with external side effects disabled | [OPS-B §5](../../operations/backup-restore-and-data-lifecycle.md#5-restore-runbook) |
| FR-04 | The OQ-41 deletion replay is applied; an account erased after the snapshot stays erased, revoked shares stay revoked and withdrawn consents stay withdrawn | OQ-41; VER-10 |
| FR-05 | Indexes, caches, media, queues and outbox are reconciled; no duplicate external side effect is sent | [OPS-B §5](../../operations/backup-restore-and-data-lifecycle.md#5-restore-runbook) |
| FR-06 | After restore and replay: sessions that existed before the restore are invalidated; persisted credential and token state (password-reset and magic-link tokens, share tokens and any revocation recorded after the snapshot) reflects the replay; expired, consumed or revoked restored credentials are rejected; and access fails closed if session invalidation fails | VER-16; [SPEC][spec] L403; [OPS-B §5 step 13](../../operations/backup-restore-and-data-lifecycle.md#5-restore-runbook) |
| FR-07 | Each active conditional implementation is included in the rehearsal | [infrastructure-and-integrations.md §15](../../architecture/infrastructure-and-integrations.md#15-conditional-capabilities) |
| FR-08 | The evidence record states pass or fail for every step, including unresolved failures | [OPS-B §5](../../operations/backup-restore-and-data-lifecycle.md#5-restore-runbook) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

None.

### Models and casts

Not applicable.

### Relationships

Not applicable.

### Constraints and indexes

Not applicable.

### Services and actions

None.

### Authorization and ownership

Not applicable.

### Filament resources and UI behaviour

None.

### Events and jobs

None.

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

1. Confirm all prerequisites done and OQ-27, OQ-41 decided.
2. Write the checklist and evidence template.
3. Operator performs deployment and rollback (FR-01, FR-02).
4. Operator performs backup, isolated restore and replay (FR-03, FR-04).
5. Operator reconciles and secures sessions (FR-05, FR-06).
6. Include active conditional capabilities (FR-07).
7. Record evidence (FR-08).

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Deployment completes with migrations and workers restarted, recorded per step; failover is rehearsed with its result recorded where the OQ-27 hosting decision provides it, and otherwise the record states that no failover exists | Manual (PostgreSQL) and manual (Redis), operator, isolated verification environment after cherry-pick: deploy the release candidate following the activation sequence; then rehearse failover if the OQ-27 decision provides it; expected: migrations complete, workers restart, health checks are green, and failover either recovers service or is recorded as not provided; evidence: deployment log, health screenshot and failover record | Operator evidence | FR-01 |
| AC-02 | Rollback restores the previous release and the record states which migrations are irreversible | Manual, operator, verification environment after cherry-pick: roll back to the previous release; expected: the previous release serves traffic and irreversible migrations are recorded; evidence: rollback log | Operator evidence | FR-02 |
| AC-03 | The restore runs with mail, webhooks, providers and CDN disabled | Manual, operator, verification environment after cherry-pick: restore the latest backup into the isolated recovery environment with mail, webhooks, providers and CDN disabled; expected: the restore completes with no external side effect; evidence: restore log, empty mail log and test-receiver log | Operator evidence | FR-03 |
| AC-04 | A test account erased after the snapshot has no rows after replay; a share revoked after the snapshot returns 404; a withdrawn consent remains withdrawn | Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: after the replay, query the test account erased after the snapshot, request the revoked share and check the withdrawn consent; expected: no row of the erased account exists, the share returns 404 and the consent stays withdrawn; evidence: redacted queries and responses | Operator evidence | FR-04 |
| AC-05 | Search and embedding repair, cache invalidation, media checks and outbox review complete; no duplicate webhook reaches the test receiver | Manual, operator, verification environment after cherry-pick: run search and embedding repair, cache invalidation, media checks and the outbox review; expected: each completes and the test receiver gets no duplicate delivery; evidence: reconciliation record | Operator evidence | FR-05 |
| AC-06 | After restore and replay, a pre-restore session cookie is denied; a reset token and a magic-link token that had expired or been consumed, and a share token revoked after the snapshot, are all refused; with session invalidation forced to fail, access is still denied | Manual (Redis), operator, isolated verification environment after cherry-pick: replay a session cookie captured before the restore after the runbook invalidation step, then repeat with the verification build's invalidation-failure toggle enabled; expected: both attempts are denied and the failure is logged; evidence: response log and redacted session-key listing. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: after replay, query the token and share tables for the test tokens and attempt to use each through the application; expected: the rows show them expired, consumed or revoked (or absent where the replay erases them), and every use is refused; evidence: redacted queries and HTTP responses. The Redis check alone does not establish persisted token revocation | Operator evidence: Redis session check, PostgreSQL token queries and HTTP responses | FR-06 |
| AC-07 | Each activated CI appears in the evidence; inactive ones are listed as inactive | Review of the evidence record | Operator evidence | FR-07 |
| AC-08 | The evidence record lists every step with pass or fail | Review of the evidence record | Operator evidence | FR-08 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Rehearsal |
| Architecture tests | no | Rehearsal |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | no | Rehearsal; no new code |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | Rehearsal |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Restore, replay and checks on PostgreSQL (AC-01, AC-04) |
| Manual Redis verification (operator, after cherry-pick) | yes | Workers, sessions and queues on Redis (AC-01, AC-06) |
| Filament / Livewire | no | No UI |
| Concurrency | no | Not applicable |
| External integration fakes | no | Not applicable |
| Authorized sandbox | yes | Verification environment and a test webhook receiver |
| Other manual verification | yes | Every acceptance criterion is operator-run |
| Accessibility | no | No UI |
| Dependency acceptance | no | No new package |
| Filament Blueprint | no | No UI |
| Security audit | no | No implementation; findings feed S7-T02 and S7-T04 |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-27 | B | Ready: S6-T03 (first affected) | Rehearsal not scheduled |
| OQ-41 | B | Ready: S4-T11 — a Stage 4 erasure-design prerequisite, not deferred to Stage 6 | Rehearsal not scheduled |
| RISK-09 | — | — | Until this evidence exists, no restore is claimed tested |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Rehearsed |
| Additive changes | None in production |
| Backfills | Not applicable |
| Data integrity | Deletion replay verified |
| Environment and configuration | Verification environment prepared by the operator |
| Cache and configuration refresh | Invalidated after restore |
| Workers and scheduler | Restarted |
| External side-effect recovery | External effects disabled during restore |
| Safe rollback boundary | Rehearsed |
| Manual operational verification | The whole issue |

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
| AC-07 | Method stated in AC-07 | Not run | — | — | Not yet implemented | Not applicable |
| AC-08 | Method stated in AC-08 | Not run | — | — | Not yet implemented | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [backup-restore-and-data-lifecycle.md §5](../../operations/backup-restore-and-data-lifecycle.md#5-restore-runbook) |
| Stage plan | [stage-6-operations-and-pwa.md](../../plans/stage-6-operations-and-pwa.md) |
| Related issues | [S6-T01](S6-T01-settings-cluster.md)…[S6-T10](S6-T10-consent-gated-analytics.md), [S6-T14](S6-T14-pwa-shell-and-trip-list.md), [S6-T15](S6-T15-offline-trip-caching-and-purge.md), [S6-T17](S6-T17-administrative-impersonation.md)…[S6-T19](S6-T19-generated-avatars.md) (when active), [S7-T01](../stage-7/S7-T01-authorization-isolation-verification.md)…[S7-T05](../stage-7/S7-T05-release-bootstrap-and-runbook-finalization.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
