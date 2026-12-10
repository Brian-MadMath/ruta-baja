# Data Model — Canonical Database Dictionary

> **Status: approved planned architecture.** This is the canonical, complete database dictionary for Phase 1 (P-D13). No table, migration, model or constraint described here exists yet. Package-owned schemas have not been inspected because no package is installed; their details are pending VER-02.

## 1. Purpose and scope

This document is the **sole owner of complete column definitions** for every application-owned table, every package-owned persistence structure the application relies on, and every application-owned extension of a package table. Domain documents own behaviour and link here; they do not repeat full column lists.

It records, for each table: purpose, owning domain, owning implementation issue, initial delivery stage and later additive changes, columns, PostgreSQL types, keys, nullability, defaults, CHECK/unique/partial/other indexes, relationships, morph allowlists, ownership, publication state, sensitivity, encryption, lifecycle, soft deletion, referential deletion, retention, export restrictions and open decisions.

Where the source does not define an exact type, length, value set, default, nullability rule or constraint, the gap is stated with its OQ identifier. **No value is invented.**

## 2. Authority and status

- Authority: [SPEC][spec] v1.2 §4 (L103–111), §6 (L138–150), §7 (L152–164), §8 (L170–176), §9 (L188–206), §10 (L208–228), §11 (L230–240), §13 (L262–266), §14 (L297).
- Amendments applied: P-D13 (this dictionary), P-D14 (Stage 1 business/category foundation), P-D16 (Stage 5 widget associations), P-D17 (early activity logging), P-D18/P-D24/A-05 (early settings), P-D20/A-01 (S1-T19 outbox), P-D21/A-02 (S1-T18 approval_requests).
- Status of every table: **Planned**. Package schemas: **Deferred verification VER-02**. `NULLS NOT DISTINCT` support: **VER-13**. PostgreSQL extension support: **VER-03**.

## 3. Conventions

### 3.1 Source abbreviations and their PostgreSQL meaning

| SPEC notation ([SPEC][spec] L105) | Meaning in this dictionary |
| --- | --- |
| `id` | `bigint GENERATED … AS IDENTITY PRIMARY KEY` (identity flavour — `ALWAYS` vs `BY DEFAULT` — is an implementation decision of S1-T16, constrained by Laravel's migration builder) |
| `public_id` | Unique, immutable ULID. Never changes after insert. **Physical storage representation is not fixed by SPEC — OQ-55a** (columns below show "ULID" as the logical type) |
| `ts` | `created_at timestamptz`, `updated_at timestamptz` |
| `sd` | `deleted_at timestamptz NULL` (soft delete) |
| `FK` | Foreign key **with a supporting index** |
| `tr` | `jsonb` keyed `es`/`en`/`fr` via Spatie Translatable. Approved Spanish required at publication; other languages optional with fallback |
| `?` | Nullable — the source's explicit nullable marker (L105). A column the source lists **without** `?` is `NOT NULL`; this dictionary never marks such a column as of unspecified nullability |
| enum values | `text` with a CHECK constraint where practical; PHP backed enums; Spatie state classes own transitions |
| timestamps | UTC `timestamptz` |
| civil dates | `date` |
| timezones | IANA names stored as `text` |
| money | Integer minor units + `currency` text (MXN/USD/EUR); paired-null CHECK; `amount >= 0`. Integer width is not fixed by SPEC — OQ-55b. Columns below show "integer (OQ-55b)" as the logical type |
| geography | `geography(Point,4326)`, longitude first, with GiST index where SPEC lists one |
| `destination` | `text` with CHECK over the fixed `DestinationCode` values (see [§3.3](#33-shared-value-domains)) |

### 3.2 Referential deletion convention

**Contract** ([SPEC][spec] L105): foreign keys default to `ON DELETE RESTRICT`; `CASCADE` only for true dependents; `SET NULL` for retained non-personal references. Package tables follow upstream migrations. Where SPEC states an explicit cascade, it is recorded as such. Where this dictionary classifies an FK as a "true dependent" under the convention, the classification is stated and the issue specification must confirm it. Actor references (`created_by`, `updated_by`, `requested_by`, `reviewed_by`, `uploaded_by`, `verified_by`, etc.) interact with actor anonymization after erasure — OQ-51.

### 3.3 Shared value domains

| Domain | Values | Source | Gap |
| --- | --- | --- | --- |
| `DestinationCode` | `tijuana`, `rosarito`, `ensenada`, `mexicali`, `tecate`, `san-felipe`, `san-quintin`, `ruta-del-vino` (in this order) | L158 | Labels, colours and icon: OQ-06 (enum referenced as "existing" but absent from the repository) |
| Content languages | `es`, `en`, `fr` | L42, L105 | — |
| `users.locale` | `es`, `es_MX`, `es_419`, `en`, `en_US`, `fr`, `fr_FR` | L107 | Default value: OQ-44b-LOC |
| Currency | `MXN`, `USD`, `EUR` | L164 | — |
| Catalog `state` | `draft`, `in_review`, `published`, `rejected`, `archived` | L140 | — |
| `availability_status` | not listed | L142–150 | OQ-11a |
| Other locale columns (`trips.locale`, `conversations.locale`, `widgets.default_locale`, `question_logs.locale`, `embeddings.locale`) | not listed | — | **OQ-54** (exact representation and normalization per column). Source constraints preserved: content languages are es/en/fr (L42, L105, L279); embeddings are generated per **published** content locale (L272), so `embeddings.locale` holds a content language. No storage or normalization rule is selected for any locale column |

### 3.4 Owner XOR pattern

**Contract** ([SPEC][spec] L210): directly traveler-owned rows carry `user_id? FK` and `visitor_id? FK` with a CHECK that exactly one is set (`num_nonnulls(user_id, visitor_id) = 1`). Both columns are indexed. Owner-dependent uniqueness uses partial indexes. Children inherit ownership from their parent. Applies to: [trips](#trips), [saved_items](#saved_items), [conversations](#conversations), [consents](#consents). [privacy_requests](#privacy_requests) carries both owner columns, but SPEC does not state an XOR CHECK — ownership semantics are OQ-22.

### 3.5 Morph aliases

All polymorphic `*_type` columns store **stable allowlisted morph aliases**, never PHP class names ([SPEC][spec] L170, L226). The alias strings are an implementation decision of S1-T16 (model conventions); the allowed target set per column is source-defined and listed with each table.

### 3.6 Unresolved physical representations (OQ-55)

OQ-55 is the parent reference for scalar representations SPEC does not fix. It is split into the sub-questions below. Each is a Class B implementation-readiness blocker for its first consumer, not an approved answer. Explicit source types (for example `bigint` counters, `smallint` price level, `boolean`, `date`, `timestamptz`, `jsonb`, geography) are **not** reopened.

| ID | Topic | Fields | First consumer → later owners |
| --- | --- | --- | --- |
| OQ-55a | Physical ULID representation | every `public_id`; `outbox_events.event_id` | S1-T01 → all ULID-bearing tables (S1-T17, S1-T18, S1-T19, S2-T03, S2-T05, S2-T06 with S2-T08…S2-T11, S3-T08, S4-T01, S4-T02, S4-T03, S4-T05, S4-T10, S5-T01) |
| OQ-55b | Width of monetary minor-unit integers | `experiences.price_amount_minor`, `offers.amount_minor`, `offers.original_amount_minor`, `events.price_amount_minor`, `traveler_profiles.budget_min_minor`, `budget_max_minor`, `trips.budget_minor`, `trip_items.estimated_amount_minor` | S2-T01 (money value type) → S2-T09, S2-T10, S2-T11, S4-T02, S4-T07 |
| OQ-55c | Width of ordering, position, attempt, counter and similar integers | `business_categories.sort_order` (S1-T17); other category `sort_order` (S2-T03); `accessibility_features.sort_order` (S2-T05); `experiences.duration_minutes`, `min_group_size`, `max_group_size` (S2-T09); `traveler_profiles.party_size` (S4-T07); `trip_destinations.position`, `trip_days.day_number`, `trip_items.position` (S4-T02); `conversation_messages.sequence_no` (S4-T05); `widgets.rate_limit_per_minute` (S5-T01); `embeddings.chunk_index`, `dimensions` (S5-T05); `outbox_events.attempts` (S1-T19) | Each field's own table owner, as listed |
| OQ-55d | Elevation representation | `elevation_m` on businesses, places, experiences, events | S1-T17 → S2-T08, S2-T09, S2-T10 |
| OQ-55e | Discount-value representation | `offers.discount_value` | S2-T11, coordinated with OQ-11c |
| OQ-55f | Policy-version representation | `consents.policy_version` | S4-T06 |
| OQ-55g | Trip-item civil-time representation | `trip_items.start_time`, `end_time` (with separate `timezone`) | S4-T02 |

Not in OQ-55: `traveler_need_stats.count`, `question_logs.count` and every catalog/business `content_version` are source-defined `bigint`; `places.price_level` is source-defined `smallint`. `approval_requests.base_version` and `embeddings.content_version` are not separately typed by SPEC; they record a `content_version` value and therefore carry its `bigint` type (labelled where they appear).

## 4. Table inventory

### 4.1 Application-owned tables

| Table | Domain | Owning issue | Stage | Later additive changes |
| --- | --- | --- | --- | --- |
| [users](#users) | Identity | S1-T01 | 1 | — |
| [businesses](#businesses) | Catalog / Identity | S1-T17 (complete source-defined schema) | 1 | `search_*` (S5-T04, OQ-16). Profile behaviour and management interfaces S2-T07 (no schema split) |
| [business_categories](#category-tables) | Taxonomy | S1-T17 (schema, cycle prevention, deletion guards) | 1 | Admin management UI S2-T03 |
| [place_categories](#category-tables) | Taxonomy | S2-T03 | 2 | — |
| [experience_categories](#category-tables) | Taxonomy | S2-T03 | 2 | — |
| [offer_categories](#category-tables) | Taxonomy | S2-T03 | 2 | — |
| [event_categories](#category-tables) | Taxonomy | S2-T03 | 2 | — |
| [places](#places) | Catalog | S2-T08 (shared columns: S2-T06) | 2 | `search_*` S5-T04 |
| [experiences](#experiences) | Catalog | S2-T09 | 2 | `search_*` S5-T04 |
| [events](#events) | Catalog | S2-T10 | 2 | `search_*` S5-T04 |
| [event_occurrences](#event_occurrences) | Catalog | S2-T10 | 2 | — |
| [offers](#offers) | Catalog | S2-T11 | 2 | `search_*` S5-T04 |
| [accessibility_features](#accessibility_features) | Accessibility | S2-T05 | 2 | — |
| [accessibility_featurables](#accessibility_featurables) | Accessibility | S2-T05 | 2 | — |
| [approval_requests](#approval_requests) | Moderation | S1-T18 | 1 | Lifecycle S3-T03 (no schema change expected) |
| [visitors](#visitors) | Travel | S4-T01 | 4 | `widget_id` S5-T01 (P-D16) |
| [traveler_profiles](#traveler_profiles) | Travel / Privacy | S4-T07 | 4 | — |
| [traveler_need_stats](#traveler_need_stats) | Privacy analytics | S4-T08 | 4 | — |
| [trips](#trips) | Travel | S4-T02 | 4 | Share columns S4-T04; `widget_id` S5-T01 |
| [trip_destinations](#trip_destinations) | Travel | S4-T02 | 4 | — |
| [trip_days](#trip_days) | Travel | S4-T02 | 4 | — |
| [trip_items](#trip_items) | Travel | S4-T02 | 4 | — |
| [saved_items](#saved_items) | Travel | S4-T03 | 4 | — |
| [conversations](#conversations) | Travel | S4-T05 | 4 | `widget_id` S5-T01 |
| [conversation_messages](#conversation_messages) | Travel | S4-T05 | 4 | — |
| [consents](#consents) | Privacy | S4-T06 | 4 | — |
| [privacy_requests](#privacy_requests) | Privacy | S4-T10 | 4 | — |
| [widgets](#widgets) | AI & Embeds | S5-T01 | 5 | — |
| [embeddings](#embeddings) | Search | S5-T05 | 5 | — |
| [question_logs](#question_logs) | AI analytics | S5-T07 | 5 | — |
| [outbox_events](#outbox_events) | Infrastructure | S1-T19 | 1 | Consumers S3, S5, S6 |

Totals: 31 application-owned tables (the five category tables share one definition).

### 4.2 Package-owned persistence and application extensions

| Structure | Package | Application extension | Owning issue | Section |
| --- | --- | --- | --- | --- |
| Roles and permissions tables | spatie/laravel-permission (via bezhansalleh/filament-shield) | None | S1-T02 | [§7.1](#71-roles-and-permissions) |
| `password_reset_tokens` | Laravel framework | None | S1-T06 (skeleton ownership OQ-53) | [§7.2](#72-authentication-tables) |
| Social identities | dutchcodingcompany/filament-socialite | Unique (provider, provider_subject) constraint requirement | S1-T07 | [§7.2](#72-authentication-tables) |
| Passkeys | marcelweidum/filament-passkeys | Public-key-only requirement | S1-T08 | [§7.2](#72-authentication-tables) |
| Magic-link tokens | Not yet selected (OQ-05b) | Hash/expiry/single-use/purpose requirements | S1-T09 | [§7.2](#72-authentication-tables) |
| Authentication events | Not yet selected (OQ-05c) | No IP / user agent; all authentication methods | S1-T10 | [§7.2](#72-authentication-tables) |
| `notifications` | Laravel framework | None | S6-T06 (OQ-42, OQ-53) | [§7.3](#73-notifications) |
| [activity_log](#activity_log) | spatie/laravel-activitylog | None (configuration only) | S1-T14 | §6 |
| [audits](#audits) | owen-it/laravel-auditing | None (redaction configuration) | S3-T02 | §6 |
| [media](#media) | spatie/laravel-medialibrary | **Yes** — 10 application columns | S3-T08 | §6 |
| [comments](#comments) | happenv-com/filament-comments | **Yes** — 3 application columns | S3-T12 | §6 |
| [tags / taggables](#tags-and-taggables) | spatie/laravel-tags | Constraint requirements; type allowlist | S2-T04 | §6 |
| Settings storage | spatie/laravel-settings | None | S1-T15 | [§7.4](#74-settings) |
| Webhook endpoints and delivery logs | marjose123/filament-webhook-server | None | S6-T05 | [§7.5](#75-webhooks) |
| Mail log | Not yet selected (OQ-05a) | Metadata-only requirement | S6-T06 | [§7.6](#76-operational-tables) |
| Job monitor and failed jobs | croustibat/filament-jobs-monitor; Laravel failed jobs | Persistence choice OQ-31 | S6-T03 | [§7.6](#76-operational-tables) |
| Health-check results | shuvroroy/filament-spatie-laravel-health | Persistence pending VER-02 | S6-T08 | [§7.6](#76-operational-tables) |
| MCP tokens | guava/filament-mcp, laravel/mcp | Mechanism OQ-18 | S5-T08 | [§7.7](#77-mcp-tokens) |
| Watchdog tables | mkwebdesign/filament-watchdog-v5 | **Conditional** on S6-T11 | S6-T18 | [§7.8](#78-conditional-package-persistence) |

## 5. Application-owned tables

### users

| | |
| --- | --- |
| Purpose | The single identity table for admins, business logins and travelers ([SPEC][spec] L107, AG 1–4) |
| Domain / issue / stage | Identity / S1-T01 / Stage 1 |
| Soft delete | **No.** Account deletion is a workflow, not a plain soft delete (L111) |

| Column | Type | Null | Default | Notes |
| --- | --- | --- | --- | --- |
| id | bigint identity | no | identity | PK |
| public_id | ULID (OQ-55a) | no | generated | unique, immutable |
| email | text | no | — | normalized, **unique**; normalization rule defined by S1-T01 |
| name | text | yes | — | display alias; no legal name required |
| password | text | yes | — | hashed; nullable (passwordless travelers, Google/passkey/magic link) |
| email_verified_at | timestamptz | yes | — | verification gates panel admission |
| type | text | no | — | CHECK `admin`/`business`/`user`; decides panel admission |
| is_super_admin | boolean | no | `false` | sole super-admin authority; guarded against mass assignment; never exposed to MCP |
| locale | text | no | not specified (OQ-44b-LOC) | CHECK `es`/`es_MX`/`es_419`/`en`/`en_US`/`fr`/`fr_FR` |
| disabled_at | timestamptz | yes | — | "active" means null |
| deletion_requested_at | timestamptz | yes | — | starts deletion grace (OQ-20d) |
| remember_token | text | yes | — | Laravel remember-me |
| created_at, updated_at | timestamptz | — | — | `ts` |

- Indexes: unique(email), unique(public_id), (type, disabled_at).
- Write restrictions: `type` and `is_super_admin` change only through the authorized admin or CLI flow (L107, L126). Registration input never assigns roles or type beyond the registration flow's fixed type (L136).
- Sensitivity: personal (email, name). Export: own data only. Erasure: hard delete or irreversible anonymization after grace ([privacy-and-security.md](privacy-and-security.md)).
- Avatar: `User` media collection `avatar` (single) — [media](#media).
- Open: OQ-44b-LOC (default locale), OQ-55a, OQ-20d, OQ-46 (session revocation), OQ-53.

### businesses

| | |
| --- | --- |
| Purpose | The one business owned by one business login ([SPEC][spec] L109, AG 5–8) |
| Domain / issue / stage | Catalog & Identity / **S1-T17** (P-D14) / Stage 1 — the complete source-defined schema. S2-T07 owns profile behaviour and management interfaces. Later approved additive change: `search_*` (S5-T04) |
| Soft delete | Yes (`sd`) |

| Column | Type | Null | Default | Notes |
| --- | --- | --- | --- | --- |
| id | bigint identity | no | identity | PK |
| public_id | ULID | no | generated | unique, immutable |
| user_id | bigint | no | — | FK → users, **unique** (one login, one business) |
| business_category_id | bigint | no | — | FK → business_categories (RESTRICT) |
| name | jsonb `tr` | no | — | translated |
| slug | text | no | — | **unique**; stable after publication (redirects OQ-10) |
| summary | jsonb `tr` | no | — | translated; NOT NULL (no `?` in L109) |
| description | jsonb `tr` | no | — | translated Markdown; NOT NULL (no `?` in L109) |
| status | text | no | not specified | CHECK `pending`/`approved`/`rejected`/`suspended`; admission |
| publication_state | text | no | not specified | values and coordination with `status`: **OQ-08** |
| destination | text | no | — | `DestinationCode` CHECK |
| address fields | — | yes | — | **field set unresolved: OQ-39** |
| location | geography(Point,4326) | yes | — | GiST |
| elevation_m | representation OQ-55d | yes | — | optional altitude |
| timezone | text (IANA) | no | not specified | — |
| public_email | text | yes | — | public contact consented for the listing |
| public_phone | text | yes | — | public contact |
| website_url | text | yes | — | approved protocols / reviewed URLs only |
| whatsapp | text | yes | — | public contact |
| approved_at | timestamptz | yes | — | admission decision |
| published_at | timestamptz | yes | — | profile publication |
| content_version | bigint | no | `0` | advances only when live data changes |
| created_at, updated_at, deleted_at | timestamptz | — | — | `ts`, `sd` |

- Indexes: unique(public_id), unique(user_id), unique(slug), (status, destination), (business_category_id), GiST(location).
- Stage sequencing (P-D14): S1-T17 creates the **complete** source-defined `businesses` schema. There is no division of profile columns between S1-T17 and S2-T07; S2-T07 owns profile behaviour and management interfaces only. Later explicitly approved additive changes (for example `search_*`, S5-T04) remain additive.
- `summary` and `description` are NOT NULL in SPEC (L109). Registration input and system-derived values must together satisfy the approved schema (**OQ-39**; pre-approval editing OQ-47). These columns are never made nullable, and no default content is invented to fill them.
- Initial data: a registration requires at least one active `business_categories` row. The production data source is **OQ-40**; S1-T11 is the first consumer. Stage 1 verification uses factories only. Factories do not activate real registration, which needs approved active category data (OQ-40).
- Publication: public only when approved and profile published per `PublishedCatalog` (OQ-08, OQ-17). A business sees its own pending profile without public exposure (L109).
- Media collections: `logo` (single), `cover` (single), `gallery` (max 20).
- Accessibility morph target: yes. Approval morph target: yes. Embeddable: yes (published).
- Lifecycle: admission and closure — closure is **OQ-21**; not part of `DeleteTravelerAccount`.
- Open: OQ-08, OQ-10, OQ-21, OQ-39, OQ-40, OQ-47, OQ-55a, OQ-55d.

### Category tables

`business_categories`, `place_categories`, `experience_categories`, `offer_categories`, `event_categories` share one definition ([SPEC][spec] L154). `business_categories` is delivered by **S1-T17** (Stage 1), including its cycle prevention and deletion guards; the other four tables, with their integrity rules, by **S2-T03** (Stage 2). Admin management UI of all five: S2-T03. Required business-category integrity is never deferred to Stage 2.

| Column | Type | Null | Default | Notes |
| --- | --- | --- | --- | --- |
| id | bigint identity | no | identity | PK |
| public_id | ULID | no | generated | unique |
| parent_id | bigint | yes | — | self-FK (RESTRICT) |
| name | jsonb `tr` | no | — | — |
| slug | text | no | — | **unique within the table** |
| description | jsonb `tr` | yes | — | — |
| icon | text (representation OQ-11j) | yes | — | — |
| color | text (representation OQ-11j) | yes | — | — |
| sort_order | integer (width OQ-55c) | no | `0` | — |
| is_active | boolean | no | `true` | — |
| created_at, updated_at, deleted_at | timestamptz | — | — | `ts`, `sd` |

- Indexes: unique(public_id), unique(slug), (parent_id, sort_order), (is_active).
- Constraints: CHECK `parent_id <> id`; cycles rejected; deletion blocked while referenced (RESTRICT from content and children). The cycle-prevention mechanism is an implementation decision of the table's owner — S1-T17 for `business_categories`, S2-T03 for the other four. SPEC does not limit hierarchy depth.
- One primary category per record; other descriptors are tags.
- Open: OQ-11j, OQ-40 (initial data), OQ-55a, OQ-55c.

### Shared catalog content columns

Applies to [places](#places), [experiences](#experiences), [offers](#offers), [events](#events) ([SPEC][spec] L140). Conventions and traits: **S2-T06**.

| Column | Type | Null | Default | Notes |
| --- | --- | --- | --- | --- |
| id | bigint identity | no | identity | PK |
| public_id | ULID | no | generated | unique |
| business_id | bigint | **places only: yes**; others: no | — | FK → businesses. Null only for public Places (admin-managed) |
| category_id | bigint | no | — | FK → model-specific category table (RESTRICT) |
| name | jsonb `tr` | no | — | — |
| slug | text | no | — | **unique**; stable after publication unless an admin creates a redirect (OQ-10) |
| summary | jsonb `tr` | no | — | — |
| description | jsonb `tr` | no | — | Markdown |
| destination | text | no | — | `DestinationCode` CHECK |
| state | text | no | `draft` is the entry state (default value not stated by SPEC) | CHECK `draft`/`in_review`/`published`/`rejected`/`archived` |
| published_at | timestamptz | yes | — | — |
| content_version | bigint | no | `0` | advances only when live data changes |
| created_by | bigint | yes | — | FK → users (OQ-51) |
| updated_by | bigint | yes | — | FK → users (OQ-51) |
| created_at, updated_at, deleted_at | timestamptz | — | — | `ts`, `sd` |

- Indexes: (business_id, state), (destination, state), (category_id, state), (published_at), unique(public_id), unique(slug).
- Rules: state stays `published` while an edit is pending; all references are checked for ownership.
- Note: SPEC names the column `category_id` generically ("model-specific category_id FK"); the concrete column name per table is an S2-T06 implementation decision and does not change semantics.
- Archived catalog: trash purged after 180 days, subject to integrity holds (L254; OQ-20b).

### places

Owning issue **S2-T08**, Stage 2 ([SPEC][spec] L142). Shared columns plus:

| Column | Type | Null | Default | Notes |
| --- | --- | --- | --- | --- |
| address_line | text | yes | — | — |
| locality | text | yes | — | — |
| postal_code | text | yes | — | — |
| country_code | text | no (default given) | `MX` | — |
| location | geography(Point,4326) | yes | — | GiST |
| elevation_m | representation OQ-55d | yes | — | — |
| timezone | text (IANA) | no | `America/Tijuana` | — |
| opening_hours | jsonb | yes | — | local weekly hours plus exceptions; validated with Spatie Opening Hours |
| public_phone, public_email, website_url, booking_url, whatsapp | text | yes | — | public contact; URL protocol rules |
| price_level | smallint | yes | — | CHECK 1–4 |
| availability_status | text | no | not specified | values **OQ-11a** |
| availability_updated_at | timestamptz | yes | — | — |

- Indexes: GiST(location), (destination, price_level) plus shared.
- Public places: `business_id IS NULL`; businesses cannot claim them by editing a row.
- Morph target for: accessibility, approvals, media (`cover` single, `gallery` max 30), embeddings, trip items, saved items, tags.

### experiences

Owning issue **S2-T09** ([SPEC][spec] L144). Shared columns plus:

| Column | Type | Null | Default | Notes |
| --- | --- | --- | --- | --- |
| place_id | bigint | yes | — | FK → places; same business or public Place, eligible (L144) |
| meeting_point | geography(Point,4326) | yes | — | GiST |
| elevation_m | representation OQ-55d | yes | — | — |
| meeting_instructions | jsonb `tr` | yes | — | — |
| timezone | text (IANA) | no | not specified | — |
| schedule | jsonb | yes | — | local weekly hours plus exceptions |
| duration_minutes | integer (width OQ-55c) | yes | — | non-negative CHECK per convention (L105) |
| min_group_size, max_group_size | integer (width OQ-55c) | yes | — | non-negative per convention (L105); a min ≤ max CHECK is not stated by SPEC — S2-T09 decides |
| price_amount_minor | integer (OQ-55b) | yes | — | ≥ 0; paired with currency |
| currency | text | yes | — | MXN/USD/EUR |
| price_basis | text | yes | — | values **OQ-11b** |
| booking_url | text | yes | — | — |
| requirements | jsonb `tr` | yes | — | — |
| availability_status | text | no | — | OQ-11a |
| availability_updated_at | timestamptz | yes | — | — |

- Indexes: GiST(meeting_point), (place_id, state), (destination, availability_status) plus shared.
- `place_id` may stay null (the source permits it). A non-null `place_id` must reference an eligible Place (L144). Stage 2 introduces no temporary bypass of that rule: an ineligible Place is never accepted as a stand-in before Stage 3 publication and `PublishedCatalog` (S3-T07) exist ([catalog-and-taxonomy.md](catalog-and-taxonomy.md#43-ownership-and-reference-rules)).

### offers

Owning issue **S2-T11** ([SPEC][spec] L146). Shared columns plus:

| Column | Type | Null | Default | Notes |
| --- | --- | --- | --- | --- |
| place_id | bigint | yes | — | FK → places |
| experience_id | bigint | yes | — | FK → experiences |
| event_id | bigint | yes | — | FK → events |
| starts_at, ends_at | timestamptz | yes | — | CHECK ends_at ≥ starts_at |
| amount_minor | integer (OQ-55b) | yes | — | ≥ 0; paired with currency |
| currency | text | yes | — | — |
| original_amount_minor | integer (OQ-55b) | yes | — | ≥ 0 |
| discount_type | text | yes | — | values **OQ-11c** |
| discount_value | representation OQ-55e (with OQ-11c) | yes | — | — |
| conditions | jsonb `tr` | **no** | — | — |
| redemption_instructions | jsonb `tr` | yes | — | — |
| booking_url | text | yes | — | — |
| availability_status | text | no | — | OQ-11a |
| availability_updated_at | timestamptz | yes | — | — |

- Indexes: (starts_at, ends_at), (business_id, state) plus shared.
- Constraints: at most one target (`num_nonnulls(place_id, experience_id, event_id) <= 1`); no target = business-wide; discount and amount fields must agree (exact rule depends on OQ-11c); no cross-owner targets except public Places.
- No own location/timezone: inherited from target or business.
- Media: `banner` (single).

### events

Owning issue **S2-T10** ([SPEC][spec] L148). Shared columns plus:

| Column | Type | Null | Default | Notes |
| --- | --- | --- | --- | --- |
| venue_place_id | bigint | yes | — | FK → places; same owner or public |
| venue_name | jsonb `tr` | yes | — | — |
| address_line | text | yes | — | — |
| location | geography(Point,4326) | yes | — | GiST |
| elevation_m | representation OQ-55d | yes | — | — |
| timezone | text (IANA) | no | — | — |
| start_at, end_at | timestamptz | yes | — | UTC; CHECK end_at ≥ start_at |
| recurrence_rule | text (format **OQ-12**) | yes | — | — |
| price_amount_minor | integer (OQ-55b) | yes | — | ≥ 0; paired |
| currency | text | yes | — | — |
| booking_url | text | yes | — | — |
| conditions | jsonb `tr` | yes | — | — |
| availability_status | text | no | — | OQ-11a |
| availability_updated_at | timestamptz | yes | — | — |

- Indexes: GiST(location), (state, start_at) plus shared.
- Recurring events materialize concrete [event_occurrences](#event_occurrences); horizon **OQ-12**.

### event_occurrences

Owning issue **S2-T10** ([SPEC][spec] L150).

| Column | Type | Null | Default | Notes |
| --- | --- | --- | --- | --- |
| id | bigint identity | no | identity | PK |
| event_id | bigint | no | — | FK → events, **CASCADE on event purge** (explicit) |
| start_at | timestamptz | no | — | — |
| end_at | timestamptz | yes | — | ≥ start_at |
| availability_status | text | no | — | OQ-11a |
| created_at, updated_at | timestamptz | — | — | no soft delete, no public_id |

- Indexes: unique(event_id, start_at), (start_at, availability_status).
- Changes to public dates go through approval. No booking inventory.

### accessibility_features

Owning issue **S2-T05** ([SPEC][spec] L160).

| Column | Type | Null | Default | Notes |
| --- | --- | --- | --- | --- |
| id | bigint identity | no | identity | PK |
| public_id | ULID | no | generated | unique |
| code | text | no | — | **unique** |
| name | jsonb `tr` | no | — | — |
| description | jsonb `tr` | yes | — | — |
| group | text | no | — | CHECK `mobility`/`vision`/`hearing`/`cognitive`/`sensory`. `group` is an SQL reserved word; quoting is an implementation detail |
| icon | text | yes | — | — |
| sort_order | integer (width OQ-55c) | no | not specified | — |
| is_active | boolean | no | not specified | — |
| created_at, updated_at, deleted_at | timestamptz | — | — | `ts`, `sd` |

- Referenced (non-relationally) by the encrypted `traveler_profiles.accessibility_needs` array and by `traveler_need_stats.accessibility_feature_id`. Deleting a feature that appears in encrypted arrays cannot be checked relationally — deletion is soft and the catalog must tolerate stale IDs.
- Initial feature data source: OQ-40.

### accessibility_featurables

Owning issue **S2-T05** ([SPEC][spec] L162).

| Column | Type | Null | Default | Notes |
| --- | --- | --- | --- | --- |
| id | bigint identity | no | identity | PK |
| accessibility_feature_id | bigint | no | — | FK → accessibility_features (RESTRICT) |
| featurable_type | text | no | — | allowlist: Business, Place, Experience, Event |
| featurable_id | bigint | no | — | — |
| status | text | no | — | CHECK `yes`/`partial`/`no`/`unknown` |
| notes | jsonb `tr` | yes | — | — |
| verified_at | timestamptz | yes | — | admin verification |
| verified_by | bigint | yes | — | FK → users (OQ-51) |
| created_at, updated_at | timestamptz | — | — | — |

- Indexes: unique(accessibility_feature_id, featurable_type, featurable_id), (featurable_type, featurable_id).
- Businesses describe features; admins verify (`verified_at`, `verified_by`). **Any edit** to an assignment clears verification and goes through approval (L162), whoever makes it; for published content the change is staged in the `update` payload. Verification itself is a distinct admin act, not an edit of the assignment. Absent data never implies accessibility. Unencrypted, so venue matching filters in SQL.

### approval_requests

Owning issue **S1-T18** (P-D21, A-02), Stage 1 — complete source-defined schema. Lifecycle **S3-T03**. Replaces `content_revisions` (AD49; [SPEC][spec] L11, L170–176).

| Column | Type | Null | Default | Notes |
| --- | --- | --- | --- | --- |
| id | bigint identity | no | identity | PK |
| public_id | ULID | no | generated | unique |
| kind | text | no | — | CHECK `business_signup`/`publish`/`update` |
| approvable_type | text | no | — | stable allowlisted morph alias (moderated entities: Business, Place, Experience, Offer, Event) |
| approvable_id | bigint | no | — | — |
| business_id | bigint | yes | — | FK → businesses |
| requested_by | bigint | yes | — | FK → users (OQ-51) |
| base_version | bigint (type not stated by SPEC; records a `content_version`) | yes | — | `content_version` the request was based on |
| payload | jsonb | yes | — | **update only** (L170): validated proposed fields, `schema_version`, staged tags, accessibility and media membership; not used for `business_signup` or `publish`; schemas and allowlists **OQ-52** |
| base_snapshot | jsonb | yes | — | snapshot for diff review |
| state | text | no | not specified | CHECK `draft`/`pending`/`approved`/`rejected`/`withdrawn`/`superseded` |
| assigned_to | bigint | yes | — | FK → users |
| reviewed_by | bigint | yes | — | FK → users; ≠ requester (no self-review, L176, absolute; admin-authored workflow OQ-09) |
| review_notes | text | yes | — | — |
| submitted_at | timestamptz | yes | — | — |
| decided_at | timestamptz | yes | — | — |
| created_at, updated_at | timestamptz | — | — | no soft delete |

- Indexes: **partial unique** (approvable_type, approvable_id, kind) `WHERE state IN ('draft','pending')` — one open request per record and kind; (state, submitted_at); (kind, state); (business_id, state).
- Payload prohibitions: no secrets, traveler data, arbitrary keys or file URLs.
- Immutability: a submitted payload is immutable; further changes mean withdraw and resubmit.
- Stage 1 activation: only `business_signup` functionality needed for registration and pending admission. Whether the request is created at registration or at application submission: **OQ-37**.
- `media.approval_request_id` references this table, so S1-T18 precedes S3-T08.
- `base_version` and the subject's `content_version` are the source-defined concurrency inputs. Their interaction with instant edits is **OQ-56**; no additional version or snapshot field is defined ([moderation-and-publication.md](moderation-and-publication.md#43-moderation-concurrency-and-instant-edits)).
- Open: OQ-09, OQ-37, OQ-52, OQ-51, OQ-55a, OQ-56.

### visitors

Owning issue **S4-T01**; `widget_id` added by **S5-T01** (P-D16) ([SPEC][spec] L212).

| Column | Type | Null | Default | Notes |
| --- | --- | --- | --- | --- |
| id | bigint identity | no | identity | PK |
| public_id | ULID | no | generated | unique |
| token_hash | text (hash algorithm: S4-T01 implementation) | no | — | **unique**; hash of a high-entropy cookie token; raw value never stored |
| widget_id | bigint | yes | — | FK → widgets, Stage 5 additive; delete behaviour **OQ-49** |
| created_at | timestamptz | no | — | — |
| last_seen_at | timestamptz | no | — | — |
| expires_at | timestamptz | no | — | indexed |

- No `updated_at` in SPEC. No IP, user agent, fingerprint, email or location.
- Retention: inactive visitors and their data purged after 90 days (L248) — S4-T12.

### traveler_profiles

Owning issue **S4-T07** ([SPEC][spec] L214). **User-owned only** (`user_id` unique); guests have no persistent profile.

| Column | Type | Null | Default | Notes |
| --- | --- | --- | --- | --- |
| id | bigint identity | no | identity | PK |
| user_id | bigint | no | — | FK → users, **unique** (true dependent) |
| budget_min_minor, budget_max_minor | integer (OQ-55b) | yes | — | ≥ 0; a min ≤ max CHECK is not stated by SPEC — S4-T07 decides |
| currency | text | yes | — | paired with budget amounts |
| pace | text | yes | — | values **OQ-11e** |
| party_type | text | yes | — | values **OQ-11e** |
| party_size | integer (width OQ-55c) | yes | — | non-negative per convention (L105); a stricter bound is not stated by SPEC |
| learned | jsonb | no | `{}` | semantics **OQ-19** |
| accessibility_needs | encrypted text (Laravel encryption) | yes | — | encrypted array of accessibility_feature IDs; **sensitive** |
| sensitive_diets | encrypted text | yes | — | encrypted array of `SensitiveDiet` codes (celiac, allergy codes, halal, kosher — full code list **OQ-11f**); **sensitive** |
| created_at, updated_at | timestamptz | — | — | — |

- Encrypted columns: written only with active `sensitive_preferences` consent; nulled on withdrawal; never indexed, cached, audited, embedded or exported to admins. Handling in verified owner access/export requests: **OQ-58**.
- Interests and lifestyle diets use plain tags (types `interest`, `diet`) via taggables.
- No birth date, address, phone or legal name.

### traveler_need_stats

Owning issue **S4-T08** ([SPEC][spec] L216).

| Column | Type | Null | Default | Notes |
| --- | --- | --- | --- | --- |
| id | bigint identity | no | identity | PK |
| day | date | no | — | — |
| accessibility_feature_id | bigint | yes | — | FK → accessibility_features |
| diet_code | text | yes | — | SensitiveDiet code (OQ-11f) |
| destination | text | yes | — | DestinationCode |
| count | bigint | no | not specified | — |
| created_at, updated_at | timestamptz | — | — | — |

- **UNIQUE bucket with NULLS NOT DISTINCT** (L216; support VER-13) — source requirement, preserved. SPEC does **not** enumerate the bucket's column composition. It is unresolved under **OQ-23** (need-stat bucket semantics), and no index definition is approved here.
- Never linked to a person. Reports hide buckets under 10. Increment/rollup semantics **OQ-23**.

### trips

Owning issue **S4-T02**; share columns **S4-T04**; `widget_id` **S5-T01** ([SPEC][spec] L218).

| Column | Type | Null | Default | Notes |
| --- | --- | --- | --- | --- |
| id | bigint identity | no | identity | PK |
| public_id | ULID | no | generated | unique |
| user_id | bigint | yes | — | FK → users; owner XOR |
| visitor_id | bigint | yes | — | FK → visitors; owner XOR |
| widget_id | bigint | yes | — | FK → widgets, Stage 5 (OQ-49) |
| title | text | yes | — | — |
| start_date, end_date | date | yes | — | CHECK date order |
| budget_minor | integer (OQ-55b) | yes | — | ≥ 0; paired with currency |
| currency | text | yes | — | — |
| status | text | no | not specified | CHECK `draft`/`planned`/`completed`/`archived` |
| locale | text | no | — | representation OQ-54 |
| notes_ciphertext | text | yes | — | encrypted private notes; **sensitive** |
| share_token_hash | text | yes | — | **unique**; only the hash |
| share_enabled_at | timestamptz | yes | — | — |
| share_expires_at | timestamptz | yes | — | — |
| share_show_budget | boolean | no | `false` | — |
| created_at, updated_at | timestamptz | — | — | — |

- Indexes: (user_id, updated_at), (visitor_id, updated_at), unique(share_token_hash).
- CHECKs: owner XOR; end_date ≥ start_date.
- Revocation clears `share_token_hash` and `share_enabled_at`.

### trip_destinations

Owning issue **S4-T02** (AD28; [SPEC][spec] L220).

| Column | Type | Null | Notes |
| --- | --- | --- | --- |
| id | bigint identity | no | PK |
| trip_id | bigint | no | FK → trips, **CASCADE** (explicit) |
| destination | text | no | DestinationCode |
| position | integer (width OQ-55c) | no | — |
| created_at, updated_at | timestamptz | — | — |

- Unique (trip_id, destination) and (trip_id, position).

### trip_days

Owning issue **S4-T02** ([SPEC][spec] L222).

| Column | Type | Null | Notes |
| --- | --- | --- | --- |
| id | bigint identity | no | PK |
| trip_id | bigint | no | FK → trips (true dependent: CASCADE per convention) |
| day_number | integer (width OQ-55c) | no | CHECK > 0 ("positive", L222) |
| date | date | yes | undated itineraries allowed |
| title | text | yes | — |
| created_at, updated_at | timestamptz | — | — |

- Unique (trip_id, day_number).

### trip_items

Owning issue **S4-T02** ([SPEC][spec] L224).

| Column | Type | Null | Notes |
| --- | --- | --- | --- |
| id | bigint identity | no | PK |
| public_id | ULID | no | unique |
| trip_day_id | bigint | no | FK → trip_days (true dependent: CASCADE per convention) |
| itemable_type | text | yes | catalog morph allowlist (published catalog types; exact allowlist confirmed in S4-T02) |
| itemable_id | bigint | yes | — |
| position | integer (width OQ-55c) | no | — |
| start_time, end_time | civil time of day; representation **OQ-55g** | yes | local times interpreted with `timezone` |
| timezone | text (IANA) | yes | — |
| title_snapshot | text | yes | retained when the catalog item becomes unavailable |
| note_ciphertext | text | yes | encrypted; **sensitive** |
| estimated_amount_minor | integer (OQ-55b) | yes | ≥ 0; paired |
| currency | text | yes | — |
| created_at, updated_at | timestamptz | — | — |

- Unique (trip_day_id, position) with safe reorder (deferrable constraint or two-phase update — S4-T02 implementation); index (itemable_type, itemable_id).
- Free-form items: null morph. Polymorphic target has no FK; eligibility is rechecked on every read.
- Note: SPEC lists `start_time`/`end_time` without a type. Their representation is unresolved (OQ-55g, S4-T02); none is approved here.

### saved_items

Owning issue **S4-T03** ([SPEC][spec] L226).

| Column | Type | Null | Notes |
| --- | --- | --- | --- |
| id | bigint identity | no | PK |
| public_id | ULID | no | unique |
| user_id | bigint | yes | owner XOR |
| visitor_id | bigint | yes | owner XOR |
| saveable_type | text | no | allowlisted catalog alias |
| saveable_id | bigint | no | — |
| created_at, updated_at | timestamptz | — | — |

- Partial unique (user_id, saveable_type, saveable_id) WHERE user_id IS NOT NULL; partial unique (visitor_id, saveable_type, saveable_id) WHERE visitor_id IS NOT NULL. Claims deduplicate against these.

### conversations

Owning issue **S4-T05**; `widget_id` **S5-T01** ([SPEC][spec] L232). Storage only in Phase 1; no chat UI.

| Column | Type | Null | Notes |
| --- | --- | --- | --- |
| id | bigint identity | no | PK |
| public_id | ULID | no | unique |
| user_id / visitor_id | bigint | yes | owner XOR |
| widget_id | bigint | yes | FK → widgets, Stage 5 (OQ-49) |
| trip_id | bigint | yes | FK → trips; same owner, checked in the service |
| title | text | yes | no automatic sensitive names |
| locale | text | no | representation OQ-54 |
| provider | text | yes | source-required processing provenance; visibility, export and backup boundaries **OQ-57** |
| model | text | yes | as `provider` (OQ-57) |
| last_message_at | timestamptz | yes | — |
| retain_until | timestamptz | yes | indexed |
| explicitly_kept_at | timestamptz | yes | — |
| created_at, updated_at | timestamptz | — | — |

- Indexes: (user_id, updated_at), (visitor_id, updated_at), (retain_until).
- Retention: purged after 90 days unless linked to a trip or explicitly kept; guest expiry overrides (L249). The `trip_id` delete behaviour when a trip is deleted is not stated by SPEC — falls under the convention and S4-T05/S4-T11.

### conversation_messages

Owning issue **S4-T05** ([SPEC][spec] L234).

| Column | Type | Null | Notes |
| --- | --- | --- | --- |
| id | bigint identity | no | PK |
| conversation_id | bigint | no | FK → conversations, **CASCADE** (explicit) |
| sequence_no | integer (width OQ-55c) | no | — |
| role | text | no | CHECK `user`/`assistant`/`tool`/`system` |
| content_ciphertext | text | no | encrypted; **sensitive** |
| safe_metadata | jsonb | yes | provider/model, tokens, timestamps, approved catalog refs only; provider/model visibility **OQ-57** |
| created_at, updated_at | timestamptz | — | — |

- Unique (conversation_id, sequence_no).

### consents

Owning issue **S4-T06** ([SPEC][spec] L238).

| Column | Type | Null | Notes |
| --- | --- | --- | --- |
| id | bigint identity | no | PK |
| user_id / visitor_id | bigint | yes | owner XOR |
| purpose | text | no | CHECK `analytics`/`personalization`/`sensitive_preferences`/`ai_improvement`/`marketing` |
| policy_version | representation OQ-55f | no | — |
| decision | text | no | CHECK `granted`/`withdrawn`/`denied` |
| recorded_at | timestamptz | no | — |
| expires_at | timestamptz | yes | — |
| created_at, updated_at | timestamptz | — | — |

- Indexes: (user_id, purpose, recorded_at), (visitor_id, purpose, recorded_at).
- Append-only consent evidence, with explicitly authorized ownership transfer, anonymization and erasure as lifecycle exceptions (A-07). Claim effects **OQ-24**.

### privacy_requests

Owning issue **S4-T10** ([SPEC][spec] L240).

| Column | Type | Null | Notes |
| --- | --- | --- | --- |
| id | bigint identity | no | PK |
| public_id | ULID | no | unique |
| user_id | bigint | yes | FK → users |
| visitor_id | bigint | yes | FK → visitors |
| request_type | text | no | CHECK `access`/`export`/`rectification`/`deletion`/`objection`/`restriction`/`withdrawal` |
| status | text | no | values **OQ-11k** |
| requested_at | timestamptz | no | — |
| due_at | timestamptz | yes | due-date rules **OQ-20c** |
| completed_at | timestamptz | yes | — |
| verified_at | timestamptz | yes | — |
| result_ref | text | yes | reference to a private, expiring object; never a public CDN URL |
| created_at, updated_at | timestamptz | — | — |

- Index (status, due_at).
- Owner XOR **not** stated in SPEC and not assumed; ownership and claim effects **OQ-22**. No ownership constraint is defined here.
- After erasure only minimal legally required evidence remains, separate from account data (OQ-20b, OQ-34). No erasure-evidence constraint or structure is defined here.

### widgets

Owning issue **S5-T01** ([SPEC][spec] L236). Admin-only; no business widgets.

| Column | Type | Null | Notes |
| --- | --- | --- | --- |
| id | bigint identity | no | PK |
| public_id | ULID | no | unique |
| public_key | text | no | **unique**; not a secret |
| name | text | no | — |
| allowed_origins | jsonb | no | exact HTTPS origins |
| destination_filters | jsonb | no | — |
| theme | jsonb | no | allowlisted tokens |
| default_locale | text | no | representation OQ-54 |
| rate_limit_per_minute | integer (width OQ-55c) | no | non-negative per convention (L105); a stricter bound is not stated by SPEC |
| is_active | boolean | no | — |
| created_at, updated_at, deleted_at | timestamptz | — | `ts`, `sd` |

- Media: `logo`, `cover` (admin only).
- Referenced by nullable `widget_id` on visitors, trips and conversations (L236), added by **S5-T01** with additive migrations together with `widgets` (P-D16), and on `question_logs` (L266), which **S5-T07** creates with `widget_id` in its initial schema. FK delete behaviour **OQ-49** is resolved at S5-T01 and consumed by S5-T07.

### embeddings

Owning issue **S5-T05** ([SPEC][spec] L264).

| Column | Type | Null | Notes |
| --- | --- | --- | --- |
| id | bigint identity | no | PK |
| embeddable_type / embeddable_id | text / bigint | no | allowlist: published Business, Place, Experience, Offer, Event |
| locale | text | no | a published content locale (L272); representation OQ-54 |
| chunk_index | integer (width OQ-55c) | no | — |
| provider | text | no | `openai` / `gemini` (L282); source-required provenance, visibility OQ-57 |
| model | text | no | source-required provenance, visibility OQ-57 |
| dimensions | integer (width OQ-55c) | no | — |
| profile_version | text or integer (OQ-15) | no | — |
| source_hash | text | no | — |
| content_version | bigint (type not stated by SPEC; records the source `content_version`) | no | — |
| embedding | vector (dimension strategy **OQ-15**) | no | pgvector |
| indexed_at | timestamptz | no | — |
| created_at, updated_at | timestamptz | — | — |

- Unique (embeddable_type, embeddable_id, locale, chunk_index, provider, model, profile_version); index (provider, model, locale, content_version).
- One HNSW cosine index per fixed-dimension profile. With variable vector storage: CHECK `vector_dims(embedding) = dimensions` and dimension-specific partial HNSW indexes.
- Model names and dimensions come from deployment config and are verified before creating indexes. No traveler data ever.

### question_logs

Owning issue **S5-T07** ([SPEC][spec] L266).

| Column | Type | Null | Notes |
| --- | --- | --- | --- |
| id | bigint identity | no | PK |
| day | date | no | — |
| widget_id | bigint | yes | FK → widgets (OQ-49) |
| topic_code | text | no | taxonomy **OQ-11g** |
| destination | text | yes | DestinationCode |
| locale | text | no | representation OQ-54 |
| had_results | boolean | no | — |
| count | bigint | no | — |
| created_at, updated_at | timestamptz | — | — |

- **UNIQUE bucket with NULLS NOT DISTINCT** (L266; support VER-13) — source requirement, preserved. SPEC does **not** enumerate the bucket's column composition. It is unresolved under **OQ-60** (related to OQ-11g topic taxonomy and OQ-54 locale representation), and no index definition is approved here. Index (day, topic_code). No raw question text, person ID, sensitive tag or precise location.

### outbox_events

Owning issue **S1-T19** (P-D20, A-01), Stage 1 ([SPEC][spec] L297).

| Column | Type | Null | Notes |
| --- | --- | --- | --- |
| id | bigint identity | no | PK |
| event_id | ULID (OQ-55a) | no | **unique**; idempotency key for consumers and webhook signatures |
| event_type | text | no | source-defined catalog: `content.published`, `content.updated`, `content.unpublished`, `business.approved`, `business.suspended`; any other event name requires an approved architecture amendment |
| subject_type / subject_id | text / bigint | no — NOT NULL (no `?` in L297) | allowlisted morph alias |
| safe_payload | jsonb | no — NOT NULL (no `?` in L297) | no secrets, credentials, tokens, magic-link URLs, reset secrets or personal data |
| status | text | no | values **OQ-11h**; lifecycle **OQ-43** |
| available_at | timestamptz | no | — |
| published_at | timestamptz | yes | — |
| attempts | integer (width OQ-55c) | no | default not stated by SPEC |
| created_at, updated_at | timestamptz | — | — |

- Index (status, available_at).
- Rows are inserted **inside** the domain transaction (P-D15). Retention and deduplication **OQ-43**. Use by authentication mail **OQ-42**.
- If OQ-42 concludes that authentication mail should use the outbox with events that lack a subject or a payload, or that need event names beyond the source catalog, that is a **proposed architecture amendment** to L297. The source-defined schema is not modified in anticipation.

## 6. Package-owned tables with application constraints

Upstream column lists below are taken from SPEC where SPEC enumerates them; they are attributed to the package migration and are **pending VER-02**. This dictionary does not add upstream columns that SPEC does not name.

### media

Package: spatie/laravel-medialibrary with a **custom Media model** ([SPEC][spec] L190). Owning issue **S3-T08**; staging/promotion **S3-T09**.

Upstream columns named by SPEC: `model_type`/`model_id`, `uuid`, `collection_name`, `name`, `file_name`, `mime_type`, `disk`, `conversions_disk`, `size`, `manipulations`, `custom_properties`, `generated_conversions`, `responsive_images`, `order_column`, `ts`. Exact types: upstream (VER-02).

**Application-owned extension columns:**

| Column | Type | Null | Notes |
| --- | --- | --- | --- |
| business_id | bigint | yes | FK → businesses; derived server-side; null for admin-managed public entities |
| public_id | ULID | no (unique) | — |
| status | text | no | CHECK `staged`/`ready`/`published`/`retired` |
| alt_text | jsonb `tr` | no | localized cover alt text required before publication |
| caption | jsonb `tr` | yes | — |
| credit | text | yes | attribution (AD40) |
| ai_description | jsonb `tr` | yes | — |
| uploaded_by | bigint | yes | FK → users (OQ-51) |
| checksum | text | yes | — |
| approval_request_id | bigint | yes | FK → approval_requests |

- Indexes: (business_id, status), (model_type, model_id, collection_name), unique(public_id).
- Deletion blocked while live data references the file. Morph allowlist: Business, Place, Experience, Event, Offer, User, Widget. Collections: [media-and-storage.md](media-and-storage.md).
- Note: SPEC marks `alt_text` without `?`, so the column is NOT NULL. Separately, localized **cover** alt text is a publication prerequisite (L200), not an upload or submission requirement. The value a NOT NULL `alt_text` holds before its content is complete is an S3-T08 implementation decision within these two constraints; it must not introduce a submission-time requirement.

### comments

Package: happenv-com/filament-comments ([SPEC][spec] L204; replaces parallax/filament-comments, which must not be installed alongside). Owning issue **S3-T12**. Package source review VER-09.

Upstream columns named by SPEC: `commentable_type`/`commentable_id`, `author_id?` FK, `content` (Markdown), `ts`.

**Application-owned extension columns:**

| Column | Type | Null | Default |
| --- | --- | --- | --- |
| ai_context | boolean | no | `false` |
| approved_for_ai_at | timestamptz | yes | — |
| approved_for_ai_by | bigint | yes | FK → users |

- Admin-only; never public; never in the business panel. AI-toggled notes require review by a second admin (`approved_for_ai_by` ≠ `author_id`) and sanitization.

### audits

Package: owen-it/laravel-auditing (+ tapp/filament-auditing UI) ([SPEC][spec] L206). Owning issue **S3-T02**. Upstream schema: VER-02. Application requirements: approved content field changes only, including authorized instant edits to approved live content (P-D46, recorded in the same transaction as the edit); sensitive values redacted; IP address and user agent **not stored** (configuration; VER-15); never audits encrypted traveler fields.

### activity_log

Package: spatie/laravel-activitylog (+ pxlrbt/filament-activity-log UI) ([SPEC][spec] L206). Owning issue **S1-T14** (P-D17), UI surfaces **S3-T02**. Upstream schema: VER-02. Application requirements: explicit business events only, not every save; append-only for ordinary users; erased actors anonymized (OQ-51); event catalog **OQ-45**.

### tags and taggables

Package: spatie/laravel-tags (+ Filament tags plugin) ([SPEC][spec] L156). Owning issue **S2-T04**. Upstream: translated name/slug, type, order. Application constraint requirements: unique normalized (type, slug); composite unique pivot. Allowed types: `interest`, `amenity`, `audience`, `cuisine`, `activity`, `diet` (lifestyle only: vegetarian, vegan, pescatarian, no seafood). Whether these constraints require an application migration over the package table is VER-02.

## 7. Other package and framework persistence

### 7.1 Roles and permissions

spatie/laravel-permission tables via Filament Shield — names and columns per upstream migration (VER-02; Shield multi-panel keys VER-05). Owning issue S1-T02. No `super_admin` role is created ([SPEC][spec] L126). Permission cache lives in Redis.

### 7.2 Authentication tables

| Structure | Package | Requirement ([SPEC][spec] L111) | Issue |
| --- | --- | --- | --- |
| `password_reset_tokens` | Laravel | — | S1-T06 (OQ-53) |
| Social identities | filament-socialite | Unique (provider, provider_subject); never link by unverified email; no long-lived provider tokens | S1-T07 |
| Passkeys | filament-passkeys | Public keys only | S1-T08 |
| Magic-link tokens | OQ-05b | Hashed, short-lived, single-use, purpose-bound | S1-T09 |
| Auth events | OQ-05c | Configured not to store IP or user agent | S1-T10 |
| Sessions | — | **Redis, no table** | S0-T04 / S1-T06 |

### 7.3 Notifications

Laravel `notifications` table is listed by SPEC (L111). Owning issue S6-T06; earlier use by authentication mail depends on OQ-42 and skeleton ownership on OQ-53.

### 7.4 Settings

spatie/laravel-settings storage table (upstream; VER-14). Infrastructure **S1-T15**; individual settings classes are introduced by their first consumers (A-05). Never stores secrets or provider/model identifiers.

### 7.5 Webhooks

marjose123/filament-webhook-server endpoint and delivery-log tables, "the plugin's schema" ([SPEC][spec] L297). Owning issue S6-T05. Signing and SSRF behaviour OQ-30.

### 7.6 Operational tables

| Structure | Package | Issue | Open |
| --- | --- | --- | --- |
| Mail log | OQ-05a | S6-T06 | metadata only, no sensitive bodies |
| Job monitor | croustibat/filament-jobs-monitor | S6-T03 | OQ-31 |
| Failed jobs (`failed_jobs`, Laravel `database-uuids`) | Laravel | S0-T04 (schema + persistence contract); S6-T03 (operational monitoring, P-D44) | OQ-31 resolved (failed-job component); OQ-53 |
| Health results | filament-spatie-laravel-health | S6-T08 | VER-02 |
| Backups | spatie backup (files in private storage, no table expected) | S6-T07 | OQ-20a |

Laravel skeleton database tables for cache, queue jobs and sessions are **not used**: those services are Redis-backed. Whether the skeleton migrations are kept, removed or never created is OQ-53.

### 7.7 MCP tokens

Per-admin revocable, scoped, expiring tokens ([SPEC][spec] L308). Mechanism and persistence **OQ-18**. Owning issue S5-T08.

### 7.8 Conditional package persistence

- Watchdog (S6-T18): only if S6-T11 approves. Read-only mode; any tables per upstream (VER-02).
- Impersonation (S6-T17): only if S6-T13 approves an approach (OQ-05d). No table is assumed.
- Facehash (S6-T19): derives avatars from a non-identifying seed; no table assumed (OQ-13).

## 8. Explicit exclusions

| Not created | Reason |
| --- | --- |
| `destinations` table | Fixed `DestinationCode` enum with CHECK (L158) |
| `content_revisions` table | Removed in v1.2 (AD49) |
| Separate business admission table | P-D14, A-02: `approval_requests` with `business_signup` only |
| Deletion ledger / journal table | OQ-41 unresolved |
| Slug redirect table | OQ-10 unresolved |
| Database tables for cache, sessions, queues | Redis (L30, L293) |
| SQLite schema or production fallback | Not created: PostgreSQL is the only production database (P-D5). Under P-D49 the same migrations also run on SQLite in-memory for agent tests, with PostgreSQL-only DDL driver-guarded; that is a test execution path, not a second schema |
| Booking inventory | Phase 1 exclusion (L150) |

Where a capability needs persistence that is undecided (slug redirects, deletion replay, MCP tokens, magic-link tokens), the requirement is recorded with its OQ and no table is defined.

## 9. Behavioural rules and invariants (schema-level)

1. Every externally addressable record has an immutable `public_id`; routes and public payloads use it, never `id`.
2. Owner XOR CHECKs hold on every directly traveler-owned table at all times, including mid-claim.
3. One open approval request per (approvable, kind) is enforced by the database.
4. Money is integer minor units; amount and currency are both null or both set.
5. Geography values are WGS84 with validated ranges.
6. Encrypted columns are never indexed.
7. Morph columns contain only allowlisted aliases.

## 10. Failure and concurrency boundaries

- Approval writes lock the request and its subject (L180); the lock implementation is not selected here — [moderation-and-publication.md](moderation-and-publication.md).
- Protection of shared subject and media records across separate approvals: OQ-14b.
- Claims lock guest rows before transfer and rely on partial unique indexes for deduplication — [travelers-trips-and-sharing.md](travelers-trips-and-sharing.md).
- Trip item reordering must not violate unique (trip_day_id, position) mid-update.
- `content_version` is the source-defined concurrency token for moderation and for embedding staleness; its interaction with instant edits is OQ-56.

## 11. Security and privacy classification summary

| Class | Columns |
| --- | --- |
| Encrypted sensitive | `traveler_profiles.accessibility_needs`, `traveler_profiles.sensitive_diets`, `trips.notes_ciphertext`, `trip_items.note_ciphertext`, `conversation_messages.content_ciphertext` |
| Secret-derived (hash only) | `visitors.token_hash`, `trips.share_token_hash`, magic-link token hashes, password hashes |
| Personal | `users.email`, `users.name`, owner FKs, consents, privacy requests |
| Public by consent | business public contact fields |
| Never stored | IP address, user agent, fingerprint, precise traveler location, raw question text |

## 12. Planned verification

- Constraint tests on real PostgreSQL for every CHECK, partial unique and XOR (VER-13 for NULLS NOT DISTINCT; VER-03 for extensions).
- Package migration review before adoption (VER-02).
- No verification has run.

## 13. Applicable unresolved decisions

OQ-06, OQ-08, OQ-09, OQ-10, OQ-11a, OQ-11b, OQ-11c, OQ-11e, OQ-11f, OQ-11g, OQ-11h, OQ-11j, OQ-11k, OQ-12, OQ-14b, OQ-15, OQ-16, OQ-18, OQ-19, OQ-20a–d, OQ-21, OQ-22, OQ-23, OQ-24, OQ-31, OQ-37, OQ-39, OQ-40, OQ-41, OQ-42, OQ-43, OQ-44b-LOC, OQ-45, OQ-49, OQ-51, OQ-52, OQ-53.

**Proposed new identifiers (not yet in the register; Class B implementation-readiness blockers, not approved answers):**

- **OQ-54** — Exact representation and normalization of non-user locale columns (`trips.locale`, `conversations.locale`, `widgets.default_locale`, `question_logs.locale`, `embeddings.locale`). Source constraints that stay fixed: content languages es/en/fr; embeddings per published content locale.
- **OQ-55** (parent) — split into **OQ-55a…OQ-55g** ([§3.6](#36-unresolved-physical-representations-oq-55)).
- **OQ-56** — Moderated-update concurrency with instant edits.
- **OQ-57** — Provider/model provenance visibility, export and backup boundaries (`conversations.provider`/`model`, `conversation_messages.safe_metadata`, `embeddings.provider`/`model`).
- **OQ-58** — Encrypted sensitive preferences in verified owner access and export requests.
- **OQ-60** — `question_logs` bucket column composition and low-count suppression threshold (P-D34; related to OQ-11g, OQ-54).

## 14. Related documents and source references

Specifications citing this document (49): [S0-T02](../issues/stage-0/S0-T02-laravel-application-skeleton.md), [S0-T03](../issues/stage-0/S0-T03-postgresql-baseline-and-extensions.md), [S0-T04](../issues/stage-0/S0-T04-redis-separation-and-queue-topology.md), [S1-T01](../issues/stage-1/S1-T01-user-identity.md), [S1-T02](../issues/stage-1/S1-T02-roles-permissions-and-shield.md), [S1-T03](../issues/stage-1/S1-T03-super-admin-authority.md), [S1-T04](../issues/stage-1/S1-T04-panel-providers-and-admission.md), [S1-T06](../issues/stage-1/S1-T06-core-authentication-and-abuse-protection.md), [S1-T07](../issues/stage-1/S1-T07-google-sign-in.md), [S1-T08](../issues/stage-1/S1-T08-passkeys.md), [S1-T09](../issues/stage-1/S1-T09-magic-link-sign-in.md), [S1-T11](../issues/stage-1/S1-T11-business-registration-and-pending-admission.md), [S1-T12](../issues/stage-1/S1-T12-locale-resolution.md), [S1-T14](../issues/stage-1/S1-T14-activity-logging-foundation.md), [S1-T15](../issues/stage-1/S1-T15-persistent-settings-foundation.md), [S1-T16](../issues/stage-1/S1-T16-domain-value-types-and-model-conventions.md), [S1-T17](../issues/stage-1/S1-T17-business-and-category-foundation.md), [S1-T18](../issues/stage-1/S1-T18-approval-request-schema-and-signup-contract.md), [S1-T19](../issues/stage-1/S1-T19-transactional-outbox.md), [S2-T01](../issues/stage-2/S2-T01-money-schedules-and-geospatial-queries.md), [S2-T03](../issues/stage-2/S2-T03-category-taxonomies.md), [S2-T04](../issues/stage-2/S2-T04-tag-dictionary.md), [S2-T05](../issues/stage-2/S2-T05-accessibility-feature-catalog.md), [S2-T06](../issues/stage-2/S2-T06-catalog-content-foundation.md), [S2-T07](../issues/stage-2/S2-T07-business-profiles.md), [S2-T08](../issues/stage-2/S2-T08-places.md), [S2-T09](../issues/stage-2/S2-T09-experiences.md), [S2-T10](../issues/stage-2/S2-T10-events-and-occurrences.md), [S2-T11](../issues/stage-2/S2-T11-offers.md), [S3-T02](../issues/stage-3/S3-T02-field-auditing-and-log-surfaces.md), [S3-T03](../issues/stage-3/S3-T03-approval-request-lifecycle.md), [S3-T07](../issues/stage-3/S3-T07-published-catalog-eligibility.md), [S3-T08](../issues/stage-3/S3-T08-media-library-and-image-processing.md), [S3-T10](../issues/stage-3/S3-T10-staged-relations-in-approvals.md), [S3-T12](../issues/stage-3/S3-T12-internal-admin-notes.md), [S3-T13](../issues/stage-3/S3-T13-unpublish-archive-restore-and-slug-redirects.md), [S4-T01](../issues/stage-4/S4-T01-visitor-identity-and-owner-context.md), [S4-T02](../issues/stage-4/S4-T02-trips-days-and-items.md), [S4-T03](../issues/stage-4/S4-T03-saved-items.md), [S4-T04](../issues/stage-4/S4-T04-trip-sharing.md), [S4-T05](../issues/stage-4/S4-T05-conversations-storage.md), [S4-T06](../issues/stage-4/S4-T06-consent-ledger.md), [S4-T07](../issues/stage-4/S4-T07-traveler-profiles-and-sensitive-preferences.md), [S4-T08](../issues/stage-4/S4-T08-anonymous-need-statistics.md), [S4-T10](../issues/stage-4/S4-T10-privacy-requests-and-export.md), [S5-T01](../issues/stage-5/S5-T01-widgets-and-widget-associations.md), [S5-T05](../issues/stage-5/S5-T05-dual-provider-embeddings.md), [S5-T07](../issues/stage-5/S5-T07-question-analytics.md), [S5-T08](../issues/stage-5/S5-T08-admin-mcp-server.md). All specifications: [issue index](../issues/README.md); documentation map: [docs/README.md](../README.md).

Related: [overview.md](overview.md), [catalog-and-taxonomy.md](catalog-and-taxonomy.md), [moderation-and-publication.md](moderation-and-publication.md), [media-and-storage.md](media-and-storage.md), [travelers-trips-and-sharing.md](travelers-trips-and-sharing.md), [privacy-and-security.md](privacy-and-security.md), [ai-search-and-mcp.md](ai-search-and-mcp.md), [infrastructure-and-integrations.md](infrastructure-and-integrations.md), [identity-and-authorization.md](identity-and-authorization.md), [localization-geography-and-accessibility.md](localization-geography-and-accessibility.md).

Sources: [SPEC][spec] L103–111, L138–164, L170–176, L188–206, L208–240, L262–266, L297; [SUM][sum] L19–31 (table areas, supporting). Decision groups: AG 1–4, AG 5–8, AG 9–12, AG 13–15, AG 16–19, AG 20–23, AG 28–31, AG 32–35, AG 36–39, AG 40–43, AG 44–47, AG 48–51; AD28, AD29, AD34, AD40, AD43, AD49, AD50.

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
[sum]: <../Travel Assistant — Admin Architecture Summary.md>
