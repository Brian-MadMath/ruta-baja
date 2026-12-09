# S7-T02 — Privacy and data exposure verification

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S7-T02 |
| Title | Privacy and data exposure verification |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-7/S7-T02-privacy-and-data-exposure-verification.md` |
| Stage or milestone | Stage 7 — [Release](../../plans/stage-7-release.md) |
| Task type | chore |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Verification only |
| Affected application areas and layers | Release privacy and data-exposure verification (exports, erasure, retention, backups, analytics, offline cache, provider boundaries, logs, caches); the full legal launch review (OQ-34); lifecycle assurance |

## Objective and context

- **Desired outcome:** before release, privacy behaviour is verified end to end — exports isolated, erasure complete, retention applied, backups private, analytics consent-gated, offline caches purged, providers receiving only catalog text, logs and caches free of personal data — and the operator completes the full legal launch review under OQ-34. Approved decisions are consumed, not reopened. No legal compliance is claimed by engineering evidence alone.
- **Relevant existing architecture:** [privacy-and-security.md §12](../../architecture/privacy-and-security.md#12-planned-verification); [backup-restore-and-data-lifecycle.md §4](../../operations/backup-restore-and-data-lifecycle.md#4-data-lifecycle-matrix).
- **Source authority:** [SPEC][spec] L244 (GDPR/LFPDPPP engineering baseline, not legal certification), L258, L260, L399, L401 (privacy tests), L240, L253; A-07.
- **Behaviour that must be preserved:** engineering baseline, not certification; decisions consumed, not reopened (OQ-57, OQ-58 and others).
- **Applicable approved decisions:** A-07, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S4-T11](../stage-4/S4-T11-account-deletion-and-erasure.md), [S4-T12](../stage-4/S4-T12-retention-policy-and-purge-jobs.md), [S5-T05](../stage-5/S5-T05-dual-provider-embeddings.md), [S6-T07](../stage-6/S6-T07-backups-and-restore.md), [S6-T10](../stage-6/S6-T10-consent-gated-analytics.md), [S6-T15](../stage-6/S6-T15-offline-trip-caching-and-purge.md), [S6-T16](../stage-6/S6-T16-deployment-and-recovery-rehearsal.md) |
| Own stage entry | STAGE-7-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S7-T05](S7-T05-release-bootstrap-and-runbook-finalization.md) |
| Direct Class B decisions | OQ-25b, OQ-34 |
| Resolution points | OQ-25b: "Before the affected eligibility or caching contract is implemented: Ready: S3-T07 (first affected); S7 issues verify"; OQ-34: "**Full launch review:** release gate (S7-T02), never a prerequisite of earlier issues. **Specific legal inputs:** required only where a grounded privacy decision needs them — through OQ-20a (log and backup retention), OQ-20c (request deadlines, S4-T10), OQ-20d and statutory erasure (S4-T11) and OQ-58 (sensitive preferences in owner exports, S4-T10) — before the affected behaviour's issue becomes Ready" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-10 (evidence from S6-T16, consumed) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S4-T11](../stage-4/S4-T11-account-deletion-and-erasure.md), [S4-T12](../stage-4/S4-T12-retention-policy-and-purge-jobs.md), [S5-T05](../stage-5/S5-T05-dual-provider-embeddings.md), [S6-T07](../stage-6/S6-T07-backups-and-restore.md), [S6-T10](../stage-6/S6-T10-consent-gated-analytics.md), [S6-T15](../stage-6/S6-T15-offline-trip-caching-and-purge.md), [S6-T16](../stage-6/S6-T16-deployment-and-recovery-rehearsal.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-25b | Stale cached results never bypass suspension, unpublication or access restrictions | Cache mechanism whose privacy behaviour is verified | Decision (consumed) | Release blocked |
| OQ-34 | Engineering baseline, not certification; no legal compliance claimed | Full legal launch review | Operator-recorded review | Release blocked |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - A data-exposure matrix per personal-data category: where it is stored, cached, logged, exported, sent externally, backed up and erased.
  - Verification runs for exports, erasure, retention, consent, analytics, offline purge, provider payloads, logs and caches.
  - Consumption of the S6-T16 restore and replay evidence.
  - The OQ-34 legal review record produced by the operator.
- **Explicitly excluded:**
  - Fixes (made in owning issues).
  - Legal advice by agents.
- **Preserved behaviour:** All privacy contracts.
- **Expected deliverables:** matrix, verification evidence, OQ-34 record reference, findings record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Owner exports contain only the owner's data and no secrets, as decided under OQ-22, OQ-57 and OQ-58 | [SPEC][spec] L240; A-07 |
| FR-02 | Online access is denied immediately on a deletion request; after final erasure no personal row, private media object, server-side cache entry or derived record of the account remains in the live system, except the explicitly permitted minimal legal evidence stored apart from account data; records kept for integrity are irreversibly anonymized (actors in logs per OQ-51); anonymous aggregates remain | [SPEC][spec] L240, L253, L399; OQ-51 |
| FR-03 | Retention purges apply as decided and respect holds | [SPEC][spec] L248–254 |
| FR-04 | Analytics loads only with consent; withdrawal stops it | [SPEC][spec] L373 |
| FR-05 | Offline caches purge on every in-application trigger; online access is denied immediately on the server; an expired offline entry is never displayed and is deleted at the next application execution; server-side deletion is applied on the device at the next execution with a connection; physical deletion on a device that stays offline or never runs the application is not required or claimed; share pages are never cached | [SPEC][spec] L305; P-D12; [PWA §4.5](../../architecture/pwa-and-offline-storage.md#45-disconnected-device-limitation) |
| FR-06 | Provider payloads contain only approved catalog text | [SPEC][spec] L273 |
| FR-07 | Logs, audits, queues and shared caches contain no sensitive values, tokens or raw question text | [SPEC][spec] L256, L258, L401 |
| FR-08 | Backups are kept only within the OQ-20a bound; erased data inside a retained backup is not required to be physically removed before that backup expires, but every restore applies the OQ-41 deletion replay so it is never re-exposed (S6-T07 and S6-T16 evidence) | VER-10; OQ-20a; OQ-41 |
| FR-09 | The OQ-34 review is recorded by the operator before release; no compliance claim is made otherwise | [SPEC][spec] L244; OQ-34 |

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

Verification suites.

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

1. Confirm prerequisites, OQ-25b and OQ-34 scheduling.
2. Build the data-exposure matrix.
3. Run verifications (FR-01…FR-07).
4. Consume S6-T16 evidence (FR-08).
5. Obtain the OQ-34 record (FR-09).
6. Record findings.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Export tests from S4-T10 and S5-T01 pass on the release candidate | Automated (PHP 8.3, SQLite in-memory): suite run | Test output | FR-01 |
| AC-02 | On the verification environment: immediately after a deletion request, the account's existing session and every sign-in method are refused; after final erasure of a seeded account, scans find no personal row, private media object, cache key or index entry for it; the remaining evidence record matches the permitted minimal set and is stored apart from account data; anonymized log entries keep their events without identifying the actor; aggregates are unchanged | Automated (PHP 8.3, SQLite in-memory): erasure suites from S4-T11 and S4-T12. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the erasure for a seeded account and scan every traveler-owned table, the evidence store and the log tables; expected: as stated; evidence: redacted scan output. Manual (Redis), operator, isolated verification environment after cherry-pick: list session and cache keys for the account before and after; expected: none after; evidence: redacted key listings | Test output; operator-recorded scans and key listings | FR-02 |
| AC-03 | Retention suites pass, including holds | Automated (PHP 8.3, SQLite in-memory): suite run | Test output | FR-03 |
| AC-04 | Analytics consent suites pass; the operator confirms no third-party request before consent in a real browser | Automated (PHP 8.3, SQLite in-memory): suite run. Manual (browser), operator, verification environment over HTTPS after cherry-pick: open public pages before and after granting analytics consent with the network panel open; expected: no third-party analytics request occurs before consent; evidence: HAR exports | Test output; operator record | FR-04 |
| AC-05 | Offline purge checks pass for every in-application trigger, for expiry on the next execution and for server-side deletion at the next execution with a connection; the record states that no physical deletion is claimed for a device that stays offline | Manual (browser), operator, verification environment: repeat the S6-T15 browser checks on the release candidate; expected: as stated; evidence: Cache Storage listings and screenshots | Operator record | FR-05 |
| AC-06 | Captured provider-fake inputs contain only projection text | Automated (PHP 8.3, SQLite in-memory): suite run | Test output | FR-06 |
| AC-07 | Sentinel searches over logs, audits, queue payloads and cache contents find nothing | Automated (PHP 8.3, SQLite in-memory): sentinel suite. Manual (Redis), operator, isolated verification environment after cherry-pick: search real queue payloads and cache values for the sentinel values used by the suite; expected: no sentinel is found; evidence: search output | Test output; operator record | FR-07 |
| AC-08 | The S6-T07 and S6-T16 evidence shows replay success with no re-exposure, and the backup listing contains no backup older than the OQ-20a bound | Review of the S6-T07 and S6-T16 evidence; manual, operator: backup listing on the verification environment | Operator evidence; backup listing | FR-08 |
| AC-09 | The OQ-34 review record exists and is dated before release | Review of the record | Operator record | FR-09 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Verification |
| Architecture tests | yes | Sentinel and payload guards |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-04, AC-06, AC-07 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | No PostgreSQL-only behaviour |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Erasure scan (AC-02) |
| Manual Redis verification (operator, after cherry-pick) | yes | Cache and queue scans (AC-02, AC-07) |
| Filament / Livewire | no | Covered by S7-T01 |
| Concurrency | no | Not applicable |
| External integration fakes | yes | Provider fakes |
| Authorized sandbox | no | No real provider calls |
| Other manual verification | yes | Browser checks, OQ-34 review (AC-04, AC-05, AC-09) |
| Accessibility | no | Covered by S7-T03 |
| Dependency acceptance | no | No new package |
| Filament Blueprint | no | No UI |
| Security audit | yes | This issue is the release privacy audit; its findings record is the audit evidence |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-25b | B | Before the affected eligibility or caching contract is implemented: Ready: S3-T07 (first affected); S7 issues verify | Release blocked |
| OQ-34 | B | **Full launch review:** release gate (S7-T02), never a prerequisite of earlier issues. **Specific legal inputs:** required only where a grounded privacy decision needs them — through OQ-20a (log and backup retention), OQ-20c (request deadlines, S4-T10), OQ-20d and statutory erasure (S4-T11) and OQ-58 (sensitive preferences in owner exports, S4-T10) — before the affected behaviour's issue becomes Ready | Release blocked |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | None |
| Additive changes | Verification only |
| Backfills | Not applicable |
| Data integrity | Not applicable |
| Environment and configuration | Verification environment |
| Cache and configuration refresh | Production cache scanned |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Not applicable |
| Manual operational verification | Operator scans, browser checks and OQ-34 review |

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
| AC-09 | Method stated in AC-09 | Not run | — | — | Not yet implemented | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [privacy-and-security.md §12](../../architecture/privacy-and-security.md#12-planned-verification) |
| Stage plan | [stage-7-release.md](../../plans/stage-7-release.md) |
| Related issues | [S4-T10](../stage-4/S4-T10-privacy-requests-and-export.md), [S4-T11](../stage-4/S4-T11-account-deletion-and-erasure.md), [S4-T12](../stage-4/S4-T12-retention-policy-and-purge-jobs.md), [S5-T05](../stage-5/S5-T05-dual-provider-embeddings.md), [S6-T07](../stage-6/S6-T07-backups-and-restore.md), [S6-T10](../stage-6/S6-T10-consent-gated-analytics.md), [S6-T15](../stage-6/S6-T15-offline-trip-caching-and-purge.md), [S6-T16](../stage-6/S6-T16-deployment-and-recovery-rehearsal.md), [S7-T05](S7-T05-release-bootstrap-and-runbook-finalization.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
