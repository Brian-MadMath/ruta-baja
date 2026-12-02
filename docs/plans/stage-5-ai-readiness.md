# Stage 5 — AI Readiness

> **Status: approved stage plan.** Nothing in this stage is implemented or verified. No real provider call is authorized. Individual specifications are planned; their paths are plain text until they exist.

## 1. Identity and objective

Stage 5 prepares eligible-catalog search: admin widgets and their associations, provider configuration with the Phase 1 provider review, the published AI projection, full-text search, dual-provider embeddings, hybrid retrieval, aggregate question analytics and the restricted admin MCP server. 8 mandatory issues.

## 2. Sources and decisions

[SPEC][spec] §11 L236, §13 L262–275, §15 L308, §18 L391; [ai-search-and-mcp.md](../architecture/ai-search-and-mcp.md). Decisions: P-D16, P-D26; A-07; B1-F08, B1-F10; P-D34 (OQ-60 scope).

## 3. Delivered capabilities and exclusions

Delivered: services and admin-only interfaces (widget management, embedding status, analytics, MCP). Excluded: public chat, planner UI, external embeds, public API, booking tools, traveler context sent to providers.

## 4. Entry conditions

`STAGE-5-ENTRY` requires `STAGE-4-EXIT`, the Stage 4 changes integrated, and operator authorization.

## 5. Issue inventory

<!-- inventory:start -->
| ID | Title | Class | Type | Risk | Canonical path | Prerequisites | Readiness blockers | Not readiness blockers | Repository issue |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| S5-T01 | Widgets and widget associations | M | feature | High-risk | `docs/issues/stage-5/S5-T01-widgets-and-widget-associations.md` | S1-T05, S3-T08, S4-T01, S4-T02, S4-T05, S4-T09, S3-T09, S4-T10, S4-T11 | OQ-54, OQ-49, OQ-55a, OQ-55c | — | Unassigned |
| S5-T02 | AI provider configuration | M | feature | High-risk | `docs/issues/stage-5/S5-T02-ai-provider-configuration.md` | S0-T02, S1-T15 | OQ-33, OQ-57, OQ-44b-AI | — | Unassigned |
| S5-T03 | Published catalog AI projection | M | feature | High-risk | `docs/issues/stage-5/S5-T03-published-catalog-ai-projection.md` | S2-T03, S2-T04, S2-T05, S3-T07, S3-T12 | OQ-43 | — | Unassigned |
| S5-T04 | Full text search | M | feature | High-risk | `docs/issues/stage-5/S5-T04-full-text-search.md` | S3-T07, S5-T03 | OQ-16 | — | Unassigned |
| S5-T05 | Dual provider embeddings | M | feature | High-risk | `docs/issues/stage-5/S5-T05-dual-provider-embeddings.md` | S0-T03, S1-T19, S5-T02, S5-T03, S3-T05, S3-T06, S3-T13 | OQ-54, OQ-43, OQ-15, OQ-33, OQ-57, OQ-55c | — | Unassigned |
| S5-T06 | Hybrid retrieval and provider switching | M | feature | High-risk | `docs/issues/stage-5/S5-T06-hybrid-retrieval-and-provider-switching.md` | S3-T07, S5-T04, S5-T05 | — | — | Unassigned |
| S5-T07 | Question analytics | M | feature | High-risk | `docs/issues/stage-5/S5-T07-question-analytics.md` | S5-T01, S5-T02 | OQ-54, OQ-11g, OQ-60 | — | Unassigned |
| S5-T08 | Admin MCP server | M | feature | High-risk | `docs/issues/stage-5/S5-T08-admin-mcp-server.md` | S1-T03, S1-T14, S2-T03, S2-T04, S2-T05, S2-T08, S2-T09, S2-T10, S2-T11, S3-T03 | OQ-18 | — | Unassigned |
<!-- inventory:end -->

## 6. Responsibilities

| Issue | Responsibility boundary |
| --- | --- |
| S5-T01 | Admin-only widgets; additive nullable `widget_id` FKs on visitors, trips, conversations and question logs (OQ-49); extends existing claim, export and deletion contracts |
| S5-T02 | Laravel AI SDK and environment-based provider/model selection; records the Phase 1 provider review (OQ-33); non-secret AI settings |
| S5-T03 | Deterministic projection read through `PublishedCatalog`: approved text, taxonomy, accessibility and reviewed notes |
| S5-T04 | Trigger-maintained `search_es`/`search_en`/`search_fr` columns, dictionaries and GIN indexes (OQ-16) |
| S5-T05 | Dual-provider embeddings with profile and version isolation (OQ-15), **initial backfill of existing eligible content**, refresh and repair |
| S5-T06 | Hybrid retrieval, eligibility and version recheck, provider switching, keyword fallback |
| S5-T07 | Aggregate question analytics; OQ-60 covers bucket composition **and** the suppression threshold, neither decided |
| S5-T08 | Admin MCP allowlist, scoped tokens (OQ-18), denied-by-default tools |

## 7. Dependency-aware execution order

<!-- waves:start -->
| Wave | Issues (in-stage prerequisites satisfied by earlier waves) |
| --- | --- |
| 1 | S5-T01, S5-T02, S5-T03, S5-T08 |
| 2 | S5-T04, S5-T05, S5-T07 |
| 3 | S5-T06 |
<!-- waves:end -->

Critical boundaries:

- Real external catalog processing requires the OQ-33 review and explicit authorization; fakes never prove provider acceptance.
- Every online retrieval rechecks eligibility and version; the two providers' vector spaces are never mixed; missing indexes fall back to keyword search.
- Late consumers account for content and events committed before they existed (OQ-43).
- No question free text, person reference or invented suppression threshold.
- OQ-57 keeps provider/model selection separate from stored provenance.
- MCP never approves, publishes, deletes, impersonates or reads private traveler data.

## 8. Conditional rules

None in this stage.

## 9. Verification

| Category | Requirement |
| --- | --- |
| Environments | Disposable PostgreSQL (pgvector) and Redis; provider fakes |
| Deferred verification | VER-07 (S5-T02, S5-T05), VER-13 (S5-T07) |
| Source tests | No private or pending retrieval (L391); dual-provider fallback and version-specific search (L402) |

## 10. Handoff to Stage 6

Stage 6 schedules embedding repair (S6-T04), applies caching (S6-T02) and includes AI settings in the cluster (S6-T01).

## 11. Exit criteria

- Projection limited to eligible content.
- Full-text and vector verification.
- Provider isolation and switching.
- Initial indexing and dependent refresh.
- Privacy-safe aggregate analytics.
- Restricted MCP tools.
- No private or pending retrieval.
- Provider verification limitations and activation boundaries explicit.

## 12. Deployment and activation boundary

Real embedding processing activates only after OQ-33 and explicit authorization.

## 13. Risks and limitations

RISK-06 (dual-provider cost and drift).

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
