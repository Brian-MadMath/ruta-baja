# S0-T07 — Boost and Blueprint tooling

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S0-T07 |
| Title | Boost and Blueprint tooling |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-0/S0-T07-boost-and-blueprint-tooling.md` |
| Stage or milestone | Stage 0 — [Foundation](../../plans/stage-0-foundation.md) |
| Task type | chore |
| Risk tier | Standard |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None. Boost and Blueprint are development tools; they add no runtime panel behaviour |
| Affected application areas and layers | Development dependencies (`laravel/boost`, `filament/blueprint`), Boost-generated guideline files and configuration (for example `boost.json`, agent guideline files, MCP configuration), the Boost custom-guideline source for the Standing Agent Contract if approved, the compatibility register's tooling rows |

## Objective and context

- **Desired outcome:** Laravel Boost is installed and its installed version verified; Filament Blueprint is either installed through a legitimately licensed path with its installed version and skill names verified, or recorded as unavailable without any credential workaround; the approved strategy for the Standing Agent Contract guideline (OQ-04) is applied; generated files have explicit ownership; and, if Blueprint cannot run, the requirement for an explicitly approved alternative verification workflow (P-D25) is recorded so no later Blueprint-required issue is accepted silently without it.
- **Relevant existing architecture:** [infrastructure-and-integrations.md §3](../../architecture/infrastructure-and-integrations.md#3-runtime-stack-and-dependency-status) (Blueprint paragraph, A-06); [dependencies-and-compatibility.md §4.3](../../development/dependencies-and-compatibility.md#43-expected-tooling) and [§6](../../development/dependencies-and-compatibility.md#6-acceptance-procedure) (Blueprint gate); [local-environment.md §6](../../development/local-environment.md#6-worktree-dependencies-and-environment-files) (credentialed packages, generated files); [testing-and-quality-gates.md §8](../../development/testing-and-quality-gates.md#8-blueprint-security-audit-and-decision-triggers).
- **Source authority:** [TPL][tpl] PROJECT SETTINGS (stack includes Laravel Boost and Filament Blueprint; `filament/blueprint` licensed from packages.filamentphp.com; contract-as-guideline setting), §2 stack check, §8.5–§8.6 (Blueprint prompt and security audit), C5 (credentialed packages), C14 (Boost and Blueprint rules).
- **Behaviour that must be preserved:** the S0-T02 skeleton and S0-T05 Filament toolchain; the S0-T01 foundation resolution; CI (S0-T08) and every unrelated issue remain independent of Blueprint availability.
- **Applicable approved decisions:** P-D25 and A-06 (Blueprint expected; alternatives only by explicit operator approval before affected acceptance), PRE-001 (TPL C5, C14).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S0-T02](S0-T02-laravel-application-skeleton.md), [S0-T05](S0-T05-filament-and-frontend-toolchain.md) |
| Own stage entry | STAGE-0-ENTRY (see [roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | None. [S0-T08](S0-T08-continuous-integration.md) deliberately does not depend on this issue |
| Direct Class B decisions | OQ-04 — Blueprint licensing and the installed Boost guideline/contract strategy |
| Resolution points | OQ-04: "Ready: S0-T07. Alternative verification: decided before acceptance of any issue whose scope freeze requires Blueprint" ([register §3.1](../../decisions/open-questions-and-risks.md#31-foundation-tooling-and-packages)) |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-01 (resolution and audit of `laravel/boost` and, if available, `filament/blueprint`) |
| Other readiness prerequisites | An authorized worktree where development dependencies may be installed; any licensed access must be provided by the operator through an approved, legitimate channel — this issue never requests or searches for credentials |
| Prerequisite changes present in the authorized base | S0-T02 and S0-T05 must be accepted and present in the actual authorized implementation base; confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while S0-T02 or S0-T05 is not accepted and integrated |

**OQ-04 detail.** Invariant: Blueprint is expected tooling; licensing never blocks unrelated resolution or CI; mandatory verification is never silently waived; an alternative needs an explicit gate decision before affected acceptance. Unresolved components: (a) how Blueprint is licensed and made available to agent worktrees, and (b) whether the Standing Agent Contract is installed as a Boost custom guideline and how generated guideline files are owned. Required future evidence: the operator's recorded decision on both components before Ready; installed-version evidence afterwards. Boundary pending the decision: this issue cannot become Ready, and no Blueprint-dependent acceptance may rely on Blueprint until the decision and, where needed, an approved alternative exist.

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Installing `laravel/boost` as a development dependency and verifying its installed version and available read-only tools.
  - Installing `filament/blueprint` only through the licensed channel the OQ-04 decision approves; otherwise recording it as unavailable with the observed failure.
  - Verifying, from installed source, Blueprint's planning guidelines and the exact name of its security-audit skill in the installed version.
  - Applying the approved guideline strategy: whether the Standing Agent Contract becomes a Boost custom guideline, the custom-guideline path verified against the installed Boost version, and the Boost command that merges it, run only as the scope freeze authorizes.
  - Recording ownership of generated files: which files Boost generates, that they are committed only through an authorized Boost run, and that hand edits are prohibited.
  - Recording, when Blueprint is unavailable, that Blueprint-required issues need an explicitly approved alternative verification workflow (P-D25) before acceptance.
- **Explicitly excluded:**
  - Any credential search, creation or use; editing `composer.json`, `composer.lock` or `auth.json` to work around licensing.
  - Copying another checkout's `vendor/` except under the C5 fallback (byte-identical `composer.lock`).
  - CI configuration (S0-T08) and any requirement that CI install licensed tooling.
  - Running a Blueprint plan or security audit for any feature (those belong to the issues whose scope freeze requires them).
  - Deciding the alternative verification workflow itself (an operator decision).
- **Preserved behaviour:** unrelated dependency resolution, the test harness and CI proceed whether or not Blueprint is available.
- **Expected deliverables:** installed Boost; Blueprint installed or recorded unavailable; verified version and skill-name evidence; generated files committed only as authorized; register rows updated; a recorded status of P-D25 alternative-verification needs.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. Expected: tooling rows in the compatibility register and the Blueprint note in [testing-and-quality-gates.md §8](../../development/testing-and-quality-gates.md#8-blueprint-security-audit-and-decision-triggers) (installed skill names). No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | `laravel/boost` is installed as a development dependency at a stable version; its installed version is taken from `composer.lock`, not assumed | [TPL][tpl] §2, C14; [DEP §4.3](../../development/dependencies-and-compatibility.md#43-expected-tooling) |
| FR-02 | The TPL C14 Boost tool restriction — under P-D49, agents never use the tinker, database-query or database-schema tools and read the schema from the migrations; documentation search, route and configuration listing and log reading remain allowed — is recorded in the approved guideline/contract strategy (OQ-04); it is enforced through configuration only if installed source shows the installed version supports that, and is otherwise recorded as a procedural restriction | [TPL][tpl] C14 |
| FR-03 | `filament/blueprint` is installed only through the licensing channel approved under OQ-04; a 401/403 or authentication prompt is recorded as unavailability and no credential or manifest workaround is applied | [TPL][tpl] C5; OQ-04; P-D25 |
| FR-04 | When Blueprint is installed, its installed version, planning guidelines and security-audit skill name are verified from installed source and recorded | [TPL][tpl] §8.5–§8.6; [TQG §8](../../development/testing-and-quality-gates.md#8-blueprint-security-audit-and-decision-triggers) |
| FR-05 | The guideline strategy approved under OQ-04 is applied; if the Standing Agent Contract becomes a Boost custom guideline, the custom-guideline path is verified against the installed Boost version and generated files are produced only by the authorized Boost command, never hand-edited | [TPL][tpl] PROJECT SETTINGS, C14; OQ-04 |
| FR-06 | Generated-file ownership is recorded: each Boost-generated file (guidelines, `boost.json`, MCP configuration) is listed with its generator, and any regeneration by a package hook outside authorization is restored and not committed | [local-environment.md §6](../../development/local-environment.md#6-worktree-dependencies-and-environment-files); [TPL][tpl] C5, C14 |
| FR-07 | Blueprint availability or unavailability changes no other issue's dependency resolution, test run or CI configuration; S0-T08 has no dependency on this issue | OQ-04 invariant; [Stage 0 plan §7](../../plans/stage-0-foundation.md#7-dependency-aware-execution-order) |
| FR-08 | If Blueprint is unavailable, the outcome records that each issue whose scope freeze requires Blueprint planning or audit needs an explicitly approved alternative verification workflow before acceptance; a generic limitation acceptance is not treated as that approval | P-D25; [TQG §8](../../development/testing-and-quality-gates.md#8-blueprint-security-audit-and-decision-triggers) |
| FR-09 | The register's tooling rows record installed versions, availability and evidence for Boost and Blueprint | [DEP §7](../../development/dependencies-and-compatibility.md#7-register-maintenance) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

Not applicable — the tools add no application schema. Boost database tools (tinker, database query, database schema) are forbidden for agents under P-D49; the schema is read from the migrations.

### Models and casts

Not applicable — no models.

### Relationships

Not applicable — no models.

### Constraints and indexes

Not applicable — no schema.

### Services and actions

Not applicable — no application services.

### Authorization and ownership

No runtime authorization. Tool-safety boundary: Boost's MCP server may run in a checkout other than the task worktree; the procedure records how an agent confirms the application root Boost reports before relying on it ([TPL][tpl] C14).

### Filament resources and UI behaviour

Not applicable — no Filament surface is created. Blueprint is a planning tool for later issues; it is installed or recorded here, not exercised on a feature.

### Events and jobs

Not applicable — no events or jobs.

### External integrations

The Blueprint licensed repository (packages.filamentphp.com) is contacted only through the approved licensing channel. Boost documentation search, where it contacts an external service, is used read-only.

### Cache and consistency

Not applicable — no runtime cache.

### Privacy and security

- No credential, licence key or token is printed, committed, or written into tracked files; `auth.json` and equivalent files stay untracked.
- MCP configuration generated by Boost is reviewed before commit so that it exposes no secret or non-test endpoint.
- Boost tools that can write data are not authorized for agent use.

### Accessibility

Not applicable — no user interface.

### Localization and formatting

Not applicable — no user-facing text.

## Ordered implementation tasks

1. Confirm at intake that OQ-04 is decided (licensing channel and guideline strategy) and that S0-T02 and S0-T05 are integrated.
2. Install Boost and record its installed version and tool set (FR-01, FR-02).
3. Attempt Blueprint installation only through the approved channel; record the result (FR-03).
4. If installed, verify guidelines and the security-audit skill name from installed source (FR-04).
5. Apply the approved guideline strategy through the authorized Boost command; record generated files and their ownership (FR-05, FR-06).
6. Confirm unrelated resolution, the test harness and CI configuration are unaffected (FR-07).
7. Record the P-D25 consequence if Blueprint is unavailable (FR-08) and update the register (FR-09).

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | `composer.lock` lists `laravel/boost` as a development dependency at a stable version, and the recorded version matches the lockfile | Lockfile inspection | Lockfile excerpt; register row | FR-01, FR-09 |
| AC-02 | The recorded strategy states the C14 restriction, including the P-D49 prohibition of tinker, database-query and database-schema tools, and how it is enforced (configuration, if the installed version supports it, or procedure) | Review of installed Boost source and the recorded strategy | Strategy excerpt; installed-source reference or the procedural-restriction record | FR-02 |
| AC-03 | Either Blueprint is installed through the approved channel with its version in the lockfile, or the failure is recorded and the worktree shows no `auth.json`, `COMPOSER_AUTH` use or manifest edit made to work around it | Lockfile and diff review; run log review | Lockfile excerpt or redacted failure message; diff file list | FR-03 |
| AC-04 | When Blueprint is installed, the recorded security-audit skill name and guideline location match installed source | Installed-source inspection | Source path and excerpt | FR-04 |
| AC-05 | Generated guideline files, `boost.json` and MCP configuration in the commit are exactly those produced by the authorized Boost command; a hand edit or unauthorized regeneration is absent | Diff review against a re-run of the authorized command in a scratch copy | Diff comparison | FR-05, FR-06 |
| AC-06 | The S0-T08 CI configuration and the S0-T06 harness run without Blueprint installed | Review of CI and harness configuration for any Blueprint requirement | Configuration excerpts showing none | FR-07 |
| AC-07 | When Blueprint is unavailable, the recorded outcome lists the P-D25 requirement for an explicitly approved alternative workflow and does not mark any Blueprint-required verification as satisfied | Documentation review | Register and testing-document entries | FR-08 |
| AC-08 | No credential, licence key or token appears in the committed diff | Secret scan of the diff | Scan command and result | FR-03, FR-06 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | No application logic |
| Architecture tests | no | No application layers are affected |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | no | No HTTP surface |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | No database behaviour |
| Manual PostgreSQL verification (operator, after cherry-pick) | no | No database interaction; Boost database tools are forbidden |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis interaction |
| Filament / Livewire | no | No component exists |
| Concurrency | no | No concurrent behaviour |
| External integration fakes | no | The licensing channel is the real activity being verified, under the approved decision |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | Generated-file ownership, read-only tool configuration, P-D25 record and secret scan (AC-02, AC-05, AC-07, AC-08) |
| Accessibility | no | No UI |
| Dependency acceptance | yes | Boost (and Blueprint, if available) resolution, licence review and audit; installed-version verification (AC-01, AC-03, AC-04) |
| Filament Blueprint | not required | This issue installs or records Blueprint; it plans no Filament resource. It establishes how Blueprint planning becomes runnable for later issues, or records that the P-D25 alternative is needed |
| Security audit | not required | Standard tier; no authorization, panel access or tenancy surface |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-04 | B | Ready: S0-T07. Alternative verification: decided before acceptance of any issue whose scope freeze requires Blueprint | No licence bypass; explicit operator decision on licensing, guideline strategy and any alternative |
| RISK-02 | — | — | Blocks only affected acceptance; unrelated work proceeds |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; OQ-04's licensing and guideline components block this issue, while its alternative-verification component is decided later for each affected issue. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Not applicable — no migrations |
| Additive changes | Development dependencies and generated guideline files only |
| Backfills | Not applicable |
| Data integrity | Not applicable |
| Environment and configuration | Production installs exclude development dependencies; Boost and Blueprint are never required at runtime. No credential is placed in any tracked file |
| Cache and configuration refresh | Not applicable |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Reverting the commit removes the tools and generated files; application behaviour is unaffected |
| Manual operational verification | Not applicable — no deployment in Stage 0 |

## Verification evidence

Filled in only when a task authorizes it, with executed results. Allowed outcomes: **Not run**, **Passed**, **Failed**, **Unverified**, **Accepted limitation**. An agent reports a manual part as **manual (PostgreSQL)** or **manual (Redis)** — neither an automated pass nor an automated failure — and the operator later records Passed or Failed for it.

| Criterion | Command or manual procedure | Outcome | Result detail | Evidence reference | Remaining limitation | Limitation decision |
| --- | --- | --- | --- | --- | --- | --- |
| AC-01 | Lockfile inspection (`packages-dev` entry; `composer validate --strict`, `composer audit --locked` on PHP 8.3) | Passed | `laravel/boost` v2.11.1 in `packages-dev`, root `require-dev` `^2.11.1`; register row records v2.11.1; validate and audit exit 0 | [DEP §11.21](../../development/dependencies-and-compatibility.md#1121-boost-and-blueprint-tooling-acceptance-s0-t07); register §10.3 | None | Not applicable |
| AC-02 | Installed-source review (`Laravel\Boost\Mcp\Boost::filterPrimitives()`, `ToolRegistry`, key `boost.mcp.tools.exclude`) and the recorded strategy | Passed | Enforced by configuration: `config/boost.php` excludes `tinker`, `database-query`, `database-schema` and disables rules (`record-rule`); the historical isolated MCP `tools/list` confirmed their absence (accepted by D44). The C14 / P-D49 restriction, with the D44 amendment (MCP disabled by default; no documentation search without TLS certificate verification), is also recorded procedurally in the installed contract (Boost tool policy) | [DEP §11.21](../../development/dependencies-and-compatibility.md#1121-boost-and-blueprint-tooling-acceptance-s0-t07); [ENV §6.1](../../development/local-environment.md#61-laravel-boost-and-agent-guidelines-s0-t07); `.ai/guidelines/decision-gate-contract.md` | With MCP disabled (D44) the generated `boost` guideline no longer recommends the database tools or documentation search; generated skills still mention `search-docs`, overridden by the contract's precedence statement and D44. MCP client activation unverified | D44 (operator decision) |
| AC-03 | Lockfile and diff review; run log review | Passed | Blueprint not installed (D42); S0-T01 HTTP 401 evidence reused, attempt not repeated. No `auth.json`, `COMPOSER_AUTH`, licensed repository or manifest workaround in the diff or worktree | [DEP §11.21](../../development/dependencies-and-compatibility.md#1121-boost-and-blueprint-tooling-acceptance-s0-t07); DEP §11.9 | Blueprint unavailable | D42 (operator decision) |
| AC-04 | Installed-source inspection | Not run | Condition not met: Blueprint is not installed, so no installed skill name or guideline location exists to verify | [DEP §11.21](../../development/dependencies-and-compatibility.md#1121-boost-and-blueprint-tooling-acceptance-s0-t07) | Security-audit skill name unverified | Activation and FR-04 verification by a later approved task |
| AC-05 | Re-run of the authorized commands (`boost:update --no-discover`; `boost:install --guidelines --skills --no-interaction`) and byte comparison of all generated files | Passed | Corrective round (D44): `boost.json` and the `CLAUDE.md` block regenerated by the supported interactive `boost:install` without the MCP feature; the generated `.mcp.json` removed (no MCP configuration is committed). Every generated file byte-identical after each re-run, and no `.mcp.json` recreated; the generated contract section equals its source apart from Boost's blank-line formatting. Re-run in the task worktree itself, because the run's operator decision D38 forbids scratch clones or extra worktrees | [DEP §11.21](../../development/dependencies-and-compatibility.md#1121-boost-and-blueprint-tooling-acceptance-s0-t07); [ENV §6.1](../../development/local-environment.md#61-laravel-boost-and-agent-guidelines-s0-t07) | None | Not applicable |
| AC-06 | Review of CI and harness configuration for any Blueprint requirement | Passed | No CI configuration exists yet (S0-T08); `composer.json`, `phpunit.xml`, `tests/` and `phpstan.neon` contain no Blueprint reference; `composer quality` exits 0 without Blueprint (103 passed, 4 `pgsql` skipped) | [DEP §11.21](../../development/dependencies-and-compatibility.md#1121-boost-and-blueprint-tooling-acceptance-s0-t07) | S0-T08 not yet implemented | Not applicable |
| AC-07 | Documentation review | Passed | P-D25 requirement recorded; no Blueprint-required verification marked satisfied | [TQG §8](../../development/testing-and-quality-gates.md#8-blueprint-security-audit-and-decision-triggers); [DEP §11.21](../../development/dependencies-and-compatibility.md#1121-boost-and-blueprint-tooling-acceptance-s0-t07); register §10.3 | Alternative workflow undecided per affected issue | P-D25 (decided per affected issue) |
| AC-08 | Secret scan of the committed diff (pattern scan for keys, tokens, passwords, private keys, credentialed URLs, `auth.json`) | Passed | No credential, licence key or token; only documentation placeholders | S0-T07 implementation report | None | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [infrastructure-and-integrations.md §3](../../architecture/infrastructure-and-integrations.md#3-runtime-stack-and-dependency-status); [testing-and-quality-gates.md §8](../../development/testing-and-quality-gates.md#8-blueprint-security-audit-and-decision-triggers) |
| Stage plan | [stage-0-foundation.md](../../plans/stage-0-foundation.md) |
| Related issues | [S0-T02](S0-T02-laravel-application-skeleton.md), [S0-T05](S0-T05-filament-and-frontend-toolchain.md) (prerequisites); every issue whose scope freeze requires Blueprint planning or a security audit |
| Related specifications | [S0-T05](S0-T05-filament-and-frontend-toolchain.md); [S0-T08](S0-T08-continuous-integration.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | Compatibility register tooling rows; [testing-and-quality-gates.md §8](../../development/testing-and-quality-gates.md#8-blueprint-security-audit-and-decision-triggers), as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
