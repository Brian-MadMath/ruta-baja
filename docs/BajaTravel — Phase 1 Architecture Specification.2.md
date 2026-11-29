# BajaTravel — Phase 1 Architecture Specification

Nov 29, 2026 · @Uriel

Version 1.2, the implementation baseline: v1.1 with the review resolutions applied.

## Changes in v1.2

| Area | v1.1 | v1.2 |
| --- | --- | --- |
| Approvals (D49) | `content_revisions` plus `approval_requests` | One `approval_requests` table that also holds the staged payload; `content_revisions` removed |
| Events (D43) | Outbox table | Kept as specified |
| PWA (D41) | Offline trips only after opt-in on a trusted device | Cached by default whenever the current owner (user or visitor) has at least one trip; nothing cached otherwise |
| Trip sharing (D28) | No public shares in phase 1 | Revocable read-only share links in phase 1 |
| Trip destinations (D28) | `trip_destinations` table | Kept as specified |
| Sensitive needs (D29/D34/D50) | One encrypted blob | Encrypted lists of accessibility feature IDs and sensitive diet codes; lifestyle diets as plain tags; anonymous daily need totals |
| Media (D40) | Offer cover and gallery; no avatar; no credit | Offer banner, User avatar, `credit` field; sizes 400 / 800 / 1600 / og |
| Naming | `accessibility_featureables` | `accessibility_featurables` |
| Packages | Watchdog on hold | Watchdog v5 and Facehash listed as found; both still behind a review gate |

## 1. Purpose, scope and invariants

Phase 1 builds the administrative and data foundation of a destination-specific AI travel assistant: one Laravel app, three Filament panels, publishing workflows, privacy controls, search infrastructure and a minimal offline PWA page. Phase 2 delivers the public planner, embeddable chatbot, maps and itinerary UI. Phase 1 needs no public chat UI, bookings, third-party inventory, public reviews or business-specific embeds.

**Architecture:** a modular monolith with one deployment, one PostgreSQL database, one identity model, three panel providers, shared domain services, a Redis queue and separate public/private media storage. Filament is the management interface, not the owner of business logic. Future web, API, MCP and AI tools call the same authorized application services.

| Layer | Implementation |
| --- | --- |
| Runtime | PHP 8.4, Laravel 13, Filament 5, Livewire as resolved by Filament |
| Persistence | PostgreSQL with PostGIS, pgvector, unaccent; Redis for cache, queues, sessions |
| Permissions | Shield / Spatie Permission, Laravel policies, explicit ownership scopes |
| Data services | Eloquent; Spatie model states, translatable, tags, settings, media, sluggable, opening hours |
| AI | Laravel AI SDK; OpenAI or Gemini for live requests; both providers' embedding indexes kept |
| Storage | Local in development; native Bunny adapter in production; private staging and backups |
| Testing | Pest, Larastan, Pint, strict Eloquent mode; integration tests on real PostgreSQL |

**Design invariants**

- A pending edit never overwrites published data. Every public reader uses the same eligibility rules.
- One business login owns exactly one business; no Filament tenancy, no staff. A traveler owns only their own data.
- A guest can plan without registering, a profile, precise location, dates or budget. Persistent sensitive data is opt-in and encrypted.
- Content languages are es/en/fr; regional variants drive UI and formatting. Business-owned public text is moderated.
- bigint primary keys everywhere; externally addressable records also carry an immutable public ULID.
- Admin authority does not justify exposing traveler data. Public and AI projections exclude private, pending, deleted or suspended content.

## 2. Application structure and service boundaries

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

One Eloquent model and one policy per domain entity. Thin panel resources declare the model, panel navigation, scopes, allowed actions and the shared form/table/infolist builders. Shared builders take a `PanelContext` and never authorize through UI visibility alone. `BaseResource` holds common listing behavior; panel subclasses apply query restrictions. Models never read the current Filament panel.

**Commands and events.** Actions such as RegisterBusiness, SubmitRevision, ApproveRequest, RejectRequest, PublishContent, SuspendBusiness, ClaimVisitorData, ShareTrip, RevokeTripShare, DeleteTravelerAccount and AttachMedia run in transactions with explicit actor and context. Each authorizes and validates its own input; form hooks are adapters, not the only enforcement point. Side effects dispatch after commit through the outbox. No network uploads or webhook calls inside a database transaction.

**Shared access scopes**

- `BusinessContext`: resolves the current user's business server-side. Pending businesses reach only their application, profile and submission screens. A `business_id` from a form or AI tool is never trusted.
- `OwnerContext`: an explicit user or guest identity. The traveler panel always uses the authenticated user. Guest claims verify the session token and lock rows before transfer.
- `PublishedCatalog`: the one query/projection for public pages, AI, sitemap, trip share pages and the future API. It enforces live state, approved owner (or public place), not deleted, and valid dates/availability. Internal operational queries stay separate.

## 3. Panels, navigation and resource defaults

| Panel / cluster | Resources and surfaces |
| --- | --- |
| Admin / Catalog | Places, Experiences, Offers, Events, event occurrences |
| Admin / Businesses | Businesses, profiles, assigned content |
| Admin / Moderation | Approvals (sign-ups, new content, edits) |
| Admin / Taxonomy | Business, Place, Experience, Offer and Event categories; Tags; Accessibility features |
| Admin / Travelers | Users, Visitors, Trips, Saved items, Conversations, Privacy requests; consent metadata only |
| Admin / AI & Embeds | Widgets, embedding status, question and need analytics; no personal prompt browsing by default |
| Admin / Media | Media library, ownership, staging status, orphan cleanup |
| Admin / System | Mail log, jobs and failures, backups, health, webhooks, activity log, audits, auth log, roles |
| Admin / Settings | General, Localization, AI, Privacy, Moderation, Media, Analytics |
| Business / Business | My business profile, Places, Experiences, Offers, Events |
| Business / Workflow | My submissions (read-only except withdrawal and resubmission), own Media |
| Account / Travel | Trips (with sharing), Saved items, Conversations |
| Account / Profile & privacy | Profile and preferences, consents, exports, deletion requests |

Routes: `/admin`, `/business`, `/account`; public PWA entry `/`; trip share pages under `/t/{token}`. Admin registration is disabled. Clusters use top sub-navigation tabs that stay keyboard-operable and reflow on mobile. Phase 1 uses list and view pages; create and edit open in slide-overs; relation managers sit on view pages. Settings, auth and profile pages are native Filament exceptions to CRUD.

**Resource-wide defaults.** Three compact stat widgets per substantive resource (total in scope, state/availability, recent activity) from cheap, authorized aggregates. Tables have at least one meaningful grouping, relevant filters, sorting, pagination, search and toggleable columns. Business and traveler panels show only necessary fields; a toggleable column never bypasses authorization. Relation managers use the parent scope plus policies and include every legitimate relation, not sensitive or circular internal links. States show as text badges; every form field has an accessible label. Create, edit, delete, bulk, attach and detach are all action-level policy checks.

## 4. Database conventions and identity tables

**Conventions.** `id` = bigint identity PK. `public_id` = unique immutable ULID on externally addressable records. `ts` = created\_at, updated\_at (timestamptz). `sd` = deleted\_at nullable. `FK` = foreign key with a supporting index. `tr` = jsonb keyed es/en/fr via Spatie Translatable; approved Spanish required at publication, other languages optional with fallback. `?` = nullable. Enum values are text with CHECK constraints where practical; state classes own transitions. Timestamps UTC, civil dates as `date`, timezones as IANA names. CHECKs enforce ownership, non-negative values and date order. FKs default to RESTRICT; cascade only true dependents; SET NULL for retained non-personal references. Package tables follow upstream migrations.

**users** — id, public\_id, email (normalized, unique), name? (display alias), password? (hashed), email\_verified\_at?, type (admin/business/user), is\_super\_admin boolean default false, locale (es/es\_MX/es\_419/en/en\_US/fr/fr\_FR), disabled\_at?, deletion\_requested\_at?, remember\_token?, ts. Index (type, disabled\_at). No legal name required. Type and super-admin change only through the authorized admin or CLI flow.

**businesses** — id, public\_id, user\_id unique FK, business\_category\_id FK, name tr, slug unique, summary tr, description tr, status (pending/approved/rejected/suspended), publication\_state, destination, address fields?, location geography(Point,4326)?, elevation\_m?, timezone, public\_email?, public\_phone?, website\_url?, whatsapp?, approved\_at?, published\_at?, content\_version bigint default 0, ts, sd. Index (status, destination), category, GiST(location). Public contact details are consented for the listing. Profile edits go through approvals; sign-up approval and profile publication are coordinated. A business sees its own pending profile without public exposure.

**Roles and auth tables** — Spatie roles and permissions, password\_reset\_tokens, notifications; social identities, passkeys, magic-link tokens and auth events from verified package migrations. Social identity is unique on (provider, provider\_subject) and never links by unverified email; no long-lived provider tokens. Passkeys store public keys only. Magic tokens are hashed, short-lived, single-use and purpose-bound. Sessions live in Redis. Auth logs are configured not to store IP or user agent. Account deletion is a workflow, not a plain soft delete.

## 5. Permissions and authentication

| Capability | Admin | Business | Traveler |
| --- | --- | --- | --- |
| Panel access | type=admin, active, verified; Google only for whitelisted domains | type=business, active, verified; pending status restricts screens | type=user, active, verified |
| Catalog and taxonomy | All, within permission grants | Own content; picks existing taxonomy | None |
| Approvals | Explicit approve/reject permission | Own submissions only | None |
| Media | All authorized media | Own business media | Own avatar only |
| Trips, conversations | Restricted support metadata | None | Own records and share links |
| System, settings, MCP | Explicit permissions; no personal data by default | None | None |

`users.type` decides panel admission. The base Shield role (admin, business, user) syncs from type in the same transaction. Extra roles are additive within the user's own panel and never lift a business or traveler into admin rights. Stable permission keys per model across panels; no conflicting generated policies. Shield's super-admin and panel-user shortcuts are disabled. One policy per model, plus custom permissions for approval, publication, exports, backup download and other high-risk actions. Sensitive system actions recheck recent authentication. Hard privacy boundaries live in services, where a Gate hook can't bypass them.

**Super admin.** `is_super_admin` is the only source of truth. `Gate::before` grants policy permissions to active admin-type super admins only. Panel admission, protected fields and non-bypassable invariants stay separate. Grant or revoke with `app:super-admin {email} [--revoke]` or audited DB maintenance. The column is display-only, guarded against mass assignment and never exposed to MCP. No super\_admin Shield role.

**Authentication.**

- **Admin:** password, passkey, Google (verified whitelisted domain, existing account only). No registration, no magic link.
- **Business:** password, Google, passkey, magic link. Registration creates a pending business.
- **Traveler:** Google, passkey, magic link, optional password.
- No mandatory MFA in this baseline; consider passkey-only admins before production.
- Turnstile on login and registration, rate limits, disposable-email blocking at registration, CSRF, session rotation, email verification. OAuth callbacks verify state and provider subject.
- Default admin seeded from `ADMIN_EMAIL` / `ADMIN_PASSWORD`; production install fails if missing. Super admin granted separately.
- Sessions revoked on role, type or status change. Registration input can never assign roles.

## 6. Catalog data dictionary

**Shared columns** for places, experiences, offers and events: id, public\_id, business\_id FK (nullable only for public Places, admin-managed), model-specific category\_id FK, name tr, slug unique, summary tr, description tr (Markdown), destination, state (draft/in\_review/published/rejected/archived), published\_at?, content\_version bigint default 0, created\_by? FK, updated\_by? FK, ts, sd. Index (business\_id, state), (destination, state), (category\_id, state), published\_at. Slugs stay stable after publication unless an admin creates a redirect. State stays published while an edit is pending. All references are checked for ownership.

**places** — shared columns; address\_line?, locality?, postal\_code?, country\_code default MX, location geography(Point,4326)?, elevation\_m?, timezone default America/Tijuana, opening\_hours jsonb?, public\_phone?, public\_email?, website\_url?, booking\_url?, whatsapp?, price\_level? smallint 1–4, availability\_status, availability\_updated\_at?. Index GiST(location), (destination, price\_level). Covers landmarks, beaches, restaurants, wineries, lodging and other POIs. Public places have null business\_id; businesses can't claim them by editing a row.

**experiences** — shared columns; place\_id? FK, meeting\_point geography(Point,4326)?, elevation\_m?, meeting\_instructions tr?, timezone, schedule jsonb?, duration\_minutes?, min\_group\_size?, max\_group\_size?, price\_amount\_minor?, currency?, price\_basis?, booking\_url?, requirements tr?, availability\_status, availability\_updated\_at?. Index GiST(meeting\_point), (place\_id, state), (destination, availability\_status). A linked Place must be eligible and owned by the same business, or be a public Place.

**offers** — shared columns; place\_id? FK, experience\_id? FK, event\_id? FK, starts\_at?, ends\_at?, amount\_minor?, currency?, original\_amount\_minor?, discount\_type?, discount\_value?, conditions tr, redemption\_instructions tr?, booking\_url?, availability\_status, availability\_updated\_at?. Index (starts\_at, ends\_at), (business\_id, state). Discount and amount fields must agree; at most one target, or business-wide. Location and timezone inherit from the target or business. No cross-owner links except public Places. Commercial terms and dates need review.

**events** — shared columns; venue\_place\_id? FK, venue\_name tr?, address\_line?, location geography(Point,4326)?, elevation\_m?, timezone, start\_at?, end\_at?, recurrence\_rule?, price\_amount\_minor?, currency?, booking\_url?, conditions tr?, availability\_status, availability\_updated\_at?. Index GiST(location), (state, start\_at). Recurring events materialize concrete occurrences. Scheduling is moderated.

**event\_occurrences** — id, event\_id FK, start\_at, end\_at?, availability\_status, ts. Unique (event\_id, start\_at); index (start\_at, availability\_status). Cascades on event purge. Changes to public dates go through approval. No booking inventory in phase 1.

## 7. Taxonomy, geography, accessibility and money

**business\_categories, place\_categories, experience\_categories, offer\_categories, event\_categories** — each: id, public\_id, parent\_id? self-FK, name tr, slug unique within table, description tr?, icon?, color?, sort\_order default 0, is\_active default true, ts, sd. Index (parent\_id, sort\_order), is\_active. Self-parenting and cycles rejected; deletion blocked while referenced. One primary category per record; other descriptors are tags.

**tags / taggables** — upstream Spatie tables with translated name/slug, type and order; unique normalized type/slug and a composite unique pivot. Admins manage the dictionary and types: interest, amenity, audience, cuisine, activity, **diet** (lifestyle choices only: vegetarian, vegan, pescatarian, no seafood). Businesses select existing tags only; the server rejects new IDs, free text and invalid types. Travelers use curated non-sensitive interest and diet tags.

**Destinations and geography.** The existing `DestinationCode` enum, unchanged and in this order: tijuana, rosarito, ensenada, mexicali, tecate, san-felipe, san-quintin, ruta-del-vino, with its labels, colors and icon. Indexed enum strings with a DB CHECK; no destinations table. PostGIS Point in WGS84 (longitude first); latitude validated to \[-90, 90\], longitude to \[-180, 180\]. `elevation_m` is optional altitude for suitable places. `ST_DWithin` on geography uses meters. Leaflet fields bind to normalized coordinates and can be typed without dragging. City-level GeoIP is optional and transient, from a locally refreshed GeoLite2 database; no remote IP API, no stored IP or location. Browser location is always asked for, never required.

**accessibility\_features** — id, public\_id, code unique, name tr, description tr?, group (mobility/vision/hearing/cognitive/sensory), icon?, sort\_order, is\_active, ts, sd. Examples: step-free entrance, accessible toilet, tactile signage, sensory-friendly hours, assistance-animal policy.

**accessibility\_featurables** — id, accessibility\_feature\_id FK, featurable\_type/id (Business, Place, Experience, Event), status (yes/partial/no/unknown), notes tr?, verified\_at?, verified\_by? FK, ts. Unique (feature\_id, type, id); index (type, id). Businesses describe features; admins verify; any edit clears verification and goes through approval. Absent data never implies accessibility. Traveler needs are stored separately and encrypted (section 10).

**Pricing and schedules.** Integer minor units with currency enum MXN/USD/EUR; Brick Money in casts and services. CHECKs: amount >= 0, amount and currency paired, end >= start. No floats, no conversion assumptions. `opening_hours` and `schedule` hold local weekly hours plus exceptions, validated with Spatie Opening Hours; event times are UTC. AI never infers unknown prices or schedules.

## 8. Moderation and publication

Business approval status and content publication state are separate. Spatie model states own transitions; a pending edit is never an unpublished live row. A published record's `content_version` advances only when its live data changes. New content moves draft → in\_review → published or rejected; published content can be archived and republished under control. Business sign-up moves pending → approved or rejected, and approved ↔ suspended; reapplication is a separately authorized transition.

**approval\_requests** (single table; replaces `content_revisions`) — id, public\_id, kind (business\_signup/publish/update), approvable\_type/id (stable allowlisted morph aliases), business\_id? FK, requested\_by? FK, base\_version?, payload jsonb? (update only: validated proposed fields, schema\_version, staged tags, accessibility and media membership), base\_snapshot jsonb?, state (draft/pending/approved/rejected/withdrawn/superseded), assigned\_to? FK, reviewed\_by? FK, review\_notes?, submitted\_at?, decided\_at?, ts.

- Partial unique index (approvable\_type, approvable\_id, kind) WHERE state IN ('draft','pending'): one open request per record and kind.
- Index (state, submitted\_at), (kind, state), (business\_id, state).
- `draft` lets a business save an edit before submitting; a submitted payload is immutable, so further changes mean withdraw and resubmit.
- No secrets, traveler data, arbitrary keys or file URLs in the payload. Staged tags, accessibility and media never touch public collections before approval.
- An admin can't review their own submission. Approval is an action, never direct state editing.

**Approval transaction**

1. Lock the request and its subject. Check actor, ownership, current state, base\_version and schema\_version. Reject stale versions; never silently overwrite newer edits.
2. Validate the proposed data, related records, image conversion readiness, accessibility and terms. Apply allowlisted fields and relation changes; update state, published\_at and content\_version; mark the request approved.
3. Commit. Record the activity, then write outbox events for search and embedding refresh, CDN and cache purge, notifications and signed webhooks. Public reads see only committed values.

Rejection changes only the request; the live row, slug, published media and search eligibility stay intact. The business panel shows published data plus the pending diff. Only approved, business-owned (or public) records are publicly eligible; suspending a business hides all its content immediately.

**Instant-edit allowlist:** temporary closures, opening-hour exceptions, sold-out and availability flags, and operating hours. Everything else (descriptions, contact, pricing, location, dates, conditions, tags, media, accessibility) needs approval. Merging an approved request never overwrites availability values changed instantly in the meantime: it applies only its own explicit fields.

## 9. Media, internal notes and audit

**media** — Spatie Media Library with a custom Media model. Upstream columns (model\_type/id, uuid, collection\_name, name, file\_name, mime\_type, disk, conversions\_disk, size, manipulations, custom\_properties, generated\_conversions, responsive\_images, order\_column, ts) plus: business\_id? FK, public\_id unique, status (staged/ready/published/retired), alt\_text tr, caption tr?, credit?, ai\_description tr?, uploaded\_by? FK, checksum?, approval\_request\_id? FK. Index (business\_id, status), (model\_type, model\_id, collection\_name). business\_id is derived server-side (null for admin-managed public entities). A business never browses other owners' media or picks a disk or path. Deletion is blocked while live data references the file.

| Model | Collections |
| --- | --- |
| Business | logo (single), cover (single), gallery (max 20) |
| Place, Experience, Event | cover (single), gallery (max 30) |
| Offer | banner (single) |
| User | avatar (single) |
| Widget (admin only) | logo, cover |

**Processing.** Accepted raster uploads become WebP originals (quality 85, longest edge 2560 px) with EXIF/GPS stripped, MIME and decode validated, orientation normalized, oversized pixel counts rejected. Queued WebP conversions: `thumb` 400 px, `card` 800 px, `hero` 1600 px, `og` 1200×630 crop. Localized cover alt text is required before publication. No HTML or SVG uploads. Conversion is enforced in a backend service, not only the Filament upload field.

**Storage flow.** Bunny native adapter with separate public and private zones. Files are staged privately, converted, verified, then promoted to immutable public keys during approval, with references switched atomically. Failed promotions are compensated; unreferenced objects are garbage-collected. Versioned paths bust caches; unpublishing purges the CDN. Backups stay in private storage. No traveler data in public paths. Local disk mirrors the same boundaries in development.

**comments (internal notes)** — happenv-com/filament-comments migration (commentable\_type/id, author\_id? FK, content Markdown, ts) plus `ai_context` boolean default false, approved\_for\_ai\_at?, approved\_for\_ai\_by? FK. Admin-only. Notes toggled for AI are reviewed by a second admin and sanitized before entering the AI projection. Never public, never shown in the business panel.

**audits / activity\_log** — upstream owen-it auditing and Spatie activitylog migrations. Audits record approved content field changes with sensitive values redacted and no IP or user agent. Activity entries record explicit business events only, not every save. Erased actors are anonymized. Restores happen only through a validated approval action. Read access is tightly controlled; logs are append-only for ordinary users.

## 10. Traveler data, guest ownership and trip sharing

Traveler-owned tables are reached only through access-controlled services. Directly owned rows (`trips`, `saved_items`, `conversations`) carry user\_id? FK and visitor\_id? FK with an XOR CHECK: exactly one is set. Both owner columns are indexed; uniqueness that depends on the owner uses partial indexes. Children inherit ownership from their parent. Claims run in a transaction and deduplicate saved items.

**visitors** — id, public\_id, token\_hash unique (hash of a high-entropy cookie token; the raw value is never stored), widget\_id? FK, created\_at, last\_seen\_at, expires\_at. Index expires\_at. No IP, user agent, fingerprint, email or location. Cookie secure, HttpOnly, scoped, SameSite set per deployment. Phase 2 uses a first-party guest flow or a controlled cross-origin token, never third-party cookies.

**traveler\_profiles** — id, user\_id unique FK, budget\_min\_minor?, budget\_max\_minor?, currency?, pace?, party\_type?, party\_size?, learned jsonb default {}, accessibility\_needs? (encrypted array of accessibility\_feature IDs), sensitive\_diets? (encrypted array of `SensitiveDiet` codes: celiac, allergy codes, halal, kosher), ts. Interests and lifestyle diets use plain tags (types interest and diet). The two encrypted columns are written only with active `sensitive_preferences` consent, nulled on withdrawal, and never indexed, cached, audited, embedded or exported to admins. Matching decrypts one traveler's IDs in PHP, then filters venues in SQL against the unencrypted `accessibility_featurables`. No birth date, address, phone or legal name.

**traveler\_need\_stats** (anonymous totals) — id, day, accessibility\_feature\_id? FK, diet\_code?, destination?, count bigint, ts. Unique bucket (NULLS NOT DISTINCT). Incremented when a consenting traveler plans, never linked to a person. Reports hide buckets under 10.

**trips** — id, public\_id, user\_id?, visitor\_id?, widget\_id? FK, title?, start\_date?, end\_date?, budget\_minor?, currency?, status (draft/planned/completed/archived), locale, notes\_ciphertext?, share\_token\_hash? unique, share\_enabled\_at?, share\_expires\_at?, share\_show\_budget boolean default false, ts. Index (user\_id, updated\_at), (visitor\_id, updated\_at); CHECK date order. Dates and budget are optional.

**trip\_destinations** — id, trip\_id FK, destination, position, ts. Unique (trip\_id, destination) and (trip\_id, position); cascades with the trip.

**trip\_days** — id, trip\_id FK, day\_number positive, date?, title?, ts. Unique (trip\_id, day\_number). Undated itineraries allowed.

**trip\_items** — id, public\_id, trip\_day\_id FK, itemable\_type/id? (catalog morph), position, start\_time?, end\_time?, timezone?, title\_snapshot?, note\_ciphertext?, estimated\_amount\_minor?, currency?, ts. Unique (trip\_day\_id, position) with safe reorder; index (itemable\_type, itemable\_id). Free-form items allowed. Unavailable catalog items keep a title snapshot and are flagged, never republished. Eligibility is rechecked on every read.

**saved\_items** — id, public\_id, user\_id?, visitor\_id?, saveable\_type/id (allowlisted catalog), ts. Unique per owner and target via two partial indexes.

**Trip sharing (phase 1).** Owners (users and visitors) can create a read-only share link `/t/{token}`; only the token's hash is stored. Links are revocable, rotatable and optionally expire. The share page shows days, items and published catalog details only: never private notes, conversations, owner identity or (unless `share_show_budget`) the budget. It is `noindex`, rate-limited and excluded from the response cache, so revocation takes effect immediately. Revoking clears `share_token_hash` and `share_enabled_at`.

## 11. Conversations, widgets and privacy records

**conversations** — id, public\_id, user\_id?, visitor\_id?, widget\_id? FK, trip\_id? FK, title? (no automatic sensitive names), locale, provider?, model?, last\_message\_at?, retain\_until?, explicitly\_kept\_at?, ts. XOR owner; index (user\_id, updated\_at), (visitor\_id, updated\_at), retain\_until. A linked trip must have the same owner, checked in the service; posted trip IDs are never trusted. Guest expiry overrides retention. No precise location stored.

**conversation\_messages** — id, conversation\_id FK, sequence\_no, role (user/assistant/tool/system), content\_ciphertext, safe\_metadata jsonb? (provider/model, tokens, timestamps, approved catalog refs only), ts. Unique (conversation\_id, sequence\_no); cascades. Session-only sensitive context is excluded or redacted before saving. History reaches agents through the SDK's `Conversational::messages()`; `RemembersConversations` is not used. Tool writes use the authenticated owner context; tool responses never expose system instructions or personal data.

**widgets** — id, public\_id, public\_key unique (not a secret), name, allowed\_origins jsonb (exact HTTPS origins), destination\_filters jsonb, theme jsonb (allowlisted tokens), default\_locale, rate\_limit\_per\_minute, is\_active, ts, sd. Admin-only; no business widgets. Origin checks are defense in depth, not authentication; use short-lived scoped session credentials and per-widget rate limits. widget\_id is recorded on visitors, trips and conversations. Phase 2 embeds use strict CSP frame-ancestors, CORS and signed initialization.

**consents** — id, user\_id? FK, visitor\_id? FK, purpose (analytics/personalization/sensitive\_preferences/ai\_improvement/marketing), policy\_version, decision (granted/withdrawn/denied), recorded\_at, expires\_at?, ts. XOR owner; append-only; index (user\_id, purpose, recorded\_at) and the visitor equivalent. Sensitive-data consent is separate from analytics and from necessary processing. The ledger is never a reason to collect every optional field.

**privacy\_requests** — id, public\_id, user\_id? FK, visitor\_id? FK, request\_type (access/export/rectification/deletion/objection/restriction/withdrawal), status, requested\_at, due\_at?, completed\_at?, verified\_at?, result\_ref? (private, expiring object), ts. Index (status, due\_at). Restricted access; case notes redacted. After erasure only minimal legally required evidence remains, separate from account data. Exports never go through the public CDN.

## 12. Privacy, security and retention

GDPR principles are the design baseline, plus Mexico's LFPDPPP and applicable cross-border rules (including USMCA/T-MEC). This is an engineering baseline, not legal certification: counsel validates legal bases, the aviso de privacidad, ARCO/GDPR deadlines, sensitive-data consent, processor contracts and transfers before launch. Necessary service processing is distinguished from optional, consent-based purposes.

| Data | Lifecycle |
| --- | --- |
| Guests | Inactive visitors and their data purged after 90 days; claims transfer only authorized data |
| Conversations | Purged after 90 days unless linked to a trip or explicitly kept; manual delete anytime; guest expiry overrides |
| Sensitive needs | Session-only unless separately consented; saved values encrypted; deleted immediately on withdrawal |
| Need statistics | Anonymous daily counts only; buckets under 10 hidden in reports |
| Trip share links | Token hash only; revoked immediately; expired links rejected |
| Account deletion | Access disabled; up to 30-day reversible grace for voluntary closure; statutory erasure follows legal deadlines; then hard delete or irreversible anonymization |
| Archived catalog | Soft delete and restore; trash purged after 180 days, subject to integrity holds |
| Question analytics | Aggregate topic/destination/day counts; no raw question, person ID, sensitive tag or precise location; low counts suppressed |
| Logs and backups | Minimal content, restricted, encrypted, short documented retention; deletions replayed after restore |

**Controls.** Message bodies, sensitive needs and private notes are encrypted with Laravel encryption, with a key-rotation procedure (`APP_PREVIOUS_KEYS`); TLS everywhere. Prompts, payloads, secrets, precise location, raw IP and user agent are kept out of application, audit, auth, proxy, CDN, analytics and queue logs wherever configurable. GeoIP is transient and city-level. Personal data stays out of embeddings, MCP, webhooks, media metadata, caches and error reports. Before sending personal context to OpenAI or Gemini, check contracts, processing region, retention and training settings; minimize each request.

**Security gates.** CSRF, output escaping, strict validation, trusted proxies and hosts, secure cookies, rate limits, CSP, upload inspection. AI never fetches arbitrary URLs or follows injected instructions, and every recommendation uses a verified catalog ID. Markdown is data, rendered with raw HTML and unsafe links stripped. Business contact links allow approved protocols and reviewed URLs only. Sensitive classifications are never derived from chats without consent. Privacy exports exclude third-party data and internal secrets.

## 13. AI readiness and search

**embeddings** — id, embeddable\_type/id (published Business, Place, Experience, Offer, Event), locale, chunk\_index, provider, model, dimensions, profile\_version, source\_hash, content\_version, embedding vector, indexed\_at, ts. Unique (type, id, locale, chunk\_index, provider, model, profile\_version); index (provider, model, locale, content\_version); an HNSW cosine index per fixed-dimension profile. Vectors from different models, versions or dimensions are never compared. Model names and dimensions are deployment config, verified before creating indexes. With variable vector storage, add CHECK vector\_dims = dimensions and dimension-specific partial indexes. No traveler history, guest data or sensitive needs are ever embedded.

**question\_logs** — id, day, widget\_id? FK, topic\_code, destination?, locale, had\_results boolean, count bigint, ts. Unique bucket (NULLS NOT DISTINCT); index (day, topic\_code). Questions are classified transiently and the free text discarded. This tracks unanswered topics and coverage (the "Answer Intelligence" goal) without personal queries.

**Retrieval pipeline** (services in phase 1; chat UI in phase 2)

1. Build a deterministic projection of published content: approved text, taxonomy, accessibility and AI-approved notes, with provenance, locale and content\_version. Multilingual chunks with source hashes.
2. Full-text search: `search_es`, `search_en`, `search_fr` tsvector columns with matching dictionaries and accent-insensitive normalization, maintained by trigger (unaccent isn't immutable, so not a generated column); GIN indexes; parameterized SQL; indexed filters for destination, state, ownership, dates, price, accessibility and location.
3. Embeddings are generated asynchronously with both providers per published locale and chunk. Live requests use only `AI_PROVIDER`; the query is embedded with the same profile; HNSW candidates join eligibility, then keyword and vector scores are blended (e.g. reciprocal rank fusion). Missing or stale vectors fall back to keyword search, never to the wrong vector space. Version and eligibility are rechecked before returning results.
4. Switching providers is a config change: cache config, restart workers, verify the other index is ready, else degrade to keyword. Dual indexing sends approved catalog text to both providers, never traveler context. Model upgrades rebuild indexes in parallel. Old or unpublished embeddings are discarded; jobs are idempotent and version-aware.

Phase 2 AI tools return structured catalog public IDs with evidence. Itinerary additions are validated and confirmed before saving. Every named result is checked against retrieved eligible content; prices and opening status are never invented; "no results" is a valid answer. No booking or payment tools in phase 1.

## 14. Infrastructure, settings and outbox

**Settings.** Spatie settings classes (General, Localization, AI, Privacy, Moderation, Media, Analytics) live under the Settings cluster with explicit permissions and audit. Default locale es, fallback en, content languages es/en/fr; UI fallback is variant → base → en, Spanish for users who haven't chosen. New content languages only after translation and search migrations. Secrets and provider/model identifiers stay in env, never in Filament, exports, MCP or backups. Public analytics IDs may be settings; consent applies.

```text
AI_PROVIDER=openai|gemini
OPENAI_API_KEY=...       GEMINI_API_KEY=...
OPENAI_CHAT_MODEL=...    GEMINI_CHAT_MODEL=...
OPENAI_EMBED_MODEL=...   GEMINI_EMBED_MODEL=...
ADMIN_EMAIL=...          ADMIN_PASSWORD=...
BUNNY_STORAGE_ZONE=...   BUNNY_STORAGE_KEY=...
BUNNY_PUBLIC_BASE_URL=...
GOOGLE_CLIENT_ID=...     GOOGLE_CLIENT_SECRET=...
TURNSTILE_SITE_KEY=...   TURNSTILE_SECRET_KEY=...
```

**Runtime.** Separate Redis databases and prefixes for cache, queue, session and permission cache, with no cross-environment collisions. Queues: default, webhooks, media, ai, maintenance. Supervised workers, timeouts shorter than retry\_after, retry with backoff, visible failures and alerts. Scheduler: expiry purges, backups, health, orphan media, embedding repair, outbox, GeoLite refresh, need-stat rollups.

**Caching.** Model caching on public, reference and AI-read models only; never on users, visitors, traveler data, approvals, logs or security models; switched off in panel and privileged requests. Invalidation after commit, including dependents; raw SQL and bulk changes invalidate explicitly. Permission cache resets after role changes. Response cache only on explicitly cacheable anonymous public routes, varied by locale, filters, widget and safe parameters; never authenticated, session, personal, consent, share, mutation or panel routes.

**outbox\_events** — id, event\_id ULID unique, event\_type, subject\_type/id, safe\_payload jsonb, status, available\_at, published\_at?, attempts, ts. Index (status, available\_at). Reliable post-commit processing with idempotent consumers. Webhook endpoints and delivery logs use the plugin's schema; deliveries are HMAC-signed over timestamp, body and event ID, retried with backoff, stripped of secrets and personal data, and checked against SSRF (HTTPS, approved hosts, no private IPs, safe redirects). Events: content.published, content.updated, content.unpublished, business.approved, business.suspended. Notifications are localized; mail logs keep metadata, not sensitive bodies.

## 15. PWA, MCP and operational resources

**PWA.** One installable PWA with `/` as start URL: a minimal first-party page listing the current owner's (user's or visitor's) trips. No chat UI in phase 1.

- **Offline by default when there's something to show:** if the current owner has at least one trip, the service worker caches their minimal itinerary view for offline reading. With no trips, nothing beyond the app shell is cached.
- Never cached: `/admin`, `/business`, `/account`, auth, chat, exports, mutations, share pages of other owners, sensitive fields, access tokens, transcripts.
- Owner caches are cleared on logout, owner switch, account deletion and visitor claim, with a TTL and a local "clear offline data" action. A device that's offline during a server-side deletion purges on its next connection.
- CSP, HTTPS, scope, manifest icons and an accessible offline fallback page. No third-party tracker without valid consent.

**MCP boundary.** guava/filament-mcp registered on the admin panel only. Explicit allowlist: catalog, category, tag and accessibility read tools, plus validated create/update tools that produce drafts, with per-admin revocable, scoped, expiring tokens. Never: deletes, super-admin changes, role or permission edits, impersonation, approvals, direct publication, personal data, consents, privacy requests, backup downloads, settings secrets, transcripts or arbitrary actions. Even a super-admin token can't bypass the allowlist. Tools call application actions and policies with an explicit actor; inputs are sanitized; each call is rate-limited and logged by tool, subject, outcome and request ID, without the payload. New resources and actions are denied by default.

**System management.** Jobs monitor, backups, health, webhooks, mail log, activity and audits are admin-only native plugin surfaces with explicit Shield permissions. Backups hold sensitive data: encrypted, private, segregated key access, least-privilege download, tested restores, bounded retention. Watchdog stays read-only until its security review; automatic quarantine, external signature updates and lockdown stay off until explicitly approved. Facehash avatars derive from a non-identifying seed, not the email. The environment indicator marks non-production without exposing secrets.

**Accessibility acceptance.** WCAG 2.2 AA for panels and PWA: labelled inputs, keyboard navigation, focus trapping and return on slide-overs, visible focus, meaningful headings, text state indicators, sufficient contrast, errors described in text, map coordinates editable without dragging, alt text, reduced-motion support. Test long translations, mobile layout and screen readers; don't rely on package defaults. Venue accessibility data stays separate from encrypted traveler needs.

## 16. Resource implementation matrix

Column toggles and relation managers stay inside permission boundaries. Stats are scoped; expensive aggregates may be batched. Date-range, category, state and destination filters wherever they apply.

| Resource | Groups / filters | Three stats / key relations |
| --- | --- | --- |
| Businesses (admin) | Status, destination, category | Total, pending, approved / owner, all catalog types, media, approvals, notes |
| Places | Destination, category, state, business (admin) | Total, published, pending / experiences, offers, events, media, accessibility, approvals |
| Experiences | Destination, category, state, availability | Total, published, pending / place, offers, media, accessibility, approvals |
| Offers | State, destination, dates, currency | Total, active, pending / target, media, approvals |
| Events | State, destination, category, date | Total, upcoming, pending / venue, occurrences, offers, media, accessibility, approvals |
| Categories / tags | Parent or type, active | Total, active, usage / children, usage records |
| Accessibility features | Group, active | Total, active, verification coverage / linked entities |
| Approvals | Kind, state, submission age | Pending, reviewed, overdue / subject and payload diff |
| Media | Collection, status, owner (admin) | Total, processing, storage used / owner, subject, approval |
| Users / visitors | Type, status, locale, age | Totals, active, expiring / limited owner metadata, account actions |
| Trips (account) | Status, destination, dates, shared | Total, upcoming, shared / days, items, own conversations, share link |
| Saved items | Target type, destination, age | Total, available, unavailable / target preview |
| Conversations | Linked trip, retention, locale | Total, kept, expiring / own messages only; admin sees metadata |
| Widgets / embeddings | Status, provider, model, locale | Active, coverage, failed or stale / aggregate usage, job status |
| Privacy requests | Type, status, due date | Open, due soon, completed / workflow events |

The business panel has its own Business profile (no create or delete; edits go through approval), scoped Places, Experiences, Offers, Events and Media, and owner-scoped My submissions. The account panel manages trip days and items through relation managers, saved items, share links and its own profile; export and delete are dedicated authenticated actions. System resources show available safe metrics rather than forcing meaningless groups or columns.

## 17. Dependency manifest

Status: **V** = Filament 5 / Laravel 13 support found in public package docs (29 Nov 2026); **T** = selected, needs a clean Composer resolution and tests; **H** = on hold pending verification or security review. V doesn't prove the whole stack resolves. Pin tested stable versions in composer.lock, install incrementally, never force compatibility with a dev branch.

| Package | Purpose | Status |
| --- | --- | --- |
| laravel/framework ^13, filament/filament ^5 | Runtime and panels | V |
| laravel/ai | Agents, tools, embeddings | V |
| bezhansalleh/filament-shield, spatie/laravel-permission | Authorization | V / T |
| filament/spatie-laravel-media-library-plugin, spatie/laravel-medialibrary | Media | T |
| filament/spatie-laravel-settings-plugin, spatie/laravel-settings | Settings | T |
| filament/spatie-laravel-tags-plugin, spatie/laravel-tags | Taxonomy | T |
| spatie/laravel-translatable, abdulmajeed-jamaan/filament-translatable-tabs | Translation | T / V |
| spatie/laravel-model-states, spatie/laravel-sluggable, spatie/opening-hours | Lifecycle, slugs, schedules | T |
| spatie/laravel-activitylog, pxlrbt/filament-activity-log | Business events | T |
| owen-it/laravel-auditing, tapp/filament-auditing | Field history | T |
| spatie/laravel-responsecache, mike-bronner/laravel-model-caching | Caching (test invalidation) | T |
| spatie/laravel-sitemap | Future public sitemap | T |
| brick/money | Money handling | T |
| danihidayatx/image-optimizer | WebP uploads | V (v2.2.5) |
| platformcommunity/flysystem-bunnycdn | Bunny storage | T (validate private zone and promotion) |
| league/flysystem-aws-s3-v3 | Only if another S3 disk is needed | T |
| interaction-design-foundation/laravel-geoip | Local GeoIP | V (v4.3.0) |
| eduardoribeirodev/filament-leaflet | Map fields | T |
| guava/filament-mcp, laravel/mcp | Admin MCP | V (v1.0.0) |
| shuvroroy/filament-spatie-laravel-backup | Backups | V (v4.2.1) |
| shuvroroy/filament-spatie-laravel-health | Health checks | V (v3.3.3) |
| croustibat/filament-jobs-monitor | Jobs monitor | T |
| marjose123/filament-webhook-server | Outgoing webhooks | T (verify signing, SSRF) |
| happenv-com/filament-comments | Admin notes | V (v2.1.0; low adoption, review source) |
| dutchcodingcompany/filament-socialite | Google sign-in | T |
| marcelweidum/filament-passkeys | Passkeys | T |
| l3aro/filament-turnstile | Turnstile | T |
| wallacemartinss/filament-security | Disposable emails, honeypot | T (no IP persistence) |
| jeffersongoncalves/filament-cookie-consent | Consent UI | T |
| jeffersongoncalves/filament-gtm, jeffersongoncalves/filament-umami | Analytics | T (consent-gated) |
| saade/filament-facehash | Avatars | V (v1.0.0) |
| mkwebdesign/filament-watchdog-v5 | Security monitoring | V (1.0.0) + review gate |
| Mail log, passwordless login, auth log, impersonation, environment indicator, PWA | Queued features | T/H until exact packages are chosen |

parallax/filament-comments is replaced by happenv-com and must not be installed alongside it.

**Acceptance gates.** Resolve with PHP 8.4 and target constraints in a disposable project; check `composer why-not` and `composer audit`; review maintainer, license, transitive dependencies, migrations and sensitive actions. Test on real PostgreSQL and Redis, not SQLite. Never run third-party installer scripts blindly. Reject abandoned or unsafe packages; a native replacement that changes a decision needs approval. Enable analytics, auth and security plugins one at a time behind feature flags.

## 18. Build sequence and acceptance tests

| Stage | Deliverables and gate |
| --- | --- |
| 0. Foundation | Lockfile for PHP/Laravel/Filament; PostgreSQL with PostGIS, pgvector, unaccent; Redis; CI, environments, seeders; package compatibility verified |
| 1. Identity | Users, Shield policies, panel providers, base resources, registration, business admission; direct-route and cross-panel isolation tested |
| 2. Catalog | Categories, tags, destination enum, accessibility, businesses, content, occurrences, translation and map fields; shared builders; list/view resources |
| 3. Moderation and media | approval\_requests, private staging, WebP, Bunny, diff review, audits and events; publish, reject and concurrent-update tests |
| 4. Travel and privacy | Guests, trips, days, items, sharing, saved items, profiles, encrypted needs, need stats, conversations, consents, privacy requests; owner policies, export, deletion, retention jobs |
| 5. AI readiness | Widgets, published projection, full-text and dual embeddings, question aggregation, MCP allowlist; provider switching verified; no private or pending retrieval |
| 6. Operations and PWA | Caching, workers, outbox, webhooks, notifications, settings, backups, health, jobs, PWA page with offline trips; deployment and restore rehearsals |
| 7. Phase 1 release | Functional, authorization, accessibility, privacy and dependency review; seeded admin; documentation and runbook |

**Required automated tests**

- Business A can't view, edit, delete, attach or export Business B's records: guessed IDs, relation managers, bulk actions, Livewire requests, media endpoints. Traveler A can't reach Traveler B or guest data. Type or role drift can't grant panel access. The super-admin flag isn't writable through UI, API or MCP.
- Drafts and pending edits never leak through catalog, cache, media, full-text, embeddings, sitemap, share pages, MCP or webhooks. A rejected change keeps the old live version and URL. Competing approvals and stale jobs can't overwrite newer versions. Suspension removes public eligibility immediately.
- Guest claims are single-use and idempotent; owner XOR always holds; a linked trip has the same owner. Privacy erasure deletes all child rows, invalidates sessions and caches, and anonymizes logs. Sensitive data never reaches persisted prompts, indexes, analytics, webhooks, debug output or backups beyond policy.
- Share links: revoked or expired tokens return 404 immediately; share pages never show notes, conversations, owner identity or (unless enabled) budget; tokens are stored only as hashes.
- Encrypted needs: written only with active consent, nulled on withdrawal, absent from admin views, exports, audits and embeddings; need stats contain no person reference and hide buckets under 10.
- Currency normalization, IANA timezones and DST, occurrences, PostGIS distances, translation fallback, safe Markdown and upload attacks. Dual-provider fallback and version-specific index search. Providers and webhooks mocked; real DB constraints tested. Cache isolation and offline cache purge on owner switch.
- Manual: keyboard, screen reader, contrast, mobile, localized forms; backup restore, worker restart, expired tokens, failover. Release only when critical tests and the package audit pass.

## 19. Decision traceability and references

| Decisions | Where they land |
| --- | --- |
| 1–4 | One identity table, user type, Shield and policies, CLI super admin, same-domain panels |
| 5–8 | Boolean super admin, base role sync, businesses table, abstract resource scoping |
| 9–12 | Thin resources with shared schemas, approval registration, PostgreSQL, bigint + public ULID |
| 13–15 | es/en/fr content, translatable tabs, per-model categories, admin tag dictionary |
| 16–19 | Four content types, public places, fixed destinations, non-disruptive moderation |
| 20–23 | Staged edits (now inside approval\_requests), regional locales, Markdown, split audit and activity |
| 24–27 | Panel auth rules, caching, Bunny native adapter, strict moderated fields |
| 28–31 | Trips/days/items with sharing and trip\_destinations, optional profiles and tags, MXN/USD/EUR minor units, polymorphic embeddings |
| 32–35 | Claimable guests, admin widgets, encrypted opt-in needs with anonymous totals, privacy lifecycle |
| 36–39 | Custom conversations, admin MCP, opening hours and occurrences, admin notes |
| 40–43 | Fixed WebP collections, one PWA with default offline trips, deletion lifecycle, notifications, webhooks and outbox |
| 44–47 | Redis, PostgreSQL full-text + pgvector, settings vs secrets, OpenAI/Gemini |
| 48–51 | Dual embeddings, single approval\_requests table, accessibility catalog and pivot, slide-over forms |

**Open validations.** Watchdog v5 security controls and retention; exact packages for mail log, passwordless login, auth log, impersonation, environment indicator and PWA; full lockfile resolution; Bunny adapter and region availability; model-cache compatibility; provider embedding models and dimensions; GeoLite2 licensing and refresh; legal retention and transfer review. No Composer install or deployment has been performed.

**References.** [Laravel AI SDK](https://laravel.com/docs/13.x/ai-sdk) · [Filament 5 docs](https://filamentphp.com/docs/5.x) · [Filament Shield](https://filamentphp.com/plugins/bezhansalleh-shield) · [filament-translatable-tabs](https://packagist.org/packages/abdulmajeed-jamaan/filament-translatable-tabs) · [guava/filament-mcp](https://packagist.org/packages/guava/filament-mcp) · [backup plugin](https://packagist.org/packages/shuvroroy/filament-spatie-laravel-backup) · [health plugin](https://packagist.org/packages/shuvroroy/filament-spatie-laravel-health) · [image-optimizer](https://packagist.org/packages/danihidayatx/image-optimizer) · [happenv-com/filament-comments](https://packagist.org/packages/happenv-com/filament-comments) · [laravel-geoip](https://packagist.org/packages/interaction-design-foundation/laravel-geoip) · [filament-facehash](https://packagist.org/packages/saade/filament-facehash) · [filament-watchdog-v5](https://packagist.org/packages/mkwebdesign/filament-watchdog-v5)

Phase 2 can add the public chatbot, itinerary UI, external embeds, routing and API without changing identity, ownership, moderation or public data contracts. Changing those foundations requires an explicit architecture revision.
