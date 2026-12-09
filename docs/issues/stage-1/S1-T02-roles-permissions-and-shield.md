# S1-T02 — Roles permissions and Shield

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S1-T02 |
| Title | Roles permissions and Shield |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-1/S1-T02-roles-permissions-and-shield.md` |
| Stage or milestone | Stage 1 — [Identity](../../plans/stage-1-identity.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin, Business and Account as permission-key consumers. This issue creates no panel provider and no resource; it establishes the single permission foundation every panel later uses |
| Affected application areas and layers | Package installation and configuration (`spatie/laravel-permission`, `bezhansalleh/filament-shield`), upstream permission migrations, the base-role synchronization action, policy-key conventions, Redis permission-cache store usage, configuration and authorization tests |

## Objective and context

- **Desired outcome:** one Spatie permission foundation configured through Shield, with the three base roles `admin`, `business` and `user` synchronized from `users.type` in the same transaction that sets or changes `type`; additional roles additive only within the user's own panel; stable permission keys per model shared across the three panels; Shield's super-admin and panel-user shortcuts disabled; no `super_admin` role; and the Redis permission cache reset after every role change.
- **Relevant existing architecture:** [identity-and-authorization.md §4.2](../../architecture/identity-and-authorization.md#42-roles-and-permissions), [§4.4](../../architecture/identity-and-authorization.md#44-super-admin-authority), [§7.2](../../architecture/identity-and-authorization.md#72-type-role-or-status-change), [§8](../../architecture/identity-and-authorization.md#8-failure-and-concurrency-boundaries); [data-model.md §7.1](../../architecture/data-model.md#71-roles-and-permissions); [filament-panels-and-resources.md §9](../../architecture/filament-panels-and-resources.md#9-resource-matrix) (canonical policy); [dependencies-and-compatibility.md §6](../../development/dependencies-and-compatibility.md#6-acceptance-procedure).
- **Source authority:** [SPEC][spec] L71, L124 (roles, keys, shortcuts), L126 (no super_admin role), L136 (registration never assigns roles), L295 (permission cache reset), L346 (packages), L397 (role and type drift).
- **Behaviour that must be preserved:** panel admission is decided by `type`, never by roles; a role whose panel does not match the user's `type` grants nothing; `is_super_admin` remains the only super-admin authority.
- **Applicable approved decisions:** P-D5; the Stage 0 Redis separation (S0-T04) including the named permission-cache store.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T01](S1-T01-user-identity.md), [S0-T04](../stage-0/S0-T04-redis-separation-and-queue-topology.md), [S0-T05](../stage-0/S0-T05-filament-and-frontend-toolchain.md) |
| Own stage entry | STAGE-1-ENTRY (see [roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S1-T03](S1-T03-super-admin-authority.md), [S1-T04](S1-T04-panel-providers-and-admission.md), [S1-T05](S1-T05-base-resources-and-shared-builders.md), [S1-T06](S1-T06-core-authentication-and-abuse-protection.md), [S1-T11](S1-T11-business-registration-and-pending-admission.md), [S1-T13](S1-T13-admin-user-and-role-management.md), [S1-T17](S1-T17-business-and-category-foundation.md) |
| Direct Class B decisions | None in the register |
| Resolution points | Not applicable — no direct decision |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-02 (upstream permission migrations), VER-05 (Shield multi-panel permission keys), VER-17 (Shield shortcut restrictions); VER-01 package resolution and audit for the two packages |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | S1-T01, S0-T04 and S0-T05 accepted and integrated in the actual authorized base; confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated (including the S1-T01 decision OQ-55a and S0-T04's OQ-02) |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Package acceptance of `spatie/laravel-permission` and `bezhansalleh/filament-shield` under the acceptance procedure (stable resolution, licence and maintenance review, `composer audit`, upstream migration review).
  - The upstream permission tables, reviewed against the dictionary (VER-02).
  - Shield configuration for three panels with stable per-model permission keys and one policy per model (VER-05).
  - Disabling Shield's super-admin and panel-user shortcuts (VER-17); no `super_admin` role is created or seeded.
  - The three base roles and an action that synchronizes the base role from `type` inside the same database transaction as the `type` write; used by every flow that sets or changes `type`.
  - The rule that additional roles are only assignable within the role's own panel and are inert for a user of another `type`.
  - Custom permission names for the source-listed high-risk operations (approval, publication, exports, backup download), defined as keys only; their enforcement belongs to the issues that build those operations.
  - Permission-cache reset after commit of any role or permission change, using the Redis store S0-T04 configured.
- **Explicitly excluded:**
  - Admin role-management and user-management UI (S1-T13).
  - Super-admin `Gate::before` and the CLI (S1-T03).
  - Panel admission (S1-T04) and base resources (S1-T05).
  - Domain policies for later models (each domain owner writes its own policy using the key convention).
  - Session revocation (S1-T06 mechanism; OQ-46).
- **Preserved behaviour:** `users` schema and guarding from S1-T01; Redis separation from S0-T04.
- **Expected deliverables:** installed and accepted packages with register evidence; migrations; configuration; base-role seeding for the three base roles; the synchronization action; key-convention documentation; tests.
- **Authorized documentation changes:** determined by the scope freeze; expected: register entries in [dependencies-and-compatibility.md](../../development/dependencies-and-compatibility.md) and the key convention where the scope freeze names it.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Exactly one permission foundation exists: `spatie/laravel-permission` with Shield, accepted under the acceptance procedure; no second role or permission system is introduced | [SPEC][spec] L346; [DEP §6](../../development/dependencies-and-compatibility.md#6-acceptance-procedure) |
| FR-02 | The upstream permission migrations are reviewed against the dictionary before they run; conflicts are reported rather than edited away | [DM §7.1](../../architecture/data-model.md#71-roles-and-permissions); VER-02 |
| FR-03 | Base roles `admin`, `business` and `user` exist; whenever `type` is set or changed, the matching base role is assigned and any other base role removed in the same transaction; if either write fails, neither persists | [SPEC][spec] L124; [IDN §8](../../architecture/identity-and-authorization.md#8-failure-and-concurrency-boundaries) |
| FR-04 | An additional role belongs to one panel; assigning it to a user whose `type` does not match that panel is rejected, and a mismatched role already present grants nothing | [SPEC][spec] L124, L397; [IDN §4.2](../../architecture/identity-and-authorization.md#42-roles-and-permissions) |
| FR-05 | Permission keys are stable per model and shared by Admin, Business and Account panels; generating keys for all three panels produces no conflicting policies | [SPEC][spec] L71, L124; VER-05 |
| FR-06 | Shield's super-admin and panel-user shortcuts are disabled, and no `super_admin` role exists or can be created through configuration or seeding | [SPEC][spec] L124, L126; VER-17 |
| FR-07 | After commit of any role or permission change, the Redis permission cache is reset; a failed reset is observable and retried, and authorization never relies on stale cached grants | [SPEC][spec] L295; [IDN §8](../../architecture/identity-and-authorization.md#8-failure-and-concurrency-boundaries) |
| FR-08 | No input from registration or any untrusted request can assign or remove a role; role changes occur only through actions that later issues authorize | [SPEC][spec] L136 |
| FR-09 | Custom permission keys exist for approval, publication, exports and backup download as names only; no enforcement is claimed here | [SPEC][spec] L124 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Created here (package-owned):** the spatie/laravel-permission tables per the upstream migration, after VER-02 review. No application column is added to `users`.
- **Consumed:** `users` (S1-T01).
- **Unresolved physical representations:** none owned.
- **Ordering:** after the `users` migration; before any issue that assigns roles (S1-T03, S1-T06, S1-T11, S1-T13).

### Models and casts

The `User` model gains the package's role trait. No role or permission model is extended unless installed-source review shows it is required.

### Relationships

User ↔ roles and permissions through the package's pivot tables.

### Constraints and indexes

As provided by the upstream migrations; reviewed, not altered without a decision.

### Services and actions

- **Base-role synchronization action** — actor: the calling flow (registration, admin type change, seeding); input: user and target `type`; validation: `type` in the CHECK domain; transaction: the `type` write and base-role change commit together; failure: full rollback.
- **Additional-role assignment guard** — rejects a role whose panel differs from the user's `type`; used by S1-T13.
- **Permission-cache reset** — after commit; failure logged and retried.

### Authorization and ownership

Effective panel derives from `type` only. Roles never elevate across panels. Hard privacy boundaries are left to services (no Gate hook bypass). No `Gate::before` is added here (S1-T03).

### Filament resources and UI behaviour

Shield is configured for three panels; no Roles or Users resource is exposed by this issue (S1-T13 exposes Roles). Exact Shield configuration keys are verified against installed source, never assumed.

### Events and jobs

No domain events. Permission-cache reset runs after commit (synchronously or as a job, per installed package behaviour); it is idempotent.

### External integrations

Not applicable — no external service.

### Cache and consistency

Permission cache lives in the Redis store separated by S0-T04; it is reset after role changes; a stale cache must never grant a permission the database no longer grants (tests prove the reset).

### Privacy and security

Role-drift and cross-panel elevation are the principal abuse risks; shortcut disabling and the panel-scoped role guard address them. No permission data is exposed to MCP (later S5-T08 boundary).

### Accessibility

Not applicable — no user interface.

### Localization and formatting

Not applicable — role and permission keys are internal identifiers; display labels belong to S1-T13.

## Ordered implementation tasks

1. Confirm prerequisites integrated and the operator's PostgreSQL and Redis verification environment available for the manual checks.
2. Resolve and accept the two packages; record register evidence (FR-01).
3. Review the upstream migrations and run them on the SQLite in-memory test database, driver-guarding any PostgreSQL-only DDL (FR-02).
4. Configure Shield for three panels with stable keys; disable shortcuts; confirm no `super_admin` role (FR-05, FR-06).
5. Create the base roles and the synchronization action (FR-03, FR-08).
6. Implement the panel-scoped additional-role guard (FR-04).
7. Implement after-commit cache reset (FR-07) and the custom permission keys (FR-09).
8. Add PostgreSQL, Redis, authorization and configuration tests; run documentation checks.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The two packages are resolved to stable versions and accepted with audit and licence evidence; no other role or permission package exists in `composer.json` | Dependency acceptance review | Register entries, `composer audit` output, require list | FR-01; VER-01 |
| AC-02 | The upstream migration list is reviewed and the created tables match the reviewed migration | Automated (PHP 8.3, SQLite in-memory): migration review; schema listing. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and inspect the definitions (`\d+`, `pg_constraint`, `pg_indexes`); expected: every column, nullability, default, CHECK, FK and index matches data-model.md (and each application-owned identity column matches the OQ-55h decision record where the criterion names it); evidence: redacted schema listing | Review notes; redacted table listing; operator-recorded redacted schema listing | FR-02; VER-02 |
| AC-03 | Changing a user's `type` from `user` to `business` leaves exactly the `business` base role; forcing the role write to fail rolls back the `type` change as well | Automated (PHP 8.3, SQLite in-memory): domain workflow test with an injected failure. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the action with the documented failure injection enabled, then without it; expected: with the injection every listed table is unchanged; without it every listed row commits together; evidence: before/after row counts per table | Test output showing both outcomes; operator-recorded before/after row counts per table | FR-03 |
| AC-04 | Assigning a Business-panel role to a `user`-type user is rejected; a mismatched role inserted directly into the pivot grants no Admin or Business permission | Authorization test | Test output | FR-04 |
| AC-05 | Generating permissions for the three panels yields one key set per model with no conflicting policy files | Configuration and generation check | Key listing per panel; policy file listing | FR-05; VER-05 |
| AC-06 | The shortcuts are disabled in effective configuration, and a search of roles after seeding and generation finds no `super_admin` role | Configuration review; database query in the test | Configuration excerpt; empty role query result | FR-06; VER-17 |
| AC-07 | After revoking a permission from a role, a subsequent authorization check for an affected user is denied without waiting for cache expiry; a simulated reset failure is logged and the check still reflects the database | Automated (PHP 8.3, SQLite in-memory): test with in-process drivers and a failing-store fake. Manual (Redis), operator, isolated verification environment after cherry-pick: with the Redis cache store warm, perform the change and immediately repeat the authorization check or read; expected: the result reflects the database without waiting for cache expiry; evidence: response log and cache-key listing | Test output; log excerpt; operator-recorded response log and cache-key listing | FR-07 |
| AC-08 | A request or registration payload containing role names or IDs does not change the user's roles | Feature test with forged role fields against a test-only endpoint or the creating action | Test output | FR-08 |
| AC-09 | The custom permission keys exist and are not granted to any role by default | Database query in test | Key listing and role grants | FR-09 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Panel-to-type mapping for the additional-role guard (AC-04) |
| Architecture tests | yes | No code outside the synchronization action writes base roles; no `Gate::before` added here |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Forged role input is ignored (AC-08) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Upstream tables, transactional role sync and rollback (AC-02, AC-03, AC-09) |
| Manual Redis verification (operator, after cherry-pick) | yes | Permission-cache reset and stale-cache denial on real Redis by the operator (AC-07). Automated tests use the in-process drivers, with failing fakes for fail-closed paths |
| Filament / Livewire | no | No resource is exposed; Shield key generation is checked by configuration tests (AC-05) |
| Concurrency | yes | Concurrent type changes for the same user end with one consistent base role. Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | no | No external service |
| Authorized sandbox | no | No provider |
| Other manual verification | yes | Configuration review for shortcut disabling (AC-06) |
| Accessibility | no | No user interface |
| Dependency acceptance | yes | VER-01, VER-02 for both packages (AC-01, AC-02) |
| Filament Blueprint | not required | No resource, page, schema, table or action is created; Shield is configured, not used to build UI. Blueprint planning applies to S1-T13's Roles and Users resources |
| Security audit | required | High-risk authorization foundation: audit the three panels' permission configuration, shortcut disabling, absence of a `super_admin` role and role/type drift handling after implementation. If the audit cannot run, an explicitly approved alternative (P-D25) is required before acceptance. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| VER-05, VER-17 | — | S1-T02 | Verified with installed Shield; no reliance on documentation memory |
| RISK-01 | — | — | Early foundation; no temporary role mechanism |
| OQ-46 (related; S1-T06) | B | Ready: S1-T06 (first affected; establishes the mechanism) | Session revocation is not implemented here; fail-closed authorization does not rely on it |

Remaining assumptions: None. This issue has no direct Class B decision; this specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Package migrations after `users`; base-role seeding after migrations |
| Additive changes | New package tables only |
| Backfills | Any existing user rows (only test or bootstrap users at this stage) receive their base role from `type` in the same deployment step |
| Data integrity | Base role and `type` always agree; checked after deployment |
| Environment and configuration | Shield configuration committed; permission-cache store from S0-T04 |
| Cache and configuration refresh | Reset the permission cache and refresh cached configuration after deployment |
| Workers and scheduler | Workers restarted if they cache permission configuration |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Roll back configuration with the code; package tables are not dropped once roles are in use — forward fix instead |
| Manual operational verification | Confirm shortcut disabling and the absence of a `super_admin` role in the target environment |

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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [identity-and-authorization.md §4.2](../../architecture/identity-and-authorization.md#42-roles-and-permissions); [data-model.md §7.1](../../architecture/data-model.md#71-roles-and-permissions); [filament-panels-and-resources.md](../../architecture/filament-panels-and-resources.md) |
| Stage plan | [stage-1-identity.md](../../plans/stage-1-identity.md) |
| Related issues | [S1-T01](S1-T01-user-identity.md) (users), [S0-T04](../stage-0/S0-T04-redis-separation-and-queue-topology.md) (Redis cache store), [S0-T05](../stage-0/S0-T05-filament-and-frontend-toolchain.md) (Filament); [S1-T03](S1-T03-super-admin-authority.md), [S1-T04](S1-T04-panel-providers-and-admission.md), [S1-T05](S1-T05-base-resources-and-shared-builders.md), [S1-T06](S1-T06-core-authentication-and-abuse-protection.md), [S1-T11](S1-T11-business-registration-and-pending-admission.md), [S1-T13](S1-T13-admin-user-and-role-management.md), [S1-T17](S1-T17-business-and-category-foundation.md) (consumers) |
| Related specifications | [S0-T04](../stage-0/S0-T04-redis-separation-and-queue-topology.md), [S0-T05](../stage-0/S0-T05-filament-and-frontend-toolchain.md); [`docs/issues/stage-1/S1-T01-user-identity.md`](S1-T01-user-identity.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | [dependencies-and-compatibility.md](../../development/dependencies-and-compatibility.md) register entries, as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
