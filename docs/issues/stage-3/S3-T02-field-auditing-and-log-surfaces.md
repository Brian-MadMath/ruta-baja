# S3-T02 — Field auditing and log surfaces

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S3-T02 |
| Title | Field auditing and log surfaces |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-3/S3-T02-field-auditing-and-log-surfaces.md` |
| Stage or milestone | Stage 3 — [Moderation and media](../../plans/stage-3-moderation-and-media.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin only (Admin / System: activity log and audits, view-only, restricted by permission). Business and Account panels have no log surface |
| Affected application areas and layers | Package acceptance for `owen-it/laravel-auditing`, `tapp/filament-auditing` and `pxlrbt/filament-activity-log`; auditing configuration on the moderated catalog models and `Business`; redaction and IP/user-agent suppression configuration; read-only Admin log resources or pages; policies and Shield permission keys for log access; retention pruning definition for audits (OQ-20a) |

## Objective and context

- **Desired outcome:** approved content field changes on moderated records (businesses, places, experiences, offers, events) produce field-level audit records with sensitive values redacted and no IP address or user agent stored. Admins holding the relevant permission can view — but never edit, delete or "restore from" — the activity log (the S1-T14 foundation) and the audits in the Admin / System group. Ordinary users have no write path to either log. The audit retention follows the decided field-audit retention.
- **Relevant existing architecture:** [data-model.md — audits](../../architecture/data-model.md#audits) and [activity_log](../../architecture/data-model.md#activity_log); [moderation-and-publication.md §4.6](../../architecture/moderation-and-publication.md#46-activity-audit-and-outbox); [privacy-and-security.md §4.5](../../architecture/privacy-and-security.md#45-logging-redaction), [§7](../../architecture/privacy-and-security.md#7-retention); [filament-panels-and-resources.md](../../architecture/filament-panels-and-resources.md) (Admin / System group; "Activity log, audits — view; editing prohibited").
- **Source authority:** [SPEC][spec] L206 (audits record approved content field changes, redacted, no IP/UA; activity entries explicit events only; erased actors anonymized; restores only through a validated approval action; tightly controlled read access; append-only for ordinary users), L258 (logging redaction), L111 (retention principles), L338–380 (package manifest).
- **Behaviour that must be preserved:** S1-T14 remains the single activity-log foundation (no second package or table); activity entries remain explicit business events, not every save; no IP or user agent in any audit or activity record; restores happen only through approval actions, never through a log interface.
- **Applicable approved decisions:** P-D17 (early activity foundation in S1-T14), P-D13 (dictionary), A-03 (surfaces show only implemented actions).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T14](../stage-1/S1-T14-activity-logging-foundation.md), [S2-T06](../stage-2/S2-T06-catalog-content-foundation.md), [S2-T07](../stage-2/S2-T07-business-profiles.md) |
| Own stage entry | STAGE-3-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Conditional reverse dependency: S6-T01 additionally requires this issue only if the OQ-44a decision establishes that settings mutations are audited through field auditing (optional edge, **inactive** by default) |
| Directly blocked issues | [S3-T04](S3-T04-business-signup-approval-and-suspension.md), [S3-T05](S3-T05-content-submission-and-first-publication.md), [S3-T12](S3-T12-internal-admin-notes.md), [S4-T11](../stage-4/S4-T11-account-deletion-and-erasure.md) |
| Direct Class B decisions | OQ-20a |
| Resolution points | OQ-20a: "**Log retention:** decided per log by its first owner — S1-T14 (activity log), S1-T10 (authentication log), S3-T02 (field audits), S6-T06 (mail log) — at that owner's Ready. **Backup retention:** Ready: S6-T07. Backup retention is never a prerequisite of the logging issues" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-02 (upstream `audits` migration review), VER-15 (audit and activity log privacy: no IP/UA; approved redaction), VER-01 (package resolution and `composer audit` at acceptance), VER-11 (manual accessibility of the Admin log surfaces) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL verification environment for the manual checks |
| Prerequisite changes present in the authorized base | S1-T14 (activity foundation), S1-T05 (Admin resource base), S2-T06 (catalog conventions) and S2-T07 (business profiles) accepted and integrated; the Stage 2 content models exist through STAGE-3-ENTRY; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decision — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-20a | Minimal, restricted, encrypted, short documented retention; no IP or user agent; no invented duration | **Field-audit retention only** — the duration and pruning rule for the `audits` records. Activity-log retention was decided at S1-T14; backup retention is S6-T07's and is never a prerequisite here | Recorded field-audit retention; pruning definition and test | No retention duration is chosen; pruning is not implemented until decided |

Consumes, not direct: OQ-51 (actor anonymization decided at S1-T14, applied to audit actors), OQ-45 (activity catalog, S1-T14).

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Acceptance of `owen-it/laravel-auditing`, `tapp/filament-auditing` and `pxlrbt/filament-activity-log` under the acceptance procedure, including upstream migration review against the dictionary (VER-02).
  - Auditing configuration on the moderated catalog models and `Business` so that approved content field changes are recorded, with the redaction set recorded at the scope freeze from the data classification and IP/user-agent capture disabled (VER-15).
  - Read-only Admin / System surfaces for the activity log (S1-T14 data) and audits, restricted by explicit permissions; no create, edit, delete, bulk or restore/revert action.
  - Field-audit retention pruning as defined by the OQ-20a decision; its central scheduling later belongs to S6-T04.
  - Application of the OQ-51 anonymization contract to audit actors.
- **Explicitly excluded:**
  - The activity-log foundation, its catalog and its retention (S1-T14).
  - The authentication log (S1-T10) and the mail log (S6-T06).
  - Settings auditing (OQ-44a, S6-T01; the optional edge stays inactive unless decided).
  - Approval, rejection and restore actions (S3-T03…S3-T06, S3-T13); any "revert to audit" feature.
  - Auditing of encrypted traveler fields or any traveler data (never audited).
  - Backup retention (S6-T07).
- **Preserved behaviour:** S1-T14's explicit-event semantics and append-only access; the absence of IP/UA in all logs.
- **Expected deliverables:** accepted packages; auditing configuration; Admin log surfaces; policies and permission keys; pruning definition; tests; register entries for the three packages.
- **Authorized documentation changes:** to be fixed by the scope freeze; expected: the compatibility register entries and the recorded field-audit retention.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | The three log packages pass the acceptance procedure before use, and the upstream `audits` migration is reviewed against the dictionary; any conflict is a finding, not a silent change | [DEP §6](../../development/dependencies-and-compatibility.md#6-acceptance-procedure); VER-01, VER-02 |
| FR-02 | Field changes to approved (live) content on businesses, places, experiences, offers and events produce audit records identifying the record, the changed fields, old and new values (after redaction), the actor and the time. Authorized instant edits to approved live content are approved content field changes and produce field-audit records without moderation approval ([P-D46](../../decisions/decision-traceability.md#812-p-d46--field-audits-of-authorized-instant-edits)), with the same actor, record, changed-field, redaction, no-IP/user-agent and transactional rules; this auditing stays distinct from moderation approval, OQ-45 activity events, OQ-56 versioning and OQ-43 outbox behaviour. This issue provides and verifies the capability with representative field-change inputs, including one shaped like an instant edit (an allowlisted live field changed outside any approval); it does not require the S3-T06 instant-edit action to exist, and S3-T06 verifies the actual integration | [SPEC][spec] L186, L206; P-D46 |
| FR-03 | Changes to records that are not approved content (drafts, records in review) do not produce audit records | [SPEC][spec] L206 |
| FR-04 | Sensitive values in the scope-freeze redaction set are never stored in clear in audit records; encrypted traveler fields and traveler data are never audited | [SPEC][spec] L206, L258; [PRV §4.5](../../architecture/privacy-and-security.md#45-logging-redaction) |
| FR-05 | No audit or activity record stores an IP address or user agent, including through package defaults | [SPEC][spec] L206; VER-15 |
| FR-06 | Admins with the specific view permission can list and view activity entries and audits in the Admin / System group; users without it — including admins lacking the permission, business and traveler users — are refused on direct route, record URL and Livewire requests | [SPEC][spec] L206; [filament-panels-and-resources.md](../../architecture/filament-panels-and-resources.md) |
| FR-07 | The log surfaces expose no create, edit, delete, bulk or restore/revert action; ordinary users have no application path to modify or delete log records | [SPEC][spec] L206 |
| FR-08 | Audit actors erased under OQ-51 appear anonymized in audit views and records | [SPEC][spec] L206; OQ-51 (consumed) |
| FR-09 | Field-audit retention follows the OQ-20a decision for audits: records beyond the decided retention are pruned by a defined, idempotent pruning operation; no duration is invented | OQ-20a; [PRV §7](../../architecture/privacy-and-security.md#7-retention) |
| FR-10 | Auditing coexists with S1-T14 without a second activity foundation: the activity surfaces read S1-T14's records, and auditing does not emit activity entries for every save | [SPEC][spec] L206; P-D17 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Created here:** the upstream `audits` table from the accepted `owen-it/laravel-auditing` migration (exact columns per upstream, VER-02). Columns for IP address and user agent, if present upstream, are never populated (FR-05); whether to keep or omit them in the migration is recorded at intake from the upstream review.
- **Consumed:** `activity_log` (S1-T14); the moderated tables (`businesses`, `places`, `experiences`, `offers`, `events`).
- **Not created:** no second activity table; no settings-audit structure.

### Models and casts

Auditable configuration on `Business`, `Place`, `Experience`, `Offer` and `Event` with the excluded/redacted attribute sets; the audit resolver for the actor uses the authenticated user and never request metadata.

### Relationships

Audits reference the audited record polymorphically through the S1-T16 morph aliases and the actor through `users` (anonymization per OQ-51).

### Constraints and indexes

Upstream indexes reviewed under VER-02; no application constraint is invented beyond the dictionary.

### Services and actions

- No write action on logs. The only write paths are the package's audit recording on approved content changes and the pruning operation.
- Pruning: actor system; idempotent; runs outside request transactions; scheduled centrally by S6-T04 once decided.

### Authorization and ownership

- Explicit Shield permission keys for viewing activity entries and audits (S1-T02 conventions); policies deny create, update, delete, restore for every role.
- Admin panel only; tightly controlled read access (L206).

### Filament resources and UI behaviour

- Admin / System: activity log view and audits view, using the accepted UI packages within the S1-T05 base conventions.
- List and view only, with filters the matrix allows; no actions that write; any package-provided restore or revert action disabled and verified absent.
- No Business or Account panel surface.

### Events and jobs

No outbox event. Audit recording happens in the same transaction as the audited change. The pruning job runs on the `maintenance` queue (S0-T04 topology) once defined.

### External integrations

Not applicable — no external service.

### Cache and consistency

Logs are never cached by model or response caching ([PRV §4.1a](../../architecture/privacy-and-security.md#41a-caches)).

### Privacy and security

- No IP/UA (FR-05); redaction set recorded at scope freeze (FR-04); no traveler data audited.
- Restricted read access; append-only for ordinary users; the log surfaces cannot be used to restore content.
- Audit records are internal operational data and never exposed through public reads, MCP or exports beyond policy.

### Accessibility

Admin log list and view pages meet the WCAG 2.2 AA target checks in [testing-and-quality-gates.md §7](../../development/testing-and-quality-gates.md#7-accessibility-acceptance): keyboard, screen reader, visible focus, text state, contrast (VER-11).

### Localization and formatting

Labels translatable (es/en/fr); timestamps stored in UTC and displayed in the viewer's locale and timezone conventions.

## Ordered implementation tasks

1. Confirm prerequisites integrated and the OQ-20a field-audit retention decided; record the redaction set at the scope freeze.
2. Accept the three packages and review the upstream `audits` migration (FR-01).
3. Configure auditing on the moderated models with redaction and IP/UA suppression (FR-02…FR-05).
4. Build the Admin read-only activity and audit surfaces with permissions and policies (FR-06, FR-07, FR-10).
5. Apply OQ-51 anonymization to audit actors (FR-08).
6. Define the pruning operation for the decided retention (FR-09).
7. Add tests, perform manual accessibility checks, update the register and documentation the scope freeze names.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The three packages resolve to stable versions with recorded audit and review results; the upstream `audits` migration review lists every column and any conflict | Acceptance procedure; migration review | Resolution and `composer audit` output; review record | FR-01; VER-01, VER-02 |
| AC-02 | A field change applied to a published place produces one audit record with the affected record, changed fields, redacted old and new values, actor and time, and no IP address or user agent; a representative instant-edit-shaped input (an allowlisted live field changed by an authorized actor outside any approval request, driven through the capability by a test fixture, not the S3-T06 action) produces one audit record with the same content and creates no approval request, activity event, `content_version` change or outbox row; a change rolled back by a failure leaves neither the change nor an audit | Automated (PHP 8.3, SQLite in-memory): feature test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the representative field change with the documented failure injection enabled, then without it; expected: with the injection every listed table is unchanged; without it every listed row commits together; evidence: before/after row counts per table | Test output; audit row; operator-recorded before/after row counts per table | FR-02 |
| AC-03 | Editing a draft or in-review record produces no audit record | Feature test | Audit row count | FR-03 |
| AC-04 | A change to a field in the redaction set stores no clear value; no audit references an encrypted traveler field | Feature test; configuration review | Audit row excerpt; configuration excerpt | FR-04 |
| AC-05 | After audited and activity-logged operations, no audit or activity row contains an IP address or user agent | Automated (PHP 8.3, SQLite in-memory): integration test inspecting stored rows; configuration review | Row inspection output | FR-05; VER-15 |
| AC-06 | An admin with view permission lists and views logs; an admin without it, a business user and a traveler are refused on the list route, a guessed record URL and a direct Livewire request | Feature and Filament tests | Test output per actor and entry point | FR-06 |
| AC-07 | No create, edit, delete, bulk or restore/revert action is present on the log surfaces, and direct calls to such operations are refused | Filament tests; policy tests | Test output; action listing | FR-07 |
| AC-08 | After an actor is erased under the OQ-51 mechanism, audit views show the anonymized actor | Feature test | Test output | FR-08 |
| AC-09 | The pruning operation removes only audits older than the decided retention, and running it twice changes nothing further | Integration test with dated fixtures | Before/after counts | FR-09; OQ-20a |
| AC-10 | Ordinary saves without an explicit business event produce no activity entry, and only S1-T14's activity table exists | Automated (PHP 8.3, SQLite in-memory): feature test; migration review. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and inspect the definitions (`\d+`, `pg_constraint`, `pg_indexes`); expected: every column, nullability, default, CHECK, FK and index matches data-model.md (and each application-owned identity column matches the OQ-55h decision record where the criterion names it); evidence: redacted schema listing | Row counts; table listing; operator-recorded redacted schema listing | FR-10 |
| AC-11 | Manual keyboard, screen-reader, focus and contrast checks pass on both log list and view pages | Manual accessibility verification | Per-surface checklist results | FR-06; VER-11 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Redaction and exclusion configuration logic (AC-04) |
| Architecture tests | yes | No write path to log models from panels; models never read the panel (AC-07) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Audit recording rules, access refusals per actor and entry point, anonymization (AC-02…AC-04, AC-06, AC-08, AC-10) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Stored-row inspection for IP/UA absence and pruning on real PostgreSQL by the operator (AC-05, AC-09) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour beyond the permission cache verified by S1-T02 |
| Filament / Livewire | yes | Read-only surfaces, absent actions and Livewire refusal (AC-06, AC-07) |
| Concurrency | no | Audit recording is part of the audited change's transaction; no new concurrent behaviour |
| External integration fakes | no | No external service |
| Authorized sandbox | no | No external service |
| Other manual verification | yes | Accessibility of the log surfaces (AC-11) |
| Accessibility | yes | VER-11 manual checks (AC-11) |
| Dependency acceptance | yes | Three packages and the upstream migration (AC-01; VER-01, VER-02) |
| Filament Blueprint | not required | Admin log resources/pages are planned; Blueprint read-only planning after the scope freeze, or an explicitly approved alternative under P-D25 if it cannot run. Under P-D49 this is not large UI work: the Blueprint guidelines apply during implementation and no separate Blueprint prompt runs |
| Security audit | required | High-risk restricted-access surface: audit Admin / System activity-log and audit views, their permission keys and policies, and the absence of write/restore actions. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-20a | B | Log retention: decided per log by its first owner (S3-T02 for field audits) at that owner's Ready; backup retention: Ready: S6-T07 | Field-audit retention only; no duration invented |
| OQ-44a (related; not a blocker of this issue) | B | Ready: the first issue that performs an audited settings mutation, and S6-T01 | Optional edge S6-T01 → S3-T02 stays inactive unless decided |
| Instant-edit auditing scope ([P-D46](../../decisions/decision-traceability.md#812-p-d46--field-audits-of-authorized-instant-edits), approved) | — | Applied | Instant edits to approved live content are audited as approved content field changes; contract in [moderation-and-publication.md](../../architecture/moderation-and-publication.md#instant-edit-allowlist) and [data-model.md](../../architecture/data-model.md#audits) |
| RISK-07 | — | — | Redaction set recorded explicitly at scope freeze |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; this specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | The upstream `audits` migration runs before auditing is enabled on models |
| Additive changes | New table and configuration only |
| Backfills | None — audits begin at deployment; no historical audit is synthesized |
| Data integrity | Existing activity entries are unchanged |
| Environment and configuration | Auditing configuration with IP/UA capture disabled is verified on the target environment before enablement |
| Cache and configuration refresh | Configuration cache refreshed after deploy |
| Workers and scheduler | Pruning is scheduled by S6-T04 once defined; until then any execution requires an operator decision |
| External side-effect recovery | Not applicable — no external effects |
| Safe rollback boundary | Disabling auditing stops new records without deleting existing ones; no destructive rollback of log data |
| Manual operational verification | Inspect a sample audit row on the target environment for absence of IP/UA and redacted values |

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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [data-model.md](../../architecture/data-model.md#audits); [moderation-and-publication.md §4.6](../../architecture/moderation-and-publication.md#46-activity-audit-and-outbox); [privacy-and-security.md](../../architecture/privacy-and-security.md#45-logging-redaction) |
| Stage plan | [stage-3-moderation-and-media.md](../../plans/stage-3-moderation-and-media.md) |
| Related issues | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T14](../stage-1/S1-T14-activity-logging-foundation.md), [S2-T06](../stage-2/S2-T06-catalog-content-foundation.md), [S2-T07](../stage-2/S2-T07-business-profiles.md) (prerequisites); [S3-T04](S3-T04-business-signup-approval-and-suspension.md), [S3-T05](S3-T05-content-submission-and-first-publication.md), [S3-T12](S3-T12-internal-admin-notes.md), [S4-T11](../stage-4/S4-T11-account-deletion-and-erasure.md) (dependents); [S6-T01](../stage-6/S6-T01-settings-cluster.md) (conditional, OQ-44a); [S6-T04](../stage-6/S6-T04-scheduler-and-outbox-operations.md) (central scheduling) |
| Related specifications | [S1-T14](../stage-1/S1-T14-activity-logging-foundation.md); [S1-T10](../stage-1/S1-T10-authentication-event-log.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | Compatibility register entries; recorded field-audit retention, as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
