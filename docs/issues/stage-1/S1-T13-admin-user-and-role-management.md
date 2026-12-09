# S1-T13 — Admin user and role management

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S1-T13 |
| Title | Admin user and role management |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-1/S1-T13-admin-user-and-role-management.md` |
| Stage or milestone | Stage 1 — [Identity](../../plans/stage-1-identity.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin only (Users resource in the Travelers cluster; Roles resource in the System cluster). Business and Account panels are affected only as targets of session revocation and role-isolation checks |
| Affected application areas and layers | Filament Admin resources (Users, Roles) built on S1-T05's `AdminResource` and shared builders; application actions for type, status and role changes; recent-authentication enforcement (S1-T06 service); activity entries (S1-T14); post-commit permission-cache reset and session revocation (S1-T06 mechanism); authorization, Filament/Livewire, Redis and concurrency tests |

## Objective and context

- **Desired outcome:** authorized admins can list and view users with the source-defined groups, filters and stats, and change a user's `type`, active status and additional roles only through audited, recent-authentication-protected actions that resynchronize the base role in the same transaction, write activity entries, reset the permission cache and revoke the user's sessions after commit — failing closed if revocation is delayed or fails. Admins can manage additive panel-scoped roles. The super-admin flag is displayed read-only and is never writable.
- **Relevant existing architecture:** [filament-panels-and-resources.md §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel) (Users and Roles rows), [§6](../../architecture/filament-panels-and-resources.md#6-page-and-interaction-conventions), [§7](../../architecture/filament-panels-and-resources.md#7-authorization-in-panels); [identity-and-authorization.md §4.2](../../architecture/identity-and-authorization.md#42-roles-and-permissions), [§4.4](../../architecture/identity-and-authorization.md#44-super-admin-authority), [§4.6](../../architecture/identity-and-authorization.md#46-abuse-protection-and-session-security), [§4.7](../../architecture/identity-and-authorization.md#47-recent-authentication), [§7.2](../../architecture/identity-and-authorization.md#72-type-role-or-status-change), [§8](../../architecture/identity-and-authorization.md#8-failure-and-concurrency-boundaries); [privacy-and-security.md §4.7](../../architecture/privacy-and-security.md#47-support-metadata-and-admin-notes).
- **Source authority:** [SPEC][spec] L89 (Admin / Travelers cluster), L121 (restricted support metadata), L124 (roles, recent authentication), L126 (super-admin display-only), L136 (session revocation on role, type or status change), L329 (Users resource groups, stats, relations), L397 (role/type drift; flag not writable).
- **Behaviour that must be preserved:** base-role sync from `type` (S1-T02); `Gate::before` limited to active admin super admins (S1-T03); panel admission by `type` (S1-T04); scoped base resources (S1-T05).
- **Applicable approved decisions:** P-D17 (activity logging before admin user/role management); A-03 (actions only where the underlying service exists).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T02](S1-T02-roles-permissions-and-shield.md), [S1-T03](S1-T03-super-admin-authority.md), [S1-T05](S1-T05-base-resources-and-shared-builders.md), [S1-T06](S1-T06-core-authentication-and-abuse-protection.md), [S1-T14](S1-T14-activity-logging-foundation.md) |
| Own stage entry | STAGE-1-ENTRY (see [roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — this issue has no optional edge. It is a prerequisite of the conditional implementation S6-T17 only through the canonical graph's base edge; nothing here activates S6-T17 |
| Directly blocked issues | [S6-T13](../stage-6/S6-T13-administrative-impersonation-decision.md), [S6-T17](../stage-6/S6-T17-administrative-impersonation.md), [S7-T01](../stage-7/S7-T01-authorization-isolation-verification.md) |
| Direct Class B decisions | OQ-36 (recent-authentication window, as applied to role and type changes); OQ-45 (activity events for user and role changes); OQ-46 (component: this issue invokes revocation for role and type changes); OQ-50 (component: the admin Users surface's support-metadata field set) |
| Resolution points | OQ-36: "Ready: S1-T06 (first affected)" — consumed here at this issue's Ready. OQ-45: "Ready: S1-T14 (first affected) …" — the entries for user and role changes are needed at this issue's Ready. OQ-46: "Ready: S1-T06 (first affected; establishes the mechanism). S1-T13 (role and type changes) … are direct consumers that invoke revocation; each needs the resolved mechanism at its own Ready". OQ-50: "Ready: each listed issue's admin traveler surface" — here, the Users resource |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-05 and VER-17 are S1-T02's and are relied on; VER-16 (Redis session revocation, including failed invalidation) applies to this issue's revocation calls as a revocation consumer; VER-11 (manual accessibility) for the two resources |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | S1-T02, S1-T03, S1-T05, S1-T06 and S1-T14 accepted and integrated; confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated |

A documented dependency is not a satisfied dependency.

**OQ-36.** Invariant: sensitive system actions recheck recent authentication. Component: the window applied to type, status and role changes in this resource. Required evidence: the decision recorded at S1-T06 and tests showing a stale authentication is challenged. Boundary: no window value is chosen here.

**OQ-45.** Invariant: explicit events only; append-only. Component: catalog entries for type change, status change (disable/enable) and role assignment/removal. Required evidence: the approved entries cited at scope freeze. Boundary: no event names invented.

**OQ-46.** Invariant: revocation on role, type or status change; authorization fails closed. Component: invoking the S1-T06 mechanism after each change commits. Required evidence: automated fail-closed tests and manual (Redis) checks including a simulated failed invalidation. Boundary: this issue does not design the mechanism.

**OQ-50.** Invariant: admin authority does not justify exposing traveler data. Component: which support-metadata fields the Users list and view pages and their "limited owner metadata" relation show. Required evidence: the approved field set and tests proving excluded fields are absent from tables, infolists, exports, global search and Livewire payloads. Boundary: until decided, the issue cannot become Ready; no field set is assumed.

## Scope

- **Included:**
  - Admin **Users** resource (Travelers cluster): list and view pages; groups/filters type, status, locale, age; stats totals, active, expiring; "limited owner metadata" per OQ-50; account actions below. Covers users of all three types, scoped by permission.
  - Actions: change `type` (with base-role resync), disable/enable (`disabled_at`), assign/remove additional roles (panel-scoped guard from S1-T02). Each: policy check, recent-authentication recheck, one transaction with activity entry, post-commit permission-cache reset and session revocation.
  - Read-only display of `is_super_admin`; no input, action or bulk action writes it.
  - Admin **Roles** resource (System cluster): manage additive roles and their permissions within one panel's key set; no cross-panel elevation; no `super_admin` role; protected base roles cannot be deleted or renamed.
  - Server-side authorization on direct routes, Livewire requests, relation managers and bulk actions; no bulk type/role changes unless each record passes the policy and workflow (none are planned).
- **Explicitly excluded:**
  - Impersonation (S6-T13 evaluation, S6-T17 if activated).
  - Visitors, trips, conversations and other traveler data surfaces (Stage 4).
  - Super-admin grant/revoke (console only, S1-T03).
  - Account deletion and erasure (S4-T11), password reset on behalf of users, creating admin users through the UI unless the scope freeze approves it.
  - Admin activity-log and audit browsing surfaces (S3-T02).
- **Preserved behaviour:** prerequisite contracts above; Business and Account panel admission is unaffected except by the changes the actions make.
- **Expected deliverables:** two resources with shared builders, actions, stats, tests, Blueprint plan, security-audit report.
- **Authorized documentation changes:** determined by the scope freeze; expected: none beyond issue-level presentation decisions (default columns, search fields) recorded in this specification at approval.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | The Users resource lists and views users with groups/filters type, status, locale and age, and three stats (totals, active, expiring) from authorized, scoped aggregates | [SPEC][spec] L329; [FIL §6](../../architecture/filament-panels-and-resources.md#6-page-and-interaction-conventions) |
| FR-02 | Users pages show only the OQ-50-approved support metadata; excluded fields never appear in tables, infolists, toggleable columns, global search, exports or Livewire responses | [SPEC][spec] L121; OQ-50 |
| FR-03 | A `type` change runs in one transaction with the base-role resync and an activity entry; any failure leaves `type`, roles and the log unchanged | [SPEC][spec] L124; [IDN §7.2](../../architecture/identity-and-authorization.md#72-type-role-or-status-change) |
| FR-04 | Disable and enable set or clear `disabled_at` in one transaction with an activity entry | [IDN §7.2](../../architecture/identity-and-authorization.md#72-type-role-or-status-change) |
| FR-05 | Assigning or removing an additional role succeeds only for a role of the user's own panel, in one transaction with an activity entry | [SPEC][spec] L124; S1-T02 guard |
| FR-06 | Every type, status and role change requires a recent authentication within the OQ-36 window; a stale session is challenged before the action runs | [SPEC][spec] L124; OQ-36 |
| FR-07 | After each change commits, the permission cache is reset and the affected user's sessions are revoked through the S1-T06 mechanism; if revocation is delayed or fails, the failure is observable and retried, and the user's next request is authorized from current type, status and roles (fail-closed) | [SPEC][spec] L136, L295; OQ-46 |
| FR-08 | `is_super_admin` is displayed read-only; no form field, action, bulk action or crafted Livewire request can change it | [SPEC][spec] L126, L397 |
| FR-09 | The Roles resource manages additive roles per panel; it cannot create a `super_admin` role, grant permissions of another panel's key set, or delete or rename the base roles | [SPEC][spec] L124, L126 |
| FR-10 | Every resource action, relation manager, bulk action, direct route and Livewire request is authorized server-side by policy and permission, independent of UI visibility | [SPEC][spec] L101, L397; [FIL §7](../../architecture/filament-panels-and-resources.md#7-authorization-in-panels) |
| FR-11 | Only admins with the relevant permissions reach these resources; Business and Account users cannot reach them by direct URL | [SPEC][spec] L117, L397 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

Not applicable — no schema change. Consumes `users` (S1-T01), permission tables (S1-T02), activity log (S1-T14).

### Models and casts

No model change. Display casts only.

### Relationships

"Limited owner metadata" relation managers show only what OQ-50 approves; until Stage 4 tables exist, there is no trip or conversation relation to show.

### Constraints and indexes

Not applicable — relies on existing constraints (type CHECK, role tables).

### Services and actions

- **ChangeUserType**, **SetUserActiveStatus**, **AssignUserRole/RemoveUserRole** (names indicative; final names follow repository conventions) — actor: authorized admin; checks: policy, permission, recent authentication, panel-scoped role guard; transaction: field change + base-role resync (type only) + activity entry; post-commit: permission-cache reset and session revocation (S1-T06 mechanism) with logged retry; failure: rollback, user-visible error, no partial state.
- **Role management** — create/edit additive roles within one panel's keys; base roles protected.

### Authorization and ownership

`AdminResource` scope (S1-T05); one `User` policy and role policy keys from S1-T02; super-admin grant via `Gate::before` applies to policy checks only; services repeat authorization (form hooks are adapters only).

### Filament resources and UI behaviour

List and view pages, slide-over forms for permitted edits, text badges for status and type, three stats, at least one grouping, filters as FR-01, toggleable columns that never bypass authorization. Exact Filament 5 APIs are verified against installed source at intake. Issue-level presentation decisions (default visible columns, search fields, sort keys, stat wording) are recorded at scope freeze.

### Events and jobs

No outbox event (user/role changes are not source-defined outbox events). Session revocation and cache reset after commit; retried idempotently.

### External integrations

Not applicable.

### Cache and consistency

Users and security models are never model-cached (L295). Permission cache reset after commit; stale cache or surviving sessions never grant access the database denies.

### Privacy and security

Risks: privilege escalation through role or type edits, cross-panel role elevation, exposure of traveler data beyond OQ-50, super-admin flag writes, stale sessions after demotion. All are covered by FR-02, FR-05, FR-07, FR-08, FR-10 and the security audit.

### Accessibility

WCAG 2.2 AA target checks (VER-11): slide-over focus trapping and return, labelled fields, text status badges, keyboard-operable cluster tabs and filters, errors described in text.

### Localization and formatting

Resource labels, badges and action messages are translatable through the application's locale handling (S1-T12); user locale values are shown as stored codes or localized labels.

## Ordered implementation tasks

1. Confirm prerequisites integrated and OQ-36, OQ-45, OQ-46 (mechanism) and OQ-50 (Users surface) decided.
2. Run Blueprint read-only planning for the Users and Roles resources after the scope freeze.
3. Implement the type, status and role actions with transactional activity entries and post-commit revocation and cache reset (FR-03…FR-07).
4. Build the Users resource with OQ-50 field restrictions and the read-only flag (FR-01, FR-02, FR-08).
5. Build the Roles resource with base-role and panel protections (FR-09).
6. Add authorization tests for direct routes, Livewire requests, relation managers and bulk actions (FR-10, FR-11).
7. Run Redis, concurrency and failure tests; perform manual accessibility checks; run the security audit.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The Users list offers type, status, locale and age filters or groups and shows the three stats computed only from records the admin may see | Filament/Livewire test; manual check | Test output; screenshot or recorded check | FR-01 |
| AC-02 | A field outside the OQ-50 set is absent from the Users table, infolist, toggleable columns, global search results, exports and Livewire component payloads | Filament/Livewire and feature tests inspecting rendered output and payloads | Test output | FR-02; OQ-50 |
| AC-03 | Changing a user's type to `business` leaves `type=business`, only the `business` base role and one activity entry; injecting a failure in the activity write leaves type, roles and log unchanged | Automated (PHP 8.3, SQLite in-memory): domain workflow test with injected failure. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the action with the documented failure injection enabled, then without it; expected: with the injection every listed table is unchanged; without it every listed row commits together; evidence: before/after row counts per table | Test output; operator-recorded before/after row counts per table | FR-03; OQ-45 |
| AC-04 | Disabling a user sets `disabled_at` and logs one entry; enabling clears it and logs one entry | Workflow test | Test output | FR-04 |
| AC-05 | Assigning an Admin-panel role to a traveler is rejected with no change; assigning a role of the user's own panel succeeds with one entry | Filament action test | Test output | FR-05 |
| AC-06 | With an authentication older than the OQ-36 window, each change action is challenged and makes no change until reauthentication | Feature test with manipulated authentication time | Test output | FR-06; OQ-36 |
| AC-07 | After demoting an admin to `user`, the demoted user's existing session can no longer reach `/admin` or any admin action; with session invalidation forced to fail, the next request is still denied and the failure is logged and retried | Automated (PHP 8.3, SQLite in-memory): test with in-process drivers and a failing-store fake, including simulated invalidation failure. Manual (Redis), operator, isolated verification environment after cherry-pick: sign in with the Redis session driver, perform the change, then replay the existing session cookie; repeat with the verification build's invalidation-failure toggle enabled where the criterion covers failure; expected: the replayed session is denied in every run and any invalidation failure is logged; evidence: response log and redacted session-key listing | Test output; log excerpt; operator-recorded response log and redacted session-key listing | FR-07; OQ-46; VER-16 |
| AC-08 | No form, action or bulk action exposes a writable `is_super_admin`; a crafted Livewire update setting it leaves it unchanged | Filament/Livewire test with forged state | Test output | FR-08 |
| AC-09 | The Roles resource refuses to create `super_admin`, to grant another panel's keys to a panel role, and to delete or rename base roles | Filament action tests | Test output | FR-09 |
| AC-10 | An admin without permission receives 403 on direct URLs, Livewire action calls and bulk actions for both resources; Business and Account users cannot reach them | HTTP and Livewire authorization tests | Test output per path | FR-10, FR-11 |
| AC-11 | Two admins changing the same user's type concurrently end with one consistent type, matching base role and two ordered or one rejected activity entries — never a mismatched role | Automated (PHP 8.3, SQLite in-memory): sequential guard test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the competing operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the invariant stated in the criterion holds: one operation commits and the other blocks, fails or is rejected as stale, with no partial state; evidence: interleaving transcript and final rows | Test output; operator-recorded interleaving transcript and final rows | FR-03 |
| AC-12 | Manual keyboard, screen-reader, focus and contrast checks pass on both resources' list, view and slide-over pages | Manual accessibility verification | Per-surface checklist results | FR-01, FR-09; VER-11 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Panel-role guard decision logic (AC-05) |
| Architecture tests | yes | Resources extend `AdminResource`; actions, not forms, write type, status and roles |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Recent authentication and direct-route denial (AC-06, AC-10) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Transactional changes with activity entries and rollback (AC-03, AC-04) |
| Manual Redis verification (operator, after cherry-pick) | yes | Session revocation and permission-cache reset, including fail-closed behaviour on invalidation failure (AC-07; VER-16). Automated tests use the in-process drivers, with failing fakes for fail-closed paths |
| Filament / Livewire | yes | Field exposure, forged Livewire state, bulk actions and relation managers (AC-01, AC-02, AC-08, AC-09, AC-10) |
| Concurrency | yes | Competing type changes (AC-11). Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | no | No external service |
| Authorized sandbox | no | No provider |
| Other manual verification | yes | Accessibility checks and review of OQ-50 field set (AC-12) |
| Accessibility | yes | VER-11 manual checks on both resources (AC-12) |
| Dependency acceptance | no | No new package; Shield accepted by S1-T02 |
| Filament Blueprint | required | Two substantive Admin resources with actions; read-only Blueprint planning after the scope freeze. If it cannot run, an explicitly approved alternative verification workflow is required before acceptance (P-D25, OQ-04). Large UI work under P-D49: a separate read-only Blueprint prompt |
| Security audit | required | Admin panel Users and Roles resources, their actions, relation managers, bulk actions and Livewire endpoints; super-admin flag protection; role/type drift; revocation fail-closed behaviour. P-D25 applies if it cannot run. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-36 | B | Ready: S1-T06 (first affected) | Window consumed, not chosen here |
| OQ-45 | B | Ready: S1-T14 (first affected) | Catalogued events only |
| OQ-46 | B | Ready: S1-T06 (first affected; establishes the mechanism); S1-T13 needs it at its own Ready | Fail-closed authorization independent of the mechanism |
| OQ-50 | B | Ready: each listed issue's admin traveler surface | No support-metadata field set assumed |
| OQ-05d (related; S6-T13 outcome) | B | Outcome of S6-T13, not a blocker here | Impersonation excluded |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; this specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Not applicable — no migration |
| Additive changes | New resources and actions; no data change at deployment |
| Backfills | Not applicable |
| Data integrity | Type and base role remain consistent; verified by AC-03 and AC-11 |
| Environment and configuration | None beyond existing Shield and session configuration |
| Cache and configuration refresh | Refresh Filament component and configuration caches after deployment; permission cache reset by the actions |
| Workers and scheduler | If revocation or cache reset is queued, workers must run the new code before the resources are exposed |
| External side-effect recovery | Failed revocation is logged and retried; authorization remains fail-closed |
| Safe rollback boundary | Code rollback removes the resources; changes already made stay valid because they were made through the canonical actions |
| Manual operational verification | Verify a non-admin cannot reach the resources and that a demoted test admin loses access in the target environment |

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
| Architecture references | [filament-panels-and-resources.md §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel); [identity-and-authorization.md](../../architecture/identity-and-authorization.md); [privacy-and-security.md §4.7](../../architecture/privacy-and-security.md#47-support-metadata-and-admin-notes) |
| Stage plan | [stage-1-identity.md](../../plans/stage-1-identity.md) |
| Related issues | [S1-T02](S1-T02-roles-permissions-and-shield.md), [S1-T03](S1-T03-super-admin-authority.md), [S1-T05](S1-T05-base-resources-and-shared-builders.md), [S1-T06](S1-T06-core-authentication-and-abuse-protection.md), [S1-T14](S1-T14-activity-logging-foundation.md) (prerequisites); [S6-T13](../stage-6/S6-T13-administrative-impersonation-decision.md), [S6-T17](../stage-6/S6-T17-administrative-impersonation.md), [S7-T01](../stage-7/S7-T01-authorization-isolation-verification.md) (dependents); [S4-T01](../stage-4/S4-T01-visitor-identity-and-owner-context.md)…[S4-T05](../stage-4/S4-T05-conversations-storage.md) (later OQ-50 surfaces) |
| Related specifications | [`docs/issues/stage-1/S1-T03-super-admin-authority.md`](S1-T03-super-admin-authority.md); [`docs/issues/stage-1/S1-T06-core-authentication-and-abuse-protection.md`](S1-T06-core-authentication-and-abuse-protection.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None expected beyond issue-level presentation decisions |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
