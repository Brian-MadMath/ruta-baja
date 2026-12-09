# Catalog and Taxonomy

> **Status: approved planned architecture.** No catalog model, category, tag or content row exists. Package behaviour (tags, sluggable, opening hours, translatable) is unverified (VER-02).

## 1. Purpose and scope

Owns the behavioural contracts for businesses and business profiles, the four content types (places, experiences, offers, events) and event occurrences, ownership and reference rules, the five category taxonomies, the admin-managed tag dictionary, availability and schedules, offer targets, slugs and the division of responsibility between catalog drafting (Stage 2) and publication (Stage 3).

Columns: [data-model.md](data-model.md). Moderation: [moderation-and-publication.md](moderation-and-publication.md). Geography, money, locales, accessibility: [localization-geography-and-accessibility.md](localization-geography-and-accessibility.md). Media: [media-and-storage.md](media-and-storage.md).

## 2. Authority and status

| Contract | Source | Planned issue |
| --- | --- | --- |
| Businesses table | AG 5–8; [SPEC][spec] L109 | S1-T17 (complete source-defined schema), S2-T07 (profile behaviour and management interfaces) |
| Per-model categories, admin tag dictionary | AG 13–15; L154–156 | S1-T17 (business categories with their integrity rules), S2-T03, S2-T04 |
| Four content types, public places, fixed destinations | AG 16–19; L140–150 | S2-T06, S2-T08…S2-T11 |
| Strict moderated fields | AG 24–27; L186 | S3-T05, S3-T06 |
| Opening hours and occurrences | AG 36–39; L148–150, L164 | S2-T01, S2-T10 |
| Stage 1 business and category foundation | **Amendment P-D14** | S1-T17 |

## 3. Components

| Entity | Model | Owner | Issue |
| --- | --- | --- | --- |
| Business | `Business` | business user (one) | S1-T17, S2-T07 |
| Place | `Place` | business, or admin (public place, null `business_id`) | S2-T08 |
| Experience | `Experience` | business | S2-T09 |
| Event + EventOccurrence | `Event`, `EventOccurrence` | business | S2-T10 |
| Offer | `Offer` | business | S2-T11 |
| Categories ×5 | one model per table | admin | S1-T17, S2-T03 |
| Tags | Spatie `Tag` | admin dictionary | S2-T04 |
| Accessibility features | `AccessibilityFeature` | admin | S2-T05 |
| Shared content conventions (states, slugs, translations, versioning) | traits / base classes | — | S2-T06 |
| Value types (money, schedules, geography, destination) | casts, enums | — | S1-T16, S2-T01 |

## 4. Technical contracts

### 4.1 Businesses and business profiles

- One business per business login (`businesses.user_id` unique). No staff, no tenancy ([SPEC][spec] L40).
- `status` (admission: pending/approved/rejected/suspended) and `publication_state` (profile publication) are **separate** (L109, L168). `publication_state` values and coordination with admission: **OQ-08**.
- Public contact details are consented for the listing.
- Profile edits go through approvals; sign-up approval and profile publication are coordinated.
- A business sees its own pending profile without public exposure.
- Business panel: own Business profile, no create or delete (L336).
- **Amendment P-D14:** S1-T17 delivers the **complete source-defined `businesses` schema** and the `business_categories` foundation in Stage 1, as required for registration and pending admission. S2-T07 owns profile behaviour and the profile management interfaces; it does not add or split profile columns. Later explicitly approved additive changes (search infrastructure, S5-T04) remain additive. Registration and approval semantics are preserved; no temporary or competing approval mechanism.
- `summary` and `description` are NOT NULL (L109). Registration input and system-derived values must satisfy them (OQ-39); they are never made nullable and no default content is invented.

### 4.2 Shared content fields and states

The four content types share columns ([SPEC][spec] L140; [data-model.md](data-model.md#shared-catalog-content-columns)): translated `name`, `summary`, `description` (Markdown), unique `slug`, `destination`, `state`, `published_at`, `content_version`, `created_by`/`updated_by`, timestamps and soft delete.

States: `draft` → `in_review` → `published` | `rejected`; `published` → `archived` → republished under control. State stays `published` while an edit is pending. Transitions are owned by Spatie model-state classes and executed only by actions — [moderation-and-publication.md](moderation-and-publication.md#catalog-content-lifecycle).

### 4.3 Ownership and reference rules

**Contract** ([SPEC][spec] L140–148):

| Reference | Rule |
| --- | --- |
| `experiences.place_id` | Linked Place must be **eligible** and owned by the same business, or be a public Place |
| `offers.place_id` / `experience_id` / `event_id` | At most one target, or none (business-wide). No cross-owner links except public Places |
| `events.venue_place_id` | Same-owner or public Place |
| Public places | `business_id IS NULL`, admin-managed; businesses cannot claim them by editing a row |
| All references | Checked for ownership server-side in the action; posted IDs are never trusted as ownership evidence |

**Stage 2 boundary.** Stage 2 catalog resources are draft and internal foundations; nothing is published before Stage 3. Nullable references may stay absent where the source permits it. Where the source requires an **eligible** referenced record (`experiences.place_id`, L144), Stage 2 introduces no temporary reference-validation bypass, and an ineligible record is never accepted as a placeholder. The eligible-reference behaviour activates only once publication and `PublishedCatalog` (S3-T05, S3-T07) exist.

### 4.4 Place types

Places cover landmarks, beaches, restaurants, wineries, lodging and other POIs (L142). Contact fields, `price_level` 1–4, `opening_hours`, `availability_status`, default `country_code` MX and timezone `America/Tijuana`.

### 4.5 Offers

- Discount and amount fields must agree (L146). The rule's exact form depends on `discount_type` values: **OQ-11c**.
- Location and timezone inherit from the target or the business.
- Commercial terms and dates need review (moderated).
- Media: single `banner`.

### 4.6 Events and occurrences

- Events have UTC `start_at`/`end_at` and optional `recurrence_rule`; scheduling is moderated (L148).
- Recurring events materialize concrete `event_occurrences` (unique (event_id, start_at)). Recurrence format and materialization horizon: **OQ-12**.
- Changes to public dates go through approval (L150). No booking inventory.
- Occurrences cascade on event purge.

### 4.7 Availability and schedules

- `availability_status` and `availability_updated_at` on every content type; values **OQ-11a**.
- `opening_hours` (places) and `schedule` (experiences) hold local weekly hours plus exceptions, validated with spatie/opening-hours.
- Availability and operating-hour changes are on the **instant-edit allowlist** ([SPEC][spec] L186): temporary closures, opening-hour exceptions, sold-out and availability flags, operating hours. Everything else requires approval. Detail: [moderation-and-publication.md](moderation-and-publication.md#instant-edit-allowlist).
- Whether availability affects `PublishedCatalog` eligibility: **OQ-17**.

### 4.8 Monetary and price fields

Integer minor units with paired currency; price fields per type ([data-model.md](data-model.md)). `price_basis` values: **OQ-11b**. AI never infers unknown prices.

### 4.9 Category taxonomies

**Contract** ([SPEC][spec] L154):

- Five separate tables: business, place, experience, offer, event categories.
- Hierarchical via nullable `parent_id`; self-parenting and cycles rejected.
- Deletion blocked while referenced (by content or by child categories).
- Integrity ownership: **S1-T17** implements cycle prevention and deletion guards for `business_categories` in Stage 1 — they are not deferred to Stage 2. **S2-T03** implements them for the other four tables and delivers the category management UI.
- `slug` unique within its table; `sort_order`, `is_active`, optional `icon`/`color` (representation **OQ-11j**).
- One primary category per record; other descriptors are tags.
- Inactive categories: remain valid for existing references; selection of inactive categories for new content is rejected (implementation rule consistent with `is_active`; confirmed in S2-T03).

**Initial data (OQ-40, A-08):** no production category data is approved. The first consumer of initial **business category** data is S1-T11 (registration requires `business_category_id`). The first consumers of the other four taxonomies are S2-T08…S2-T11. Stage 1 and Stage 2 verification uses factories. Factory-based tests do not amount to real activation: real business registration requires appropriate active business-category data, which awaits OQ-40. No production categories, tags or accessibility-feature seed data are invented.

### 4.10 Tags

**Contract** ([SPEC][spec] L156):

- Admin-managed dictionary (spatie/laravel-tags) with translated name/slug, type and order; unique normalized type/slug; composite unique pivot.
- Allowed types: `interest`, `amenity`, `audience`, `cuisine`, `activity`, `diet`.
- `diet` is lifestyle only: vegetarian, vegan, pescatarian, no seafood. Medical/religious diets are **sensitive** and are never tags — see [privacy-and-security.md](privacy-and-security.md#sensitive-preferences).
- **Businesses select existing tags only.** The server rejects new IDs, free text and invalid types. Businesses cannot create tags.
- Travelers use curated non-sensitive `interest` and `diet` tags.
- Tag changes on published content are staged in the approval payload, never applied to public collections before approval.

### 4.11 Accessibility features

Assignment to Business, Place, Experience, Event — [localization-geography-and-accessibility.md](localization-geography-and-accessibility.md#6-venue-accessibility).

### 4.12 Slugs

Slugs are generated (spatie/laravel-sluggable), unique per table, and stay stable after publication unless an admin creates a redirect ([SPEC][spec] L140). Rejection keeps the live slug (L184). Redirect mechanism: **OQ-10** (no redirect table is approved). Owning issue for redirects: S3-T13.

## 5. Behavioural invariants

1. A business can read and draft only its own content (`BusinessContext`).
2. A pending business cannot reach ordinary catalog-management capabilities (only application, profile and submission screens).
3. No content becomes public except through `PublishedCatalog` eligibility after approval.
4. Public places are never transferable to a business by editing.
5. Every reference is ownership-checked and eligibility-checked where SPEC requires.

## 6. Ownership and authorization

| Actor | Capability ([SPEC][spec] L118) |
| --- | --- |
| Admin | All catalog and taxonomy within permission grants |
| Business | Own content; picks existing taxonomy |
| Traveler | None (reads only via `PublishedCatalog`) |

Admin-authored content and public-place publication workflow: **OQ-09**. Self-review is prohibited absolutely ([SPEC][spec] L176); OQ-09 does not waive it.

## 7. Workflow responsibilities by stage

| Stage | Responsibility |
| --- | --- |
| 1 | Business + business category foundation (S1-T17); registration and pending admission (S1-T11) |
| 2 | Taxonomies, tags, accessibility catalog, content models, list/view resources and drafts (S2-T01…S2-T11). Stage 2 resources are **draft and internal foundations**. **Stage 2 does not expose any submission or publication path**; content can exist only in non-public states, admin publication controls are not exposed until their Stage 3 services exist (A-03), and eligibility-dependent reference rules are not bypassed ([§4.3](#43-ownership-and-reference-rules)). |
| 3 | Submission, first publication, updates, instant edits, archive/restore, slug redirects, eligibility (S3-T03…S3-T13) |

The final implemented system preserves non-disruptive published-content behaviour: live rows stay published while edits are reviewed.

## 8. Failure and concurrency boundaries

- Category cycle checks run in the same transaction as the parent change.
- Reference eligibility is rechecked at approval time, not only at drafting time.
- `content_version` advances only when live data changes.

## 9. Integration dependencies

Media ([media-and-storage.md](media-and-storage.md)), moderation, search projection ([ai-search-and-mcp.md](ai-search-and-mcp.md)), outbox events `content.*` and `business.*` ([infrastructure-and-integrations.md](infrastructure-and-integrations.md#transactional-outbox)).

## 10. Security and privacy

Business-owned public text is moderated. Contact URLs restricted to approved protocols. No traveler data on catalog records.

## 11. Planned verification

Business A cannot view/edit/delete/attach/export Business B's records via guessed IDs, relation managers, bulk actions, Livewire requests or media endpoints ([SPEC][spec] L397); category cycle and deletion restrictions; tag allowlist rejection; offer target CHECK; occurrence uniqueness; currency and DST tests (L402). None has run.

## 12. Applicable unresolved decisions

OQ-06, OQ-08, OQ-09, OQ-10, OQ-11a, OQ-11b, OQ-11c, OQ-11j, OQ-12, OQ-17, OQ-39, OQ-40, OQ-47.

## 13. Related documents

Specifications citing this document (14): [S1-T17](../issues/stage-1/S1-T17-business-and-category-foundation.md), [S2-T01](../issues/stage-2/S2-T01-money-schedules-and-geospatial-queries.md), [S2-T03](../issues/stage-2/S2-T03-category-taxonomies.md), [S2-T04](../issues/stage-2/S2-T04-tag-dictionary.md), [S2-T05](../issues/stage-2/S2-T05-accessibility-feature-catalog.md), [S2-T06](../issues/stage-2/S2-T06-catalog-content-foundation.md), [S2-T07](../issues/stage-2/S2-T07-business-profiles.md), [S2-T08](../issues/stage-2/S2-T08-places.md), [S2-T09](../issues/stage-2/S2-T09-experiences.md), [S2-T10](../issues/stage-2/S2-T10-events-and-occurrences.md), [S2-T11](../issues/stage-2/S2-T11-offers.md), [S3-T07](../issues/stage-3/S3-T07-published-catalog-eligibility.md), [S3-T10](../issues/stage-3/S3-T10-staged-relations-in-approvals.md), [S3-T13](../issues/stage-3/S3-T13-unpublish-archive-restore-and-slug-redirects.md). All specifications: [issue index](../issues/README.md); documentation map: [docs/README.md](../README.md).

[overview.md](overview.md) · [data-model.md](data-model.md) · [moderation-and-publication.md](moderation-and-publication.md) · [media-and-storage.md](media-and-storage.md) · [localization-geography-and-accessibility.md](localization-geography-and-accessibility.md) · [filament-panels-and-resources.md](filament-panels-and-resources.md)

## 14. Source references

[SPEC][spec] §1 L40; §4 L109; §6 L138–150; §7 L152–164; §8 L168, L184–186; §16 L320–326, L336; AG 5–8, AG 13–15, AG 16–19, AG 24–27, AG 36–39. P-D14; A-03; A-08.

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
