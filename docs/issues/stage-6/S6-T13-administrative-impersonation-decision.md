# S6-T13 — Administrative impersonation decision

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S6-T13 |
| Title | Administrative impersonation decision |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-6/S6-T13-administrative-impersonation-decision.md` |
| Stage or milestone | Stage 6 — [Operations and PWA](../../plans/stage-6-operations-and-pwa.md) |
| Task type | investigation |
| Risk tier | High-risk |
| Classification | Mandatory capability evaluation (CE) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — this is the mandatory evaluation that decides activation of S6-T17 |
| Affected panels | None (evaluation) |
| Affected application areas and layers | Decision whether administrative impersonation is offered and by which approach; outcome record; activation of S6-T17 on approval |

## Objective and context

- **Desired outcome:** a recorded decision concludes approved (with a specific approach), rejected or deferred for administrative impersonation. The approach (OQ-05d) is the outcome of this evaluation, not its prerequisite. Only an approval activates S6-T17. Impersonation is never available through MCP.
- **Relevant existing architecture:** [infrastructure-and-integrations.md §15](../../architecture/infrastructure-and-integrations.md#15-conditional-capabilities); [identity-and-authorization.md §4.4](../../architecture/identity-and-authorization.md#44-super-admin-authority).
- **Source authority:** [SPEC][spec] L308 (never through MCP); P-D19, P-D25, A-06.
- **Behaviour that must be preserved:** never through MCP; super-admin rules of S1-T03; the evaluation installs nothing.
- **Applicable approved decisions:** P-D19, P-D25, A-06, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T13](../stage-1/S1-T13-admin-user-and-role-management.md) |
| Own stage entry | STAGE-6-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Activation rule: an approval **with a specific approach** activates S6-T17, which then becomes a prerequisite of S6-T16 and STAGE-6-EXIT; rejected or deferred leaves S6-T17 inactive ([roadmap §9](../../plans/README.md#9-conditional-dependency-and-activation-rules)) |
| Directly blocked issues | [S6-T17](S6-T17-administrative-impersonation.md) |
| Direct Class B decisions | None |
| Resolution points | Not applicable |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | OQ-05d — not a readiness blocker of this evaluation: "S6-T13: **not blocked** — the approach is its outcome. S6-T17: Ready only after an approved approach, and only if activated" |
| VER references | None |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T13](../stage-1/S1-T13-admin-user-and-role-management.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Assessment of need, risks and candidate approaches (package or first-party), covering who may impersonate whom (including privileged-target exclusions), recent authentication, visible banner, time limit, audit trail, and the fixed exclusion of MCP.
  - The outcome record naming the approach on approval (closing OQ-05d).
- **Explicitly excluded:**
  - Implementation (S6-T17).
- **Preserved behaviour:** No production change.
- **Expected deliverables:** decision record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | The evaluation examines administrative impersonation (need, risk and candidate approaches) against every OQ-29 criterion (or the approach criteria stated here for S6-T13) and records the evidence per criterion | OQ-29; P-D25, A-06 |
| FR-02 | The evaluation installs nothing into the application's main branch, enables nothing in any shared environment and makes no production change | [infrastructure-and-integrations.md §15](../../architecture/infrastructure-and-integrations.md#15-conditional-capabilities) |
| FR-03 | The outcome record states exactly one of approved, rejected or deferred, with conditions or reopening triggers | [infrastructure-and-integrations.md §15](../../architecture/infrastructure-and-integrations.md#15-conditional-capabilities) |
| FR-04 | The activation consequence for the conditional implementation is recorded and matches the outcome | [infrastructure-and-integrations.md §15](../../architecture/infrastructure-and-integrations.md#15-conditional-capabilities); [roadmap §9](../../plans/README.md#9-conditional-dependency-and-activation-rules) |
| FR-05 | An approval names one approach and its required safeguards (who may impersonate whom, recent authentication, visible banner, time limit, activity logging, no MCP route) | [SPEC][spec] L308; OQ-05d |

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

1. Gather need and risk evidence (FR-01).
2. Compare approaches without installing (FR-02).
3. Write the outcome record and consequences (FR-03…FR-05).

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The record lists each criterion with the evidence examined and a finding | Review of the evaluation record | Evaluation record | FR-01 |
| AC-02 | The diff of the evaluation run changes only documentation (the evaluation record and, on approval, activation notes for integration) | Review of the commit diff | Diff listing | FR-02 |
| AC-03 | The record names one outcome and, for approval, its conditions; for deferral, the reopening trigger | Review of the record | Evaluation record | FR-03 |
| AC-04 | With an approved outcome the validator run with the matching `--activate` flag passes and the conditional implementation becomes a prerequisite of S6-T16 and STAGE-6-EXIT; with any other outcome the default run passes and nothing is activated | Embedded validator runs for both scenarios | Validator output | FR-04 |
| AC-05 | An approved record names one approach and each safeguard; other outcomes name none | Review of the record | Evaluation record | FR-05 |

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

**Evaluation criteria.** Need (support cases that cannot be served otherwise); risk (privilege escalation, privacy exposure, audit gaps); candidate approaches compared on safeguards: allowed actor and target scopes (including whether super-admin and other privileged targets are excluded), recent authentication, visible banner, time limit, activity logging, and no availability through MCP ([SPEC][spec] L308). OQ-29 does not govern this evaluation; these criteria do.

**Outcome record.** The evaluation ends with a dated record stating exactly one outcome — **approved**, **rejected** or **deferred** — with the evidence examined for each criterion, the reviewer, any conditions attached to an approval, and, for a deferral, what would reopen it.

**Consequences.** *Approved:* S6-T17 becomes active; the activation is recorded in the register and the roadmap during integration, and S6-T17 then requires its own approval, package acceptance, security verification and acceptance evidence, and becomes a prerequisite of S6-T16 and the Stage 6 exit. *Rejected* or *deferred:* S6-T17 stays inactive, is not built, and does not block S6-T16, the Stage 6 exit or the Phase 1 release. OQ-05d is an outcome of this evaluation and is not a readiness blocker of it.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-05d (evaluation outcome; not a blocker of this issue) | B | S6-T13: **not blocked** — the approach is its outcome. S6-T17: Ready only after an approved approach, and only if activated | Not a blocker here; decided as this evaluation's outcome |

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
| Related issues | [S6-T17](S6-T17-administrative-impersonation.md) (conditional), [S1-T13](../stage-1/S1-T13-admin-user-and-role-management.md), [S1-T14](../stage-1/S1-T14-activity-logging-foundation.md), [S5-T08](../stage-5/S5-T08-admin-mcp-server.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
