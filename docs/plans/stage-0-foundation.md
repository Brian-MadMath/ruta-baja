# Stage 0 — Foundation

> **Status: approved stage plan.** Nothing in this stage is implemented or verified. Every issue links its written specification; no issue is Ready.

Navigation: [Roadmap](README.md) · [Issue index](../issues/README.md) · [Documentation index](../README.md) · [Stage 1 — Identity and Authorization](stage-1-identity.md) →

## 1. Identity and objective

Stage 0 establishes the target Laravel/PHP foundation, PostgreSQL and Redis requirements, the Filament/frontend toolchain, the quality and test harness, development tooling and CI. It delivers **no domain schema, panel or feature**. 8 mandatory issues.

## 2. Sources and decisions

[SPEC][spec] §1 L29–35, §17 L338–380, §18 L386; [overview.md](../architecture/overview.md), [infrastructure-and-integrations.md](../architecture/infrastructure-and-integrations.md), [local-environment.md](../development/local-environment.md), [dependencies-and-compatibility.md](../development/dependencies-and-compatibility.md), [testing-and-quality-gates.md](../development/testing-and-quality-gates.md). Decisions: P-D5 (PostgreSQL and Redis only), P-D9, P-D25 and A-06 (Blueprint expected; alternatives need approval), PRE-001 (TPL C3–C7).

## 3. Delivered capabilities and exclusions

Delivered: compatibility register and foundation-only package resolution; skeleton and lockfile; PostgreSQL baseline with PostGIS, pgvector and unaccent; Redis separation and queue topology; Filament 5 and frontend build; Pest, Larastan, Pint, architecture tests and the PHP 8.3 / SQLite in-memory test harness with in-process drivers; Boost and Blueprint tooling; automated CI on the same harness (P-D49).

Excluded: domain tables, panels, authentication, feature packages beyond the foundation, deployment pipeline, production supervisor, scheduler. Stage 0 never declares all feature packages accepted. SQLite in-memory is used only as the agent and CI test database, never as a production, staging or development database; agents never connect to PostgreSQL or Redis (P-D49).

## 4. Entry conditions

`STAGE-0-ENTRY` requires `PRE-003-ACCEPTED`: the complete PRE-003 documentation task accepted, the documentation baseline integrated into the authorized base, and operator authorization ([README §6](README.md#6-stage-entry-and-stage-exit-semantics)). No Stage 0 issue needs to be Ready before entry.

## 5. Issue inventory

Generated from the [canonical graph](README.md#8-canonical-issue-graph) and the [register index](../decisions/open-questions-and-risks.md#4-issue-to-question-index-direct-blockers). "Readiness blockers" lists direct Class B questions only.

<!-- inventory:start -->
| ID | Title | Class | Type | Risk | Canonical path | Prerequisites | Readiness blockers | Not readiness blockers | Repository issue |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| S0-T01 | Dependency compatibility register | M | investigation | Standard | [`docs/issues/stage-0/S0-T01-dependency-compatibility-register.md`](../issues/stage-0/S0-T01-dependency-compatibility-register.md) | — | — | — | Unassigned |
| S0-T02 | Laravel application skeleton | M | chore | Standard | [`docs/issues/stage-0/S0-T02-laravel-application-skeleton.md`](../issues/stage-0/S0-T02-laravel-application-skeleton.md) | S0-T01 | OQ-53 | — | Unassigned |
| S0-T03 | PostgreSQL baseline and extensions | M | chore | Standard | [`docs/issues/stage-0/S0-T03-postgresql-baseline-and-extensions.md`](../issues/stage-0/S0-T03-postgresql-baseline-and-extensions.md) | S0-T02 | OQ-01 | — | Unassigned |
| S0-T04 | Redis separation and queue topology | M | chore | High-risk | [`docs/issues/stage-0/S0-T04-redis-separation-and-queue-topology.md`](../issues/stage-0/S0-T04-redis-separation-and-queue-topology.md) | S0-T02 | OQ-02, OQ-31, OQ-53 | — | Unassigned |
| S0-T05 | Filament and frontend toolchain | M | chore | Standard | [`docs/issues/stage-0/S0-T05-filament-and-frontend-toolchain.md`](../issues/stage-0/S0-T05-filament-and-frontend-toolchain.md) | S0-T02 | — | — | Unassigned |
| S0-T06 | Quality tooling and test harness | M | chore | Standard | [`docs/issues/stage-0/S0-T06-quality-tooling-and-test-harness.md`](../issues/stage-0/S0-T06-quality-tooling-and-test-harness.md) | S0-T02, S0-T03, S0-T04, S0-T05 | — | — | Unassigned |
| S0-T07 | Boost and Blueprint tooling | M | chore | Standard | [`docs/issues/stage-0/S0-T07-boost-and-blueprint-tooling.md`](../issues/stage-0/S0-T07-boost-and-blueprint-tooling.md) | S0-T02, S0-T05 | OQ-04 | — | Unassigned |
| S0-T08 | Continuous integration | M | chore | Standard | [`docs/issues/stage-0/S0-T08-continuous-integration.md`](../issues/stage-0/S0-T08-continuous-integration.md) | S0-T06 | OQ-03 | — | Unassigned |
<!-- inventory:end -->

## 6. Responsibilities

| Issue | Responsibility boundary |
| --- | --- |
| S0-T01 | Establishes the live compatibility register from the planned manifest and resolves **only the foundation** (framework, Filament, Livewire, Tailwind, quality tooling) in a disposable project with PHP 8.3 (P-D49); never forces dev-branch compatibility. Feature packages are accepted later by their owners. Blueprint licensing does not block unrelated foundation work |
| S0-T02 | Laravel skeleton, initial lockfile, approved directory structure, non-secret environment template, default-migration ownership (OQ-53) and strict model mode. No domain schema or panel |
| S0-T03 | PostgreSQL baseline: version (OQ-01), PostGIS, pgvector (`vector`), unaccent and `NULLS NOT DISTINCT` support, as production configuration and driver-guarded extension migrations; verified by the operator's manual (PostgreSQL) checks. No agent PostgreSQL contact (P-D49) |
| S0-T04 | Redis separation for cache, queue, session and permission cache; queue topology (`default`, `webhooks`, `media`, `ai`, `maintenance`); client (OQ-02) and failed-job persistence (OQ-31). Verified by configuration tests with in-process drivers and the operator's manual (Redis) checks; no agent Redis contact (P-D49). No supervisor or scheduler |
| S0-T05 | Filament 5, the Livewire version it resolves, Tailwind CSS 4 and the frontend build. No panel implementation |
| S0-T06 | Pest, Larastan, Pint, architecture tests and the PHP 8.3 / SQLite in-memory harness with in-process drivers, effective-configuration preflight, the driver-based skip mechanism for PostgreSQL-specific tests, and the manual PostgreSQL and Redis check lists for S0-T03 and S0-T04 (P-D49) |
| S0-T07 | Boost and Blueprint tooling, licensing and installed-contract strategy (OQ-04). Blueprint availability is never assumed |
| S0-T08 | CI platform (OQ-03) running Pint, static analysis, Pest on PHP 8.3 with SQLite in-memory and in-process drivers, and the applicable dependency audit; CI never contacts PostgreSQL or Redis (P-D49). No deployment pipeline |

## 7. Dependency-aware execution order

Waves derived from the graph: an issue's in-stage prerequisites all sit in earlier waves. Issues in the same wave may run in parallel only if separately authorized and their changes do not overlap; planning-ID order is not execution order.

<!-- waves:start -->
| Wave | Issues (in-stage prerequisites satisfied by earlier waves) |
| --- | --- |
| 1 | S0-T01 |
| 2 | S0-T02 |
| 3 | S0-T03, S0-T04, S0-T05 |
| 4 | S0-T06, S0-T07 |
| 5 | S0-T08 |
<!-- waves:end -->

Key sequencing: S0-T01 precedes the skeleton; the skeleton precedes the service and frontend foundations; S0-T03, S0-T04 and S0-T05 precede S0-T06; CI needs S0-T06, and S0-T07 does not gate it.

## 8. Conditional rules

None in this stage. Where an affected issue's required Blueprint verification cannot run, an explicitly approved alternative verification workflow is required before its acceptance (P-D25, OQ-04).

## 9. Verification

| Category | Requirement |
| --- | --- |
| Environments | Automated: PHP 8.3, SQLite in-memory and in-process drivers in the task worktree and in CI (TPL C7, P-D49); a disposable project for resolution. Manual: the operator's PostgreSQL and Redis verification environment after cherry-picking |
| Deferred verification | VER-01 (S0-T01), VER-03 and VER-13 (S0-T03), VER-04 (S0-T06, S0-T08), VER-06 (S0-T05), VER-02 for any package migration |
| Documentation-only checks | Not applicable — Stage 0 produces application foundations |

## 10. Handoff to Stage 1

Stage 1 relies on: the skeleton and lockfile; PostgreSQL extensions verified by the operator; Redis separation; the Filament/Livewire toolchain; the PHP 8.3 / SQLite in-memory test harness; CI. Feature-package acceptance remains with the Stage 1+ owners.

## 11. Exit criteria

- All eight issues accepted and integrated.
- Foundation dependency evidence recorded in the compatibility register.
- Baseline automated tests passing on PHP 8.3 with SQLite in-memory and in-process drivers.
- PostgreSQL extensions and Redis separation verified by the operator's manual (PostgreSQL) and manual (Redis) checks.
- Actual frontend build.
- CI evidence.
- Any licensed-tool verification limitation handled by an explicit decision.
- SQLite used only as the in-memory test database; no agent or CI connection to PostgreSQL or Redis.

## 12. Deployment and activation boundary

No deployment. Stage 0 creates the repository foundation only.

## 13. Risks and limitations

RISK-02 (Blueprint licensing), RISK-07. Versions and the CI platform are open (OQ-01…OQ-04, OQ-31, OQ-53).

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
