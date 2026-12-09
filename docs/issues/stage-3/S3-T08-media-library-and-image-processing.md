# S3-T08 — Media library and image processing

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S3-T08 |
| Title | Media library and image processing |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-3/S3-T08-media-library-and-image-processing.md` |
| Stage or milestone | Stage 3 — [Moderation and media](../../plans/stage-3-moderation-and-media.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (Media library: list and view of metadata, retire). Business (own-media resource prepared, with upload and serving kept unavailable until S3-T09 safeguards exist). Account: none in this issue — the traveler `avatar` collection is registered, but traveler avatar UI belongs to S4-T07 |
| Affected application areas and layers | Package acceptance (media library, Filament media plugin, image optimizer); the custom Media model and its extension migration; collection registration on Business, Place, Experience, Event, Offer and User; the `AttachMedia` action; a backend processing service and queued conversion jobs on the `media` queue; the Media settings class fields (OQ-44b-MED); Admin and Business media resources |

## Objective and context

- **Desired outcome:** the media library is installed and accepted with a custom Media model carrying the application-owned columns; uploads are validated (MIME **and** decode, pixel and size limits from the approved Media settings, no HTML or SVG) and stored privately with `status=staged` and a server-derived owner; a backend processing service — not only the Filament upload field — converts accepted rasters into WebP originals at quality 85 with a 2560 px longest edge, strips EXIF/GPS, normalizes orientation, generates the `thumb` 400, `card` 800, `hero` 1600 and `og` 1200×630 WebP conversions on the `media` queue and marks verified media `ready`. Nothing in this issue exposes an upload or serving path that depends on S3-T09's private-storage safeguards (A-03), and no media becomes public.
- **Relevant existing architecture:** [media-and-storage.md](../../architecture/media-and-storage.md) — [§4.1 media record](../../architecture/media-and-storage.md#41-media-record), [§4.2 collections](../../architecture/media-and-storage.md#42-collections), [§4.3 upload validation and processing](../../architecture/media-and-storage.md#43-upload-validation-and-processing), [§4.5 avatars](../../architecture/media-and-storage.md#45-avatars), [§6 ownership](../../architecture/media-and-storage.md#6-ownership-and-authorization), [§7 workflow](../../architecture/media-and-storage.md#7-workflow); [data-model.md — media](../../architecture/data-model.md#media); [filament-panels-and-resources.md §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel), [§9.2](../../architecture/filament-panels-and-resources.md#92-business-panel); [infrastructure-and-integrations.md §6](../../architecture/infrastructure-and-integrations.md#6-persistent-settings); [moderation-and-publication.md §6](../../architecture/moderation-and-publication.md#6-ownership-and-action-sequencing).
- **Source authority:** [SPEC][spec] L120 (media access by actor), L190 (custom Media model and columns), L192–198 (collections), L200 (WebP originals, EXIF/GPS stripping, MIME/decode validation, no HTML/SVG, conversions, alt text before publication), L293 (`media` queue), L347 and L357 (packages), L402 (upload attacks).
- **Behaviour that must be preserved:** business never chooses a disk or path and never browses other owners' media; deletion is blocked while live data references a file; localized cover alt text is a **publication** prerequisite, not an upload or submission requirement; staged media never touches a public collection or path; avatars are never placed in public paths without the approved OQ-13 rule.
- **Applicable approved decisions:** P-D22 / A-03 (no exposure of upload or serving paths before S3-T09 safeguards), P-D23 / A-04 (strict media-publication boundary), P-D18 / P-D24 / A-05 (settings fields introduced by their first consumer), AD40 (offer banner, user avatar, `credit`, conversion sizes).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S0-T04](../stage-0/S0-T04-redis-separation-and-queue-topology.md), [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md), [S1-T17](../stage-1/S1-T17-business-and-category-foundation.md), [S1-T18](../stage-1/S1-T18-approval-request-schema-and-signup-contract.md), [S2-T07](../stage-2/S2-T07-business-profiles.md), [S2-T08](../stage-2/S2-T08-places.md), [S2-T09](../stage-2/S2-T09-experiences.md), [S2-T10](../stage-2/S2-T10-events-and-occurrences.md), [S2-T11](../stage-2/S2-T11-offers.md) |
| Own stage entry | STAGE-3-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S3-T05](S3-T05-content-submission-and-first-publication.md), [S3-T09](S3-T09-storage-staging-promotion-and-cdn-purge.md), [S4-T07](../stage-4/S4-T07-traveler-profiles-and-sensitive-preferences.md), [S5-T01](../stage-5/S5-T01-widgets-and-widget-associations.md), [S6-T01](../stage-6/S6-T01-settings-cluster.md) |
| Direct Class B decisions | OQ-13, OQ-44b-MED, OQ-55a |
| Resolution points | OQ-13: "Storage and moderation: Ready: S3-T08 (first affected). Generated-avatar precedence is an **outcome** of the S6-T12 evaluation (which it does not block) and gates only S6-T19, if activated" — this issue needs the **storage and moderation** component only. OQ-44b-MED: "Ready: S3-T08". OQ-55a: "Before **any** affected table-owning issue becomes Ready" (here `media.public_id`) |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-01 and VER-02 (package resolution and upstream migration review), VER-08 (WebP output and EXIF/GPS stripping), VER-11 (manual accessibility of the media resources) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks; image test fixtures that contain EXIF/GPS metadata and malformed files |
| Prerequisite changes present in the authorized base | S0-T04 (`media` queue), S1-T15 (settings infrastructure), S1-T17 (businesses), S1-T18 (`approval_requests` for the `approval_request_id` FK), S2-T07…S2-T11 (owning models) accepted and integrated; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-13 | Own avatar only; generated avatars from a non-identifying seed, never the email | Avatar **storage and moderation** rules for the `avatar` collection | The recorded decision; tests showing the decided storage location and moderation path | The `avatar` collection may be registered but no avatar upload or serving path is exposed; generated-avatar precedence is not addressed here |
| OQ-44b-MED | Oversized pixel counts rejected | The Media settings fields (including the pixel-count limit and maximum file size) and their approved values | The recorded field list and values; tests at and over each limit | The Media settings class is not given invented fields or defaults; upload validation cannot be accepted until the limits are approved |
| OQ-55a | Unique, immutable public ULID on externally addressable records | Physical representation of `media.public_id` | Decision reference; migration review | The extension migration is not written before the decision |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Acceptance of `spatie/laravel-medialibrary`, `filament/spatie-laravel-media-library-plugin` and `danihidayatx/image-optimizer` under the acceptance procedure, with upstream migration review against the dictionary.
  - The custom Media model and the extension migration for the application-owned columns, constraints and indexes in the dictionary.
  - Collection registration with exact names and limits for Business, Place, Experience, Event, Offer and User.
  - `AttachMedia`: authorize the owner, derive `business_id` server-side, validate, store privately on a private disk, `status=staged`.
  - The backend processing service and queued conversion jobs; verification; `staged` → `ready`.
  - The Media settings class with the fields approved under OQ-44b-MED.
  - Admin Media library (list and view of metadata; retire media no longer referenced) and the Business own-media resource, with upload and file serving disabled until S3-T09 enables them.
  - Deletion blocking while live data references a file.
- **Explicitly excluded:**
  - Native Bunny storage, private and public zones, staging-to-public promotion, versioned public paths, CDN purge and private serving to reviewers (S3-T09).
  - Association of media with approval requests and their payloads (S3-T10; OQ-52) and the approval-time publication checks (S3-T05, S3-T06).
  - Widget `logo` and `cover` collections (S5-T01).
  - Traveler avatar UI (S4-T07); generated avatars (S6-T12 evaluation, S6-T19 if activated).
  - The Admin Settings cluster (S6-T01); orphan cleanup scheduling (S6-T04).
- **Preserved behaviour:** Stage 2 catalog resources remain draft-only; no content becomes public.
- **Expected deliverables:** accepted packages, migration, model, collections, `AttachMedia`, processing service and jobs, Media settings fields, Admin and Business media resources (exposure-limited), tests.
- **Authorized documentation changes:** to be fixed by the scope freeze; expected: register entries for the three packages and the recorded OQ-44b-MED fields.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | The media library, its Filament plugin and the image optimizer are accepted under the acceptance procedure; upstream migrations are reviewed against the dictionary before use | [SPEC][spec] L347, L357; [DEP §6](../../development/dependencies-and-compatibility.md#6-acceptance-procedure); VER-01, VER-02 |
| FR-02 | A custom Media model carries the application-owned columns, constraints and indexes of the dictionary, including the `status` CHECK (`staged`/`ready`/`published`/`retired`), unique `public_id`, and FKs to businesses, users and approval requests | [SPEC][spec] L190; [data-model.md — media](../../architecture/data-model.md#media) |
| FR-03 | Collections are registered with exactly the source names and limits: Business `logo`, `cover` (single) and `gallery` (max 20); Place, Experience, Event `cover` (single) and `gallery` (max 30); Offer `banner` (single); User `avatar` (single) | [SPEC][spec] L192–198 |
| FR-04 | `business_id` is derived server-side from the authorized subject (null for admin-managed public entities); a client-supplied owner, disk or path is ignored or rejected | [SPEC][spec] L190; [MED §4.1](../../architecture/media-and-storage.md#41-media-record) |
| FR-05 | Uploads are validated by MIME type **and** by decoding the image; HTML and SVG are rejected; pixel counts and file sizes above the approved Media settings limits are rejected | [SPEC][spec] L200, L402; OQ-44b-MED |
| FR-06 | Accepted uploads are stored only on private storage with `status=staged`; no upload is written to a public path or public collection | [MED §7](../../architecture/media-and-storage.md#7-workflow); A-04 |
| FR-07 | A backend processing service (independent of the Filament upload field) produces a WebP original at quality 85 with the longest edge at most 2560 px, strips EXIF and GPS metadata and normalizes orientation | [SPEC][spec] L200; VER-08 |
| FR-08 | Conversions `thumb` (400 px), `card` (800 px), `hero` (1600 px) and `og` (1200×630 crop) are generated as WebP on the `media` queue, outside any domain transaction | [SPEC][spec] L200, L293; [MED §4.3](../../architecture/media-and-storage.md#43-upload-validation-and-processing) |
| FR-09 | Media becomes `ready` only after processing and verification succeed; a processing or verification failure leaves it not ready, recorded and retryable, and never `ready` | [MED §8](../../architecture/media-and-storage.md#8-failure-and-concurrency) |
| FR-10 | Processing jobs are idempotent and version-aware: a retried or stale job cannot overwrite a newer upload's result | [MOD §7](../../architecture/moderation-and-publication.md#7-failure-and-concurrency-boundaries) |
| FR-11 | `alt_text` is stored as translated text satisfying the NOT NULL dictionary rule without requiring localized cover alt text at upload or submission; the representation of incomplete alt text is recorded at intake within those two constraints | [data-model.md — media](../../architecture/data-model.md#media); [SPEC][spec] L200 |
| FR-12 | The Media settings class contains exactly the fields approved under OQ-44b-MED, with their approved values; no field or default is invented | [INF §6](../../architecture/infrastructure-and-integrations.md#6-persistent-settings); OQ-44b-MED |
| FR-13 | Admins see all authorized media metadata in the Admin Media library and may retire media not referenced by live data; businesses see only their own media; no endpoint returns another owner's media | [SPEC][spec] L120, L397; [FIL §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel) |
| FR-14 | Until S3-T09 is integrated, no Business upload action and no file-serving route (public or private) is exposed; the Admin library shows metadata without serving file content | A-03; [MOD §6](../../architecture/moderation-and-publication.md#6-ownership-and-action-sequencing) |
| FR-15 | Deleting or retiring a media record referenced by live data is refused | [MED §5.3](../../architecture/media-and-storage.md#53-deletion) |
| FR-16 | The `avatar` collection follows the OQ-13 storage and moderation decision and is never placed in a public path without that approved rule | OQ-13; [MED §4.5](../../architecture/media-and-storage.md#45-avatars) |
| FR-17 | The Admin Media library provides groups and filters for collection, status and owner, the three scoped stats (total, processing, storage used) from authorized aggregates, and the owner, subject and approval relations; stats and relations never include media outside the viewer's permission scope | [SPEC][spec] L101, L316, L328; [FIL §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Package-owned:** the media library's `media` table (upstream columns named by SPEC; exact types upstream — VER-02).
- **Created here (additive extension):** `business_id`, `public_id` (OQ-55a), `status`, `alt_text`, `caption`, `credit`, `ai_description`, `uploaded_by`, `checksum`, `approval_request_id`, with the dictionary's indexes `(business_id, status)`, `(model_type, model_id, collection_name)` and unique `public_id`.
- **Consumed:** `businesses` (S1-T17), `users` (S1-T01), `approval_requests` (S1-T18), owning catalog tables (S2-T07…S2-T11), settings tables (S1-T15).
- **Deferred:** widget collections (S5-T01). The use of `approval_request_id` for payload-less requests is OQ-52 (S3-T09/S3-T10), not here.

### Models and casts

Custom Media model with translated casts for `alt_text`, `caption`, `ai_description`; `status` as a backed enum mirroring the CHECK; morph allowlist Business, Place, Experience, Event, Offer, User (Widget added by S5-T01).

### Relationships

Media → owner subject (morph), business, uploader, approval request. Owning models declare their collections.

### Constraints and indexes

As in the dictionary; `status` CHECK; FKs with supporting indexes; deletion guard against live references enforced in the domain service.

### Services and actions

- `AttachMedia`: actor is the authorized owner (admin, or business user for own records, or traveler for own avatar once OQ-13 allows); authorization by policy and BusinessContext; validation per FR-05; transaction: record creation only; the private file write and processing happen outside the domain transaction; failure leaves no record or a `staged` record that cleanup can find.
- Processing service and jobs: queue `media`; idempotent per media record and upload version; failure keeps media not ready (FR-09, FR-10).
- Retire action (admin): refused for media referenced by live data (FR-15).

### Authorization and ownership

Policies: admin all authorized media; business own media only (BusinessContext); traveler own avatar only. No disk or path parameter is accepted from clients. Media endpoints are part of Business A/B isolation tests.

### Filament resources and UI behaviour

- Admin / Media library: groups, filters (collection, status, owner), stats (total, processing, storage used), relations (owner, subject, approval); actions view and retire; no public serving.
- Business / own media: collection and status filters; no owner filter; upload action and previews disabled until S3-T09.
- Exact component APIs follow the installed Filament version, verified at intake.

### Events and jobs

Queued conversion and verification jobs on `media`. No outbox event is produced; CDN purge is S3-T09's.

### External integrations

None: storage is the local private disk mirroring the production boundary; Bunny is S3-T09's.

### Cache and consistency

No caching of media metadata in shared caches.

### Privacy and security

Upload-attack protection (MIME and decode, no HTML/SVG, pixel and size limits); EXIF/GPS stripping prevents location leakage; no personal data in media metadata (L258); no traveler data in public paths; avatars private until OQ-13.

### Accessibility

Media resources: labelled fields, alt-text inputs per locale, keyboard operation, text status indicators (VER-11).

### Localization and formatting

`alt_text`, `caption` and `ai_description` are translated (es/en/fr); cover alt text completeness is checked at publication (S3-T05), not here.

## Ordered implementation tasks

1. Confirm prerequisites integrated and OQ-13 (storage/moderation), OQ-44b-MED and OQ-55a decided.
2. Accept the three packages and review upstream migrations (FR-01).
3. Add the extension migration and custom Media model (FR-02, FR-11).
4. Register collections (FR-03, FR-16).
5. Implement `AttachMedia` with server-derived ownership, validation and private staging (FR-04…FR-06).
6. Implement the processing service and conversion jobs with verification and idempotency (FR-07…FR-10).
7. Add the Media settings fields (FR-12).
8. Build the Admin Media library and the exposure-limited Business own-media resource; deletion and retire guards (FR-13…FR-15).
9. Run focused and broader tests, manual accessibility checks, and record evidence.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The three packages resolve and pass the acceptance procedure; upstream `media` migration columns match the dictionary or differences are recorded | Dependency acceptance; migration review | Resolution and audit output; migration review record | FR-01; VER-01, VER-02 |
| AC-02 | The extension migration creates the dictionary columns, `status` CHECK, unique `public_id` and indexes; inserting an invalid status or duplicate `public_id` fails | Automated (PHP 8.3, SQLite in-memory): constraint test (PostgreSQL-only parts skip on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and inspect the definitions (`\d+`, `pg_constraint`, `pg_indexes`); inside a transaction that is rolled back, insert the duplicate rows the criterion describes; inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; expected: every column, nullability, default, CHECK, FK and index matches data-model.md (and each application-owned identity column matches the OQ-55h decision record where the criterion names it); the second row fails with a unique violation (SQLSTATE 23505) naming the expected constraint; each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; evidence: redacted schema listing, redacted psql transcript with the error, redacted psql transcript | Test output; schema listing; operator-recorded redacted schema listing, redacted psql transcript with the error, redacted psql transcript | FR-02 |
| AC-03 | Attaching a second item to a single collection follows the behaviour recorded at intake (replace or refuse; a replaced published item stays governed by approval through S3-T06 and S3-T09), a 21st Business gallery item and a 31st Place gallery item are refused, and an unknown collection name is rejected | Feature tests | Test output | FR-03 |
| AC-04 | A Business B user cannot attach media to Business A's records, list, view or retire Business A's media through guessed IDs, direct routes, Livewire requests or bulk actions; a forged `business_id`, disk or path in the request has no effect | Feature and Filament tests | Test output | FR-04, FR-13 |
| AC-05 | An HTML file renamed as an image, an SVG, a truncated or undecodable image, and an image above the approved pixel or size limit are each rejected with no stored file | Feature tests with malicious fixtures | Test output; storage listing | FR-05; L402 |
| AC-06 | An accepted upload is stored only on private storage with `status=staged`; no public path exists for it | Integration test inspecting storage | Storage listing; record state | FR-06 |
| AC-07 | Processing a JPEG with EXIF and GPS metadata yields a WebP original at quality 85 with longest edge ≤ 2560 px, correct orientation and no EXIF/GPS data, and WebP `thumb`, `card`, `hero` and `og` conversions at their sizes | Integration tests with metadata-bearing fixtures | Output format, dimensions and metadata dump | FR-07, FR-08; VER-08 |
| AC-08 | Conversions run on the `media` queue after the upload transaction commits; no conversion runs inside it | Automated (PHP 8.3, SQLite in-memory): job and architecture tests. Manual (Redis), operator, isolated verification environment after cherry-pick: run the flow on the verification environment with the Redis queue and a supervised worker; expected: jobs are dispatched only after commit, run on the stated queue, and are retried or recorded as failed as the criterion states; evidence: worker log and queue and failed-job listings | Test output; operator-recorded worker log and queue and failed-job listings | FR-08 |
| AC-09 | A forced processing failure leaves the media not `ready`, records the failure, and a retry succeeds without duplicating conversions; a stale job for a replaced upload does not overwrite the newer result | Job tests | Test output | FR-09, FR-10 |
| AC-10 | An upload without cover alt text is accepted (alt text is not an upload requirement) and the stored value satisfies NOT NULL | Feature test | Test output | FR-11 |
| AC-11 | The Media settings class exposes exactly the approved OQ-44b-MED fields; validation uses their values (boundary at and over each limit) | Settings and feature tests | Field list; test output | FR-12, FR-05 |
| AC-12 | Retiring or deleting media referenced by a live record is refused; unreferenced media can be retired by an admin | Feature tests | Test output | FR-13, FR-15 |
| AC-13 | Before S3-T09 is integrated, no Business upload action and no route serving file content exists; route listing and resource inspection confirm it | Route listing; Filament tests | Route list; test output | FR-14; A-03 |
| AC-14 | Avatar storage follows the decided OQ-13 rule and no avatar is reachable by a public path | Feature test | Test output | FR-16 |
| AC-15 | Media resources pass manual keyboard, screen-reader, label and status-indicator checks | Manual accessibility verification | Per-surface checklist | FR-13; VER-11 |
| AC-16 | The Admin Media list offers collection, status and owner groups or filters; its three stats show total, processing and storage used for the authorized scope; a media record's view shows its owner, subject and approval; an admin without the media permission, a business user and a traveler are denied the list, stats and relations | Automated (PHP 8.3, SQLite in-memory): Filament and Livewire tests with fixture media in each status | Test output | FR-17 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Validation rules and collection limits (AC-03, AC-05) |
| Architecture tests | yes | No conversion or file I/O inside domain transactions; resources call actions (AC-08) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Ownership, validation, alt-text and exposure rules (AC-03…AC-06, AC-10…AC-14) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Extension constraints, FKs and indexes on real PostgreSQL by the operator (AC-02, AC-12) |
| Manual Redis verification (operator, after cherry-pick) | yes | `media` queue processing, retries and stale-job protection on real Redis by the operator (AC-08, AC-09). Automated tests use the in-process drivers, with failing fakes for fail-closed paths |
| Filament / Livewire | yes | Media resources' scoping, actions, Livewire requests and bulk actions (AC-04, AC-13) |
| Concurrency | yes | Duplicate and stale processing jobs (AC-09). Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | no | No external service; the local private disk is real storage for these tests |
| Authorized sandbox | no | Bunny is S3-T09's |
| Other manual verification | yes | Accessibility checks (AC-15) |
| Accessibility | yes | VER-11 on Admin and Business media resources (AC-15) |
| Dependency acceptance | yes | Three packages (AC-01; VER-01, VER-02) |
| Filament Blueprint | required | Substantive Admin and Business media resources and actions; if it cannot run, the P-D25 explicitly approved alternative is required before acceptance. Large UI work under P-D49: a separate read-only Blueprint prompt |
| Security audit | required | High-risk ownership and upload boundary: audit Admin / Media and Business own-media resources, `AttachMedia`, upload validation and media endpoints for cross-business access and exposure before S3-T09. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-13 | B | Storage and moderation: Ready: S3-T08 (first affected); generated-avatar precedence is an S6-T12 outcome | Avatar collection private; no generated avatars |
| OQ-44b-MED | B | Ready: S3-T08 | No invented limits or defaults |
| OQ-55a | B | Before any affected table-owning issue becomes Ready | Migration waits for the decision |
| OQ-55h (related, not a direct blocker) | B | Before the first affected schema-owning issue becomes Ready | `media` is a package-owned table with application columns; the application-owned identity-generation answer applies only as far as actual package verification (VER-02) permits, and no representation is imposed on the upstream migration |
| OQ-14b (related; owned by S3-T09) | B | Ready: S3-T09 (first affected) | No promotion or public serving here |
| OQ-52 (related) | B | Ready: S1-T18 where schema-dependent; otherwise S3-T03 (first affected) | No association use invented for payload-less requests |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; this specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Package `media` migration, then the extension migration; both after `approval_requests` and the owning catalog tables |
| Additive changes | New table and additive columns |
| Backfills | Not applicable — no existing media |
| Data integrity | `status` CHECK and unique `public_id` from creation |
| Environment and configuration | Private local disk configuration; Media settings values seeded only as approved |
| Cache and configuration refresh | Configuration cache refreshed after disk and settings changes |
| Workers and scheduler | `media` queue workers restarted to load the processing code |
| External side-effect recovery | Failed conversions are retried by the queue; records stay not ready until success |
| Safe rollback boundary | Disabling processing keeps media staged and private; dropping columns or the table is not a safe rollback once media exists |
| Manual operational verification | After deployment, process a metadata-bearing fixture in the authorized environment and confirm WebP output without EXIF/GPS and no public path |

## Verification evidence

Filled in only when a task authorizes it, with executed results. Allowed outcomes: **Not run**, **Passed**, **Failed**, **Unverified**, **Accepted limitation**. An agent reports a manual part as **manual (PostgreSQL)** or **manual (Redis)** — neither an automated pass nor an automated failure — and the operator later records Passed or Failed for it.

| Criterion | Command or manual procedure | Outcome | Result detail | Evidence reference | Remaining limitation | Limitation decision |
| --- | --- | --- | --- | --- | --- | --- |
| AC-01 | Method stated in AC-01 | Not run | — | — | Not yet implemented | Not applicable |
| AC-02 | Method stated in AC-02 | Not run | — | — | Not yet implemented | Not applicable |
| AC-03 | Method stated in AC-03 | Not run | — | — | Not yet implemented | Not applicable |
| AC-04 | Method stated in AC-04 | Not run | — | — | Not yet implemented | Not applicable |
| AC-05 | Method stated in AC-05 | Not run | — | — | Not yet implemented | Not applicable |
| AC-06 | Method stated in AC-06 | Not run | — | — | Not yet implemented | Not applicable |
| AC-07 | Method stated in AC-07 | Not run | — | — | Not yet implemented | Not applicable |
| AC-08 | Method stated in AC-08 | Not run | — | — | Not yet implemented | Not applicable |
| AC-09 | Method stated in AC-09 | Not run | — | — | Not yet implemented | Not applicable |
| AC-10 | Method stated in AC-10 | Not run | — | — | Not yet implemented | Not applicable |
| AC-11 | Method stated in AC-11 | Not run | — | — | Not yet implemented | Not applicable |
| AC-12 | Method stated in AC-12 | Not run | — | — | Not yet implemented | Not applicable |
| AC-13 | Method stated in AC-13 | Not run | — | — | Not yet implemented | Not applicable |
| AC-14 | Method stated in AC-14 | Not run | — | — | Not yet implemented | Not applicable |
| AC-15 | Method stated in AC-15 | Not run | — | — | Not yet implemented | Not applicable |
| AC-16 | Method stated in AC-16 | Not run | — | — | Not yet implemented | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [media-and-storage.md](../../architecture/media-and-storage.md); [data-model.md — media](../../architecture/data-model.md#media); [filament-panels-and-resources.md](../../architecture/filament-panels-and-resources.md) |
| Stage plan | [stage-3-moderation-and-media.md](../../plans/stage-3-moderation-and-media.md) |
| Related issues | Prerequisites [S0-T04](../stage-0/S0-T04-redis-separation-and-queue-topology.md), [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md), [S1-T17](../stage-1/S1-T17-business-and-category-foundation.md), [S1-T18](../stage-1/S1-T18-approval-request-schema-and-signup-contract.md), Stage 2 owners; [S3-T09](S3-T09-storage-staging-promotion-and-cdn-purge.md) (storage safeguards and exposure), [S3-T05](S3-T05-content-submission-and-first-publication.md) (publication checks), [S4-T07](../stage-4/S4-T07-traveler-profiles-and-sensitive-preferences.md) (avatars), [S5-T01](../stage-5/S5-T01-widgets-and-widget-associations.md) (widget media), [S6-T01](../stage-6/S6-T01-settings-cluster.md) (settings cluster) |
| Related specifications | [`docs/issues/stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md`](S3-T09-storage-staging-promotion-and-cdn-purge.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | [dependencies-and-compatibility.md](../../development/dependencies-and-compatibility.md) register entries, as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
