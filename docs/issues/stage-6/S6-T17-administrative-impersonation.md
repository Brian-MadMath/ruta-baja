# S6-T17 — Administrative impersonation

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S6-T17 |
| Title | Administrative impersonation |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-6/S6-T17-administrative-impersonation.md` |
| Stage or milestone | Stage 6 — [Operations and PWA](../../plans/stage-6-operations-and-pwa.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Conditional implementation (CI) |
| Specification approval status | Draft |
| Activation decision (CI only) | Conditional implementation: **active only if S6-T13 approves an approach**. When active it requires its own approval, package acceptance, security verification and acceptance evidence, and is required by S6-T16 and STAGE-6-EXIT; when inactive it is not built and blocks nothing ([roadmap §9](../../plans/README.md#9-conditional-dependency-and-activation-rules)) |
| Affected panels | Admin (impersonation action on user records, if approved); never through MCP |
| Affected application areas and layers | Administrative impersonation implemented with the approach approved by S6-T13: authorized actors and targets, recent authentication, visible banner, time limit, activity logging, exclusions |

## Objective and context

- **Desired outcome:** if and only if S6-T13 approves an approach, permitted administrators can impersonate permitted accounts with the safeguards the approval names; every start and end is logged; targets the approval excludes and every MCP path are refused.
- **Relevant existing architecture:** [infrastructure-and-integrations.md §15](../../architecture/infrastructure-and-integrations.md#15-conditional-capabilities); [identity-and-authorization.md §4.4](../../architecture/identity-and-authorization.md#44-super-admin-authority).
- **Source authority:** [SPEC][spec] L308 (never through MCP); P-D25, A-06.
- **Behaviour that must be preserved:** never via MCP; no super-admin escalation; inactive unless activated.
- **Applicable approved decisions:** P-D25, A-06, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T13](../stage-1/S1-T13-admin-user-and-role-management.md), [S1-T14](../stage-1/S1-T14-activity-logging-foundation.md), [S6-T13](S6-T13-administrative-impersonation-decision.md) |
| Own stage entry | STAGE-6-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Activated by S6-T13; when active, a prerequisite of S6-T16 and STAGE-6-EXIT ([roadmap §9](../../plans/README.md#9-conditional-dependency-and-activation-rules)) |
| Directly blocked issues | None |
| Direct Class B decisions | OQ-05d |
| Resolution points | OQ-05d: "S6-T13: **not blocked** — the approach is its outcome. S6-T17: Ready only after an approved approach, and only if activated" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T13](../stage-1/S1-T13-admin-user-and-role-management.md), [S1-T14](../stage-1/S1-T14-activity-logging-foundation.md), [S6-T13](S6-T13-administrative-impersonation-decision.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-05d | Conditional capability; never through MCP (L308); evaluation may approve, reject or defer | The approved approach (outcome of S6-T13) | S6-T13 outcome record | Not Ready; not built |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - The approved approach with every safeguard in the S6-T13 record.
  - Activity logging of start, end and actions under impersonation through S1-T14.
  - Refusal of targets the approval excludes and of every MCP path.
- **Explicitly excluded:**
  - Any approach other than the approved one.
- **Preserved behaviour:** S1-T03, S1-T13, S1-T14, S5-T08.
- **Expected deliverables:** implementation, tests, security-audit record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Only actors permitted by the approval can start impersonation, and only of permitted targets | S6-T13 record |
| FR-02 | Starting requires recent authentication | S6-T13 record |
| FR-03 | A visible banner shows impersonation and offers to stop; sessions end at the approved time limit | S6-T13 record |
| FR-04 | Start, end and actions during impersonation are logged with actor and target | S1-T14; S6-T13 record |
| FR-05 | Targets excluded by the approval and any MCP path are refused | [SPEC][spec] L308; S6-T13 record |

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

- Approved mechanism.

### Authorization and ownership

- Permission and recent authentication.

### Filament resources and UI behaviour

- Action and banner.

### Events and jobs

Not applicable.

### External integrations

Not applicable.

### Cache and consistency

Not applicable.

### Privacy and security

- Logs without payload.

### Accessibility

- Banner accessible; VER-11.

### Localization and formatting

- Banner translated.

## Ordered implementation tasks

1. Confirm S6-T13 approved and the approach recorded.
2. Implement actor and target rules (FR-01, FR-02).
3. Implement banner and time limit (FR-03).
4. Implement logging (FR-04).
5. Implement exclusions (FR-05).
6. Add tests; run the security audit last.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | A non-permitted admin cannot start; a permitted admin cannot target a non-permitted account | Automated (PHP 8.3, SQLite in-memory): feature tests | Test output | FR-01 |
| AC-02 | Without recent authentication, starting prompts re-authentication | Automated (PHP 8.3, SQLite in-memory): feature test | Test output | FR-02 |
| AC-03 | The banner renders on every page during impersonation and the session ends after the limit | Automated (PHP 8.3, SQLite in-memory): feature tests with controlled time. Manual (Redis), operator, isolated verification environment after cherry-pick: start impersonation and wait past the approved time limit with the Redis session driver; expected: the impersonation session ends at the limit; evidence: response log with timestamps | Test output; operator record | FR-03 |
| AC-04 | Start and end entries exist with actor and target | Automated (PHP 8.3, SQLite in-memory): feature test | Activity rows | FR-04 |
| AC-05 | Targeting an account the approval excludes fails; no MCP tool exposes impersonation | Automated (PHP 8.3, SQLite in-memory): feature tests | Test output | FR-05 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Covered by feature tests |
| Architecture tests | yes | No MCP registration of impersonation |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-05 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | Not applicable |
| Manual PostgreSQL verification (operator, after cherry-pick) | no | No schema unless the approach requires one |
| Manual Redis verification (operator, after cherry-pick) | yes | Session expiry (AC-03) |
| Filament / Livewire | yes | Action and banner |
| Concurrency | no | None |
| External integration fakes | no | None |
| Authorized sandbox | no | Not applicable |
| Other manual verification | no | No other manual checks |
| Accessibility | yes | VER-11 |
| Dependency acceptance | yes | Package if the approach uses one |
| Filament Blueprint | no | Not large UI work |
| Security audit | yes | High-risk privilege boundary; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-05d | B | S6-T13: **not blocked** — the approach is its outcome. S6-T17: Ready only after an approved approach, and only if activated | Not Ready until S6-T13 approves an approach |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Only if the approach requires it |
| Additive changes | Action and banner |
| Backfills | Not applicable |
| Data integrity | Not applicable |
| Environment and configuration | Feature flag per environment |
| Cache and configuration refresh | None |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Disable the action |
| Manual operational verification | Operator confirms session expiry |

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
| Related issues | [S6-T13](S6-T13-administrative-impersonation-decision.md), [S1-T13](../stage-1/S1-T13-admin-user-and-role-management.md), [S1-T14](../stage-1/S1-T14-activity-logging-foundation.md), [S5-T08](../stage-5/S5-T08-admin-mcp-server.md), [S6-T16](S6-T16-deployment-and-recovery-rehearsal.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
