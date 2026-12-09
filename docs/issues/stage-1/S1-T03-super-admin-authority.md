# S1-T03 — Super admin authority

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S1-T03 |
| Title | Super admin authority |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-1/S1-T03-super-admin-authority.md` |
| Stage or milestone | Stage 1 — [Identity](../../plans/stage-1-identity.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (policy grants through the authorization hook apply to admin-type users only). Business and Account are affected only negatively: a super-admin flag on a non-admin user grants nothing there |
| Affected application areas and layers | Authorization bootstrap (the source-defined `Gate::before` hook), the `app:super-admin` console command, the activity-log write for grant/revoke (via S1-T14), authorization and console tests |

## Objective and context

- **Desired outcome:** `users.is_super_admin` is the sole super-admin authority. Policy permissions are granted through `Gate::before` only to active, admin-type super admins; panel admission, protected fields and non-bypassable invariants are never bypassed by it. Grant and revoke are possible only through the audited `app:super-admin {email} [--revoke]` command (or separately audited database maintenance), each writing an activity entry in the same transaction.
- **Relevant existing architecture:** [identity-and-authorization.md §4.4](../../architecture/identity-and-authorization.md#44-super-admin-authority), [§4.9](../../architecture/identity-and-authorization.md#49-activity-logging-foundation-amendment), [§4.10](../../architecture/identity-and-authorization.md#410-default-admin-bootstrap), [§7.3](../../architecture/identity-and-authorization.md#73-super-admin-grantrevoke); [data-model.md — users](../../architecture/data-model.md#users).
- **Source authority:** [SPEC][spec] L126 (super admin), L135 (super admin granted separately from the default admin), L206 (explicit activity entries), L308 (no super-admin change through MCP), L397 (flag not writable through UI, API or MCP).
- **Behaviour that must be preserved:** no `super_admin` Shield role (S1-T02); the flag stays guarded against mass assignment (S1-T01); the default-admin seeder (S1-T06) never grants super admin.
- **Applicable approved decisions:** P-D17 (activity logging before the first audited security operation; S1-T03 depends on S1-T14).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T01](S1-T01-user-identity.md), [S1-T02](S1-T02-roles-permissions-and-shield.md), [S1-T14](S1-T14-activity-logging-foundation.md) |
| Own stage entry | STAGE-1-ENTRY (see [roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S1-T13](S1-T13-admin-user-and-role-management.md), [S5-T08](../stage-5/S5-T08-admin-mcp-server.md) |
| Direct Class B decisions | OQ-45 (component: the activity events for super-admin grant and revoke) |
| Resolution points | OQ-45: "Ready: S1-T14 (first affected). If registration requires an activity event, the optional edge S1-T11 → S1-T14 applies" — this issue consumes the catalog entries for its own events and needs them at its own Ready |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-15 is owned by S1-T14 (activity-log privacy); this issue's entries must satisfy it |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | S1-T01, S1-T02 and S1-T14 accepted and integrated; confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated (including S1-T14's OQ-51 and OQ-20a own-log retention) |

A documented dependency is not a satisfied dependency.

**OQ-45 detail.** Invariant: explicit business events only, not every save; append-only. Component for this issue: the catalog entries (names and recorded properties) for super-admin grant and revoke. Required evidence: the approved catalog entry referenced in this issue's scope freeze, then tests showing the entry written with actor and subject. Boundary: no event name or property set is invented; the issue cannot become Ready until the catalog defines these entries.

## Scope

- **Included:**
  - The `Gate::before` hook returning a grant only when the user is admin-type, active (`disabled_at` null) and `is_super_admin` is true; for every other user it defers to normal policies.
  - Separation from panel admission (S1-T04), protected fields and non-bypassable invariants: the hook affects policy permission checks only; the invariants listed in [IDN §4.4](../../architecture/identity-and-authorization.md#44-super-admin-authority) are enforced in services that the hook cannot bypass.
  - The `app:super-admin {email} [--revoke]` command: validates the target exists and is an active admin-type user; sets or clears the flag; writes the activity entry in the same transaction; reports the outcome without printing secrets.
  - Recording the actor for the command (the operator identity available to the console context, as approved at intake) and the subject user.
  - The documented, audited database-maintenance path as a procedure reference only (no tool built).
- **Explicitly excluded:**
  - Any writable UI, API or MCP path for the flag (S1-T13 shows it read-only; S5-T08 never exposes it).
  - Assigning super admin through registration, seeding or the default-admin bootstrap (S1-T06; S7-T05 executes the release grant using this command).
  - Impersonation (S6-T13 evaluation; S6-T17 conditional).
  - Session revocation after grant/revoke beyond what S1-T06's mechanism provides (OQ-46 is S1-T06's and S1-T13's).
- **Preserved behaviour:** S1-T01 mass-assignment guarding; S1-T02's absence of a `super_admin` role; S1-T14's append-only activity log.
- **Expected deliverables:** the hook, the console command, activity entries, tests, and a short operator procedure the scope freeze places in documentation.
- **Authorized documentation changes:** determined by the scope freeze; expected: an operator note in [deployment-and-configuration.md](../../operations/deployment-and-configuration.md) or the release runbook location S7-T05 later finalizes.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | `is_super_admin` is the only super-admin authority; no role, permission or configuration flag grants super-admin behaviour | [SPEC][spec] L126 |
| FR-02 | The `Gate::before` hook grants policy permissions only when the user is `type=admin`, active and `is_super_admin=true`; a disabled admin, a business or traveler user with the flag set, or an admin without the flag receives no blanket grant | [SPEC][spec] L126 |
| FR-03 | The hook does not grant panel admission, does not make protected fields writable, and does not bypass non-bypassable invariants enforced in services | [SPEC][spec] L124, L126; [IDN §4.4](../../architecture/identity-and-authorization.md#44-super-admin-authority) |
| FR-04 | `app:super-admin {email}` grants and `--revoke` revokes the flag only for an existing, active, admin-type user; any other target is rejected with no change | [SPEC][spec] L126; [IDN §7.3](../../architecture/identity-and-authorization.md#73-super-admin-grantrevoke) |
| FR-05 | Each successful grant or revoke writes one activity entry, per the OQ-45 catalog, with actor and subject, in the same transaction as the flag change; if the entry cannot be written, the flag is unchanged | [SPEC][spec] L206; P-D17; OQ-45 |
| FR-06 | Re-running grant on an existing super admin, or revoke on a non-super-admin, leaves the authority unchanged and the command reports the resulting state. Whether such a no-change run writes an activity entry is not defined by the source and is confirmed at intake | [IDN §7.3](../../architecture/identity-and-authorization.md#73-super-admin-grantrevoke) |
| FR-07 | No HTTP route, Filament action, API or MCP tool can change the flag; the only application path is the console command | [SPEC][spec] L126, L308, L397 |
| FR-08 | After a grant or revoke commits, the permission cache is reset so the change takes effect without stale grants | [SPEC][spec] L295 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

Not applicable — no schema change. Consumes `users.is_super_admin` (S1-T01) and the activity-log tables (S1-T14).

### Models and casts

No model change; the flag remains guarded. The command writes the flag through an explicit, authorized assignment path, not mass assignment.

### Relationships

Not applicable.

### Constraints and indexes

Not applicable — no new constraint.

### Services and actions

- **Grant/revoke action** — actor: console operator; input: email (normalized by S1-T01's rule) and mode; validation: user exists, `type=admin`, active; transaction: flag change and activity entry together; post-commit: permission-cache reset; failure: rollback with a non-zero exit status and no partial state.

### Authorization and ownership

`Gate::before` per FR-02; policies remain the canonical per-model rules (S1-T02 keys). Admission stays in S1-T04's panel checks.

### Filament resources and UI behaviour

Not applicable — no UI. S1-T13 displays the flag read-only.

### Events and jobs

No outbox event: super-admin changes are not among the source-defined outbox events. The activity entry is the audit record.

### External integrations

Not applicable.

### Cache and consistency

Permission-cache reset after commit (FR-08); a reset failure is logged and retried and never leaves a revoked super admin with elevated access (authorization re-reads the flag from the database on each request).

### Privacy and security

Principal risks: privilege escalation via flag writes, the hook granting non-admins, and the hook bypassing invariants. Command output never prints passwords or tokens; activity entries contain no IP or user agent (VER-15 boundary).

### Accessibility

Not applicable — console only.

### Localization and formatting

Not applicable — console output is operator-facing; no localized UI.

## Ordered implementation tasks

1. Confirm prerequisites integrated and the OQ-45 catalog entries for grant/revoke approved.
2. Implement the `Gate::before` hook with the active-admin-type condition (FR-01…FR-03).
3. Implement the grant/revoke action and the `app:super-admin` command (FR-04, FR-06).
4. Write the activity entry transactionally and reset the permission cache after commit (FR-05, FR-08).
5. Add tests proving no non-console path changes the flag (FR-07).
6. Document the operator procedure as the scope freeze authorizes.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | An active admin super admin passes a policy check that an ordinary admin fails; a disabled admin super admin, and business and traveler users with the flag set directly in the database, receive no blanket grant | Automated (PHP 8.3, SQLite in-memory): authorization feature tests | Test output per user variant | FR-01, FR-02 |
| AC-02 | A super admin is still refused admission to the Business and Account panels and cannot write `is_super_admin` or `type` through mass assignment; a representative service-level invariant still denies a super admin | Authorization tests (panel admission via S1-T04 once integrated, otherwise the admission contract test available at intake) and model tests | Test output | FR-03 |
| AC-03 | `app:super-admin` on a non-existent email, a business or traveler user, or a disabled admin exits non-zero and changes nothing | Console tests | Exit codes; unchanged database state | FR-04 |
| AC-04 | A successful grant and a successful revoke each create exactly one activity entry with actor and subject and the catalogued event; forcing the activity write to fail leaves the flag unchanged | Console and workflow tests with injected failure | Activity rows; rollback assertion | FR-05; OQ-45 |
| AC-05 | Granting an existing super admin or revoking a non-super-admin leaves `is_super_admin` unchanged and reports the resulting state; activity behaviour matches the intake-confirmed rule | Console test | Exit status, output, flag value, activity count | FR-06 |
| AC-06 | A search of registered routes, Filament actions and MCP tools finds no path that changes `is_super_admin`; a forged request including the field leaves it unchanged | Route and action listing review; feature test with forged payload against S1-T13 surfaces once they exist | Listing; test output | FR-07; L397 |
| AC-07 | After revoke, the former super admin's next authorization check is denied without waiting for cache expiry | Automated (PHP 8.3, SQLite in-memory): test with in-process drivers and a failing-store fake. Manual (Redis), operator, isolated verification environment after cherry-pick: with the Redis cache store warm, perform the change and immediately repeat the authorization check or read; expected: the result reflects the database without waiting for cache expiry; evidence: response log and cache-key listing | Test output; operator-recorded response log and cache-key listing | FR-08 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Hook decision table for user type, active state and flag (AC-01) |
| Architecture tests | yes | No class other than the grant/revoke action assigns `is_super_admin` (AC-06) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Forged flag in request payloads has no effect (AC-06); console command behaviour (AC-03…AC-05) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Transactional flag and activity write with rollback (AC-04) |
| Manual Redis verification (operator, after cherry-pick) | yes | Permission-cache reset after revoke (AC-07). Automated tests use the in-process drivers, with failing fakes for fail-closed paths |
| Filament / Livewire | no | No resource; S1-T13 verifies its read-only display |
| Concurrency | yes | Simultaneous grant and revoke for the same user end in one consistent state with matching activity entries. Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | no | No external service |
| Authorized sandbox | no | No provider |
| Other manual verification | yes | Review of the operator procedure and that the default-admin seeder grants no super admin |
| Accessibility | no | No user interface |
| Dependency acceptance | no | No package is added |
| Filament Blueprint | not required | No Filament resource, page, schema, table or action |
| Security audit | required | High-risk authorization change: audit the `Gate::before` hook, the command and the absence of any UI/API/MCP write path across the three panels after implementation; P-D25 applies if the audit cannot run. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-45 | B | Ready: S1-T14 (first affected) | Grant/revoke events used only as catalogued |
| OQ-46 (related; S1-T06, S1-T13) | B | Ready: S1-T06 (first affected; establishes the mechanism) | Authorization re-reads the flag; no reliance on session invalidation |
| OQ-28 (related; S7-T04) | B | Ready: S7-T04; enforcement verified before release | Production admin hardening is not decided or implied here |
| RISK-01 | — | — | Catalog decision resolved before Ready |

Remaining assumptions: the console context's actor identity is defined at intake. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; this specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Not applicable — no migration |
| Additive changes | New command and authorization hook |
| Backfills | Not applicable — no super admin exists until the command is run |
| Data integrity | Flag and activity entries always agree |
| Environment and configuration | None; the command needs no secret |
| Cache and configuration refresh | Permission cache reset after each grant/revoke; configuration cache refreshed on deployment |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Reverting the code removes the hook and command; existing flags remain stored and inert without the hook; revoke grants before rollback if required |
| Manual operational verification | The first production grant is part of the release bootstrap verified by S7-T05 |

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
| Architecture references | [identity-and-authorization.md §4.4](../../architecture/identity-and-authorization.md#44-super-admin-authority); [ai-search-and-mcp.md](../../architecture/ai-search-and-mcp.md) (MCP never exposes the flag) |
| Stage plan | [stage-1-identity.md](../../plans/stage-1-identity.md) |
| Related issues | [S1-T01](S1-T01-user-identity.md), [S1-T02](S1-T02-roles-permissions-and-shield.md), [S1-T14](S1-T14-activity-logging-foundation.md) (prerequisites); [S1-T13](S1-T13-admin-user-and-role-management.md), [S5-T08](../stage-5/S5-T08-admin-mcp-server.md) (dependents); [S1-T06](S1-T06-core-authentication-and-abuse-protection.md) (default admin, no super admin); [S7-T05](../stage-7/S7-T05-release-bootstrap-and-runbook-finalization.md) (release grant) |
| Related specifications | [`docs/issues/stage-1/S1-T14-activity-logging-foundation.md`](S1-T14-activity-logging-foundation.md); [`docs/issues/stage-1/S1-T13-admin-user-and-role-management.md`](S1-T13-admin-user-and-role-management.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | Operator procedure location fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
