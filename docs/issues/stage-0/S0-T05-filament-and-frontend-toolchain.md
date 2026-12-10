# S0-T05 — Filament and frontend toolchain

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S0-T05 |
| Title | Filament and frontend toolchain |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-0/S0-T05-filament-and-frontend-toolchain.md` |
| Stage or milestone | Stage 0 — [Foundation](../../plans/stage-0-foundation.md) |
| Task type | chore |
| Risk tier | Standard |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None created. The toolchain is the implementation surface later used by the Admin, Business and Account panels (S1-T04) and by every Filament resource; no panel provider is registered here |
| Affected application areas and layers | Composer dependencies (`filament/filament` and the Livewire version it resolves), the frontend build (Tailwind CSS 4, Vite, `package.json` and its lockfile), the Filament asset publication step, the compatibility register entries for Filament, Livewire and Tailwind |

## Objective and context

- **Desired outcome:** the Laravel skeleton from S0-T02 has Filament 5 installed under the resolution established by S0-T01, the Livewire version that Filament resolves is recorded against the 4.x target, Tailwind CSS 4 and Vite are configured, and an actual frontend asset build succeeds in the task worktree — with no panel provider, resource or domain UI created.
- **Relevant existing architecture:** [infrastructure-and-integrations.md §3](../../architecture/infrastructure-and-integrations.md#3-runtime-stack-and-dependency-status); [local-environment.md §3](../../development/local-environment.md#3-runtime-targets); [dependencies-and-compatibility.md §4.3](../../development/dependencies-and-compatibility.md#43-expected-tooling) and [§5](../../development/dependencies-and-compatibility.md#5-layered-delivery); [repository-conventions.md §11](../../development/repository-conventions.md#11-tooling-ownership).
- **Source authority:** [SPEC][spec] §1 L29 ("Filament 5, Livewire as resolved by Filament"), §17 L338–380 (manifest status for `filament/filament`, acceptance gates), §18 L386 (Stage 0 lockfile for PHP/Laravel/Filament); [TPL][tpl] §2 (stack check: Filament 5.x, Livewire 4.x, Tailwind CSS 4) and the Filament 5 note (Filament 4 API, Livewire 4, Tailwind 4; no Filament 3 patterns).
- **Behaviour that must be preserved:** the S0-T01 foundation resolution and the S0-T02 lockfile are not replaced by forced or development-branch versions; Livewire is the version Filament resolves, never pinned independently to force the target; the skeleton's directory structure and strict model configuration are unchanged.
- **Applicable approved decisions:** P-D5 (no SQLite in production, staging or development configuration, including toolchain defaults; SQLite in-memory only in tests under P-D49), P-D9, PRE-001 (TPL C3–C5), A-06 (Blueprint is a separate S0-T07 concern).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S0-T02](S0-T02-laravel-application-skeleton.md) |
| Own stage entry | STAGE-0-ENTRY (see [roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S0-T06](S0-T06-quality-tooling-and-test-harness.md), [S0-T07](S0-T07-boost-and-blueprint-tooling.md), [S1-T02](../stage-1/S1-T02-roles-permissions-and-shield.md), [S1-T04](../stage-1/S1-T04-panel-providers-and-admission.md), [S2-T02](../stage-2/S2-T02-translatable-markdown-and-map-fields.md) |
| Direct Class B decisions | None in the register |
| Resolution points | Not applicable — no direct decision. Target constraint `^5` for `filament/filament` is source-defined |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-06 (Livewire and Tailwind compatibility); VER-01 (Filament portion of resolution and audit, as recorded by S0-T01) |
| Other readiness prerequisites | An authorized task worktree in which `composer install` and `npm ci` (or the package manager the skeleton establishes) are authorized; access to the public package registries only |
| Prerequisite changes present in the authorized base | S0-T02's skeleton and lockfile, and S0-T01's register entries, must be accepted and present in the actual authorized implementation base; confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while S0-T02 (and through it S0-T01) is not accepted and integrated; not listed as direct decisions |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Installing `filament/filament` under `^5` consistent with the S0-T01 resolution, recording the resolved Livewire version and comparing it with the 4.x target.
  - Configuring Tailwind CSS 4 and Vite for the application and the Filament theme pipeline the installed version requires.
  - Running an actual production-mode asset build and recording its output.
  - Updating the compatibility register entries for Filament, Livewire and Tailwind with resolved versions and VER-06 evidence.
- **Explicitly excluded:**
  - Admin, Business and Account panel providers, routes, admission and navigation (S1-T04).
  - Shared resource bases and builders (S1-T05); any domain resource.
  - Filament plugins owned by feature issues (Shield S1-T02, translatable tabs S2-T02, map field S2-T02, media S3-T08, settings S6-T01 and all others).
  - Boost and Blueprint (S0-T07); quality tooling and the test harness (S0-T06); CI (S0-T08).
  - Custom theme design beyond what the installed Filament version requires to build.
- **Preserved behaviour:** S0-T02 skeleton structure, strict model mode, PostgreSQL-only configuration and non-secret environment template stay unchanged.
- **Expected deliverables:** updated `composer.json`/`composer.lock` with Filament; frontend manifest and lockfile; Tailwind 4 and Vite configuration; build evidence; register updates.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. Expected: the live compatibility register (VER-06 evidence). No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | `filament/filament` is installed within `^5`, at the stable version consistent with the S0-T01 resolution, and is the only Filament core installation (no duplicate or competing install path) | [SPEC][spec] L29, L340; [DEP §4.1](../../development/dependencies-and-compatibility.md#41-selected-packages) |
| FR-02 | Livewire is the version Filament resolves; it is recorded and compared against the 4.x target, and a mismatch is reported as a finding or decision request rather than forced | [SPEC][spec] L29; [TPL][tpl] §2; VER-06 |
| FR-03 | Tailwind CSS 4 and Vite are configured so that application and Filament assets build from source in the worktree | [TPL][tpl] §2; [LOC env §3](../../development/local-environment.md#3-runtime-targets) |
| FR-04 | An actual asset build runs to completion and its output is recorded; a failed build is a finding, not a skipped step | VER-06 evidence ("successful asset build") |
| FR-05 | No panel provider, panel route, resource, page or widget is created; Filament's installation step is limited to what the installed version requires to function and build | [Stage 0 plan §3](../../plans/stage-0-foundation.md#3-delivered-capabilities-and-exclusions) |
| FR-06 | No feature-owned Filament plugin is installed; each remains with its first owner in the inventory | [DEP §5](../../development/dependencies-and-compatibility.md#5-layered-delivery) |
| FR-07 | Installer and post-install scripts run by Filament or the frontend tooling are inspected before they run; any file they generate outside scope is reported and not committed | [DEP §6](../../development/dependencies-and-compatibility.md#6-acceptance-procedure) item 7; [TPL][tpl] C5 |
| FR-08 | The compatibility register records the resolved Filament, Livewire and Tailwind versions with their evidence | [DEP §7](../../development/dependencies-and-compatibility.md#7-register-maintenance) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

Not applicable — no schema. If the installed Filament version ships migrations or publishes database notifications tables, they are not run or adopted here; any such table belongs to the issue that first needs it and is reviewed under VER-02.

### Models and casts

Not applicable — no model is created or changed.

### Relationships

Not applicable — no models.

### Constraints and indexes

Not applicable — no schema.

### Services and actions

Not applicable — no application service. The work is dependency installation, build configuration and a build run.

### Authorization and ownership

Not applicable at runtime — no panel exists, so no panel access can be granted. Ownership: this issue owns the Filament core and frontend build toolchain; S1-T04 owns panel providers and admission.

### Filament resources and UI behaviour

No resource, page, schema, table or action is created. The installation must use the Filament 5 APIs of the installed version as confirmed from installed source or version-aware documentation; Filament 3 patterns are not applied. Exact installation and theme-build steps are established by discovery against the installed version, not prescribed here.

### Events and jobs

Not applicable — no events or jobs.

### External integrations

Only the public Composer and npm registries are contacted, from the authorized worktree. No CDN-hosted asset is introduced in place of the local build.

### Cache and consistency

Built assets are reproducible from source and the lockfiles; generated build output is not committed unless the repository's convention and the scope freeze authorize it ([TPL][tpl] C4).

### Privacy and security

- The frontend lockfile is committed so builds are reproducible; dependency advisories reported by the package manager's audit for the installed frontend packages are recorded as findings.
- No secret is placed in frontend configuration or exposed through Vite environment variables.

### Accessibility

Not applicable — no user interface is delivered. WCAG 2.2 AA checks (VER-11) apply to the UI issues that first render screens (S1-T04 onward).

### Localization and formatting

Not applicable — no user-facing text is introduced.

## Ordered implementation tasks

1. Confirm at intake that S0-T02's skeleton and lockfile and S0-T01's resolution are present in the authorized base.
2. Install Filament under `^5` consistent with the recorded resolution (FR-01, FR-07).
3. Record the Livewire version Filament resolves and compare it with 4.x (FR-02).
4. Configure Tailwind CSS 4 and Vite per the installed Filament version's requirements (FR-03).
5. Confirm no panel provider, resource or plugin was created or installed (FR-05, FR-06).
6. Run the production asset build and record the output (FR-04).
7. Update the compatibility register (FR-08) and report.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | `composer.lock` contains exactly one `filament/filament` entry at a stable 5.x version consistent with the S0-T01 record | Lockfile inspection | Lockfile excerpt and register entry | FR-01; VER-01 |
| AC-02 | The resolved `livewire/livewire` version is recorded with an explicit statement of whether it satisfies 4.x; no direct Livewire constraint was added to force it | Lockfile and `composer.json` inspection | Version excerpt; manifest diff | FR-02; VER-06 |
| AC-03 | A production asset build completes with exit status 0 using Tailwind CSS 4 and Vite | Run the build command the installed toolchain defines | Command, exit status, Tailwind and Vite versions from the frontend lockfile | FR-03, FR-04; VER-06 |
| AC-04 | A deliberately broken stylesheet import makes the build fail with a non-zero exit (the build is genuinely exercised, not skipped) | Temporary local negative check, reverted before commit | Failure output; confirmation the change was reverted | FR-04 |
| AC-05 | No panel provider, panel route, resource, page or widget exists after the change | Route listing and directory inspection in the worktree | Route list excerpt; directory listing | FR-05 |
| AC-06 | No Filament plugin owned by another issue appears in `composer.json` | Manifest review against the inventory | Manifest excerpt | FR-06 |
| AC-07 | Every installer-generated file is either within the scope freeze or reported and excluded from the commit | Diff review | Full diff file list with classification | FR-07 |
| AC-08 | The register records Filament, Livewire and Tailwind resolved versions with their evidence | Documentation review | Register rows | FR-08 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | No application logic is written |
| Architecture tests | no | Introduced by S0-T06 |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | no | No route or panel exists to exercise |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | No PostgreSQL-only behaviour |
| Manual PostgreSQL verification (operator, after cherry-pick) | no | No database interaction; installing Filament must not change the PostgreSQL-only configuration (reviewed in AC-07) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis interaction |
| Filament / Livewire | no | No panel or component exists; the installed versions and build prove the toolchain (AC-01…AC-03). Interaction tests begin with S1-T04 and S1-T05 |
| Concurrency | no | No concurrent behaviour |
| External integration fakes | no | No external service integration |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | Review of generated files, absence of panels and plugins (AC-05…AC-07) |
| Accessibility | no | No UI delivered; VER-11 starts with UI-owning issues |
| Dependency acceptance | yes | VER-06: installed Filament, Livewire and Tailwind versions and an actual successful build (AC-01…AC-04); frontend dependency audit findings recorded |
| Filament Blueprint | not required | No Filament resource, page, schema, table or action is planned |
| Security audit | not required | Standard tier; no authorization, panel access or tenancy surface is created |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| VER-06 | — | Verified by this issue | Livewire mismatch against 4.x reported, never forced |
| RISK-07 | — | — | Toolchain ownership limited to Filament core and the build; plugins stay with their owners |

Remaining assumptions: None. This issue has no direct Class B decision. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Not applicable — no migrations |
| Additive changes | Dependency and build-configuration additions only |
| Backfills | Not applicable |
| Data integrity | Not applicable — no data |
| Environment and configuration | No environment variable is required for the build; none is added to the non-secret template unless the installed version requires it, and then without secrets |
| Cache and configuration refresh | Future deployments must build assets from the committed lockfiles before serving; no deployment exists yet |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Reverting the commit removes Filament and the build configuration; no application state depends on it yet |
| Manual operational verification | Not applicable — no deployment in Stage 0 |

## Verification evidence

Filled in only when a task authorizes it, with executed results. Allowed outcomes: **Not run**, **Passed**, **Failed**, **Unverified**, **Accepted limitation**. An agent reports a manual part as **manual (PostgreSQL)** or **manual (Redis)** — neither an automated pass nor an automated failure — and the operator later records Passed or Failed for it.

| Criterion | Command or manual procedure | Outcome | Result detail | Evidence reference | Remaining limitation | Limitation decision |
| --- | --- | --- | --- | --- | --- | --- |
| AC-01 | `composer.lock` inspection; `composer validate --strict`, `check-platform-reqs`, `audit --locked` (PHP 8.3.37) | Passed | Exactly one `filament/filament` entry, **v5.12.5** (stable), matching the S0-T01 record; validate, platform and audit exit 0 | [DEP §11.19](../../development/dependencies-and-compatibility.md#1119-filament-and-frontend-toolchain-acceptance-s0-t05-ver-06); S0-T05 implementation report | — | — |
| AC-02 | `composer.lock` and `composer.json` inspection | Passed | `livewire/livewire` **v4.4.12** satisfies 4.x; required by `filament/support` `^4.4.9`; `composer.json` adds only `filament/filament: ^5` (no Livewire constraint) | [DEP §11.19](../../development/dependencies-and-compatibility.md#1119-filament-and-frontend-toolchain-acceptance-s0-t05-ver-06) | — | — |
| AC-03 | `npm ci`; `npm run build` | Passed | Exit 0; `tailwindcss` 4.3.5, `@tailwindcss/vite` 4.3.5, `vite` 8.4.2 from `package-lock.json`; manifest entries for `resources/css/app.css` and `resources/js/app.js` exist | [DEP §11.19](../../development/dependencies-and-compatibility.md#1119-filament-and-frontend-toolchain-acceptance-s0-t05-ver-06) | Build downloads the S0-T02 Bunny font files from `fonts.bunny.net` | Reported in implementation report |
| AC-04 | Temporary missing `@import` in `resources/css/app.css`; `npm run build` | Passed | Exit 1 (`Can't resolve './s0-t05-negative-check-missing.css'`); file restored byte-identical before commit | [DEP §11.19](../../development/dependencies-and-compatibility.md#1119-filament-and-frontend-toolchain-acceptance-s0-t05-ver-06); implementation report | — | — |
| AC-05 | `artisan route:list`; bootstrap probe; `app/Filament`, `app/Providers` and `bootstrap/providers.php` inspection | Passed | 0 Filament panels; no `PanelProvider`; only `.gitkeep` files under `app/Filament`; new routes are package routes only (Livewire endpoints, `filament/actions` import/export downloads), no panel route | S0-T05 implementation report | — | — |
| AC-06 | `composer.json` review against [DEP §4.1](../../development/dependencies-and-compatibility.md#41-selected-packages) | Passed | `require` adds only `filament/filament`; no feature-owned Filament plugin | S0-T05 implementation report | — | — |
| AC-07 | Full diff file list review | Passed | Committed: `composer.json`, `composer.lock`, `package-lock.json`, `.gitignore`, documentation. Generated and excluded: `vendor/`, `node_modules/`, `public/build`, published Filament assets (Git-ignored); no panel, scaffold or migration file generated | S0-T05 implementation report | — | — |
| AC-08 | Documentation review | Passed | Register §10.1 and §10.3 rows record Filament v5.12.5, Livewire v4.4.12, Tailwind CSS 4.3.5 with evidence in §11.19 | [DEP §10](../../development/dependencies-and-compatibility.md#10-live-compatibility-register-s0-t01), [§11.19](../../development/dependencies-and-compatibility.md#1119-filament-and-frontend-toolchain-acceptance-s0-t05-ver-06) | — | — |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [infrastructure-and-integrations.md §3](../../architecture/infrastructure-and-integrations.md#3-runtime-stack-and-dependency-status); [dependencies-and-compatibility.md](../../development/dependencies-and-compatibility.md) |
| Stage plan | [stage-0-foundation.md](../../plans/stage-0-foundation.md) |
| Related issues | [S0-T02](S0-T02-laravel-application-skeleton.md) (prerequisite); [S0-T06](S0-T06-quality-tooling-and-test-harness.md), [S0-T07](S0-T07-boost-and-blueprint-tooling.md) (consume the toolchain); [S1-T02](../stage-1/S1-T02-roles-permissions-and-shield.md), [S1-T04](../stage-1/S1-T04-panel-providers-and-admission.md) (Shield and panel providers); [S2-T02](../stage-2/S2-T02-translatable-markdown-and-map-fields.md) (Filament field plugins) |
| Related specifications | [S0-T01](S0-T01-dependency-compatibility-register.md); [`docs/issues/stage-0/S0-T02-laravel-application-skeleton.md`](S0-T02-laravel-application-skeleton.md); [`docs/issues/stage-1/S1-T04-panel-providers-and-admission.md`](../stage-1/S1-T04-panel-providers-and-admission.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | The live compatibility register, as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
