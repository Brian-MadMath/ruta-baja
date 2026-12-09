# S6-T01 — Settings cluster

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S6-T01 |
| Title | Settings cluster |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-6/S6-T01-settings-cluster.md` |
| Stage or milestone | Stage 6 — [Operations and PWA](../../plans/stage-6-operations-and-pwa.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (System / Settings cluster: one page per settings class already introduced by first consumers) |
| Affected application areas and layers | Admin Settings cluster pages over the Spatie settings classes introduced by S1-T15 and first consumers (General, Privacy, Media, AI, Analytics and any other approved class); settings permissions; settings-mutation auditing per OQ-44a; General settings fields per OQ-44b-GEN |

## Objective and context

- **Desired outcome:** administrators with explicit permissions manage every approved non-secret settings field through one Settings cluster. The cluster reuses the settings classes and fields already introduced by their first consumers and adds only the approved General fields. No secret, credential, provider or model selection is ever a settings field. Every settings mutation is audited by the OQ-44a mechanism.
- **Relevant existing architecture:** [infrastructure-and-integrations.md §6](../../architecture/infrastructure-and-integrations.md#6-persistent-settings); [filament-panels-and-resources.md §8](../../architecture/filament-panels-and-resources.md#8-navigation-map).
- **Source authority:** [SPEC][spec] L279 (secrets and selection in environment only), L289 (settings), L310; A-05.
- **Behaviour that must be preserved:** first consumers own their settings fields; S6-T01 does not introduce them retroactively; no secrets in settings; provider/model selection stays environment-only; Phase 2 features stay off.
- **Applicable approved decisions:** A-05, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T12](../stage-1/S1-T12-locale-resolution.md), [S1-T14](../stage-1/S1-T14-activity-logging-foundation.md), [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md), [S3-T03](../stage-3/S3-T03-approval-request-lifecycle.md), [S3-T08](../stage-3/S3-T08-media-library-and-image-processing.md), [S4-T12](../stage-4/S4-T12-retention-policy-and-purge-jobs.md), [S5-T02](../stage-5/S5-T02-ai-provider-configuration.md), [S6-T10](S6-T10-consent-gated-analytics.md) |
| Own stage entry | STAGE-6-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Optional prerequisite on S3-T02 (field auditing), decided by **OQ-44a**: it applies only if the approved settings-audit mechanism is field auditing. Inactive by default and not an explicit prerequisite at this baseline ([roadmap §9](../../plans/README.md#9-conditional-dependency-and-activation-rules)) |
| Directly blocked issues | [S6-T16](S6-T16-deployment-and-recovery-rehearsal.md) |
| Direct Class B decisions | OQ-57, OQ-44a, OQ-44b-GEN |
| Resolution points | OQ-57: "Ready: S4-T05 (first affected). Release verification (S7-T02, S7-T04) consumes the approved decision; it does not reopen it"; OQ-44a: "Ready: the first issue that performs an audited settings mutation, and S6-T01. If it requires field auditing, the optional edge S6-T01 → S3-T02 applies"; OQ-44b-GEN: "Ready: S6-T01, unless an earlier consumer is identified" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-14 (settings package behaviour, consumed) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T12](../stage-1/S1-T12-locale-resolution.md), [S1-T14](../stage-1/S1-T14-activity-logging-foundation.md), [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md), [S3-T03](../stage-3/S3-T03-approval-request-lifecycle.md), [S3-T08](../stage-3/S3-T08-media-library-and-image-processing.md), [S4-T12](../stage-4/S4-T12-retention-policy-and-purge-jobs.md), [S5-T02](../stage-5/S5-T02-ai-provider-configuration.md), [S6-T10](S6-T10-consent-gated-analytics.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-44a | Settings mutations audited; no secrets in settings | The settings-audit mechanism | Decision; audit tests | No settings page saves until decided |
| OQ-44b-GEN | No invented keys | General settings fields and defaults | Decision; settings test | No General field |
| OQ-57 | Source-required provenance fields kept; provider/model selection environment-only; secrets never exposed; no visibility or redaction policy preselected | Whether any provenance appears on settings pages | Decision | No provenance shown |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Admin Settings cluster with one page per existing settings class.
  - Approved General settings fields (OQ-44b-GEN).
  - Explicit Shield permission per settings page.
  - Auditing of every settings mutation through the OQ-44a mechanism.
  - Validation per field as approved by its owning decision.
- **Explicitly excluded:**
  - New fields for other classes (owned by their first consumers).
  - Secrets, credentials, provider or model selection.
  - Feature flags beyond approved fields (OQ-38).
- **Preserved behaviour:** S1-T15 settings foundation and every first-consumer field.
- **Expected deliverables:** Settings cluster pages, permissions, audit integration, General fields, tests.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | The cluster exposes exactly the settings classes and fields that exist, each on its own page | [INF §6](../../architecture/infrastructure-and-integrations.md#6-persistent-settings) |
| FR-02 | Only the approved General fields are added; no other class gains a field in this issue | OQ-44b-GEN; A-05 |
| FR-03 | No page shows or edits a secret, credential, provider or model selection, or Phase 2 enablement | [SPEC][spec] L279 |
| FR-04 | Each settings page requires its explicit permission; businesses and travelers have no access | [SPEC][spec] L310 |
| FR-05 | Every successful mutation is audited by the OQ-44a mechanism without secret values; a failed save changes nothing | OQ-44a |
| FR-06 | Field validation follows each owning decision; invalid values are rejected | OQ-44b-* |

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

- Settings page classes binding Spatie settings; audit hook per OQ-44a.

### Authorization and ownership

- Shield permission per page.

### Filament resources and UI behaviour

- Admin System / Settings cluster.

### Events and jobs

Not applicable.

### External integrations

Not applicable.

### Cache and consistency

- Settings cache refreshed after save.

### Privacy and security

- No secret values in audits.

### Accessibility

- Settings forms; VER-11.

### Localization and formatting

- Labels translated.

## Ordered implementation tasks

1. Confirm prerequisites and the three direct decisions; confirm whether OQ-44a activates the optional S3-T02 edge.
2. Build one page per existing class (FR-01).
3. Add General fields (FR-02).
4. Add permission and secret guards (FR-03, FR-04).
5. Integrate auditing (FR-05).
6. Add validation (FR-06).
7. Add tests; run the security audit last.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The cluster lists one page per existing settings class and every existing field | Automated (PHP 8.3, SQLite in-memory): Filament tests | Test output | FR-01 |
| AC-02 | Only the General class gains fields, matching the decision | Automated (PHP 8.3, SQLite in-memory): settings tests comparing class definitions to the decisions | Test output | FR-02 |
| AC-03 | No settings class or page contains a secret, credential, provider, model or Phase 2 enablement field | Automated (PHP 8.3, SQLite in-memory): architecture test | Test output | FR-03 |
| AC-04 | An admin without the page permission, a business user and a traveler are denied every settings page and save action | Automated (PHP 8.3, SQLite in-memory): Filament and Livewire tests | Test output | FR-04 |
| AC-05 | A save writes one audit record with old and new non-secret values; a rejected save writes none and changes nothing | Automated (PHP 8.3, SQLite in-memory): feature test against the OQ-44a mechanism | Audit rows; settings state | FR-05 |
| AC-06 | Invalid values for each field are rejected | Automated (PHP 8.3, SQLite in-memory): validation tests | Test output | FR-06 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Covered by Filament tests |
| Architecture tests | yes | No secret or selection field in settings (AC-03) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-06 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | No PostgreSQL-only behaviour |
| Manual PostgreSQL verification (operator, after cherry-pick) | no | Settings storage verified by S1-T15 |
| Manual Redis verification (operator, after cherry-pick) | yes | Settings cache refresh with the production cache store |
| Filament / Livewire | yes | Settings cluster |
| Concurrency | no | Single-save pages |
| External integration fakes | no | None |
| Authorized sandbox | no | Not applicable |
| Other manual verification | no | No other manual checks |
| Accessibility | yes | VER-11 |
| Dependency acceptance | no | No new package |
| Filament Blueprint | yes | Required: a multi-page Admin cluster across several settings classes counts as large UI work; a separate Blueprint prompt precedes implementation |
| Security audit | yes | High-risk admin configuration surface and secrets boundary; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-57 | B | Ready: S4-T05 (first affected). Release verification (S7-T02, S7-T04) consumes the approved decision; it does not reopen it | No provenance shown |
| OQ-44a | B | Ready: the first issue that performs an audited settings mutation, and S6-T01. If it requires field auditing, the optional edge S6-T01 → S3-T02 applies | No save until decided |
| OQ-44b-GEN | B | Ready: S6-T01, unless an earlier consumer is identified | No General field |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Settings migrations for General fields |
| Additive changes | Pages and fields |
| Backfills | Defaults from the decision |
| Data integrity | Audited saves |
| Environment and configuration | None |
| Cache and configuration refresh | Settings cache refreshed |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Removing pages leaves settings values intact |
| Manual operational verification | Operator confirms the cache refresh on the deployed store |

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
| Architecture references | [infrastructure-and-integrations.md §6](../../architecture/infrastructure-and-integrations.md#6-persistent-settings) |
| Stage plan | [stage-6-operations-and-pwa.md](../../plans/stage-6-operations-and-pwa.md) |
| Related issues | [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md), [S3-T02](../stage-3/S3-T02-field-auditing-and-log-surfaces.md) (conditional), [S3-T03](../stage-3/S3-T03-approval-request-lifecycle.md), [S3-T08](../stage-3/S3-T08-media-library-and-image-processing.md), [S4-T12](../stage-4/S4-T12-retention-policy-and-purge-jobs.md), [S5-T02](../stage-5/S5-T02-ai-provider-configuration.md), [S6-T10](S6-T10-consent-gated-analytics.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
