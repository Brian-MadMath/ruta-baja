# S6-T18 — Watchdog read only installation

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S6-T18 |
| Title | Watchdog read only installation |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-6/S6-T18-watchdog-read-only-installation.md` |
| Stage or milestone | Stage 6 — [Operations and PWA](../../plans/stage-6-operations-and-pwa.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Conditional implementation (CI) |
| Specification approval status | Draft |
| Activation decision (CI only) | Conditional implementation: **active only if S6-T11 approves**. When active it requires its own approval, package acceptance, security verification and acceptance evidence, and is required by S6-T16 and STAGE-6-EXIT; when inactive it is not built and blocks nothing ([roadmap §9](../../plans/README.md#9-conditional-dependency-and-activation-rules)) |
| Affected panels | Admin (Watchdog read-only view, if approved) |
| Affected application areas and layers | Watchdog installation in read-only mode under the S6-T11 approval; package acceptance; quarantine, external signature updates and lockdown disabled unless separately approved |

## Objective and context

- **Desired outcome:** if and only if S6-T11 approves, Watchdog is installed read-only: it reports findings to permitted admins but never quarantines, fetches external signatures or locks down unless the approval record explicitly enables each.
- **Relevant existing architecture:** [infrastructure-and-integrations.md §15](../../architecture/infrastructure-and-integrations.md#15-conditional-capabilities).
- **Source authority:** [SPEC][spec] L310 (Watchdog read-only until reviewed); P-D25, A-06.
- **Behaviour that must be preserved:** read-only by default; inactive unless activated.
- **Applicable approved decisions:** P-D25, A-06, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S6-T11](S6-T11-watchdog-security-review.md) |
| Own stage entry | STAGE-6-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Activated by S6-T11; when active, a prerequisite of S6-T16 and STAGE-6-EXIT ([roadmap §9](../../plans/README.md#9-conditional-dependency-and-activation-rules)) |
| Directly blocked issues | None |
| Direct Class B decisions | None |
| Resolution points | Not applicable |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S6-T11](S6-T11-watchdog-security-review.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Package acceptance per VER-01.
  - Read-only configuration with quarantine, external updates and lockdown off.
  - Admin findings view with permission.
- **Explicitly excluded:**
  - Any feature not approved in the S6-T11 record.
- **Preserved behaviour:** S1-T05 panel boundaries.
- **Expected deliverables:** package record, configuration, tests, security-audit record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Watchdog is installed only after package acceptance | VER-01 |
| FR-02 | Quarantine, external signature updates and lockdown are disabled unless the S6-T11 record enables each | [SPEC][spec] L310 |
| FR-03 | Findings are visible only to permitted admins | [SPEC][spec] L310 |
| FR-04 | Watchdog modifies no application file or data in read-only mode | [SPEC][spec] L310 |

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

- Package configuration.

### Authorization and ownership

- Admin permission.

### Filament resources and UI behaviour

- Findings view.

### Events and jobs

Not applicable.

### External integrations

Not applicable.

### Cache and consistency

Not applicable.

### Privacy and security

Not applicable.

### Accessibility

- VER-11.

### Localization and formatting

Not applicable.

## Ordered implementation tasks

1. Confirm S6-T11 approved.
2. Run package acceptance (FR-01).
3. Configure read-only mode (FR-02, FR-04).
4. Add the view and permission (FR-03).
5. Add tests; run the security audit last.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The acceptance record exists before installation | Review of the record | Record | FR-01 |
| AC-02 | Configuration shows quarantine, external updates and lockdown off (unless approved) | Automated (PHP 8.3, SQLite in-memory): configuration test | Test output | FR-02 |
| AC-03 | Non-permitted admins, businesses and travelers are denied the findings view | Automated (PHP 8.3, SQLite in-memory): Filament tests | Test output | FR-03 |
| AC-04 | A scan on the verification environment changes no file checksum or row | Manual, operator, verification environment after cherry-pick: run a scan with file checksums and row counts taken before and after; expected: no checksum or row count changes; evidence: checksum and count listings | Operator record | FR-04 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Configuration test |
| Architecture tests | no | No new layer rule |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-02, AC-03 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | Not applicable |
| Manual PostgreSQL verification (operator, after cherry-pick) | no | Package migrations, if any, run by the operator |
| Manual Redis verification (operator, after cherry-pick) | no | Not applicable |
| Filament / Livewire | yes | Findings view |
| Concurrency | no | None |
| External integration fakes | no | None |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | Read-only scan (AC-04) |
| Accessibility | yes | VER-11 |
| Dependency acceptance | yes | Watchdog acceptance |
| Filament Blueprint | no | Not large UI work |
| Security audit | yes | High-risk security tooling with file-system access; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Package migrations, if any |
| Additive changes | Package |
| Backfills | Not applicable |
| Data integrity | Read-only |
| Environment and configuration | Flags off |
| Cache and configuration refresh | None |
| Workers and scheduler | Scans scheduled only as approved |
| External side-effect recovery | None in read-only mode |
| Safe rollback boundary | Uninstall the package |
| Manual operational verification | Operator read-only scan |

## Verification evidence

Filled in only when a task authorizes it, with executed results. Allowed outcomes: **Not run**, **Passed**, **Failed**, **Unverified**, **Accepted limitation**. An agent reports a manual part as **manual (PostgreSQL)** or **manual (Redis)** — neither an automated pass nor an automated failure — and the operator later records Passed or Failed for it.

| Criterion | Command or manual procedure | Outcome | Result detail | Evidence reference | Remaining limitation | Limitation decision |
| --- | --- | --- | --- | --- | --- | --- |
| AC-01 | Method stated in AC-01 | Not run | — | — | Not yet implemented | Not applicable |
| AC-02 | Method stated in AC-02 | Not run | — | — | Not yet implemented | Not applicable |
| AC-03 | Method stated in AC-03 | Not run | — | — | Not yet implemented | Not applicable |
| AC-04 | Method stated in AC-04 | Not run | — | — | Not yet implemented | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [infrastructure-and-integrations.md §15](../../architecture/infrastructure-and-integrations.md#15-conditional-capabilities) |
| Stage plan | [stage-6-operations-and-pwa.md](../../plans/stage-6-operations-and-pwa.md) |
| Related issues | [S6-T11](S6-T11-watchdog-security-review.md), [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S6-T16](S6-T16-deployment-and-recovery-rehearsal.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
