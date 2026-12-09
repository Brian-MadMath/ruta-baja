# Stage 3 — Moderation and Media

> **Status: approved stage plan.** Nothing in this stage is implemented or verified. Every issue links its written specification; no issue is Ready.

Navigation: ← [Stage 2 — Catalog and Taxonomy](stage-2-catalog.md) · [Roadmap](README.md) · [Issue index](../issues/README.md) · [Documentation index](../README.md) · [Stage 4 — Travel and Privacy](stage-4-travel-and-privacy.md) →

## 1. Identity and objective

Stage 3 completes safe business admission, catalog publication, media staging and promotion, moderation review, field auditing and the single public eligibility projection. 12 mandatory issues: **S3-T02…S3-T13**. S3-T01 is historical only; its outbox scope is S1-T19.

## 2. Sources and decisions

[SPEC][spec] §8 L166–186, §9 L188–206, §18 L389, L398; [moderation-and-publication.md](../architecture/moderation-and-publication.md), [media-and-storage.md](../architecture/media-and-storage.md). Decisions: P-D15, P-D20…P-D23; A-01…A-04; B1-F01, B1-F02, B1-F05, B1-F08.

## 3. Delivered capabilities and exclusions

Delivered: field auditing and log surfaces; the general approval lifecycle; admission decisions; first publication; updates and instant edits; `PublishedCatalog`; media processing; private staging, promotion and CDN purge; staged relations; review interfaces; internal notes; unpublish, archive, restore and redirects.

Excluded: a second revision table; executable actions before their safeguards; network I/O inside domain transactions; any resolution of OQ-14b or OQ-56 by implementation alone.

## 4. Entry conditions

`STAGE-3-ENTRY` requires `STAGE-2-EXIT`, the Stage 2 changes integrated, and operator authorization.

## 5. Issue inventory

<!-- inventory:start -->
| ID | Title | Class | Type | Risk | Canonical path | Prerequisites | Readiness blockers | Not readiness blockers | Repository issue |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| S3-T02 | Field auditing and log surfaces | M | feature | High-risk | [`docs/issues/stage-3/S3-T02-field-auditing-and-log-surfaces.md`](../issues/stage-3/S3-T02-field-auditing-and-log-surfaces.md) | S1-T05, S1-T14, S2-T06, S2-T07 | OQ-20a (own log retention only) | — | Unassigned |
| S3-T03 | Approval request lifecycle | M | feature | High-risk | [`docs/issues/stage-3/S3-T03-approval-request-lifecycle.md`](../issues/stage-3/S3-T03-approval-request-lifecycle.md) | S1-T14, S1-T15, S1-T18, S2-T06, S1-T19 | OQ-09, OQ-52, OQ-56 (consumes the S2-T06 decision), OQ-44b-MOD, OQ-61, OQ-62 | — | Unassigned |
| S3-T04 | Business signup approval and suspension | M | feature | High-risk | [`docs/issues/stage-3/S3-T04-business-signup-approval-and-suspension.md`](../issues/stage-3/S3-T04-business-signup-approval-and-suspension.md) | S1-T06, S2-T07, S1-T19, S3-T02, S3-T03, S3-T07, S3-T09, S3-T10, S3-T11 | OQ-45, OQ-46, OQ-08, OQ-47, OQ-21, OQ-25b, OQ-37, OQ-43, OQ-59 | — | Unassigned |
| S3-T05 | Content submission and first publication | M | feature | High-risk | [`docs/issues/stage-3/S3-T05-content-submission-and-first-publication.md`](../issues/stage-3/S3-T05-content-submission-and-first-publication.md) | S2-T08, S2-T09, S2-T10, S2-T11, S1-T19, S3-T02, S3-T03, S3-T04, S3-T07, S3-T08, S3-T09, S3-T10, S3-T11 | OQ-09, OQ-14b, OQ-17, OQ-43, OQ-52, OQ-56 (consumes the S2-T06 decision), OQ-59 | — | Unassigned |
| S3-T06 | Published content updates and instant edits | M | feature | High-risk | [`docs/issues/stage-3/S3-T06-published-content-updates-and-instant-edits.md`](../issues/stage-3/S3-T06-published-content-updates-and-instant-edits.md) | S3-T05, S3-T11 | OQ-11a, OQ-14b, OQ-43, OQ-52, OQ-56 (consumes the S2-T06 decision) | — | Unassigned |
| S3-T07 | Published catalog eligibility | M | feature | High-risk | [`docs/issues/stage-3/S3-T07-published-catalog-eligibility.md`](../issues/stage-3/S3-T07-published-catalog-eligibility.md) | S1-T17, S2-T07, S2-T08, S2-T09, S2-T10, S2-T11 | OQ-08, OQ-11a, OQ-17, OQ-25b | — | Unassigned |
| S3-T08 | Media library and image processing | M | feature | High-risk | [`docs/issues/stage-3/S3-T08-media-library-and-image-processing.md`](../issues/stage-3/S3-T08-media-library-and-image-processing.md) | S0-T04, S1-T15, S1-T17, S1-T18, S2-T07, S2-T08, S2-T09, S2-T10, S2-T11 | OQ-13 (storage and moderation only; not the S6-T12 outcome), OQ-44b-MED, OQ-55a | — | Unassigned |
| S3-T09 | Storage staging promotion and CDN purge | M | feature | High-risk | [`docs/issues/stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md`](../issues/stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md) | S1-T19, S3-T08 | OQ-14a, OQ-14b, OQ-52 | — | Unassigned |
| S3-T10 | Staged relations in approvals | M | feature | High-risk | [`docs/issues/stage-3/S3-T10-staged-relations-in-approvals.md`](../issues/stage-3/S3-T10-staged-relations-in-approvals.md) | S2-T04, S2-T05, S3-T03, S3-T09 | OQ-52 | — | Unassigned |
| S3-T11 | Moderation review interfaces | M | feature | High-risk | [`docs/issues/stage-3/S3-T11-moderation-review-interfaces.md`](../issues/stage-3/S3-T11-moderation-review-interfaces.md) | S1-T05, S3-T03, S3-T10 | — | — | Unassigned |
| S3-T12 | Internal admin notes | M | feature | High-risk | [`docs/issues/stage-3/S3-T12-internal-admin-notes.md`](../issues/stage-3/S3-T12-internal-admin-notes.md) | S1-T05, S2-T07, S2-T08, S2-T09, S2-T10, S2-T11, S3-T02 | OQ-43 | — | Unassigned |
| S3-T13 | Unpublish archive restore and slug redirects | M | feature | High-risk | [`docs/issues/stage-3/S3-T13-unpublish-archive-restore-and-slug-redirects.md`](../issues/stage-3/S3-T13-unpublish-archive-restore-and-slug-redirects.md) | S3-T05, S3-T06, S3-T09, S3-T11 | OQ-10, OQ-14b, OQ-25b, OQ-43, OQ-56 (consumes the S2-T06 decision), OQ-20b, OQ-61 | — | Unassigned |
<!-- inventory:end -->

## 6. Responsibilities

| Issue | Responsibility boundary |
| --- | --- |
| S3-T02 | Field auditing (owen-it) and administrative log surfaces; reuses the S1-T14 activity foundation |
| S3-T03 | General approval-request lifecycle on the S1-T18 schema; update-only payload (OQ-52); introduces the Moderation settings fields it needs (OQ-44b-MOD) |
| S3-T04 | Admission approval, rejection, reapplication (OQ-59) and suspension, with their actions integrated only once safeguards exist |
| S3-T05 | New-content submission and first publication |
| S3-T06 | Published updates and the instant-edit allowlist; preserves live data; consumes the OQ-56 versioning decision resolved at S2-T06 |
| S3-T07 | `PublishedCatalog` eligibility **rules**, the single public-read authority (OQ-17). Implementing the rules is distinct from activating public eligibility for real records, which happens only through the publication actions |
| S3-T08 | Media Library, WebP processing and conversion readiness; introduces the Media settings fields it needs (OQ-44b-MED); no unsafe upload or serving before S3-T09 safeguards |
| S3-T09 | Private staging, native Bunny storage (OQ-14a), secure promotion (OQ-14b) and CDN invalidation |
| S3-T10 | Staged tags, accessibility and media in update payloads |
| S3-T11 | Scoped review interfaces, details and diffs, showing only actions backed by existing services |
| S3-T12 | Admin-only internal notes; second-admin review before AI inclusion |
| S3-T13 | Unpublish, archive, restore and slug redirects (OQ-10) |

## 7. Dependency-aware execution order

<!-- waves:start -->
| Wave | Issues (in-stage prerequisites satisfied by earlier waves) |
| --- | --- |
| 1 | S3-T02, S3-T03, S3-T07, S3-T08 |
| 2 | S3-T09, S3-T12 |
| 3 | S3-T10 |
| 4 | S3-T11 |
| 5 | S3-T04 |
| 6 | S3-T05 |
| 7 | S3-T06 |
| 8 | S3-T13 |
<!-- waves:end -->

Critical sequencing:

- The outbox already exists (S1-T19); audit and eligibility safeguards precede publication activation.
- S3-T11 never requires an unimplemented action service; S3-T04, S3-T05, S3-T06 and S3-T13 own their action integrations.
- Required media-safety guarantees (conversion, private access, approved references) precede any affected public publication — first publication (S3-T05), coordinated business-profile publication (S3-T04) and updates (S3-T06) alike. S3-T07 implements the eligibility rules without an S3-T09 prerequisite; no real record becomes public before the safeguards exist. Unapproved objects are never reachable by direct URL.
- Required activity and outbox writes are atomic with domain changes; no uploads or webhooks inside transactions.
- A media-safety failure differs from a post-commit processing failure.
- Suspension and unpublication take effect immediately at read time, never deferred to cache or index invalidation.
- Rejection is defined by request kind; self-review is prohibited.

## 8. Conditional rules

None in this stage.

## 9. Verification

| Category | Requirement |
| --- | --- |
| Environments | Automated: PHP 8.3, SQLite in-memory, in-process drivers (P-D49); storage sandbox only when authorized. Manual: operator PostgreSQL (constraints, concurrency) and Redis (queues, cache) checks after cherry-picking |
| Deferred verification | VER-08 (S3-T08), VER-09 (S3-T12), VER-12 (S3-T09), VER-15 (S3-T02), VER-02 |
| Source tests | Publish, reject and concurrent-update tests (L389); no leakage (L398); competing approvals and stale jobs |

## 10. Handoff to Stage 4

Stage 4 relies on: `PublishedCatalog` for trip and saved-item references; media safeguards for avatars and exports; audits for erasure; archive behaviour for retention.

## 11. Exit criteria

- Authorized admission and publication lifecycle.
- Non-disruptive updates; rejection correct by kind.
- Concurrency and stale-version verification.
- No pending, staged, deleted or suspended leakage.
- Secure media with direct-URL protection.
- Reliable committed-event recovery.
- Approved archive and restore.
- No unsupported storage-provider acceptance claim.

## 12. Deployment and activation boundary

Publication paths activate only after their safeguards are accepted and integrated. Real storage processing requires OQ-14a and VER-12.

## 13. Risks and limitations

RISK-03 (comments package), RISK-04. OQ-14b is resolved before S3-T09 is Ready. OQ-56 was resolved at the S2-T06 readiness gate; Stage 3 consumes it and does not reopen it.

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
