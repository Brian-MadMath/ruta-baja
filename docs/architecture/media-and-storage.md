# Media and Storage

> **Status: approved planned architecture.** No media model, disk, Bunny zone or conversion exists. Bunny private-zone behaviour (VER-12) and WebP output with EXIF/GPS stripping (VER-08) are unverified. Nothing here claims that private Bunny storage has been tested.

## 1. Purpose and scope

Owns the contracts for the media library, the custom Media model and its application extensions, collections, upload validation and processing, conversions, alt text and credit, public/private storage separation, staging, approval-bound promotion, compensation and orphan cleanup, CDN invalidation, deletion and owner isolation.

Columns: [data-model.md](data-model.md#media). Approval transaction: [moderation-and-publication.md](moderation-and-publication.md).

## 2. Authority and status

| Contract | Source | Planned issue |
| --- | --- | --- |
| Bunny native adapter | AG 24–27; [SPEC][spec] L34, L202 | S3-T09 |
| Fixed WebP collections | AG 40–43; AD40; L192–200 | S3-T08 |
| Offer banner, User avatar, `credit`, sizes 400/800/1600/og | AD40 (v1.2, L17) | S3-T08 |
| Strict media-publication boundary | **Amendment P-D23 / A-04** | S3-T08, S3-T09, S3-T05 |
| No exposure of upload/serving paths before S3-T09 safeguards | **Amendment A-03** | S3-T08 |

## 3. Components

- spatie/laravel-medialibrary with a **custom Media model**; Filament media-library plugin for upload fields.
- danihidayatx/image-optimizer for WebP uploads (UI-side), with conversion **enforced in a backend service**, not only the Filament upload field ([SPEC][spec] L200).
- platformcommunity/flysystem-bunnycdn native adapter with separate **public** and **private** zones (status T: validate private zone and promotion, L358).
- Local disk in development mirroring the same public/private boundaries (L202).
- league/flysystem-aws-s3-v3 **only if another S3 disk is needed** (L359) — a conditional storage dependency, not an authorized replacement for Bunny (P-D19; OQ-14a).

## 4. Technical contracts

### 4.1 Media record

Application extensions on `media`: `business_id?`, `public_id`, `status` (`staged`/`ready`/`published`/`retired`), `alt_text` tr, `caption` tr?, `credit?`, `ai_description` tr?, `uploaded_by?`, `checksum?`, `approval_request_id?` ([SPEC][spec] L190).

- `business_id` is **derived server-side** (null for admin-managed public entities). A business never browses other owners' media and never picks a disk or path.
- Deletion is blocked while live data references the file.

Status meaning (contract-level): `staged` — uploaded to private storage, not yet processed/verified; `ready` — converted and verified, still private; `published` — promoted to a public key and referenced by approved data; `retired` — no longer referenced by live data, eligible for cleanup subject to the non-disruptive update contract. Exact transition triggers are defined by S3-T08/S3-T09 within OQ-14b.

### 4.2 Collections

**Contract** ([SPEC][spec] L192–198), exact names:

| Model | Collections |
| --- | --- |
| Business | `logo` (single), `cover` (single), `gallery` (max 20) |
| Place, Experience, Event | `cover` (single), `gallery` (max 30) |
| Offer | `banner` (single) |
| User | `avatar` (single) |
| Widget (admin only) | `logo`, `cover` |

### 4.3 Upload validation and processing

**Contract** ([SPEC][spec] L200):

- Accepted raster uploads become **WebP originals**: quality 85, longest edge 2560 px.
- **EXIF/GPS stripped**; orientation normalized.
- MIME **and decode** validated; oversized pixel counts rejected (pixel-count limit and maximum file size are not specified by SPEC — set as Media settings under **OQ-44b-MED**, introduced by S3-T08).
- **No HTML or SVG uploads.**
- Queued WebP conversions (queue `media`):

| Conversion | Size |
| --- | --- |
| `thumb` | 400 px |
| `card` | 800 px |
| `hero` | 1600 px |
| `og` | 1200×630 crop |

- Localized **cover alt text is required before publication**.
- Conversion readiness is checked in the approval transaction (L181).
- Image readiness and localized cover alt text are **publication prerequisites**. SPEC does not make them submission-time requirements, and this architecture does not either.

### 4.4 Attribution, alt text and AI description

`credit` holds attribution; `alt_text` and `caption` are translated; `ai_description` is translated and enters the AI projection only for approved, published media (via S5-T03).

### 4.5 Avatars

`User` has a single `avatar` collection (own avatar only for travelers, L120). Avatar storage, moderation and precedence over generated (Facehash) avatars: **OQ-13**. Generated avatars are conditional (S6-T19, activated only if S6-T12 approves Facehash) and derive from a non-identifying seed, never the email (L310). Avatars are privacy-sensitive media and never placed in public paths without an approved rule (OQ-13).

### 4.6 Widget media

Admin-only `logo` and `cover` for widgets (S5-T01). Widget media uses the same storage boundary and promotion contract (graph edge S3-T09 → S5-T01).

## 5. Storage flow and publication boundary

**Contract** ([SPEC][spec] L202): files are staged privately, converted, verified, then promoted to immutable public keys during approval, with references switched atomically. Failed promotions are compensated; unreferenced objects are garbage-collected. Versioned paths bust caches; unpublishing purges the CDN. Backups stay in private storage. No traveler data in public paths.

### Promotion invariants

**Amendment P-D23 / A-04.** The exact promotion protocol relative to the database transaction is **OQ-14b (unresolved, material)**. No protocol, persistence layer or storage product is selected here. Any protocol chosen must satisfy all of these non-negotiable invariants:

1. **Unapproved media is inaccessible to unauthorized users.**
2. **Direct object URLs cannot bypass the publication boundary.** An unreferenced public key is *not* necessarily private; producing an unreferenced public object is not, by itself, an acceptable promotion protocol.
3. Network uploads, copies and other external operations **do not occur inside the database transaction** (L73).
4. Approved database references change **atomically**.
5. Promotion failures have defined **compensation and recovery** contracts.
6. **Publication eligibility** and **asynchronous CDN invalidation** remain distinct: a record's eligibility is decided by committed data; CDN invalidation follows after commit and may lag without making unapproved content reachable.
7. **Old approved media remains available** while an edit is pending and after that edit is rejected (a pending edit never disturbs live media).
8. **No public eligibility before media safety.** A record never becomes publicly eligible with references to media whose required safety guarantees are unmet (processed, metadata-stripped, decode-validated, verified, and — for covers — localized alt text present). Whatever ordering OQ-14b selects between promotion and the eligibility-granting commit must preserve this.
9. **Concurrency covers shared records.** Locking one approval request does not by itself serialize separate approvals that reference the same subject or the same media records. Concurrency protection must cover the shared subject and media records; its form is part of OQ-14b.

The promotion protocol has four distinct concerns, which a protocol may order differently but must not conflate:

| Concern | Contract |
| --- | --- |
| Publication prerequisites | Conversion readiness, verification and localized cover alt text, checked in the approval transaction (L181, L200) |
| Approved database reference changes | Switched atomically, inside the approval transaction (L202) |
| External processing and promotion | Conversion, verification and object promotion are external operations outside any database transaction; they are recoverable, with defined compensation (L73, L202) |
| CDN invalidation | Follows after commit through outbox consumers; may lag, never widens reachability (L202) |

OQ-14b is not resolved here. No database lock implementation, additional persistence structure, external storage product or promotion algorithm is selected.

Related: OQ-14a (Bunny storage availability/region and conditional S3 adapter) may require a separately approved storage scope amendment and must not silently replace Bunny.

### 5.1 Orphan cleanup

Unreferenced objects are garbage-collected by a scheduled job (S6-T04, "orphan media", L293). Cleanup never removes media still referenced by live data or required by the non-disruptive update contract.

### 5.2 CDN invalidation

Versioned public paths bust caches; unpublishing purges the CDN (L202). Purges are post-commit outbox consumers (S3-T09) and idempotent.

### 5.3 Deletion

- Blocked while live data references the file.
- Private media deletion is part of erasure ([privacy-and-security.md](privacy-and-security.md)).
- Retired media is deleted by cleanup once no contract requires it.

## 6. Ownership and authorization

| Actor | Access ([SPEC][spec] L120) |
| --- | --- |
| Admin | All authorized media (Admin / Media: library, ownership, staging status, orphan cleanup) |
| Business | Own business media only |
| Traveler | Own avatar only |

Media endpoints are included in cross-business isolation tests (L397). Serving of private media to authorized reviewers (e.g. staged media in a diff review) must be authorized per request and must not issue a long-lived public URL.

## 7. Workflow

1. **Upload** (`AttachMedia`): authorize owner; derive `business_id`; validate MIME/decode/pixels; store **privately**; `status=staged`.
2. **Process** (post-commit job, queue `media`): WebP original, EXIF/GPS strip, conversions; verify; `status=ready`.
3. **Associate with a request**: for an `update` request, media membership is recorded in the approval payload (S3-T10); the payload is update-only (L170). For `business_signup` and `publish` requests, which carry no update payload, SPEC defines columns that may carry the association (subject morph and `approval_request_id`, L190) but not their use; the association and identification mechanism is OQ-52 / OQ-14b. In every kind, staged media never touches public collections before approval.
4. **Promote and switch** within the approval workflow, under OQ-14b and the invariants above.
5. **Retire** old approved media when no longer required; cleanup later.

Unapproved objects must never become publicly reachable, including through a directly obtained URL.

## 8. Failure and concurrency

- Conversion failure keeps media `staged`/not ready; approval refuses non-ready media.
- Promotion failure triggers compensation (OQ-14b); the decision's visibility must never expose unapproved objects.
- Separate approvals referencing the same subject or media records are **not** serialized merely by locking an approval request; protection of the shared subject and media records is required and its protocol is OQ-14b (invariant 9).

## 9. Integration dependencies

Bunny storage and CDN (credentials `BUNNY_STORAGE_ZONE`, `BUNNY_STORAGE_KEY`, `BUNNY_PUBLIC_BASE_URL` in env, L287–288), Redis `media` queue, outbox (S1-T19) for purge events.

## 10. Security and privacy

- No HTML/SVG; decode validation; EXIF/GPS stripped.
- No traveler data in public paths; no personal data in media metadata (L258).
- Business never chooses disk or path.
- Exports never go through the public CDN (L240).

## 11. Planned verification

Upload attacks (L402); WebP output and metadata stripping (VER-08); Bunny adapter, private zone and promotion (VER-12); media endpoints in cross-business tests (L397); drafts never leak through media (L398). None has run.

## 12. Applicable unresolved decisions

OQ-13 (avatar storage, moderation, generated-avatar precedence), OQ-14a (Bunny availability, conditional S3), **OQ-14b (promotion protocol, shared-record locking, compensation and recovery — material)**, OQ-52 (media identification for payload-less requests), OQ-44b-MED (media settings fields), OQ-20a (backup retention), OQ-49 (widget FK deletion).

## 13. Related documents

Specifications citing this document (11): [S3-T04](../issues/stage-3/S3-T04-business-signup-approval-and-suspension.md), [S3-T05](../issues/stage-3/S3-T05-content-submission-and-first-publication.md), [S3-T06](../issues/stage-3/S3-T06-published-content-updates-and-instant-edits.md), [S3-T08](../issues/stage-3/S3-T08-media-library-and-image-processing.md), [S3-T09](../issues/stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S3-T10](../issues/stage-3/S3-T10-staged-relations-in-approvals.md), [S3-T11](../issues/stage-3/S3-T11-moderation-review-interfaces.md), [S3-T13](../issues/stage-3/S3-T13-unpublish-archive-restore-and-slug-redirects.md), [S4-T07](../issues/stage-4/S4-T07-traveler-profiles-and-sensitive-preferences.md), [S6-T12](../issues/stage-6/S6-T12-facehash-avatar-review.md), [S6-T19](../issues/stage-6/S6-T19-generated-avatars.md). All specifications: [issue index](../issues/README.md); documentation map: [docs/README.md](../README.md).

[overview.md](overview.md) · [data-model.md](data-model.md) · [moderation-and-publication.md](moderation-and-publication.md) · [privacy-and-security.md](privacy-and-security.md) · [infrastructure-and-integrations.md](infrastructure-and-integrations.md) · [filament-panels-and-resources.md](filament-panels-and-resources.md)

## 14. Source references

[SPEC][spec] Changes L17; §1 L34; §2 L73; §5 L120; §8 L181; §9 L188–202; §11 L240; §12 L258; §14 L293; §15 L310; §17 L347, L357–359; §18 L389, L397–398, L402; AG 24–27, AG 40–43; AD40. P-D19, P-D22, P-D23; A-03, A-04.

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
