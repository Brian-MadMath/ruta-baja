# Moderation and Publication

> **Status: approved planned architecture.** No state machine, approval action, outbox event or eligibility query exists. Spatie model-states behaviour, auditing and activity-log behaviour are unverified (VER-02, VER-15).

## 1. Purpose and scope

Owns the state models and workflow contracts for business admission, business profile publication, catalog content publication, the single `approval_requests` table, updates to published content, instant edits, archive/unpublish/restore, slug redirects, internal notes for AI, and `PublishedCatalog` eligibility — including transaction, locking, failure and post-commit behaviour.

Columns: [data-model.md](data-model.md#approval_requests). Media staging and promotion: [media-and-storage.md](media-and-storage.md). Outbox: [infrastructure-and-integrations.md](infrastructure-and-integrations.md#transactional-outbox). Review UI: [filament-panels-and-resources.md](filament-panels-and-resources.md).

## 2. Authority and status

| Contract | Source | Planned issue |
| --- | --- | --- |
| Approval registration | AG 9–12 | S1-T11, S1-T18, S3-T04 |
| Non-disruptive moderation | AG 16–19; [SPEC][spec] L39, L168, L184 | S3-T05, S3-T06 |
| Staged edits inside `approval_requests` | AG 20–23; AD49; L170–176 | S1-T18, S3-T03, S3-T10 |
| Split audit and activity | AG 20–23; L206 | S1-T14, S3-T02 |
| Strict moderated fields | AG 24–27; L186 | S3-T06 |
| Admin notes | AG 36–39; L204 | S3-T12 |
| Outbox | AG 40–43; AD43; L297 | S1-T19 |
| Single approval table | AG 48–51; AD49 | S1-T18 |

**Approved amendments applied here:**

- **P-D15 / A-01 — transactional outbox.** SPEC §8 step 3 (L182) reads "Commit. Record the activity, then write outbox events…". The active contract is: domain changes, required activity entries **and** required outbox events are persisted **atomically inside** the transaction; external side effects run after commit. The SPEC wording is superseded.
- **P-D21 / A-02 — approval foundation.** S1-T18 owns the complete schema; Stage 1 activates only `business_signup`; Stage 3 owns review and content moderation.
- **P-D22 / A-03 — interface vs action sequencing** ([§6](#6-ownership-and-action-sequencing)).
- **P-D23 / A-04 — strict media-publication boundary** ([media-and-storage.md](media-and-storage.md#promotion-invariants)).

## 3. State models

### Business admission lifecycle

`businesses.status` ([SPEC][spec] L168):

```text
pending ──approve──▶ approved ──suspend──▶ suspended
   │                    ▲                      │
   │                    └───────reinstate──────┘
   │
   └──reject──▶ rejected
                   ┊
                   ┊ reapplication: a separately authorized transition;
                   ┊ its target state and mechanism are not defined by SPEC (OQ-59)
```

- pending → approved or rejected (admission review, S3-T04).
- approved ↔ suspended (S3-T04).
- rejected → reapplication: a **separately authorized** transition (S3-T04). Rejection never leads directly to `approved`; SPEC does not define whether reapplication returns the business to `pending`, creates a new `business_signup` request, or both — **OQ-59**. No reapplication transition is selected here.
- Suspending a business hides **all** its content immediately ([SPEC][spec] L184).
- Account closure is **not** an admission state; it is OQ-21.

### Business profile publication

`businesses.publication_state` — values and coordination with admission: **OQ-08**. Contract: sign-up approval and profile publication are coordinated; profile edits go through approvals; a business sees its own pending profile without public exposure ([SPEC][spec] L109).

### Catalog content lifecycle

`state` on places, experiences, offers, events ([SPEC][spec] L140, L168):

```text
draft ──submit──▶ in_review ──approve──▶ published ──archive──▶ archived
                      │                     ▲                       │
                      └──reject──▶ rejected  └──────republish────────┘ (under control)
```

- A published record **stays published** while an edit is pending; a pending edit is never an unpublished live row.
- `content_version` advances only when live data changes.
- Transitions are Spatie state classes executed by actions; **never direct state editing** (L176).

### Approval-request states

`approval_requests.state`: `draft` / `pending` / `approved` / `rejected` / `withdrawn` / `superseded` ([SPEC][spec] L170).

| From | To | Trigger | Actor |
| --- | --- | --- | --- |
| (new) | draft | Save an edit before submitting | Business |
| (new) or draft | pending | Submit | Business (own) |
| draft / pending | withdrawn | Withdraw | Business (own) |
| pending | approved | ApproveRequest | Admin with approve permission, ≠ submitter |
| pending | rejected | RejectRequest | Admin with reject permission, ≠ submitter |
| draft / pending | superseded | A newer request replaces it (supersession rule defined by S3-T03) | System |

Kinds: `business_signup`, `publish`, `update`. Database guarantees one open (`draft`/`pending`) request per (approvable, kind). A submitted payload is immutable: further changes mean withdraw and resubmit (L174). Payload, schema versions and field allowlists: **OQ-52**.

## 4. Technical contracts

### 4.1 Approval payload

- `payload` (**update only**, [SPEC][spec] L170): validated proposed fields, `schema_version`, staged tags, accessibility and media membership. `base_snapshot` supports diff review.
- `business_signup` and `publish` requests carry **no** update payload. Their subject is the unpublished record itself; an update payload is never reused for them. Media proposed for a business sign-up or a first publication stays private until approval. SPEC defines media columns that may carry such an association (subject morph and `media.approval_request_id`, [SPEC][spec] L190), but not how they are used for these kinds. The association and identification of the reviewed media set, and its promotion, are unresolved: **OQ-52** (request shapes) and **OQ-14b** (promotion).
- **Never in payload:** secrets, traveler data, arbitrary keys, file URLs ([SPEC][spec] L175).
- Staged tags, accessibility and media never touch public collections before approval (S3-T10).

### 4.2 Approval transaction (with amendment P-D15)

**Actor:** admin with explicit approve permission. **Authorization:** permission + not own submission ([SPEC][spec] L176, absolute) + scope.

1. **Lock** the request and its subject. Check actor, ownership, current state, `base_version` (against the subject's `content_version`) and `schema_version`. **Reject stale versions**; never silently overwrite newer edits ([SPEC][spec] L180). Interaction with instant edits: [§4.3](#43-moderation-concurrency-and-instant-edits).
2. **Validate** the proposed data, related records (ownership and eligibility), image conversion readiness, accessibility and terms. These are **publication prerequisites** checked at approval (L181); they are not submission-time requirements unless SPEC states so.
3. **Apply** only allowlisted fields and relation changes; update `state`, `published_at` and `content_version`; switch approved media references atomically (protocol OQ-14b — [media-and-storage.md](media-and-storage.md#promotion-invariants)); mark the request `approved`, set `reviewed_by`, `decided_at`.
4. **Persist** the activity entry and the outbox events (search and embedding refresh, CDN and cache purge, notifications, signed webhooks) **in the same transaction** (P-D15).
5. **Commit.** Public reads see only committed values.
6. **After commit:** outbox processing dispatches external side effects. Their failure never rolls back the approval; they retry with idempotent consumers.

**Unchanged by approval:** fields outside the allowlist; availability values changed via instant edit while the request was pending (the merge applies only its own explicit fields, L186). Whether an approval can proceed at all after such an instant edit is governed by [§4.3](#43-moderation-concurrency-and-instant-edits).

### 4.3 Moderation concurrency and instant edits

Three source contracts interact:

| Contract | Source |
| --- | --- |
| A published record's `content_version` advances only when its live data changes | [SPEC][spec] L168 |
| Approval rejects stale versions (`base_version` ≠ current `content_version`) and never silently overwrites newer edits | L180 |
| Instant edits change live allowlisted values without approval; merging an approved request never overwrites availability values changed instantly in the meantime, because it applies only its own explicit fields | L186 |

SPEC states only that `content_version` advances *only* when live data changes; it does not state whether an instant edit advances it. That is part of OQ-56. **If** an instant edit advances `content_version`, any pending `update` request based on the earlier version no longer matches. Two situations must be kept distinct:

- **Stale moderated edit** — the live record changed in a way that the request did not account for: another approved moderated change, or any change to a field the request proposes. Such a request **must be rejected as stale**; a newer edit is never overwritten (L180, L398).
- **Availability-only intervening change** — the only live changes since `base_version` are instant-edit allowlist values that are **not** among the request's explicit fields. L186 contemplates that an approval could merge without overwriting them. Whether, and by what means, such a case can be recognized as safe is **unresolved: OQ-56**.

OQ-56 must not be resolved silently. This architecture does **not** select a concurrency strategy, an additional version counter, an automatic rebase, a snapshot comparison algorithm or any new persistence field.

**Interim rule until OQ-56 is resolved:** an approval whose `base_version` does not match the current `content_version` fails as stale. This architecture does **not** promise that an approval can succeed despite a stale `base_version`. The resulting state of the stale request (it stays pending for withdrawal and resubmission per L174, becomes `rejected`, or becomes `superseded`) is part of OQ-56. Regardless of the OQ-56 outcome, an approval never writes availability values that are not its own explicit fields (L186).

Required future verification (OQ-56 resolution must keep all of these passing): stale moderated changes are rejected; an instant edit while an update is pending is neither lost nor overwritten; competing approvals of different requests for the same subject cannot both apply against the same base; stale asynchronous jobs (search, embeddings, CDN, cache) cannot overwrite newer versions (L398).

Affected issues: S2-T06 (`content_version` conventions), S3-T03 (approval lifecycle), S3-T05 (first publication), S3-T06 (updates and instant edits), S3-T13 (archive, restore), and Stage 7 release verification.

### 4.4 Rejection

Rejection is a decision on the **request**; its effect on the subject depends on the request kind ([SPEC][spec] L168, L184):

| Kind | Request | Subject |
| --- | --- | --- |
| `business_signup` | → `rejected` | Pending admission transitions `businesses.status` pending → `rejected` (L168). Reapplication is separately authorized (OQ-59). |
| `publish` (first publication) | → `rejected` | New content transitions `in_review` → `rejected` (L168). It was never public, so there is no live row, URL or published media to preserve. Republication of archived content "under control" (L168) follows S3-T13. |
| `update` | → `rejected` | The existing live record is preserved: live row, slug and URL, published media and search eligibility stay intact (L184). |

L184's statement that rejection "changes only the request" is the live-record preservation contract for `update` requests. It does not erase the admission and first-publication transitions that L168 defines for the other kinds. In every kind, staged media of the rejected request is never promoted; its retirement and cleanup follow [media-and-storage.md](media-and-storage.md).

### Instant-edit allowlist

**Contract** ([SPEC][spec] L186): temporary closures, opening-hour exceptions, sold-out and availability flags, and operating hours may change **without** approval. Everything else — descriptions, contact, pricing, location, dates, conditions, tags, media, accessibility — requires approval. The allowlist is strict and enumerated per model in S3-T06; adding a field to it is an architecture change.

Instant edits are actions: authorize (own business, approved), validate, write, commit. Whether an instant edit advances `content_version` is OQ-56 ([§4.3](#43-moderation-concurrency-and-instant-edits)); whether it emits `content.updated` is OQ-43.

**Field audit of instant edits** ([P-D46](../decisions/decision-traceability.md#812-p-d46--field-audits-of-authorized-instant-edits)): an authorized instant edit to approved live content writes a field-audit record without moderation approval — actor, affected record, changed fields, and old and new values redacted per the [audit contract](data-model.md#audits); no persistent IP address or user agent — in the same transaction as the edit, so both commit or roll back together. The field audit is separate from moderation approval (no request is created), from explicit activity events (OQ-45), from content versioning (OQ-56) and from outbox emission (OQ-43). Owners: S3-T02 (capability), S3-T06 (instant-edit action).

### PublishedCatalog eligibility

**Contract** ([SPEC][spec] L79, L184): a record is publicly eligible only when it is in live published state; its owner business is approved (and not suspended) — or it is a public Place; it is not soft-deleted; and its dates/availability are valid. Exact date and availability rules: **OQ-17**. Business profile eligibility additionally depends on OQ-08.

`PublishedCatalog` (S3-T07) is the **only** reader for public pages, AI retrieval, the deferred sitemap, trip share pages, MCP catalog reads where public scope applies, and the future API. Internal operational queries stay separate. Drafts and pending edits never leak through catalog, cache, media, full-text, embeddings, sitemap, share pages, MCP or webhooks (L398).

Eligibility is decided by committed data at read time. Every online retrieval, including full-text and vector retrieval, rechecks eligibility and version before returning results (L272). Response caching and asynchronous index or CDN invalidation must never extend visibility past the moment eligibility is lost: suspension hides all of a business's content immediately (L184). How caches honour this is unresolved (**OQ-25b**, with event mapping **OQ-43**); [ai-search-and-mcp.md](ai-search-and-mcp.md#72-eligibility-events-and-index-lifecycle) and [infrastructure-and-integrations.md](infrastructure-and-integrations.md#8-caching).

### 4.5 Internal notes and AI-approved notes

- Admin-only `comments` (happenv-com/filament-comments) on catalog entities; never public, never in the business panel ([SPEC][spec] L204).
- A note toggled `ai_context` must be reviewed by a **second admin** and sanitized before entering the AI projection (`approved_for_ai_by` ≠ author).
- The approval covers the reviewed note content only. A note whose content changes after approval must not enter, or remain in, the AI projection on the strength of the earlier approval; it again requires authorized review and sanitization. How the change is detected and how the projection is refreshed are decisions of S3-T12 and S5-T03, with event mapping under **OQ-43**.
- Issue S3-T12; projection consumption S5-T03.

### 4.6 Activity, audit and outbox

| Record | Purpose | Issue |
| --- | --- | --- |
| Activity log | Explicit business events (submission, approval, rejection, suspension, super-admin changes) — catalog OQ-45 | S1-T14 |
| Audits | Approved content field changes; sensitive values redacted; no IP/UA | S3-T02 |
| Outbox | `content.published`, `content.updated`, `content.unpublished`, `business.approved`, `business.suspended` | S1-T19 + Stage 3 producers |

Restores happen only through a validated approval action; logs are append-only for ordinary users ([SPEC][spec] L206).

## 5. Workflow contracts

### 5.1 Business registration and pending admission (Stage 1)

| Item | Contract |
| --- | --- |
| Actor | Anonymous registrant |
| Authorization | Public registration route on Business panel; abuse protection |
| Preconditions | Not authenticated; email unused; Turnstile/rate limit pass |
| Validation | Registration fields (OQ-39); business category exists and is active (OQ-40) |
| Transitions | `businesses.status = pending`; optionally `approval_requests(kind=business_signup)` in `pending` — **timing OQ-37** |
| Transaction | One: user + role sync + business (+ request per OQ-37) + activity (per OQ-45) |
| Post-commit | Verification mail (delivery semantics OQ-42) |
| Public outcome | None — no public exposure |
| Issue | S1-T11 (schema S1-T18) |

### 5.2 Admission review, approval, rejection, reapplication, suspension (Stage 3)

| Item | Contract |
| --- | --- |
| Actor | Admin with explicit permission; not the registrant |
| Preconditions | Request `pending`, business `pending` (approve/reject); business `approved` (suspend); `suspended` (reinstate); `rejected` (reapplication, separately authorized; mechanism OQ-59) |
| Locks | Request and business rows |
| Writes | `businesses.status`, `approved_at`; request state; coordinated profile publication (OQ-08); activity; outbox `business.approved` on approval and `business.suspended` on suspension. SPEC names no event for reinstatement or reapplication; their mapping onto the source-defined events is **OQ-43** (no new event name is introduced) |
| Post-commit | Notifications; cache/CDN purge; on approval and reinstatement, indexing of the business and its eligible content; on suspension, removal from search and embedding indexes ([ai-search-and-mcp.md](ai-search-and-mcp.md#72-eligibility-events-and-index-lifecycle)) |
| Public outcome | Approval allows eligibility (subject to OQ-08); **suspension removes all content from eligibility immediately** — enforced at read time by `PublishedCatalog`, not by the asynchronous index removal |
| Issue | S3-T04 |

### 5.3 Content submission and first publication

| Item | Contract |
| --- | --- |
| Actor | Business (own, approved) submits; admin approves |
| Submission preconditions | Record `draft`; no open request of the same kind. SPEC defines no `rejected` → `in_review` transition for content; resubmission after rejection is unresolved (**OQ-59**) |
| Publication prerequisites (checked in the approval transaction) | Approved Spanish translation (L105); media conversion readiness and verification; localized cover alt text (L200); accessibility and terms; ownership and eligibility of references (L181) |
| Request shape | `publish` request without update payload (L170); media association per [§4.1](#41-approval-payload) (OQ-52, OQ-14b) |
| Transitions | draft → in_review (submit); in_review → published or rejected (decision) |
| Locks | Request + subject |
| Writes on approval | `state=published`, `published_at`, `content_version++`, approved media references switched atomically, activity, outbox `content.published` |
| Post-commit | CDN invalidation, search/embedding refresh, notifications, webhooks. Whether any media-promotion step completes after commit is OQ-14b; in no protocol may the record become publicly eligible while its required media-safety guarantees are unmet ([media-and-storage.md](media-and-storage.md#promotion-invariants)) |
| Issue | S3-T05 |

An admin can never review their own submission ([SPEC][spec] L176); this is absolute. **OQ-09** concerns only the permitted workflow for admin-authored content and public places; it is not permission to waive the self-review restriction.

### 5.4 Published-content updates

| Item | Contract |
| --- | --- |
| Actor | Business (own) drafts/submits; admin decides |
| Preconditions | Record `published`; one open `update` request at most |
| Payload | Allowlisted fields + staged relations; `base_version` = current `content_version` |
| Approval | `base_version` ≠ current `content_version` → fails as stale (interim rule, OQ-56 — [§4.3](#43-moderation-concurrency-and-instant-edits)); otherwise apply allowlisted fields; never overwrite instant-edited availability |
| Rejection | Live row, URL, published media and search eligibility unchanged ([§4.4](#44-rejection)) |
| Business view | Published data plus the pending diff (L184) |
| Issue | S3-T06 (instant edits also S3-T06) |

### 5.5 Withdrawal and resubmission

Business withdraws its own `draft`/`pending` request → `withdrawn`; resubmission creates a new request. Business panel "My submissions" is read-only except withdrawal and resubmission ([SPEC][spec] L95).

### 5.6 Unpublish, archive, restore, slug redirects

- Published → archived (unpublish); outbox `content.unpublished`; CDN purge on unpublish (L202).
- Archived catalog is soft-deleted and restorable; trash purged after 180 days subject to integrity holds (L254; OQ-20b).
- Restores happen only through a validated approval action (L206).
- Slug redirects created by admins (OQ-10).
- Issue S3-T13.

## 6. Ownership and action sequencing

**Amendment A-03.** Review interfaces are separated from executable actions. Each action is introduced by the issue that owns its authorized underlying service:

| Issue | Delivers | Must not |
| --- | --- | --- |
| S3-T11 | Scoped approval listings and review interfaces; request details and payload diffs; business submission visibility; UI integration of actions whose services already exist | Expose approve/reject for any workflow whose service is unimplemented |
| S3-T04 | Admission review, approval, rejection, reapplication, suspension + their UI integration | — |
| S3-T05 | Content submission and first publication + UI integration | — |
| S3-T06 | Published-content updates, update review/rejection, instant edits + UI integration | — |
| S3-T13 | Unpublish, archive, restore, slug redirects + UI integration | — |
| S3-T08 | Media library and processing | Expose upload or serving paths that depend on S3-T09 private-storage safeguards |

Earlier issues may implement internal foundations; they must not expose incomplete publication paths. Pending businesses never gain catalog-management capabilities merely because a resource exists.

## 7. Failure and concurrency boundaries

- Competing decisions on the **same request** are serialized by locking that request. Competing approvals of **different** requests on the same subject (the one-open-request index is per kind, so it alone does not exclude them) are protected by the subject lock and the `base_version` check: only one can apply against a given base; the other fails as stale (L398). Safe merging after availability-only changes is OQ-56.
- Stale jobs (embedding, CDN, search) are version-aware and cannot overwrite newer versions.
- External failure after commit (CDN, webhook, notification) is retried via the outbox; never rolls back the decision. Exactly-once external delivery is not claimed.
- Media: a lock on one approval request does not by itself serialize separate approvals that reference the same media; concurrency protection must cover the shared subject and media records. Promotion locking, compensation and recovery: **OQ-14b**; invariants in [media-and-storage.md](media-and-storage.md#promotion-invariants).

## 8. Integration dependencies

S1-T14 activity, S1-T19 outbox, S3-T02 audits, S3-T07 eligibility, S3-T08/S3-T09 media, S3-T10 staged relations, S5-T03/S5-T05 search and embeddings, S6-T02 caching, S6-T05 webhooks, S6-T06 notifications.

## 9. Security and privacy

- No self-review; approval is an action, never state editing.
- Payload excludes secrets, traveler data, arbitrary keys, file URLs.
- Outbox payloads exclude secrets and personal data.
- Unapproved content and media are inaccessible to unauthorized users, including through direct object URLs (A-04).

## 10. Planned verification

Publish, reject and concurrent-update tests ([SPEC][spec] L389); drafts and pending edits never leak (L398); rejection per kind ([§4.4](#44-rejection)): a rejected update keeps the old live version and URL, a rejected sign-up leaves the business `rejected`, a rejected first publication leaves the content `rejected`; stale moderated changes rejected; instant edits during a pending update neither lost nor overwritten; competing approvals and stale jobs cannot overwrite newer versions (OQ-56); self-review impossible for every kind; suspension removes eligibility immediately; outbox event written atomically with the domain change and absent on rollback. None has run.

## 11. Applicable unresolved decisions

| ID | Topic | Blocks |
| --- | --- | --- |
| OQ-08 | Business publication_state values and coordination | S2-T07, S3-T04, S3-T07 |
| OQ-09 | Admin-authored content and public-place publication workflow (never a self-review waiver) | S3-T05 |
| OQ-10 | Slug redirect mechanism | S3-T13 |
| OQ-14b | Secure media-promotion protocol, including locking of shared subject and media records, compensation and recovery | S3-T09, S3-T05, S3-T06 |
| OQ-17 | PublishedCatalog date/availability eligibility | S3-T07 |
| OQ-25b | Eligibility-safe cache invalidation (proposed) | S3-T07, S6-T02 |
| OQ-37 | Business-signup request creation timing | S1-T11, S1-T18 |
| OQ-43 | Outbox status lifecycle, unregistered consumers; mapping of reinstatement, profile, taxonomy, accessibility and note changes onto source-defined events | S1-T19, Stage 3 producers, S5-T03, S5-T05 |
| OQ-44b-MOD | Moderation settings fields | S3-T03 |
| OQ-45 | Activity-event catalog | S1-T14, S3-T04 |
| OQ-47 | Pre-approval profile editing | S1-T11, S2-T07 |
| OQ-52 | Approval payload schemas and allowlists; how payload-less `business_signup` and `publish` requests identify their reviewed media | S3-T03, S3-T05, S3-T06, S3-T10 |
| OQ-56 | Moderated-update concurrency with instant edits (proposed) | S2-T06, S3-T03, S3-T05, S3-T06, S3-T13 |
| OQ-59 | Reapplication and resubmission after rejection: business admission and rejected content (proposed) | S3-T04, S3-T05 |
| OQ-20b | Integrity and legal holds | S3-T13 |

## 12. Related documents

Specifications citing this document (21): [S1-T11](../issues/stage-1/S1-T11-business-registration-and-pending-admission.md), [S1-T14](../issues/stage-1/S1-T14-activity-logging-foundation.md), [S1-T17](../issues/stage-1/S1-T17-business-and-category-foundation.md), [S1-T18](../issues/stage-1/S1-T18-approval-request-schema-and-signup-contract.md), [S1-T19](../issues/stage-1/S1-T19-transactional-outbox.md), [S2-T06](../issues/stage-2/S2-T06-catalog-content-foundation.md), [S2-T07](../issues/stage-2/S2-T07-business-profiles.md), [S2-T09](../issues/stage-2/S2-T09-experiences.md), [S3-T02](../issues/stage-3/S3-T02-field-auditing-and-log-surfaces.md), [S3-T03](../issues/stage-3/S3-T03-approval-request-lifecycle.md), [S3-T04](../issues/stage-3/S3-T04-business-signup-approval-and-suspension.md), [S3-T05](../issues/stage-3/S3-T05-content-submission-and-first-publication.md), [S3-T06](../issues/stage-3/S3-T06-published-content-updates-and-instant-edits.md), [S3-T07](../issues/stage-3/S3-T07-published-catalog-eligibility.md), [S3-T08](../issues/stage-3/S3-T08-media-library-and-image-processing.md), [S3-T09](../issues/stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S3-T10](../issues/stage-3/S3-T10-staged-relations-in-approvals.md), [S3-T11](../issues/stage-3/S3-T11-moderation-review-interfaces.md), [S3-T12](../issues/stage-3/S3-T12-internal-admin-notes.md), [S3-T13](../issues/stage-3/S3-T13-unpublish-archive-restore-and-slug-redirects.md), [S5-T03](../issues/stage-5/S5-T03-published-catalog-ai-projection.md). All specifications: [issue index](../issues/README.md); documentation map: [docs/README.md](../README.md).

[overview.md](overview.md) · [data-model.md](data-model.md) · [catalog-and-taxonomy.md](catalog-and-taxonomy.md) · [media-and-storage.md](media-and-storage.md) · [infrastructure-and-integrations.md](infrastructure-and-integrations.md) · [filament-panels-and-resources.md](filament-panels-and-resources.md) · [ai-search-and-mcp.md](ai-search-and-mcp.md)

## 13. Source references

[SPEC][spec] §1 L39; §2 L73, L79; §3 L87, L95; §4 L105; §8 L166–186; §9 L190, L200–206; §12 L254; §13 L270–272; §14 L295–297; §18 L389, L398; AG 9–12, AG 16–19, AG 20–23, AG 24–27, AG 36–39, AG 40–43, AG 48–51; AD43, AD49. P-D14, P-D15, P-D20–P-D23; A-01–A-04.

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
