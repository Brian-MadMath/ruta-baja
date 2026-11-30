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
pending ──approve──▶ approved ◀──reinstate──▶ suspended
   │                     ▲                      (approved ↔ suspended)
   └──reject──▶ rejected ─┘ reapplication: separately authorized transition
```

- pending → approved | rejected (admission review, S3-T04)
- approved ↔ suspended (S3-T04)
- rejected → (reapplication) — a separately authorized transition (S3-T04)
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

- `payload` (update only): validated proposed fields, `schema_version`, staged tags, accessibility and media membership. `base_snapshot` supports diff review.
- **Never in payload:** secrets, traveler data, arbitrary keys, file URLs ([SPEC][spec] L175).
- Staged tags, accessibility and media never touch public collections before approval (S3-T10).

### 4.2 Approval transaction (with amendment P-D15)

**Actor:** admin with explicit approve permission. **Authorization:** permission + not own submission + scope.

1. **Lock** the request and its subject row. Check actor, ownership, current state, `base_version` (against the subject's `content_version`) and `schema_version`. **Reject stale versions**; never silently overwrite newer edits.
2. **Validate** the proposed data, related records (ownership and eligibility), image conversion readiness, accessibility and terms.
3. **Apply** only allowlisted fields and relation changes; update `state`, `published_at` and `content_version`; switch approved media references (per OQ-14b — see below); mark the request `approved`, set `reviewed_by`, `decided_at`.
4. **Persist** the activity entry and the outbox events (search and embedding refresh, CDN and cache purge, notifications, signed webhooks) **in the same transaction** (P-D15).
5. **Commit.** Public reads see only committed values.
6. **After commit:** outbox processing dispatches external side effects. Their failure never rolls back the approval; they retry with idempotent consumers.

**Unchanged by approval:** fields outside the allowlist; availability values changed via instant edit since the request was based (the merge applies only its own explicit fields, L186).

### 4.3 Rejection

Changes **only the request** (state `rejected`, reviewer, notes, `decided_at`). The live row, slug, published media and search eligibility stay intact ([SPEC][spec] L184). Staged media of the rejected request is retired/cleaned per [media-and-storage.md](media-and-storage.md).

### Instant-edit allowlist

**Contract** ([SPEC][spec] L186): temporary closures, opening-hour exceptions, sold-out and availability flags, and operating hours may change **without** approval. Everything else — descriptions, contact, pricing, location, dates, conditions, tags, media, accessibility — requires approval. The allowlist is strict and enumerated per model in S3-T06; adding a field to it is an architecture change.

Instant edits are actions: authorize (own business, approved), validate, write, advance `content_version` only if the live published data changed, persist outbox `content.updated` where the consumer contract requires it, commit.

### PublishedCatalog eligibility

**Contract** ([SPEC][spec] L79, L184): a record is publicly eligible only when it is in live published state; its owner business is approved (and not suspended) — or it is a public Place; it is not soft-deleted; and its dates/availability are valid. Exact date and availability rules: **OQ-17**. Business profile eligibility additionally depends on OQ-08.

`PublishedCatalog` (S3-T07) is the **only** reader for public pages, AI retrieval, the deferred sitemap, trip share pages, MCP catalog reads where public scope applies, and the future API. Internal operational queries stay separate. Drafts and pending edits never leak through catalog, cache, media, full-text, embeddings, sitemap, share pages, MCP or webhooks (L398).

### 4.5 Internal notes and AI-approved notes

- Admin-only `comments` (happenv-com/filament-comments) on catalog entities; never public, never in the business panel ([SPEC][spec] L204).
- A note toggled `ai_context` must be reviewed by a **second admin** and sanitized before entering the AI projection (`approved_for_ai_by` ≠ author).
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
| Preconditions | Request `pending`, business `pending` (approve/reject); business `approved` (suspend); `suspended` (reinstate); `rejected` (reapplication, separately authorized) |
| Locks | Request and business rows |
| Writes | `businesses.status`, `approved_at`; request state; coordinated profile publication (OQ-08); activity; outbox `business.approved` / `business.suspended` |
| Post-commit | Notifications; cache/CDN purge; search/embedding removal on suspension |
| Public outcome | Approval allows eligibility (subject to OQ-08); **suspension removes all content from eligibility immediately** |
| Issue | S3-T04 |

### 5.3 Content submission and first publication

| Item | Contract |
| --- | --- |
| Actor | Business (own, approved) submits; admin approves |
| Preconditions | Record `draft` (or `rejected` for resubmission); no open request of the same kind; media converted and ready; Spanish translation present; cover alt text present |
| Transitions | draft → in_review (submit); in_review → published | rejected (decision) |
| Locks | Request + subject |
| Writes on approval | `state=published`, `published_at`, `content_version++`, media references switched, activity, outbox `content.published` |
| Post-commit | Media promotion completion/CDN (OQ-14b), search/embedding refresh, notifications, webhooks |
| Issue | S3-T05 |

Admin-authored content publication and self-review: **OQ-09**.

### 5.4 Published-content updates

| Item | Contract |
| --- | --- |
| Actor | Business (own) drafts/submits; admin decides |
| Preconditions | Record `published`; one open `update` request at most |
| Payload | Allowlisted fields + staged relations; `base_version` = current `content_version` |
| Approval | Stale `base_version` → reject as stale (never merge silently); otherwise apply allowlisted fields; do not overwrite instant-edited availability |
| Rejection | Live row unchanged |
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

- Competing approvals: the row lock + one-open-request index + `base_version` check guarantee only one decision applies; the loser fails as stale (L398).
- Stale jobs (embedding, CDN, search) are version-aware and cannot overwrite newer versions.
- External failure after commit (CDN, webhook, notification) is retried via the outbox; never rolls back the decision. Exactly-once external delivery is not claimed.
- Media promotion failure: compensation contract is **OQ-14b**; invariants in [media-and-storage.md](media-and-storage.md#promotion-invariants).

## 8. Integration dependencies

S1-T14 activity, S1-T19 outbox, S3-T02 audits, S3-T07 eligibility, S3-T08/S3-T09 media, S3-T10 staged relations, S5-T03/S5-T05 search and embeddings, S6-T02 caching, S6-T05 webhooks, S6-T06 notifications.

## 9. Security and privacy

- No self-review; approval is an action, never state editing.
- Payload excludes secrets, traveler data, arbitrary keys, file URLs.
- Outbox payloads exclude secrets and personal data.
- Unapproved content and media are inaccessible to unauthorized users, including through direct object URLs (A-04).

## 10. Planned verification

Publish, reject and concurrent-update tests ([SPEC][spec] L389); drafts and pending edits never leak (L398); rejected change keeps old live version and URL; competing approvals/stale jobs cannot overwrite; suspension removes eligibility immediately; outbox event written atomically with the domain change and absent on rollback. None has run.

## 11. Applicable unresolved decisions

| ID | Topic | Blocks |
| --- | --- | --- |
| OQ-08 | Business publication_state values and coordination | S2-T07, S3-T04, S3-T07 |
| OQ-09 | Admin-authored publication and self-review | S3-T05 |
| OQ-10 | Slug redirect mechanism | S3-T13 |
| OQ-14b | Secure media-promotion protocol | S3-T09, S3-T05 |
| OQ-17 | PublishedCatalog date/availability eligibility | S3-T07 |
| OQ-37 | Business-signup request creation timing | S1-T11, S1-T18 |
| OQ-43 | Outbox status lifecycle, unregistered consumers | S1-T19, Stage 3 producers |
| OQ-44b-MOD | Moderation settings fields | S3-T03 |
| OQ-45 | Activity-event catalog | S1-T14, S3-T04 |
| OQ-47 | Pre-approval profile editing | S1-T11, S2-T07 |
| OQ-52 | Approval payload schemas and allowlists | S3-T03, S3-T06, S3-T10 |
| OQ-20b | Integrity and legal holds | S3-T13 |

## 12. Related documents

[overview.md](overview.md) · [data-model.md](data-model.md) · [catalog-and-taxonomy.md](catalog-and-taxonomy.md) · [media-and-storage.md](media-and-storage.md) · [infrastructure-and-integrations.md](infrastructure-and-integrations.md) · [filament-panels-and-resources.md](filament-panels-and-resources.md) · [ai-search-and-mcp.md](ai-search-and-mcp.md)

## 13. Source references

[SPEC][spec] §1 L39; §2 L73, L79; §3 L87, L95; §8 L166–186; §9 L202–206; §12 L254; §14 L297; §18 L389, L398; AG 9–12, AG 16–19, AG 20–23, AG 24–27, AG 36–39, AG 40–43, AG 48–51; AD43, AD49. P-D14, P-D15, P-D20–P-D23; A-01–A-04.

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
