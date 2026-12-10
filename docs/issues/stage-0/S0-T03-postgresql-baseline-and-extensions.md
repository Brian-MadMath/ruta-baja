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

- **Desired outcome:** the application is configured exclusively for PostgreSQL at the version approved under OQ-01; the required extensions PostGIS, pgvector (`vector`) and unaccent are enabled through an authorized, reviewed mechanism; support for `NULLS NOT DISTINCT` unique constraints is confirmed; and the extension migration is driver-guarded so the same migrations also run on the SQLite in-memory agent test database. Under P-D49 the agent never connects to PostgreSQL: the operator runs the non-destructive manual (PostgreSQL) checks after cherry-picking, recording the server version, database identity, connected role, extension versions and permissions. The pgsql-only skip mechanism and the manual check list for this baseline are provided by S0-T06.
- **Relevant existing architecture:** [infrastructure-and-integrations.md §4](../../architecture/infrastructure-and-integrations.md#4-postgresql); [local-environment.md §4](../../development/local-environment.md#4-data-services) and [§7](../../development/local-environment.md#7-preflight-before-migrations-or-integration-tests); [repository-conventions.md §7](../../development/repository-conventions.md#7-database-conventions); [deployment-and-configuration.md §7](../../operations/deployment-and-configuration.md#7-database-and-redis-prerequisites).
- **Source authority:** [SPEC][spec] L30 (PostgreSQL with PostGIS, pgvector, unaccent), L216 and L266 (`NULLS NOT DISTINCT` buckets), L271 (unaccent for full-text normalization), §18 L386 (Stage 0 PostgreSQL baseline); [TPL][tpl] C7.
- **Behaviour that must be preserved:** PostgreSQL is the only production, staging and development relational database; SQLite is used only as the in-memory agent test database and is never a fallback (P-D5, P-D49); no migration or verification runs against an unverified or non-disposable database; PostgreSQL features are used directly in the production schema, with PostgreSQL-only DDL driver-guarded rather than replaced by a portability layer.
- **Applicable approved decisions:** P-D5, PRE-001 (TPL C7), P-D49 (updated Decision Gate guidelines; [decision-traceability.md §9.1](../../decisions/decision-traceability.md#91-updated-decision-gate-guidelines-p-d49)).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S0-T02](S0-T02-laravel-application-skeleton.md) |
| Own stage entry | STAGE-0-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S0-T06](S0-T06-quality-tooling-and-test-harness.md), [S1-T01](../stage-1/S1-T01-user-identity.md), [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md), [S1-T16](../stage-1/S1-T16-domain-value-types-and-model-conventions.md), [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S5-T05](../stage-5/S5-T05-dual-provider-embeddings.md), [S6-T08](../stage-6/S6-T08-health-checks-and-environment-indicator.md) |
| Direct Class B decisions | OQ-01 — PostgreSQL version and confirmation of the required features (PostGIS, pgvector, unaccent, `NULLS NOT DISTINCT`). This issue needs the complete decision |
| Resolution points | OQ-01: "Ready: S0-T03" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-03 (extension support), VER-13 (`NULLS NOT DISTINCT` support — capability confirmation here; constraint behaviour on real buckets is also verified by S4-T08 and S5-T07) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory (P-D49); no PostgreSQL service is needed for Ready. For the manual checks after cherry-pick: the operator's PostgreSQL verification environment at the OQ-01 version, with permissions sufficient to enable the extensions or an authorized provisioning route |
| Prerequisite changes present in the authorized base | S0-T02's skeleton must be accepted and integrated in the authorized base; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while S0-T02 (and through it S0-T01) is not accepted and integrated |

**OQ-01 detail.** Invariant: PostgreSQL only; the required extensions; `NULLS NOT DISTINCT` buckets (register row). Unresolved component: the PostgreSQL version and confirmation that the version provides every required feature. Required future evidence: the recorded decision, then the operator's non-destructive version and extension output (manual (PostgreSQL)). Implementation boundary pending the decision: no PostgreSQL version constraint, CI image or extension version is fixed by this specification.

**Harness boundary.** S0-T06 is **not** a prerequisite. This issue delivers the configuration, the driver-guarded mechanism and the manual check procedure; S0-T06 later adds the pgsql-only skip mechanism and the permanent manual check list for this baseline.

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - The PostgreSQL connection configuration and environment-template variables (no values), as the sole relational connection.
  - The mechanism that enables PostGIS, pgvector (`vector`) and unaccent: a reviewed migration or an explicitly documented provisioning step, whichever the scope freeze selects given the target role's privileges.
  - Confirmation that the approved version supports `NULLS NOT DISTINCT` unique constraints.
  - A driver guard: on SQLite the extension step is a no-op and every later migration that needs PostGIS, `vector` or unaccent guards its PostgreSQL-only DDL; the PostgreSQL branch stays complete.
  - A written, non-destructive manual (PostgreSQL) check procedure for the operator: server version, database name, connected role, installed extension versions, applicable permissions. The agent never runs it.
- **Explicitly excluded:**
  - Any domain table, index or constraint (Stage 1 onward).
  - The test harness, effective-configuration preflight and pgsql-only skip mechanism (S0-T06).
  - Full-text dictionaries, `search_*` columns and triggers (S5-T04); vector indexes and embedding storage (S5-T05); geography columns and query contracts (S1-T16, S2-T01).
  - Redis setup (S0-T04); CI database services (S0-T08).
  - Backup, health checks and hosting (S6-T07, S6-T08, OQ-27).
- **Preserved behaviour:** the S0-T02 production configuration (PostgreSQL default connection; no SQLite outside the test environment) stays intact.
- **Expected deliverables:** connection configuration; the driver-guarded extension-enabling mechanism; the manual check procedure; register entries for VER-03 and the VER-13 capability check, marked manual (PostgreSQL) until the operator records results.
- **Authorized documentation changes:** to be fixed by the scope freeze. Expected: [local-environment.md](../../development/local-environment.md) records the decided PostgreSQL version and the verified extension list.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | PostgreSQL is the only configured relational connection, at the version approved under OQ-01 | [SPEC][spec] L30; P-D5; OQ-01 |
| FR-02 | PostGIS, pgvector (`vector`) and unaccent are enabled on the application database through the authorized mechanism, idempotently (re-running does not fail or duplicate) | [SPEC][spec] L30, L271 |
| FR-03 | The enabling mechanism fails visibly when an extension is unavailable or the role lacks permission; it never silently continues without an extension | [infrastructure-and-integrations.md §4](../../architecture/infrastructure-and-integrations.md#4-postgresql); [deployment-and-configuration.md §6](../../operations/deployment-and-configuration.md#6-activation-sequence) step 1 |
| FR-04 | Support for `NULLS NOT DISTINCT` unique constraints is confirmed on the approved version | [SPEC][spec] L216, L266; VER-13 |
| FR-05 | A documented non-destructive manual (PostgreSQL) check procedure records server version, database identity, connected role, extension versions and permissions before any dependent migration runs on PostgreSQL | [local-environment.md §7](../../development/local-environment.md#7-preflight-before-migrations-or-integration-tests); [TPL][tpl] C7; P-D49 |
| FR-06 | The agent never connects to PostgreSQL; PostgreSQL verification is the operator's manual check in an approved environment, with no destructive operation. The extension step is driver-guarded so migrations run unchanged on SQLite in-memory for agent tests | [TPL][tpl] C7; P-D49 |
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

Not applicable to application schema. The operator's `NULLS NOT DISTINCT` capability check may create a temporary constraint only inside the operator's verification database and leaves no committed schema.

### Services and actions

Not applicable — no domain services.

### Authorization and ownership

Not applicable at runtime. The operator records the verification role's privileges; production role privileges are part of OQ-27 deployment decisions, not decided here.

### Filament resources and UI behaviour

Not applicable — no UI.

### Events and jobs

Not applicable.

### External integrations

None. The agent contacts no database service; the operator's PostgreSQL verification environment is used only for the manual checks.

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

1. Confirm at intake that OQ-01 is decided; run the effective-configuration preflight (PHP 8.3, SQLite in-memory) in the task worktree.
2. Configure the PostgreSQL connection as the only production relational connection (FR-01).
3. Implement the authorized, driver-guarded extension-enabling mechanism (FR-02, FR-03, FR-06) and confirm the migrations run on SQLite in-memory.
4. Write the manual (PostgreSQL) check procedure: preflight, extension listing, idempotent re-run, negative run, `NULLS NOT DISTINCT` check and table listing (FR-04, FR-05).
5. Record the procedure in the register (VER-03, VER-13 capability) and the documentation the scope freeze names; the operator runs it after cherry-picking.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The production configuration has PostgreSQL as the default connection and the server reports the OQ-01-approved version | Automated (PHP 8.3, SQLite in-memory): configuration test of the production connection settings without connecting. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run `SELECT version()` with the production connection settings; expected: the server version is the one OQ-01 approves; evidence: redacted version output | Redacted configuration; operator-recorded version output | FR-01; OQ-01 |
| AC-02 | After the mechanism runs, PostGIS, `vector` and unaccent appear in the database's installed extensions with recorded versions | Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the extension mechanism on an empty verification database and list `pg_extension`; expected: `postgis`, `vector` and `unaccent` are installed, each with its version recorded; evidence: extension listing | Operator-recorded extension listing | FR-02; VER-03 |
| AC-03 | Running the mechanism a second time succeeds without error and without changing extension versions; on SQLite the guarded step is a no-op and the migrations complete | Automated (PHP 8.3, SQLite in-memory): migration run twice on the in-memory database. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the mechanism a second time and list `pg_extension` again; expected: it completes without error and every extension version is unchanged; evidence: second-run output and listing | Test output; operator-recorded second-run listing | FR-02, FR-06 |
| AC-04 | With an extension unavailable or the role lacking permission, the mechanism fails with a visible error and reports which extension | Automated: unit test of the failure path with a fake that reports the missing extension. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the mechanism in a separate verification database lacking one extension, or with a role lacking permission; expected: it fails with a visible error naming the extension; evidence: failure output | Test output; operator-recorded failure output | FR-03 |
| AC-05 | A unique constraint declared `NULLS NOT DISTINCT` rejects a second row whose constrained columns are equal including NULLs | Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: in a rolled-back transaction, create a temporary table with a `NULLS NOT DISTINCT` unique constraint and insert two rows equal including NULLs; expected: the second insert fails with a unique violation (SQLSTATE 23505); evidence: statement output | Operator-recorded statement output | FR-04; VER-13 |
| AC-06 | The manual check procedure records server version, database name, connected role, extension versions and permissions, and runs before any dependent migration on PostgreSQL | Review of the committed procedure; manual (PostgreSQL) record | Procedure; operator's redacted record | FR-05; TPL C7 |
| AC-07 | The agent's run contacted no PostgreSQL, Redis or other database server and used no destructive command outside the SQLite in-memory test database | Review of the agent's command log and effective test configuration | Command log; effective-configuration output | FR-06; P-D49 |
| AC-08 | No domain table exists after the issue's migrations run | Automated (PHP 8.3, SQLite in-memory): table listing after migration. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: after the issue's migrations, list tables (`\dt`); expected: no domain table exists; evidence: redacted table listing | Test output; operator-recorded listing | FR-07 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | No application logic |
| Architecture tests | no | Introduced by S0-T06 |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Configuration test and migration runs on SQLite with the guarded extension step (AC-01, AC-03, AC-08) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | The skip mechanism is S0-T06's; this issue's PostgreSQL behaviour is checked manually |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Version, extension listing, idempotent re-run, negative run, `NULLS NOT DISTINCT` and table listing (AC-01…AC-06, AC-08) |
| Manual Redis verification (operator, after cherry-pick) | no | Redis is S0-T04 |
| Filament / Livewire | no | No UI |
| Concurrency | no | No concurrent behaviour |
| External integration fakes | no | The real PostgreSQL behaviour is what is verified; it is never faked |
| Authorized sandbox | no | Not a provider integration |
| Other manual verification | yes | Review of the check procedure and the agent's command log (AC-06, AC-07) |
| Accessibility | no | No UI |
| Dependency acceptance | no | No Composer package is added; the PHP `pdo_pgsql` extension presence is recorded by the operator's manual check |
| Filament Blueprint | not required | No Filament resource, page, schema, table or action |
| Security audit | not required | Standard tier; no authorization, panel or tenancy surface |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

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
| Manual operational verification | The operator's non-destructive version and extension listing in each target environment before dependent migrations |

## Verification evidence

Filled in only when a task authorizes it, with executed results. Allowed outcomes: **Not run**, **Passed**, **Failed**, **Unverified**, **Accepted limitation**. An agent reports a manual part as **manual (PostgreSQL)** or **manual (Redis)** — neither an automated pass nor an automated failure — and the operator later records Passed or Failed for it.

| Criterion | Command or manual procedure | Outcome | Result detail | Evidence reference | Remaining limitation | Limitation decision |
| --- | --- | --- | --- | --- | --- | --- |
| AC-01 | `PostgresProductionConfigurationTest`; manual `SELECT version()` | Passed (automated part) | Config declares PostgreSQL 18 baseline and sole pgsql/sqlite connections without connecting | `config/postgresql.php`; feature test output in implementation report | **manual (PostgreSQL):** server major version 18 on target environment | Not applicable |
| AC-02 | Manual §1.4–§2.1 (`pg_available_extensions`, `pg_extension`) | manual (PostgreSQL) | Procedure complete CW#1; not executed live | [postgresql-operator-verification.md](../../development/postgresql-operator-verification.md) §1.4, §2.1 | VER-03 operator record pending | Not applicable |
| AC-03 | `PostgreSqlExtensionMigrationTest` (SQLite); manual §3 enabler re-invoke | Passed (automated part) | SQLite double `migrate`; live idempotence via tinker enabler per §3 | Implementation report; procedure §3 | **manual (PostgreSQL):** extversion unchanged after §3 | Not applicable |
| AC-04 | `PostgresExtensionEnablerTest`; manual §4 negative fixtures | Passed (automated part) | Unit failure names extension | `PostgresExtensionEnablerTest`; procedure §4 | **manual (PostgreSQL):** fixture A or B per §4 | Not applicable |
| AC-05 | Manual §5 `CREATE TEMP TABLE` probe in transaction | manual (PostgreSQL) | Procedure updated CW#1; not executed live | [postgresql-operator-verification.md](../../development/postgresql-operator-verification.md) §5 | VER-13 operator record pending | Not applicable |
| AC-06 | Review committed procedure; manual execution record | Passed (procedure review) | CW#1 complete operator procedure | `postgresql-operator-verification.md` | **manual (PostgreSQL):** operator execution evidence | Not applicable |
| AC-07 | Agent command log / effective test config review | Passed | PHP 8.3 SQLite in-memory only; no PostgreSQL/Redis contact | Implementation report | — | — |
| AC-08 | `PostgreSqlExtensionMigrationTest`; manual §2.2 table query | Passed (automated part) | SQLite: `migrations`, `password_reset_tokens`, `users` only | Test output | **manual (PostgreSQL):** §2.2 distinguishes extension-owned relations (e.g. `spatial_ref_sys`) | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [infrastructure-and-integrations.md §4](../../architecture/infrastructure-and-integrations.md#4-postgresql); [data-model.md §3](../../architecture/data-model.md#3-conventions) |
| Stage plan | [stage-0-foundation.md](../../plans/stage-0-foundation.md) |
| Related issues | [S0-T02](S0-T02-laravel-application-skeleton.md) (prerequisite); [S0-T06](S0-T06-quality-tooling-and-test-harness.md) (backfilled integration tests); [S1-T01](../stage-1/S1-T01-user-identity.md), [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md), [S1-T16](../stage-1/S1-T16-domain-value-types-and-model-conventions.md), [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S5-T05](../stage-5/S5-T05-dual-provider-embeddings.md), [S6-T08](../stage-6/S6-T08-health-checks-and-environment-indicator.md) (direct dependents); [S4-T08](../stage-4/S4-T08-anonymous-need-statistics.md), [S5-T07](../stage-5/S5-T07-question-analytics.md) (VER-13 constraint behaviour) |
| Related specifications | [S0-T02](S0-T02-laravel-application-skeleton.md); [`docs/issues/stage-0/S0-T06-quality-tooling-and-test-harness.md`](S0-T06-quality-tooling-and-test-harness.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | [local-environment.md](../../development/local-environment.md), as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
