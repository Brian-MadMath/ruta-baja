# S3-T05 — Content submission and first publication

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S3-T05 |
| Title | Content submission and first publication |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-3/S3-T05-content-submission-and-first-publication.md` |
| Stage or milestone | Stage 3 — [Moderation and media](../../plans/stage-3-moderation-and-media.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Business (submit own draft place, experience, event or offer; withdraw; see outcome); Admin (approve or reject first publication, integrated into S3-T11 surfaces; admin-authored content and public places per OQ-09). No Account-panel surface |
| Affected application areas and layers | Submission and first-publication actions for Place, Experience, Event and Offer; `publish` approval requests (payload-less); catalog state transitions draft → in_review → published or rejected; publication-prerequisite validation; approved media reference switch (protocol OQ-14b); activity entries; outbox `content.published`; Filament action integration |

## Objective and context

- **Desired outcome:** an approved business can submit its own draft catalog record for first publication, creating one payload-less `publish` request and moving the record to `in_review`; an authorized admin who is not the submitter can approve it — only when every publication prerequisite holds (approved Spanish translation, media conversion readiness and verification, localized cover alt text, accessibility and terms, owned and eligible references) — which publishes the record, advances `content_version`, switches approved media references atomically, and writes the activity entry and `content.published` outbox event in one transaction; or reject it, leaving the never-public record `rejected`. No record becomes publicly eligible while its media-safety guarantees are unmet. This issue also activates and verifies the experience → Place link that S2-T09 left unset.
- **Relevant existing architecture:** [moderation-and-publication.md — catalog content lifecycle](../../architecture/moderation-and-publication.md#catalog-content-lifecycle), [approval-request states](../../architecture/moderation-and-publication.md#approval-request-states), [§4.1](../../architecture/moderation-and-publication.md#41-approval-payload), [§4.2](../../architecture/moderation-and-publication.md#42-approval-transaction-with-amendment-p-d15), [§4.4](../../architecture/moderation-and-publication.md#44-rejection), [§5.3](../../architecture/moderation-and-publication.md#53-content-submission-and-first-publication), [§5.5](../../architecture/moderation-and-publication.md#55-withdrawal-and-resubmission), [§6](../../architecture/moderation-and-publication.md#6-ownership-and-action-sequencing); [media-and-storage.md — promotion invariants](../../architecture/media-and-storage.md#promotion-invariants); [infrastructure-and-integrations.md — event catalog](../../architecture/infrastructure-and-integrations.md#event-catalog-and-ownership), [consumer lifecycle](../../architecture/infrastructure-and-integrations.md#consumer-lifecycle).
- **Source authority:** [SPEC][spec] L105 (approved Spanish required at publication), L140 and L168 (content states), L144 (eligible linked Place), L170 (payload-less `publish` request), L174 (immutable submitted request), L176 (no self-review), L181 (publication prerequisites at approval), L184 (rejection), L200 (cover alt text), L202 (media staging and promotion), L297 (event catalog), L389 and L398 (publish and leakage tests).
- **Behaviour that must be preserved:** Stage 2 draft schemas and ownership (S2-T06…S2-T11); the request lifecycle, locking and self-review foundation (S3-T03); `PublishedCatalog` as the only eligibility authority (S3-T07); the media pipeline and staging safeguards (S3-T08, S3-T09); staged relations (S3-T10); the OQ-56 versioning decision resolved at S2-T06.
- **Applicable approved decisions:** A-03, A-04, P-D15, P-D21/A-02, the approved S2-T09 constraint ([Stage 2 plan §8](../../plans/stage-2-catalog.md#8-approved-s2-t09-constraint)).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S2-T08](../stage-2/S2-T08-places.md), [S2-T09](../stage-2/S2-T09-experiences.md), [S2-T10](../stage-2/S2-T10-events-and-occurrences.md), [S2-T11](../stage-2/S2-T11-offers.md), [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S3-T02](S3-T02-field-auditing-and-log-surfaces.md), [S3-T03](S3-T03-approval-request-lifecycle.md), [S3-T04](S3-T04-business-signup-approval-and-suspension.md), [S3-T07](S3-T07-published-catalog-eligibility.md), [S3-T08](S3-T08-media-library-and-image-processing.md), [S3-T09](S3-T09-storage-staging-promotion-and-cdn-purge.md), [S3-T10](S3-T10-staged-relations-in-approvals.md), [S3-T11](S3-T11-moderation-review-interfaces.md) |
| Own stage entry | STAGE-3-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S3-T06](S3-T06-published-content-updates-and-instant-edits.md), [S3-T13](S3-T13-unpublish-archive-restore-and-slug-redirects.md), [S5-T05](../stage-5/S5-T05-dual-provider-embeddings.md) |
| Direct Class B decisions | OQ-09, OQ-14b, OQ-17, OQ-43, OQ-52, OQ-56, OQ-59 |
| Resolution points | See the table below; each is quoted from the register |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-11 (manual accessibility of submission and review actions); VER-12 is owned by S3-T09 and consumed |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks; storage behaviour through S3-T09's authorized test configuration |
| Prerequisite changes present in the authorized base | All thirteen prerequisites accepted and integrated in the authorized base; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Resolution point (register) | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- | --- |
| OQ-09 | Ready: S3-T03 (first affected) | An admin never reviews their own submission | The approved workflow for admin-authored content and public places at first publication | Tests for the decided workflow, including refusal of self-review | No self-review waiver; no admin publication path until decided |
| OQ-14b | Ready: S3-T09 (first affected) | Promotion invariants 1–9 | The decided promotion protocol as invoked by first-publication approval (ordering relative to the eligibility-granting commit, shared-record locking, compensation) | Tests showing no eligibility before media safety and recovery from promotion failure | No promotion ordering or lock design chosen here |
| OQ-17 | Ready: S3-T07 (first affected) | One eligibility projection | The decided date and availability rules applied when a newly published record is read; under the refined OQ-17 scope (P-D43), the behaviour when a validly linked Place later loses eligibility is decided for S3-T07 and consumed here — this issue enforces only the write-time rule that a link targets an eligible same-owner or public Place (FR-11) | Eligibility tests on published records | Rules consumed from S3-T07, not redefined |
| OQ-43 | Lifecycle: Ready: S1-T19. Each mapping: Ready of its producer or consumer | Only source events; late consumers do not lose events | `content.published` as producer, and the late-consumer contract for events committed before S5-T05 exists | Outbox rows and the decided retention/replay behaviour | No new event; no replay mechanism chosen here |
| OQ-52 | Ready: S1-T18 where schema-dependent; otherwise S3-T03 (first affected) | Payload is update-only | How a payload-less `publish` request identifies its reviewed media set | Tests showing the reviewed media set is exactly what is promoted | No media association invented for `publish` requests |
| OQ-56 | Before the first affected issue establishes versioning behaviour: Ready: S2-T06 … | Stale versions rejected | Consumed: the versioning decision made at S2-T06, applied to the `content_version` advance at first publication | Tests aligned with the decision | Not reopened here |
| OQ-59 | Ready: S3-T04 (first affected) | No rejected → published transition | Resubmission of rejected content, as decided | Tests for the decided resubmission behaviour | No resubmission transition until decided |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Submission by an approved business of its own `draft` place, experience, event or offer: creates one `publish` request (no payload) and transitions draft → in_review; refused if an open request of the same kind exists or if the business is not approved.
  - Withdrawal of the business's own open `publish` request (→ `withdrawn`) and the record's return to its pre-submission editable state as the lifecycle defines.
  - Admin approval of first publication through the S3-T03 lifecycle: lock request and subject, enforce absolute self-review refusal, validate publication prerequisites, apply `state=published`, `published_at`, `content_version` advance, atomic approved media reference switch, activity, outbox `content.published`.
  - Admin rejection: request `rejected`, record in_review → `rejected`; staged media never promoted.
  - Activation and verification of the experience → Place reference left unset by S2-T09: a link is accepted only to a Place that `PublishedCatalog` reports eligible and that is same-owner or public.
  - Integration of submit, withdraw, approve and reject actions into the S3-T11 Business and Admin surfaces.
- **Explicitly excluded:**
  - Updates to published records and instant edits (S3-T06); unpublish, archive, restore, republication and slug redirects (S3-T13); admission decisions (S3-T04).
  - Eligibility rules (S3-T07); media processing and promotion protocol (S3-T08, S3-T09); staged relation mechanics (S3-T10); review listings and diffs (S3-T11).
  - Search, embeddings, CDN, webhook and notification consumers (S5-T05, S6-T02, S6-T05, S6-T06).
  - Requiring publication prerequisites at submission time where the source places them at approval.
- **Preserved behaviour:** drafts and pending submissions never leak; rejected never-published content has no live row, URL or published media to preserve.
- **Expected deliverables:** submission, withdrawal and first-publication actions; their panel integration; tests below.
- **Authorized documentation changes:** fixed by the scope freeze; expected none.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | An approved business can submit its own `draft` record of any of the four content types; the action creates exactly one `publish` request with no payload and transitions the record draft → in_review | [MOD §5.3](../../architecture/moderation-and-publication.md#53-content-submission-and-first-publication); [SPEC][spec] L168, L170 |
| FR-02 | Submission is refused for another business's record (forged identifiers included), for a business that is not approved, for a record not in `draft`, and when an open request of the same kind exists | [SPEC][spec] L176; [MOD — approval-request states](../../architecture/moderation-and-publication.md#approval-request-states) |
| FR-03 | Submission does not require the publication prerequisites (Spanish, media readiness, alt text) unless the source requires them at submission; they are checked at approval | [MOD §4.2](../../architecture/moderation-and-publication.md#42-approval-transaction-with-amendment-p-d15) step 2; [SPEC][spec] L181 |
| FR-04 | A submitted request is immutable; the business can withdraw its own open request, and further changes mean withdraw and resubmit | [SPEC][spec] L174; [MOD §5.5](../../architecture/moderation-and-publication.md#55-withdrawal-and-resubmission) |
| FR-05 | Approval is performed only by an admin with the explicit approve permission who is not the submitter; for admin-authored content and public places the OQ-09 workflow applies and never waives self-review | [SPEC][spec] L176; OQ-09 |
| FR-06 | Approval locks the request and the subject and fails without writing if any publication prerequisite is unmet: approved Spanish translation, media conversion readiness and verification, localized cover alt text, accessibility and terms, ownership and eligibility of referenced records | [SPEC][spec] L105, L181, L200; [MOD §5.3](../../architecture/moderation-and-publication.md#53-content-submission-and-first-publication) |
| FR-07 | A successful approval sets `state=published`, `published_at`, advances `content_version` per the OQ-56 decision, switches approved media references atomically, and writes the activity entry and the `content.published` outbox row in the same transaction | [MOD §4.2](../../architecture/moderation-and-publication.md#42-approval-transaction-with-amendment-p-d15); P-D15 |
| FR-08 | The record never becomes publicly eligible while any referenced media lacks its required safety guarantees, and media is never treated as safe merely because an object exists at a public storage key | [media promotion invariants](../../architecture/media-and-storage.md#promotion-invariants) items 2, 8; OQ-14b |
| FR-09 | The reviewed media set promoted on approval is exactly the set identified for the `publish` request under the OQ-52 decision; no other staged object is promoted | [MOD §4.1](../../architecture/moderation-and-publication.md#41-approval-payload); OQ-52 |
| FR-10 | Rejection sets the request `rejected` and the record in_review → `rejected`; nothing becomes public and staged media is never promoted. Resubmission of rejected content exists only as OQ-59 decides | [MOD §4.4](../../architecture/moderation-and-publication.md#44-rejection); OQ-59 |
| FR-11 | An experience's `place_id` is accepted only when the Place is eligible through `PublishedCatalog` and same-owner or public; this activates the behaviour S2-T09 left unset, with no eligibility bypass | [SPEC][spec] L144; [Stage 2 plan §8](../../plans/stage-2-catalog.md#8-approved-s2-t09-constraint) |
| FR-12 | Competing decisions are serialized: two approvals of the same request, or approval racing withdrawal, result in exactly one outcome; shared media records referenced by different requests are protected as OQ-14b decides | [MOD §7](../../architecture/moderation-and-publication.md#7-failure-and-concurrency-boundaries); [promotion invariants](../../architecture/media-and-storage.md#promotion-invariants) item 9 |
| FR-13 | Media-prerequisite failures abort the approval transaction; post-commit external failures (CDN, notifications, indexing) never roll back the publication and are recovered through the outbox | [INF contract](../../architecture/infrastructure-and-integrations.md#contract-with-amendments-p-d15-p-d20-a-01) items 3–5, 7 |
| FR-14 | The actions are integrated into the S3-T11 surfaces with per-record server-side authorization on direct routes, Livewire requests and bulk actions; no direct state-editing control exists | [MOD §6](../../architecture/moderation-and-publication.md#6-ownership-and-action-sequencing); A-03 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Created here:** none expected.
- **Consumed:** `places`, `experiences`, `events`, `offers` (S2-T08…S2-T11, shared columns S2-T06: `state`, `published_at`, `content_version`); `approval_requests` (S1-T18); media records (S3-T08) and staging state (S3-T09); activity log (S1-T14); `outbox_events` (S1-T19).
- Any column or table the OQ-52 or OQ-14b answer requires is a decision for intake, not an implementation choice.

### Models and casts

Content state transitions use the S2-T06 state classes; this issue adds the submit, approve, reject and withdraw-related transitions executed only by actions.

### Relationships

Experience → Place (nullable; activated here); content → business; request → subject (`approvable`); media → subject and request association per OQ-52.

### Constraints and indexes

Consumed: one open request per (approvable, kind); state CHECKs; FKs. Locks on request and subject per the S3-T03 foundation.

### Services and actions

| Action | Actor | Preconditions | Transaction | After commit |
| --- | --- | --- | --- | --- |
| Submit | Business user of an approved business | Own record `draft`; no open `publish` request | Create `publish` request; record → in_review; activity | None |
| Withdraw | Business user | Own open request | Request → `withdrawn`; record per lifecycle; activity | None |
| Approve first publication | Admin, approve permission, ≠ submitter | Request `pending`; record in_review | Lock; validate prerequisites; apply; media reference switch; activity; outbox `content.published` | Consumers: CDN, notifications, indexing |
| Reject first publication | Admin, reject permission, ≠ submitter | Request `pending` | Lock; request `rejected`; record `rejected`; activity | Notifications |

### Authorization and ownership

`BusinessContext` resolves ownership server-side; policies authorize per record; approve and reject permissions are distinct stable keys; self-review is enforced in the action.

### Filament resources and UI behaviour

Business panel: a submit action on own draft records and withdraw in "My submissions" (S3-T11). Admin panel: approve and reject on the S3-T11 approval surfaces, with a prerequisite checklist presented from server-side validation results. Exact component APIs are established at intake.

### Events and jobs

`content.published` only, written in the approval transaction. Late consumers (for example S5-T05) must not lose events committed before they exist; the mechanism is OQ-43's.

### External integrations

Storage promotion through S3-T09's adapter; CDN and notifications through outbox consumers; all faked in automated tests.

### Cache and consistency

Eligibility is read-time (S3-T07). Approval commits make the record eligible only when media safety holds; CDN invalidation may lag without widening reachability.

### Privacy and security

Unapproved content and staged media remain inaccessible, including by direct object URL. Outbox payloads carry identifiers only. Requests carry no secrets, traveler data, arbitrary keys or file URLs.

### Accessibility

Submit, withdraw, approve and reject dialogs and the prerequisite checklist: keyboard, focus, screen reader, text state indicators, errors in text (VER-11).

### Localization and formatting

Missing approved Spanish blocks publication with a translated explanation; other languages are optional with fallback.

## Ordered implementation tasks

1. Confirm at intake that prerequisites are integrated and OQ-09, OQ-14b, OQ-17, OQ-43, OQ-52, OQ-56 and OQ-59 are decided.
2. Implement submission and withdrawal with ownership and state checks (FR-01…FR-04).
3. Implement first-publication approval and rejection with prerequisite validation, media reference switch, activity and outbox (FR-05…FR-10, FR-13).
4. Activate and verify the experience → Place link (FR-11).
5. Add concurrency protection tests for competing decisions and shared media (FR-12).
6. Integrate actions into the S3-T11 surfaces (FR-14); run accessibility checks.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Submitting an own draft creates one payload-less `publish` request and the record is `in_review` | Workflow test for each of the four content types | Test output | FR-01 |
| AC-02 | Submission is refused for another business's record (forged ID), for a pending or suspended business, for a non-draft record, and when an open request exists | Feature tests incl. direct route and Livewire | Test output | FR-02 |
| AC-03 | A draft lacking Spanish or cover alt text can be submitted; the approval of the same request fails until they are present | Workflow test | Test output | FR-03, FR-06 |
| AC-04 | A submitted request cannot be edited; the business can withdraw it and resubmit a new request | Workflow test | Test output | FR-04 |
| AC-05 | The submitter cannot approve or reject their own request in any role; admin-authored content follows the OQ-09 workflow without self-review | Feature tests | Test output | FR-05; L176 |
| AC-06 | Approval with unprocessed media, missing cover alt text, missing Spanish or an ineligible reference fails and leaves the record in_review with no outbox row | Workflow tests per prerequisite | Test output | FR-06 |
| AC-07 | A successful approval publishes the record, advances `content_version`, switches media references and writes one activity entry and one `content.published` row in one commit; a forced rollback leaves none of them | Automated (PHP 8.3, SQLite in-memory): workflow and rollback tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the action with the documented failure injection enabled, then without it; seed the listed fixtures on the verification database and run the read or approval the criterion describes; expected: with the injection every listed table is unchanged; without it every listed row commits together; results match the criterion under PostgreSQL query semantics (time zones, JSON, soft-delete scopes, version comparison); evidence: before/after row counts per table, redacted query output | Test output; operator-recorded before/after row counts per table, redacted query output | FR-07; P-D15 |
| AC-08 | Before media safety is met, the record is not returned by `PublishedCatalog`, and its staged objects return no content by direct URL | Integration test with S3-T09 test storage | Test output; HTTP responses | FR-08; VER-12 (consumed) |
| AC-09 | Only the media identified for the request under OQ-52 is promoted; another staged object of the same subject is not | Workflow test | Test output; media state | FR-09 |
| AC-10 | Rejection leaves the record `rejected`, nothing eligible and no promoted media; resubmission behaves only as OQ-59 decides | Workflow test | Test output | FR-10 |
| AC-11 | Linking an experience to an ineligible Place or another business's private Place is refused; linking to an eligible same-owner or public Place succeeds | Feature tests | Test output | FR-11; L144 |
| AC-12 | Two concurrent approvals of one request, or approval racing withdrawal, yield exactly one outcome; competing approvals referencing the same media cannot both promote it | Automated (PHP 8.3, SQLite in-memory): sequential guard tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the competing operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the invariant stated in the criterion holds: one operation commits and the other blocks, fails or is rejected as stale, with no partial state; evidence: interleaving transcript and final rows | Test output; operator-recorded interleaving transcript and final rows | FR-12 |
| AC-13 | With the CDN or notification consumer failing after commit, the record stays published and the event is processed after recovery | Outbox recovery test | Test output | FR-13 |
| AC-14 | Unauthorized users do not see the actions and are refused on direct route, Livewire and bulk invocation; drafts and pending submissions never appear in public reads | Filament / Livewire and leakage tests | Test output | FR-14; L398 |
| AC-15 | Submission and review dialogs pass keyboard, focus, screen-reader and text-state checks | Manual accessibility verification | Checklist results | FR-14; VER-11 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Prerequisite evaluation and state guards (AC-03, AC-06) |
| Architecture tests | yes | Transitions only through actions; resources call actions |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Ownership, forged IDs, self-review, Place link (AC-02, AC-05, AC-11) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Atomic publication with activity and outbox, rollback (AC-07) on real PostgreSQL by the operator |
| Manual Redis verification (operator, after cherry-pick) | yes | Queue-dispatched post-commit processing and recovery (AC-13) on real Redis by the operator. Automated tests use the in-process drivers, with failing fakes for fail-closed paths |
| Filament / Livewire | yes | Action visibility and authorization (AC-14) |
| Concurrency | yes | Competing decisions and shared media (AC-12). Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | yes | Storage, CDN and notifications faked; S3-T09 test storage for direct-URL checks (AC-08, AC-13) |
| Authorized sandbox | no | Real storage verification is S3-T09's VER-12 |
| Other manual verification | yes | Accessibility (AC-15) |
| Accessibility | yes | VER-11 (AC-15) |
| Dependency acceptance | no | No new package |
| Filament Blueprint | not required | Substantive action integration on Business and Admin surfaces; P-D25 alternative if it cannot run. Under P-D49 this is not large UI work: the Blueprint guidelines apply during implementation and no separate Blueprint prompt runs |
| Security audit | required | High-risk: audit Business submission and Admin approval actions, self-review, ownership, publication leakage and media direct-URL boundaries. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-14b | B | Ready: S3-T09 (first affected) | No eligibility before media safety in any protocol |
| OQ-52 | B | Ready: S1-T18 where schema-dependent; otherwise S3-T03 (first affected) | No invented media association |
| OQ-59 | B | Ready: S3-T04 (first affected) | No resubmission path until decided |
| OQ-09, OQ-17, OQ-43, OQ-56 | B | As in the dependencies table | Consumed as decided |
| RISK-04 | — | — | At-least-once delivery; idempotent consumers |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Not applicable unless an OQ-52 or OQ-14b answer requires schema, decided at intake |
| Additive changes | New actions; existing drafts stay drafts |
| Backfills | Not applicable |
| Data integrity | Publication is transactional with activity and outbox |
| Environment and configuration | Approve and reject permissions seeded via S1-T02 |
| Cache and configuration refresh | Permission cache reset after permission changes |
| Workers and scheduler | Outbox processing and the S1-T19 discovery sweep must run; media queue workers (S3-T08) must run for readiness |
| External side-effect recovery | CDN, notification and promotion compensation per S1-T19 and OQ-14b |
| Safe rollback boundary | Hide actions in a forward fix; published records are unpublished only through S3-T13 |
| Manual operational verification | Publish a test record on a rehearsal environment and check direct-URL denial of staged media |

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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [moderation-and-publication.md](../../architecture/moderation-and-publication.md); [media-and-storage.md](../../architecture/media-and-storage.md#promotion-invariants); [infrastructure-and-integrations.md](../../architecture/infrastructure-and-integrations.md#event-catalog-and-ownership) |
| Stage plan | [stage-3-moderation-and-media.md](../../plans/stage-3-moderation-and-media.md) |
| Related issues | Prerequisites listed above; dependents [S3-T06](S3-T06-published-content-updates-and-instant-edits.md), [S3-T13](S3-T13-unpublish-archive-restore-and-slug-redirects.md), [S5-T05](../stage-5/S5-T05-dual-provider-embeddings.md) |
| Related specifications | [S2-T09](../stage-2/S2-T09-experiences.md); [S2-T06](../stage-2/S2-T06-catalog-content-foundation.md); [S1-T19](../stage-1/S1-T19-transactional-outbox.md); [`docs/issues/stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md`](S3-T09-storage-staging-promotion-and-cdn-purge.md) |
| Pull requests | Unassigned |
| Documentation affected | None expected |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
