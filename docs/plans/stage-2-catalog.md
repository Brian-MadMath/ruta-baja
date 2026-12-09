# Stage 2 — Catalog and Taxonomy

> **Status: approved stage plan.** Nothing in this stage is implemented or verified. Every issue links its written specification; no issue is Ready.

Navigation: ← [Stage 1 — Identity and Authorization](stage-1-identity.md) · [Roadmap](README.md) · [Issue index](../issues/README.md) · [Documentation index](../README.md) · [Stage 3 — Moderation and Media](stage-3-moderation-and-media.md) →

## 1. Identity and objective

Stage 2 builds the complete authorized catalog and taxonomy foundations — value contracts, translated fields, taxonomies, tags, accessibility, business profiles and the four content types — as **draft and internal** foundations, without publication. 11 mandatory issues.

## 2. Sources and decisions

[SPEC][spec] §6 L138–150, §7 L152–164, §16 L318–326; [catalog-and-taxonomy.md](../architecture/catalog-and-taxonomy.md), [localization-geography-and-accessibility.md](../architecture/localization-geography-and-accessibility.md), [data-model.md](../architecture/data-model.md). Decisions: P-D14, P-D31, A-03, A-08, B1-F06, B1-F12.

## 3. Delivered capabilities and exclusions

Delivered: money, schedule and geospatial contracts; translatable, safe-Markdown and map fields; four remaining category tables and taxonomy management; the tag dictionary; the accessibility catalog; shared content and draft-state foundation; business profiles; places, experiences, events with occurrences, and offers.

Excluded: any submission or publication path; public eligibility; re-creation of `business_categories` or the business schema (S1-T17); temporary bypasses of eligibility or ownership rules.

## 4. Entry conditions

`STAGE-2-ENTRY` requires `STAGE-1-EXIT`, the Stage 1 changes integrated, and operator authorization.

## 5. Issue inventory

<!-- inventory:start -->
| ID | Title | Class | Type | Risk | Canonical path | Prerequisites | Readiness blockers | Not readiness blockers | Repository issue |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| S2-T01 | Money schedules and geospatial queries | M | feature | Standard | [`docs/issues/stage-2/S2-T01-money-schedules-and-geospatial-queries.md`](../issues/stage-2/S2-T01-money-schedules-and-geospatial-queries.md) | S1-T16 | OQ-55b | — | Unassigned |
| S2-T02 | Translatable markdown and map fields | M | feature | Standard | [`docs/issues/stage-2/S2-T02-translatable-markdown-and-map-fields.md`](../issues/stage-2/S2-T02-translatable-markdown-and-map-fields.md) | S1-T16, S1-T05, S0-T05 | — | — | Unassigned |
| S2-T03 | Category taxonomies | M | feature | Standard | [`docs/issues/stage-2/S2-T03-category-taxonomies.md`](../issues/stage-2/S2-T03-category-taxonomies.md) | S1-T17, S1-T05, S2-T02 | OQ-11j, OQ-40, OQ-55a, OQ-55c, OQ-55h | — | Unassigned |
| S2-T04 | Tag dictionary | M | feature | Standard | [`docs/issues/stage-2/S2-T04-tag-dictionary.md`](../issues/stage-2/S2-T04-tag-dictionary.md) | S1-T05, S1-T16, S2-T02 | OQ-63 | — | Unassigned |
| S2-T05 | Accessibility feature catalog | M | feature | Standard | [`docs/issues/stage-2/S2-T05-accessibility-feature-catalog.md`](../issues/stage-2/S2-T05-accessibility-feature-catalog.md) | S1-T05, S1-T17, S2-T02 | OQ-40, OQ-55a, OQ-55c, OQ-55h | — | Unassigned |
| S2-T06 | Catalog content foundation | M | feature | High-risk | [`docs/issues/stage-2/S2-T06-catalog-content-foundation.md`](../issues/stage-2/S2-T06-catalog-content-foundation.md) | S1-T05, S1-T16, S1-T17, S2-T01, S2-T02 | OQ-11a, OQ-56, OQ-55a | — | Unassigned |
| S2-T07 | Business profiles | M | feature | High-risk | [`docs/issues/stage-2/S2-T07-business-profiles.md`](../issues/stage-2/S2-T07-business-profiles.md) | S1-T05, S1-T11, S1-T17, S2-T02, S2-T03, S2-T05 | OQ-08, OQ-47 | — | Unassigned |
| S2-T08 | Places | M | feature | High-risk | [`docs/issues/stage-2/S2-T08-places.md`](../issues/stage-2/S2-T08-places.md) | S2-T03, S2-T04, S2-T05, S2-T06, S2-T07 | OQ-11a, OQ-40, OQ-55a, OQ-55d, OQ-55h | — | Unassigned |
| S2-T09 | Experiences | M | feature | High-risk | [`docs/issues/stage-2/S2-T09-experiences.md`](../issues/stage-2/S2-T09-experiences.md) | S2-T03, S2-T04, S2-T05, S2-T06, S2-T08 | OQ-11a, OQ-11b, OQ-40, OQ-55a, OQ-55b, OQ-55c, OQ-55d, OQ-55h | — | Unassigned |
| S2-T10 | Events and occurrences | M | feature | High-risk | [`docs/issues/stage-2/S2-T10-events-and-occurrences.md`](../issues/stage-2/S2-T10-events-and-occurrences.md) | S2-T01, S2-T03, S2-T04, S2-T05, S2-T06, S2-T08 | OQ-11a, OQ-12, OQ-40, OQ-55a, OQ-55b, OQ-55d, OQ-55h | — | Unassigned |
| S2-T11 | Offers | M | feature | High-risk | [`docs/issues/stage-2/S2-T11-offers.md`](../issues/stage-2/S2-T11-offers.md) | S2-T01, S2-T03, S2-T04, S2-T06, S2-T08, S2-T09, S2-T10 | OQ-11a, OQ-11c, OQ-40, OQ-55a, OQ-55b, OQ-55e, OQ-55h | — | Unassigned |
<!-- inventory:end -->

## 6. Responsibilities

| Issue | Responsibility boundary |
| --- | --- |
| S2-T01 | Money (integer minor units, OQ-55b), opening-hours schedules and PostGIS query contracts |
| S2-T02 | Translatable fields, the single safe Markdown renderer, normalized map fields with typed coordinates |
| S2-T03 | `place_`, `experience_`, `offer_` and `event_categories` with their integrity rules; category management UI for all five. Does not recreate `business_categories` |
| S2-T04 | Admin-managed tag dictionary and type allowlist; businesses select existing tags only |
| S2-T05 | Accessibility feature catalog and `accessibility_featurables`; any edit clears verification |
| S2-T06 | Shared catalog content columns, conventions and draft states; `content_version` behaviour (OQ-56 resolved first) |
| S2-T07 | Business profile behaviour and authorized management interfaces; the schema remains S1-T17's |
| S2-T08 | Places, including admin-managed public places that businesses cannot claim |
| S2-T09 | Experiences and their Place references, under the eligible-reference constraint (§8) |
| S2-T10 | Events and materialized occurrences (OQ-12) |
| S2-T11 | Offers with target, ownership, currency and discount constraints (OQ-11c, OQ-55e) |

## 7. Dependency-aware execution order

<!-- waves:start -->
| Wave | Issues (in-stage prerequisites satisfied by earlier waves) |
| --- | --- |
| 1 | S2-T01, S2-T02 |
| 2 | S2-T03, S2-T04, S2-T05, S2-T06 |
| 3 | S2-T07 |
| 4 | S2-T08 |
| 5 | S2-T09, S2-T10 |
| 6 | S2-T11 |
<!-- waves:end -->

## 8. Approved S2-T09 constraint

A linked Place must be eligible and same-owner or public ([SPEC][spec] L144). S2-T09 establishes the schema and authorized draft behaviour; the nullable `place_id` may stay unset until the Stage 3 publication and eligibility services exist. No temporary eligibility bypass, and **no Stage 3 prerequisite is added to S2-T09**. S3-T05 and S3-T07 later activate the complete behaviour. Other catalog references keep their own source constraints without new exceptions.

## 9. Verification

| Category | Requirement |
| --- | --- |
| Environments | Automated: PHP 8.3, SQLite in-memory, in-process drivers (P-D49). Manual: operator PostgreSQL checks (PostGIS, CHECK and partial-index constraints) and Redis checks after cherry-picking |
| Deferred verification | VER-18 (S2-T02), VER-02 (tags and other package migrations), VER-11 for UI-owning issues |
| Source tests | Currency, timezones and DST, occurrences, PostGIS distances, translation fallback, safe Markdown (L402); Business A/B isolation (L397) |

## 10. Handoff to Stage 3

Stage 3 relies on: the complete catalog schemas, draft states and `content_version`; business profiles; taxonomy, tags and accessibility for staged relations.

## 11. Exit criteria

- Complete catalog and taxonomy schemas with their constraints.
- Ownership-scoped resources.
- Source-defined category, tag and accessibility contracts.
- Correct money, geography and temporal constraints.
- No publication and no relation bypass.
- No duplicate business or business-category schema ownership.

## 12. Deployment and activation boundary

Stage 2 is not a public catalog launch: content exists only in non-public states.

## 13. Risks and limitations

OQ-40 initial taxonomy data; OQ-56 must be resolved before S2-T06.

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
