# S3-T11 — Moderation review interfaces

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S3-T11 |
| Title | Moderation review interfaces |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-3/S3-T11-moderation-review-interfaces.md` |
| Stage or milestone | Stage 3 — [Moderation and media](../../plans/stage-3-moderation-and-media.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (Approvals resource in the Moderation cluster) and Business ("My submissions" in the Workflow cluster, own requests only). Account and PWA: none |
| Affected application areas and layers | Admin `ApprovalRequest` resource on `AdminResource`; Business `ApprovalRequest` resource on `BusinessResource`; shared approval-request table, infolist and diff-presentation builders; the read-side query objects for request details and payload diffs; integration of the withdrawal and resubmission actions owned by S3-T03; stat widgets; navigation entries. No domain transition logic is owned here |

## Objective and context

- **Desired outcome:** admins with the approvals permission can list, filter, group and open approval requests and see each request's subject, kind, state, submission age and a scoped diff of the proposed changes against the live data, and an approved business can see its own submissions as published data plus the pending diff and can withdraw or resubmit them, while a pending business, under the source-defined admission exception, reaches only its own permitted submission and status screen. The interfaces expose **only** actions whose underlying authorized services already exist in the integrated base; approve and reject for each workflow appear only when the issue that owns that workflow's service integrates them (A-03).
- **Relevant existing architecture:** [moderation-and-publication.md §6](../../architecture/moderation-and-publication.md#6-ownership-and-action-sequencing) (A-03 action sequencing), [approval-request states](../../architecture/moderation-and-publication.md#approval-request-states), [§4.1 approval payload](../../architecture/moderation-and-publication.md#41-approval-payload), [§5.5 withdrawal and resubmission](../../architecture/moderation-and-publication.md#55-withdrawal-and-resubmission); [filament-panels-and-resources.md §6](../../architecture/filament-panels-and-resources.md#6-page-and-interaction-conventions), [§7](../../architecture/filament-panels-and-resources.md#7-authorization-in-panels), [§9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel) (Approvals row), [§9.2](../../architecture/filament-panels-and-resources.md#92-business-panel) ("My submissions" row); [media-and-storage.md — promotion invariants](../../architecture/media-and-storage.md#promotion-invariants).
- **Source authority:** [SPEC][spec] L95 ("My submissions" read-only except withdrawal and resubmission), L99–101 (list and view pages, slide-overs, action-level policies), L170 (request states and kinds), L174 (submitted payload immutable), L176 (no self-review; approval is an action), L184 (business sees published data plus the pending diff), L202 (unapproved media private), L316–330 (resource conventions; Approvals groups, filters and stats), L397 (direct routes, Livewire, cross-business isolation).
- **Behaviour that must be preserved:** the request lifecycle and its transitions remain S3-T03's; payload stays update-only (OQ-52 boundaries); no direct state editing; no self-review; staged media and unapproved content are never exposed through a public or guessable URL; business A never sees business B's requests.
- **Applicable approved decisions:** A-03 (review interfaces separated from executable actions), A-04 (no direct-URL exposure of unapproved media), P-D21 and A-02 (single `approval_requests` schema in S1-T18), P-D31, B1-F06, B1-F12.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S3-T03](S3-T03-approval-request-lifecycle.md), [S3-T10](S3-T10-staged-relations-in-approvals.md) |
| Own stage entry | STAGE-3-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S3-T04](S3-T04-business-signup-approval-and-suspension.md), [S3-T05](S3-T05-content-submission-and-first-publication.md), [S3-T06](S3-T06-published-content-updates-and-instant-edits.md), [S3-T13](S3-T13-unpublish-archive-restore-and-slug-redirects.md), [S7-T01](../stage-7/S7-T01-authorization-isolation-verification.md) |
| Direct Class B decisions | None in the register. This issue consumes, without reopening, the OQ-52 request shapes and allowlists decided for S3-T03 and S3-T10, which determine what a diff can display |
| Resolution points | Not applicable — no direct decision |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-11 (manual accessibility of both review surfaces) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks; Blueprint planning available or an explicitly approved alternative (P-D25, OQ-04) |
| Prerequisite changes present in the authorized base | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), S3-T03 ([`docs/issues/stage-3/S3-T03-approval-request-lifecycle.md`](S3-T03-approval-request-lifecycle.md)) and S3-T10 ([`docs/issues/stage-3/S3-T10-staged-relations-in-approvals.md`](S3-T10-staged-relations-in-approvals.md)) accepted and integrated in the authorized base; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Consumed decisions (not blockers of this issue).** OQ-52 fixes the update payload's schema versions and allowlists and how payload-less `business_signup` and `publish` requests identify their reviewed media; this issue renders whatever S3-T03 and S3-T10 implement from that decision and invents no payload field or association. OQ-14b governs how staged media is reachable; this issue only displays staged media through the authorized, private serving path S3-T09 provides.

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Admin **Approvals** resource (Moderation cluster): list and view pages over all requests the actor's permission allows; filters kind, state and submission age; at least one meaningful grouping (for example by kind or state, chosen at scope freeze); stats pending, reviewed and overdue from scoped aggregates; text badges for kind and state.
  - Request detail view: subject summary (type, name, owner business, live state, `content_version`), request metadata (kind, state, submitter, `base_version`, `schema_version`, submitted and decided timestamps, reviewer) and the **diff**: for `update` requests the proposed allowlisted fields, staged tags, accessibility and media membership against `base_snapshot` and the current live values; for `business_signup` and `publish` requests the unpublished subject itself, because they carry no update payload.
  - Business **My submissions** (Workflow cluster): list and view of the authenticated business's own requests; filters kind, state and submission age; stats pending, reviewed and overdue over own requests; the subject shown as published data plus the pending diff (L184).
  - UI integration of **withdraw** and **resubmit** for the business's own requests, backed by S3-T03's services.
  - The **action slot contract**: the resources expose an extension point through which S3-T04, S3-T05, S3-T06 and S3-T13 later attach their own approve, reject and related actions; until then no decision action is shown.
  - Display of staged and unapproved media only through the authorized private serving path, to admins with approve permission and to the owning business.
- **Explicitly excluded:**
  - Every decision service and its action: admission approval, rejection and suspension (S3-T04), first-publication approval and rejection (S3-T05), update approval, rejection and instant edits (S3-T06), unpublish, archive, restore and redirects (S3-T13).
  - Request lifecycle, transitions, supersession and locking (S3-T03); staged-relation payload handling (S3-T10); media staging and promotion (S3-T09).
  - Any direct state-editing form, bulk approve, bulk publish or bulk state change; any temporary or unsafe approval action.
  - Internal notes on view pages (S3-T12); field-audit views (S3-T02).
- **Preserved behaviour:** request data is read through S3-T03's model and policies; payload and `base_snapshot` are never edited; posted `business_id` or request IDs never widen scope.
- **Expected deliverables:** the two resources, their builders and stat widgets, the diff presentation, the withdraw/resubmit integration, the action slot contract, tests, and the Blueprint planning record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. Expected: none to architecture; this specification's Open presentation choices (default columns, grouping, stat wording, which reviewer fields a business sees) recorded in the specification at scope freeze.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Admins whose permission allows viewing approvals can list and view approval requests in the Admin panel; users without that permission are denied at route, page, Livewire and query level | [SPEC][spec] L101, L397; [FIL §7](../../architecture/filament-panels-and-resources.md#7-authorization-in-panels) |
| FR-02 | The Admin list provides filters kind, state and submission age, at least one grouping and the stats pending, reviewed and overdue from scoped aggregates; the definition of "overdue" is recorded at scope freeze and not assumed | [SPEC][spec] L316, L327; [FIL §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel) |
| FR-03 | The request view shows the subject, request metadata and a diff: for `update` requests the proposed allowlisted fields and staged relations against `base_snapshot` and the current live values; for `business_signup` and `publish` requests the unpublished subject, with no fabricated payload | [SPEC][spec] L170, L184; [MOD §4.1](../../architecture/moderation-and-publication.md#41-approval-payload) |
| FR-04 | The view indicates when the request's `base_version` differs from the subject's current `content_version`, so a reviewer sees a stale request; it does not decide or resolve staleness | [SPEC][spec] L180; [MOD §4.3](../../architecture/moderation-and-publication.md#43-moderation-concurrency-and-instant-edits) |
| FR-05 | An approved business sees only its own requests in "My submissions", with the subject shown as published data plus the pending diff; other businesses' requests are unreachable by list, guessed ID, direct URL, Livewire call, global search or relation | [SPEC][spec] L77, L95, L184, L397 |
| FR-06 | "My submissions" is read-only except withdrawal and resubmission; there is no create or edit page and no decision action, and a submitted payload cannot be changed | [SPEC][spec] L95, L174 |
| FR-07 | Withdraw and resubmit are exposed only for the requesting business's own eligible requests and execute S3-T03's services; the UI performs no transition itself. Resubmit means a new request after a `withdrawn` request ([MOD §5.5](../../architecture/moderation-and-publication.md#55-withdrawal-and-resubmission)); no resubmit is offered for a `rejected` request until the OQ-59 decision is integrated by S3-T04 or S3-T05 | [MOD §5.5](../../architecture/moderation-and-publication.md#55-withdrawal-and-resubmission); A-03 |
| FR-08 | No approve, reject or other decision action is shown for a workflow whose owning service is not integrated; the resources provide an action slot that S3-T04, S3-T05, S3-T06 and S3-T13 use to attach their actions | A-03; [MOD §6](../../architecture/moderation-and-publication.md#6-ownership-and-action-sequencing) |
| FR-09 | No direct state-editing control, bulk approve, bulk publish or bulk state change exists on either resource; any bulk action offered is authorized per record | [SPEC][spec] L176; [FIL §7](../../architecture/filament-panels-and-resources.md#7-authorization-in-panels) |
| FR-10 | Every action rendered by these resources is authorized again server-side inside its action, so a hidden or disabled control invoked directly (route or Livewire) is refused; an admin can never act on their own submission through these interfaces | [SPEC][spec] L176, L397 |
| FR-11 | Staged or unapproved media appear only through the authorized private serving path, to admins with approve permission and to the owning business; no public, permanent or guessable URL is rendered | A-04; [SPEC][spec] L202 |
| FR-12 | The review surfaces meet the WCAG 2.2 AA target checks: keyboard operation, labelled controls, text state badges, diff changes conveyed in text and not by colour alone, slide-over focus trapping and return | [SPEC][spec] L312; [testing §7](../../development/testing-and-quality-gates.md#7-accessibility-acceptance) |
| FR-13 | Under the source-defined pending-business admission exception, a pending business admitted by S1-T04/S1-T11 reaches its own permitted submission and status surface, scoped to its own business; it cannot retrieve another business's submissions by list, guessed or forged ID, direct route or Livewire call; the surface grants no general catalog-management privilege and no moderation or review authority, and exposes no action whose authorized service is not yet integrated | [SPEC][spec] L77, L95, L117, L397; S1-T04 and S1-T11 admission contracts |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

Not applicable for new schema — the issue creates no table or column. It reads `approval_requests` (created by [S1-T18](../stage-1/S1-T18-approval-request-schema-and-signup-contract.md), lifecycle by S3-T03), the catalog subjects (S2-T07…S2-T11) and staged media (S3-T08, S3-T09). Stat aggregates use existing indexes; any index the stats require is proposed at scope freeze, not added silently.

### Models and casts

No new model. Uses S3-T03's `ApprovalRequest` model, its state classes and casts read-only; the diff consumes the `payload` and `base_snapshot` structures exactly as S3-T03 and S3-T10 define them under OQ-52.

### Relationships

Uses the request's morph subject, submitter and reviewer relations, and the staged-media association S3-T10 defines. Relation managers on the request view are limited to the subject and the payload diff (Admin matrix); none exposes internal notes or other businesses' records.

### Constraints and indexes

Not applicable — no schema change. The one-open-request uniqueness and state rules stay enforced by S1-T18 and S3-T03.

### Services and actions

- Read-side query objects returning scoped request lists, detail and diff data. Actor: admin with view permission (all requests the permission allows) or business user (own requests through `BusinessContext`).
- UI integration of S3-T03's **withdraw** and **resubmit** services; inputs are resolved server-side, the action re-authorizes and the service owns validation, transaction and failure handling.
- No decision service is implemented here. The action slot accepts actions owned by later issues, each authorized inside its own action.

### Authorization and ownership

- Canonical `ApprovalRequest` policy (from S3-T03 / [S1-T02](../stage-1/S1-T02-roles-permissions-and-shield.md) permission keys): view-any and view for admins by permission; business users only their own requests via `BusinessContext` in `BusinessResource::getEloquentQuery`.
- The source-defined pending-business admission exception is preserved ([SPEC][spec] L77: pending businesses reach only their application, profile and submission screens; L117): a pending business admitted by S1-T04/S1-T11 reaches only its own permitted submission and status surface, scoped through `BusinessContext`, which grants no general catalog-management, moderation or review authority. Rejected and suspended businesses reach it only as the S1-T04 admission rules allow. No pending-business privilege is expanded here.
- Self-review prevention is enforced in decision services; these interfaces never hide that check behind visibility.

### Filament resources and UI behaviour

- Two resources following the [FIL §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel) Approvals row and [§9.2](../../architecture/filament-panels-and-resources.md#92-business-panel) "My submissions" row; list and view pages only; no create or edit page.
- Shared builders from [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md); text badges; three scoped stats.
- Diff presentation renders field-level before/after with textual change markers; translated fields show each locale.
- Exact Filament component APIs are verified against the installed version at intake (Boost documentation or vendor source); none is prescribed here.

### Events and jobs

None. Viewing and listing dispatch no event or job. Withdraw and resubmit write whatever S3-T03 defines; no new event name.

### External integrations

None. Staged-media previews use S3-T09's private serving path; no direct storage URL is built here.

### Cache and consistency

Request lists and details read committed data on every request; no response cache is applied to these surfaces. Stats may use cheap scoped aggregates; any batching is recorded at scope freeze.

### Privacy and security

- No traveler data, secrets or internal notes appear in diffs (payload excludes them per L175).
- Staged media URLs are short-lived and authorized; they never appear in HTML for unauthorized viewers.
- The reviewer identity and decision fields shown to a business are an Open presentation decision recorded at scope freeze; nothing beyond the source is exposed by default.

### Accessibility

VER-11 manual checks on both resources: keyboard navigation of lists, filters and diff; screen-reader labels for diff rows; focus trapping and return on slide-overs; contrast; text-only state; long translated strings.

### Localization and formatting

Labels and badges translatable; diffs show every translated locale of a field; dates in the viewer's locale and the system timezone convention.

## Ordered implementation tasks

1. Confirm at intake that S1-T05, S3-T03 and S3-T10 are integrated and record the request shapes available under OQ-52.
2. Run Blueprint planning for both resources after the scope freeze (or the approved alternative).
3. Build the shared request query objects and diff presentation (FR-03, FR-04).
4. Implement the Admin Approvals resource with filters, grouping and stats (FR-01, FR-02).
5. Implement "My submissions" with ownership scoping and the published-plus-diff view (FR-05, FR-06).
6. Integrate withdraw and resubmit through S3-T03's services (FR-07).
7. Establish the action slot and confirm no decision action renders (FR-08, FR-09, FR-10).
8. Wire staged-media previews to the authorized private path (FR-11).
9. Add authorization, isolation and Filament tests; perform manual accessibility checks (FR-12).
10. Run the security audit and record findings.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | An admin with the approvals view permission lists and opens requests; an admin without it and any business user receive a denial on the Admin list URL, the view URL and the Livewire component call | HTTP and Filament feature tests | Test output with status codes per role | FR-01; L397 |
| AC-02 | Filters by kind, state and submission age return only matching requests; the grouping renders; stats pending, reviewed and overdue match a fixture count under the recorded "overdue" definition | Filament feature tests on fixtures | Test output; fixture counts | FR-02 |
| AC-03 | For an `update` request the view shows each proposed allowlisted field with base, live and proposed values and the staged tag, accessibility and media changes; for `business_signup` and `publish` requests it shows the subject with no payload section | Filament feature tests with one request of each kind | Rendered output assertions | FR-03; L170 |
| AC-04 | A request whose `base_version` is lower than the subject's current `content_version` shows a stale indicator; no decision occurs from viewing | Feature test advancing `content_version` after submission | Test output | FR-04; L180 |
| AC-05 | Business A cannot list, view, search or open through a relation any request of Business B; guessed IDs, direct URLs and Livewire calls return a denial or not-found | HTTP and Filament isolation tests with two businesses | Test output per access path | FR-05; L397 |
| AC-06 | "My submissions" has no create or edit route; attempting to post a payload change to a submitted request is refused and the stored payload is unchanged | HTTP tests on missing routes; action test | Test output; payload hash before and after | FR-06; L174 |
| AC-07 | Withdraw on an own `pending` request moves it to `withdrawn` through S3-T03's service; withdraw on another business's request, or on a request in a state the service does not allow, is refused; a `rejected` request shows no resubmit control and a direct Livewire resubmit call on it is refused | Feature and Livewire tests | Test output; resulting states | FR-07 |
| AC-08 | With only S1-T05, S3-T03 and S3-T10 integrated, no approve, reject, suspend, publish, unpublish or restore control is rendered on any request of any kind, and the action slot is present for later issues | Filament render test enumerating available actions | List of rendered actions per kind | FR-08; A-03 |
| AC-09 | No direct state field is editable and no bulk approve, bulk publish or bulk state change exists; invoking a nonexistent or hidden action through Livewire is refused | Filament tests; Livewire call test | Test output | FR-09, FR-10; L176 |
| AC-10 | A test action registered in the slot for a fixture is refused server-side when the actor is the submitter, even if the control is forced visible | Feature test with a test-only slot action and a self-submitted request | Test output | FR-10; L176 |
| AC-11 | Staged media of a pending request is visible to an approving admin and the owning business through the authorized path; an anonymous request, another business and the bare storage key or public CDN URL receive no content | HTTP tests against the authorized and public paths | Status codes per actor and path | FR-11; A-04; VER-12 (consumed) |
| AC-12 | Manual checks on both resources pass keyboard navigation, screen-reader labels, focus trap and return, text-only state and diff change markers, contrast and mobile reflow | Manual accessibility verification | Per-surface checklist with failures recorded | FR-12; VER-11 |
| AC-13 | A pending business admitted by S1-T04/S1-T11 opens its own submission and status surface and sees only its own signup request; listing, a forged or guessed ID, a direct URL and a Livewire call for another business's request are denied; catalog-management and decision controls are absent and a forced Livewire call to a decision or catalog-management action is refused; no action without an integrated service is rendered | HTTP and Filament feature tests with a pending business and a second business | Test output per access path; list of rendered actions | FR-13; L77, L397 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Diff computation from `base_snapshot`, live values and payload (AC-03, AC-04) without services |
| Architecture tests | yes | Resources call actions and never write state directly; models and policies do not read the current panel |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Route, view and action authorization per role and business (AC-01, AC-05…AC-07, AC-10); pending-business own-surface access and denials (AC-13) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Fixtures, scoped queries and aggregate stats run on real PostgreSQL by the operator (AC-02, AC-05) |
| Manual Redis verification (operator, after cherry-pick) | yes | Sessions and permission cache are Redis-backed; authorization tests run on real Redis by the operator so permission-cache behaviour is real. Automated tests use the in-process drivers, with failing fakes for fail-closed paths |
| Filament / Livewire | yes | Rendered actions, filters, grouping, stats and Livewire call refusals (AC-02, AC-08, AC-09, AC-13) |
| Concurrency | no | No state change is owned here; concurrency of decisions belongs to S3-T03…S3-T06 |
| External integration fakes | yes | Storage fake for the authorized media path; the real private-zone behaviour is S3-T09's VER-12 |
| Authorized sandbox | no | No provider sandbox is needed for read interfaces |
| Other manual verification | yes | Accessibility checks (AC-12) and review of Open presentation choices recorded at scope freeze |
| Accessibility | yes | VER-11 on both resources (AC-12) |
| Dependency acceptance | no | No new package |
| Filament Blueprint | required | Two substantive resources with views, filters, stats and action slots; if Blueprint cannot run, an explicitly approved alternative workflow is required before acceptance (P-D25). Large UI work under P-D49: a separate read-only Blueprint prompt |
| Security audit | required | High-risk authorization surface: Admin Approvals resource and Business "My submissions" resource, `ApprovalRequest` policy, `BusinessContext` scoping including the pending-business admission exception, action slot server-side authorization and staged-media access. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-52 (consumed) | B | Ready: S1-T18 where schema-dependent; otherwise S3-T03 (first affected) | Diff renders only implemented shapes; no field invented |
| OQ-14b (consumed) | B | Ready: S3-T09 (first affected) | Media previews only through S3-T09's authorized path |
| RISK-10 | — | — | Interfaces can be completed without decision services; later issues integrate actions |

Remaining assumptions: None. This issue has no direct Class B decision; the consumed decisions above are not reopened. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Not applicable — no migrations |
| Additive changes | New resources and navigation entries only |
| Backfills | Not applicable |
| Data integrity | Read-only over requests; withdraw/resubmit integrity is S3-T03's |
| Environment and configuration | Permission keys for the resources synchronized through the S1-T02 Shield process before the panels expose them |
| Cache and configuration refresh | Clear compiled configuration and permission cache after deployment so new permissions apply |
| Workers and scheduler | Not applicable — no jobs |
| External side-effect recovery | Not applicable — no external side effects |
| Safe rollback boundary | Removing the resources hides the interfaces without data change; no destructive step |
| Manual operational verification | Confirm with a non-permitted admin and a second business that the resources deny access after deployment |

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
| AC-13 | Method stated in AC-13 | Not run | — | — | Not yet implemented | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [moderation-and-publication.md](../../architecture/moderation-and-publication.md); [filament-panels-and-resources.md](../../architecture/filament-panels-and-resources.md); [media-and-storage.md](../../architecture/media-and-storage.md) |
| Stage plan | [stage-3-moderation-and-media.md](../../plans/stage-3-moderation-and-media.md) |
| Related issues | [S3-T03](S3-T03-approval-request-lifecycle.md) (lifecycle), [S3-T10](S3-T10-staged-relations-in-approvals.md) (staged relations), [S3-T09](S3-T09-storage-staging-promotion-and-cdn-purge.md) (private media path), [S3-T04](S3-T04-business-signup-approval-and-suspension.md), [S3-T05](S3-T05-content-submission-and-first-publication.md), [S3-T06](S3-T06-published-content-updates-and-instant-edits.md), [S3-T13](S3-T13-unpublish-archive-restore-and-slug-redirects.md) (attach decision actions), [S7-T01](../stage-7/S7-T01-authorization-isolation-verification.md) (release authorization verification) |
| Related specifications | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md); [S1-T18](../stage-1/S1-T18-approval-request-schema-and-signup-contract.md); [`docs/issues/stage-3/S3-T03-approval-request-lifecycle.md`](S3-T03-approval-request-lifecycle.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None expected beyond recording Open presentation choices in this specification at scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
