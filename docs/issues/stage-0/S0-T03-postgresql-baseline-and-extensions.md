# S0-T03 — PostgreSQL baseline and extensions

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S0-T03 |
| Title | PostgreSQL baseline and extensions |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-0/S0-T03-postgresql-baseline-and-extensions.md` |
| Stage or milestone | Stage 0 — [Foundation](../../plans/stage-0-foundation.md) |
| Task type | chore |
| Risk tier | Standard |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None |
| Affected application areas and layers | Database configuration (`config/database.php` PostgreSQL connection), the extension-enabling mechanism (migration or documented provisioning step, fixed at the scope freeze), environment template database variables, the PostgreSQL preflight procedure |

## Objective and context

- **Desired outcome:** the application is configured exclusively for PostgreSQL at the version approved under OQ-01; the required extensions PostGIS, pgvector (`vector`) and unaccent are enabled through an authorized, reviewed mechanism; support for `NULLS NOT DISTINCT` unique constraints is confirmed; and a lightweight, non-destructive verification against an isolated disposable PostgreSQL service records the server version, database identity, connected role, extension versions and permissions. Full integration tests for this baseline are backfilled later by S0-T06.
- **Relevant existing architecture:** [infrastructure-and-integrations.md §4](../../architecture/infrastructure-and-integrations.md#4-postgresql); [local-environment.md §4](../../development/local-environment.md#4-data-services) and [§7](../../development/local-environment.md#7-preflight-before-migrations-or-integration-tests); [repository-conventions.md §7](../../development/repository-conventions.md#7-database-conventions); [deployment-and-configuration.md §7](../../operations/deployment-and-configuration.md#7-database-and-redis-prerequisites).
- **Source authority:** [SPEC][spec] L30 (PostgreSQL with PostGIS, pgvector, unaccent), L216 and L266 (`NULLS NOT DISTINCT` buckets), L271 (unaccent for full-text normalization), §18 L386 (Stage 0 PostgreSQL baseline); [TPL][tpl] C7.
- **Behaviour that must be preserved:** PostgreSQL is the only relational database; SQLite is never a fallback (P-D5); no migration or verification runs against an unverified or non-disposable database; PostgreSQL features are used directly with no portability layer.
- **Applicable approved decisions:** P-D5, PRE-001 (TPL C7).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | S0-T02 |
| Own stage entry | STAGE-0-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | S0-T06, S1-T01, S1-T15, S1-T16, S1-T19, S5-T05, S6-T08 |
| Direct Class B decisions | OQ-01 — PostgreSQL version and confirmation of the required features (PostGIS, pgvector, unaccent, `NULLS NOT DISTINCT`). This issue needs the complete decision |
| Resolution points | OQ-01: "Ready: S0-T03" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-03 (extension support), VER-13 (`NULLS NOT DISTINCT` support — capability confirmation here; constraint behaviour on real buckets is also verified by S4-T08 and S5-T07) |
| Other readiness prerequisites | An explicitly authorized, isolated, disposable PostgreSQL service for this task, with permissions sufficient to enable the extensions or an authorized provisioning route |
| Prerequisite changes present in the authorized base | S0-T02's skeleton must be accepted and integrated in the authorized base; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while S0-T02 (and through it S0-T01) is not accepted and integrated |

**OQ-01 detail.** Invariant: PostgreSQL only; the required extensions; `NULLS NOT DISTINCT` buckets (register row). Unresolved component: the PostgreSQL version and confirmation that the version provides every required feature. Required future evidence: the recorded decision, then non-destructive version and extension output from the isolated service. Implementation boundary pending the decision: no PostgreSQL version constraint, CI image or extension version is fixed by this specification.

**Harness boundary.** S0-T06 is **not** a prerequisite. This issue performs lightweight non-destructive checks; S0-T06 later adds permanent integration tests for this baseline.

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - The PostgreSQL connection configuration and environment-template variables (no values), as the sole relational connection.
  - The mechanism that enables PostGIS, pgvector (`vector`) and unaccent: a reviewed migration or an explicitly documented provisioning step, whichever the scope freeze selects given the target role's privileges.
  - Confirmation that the approved version supports `NULLS NOT DISTINCT` unique constraints.
  - A non-destructive preflight procedure and its executed evidence: server version, database name, connected role, installed extension versions, applicable permissions.
- **Explicitly excluded:**
  - Any domain table, index or constraint (Stage 1 onward).
  - The permanent integration test suite and isolated-service harness (S0-T06).
  - Full-text dictionaries, `search_*` columns and triggers (S5-T04); vector indexes and embedding storage (S5-T05); geography columns and query contracts (S1-T16, S2-T01).
  - Redis setup (S0-T04); CI database services (S0-T08).
  - Backup, health checks and hosting (S6-T07, S6-T08, OQ-27).
- **Preserved behaviour:** the S0-T02 configuration that removed SQLite stays intact.
- **Expected deliverables:** connection configuration; the extension-enabling mechanism; the preflight procedure; executed preflight evidence; register entries for VER-03 and the VER-13 capability check.
- **Authorized documentation changes:** to be fixed by the scope freeze. Expected: [local-environment.md](../../development/local-environment.md) records the decided PostgreSQL version and the verified extension list.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | PostgreSQL is the only configured relational connection, at the version approved under OQ-01 | [SPEC][spec] L30; P-D5; OQ-01 |
| FR-02 | PostGIS, pgvector (`vector`) and unaccent are enabled on the application database through the authorized mechanism, idempotently (re-running does not fail or duplicate) | [SPEC][spec] L30, L271 |
| FR-03 | The enabling mechanism fails visibly when an extension is unavailable or the role lacks permission; it never silently continues without an extension | [infrastructure-and-integrations.md §4](../../architecture/infrastructure-and-integrations.md#4-postgresql); [deployment-and-configuration.md §6](../../operations/deployment-and-configuration.md#6-activation-sequence) step 1 |
| FR-04 | Support for `NULLS NOT DISTINCT` unique constraints is confirmed on the approved version | [SPEC][spec] L216, L266; VER-13 |
| FR-05 | A non-destructive preflight records server version, database identity, connected role, extension versions and permissions before any migration or service-dependent check | [local-environment.md §7](../../development/local-environment.md#7-preflight-before-migrations-or-integration-tests); [TPL][tpl] C7 items 8–10 |
| FR-06 | Verification runs only against an explicitly authorized, isolated, disposable PostgreSQL service; no destructive operation is used | [TPL][tpl] C7 items 4, 12 |
| FR-07 | No domain schema is created by this issue | Stage plan §6 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- Creates no table. If the scope freeze selects a migration for extensions, it contains only extension statements guarded against re-creation, and its down path is reviewed: dropping an extension that later schema depends on is destructive, so the rollback note states that the down path is not run once dependent schema exists.
- Extension creation may require elevated privileges; if the application role cannot create extensions, the scope freeze records the provisioning step as a deployment prerequisite instead.

### Models and casts

Not applicable — no models.

### Relationships

Not applicable — no models.

### Constraints and indexes

Not applicable to application schema. The `NULLS NOT DISTINCT` capability check may create a temporary constraint only inside the disposable verification database and leaves no committed schema.

### Services and actions

Not applicable — no domain services.

### Authorization and ownership

Not applicable at runtime. The verification role's privileges are recorded; production role privileges are part of OQ-27 deployment decisions, not decided here.

### Filament resources and UI behaviour

Not applicable — no UI.

### Events and jobs

Not applicable.

### External integrations

None beyond the authorized disposable PostgreSQL service.

### Cache and consistency

Not applicable.

### Privacy and security

- Connection details (host, port, user, password, database) are environment values only and are redacted in every report.
- The application role is not granted superuser privileges merely to create extensions; any privileged step is a separate provisioning action.

### Accessibility

Not applicable — no user interface.

### Localization and formatting

Not applicable at this issue. unaccent is enabled here; its use in full-text normalization is S5-T04's.

## Ordered implementation tasks

1. Confirm at intake that OQ-01 is decided and an isolated disposable PostgreSQL service is authorized.
2. Run the non-destructive preflight and record identity, version and permissions (FR-05, FR-06).
3. Configure the PostgreSQL connection as the only relational connection (FR-01).
4. Implement the authorized extension-enabling mechanism (FR-02, FR-03).
5. Enable the extensions on the disposable database and record their versions; confirm `NULLS NOT DISTINCT` support (FR-04).
6. Record the evidence in the register (VER-03, VER-13 capability) and the documentation the scope freeze names.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Effective configuration shows PostgreSQL as the default connection and the server reports the OQ-01-approved version | Configuration inspection; non-destructive version query on the isolated service | Redacted configuration; version output | FR-01; OQ-01 |
| AC-02 | After the mechanism runs, PostGIS, `vector` and unaccent appear in the database's installed extensions with recorded versions | Non-destructive extension listing | Extension listing output | FR-02; VER-03 |
| AC-03 | Running the mechanism a second time succeeds without error and without changing extension versions | Repeat run on the disposable database | Second-run output; unchanged listing | FR-02 |
| AC-04 | With an extension unavailable or the role lacking permission (simulated in a disposable database), the mechanism fails with a visible error and reports which extension | Negative run in a separate disposable database or role | Failure output | FR-03 |
| AC-05 | A unique constraint declared `NULLS NOT DISTINCT` rejects a second row whose constrained columns are equal including NULLs | Temporary constraint test in the disposable database | Statement output showing the rejection | FR-04; VER-13 |
| AC-06 | The preflight record contains server version, database name, connected role, extension versions and permissions, and was produced before any migration | Review of the preflight record and command order | Preflight record (redacted) | FR-05; TPL C7 |
| AC-07 | Evidence shows the service was task-owned and disposable, and no destructive command (`migrate:fresh`, `db:wipe`, `DROP DATABASE`) was used against any other service | Review of commands and environment authorization | Command log; environment authorization reference | FR-06 |
| AC-08 | No domain table exists after the issue's migrations run | Table listing on the disposable database | Listing showing only framework/extension objects | FR-07 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | No application logic |
| Architecture tests | no | Introduced by S0-T06 |
| Feature tests | no | No HTTP surface |
| PostgreSQL integration | yes | Lightweight non-destructive checks on an isolated, disposable service verified per C7: proves version, extension availability and `NULLS NOT DISTINCT` support (AC-01…AC-08). Permanent integration tests are backfilled by S0-T06 |
| Redis integration | no | Redis is S0-T04 |
| Filament / Livewire | no | No UI |
| Concurrency | no | No concurrent behaviour |
| External integration fakes | no | The real PostgreSQL behaviour is what is verified; it is never faked |
| Authorized sandbox | no | Not a provider integration |
| Manual verification | yes | Review of the preflight record and environment authorization (AC-06, AC-07) |
| Accessibility | no | No UI |
| Dependency acceptance | no | No Composer package is added; the PHP `pdo_pgsql` extension presence is recorded in the preflight |
| Filament Blueprint | not required | No Filament resource, page, schema, table or action |
| Security audit | not required | Standard tier; no authorization, panel or tenancy surface |

PostgreSQL and Redis verification requires evidence from verified, isolated, disposable services ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-01 | B | Ready: S0-T03 | No version or extension version is fixed before the decision |
| OQ-27 (related; not a blocker of this issue) | B | Ready: S6-T03 (first affected) | Production provisioning of privileged extension creation is not decided here |
| RISK-07 | — | — | Evidence recorded per check |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | The extension step runs before every migration that depends on PostGIS, `vector` or unaccent (Stage 1 onward) |
| Additive changes | Enabling extensions is additive |
| Backfills | Not applicable |
| Data integrity | Not applicable — no data |
| Environment and configuration | Each environment's PostgreSQL service must offer the approved version and extensions; verified before dependent code runs ([activation step 1](../../operations/deployment-and-configuration.md#6-activation-sequence)) |
| Cache and configuration refresh | Configuration cache refreshed after connection changes |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Code rollback leaves extensions installed; dropping an extension is destructive once dependent schema exists and is never a default rollback step |
| Manual operational verification | Non-destructive version and extension listing in each target environment before dependent migrations |

## Verification evidence

Filled in only when a task authorizes it, with executed results. Allowed outcomes: **Not run**, **Passed**, **Failed**, **Unverified**, **Accepted limitation**.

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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [infrastructure-and-integrations.md §4](../../architecture/infrastructure-and-integrations.md#4-postgresql); [data-model.md §3](../../architecture/data-model.md#3-conventions) |
| Stage plan | [stage-0-foundation.md](../../plans/stage-0-foundation.md) |
| Related issues | S0-T02 (prerequisite); S0-T06 (backfilled integration tests); S1-T01, S1-T15, S1-T16, S1-T19, S5-T05, S6-T08 (direct dependents); S4-T08, S5-T07 (VER-13 constraint behaviour) |
| Related specifications | [S0-T02](S0-T02-laravel-application-skeleton.md); `docs/issues/stage-0/S0-T06-quality-tooling-and-test-harness.md`; [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | [local-environment.md](../../development/local-environment.md), as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template-filament5-boost.md>
