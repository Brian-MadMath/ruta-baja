# S4-T12 — Retention policy and purge jobs

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S4-T12 |
| Title | Retention policy and purge jobs |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-4/S4-T12-retention-policy-and-purge-jobs.md` |
| Stage or milestone | Stage 4 — [Travel and privacy](../../plans/stage-4-travel-and-privacy.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None (jobs); Admin visibility of job runs belongs to S6-T03 |
| Affected application areas and layers | Retention policy implementation; purge jobs for inactive visitors and their data, expired conversations, archived catalog trash after 180 days and other applicable retention rules; integrity and legal hold checks |

## Objective and context

- **Desired outcome:** retention rules run as idempotent purge jobs: inactive visitors and their data after 90 days; conversations after 90 days unless linked to a trip or explicitly kept, with guest expiry overriding; archived catalog trash after 180 days subject to integrity and legal holds. Jobs are runnable and tested here; S6-T04 schedules them. No hold behaviour beyond the OQ-20b decision is invented.
- **Relevant existing architecture:** [privacy-and-security.md §7](../../architecture/privacy-and-security.md#7-retention); [backup-restore-and-data-lifecycle.md](../../operations/backup-restore-and-data-lifecycle.md#1-purpose-and-scope).
- **Source authority:** [SPEC][spec] L248, L249, L254 (retention rules), L256; A-05.
- **Behaviour that must be preserved:** holds protect records from purge; Stage 6 scheduling is not assumed to exist; S4-T12 is not the first introducer of Privacy settings; immediate online revocation is not changed by purge timing.
- **Applicable approved decisions:** A-05, A-07, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md), [S3-T13](../stage-3/S3-T13-unpublish-archive-restore-and-slug-redirects.md), [S4-T01](S4-T01-visitor-identity-and-owner-context.md), [S4-T05](S4-T05-conversations-storage.md), [S4-T11](S4-T11-account-deletion-and-erasure.md) |
| Own stage entry | STAGE-4-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S6-T01](../stage-6/S6-T01-settings-cluster.md), [S6-T04](../stage-6/S6-T04-scheduler-and-outbox-operations.md), [S7-T02](../stage-7/S7-T02-privacy-and-data-exposure-verification.md) |
| Direct Class B decisions | OQ-20b, OQ-41 |
| Resolution points | OQ-20b: "Ready: S3-T13 (first affected)"; OQ-41: "Ready: S4-T11 — a Stage 4 erasure-design prerequisite, not deferred to Stage 6" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None owned |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md), [S3-T13](../stage-3/S3-T13-unpublish-archive-restore-and-slug-redirects.md), [S4-T01](S4-T01-visitor-identity-and-owner-context.md), [S4-T05](S4-T05-conversations-storage.md), [S4-T11](S4-T11-account-deletion-and-erasure.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-20b | Archived trash purged after 180 days subject to holds | Integrity and legal hold rules | Decision; hold tests | Archived-catalog purge disabled until decided |
| OQ-41 | Restored snapshots never re-expose erased data; no journal, ledger, table or storage system preselected | Purge interaction with the deletion-replay design | Approved design; purge evidence | Purges follow the design; no ledger invented |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Purge job for visitors inactive past their expiry (90 days) and all their owned data.
  - Purge job for conversations past `retain_until` that are neither trip-linked nor explicitly kept; guest expiry overrides.
  - Purge job for archived catalog trash after 180 days, skipping records under an integrity or legal hold.
  - Idempotent, batched execution with run reporting.
  - Use of the Privacy settings fields already introduced by S4-T01 and S4-T05.
- **Explicitly excluded:**
  - Scheduling (S6-T04).
  - Log and backup retention (S6-T06, S6-T07, OQ-20a).
  - Account erasure (S4-T11).
- **Preserved behaviour:** S3-T13 archive and restore semantics; S4-T01, S4-T05 settings fields.
- **Expected deliverables:** jobs, commands, tests, manual check list.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Visitors whose expiry passed and their trips, saved items, conversations and consents are purged; claimed data now owned by a user is untouched | [SPEC][spec] L248 |
| FR-02 | Conversations past `retain_until` are purged unless trip-linked or explicitly kept; a guest conversation is purged with its visitor even if kept | [SPEC][spec] L249 |
| FR-03 | Archived catalog records in trash longer than 180 days are purged unless an integrity or legal hold applies under OQ-20b | [SPEC][spec] L254; OQ-20b |
| FR-04 | Purges respect the approved OQ-41 deletion-replay design | OQ-41 |
| FR-05 | Each job is idempotent, processes in bounded batches, and reports counts without personal data | [PRV §11](../../architecture/privacy-and-security.md#11-failure-and-concurrency) |
| FR-06 | Jobs are invocable on demand and by the scheduler without depending on S6-T04 existing | Stage 4 plan §7 |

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

- `PurgeExpiredVisitors`, `PurgeExpiredConversations`, `PurgeArchivedCatalogTrash` jobs and matching console commands.

### Authorization and ownership

Not applicable.

### Filament resources and UI behaviour

Not applicable.

### Events and jobs

Jobs on the `maintenance` queue.

### External integrations

Not applicable.

### Cache and consistency

- Purged owners' cache entries removed post-commit.

### Privacy and security

- Run reports contain counts only.

### Accessibility

No UI.

### Localization and formatting

No user-facing strings.

## Ordered implementation tasks

1. Confirm prerequisites and OQ-20b, OQ-41 decided.
2. Implement the visitor purge (FR-01).
3. Implement the conversation purge (FR-02).
4. Implement the archived-catalog purge with holds (FR-03).
5. Align with the OQ-41 design (FR-04).
6. Add batching, idempotency and reporting (FR-05, FR-06).
7. Add tests and the manual check list.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | A visitor expired one day ago is purged with all owned rows; a visitor expiring tomorrow is kept; data claimed by a user is untouched | Automated (PHP 8.3, SQLite in-memory): time-controlled feature test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: seed visitors expired and not expired, run the purge and scan for orphans; expected: only expired visitors and their owned rows are removed; no orphan rows remain; evidence: before/after counts and orphan-scan output | Row counts; operator-recorded scan | FR-01 |
| AC-02 | Of four expired conversations — plain, trip-linked, kept, and kept but owned by an expired guest — only the plain one and the one owned by the expired guest are purged | Automated (PHP 8.3, SQLite in-memory): feature test | Row state | FR-02 |
| AC-03 | Archived trash older than 180 days is purged; a held record is kept | Automated (PHP 8.3, SQLite in-memory): feature test against the OQ-20b decision | Row state | FR-03 |
| AC-04 | Purge behaviour matches the OQ-41 design record | Review against the design. Automated (PHP 8.3, SQLite in-memory): feature test of the designed behaviour | Design reference; test output | FR-04 |
| AC-05 | Running each job twice yields the same state; a 10,000-row fixture is processed in bounded batches; reports contain only counts | Automated (PHP 8.3, SQLite in-memory): feature tests | Test output | FR-05 |
| AC-06 | Each command runs without the scheduler; a job dispatched to the real queue is processed by a worker | Automated (PHP 8.3, SQLite in-memory): command test on the `sync` queue. Manual (Redis), operator, isolated verification environment after cherry-pick: dispatch each purge job to the real `maintenance` queue with a supervised worker; expected: each job runs on `maintenance` and completes without failure; evidence: worker log and queue listing | Test output; operator-recorded worker log | FR-06 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Covered by feature tests |
| Architecture tests | no | No new layer rule |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-06 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | No PostgreSQL-only behaviour |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Purge with real FK cascades and orphan scan (AC-01) |
| Manual Redis verification (operator, after cherry-pick) | yes | Real `maintenance` queue processing (AC-06) |
| Filament / Livewire | no | No UI |
| Concurrency | yes | A purge racing a claim never deletes claimed data. Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | no | None |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | OQ-41 design alignment review (AC-04) |
| Accessibility | no | No UI |
| Dependency acceptance | no | No new package |
| Filament Blueprint | no | No Filament UI |
| Security audit | yes | High-risk data-lifecycle boundary affecting every traveler table; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-20b | B | Ready: S3-T13 (first affected) | Catalog purge disabled until decided |
| OQ-41 | B | Ready: S4-T11 — a Stage 4 erasure-design prerequisite, not deferred to Stage 6 | Follows the approved design only |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | None |
| Additive changes | Jobs and commands |
| Backfills | First run may purge a backlog; batched |
| Data integrity | Holds checked before every delete |
| Environment and configuration | Retention fields from existing settings |
| Cache and configuration refresh | Post-commit invalidation |
| Workers and scheduler | `maintenance` workers; scheduling by S6-T04 |
| External side-effect recovery | Media of purged records deleted through storage with retries |
| Safe rollback boundary | Disabling jobs is safe; purged data is not restorable by design |
| Manual operational verification | Operator runs the purge and queue checks of AC-01 and AC-06 |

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
| Architecture references | [privacy-and-security.md §7](../../architecture/privacy-and-security.md#7-retention) |
| Stage plan | [stage-4-travel-and-privacy.md](../../plans/stage-4-travel-and-privacy.md) |
| Related issues | [S3-T13](../stage-3/S3-T13-unpublish-archive-restore-and-slug-redirects.md), [S4-T01](S4-T01-visitor-identity-and-owner-context.md), [S4-T05](S4-T05-conversations-storage.md), [S4-T11](S4-T11-account-deletion-and-erasure.md), [S6-T01](../stage-6/S6-T01-settings-cluster.md), [S6-T04](../stage-6/S6-T04-scheduler-and-outbox-operations.md), [S7-T02](../stage-7/S7-T02-privacy-and-data-exposure-verification.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
