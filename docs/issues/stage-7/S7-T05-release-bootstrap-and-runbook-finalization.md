# S7-T05 — Release bootstrap and runbook finalization

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S7-T05 |
| Title | Release bootstrap and runbook finalization |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-7/S7-T05-release-bootstrap-and-runbook-finalization.md` |
| Stage or milestone | Stage 7 — [Release](../../plans/stage-7-release.md) |
| Task type | chore |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (first super admin) — operator bootstrap |
| Affected application areas and layers | Release bootstrap execution: running the S1-T06 bootstrap seeder, granting the first super admin per S1-T03, loading approved initial taxonomy and accessibility data (OQ-40), finalizing the runbook and release checklist |

## Objective and context

- **Desired outcome:** the operator bootstraps production with the default admin seeder, grants the first super admin by the approved procedure, loads only approved initial reference data, and completes the release checklist and runbook with evidence. Agents prepare the checklist; they never run production commands.
- **Relevant existing architecture:** [deployment-and-configuration.md §5](../../operations/deployment-and-configuration.md#5-bootstrap), [§9](../../operations/deployment-and-configuration.md#9-release-acceptance-checklist); [identity-and-authorization.md §4.10](../../architecture/identity-and-authorization.md#410-default-admin-bootstrap).
- **Source authority:** [SPEC][spec] L134 (bootstrap), L310; A-05.
- **Behaviour that must be preserved:** no invented seed values; no hard-coded credentials; super-admin grant per S1-T03 only.
- **Applicable approved decisions:** A-05, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S7-T01](S7-T01-authorization-isolation-verification.md), [S7-T02](S7-T02-privacy-and-data-exposure-verification.md), [S7-T03](S7-T03-accessibility-conformance-review.md), [S7-T04](S7-T04-dependency-and-production-security-review.md) |
| Own stage entry | STAGE-7-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | None |
| Direct Class B decisions | OQ-27, OQ-40 |
| Resolution points | OQ-27: "Ready: S6-T03 (first affected)"; OQ-40: "Ready: S1-T11 for business categories; each other taxonomy by its first consumer" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S7-T01](S7-T01-authorization-isolation-verification.md), [S7-T02](S7-T02-privacy-and-data-exposure-verification.md), [S7-T03](S7-T03-accessibility-conformance-review.md), [S7-T04](S7-T04-dependency-and-production-security-review.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-27 | Secrets in env only; supervised workers; timeouts shorter than `retry_after` | Hosting and secret management used at release | Decision | Release not executed |
| OQ-40 | S1-T11 is the first real business-category consumer; factories support isolated tests but do not establish production data; no invented seed values; not all deferred to Stage 7 | Initial taxonomy and accessibility-feature data source | Decision | No reference data loaded |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Release checklist covering S7-T01…S7-T04 evidence, configuration, migrations, workers, scheduler, backups and health.
  - Operator execution of the bootstrap seeder and first super-admin grant.
  - Loading of approved reference data only.
  - Final runbook updates.
- **Explicitly excluded:**
  - Any production change outside the checklist.
- **Preserved behaviour:** S1-T03, S1-T06 bootstrap contracts.
- **Expected deliverables:** checklist, runbook, operator evidence.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Release proceeds only when S7-T01…S7-T04 findings records show no open blocking finding | Stage 7 plan |
| FR-02 | The bootstrap seeder creates the default admin without hard-coded credentials, using environment-provided values or the approved procedure | [SPEC][spec] L134; [IDN §4.10](../../architecture/identity-and-authorization.md#410-default-admin-bootstrap) |
| FR-03 | The first super admin is granted only through the S1-T03 procedure and the grant is logged | S1-T03 |
| FR-04 | Only reference data approved under OQ-40 is loaded; no value is invented | OQ-40 |
| FR-05 | Workers, scheduler, backups and health checks are confirmed running after release | [OPS-D §9](../../operations/deployment-and-configuration.md#9-release-acceptance-checklist) |
| FR-06 | The runbook and checklist are finalized with operator evidence | [OPS-D §9](../../operations/deployment-and-configuration.md#9-release-acceptance-checklist) |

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

Existing seeder and grant command.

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

1. Confirm S7-T01…S7-T04 done; OQ-27 and OQ-40 decided.
2. Prepare the checklist (FR-01, FR-05).
3. Operator runs bootstrap and grant (FR-02, FR-03).
4. Operator loads approved reference data (FR-04).
5. Finalize the runbook (FR-06).

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The checklist references the four findings records with no open blocking finding | Review of the checklist | Checklist | FR-01 |
| AC-02 | The default admin exists after seeding; no credential appears in the repository or logs | Manual (PostgreSQL), operator, production during the release window, read-only checks only: confirm the default admin row exists; run a secret scan of the repository; expected: the admin exists and the scan finds no credential; evidence: redacted query output and scan output | Operator record; scan output | FR-02 |
| AC-03 | The first super admin exists, was granted only by the S1-T03 procedure, and the grant has a log entry | Manual (PostgreSQL), operator, production during the release window, read-only checks only: query super-admin flags and the grant log; expected: the first super admin exists and its grant is logged; evidence: redacted query output | Operator record | FR-03 |
| AC-04 | Loaded reference data matches the approved source exactly | Manual (PostgreSQL), operator, production during the release window, read-only checks only: compare loaded reference data with the approved OQ-40 source; expected: the data matches exactly; evidence: comparison output | Operator record | FR-04 |
| AC-05 | Health checks are green and workers, scheduler and backups confirmed | Manual (PostgreSQL and Redis), operator, production during the release window, read-only checks only: open the health page and the jobs monitor; confirm a scheduler heartbeat and the latest backup; expected: all are green or present; evidence: screenshots | Operator record | FR-05 |
| AC-06 | The runbook and checklist are complete and signed off by the operator | Review | Operator sign-off | FR-06 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Operator execution |
| Architecture tests | no | Not applicable |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | no | Bootstrap seeder tested in S1-T06 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | Not applicable |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Production checks (AC-03, AC-05) |
| Manual Redis verification (operator, after cherry-pick) | yes | Workers and scheduler (AC-05) |
| Filament / Livewire | no | No UI |
| Concurrency | no | Not applicable |
| External integration fakes | no | Not applicable |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | Every acceptance criterion is operator-run |
| Accessibility | no | Covered by S7-T03 |
| Dependency acceptance | no | No new package |
| Filament Blueprint | no | No UI |
| Security audit | no | Release audits are S7-T01, S7-T02 and S7-T04 |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-27 | B | Ready: S6-T03 (first affected) | Release not executed |
| OQ-40 | B | Ready: S1-T11 for business categories; each other taxonomy by its first consumer | No reference data |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Production migrations run by the operator per the checklist |
| Additive changes | Bootstrap data |
| Backfills | Approved reference data |
| Data integrity | Single super admin |
| Environment and configuration | Production environment by the operator |
| Cache and configuration refresh | Configuration and route caches built |
| Workers and scheduler | Started under supervision |
| External side-effect recovery | Release announcement outside scope |
| Safe rollback boundary | Per S6-T16 rehearsal |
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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [deployment-and-configuration.md §9](../../operations/deployment-and-configuration.md#9-release-acceptance-checklist) |
| Stage plan | [stage-7-release.md](../../plans/stage-7-release.md) |
| Related issues | [S1-T03](../stage-1/S1-T03-super-admin-authority.md), [S1-T06](../stage-1/S1-T06-core-authentication-and-abuse-protection.md), [S7-T01](S7-T01-authorization-isolation-verification.md)…[S7-T04](S7-T04-dependency-and-production-security-review.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
