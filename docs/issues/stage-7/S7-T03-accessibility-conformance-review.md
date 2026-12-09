# S7-T03 — Accessibility conformance review

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S7-T03 |
| Title | Accessibility conformance review |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-7/S7-T03-accessibility-conformance-review.md` |
| Stage or milestone | Stage 7 — [Release](../../plans/stage-7-release.md) |
| Task type | chore |
| Risk tier | Standard |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | All public pages, PWA, Account, Business and Admin panels — review only |
| Affected application areas and layers | Accessibility conformance review against the WCAG 2.2 AA target (VER-11) across public pages, PWA, Account, Business and Admin; findings with owning issues |

## Objective and context

- **Desired outcome:** before release, a structured review against WCAG 2.2 AA covers keyboard operation, focus, contrast, labels, error messaging, reflow, motion, alternative text and screen-reader announcements across every user-facing surface, with automated checks and operator manual testing. Findings are fixed in owning issues or recorded as accepted exceptions by the operator.
- **Relevant existing architecture:** [localization-geography-and-accessibility.md](../../architecture/localization-geography-and-accessibility.md#1-purpose-and-scope); [testing-and-quality-gates.md §5](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules).
- **Source authority:** [SPEC][spec] L13 (WCAG 2.2 AA target), L403 (manual keyboard, screen-reader, contrast, mobile and localized-form checks); VER-11.
- **Behaviour that must be preserved:** WCAG 2.2 AA is a target; no conformance claim without the review record.
- **Applicable approved decisions:** P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S6-T14](../stage-6/S6-T14-pwa-shell-and-trip-list.md), [S6-T16](../stage-6/S6-T16-deployment-and-recovery-rehearsal.md) |
| Own stage entry | STAGE-7-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S7-T05](S7-T05-release-bootstrap-and-runbook-finalization.md) |
| Direct Class B decisions | None |
| Resolution points | Not applicable |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-11 |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S6-T14](../stage-6/S6-T14-pwa-shell-and-trip-list.md), [S6-T16](../stage-6/S6-T16-deployment-and-recovery-rehearsal.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - A surface inventory: public pages, PWA shell and offline view, Account, Business and Admin resources and pages.
  - Automated checks where tooling exists (run in the agent environment).
  - Operator manual testing with keyboard and at least one screen reader.
  - A findings record with criterion, severity and owning issue.
- **Explicitly excluded:**
  - Fixes (owning issues).
- **Preserved behaviour:** All UI contracts.
- **Expected deliverables:** inventory, automated results, manual results, findings record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Every user-facing surface is in the inventory | VER-11 |
| FR-02 | Every interactive control is operable by keyboard with visible focus | WCAG 2.2 AA; [SPEC][spec] L312 |
| FR-03 | Text and essential non-text contrast meet AA | WCAG 2.2 AA |
| FR-04 | Form fields have labels and errors are announced, in each of es, en and fr | WCAG 2.2 AA; [SPEC][spec] L312, [SPEC][spec] L403 |
| FR-05 | Content reflows at 320 CSS px without loss and is usable on a mobile device | WCAG 2.2 AA; [SPEC][spec] L403 |
| FR-06 | Images and generated avatars have appropriate alternative text | WCAG 2.2 AA |
| FR-07 | Findings are recorded; release is blocked while any blocking finding is open unless the operator records an accepted exception | Stage 7 plan |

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

Review only.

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

- The subject of this issue.

### Localization and formatting

- Review in es, en and fr.

## Ordered implementation tasks

1. Build the inventory (FR-01).
2. Run automated checks.
3. Operator runs manual checks (FR-02…FR-06).
4. Record findings (FR-07).

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The inventory lists every route and panel page | Review against route and resource listings | Inventory | FR-01 |
| AC-02 | Each inventoried surface passes keyboard and focus checks | Manual (browser), operator, verification environment over HTTPS after cherry-pick: operate every inventoried surface by keyboard only; expected: every control is reachable and operable with visible focus; evidence: per-surface checklist | Operator record | FR-02 |
| AC-03 | Automated contrast checks pass, and the operator confirms custom components | Automated (PHP 8.3, SQLite in-memory): automated checks where available. Manual (browser), operator, verification environment over HTTPS after cherry-pick: spot-check custom components with a contrast tool; expected: every checked pair meets AA; evidence: measurements | Results; operator record | FR-03 |
| AC-04 | Labels and error announcements are confirmed with a screen reader in es, en and fr forms | Manual (browser), operator, verification environment over HTTPS after cherry-pick: complete each form in es, en and fr with a screen reader, including error states; expected: labels and errors are announced; evidence: per-form checklist | Operator record | FR-04 |
| AC-05 | Reflow at 320 CSS px is confirmed and key flows are completed on a real mobile device | Manual (browser), operator, verification environment over HTTPS after cherry-pick: view each surface at 320 CSS px and complete key flows on a mobile device; expected: no content or function is lost; evidence: screenshots and checklist | Operator record | FR-05 |
| AC-06 | Alternative text is present and meaningful | Automated (PHP 8.3, SQLite in-memory): missing-alt checks. Manual (browser), operator, verification environment over HTTPS after cherry-pick: review the alternative text of each image type; expected: the alternative text conveys the image's purpose; evidence: checklist | Results; operator record | FR-06 |
| AC-07 | The findings record exists with no open blocking finding or a recorded exception | Review of the record | Findings record | FR-07 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Review |
| Architecture tests | no | Review |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Automated accessibility checks (AC-03, AC-06) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | Not applicable |
| Manual PostgreSQL verification (operator, after cherry-pick) | no | Not applicable |
| Manual Redis verification (operator, after cherry-pick) | no | Not applicable |
| Filament / Livewire | yes | All panels reviewed |
| Concurrency | no | Not applicable |
| External integration fakes | no | Not applicable |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | Keyboard, screen-reader, reflow and contrast checks (AC-02…AC-06) |
| Accessibility | yes | VER-11 — the subject of this issue |
| Dependency acceptance | no | No new package |
| Filament Blueprint | no | No UI build |
| Security audit | no | Not a security change |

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
| Migration ordering | None |
| Additive changes | None |
| Backfills | Not applicable |
| Data integrity | Not applicable |
| Environment and configuration | Verification environment |
| Cache and configuration refresh | None |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Not applicable |
| Manual operational verification | Operator manual accessibility testing |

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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [localization-geography-and-accessibility.md](../../architecture/localization-geography-and-accessibility.md#1-purpose-and-scope) |
| Stage plan | [stage-7-release.md](../../plans/stage-7-release.md) |
| Related issues | [S6-T14](../stage-6/S6-T14-pwa-shell-and-trip-list.md), [S6-T16](../stage-6/S6-T16-deployment-and-recovery-rehearsal.md), [S7-T05](S7-T05-release-bootstrap-and-runbook-finalization.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
