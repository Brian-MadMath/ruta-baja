# {{PLANNING-ID}} — {{Title}}

> **Template.** Copy this file to `docs/issues/stage-{n}/{planning-id}-{slug}.md`, replace every `{{…}}` placeholder and adjust every relative link for the new directory (see *Copying the template* below). Placeholders are intentional and are never completed requirements. Sections that do not apply are kept and marked **Not applicable — {{reason}}**. An unresolved material requirement is recorded as an open question reference (OQ-nn), never filled in with an invented answer. This template carries no live execution status: status, assignment and scheduling belong to the external tracker.

## Template usage guidance

| Topic | Rule |
| --- | --- |
| Copying the template | Relative links in this file resolve from `docs/issues/`. A specification lives one directory deeper, in `docs/issues/stage-{n}/`, so each relative link gains one `../`: for example `../plans/README.md` becomes `../../plans/README.md`, `../architecture/data-model.md` becomes `../../architecture/data-model.md`, `../development/…` becomes `../../development/…`, and the issue index `README.md` becomes `../README.md`. Links to the SPEC and TPL change the same way. Validate every link and anchor from the specification's final location before submitting it |
| One specification per issue | Exactly one canonical specification per planning ID, at the path given by the [canonical graph](../plans/README.md#8-canonical-issue-graph); never renamed for a tracker number |
| Permanent scope vs live status | This file holds durable scope, requirements, decisions and verification contracts. Progress, assignment and board state live in the tracker |
| Approved vs Ready | "Specification approval" is a property of this document. **Ready** additionally needs stage entry, accepted and integrated prerequisites, resolution of the direct Class B decision components the register assigns to this issue at their stated resolution points, and an authorized environment. Class C questions are acceptance-only, and a CE's own evaluation outcome never blocks that evaluation ([issue-driven-development.md](../development/issue-driven-development.md#5-lifecycle)) |
| Accepted vs integrated | Gate acceptance is not integration; the operator integrates manually |
| Stable identifiers | Functional requirements `FR-01…`, acceptance criteria `AC-01…`, scoped to this issue's planning ID (for example `S1-T19 AC-03`). After specification approval an identifier is never renumbered or reused; a retired identifier stays in its table, marked **Retired** with the reason and gate reference |
| Exclusions | Every specification lists explicit exclusions |
| Source vs unresolved | Source-defined requirements cite SPEC or the architecture; unresolved ones cite their OQ and resolution point |
| Evidence | Only executed results are recorded; nothing is pre-marked as passed |
| Mandatory capability evaluation (CE) | Scope is the evaluation and its recorded outcome (approved, rejected or deferred) in the CE outcome record; the outcome is never a readiness prerequisite of the evaluation that produces it. Use the register's question references for that specific evaluation; they differ between evaluations |
| Conditional implementation (CI) | All three CI specifications are written during PRE-003 whatever the evaluations later decide. A CI issue cannot become Ready until its evaluation's outcome is approved (and its other readiness prerequisites hold); once activated it becomes a prerequisite of S6-T16 and STAGE-6-EXIT. A rejected or deferred CI keeps its canonical specification and stays inactive |
| Risk tier | Use the planned tier from the [issue index](README.md); raise it if intake finds new risk; never lower it to avoid Blueprint, audit or verification requirements |
| Shared architecture | Link to `docs/architecture/` and [data-model.md](../architecture/data-model.md); do not copy full contracts or column lists |
| Verification environment | Automated tests run on PHP 8.3 with SQLite in-memory and in-process drivers only; agents never connect to PostgreSQL or Redis. Behaviour that depends on PostgreSQL or Redis is an issue-specific **manual (PostgreSQL)** or **manual (Redis)** check that the operator runs after cherry-picking ([testing-and-quality-gates.md §5](../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)) |
| Mixed acceptance criteria | When one criterion has both an automated part and a manual part, its Verification method names both ("Automated: … Manual (PostgreSQL): …"). It is reported part by part and is not Passed until the operator records a passing manual result. Split a criterion into a new stable ID only when the parts prove different behaviour |

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | {{S#-T##}} |
| Title | {{Title}} |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-{{n}}/{{planning-id}}-{{slug}}.md` |
| Stage or milestone | Stage {{n}} — see [stage plans](../plans/README.md#3-stage-navigation) |
| Task type | {{feature, chore, investigation}} |
| Risk tier | {{Trivial, Standard, High-risk}} |
| Classification | {{Mandatory implementation (M), mandatory capability evaluation (CE), conditional implementation (CI)}} |
| Specification approval status | {{Draft, Approved — gate reference}} |
| Activation decision (CI only) | {{Evaluation issue and its recorded outcome, or Not applicable}} |
| Affected panels | {{Admin, Business, Account, PWA, none}} |
| Affected application areas and layers | {{for example Actions, Domain, Models, Filament, Jobs, migrations}} |

## Objective and context

- **Desired outcome:** {{observable outcome}}
- **Relevant existing architecture:** {{links to docs/architecture sections}}
- **Source authority:** {{SPEC lines, amendments}}
- **Behaviour that must be preserved:** {{list}}
- **Applicable approved decisions:** {{AG, AD, P-D, A-0n, B1-F references}}

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | {{IDs from the canonical graph}} |
| Own stage entry | STAGE-{{n}}-ENTRY |
| Conditional dependencies and activation | {{optional edges with their deciding OQ — inactive unless the deciding OQ establishes it; or Not applicable}} |
| Directly blocked issues | {{dependents from the canonical graph}} |
| Direct Class B decisions | {{OQ IDs from the register, with only the component assigned to this issue}} |
| Resolution points | {{per OQ, as the register states for this issue}} |
| Acceptance-only Class C verification | {{OQ IDs, or None}} |
| Evaluation outcomes (not readiness blockers) | {{for a CE: the question(s) this evaluation decides, which never block its own readiness; otherwise Not applicable}} |
| VER references | {{VER IDs}} |
| Other readiness prerequisites | {{for example approved environment}} |
| Prerequisite changes present in the authorized base | {{to be confirmed at intake; never assumed}} |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:** {{list}}
- **Explicitly excluded:** {{list}}
- **Preserved behaviour:** {{list}}
- **Expected deliverables:** {{list}}
- **Authorized documentation changes:** {{files, or None}}
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | {{requirement}} | {{SPEC or architecture reference}} |
| FR-02 | {{requirement}} | {{reference}} |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

Each subsection either states its requirements with canonical references or says **Not applicable — {{reason}}**.

### Database and migrations

{{tables and columns by reference to data-model.md; additive migrations; ordering}}

### Models and casts

{{models, casts, enums, states}}

### Relationships

{{relationships and morph aliases}}

### Constraints and indexes

{{CHECK, FK, unique, partial and other indexes}}

### Services and actions

{{actions with actor, authorization, validation and transaction boundaries}}

### Authorization and ownership

{{policies, scopes, contexts, panel admission}}

### Filament resources and UI behaviour

{{resources, pages, relation managers, actions; Filament 5 APIs}}

### Events and jobs

{{outbox events (source names only), jobs, idempotency}}

### External integrations

{{integration, fakes, sandbox requirements}}

### Cache and consistency

{{caching, invalidation, eligibility}}

### Privacy and security

{{data classification, encryption, redaction}}

### Accessibility

{{WCAG 2.2 AA target checks}}

### Localization and formatting

{{translations, locales, money, time}}

## Ordered implementation tasks

1. {{outcome-level task, after its prerequisites}}
2. {{task}}

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | {{result}} | {{test or manual procedure}} | {{evidence}} | {{FR-nn, decision}} |
| AC-02 | {{result}} | {{method}} | {{evidence}} | {{reference}} |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | {{yes, no}} | {{…}} |
| Architecture tests | {{yes, no}} | {{…}} |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | {{yes, no}} | {{…}} |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | {{yes, no}} | {{…}} |
| Manual PostgreSQL verification (operator, after cherry-pick) | {{yes, no}} | {{issue-specific checks and the criteria they complete}} |
| Manual Redis verification (operator, after cherry-pick) | {{yes, no}} | {{issue-specific checks and the criteria they complete}} |
| Filament / Livewire | {{yes, no}} | {{…}} |
| Concurrency | {{yes, no}} | {{sequential guard tests automated; real concurrent transactions are manual (PostgreSQL)}} |
| External integration fakes | {{yes, no}} | {{…}} |
| Authorized sandbox | {{yes, no}} | {{only when explicitly authorized}} |
| Other manual verification | {{yes, no}} | {{…}} |
| Accessibility | {{yes, no}} | {{…}} |
| Dependency acceptance | {{yes, no}} | {{…}} |
| Filament Blueprint | {{required, not required}} | {{a separate Blueprint prompt only for large UI work (a new resource with several pages or relation managers, a new panel, a multi-screen flow) or on operator request; otherwise the guidelines apply during implementation}} |
| Security audit | {{required, not required}} | {{High-risk authorization, panel-access or tenancy work: the last step of the implementation run; or a source-specific audit requirement}} |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual checks above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

For a mandatory capability evaluation only; otherwise **Not applicable — not an evaluation**. Nothing here is pre-filled: the outcome is recorded only after the operator decides.

| Field | Value |
| --- | --- |
| Evaluation criteria | {{criteria and the register questions that apply to this evaluation}} |
| Evidence reviewed | {{sources, reviews, tests}} |
| Identified risks and limitations | {{…}} |
| Recommended decision | {{approve, reject or defer, with reasons}} |
| Operator-approved outcome | {{Not yet decided, Approved, Rejected, Deferred}} |
| Decision reference | {{gate reference}} |
| Consequence for conditional implementation | {{approved: activates the already-specified CI issue, which may become Ready once its other readiness prerequisites hold, and becomes a prerequisite of S6-T16 and STAGE-6-EXIT; rejected or explicitly deferred: the CI issue keeps its canonical specification and stays inactive}} |

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| {{OQ-nn}} | {{B, C}} | {{point}} | {{…}} |
| {{RISK-nn}} | — | — | {{…}} |

Remaining assumptions: {{None, or listed}}. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only, and a CE's own evaluation outcome never blocks that evaluation. This template settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | {{…}} |
| Additive changes | {{…}} |
| Backfills | {{…}} |
| Data integrity | {{…}} |
| Environment and configuration | {{…}} |
| Cache and configuration refresh | {{…}} |
| Workers and scheduler | {{…}} |
| External side-effect recovery | {{…}} |
| Safe rollback boundary | {{non-destructive by default}} |
| Manual operational verification | {{…}} |

## Verification evidence

Filled in only when a task authorizes it, with executed results. Allowed outcomes: **Not run**, **Passed**, **Failed**, **Unverified**, **Accepted limitation**. An agent reports a manual part as **manual (PostgreSQL)** or **manual (Redis)** — neither an automated pass nor an automated failure — and the operator later records Passed or Failed for it.

| Criterion | Command or manual procedure | Outcome | Result detail | Evidence reference | Remaining limitation | Limitation decision |
| --- | --- | --- | --- | --- | --- | --- |
| AC-01 | {{…}} | Not run | {{…}} | {{…}} | {{…}} | {{gate reference, or Not applicable}} |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | {{links}} |
| Stage plan | {{link to docs/plans/stage-n-….md}} |
| Related issues | {{IDs}} |
| Related specifications | {{paths}} |
| Pull requests | Unassigned |
| Documentation affected | {{files, or None}} |
