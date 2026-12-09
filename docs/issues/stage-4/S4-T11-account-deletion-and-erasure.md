# S4-T11 — Account deletion and erasure

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S4-T11 |
| Title | Account deletion and erasure |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-4/S4-T11-account-deletion-and-erasure.md` |
| Stage or milestone | Stage 4 — [Travel and privacy](../../plans/stage-4-travel-and-privacy.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Account (deletion request and cancellation within the grace period); Admin (processing of deletion requests through S4-T10 actions) |
| Affected application areas and layers | `DeleteTravelerAccount` action; deletion request and grace handling; immediate access disablement; session, share and token revocation; erasure of traveler-owned rows and private media; log anonymization; cache invalidation; the approved deletion-replay design and its erasure-design evidence |

## Objective and context

- **Desired outcome:** a traveler can request account deletion: access is disabled immediately and sessions, share links and authentication tokens are revoked; within the decided reversible grace (up to 30 days) the traveler can cancel; afterwards — or by statutory deadline — the account and all traveler-owned children are hard-deleted or irreversibly anonymized, private media deleted, actors anonymized in logs and derived data removed. The approved OQ-41 deletion-replay design is documented so a restored older backup cannot re-expose erased data; the actual restore and replay are verified later (S6-T07, S6-T16).
- **Relevant existing architecture:** [privacy-and-security.md §6](../../architecture/privacy-and-security.md#6-account-deletion-and-erasure), [§8](../../architecture/privacy-and-security.md#8-backups-and-deletion-replay); [backup-restore-and-data-lifecycle.md](../../operations/backup-restore-and-data-lifecycle.md#1-purpose-and-scope).
- **Source authority:** [SPEC][spec] L253 (deletion lifecycle), L256, L310 (backups; deletions replayed), L399 (erasure tests), L136 (revocation); A-07.
- **Behaviour that must be preserved:** immediate online revocation versus eventual physical deletion; traveler accounts only — no business closure workflow (OQ-21); only minimal legally required evidence remains, separate from account data; no deletion ledger, journal or table preselected; no claim that restore was tested.
- **Applicable approved decisions:** A-07, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T06](../stage-1/S1-T06-core-authentication-and-abuse-protection.md), [S1-T14](../stage-1/S1-T14-activity-logging-foundation.md), [S3-T02](../stage-3/S3-T02-field-auditing-and-log-surfaces.md), [S3-T09](../stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S4-T04](S4-T04-trip-sharing.md), [S4-T07](S4-T07-traveler-profiles-and-sensitive-preferences.md), [S4-T09](S4-T09-guest-data-claim.md), [S4-T10](S4-T10-privacy-requests-and-export.md) |
| Own stage entry | STAGE-4-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S4-T12](S4-T12-retention-policy-and-purge-jobs.md), [S5-T01](../stage-5/S5-T01-widgets-and-widget-associations.md), [S6-T07](../stage-6/S6-T07-backups-and-restore.md), [S6-T15](../stage-6/S6-T15-offline-trip-caching-and-purge.md), [S7-T02](../stage-7/S7-T02-privacy-and-data-exposure-verification.md) |
| Direct Class B decisions | OQ-46, OQ-51, OQ-21, OQ-20d, OQ-41 |
| Resolution points | OQ-46: "Ready: S1-T06 (first affected; establishes the mechanism). S1-T13 (role and type changes), S3-T04 (business status changes such as suspension) and S4-T11 (account deletion) are direct consumers that invoke revocation; each needs the resolved mechanism at its own Ready. Issues that merely depend on these are blocked by inheritance, not directly"; OQ-51: "Ready: S1-T14 (first affected)"; OQ-21: "Resolved or explicitly deferred before S3-T04 becomes Ready"; OQ-20d: "Ready: S4-T11"; OQ-41: "Ready: S4-T11 — a Stage 4 erasure-design prerequisite, not deferred to Stage 6" |
| Pending operator decisions (not numbered questions) | [P-D52](../../decisions/decision-traceability.md#73-pending-operator-decisions) — retention or removal and reactivation of passkey credentials and OAuth identity associations during the reversible voluntary-closure grace. Blocks readiness of the affected FR-04 behaviour |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-10 (design evidence here; actual restore and replay in S6-T07 and S6-T16); VER-16 |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T06](../stage-1/S1-T06-core-authentication-and-abuse-protection.md), [S1-T14](../stage-1/S1-T14-activity-logging-foundation.md), [S3-T02](../stage-3/S3-T02-field-auditing-and-log-surfaces.md), [S3-T09](../stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S4-T04](S4-T04-trip-sharing.md), [S4-T07](S4-T07-traveler-profiles-and-sensitive-preferences.md), [S4-T09](S4-T09-guest-data-claim.md), [S4-T10](S4-T10-privacy-requests-and-export.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-46 | Revocation on role, type or status change and on account deletion; authorization fails closed — a delayed or failed Redis invalidation never grants stale elevated access | Invoking the approved revocation mechanism on deletion, including failure handling | Decision (S1-T06); revocation tests | Consumes the S1-T06 mechanism; no new mechanism |
| OQ-51 | Erased actors anonymized in logs | The actor anonymization mechanism for logs | Decision; anonymization tests | No log rewrite until decided |
| OQ-21 | Not invented under traveler erasure; distinct from admission, rejection and suspension | Confirmation that business closure is out of scope or how it is excluded | Decision record | Business accounts cannot use this action |
| OQ-20d | Reversible grace no longer than 30 days | The exact grace period (≤ 30 days) | Decision; grace tests | Final erasure not scheduled until decided |
| OQ-41 | Restored snapshots never re-expose erased data; no journal, ledger, table or storage system preselected | The deletion-replay design that keeps restored snapshots from re-exposing erased data | Approved design record and erasure-design evidence | Erasure not Ready; no mechanism invented |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Deletion request: set `deletion_requested_at`, disable access immediately, revoke sessions (OQ-46), revoke share tokens and authentication tokens.
  - Cancellation within the grace period restoring access.
  - Final erasure: hard delete or irreversible anonymization of the user and every traveler-owned child row (trips and children, saved items, conversations and messages, consents per A-07, profile, privacy requests except minimal legally required evidence), private media deletion, actor anonymization in logs (OQ-51), cache and derived-data removal.
  - Idempotent, resumable erasure with no orphaned personal rows.
  - The approved OQ-41 deletion-replay design and the erasure-design evidence that the design covers every erased category (VER-10 design part).
- **Explicitly excluded:**
  - Business account closure (OQ-21).
  - Backup infrastructure and actual restore/replay (S6-T07, S6-T16).
  - Visitor purge (S4-T12).
  - Offline device purge (S6-T15 denies and removes the data when the application next executes with a connection).
- **Preserved behaviour:** S1-T06 revocation mechanism; S1-T14 activity entries; S3-T02 audits.
- **Expected deliverables:** actions, scheduling hook for final erasure, design record, tests, manual check list, security-audit record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Only traveler accounts (`type=user`) can request deletion; admin and business accounts cannot use this action | A-07; OQ-21 |
| FR-02 | A deletion request sets `deletion_requested_at` and disables access immediately: the next request with an existing session is denied | [SPEC][spec] L253 |
| FR-03 | Sessions are revoked through the OQ-46 mechanism; a failed revocation still denies access (fail closed) and is retried | [SPEC][spec] L136; OQ-46 |
| FR-04 | At request time protected access is denied immediately, sessions are invalidated, share tokens are revoked, and outstanding single-use authentication tokens (password-reset, magic-link and email-verification) and remember-me tokens are invalidated; while access is disabled every sign-in method is refused. Revoked transient tokens are never restored, including on cancellation. Whether passkey credentials and OAuth identity associations are retained for reactivation during the reversible voluntary-closure grace, or removed at request time, is pending operator decision P-D52; this issue selects neither. Authorized cancellation within the grace restores access only as P-D52 decides. At final statutory erasure every credential and identity association of the account is deleted with its other child rows | [SPEC][spec] L253; [PRV §6](../../architecture/privacy-and-security.md#6-account-deletion-and-erasure); P-D52 (pending) |
| FR-05 | Within the decided grace period the traveler can cancel and regain access; after it, erasure proceeds; which sign-in methods remain available after cancellation follows FR-04 and P-D52 | [SPEC][spec] L253; OQ-20d |
| FR-06 | Final erasure deletes or irreversibly anonymizes the user and every traveler-owned child row, leaving no orphaned personal rows | [SPEC][spec] L253, L399 |
| FR-07 | Private media (avatar and any traveler-owned media) are deleted from storage | [SPEC][spec] L253 |
| FR-08 | Erased actors are anonymized in activity, audit and authentication logs through the OQ-51 mechanism | [SPEC][spec] L253; OQ-51 |
| FR-09 | Caches and derived stores lose the erased data; anonymous aggregates remain | [SPEC][spec] L253 |
| FR-10 | Only minimal legally required evidence remains, separate from account data | [SPEC][spec] L240 |
| FR-11 | Erasure is idempotent and resumable after partial failure | [PRV §11](../../architecture/privacy-and-security.md#11-failure-and-concurrency) |
| FR-12 | An approved OQ-41 design states how restoring an older snapshot re-applies erasures, and the erasure-design evidence maps every erased category to that design | OQ-41; VER-10 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

No new table unless the approved OQ-41 design requires one; none is designed here.

### Models and casts

Not applicable.

### Relationships

Not applicable.

### Constraints and indexes

Not applicable.

### Services and actions

- `RequestTravelerDeletion`, `CancelTravelerDeletion`, `EraseTravelerAccount` (resumable, idempotent steps).

### Authorization and ownership

- Owner for request and cancellation; admin processing through S4-T10 permissions.

### Filament resources and UI behaviour

- Account deletion request and cancel actions with clear consequences.

### Events and jobs

Erasure steps run as queued jobs after commit; no source outbox event is defined for erasure.

### External integrations

- Private-media deletion through S3-T09 storage.

### Cache and consistency

- Owner caches invalidated post-commit; invalidation retried until done.

### Privacy and security

- No erased data in logs written by the erasure itself.

### Accessibility

- Account actions; VER-11.

### Localization and formatting

- Confirmation texts translated.

## Ordered implementation tasks

1. Confirm prerequisites and the five direct decisions, including the approved OQ-41 design.
2. Implement request, immediate disablement and revocations (FR-01…FR-04).
3. Implement grace and cancellation (FR-05).
4. Implement final erasure, media deletion, anonymization and cache removal (FR-06…FR-10).
5. Make erasure idempotent and resumable (FR-11).
6. Record the erasure-design evidence against the OQ-41 design (FR-12).
7. Add tests and manual checks; run the security audit last.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | An admin or business account cannot request deletion through this action | Automated (PHP 8.3, SQLite in-memory): feature test | Test output | FR-01 |
| AC-02 | After a request, the user's next request with an existing session is denied and `deletion_requested_at` is set | Automated (PHP 8.3, SQLite in-memory): feature test with in-process session driver. Manual (Redis), operator, isolated verification environment after cherry-pick: sign in with the Redis session driver, submit a deletion request in another tab, then reuse the first session; expected: the reused session is denied; evidence: response log and redacted session-key listing | Test output; operator-recorded response | FR-02 |
| AC-03 | With revocation forced to fail, the next request is still denied, the failure is logged and a retry is scheduled | Automated (PHP 8.3, SQLite in-memory): feature test with a failing revocation fake. Manual (Redis), operator, isolated verification environment after cherry-pick: repeat AC-02 with the verification build's invalidation-failure toggle enabled (VER-16); expected: the reused session is still denied, the failure is logged and a retry is scheduled; evidence: response log, application log entry and queue listing | Test output; operator-recorded result | FR-03 |
| AC-04 | After the request: share links return 404; outstanding reset, magic-link and verification tokens and the remember-me cookie fail; sign-in by password, magic link, Google and passkey is each refused. After cancellation, the old share links and tokens still fail, and passkey and OAuth sign-in and the stored passkey and identity rows behave exactly as the P-D52 decision record states. After final erasure, no passkey or OAuth identity row for the user remains | Automated (PHP 8.3, SQLite in-memory): feature tests per method with provider, passkey and mail fakes; the P-D52-dependent assertions are written from the decision record. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: query the token, share, passkey and identity tables for the test account at each phase (requested, cancelled, erased); expected: the states stated in the criterion; evidence: redacted query output per phase | Test output; operator-recorded queries per phase | FR-04 |
| AC-05 | Cancelling within the grace restores access through the sign-in methods that FR-04 and the P-D52 decision leave available (assertions on passkey and OAuth sign-in are written from the P-D52 decision record); after the grace the erasure job runs | Automated (PHP 8.3, SQLite in-memory): time-controlled feature test | Test output | FR-05 |
| AC-06 | After erasure, no row references the user in any traveler-owned table and no personal child row remains | Automated (PHP 8.3, SQLite in-memory): feature test scanning traveler-owned tables. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the erasure for a seeded account and scan every traveler-owned table with FK cascades active; expected: no row references the user and no personal child row remains; evidence: redacted scan output | Row counts; operator-recorded scan | FR-06 |
| AC-07 | Private media objects of the user are absent from storage after erasure | Automated (PHP 8.3, SQLite in-memory): storage fake assertions | Test output | FR-07 |
| AC-08 | Activity, audit and authentication log entries keep their events and no longer identify the erased actor | Automated (PHP 8.3, SQLite in-memory): feature test against the OQ-51 mechanism | Before/after rows | FR-08 |
| AC-09 | Cache entries for the user are absent after erasure; anonymous aggregates are unchanged | Automated (PHP 8.3, SQLite in-memory): feature test with the array cache store. Manual (Redis), operator, isolated verification environment after cherry-pick: list cache keys for the user before and after erasure; expected: no key for the user remains; anonymous aggregate keys are unchanged; evidence: redacted key listings | Test output; operator-recorded key listing | FR-09 |
| AC-10 | Remaining evidence is limited to the decided minimal record stored apart from account data | Review against the OQ-34/OQ-20b decisions. Automated (PHP 8.3, SQLite in-memory): feature test of what remains | Row listing | FR-10 |
| AC-11 | Erasure interrupted after half its steps and re-run completes with the same end state | Automated (PHP 8.3, SQLite in-memory): feature test with injected failure | Row state | FR-11 |
| AC-12 | The erasure-design evidence lists every erased category and its replay handling under the approved OQ-41 design | Review of the design record (VER-10 design part); no restore is run | Design record; mapping table | FR-12; VER-10 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Covered by feature tests |
| Architecture tests | yes | Erasure steps call owner services, not raw deletes across modules |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-11 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | No PostgreSQL-only behaviour |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Erasure scan with real FK cascades (AC-06) |
| Manual Redis verification (operator, after cherry-pick) | yes | Session denial, failed invalidation and cache removal on Redis (AC-02, AC-03, AC-09; VER-16) |
| Filament / Livewire | yes | Account actions |
| Concurrency | yes | A cancellation racing the erasure job never leaves a half-erased active account. Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | yes | Storage and revocation fakes |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | OQ-41 design review (AC-12); no restore run |
| Accessibility | yes | VER-11 |
| Dependency acceptance | no | No new package |
| Filament Blueprint | no | Not large UI work |
| Security audit | yes | High-risk revocation and erasure boundary; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-46 | B | Ready: S1-T06 (first affected; establishes the mechanism). S1-T13 (role and type changes), S3-T04 (business status changes such as suspension) and S4-T11 (account deletion) are direct consumers that invoke revocation; each needs the resolved mechanism at its own Ready. Issues that merely depend on these are blocked by inheritance, not directly | Consumes the S1-T06 mechanism |
| OQ-51 | B | Ready: S1-T14 (first affected) | No log rewrite until decided |
| OQ-21 | B | Resolved or explicitly deferred before S3-T04 becomes Ready | Business accounts excluded |
| OQ-20d | B | Ready: S4-T11 | No erasure scheduled until decided |
| OQ-41 | B | Ready: S4-T11 — a Stage 4 erasure-design prerequisite, not deferred to Stage 6 | Not Ready without the approved design |
| OQ-34 | B | Release: S7-T02 | No legal compliance claimed |
| RISK-09 | — | — | Restore is not claimed tested; S6-T07 and S6-T16 own it |
| [P-D52](../../decisions/decision-traceability.md#73-pending-operator-decisions) (pending operator decision) | Pending | Before this issue becomes Ready for the credential behaviour in FR-04 | Neither retention nor destructive removal is implemented before the decision; revoked transient tokens are never restored |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | None unless the OQ-41 design requires one |
| Additive changes | Actions and jobs |
| Backfills | Not applicable |
| Data integrity | Idempotent steps; no orphan rows |
| Environment and configuration | Grace period per OQ-20d |
| Cache and configuration refresh | Invalidation retried |
| Workers and scheduler | Erasure jobs need running workers; scheduling by S6-T04 if a schedule is used |
| External side-effect recovery | Media deletion retried; offline devices deny and remove the data when the application next executes with a connection (S6-T15) |
| Safe rollback boundary | Requests within the grace can be cancelled; completed erasure is irreversible by design |
| Manual operational verification | Operator runs the Redis and PostgreSQL checks of AC-02, AC-03, AC-06, AC-09 |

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
| AC-10 | Method stated in AC-10 | Not run | — | — | Not yet implemented | Not applicable |
| AC-11 | Method stated in AC-11 | Not run | — | — | Not yet implemented | Not applicable |
| AC-12 | Method stated in AC-12 | Not run | — | — | Not yet implemented | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [privacy-and-security.md §6, §8](../../architecture/privacy-and-security.md#6-account-deletion-and-erasure) |
| Stage plan | [stage-4-travel-and-privacy.md](../../plans/stage-4-travel-and-privacy.md) |
| Related issues | [S1-T06](../stage-1/S1-T06-core-authentication-and-abuse-protection.md) (revocation), [S1-T14](../stage-1/S1-T14-activity-logging-foundation.md), [S3-T02](../stage-3/S3-T02-field-auditing-and-log-surfaces.md), [S3-T09](../stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S4-T04](S4-T04-trip-sharing.md), [S4-T07](S4-T07-traveler-profiles-and-sensitive-preferences.md), [S4-T09](S4-T09-guest-data-claim.md), [S4-T10](S4-T10-privacy-requests-and-export.md), [S4-T12](S4-T12-retention-policy-and-purge-jobs.md), [S5-T01](../stage-5/S5-T01-widgets-and-widget-associations.md), [S6-T07](../stage-6/S6-T07-backups-and-restore.md), [S6-T15](../stage-6/S6-T15-offline-trip-caching-and-purge.md), [S6-T16](../stage-6/S6-T16-deployment-and-recovery-rehearsal.md), [S7-T02](../stage-7/S7-T02-privacy-and-data-exposure-verification.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
