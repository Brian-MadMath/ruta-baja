# S6-T11 — Watchdog security review

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S6-T11 |
| Title | Watchdog security review |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-6/S6-T11-watchdog-security-review.md` |
| Stage or milestone | Stage 6 — [Operations and PWA](../../plans/stage-6-operations-and-pwa.md) |
| Task type | investigation |
| Risk tier | High-risk |
| Classification | Mandatory capability evaluation (CE) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — this is the mandatory evaluation that decides activation of S6-T18 |
| Affected panels | None (evaluation) |
| Affected application areas and layers | Security review of the Watchdog capability against the OQ-29 criteria; outcome record; activation of S6-T18 on approval |

## Objective and context

- **Desired outcome:** a recorded security review of Watchdog concludes approved, rejected or deferred against the OQ-29 criteria; only an approval activates S6-T18 (read-only installation). Quarantine, external signature updates and lockdown are outside any approval unless separately approved.
- **Relevant existing architecture:** [infrastructure-and-integrations.md §15](../../architecture/infrastructure-and-integrations.md#15-conditional-capabilities).
- **Source authority:** [SPEC][spec] L310 (Watchdog read-only until reviewed); P-D19, P-D25, A-06.
- **Behaviour that must be preserved:** evaluations are mandatory; implementations conditional; no installation by the evaluation; read-only until reviewed.
- **Applicable approved decisions:** P-D19, P-D25, A-06, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md) |
| Own stage entry | STAGE-6-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Activation rule: an **approved** outcome activates S6-T18, which then becomes a prerequisite of S6-T16 and STAGE-6-EXIT; rejected or deferred leaves S6-T18 inactive ([roadmap §9](../../plans/README.md#9-conditional-dependency-and-activation-rules)) |
| Directly blocked issues | [S6-T18](S6-T18-watchdog-read-only-installation.md) |
| Direct Class B decisions | OQ-29 |
| Resolution points | OQ-29: "Ready: S6-T11 and S6-T12 (criteria only, not outcomes)" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-29 | Defines what the evaluations examine without approving either capability in advance; Watchdog read-only until reviewed | Review criteria (not outcomes) | Decision | The evaluation does not start |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Review of Watchdog's code provenance, maintenance, permissions requested, file-system and network behaviour, data collected, failure modes and compatibility, per OQ-29.
  - Explicit assessment of read-only operation and of the separately gated quarantine, external update and lockdown features.
  - The outcome record.
- **Explicitly excluded:**
  - Installation (S6-T18).
  - Approval of quarantine, external signature updates or lockdown.
- **Preserved behaviour:** No production change.
- **Expected deliverables:** evaluation record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | The evaluation examines Watchdog against every OQ-29 criterion (or the approach criteria stated here for S6-T13) and records the evidence per criterion | OQ-29; P-D25, A-06 |
| FR-02 | The evaluation installs nothing into the application's main branch, enables nothing in any shared environment and makes no production change | [infrastructure-and-integrations.md §15](../../architecture/infrastructure-and-integrations.md#15-conditional-capabilities) |
| FR-03 | The outcome record states exactly one of approved, rejected or deferred, with conditions or reopening triggers | [infrastructure-and-integrations.md §15](../../architecture/infrastructure-and-integrations.md#15-conditional-capabilities) |
| FR-04 | The activation consequence for the conditional implementation is recorded and matches the outcome | [infrastructure-and-integrations.md §15](../../architecture/infrastructure-and-integrations.md#15-conditional-capabilities); [roadmap §9](../../plans/README.md#9-conditional-dependency-and-activation-rules) |
| FR-05 | The record states separately whether read-only operation is approved; quarantine, external signature updates and lockdown remain off unless the record explicitly approves each | [SPEC][spec] L310 |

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

1. Confirm OQ-29 criteria approved.
2. Gather evidence per criterion (FR-01).
3. Trial only in a disposable sandbox if needed (FR-02).
4. Write the outcome record with consequences (FR-03…FR-05).

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The record lists each criterion with the evidence examined and a finding | Review of the evaluation record | Evaluation record | FR-01 |
| AC-02 | The diff of the evaluation run changes only documentation (the evaluation record and, on approval, activation notes for integration) | Review of the commit diff | Diff listing | FR-02 |
| AC-03 | The record names one outcome and, for approval, its conditions; for deferral, the reopening trigger | Review of the record | Evaluation record | FR-03 |
| AC-04 | With an approved outcome the validator run with the matching `--activate` flag passes and the conditional implementation becomes a prerequisite of S6-T16 and STAGE-6-EXIT; with any other outcome the default run passes and nothing is activated | Embedded validator runs for both scenarios | Validator output | FR-04 |
| AC-05 | The record contains separate findings for read-only operation, quarantine, external updates and lockdown | Review of the record | Evaluation record | FR-05 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Evaluation, not code |
| Architecture tests | no | No code |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | no | No code |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | Not applicable |
| Manual PostgreSQL verification (operator, after cherry-pick) | no | Not applicable |
| Manual Redis verification (operator, after cherry-pick) | no | Not applicable |
| Filament / Livewire | no | No UI |
| Concurrency | no | Not applicable |
| External integration fakes | no | Not applicable |
| Authorized sandbox | yes | Any hands-on trial runs only in a disposable local sandbox under the P-D49 agent environment, never in a shared environment |
| Other manual verification | yes | Operator approval of the outcome record |
| Accessibility | no | No UI |
| Dependency acceptance | yes | The evaluated package is reviewed against the dependency procedure, but not accepted or installed by this issue |
| Filament Blueprint | no | No UI |
| Security audit | no | No implementation; the security review is the evaluation itself |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

**Evaluation criteria.** The OQ-29 criteria, applied to Watchdog: source and maintenance status; requested permissions; file-system, process and network access; data it collects or sends; behaviour on failure; compatibility with the accepted stack (VER-01); and whether read-only operation is achievable and verifiable.

**Outcome record.** The evaluation ends with a dated record stating exactly one outcome — **approved**, **rejected** or **deferred** — with the evidence examined for each criterion, the reviewer, any conditions attached to an approval, and, for a deferral, what would reopen it.

**Consequences.** *Approved:* S6-T18 becomes active; the activation is recorded in the register and the roadmap during integration, and S6-T18 then requires its own approval, package acceptance, security verification and acceptance evidence, and becomes a prerequisite of S6-T16 and the Stage 6 exit. *Rejected* or *deferred:* S6-T18 stays inactive, is not built, and does not block S6-T16, the Stage 6 exit or the Phase 1 release. Quarantine, external signature updates and lockdown remain off even after approval unless each is separately approved in the record ([SPEC][spec] L310).

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-29 | B | Ready: S6-T11 and S6-T12 (criteria only, not outcomes) | The evaluation does not start |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | None |
| Additive changes | Evaluation record only |
| Backfills | Not applicable |
| Data integrity | Not applicable |
| Environment and configuration | None |
| Cache and configuration refresh | None |
| Workers and scheduler | Not applicable |
| External side-effect recovery | None |
| Safe rollback boundary | Not applicable — documentation only |
| Manual operational verification | Operator approves the outcome record |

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
| Architecture references | [infrastructure-and-integrations.md §15](../../architecture/infrastructure-and-integrations.md#15-conditional-capabilities) |
| Stage plan | [stage-6-operations-and-pwa.md](../../plans/stage-6-operations-and-pwa.md) |
| Related issues | [S6-T18](S6-T18-watchdog-read-only-installation.md) (conditional), [S6-T16](S6-T16-deployment-and-recovery-rehearsal.md), [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
