# S1-T05 — Base resources and shared builders

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S1-T05 |
| Title | Base resources and shared builders |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-1/S1-T05-base-resources-and-shared-builders.md` |
| Stage or milestone | Stage 1 — [Identity and Authorization](../../plans/stage-1-identity.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Implementation surface shared by Admin, Business and Account. This issue registers no domain resource in any panel; consuming panels gain resources only through later owning issues |
| Affected application areas and layers | Filament support layer: `BaseResource` and the per-panel `AdminResource`, `BusinessResource` and `AccountResource`; `PanelContext`; the authenticated-user `OwnerContext`; shared form, table, infolist and relation-manager builder conventions; stat-widget contract; architecture tests. Consumes `BusinessContext` (S1-T17) |

## Objective and context

- **Desired outcome:** every future resource can extend exactly one per-panel base class whose server-side query scope — admin restrictions, own business only, or authenticated owner only — applies to the resource query, relation managers, global search, select options, stat aggregates and bulk actions, regardless of what the UI shows. Shared builders receive a `PanelContext` that varies presentation only. Architecture tests make these rules enforceable before Stage 2 adds the first domain resources.
- **Relevant existing architecture:** [filament-panels-and-resources.md §4](../../architecture/filament-panels-and-resources.md#4-base-resource-hierarchy-and-contexts), [§5](../../architecture/filament-panels-and-resources.md#5-shared-builders), [§6](../../architecture/filament-panels-and-resources.md#6-page-and-interaction-conventions), [§7](../../architecture/filament-panels-and-resources.md#7-authorization-in-panels), [§9](../../architecture/filament-panels-and-resources.md#9-resource-matrix); [repository-conventions.md §5](../../development/repository-conventions.md#5-models-policies-and-filament-resources); [identity-and-authorization.md §6](../../architecture/identity-and-authorization.md#6-ownership-and-authorization-rules).
- **Source authority:** [SPEC][spec] §2 L55–62 (directory structure for shared builders), L71 (thin resources, `BaseResource`, `PanelContext`, models never read the panel), L77–78 (contexts); §3 L99–101 (page conventions, resource-wide defaults, action-level policy checks); §16 L314–336 (resource defaults); §18 L387, L397.
- **Behaviour that must be preserved:** panel admission and pending-business confinement (S1-T04); one canonical policy per model with stable keys (S1-T02); `BusinessContext` resolution from the authenticated user (S1-T17).
- **Applicable approved decisions:** P-D22, A-03 (action exposure only with an existing service), P-D14.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T04](S1-T04-panel-providers-and-admission.md), [S1-T02](S1-T02-roles-permissions-and-shield.md), [S1-T17](S1-T17-business-and-category-foundation.md) |
| Own stage entry | STAGE-1-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S1-T11](S1-T11-business-registration-and-pending-admission.md), [S1-T13](S1-T13-admin-user-and-role-management.md), [S2-T02](../stage-2/S2-T02-translatable-markdown-and-map-fields.md), [S2-T03](../stage-2/S2-T03-category-taxonomies.md), [S2-T04](../stage-2/S2-T04-tag-dictionary.md), [S2-T05](../stage-2/S2-T05-accessibility-feature-catalog.md), [S2-T06](../stage-2/S2-T06-catalog-content-foundation.md), [S2-T07](../stage-2/S2-T07-business-profiles.md), [S3-T02](../stage-3/S3-T02-field-auditing-and-log-surfaces.md), [S3-T11](../stage-3/S3-T11-moderation-review-interfaces.md), [S3-T12](../stage-3/S3-T12-internal-admin-notes.md), [S4-T02](../stage-4/S4-T02-trips-days-and-items.md), [S4-T03](../stage-4/S4-T03-saved-items.md), [S4-T05](../stage-4/S4-T05-conversations-storage.md), [S4-T07](../stage-4/S4-T07-traveler-profiles-and-sensitive-preferences.md), [S4-T10](../stage-4/S4-T10-privacy-requests-and-export.md), [S5-T01](../stage-5/S5-T01-widgets-and-widget-associations.md), [S6-T01](../stage-6/S6-T01-settings-cluster.md), [S6-T03](../stage-6/S6-T03-queue-workers-and-job-monitoring.md), [S6-T05](../stage-6/S6-T05-outgoing-webhooks.md), [S6-T08](../stage-6/S6-T08-health-checks-and-environment-indicator.md), [S6-T11](../stage-6/S6-T11-watchdog-security-review.md), [S6-T18](../stage-6/S6-T18-watchdog-read-only-installation.md), [S7-T01](../stage-7/S7-T01-authorization-isolation-verification.md) |
| Direct Class B decisions | None in the register |
| Resolution points | Not applicable — no direct decision. Presentation choices the architecture leaves "Open" (default columns, search fields, sort keys, stat wording) belong to each resource issue, not here |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-11 (conventions for accessible slide-overs, labels and badges, verified manually on the fixture surfaces) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | To be confirmed at intake: panels and admission (S1-T04), permissions and policies foundation (S1-T02), `businesses` and `BusinessContext` (S1-T17) integrated; never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - `BaseResource` with common listing behaviour: pagination, the three-stat contract, text state badges, slide-over create/edit defaults, list and view pages, relation managers on view pages.
  - `AdminResource` (admin query restrictions plus permission checks), `BusinessResource` (own business through `BusinessContext`, plus pending restrictions from S1-T04), `AccountResource` (authenticated user through `OwnerContext`).
  - `PanelContext` passed to shared builders to vary fields and actions per panel — presentation only.
  - `OwnerContext` for the authenticated user in the Account panel. Guest owner contexts are Stage 4 (S4-T01, S4-T09).
  - Shared builder conventions under the source directory layout (`Filament/Shared/{Model}/Forms`, `Tables`, `Infolists`, `RelationManagers`).
  - Scope propagation to relation managers, global search, select and relationship options, stat aggregates and bulk actions; action-level policy checks for create, edit, delete, bulk, attach and detach.
  - The stat-widget contract: three compact, cheap, authorized, scoped aggregates per substantive resource (total in scope, state/availability, recent activity).
  - Architecture tests for the conventions, and isolation tests over test-only fixture resources and models.
- **Explicitly excluded:**
  - Every domain resource, relation manager and stat (owning issues in Stages 1–6).
  - Panel providers and admission (S1-T04); policies' domain rules (owning issues).
  - Guest owner contexts (Stage 4).
  - Choosing default-visible columns, search fields, sort keys or stat wording for any resource.
  - Any bulk approve, bulk publish or bulk state-change capability.
- **Preserved behaviour:** admission precedes resource scope; `BusinessContext` is never replaced by input.
- **Expected deliverables:** base classes, contexts, builder conventions, stat contract, architecture tests, fixture-based isolation tests, a short developer note in the scope freeze's documentation location if required.
- **Authorized documentation changes:** to be fixed by the scope freeze; [repository-conventions.md](../../development/repository-conventions.md) is not changed unless the freeze authorizes recording the verified class locations.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Every resource extends exactly one of `AdminResource`, `BusinessResource` or `AccountResource`, each extending `BaseResource`; a resource extending a base for another panel, or no base, is detectable by an architecture test | [SPEC][spec] L71; [FIL §4](../../architecture/filament-panels-and-resources.md#4-base-resource-hierarchy-and-contexts) |
| FR-02 | `BusinessResource` restricts every query to the business resolved by `BusinessContext`; `AccountResource` restricts every query to the authenticated user via `OwnerContext`; `AdminResource` applies admin query restrictions and requires the resource permission | [SPEC][spec] L71, L77–78 |
| FR-03 | The base scope applies equally to the record query, view/edit record resolution by key, relation managers (parent scope plus policies), global search, select and relationship options, stat aggregates and bulk actions | [FIL §7](../../architecture/filament-panels-and-resources.md#7-authorization-in-panels); [SPEC][spec] L101, L397 |
| FR-04 | Create, edit, delete, bulk, attach and detach are authorized per action and, for bulk actions, per record; an unauthorized record in a bulk selection is not processed | [SPEC][spec] L101; [FIL §7](../../architecture/filament-panels-and-resources.md#7-authorization-in-panels) |
| FR-05 | `PanelContext` influences only which fields, columns and actions are presented; no authorization decision reads it, and removing a field or column from a builder never widens access | [SPEC][spec] L71 |
| FR-06 | Models and policies never read the current panel or `PanelContext`; the same policy answers identically whichever panel calls it | [SPEC][spec] L71; [FIL §9](../../architecture/filament-panels-and-resources.md#9-resource-matrix) |
| FR-07 | Posted or Livewire-supplied owner identifiers (`business_id`, `user_id`) are ignored as ownership evidence; ownership columns on create are set from the context server-side | [SPEC][spec] L77; [IDN §6](../../architecture/identity-and-authorization.md#6-ownership-and-authorization-rules) |
| FR-08 | Base defaults implement list and view pages, slide-over create and edit with focus trapped and returned, relation managers on view pages, text badges for states, and accessible labels | [SPEC][spec] L99–101; [FIL §6](../../architecture/filament-panels-and-resources.md#6-page-and-interaction-conventions) |
| FR-09 | The stat contract provides three scoped aggregates per substantive resource computed through the same server-side scope; a stat never counts records outside scope | [SPEC][spec] L101; [FIL §6](../../architecture/filament-panels-and-resources.md#6-page-and-interaction-conventions) |
| FR-10 | Toggleable columns and hidden navigation never grant access; direct routes and Livewire requests to resource pages and actions are authorized independently of visibility | [SPEC][spec] L101, L397 |
| FR-11 | Form hooks only adapt to application actions; base classes provide no place for business rules in closures | [SPEC][spec] L71; [repository-conventions.md §6](../../development/repository-conventions.md#6-actions-transactions-events-and-jobs) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

Not applicable — no application table is created. Isolation tests use test-only fixture tables and models created inside the test suite on the SQLite in-memory test database; they are never part of the application schema.

### Models and casts

No domain model. Architecture tests assert that models reference no Filament panel facility (FR-06).

### Relationships

Relation-manager conventions only: a relation manager inherits the parent record's scope and applies the related model's policy.

### Constraints and indexes

Not applicable — no schema.

### Services and actions

- Contexts: `BusinessContext` (consumed), `OwnerContext` (authenticated user), `PanelContext` (presentation). Each is resolved server-side per request.
- Base classes route create/edit/delete to application actions; they do not implement domain validation.

### Authorization and ownership

- Layers in order: panel admission (S1-T04) → resource permission/policy → base query scope → action authorization in the application action.
- Scope enforcement does not depend on navigation, column visibility or form field presence.
- Bulk actions iterate per record with the policy; bulk workflows that would bypass per-record approval or publication are not provided.

### Filament resources and UI behaviour

- Base classes and builder conventions only, verified against installed Filament 5 source at intake (schemas under `Filament\Schemas`, actions under `Filament\Actions` per [repository-conventions.md §5](../../development/repository-conventions.md#5-models-policies-and-filament-resources)); never Filament 3 patterns. No exact method names are prescribed here.
- Settings, auth and profile pages remain native Filament pages and are not forced into `BaseResource`.
- System resources may show safe available metrics instead of forced groups (L336); the base allows that exception.

### Events and jobs

Not applicable — no events or jobs.

### External integrations

Not applicable.

### Cache and consistency

Stat aggregates are computed within the authorized scope; any caching of aggregates is not introduced here (caching belongs to S6-T02 with eligibility rules).

### Privacy and security

- Abuse cases: guessed record keys across businesses or owners, forged owner IDs, Livewire calls to actions on out-of-scope records, relation-manager attach of a foreign record, global-search leakage, select options listing foreign records, stat counts revealing foreign volumes, bulk selections containing foreign IDs.
- Sensitive fields are never included in admin defaults; field sets for traveler surfaces are decided by their owners (OQ-50 at S1-T13).

### Accessibility

Base defaults implement accessible labels, focus trap and return on slide-overs, text badges (never colour alone) and keyboard-operable tables and tabs; manual checks on fixture surfaces (VER-11).

### Localization and formatting

Base labels and badges are translatable strings; locale resolution comes from S1-T12.

## Ordered implementation tasks

1. Confirm prerequisites are integrated; verify the installed Filament 5 resource, query-scope, relation-manager, global-search and bulk-action APIs against installed source.
2. Implement `BaseResource` defaults and the three per-panel bases with their server-side scopes (FR-01, FR-02, FR-08).
3. Implement `PanelContext` and the authenticated `OwnerContext`; wire `BusinessContext` (FR-05, FR-07).
4. Propagate scope to relation managers, global search, options, stats and bulk actions; add per-record bulk authorization (FR-03, FR-04, FR-09, FR-10).
5. Define shared builder conventions and the action-adapter rule (FR-11).
6. Add architecture tests (FR-01, FR-05, FR-06, FR-11) and fixture-based isolation tests on SQLite in-memory (FR-02…FR-04, FR-07, FR-09, FR-10).
7. Perform manual accessibility checks on fixture surfaces and record evidence.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | An architecture test fails for a resource that extends no per-panel base or a base belonging to a different panel, and passes for the fixtures | Architecture test, including a deliberately non-conforming fixture | Test output | FR-01 |
| AC-02 | With fixture records for Business A and Business B, Business A's user lists, views, edits and deletes only A's records; requesting B's record key by direct URL returns a denial | Automated (PHP 8.3, SQLite in-memory): feature tests | Test results | FR-02, FR-10; [SPEC][spec] L397 |
| AC-03 | Traveler A cannot list or open Traveler B's fixture records in the Account panel | Feature tests | Test results | FR-02 |
| AC-04 | Relation managers, global search and select options of a Business-panel fixture never return Business B's records; attaching B's record fails | Livewire and feature tests | Test results | FR-03 |
| AC-05 | A bulk action over a selection containing a foreign record processes none of the foreign records and reports the denial | Livewire test | Test result | FR-04 |
| AC-06 | A Livewire call invoking an edit or delete action on an out-of-scope record is denied even when the action is hidden | Livewire test | Test result | FR-10 |
| AC-07 | A create request carrying `business_id` or `user_id` of another owner stores the context owner instead | Feature and Livewire tests | Persisted record assertions | FR-07 |
| AC-08 | Stat aggregates for Business A equal counts of A's fixture records only | Feature test | Test result | FR-09 |
| AC-09 | Architecture tests confirm that models and policies reference neither the current panel nor `PanelContext`, and the same policy returns the same answer when invoked from each panel | Architecture and unit tests | Test output | FR-05, FR-06 |
| AC-10 | Removing a field or column via `PanelContext` does not change which records or actions the user is authorized for | Feature test comparing authorization with and without the field | Test result | FR-05 |
| AC-11 | Fixture resources render list and view pages with slide-over create/edit that trap and return focus, text badges and labelled fields | Manual accessibility check (VER-11) and Livewire render test | Check record; test result | FR-08 |
| AC-12 | An architecture test flags base-class or builder code that performs domain writes outside an application action | Architecture test | Test output | FR-11 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Context resolution and policy panel-independence (AC-09) |
| Architecture tests | yes | Base-class inheritance, no panel access from models/policies, no domain writes in builders (AC-01, AC-09, AC-12) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Business A/B and Traveler A/B isolation through direct routes and guessed keys over fixtures (AC-02, AC-03, AC-07, AC-08) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Fixture scopes and aggregates run as real queries on real PostgreSQL by the operator |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour is introduced; sessions are exercised only incidentally through feature tests |
| Filament / Livewire | yes | Relation managers, global search, options, bulk actions and hidden-action Livewire calls (AC-04…AC-06, AC-11) |
| Concurrency | no | No concurrent write behaviour |
| External integration fakes | no | No external service |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | Review of fixture surfaces for presentation-only `PanelContext` effects |
| Accessibility | yes | VER-11 checks of base defaults (AC-11) |
| Dependency acceptance | no | No new package |
| Filament Blueprint | required | Substantive resource, table, schema and action conventions. Read-only planning after the scope freeze; P-D25 approved alternative if it cannot run. Large UI work under P-D49: a separate read-only Blueprint prompt |
| Security audit | required | High-risk tenancy-like scoping for all three panel bases: audit query scopes, relation managers, global search, bulk actions and Livewire actions. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-50 (related; not a blocker of this issue) | B | Ready: each listed issue's admin traveler surface | No sensitive field enters base admin defaults |
| RISK-10 | — | — | Later resource issues inherit scope only if they extend the correct base; enforced by AC-01 |

Remaining assumptions: test-only fixture resources are sufficient to prove scope behaviour before domain resources exist; each domain resource issue re-verifies isolation for its own model. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; this issue has none. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Not applicable — no migration |
| Additive changes | New support classes only |
| Backfills | Not applicable |
| Data integrity | Not applicable |
| Environment and configuration | None |
| Cache and configuration refresh | Rebuild cached Filament component and configuration caches on deployment if the installed version caches components |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Reverting is safe while no domain resource depends on the bases; after Stage 2 it would break dependent resources and is not an isolated rollback |
| Manual operational verification | Not applicable beyond the accessibility checks |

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
| Architecture references | [filament-panels-and-resources.md](../../architecture/filament-panels-and-resources.md); [repository-conventions.md §5](../../development/repository-conventions.md#5-models-policies-and-filament-resources) |
| Stage plan | [stage-1-identity.md](../../plans/stage-1-identity.md) |
| Related issues | [S1-T04](S1-T04-panel-providers-and-admission.md), [S1-T02](S1-T02-roles-permissions-and-shield.md), [S1-T17](S1-T17-business-and-category-foundation.md) (prerequisites); every resource-owning issue listed as a direct dependent; [S7-T01](../stage-7/S7-T01-authorization-isolation-verification.md) (release authorization verification) |
| Related specifications | [`docs/issues/stage-1/S1-T04-panel-providers-and-admission.md`](S1-T04-panel-providers-and-admission.md); [`docs/issues/stage-1/S1-T17-business-and-category-foundation.md`](S1-T17-business-and-category-foundation.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None expected; any class-location note only as the scope freeze authorizes |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
