# S0-T08 — Continuous integration

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S0-T08 |
| Title | Continuous integration |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-0/S0-T08-continuous-integration.md` |
| Stage or milestone | Stage 0 — [Foundation](../../plans/stage-0-foundation.md) |
| Task type | chore |
| Risk tier | Standard |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation (this "CI" field refers to conditional implementation, not continuous integration) |
| Affected panels | None |
| Affected application areas and layers | CI pipeline configuration for the platform approved under OQ-03, the PHP 8.3 runtime with `pdo_sqlite`, the SQLite in-memory and in-process-driver test environment, CI secret and variable configuration, the job steps running Pint, Larastan, Pest and the applicable `composer audit` |

## Objective and context

- **Desired outcome:** every change on the repository's integration branches runs a CI pipeline on the approved platform in which each job runs on PHP 8.3 with SQLite in-memory and in-process drivers, runs the S0-T06 effective-configuration preflight, and executes Pint, Larastan, Pest and the applicable `composer audit`; CI never contacts PostgreSQL or Redis (P-D49) and PostgreSQL-specific tests are reported as skipped; the pipeline fails on any failure, never requires licensed Blueprint, keeps CI credentials separate from every other environment, and deploys nothing. Actual CI-run evidence demonstrates this.
- **Relevant existing architecture:** [local-environment.md §5](../../development/local-environment.md#5-environment-separation-and-isolation) (CI isolation row) and [§7](../../development/local-environment.md#7-preflight-before-migrations-or-integration-tests); [testing-and-quality-gates.md §5](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules); [infrastructure-and-integrations.md §3](../../architecture/infrastructure-and-integrations.md#3-runtime-stack-and-dependency-status) (Blueprint does not block CI).
- **Source authority:** [SPEC][spec] §18 L386 (Stage 0 includes CI), §1 L35 (Pest, Larastan, Pint; integration tests on real PostgreSQL — satisfied by the operator's manual checks under P-D49), L380 (`composer audit`); [TPL][tpl] C7 (CI on PHP 8.3 with SQLite in-memory and in-process drivers), C6 (credentials).
- **Behaviour that must be preserved:** the S0-T06 harness contract (preflight fails closed; no weakening of tests; pgsql-only tests skip, never pass falsely); the S0-T03 and S0-T04 production service requirements, verified manually by the operator rather than in CI; the absence of any deployment pipeline in Stage 0.
- **Applicable approved decisions:** P-D5 (PostgreSQL and Redis in production), PRE-001 (TPL C6, C7), A-06 and P-D25 (Blueprint never blocks CI), P-D49 ([decision-traceability.md §9.1](../../decisions/decision-traceability.md#91-updated-decision-gate-guidelines-p-d49)).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S0-T06](S0-T06-quality-tooling-and-test-harness.md) |
| Own stage entry | STAGE-0-ENTRY (see [roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue. S0-T07 is deliberately not a prerequisite |
| Directly blocked issues | None (STAGE-0-EXIT requires this issue) |
| Direct Class B decisions | OQ-03 — CI platform |
| Resolution points | OQ-03: "Ready: S0-T08" ([register §3.1](../../decisions/open-questions-and-risks.md#31-foundation-tooling-and-packages)) |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-04 (automated part: effective configuration proves no CI job reaches Redis; the Redis isolation check stays manual under P-D49); VER-01 (applicable `composer audit` step) |
| Other readiness prerequisites | Operator approval of the CI platform, its account and its secret store; an authorized way for the agent to push a branch or otherwise trigger a CI run is a separate operator action (agents never push) |
| Prerequisite changes present in the authorized base | S0-T06 (and through it S0-T02…S0-T05) must be accepted and present in the actual authorized implementation base; confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while S0-T06 is not accepted and integrated |

**OQ-03 detail.** Invariant (as updated by P-D49): automated CI runs on PHP 8.3 with SQLite in-memory and in-process drivers and never contacts PostgreSQL or Redis; PostgreSQL and Redis behaviour stays an operator manual check. Unresolved component: the CI platform. Required future evidence: the operator's recorded platform decision before Ready, then a real CI run on that platform. Boundary pending the decision: no platform-specific configuration is written and the issue cannot become Ready.

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Pipeline configuration on the OQ-03 platform, triggered on the repository's integration changes as the scope freeze defines.
  - A PHP 8.3 runtime with `pdo_sqlite`; no database or cache service is defined for any job.
  - Job steps: dependency install from the lockfile, the S0-T06 preflight, Pint (check mode), Larastan, Pest (all suites on SQLite in-memory with in-process drivers; pgsql-only tests reported as skipped), and `composer audit` where applicable.
  - CI-scoped credentials and variables, separate from development, staging and production.
  - Failure semantics: any step failure, audit advisory policy breach or preflight failure fails the pipeline.
- **Explicitly excluded:**
  - Deployment, release or production automation of any kind.
  - Installing licensed Blueprint, or any step that fails when Blueprint is absent.
  - Shared or long-lived CI databases or Redis instances.
  - Frontend deployment; a frontend build check may be included only if the scope freeze adds it.
- **Preserved behaviour:** S0-T06 tests and configuration run unmodified; CI never edits committed configuration to force a connection.
- **Expected deliverables:** CI configuration files; documented CI variables (names only, no values); evidence of at least one passing and one deliberately failing pipeline run.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. Expected: CI notes in [testing-and-quality-gates.md](../../development/testing-and-quality-gates.md) or [local-environment.md](../../development/local-environment.md). No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | CI runs on the platform approved under OQ-03; no platform-specific configuration exists before that decision | OQ-03; [SPEC][spec] L386 |
| FR-02 | Each job runs on PHP 8.3 with SQLite in-memory and in-process drivers; no job defines or reaches a PostgreSQL, Redis or other database or cache service, and no credential is shared with any other environment | [TPL][tpl] C7; P-D49; [local-environment.md §5](../../development/local-environment.md#5-environment-separation-and-isolation) |
| FR-03 | Each test job runs the S0-T06 preflight before migrations or tests and fails when it fails | [local-environment.md §7](../../development/local-environment.md#7-preflight-before-migrations-or-integration-tests) |
| FR-04 | The pipeline runs Pint in check mode, Larastan and the full Pest suite, and fails on any non-zero result | [SPEC][spec] L35 |
| FR-05 | The pipeline runs `composer audit` against the committed lockfile and fails or reports according to the policy the scope freeze records; it never ignores an advisory silently | [SPEC][spec] L380; VER-01 |
| FR-06 | CI reports PostgreSQL-specific tests as skipped and never presents a CI pass as PostgreSQL or Redis evidence; the manual (PostgreSQL) and manual (Redis) checks remain the operator's | [TPL][tpl] C7; P-D49 |
| FR-07 | CI secrets and variables are scoped to CI, never reuse development, staging or production credentials, and are never echoed in logs | [TPL][tpl] C6 |
| FR-08 | No step requires `filament/blueprint` or licensed credentials, and the pipeline succeeds with Blueprint absent | OQ-04 invariant; A-06 |
| FR-09 | The pipeline contains no deployment, release or publishing step | [Stage 0 plan §3](../../plans/stage-0-foundation.md#3-delivered-capabilities-and-exclusions) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

CI runs the application's migrations on SQLite in-memory only, after the preflight; the driver guards of S0-T03 and later issues keep PostgreSQL-only DDL out of the SQLite run. CI defines no PostgreSQL service; the production PostgreSQL schema is verified by the operator's manual checks.

### Models and casts

Not applicable — no models are created.

### Relationships

Not applicable.

### Constraints and indexes

Not applicable — CI executes the constraint tests S0-T06 and later issues provide.

### Services and actions

Not applicable — no application services.

### Authorization and ownership

Not applicable at runtime. CI permissions: the pipeline's repository and secret permissions are the minimum the platform requires to run tests; no deployment credential is configured.

### Filament resources and UI behaviour

Not applicable — no Filament surface.

### Events and jobs

Not applicable — queue behaviour is exercised only through the test suite with the synchronous in-process queue driver; no CI job reaches Redis (P-D49).

### External integrations

The CI platform itself (OQ-03) and public package registries for dependency installation. Tests use fakes for every external provider; no real provider credential is configured in CI.

### Cache and consistency

Dependency caches, if used, are keyed on the lockfiles and never shared with non-CI environments; a cache cannot change the resolved versions.

### Privacy and security

- Secret values are masked; logs and artefacts are reviewed so that no connection string, token or credential is printed.
- No CI job defines a database or cache service (P-D49); the SQLite in-memory database ends with the job, and no database dump or persistence file is kept as an artefact.

### Accessibility

Not applicable — no user interface.

### Localization and formatting

Not applicable — no user-facing text.

## Ordered implementation tasks

1. Confirm at intake that OQ-03 is decided and that S0-T06 is integrated.
2. Configure the PHP 8.3 runtime with `pdo_sqlite` and the SQLite in-memory test environment, with no service definitions (FR-02).
3. Configure CI-scoped variables and secrets without values in the repository (FR-07).
4. Add install, preflight, Pint, Larastan, Pest and audit steps with fail-on-error semantics (FR-03, FR-04, FR-05).
5. Confirm the absence of database or cache services, Blueprint and deployment steps, and that pgsql-only tests report as skipped (FR-02, FR-06, FR-08, FR-09).
6. Trigger, through an operator-authorized action, a passing run and a deliberately failing run; collect evidence (FR-01…FR-09).

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | A real pipeline run on the OQ-03 platform completes successfully for the integrated Stage 0 baseline | Operator-authorized CI run, compared with the recorded OQ-03 decision | The OQ-03 decision reference and the platform identity the run reports, shown to match; the actual execution environment the platform reports (runner type and image); the PHP version and the effective SQLite in-memory and in-process-driver configuration from the preflight output; the run identifier, job list, step outcomes and overall workflow result. Nothing is recorded before a real run exists | FR-01, FR-02, FR-04 |
| AC-02 | Each job runs on PHP 8.3 with SQLite in-memory and in-process drivers, and no job defines or contacts a PostgreSQL, Redis or other server | CI configuration review; preflight output in the run log | Configuration excerpt; preflight output | FR-02, FR-03; VER-04 (automated part) |
| AC-03 | A run with the test configuration deliberately pointed at a server database or Redis store fails in the preflight before any connection, migration or test | Deliberately failing CI run on a scratch branch the operator authorizes | Failed run log | FR-03 |
| AC-04 | A deliberately introduced Pint violation (or failing test) fails the pipeline | Deliberately failing CI run | Failed run log | FR-04 |
| AC-05 | The audit step runs against the committed lockfile and its result is visible in the log | Run log inspection | Audit output | FR-05; VER-01 |
| AC-06 | The run log reports the pgsql-only tests as skipped, and no CI output is presented as PostgreSQL or Redis evidence | Run log inspection | Log excerpt showing the skips | FR-06 |
| AC-07 | CI secrets are platform-scoped, distinct from other environments, and masked; no credential appears in logs or artefacts | Secret-configuration review; log review | Variable names list; log excerpt showing masking | FR-07 |
| AC-08 | The pipeline succeeds without `filament/blueprint` installed | Run log and lockfile/CI review | Run evidence; absence of Blueprint steps | FR-08 |
| AC-09 | The pipeline contains no deployment, release or publishing step | Configuration review | Configuration excerpt | FR-09 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | No new application logic; CI runs the existing suites |
| Architecture tests | no | None written here; CI executes S0-T06's suite (AC-01) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | no | None written here; CI executes the suites on that environment and proves the fail-closed preflight (AC-02, AC-03) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | None written here; CI reports them as skipped (AC-06) |
| Manual PostgreSQL verification (operator, after cherry-pick) | no | CI touches no PostgreSQL; the S0-T03 and S0-T06 manual checks are run outside CI |
| Manual Redis verification (operator, after cherry-pick) | no | CI touches no Redis; the S0-T04 and S0-T06 manual checks are run outside CI |
| Filament / Livewire | no | No component exists |
| Concurrency | no | No concurrent behaviour |
| External integration fakes | no | No external integration beyond the CI platform |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | Configuration, secret and log review (AC-07, AC-09); the operator-authorized runs (AC-01, AC-03, AC-04) |
| Accessibility | no | No UI |
| Dependency acceptance | yes | `composer audit` in CI (AC-05) |
| Filament Blueprint | not required | No Filament resource; CI must work without Blueprint (AC-08) |
| Security audit | not required | Standard tier; no authorization, panel access or tenancy surface. Secret handling is verified by AC-07 |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-03 | B | Ready: S0-T08 | No platform-specific configuration before the decision |
| OQ-01 (consumed) | B | Ready: S0-T03 | Not used by CI under P-D49; the PostgreSQL version is verified manually by the operator |
| RISK-02 | — | — | CI never depends on Blueprint |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Migrations run only on the job's SQLite in-memory database |
| Additive changes | CI configuration files only |
| Backfills | Not applicable |
| Data integrity | The in-memory database disappears with the job process |
| Environment and configuration | CI variables are created in the platform's secret store by the operator; only their names are documented |
| Cache and configuration refresh | Dependency caches keyed on lockfiles |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable — no deployment or external side effect |
| Safe rollback boundary | Reverting the commit disables the pipeline; application code is unaffected |
| Manual operational verification | Operator confirms the first CI run on the approved platform |

## Verification evidence

Filled in only when a task authorizes it, with executed results. Allowed outcomes: **Not run**, **Passed**, **Failed**, **Unverified**, **Accepted limitation**. An agent reports a manual part as **manual (PostgreSQL)** or **manual (Redis)** — neither an automated pass nor an automated failure — and the operator later records Passed or Failed for it.

| Criterion | Command or manual procedure | Outcome | Result detail | Evidence reference | Remaining limitation | Limitation decision |
| --- | --- | --- | --- | --- | --- | --- |
| AC-01 | Operator-authorized hosted run on `main` after integration ([TQG §5.8](../../development/testing-and-quality-gates.md#58-continuous-integration-s0-t08) hosted verification procedure) | Not run | **Pending operator verification — hosted CI.** Local evidence only: every `run` step of `.github/workflows/ci.yml` executed in order on PHP 8.3.37 with Composer 2.10.2 from an empty `vendor/` — locked install (169 packages), platform checks, preflight and `composer quality` all exit 0 | S0-T08 implementation report (local run) | No hosted run exists; runner identity, run ID, step outcomes and workflow conclusion unrecorded | Not applicable |
| AC-02 | CI configuration review; preflight output in the run log | Unverified | Configuration review passed: `ubuntu-24.04`, `php-version: '8.3'` with `pdo_sqlite`, step 3 asserts PHP 8.3, no `services`/`container`, step 5 environment is the SQLite `:memory:` and in-process set, steps 7–8 use the committed `phpunit.xml`/fixture configuration. Local preflight step: `1 passed (11 assertions)`, exit 0 | `.github/workflows/ci.yml`; S0-T08 implementation report | Run-log part: **pending operator verification — hosted CI** | Not applicable |
| AC-03 | Deliberately failing run on an operator-authorized scratch branch and pull request | Not run | **Pending operator verification — hosted CI.** Local equivalent: with `phpunit.xml` temporarily set to `DB_CONNECTION=pgsql`, `CACHE_STORE=redis` or `QUEUE_CONNECTION=redis`, the step 7 command exited 1 with `[S0-T06 test preflight] … No test, migration or database operation was run.` (edits reverted) | S0-T08 implementation report | No hosted failed-run log | Not applicable |
| AC-04 | Deliberately failing run | Not run | **Pending operator verification — hosted CI.** Local equivalent: a temporary Pint violation made `composer quality` exit 1 at `lint` after audit, Larastan and Pest passed (file removed) | S0-T08 implementation report | No hosted failed-run log | Not applicable |
| AC-05 | Run log inspection | Not run | **Pending operator verification — hosted CI.** Local: `composer audit --locked` (first gate of `composer quality`) printed `No security vulnerability advisories found.`; policy `abandoned: fail`, `ignore: []` | S0-T08 implementation report | No hosted log | Not applicable |
| AC-06 | Run log inspection | Not run | **Pending operator verification — hosted CI.** Local: `Tests: 4 skipped, 103 passed (727 assertions)`; the four `pgsql`-group tests skip with "PostgreSQL-specific test skipped on driver [sqlite]; manual (PostgreSQL) check". No CI output is presented as PostgreSQL or Redis evidence | S0-T08 implementation report | No hosted log | Not applicable |
| AC-07 | Secret-configuration review; log review | Unverified | The workflow references no secret or variable (no `secrets.` and no `${{ }}` expression); CI variable names list: **none**; `permissions: contents: read`; `persist-credentials: false`. Local run output contained no credential | `.github/workflows/ci.yml`; [TQG §5.8](../../development/testing-and-quality-gates.md#58-continuous-integration-s0-t08) | Repository secret-store settings and hosted log masking: **pending operator verification — hosted CI** | Not applicable |
| AC-08 | Run log and lockfile/CI review | Unverified | `composer.lock` contains no `filament/blueprint`; no private repository, `auth.json` or `COMPOSER_AUTH`; no Blueprint step. Local anonymous `composer install` from the lockfile and `composer quality` succeeded with Blueprint absent | `composer.lock`; S0-T08 implementation report | Hosted run evidence: **pending operator verification — hosted CI** | Not applicable |
| AC-09 | Configuration review | Passed | One job; steps are checkout, PHP setup, runtime assertion, validate, install, platform checks, preflight and `composer quality`; no deployment, release, publishing, artefact or cache step; triggers `pull_request` and `push` to `main` only | `.github/workflows/ci.yml` | None | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [infrastructure-and-integrations.md §3](../../architecture/infrastructure-and-integrations.md#3-runtime-stack-and-dependency-status); [local-environment.md](../../development/local-environment.md); [testing-and-quality-gates.md](../../development/testing-and-quality-gates.md) |
| Stage plan | [stage-0-foundation.md](../../plans/stage-0-foundation.md) |
| Related issues | [S0-T06](S0-T06-quality-tooling-and-test-harness.md) (prerequisite); [S0-T07](S0-T07-boost-and-blueprint-tooling.md) (independent); [S7-T04](../stage-7/S7-T04-dependency-and-production-security-review.md) (release dependency review) |
| Related specifications | [S0-T06](S0-T06-quality-tooling-and-test-harness.md); [S0-T07](S0-T07-boost-and-blueprint-tooling.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | CI notes, as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
