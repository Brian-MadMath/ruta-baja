# S6-T07 — Backups and restore

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S6-T07 |
| Title | Backups and restore |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-6/S6-T07-backups-and-restore.md` |
| Stage or milestone | Stage 6 — [Operations and PWA](../../plans/stage-6-operations-and-pwa.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (System / Backups: list and least-privilege download with recent authentication) |
| Affected application areas and layers | shuvroroy/filament-spatie-laravel-backup adoption; encrypted private backups with segregated key access; bounded backup retention (OQ-20a); least-privilege download with recent authentication; the restore procedure applying the OQ-41 deletion replay; provenance treatment in backups (OQ-57) |

## Objective and context

- **Desired outcome:** the backup job produces encrypted backups (its schedule is registered by S6-T04) into private storage with segregated key access and bounded retention; permitted administrators download only with recent authentication; and a documented restore procedure restores into an isolated environment, replays deletions under the approved OQ-41 design before any release, and reconciles the components that exist at this issue's boundary (media, outbox and queued jobs, sessions and token state). S6-T07 owns the backup and restore capability and its own acceptance evidence: the operator runs real backups and an isolated restore with deletion replay on an authorized verification environment. S6-T16 later rehearses deployment and recovery across the assembled system, including the reconciliation of capabilities delivered after this issue (application caches S6-T02, scheduled tasks S6-T04, webhook delivery S6-T05, search and embedding repair S5-T05). Agents never run a real backup or restore and never contact PostgreSQL or Redis (P-D49).
- **Relevant existing architecture:** [infrastructure-and-integrations.md §14](../../architecture/infrastructure-and-integrations.md#14-backups-and-restore); [backup-restore-and-data-lifecycle.md §3](../../operations/backup-restore-and-data-lifecycle.md#3-backups), [§5](../../operations/backup-restore-and-data-lifecycle.md#5-restore-runbook), [§6](../../operations/backup-restore-and-data-lifecycle.md#6-deletion-replay-sequencing).
- **Source authority:** [SPEC][spec] L256, L310 (backups encrypted, private, tested restores; deletions replayed).
- **Behaviour that must be preserved:** backups never public or on the CDN; no invented retention; no deletion ledger preselected beyond OQ-41; no claim that a restore was tested until the operator records it (VER-10: this issue's operator evidence for its own components; S6-T16 for the integrated system).
- **Applicable approved decisions:** A-07, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S3-T09](../stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S4-T11](../stage-4/S4-T11-account-deletion-and-erasure.md), [S6-T03](S6-T03-queue-workers-and-job-monitoring.md) |
| Own stage entry | STAGE-6-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S6-T04](S6-T04-scheduler-and-outbox-operations.md), [S6-T16](S6-T16-deployment-and-recovery-rehearsal.md), [S7-T02](../stage-7/S7-T02-privacy-and-data-exposure-verification.md) |
| Direct Class B decisions | OQ-20a, OQ-41, OQ-57 |
| Resolution points | OQ-20a: "**Log retention:** decided per log by its first owner — S1-T14 (activity log), S1-T10 (authentication log), S3-T02 (field audits), S6-T06 (mail log) — at that owner's Ready. **Backup retention:** Ready: S6-T07. Backup retention is never a prerequisite of the logging issues"; OQ-41: "Ready: S4-T11 — a Stage 4 erasure-design prerequisite, not deferred to Stage 6"; OQ-57: "Ready: S4-T05 (first affected). Release verification (S7-T02, S7-T04) consumes the approved decision; it does not reopen it" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-10 (restore with deletion replay; rehearsed in S6-T16) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S3-T09](../stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S4-T11](../stage-4/S4-T11-account-deletion-and-erasure.md), [S6-T03](S6-T03-queue-workers-and-job-monitoring.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-20a | Minimal, restricted, encrypted, short documented retention; no IP or user agent in auth and audit logs; no invented duration | Backup retention duration | Decision | Backups not scheduled for deletion; retention undefined |
| OQ-41 | Restored snapshots never re-expose erased data; no journal, ledger, table or storage system preselected | The approved deletion-replay design applied after restore | Approved design (S4-T11) | Restore procedure incomplete; not Ready |
| OQ-57 | Source-required provenance fields kept; provider/model selection environment-only; secrets never exposed; no visibility or redaction policy preselected | Provenance treatment in backups | Decision | Provenance kept as stored; not exposed in backup listings |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Package acceptance and configuration: encryption, private disk, segregated key access.
  - Admin backup list and least-privilege download requiring recent authentication.
  - Retention per OQ-20a.
  - The restore capability and procedure: isolated target, side effects disabled, key and integrity checks, restore, the mandatory OQ-41 deletion replay, reconciliation of the components available at this boundary, and release gating.
  - Operator-manual execution of a real backup, an isolated restore and the deletion replay on an authorized verification environment, with evidence.
- **Explicitly excluded:**
  - Agent execution of any backup, restore or replay command.
  - The integrated deployment and recovery rehearsal across the assembled system, including active conditional implementations (S6-T16).
  - Selection of a restore mechanism or deletion journal beyond the approved OQ-41 design.
- **Preserved behaviour:** S3-T09 private storage; S4-T11 replay design.
- **Expected deliverables:** configuration, Admin page, procedure, tests, manual check list, security-audit record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Backups are encrypted and stored only on private storage, never in public paths or the CDN | [SPEC][spec] L310 |
| FR-02 | Encryption-key access is segregated from ordinary application access | [SPEC][spec] L310 |
| FR-03 | Downloads require an explicit permission and recent authentication | [SPEC][spec] L310; OQ-36 |
| FR-04 | Backup retention follows OQ-20a; no duration is invented | [SPEC][spec] L256; OQ-20a |
| FR-05 | A backup restores into an isolated environment with external side effects disabled, after key and integrity checks, and the restored data matches the backup | [OPS-B §5](../../operations/backup-restore-and-data-lifecycle.md#5-restore-runbook); [SPEC][spec] L310 |
| FR-06 | Every restore applies the approved OQ-41 deletion replay before release, so data erased, revoked or withdrawn after the snapshot is not re-exposed; release is blocked without it | OQ-41; VER-10 |
| FR-07 | After restore and replay, the components available at this issue's boundary are reconciled without duplicate external side effects: restored media references are checked against storage and no unapproved object is public; outbox events and queued jobs captured in the snapshot are reviewed and none is re-delivered unsafely; sessions that existed before the restore are invalidated; and token state follows the replay. Reconciliation of later capabilities (application caches, scheduled tasks, webhook delivery, search and embedding repair) is not required here and is rehearsed by S6-T16 | [OPS-B §5](../../operations/backup-restore-and-data-lifecycle.md#5-restore-runbook); [SPEC][spec] L256 |
| FR-08 | No secret or provider/model selection is exposed through backup listings; provenance follows OQ-57 | [SPEC][spec] L279; OQ-57 |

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

- Backup configuration; download action with recent-authentication gate; restore procedure with a replay step that cannot be skipped.

### Authorization and ownership

- Admin permission plus recent authentication.

### Filament resources and UI behaviour

- Admin System / Backups.

### Events and jobs

Not applicable.

### External integrations

- Private storage destination.

### Cache and consistency

Not applicable.

### Privacy and security

- Backups encrypted; no secrets in listings.

### Accessibility

- VER-11.

### Localization and formatting

- Labels translated.

## Ordered implementation tasks

1. Confirm OQ-20a, OQ-41, OQ-57; run package acceptance.
2. Configure encryption, private storage, key access (FR-01, FR-02).
3. Build the download page with gates (FR-03, FR-08).
4. Configure retention (FR-04).
5. Implement and document the restore capability with the mandatory replay step (FR-05…FR-07).
6. Prepare the operator checklist; the operator runs AC-01, AC-02, AC-04…AC-07 on the verification environment.
7. Add tests; run the security audit last.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | A backup produced on the verification environment is encrypted, stored only on the private disk and not publicly reachable | Automated (PHP 8.3, SQLite in-memory): configuration tests: the backup destination is a private disk, encryption is enabled and no public disk is configured. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run one real backup of the verification database through the package; attempt to open the archive without the key and request its storage URL without authorization; expected: the archive cannot be read without the key and the URL request is refused; evidence: backup log, redacted storage listing, refused-request record | Test output; operator-recorded backup log, storage listing and refused request | FR-01 |
| AC-02 | The application runtime cannot read the backup encryption key outside the backup process | Manual, operator, authorized verification environment: review key placement and attempt to read the key from an ordinary application process; expected: the attempt fails and the key is held only where the segregated-access decision places it; evidence: redacted key-placement record | Operator-recorded key-placement review | FR-02 |
| AC-03 | A permitted admin without recent authentication is challenged before download; a non-permitted admin is denied | Automated (PHP 8.3, SQLite in-memory): Filament tests | Test output | FR-03 |
| AC-04 | Retention removes backups older than the decided duration and keeps newer ones | Automated (PHP 8.3, SQLite in-memory): configuration test against the OQ-20a decision. Manual, operator, authorized verification environment: run the cleanup with test archives dated either side of the retention limit; expected: only the older archives are removed; evidence: storage listing before and after | Test output; operator-recorded storage listings | FR-04 |
| AC-05 | A real backup restores into an isolated environment with external side effects disabled, after key and integrity checks, and the restored data matches the backup | Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: restore the AC-01 backup into an isolated database with mail, webhooks, providers and CDN disabled, after the key and integrity checks; expected: the checks pass, row counts and checksums of sampled tables match the source at backup time, and no external side effect is emitted; evidence: restore log, integrity-check output, comparison queries, empty mail-log and test-receiver listings | Operator-recorded restore log, integrity output and comparison queries | FR-05 |
| AC-06 | After restore, the OQ-41 deletion replay leaves a test account erased after the snapshot absent, a share revoked after the snapshot returning 404 and a consent withdrawn after the snapshot withdrawn; release is blocked until the replay completes | Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: take a backup, then erase a test account, revoke a share and withdraw a consent; restore the backup into the isolated environment and apply the approved replay; expected: none of the erased data is present, the share returns 404, the consent is withdrawn, and the procedure refuses to mark the restore releasable before the replay step completes; evidence: queries before and after replay, HTTP responses, procedure log | Operator-recorded replay queries, responses and procedure log | FR-06; VER-10 |
| AC-07 | After restore and replay on the verification environment: every restored media reference resolves and no unapproved object is publicly reachable; outbox events and queued jobs present in the snapshot are reviewed and the test receiver records no duplicate delivery; a session cookie captured before the restore is denied | Manual (PostgreSQL) and manual (Redis), operator, authorized isolated verification environment after cherry-pick: run the reconciliation steps of this issue's procedure; expected: as stated, with no step for a capability that does not yet exist; evidence: media reference check output, redacted outbox and queue listings, test-receiver log, response log for the replayed session | Operator-recorded reconciliation record | FR-07 |
| AC-08 | Backup listings show no secret, provider or model value | Automated (PHP 8.3, SQLite in-memory): Filament test | Render assertions | FR-08 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Configuration tests |
| Architecture tests | no | No new layer rule |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Configuration and Filament parts of AC-01, AC-03, AC-04, AC-08 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | No PostgreSQL-only behaviour |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Real backup, isolated restore, integrity comparison, deletion replay and reconciliation (AC-01, AC-05…AC-07; VER-10) |
| Manual Redis verification (operator, after cherry-pick) | yes | Session invalidation and queue state during reconciliation (AC-07) |
| Filament / Livewire | yes | Backups page |
| Concurrency | no | None |
| External integration fakes | yes | Storage fakes |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | Key placement (AC-02), retention cleanup (AC-04); S6-T16 later rehearses recovery across the assembled system |
| Accessibility | yes | VER-11 |
| Dependency acceptance | yes | Backup package acceptance |
| Filament Blueprint | no | Not large UI work |
| Security audit | yes | High-risk confidentiality boundary for all data; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-20a | B | **Log retention:** decided per log by its first owner — S1-T14 (activity log), S1-T10 (authentication log), S3-T02 (field audits), S6-T06 (mail log) — at that owner's Ready. **Backup retention:** Ready: S6-T07. Backup retention is never a prerequisite of the logging issues | No retention invented |
| OQ-41 | B | Ready: S4-T11 — a Stage 4 erasure-design prerequisite, not deferred to Stage 6 | Not Ready without the approved design |
| OQ-57 | B | Ready: S4-T05 (first affected). Release verification (S7-T02, S7-T04) consumes the approved decision; it does not reopen it | Provenance not exposed |
| RISK-09 | — | — | No restore is claimed tested until the operator records AC-05…AC-07 evidence; S6-T16 adds the integrated rehearsal across the assembled system |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Package migrations if any |
| Additive changes | Configuration and page |
| Backfills | Not applicable |
| Data integrity | Encryption and private storage |
| Environment and configuration | Backup disk and key configured by the operator |
| Cache and configuration refresh | None |
| Workers and scheduler | Backup jobs scheduled by S6-T04 |
| External side-effect recovery | Storage costs |
| Safe rollback boundary | Disabling the schedule stops new backups; existing backups follow retention |
| Manual operational verification | Operator runs AC-01, AC-02 and AC-04…AC-07 on the authorized verification environment |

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
| Architecture references | [backup-restore-and-data-lifecycle.md §3](../../operations/backup-restore-and-data-lifecycle.md#3-backups) |
| Stage plan | [stage-6-operations-and-pwa.md](../../plans/stage-6-operations-and-pwa.md) |
| Related issues | [S3-T09](../stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S4-T11](../stage-4/S4-T11-account-deletion-and-erasure.md), [S6-T03](S6-T03-queue-workers-and-job-monitoring.md), [S6-T04](S6-T04-scheduler-and-outbox-operations.md), [S6-T16](S6-T16-deployment-and-recovery-rehearsal.md), [S7-T02](../stage-7/S7-T02-privacy-and-data-exposure-verification.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
