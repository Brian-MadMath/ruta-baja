# S6-T10 — Consent gated analytics

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S6-T10 |
| Title | Consent gated analytics |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-6/S6-T10-consent-gated-analytics.md` |
| Stage or milestone | Stage 6 — [Operations and PWA](../../plans/stage-6-operations-and-pwa.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (Analytics settings fields through the Settings cluster later); public pages load trackers only with consent |
| Affected application areas and layers | Consent-gated analytics with jeffersongoncalves/filament-gtm and/or filament-umami per OQ-35; feature flag per OQ-38; Analytics settings fields (OQ-44b-ANA) as first consumer; consent check against S4-T06 |

## Objective and context

- **Desired outcome:** analytics scripts load only on public pages and only after valid analytics consent, behind a feature flag; panels, authenticated routes, share pages and cached personal content are never instrumented. The Analytics settings fields approved under OQ-44b-ANA are introduced here.
- **Relevant existing architecture:** [infrastructure-and-integrations.md §16](../../architecture/infrastructure-and-integrations.md#16-geoip-and-analytics), [§11](../../architecture/infrastructure-and-integrations.md#11-feature-flags); [privacy-and-security.md §4.3](../../architecture/privacy-and-security.md#43-consent).
- **Source authority:** [SPEC][spec] L306, L373 (no tracker without consent), L380 (feature flags).
- **Behaviour that must be preserved:** no tracker without valid consent; analytics IDs may be settings but no secrets; one plugin enabled at a time behind flags.
- **Applicable approved decisions:** P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md), [S4-T06](../stage-4/S4-T06-consent-ledger.md) |
| Own stage entry | STAGE-6-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S6-T01](S6-T01-settings-cluster.md), [S6-T16](S6-T16-deployment-and-recovery-rehearsal.md), [S7-T02](../stage-7/S7-T02-privacy-and-data-exposure-verification.md) |
| Direct Class B decisions | OQ-35, OQ-38, OQ-44b-ANA |
| Resolution points | OQ-35: "Ready: S6-T10"; OQ-38: "Ready: S1-T06 (first affected)"; OQ-44b-ANA: "Ready: S6-T10" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md), [S4-T06](../stage-4/S4-T06-consent-ledger.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-35 | No tracker without valid consent | Analytics provider selection | Decision | No tracker |
| OQ-38 | Analytics, auth and security plugins enabled one at a time behind flags | Feature-flag mechanism | Decision (S1-T06) | Analytics disabled |
| OQ-44b-ANA | Public analytics IDs may be settings; consent applies | Analytics settings fields | Decision; settings test | No Analytics class |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Package acceptance for the selected provider plugin(s).
  - Analytics settings class with approved fields.
  - Consent-gated script injection on public pages only.
  - Feature flag gating.
- **Explicitly excluded:**
  - Panels, `/account`, `/t/{token}`, auth routes.
  - Server-side tracking of personal data.
- **Preserved behaviour:** S4-T06 consent semantics.
- **Expected deliverables:** settings class, injection component, flag, tests, security-audit record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | No analytics script loads without valid, current analytics consent | [SPEC][spec] L306, L373 |
| FR-02 | Withdrawing consent stops loading on the next page view | [SPEC][spec] L373 |
| FR-03 | Scripts never load on panels, authenticated, auth, share or privacy routes | [SPEC][spec] L306; P-D12 |
| FR-04 | Analytics is off unless its feature flag is on; one plugin is enabled at a time | [SPEC][spec] L380; OQ-38 |
| FR-05 | The Analytics settings class contains exactly the approved public IDs and options; no secret | OQ-44b-ANA |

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

- Consent-aware injection component.

### Authorization and ownership

Not applicable.

### Filament resources and UI behaviour

Not applicable.

### Events and jobs

Not applicable.

### External integrations

- Third-party analytics endpoints after consent only.

### Cache and consistency

- Response cache varies by consent state or excludes injected pages.

### Privacy and security

- No personal data sent.

### Accessibility

- No visual change.

### Localization and formatting

Not applicable.

## Ordered implementation tasks

1. Confirm OQ-35, OQ-38, OQ-44b-ANA; run package acceptance.
2. Add the settings class (FR-05).
3. Implement consent-gated injection and route exclusions (FR-01…FR-03).
4. Add the flag (FR-04).
5. Add tests; run the security audit last.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | A public page without consent contains no analytics script; with consent it does | Automated (PHP 8.3, SQLite in-memory): feature tests | Rendered HTML | FR-01 |
| AC-02 | After withdrawal, the next page view contains no script | Automated (PHP 8.3, SQLite in-memory): feature test | Rendered HTML | FR-02 |
| AC-03 | Panel, account, auth, share and export pages never contain the script, with or without consent | Automated (PHP 8.3, SQLite in-memory): feature tests | Rendered HTML | FR-03 |
| AC-04 | With the flag off, no page contains the script; enabling two plugins at once is refused | Automated (PHP 8.3, SQLite in-memory): feature tests | Test output | FR-04 |
| AC-05 | The settings class matches the decision and has no secret field | Automated (PHP 8.3, SQLite in-memory): settings test | Test output | FR-05 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Covered by feature tests |
| Architecture tests | yes | Injection only through the consent-aware component |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-05 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | Not applicable |
| Manual PostgreSQL verification (operator, after cherry-pick) | no | Settings storage verified by S1-T15 |
| Manual Redis verification (operator, after cherry-pick) | no | Not applicable |
| Filament / Livewire | no | Settings page is S6-T01 |
| Concurrency | no | None |
| External integration fakes | no | None |
| Authorized sandbox | yes | Operator verifies a real provider receives events only after consent on the verification environment |
| Other manual verification | no | No other manual checks |
| Accessibility | no | No UI change |
| Dependency acceptance | yes | Analytics plugin acceptance |
| Filament Blueprint | no | No large UI |
| Security audit | yes | High-risk consent boundary for third-party tracking; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-35 | B | Ready: S6-T10 | No tracker |
| OQ-38 | B | Ready: S1-T06 (first affected) | Analytics disabled |
| OQ-44b-ANA | B | Ready: S6-T10 | No Analytics class |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Settings migration for Analytics fields |
| Additive changes | Package, settings, component |
| Backfills | Not applicable |
| Data integrity | Not applicable |
| Environment and configuration | Flag per environment |
| Cache and configuration refresh | Cached public pages must not carry the script for non-consenting visitors |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Third-party data flow after consent |
| Safe rollback boundary | Turning the flag off stops all tracking |
| Manual operational verification | Operator checks real provider receipt after consent |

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
| Architecture references | [infrastructure-and-integrations.md §16](../../architecture/infrastructure-and-integrations.md#16-geoip-and-analytics) |
| Stage plan | [stage-6-operations-and-pwa.md](../../plans/stage-6-operations-and-pwa.md) |
| Related issues | [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md), [S4-T06](../stage-4/S4-T06-consent-ledger.md), [S6-T01](S6-T01-settings-cluster.md), [S7-T02](../stage-7/S7-T02-privacy-and-data-exposure-verification.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
