# S0-T01 — Dependency compatibility register

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S0-T01 |
| Title | Dependency compatibility register |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-0/S0-T01-dependency-compatibility-register.md` |
| Stage or milestone | Stage 0 — [Foundation](../../plans/stage-0-foundation.md) |
| Task type | investigation |
| Risk tier | Standard |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None. No panel exists or is created; the register governs the packages later panels depend on |
| Affected application areas and layers | Dependency management (`composer.json` constraints and `composer.lock` evidence produced in a disposable project), the live compatibility register in `docs/development/`, dependency-audit evidence. No application code |

## Objective and context

- **Desired outcome:** a live, evidence-based compatibility register exists, created from the approved planned inventory, and the **mandatory foundation** (Laravel framework, Filament, the Livewire version Filament resolves, Tailwind CSS and the quality tooling) has been resolved to stable versions with PHP 8.3 in an explicitly authorized disposable project, with resolution output, dependency analysis, maintenance and licence review and a `composer audit` result recorded per package. Every other package remains recorded but unresolved until its feature owner accepts it.
- **Relevant existing architecture:** [dependencies-and-compatibility.md](../../development/dependencies-and-compatibility.md) (planned inventory §4, layered delivery §5, acceptance procedure §6, register maintenance §7); [infrastructure-and-integrations.md §3](../../architecture/infrastructure-and-integrations.md#3-runtime-stack-and-dependency-status); [local-environment.md §3](../../development/local-environment.md#3-runtime-targets).
- **Source authority:** [SPEC][spec] §1 L29–35 (runtime stack), §17 L338–380 (package manifest, status codes V/T/H, acceptance gates, "resolve in a disposable project"), §19 L423 (open validations); [TPL][tpl] §2 (stack check), C5 (dependencies and credentials).
- **Behaviour that must be preserved:** source status (V/T/H) and source version evidence stay separate from actual resolved compatibility; no package is treated as accepted because SPEC marks it V; no compatibility is forced against a development branch; no licensed package is installed by bypassing credentials.
- **Applicable approved decisions:** P-D5 (PostgreSQL and Redis only), P-D9, P-D19 (deferred sitemap; S3-compatible adapter never a Bunny replacement), P-D25 and A-06 (Blueprint expected; any alternative verification needs explicit approval), PRE-001 (TPL C3–C7).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | None |
| Own stage entry | STAGE-0-ENTRY (requires PRE-003-ACCEPTED and operator authorization; see [roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S0-T02](S0-T02-laravel-application-skeleton.md) |
| Direct Class B decisions | None in the register |
| Resolution points | Not applicable — no direct decision. The target constraints for the foundation are the source-defined `^13` (framework) and `^5` (Filament); no other target constraint is set here |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-01 (Composer resolution and audit — foundation portion only; later owners and S7-T04 complete it) |
| Other readiness prerequisites | An explicitly authorized disposable project environment with PHP 8.3 and network access to the public package repositories; no access to credentials is implied |
| Prerequisite changes present in the authorized base | Not applicable — no prerequisite. The accepted PRE-003 documentation must be integrated in the authorized base (STAGE-0-ENTRY) |
| Inherited blockers | None beyond stage entry |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Creating the live compatibility register from the planned inventory, one entry per package or capability, carrying source status, source version evidence, target constraint, resolved version, installation, verification, classification and first owner as separate fields.
  - Resolving the mandatory foundation set only — `laravel/framework` `^13`, `filament/filament` `^5`, the Livewire version Filament resolves (target 4.x), Tailwind CSS 4.x, Pest, Larastan and Pint — to stable versions with PHP 8.3 in a disposable project.
  - Per foundation package: `composer why-not` analysis where a constraint conflicts, transitive-dependency review, maintainer activity and licence review, and `composer audit`.
  - Recording the expected tooling (Laravel Boost, Filament Blueprint) with its availability status, without installing licensed tooling by any credential workaround.
- **Explicitly excluded:**
  - Creating the application skeleton or committing an application `composer.lock` (S0-T02).
  - Installing or accepting feature packages (Shield, permissions, media library, settings, tags, translation, states, logging, auth packages and all others): each first owner listed in the inventory accepts its own packages.
  - Boost and Blueprint installation and the installed-contract strategy (S0-T07, OQ-04).
  - Choosing exact packages for the queued capabilities without a package name (mail log, magic link, authentication log, impersonation, environment indicator, PWA — OQ-05a…OQ-05f).
  - Any evaluation of Watchdog, Facehash or impersonation (S6-T11…S6-T13).
- **Preserved behaviour:** the inventory's classifications (Required, Conditional evaluation, Conditional implementation, Conditional dependency, Deferred, Tooling) and first owners are carried into the register unchanged.
- **Expected deliverables:** the live register; foundation resolution evidence (resolver output, resolved versions, `why-not` analysis where used, audit output, licence and maintenance notes); a list of any foundation package that could not be resolved, with the reason.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. Expected: [dependencies-and-compatibility.md](../../development/dependencies-and-compatibility.md) (or a register location the scope freeze names) gains the live register and foundation evidence. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | The live register contains every package in the planned inventory (§4.1), every queued capability (§4.2) and the expected tooling (§4.3), with no package added where the source names only a capability | [DEP §4](../../development/dependencies-and-compatibility.md#4-source-manifest); [SPEC][spec] L376 |
| FR-02 | Each register entry records source status, source version evidence, target constraint, resolved version, installation status, verification status, classification and first owner as separate fields; a SPEC "V" status is never recorded as resolved or verified compatibility | [DEP §3](../../development/dependencies-and-compatibility.md#3-status-vocabulary); [SPEC][spec] L340 |
| FR-03 | The foundation set is resolved with PHP 8.3 to **stable** versions under the target constraints `^13` and `^5`, in an explicitly authorized disposable project, never in the primary checkout | [SPEC][spec] L29–35, L340, L380; [TPL][tpl] C3, C5 |
| FR-04 | No foundation package is forced to a development branch or unstable version to make resolution succeed; an unresolvable conflict is recorded with `composer why-not` evidence and escalated as a decision | [DEP §6](../../development/dependencies-and-compatibility.md#6-acceptance-procedure) items 2, 5, 9 |
| FR-05 | The Livewire version is recorded as the one Filament resolves, compared against the 4.x target; a mismatch is recorded as a finding, not overridden | [SPEC][spec] L29; [DEP §4.3](../../development/dependencies-and-compatibility.md#43-expected-tooling) |
| FR-06 | Each resolved foundation package has a recorded maintainer-activity, licence and transitive-dependency review and a `composer audit` result | [DEP §6](../../development/dependencies-and-compatibility.md#6-acceptance-procedure) items 3, 5 |
| FR-07 | A package that requires credentials is recorded as unavailable with the observed failure; no credential is requested, searched for, created, read or used, and no `auth.json`, `COMPOSER_AUTH` or manifest workaround is applied | [TPL][tpl] C5; P-D25 |
| FR-08 | Blueprint availability is recorded separately and does not block resolution of the foundation set or any unrelated package | OQ-04 invariant; RISK-02 |
| FR-09 | Feature packages are not resolved, installed or accepted by this issue; their register entries keep "not resolved / not installed / not verified" and their first owner | [DEP §5](../../development/dependencies-and-compatibility.md#5-layered-delivery) |
| FR-10 | The conditional and deferred rows keep their classification: the S3-compatible adapter is never recorded as a Bunny replacement, the sitemap stays deferred, Watchdog and Facehash stay pending their mandatory evaluations, and `parallax/filament-comments` is recorded as never to be installed alongside its replacement | [DEP §4.1](../../development/dependencies-and-compatibility.md#41-selected-packages); P-D19; [SPEC][spec] L378 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

Not applicable — the issue resolves packages and records evidence; it creates no schema and runs no migration. Upstream package migrations are reviewed later by each package owner (VER-02).

### Models and casts

Not applicable — no application code is written.

### Relationships

Not applicable — no models exist.

### Constraints and indexes

Not applicable — no schema.

### Services and actions

Not applicable — no application services. The work products are Composer resolution runs in a disposable project and the register document.

### Authorization and ownership

Not applicable — no runtime authorization. Ownership rule for the register itself: each package row names its first owning issue; only that owner moves the row to accepted.

### Filament resources and UI behaviour

Not applicable — no panel or resource. Filament is resolved, not configured (S0-T05 integrates it).

### Events and jobs

Not applicable — no events or jobs.

### External integrations

Composer resolution contacts only the public package repositories needed for resolution, from the authorized disposable project. Licensed repositories (for example the Filament Blueprint repository) are not authenticated against; a 401/403 or authentication prompt is recorded as unavailability (FR-07).

### Cache and consistency

Not applicable — no runtime cache.

### Privacy and security

- `composer audit` output is recorded per resolved foundation package; a reported advisory is a finding that blocks acceptance of the affected package until the operator decides.
- No credentials, tokens or private repository URLs appear in the register or evidence.
- Installer scripts and Composer plugins of foundation packages are inspected before they are allowed to run ([DEP §6](../../development/dependencies-and-compatibility.md#6-acceptance-procedure) item 7).

### Accessibility

Not applicable — no user interface.

### Localization and formatting

Not applicable — no user-facing text.

## Ordered implementation tasks

1. Confirm the authorized disposable project environment: PHP 8.3 present, isolated from the primary checkout and from any other task.
2. Create the live register from the planned inventory, carrying every field separately (FR-01, FR-02, FR-09, FR-10).
3. Resolve the foundation set under the approved constraints with stable versions (FR-03), recording resolver output.
4. Analyse any conflict with `composer why-not`; record and escalate instead of forcing (FR-04).
5. Record the Livewire version Filament resolves against the 4.x target (FR-05).
6. Review maintainer activity, licence and transitive dependencies; run `composer audit` (FR-06).
7. Record Blueprint and Boost availability without credential use (FR-07, FR-08).
8. Update the register with resolved versions and evidence; leave all feature packages unresolved.
9. Run documentation checks on the changed documents and report.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Every inventory package, queued capability and tooling item appears exactly once in the live register, with no invented package for a capability-only row | Documentation review: compare register rows with DEP §4 | Row-by-row comparison listing | FR-01; DEP §4 |
| AC-02 | No register entry marks a package resolved, installed or verified without attached resolution evidence; V-status rows still show "not resolved" unless resolved here | Documentation review of every row's fields | Field audit showing evidence per resolved row | FR-02, FR-09 |
| AC-03 | The foundation set resolves to stable versions with PHP 8.3 under `^13` and `^5` in the disposable project | Composer resolution in the authorized disposable project | Resolver output, PHP version output, resolved version list | FR-03; VER-01 |
| AC-04 | No resolved foundation version is a development branch or pre-release | Inspection of resolved versions | Version list with stability flags | FR-04 |
| AC-05 | Any conflict is explained with `composer why-not` output and recorded as a finding or decision request rather than overridden | Review of conflict records | `why-not` output; finding entry (or a statement that no conflict occurred) | FR-04 |
| AC-06 | The resolved Livewire version and its relation to the 4.x target are recorded | Inspection of the resolution output | Livewire version entry | FR-05; VER-06 (input) |
| AC-07 | Each resolved foundation package has a licence, maintenance and transitive review, and `composer audit` reports no unaddressed advisory | `composer audit` in the disposable project; review notes | Audit output; review notes per package | FR-06; VER-01 |
| AC-08 | An attempted licensed install that fails on credentials is recorded as unavailable, and evidence shows no credential file or environment variable was read or created | Review of the run log and the disposable project's files | Failure message (redacted); absence of `auth.json` changes | FR-07; TPL C5 |
| AC-09 | Foundation resolution completed (or was reported blocked) independently of Blueprint's availability | Review of run order and outcomes | Resolution evidence not conditioned on Blueprint | FR-08; OQ-04 |
| AC-10 | Conditional, deferred and never-install rows keep their classification and notes | Documentation review | Row comparison for the S3 adapter, sitemap, Watchdog, Facehash, `parallax/filament-comments` | FR-10 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | No application code exists |
| Architecture tests | no | No application layers exist (S0-T06 introduces them) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | no | No HTTP surface |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | No PostgreSQL-only behaviour |
| Manual PostgreSQL verification (operator, after cherry-pick) | no | No database is touched; PostgreSQL verification belongs to S0-T03 and S0-T06 |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis is touched; Redis verification belongs to S0-T04 and S0-T06 |
| Filament / Livewire | no | Filament is resolved, not exercised; the build is verified by S0-T05 |
| Concurrency | no | No concurrent behaviour |
| External integration fakes | no | Composer resolution is the real activity being verified; it is not faked |
| Authorized sandbox | no | Not applicable; the disposable project is a resolution environment, not a provider sandbox |
| Other manual verification | yes | Review of register completeness and field separation (AC-01, AC-02, AC-10) |
| Accessibility | no | No user interface |
| Dependency acceptance | yes | VER-01 foundation portion: stable resolution with PHP 8.3, `why-not` where needed, licence and maintenance review, `composer audit` (AC-03…AC-07) |
| Filament Blueprint | not required | No Filament resource, page, schema, table or action is planned |
| Security audit | not required | Standard tier; no authorization, panel access or tenancy surface. `composer audit` is a dependency check, not the Blueprint security audit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-04 (related; owned by S0-T07) | B | Ready: S0-T07 | Blueprint availability is recorded here but never blocks foundation resolution |
| RISK-02 | — | — | No licence bypass; unavailability recorded; alternatives only by explicit gate decision |
| RISK-07 | — | — | Register fields kept separate; evidence attached per row |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; this issue has none. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Not applicable — no migrations |
| Additive changes | The register is a new documentation artefact; no existing file content is removed |
| Backfills | Not applicable |
| Data integrity | Not applicable — no data |
| Environment and configuration | The disposable project is discarded after evidence is recorded; nothing from it is committed except the evidence the scope freeze authorizes |
| Cache and configuration refresh | Not applicable |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable — resolution has no external side effects |
| Safe rollback boundary | Reverting the documentation commit removes the register; no application state exists |
| Manual operational verification | Not applicable |

## Verification evidence

Filled in only when a task authorizes it, with executed results. Allowed outcomes: **Not run**, **Passed**, **Failed**, **Unverified**, **Accepted limitation**. An agent reports a manual part as **manual (PostgreSQL)** or **manual (Redis)** — neither an automated pass nor an automated failure — and the operator later records Passed or Failed for it.

| Criterion | Command or manual procedure | Outcome | Result detail | Evidence reference | Remaining limitation | Limitation decision |
| --- | --- | --- | --- | --- | --- | --- |
| AC-01 | Row-by-row comparison [DEP §11.12](../../development/dependencies-and-compatibility.md#1112-inventory-row-by-row-comparison-ac-01-ac-10) vs §4 | Passed | 45 + 6 + 7 = 58 rows; no duplicates/omissions | [DEP §10–§11.12](../../development/dependencies-and-compatibility.md#10-live-compatibility-register-s0-t01) | — | Not applicable |
| AC-02 | Field audit of all §10 rows | Passed | Resolved vs source/installation/verification separated; foundation lockfile evidence attached | [DEP §10](../../development/dependencies-and-compatibility.md#10-live-compatibility-register-s0-t01) | — | Not applicable |
| AC-03 | Composer resolution in disposable project (PHP 8.3) | Passed | Joint foundation lockfile; exit 0 — [§11.3](../../development/dependencies-and-compatibility.md#113-foundation-composer-resolution-fr-03-ac-03-b01) | [§11.3](../../development/dependencies-and-compatibility.md#113-foundation-composer-resolution-fr-03-ac-03-b01) | Lockfile-only (`--no-install`) | Not applicable |
| AC-04 | Stability of resolved foundation versions | Passed | All resolved foundation versions stable (no dev/RC) — [§11.3](../../development/dependencies-and-compatibility.md#113-foundation-composer-resolution-fr-03-ac-03-b01) | [§11.3](../../development/dependencies-and-compatibility.md#113-foundation-composer-resolution-fr-03-ac-03-b01) | — | Not applicable |
| AC-05 | Conflict / `why-not` evidence | Passed | Resolution completed without conflict; `why-not` N/A — [§11.4](../../development/dependencies-and-compatibility.md#114-constraint-conflicts-and-why-not-fr-04-ac-05-b02) | [§11.4](../../development/dependencies-and-compatibility.md#114-constraint-conflicts-and-why-not-fr-04-ac-05-b02) | — | Not applicable |
| AC-06 | Livewire vs 4.x target | Passed | Resolved **v4.4.12** via Filament graph — [§11.7](../../development/dependencies-and-compatibility.md#117-livewire-and-ver-06-input-ac-06-b08) | [§11.7](../../development/dependencies-and-compatibility.md#117-livewire-and-ver-06-input-ac-06-b08) | VER-06 build not run (S0-T05) | Not applicable |
| AC-07 | Reviews and `composer audit` | Passed | Composer foundation §11.5–§11.6; Tailwind maintenance + npm resolver excerpts §11.8 | [§11.5–§11.6](../../development/dependencies-and-compatibility.md#115-foundation-package-acceptance-evidence-fr-06-ac-07-b03), [§11.8](../../development/dependencies-and-compatibility.md#118-tailwind-css-resolution-and-review-b08) | Lockfile-only | Not applicable |
| AC-08 | Restricted licensed install attempt | Passed | Repo `https://packages.filamentphp.com/composer`; constraint `filament/blueprint:^2.0`; HTTP **401** authentication required; no `auth.json` / `COMPOSER_AUTH` — [§11.9](../../development/dependencies-and-compatibility.md#119-licensed-filamentblueprint-attempt-fr-07-ac-08-b07) | [§11.9](../../development/dependencies-and-compatibility.md#119-licensed-filamentblueprint-attempt-fr-07-ac-08-b07) | Blueprint unavailable without licensed credentials (OQ-04; S0-T07 installs) | Not applicable |
| AC-09 | Foundation independent of Blueprint | Passed | Separate disposable projects; foundation resolved first — [§11.9](../../development/dependencies-and-compatibility.md#119-licensed-filamentblueprint-attempt-fr-07-ac-08-b07) | [§11.9](../../development/dependencies-and-compatibility.md#119-licensed-filamentblueprint-attempt-fr-07-ac-08-b07) | — | Not applicable |
| AC-10 | Conditional / deferred / never-install | Passed | Row comparison §11.12; `parallax/*` excluded | [DEP §10](../../development/dependencies-and-compatibility.md#10-live-compatibility-register-s0-t01), [§11.12](../../development/dependencies-and-compatibility.md#1112-inventory-row-by-row-comparison-ac-01-ac-10) | — | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [infrastructure-and-integrations.md §3](../../architecture/infrastructure-and-integrations.md#3-runtime-stack-and-dependency-status); [dependencies-and-compatibility.md](../../development/dependencies-and-compatibility.md) |
| Stage plan | [stage-0-foundation.md](../../plans/stage-0-foundation.md) |
| Related issues | [S0-T02](S0-T02-laravel-application-skeleton.md) (consumes the resolved foundation); [S0-T05](S0-T05-filament-and-frontend-toolchain.md), [S0-T06](S0-T06-quality-tooling-and-test-harness.md), [S0-T07](S0-T07-boost-and-blueprint-tooling.md) (foundation integration); every package first owner; [S7-T04](../stage-7/S7-T04-dependency-and-production-security-review.md) (release audit) |
| Related specifications | [`docs/issues/stage-0/S0-T02-laravel-application-skeleton.md`](S0-T02-laravel-application-skeleton.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | [dependencies-and-compatibility.md](../../development/dependencies-and-compatibility.md), as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
