# Decision Traceability

> **Status: approved planning reference.** This document traces approved decisions to the architecture documents, implementation issues and verification requirements that carry them. It records no implementation and no verification result: every issue named here is **planned**, and no verification has run. Issue specifications and stage plans referenced by stable ID are written in a later documentation batch.

## 1. Purpose and scope

This is the canonical reference for **where each approved decision lands**. It covers:

- the original grouped architecture decisions of [SPEC][spec] §19;
- the individual original decisions that SPEC names explicitly;
- the SPEC v1.2 review resolutions;
- the PRE-003 task decisions (P-D1…P-D55, of which P-D52 and P-D53 are pending), gate outcomes (GATE-01…GATE-08) and approved amendments (A-01…A-08), including the accepted Batch 1 corrections (B1-F01…B1-F12);
- the PRE-001 workflow requirements established by the decision-gate template, and their supersession by the operator's updated Decision Gate guidelines ([TPL][tpl], P-D49, §9.1).

It does **not** restate architecture contracts; those are owned by the documents in `docs/architecture/` and linked from here. Unresolved questions, deferred verification and risks are owned by [open-questions-and-risks.md](open-questions-and-risks.md).

## 2. Source authority

| Rank | Source | Role here |
| --- | --- | --- |
| 1 | [SPEC][spec] v1.2 (L5) | Original decision groups (L405–421), explicit individual decisions and v1.2 resolutions (L7–19) |
| 2 | Operator-approved PRE-003 decisions and amendments | P-D1…P-D55 (P-D52 and P-D53 pending), GATE-01…GATE-08, A-01…A-08, accepted B1-F corrections |
| 3 | Accepted architecture documents at commit `c415d71` | Where each decision is elaborated |
| 4 | [SUM][sum] | Supporting context only; never overrides SPEC |
| 5 | [TPL][tpl] — the current Decision Gate guidelines (`decision-gate-template.md`, with `decision-gate-template-summary.md`), adopted by P-D49 | Development and decision-gate workflow. The historical template `decision-gate-template-filament5-boost.md` (blob `517a166`, preserved unchanged in Git history at `4cdcdef` and on the PRE-003 task branch) governed PRE-003 Batches 1–4 |
| 6 | Repository evidence | Implementation status (none exists yet) |

A discrepancy between a derived document and SPEC or an approved amendment is never resolved silently in favour of the derived document.

## 3. Namespaces

These namespaces are distinct and never interchangeable.

| Namespace | Meaning | Defined by | Example |
| --- | --- | --- | --- |
| **AG n–m** | One of the 13 grouped original decision ranges in SPEC §19 (L407–421). The group's listed topics are traceable; the meaning of an individual number inside the range is **not** inferred from list position | SPEC | AG 5–8 |
| **AD n** | An individual original decision that SPEC names explicitly (Changes table, L11–18) | SPEC | AD49 |
| **P-D n** | A PRE-003 task decision | Operator | P-D15 |
| **GATE-nn** | A recorded PRE-003 gate outcome | Operator | GATE-06 |
| **A-0n** | A final approved PRE-003 amendment | Operator | A-01 |
| **B1-Fnn** | An accepted Batch 1 corrective finding | Operator | B1-F05 |
| **PRE-001** | A workflow requirement in the committed TPL | TPL | — |
| **OQ-nn** | An unresolved implementation decision or open validation | [open-questions-and-risks.md](open-questions-and-risks.md) | OQ-14b |
| **VER-nn** | A deferred verification requirement | [open-questions-and-risks.md](open-questions-and-risks.md#5-deferred-verification-register) | VER-13 |
| **RISK-nn** | An identified risk | [open-questions-and-risks.md](open-questions-and-risks.md#6-risk-register) | RISK-04 |
| **S{n}-T{nn}** | A planned implementation issue; canonical path `docs/issues/stage-{n}/{id}-{slug}.md` | Approved backlog | S1-T19 |
| **AC-nn** | A PRE-003 task-level acceptance criterion | Operator | AC-36 |

"P-D" never means an original architecture decision, and "AD" never means a PRE-003 decision. The numbers of the 51 original decisions exist only inside their AG groups.

## 4. Original grouped architecture decisions

SPEC §19 (L407–421) records the 51 original decisions **only as 13 grouped ranges**, each with a list of topics. The individual decision records are not available as separate sources. The table below preserves each group's source-defined topics and maps the group as a whole. Where a group lists more topics than decisions (for example AG 13–15 lists four topics for three numbers), no topic is assigned to an individual number.

| Group | Source-defined topics (L409–421) | Primary SPEC sections | Architecture documents | Owning issues (planned) | Planned verification | Related OQs |
| --- | --- | --- | --- | --- | --- | --- |
| AG 1–4 | One identity table, user type, Shield and policies, CLI super admin, same-domain panels | §4 L107; §5 L113–126; §3 L99 | [identity-and-authorization.md](../architecture/identity-and-authorization.md), [filament-panels-and-resources.md](../architecture/filament-panels-and-resources.md) | S1-T01, S1-T02, S1-T03, S1-T04 | Cross-panel isolation, type/role drift, super-admin flag not writable (L387, L397); VER-05, VER-17 | OQ-53, OQ-55a |
| AG 5–8 | Boolean super admin, base role sync, businesses table, abstract resource scoping | §4 L107–109; §5 L124–126; §2 L71 | [identity-and-authorization.md](../architecture/identity-and-authorization.md), [catalog-and-taxonomy.md](../architecture/catalog-and-taxonomy.md), [filament-panels-and-resources.md](../architecture/filament-panels-and-resources.md), [data-model.md](../architecture/data-model.md#businesses) | S1-T02, S1-T03, S1-T05, S1-T17 | Business A/B isolation (L397); base-role sync atomicity | OQ-08, OQ-39, OQ-55d |
| AG 9–12 | Thin resources with shared schemas, approval registration, PostgreSQL, bigint + public ULID | §2 L71; §4 L105, L109; §1 L43 | [overview.md](../architecture/overview.md), [filament-panels-and-resources.md](../architecture/filament-panels-and-resources.md), [moderation-and-publication.md](../architecture/moderation-and-publication.md), [data-model.md](../architecture/data-model.md) | S0-T03, S1-T05, S1-T11, S1-T16, S1-T18, S3-T04 | PostgreSQL constraint tests; VER-03 | OQ-01, OQ-37, OQ-55a |
| AG 13–15 | es/en/fr content, translatable tabs, per-model categories, admin tag dictionary | §1 L42; §4 L105; §7 L154–156 | [localization-geography-and-accessibility.md](../architecture/localization-geography-and-accessibility.md), [catalog-and-taxonomy.md](../architecture/catalog-and-taxonomy.md) | S1-T12, S1-T17, S2-T02, S2-T03, S2-T04 | Translation fallback (L402); tag allowlist; VER-18 | OQ-40, OQ-44b-LOC, OQ-54 |
| AG 16–19 | Four content types, public places, fixed destinations, non-disruptive moderation | §6 L138–150; §7 L158; §8 L168, L184 | [catalog-and-taxonomy.md](../architecture/catalog-and-taxonomy.md), [moderation-and-publication.md](../architecture/moderation-and-publication.md) | S1-T16, S2-T06, S2-T08…S2-T11, S3-T05, S3-T06 | Drafts never leak; rejected change keeps live version (L398) | OQ-06, OQ-11a, OQ-17, OQ-56 |
| AG 20–23 | Staged edits (now inside `approval_requests`), regional locales, Markdown, split audit and activity | §8 L170–176; §4 L107; §6 L140; §9 L206 | [moderation-and-publication.md](../architecture/moderation-and-publication.md), [localization-geography-and-accessibility.md](../architecture/localization-geography-and-accessibility.md) | S1-T12, S1-T14, S1-T18, S2-T02, S3-T02, S3-T03, S3-T10 | Safe Markdown (L402); VER-15 | OQ-45, OQ-52 |
| AG 24–27 | Panel auth rules, caching, Bunny native adapter, strict moderated fields | §5 L128–136; §14 L295; §9 L202; §8 L186 | [identity-and-authorization.md](../architecture/identity-and-authorization.md), [infrastructure-and-integrations.md](../architecture/infrastructure-and-integrations.md), [media-and-storage.md](../architecture/media-and-storage.md), [moderation-and-publication.md](../architecture/moderation-and-publication.md) | S1-T06…S1-T09, S3-T06, S3-T09, S6-T02 | Cache isolation (L402); VER-12, VER-16 | OQ-07, OQ-14a, OQ-14b, OQ-25, OQ-25b, OQ-46 |
| AG 28–31 | Trips/days/items with sharing and `trip_destinations`, optional profiles and tags, MXN/USD/EUR minor units, polymorphic embeddings | §10 L218–228; §10 L214; §7 L164; §13 L264 | [travelers-trips-and-sharing.md](../architecture/travelers-trips-and-sharing.md), [localization-geography-and-accessibility.md](../architecture/localization-geography-and-accessibility.md), [ai-search-and-mcp.md](../architecture/ai-search-and-mcp.md) | S2-T01, S4-T02, S4-T04, S4-T07, S5-T05 | Share links (L400); currency normalization (L402) | OQ-15, OQ-55b, OQ-55g |
| AG 32–35 | Claimable guests, admin widgets, encrypted opt-in needs with anonymous totals, privacy lifecycle | §10 L210–216; §11 L236–240; §12 L242–260 | [travelers-trips-and-sharing.md](../architecture/travelers-trips-and-sharing.md), [privacy-and-security.md](../architecture/privacy-and-security.md), [ai-search-and-mcp.md](../architecture/ai-search-and-mcp.md) | S4-T01, S4-T06…S4-T12, S5-T01 | Guest claims, erasure, encrypted needs (L399, L401) | OQ-20a–d, OQ-22, OQ-23, OQ-24, OQ-24b, OQ-34, OQ-41, OQ-58 |
| AG 36–39 | Custom conversations, admin MCP, opening hours and occurrences, admin notes | §11 L232–234; §15 L308; §6 L148–150; §7 L164; §9 L204 | [travelers-trips-and-sharing.md](../architecture/travelers-trips-and-sharing.md), [ai-search-and-mcp.md](../architecture/ai-search-and-mcp.md), [catalog-and-taxonomy.md](../architecture/catalog-and-taxonomy.md), [moderation-and-publication.md](../architecture/moderation-and-publication.md) | S2-T01, S2-T10, S3-T12, S4-T05, S5-T08 | Occurrences, DST (L402); MCP allowlist; VER-09 | OQ-12, OQ-18, OQ-57 |
| AG 40–43 | Fixed WebP collections, one PWA with default offline trips, deletion lifecycle, notifications, webhooks and outbox | §9 L190–202; §15 L301–306; §12 L253; §14 L297 | [media-and-storage.md](../architecture/media-and-storage.md), [pwa-and-offline-storage.md](../architecture/pwa-and-offline-storage.md), [privacy-and-security.md](../architecture/privacy-and-security.md), [infrastructure-and-integrations.md](../architecture/infrastructure-and-integrations.md) | S1-T19, S3-T08, S4-T11, S6-T04…S6-T06, S6-T14, S6-T15 | Upload attacks, offline purge (L402); VER-08, VER-19 | OQ-11h, OQ-42, OQ-43, OQ-48 |
| AG 44–47 | Redis, PostgreSQL full-text + pgvector, settings vs secrets, OpenAI/Gemini | §14 L279–295; §13 L264–273 | [infrastructure-and-integrations.md](../architecture/infrastructure-and-integrations.md), [ai-search-and-mcp.md](../architecture/ai-search-and-mcp.md) | S0-T04, S1-T15, S5-T02, S5-T04, S6-T01 | VER-04, VER-07, VER-14 | OQ-02, OQ-16, OQ-33, OQ-44a, OQ-44b, OQ-57 |
| AG 48–51 | Dual embeddings, single `approval_requests` table, accessibility catalog and pivot, slide-over forms | §13 L272–273; §8 L170; §7 L160–162; §3 L99 | [ai-search-and-mcp.md](../architecture/ai-search-and-mcp.md), [moderation-and-publication.md](../architecture/moderation-and-publication.md), [localization-geography-and-accessibility.md](../architecture/localization-geography-and-accessibility.md), [filament-panels-and-resources.md](../architecture/filament-panels-and-resources.md) | S1-T05, S1-T18, S2-T05, S5-T05, S5-T06 | Dual-provider fallback, version-specific search (L402); VER-11 | OQ-15, OQ-52 |

## 5. Explicit individual decisions

SPEC names individual decisions only in its Changes table (L9–19). Only those mappings are recorded here.

| Decision | Source text (L) | Grounded content | Architecture | Issues |
| --- | --- | --- | --- | --- |
| AD28 | L14 Trip sharing; L15 Trip destinations | Revocable read-only share links in Phase 1; the `trip_destinations` table is kept | [travelers-trips-and-sharing.md](../architecture/travelers-trips-and-sharing.md#5-trip-sharing), [data-model.md](../architecture/data-model.md#trip_destinations) | S4-T02, S4-T04 |
| AD29, AD34, AD50 | L16 Sensitive needs | Encrypted lists of accessibility feature IDs and sensitive diet codes; lifestyle diets as plain tags; anonymous daily need totals. SPEC lists the three numbers together; their individual content is not separated | [privacy-and-security.md](../architecture/privacy-and-security.md#sensitive-preferences), [data-model.md](../architecture/data-model.md#traveler_profiles) | S4-T07, S4-T08 |
| AD40 | L17 Media | Offer banner, User avatar, `credit` field; sizes 400 / 800 / 1600 / og | [media-and-storage.md](../architecture/media-and-storage.md) | S3-T08 |
| AD41 | L13 PWA | Cached by default whenever the current owner has at least one trip; nothing cached otherwise | [pwa-and-offline-storage.md](../architecture/pwa-and-offline-storage.md) | S6-T14, S6-T15 |
| AD43 | L12 Events | Outbox table kept as specified | [infrastructure-and-integrations.md](../architecture/infrastructure-and-integrations.md#transactional-outbox) | S1-T19 |
| AD49 | L11 Approvals | One `approval_requests` table that also holds the staged payload; `content_revisions` removed | [moderation-and-publication.md](../architecture/moderation-and-publication.md), [data-model.md](../architecture/data-model.md#approval_requests) | S1-T18, S3-T03 |

No other original decision has individual wording in the sources, and none is invented.

## 6. SPEC v1.2 review resolutions

Every row of the Changes table (L9–19), with the superseded v1.1 behaviour that must **not** be revived.

| Area (L) | v1.1 (superseded) | v1.2 (active) | Decision | Lands in | Issues |
| --- | --- | --- | --- | --- | --- |
| Approvals (L11) | `content_revisions` plus `approval_requests` | One `approval_requests` table holding the staged payload; `content_revisions` removed | AD49 | [moderation-and-publication.md](../architecture/moderation-and-publication.md); [data-model.md](../architecture/data-model.md#8-explicit-exclusions) lists `content_revisions` as not created | S1-T18 |
| Events (L12) | Outbox table | Kept as specified | AD43 | [infrastructure-and-integrations.md](../architecture/infrastructure-and-integrations.md#transactional-outbox) | S1-T19 |
| PWA (L13) | Offline trips only after opt-in on a trusted device | Cached by default when the current owner has at least one trip; nothing otherwise | AD41 | [pwa-and-offline-storage.md](../architecture/pwa-and-offline-storage.md) | S6-T15 |
| Trip sharing (L14) | No public shares in Phase 1 | Revocable read-only share links in Phase 1 | AD28 | [travelers-trips-and-sharing.md](../architecture/travelers-trips-and-sharing.md#5-trip-sharing) | S4-T04 |
| Trip destinations (L15) | `trip_destinations` table | Kept as specified | AD28 | [data-model.md](../architecture/data-model.md#trip_destinations) | S4-T02 |
| Sensitive needs (L16) | One encrypted blob | Encrypted ID and code lists; lifestyle diets as tags; anonymous daily totals | AD29, AD34, AD50 | [privacy-and-security.md](../architecture/privacy-and-security.md#sensitive-preferences) | S4-T07, S4-T08 |
| Media (L17) | Offer cover and gallery; no avatar; no credit | Offer `banner`, User `avatar`, `credit`; conversions 400 / 800 / 1600 / og | AD40 | [media-and-storage.md](../architecture/media-and-storage.md) | S3-T08 |
| Naming (L18) | `accessibility_featureables` | `accessibility_featurables` | — | [data-model.md](../architecture/data-model.md#accessibility_featurables) | S2-T05 |
| Packages (L19) | Watchdog on hold | Watchdog v5 and Facehash listed as found; both still behind a review gate | — | [infrastructure-and-integrations.md](../architecture/infrastructure-and-integrations.md#15-conditional-capabilities), [dependencies-and-compatibility.md](../development/dependencies-and-compatibility.md) | S6-T11, S6-T12 (evaluations); S6-T18, S6-T19 (conditional) |

SUM's "Still open" note that Watchdog and Facehash "could not be found" predates v1.2 and is superseded by L19 and L374–375. SUM's simplified retention statements (for example, transcripts deleted after 90 days) are superseded by SPEC L249.

## 7. PRE-003 decisions

### 7.1 Decision log

| ID | Decision | Primary effect |
| --- | --- | --- |
| P-D1 | PRE-003 is documentation and planning only | No application, install or service operation |
| P-D2 | SPEC v1.2 is authoritative; SUM is supporting | Source ranking (§2) |
| P-D3 | Preserve both original sources and the updated TPL unchanged | Source preservation |
| P-D4 | Approved documentation hierarchy and canonical issue naming | `docs/` layout; `docs/issues/stage-N/<id>-<slug>.md` |
| P-D5 | PostgreSQL and Redis exclusive; SQLite prohibited. **Production-service part in force; agent-testing part superseded by P-D49** (§9.1): SQLite in-memory is the only agent test database, never a production database | [local-environment.md](../development/local-environment.md), [testing-and-quality-gates.md](../development/testing-and-quality-gates.md) |
| P-D6 | Complete Stage 0–7 backlog documented before Stage 0 | 94 issues |
| P-D7 | Unresolved material decisions may stay open if recorded and readiness-blocking | [open-questions-and-risks.md](open-questions-and-risks.md) |
| P-D8 | Dedicated worktrees and task branches; manual operator integration; agent never pushes. **Worktree location, squashing and review-file rules updated by P-D49** (§9.1) | [repository-conventions.md](../development/repository-conventions.md#10-git-workflow) |
| P-D9 | No application tests, installs, provisioning or application development in PRE-003 | Verification deferred (VER) |
| P-D10 | External issues, milestones and boards belong to PRE-004 | `Repository issue: Unassigned` |
| P-D11 | The gate approves decomposition and scope freeze before documentation implementation | Batch authorization |
| P-D12 | No share page cached offline, regardless of ownership | Amends SPEC L304 (§8.2) |
| P-D13 | `data-model.md` is the canonical complete database dictionary | [data-model.md](../architecture/data-model.md) |
| P-D14 | Business, category and admission prerequisites in Stage 1; full admission review in Stage 3; no competing admission mechanism | S1-T17, S1-T18, S1-T11, S3-T04 |
| P-D15 | Activity and outbox events persisted atomically with domain changes; external side effects after commit; reliable outbox before its first consumer | Amends SPEC L182 (§8.1) |
| P-D16 | Nullable widget associations and FKs added together in Stage 5 by additive migrations | S5-T01 |
| P-D17 | Activity logging before the first operation that requires it; field auditing and log surfaces later | S1-T14, S3-T02 |
| P-D18 | Persistent settings infrastructure early; domain settings with first consumers; Settings cluster in Stage 6; no secrets in editable settings | S1-T15, S6-T01 |
| P-D19 | Impersonation conditional; public sitemap deferred; S3 adapter conditional, not a Bunny replacement; Watchdog and Facehash behind review gates | S6-T11…S6-T13, S6-T17…S6-T19 |
| P-D20 | Transactional outbox foundation relocated permanently from S3-T01 to S1-T19 | §8.7 |
| P-D21 | S1-T18 owns the complete `approval_requests` schema; Stage 1 activates only business-signup behaviour | S1-T18 |
| P-D22 | Review interfaces separated from executable action services | S3-T11 and action issues |
| P-D23 | Strict media-publication boundary; OQ-14b unresolved; no direct-URL exposure | S3-T08, S3-T09, S3-T05 |
| P-D24 | Persistent settings introduced alongside their first consumers | Settings first-consumer table |
| P-D25 | Conditional capability evaluations require decisions; implementation conditional; Blueprint expected; alternative verification needs approval | S6-T11…S6-T13; S0-T07 |
| P-D26 | Strengthen guest claims, consent ownership, export isolation, deletion replay, Phase 1 provider review, initial catalog indexing, late outbox consumers, business-closure boundaries, production admin security | A-07 |
| P-D27 | Documentation consistency, issue-reference, traceability and dependency corrections | A-08 |
| P-D28 | Amended 94-issue decomposition, 129-file inventory, AC-01…AC-38, six-batch strategy, Batch 1 authorization | Planning baseline |
| P-D29 | Batch 1 and its corrective commit accepted; the 13 architecture documents at `c415d71` are the accepted foundation | Architecture baseline |
| P-D30 | New open-question entries and readiness clarifications approved; their implementation answers remain unresolved | [open-questions-and-risks.md](open-questions-and-risks.md) |
| P-D31 | 94-issue, 388-explicit-edge baseline preserved; eligible Place references in S2-T09 handled by an acceptance constraint, not a backward stage dependency | §8.10 |
| P-D32 | Batch 2 authorized: ten documentation files, two planned commits | Batch authorization |
| P-D33 | Batch 2 accepted at `5e8fce9` | Accepted state |
| P-D34 | OQ-60 covers both the `question_logs` bucket composition and the low-count suppression threshold; no threshold is chosen and the need-statistics threshold is not transferred | [open-questions-and-risks.md](open-questions-and-risks.md#36-ai-search-and-integrations) (OQ-60) |
| P-D35 | Preserve the approved graph and inventory | Planning baseline |
| P-D36 | Batch 3 authorized | Batch authorization |
| P-D37 | B3-D01 (stray validator fragment) and B3-D02 (conditional reverse-dependency documentation) deferred to Batch 6; both resolved in Batch 6 (fragment removed; generated-representation keys documented as emitted) | [plans/README.md §10](../plans/README.md#10-dependency-validation-procedure) |
| P-D38 | Batch 3 accepted at `7e12291` | Accepted state |
| P-D39 | Preserve canonical paths, the graph, the conditional rules and the 129-file inventory | Planning baseline |
| P-D40 | Batch 4 authorized | Batch authorization |
| P-D41 | The reported Stage 0 commit is preserved; its corrections were delivered by a separate commit | Accepted state |
| P-D42 | Restore and republication design deferred; the three request kinds and every publication safeguard are preserved; reusing `publish` is a candidate only | OQ-61; [moderation-and-publication.md](../architecture/moderation-and-publication.md) |
| P-D43 | OQ-55h, OQ-61, OQ-62 and OQ-63 added (Class B) and OQ-17 and OQ-52 refined; no implementation answer approved | §8.13; [open-questions-and-risks.md](open-questions-and-risks.md) |
| P-D44 | Ownership and sequencing clarifications: sluggable conventions S1-T16 and package S1-T17; failed-job persistence contract S0-T04 and operational monitoring S6-T03; strict Eloquent enabled by S0-T02 with the reusable harness from S0-T06; identity generation settled before the first affected schema owner (OQ-55h) without a dependency on S1-T16; supersession owned by S3-T03 (OQ-62); tag dictionary S2-T04 (OQ-63); OQ-52 media components decided before their first consumer | §8.13 |
| P-D45 | Focused Batch 4 corrective commit and substantive coverage review authorized | Batch authorization |
| P-D46 | Authorized instant edits to approved live content produce field-audit records without moderation approval | §8.12 |
| P-D47 | Batch 4 accepted at `f80d22d` | Accepted state |
| P-D48 | Batches 1–4 integrated into `main`; accepted contents and the historical series preserved | Integrated state |
| P-D49 | Updated Decision Gate guidelines adopted: PHP 8.3, SQLite in-memory agent tests with in-process drivers, operator-manual PostgreSQL and Redis verification, revised worktree, Git and reporting policies | §9.1 |
| P-D50 | Batch 5 authorized: Stage 4–7 specifications and reconciliation of documentation affected by P-D49 | Batch authorization |
| P-D51 | Transitional exception: the PRE-003 task keeps its existing worktree and delivers one incremental squashed commit per batch | §9.1 |
| P-D52 | **Pending** — credential lifecycle during reversible voluntary account closure | §7.3 |
| P-D53 | **Pending** — ownership of the Widgets aggregate-usage relation | §7.3 |
| P-D54 | Batch 5 integrated into `main` by the operator before final gate acceptance | Integrated state |
| P-D55 | Final Batch 6 authorized, including the remaining documentation corrections, reconciliation and verification | Batch authorization |

P-D28 planned 13 commits; preserving the accepted Batch 1 corrective commit made the anticipated total 14. The historical series reached 14 commits with Batch 5 (`5ba097d`, the preserved Stage 0 correction of P-D41 included); Batch 6 adds the fifteenth. The final inventory (129 files) and the issue count (94) are unchanged.

**Decision categories.** Approved architecture and domain decisions: P-D1…P-D27, P-D31, P-D34, P-D42…P-D44, P-D46. Workflow and planning-baseline decisions: P-D28, P-D30, P-D35, P-D37, P-D39, P-D49, P-D51. Historical batch authorizations: P-D32, P-D36, P-D40, P-D45, P-D50, P-D55. Accepted or integrated repository states: P-D29, P-D33, P-D38, P-D41, P-D47, P-D48, P-D54. Pending operator decisions: P-D52, P-D53 (§7.3). Before Batch 6 the operator's decision log wrote these as D33…D55; the canonical form is P-D*n*, because bare D*n* collides with the original decisions SPEC names (AD*n*, §3).

### 7.2 Gate outcomes

The gate recorded these outcomes. Where the source of this document does not reproduce the full option text, only the recorded outcome is preserved; no option wording is reconstructed.

| Gate | Recorded outcome | Where it lands |
| --- | --- | --- |
| GATE-01 | A, with registration and approval amendments | P-D14, P-D21, A-02 |
| GATE-02 | A | Recorded outcome only |
| GATE-03 | A | Recorded outcome only |
| GATE-04 | A | Recorded outcome only |
| GATE-05 | B | Recorded outcome only |
| GATE-06 | No share-page caching | P-D12 |
| GATE-07 | Canonical database dictionary | P-D13 |
| GATE-08 | A | Recorded outcome only |

### 7.3 Pending operator decisions

These are operator intake decisions identified during gate review. They are **not approved**, are not numbered open questions (the register's 96 actionable OQ entries are unchanged by them), and no document may treat them as settled.

| ID | Pending decision | Affected behaviour and readiness boundary | Related register entries (verified scope) | Status |
| --- | --- | --- | --- | --- |
| P-D52 | Credential lifecycle during reversible voluntary account closure: whether passkey credentials and OAuth identity associations are retained for reactivation during the grace or removed at request time, and what authorized cancellation restores | S4-T11 FR-04 and AC-04: blocks readiness of that behaviour. Established invariants are unaffected: immediate protected-access denial, session and transient-token revocation, the reversible grace (OQ-20d), authorized cancellation, final statutory erasure, and no restoration of revoked transient tokens | OQ-20d (grace length only) and OQ-34 (legal deadlines only); neither covers credential retention | Pending |
| P-D53 | Ownership of the aggregate-usage relation on the Admin Widgets resource ([SPEC][spec] L333) | The relation needs `question_logs` (created by S5-T07) and the OQ-60 suppression; no issue implements it before the decision. S5-T01 owns the Widgets resource foundation; S5-T07 FR-08 blocks readiness of the relation only | OQ-60 (bucket composition and threshold only) and OQ-49 (FK delete behaviour only); neither assigns the relation | Pending |

## 8. Approved amendments and clarifications

Each amendment states the original source requirement, the approved replacement or clarification, its reason, and where it lands. "Remaining choices" are unresolved and must not be read as decided.

### 8.1 A-01 — Transactional outbox in Stage 1 (P-D15, P-D20)

| Field | Content |
| --- | --- |
| Original | SPEC L182: "Commit. Record the activity, then write outbox events…"; L392 places the outbox in Stage 6 |
| Approved | Domain changes, required activity entries and required outbox events persist **atomically inside** the domain transaction; external side effects run after commit. The foundation is S1-T19 in Stage 1. OQ-42 does not control its placement |
| Reason | Writing events after commit can lose them on a crash between commit and write; producers in Stage 1 and 3 need the outbox before Stage 6 |
| Architecture | [overview.md](../architecture/overview.md#45-transaction-boundaries), [moderation-and-publication.md](../architecture/moderation-and-publication.md#42-approval-transaction-with-amendment-p-d15), [infrastructure-and-integrations.md](../architecture/infrastructure-and-integrations.md#transactional-outbox) |
| Issues | S1-T19; producers S1-T06, S1-T09, S3-T03…S3-T06, S3-T13; consumers S5-T05, S6-T02, S6-T04…S6-T06 |
| Acceptance | AC-09, AC-36 |
| Remaining choices | OQ-11h, OQ-42, OQ-43 |

### 8.2 P-D12 / GATE-06 — No share-page caching

| Field | Content |
| --- | --- |
| Original | SPEC L304 lists "share pages of other owners" among never-cached PWA content |
| Approved | **No** `/t/{token}` share page is cached offline, including the current owner's own shares |
| Reason | Server-side revocation must take effect immediately (L228, L400) for every viewer of a share page |
| Architecture | [pwa-and-offline-storage.md](../architecture/pwa-and-offline-storage.md#42-cache-eligibility-and-exclusions), [travelers-trips-and-sharing.md](../architecture/travelers-trips-and-sharing.md#5-trip-sharing) |
| Issues | S4-T04, S6-T15 |
| Acceptance | AC-36; verification VER-19 |
| Remaining choices | OQ-48 (purge and expiry mechanism) |

### 8.3 A-02 — Complete approval foundation in Stage 1 (P-D14, P-D21)

| Field | Content |
| --- | --- |
| Original | SPEC L388–389 place businesses and categories in Stage 2 and `approval_requests` in Stage 3 |
| Approved | S1-T17 delivers the complete source-defined `businesses` schema and the `business_categories` foundation (including cycle prevention and deletion guards); S1-T18 delivers the complete `approval_requests` schema; Stage 1 activates only `business_signup`; Stage 3 owns review and general moderation. No temporary or competing admission mechanism |
| Reason | Business registration (S1-T11) is a Stage 1 identity deliverable and needs these tables |
| Architecture | [catalog-and-taxonomy.md](../architecture/catalog-and-taxonomy.md#41-businesses-and-business-profiles), [moderation-and-publication.md](../architecture/moderation-and-publication.md), [data-model.md](../architecture/data-model.md#businesses) |
| Issues | S1-T11, S1-T17, S1-T18, S2-T03, S2-T07, S3-T03, S3-T04 |
| Acceptance | AC-09, AC-36 |
| Remaining choices | OQ-08, OQ-37, OQ-39, OQ-40, OQ-47 |

### 8.4 Early activity logging and settings (P-D17, P-D18, P-D24, A-05)

| Field | Content |
| --- | --- |
| Original | SPEC L389 (audits and events in Stage 3); L392 (settings in Stage 6) |
| Approved | Activity logging (S1-T14) before its first security-sensitive use (S1-T03, S1-T13). Settings infrastructure (S1-T15) early; each settings class and field is introduced by its first actual consumer; S6-T01 completes the Settings cluster. Privacy settings are delivered incrementally by their Stage 4 consumers, not first by S4-T12. No secrets in editable settings |
| Reason | Privileged operations require audit evidence; consumers need settings before Stage 6 |
| Architecture | [identity-and-authorization.md](../architecture/identity-and-authorization.md#49-activity-logging-foundation-amendment), [infrastructure-and-integrations.md](../architecture/infrastructure-and-integrations.md#6-persistent-settings) |
| Issues | S1-T14, S1-T15, S3-T02, S6-T01 and the consumers listed there |
| Acceptance | AC-36 |
| Remaining choices | OQ-44a, OQ-44b (parent) and its seven class questions, OQ-45 |

### 8.5 P-D16 — Additive Stage 5 widget associations

| Field | Content |
| --- | --- |
| Original | SPEC L236 records `widget_id` on visitors, trips and conversations; L266 on `question_logs`; table creation is otherwise implied by Stage 4 |
| Approved | The nullable `widget_id` FKs are introduced together with `widgets` in Stage 5 by additive migrations; S5-T01 extends the existing claim, export and erasure contracts |
| Reason | Widgets are a Stage 5 deliverable; Stage 4 tables must not reference a table that does not yet exist |
| Architecture | [data-model.md](../architecture/data-model.md#widgets), [ai-search-and-mcp.md](../architecture/ai-search-and-mcp.md#10-widgets) |
| Issues | S5-T01 |
| Acceptance | AC-36 |
| Remaining choices | OQ-49 |

### 8.6 A-06 — Required evaluations, conditional implementations, Blueprint (P-D19, P-D25)

| Field | Content |
| --- | --- |
| Original | SPEC L310, L375–376 (Watchdog review gate, Facehash, queued impersonation) |
| Approved | S6-T11, S6-T12, S6-T13 are **mandatory evaluations**; each may conclude approved, rejected or deferred, and does not require its own approval as an entry prerequisite. S6-T17, S6-T18, S6-T19 are **conditional implementations**, activated only by an explicit approval. An activated implementation becomes a prerequisite of S6-T16 and STAGE-6-EXIT; a rejected or deferred one is inactive and blocks nothing. Blueprint remains expected tooling; any alternative verification workflow needs explicit approval |
| Reason | Optional capabilities need a recorded decision without forcing installation |
| Architecture | [infrastructure-and-integrations.md](../architecture/infrastructure-and-integrations.md#15-conditional-capabilities) |
| Issues | S0-T07, S6-T11…S6-T13, S6-T16, S6-T17…S6-T19 |
| Acceptance | AC-37 |
| Remaining choices | OQ-04, OQ-05d, OQ-13, OQ-29 |

### 8.7 P-D20 — Outbox relocation (original-to-final mapping)

| Original planning ID | Final planning ID | Note |
| --- | --- | --- |
| S3-T01 (transactional outbox) | **S1-T19** | Permanent. S3-T01 does not exist as an active issue; Stage 3 numbering is S3-T02…S3-T13 (12 issues) |

### 8.8 A-07 — Privacy lifecycle and production security (P-D26)

| Topic | Approved clarification | Architecture | Issues | Remaining choices |
| --- | --- | --- | --- | --- |
| Guest claims | Traveler-only; locking, atomic transfer, owner XOR, deduplication, single use, idempotent retry vs replay | [travelers-trips-and-sharing.md](../architecture/travelers-trips-and-sharing.md#guest-claims) | S4-T09 | OQ-22, OQ-24, OQ-24b |
| Consent ledger | Append-only evidence with authorized transfer, anonymization and erasure exceptions | [privacy-and-security.md](../architecture/privacy-and-security.md#43-consent) | S4-T06, S4-T09, S4-T11 | OQ-24, OQ-55f |
| Export isolation | Owner's records only; claimed data under new owner; erased data not resurrected | [privacy-and-security.md](../architecture/privacy-and-security.md#5-privacy-requests-and-export) | S4-T10, S5-T01 | OQ-22, OQ-58 |
| Deletion replay | Must be resolved before S4-T11 is Ready | [privacy-and-security.md](../architecture/privacy-and-security.md#8-backups-and-deletion-replay) | S4-T11, S6-T07, S6-T16 | OQ-41 |
| Phase 1 provider review | Required before real external catalog processing | [ai-search-and-mcp.md](../architecture/ai-search-and-mcp.md#41-phase-1-provider-review-oq-33) | S5-T02, S5-T05 | OQ-33 |
| Initial indexing and late consumers | Existing eligible content backfilled; events never silently discarded | [ai-search-and-mcp.md](../architecture/ai-search-and-mcp.md#71-initial-indexing-amendment), [infrastructure-and-integrations.md](../architecture/infrastructure-and-integrations.md#consumer-lifecycle) | S5-T05, S1-T19 | OQ-43 |
| Business closure | Not part of traveler erasure | [privacy-and-security.md](../architecture/privacy-and-security.md#6-account-deletion-and-erasure) | S3-T04, S4-T11 | OQ-21 |
| Production admin security | The decided hardening must be enforced and verified at release | [identity-and-authorization.md](../architecture/identity-and-authorization.md#411-production-admin-hardening) | S7-T04 | OQ-28 |

Acceptance: AC-36. The Phase 1 provider review is a Phase 1 requirement, not a Phase 2 follow-up; mocks and fakes do not establish provider acceptance.

### 8.9 A-03, A-04, A-08 — Interfaces, media and consistency

| Amendment | Original | Approved | Architecture | Issues | Remaining choices |
| --- | --- | --- | --- | --- | --- |
| A-03 (P-D22) | SPEC L87, L95 (approval surfaces) | Review interfaces separated from executable actions; each action is exposed only by the issue owning its service; private-storage safeguards before media activation | [moderation-and-publication.md](../architecture/moderation-and-publication.md#6-ownership-and-action-sequencing) | S3-T04…S3-T06, S3-T08, S3-T11, S3-T13 | — |
| A-04 (P-D23) | SPEC L202 (storage flow) | Unapproved media inaccessible to unauthorized users, including through direct object URLs; promotion protocol unresolved | [media-and-storage.md](../architecture/media-and-storage.md#promotion-invariants) | S3-T05, S3-T08, S3-T09 | OQ-14a, OQ-14b |
| A-08 (P-D27) | — | Corrected commit counts, taxonomy initialization (OQ-40), grouped decision references (AG), stage/readiness distinctions, substantive verification | This document; [catalog-and-taxonomy.md](../architecture/catalog-and-taxonomy.md#49-category-taxonomies) | S1-T11, S2-T03 | OQ-40 |

The media amendment constrains every protocol; it does **not** select a promotion algorithm, lock implementation, persistence structure or storage product.

### 8.10 Accepted Batch 1 corrections (B1-F01…B1-F12, P-D29, P-D30)

These corrections clarified ambiguities in the derived architecture. None selects an implementation algorithm; each unresolved part became an open question.

| Finding | Clarified contract | Architecture | Open question |
| --- | --- | --- | --- |
| B1-F01 | Stale `base_version` rejected; approval merge never overwrites instant-edited availability; interim rule: stale approval fails | [moderation-and-publication.md](../architecture/moderation-and-publication.md#43-moderation-concurrency-and-instant-edits) | OQ-56 |
| B1-F02 | Admission diagram corrected; rejection by request kind; self-review absolute | [moderation-and-publication.md](../architecture/moderation-and-publication.md#44-rejection) | OQ-59, OQ-09 |
| B1-F03 | Claims traveler-only; Stage 1 auth without claims; S1-T10 logging sequencing; fail-closed sessions | [identity-and-authorization.md](../architecture/identity-and-authorization.md#74-guest-claim-integration) | OQ-24b, OQ-46 |
| B1-F04 | No XOR on `privacy_requests`; shared caches vs offline exception | [privacy-and-security.md](../architecture/privacy-and-security.md#41a-caches) | OQ-22 |
| B1-F05 | Shared subject/media concurrency; four promotion concerns; payload update-only | [media-and-storage.md](../architecture/media-and-storage.md#promotion-invariants) | OQ-14b, OQ-52 |
| B1-F06 | `?` nullability convention; OQ-55 split; bucket composition open | [data-model.md](../architecture/data-model.md#36-unresolved-physical-representations-oq-55) | OQ-23, OQ-54, OQ-55a–g, OQ-60 |
| B1-F07 | Business and Account resource matrices | [filament-panels-and-resources.md](../architecture/filament-panels-and-resources.md#9-resource-matrix) | — |
| B1-F08 | Business eligibility events and index lifecycle; five source event names only | [ai-search-and-mcp.md](../architecture/ai-search-and-mcp.md#72-eligibility-events-and-index-lifecycle) | OQ-43, OQ-25b |
| B1-F09 | Honeypot, accessibility "any edit", external-I/O timing, offline staleness, OQ-40 factories | Several | OQ-40 |
| B1-F10 | Provider/model selection vs stored provenance | [privacy-and-security.md](../architecture/privacy-and-security.md#10-security-controls) | OQ-57 |
| B1-F11 | Sensitive arrays never exported to admins; owner export undecided | [privacy-and-security.md](../architecture/privacy-and-security.md#5-privacy-requests-and-export) | OQ-58 |
| B1-F12 | S1-T17 owns the complete business schema; no Stage 2 eligibility bypass | [catalog-and-taxonomy.md](../architecture/catalog-and-taxonomy.md#43-ownership-and-reference-rules) | OQ-39, OQ-40 |

### 8.11 P-D31 — S2-T09 eligible-reference acceptance constraint

| Field | Content |
| --- | --- |
| Original | SPEC L144: a linked Place must be eligible and same-owner or public |
| Approved | S2-T09 establishes the Experience schema and authorized draft behaviour. A linked Place must satisfy the eligibility and ownership rules; until the Stage 3 services exist, the nullable `place_id` may stay unset. No temporary eligibility bypass. **No Stage 3 prerequisite is added to S2-T09**; the later publication and eligibility issues (S3-T05, S3-T07) activate the complete behaviour |
| Reason | Preserves the source rule without a backward stage dependency |
| Architecture | [catalog-and-taxonomy.md](../architecture/catalog-and-taxonomy.md#43-ownership-and-reference-rules), [data-model.md](../architecture/data-model.md#experiences) |
| Issues | S2-T09 (acceptance constraint for its future specification), S3-T05, S3-T07 |
| Acceptance | AC-16, AC-27 |


### 8.12 P-D46 — Field audits of authorized instant edits

| Field | Content |
| --- | --- |
| Original | SPEC L186: instant edits change allowlisted availability values without approval; L200: field-level audits of business-relevant changes |
| Approved | An authorized instant edit to approved live content writes a field-audit record without requiring moderation approval: actor, affected record, changed fields, and old and new values redacted per the audit contract; no persistent IP address or user-agent value; written in the same transaction as the edit, so the edit and its audit commit or roll back together |
| Kept separate | Moderation approval (no approval request is created), explicit activity events (OQ-45), content versioning (OQ-56) and outbox emission (OQ-43) |
| Architecture | [moderation-and-publication.md — Instant-edit allowlist](../architecture/moderation-and-publication.md#instant-edit-allowlist); [data-model.md — audits](../architecture/data-model.md#audits) |
| Issues | S3-T02 (field-audit capability), S3-T06 (instant-edit action that records it) |

### 8.13 P-D43 and P-D44 — Register additions, refinements and ownership clarifications

| Item | Approved content | Register |
| --- | --- | --- |
| OQ-55h | Application-owned `bigint` identity generation (`GENERATED ALWAYS` versus `GENERATED BY DEFAULT`) settled before the first affected schema owner becomes Ready; package migrations untouched without verification; no dependency on S1-T16 | [§3.8](open-questions-and-risks.md#38-physical-database-representations) |
| OQ-61 | Restore and republication workflow; three request kinds preserved; reusing `publish` a candidate only | [§3.4](open-questions-and-risks.md#34-moderation-media-and-eligibility) |
| OQ-62 | Approval-request supersession, distinct from withdrawal, rejection, stale rejection and resubmission | [§3.4](open-questions-and-risks.md#34-moderation-media-and-eligibility) |
| OQ-63 | Tag active-state representation and in-use deletion | [§3.3](open-questions-and-risks.md#33-catalog-taxonomy-and-localization) |
| OQ-17 refinement | Adds a previously valid related record that later becomes ineligible; parent behaviour unresolved; no related-data exposure | [§3.4](open-questions-and-risks.md#34-moderation-media-and-eligibility) |
| OQ-52 refinement | Five independently timed components, each resolved before its own first consumer | [§3.4](open-questions-and-risks.md#34-moderation-media-and-eligibility) |
| P-D44 ownership | Sluggable S1-T16 / S1-T17; failed jobs S0-T04 / S6-T03; strict Eloquent S0-T02 / S0-T06; identity generation at the first affected schema owner | [overview.md](../architecture/overview.md); the owning specifications |

### 8.22 Stage 1 entry and canonical user identity (D49–D54, S1-T01)

Operator session decisions approved for the S1-T01 implementation run (D49, D50 and the S1-T01 scope freeze in the task prompt; D52–D54 at the S1-T01 intake). Not to be confused with planning decisions P-D49…P-D54 (§7.1).

**Decision D49:** Conditional Stage 1 entry for local development. Stage 1 implementation may proceed while Stage 0's hosted CI verification (S0-T08) and the operator's live PostgreSQL and Redis verifications remain outstanding; those remain open and are not satisfied by Stage 1 work. No deployment is authorized.

**Decision D50:** S1-T01 uses additive, reversible identity migrations that extend the retained skeleton `users` table (OQ-53 / D16) instead of creating a parallel table or editing accepted migrations. Its security assurance is a source-based security audit with targeted regression tests, the approved alternative to unavailable Blueprint tooling (P-D25, D42).

**Decision D51:** The task identity is fixed as `s1-t01-user-identity` (worktree `.worktrees/s1-t01-user-identity`, branch `agent/s1-t01-user-identity`).

**Decision D52 (OQ-55a):** `public_id` is stored as `char(26)` holding a ULID in lowercase Crockford base32 (the form Laravel's `HasUlids` generates), with a CHECK constraint that accepts only that form (`^[0-7][0-9a-hjkmnp-tv-z]{25}$`) and a unique constraint. The model assigns it at insert and it is immutable. The representation applies to every application-owned ULID column; later owners reuse the S1-T01 convention (`App\Models\Concerns\HasPublicUlid`).

**Decision D53 (OQ-55h):** Application-owned `bigint` primary keys use `GENERATED BY DEFAULT AS IDENTITY`. For the retained skeleton `users` table, S1-T01 converts the Laravel `bigserial` default to that identity, keeping existing values and continuing after the highest one. Package-owned migrations are not changed without package verification.

**Decision D54:** The S1-T01 email normalization rule: remove surrounding whitespace and lowercase the whole address with Unicode case mapping; nothing else (no provider-specific folding, no IDN conversion). The normalized value is stored and is what `unique(email)` compares. Recorded in [data-model.md — users](../architecture/data-model.md#users).

**Implementation:** `database/migrations/2026_12_10_000000_add_identity_columns_to_users_table.php`, `App\Models\User`, `App\Enums\UserType`, `App\Models\Concerns\HasPublicUlid`, `App\Support\Identity\EmailNormalizer`, `Database\Factories\UserFactory`. Migration order, preconditions, rollback and manual checks: [S1-T01 verification evidence](../issues/stage-1/S1-T01-user-identity.md#verification-evidence) and [postgresql-operator-verification.md](../development/postgresql-operator-verification.md).

**Effect on other decisions:** OQ-55a and OQ-55h are resolved ([open-questions-and-risks.md §3.8](open-questions-and-risks.md#38-physical-database-representations)). D16 is unchanged: exactly one migration creates `users`, and `password_reset_tokens` stays with S1-T06. Outstanding Stage 0 verification (hosted CI, live PostgreSQL and Redis) is unchanged.

**Verification boundary:** Automated verification ran on PHP 8.3 with SQLite in-memory (P-D49). PostgreSQL CHECK, identity, `timestamptz` and concurrency behaviour are **manual (PostgreSQL)** checks for the operator after cherry-picking.

### 8.21 Continuous integration platform and verification boundary (D45–D48, S0-T08)

Operator session decisions at the S0-T08 intake, approved by the S0-T08 implementation prompt. Not to be confused with planning decisions P-D45…P-D48 (§7.1).

**Decision D45 (OQ-03):** The CI platform is GitHub Actions on GitHub-hosted Linux runners. The required quality workflow runs on pull requests and on pushes to `main`. There is no deployment or release workflow.

**Decision D46:** Ordinary CI runs PHP 8.3 with SQLite in-memory and Laravel's in-process drivers. No PostgreSQL or Redis service container, no production or shared-development service connection, and no automatic execution of the operator-only live tests (the `pgsql` group stays skipped; the operator PostgreSQL mode is never set).

**Decision D47:** Local implementation verification is separate from hosted CI verification. The implementation agent never pushes, opens a pull request, dispatches a workflow or contacts the remote repository. Hosted verification happens after gate-authorized integration and the operator's push; local verification is never reported as a hosted CI pass.

**Decision D48:** The task identity is fixed as `s0-t08-continuous-integration` (worktree `.worktrees/s0-t08-continuous-integration`, branch `agent/s0-t08-continuous-integration`).

**Implementation:** `.github/workflows/ci.yml` (one job: PHP 8.3 runtime assertion, `composer validate --strict`, locked `composer install` with the testing environment for its hooks, platform checks, a standalone fail-closed test-environment preflight, then `composer quality`); `permissions: contents: read`; actions pinned to commit SHAs; Composer pinned by version and checksum; no secret, service, cache or artefact. Configuration, security boundaries, hosted verification procedure and troubleshooting: [testing-and-quality-gates.md §5.8](../development/testing-and-quality-gates.md#58-continuous-integration-s0-t08); CI row of [local-environment.md §5](../development/local-environment.md#5-environment-separation-and-isolation).

**Effect on other decisions:** P-D49's CI policy (§9.1) now has its platform. D8, D9 and D21 (SQLite-only agent tests; live PostgreSQL and Redis checks are operator-only), D27 (PhpRedis is loaded in CI but never connected), D39 (Larastan level 5, Pint `laravel` preset, count-limited exceptions), D42 (no Blueprint; CI needs no licensed package) and D44 (MCP disabled) are unchanged and enforced by the workflow's design.

**Verification boundary:** The workflow's structure and every `run` step were verified locally on PHP 8.3 (S0-T08 implementation report). Actual hosted runs — a passing run on `main` and the deliberately failing runs of S0-T08 AC-03 and AC-04 — are **pending operator verification** and are recorded in the [S0-T08 verification evidence](../issues/stage-0/S0-T08-continuous-integration.md#verification-evidence).

### 8.20 Boost MCP safety strategy (D44, S0-T07)

**Decision D44:** Operator session decision at the S0-T07 Decision Gate (explicit operator approval; corrective work #1). Not to be confused with planning decision P-D44 (§8.13). The historical isolated MCP startup verification of S0-T07 is accepted as evidence of tooling functionality; it is not an authorization for unrestricted MCP execution. Boost and its persistent generated guidelines are retained. Live MCP activation stays disabled by default until an explicitly approved safe startup procedure exists. Boost documentation searches are never executed while TLS certificate verification is disabled. Application runtime configuration policies are not weakened to accommodate Boost. The earlier unsandboxed documentation search and the TLS limitation are recorded as historical observations and are not repeated.

**Implementation:** permanent amendment D44 and the revised Boost tool policy in `.ai/guidelines/decision-gate-contract.md`, regenerated into the `CLAUDE.md` Boost block; `boost.json` regenerated through the supported interactive `boost:install` without the MCP feature, which also removes the generated MCP tool and documentation-search guidance; the generated `.mcp.json` removed (Boost never deletes it); procedure, history and the commands that require prior authorization in [local-environment.md §6.1](../development/local-environment.md#61-laravel-boost-and-agent-guidelines-s0-t07); evidence in [dependencies-and-compatibility.md §11.21](../development/dependencies-and-compatibility.md#1121-boost-and-blueprint-tooling-acceptance-s0-t07).

**Effect on other decisions:** D41 (persistent contract guideline) and D42 (Blueprint deferral) are unchanged; OQ-04's disposition and P-D25's per-issue alternative-verification requirement are preserved. Where C2 refers to Boost documentation search, installed `vendor/` source and official documentation are the verification sources. Approval of a future safe MCP startup procedure is pending and requires a separate operator decision.

### 8.19 Boost contract guideline and Blueprint availability (D41, D42, S0-T07)

**Decision D41:** Operator session decision at the S0-T07 Decision Gate (OQ-04 guideline component). The Standing Agent Contract is installed as a persistent Laravel Boost custom guideline, `.ai/guidelines/decision-gate-contract.md`, containing an explicit precedence statement, the permanent workflow amendments D20 (Desktop patch and report evidence, isolated-index patch verification) and D38 (automatically generated worktrees are ignored; only the designated implementation worktree is used), the approved verification contract, this repository's Boost tool policy, and C1–C14 verbatim from [TPL][tpl] §12. Boost merges it into the generated `CLAUDE.md` block; generated files are never edited by hand.

**Decision D42:** Operator session decision at the S0-T07 Decision Gate (OQ-04 licensing component). `filament/blueprint` is installed only if an approved, stable, compatible and reproducible anonymous installation is available; otherwise its absence and licensed availability limitation are documented. Outcome: not installed (HTTP 401 at the licensed repository, S0-T01 evidence). Activation remains an operator-controlled licensing action followed by a separately approved installation task.

**Implementation:** `composer.json` / `composer.lock` (`laravel/boost` v2.11.1, `require-dev`), `config/boost.php` (tool exclusions, rules off, browser logger off), `.ai/guidelines/decision-gate-contract.md`, generated `CLAUDE.md` block, `.claude/skills/`, `boost.json` (the generated `.mcp.json` was later removed under D44, §8.20); procedure in [local-environment.md §6.1](../development/local-environment.md#61-laravel-boost-and-agent-guidelines-s0-t07); evidence in [dependencies-and-compatibility.md §11.21](../development/dependencies-and-compatibility.md#1121-boost-and-blueprint-tooling-acceptance-s0-t07).

**Verification boundary:** Installation, generation, regeneration and an MCP stdio probe verified on PHP 8.3 with outbound network denied and no PostgreSQL or Redis reachable (one documentation-search startup ran outside that restriction; see §8.20). Loading by a new Claude Code session is not verified by the agent. The P-D25 alternative-verification component of OQ-04 is not decided here; it is decided before acceptance of each issue whose scope freeze requires Blueprint.

### 8.18 Static analysis level, formatting preset and normalization (D39, D40, S0-T06)

**Decision D39:** Operator session decision at the S0-T06 Decision Gate. Larastan runs at **level 5**; Pint uses the **`laravel`** preset. Exactly two analysis exceptions are approved, both for `larastan.noEnvCallsOutsideOfConfig` in accepted S0-T04 code that runs only while configuration loads:

- `app/Support/RedisConnectionDefinitions.php`: count 17 (`configure()` is called only from `config/database.php`).
- `app/Support/RedisRuntimeConfigurationPolicy.php`: count 1 (the `env('APP_NAME')` fallback of `config('app.name')`).

Each exception is limited to that rule, that file and that count. No baseline file or wildcard is used.

**Decision D40:** Operator session decision at the S0-T06 Decision Gate. A one-time, formatting-only Pint normalization of the 28 files in accepted S0-T02…S0-T05 code that failed the `laravel` preset is made inside S0-T06's squashed commit. This is a specific exception to TPL C9's rule against formatting files a task does not otherwise change.

**Implementation:** `phpstan.neon`, `pint.json`; normalization inventory and review in the S0-T06 implementation report ([testing-and-quality-gates.md §5.6](../development/testing-and-quality-gates.md#56-quality-gates-and-run-procedure-s0-t06)).

**Verification boundary:** `composer analyse`, `composer lint` and `composer quality` on PHP 8.3 with SQLite in-memory and in-process drivers ([S0-T06 verification evidence](../issues/stage-0/S0-T06-quality-tooling-and-test-harness.md#verification-evidence)). Raising the level or adding an exception needs a new decision.

### 8.17 OQ-31 failed-job persistence (D28, S0-T04)

**Decision:** Operator session decision **D28** — PostgreSQL stores failed jobs via Laravel's standard **`database-uuids`** provider and migration `failed_jobs`. Croustibat Filament Jobs Monitor (package migrations and UI) remains **S6-T03**.

**Implementation:** `config/queue.php` failed provider; `database/migrations/0001_01_01_000001_create_failed_jobs_table.php`; `AppServiceProvider::registerSyncFailedJobPersistence()` (sync driver only; workers use `WorkCommand::logFailedJob()`); synthetic verification job for automated contract tests.

**Failure records:** Payloads must not contain secrets or unnecessary personal data; access restricted to authorized operators; retention/pruning owned by later operations issues (no invented retention period at S0-T04).

**Verification boundary:** Automated tests on `sync` with SQLite in-memory only (P-D49). Live worker retry behaviour and PostgreSQL row inspection are **manual** checks ([redis-operator-verification.md](../development/redis-operator-verification.md), [postgresql-operator-verification.md](../development/postgresql-operator-verification.md)).

### 8.16 OQ-02 Redis baseline (D27, S0-T04)

**Decision:** Operator session decision **D27** — **Redis 8.2.x** with **PhpRedis** on PHP 8.3; non-clustered deployment with logical databases **0** (queue), **1** (cache), **2** (session), **3** (permission); environment-qualified prefixes.

**Implementation:** `config/database.php` Redis connections; `config/cache.php` (`permission` store); `config/session.php`; `config/queue.php` and `config/redis-topology.php`; `config/permission.php` cache store binding for S1-T02.

**Verification boundary:** Configuration tests without Redis contact (P-D49). Live separation and queue placement are **manual (Redis)** ([redis-operator-verification.md](../development/redis-operator-verification.md), VER-04).

### 8.15 OQ-01 PostgreSQL baseline (D23, S0-T03)

**Decision:** Operator session decision **D23** (PostgreSQL **18.x** as the application database target with PostGIS, pgvector (`vector`), and unaccent). Historical PostgreSQL 15 remains the documented minimum capability floor for `NULLS NOT DISTINCT` (VER-13); it is not the selected baseline.

**Implementation:** `config/postgresql.php`; driver-guarded migration `0000_12_31_235959_enable_postgresql_baseline_extensions.php`; operator procedure [postgresql-operator-verification.md](../development/postgresql-operator-verification.md).

**Verification boundary:** Automated agent tests confirm configuration and SQLite-safe migration paths only (P-D49). Extension versions, server major version, and `NULLS NOT DISTINCT` behaviour on a live server are **manual (PostgreSQL)** (VER-03, VER-13).

### 8.14 OQ-53 skeleton migration disposition (D16, S0-T02)

**Decision:** Operator session decision **D16** (OQ-53 migration disposition at S0-T02). Recorded in full in [S0-T02 verification evidence — OQ-53 / D16](../issues/stage-0/S0-T02-laravel-application-skeleton.md#oq-53--d16--skeleton-migration-disposition-recorded).

**Summary:** Retain adapted Laravel `users` and `password_reset_tokens` migrations; omit database sessions, cache, queue and failed-job tables; defer Filament `notifications` until package integration. Later owners extend retained tables without competing schemas (S1-T01, S1-T06).

## 9. PRE-001 workflow traceability

These are the development-workflow requirements, as established by the decision-gate template and as updated by the operator's current guidelines (P-D49, §9.1). Individual PRE-001 decision wording is not available and is not reconstructed; each row cites the section of the current [TPL][tpl] that establishes the requirement. Where a row's historical form differed, §9.1 records the supersession.

| Requirement | TPL section | Elaborated in |
| --- | --- | --- |
| One worktree per task at `<primary checkout>/.worktrees/<task-slug>`; primary checkout read-only for agent work; agents never create a second worktree or remove one | C3 | [repository-conventions.md](../development/repository-conventions.md#10-git-workflow) |
| Task branch prefix `agent/` | PROJECT SETTINGS | [repository-conventions.md](../development/repository-conventions.md#10-git-workflow) |
| Commit only on the task branch; never push, tag or open pull requests; squash to the approved commit plan (default one commit) before every report; never rewrite accepted or frozen commits | C4 | [repository-conventions.md](../development/repository-conventions.md#10-git-workflow) |
| Manual integration by the operator; pull request message written by the gate | §7.1 Lifecycle, §11.1 | [issue-driven-development.md](../development/issue-driven-development.md) |
| PostgreSQL is the only production database; Redis for cache, queues, sessions; SQLite never a production database | PROJECT SETTINGS; §7 Data services | [local-environment.md](../development/local-environment.md) |
| Agent tests on PHP 8.3 with SQLite in-memory and in-process drivers only; no agent connection to PostgreSQL or Redis; driver-guarded PostgreSQL-only DDL; operator manual PostgreSQL and Redis checks after cherry-picking | PROJECT SETTINGS; §7 Data services, Testing; C7 | [testing-and-quality-gates.md](../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules) |
| Documentation-first gate before Stage 0 | §6 Documentation gate | [issue-driven-development.md](../development/issue-driven-development.md) |
| Issue-driven documentation; one canonical specification per issue; stable planning IDs | §7.1; C8 | [issue-driven-development.md](../development/issue-driven-development.md) |
| Documentation bootstrap exception | C8 | [repository-conventions.md](../development/repository-conventions.md#9-documentation) |
| External planning operations need separate authorization | §7.1 External planning tools; C8 | [issue-driven-development.md](../development/issue-driven-development.md) |
| Boost and Blueprint boundaries; never assume installation | §2 Bootstrap; C5; C14 | [dependencies-and-compatibility.md](../development/dependencies-and-compatibility.md) |
| Evidence-based acceptance; unexecuted checks are unverified; manual (PostgreSQL) and manual (Redis) criteria are listed for the operator, never reported as passed by the agent | §10; §11; C7 items 11, 18 | [testing-and-quality-gates.md](../development/testing-and-quality-gates.md) |
| Checkpoint and context hygiene | §4; C12 | [issue-driven-development.md](../development/issue-driven-development.md) |
| Review file after every implementation and follow-up run (`git format-patch --stdout`, full messages and diff); series patches on request | §8.4; C13 | [issue-driven-development.md](../development/issue-driven-development.md) |
| Task tiers; separate Blueprint prompt only for large UI work; security audit as the last step of a High-risk implementation run | §5; §8.5; §8.6 | [testing-and-quality-gates.md](../development/testing-and-quality-gates.md#8-blueprint-security-audit-and-decision-triggers) |

The TPL's PROJECT SETTINGS block keeps `{{FILL}}` placeholders for project-specific values (for example the base branch, tracker URL and PostgreSQL version). Those values are established by the operator, not inferred from this repository. The fixed values used here are the task branch prefix (`agent/`), the agent prompt language (English), the stack (including PHP 8.3), the data services, and the agent test environment.

### 9.1 Updated Decision Gate guidelines (P-D49)

The operator adopted updated Decision Gate guidelines (P-D49, §7.1). They supersede the historical development and verification policy below. Historical decisions keep their recorded meaning; only the superseded policy stops being operative. Production data services and every approved domain, schema, authorization and privacy decision are unchanged.

| Topic | Historical policy (template blob `517a166`; P-D5, P-D8) | Current policy (P-D49) | Elaborated in |
| --- | --- | --- | --- |
| PHP | PHP 8.4 target ([SPEC][spec] L29, L380) | PHP 8.3: minimum supported version and the only agent test version; no PHP 8.4+ syntax or functions. SPEC is preserved verbatim; this decision supersedes its PHP version | [local-environment.md §3](../development/local-environment.md#3-runtime-targets), [dependencies-and-compatibility.md §6](../development/dependencies-and-compatibility.md#6-acceptance-procedure) |
| Production database and runtime services | PostgreSQL only; Redis for cache, queues, sessions, permission cache | **Unchanged** | [overview.md §3.2](../architecture/overview.md#32-runtime-stack-expected-not-verified) |
| Agent test database | Isolated, disposable PostgreSQL; SQLite prohibited | SQLite in-memory only (`DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`); never a production database | [testing-and-quality-gates.md §5](../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules) |
| Agent runtime services in tests | Isolated, disposable Redis | `array` cache and session, `sync` queue, `array` mail, `null` broadcaster | [local-environment.md §4](../development/local-environment.md#4-data-services) |
| Agent service contact | Agents provisioned and verified disposable PostgreSQL and Redis services | Agents never connect to PostgreSQL, Redis or any other database or cache server, including through Boost, tinker or direct queries | [local-environment.md §7](../development/local-environment.md#7-preflight-before-migrations-or-integration-tests) |
| PostgreSQL and Redis evidence | Agent-run integration tests | Operator manual checks after cherry-picking, reported as manual (PostgreSQL) / manual (Redis); required before Done and before gates that need the evidence ([SPEC][spec] L380 "test on real PostgreSQL and Redis" is satisfied this way) | [testing-and-quality-gates.md §5.3](../development/testing-and-quality-gates.md#53-operator-manual-postgresql-and-redis-verification) |
| Migrations | PostgreSQL only | Also runnable on SQLite in-memory: PostgreSQL-only DDL driver-guarded; the PostgreSQL branch stays the complete production schema | [repository-conventions.md §7](../development/repository-conventions.md#7-database-conventions) |
| CI | Per-job disposable PostgreSQL and Redis | PHP 8.3 with SQLite in-memory and in-process drivers; platform GitHub Actions (OQ-03 resolved by D45, §8.21) | [testing-and-quality-gates.md §5.8](../development/testing-and-quality-gates.md#58-continuous-integration-s0-t08) |
| Worktrees | One dedicated worktree per task at an operator-chosen path | One worktree per task at `<primary checkout>/.worktrees/<task-slug>`; created by the first prompt, reused later; never a second one, never removed by an agent | [repository-conventions.md §10](../development/repository-conventions.md#10-git-workflow) |
| Commits | Coherent units; documentation in its own commit; reported commits never rewritten | Squashed to the approved commit plan (default one commit) before every report; accepted or frozen commits never rewritten | [repository-conventions.md §10](../development/repository-conventions.md#10-git-workflow) |
| Review evidence | Review or series patches on request (`git diff`) | One review file after every implementation and follow-up run: `git format-patch --stdout <approved incremental base>..HEAD` | [issue-driven-development.md §7](../development/issue-driven-development.md) |
| Blueprint | Read-only planning for Standard-tier Filament work | Separate Blueprint prompt only for large UI work or on request; otherwise guidelines applied during implementation | [testing-and-quality-gates.md §8](../development/testing-and-quality-gates.md#8-blueprint-security-audit-and-decision-triggers) |
| Security audit | Separate read-only audit prompt | Last step of the High-risk implementation run; in-scope fixes folded into the commit | [testing-and-quality-gates.md §8](../development/testing-and-quality-gates.md#8-blueprint-security-audit-and-decision-triggers) |
| Boost tools | Schema inspection and database-query tools allowed only against verified isolated environments | Schema read from migrations; tinker, database-query and database-schema tools forbidden | S0-T07 |
| Decisions in prompts | Repository facts through discovery prompts | Numbered assumptions (adapt if false / stop if false); discovery only when an operator decision depends on facts; ordinary choices made by the agent and reported; hard stops limited to C1 | [issue-driven-development.md §7](../development/issue-driven-development.md) |

The PRE-003 task itself keeps its pre-existing worktree and branch by an explicit transitional exception (P-D51); that exception is not the general convention.

## 10. Coverage and limitations

| Coverage level | Decisions |
| --- | --- |
| **Complete traceability** (source text, architecture, issues, verification) | AD28, AD29/AD34/AD50, AD40, AD41, AD43, AD49; every v1.2 resolution; P-D12…P-D27; A-01…A-08; B1-F01…B1-F12; P-D31; P-D34; P-D42…P-D44; P-D46; P-D49 |
| **Group-level traceability only** | The 51 original decisions, through AG 1–4 … AG 48–51; individual meanings are not separated |
| **Recorded outcome only** | GATE-02, GATE-03, GATE-04, GATE-05, GATE-08 |
| **Deferred implementation evidence** | Every decision: no issue is implemented, accepted or verified |
| **Open implementation choices** | Listed per decision above and owned by [open-questions-and-risks.md](open-questions-and-risks.md) |
| **Process decisions** (no architecture landing) | P-D1…P-D11, P-D28…P-D30, P-D32, P-D33, P-D35…P-D41, P-D45, P-D47, P-D48, P-D50, P-D51, P-D54, P-D55 |
| **Pending — not approved** | P-D52, P-D53 (§7.3) |

To trace a requirement into a future issue specification: find the AG group or amendment, follow its architecture document for the contract, use the issue ID for ownership, and take the open questions and VER items that the issue must resolve or satisfy from the register.

## 11. Related documents

[open-questions-and-risks.md](open-questions-and-risks.md) · [overview.md](../architecture/overview.md) · [issue-driven-development.md](../development/issue-driven-development.md) · [dependencies-and-compatibility.md](../development/dependencies-and-compatibility.md)

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
[sum]: <../Travel Assistant — Admin Architecture Summary.md>
[tpl]: <../../decision-gate-template.md>
