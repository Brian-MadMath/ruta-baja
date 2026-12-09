# S5-T02 — AI provider configuration

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S5-T02 |
| Title | AI provider configuration |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-5/S5-T02-ai-provider-configuration.md` |
| Stage or milestone | Stage 5 — [AI readiness](../../plans/stage-5-ai-readiness.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (non-secret AI settings fields only, exposed by S6-T01 later); no provider or model selector anywhere |
| Affected application areas and layers | Laravel AI SDK installation and `config/ai.php`; environment-only provider and model selection and credentials; provider adapters behind application interfaces; the recorded Phase 1 provider review (OQ-33); non-secret AI settings fields; provenance capture helper |

## Objective and context

- **Desired outcome:** the Laravel AI SDK is installed and configured so live requests use only `AI_PROVIDER`, with OpenAI and Gemini credentials and chat and embedding model names from the environment only. The Phase 1 provider contractual and data-handling review for both providers is recorded as OQ-33 requires before any real external processing is authorized. Non-secret AI settings fields approved under OQ-44b-AI are introduced. No real provider call is made by this issue or its tests.
- **Relevant existing architecture:** [ai-search-and-mcp.md §4](../../architecture/ai-search-and-mcp.md#4-provider-configuration), [§4.1](../../architecture/ai-search-and-mcp.md#41-phase-1-provider-review-oq-33); [infrastructure-and-integrations.md §6](../../architecture/infrastructure-and-integrations.md#6-persistent-settings); [privacy-and-security.md §9](../../architecture/privacy-and-security.md#9-external-provider-boundaries).
- **Source authority:** [SPEC][spec] L33 (Laravel AI SDK), L279 (selection and secrets in env), L282–285 (variables), L258 (provider review); A-07.
- **Behaviour that must be preserved:** no provider or model selection or secret in Filament, exports, MCP or backups; provenance fields stay as defined (OQ-57); mocks never establish provider acceptance; no real provider calls in PRE-003 or in automated tests.
- **Applicable approved decisions:** A-07, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S0-T02](../stage-0/S0-T02-laravel-application-skeleton.md), [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md) |
| Own stage entry | STAGE-5-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S5-T05](S5-T05-dual-provider-embeddings.md), [S5-T07](S5-T07-question-analytics.md), [S6-T01](../stage-6/S6-T01-settings-cluster.md) |
| Direct Class B decisions | OQ-33, OQ-57, OQ-44b-AI |
| Resolution points | OQ-33: "Recorded by S5-T02; required before any authorized real external processing by S5-T05"; OQ-57: "Ready: S4-T05 (first affected). Release verification (S7-T02, S7-T04) consumes the approved decision; it does not reopen it"; OQ-44b-AI: "Ready: S5-T02" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-07 (Laravel AI SDK APIs and package migrations); VER-01; VER-14 |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S0-T02](../stage-0/S0-T02-laravel-application-skeleton.md), [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-33 | Mandatory before authorized real catalog embedding processing; a Phase 1 requirement; mocks do not establish acceptance; no real provider calls in PRE-003 | The recorded contractual and data-handling review for OpenAI and Gemini, covering processing region, retention and training controls, for Phase 1 catalog-only processing | Review record approved by the operator | No real external processing authorized; fakes only |
| OQ-57 | Source-required provenance fields kept; provider/model selection environment-only; secrets never exposed; no visibility or redaction policy preselected | Whether provenance captured by the helper may be displayed or exported | Decision | Provenance captured, displayed nowhere |
| OQ-44b-AI | No provider/model selection or secret in settings | The non-secret AI settings fields and defaults | Decision; settings test | No AI settings field |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Installation of `laravel/ai` after the dependency acceptance procedure (VER-01, VER-07), including review of any package migrations (VER-02).
  - `config/ai.php` reading `AI_PROVIDER`, `OPENAI_API_KEY`, `GEMINI_API_KEY`, `OPENAI_CHAT_MODEL`, `GEMINI_CHAT_MODEL`, `OPENAI_EMBED_MODEL`, `GEMINI_EMBED_MODEL` from the environment; names in the environment template, never values.
  - Application interfaces for chat and embedding so callers never depend on a concrete provider; provider fakes for tests.
  - Provenance helper returning provider and model of the configured live provider for records that must store them.
  - The OQ-33 review record for both providers.
  - Approved non-secret AI settings fields.
- **Explicitly excluded:**
  - Embedding generation (S5-T05), retrieval (S5-T06), conversations use (Phase 2).
  - Admin Settings cluster presentation (S6-T01).
  - Any real provider call or credential handling by an agent.
- **Preserved behaviour:** S1-T15 settings; S4-T05 provenance columns.
- **Expected deliverables:** package acceptance record, configuration, interfaces, fakes, provenance helper, settings fields, OQ-33 review record, tests.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | `laravel/ai` is installed only after the dependency acceptance procedure, with its APIs and any migrations verified against the installed version | [SPEC][spec] L33; VER-01, VER-07; [DEP §6](../../development/dependencies-and-compatibility.md#6-acceptance-procedure) |
| FR-02 | Live requests use only the provider named by `AI_PROVIDER` (`openai` or `gemini`); an unset or unknown value fails closed with a clear error | [SPEC][spec] L282–285 |
| FR-03 | Credentials and model names come only from the environment; no setting, Filament field, export, MCP tool or backup selection exposes or changes them | [SPEC][spec] L279; OQ-44b-AI |
| FR-04 | Callers use application interfaces; tests run only against fakes; no automated test can reach a real provider | A-07; P-D49 |
| FR-05 | The provenance helper reports provider and model for records that must store them; display and export follow OQ-57 | [SPEC][spec] L232, L264; OQ-57 |
| FR-06 | The OQ-33 review for both providers is recorded, and real external processing stays disabled until the operator authorizes it after the review | OQ-33; A-07 |
| FR-07 | Approved non-secret AI settings fields exist with approved defaults; none selects a provider or model | OQ-44b-AI |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

Not applicable.

### Models and casts

Not applicable.

### Relationships

Not applicable.

### Constraints and indexes

Not applicable.

### Services and actions

- `ChatProvider` and `EmbeddingProvider` interfaces bound from `AI_PROVIDER`; fake implementations for tests.
- A kill switch (configuration flag) that keeps real external processing off until authorized.

### Authorization and ownership

Not applicable.

### Filament resources and UI behaviour

Not applicable.

### Events and jobs

Not applicable.

### External integrations

- OpenAI and Gemini through the SDK; no call in this issue.

### Cache and consistency

- Configuration cached; provider switch requires configuration refresh and worker restart (S5-T06).

### Privacy and security

- Secrets never logged; provenance never includes credentials.

### Accessibility

No UI in this issue.

### Localization and formatting

Not applicable.

## Ordered implementation tasks

1. Confirm prerequisites and OQ-33, OQ-57, OQ-44b-AI decided or recorded as required.
2. Run the dependency acceptance procedure and install the SDK (FR-01).
3. Add configuration and fail-closed selection (FR-02, FR-03).
4. Add interfaces, fakes and the kill switch (FR-04, FR-06).
5. Add the provenance helper (FR-05).
6. Record the OQ-33 review (FR-06).
7. Add approved settings fields (FR-07).
8. Add tests.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The acceptance record exists before installation and the installed SDK version's APIs used by the interfaces are verified | Review of the acceptance record; Automated (PHP 8.3, SQLite in-memory): interface contract tests against the installed SDK | Record; test output | FR-01; VER-07 |
| AC-02 | With `AI_PROVIDER` unset or `azure`, resolving a provider throws a configuration error; with `openai` or `gemini`, the matching fake is resolved in tests | Automated (PHP 8.3, SQLite in-memory): unit tests | Test output | FR-02 |
| AC-03 | No settings class, Filament form, export, MCP tool or backup selection contains a provider, model or key field | Automated (PHP 8.3, SQLite in-memory): architecture test scanning settings and resource definitions; review of export and MCP allowlists | Test output | FR-03 |
| AC-04 | Running the full suite with network access blocked passes; any attempt to construct a real client in tests fails | Automated (PHP 8.3, SQLite in-memory): test-suite guard | Test output | FR-04 |
| AC-05 | The provenance helper returns the configured provider and model; no view renders them before OQ-57 | Automated (PHP 8.3, SQLite in-memory): unit and feature tests | Test output | FR-05 |
| AC-06 | The OQ-33 review record covers both providers; with the kill switch off, any real-processing path refuses to run | Review of the record. Automated (PHP 8.3, SQLite in-memory): feature test of the kill switch | Record; test output | FR-06 |
| AC-07 | The AI settings class contains exactly the approved fields with defaults and no selection field | Automated (PHP 8.3, SQLite in-memory): settings test against the decision | Test output | FR-07; VER-14 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Provider resolution and kill switch |
| Architecture tests | yes | No provider or model selection in settings or resources; callers depend on interfaces |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-02…AC-07 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | No database behaviour |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | If the SDK ships migrations: the operator runs them on PostgreSQL (VER-02) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour |
| Filament / Livewire | no | No Filament surface |
| Concurrency | no | None |
| External integration fakes | yes | Provider fakes for every test |
| Authorized sandbox | no | No provider sandbox is authorized; real calls require separate operator approval after OQ-33 |
| Other manual verification | yes | OQ-33 review record and package acceptance review |
| Accessibility | no | No UI |
| Dependency acceptance | yes | `laravel/ai` acceptance (VER-01, VER-07) |
| Filament Blueprint | no | No Filament UI |
| Security audit | yes | High-risk external data boundary: credentials, kill switch and provider isolation; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-33 | B | Recorded by S5-T02; required before any authorized real external processing by S5-T05 | No real processing before the recorded review and authorization |
| OQ-57 | B | Ready: S4-T05 (first affected). Release verification (S7-T02, S7-T04) consumes the approved decision; it does not reopen it | Provenance displayed nowhere |
| OQ-44b-AI | B | Ready: S5-T02 | No settings field |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Any reviewed SDK migrations before consumers |
| Additive changes | Package, configuration, settings fields |
| Backfills | Not applicable |
| Data integrity | Not applicable |
| Environment and configuration | Provider variables set per environment by the operator; values never committed |
| Cache and configuration refresh | Configuration cache refreshed after changes |
| Workers and scheduler | Restart workers after provider changes |
| External side-effect recovery | Not applicable — no real calls |
| Safe rollback boundary | Disabling the kill switch stops any external processing |
| Manual operational verification | Operator confirms environment variables and kill-switch state per environment |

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
| Architecture references | [ai-search-and-mcp.md §4](../../architecture/ai-search-and-mcp.md#4-provider-configuration) |
| Stage plan | [stage-5-ai-readiness.md](../../plans/stage-5-ai-readiness.md) |
| Related issues | [S5-T05](S5-T05-dual-provider-embeddings.md), [S5-T06](S5-T06-hybrid-retrieval-and-provider-switching.md), [S5-T07](S5-T07-question-analytics.md), [S6-T01](../stage-6/S6-T01-settings-cluster.md), [S7-T02](../stage-7/S7-T02-privacy-and-data-exposure-verification.md), [S7-T04](../stage-7/S7-T04-dependency-and-production-security-review.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
