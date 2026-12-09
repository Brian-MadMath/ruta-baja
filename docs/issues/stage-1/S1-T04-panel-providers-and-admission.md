# S1-T04 — Panel providers and admission

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S1-T04 |
| Title | Panel providers and admission |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-1/S1-T04-panel-providers-and-admission.md` |
| Stage or milestone | Stage 1 — [Identity and Authorization](../../plans/stage-1-identity.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (`/admin`), Business (`/business`), Account (`/account`) — the three providers and their admission guards. The public PWA (`/`) and share pages (`/t/{token}`) are outside the panels and untouched |
| Affected application areas and layers | Filament panel providers, panel admission checks (the user-side panel-access hook and middleware), the pending-business screen guard that consumes `BusinessContext`, panel navigation configuration (cluster/group shells only), panel-level accessibility conventions. No domain resource, no authentication method |

## Objective and context

- **Desired outcome:** three Filament panels exist at their source routes, and every request into a panel — page loads, direct routes and Livewire requests — is admitted only when the authenticated user's current `type`, active status (`disabled_at` null) and email verification match that panel. A business login whose business is `pending` can reach only the application, profile and submission screens, even through direct URLs; admin registration is impossible.
- **Relevant existing architecture:** [filament-panels-and-resources.md §3](../../architecture/filament-panels-and-resources.md#3-panels-and-providers), [§7](../../architecture/filament-panels-and-resources.md#7-authorization-in-panels), [§8](../../architecture/filament-panels-and-resources.md#8-navigation-map); [identity-and-authorization.md §4.2](../../architecture/identity-and-authorization.md#42-roles-and-permissions), [§4.3](../../architecture/identity-and-authorization.md#43-panel-admission), [§5](../../architecture/identity-and-authorization.md#5-business-registration-vs-admission-vs-publication).
- **Source authority:** [SPEC][spec] §2 L71, L77; §3 L81–99 (routes, admin registration disabled, clusters, navigation); §5 L115–117 (panel access matrix), L124 (role drift); §18 L387 (direct-route and cross-panel isolation), L397 (type or role drift cannot grant panel access).
- **Behaviour that must be preserved:** the effective panel is derived from `users.type`, never from roles (S1-T02); `is_super_admin` grants nothing outside an active admin-type user (S1-T03); `BusinessContext` resolves the business server-side and never from input (S1-T17); hidden navigation never grants or denies access by itself.
- **Applicable approved decisions:** P-D14 (business foundation in S1-T17), A-02 (no temporary admission mechanism), A-03 (only actions with an existing service are exposed), P-D22.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T01](S1-T01-user-identity.md), [S1-T02](S1-T02-roles-permissions-and-shield.md), [S1-T17](S1-T17-business-and-category-foundation.md), [S0-T05](../stage-0/S0-T05-filament-and-frontend-toolchain.md) |
| Own stage entry | STAGE-1-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S1-T05](S1-T05-base-resources-and-shared-builders.md), [S1-T06](S1-T06-core-authentication-and-abuse-protection.md), [S1-T11](S1-T11-business-registration-and-pending-admission.md), [S1-T12](S1-T12-locale-resolution.md) |
| Direct Class B decisions | None in the register |
| Resolution points | Not applicable — no direct decision |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-11 (manual accessibility of panel shells and navigation) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | To be confirmed at intake: the `users` model (S1-T01), roles and base-role sync (S1-T02), `businesses` with `status` and `BusinessContext` (S1-T17) and the Filament toolchain (S0-T05) must be integrated; never assumed from their specifications |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; their own decisions (for example OQ-55a, OQ-08) are not listed as direct decisions |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - The Admin, Business and Account panel providers at `/admin`, `/business` and `/account`.
  - Admission per panel from the source matrix: `type` match, active (`disabled_at` null), `email_verified_at` set; evaluated server-side on every request, including direct routes and Livewire requests.
  - Registration switches: Admin registration disabled; the Business and Account panels expose the registration entry points that S1-T06 (traveler) and S1-T11 (business) implement — this issue does not implement registration.
  - The pending-business confinement guard: when the authenticated business login's business is `pending`, only the application, profile and submission screens are reachable; all other Business panel pages, resources and Livewire endpoints are denied.
  - Fail-closed handling of business statuses SPEC does not map to screens (`rejected`, `suspended`) and of a business login without a resolvable business: no catalog-management screen is admitted.
  - Panel navigation shells: Admin clusters and Business/Account groups from the navigation map, empty until their owning resource issues register surfaces; keyboard-operable top sub-navigation that reflows on mobile.
- **Explicitly excluded:**
  - Authentication methods, login pages' credential logic, verification and session revocation (S1-T06…S1-T09).
  - `BaseResource` and per-panel resource base classes and shared builders (S1-T05).
  - Domain resources, relation managers and stats (their owning issues).
  - Business registration and the pending application form (S1-T11); admission decisions, rejection, reapplication and suspension behaviour (S3-T04; OQ-59).
  - Google whitelisted-domain enforcement (S1-T07); production admin hardening (OQ-28, S7-T04).
  - Any temporary business admission mechanism or competing approval flag (A-02).
- **Preserved behaviour:** role drift grants no access; super-admin authority comes only from the protected flag on an active admin.
- **Expected deliverables:** three providers; admission checks; pending-business guard; navigation shells; feature and Livewire tests; manual accessibility notes.
- **Authorized documentation changes:** to be fixed by the scope freeze; expected none beyond recording verification evidence in this specification.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Three panels exist at `/admin`, `/business` and `/account`; the public entry `/` and `/t/{token}` are not panel routes | [SPEC][spec] L99 |
| FR-02 | Admin admission requires `type=admin`, active and verified; Business requires `type=business`, active and verified; Account requires `type=user`, active and verified | [SPEC][spec] L117; [IDN §4.3](../../architecture/identity-and-authorization.md#43-panel-admission) |
| FR-03 | Admission is derived from the user's current `type`, status and verification only; a role whose panel does not match `type` (role drift), or `is_super_admin` on a non-admin or inactive user, grants no panel access | [SPEC][spec] L124, L397; [IDN §4.2](../../architecture/identity-and-authorization.md#42-roles-and-permissions) |
| FR-04 | Admission is re-evaluated server-side for every page request, direct route and Livewire request, so a user disabled, unverified or re-typed after login is denied on the next request without relying on navigation visibility | [SPEC][spec] L387, L397; [FIL §7](../../architecture/filament-panels-and-resources.md#7-authorization-in-panels) |
| FR-05 | Admin panel registration is disabled: no registration route or page exists for `/admin` | [SPEC][spec] L99 |
| FR-06 | When the authenticated business login's business (resolved through `BusinessContext`) is `pending`, only the application, profile and submission screens are reachable; every other Business panel page, resource route and Livewire endpoint is denied, including by direct URL | [SPEC][spec] L77, L117; [FIL §7](../../architecture/filament-panels-and-resources.md#7-authorization-in-panels) |
| FR-07 | A business login whose business is `rejected` or `suspended`, or for which no business resolves, is admitted to no catalog-management screen; the screens available in those states are decided by their owners (S3-T04; OQ-59), not here | [SPEC][spec] L77; fail-closed rule in [IDN §8](../../architecture/identity-and-authorization.md#8-failure-and-concurrency-boundaries) |
| FR-08 | The pending-business guard reads business status from the database on each request; it never trusts a posted `business_id`, a session-cached status or UI state | [SPEC][spec] L77; [IDN §6](../../architecture/identity-and-authorization.md#6-ownership-and-authorization-rules) |
| FR-09 | Navigation shells follow the navigation map (Admin clusters; Business and Account groups) and are keyboard-operable, reflow on mobile and use text labels; hiding a navigation item is never the access control | [SPEC][spec] L81–99; [FIL §8](../../architecture/filament-panels-and-resources.md#8-navigation-map) |
| FR-10 | Denied admission produces a non-disclosing response (no data from the target panel, no indication whether a record exists) and never redirects into another panel's protected pages | [FIL §11](../../architecture/filament-panels-and-resources.md#11-security-privacy-and-accessibility) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

Not applicable — no table is created or altered. Consumes `users` (`type`, `disabled_at`, `email_verified_at`, `is_super_admin`; S1-T01) and `businesses.status` (S1-T17) from the [data dictionary](../../architecture/data-model.md#users).

### Models and casts

No new model. Uses the `User` model's type and status accessors and the business status state defined by S1-T17. Models do not read the current panel (architecture rule, enforced by S1-T05's tests and by this issue's guard living outside models).

### Relationships

Consumes `User` → `Business` (one-to-one through `businesses.user_id` unique, S1-T17) via `BusinessContext`.

### Constraints and indexes

Not applicable — no schema. Admission queries rely on the existing `(type, disabled_at)` index on `users`.

### Services and actions

- A single admission decision per panel, callable from the provider's access hook and from middleware, with inputs: authenticated user (fresh from the database), panel identifier; output: allow or deny. No other input is consulted.
- A pending-business screen guard consuming `BusinessContext`; it exposes an explicit allowlist of the application, profile and submission screens, defined by their owning issues (S1-T11 application and status screen, S2-T07 profile, S3-T11 submissions) as they arrive. Until an owning issue registers a screen, the allowlist contains nothing that does not exist.
- Exact Filament hooks and middleware class names are established at intake against the installed Filament 5 source; none is prescribed here.

### Authorization and ownership

- Panel admission is the outermost layer; it does not replace permissions, policies, query scopes or action checks (S1-T02, S1-T05, owning issues).
- Admission never consults roles to choose a panel; roles are checked only after admission by policies.
- Super-admin bypass (S1-T03) applies only after Admin admission succeeds; it never admits a non-admin type.

### Filament resources and UI behaviour

- Three providers with source paths; registration only where SPEC enables it (Business, Account), implemented by S1-T11 and S1-T06.
- Navigation clusters/groups declared as shells; clusters use top sub-navigation tabs (L99).
- Login, verification and profile pages are native Filament exceptions (L99) and are wired by the authentication issues.
- No resource, page or action beyond panel shells is created here.

### Events and jobs

Not applicable — admission emits no outbox event. Authentication events are logged by S1-T10; activity events, if OQ-45 requires any for admission denials, are out of scope here.

### External integrations

Not applicable — no external service.

### Cache and consistency

- Admission uses the user's current database state per request; no cached admission result survives a change of `type`, `disabled_at`, verification or business status.
- Permission-cache invalidation belongs to S1-T02; session revocation to S1-T06. Admission remains correct even if either is delayed (fail-closed).

### Privacy and security

- Abuse cases covered: forged `business_id`, direct URL to a non-allowlisted Business page while pending, Livewire component calls to non-admitted panels, a traveler or business user requesting `/admin`, a disabled admin with a still-valid session, a role-drifted user.
- Denials do not reveal record existence or panel contents.
- No authentication secret or session identifier is logged by the guard.

### Accessibility

Panel shells: keyboard-operable cluster tabs, visible focus, text labels, reflow on mobile, meaningful page headings, errors in text (VER-11; [testing-and-quality-gates.md §7](../../development/testing-and-quality-gates.md#7-accessibility-acceptance)). Manual checks per panel; package defaults are not relied on.

### Localization and formatting

Panel chrome strings are translatable; the active UI locale comes from S1-T12 once integrated. Until then the framework default locale applies; no locale behaviour is defined here.

## Ordered implementation tasks

1. Confirm at intake that S1-T01, S1-T02, S1-T17 and S0-T05 are integrated, and verify the installed Filament 5 panel-access and middleware APIs against installed source.
2. Register the three panel providers at their source paths with Admin registration disabled (FR-01, FR-05).
3. Implement the per-panel admission decision from type, status and verification, and wire it into the provider access hook and middleware for page and Livewire requests (FR-02…FR-04, FR-10).
4. Implement the pending-business guard over `BusinessContext` with an explicit screen allowlist and fail-closed handling of other statuses (FR-06…FR-08).
5. Declare navigation shells per the navigation map (FR-09).
6. Add feature, Livewire and isolation tests on SQLite in-memory with in-process drivers, then run manual accessibility checks.
7. Record verification evidence.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | `/admin`, `/business` and `/account` each serve their panel's login; `/` and `/t/{token}` are not handled by any panel | HTTP feature tests | Test names and results; route listing excerpt | FR-01 |
| AC-02 | For each panel, an active verified user of the matching type is admitted; users of each other type receive a denial | HTTP feature tests over a 3×3 type/panel matrix | Matrix test results | FR-02, FR-10 |
| AC-03 | An unverified user and a disabled user of the matching type are denied on every panel | Feature tests | Test results | FR-02 |
| AC-04 | A `type=user` holding an admin-panel role, and a `type=business` holding the `admin` role, are denied `/admin`; a non-admin or disabled user with `is_super_admin=true` is denied `/admin` | Feature tests with drifted fixtures | Test results | FR-03; [SPEC][spec] L397 |
| AC-05 | After an admitted session is established, setting `disabled_at`, clearing verification or changing `type` causes the next page request and the next Livewire request to be denied | Feature and Livewire tests mutating the user mid-session | Test results | FR-04 |
| AC-06 | No registration route exists for `/admin`; a request to the conventional registration path returns not-found | Route listing and feature test | Route listing; test result | FR-05 |
| AC-07 | A pending business login can reach the allowlisted screens that exist, and receives a denial for every other Business panel route, by direct URL and by Livewire request | Feature and Livewire tests enumerating registered Business routes | Route enumeration and per-route results | FR-06 |
| AC-08 | A business login whose business is `rejected` or `suspended`, or which has no business row, reaches no catalog-management route | Feature tests with each fixture | Test results | FR-07 |
| AC-09 | A request carrying another business's `business_id` (form field, query or Livewire payload) does not change which business the guard evaluates | Feature and Livewire tests with Business A and Business B fixtures | Test results | FR-08 |
| AC-10 | Changing a business from `approved` back to `pending` directly in the database restricts the next request without logout | Feature test | Test result | FR-08 |
| AC-11 | Denial responses contain no target-panel data and do not distinguish existing from non-existing records | Response content assertions | Test results | FR-10 |
| AC-12 | Cluster and group tabs are operable by keyboard, show visible focus, reflow at mobile width and use text labels in each panel | Manual accessibility check (VER-11) | Per-panel check record with failures | FR-09 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | The admission decision as a pure function of type, status and verification (AC-02, AC-03), isolated from HTTP |
| Architecture tests | yes | Proves the admission guard and models do not read panel state from models, and admission does not consult roles to choose a panel (FR-03) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Proves direct-route, cross-panel and role-drift isolation (AC-01…AC-11) — the L387/L397 requirement |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Feature tests run on real PostgreSQL by the operator because admission reads live user and business rows |
| Manual Redis verification (operator, after cherry-pick) | yes | Sessions are Redis-backed; tests that mutate the user mid-session run on real Redis by the operator to prove admission does not depend on session-cached state (AC-05, AC-10). Automated tests use the in-process drivers, with failing fakes for fail-closed paths |
| Filament / Livewire | yes | Livewire requests into non-admitted panels and non-allowlisted Business components are denied (AC-05, AC-07, AC-09) |
| Concurrency | no | No competing writes; mid-session state changes are covered by sequential feature tests |
| External integration fakes | no | No external service |
| Authorized sandbox | no | No provider integration |
| Other manual verification | yes | Navigation and denial behaviour reviewed in a running panel per panel |
| Accessibility | yes | VER-11 manual checks of panel shells (AC-12) |
| Dependency acceptance | no | No new package; Filament was accepted by S0-T05 |
| Filament Blueprint | required | Substantive Filament panel configuration (providers, access hooks, navigation). Read-only Blueprint planning after the scope freeze; if it cannot run, an explicitly approved alternative workflow is required before acceptance (P-D25, OQ-04). Large UI work under P-D49: a separate read-only Blueprint prompt |
| Security audit | required | High-risk panel-access work: audit all three panels' admission, the pending-business guard and direct-route/Livewire enforcement after implementation. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-59 (related; not a blocker of this issue) | B | Ready: S3-T04 (first affected) | Rejected-business screens are not defined here; FR-07 fails closed |
| OQ-28 (related; not a blocker of this issue) | B | Ready: S7-T04; enforcement verified before release | Production admin hardening is not assumed or implemented here |
| RISK-10 | — | — | Inherited prerequisite decisions tracked at intake |

Remaining assumptions: the exact pending-business screen allowlist grows as S1-T11, S2-T07 and S3-T11 register their screens. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; this issue has none. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Not applicable — no migration |
| Additive changes | New providers and middleware only |
| Backfills | Not applicable |
| Data integrity | Not applicable — read-only use of user and business rows |
| Environment and configuration | Panel paths are code configuration; no new environment variable |
| Cache and configuration refresh | Configuration and route caches are rebuilt on deployment so the providers are registered |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Reverting removes panel access entirely (fail-closed); no data is affected |
| Manual operational verification | After deployment, confirm each panel's login renders and a wrong-type account is denied |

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
| Architecture references | [filament-panels-and-resources.md](../../architecture/filament-panels-and-resources.md); [identity-and-authorization.md](../../architecture/identity-and-authorization.md) |
| Stage plan | [stage-1-identity.md](../../plans/stage-1-identity.md) |
| Related issues | [S1-T01](S1-T01-user-identity.md), [S1-T02](S1-T02-roles-permissions-and-shield.md), [S1-T17](S1-T17-business-and-category-foundation.md), [S0-T05](../stage-0/S0-T05-filament-and-frontend-toolchain.md) (prerequisites); [S1-T05](S1-T05-base-resources-and-shared-builders.md), [S1-T06](S1-T06-core-authentication-and-abuse-protection.md), [S1-T11](S1-T11-business-registration-and-pending-admission.md), [S1-T12](S1-T12-locale-resolution.md) (direct dependents); [S1-T03](S1-T03-super-admin-authority.md) (super-admin bypass); [S3-T04](../stage-3/S3-T04-business-signup-approval-and-suspension.md) (suspension and rejection behaviour) |
| Related specifications | [S0-T05](../stage-0/S0-T05-filament-and-frontend-toolchain.md); [`docs/issues/stage-1/S1-T17-business-and-category-foundation.md`](S1-T17-business-and-category-foundation.md); [`docs/issues/stage-1/S1-T05-base-resources-and-shared-builders.md`](S1-T05-base-resources-and-shared-builders.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None expected |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
