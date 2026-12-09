# S2-T07 — Business profiles

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S2-T07 |
| Title | Business profiles |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-2/S2-T07-business-profiles.md` |
| Stage or milestone | Stage 2 — [Catalog and taxonomy](../../plans/stage-2-catalog.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (Businesses resource, Businesses group) and Business ("My business profile" for the business's own single record, plus the profile part of the pending surfaces under OQ-47). Account and PWA: none |
| Affected application areas and layers | `Business` profile behaviour in the domain layer (profile read models and the profile write paths permitted in Stage 2), Admin `Business` resource on `AdminResource`, Business-panel profile resource on `BusinessResource`, shared `Business` form/table/infolist builders, `Business` policy integration, Filament relation managers for the owner and accessibility assignments |

## Objective and context

- **Desired outcome:** admins can list, filter, group and view every business with its admission status, profile publication state, owner and accessibility assignments, and an approved business can view its own single profile in the Business panel, with Business A never reaching Business B. Profile changes run only through paths that exist and are authorized: a pending business edits only what OQ-47 permits; approved-profile edits wait for the Stage 3 approval workflow; nobody edits `status` or `publication_state` directly, and nothing is published by this issue.
- **Relevant existing architecture:** [catalog-and-taxonomy.md §4.1](../../architecture/catalog-and-taxonomy.md#41-businesses-and-business-profiles); [data-model.md — businesses](../../architecture/data-model.md#businesses); [moderation-and-publication.md — Business profile publication](../../architecture/moderation-and-publication.md#business-profile-publication); [filament-panels-and-resources.md §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel), [§9.2](../../architecture/filament-panels-and-resources.md#92-business-panel), [§7](../../architecture/filament-panels-and-resources.md#7-authorization-in-panels); [identity-and-authorization.md](../../architecture/identity-and-authorization.md).
- **Source authority:** [SPEC][spec] L77 (`BusinessContext`; pending businesses reach only application, profile and submission screens), L109 (businesses; separate admission and publication; own pending profile visible without public exposure; profile edits through approvals), L168 (state transitions by actions only), L320–326 (resource conventions), L336 (Business panel: own profile, no create or delete), L397 (Business A/B isolation).
- **Behaviour that must be preserved:** the complete `businesses` schema stays S1-T17's (no column added or split here); admission status and profile publication remain separate; no publication or eligibility bypass; posted `business_id` is never trusted; no instant-edit permission is introduced on a published profile.
- **Applicable approved decisions:** P-D14 (complete schema in S1-T17; S2-T07 owns behaviour and interfaces), A-03 (only actions backed by existing services), P-D31, B1-F06, B1-F12.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T11](../stage-1/S1-T11-business-registration-and-pending-admission.md), [S1-T17](../stage-1/S1-T17-business-and-category-foundation.md), [S2-T02](S2-T02-translatable-markdown-and-map-fields.md), [S2-T03](S2-T03-category-taxonomies.md), [S2-T05](S2-T05-accessibility-feature-catalog.md) |
| Own stage entry | STAGE-2-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S2-T08](S2-T08-places.md), [S3-T02](../stage-3/S3-T02-field-auditing-and-log-surfaces.md), [S3-T04](../stage-3/S3-T04-business-signup-approval-and-suspension.md), [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S3-T08](../stage-3/S3-T08-media-library-and-image-processing.md), [S3-T12](../stage-3/S3-T12-internal-admin-notes.md), [S4-T03](../stage-4/S4-T03-saved-items.md) |
| Direct Class B decisions | OQ-08, OQ-47 |
| Resolution points | OQ-08: "Ready: S1-T17 (first affected)". OQ-47: "Ready: S1-T11 (first affected)". Both are decided before their first affected issue; this issue applies the same approved answers to the profile interfaces without reopening them |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-11 (manual accessibility of both resources) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T11](../stage-1/S1-T11-business-registration-and-pending-admission.md), [S1-T17](../stage-1/S1-T17-business-and-category-foundation.md), S2-T02, S2-T03 and S2-T05 accepted and integrated in the authorized base; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-08 | Admission status and profile publication are separate and coordinated (L109, L168) | The approved `publication_state` values and coordination rule, so the profile interfaces display them and never offer a transition the rule does not allow | Decision reference; displayed values and filters matching it | No publication-state value is displayed as a guess; no transition is exposed; coordinated publication is executed later by S3-T04/S3-T05 |
| OQ-47 | Pending businesses reach only application, profile and submission screens | What a pending business may edit on its own profile before approval, applied to the profile interface | Decision reference; tests showing permitted fields editable and all others refused | The pending profile is view-only; no field is opened for editing beyond the decision |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Admin Businesses resource: list and view pages; filters status, destination and category; at least one grouping; statistics total, pending and approved from scoped aggregates; relation managers for the owner and for accessibility assignments (S2-T05 building block); text badges for `status` and `publication_state`.
  - Business-panel "My business profile": view page of the authenticated business's own single record, no create and no delete; groups, filters and stats are not meaningful for one record, and the scope freeze records which safe summary metrics, if any, are shown (L336).
  - Pending businesses: the profile view of the pending surfaces, with editing exactly as OQ-47 permits, reusing the S1-T11 pending-profile write path.
  - Profile write validation for the permitted paths: translated `name`/`summary`/`description` never emptied (NOT NULL), active category only, approved contact-URL protocols, map location through S2-T02 fields, `DestinationCode` and IANA timezone.
  - Shared `Business` form/table/infolist builders used by both panels with `PanelContext` for presentation only.
- **Explicitly excluded:**
  - Any schema change to `businesses` (S1-T17; `search_*` S5-T04).
  - Admission decisions, suspension, reinstatement and reapplication (S3-T04); profile publication and public activation (S3-T04/S3-T05, S3-T07).
  - Update requests for approved profiles and their review actions (S3-T03, S3-T06, S3-T11); any instant edit on a published profile.
  - Media collections and processing (`logo`, `cover`, `gallery` — S3-T08, S3-T09).
  - Relation managers for places, experiences, offers, events (their owners S2-T08…S2-T11 mount them), approvals (S3-T11), internal notes (S3-T12), audits (S3-T02).
  - Business-account closure and deletion workflow (OQ-21).
- **Preserved behaviour:** `BusinessContext` and policies (S1-T17); pending confinement (S1-T04, S1-T11); base resources (S1-T05); category integrity (S1-T17, S2-T03); accessibility assignment rules (S2-T05).
- **Expected deliverables:** two resources, shared builders, profile write paths limited as above, tests in the acceptance criteria, Blueprint plan and security-audit report at the stages TPL requires.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze; expected only recording the chosen Business-panel summary metrics if any. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | The Admin Businesses resource lists and views all businesses for admins with the matching permission, with filters status, destination and category, at least one grouping, and the statistics total, pending and approved computed from authorized scoped aggregates | [SPEC][spec] L320–326; [FIL §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel) |
| FR-02 | The Admin view page shows admission `status` and `publication_state` as separate text badges and offers no field or action that writes either | [SPEC][spec] L109, L168; OQ-08 |
| FR-03 | The Admin resource offers no direct profile edit, create, delete or bulk state action in Stage 2; only actions backed by existing services are shown | [FIL §7](../../architecture/filament-panels-and-resources.md#7-authorization-in-panels); A-03; OQ-21 |
| FR-04 | The Business-panel profile resource resolves the record only through `BusinessContext`, shows the authenticated business's own profile and has no list of other businesses, no create and no delete | [SPEC][spec] L77, L336 |
| FR-05 | A business user requesting another business's profile by guessed `public_id`, direct route, Livewire request or global search receives no data | [SPEC][spec] L397 |
| FR-06 | A pending business can view its own pending profile without public exposure and can edit only the fields OQ-47 permits; every other field is refused server-side | [SPEC][spec] L77, L109; OQ-47 |
| FR-07 | An approved business's profile is view-only in Stage 2; profile changes become possible only through the Stage 3 update-request workflow, and no instant-edit permission is introduced on a published profile | [SPEC][spec] L109, L186; [CAT §4.1](../../architecture/catalog-and-taxonomy.md#41-businesses-and-business-profiles) |
| FR-08 | Every permitted profile write keeps `name`, `summary` and `description` non-empty, accepts only an active business category, restricts `website_url` to the link-protocol allowlist recorded at S2-T02's scope freeze (consumed, not redefined), validates destination and IANA timezone, and validates location through the S2-T02 map fields | [SPEC][spec] L109; [DM](../../architecture/data-model.md#businesses); OQ-39 consumed |
| FR-09 | Relation managers on the Admin view page are limited to the owner and accessibility assignments, each enforcing parent scope and per-record policy for every action, including bulk actions | [FIL §6](../../architecture/filament-panels-and-resources.md#6-page-and-interaction-conventions), [§7](../../architecture/filament-panels-and-resources.md#7-authorization-in-panels) |
| FR-10 | No schema change to `businesses` is made by this issue | P-D14; [DM](../../architecture/data-model.md#businesses) |
| FR-11 | The profile is never exposed publicly by this issue; no public route, eligibility rule or outbox event is introduced | [CAT §7](../../architecture/catalog-and-taxonomy.md#7-workflow-responsibilities-by-stage) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

Not applicable — no migration. **Consumed:** `businesses` and `business_categories` (S1-T17), `users` (S1-T01), `accessibility_features`/`accessibility_featurables` (S2-T05), `approval_requests` (S1-T18, read only for pending status display where S1-T11 already shows it). **Deferred:** media collections (S3-T08), `search_*` (S5-T04).

### Models and casts

Uses the `Business` model of S1-T17. Adds profile read helpers (for example display of status and publication state) without changing casts or protected attributes.

### Relationships

Uses existing relations: owner (`User`), category, accessibility assignments. Catalog, media, approval and note relations are attached by their owning issues.

### Constraints and indexes

Not applicable — no schema change; database constraints of S1-T17 remain the final guard behind form validation.

### Services and actions

- **Update pending profile** — reuses the S1-T11 path; actor: the pending business user; authorization: own business through `BusinessContext`, pending status, OQ-47 field set; validation per FR-08; one transaction; no external side effect.
- No approved-profile update, publication, admission or deletion action is introduced.

### Authorization and ownership

`Business` policy from S1-T17 governs every page, relation manager, action, global search result and stat aggregate. Admin access requires explicit permissions; business users act only on their own business. Direct routes and Livewire requests are authorized independently of navigation; pending confinement from S1-T04 remains in force.

### Filament resources and UI behaviour

Admin `Business` resource on `AdminResource` (Businesses group): list and view pages, filters, grouping, three stats, owner and accessibility relation managers, text badges. Business-panel profile resource on `BusinessResource`: view page of the single own record; pending edit in a slide-over limited to OQ-47 fields. Exact default-visible columns, searchable fields and grouping are fixed at the scope freeze; component APIs are confirmed against installed Filament 5.

### Events and jobs

Not applicable — no outbox event; `business.approved` and `business.suspended` belong to S3-T04.

### External integrations

Not applicable — no external service.

### Cache and consistency

Not applicable — no cache. Statistics are computed from scoped aggregates on each request (batching allowed only for expensive aggregates).

### Privacy and security

Public contact fields are listing data shown only to the owner and to authorized admins until publication. The owner relation shows only the fields the admin user surfaces permit (OQ-50 consumed from S1-T13). No traveler data appears. Markdown description renders only through the safe renderer.

### Accessibility

Both resources meet the WCAG 2.2 AA target checks (VER-11): labelled fields, text badges, keyboard-operable slide-over with focus return, reflow, translated long strings.

### Localization and formatting

Translated profile fields with `es`/`en`/`fr` tabs (S2-T02) and fallback (S1-T16); labels and badges localized.

## Ordered implementation tasks

1. Confirm at intake that OQ-08 and OQ-47 answers are recorded and the prerequisites are integrated.
2. Build the shared `Business` builders (FR-08 validation hooks).
3. Build the Admin Businesses resource with filters, grouping, stats and relation managers (FR-01…FR-03, FR-09).
4. Build the Business-panel profile resource and the pending edit limited by OQ-47 (FR-04, FR-06, FR-07).
5. Confirm no schema change and no public exposure (FR-10, FR-11).
6. Add the feature, Filament and isolation tests, manual accessibility checks, Blueprint plan and security audit.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | An admin with permission sees all businesses with the three filters, a grouping and stats total, pending and approved matching the database; an admin without permission is denied list and view | Filament/Livewire tests with factory businesses in several states | Test output with counts | FR-01 |
| AC-02 | The Admin view shows `status` and `publication_state` separately, and no form field, action or Livewire call can write either | Filament test; attempted direct Livewire update | Test output | FR-02 |
| AC-03 | The Admin resource exposes no create, edit, delete or bulk state action; invoking a hidden action directly is denied | Filament test; action listing | Test output; listing | FR-03 |
| AC-04 | In the Business panel, the authenticated approved business sees only its own profile; no create, delete or list of other businesses exists | Feature and Filament tests | Test output | FR-04 |
| AC-05 | Business A's user requesting Business B's profile by guessed `public_id`, direct URL, Livewire request or global search receives a denial or not-found and no Business B data | Feature and Livewire tests with two factory businesses | Test output | FR-05 |
| AC-06 | A pending business can view its profile and edit exactly the OQ-47 fields; an attempt to change any other field, including through a forged request, is refused and nothing is written | Feature test with the recorded OQ-47 field set | Test output and unchanged row | FR-06 |
| AC-07 | An approved business has no edit action on its profile in Stage 2, and a forged update request is refused without changing the row | Feature and Livewire tests | Test output | FR-07 |
| AC-08 | A permitted write that empties `summary`, selects an inactive category, sets a `javascript:` `website_url`, an invalid destination or timezone, or out-of-range coordinates is rejected with a text error | Feature tests | Test output per case | FR-08 |
| AC-09 | Owner and accessibility relation managers show only the parent's records, and each attach, edit, detach and bulk action is authorized per record | Filament/Livewire tests | Test output | FR-09 |
| AC-10 | The migration set of this issue is empty and the `businesses` schema is unchanged | Migration and schema review | Migration listing; schema diff | FR-10 |
| AC-11 | No public route, eligibility rule or outbox row is introduced; a business profile is never reachable without authentication | Route listing; feature test as guest; outbox row count | Listing; test output | FR-11 |
| AC-12 | Keyboard, screen reader, focus, contrast and reflow checks pass on the Admin list and view pages and the Business profile page and slide-over | Manual accessibility verification | Per-surface checklist results | FR-01, FR-04, FR-06; VER-11 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Behaviour is authorization and UI wiring; no pure logic is introduced |
| Architecture tests | yes | Resources extend the per-panel bases and call actions; `PanelContext` is presentation only (supports AC-03, AC-04) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Ownership, pending limits, validation, guest access (AC-04…AC-08, AC-11) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Policies, scoped aggregates and validation against real constraints on real PostgreSQL by the operator (AC-01, AC-08, AC-10) |
| Manual Redis verification (operator, after cherry-pick) | yes | Authenticated panel sessions and permission cache on real Redis by the operator, so authorization tests run with the real session and permission stores (AC-01, AC-05). Automated tests use the in-process drivers, with failing fakes for fail-closed paths |
| Filament / Livewire | yes | Resource pages, actions, relation managers, direct Livewire calls (AC-01…AC-03, AC-05, AC-09) |
| Concurrency | no | Stage 2 introduces no concurrent profile-update workflow; update concurrency belongs to S3-T06 |
| External integration fakes | no | No external service |
| Authorized sandbox | no | No external service |
| Other manual verification | yes | Schema and migration review (AC-10) |
| Accessibility | yes | VER-11 manual checks (AC-12) |
| Dependency acceptance | no | No new package |
| Filament Blueprint | required | Two resources with pages, relation managers and actions; read-only Blueprint planning after the scope freeze, or an explicitly approved alternative under P-D25. Large UI work under P-D49: a separate read-only Blueprint prompt |
| Security audit | required | High-risk ownership and panel boundary: Admin Businesses resource and Business-panel profile resource, `BusinessContext` resolution, pending confinement and relation managers; the audit does not replace AC-05, AC-06 and AC-09. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-08 | B | Ready: S1-T17 (first affected) | Values displayed only as decided; no transition exposed |
| OQ-47 | B | Ready: S1-T11 (first affected) | Pending profile view-only beyond the decided fields |
| OQ-21 (related; not a blocker of this issue) | B | Resolved or explicitly deferred before S3-T04 becomes Ready | No deletion or closure action offered |
| OQ-39 (related; consumed) | B | Ready: S1-T17 (first affected) | NOT NULL profile text never emptied |
| RISK-10 | — | — | Direct decisions confirmed at intake |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Not applicable — no migration |
| Additive changes | New resources and pages only |
| Backfills | Not applicable |
| Data integrity | Database constraints of S1-T17 remain the final guard; no data is rewritten |
| Environment and configuration | Not applicable |
| Cache and configuration refresh | Permission cache refresh for new permission keys (S1-T02 mechanism); Filament component cache refresh per installed version |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Removing the resources is non-destructive; no data depends on them |
| Manual operational verification | After deployment, confirm a pending business still reaches only its application, profile and submission screens |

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
| Architecture references | [catalog-and-taxonomy.md §4.1](../../architecture/catalog-and-taxonomy.md#41-businesses-and-business-profiles); [data-model.md](../../architecture/data-model.md#businesses); [filament-panels-and-resources.md §9](../../architecture/filament-panels-and-resources.md#9-resource-matrix) |
| Stage plan | [stage-2-catalog.md](../../plans/stage-2-catalog.md) |
| Related issues | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T11](../stage-1/S1-T11-business-registration-and-pending-admission.md), [S1-T17](../stage-1/S1-T17-business-and-category-foundation.md), [S2-T02](S2-T02-translatable-markdown-and-map-fields.md), [S2-T03](S2-T03-category-taxonomies.md), [S2-T05](S2-T05-accessibility-feature-catalog.md) (prerequisites); [S2-T08](S2-T08-places.md), [S3-T02](../stage-3/S3-T02-field-auditing-and-log-surfaces.md), [S3-T04](../stage-3/S3-T04-business-signup-approval-and-suspension.md), [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S3-T08](../stage-3/S3-T08-media-library-and-image-processing.md), [S3-T12](../stage-3/S3-T12-internal-admin-notes.md), [S4-T03](../stage-4/S4-T03-saved-items.md) (dependents); [S3-T06](../stage-3/S3-T06-published-content-updates-and-instant-edits.md), [S3-T11](../stage-3/S3-T11-moderation-review-interfaces.md) (update workflow and review actions) |
| Related specifications | [S1-T11](../stage-1/S1-T11-business-registration-and-pending-admission.md); [S1-T17](../stage-1/S1-T17-business-and-category-foundation.md); [`docs/issues/stage-3/S3-T04-business-signup-approval-and-suspension.md`](../stage-3/S3-T04-business-signup-approval-and-suspension.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None expected, as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
