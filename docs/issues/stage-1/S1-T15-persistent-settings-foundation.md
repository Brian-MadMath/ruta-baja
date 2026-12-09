# S1-T15 — Persistent settings foundation

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S1-T15 |
| Title | Persistent settings foundation |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-1/S1-T15-persistent-settings-foundation.md` |
| Stage or milestone | Stage 1 — [Identity and Authorization](../../plans/stage-1-identity.md) |
| Task type | feature |
| Risk tier | Standard |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None. No settings page or cluster is created; the Admin Settings cluster is S6-T01's |
| Affected application areas and layers | `spatie/laravel-settings` package acceptance and configuration, its upstream settings storage migration, the settings-class and settings-migration conventions consumers follow, a guard against secrets and provider/model identifiers in settings, test support for settings classes |

## Objective and context

- **Desired outcome:** the persistent settings infrastructure exists once, accepted and verified on PostgreSQL, with documented conventions for settings classes and settings migrations and an enforceable guard that keeps secrets and provider/model identifiers out of settings. No settings class, field or default is introduced here; each is added later by its first actual consumer.
- **Relevant existing architecture:** [infrastructure-and-integrations.md §6](../../architecture/infrastructure-and-integrations.md#6-persistent-settings) (classes, first-consumer table, amendments P-D18, P-D24, A-05); [data-model.md §7.4](../../architecture/data-model.md#74-settings); [dependencies-and-compatibility.md §4.1](../../development/dependencies-and-compatibility.md#41-selected-packages).
- **Source authority:** [SPEC][spec] L279 (settings classes, Settings cluster, no secrets or provider/model identifiers), L348 (settings packages, status T), L380 (package acceptance).
- **Behaviour that must be preserved:** secrets and provider/model identifiers stay in environment configuration, never in settings, exports, MCP or backups; no settings key, default or editable field is invented; settings mutations must be auditable (mechanism OQ-44a, decided later).
- **Applicable approved decisions:** P-D18, P-D24 and A-05 (infrastructure once; domain classes with first consumers), RISK-01.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S0-T03](../stage-0/S0-T03-postgresql-baseline-and-extensions.md), [S0-T06](../stage-0/S0-T06-quality-tooling-and-test-harness.md) |
| Own stage entry | STAGE-1-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue (the OQ-44a optional edge is S6-T01 → S3-T02) |
| Directly blocked issues | [S1-T11](S1-T11-business-registration-and-pending-admission.md), [S1-T12](S1-T12-locale-resolution.md), [S3-T03](../stage-3/S3-T03-approval-request-lifecycle.md), [S3-T08](../stage-3/S3-T08-media-library-and-image-processing.md), [S4-T01](../stage-4/S4-T01-visitor-identity-and-owner-context.md), [S4-T04](../stage-4/S4-T04-trip-sharing.md), [S4-T05](../stage-4/S4-T05-conversations-storage.md), [S4-T06](../stage-4/S4-T06-consent-ledger.md), [S4-T10](../stage-4/S4-T10-privacy-requests-and-export.md), [S4-T12](../stage-4/S4-T12-retention-policy-and-purge-jobs.md), [S5-T02](../stage-5/S5-T02-ai-provider-configuration.md), [S6-T01](../stage-6/S6-T01-settings-cluster.md), [S6-T10](../stage-6/S6-T10-consent-gated-analytics.md) |
| Direct Class B decisions | None in the register. This issue consumes no field decision; the OQ-44a audit mechanism and every OQ-44b settings-field component belong to the first consumers and S6-T01 |
| Resolution points | Not applicable — no direct decision |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-14 (settings package compatibility), VER-02 (upstream storage migration), VER-01 (resolution and audit at acceptance) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL verification environment for the manual checks |
| Prerequisite changes present in the authorized base | S0-T03 and S0-T06 accepted and integrated in the authorized base; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while S0-T03 or S0-T06 is not accepted and integrated |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Accepting `spatie/laravel-settings` under the acceptance procedure, including review of its upstream storage migration (VER-02) and compatibility tests (VER-14).
  - Configuring settings persistence on PostgreSQL and, if the installed version caches settings, the cache store and invalidation behaviour determined at intake from installed source.
  - Conventions for consumers: where settings classes and settings migrations live, how a class maps to one of the source-defined groups (General, Localization, AI, Privacy, Moderation, Media, Analytics), and how a consumer adds only its own fields and approved defaults.
  - An enforceable guard (an architecture test or equivalent determined at intake) plus a review rule ensuring no settings field holds a secret or a provider/model selection identifier.
  - Test support so consumers can test their settings classes on the PostgreSQL harness.
- **Explicitly excluded:**
  - Any settings class, field or default, including Localization (S1-T12, with S1-T11 for its own fields), Moderation (S3-T03), Media (S3-T08), Privacy (Stage 4 first consumers), AI (S5-T02), Analytics (S6-T10) and General (S6-T01).
  - `filament/spatie-laravel-settings-plugin`, the Admin Settings cluster, settings pages and settings permissions (S6-T01).
  - Choosing the settings audit mechanism (OQ-44a).
- **Preserved behaviour:** S0-T03 PostgreSQL baseline and S0-T06 harness unchanged.
- **Expected deliverables:** accepted package and storage migration, configuration, documented conventions, guard, test support, register entry update.
- **Authorized documentation changes:** fixed by the scope freeze. Expected: the settings conventions recorded in [infrastructure-and-integrations.md §6](../../architecture/infrastructure-and-integrations.md#6-persistent-settings) or [repository-conventions.md](../../development/repository-conventions.md), and the compatibility register entry.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | `spatie/laravel-settings` is accepted under the acceptance procedure, its upstream storage migration is reviewed, and its compatibility is verified with tests on PostgreSQL | [SPEC][spec] L348, L380; VER-14, VER-02 |
| FR-02 | Settings are persisted in PostgreSQL through the package storage; reading a settings class returns the stored values, and a written change is visible to subsequent reads, including when the installed version caches settings | [infrastructure-and-integrations.md §6](../../architecture/infrastructure-and-integrations.md#6-persistent-settings) |
| FR-03 | Documented conventions define the location and naming of settings classes and settings migrations and their mapping to the seven source-defined groups, and require each consumer to add only its own fields and approved defaults | P-D18, P-D24, A-05 |
| FR-04 | This issue introduces no settings class, field or default value | A-05; [SPEC][spec] L279 |
| FR-05 | An enforceable guard rejects a settings class that declares a secret or a provider/model selection identifier, and the review rule is documented for consumers | [SPEC][spec] L279; OQ-57 (related, owned elsewhere) |
| FR-06 | No settings Filament plugin, page, cluster or permission is installed or created | [Stage 6 plan](../../plans/stage-6-operations-and-pwa.md); [FIL §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel) |
| FR-07 | The foundation does not preclude the settings audit mechanism decided under OQ-44a; no audit mechanism is chosen | OQ-44a (owned by S6-T01 and the first audited mutation) |
| FR-08 | Consumers can test a settings class against the S0-T06 SQLite in-memory harness using the provided test support | [testing-and-quality-gates.md §5](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

Creates the package-owned settings storage table through the upstream migration (columns upstream; [data-model.md §7.4](../../architecture/data-model.md#74-settings); VER-02, VER-14). No settings migration that inserts a property is written here; consumers write their own settings migrations under the conventions.

### Models and casts

Not applicable — the package manages storage; settings classes are added by consumers. Casting conventions for future settings properties are part of FR-03.

### Relationships

Not applicable — settings storage has no application relationships.

### Constraints and indexes

Upstream constraints as installed (VER-02). None added.

### Services and actions

Not applicable — no settings mutation action exists yet. Consumers that mutate settings later do so through actions that apply the OQ-44a audit decision.

### Authorization and ownership

Not applicable — no settings surface. Permission design for settings classes belongs to S6-T01.

### Filament resources and UI behaviour

Not applicable — no panel surface; the Filament settings plugin and pages are S6-T01's.

### Events and jobs

Not applicable — no events or jobs.

### External integrations

Not applicable — no external service.

### Cache and consistency

If the installed package version caches settings, the store and invalidation are configured so that a write is visible to the next read (FR-02); the store choice follows the S0-T04 Redis separation and is determined at intake from installed source, without assuming a package API.

### Privacy and security

Risk: secrets or provider/model identifiers placed in settings would leak into Filament, exports, MCP or backups. Mitigation: FR-05 guard and review rule. Settings never hold traveler data.

### Accessibility

Not applicable — no user interface.

### Localization and formatting

Not applicable — no settings fields; Localization fields are S1-T12's.

## Ordered implementation tasks

1. Confirm the integrated S0-T03 and S0-T06 baseline and the authorized environment.
2. Accept the package and review its storage migration (FR-01).
3. Configure persistence and any caching behaviour per installed source (FR-02).
4. Document the class and migration conventions (FR-03, FR-04).
5. Implement the secret and provider/model guard (FR-05).
6. Provide test support and verify on PostgreSQL (FR-08); confirm no plugin or audit mechanism is introduced (FR-06, FR-07).

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The package resolves to a stable version, `composer audit` is clean or findings are recorded, and its storage migration is reviewed against the dictionary | Dependency acceptance procedure | Resolution and audit output; migration review | FR-01; VER-01, VER-02 |
| AC-02 | A test-only settings class (defined in the test suite, not committed as an application class) persists a value to PostgreSQL and reads it back; a subsequent write is visible to the next read | Automated (PHP 8.3, SQLite in-memory): integration test (PostgreSQL-only parts skip on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: persist and read back a test value on the verification database; expected: the value round-trips and the next read sees the latest write; evidence: query output | Test output; operator-recorded query output | FR-01, FR-02, FR-08; VER-14 |
| AC-03 | The conventions document states class and migration locations, group mapping and the first-consumer rule | Documentation review | Document excerpt | FR-03 |
| AC-04 | The application contains no settings class or settings migration inserting a property | Repository search | Search output | FR-04 |
| AC-05 | A test settings class declaring a secret-like or provider/model selection field is rejected by the guard | Architecture or equivalent test with a deliberately failing fixture | Failing-fixture output | FR-05 |
| AC-06 | `composer.json` does not require `filament/spatie-laravel-settings-plugin`, and no settings page, cluster or permission exists | Dependency and route review | Require list; route and page listing | FR-06 |
| AC-07 | No settings audit mechanism or package is introduced | Dependency and code review | Review note | FR-07; OQ-44a |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Settings behaviour is storage-bound; the guard is an architecture-level check |
| Architecture tests | yes | Proves the secret and provider/model guard (AC-05) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | no | No HTTP surface |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Proves persistence and read-after-write on real PostgreSQL by the operator (AC-02; VER-14) |
| Manual Redis verification (operator, after cherry-pick) | yes | Conditional on intake: if the installed version caches settings on real Redis by the operator, read-after-write and invalidation are proved on real Redis by the operator as part of AC-02; if it does not, intake records this row as not applicable with the evidence. Automated tests use the in-process drivers, with failing fakes for fail-closed paths |
| Filament / Livewire | no | No panel surface |
| Concurrency | no | No mutation action exists yet |
| External integration fakes | no | No external service |
| Authorized sandbox | no | No external service |
| Other manual verification | yes | Review of the conventions document (AC-03) |
| Accessibility | no | No user interface |
| Dependency acceptance | yes | Package acceptance and migration review (AC-01; VER-14) |
| Filament Blueprint | not required | No Filament resource, page, schema, table or action |
| Security audit | not required | Standard tier; no authorization, panel access or tenancy surface |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-44a (related; owned by S6-T01 and the first audited mutation) | B | Ready: the first issue that performs an audited settings mutation, and S6-T01 | Foundation does not preclude any mechanism |
| OQ-44b components (related; owned by first consumers) | B | Each component's own resolution point (for example OQ-44b-LOC: Ready: S1-T12) | No fields introduced here |
| RISK-01 | — | — | No temporary settings mechanism |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; this issue has none. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Upstream settings storage migration before any consumer's settings migration |
| Additive changes | New table and configuration only |
| Backfills | Not applicable |
| Data integrity | No settings rows are created by this issue |
| Environment and configuration | Package configuration committed; no secret involved |
| Cache and configuration refresh | Configuration cache refreshed on deployment; settings cache behaviour per installed version |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Code rollback leaves the empty storage table in place; it is never dropped by rollback |
| Manual operational verification | Not applicable — no runtime settings exist yet |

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
| Architecture references | [infrastructure-and-integrations.md §6](../../architecture/infrastructure-and-integrations.md#6-persistent-settings); [data-model.md §7.4](../../architecture/data-model.md#74-settings) |
| Stage plan | [stage-1-identity.md](../../plans/stage-1-identity.md) |
| Related issues | [S1-T12](S1-T12-locale-resolution.md) and [S1-T11](S1-T11-business-registration-and-pending-admission.md) (Localization), [S3-T03](../stage-3/S3-T03-approval-request-lifecycle.md) (Moderation), [S3-T08](../stage-3/S3-T08-media-library-and-image-processing.md) (Media), [S4-T01](../stage-4/S4-T01-visitor-identity-and-owner-context.md)/S4-T04/S4-T05/S4-T06/S4-T10 (Privacy), [S5-T02](../stage-5/S5-T02-ai-provider-configuration.md) (AI), [S6-T10](../stage-6/S6-T10-consent-gated-analytics.md) (Analytics), [S6-T01](../stage-6/S6-T01-settings-cluster.md) (Settings cluster) |
| Related specifications | [`docs/issues/stage-1/S1-T12-locale-resolution.md`](S1-T12-locale-resolution.md), [`docs/issues/stage-6/S6-T01-settings-cluster.md`](../stage-6/S6-T01-settings-cluster.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | Settings conventions and register entry, as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
