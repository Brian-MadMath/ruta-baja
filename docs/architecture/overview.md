# Architecture Overview

> **Status: approved planned architecture.** This document describes the architecture that Phase 1 implementation issues must build. It is not a statement that any part of the application exists. At the time of writing, the repository contains only planning documents: there is no Laravel application, no `composer.json`, no `composer.lock`, no `vendor/`, no tests and no CI. Nothing described here has been implemented, installed or verified.

## 1. Purpose and scope

BajaTravel (repository `ruta-baja`) is the administrative and data foundation of a destination-specific AI travel assistant for Baja California. Phase 1 builds one Laravel application with three Filament panels, publishing and moderation workflows, privacy controls, search and embedding infrastructure, and a minimal offline-capable PWA page ([SPEC][spec] §1, L21–25).

This overview owns:

- the system-wide architectural shape, layer responsibilities and dependency direction;
- the shared access contracts (`BusinessContext`, `OwnerContext`, `PanelContext`, `PublishedCatalog`);
- the transaction and authorization boundary rules that every domain document relies on;
- the status vocabulary, source-authority rules and traceability namespaces used across `docs/architecture/`;
- the high-level stage sequence (the detailed stage plans are written in a later documentation batch).

Domain behaviour is owned by the domain documents listed in [§13](#13-related-architecture-documents). Complete column definitions are owned exclusively by [data-model.md](data-model.md).

### 1.1 Phase 1 objectives

| Objective | Owning document |
| --- | --- |
| One identity model with three isolated panels and source-defined authentication per panel | [identity-and-authorization.md](identity-and-authorization.md) |
| Catalog of businesses, places, experiences, offers and events with taxonomies | [catalog-and-taxonomy.md](catalog-and-taxonomy.md) |
| Non-disruptive moderation and publication through one `approval_requests` table | [moderation-and-publication.md](moderation-and-publication.md) |
| Media pipeline with private staging, WebP processing and approval-bound promotion | [media-and-storage.md](media-and-storage.md) |
| Guest-capable trips, saved items, conversations storage and revocable trip sharing | [travelers-trips-and-sharing.md](travelers-trips-and-sharing.md) |
| Consent, encrypted sensitive preferences, privacy requests, erasure and retention | [privacy-and-security.md](privacy-and-security.md) |
| AI readiness: published projection, full-text search, dual-provider embeddings, admin MCP | [ai-search-and-mcp.md](ai-search-and-mcp.md) |
| es/en/fr content, regional UI locales, fixed destinations, PostGIS, money, WCAG 2.2 AA | [localization-geography-and-accessibility.md](localization-geography-and-accessibility.md) |
| Redis topology, settings, outbox, webhooks, notifications, backups, health | [infrastructure-and-integrations.md](infrastructure-and-integrations.md) |
| One installable PWA with owner-scoped offline trip reading | [pwa-and-offline-storage.md](pwa-and-offline-storage.md) |
| Panel, cluster and resource conventions | [filament-panels-and-resources.md](filament-panels-and-resources.md) |

### 1.2 Phase 2 and excluded functionality

The following are **not** Phase 1 deliverables and must not be enabled by any Phase 1 issue ([SPEC][spec] §1 L23, §13 L268–275, §19 L427):

- public chatbot UI, public AI planner, itinerary UI, maps UI, routing;
- embeddable chatbot / external embeds (widgets exist as admin-managed records only);
- public API;
- bookings, payments, booking inventory, third-party inventory;
- public reviews;
- business-specific embeds or business-owned widgets;
- public sitemap (the package is listed for the future; the sitemap is deferred — P-D19).

Phase 2 may add these without changing identity, ownership, moderation or public-data contracts. Changing those foundations requires an explicit architecture revision ([SPEC][spec] L427).

## 2. Authority and implementation status

### 2.1 Source authority

| Rank | Source | Role |
| --- | --- | --- |
| 1 | [SPEC][spec] — *BajaTravel — Phase 1 Architecture Specification*, self-identified as **Version 1.2** (L5) | Approved application architecture |
| 2 | Operator-approved PRE-003 decisions (P-D1…P-D55; P-D52 and P-D53 pending, see [decision-traceability.md](../decisions/decision-traceability.md#71-decision-log)) and amendments A-01…A-08 | Clarify or amend SPEC where they say so |
| 3 | [SUM][sum] — *Travel Assistant — Admin Architecture Summary* | Supporting context, subordinate to SPEC |
| 4 | [TPL][tpl] — `decision-gate-template.md`, the current Decision Gate guidelines (P-D49); the historical `decision-gate-template-filament5-boost.md` is preserved in Git history | Development workflow and agent process (PRE-001, updated by P-D49) |
| 5 | Repository evidence | Actual implementation and installed-tooling status |

Where SUM and SPEC differ, SPEC wins. Examples: SUM says chat transcripts are deleted after 90 days (SUM L39); SPEC keeps conversations linked to a trip or explicitly kept (SPEC §12 L249). SUM says the offline page caches "saved trips" (SUM L17); SPEC caches the current owner's minimal itinerary view whenever the owner has at least one trip (SPEC §15 L303).

The source documents are preserved unchanged (P-D3). Amendments are recorded in these architecture documents, never by editing the sources.

### 2.2 Status vocabulary

Every architecture document uses these labels:

| Label | Meaning |
| --- | --- |
| **Contract** | Approved behaviour from SPEC v1.2 that implementation must satisfy. |
| **Amendment** | An operator-approved change to or clarification of SPEC wording (cites P-D / A-0x). Supersedes the conflicting SPEC wording. |
| **Planned** | The implementation issue that will deliver a contract; nothing exists yet. |
| **Unresolved (OQ-nn)** | A decision that is not yet made. It blocks the affected issues from becoming Ready; it must not be decided silently. |
| **Deferred verification (VER-nn)** | A check that can only run once dependencies or infrastructure exist. No VER check has run. |
| **Phase 2 / Excluded** | Outside Phase 1. |

"Planned", "implemented" and "verified" are distinct states. A contract is only **implemented** when its owning issue is accepted and integrated, and only **verified** when its required verification has actually run and passed. As of this document, every contract is planned only.

### 2.3 Traceability namespaces

| Namespace | Meaning | Example |
| --- | --- | --- |
| **AG n–m** | An original grouped architecture-decision range from [SPEC][spec] §19 (L407–421). Individual meanings inside a group are not inferred from list position. | AG 5–8 |
| **AD n** | An individual original decision that SPEC names explicitly. SPEC v1.2 names D28, D29, D34, D40, D41, D43, D49 and D50 (Changes table, L11–18). Written `AD28` etc. to avoid collision with P-D. | AD49 |
| **P-D n** | PRE-003 task decision (P-D1…P-D55; the operator log wrote D1…D55). | P-D15 |
| **A-0n** | Final approved PRE-003 amendment A-01…A-08. | A-04 |
| **PRE-001** | Workflow decisions reflected in the committed updated template. | — |
| **S{n}-T{nn}** | Stable Phase 1 implementation issue planning ID; canonical specification path `docs/issues/stage-{n}/{id}-{slug}.md` (written in a later batch). | S1-T19 |
| **OQ-nn / VER-nn** | Unresolved decision / deferred verification identifiers. The complete register is written in a later batch. | OQ-14b |

### 2.4 SPEC v1.2 review resolutions

SPEC v1.2 is "v1.1 with the review resolutions applied" (L5). The resolutions (L9–19) and where they land:

| Resolution | Source ref | Owning document |
| --- | --- | --- |
| One `approval_requests` table holding the staged payload; `content_revisions` removed (AD49) | L11 | [moderation-and-publication.md](moderation-and-publication.md), [data-model.md](data-model.md#approval_requests) |
| Outbox table kept (AD43) | L12 | [infrastructure-and-integrations.md](infrastructure-and-integrations.md) |
| PWA caches by default when the owner has at least one trip (AD41) | L13 | [pwa-and-offline-storage.md](pwa-and-offline-storage.md) |
| Revocable read-only share links in Phase 1 (AD28) | L14 | [travelers-trips-and-sharing.md](travelers-trips-and-sharing.md) |
| `trip_destinations` table kept (AD28) | L15 | [data-model.md](data-model.md#trip_destinations) |
| Encrypted lists of accessibility feature IDs and sensitive diet codes; lifestyle diets as tags; anonymous daily totals (AD29/AD34/AD50) | L16 | [privacy-and-security.md](privacy-and-security.md) |
| Offer banner, User avatar, `credit`, sizes 400/800/1600/og (AD40) | L17 | [media-and-storage.md](media-and-storage.md) |
| `accessibility_featurables` spelling | L18 | [data-model.md](data-model.md#accessibility_featurables) |
| Watchdog v5 and Facehash found; both behind a review gate | L19 | [infrastructure-and-integrations.md](infrastructure-and-integrations.md) |

### 2.5 Approved amendments to SPEC wording (summary)

| Amendment | Supersedes | Detail in |
| --- | --- | --- |
| Transactional outbox: outbox events are persisted atomically **inside** the domain transaction; external side effects run after commit (P-D15, P-D20, A-01) | SPEC §8 step 3 (L182) "Commit. Record the activity, then write outbox events" | [moderation-and-publication.md](moderation-and-publication.md), [infrastructure-and-integrations.md](infrastructure-and-integrations.md) |
| No offline caching of **any** share page, including the current owner's (P-D12) | SPEC §15 L304 "share pages of other owners" | [pwa-and-offline-storage.md](pwa-and-offline-storage.md) |
| Complete source-defined business schema, business-category foundation and admission foundation in Stage 1 (S1-T17); profile behaviour and interfaces in Stage 2 (S2-T07) (P-D14) | SPEC §18 L388 (businesses and categories in Stage 2) | [catalog-and-taxonomy.md](catalog-and-taxonomy.md) |
| Complete `approval_requests` schema in Stage 1, only `business_signup` activated (P-D21, A-02) | SPEC §18 L389 (approval_requests in Stage 3) | [moderation-and-publication.md](moderation-and-publication.md) |
| Activity logging established before first security-sensitive use (P-D17) | SPEC §18 L389 (audits and events in Stage 3) | [identity-and-authorization.md](identity-and-authorization.md) |
| Persistent settings infrastructure early; domain settings with first consumers (P-D18, P-D24, A-05) | SPEC §18 L392 (settings in Stage 6) | [infrastructure-and-integrations.md](infrastructure-and-integrations.md) |
| Outbox foundation in Stage 1 as S1-T19 (P-D20, A-01) | SPEC §18 L392 (outbox in Stage 6) | [infrastructure-and-integrations.md](infrastructure-and-integrations.md) |
| Conditional capabilities: mandatory evaluation, conditional implementation (P-D19, P-D25, A-06) | SPEC §15 L310, §17 L375–376 | [infrastructure-and-integrations.md](infrastructure-and-integrations.md) |
| Widget associations added in Stage 5 with additive nullable FKs (P-D16) | Implicit Stage 4 table creation | [data-model.md](data-model.md#widgets) |

## 3. Architectural components

### 3.1 Modular monolith

**Contract** ([SPEC][spec] §1 L25):

- one Laravel application and one deployment;
- one PostgreSQL database (with PostGIS, pgvector and unaccent);
- one identity model (one `users` table) for admins, businesses and travelers;
- three Filament panel providers on the same domain: Admin (`/admin`), Business (`/business`), Account (`/account`);
- shared domain services and actions;
- one Redis deployment with separated databases/prefixes for cache, queue, session and permission cache;
- separate public and private media storage.

Filament is the management interface, not the owner of business logic. Future web, API, MCP and AI tools call the same authorized application services.

**Excluded:** microservices, a second frontend architecture, an API-first redesign, native Filament tenancy, or any additional tenancy system.

### 3.2 Runtime stack (expected, not verified)

| Layer | Expected | Source |
| --- | --- | --- |
| Runtime | PHP 8.3 (minimum supported version and only agent test version), Laravel 13.x, Filament 5.x, Livewire as resolved by Filament (expected 4.x), Tailwind CSS 4.x | SPEC L29 (PHP 8.4), superseded for the PHP version by operator decision P-D49; TPL settings |
| Persistence | PostgreSQL + PostGIS, pgvector, unaccent; Redis | SPEC L30 |
| Permissions | Filament Shield, Spatie Permission, Laravel policies, explicit ownership scopes | SPEC L31 |
| Data services | Eloquent; Spatie model states, translatable, tags, settings, media library, sluggable, opening hours | SPEC L32 |
| AI | Laravel AI SDK; OpenAI or Gemini for live requests; both providers' embedding indexes maintained | SPEC L33 |
| Storage | Local disk in development; native Bunny adapter in production; private staging and backups | SPEC L34 |
| Quality | Pest, Larastan, Pint, strict Eloquent mode; automated agent tests on PHP 8.3 with SQLite in-memory and in-process drivers; PostgreSQL and Redis behaviour verified manually by the operator after cherry-picking | SPEC L35; SUM L47–48; P-D49 |
| Dev tooling | Laravel Boost, Filament Blueprint (expected development tools) | TPL; P-D25 |

**PostgreSQL is the only production database and Redis the production runtime service** (P-D5; TPL §7 Data services). The production schema uses PostgreSQL features directly. Under operator decision P-D49, agents test only on SQLite in-memory with in-process drivers and never connect to PostgreSQL or Redis; migrations driver-guard PostgreSQL-only DDL so they also run on SQLite, and the operator verifies PostgreSQL and Redis behaviour manually after cherry-picking ([testing-and-quality-gates.md §5](../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). SQLite is never a production, staging or development database. No version has been chosen: OQ-01 (PostgreSQL version and features), OQ-02 (Redis version and client).

### 3.3 Planned application directory structure

**Contract** ([SPEC][spec] §2 L48–69). Preserved as specified; no additional layers are introduced:

```text
app/
  Ai/Agents, Tools, Retrieval, Embeddings
  Domain/Identity, Catalog, Moderation, Travel, Privacy, Media, Search
  Actions/            transactional use cases by domain
  Enums/  Models/  Policies/  States/  Observers/
  Filament/
    Resources/BaseResource.php
    Resources/AdminResource.php, BusinessResource.php, AccountResource.php
    Admin/Clusters, Resources, Pages, Widgets
    Business/Clusters, Resources, Pages, Widgets
    Account/Clusters, Resources, Pages, Widgets
    Shared/{Model}/Forms, Tables, Infolists, RelationManagers
    Support/PanelContext.php
  Providers/Filament/{Admin,Business,Account}PanelProvider.php
  Settings/  Jobs/  Events/  Listeners/  Http/Middleware/
config/ai.php, filesystems.php, permission.php, filament-shield.php
routes/web.php, console.php
database/migrations, factories, seeders
resources/views/pwa/
tests/Feature, Unit, Architecture
```

## 4. Technical contracts

### 4.1 Layer responsibilities and dependency direction

| Layer | Responsibility | May depend on | Must not |
| --- | --- | --- | --- |
| `Filament/*` (resources, pages, widgets, shared builders) | Declare model, navigation, query scope, allowed actions; render forms, tables and infolists; call actions | Actions, Domain services, Models (read), Policies, `PanelContext` | Own business rules; authorize only through UI visibility; write directly across ownership boundaries |
| `Http/Middleware`, routes, PWA views | Request-level concerns: panel admission, locale, owner resolution, rate limits, share pages | Domain services, Actions, Contexts | Contain domain rules |
| `Actions/*` | One transactional use case each, with explicit actor and context; authorize, validate, write, persist outbox/activity | Domain services, Models, Policies, States, Enums | Perform network I/O inside the DB transaction |
| `Domain/*` services | Domain rules, projections (`PublishedCatalog`), contexts | Models, Enums, States | Read the current Filament panel |
| `Models`, `States`, `Enums`, `Observers` | Persistence, casts, state transitions, value domains | — | Read the current Filament panel ([SPEC][spec] L71) |
| `Policies` | One policy per model; permission + ownership checks | Models, Contexts | Be the only line of defence for hard privacy boundaries |
| `Jobs`, `Listeners` | Post-commit, idempotent side effects (media conversion, embeddings, webhooks, notifications, purges) | Actions, Domain services | Assume exactly-once execution |
| `Ai/*` | Agents, tools, retrieval, embeddings | `PublishedCatalog`, Actions | Bypass `PublishedCatalog` or the MCP allowlist |

Dependency direction is inward: UI → Actions → Domain → Models. Lower layers never depend on Filament.

### 4.2 Models and policies

**Contract:** one Eloquent model and one policy per domain entity ([SPEC][spec] L71). Permission keys are stable per model across panels (L124). Strict Eloquent mode is on (SPEC L35; SUM L48). PHP backed enums represent statuses and types (SUM L49), stored as text with CHECK constraints where practical; Spatie model-state classes own transitions ([SPEC][spec] §4 L105).

### 4.3 Thin resources and shared builders

**Contract** ([SPEC][spec] L71): panel resources are thin. They declare the model, panel navigation, scopes, allowed actions and the shared form/table/infolist builders. Shared builders live in `Filament/Shared/{Model}/…`, take a `PanelContext`, and never authorize through UI visibility alone. `BaseResource` holds common listing behaviour; `AdminResource`, `BusinessResource` and `AccountResource` apply panel query restrictions. Detail: [filament-panels-and-resources.md](filament-panels-and-resources.md).

### 4.4 Explicit actor and context

**Contract** ([SPEC][spec] L73): actions such as `RegisterBusiness`, `SubmitRevision`, `ApproveRequest`, `RejectRequest`, `PublishContent`, `SuspendBusiness`, `ClaimVisitorData`, `ShareTrip`, `RevokeTripShare`, `DeleteTravelerAccount` and `AttachMedia` run in transactions with an explicit actor and context. Each action authorizes and validates its own input. Form hooks are adapters, not the only enforcement point.

Rules applying to every action:

1. The actor (user, visitor, CLI operator or system job) is passed explicitly; actions do not read ambient panel state.
2. Ownership is resolved server-side through `BusinessContext` or `OwnerContext`; identifiers posted by forms, Livewire requests or AI tools are never trusted as ownership evidence.
3. Authorization happens inside the action, at the service boundary, in addition to any UI or policy check. Hard privacy boundaries live in services where a `Gate::before` hook cannot bypass them ([SPEC][spec] L124).
4. Validation happens inside the action, independent of Filament form validation.

`DeleteTravelerAccount` covers traveler accounts only. Business-account closure is a separate unresolved lifecycle (OQ-21) and must not be implemented under this action (A-07).

### 4.5 Transaction boundaries

**Contract with amendment** ([SPEC][spec] L73, L180–182; P-D15; A-01):

1. A domain action opens one database transaction.
2. Inside it: lock the relevant rows, check actor/ownership/state/versions, validate, apply domain writes, **record required activity-log entries, and persist required outbox events** (S1-T19).
3. Commit.
4. After commit only: dispatch external side effects — network uploads, CDN purges, webhooks, notifications, search and embedding refresh — via outbox processing and queued jobs.

No network uploads, object copies, webhook calls or other external operations occur inside a database transaction. External delivery is at-least-once with idempotent consumers; **exactly-once external delivery is not claimed**. The SPEC §8 wording that writes outbox events *after* commit is superseded (P-D15).

### 4.6 Shared access contracts

#### BusinessContext

**Contract** ([SPEC][spec] L77): resolves the current user's business server-side (one business login owns exactly one business). Pending businesses reach only their application, profile and submission screens. A `business_id` arriving from a form or AI tool is never trusted. Planned: S1-T04 (panel admission) and S1-T05 (base resources), using the S1-T17 business foundation.

#### OwnerContext

**Contract** ([SPEC][spec] L78): an explicit user **or** guest (visitor) identity. The Account panel always uses the authenticated user. Guest claims verify the session token and lock rows before transfer. Claims apply only to traveler authentication and registration; admin and business logins never claim traveler-owned records. Planned: S4-T01; claims in S4-T09, integrated into the existing Stage 1 traveler flows. Detail: [travelers-trips-and-sharing.md](travelers-trips-and-sharing.md#guest-claims).

#### PanelContext

**Contract** ([SPEC][spec] L61, L71): `app/Filament/Support/PanelContext.php`, passed to shared builders so a builder can render panel-appropriate fields and actions. It controls presentation only; it is never an authorization mechanism, and models never read it. Planned: S1-T05.

#### PublishedCatalog

**Contract** ([SPEC][spec] L79, L39, L44): the single query/projection used by public pages, AI retrieval, the (deferred) sitemap, trip share pages and the future API. It enforces: live (published) state; approved owner, or public place; not soft-deleted; valid dates and availability. Internal operational queries stay separate. Suspending a business removes all its content from eligibility immediately (L184). Every online retrieval rechecks eligibility and version before returning results (L272); caches and asynchronous invalidation never extend visibility past the loss of eligibility (mechanism OQ-25b). Exact date and availability eligibility rules: OQ-17. Planned: S3-T07. Detail: [moderation-and-publication.md](moderation-and-publication.md#publishedcatalog-eligibility).

### 4.7 PostgreSQL and Redis roles

| Service | Role |
| --- | --- |
| PostgreSQL | System of record: all application tables, package tables, PostGIS geography, pgvector embeddings, tsvector full-text search, CHECK/partial-unique constraints, the transactional outbox. |
| Redis | Cache, queues (`default`, `webhooks`, `media`, `ai`, `maintenance`), sessions and permission cache, each with separate databases and prefixes ([SPEC][spec] L293). Redis is not a system of record. |

No database-backed replacement for a source-required Redis service is introduced. Detail: [infrastructure-and-integrations.md](infrastructure-and-integrations.md).

### 4.8 Package-based implementation

Capabilities are implemented with the packages listed in [SPEC][spec] §17 (L338–380), subject to the acceptance gates there (disposable-project resolution with PHP 8.3, `composer why-not`, `composer audit`, maintainer/licence/migration review, real PostgreSQL and Redis verification — by the operator's manual checks under P-D49 — one-at-a-time enablement behind feature flags). No package has been resolved, installed or accepted. A native replacement that changes a decision needs approval. The dependency compatibility register is owned by S0-T01 and its documentation by a later batch.

## 5. Behavioural rules and invariants

System-wide invariants ([SPEC][spec] §1 L39–44):

1. A pending edit never overwrites published data. Every public reader uses the same eligibility rules (`PublishedCatalog`).
2. One business login owns exactly one business; no Filament tenancy, no staff. A traveler owns only their own data.
3. A guest can plan without registering, a profile, precise location, dates or budget. Persistent sensitive data is opt-in and encrypted.
4. Content languages are es/en/fr; regional variants drive UI and formatting. Business-owned public text is moderated.
5. bigint identity primary keys everywhere; externally addressable records also carry an immutable public ULID.
6. Admin authority does not justify exposing traveler data. Public and AI projections exclude private, pending, deleted or suspended content.

Additional cross-cutting invariants from the amendments:

7. Unapproved media is never reachable by unauthorized users, including through direct object URLs (P-D23, A-04).
8. Early interface delivery never exposes an action whose underlying service and safeguards do not yet exist (P-D22, A-03).
9. Secrets and provider/model selection live in environment configuration, never in editable settings (P-D18; [SPEC][spec] L279). Source-required provider/model **provenance** fields (L232, L234, L264) are preserved; their visibility, export and backup boundaries are OQ-57.
10. Personal data stays out of shared and server-side caches (L258, L295). The owner-isolated minimal offline itinerary cache is the one narrowly bounded exception (L303–305), and no share page is ever cached (P-D12).

## 6. Ownership and authorization

Ownership domains:

| Domain | Owner | Resolution |
| --- | --- | --- |
| Business and its catalog, media, submissions | The single business user | `BusinessContext` |
| Public places and admin-managed entities | Admin (null `business_id`) | Admin permissions |
| Trips, saved items, conversations, consents | A user or a visitor (XOR CHECK, [SPEC][spec] L210, L232, L238) | `OwnerContext` |
| Privacy requests | Carries `user_id?` and `visitor_id?`; SPEC defines no XOR for this table (L240) — ownership semantics **OQ-22** | Requester resolution per OQ-22; restricted admin workflow |
| Traveler profile | A registered user only (`traveler_profiles.user_id` unique) | Authenticated user |
| System, settings, MCP | Admins with explicit permissions | Shield permissions |

Authorization layers, all required: panel admission (`users.type`, active, verified) → Shield/Spatie permission → model policy → ownership scope in queries → action-level authorization in services → non-bypassable service invariants. Detail: [identity-and-authorization.md](identity-and-authorization.md).

## 7. Workflow and lifecycle overview

| Lifecycle | Document |
| --- | --- |
| Registration → pending admission → approved/rejected/suspended | [moderation-and-publication.md](moderation-and-publication.md#business-admission-lifecycle) |
| Content draft → in_review → published/rejected → archived | [moderation-and-publication.md](moderation-and-publication.md#catalog-content-lifecycle) |
| Media staged → ready → published → retired | [media-and-storage.md](media-and-storage.md) |
| Guest → claim → user ownership | [travelers-trips-and-sharing.md](travelers-trips-and-sharing.md) |
| Consent grant/withdraw; privacy request; deletion grace → erasure | [privacy-and-security.md](privacy-and-security.md) |
| Published content → projection → full-text + dual embeddings | [ai-search-and-mcp.md](ai-search-and-mcp.md) |
| Outbox event persisted → processed → consumed | [infrastructure-and-integrations.md](infrastructure-and-integrations.md#transactional-outbox) |

## 8. Failure and concurrency boundaries

- Concurrency control for moderation uses locks on the request and its subject plus `base_version` / `content_version` checks; stale versions are rejected and newer edits are never silently overwritten ([SPEC][spec] L180). Approval merges never overwrite instant-edited availability values (L186). Whether an approval can safely proceed after an availability-only instant edit is **OQ-56**; until then a stale `base_version` fails the approval ([moderation-and-publication.md](moderation-and-publication.md#43-moderation-concurrency-and-instant-edits)).
- Every queued job and outbox consumer is idempotent and version-aware (L273, L297).
- External failures (storage promotion, CDN purge, webhook delivery, provider calls) never roll back an already-committed domain decision; they are retried or compensated according to their owning contract. Media promotion, the protection of shared subject and media records, and compensation are OQ-14b.
- Missing or stale embeddings degrade to keyword search, never to a different vector space (L272).

## 9. Integration dependencies

External systems: Bunny storage/CDN, OpenAI and Gemini, Google OAuth, Cloudflare Turnstile, mail transport, webhook receivers, GeoLite2 data, consent-gated analytics providers.

- No external I/O occurs inside a domain database transaction ([SPEC][spec] L73).
- Side effects of a committed domain change (uploads and promotion, CDN purges, webhooks, notifications, index refresh) run after commit through the outbox and queued jobs.
- Some external interactions are safe preconditions with their own timing, outside any domain transaction. Examples: Turnstile verification and OAuth callback exchange before authentication, and query embedding during retrieval. They are not post-commit side effects.

Tests use fakes or mocks; no real credentials are used during PRE-003. Detail: [infrastructure-and-integrations.md](infrastructure-and-integrations.md).

## 10. Security and privacy requirements

Security and privacy are design constraints for every layer. See [privacy-and-security.md](privacy-and-security.md) for classification, encryption, logging redaction, consent, retention and erasure. SPEC's privacy baseline is an engineering baseline intended to support GDPR, Mexico's LFPDPPP and ARCO workflows; it is not a legal certification, and no legal review has occurred (OQ-34).

## 11. Planned verification requirements

Required automated and manual verification is listed in [SPEC][spec] §18 (L395–403) and assigned per domain document. Cross-cutting verification includes architecture tests that models do not read the Filament panel and that resources do not bypass actions. All verification is future work; VER-01…VER-19 have not run.

### 11.1 High-level stage sequence

Stage plans are written in a later documentation batch. Stage entry is distinct from issue readiness: entering a stage does not make all of its issues Ready; each issue needs an approved specification, resolved blocking decisions, satisfied prerequisites and an authorized environment.

| Stage | Focus | Notable foundations |
| --- | --- | --- |
| 0 | Foundation: dependency register, skeleton, PostgreSQL, Redis, Filament toolchain, quality tooling, Boost/Blueprint, CI (8 issues) | — |
| 1 | Identity and foundations (19 issues) | S1-T14 activity logging, S1-T15 persistent settings, S1-T16 value types, S1-T17 business and category foundation, S1-T18 `approval_requests` schema and signup contract, **S1-T19 transactional outbox** |
| 2 | Catalog (11 issues) | Taxonomies, tags, accessibility, content foundation, business profiles, four content types |
| 3 | Moderation and media (12 issues) | Approval lifecycle, admission review, publication, updates, media staging and promotion |
| 4 | Travel and privacy (12 issues) | Visitors, trips, sharing, conversations, consents, profiles, claims, privacy requests, erasure, retention |
| 5 | AI readiness (8 issues) | Widgets and associations, projection, full-text, embeddings, retrieval, analytics, MCP |
| 6 | Operations and PWA (19 issues, including 3 evaluations and 3 conditional implementations) | Settings cluster, caching, workers, outbox operations, webhooks, notifications, backups, health, PWA |
| 7 | Phase 1 release (5 issues) | Authorization, privacy, accessibility and security review; release bootstrap |

The approved plan has 94 issues: 88 mandatory, 3 capability evaluations (S6-T11, S6-T12, S6-T13) and 3 conditional implementations (S6-T18, S6-T19, S6-T17). The outbox foundation originally planned as S3-T01 is permanently relocated to **S1-T19** (A-01, P-D20).

## 12. Applicable unresolved decisions

| ID | Topic | Blocks |
| --- | --- | --- |
| OQ-01 | PostgreSQL version and features | S0-T03 |
| OQ-02 | Redis version and client | S0-T04 |
| OQ-03 | CI platform | S0-T08 |
| OQ-04 | Blueprint licensing and Boost contract strategy | S0-T07 |
| OQ-27 | Hosting, secret management, worker supervision | S6-T03, S6-T16 |
| OQ-38 | Feature-flag mechanism | Package enablement issues |
| OQ-53 | Laravel skeleton migration ownership | S0-T02, S1-T01, S1-T06 |
| OQ-55a–h | Physical representations not fixed by SPEC (ULID storage, integer widths, elevation, discount value, policy version, trip-item time) and OQ-55h (`bigint` identity generation) | [data-model.md](data-model.md#36-unresolved-physical-representations-oq-55) |
| OQ-56 | Moderated-update concurrency with instant edits | S2-T06, S3-T03, S3-T05, S3-T06, S3-T13 |
| OQ-57 | Provider/model provenance visibility, export and backup boundaries | S4-T05, S5-T02, S5-T05, S6-T01, S6-T07, Stage 7 release reviews |
| OQ-24b | Guest-claim retry and guest-credential invalidation mechanics | S4-T09 |
| OQ-25b | Eligibility-safe cache invalidation | S3-T07, S6-T02 |
| OQ-58 | Encrypted sensitive preferences in verified owner access and export requests | S4-T10 (with S4-T07, OQ-34) |
| OQ-59 | Reapplication and resubmission after rejection | S3-T04, S3-T05 |
| OQ-60 | `question_logs` bucket column composition and low-count suppression threshold (P-D34) | S5-T07 |
| OQ-61, OQ-62 | Restore and republication workflow; approval-request supersession (P-D43) | S3-T03, S3-T13 |
| OQ-63 | Tag active state and in-use deletion (P-D43) | S2-T04 |

Domain-specific OQs are listed in each domain document. Every identifier here is an entry in the canonical [register](../decisions/open-questions-and-risks.md) (P-D30, P-D43), including OQ-24b, OQ-25b, OQ-54, OQ-55a–h and OQ-56…OQ-63; each is an implementation-readiness blocker at its register resolution point, not an approved answer.

## 13. Related architecture documents

Specifications citing this document (1): [S0-T02](../issues/stage-0/S0-T02-laravel-application-skeleton.md). All specifications: [issue index](../issues/README.md); documentation map: [docs/README.md](../README.md).

- [data-model.md](data-model.md) — canonical database dictionary
- [identity-and-authorization.md](identity-and-authorization.md)
- [filament-panels-and-resources.md](filament-panels-and-resources.md)
- [catalog-and-taxonomy.md](catalog-and-taxonomy.md)
- [moderation-and-publication.md](moderation-and-publication.md)
- [media-and-storage.md](media-and-storage.md)
- [travelers-trips-and-sharing.md](travelers-trips-and-sharing.md)
- [privacy-and-security.md](privacy-and-security.md)
- [ai-search-and-mcp.md](ai-search-and-mcp.md)
- [localization-geography-and-accessibility.md](localization-geography-and-accessibility.md)
- [infrastructure-and-integrations.md](infrastructure-and-integrations.md)
- [pwa-and-offline-storage.md](pwa-and-offline-storage.md)

## 14. Source references

- [SPEC][spec] v1.2: Changes L7–19; §1 L21–44; §2 L46–79; §17 L338–380; §18 L382–403; §19 L405–427.
- [SUM][sum]: L5–58 (supporting).
- [TPL][tpl] (current Decision Gate guidelines, P-D49): PROJECT SETTINGS, §7.1, C3, C7, C8 (workflow). The historical template `decision-gate-template-filament5-boost.md` (blob `517a166`, preserved in Git history) governed Batches 1–4.
- Original decision groups: AG 1–4 through AG 48–51 ([SPEC][spec] L409–421). Explicit individual decisions: AD28, AD29, AD34, AD40, AD41, AD43, AD49, AD50 (L11–18).
- PRE-003 decisions: P-D1–P-D55 (P-D52 and P-D53 pending); amendments A-01–A-08.

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
[sum]: <../Travel Assistant — Admin Architecture Summary.md>
[tpl]: <../../decision-gate-template.md>
