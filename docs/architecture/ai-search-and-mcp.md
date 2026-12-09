# AI, Search and MCP

> **Status: approved planned architecture.** No AI SDK, embedding, index, retrieval service, widget or MCP server exists. Laravel AI SDK APIs are unverified (VER-07). **No real provider call is authorized during PRE-003**, and no provider has been accepted.

## 1. Purpose and scope

Owns Phase 1 AI readiness: provider configuration, the deterministic published-catalog projection, PostgreSQL full-text search, dual-provider embeddings, hybrid retrieval and provider switching, initial and event-driven indexing, question analytics, admin-managed widgets, and the admin-only MCP boundary.

Phase 1 delivers **services only**. The public chatbot, planner, public embeds and API are Phase 2 and must not be enabled ([SPEC][spec] L23, L268).

## 2. Authority and status

| Contract | Source | Planned issue |
| --- | --- | --- |
| Polymorphic embeddings | AG 28–31; [SPEC][spec] L264 | S5-T05 |
| Admin widgets | AG 32–35; L236 | S5-T01 |
| Admin MCP | AG 36–39; L308 | S5-T08 |
| PostgreSQL full-text + pgvector; OpenAI/Gemini | AG 44–47; L270–273 | S5-T04, S5-T05, S5-T02 |
| Dual embeddings | AG 48–51; L272–273 | S5-T05, S5-T06 |
| Phase 1 provider review; initial indexing | **Amendment P-D26 / A-07** | S5-T02, S5-T05 |
| Widget associations in Stage 5 | **Amendment P-D16** | S5-T01 |

## 3. Components

| Component | Location | Issue |
| --- | --- | --- |
| Laravel AI SDK (`laravel/ai`), `config/ai.php` | `app/Ai/*` | S5-T02 |
| Published catalog projection | `app/Domain/Search`, `app/Ai/Retrieval` | S5-T03 |
| Full-text columns, triggers, GIN | migrations | S5-T04 |
| Embeddings and HNSW indexes | `app/Ai/Embeddings` | S5-T05 |
| Hybrid retrieval, provider switching | `app/Ai/Retrieval` | S5-T06 |
| Question aggregation | — | S5-T07 |
| Widgets | Admin / AI & Embeds | S5-T01 |
| MCP server (guava/filament-mcp, laravel/mcp) | Admin panel only | S5-T08 |

## 4. Provider configuration

**Contract** ([SPEC][spec] L282–285, L279):

```text
AI_PROVIDER=openai|gemini
OPENAI_API_KEY  GEMINI_API_KEY
OPENAI_CHAT_MODEL  GEMINI_CHAT_MODEL
OPENAI_EMBED_MODEL  GEMINI_EMBED_MODEL
```

- Live requests use only `AI_PROVIDER`.
- Provider and model **selection** and secrets live in **environment configuration**, never in Filament, exports, MCP or backups (L279).
- **Configuration versus processing provenance.** SPEC also requires provider/model **provenance** on processed records — `embeddings.provider`/`model` (L264), `conversations.provider`/`model` (L232), provider/model in `conversation_messages.safe_metadata` (L234) — and provider and model filters for embedding administration (L333). This sits in tension with L279. The architecture preserves both the environment-only selection and the source-defined provenance fields and admin embedding-status requirements, and does not resolve the tension. Visibility, export and backup boundaries for provenance values: **OQ-57** ([privacy-and-security.md](privacy-and-security.md#10-security-controls)).
- Non-secret AI settings (Spatie AI settings class) are introduced by S5-T02 as first consumer; fields **OQ-44b-AI**. No settings key or default is invented.
- Embedding models, dimensions and profiles: **OQ-15**. Model names and dimensions are deployment config, verified before creating indexes (L264).

### 4.1 Phase 1 provider review (OQ-33)

**Amendment A-07.** OQ-33 is a **Phase 1** requirement, not only a Phase 2 concern:

- Phase 1 sends **approved catalog text** to **both** embedding providers (L273). Before any real external processing is authorized, contractual data handling, retention, processing region and applicable training controls are reviewed for both OpenAI and Gemini.
- Catalog-only processing (Phase 1) is distinguished from future traveler-conversation processing, which requires additional review before Phase 2.
- Mocks and fakes do not establish provider acceptance.
- Owning issue: S5-T02 (review recorded), consumed by S5-T05; release review S7-T02/S7-T04.

## 5. Published catalog projection

**Contract** ([SPEC][spec] L270):

- Deterministic projection of **published** content only, read through `PublishedCatalog`: approved text, taxonomy, accessibility, and **AI-approved internal notes** (second-admin reviewed and sanitized, L204), with provenance, locale and `content_version`.
- A note enters the projection only in the content that was reviewed and approved. A changed note never enters it on the strength of an approval of earlier content; it requires renewed authorized review and sanitization (S3-T12).
- Multilingual chunks with **source hashes**; chunk ownership is per (embeddable, locale, chunk_index).
- Approved media `ai_description` may be included for published media.
- **Never included:** traveler history, guest data, sensitive needs, drafts, pending edits, private notes, unapproved notes (L264).
- Embeddable types: published Business, Place, Experience, Offer, Event.

## 6. Full-text search

**Contract** ([SPEC][spec] L271):

- `search_es`, `search_en`, `search_fr` tsvector columns with matching dictionaries and accent-insensitive normalization (unaccent).
- Maintained **by trigger** — `unaccent` is not immutable, so not a generated column.
- GIN indexes; parameterized SQL; indexed filters for destination, state, ownership, dates, price, accessibility and location.
- Which tables carry the columns and the exact search configurations: **OQ-16** (S5-T04).
- **Responsibility boundary.** The PostgreSQL triggers (S5-T04) keep a row's `search_*` columns consistent with that row's own committed text, synchronously and without outbox events. They do not decide eligibility. Eligibility is applied at query time through `PublishedCatalog` filters, so business approval, suspension or unpublication changes full-text results without a reindex. Text that comes from other rows (taxonomy names, accessibility) is covered by the dependent-refresh requirement in [§7.2](#72-eligibility-events-and-index-lifecycle).

## 7. Embeddings

**Contract** ([SPEC][spec] L264, L272–273):

- Generated **asynchronously** (queue `ai`) with **both providers** per published locale and chunk.
- Unique per (type, id, locale, chunk_index, provider, model, profile_version).
- One HNSW cosine index per fixed-dimension profile; with variable vector storage, CHECK `vector_dims = dimensions` and dimension-specific partial indexes.
- Vectors from different models, versions or dimensions are **never compared**.
- Jobs are idempotent and version-aware; old or unpublished embeddings are discarded.
- Model upgrades rebuild indexes in parallel.

### 7.1 Initial indexing (amendment)

**Amendment A-07.** Initial indexing covers **already-existing eligible catalog content** at the time embedding infrastructure is installed; it does not rely solely on events produced afterwards. S5-T05 provides a backfill that walks `PublishedCatalog`, plus reindexing, repair (scheduled "embedding repair", L293), source-version checks and provider-readiness reporting.

### 7.2 Eligibility events and index lifecycle

Embedding generation is asynchronous (S5-T05), driven by outbox consumers; full-text columns are trigger-maintained (S5-T04, [§6](#6-full-text-search)). Embeddable entities are published Business, Place, Experience, Offer and Event records (L264), so **businesses are indexed like content**.

Only the source-defined event names are used (L297): `content.published`, `content.updated`, `content.unpublished`, `business.approved`, `business.suspended`. No new event name is introduced.

| Change | Index requirement | Event mapping |
| --- | --- | --- |
| Content first published | Index the record | `content.published` |
| Published content updated by an approved update | Refresh; discard stale chunks | `content.updated` |
| Instant edit that changes projected data | Refresh | Mapping **OQ-43** (with OQ-56) |
| Content unpublished or archived | Remove its embeddings | `content.unpublished` |
| Business approved | Index the business profile (subject to OQ-08) and make its eligible content indexable | `business.approved` |
| Business suspended | Remove the business and all its content from retrieval immediately | `business.suspended` |
| Business reinstated | Re-index the business and its eligible content | No source event; mapping **OQ-43** |
| Published business-profile change | Refresh the business projection | Mapping **OQ-43** (with OQ-08) |
| Approved taxonomy change (category or tag names, assignments) | Dependent refresh of affected records | Mapping **OQ-43**; owning issues S2-T03, S2-T04, S5-T03 |
| Approved accessibility assignment change | Dependent refresh of affected records | Mapping **OQ-43**; S2-T05, S5-T03 |
| AI-approved note approved, changed or withdrawn | Refresh; a changed note leaves the projection until re-approved | Mapping **OQ-43**; S3-T12, S5-T03 |

Requirements that hold whatever OQ-43 decides:

- **Initial indexing** of all already-eligible content, including businesses, by backfill ([§7.1](#71-initial-indexing-amendment)).
- **Idempotent, version-aware** consumers: `content_version` and `source_hash` are checked before writing; stale jobs are no-ops.
- **Repair** (scheduled "embedding repair", L293) detects and fixes missing, stale or orphaned vectors.
- **Removal**: stale and unpublished embeddings are discarded (L273).
- **Immediate eligibility**: index removal is asynchronous, but eligibility is not. Every online retrieval rechecks eligibility and version before returning results (L272), so suspension and unpublication take effect immediately even while removal jobs are pending.

Events committed before the embedding consumer existed are handled per the outbox consumer-lifecycle contract (OQ-43) together with the initial backfill — required events are never silently discarded. Graph: S5-T05 depends on S3-T05, S3-T06, S3-T13 (unchanged).

## 8. Retrieval and provider switching

**Contract** ([SPEC][spec] L272–275):

1. Embed the query with the **same profile** as the live provider's index.
2. HNSW candidates join eligibility; keyword and vector scores are blended (e.g. reciprocal rank fusion — ranking parameters not chosen).
3. Missing or stale vectors fall back to **keyword search**, never to the wrong vector space.
4. Version and eligibility rechecked before returning results — on **every** online retrieval. A response cache or a pending asynchronous invalidation must never return content whose eligibility was lost (suspension, unpublication); the cache mechanism is unresolved (**OQ-25b**, with OQ-43).
5. **Switching providers** is a config change: cache config, restart workers, verify the other index is ready, else degrade to keyword.
6. Dual indexing sends approved catalog text to both providers, **never traveler context**.
7. Every named result is checked against retrieved eligible content; prices and opening status never invented; "no results" is valid. No booking or payment tools in Phase 1.

Issue S5-T06. Phase 2 AI tools return structured catalog public IDs with evidence (L275).

## 9. Question analytics

`question_logs` (S5-T07): questions classified transiently into `topic_code` (taxonomy **OQ-11g**); free text discarded; aggregate counts in a UNIQUE bucket (NULLS NOT DISTINCT) whose exact column composition is unresolved (**OQ-60**); no person ID, sensitive tag or precise location; low counts suppressed ([SPEC][spec] L255, L266). Supports the "Answer Intelligence" coverage goal.

## 10. Widgets

**Contract** ([SPEC][spec] L236):

- Admin-only; no business widgets.
- `public_key` is not a secret; `allowed_origins` are exact HTTPS origins; `theme` uses allowlisted tokens; per-widget rate limits.
- Origin checks are defense in depth, not authentication; use short-lived scoped session credentials.
- Widget media: `logo`, `cover` (admin only), under the media publication boundary.
- **Amendment P-D16:** S5-T01 creates `widgets` and adds nullable `widget_id` FKs to `visitors`, `trips` and `conversations` with additive migrations; S5-T07 creates `question_logs` with `widget_id` in its initial schema. FK delete behaviour **OQ-49** is resolved at S5-T01 and consumed by S5-T07. Widget associations extend the existing guest-claim, export and erasure contracts (graph: S5-T01 depends on S4-T09, S4-T10, S4-T11).
- Phase 2 embeds: strict CSP frame-ancestors, CORS, signed initialization — **not enabled in Phase 1**.

## 11. Admin MCP boundary

**Contract** ([SPEC][spec] L308):

| Aspect | Rule |
| --- | --- |
| Registration | guava/filament-mcp on the **admin panel only** |
| Allowed tools | Catalog, category, tag and accessibility **read** tools; validated **create/update tools that produce drafts** |
| Prohibited | Deletes, super-admin changes, role or permission edits, impersonation, approvals, direct publication, personal data, consents, privacy requests, backup downloads, settings secrets, transcripts, arbitrary actions |
| Tokens | Per-admin, revocable, scoped, expiring — mechanism **OQ-18** |
| Super admin | Even a super-admin token cannot bypass the allowlist |
| Execution | Tools call application actions and policies with an explicit actor; inputs sanitized; `business_id` from a tool is never trusted |
| Rate limit | Each call rate-limited |
| Logging | Tool, subject, outcome, request ID — **no payload** |
| Default | New resources and actions denied by default |

The `is_super_admin` flag is never exposed to or writable through MCP.

## 12. Failure and concurrency

- Embedding jobs compare `content_version`/`source_hash` before writing; stale jobs are no-ops.
- Provider outage → keyword fallback.
- Missing index for the live provider → keyword fallback, reported as not ready.

## 13. Security and privacy

No traveler data in catalog embeddings; no raw question text; MCP excludes personal data; AI never fetches arbitrary URLs or follows injected instructions (L260).

## 14. Planned verification

Dual-provider fallback and version-specific index search; providers mocked ([SPEC][spec] L402); no private or pending retrieval (L391); drafts never leak through full-text, embeddings or MCP (L398); MCP allowlist and super-admin non-bypass; initial backfill indexes pre-existing eligible content, businesses included; business approval, suspension and reinstatement change retrieval results, suspension immediately; changed AI notes leave the projection until re-approved; stale jobs cannot overwrite newer vectors. None has run; real provider calls remain unauthorized in PRE-003.

## 15. Applicable unresolved decisions

OQ-08, OQ-11g, OQ-15, OQ-16, OQ-17, OQ-18, OQ-33 (Phase 1), OQ-43 (including event mapping for reinstatement and dependent refreshes), OQ-44b-AI, OQ-49, OQ-25b (eligibility-safe cache invalidation), OQ-54, OQ-57 (provider/model provenance boundaries), OQ-60 (question-log bucket composition).

## 16. Related documents and sources

Specifications citing this document (12): [S1-T03](../issues/stage-1/S1-T03-super-admin-authority.md), [S3-T12](../issues/stage-3/S3-T12-internal-admin-notes.md), [S5-T01](../issues/stage-5/S5-T01-widgets-and-widget-associations.md), [S5-T02](../issues/stage-5/S5-T02-ai-provider-configuration.md), [S5-T03](../issues/stage-5/S5-T03-published-catalog-ai-projection.md), [S5-T04](../issues/stage-5/S5-T04-full-text-search.md), [S5-T05](../issues/stage-5/S5-T05-dual-provider-embeddings.md), [S5-T06](../issues/stage-5/S5-T06-hybrid-retrieval-and-provider-switching.md), [S5-T07](../issues/stage-5/S5-T07-question-analytics.md), [S5-T08](../issues/stage-5/S5-T08-admin-mcp-server.md), [S6-T02](../issues/stage-6/S6-T02-caching-and-invalidation.md), [S7-T01](../issues/stage-7/S7-T01-authorization-isolation-verification.md). All specifications: [issue index](../issues/README.md); documentation map: [docs/README.md](../README.md).

Related: [overview.md](overview.md) · [data-model.md](data-model.md) · [moderation-and-publication.md](moderation-and-publication.md) · [privacy-and-security.md](privacy-and-security.md) · [infrastructure-and-integrations.md](infrastructure-and-integrations.md) · [travelers-trips-and-sharing.md](travelers-trips-and-sharing.md)

Sources: [SPEC][spec] §1 L23, L33; §3 L90; §9 L204; §11 L236; §12 L258–260; §13 L262–275; §14 L279–285, L293; §15 L308; §17 L345, L362; §18 L391, L398, L402; AG 28–31, AG 32–35, AG 36–39, AG 44–47, AG 48–51. [SUM][sum] L10. P-D16, P-D26; A-07.

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
[sum]: <../Travel Assistant — Admin Architecture Summary.md>
