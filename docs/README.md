# BajaTravel Phase 1 — Documentation Index

> **Status: documentation entry point.** This index links the Phase 1 planning documentation and summarizes how to use it. It records no implementation and no gate outcome. No implementation issue is Ready, implemented, verified or Done. Acceptance of PRE-003 is the operator's decision at its Decision Gate and is not recorded here.

## 1. Project and Phase 1 scope

BajaTravel (repository `ruta-baja`) is the administrative and data foundation of a destination-specific AI travel assistant for Baja California. Phase 1 builds one Laravel application with three Filament panels, publishing and moderation workflows, privacy controls, search and embedding infrastructure, and a minimal offline-capable PWA page. Phase 1 scope, exclusions and the eight delivery stages are defined in the [architecture overview](architecture/overview.md) and the [roadmap](plans/README.md#2-phase-1-objective-and-exclusions).

## 2. Authoritative source hierarchy

The [architecture overview](architecture/overview.md) defines the order of authority. In short:

1. [SPEC](<BajaTravel — Phase 1 Architecture Specification.2.md>) v1.2, the original architecture specification (preserved verbatim), and its [summary](<Travel Assistant — Admin Architecture Summary.md>).
2. Approved PRE-003 decisions and amendments, recorded in [decision-traceability.md](decisions/decision-traceability.md).
3. The current Decision Gate guidelines, [`decision-gate-template.md`](../decision-gate-template.md) at the repository root (updated by P-D49).
4. The derived documents below. They never override a higher source, and they do not answer open questions.

## 3. Architecture documentation

| Document | Area |
| --- | --- |
| [overview.md](architecture/overview.md) | System context, authority, glossary, cross-cutting decisions |
| [data-model.md](architecture/data-model.md) | Canonical database dictionary |
| [identity-and-authorization.md](architecture/identity-and-authorization.md) | Users, roles, panels, authentication |
| [filament-panels-and-resources.md](architecture/filament-panels-and-resources.md) | Panel resources and authorization reference |
| [catalog-and-taxonomy.md](architecture/catalog-and-taxonomy.md) | Catalog content, categories, tags |
| [moderation-and-publication.md](architecture/moderation-and-publication.md) | Approval requests, publication, eligibility, instant edits |
| [media-and-storage.md](architecture/media-and-storage.md) | Media visibility, staging and promotion |
| [travelers-trips-and-sharing.md](architecture/travelers-trips-and-sharing.md) | Visitors, trips, saved items, sharing, guest claim |
| [privacy-and-security.md](architecture/privacy-and-security.md) | Data classes, consent, retention, erasure |
| [localization-geography-and-accessibility.md](architecture/localization-geography-and-accessibility.md) | Locales, geography, accessibility features |
| [ai-search-and-mcp.md](architecture/ai-search-and-mcp.md) | AI projection, embeddings, retrieval, widgets, MCP |
| [infrastructure-and-integrations.md](architecture/infrastructure-and-integrations.md) | Runtime, PostgreSQL, Redis, outbox, integrations |
| [pwa-and-offline-storage.md](architecture/pwa-and-offline-storage.md) | PWA shell and offline trip data |

## 4. Development and verification

| Document | Purpose |
| --- | --- |
| [issue-driven-development.md](development/issue-driven-development.md) | Issue lifecycle, readiness, gate workflow |
| [testing-and-quality-gates.md](development/testing-and-quality-gates.md) | Verification layers, required verification, release gate |
| [local-environment.md](development/local-environment.md) | Runtime targets, data services, isolation |
| [repository-conventions.md](development/repository-conventions.md) | Code, commit, worktree and review-file conventions |
| [dependencies-and-compatibility.md](development/dependencies-and-compatibility.md) | Package manifest and acceptance gates |

## 5. Stage plans

| Stage | Plan |
| --- | --- |
| 0 | [Foundation](plans/stage-0-foundation.md) |
| 1 | [Identity and Authorization](plans/stage-1-identity.md) |
| 2 | [Catalog and Taxonomy](plans/stage-2-catalog.md) |
| 3 | [Moderation and Media](plans/stage-3-moderation-and-media.md) |
| 4 | [Travel and Privacy](plans/stage-4-travel-and-privacy.md) |
| 5 | [AI Readiness](plans/stage-5-ai-readiness.md) |
| 6 | [Operations and PWA](plans/stage-6-operations-and-pwa.md) |
| 7 | [Release](plans/stage-7-release.md) |

## 6. Roadmap and dependency graph

The [roadmap](plans/README.md) holds the approved planning baseline, the [canonical issue graph](plans/README.md#8-canonical-issue-graph), the [conditional dependency and activation rules](plans/README.md#9-conditional-dependency-and-activation-rules), and the embedded [validator with its procedure](plans/README.md#10-dependency-validation-procedure). The graph is the only source of prerequisites.

## 7. Issue index and specification template

The [issue index](issues/README.md) lists all 94 issues with their canonical specification links, prerequisites and direct readiness blockers. Every specification follows the [specification template](issues/_template.md). External issues do not exist yet (PRE-004); every repository-issue reference is Unassigned.

## 8. Decisions and open questions

- [decision-traceability.md](decisions/decision-traceability.md) maps the original architecture decisions, PRE-003 decisions P-D1…P-D55 and amendments A-01…A-08 to documents and issues. P-D52 and P-D53 are [pending operator decisions](decisions/decision-traceability.md#73-pending-operator-decisions), not approved.
- [open-questions-and-risks.md](decisions/open-questions-and-risks.md) is the only register of open questions (OQ), deferred verification (VER) and risks (RISK), with the [issue-to-question index](decisions/open-questions-and-risks.md#4-issue-to-question-index-direct-blockers).

## 9. Operations and recovery

| Document | Purpose |
| --- | --- |
| [deployment-and-configuration.md](operations/deployment-and-configuration.md) | Environments, configuration, deployment |
| [queues-scheduler-and-monitoring.md](operations/queues-scheduler-and-monitoring.md) | Workers, scheduler, monitoring |
| [backup-restore-and-data-lifecycle.md](operations/backup-restore-and-data-lifecycle.md) | Backups, restore, retention and deletion |

## 10. Selecting the next implementation issue

Use the executable order from the [validator](plans/README.md#10-dependency-validation-procedure) for the selected scenario. An issue is a candidate only when its stage entry gate is open, every graph prerequisite is accepted and integrated, and the operator authorizes it. Planning-ID order is not an execution order. The procedure is in [issue-driven-development.md](development/issue-driven-development.md#4-stage-gates-and-readiness).

## 11. Readiness and unresolved decisions

A written specification is not readiness. An issue becomes Ready only at its own intake, under the [readiness rules](plans/README.md#7-individual-issue-readiness), once each direct Class B question is decided at the resolution point the register assigns. Class C questions block acceptance only. An agent never resolves an open question by choosing an answer: it stops and reports it.

## 12. Capability evaluations and conditional implementations

A mandatory capability evaluation (CE) produces an outcome. Its conditional implementation (CI) stays dormant, and blocks neither default execution nor stage exit, unless the operator approves activation. The mappings and optional edges are defined in the [roadmap](plans/README.md#9-conditional-dependency-and-activation-rules) and [issue-driven-development.md](development/issue-driven-development.md#6-conditional-capabilities).

## 13. Agent verification policy (P-D49)

Agents run automated tests only on PHP 8.3 with SQLite in-memory and in-process drivers (array cache and session, sync queue, array mailer, null broadcaster). PostgreSQL-specific DDL is guarded by the database driver, and the production PostgreSQL schema stays complete. In-process tests do not prove production-specific semantics. Details are in [testing-and-quality-gates.md](development/testing-and-quality-gates.md) and [local-environment.md](development/local-environment.md).

## 14. Operator-manual PostgreSQL and Redis verification

PostgreSQL and Redis behaviour is verified manually by the operator after cherry-picking, in an isolated verification environment, as each specification's manual acceptance criteria state. Agents never contact PostgreSQL, Redis or other services.

## 15. Authorization boundaries

- **PRE-003** produces this documentation. Its acceptance is the operator's Decision Gate outcome.
- **PRE-004** creates external issues, boards and milestones. It has not started.
- **Stage 0** and all application implementation start only after PRE-003 is accepted and integrated and the operator explicitly authorizes them.
