# Repository Conventions

> **Status: approved planned conventions.** No application, tooling configuration, formatter or static-analysis setup exists in this repository. These conventions bind future implementation issues; their tooling is established by Stage 0 issues and has not been verified.

## 1. Purpose and scope

Repository-wide engineering conventions for BajaTravel (`ruta-baja`): architectural layering, directory structure, naming that the sources actually establish, persistence conventions, quality tooling, documentation ownership and the Git workflow. Domain behaviour is owned by `docs/architecture/`; this document does not restate it.

Only conventions established by [SPEC][spec], [SUM][sum], [TPL][tpl] or the accepted architecture are recorded. Anything else is an implementation decision of the owning issue, made within the repository's own conventions once they exist.

## 2. Source authority

| Source | Contributes |
| --- | --- |
| [SPEC][spec] §1–§2, §4, §17–§18 | Modular monolith, directory structure, persistence conventions, tooling |
| [SUM][sum] L33–49 | Supporting defaults: per-panel base classes, strict model mode, PHP backed enums |
| [TPL][tpl] §7, §7.1, C2–C9, C13, C14 | Engineering principles, documentation hierarchy, worktree and Git rules (updated guidelines, P-D49) |
| Accepted architecture | [overview.md](../architecture/overview.md), [data-model.md](../architecture/data-model.md), [filament-panels-and-resources.md](../architecture/filament-panels-and-resources.md) |

## 3. Architecture and layer responsibility

**Contract** ([SPEC][spec] L25; [overview.md](../architecture/overview.md#41-layer-responsibilities-and-dependency-direction)):

- One Laravel application, one deployment, one PostgreSQL database, one identity model, three Filament panels, shared domain services, Redis queues, separate public and private media storage.
- Dependency direction is inward: UI → Actions → Domain → Models. Lower layers never depend on Filament; models never read the current panel (L71).
- Filament is the management interface, not the owner of business logic. Future web, API, MCP and AI tools call the same authorized application services.
- Excluded: microservices, a second frontend architecture, Filament tenancy or any other tenancy system.

No layer, abstraction or pattern beyond these is introduced because it is theoretically cleaner (TPL §7, "Smallest safe change").

## 4. Directory structure

The approved structure is SPEC L48–69, reproduced in [overview.md](../architecture/overview.md#33-planned-application-directory-structure). Established names:

| Location | Purpose |
| --- | --- |
| `app/Ai/{Agents,Tools,Retrieval,Embeddings}` | AI services (Phase 1: services only) |
| `app/Domain/{Identity,Catalog,Moderation,Travel,Privacy,Media,Search}` | Domain services and projections |
| `app/Actions/` | Transactional use cases, by domain |
| `app/Enums`, `app/Models`, `app/Policies`, `app/States`, `app/Observers` | Value domains, persistence, authorization, state transitions |
| `app/Filament/Resources/BaseResource.php` and `AdminResource.php`, `BusinessResource.php`, `AccountResource.php` | Base resource hierarchy |
| `app/Filament/{Admin,Business,Account}/{Clusters,Resources,Pages,Widgets}` | Panel surfaces |
| `app/Filament/Shared/{Model}/{Forms,Tables,Infolists,RelationManagers}` | Shared builders |
| `app/Filament/Support/PanelContext.php` | Presentation context |
| `app/Providers/Filament/{Admin,Business,Account}PanelProvider.php` | Panel providers |
| `app/Settings`, `app/Jobs`, `app/Events`, `app/Listeners`, `app/Http/Middleware` | Settings classes, queued work, events, middleware |
| `config/ai.php`, `filesystems.php`, `permission.php`, `filament-shield.php` | Named configuration |
| `routes/web.php`, `routes/console.php` | Routes |
| `database/migrations`, `factories`, `seeders` | Schema and test data |
| `resources/views/pwa/` | PWA views |
| `tests/Feature`, `tests/Unit`, `tests/Architecture` | Test suites |

Action names established by SPEC L73 (`RegisterBusiness`, `SubmitRevision`, `ApproveRequest`, `RejectRequest`, `PublishContent`, `SuspendBusiness`, `ClaimVisitorData`, `ShareTrip`, `RevokeTripShare`, `DeleteTravelerAccount`, `AttachMedia`) and the CLI command `app:super-admin {email} [--revoke]` (L126) are preserved. Other class, namespace and command names are decided by their owning issues.

## 5. Models, policies and Filament resources

| Convention | Rule | Source |
| --- | --- | --- |
| One model, one policy | One Eloquent model and one policy per domain entity; stable permission keys per model across panels | SPEC L71, L124 |
| Strict Eloquent mode | Enabled | SPEC L35; SUM L48 |
| Enums and states | PHP backed enums for approved status and type contracts, stored as text with CHECK constraints where practical; Spatie model-state classes own transitions | SPEC L105; SUM L49 |
| Thin resources | Resources declare model, navigation, scope, allowed actions and shared builders; no business rules in closures | SPEC L71; TPL §7 Filament |
| Base resources | Every resource extends `AdminResource`, `BusinessResource` or `AccountResource`, which apply server-side scope | SPEC L71; SUM L35 |
| Shared builders | Take a `PanelContext`; never authorize through UI visibility | SPEC L71 |
| Contexts | `BusinessContext` and `OwnerContext` resolve ownership server-side; posted IDs are never ownership evidence | SPEC L77–78 |
| Page conventions | List and view pages; create/edit in slide-overs; relation managers on view pages; settings, auth and profile pages native | SPEC L99 |
| Filament 5 | Filament 5 APIs (schemas in `Filament\Schemas`, actions under `Filament\Actions`); never Filament 3 patterns; verify against installed source | TPL §2, §7 |
| Livewire and Tailwind | Livewire 4 for custom components; Tailwind CSS 4 through Vite for custom styles | TPL §7 |

Detail: [filament-panels-and-resources.md](../architecture/filament-panels-and-resources.md).

## 6. Actions, transactions, events and jobs

**Contract** ([SPEC][spec] L73; amendment A-01; [overview.md](../architecture/overview.md#45-transaction-boundaries)):

1. Each action receives an explicit actor and context, authorizes and validates its own input; form hooks are adapters, not the only enforcement point.
2. An action opens one database transaction: lock, check versions and ownership, validate, write, record required activity entries and persist required outbox events.
3. External I/O never runs inside the transaction. Side effects of committed changes run after commit through the outbox and queued jobs. Safe preconditions (for example Turnstile verification) may run before the transaction.
4. Jobs and listeners are idempotent and version-aware; exactly-once execution is never assumed.
5. Hard privacy boundaries live in services, where `Gate::before` cannot bypass them (L124).

## 7. Database conventions

**Contract** ([SPEC][spec] L105; [data-model.md](../architecture/data-model.md#3-conventions)):

| Topic | Convention |
| --- | --- |
| Engine | PostgreSQL is the only production database; PostgreSQL features (CHECK, partial unique, JSONB, identity generation, PostGIS, pgvector, tsvector, unaccent) are used directly in the production schema; no portability layer and no other production engine (TPL §7 Data services) |
| Agent-test compatibility | Migrations also run on SQLite in-memory for agent tests (P-D49): PostgreSQL-only DDL is guarded by the connection driver and runs only on `pgsql`; the PostgreSQL branch stays complete and is the production schema. No constraint or index is removed from it, and no duplicate or compatibility migration is invented in advance ([testing-and-quality-gates.md §5.2](testing-and-quality-gates.md#52-postgresql-only-behaviour-on-sqlite)) |
| Keys | `bigint` primary keys `GENERATED BY DEFAULT AS IDENTITY` (D53); immutable unique `public_id` ULID on externally addressable records, stored as `char(26)` lowercase Crockford base32 with a format CHECK (D52). Models use `App\Models\Concerns\HasPublicUlid` (assignment at insert, `public_id` route key, immutability) and never list `public_id` as fillable |
| Nullability | Only columns marked `?` in SPEC are nullable |
| Foreign keys | Supporting index on every FK; RESTRICT by default; CASCADE only for true dependents; SET NULL for retained non-personal references |
| CHECKs | Ownership, non-negative values, date order, enum values; owner XOR where SPEC defines it |
| Translations | `jsonb` keyed `es`/`en`/`fr` |
| Time | UTC `timestamptz`; civil dates as `date`; IANA timezone names |
| Morphs | Stable allowlisted aliases, never class names |
| Package tables | Follow upstream migrations (VER-02); application extensions are separate migrations |
| Canonical schema | [data-model.md](../architecture/data-model.md) is the sole column dictionary (P-D13) |

**Migration discipline** (TPL §7 Database):

- Prefer additive, reversible migrations; historical migrations are not rewritten.
- Later changes to an existing table are additive (for example Stage 5 `widget_id` FKs, P-D16; `search_*` columns, S5-T04).
- Each migration is reviewed for nullability, defaults, indexes, constraints, cascades, soft deletes, existing data, lock duration and deployment sequencing. Destructive or irreversible changes and backfills are flagged in the scope freeze.
- Rollback is reviewed for every migration; a non-reversible migration states why.
- Agents run migrations only on SQLite in-memory after the configuration preflight ([local-environment.md](local-environment.md#7-preflight-before-migrations-or-integration-tests)); the production PostgreSQL migration path is verified manually by the operator after cherry-picking (manual (PostgreSQL)).

## 8. Quality, localization, accessibility and secrets

| Topic | Convention | Source |
| --- | --- | --- |
| Tests | Pest; feature, unit and architecture suites on PHP 8.3 with SQLite in-memory and in-process drivers; PostgreSQL-specific tests skip unless the driver is `pgsql`; PostgreSQL and Redis behaviour verified manually by the operator | SPEC L35; TPL C7; P-D49 |
| PHP compatibility | Code runs on PHP 8.3: no PHP 8.4+ syntax or functions (for example property hooks, asymmetric visibility, `new` without parentheses in member chains, `array_find`, `array_any`) | TPL §7 Code quality, C2; P-D49 |
| Static analysis | Larastan | SPEC L35 |
| Formatting | Pint, run only on files the task changed | SPEC L35; TPL C9 |
| Testing responsibility | Code and its tests in the same squashed commit; never weaken a valid test | TPL C4, C7 |
| Localization | User-facing strings through the repository's translation mechanism; content languages es/en/fr; UI locales per [localization-geography-and-accessibility.md](../architecture/localization-geography-and-accessibility.md#31-languages-and-locales) | SPEC L42, L107; TPL §7 |
| Accessibility | WCAG 2.2 AA as the implementation target; labelled fields, text state badges, keyboard-operable clusters | SPEC L101, L312 |
| Secrets | Environment only; never committed, logged, exported or placed in settings | SPEC L279; TPL C6 |
| Log redaction | Prompts, payloads, secrets, precise location, raw IP and user agent kept out of logs wherever configurable | SPEC L258 |

Precise style rules beyond Pint's configured preset, and the exact Larastan level, are decided by S0-T06: Pint preset `laravel` (`pint.json`) and Larastan level 5 (`phpstan.neon`), approved by the operator as D39 ([testing-and-quality-gates.md §5.6](testing-and-quality-gates.md#56-quality-gates-and-run-procedure-s0-t06)).

## 9. Documentation

**Hierarchy** ([TPL][tpl] §7.1; P-D4):

| Directory | Owns |
| --- | --- |
| `docs/architecture/` | Permanent architecture, data model, domain contracts, invariants |
| `docs/development/` | Conventions, environments, dependency and testing policy, workflow |
| `docs/plans/` | Stage roadmaps, milestones, dependencies, entry and exit criteria |
| `docs/issues/` | One canonical specification per issue, in `stage-0/` … `stage-7/`, with `README.md` and `_template.md` |
| `docs/decisions/` | Approved decisions, traceability, open questions, risks |
| `docs/operations/` | Deployment, infrastructure, maintenance, recovery, runbooks |

Rules:

- Canonical issue path: `docs/issues/stage-{n}/{planning-id}-{slug}.md`. Specifications are never renamed for tracker numbers; `Repository issue: Unassigned` until a real URL exists.
- No competing sources of truth: architecture documents own shared contracts, issue specifications own issue scope, stage plans own sequencing, the tracker owns live status.
- Link between repository documents with relative Markdown links; do not duplicate complete requirements.
- The original sources ([SPEC][spec], [SUM][sum], [TPL][tpl]) are preserved unchanged (P-D3). Amendments are recorded in the architecture and decision documents, never by editing a source.
- **Documentation bootstrap exception** (TPL C8): only the documentation foundation task, under an approved hierarchy, establishes these conventions without a further location decision. Ordinary tasks follow the existing conventions.

## 10. Git workflow

**Contract** ([TPL][tpl] C3, C4, C13; P-D8 as updated by P-D49):

| Rule | Detail |
| --- | --- |
| One task, one worktree | Each task has exactly one worktree for its whole life, at `<primary checkout>/.worktrees/<task-slug>`, on the task branch `agent/<task-slug>`. The task's first agent prompt creates it (`git -C <primary checkout> worktree add .worktrees/<task-slug> -b agent/<task-slug> <base branch>`); every later prompt reuses it |
| No other worktree | Agents never create a second worktree, never place one outside `.worktrees/`, and never use agent features that create worktrees by themselves (subagent worktree isolation, `--worktree` modes, parallel or background writers). Subagents work read-only in the task worktree |
| No removal | Agents never remove or prune worktrees or delete the task branch; the operator removes the worktree after the task is Done |
| Ignore rule | `.worktrees/` must be ignored by the primary checkout; if it is not, the agent adds `/.worktrees/` to the local, untracked `.git/info/exclude` and reports it. The tracked `.gitignore` is not edited for this without authorization |
| Primary checkout | Read-only for agent work: reading files, reading installed `vendor/` source and read-only Git commands |
| Branch prefix | `agent/` (TPL PROJECT SETTINGS) |
| Reuse | A reused worktree must be at the exact expected HEAD; on mismatch the agent stops |
| Base recording | The base branch SHA and primary checkout status are recorded at the start |
| Commit plan | Cherry-pick ready means squashed: before every report the task branch is squashed to the approved commit plan — by default exactly one commit on the recorded base SHA (`git reset --soft <base SHA>` on the task branch, then one commit), or a split plan maintained with fixup commits and autosquash. No WIP, fix-up or merge commit reaches a report |
| Frozen commits | Until the gate accepts the task the branch may be reshaped, including commits shown in earlier reports; from ACCEPT on, the commits are frozen. Commits a prompt declares accepted or frozen are never rewritten. Base-branch commits are never pulled into the task branch |
| Messages | Follow the repository's existing convention (inspect `git log --oneline -30`); the current history uses short imperative sentence-case subjects |
| Forbidden | Push, upstreams, remotes, tags, pull requests, `reset --hard`, `clean`, branch or worktree deletion, rewriting accepted or frozen commits |
| Review file | Every implementation and follow-up run ends with one review file on the operator's Desktop: `git format-patch --stdout <approved incremental base>..HEAD`, carrying the full commit messages and diff (C13) |
| Integration | Manual, by the operator (cherry-pick), followed by the operator's manual PostgreSQL and Redis checks; the gate writes the pull request message (TPL §11.1) |
| External trackers | No issue, board, assignment or comment changes without separate authorization |

Worktrees created before the `.worktrees/` convention was adopted are kept only where a prompt explicitly grandfathers them for that ongoing task; they are not a general convention.

Never committed: real environment files, credentials, database dumps or data, Redis persistence files, temporary service state, `vendor/`, `node_modules/`, unauthorized build output or local tooling files (TPL C4).

## 11. Tooling ownership

| Tooling | Owning issue (planned) |
| --- | --- |
| Dependency compatibility register | S0-T01 |
| Laravel skeleton and directory structure | S0-T02 |
| Filament, Livewire, Tailwind toolchain | S0-T05 |
| Pest, Larastan, Pint, test harness, strict-mode verification | S0-T06 |
| Strict Eloquent model mode enabled in application bootstrap | S0-T02 (P-D44) |
| Boost and Blueprint | S0-T07 |
| CI | S0-T08 |
| Model conventions, value types, morph aliases | S1-T16 |
| Base resources and shared builders | S1-T05 |

The dependency register (S0-T01), the skeleton with strict model mode (S0-T02), the Filament toolchain (S0-T05) and the Pest, Larastan, Pint and test-harness tooling (S0-T06) exist. Boost, Blueprint, CI, model conventions and base resources do not.

## 12. Related documents

Specifications citing this document (11): [S0-T02](../issues/stage-0/S0-T02-laravel-application-skeleton.md), [S0-T03](../issues/stage-0/S0-T03-postgresql-baseline-and-extensions.md), [S0-T05](../issues/stage-0/S0-T05-filament-and-frontend-toolchain.md), [S0-T06](../issues/stage-0/S0-T06-quality-tooling-and-test-harness.md), [S1-T01](../issues/stage-1/S1-T01-user-identity.md), [S1-T05](../issues/stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T12](../issues/stage-1/S1-T12-locale-resolution.md), [S1-T15](../issues/stage-1/S1-T15-persistent-settings-foundation.md), [S1-T16](../issues/stage-1/S1-T16-domain-value-types-and-model-conventions.md), [S1-T17](../issues/stage-1/S1-T17-business-and-category-foundation.md), [S3-T07](../issues/stage-3/S3-T07-published-catalog-eligibility.md). All specifications: [issue index](../issues/README.md); documentation map: [docs/README.md](../README.md).

[overview.md](../architecture/overview.md) · [local-environment.md](local-environment.md) · [testing-and-quality-gates.md](testing-and-quality-gates.md) · [issue-driven-development.md](issue-driven-development.md) · [decision-traceability.md](../decisions/decision-traceability.md)

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
[sum]: <../Travel Assistant — Admin Architecture Summary.md>
[tpl]: <../../decision-gate-template.md>
