# S3-T06 — Published content updates and instant edits

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S3-T06 |
| Title | Published content updates and instant edits |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-3/S3-T06-published-content-updates-and-instant-edits.md` |
| Stage or milestone | Stage 3 — [Moderation and media](../../plans/stage-3-moderation-and-media.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Business (draft, submit and withdraw `update` requests on own published records; perform instant edits on the allowlist; view published data plus the pending diff); Admin (approve or reject update requests on S3-T11 surfaces). No Account-panel surface |
| Affected application areas and layers | `update` approval requests with payload (allowlisted fields, staged relations, `base_version`, `schema_version`); update approval and rejection actions; the per-model instant-edit allowlist and its action; stale-version handling under the OQ-56 decision; activity, audits (S3-T02), outbox `content.updated`; Filament action integration |

## Objective and context

- **Desired outcome:** an approved business can propose changes to its own published place, experience, event or offer through an `update` request carrying only allowlisted fields and staged relations, while the approved live record, its URL and published media stay unchanged until review (the pending update never changes them, but it does not override independent eligibility: suspension, unpublication, deletion or another eligibility restriction still removes public exposure); an authorized admin who is not the submitter can approve it — applying only the request's explicit fields when `base_version` matches; a stale moderated change is always rejected, any other mismatch is rejected while no OQ-56 exception is approved, and an availability-only preservation behaviour applies only if the S2-T06 OQ-56 decision explicitly selects it — or reject it, preserving the live record intact. Businesses can change the source-defined instant-edit allowlist (closures, opening-hour exceptions, sold-out and availability flags, operating hours) without approval, and an approval never overwrites those values.
- **Relevant existing architecture:** [moderation-and-publication.md §4.1](../../architecture/moderation-and-publication.md#41-approval-payload), [§4.2](../../architecture/moderation-and-publication.md#42-approval-transaction-with-amendment-p-d15), [§4.3](../../architecture/moderation-and-publication.md#43-moderation-concurrency-and-instant-edits), [§4.4](../../architecture/moderation-and-publication.md#44-rejection), [instant-edit allowlist](../../architecture/moderation-and-publication.md#instant-edit-allowlist), [§5.4](../../architecture/moderation-and-publication.md#54-published-content-updates), [§6](../../architecture/moderation-and-publication.md#6-ownership-and-action-sequencing), [§7](../../architecture/moderation-and-publication.md#7-failure-and-concurrency-boundaries); [media-and-storage.md — promotion invariants](../../architecture/media-and-storage.md#promotion-invariants).
- **Source authority:** [SPEC][spec] L168 (`content_version` advances only when live data changes), L170 (update payload), L174 (immutable submission), L176 (no self-review), L180 (stale versions rejected), L181 (prerequisites), L184 (rejected update keeps live version and URL; business sees published data plus pending diff), L186 (instant-edit allowlist; merge applies only explicit fields), L202 (media), L297, L389 and L398.
- **Behaviour that must be preserved:** a pending update leaves the approved live version in place (it does not unpublish it), without overriding independent eligibility rules; the OQ-56 decision resolved at S2-T06 is consumed, not reopened; the S3-T03 lifecycle and locking foundation, the S3-T10 staged relations and the S3-T09 promotion safeguards are reused.
- **Applicable approved decisions:** A-03, A-04, P-D15, B1-F01 (OQ-56 framing).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S3-T05](S3-T05-content-submission-and-first-publication.md), [S3-T11](S3-T11-moderation-review-interfaces.md) |
| Own stage entry | STAGE-3-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S3-T13](S3-T13-unpublish-archive-restore-and-slug-redirects.md), [S5-T05](../stage-5/S5-T05-dual-provider-embeddings.md) |
| Direct Class B decisions | OQ-11a, OQ-14b, OQ-43, OQ-52, OQ-56 |
| Resolution points | See the table below; each is quoted from the register |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-11 (manual accessibility of update, diff and instant-edit surfaces) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | S3-T05 and S3-T11 (and transitively the Stage 3 foundations) accepted and integrated in the authorized base; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Resolution point (register) | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- | --- |
| OQ-11a | Ready: S2-T06 (first affected) | Availability values are instant-editable per L186 | Consumed: the decided availability representation, used to enumerate the instant-edit allowlist per model | Allowlist matches the decided fields | No availability field invented |
| OQ-14b | Ready: S3-T09 (first affected) | Old approved media stays available while an edit is pending and after rejection; no eligibility before media safety | The decided promotion protocol as invoked by update approval, including shared-media locking | Tests for media replacement and rejection | No protocol chosen here |
| OQ-43 | Lifecycle: Ready: S1-T19. Each mapping: Ready of its producer or consumer | Only source events | `content.updated` as producer; whether an instant edit emits `content.updated` | Outbox rows match the decided mapping | No new event; instant-edit emission not chosen here |
| OQ-52 | Ready: S1-T18 where schema-dependent; otherwise S3-T03 (first affected) | Payload is update-only and allowlisted | The update payload schema, `schema_version` and field allowlist per model | Validation tests against the decided allowlist | No allowlist invented |
| OQ-56 | Before the first affected issue establishes versioning behaviour: Ready: S2-T06 … | Stale versions rejected; newer edits never overwritten; approval never overwrites instant-edited availability; no unapproved merge mechanism or extra version field | Consumed: whether an instant edit advances `content_version`, and whether and how an availability-only intervening change can be merged, as decided at S2-T06 | Tests for strict stale rejection and for the decided preservation behaviour | Not reopened; until the decision is applied, the interim rule (stale `base_version` fails) holds |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Drafting and submitting an `update` request on an own published record, with payload limited to the OQ-52 allowlist, staged relations (S3-T10) and staged media, carrying `base_version` = current `content_version` and `schema_version`.
  - Withdrawal of the own open `update` request.
  - Business view of published data plus the pending diff.
  - Update approval by an admin (≠ submitter): lock request and subject; strict `base_version` check; apply only the request's explicit allowlisted fields and relation changes; prerequisites (Spanish, media readiness, alt text, references); atomic media reference switch; `content_version` advance; activity; audits; outbox `content.updated`.
  - Update rejection: request `rejected`; live row, slug, URL, published media and eligibility unchanged; staged media never promoted.
  - The strict, enumerated per-model instant-edit allowlist and its action (authorize own approved business, validate, write, commit), never touching non-allowlisted fields.
  - Integration of these actions into S3-T11 surfaces.
- **Explicitly excluded:**
  - First publication (S3-T05); unpublish, archive, restore and redirects (S3-T13); admission (S3-T04).
  - Selecting a versioning field, merge algorithm, rebase or snapshot comparison (OQ-56 is consumed as decided).
  - Adding any field to the instant-edit allowlist beyond L186 (an architecture change).
  - Search, embedding, CDN, webhook and notification consumers.
- **Preserved behaviour:** the live record remains the published version while an update is pending, and stays publicly eligible only as long as the independent eligibility rules (S3-T07) allow; a rejected update leaves everything public unchanged.
- **Expected deliverables:** update and instant-edit actions, diff presentation integration, tests below.
- **Authorized documentation changes:** fixed by the scope freeze; expected only the per-model instant-edit allowlist enumeration where the scope freeze names.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | An approved business can create and submit one `update` request per own published record, containing only fields in the decided allowlist, staged relations and staged media, with `base_version` set to the current `content_version` and the `schema_version` | [MOD §5.4](../../architecture/moderation-and-publication.md#54-published-content-updates); [SPEC][spec] L170; OQ-52 |
| FR-02 | Payload keys outside the allowlist, secrets, traveler data, arbitrary keys and file URLs are rejected; another business's record (forged IDs) cannot be targeted | [SPEC][spec] L175; [MOD §4.1](../../architecture/moderation-and-publication.md#41-approval-payload) |
| FR-03 | While an update is pending the live record stays the published version with its media unchanged, and the pending update itself never removes or grants eligibility; the business sees published data plus the pending diff | [SPEC][spec] L184; [promotion invariants](../../architecture/media-and-storage.md#promotion-invariants) item 7 |
| FR-04 | A submitted update is immutable; the business may withdraw it and submit a new one | [SPEC][spec] L174 |
| FR-05 | Approval by an admin with approve permission who is not the submitter locks request and subject and rejects a stale moderated change in every case, writing nothing; while no OQ-56 exception is approved, any `base_version` that differs from the current `content_version` is rejected (interim strict rule); a newer edit is never overwritten | [MOD §4.3](../../architecture/moderation-and-publication.md#43-moderation-concurrency-and-instant-edits); [SPEC][spec] L176, L180 |
| FR-06 | Only if the OQ-56 decision made at S2-T06 explicitly approves an availability-only exception (none is approved at PRE-003, and the strict rule of FR-05 and this exception are never both mandatory), approval applies its own explicit fields without overwriting instant-edited values; no other merge, rebase or extra version field exists, and a stale request is never treated as one that must be approved | OQ-56; [SPEC][spec] L186 |
| FR-07 | A successful approval applies only allowlisted fields and relation changes, validates prerequisites (Spanish, media readiness, alt text, references), switches approved media references atomically, advances `content_version`, and writes the activity entry, audits and the `content.updated` outbox row in one transaction | [MOD §4.2](../../architecture/moderation-and-publication.md#42-approval-transaction-with-amendment-p-d15); P-D15 |
| FR-08 | Rejection sets only the request `rejected`; the live row, slug, URL, published media and eligibility stay unchanged and staged media is never promoted | [MOD §4.4](../../architecture/moderation-and-publication.md#44-rejection); [SPEC][spec] L184 |
| FR-09 | Instant edits change only the enumerated per-model allowlist values (temporary closures, opening-hour exceptions, sold-out and availability flags, operating hours) through an authorized action for the own approved business; every other field is refused. Each successful instant edit records one field audit through the S3-T02 capability in the same transaction ([P-D46](../../decisions/decision-traceability.md#812-p-d46--field-audits-of-authorized-instant-edits)): actor, record, changed fields and redacted old and new values, with no IP address or user agent; it creates no approval request, and the audit decides neither versioning (OQ-56) nor outbox emission (OQ-43) | [instant-edit allowlist](../../architecture/moderation-and-publication.md#instant-edit-allowlist); [SPEC][spec] L186; OQ-11a; P-D46 |
| FR-10 | Whether an instant edit advances `content_version` and whether it emits `content.updated` follow the OQ-56 and OQ-43 decisions; an instant edit is never lost or overwritten by a concurrent approval | OQ-56, OQ-43; [MOD §4.3](../../architecture/moderation-and-publication.md#43-moderation-concurrency-and-instant-edits) |
| FR-11 | Competing approvals of different requests on the same subject cannot both apply against the same base; shared media records are protected as OQ-14b decides | [MOD §7](../../architecture/moderation-and-publication.md#7-failure-and-concurrency-boundaries); [promotion invariants](../../architecture/media-and-storage.md#promotion-invariants) item 9 |
| FR-12 | Media-prerequisite failures abort the approval; post-commit external failures never roll it back and are recovered through the outbox; the published record never references media whose safety guarantees are unmet | [INF contract](../../architecture/infrastructure-and-integrations.md#contract-with-amendments-p-d15-p-d20-a-01); [promotion invariants](../../architecture/media-and-storage.md#promotion-invariants) item 8 |
| FR-13 | Actions are integrated into S3-T11 surfaces with per-record server-side authorization on direct routes, Livewire requests and bulk actions | [MOD §6](../../architecture/moderation-and-publication.md#6-ownership-and-action-sequencing); A-03 |
| FR-14 | A pending update never overrides independent eligibility: if the owning business is suspended, or the live record is unpublished or deleted, while an update is pending, the live record stops being publicly eligible immediately, and the pending request does not restore it | [SPEC][spec] L184; [MOD — PublishedCatalog eligibility](../../architecture/moderation-and-publication.md#publishedcatalog-eligibility) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Created here:** none expected.
- **Consumed:** catalog tables and shared columns (S2-T06…S2-T11), `approval_requests` with `payload`, `base_snapshot`, `base_version`, `schema_version` (S1-T18), staged relation storage (S3-T10), media (S3-T08/S3-T09), activity (S1-T14), audits (S3-T02), outbox (S1-T19).
- Any field the OQ-56 or OQ-52 decision requires was decided at its resolution point; none is added here without that decision.

### Models and casts

Payload validated per `schema_version`; instant-edit allowlist declared per model; `content_version` advance per OQ-56.

### Relationships

Request → subject; staged tags, accessibility and media memberships per S3-T10; media → subject.

### Constraints and indexes

Consumed: one open `update` request per subject; state CHECKs. Locks on request and subject per S3-T03.

### Services and actions

| Action | Actor | Transaction | Failure |
| --- | --- | --- | --- |
| Create/submit update | Business user, own approved business | Persist request with payload, `base_version`, `schema_version`; activity | Allowlist or ownership violation: nothing written |
| Withdraw | Business user | Request → `withdrawn` | — |
| Approve update | Admin ≠ submitter | Lock; stale check; prerequisites; apply explicit fields and relations; media switch; version; activity; audits; outbox | Stale or prerequisite failure: nothing written |
| Reject update | Admin ≠ submitter | Request → `rejected`; activity | Live record untouched |
| Instant edit | Business user, own approved business | Write allowlisted values; version and event per OQ-56/OQ-43; activity per OQ-45 | Non-allowlisted field: refused |

### Authorization and ownership

Policies per record; `BusinessContext` server-side; distinct permissions; self-review absolute.

### Filament resources and UI behaviour

Business: edit-as-request flow on published records, pending diff view, withdraw, instant-edit form limited to allowlisted fields. Admin: approve and reject on S3-T11 diff surfaces, with stale state shown in text. Component APIs established at intake.

### Events and jobs

`content.updated` on approved updates; instant-edit emission per OQ-43. Version-aware consumers must not overwrite newer versions.

### External integrations

Storage promotion (S3-T09), CDN and notifications via outbox consumers; faked in tests.

### Cache and consistency

Eligibility read-time; a pending update neither removes nor extends the live record's eligibility, which independent rules (suspension, unpublication, deletion) can still remove at any time; CDN invalidation lags without widening reachability.

### Privacy and security

Staged media and pending values never public, including by direct URL; payloads exclude prohibited content.

### Accessibility

Diff views, update forms and instant-edit forms: keyboard, focus, screen reader, changed values marked in text, not colour only (VER-11).

### Localization and formatting

Translatable fields in payloads keep per-language values; approved Spanish remains required after an update.

## Ordered implementation tasks

1. Confirm at intake that S3-T05 and S3-T11 are integrated and OQ-11a, OQ-14b, OQ-43, OQ-52 and OQ-56 are decided; enumerate the per-model instant-edit allowlist from L186 and OQ-11a.
2. Implement update request creation, submission and withdrawal with allowlist validation (FR-01…FR-04).
3. Implement update approval with mandatory stale-change rejection, the interim strict mismatch rule, and an availability-only preservation behaviour only if the S2-T06 OQ-56 decision selects it, and rejection (FR-05…FR-08, FR-11, FR-12).
4. Implement the instant-edit action (FR-09, FR-10).
5. Integrate actions and the pending diff into S3-T11 surfaces (FR-13); run accessibility checks.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Submitting an update on an own published record creates one `update` request with allowlisted payload, `base_version` and `schema_version` | Workflow test per content type | Test output | FR-01 |
| AC-02 | A payload with a non-allowlisted key, a file URL or traveler data is refused; targeting another business's record by forged ID is refused | Feature tests incl. Livewire | Test output | FR-02 |
| AC-03 | While the update is pending, `PublishedCatalog` returns the unchanged live record and media; the business view shows the live data and the pending diff | Workflow and feature test | Test output | FR-03; L184 |
| AC-04 | A submitted update cannot be edited; withdrawal and resubmission work | Workflow test | Test output | FR-04 |
| AC-05 | After another approved change advanced `content_version`, approving the older request fails as stale, writes nothing and leaves the newer live values intact | Automated (PHP 8.3, SQLite in-memory): sequential guard test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the competing operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); seed the listed fixtures on the verification database and run the read or approval the criterion describes; expected: the invariant stated in the criterion holds: one operation commits and the other blocks, fails or is rejected as stale, with no partial state; results match the criterion under PostgreSQL query semantics (time zones, JSON, soft-delete scopes, version comparison); evidence: interleaving transcript and final rows, redacted query output | Test output; operator-recorded interleaving transcript and final rows, redacted query output | FR-05; L180 |
| AC-06 | An instant edit made while an update is pending is neither lost nor overwritten: while no exception is approved, the update's approval is rejected on the mismatch and the instant-edited value stays; only if the S2-T06 decision selects an availability-only exception is the success case tested, with the instant-edited value surviving | Automated (PHP 8.3, SQLite in-memory): sequential guard test against the decided OQ-56 rule (strict case always; exception case only if selected). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the competing operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the invariant stated in the criterion holds: one operation commits and the other blocks, fails or is rejected as stale, with no partial state; evidence: interleaving transcript and final rows | Test output; operator-recorded interleaving transcript and final rows | FR-06, FR-10; OQ-56 |
| AC-07 | A successful approval applies only the request's explicit fields, advances `content_version` and writes activity, audits and one `content.updated` row in one commit; a forced rollback leaves none | Workflow and rollback tests | Test output | FR-07 |
| AC-08 | A rejected update leaves the live row, slug, URL, published media and eligibility unchanged and promotes no staged media | Workflow test | Test output; HTTP response for the live URL | FR-08; L184 |
| AC-09 | Instant edits succeed for each allowlisted field and are refused server-side for any other field, for another business and for a non-approved business (refused attempts write no audit); each successful instant edit, through the actual action, produces exactly one field-audit record via the S3-T02 capability with actor, affected record, changed fields and redacted old and new values, no IP or user agent, and no approval request; the audit itself adds no activity event, `content_version` change or outbox row (those follow OQ-45, OQ-56 and OQ-43 independently); an instant edit rolled back by a failure leaves neither the change nor an audit | Automated (PHP 8.3, SQLite in-memory): feature tests of the action with audit assertions and failure injection. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run one instant edit with the documented failure injection enabled, then without it; expected: with the injection neither the edited row nor an audit row changes; without it both commit together; evidence: before/after row counts | Test output; audit rows; operator-recorded before/after row counts | FR-09 |
| AC-10 | Two different update requests approved concurrently against the same base cannot both apply; approvals sharing media cannot both promote it | Automated (PHP 8.3, SQLite in-memory): sequential guard tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the competing operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the invariant stated in the criterion holds: one operation commits and the other blocks, fails or is rejected as stale, with no partial state; evidence: interleaving transcript and final rows | Test output; operator-recorded interleaving transcript and final rows | FR-11 |
| AC-11 | An approval with unready replacement media fails; after a successful approval a forced CDN consumer failure does not roll back and is recovered | Workflow and outbox recovery tests | Test output | FR-12 |
| AC-12 | Unauthorized users are refused on direct route, Livewire and bulk invocations; the submitter cannot approve their own update | Filament / Livewire feature tests | Test output | FR-13; L176 |
| AC-13 | Diff, update and instant-edit surfaces pass keyboard, focus, screen-reader and text-state checks | Manual accessibility verification | Checklist results | FR-13; VER-11 |
| AC-14 | With an update pending on a published record, suspending the owning business through the S3-T04 service makes `PublishedCatalog` stop returning the live record at once; separately, a test fixture that sets the record to a non-published or soft-deleted state directly has the same effect (the unpublish action itself is verified by S3-T13); the pending request does not restore eligibility in either case | Automated (PHP 8.3, SQLite in-memory): workflow test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: seed the listed fixtures on the verification database and run the read or approval the criterion describes; expected: results match the criterion under PostgreSQL query semantics (time zones, JSON, soft-delete scopes, version comparison); evidence: redacted query output | Test output; operator-recorded redacted query output | FR-14 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Allowlist and payload validation, stale-version decision (AC-02, AC-05) |
| Architecture tests | yes | Instant edits and approvals only through actions |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Ownership, forged IDs, self-review (AC-02, AC-09, AC-12) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Atomic approval with activity, audits and outbox; rollback (AC-07); independent eligibility removal while an update is pending (AC-14); on real PostgreSQL by the operator |
| Manual Redis verification (operator, after cherry-pick) | yes | Queue-dispatched post-commit recovery (AC-11) on real Redis by the operator. Automated tests use the in-process drivers, with failing fakes for fail-closed paths |
| Filament / Livewire | yes | Action and diff surfaces (AC-12) |
| Concurrency | yes | Stale approvals, instant edits during pending updates, competing approvals, shared media (AC-05, AC-06, AC-10). Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | yes | Storage, CDN, notifications (AC-11) |
| Authorized sandbox | no | Real storage verification is S3-T09's |
| Other manual verification | yes | Accessibility (AC-13) |
| Accessibility | yes | VER-11 (AC-13) |
| Dependency acceptance | no | No new package |
| Filament Blueprint | not required | Substantive Business update/instant-edit forms and Admin diff actions; P-D25 alternative if it cannot run. Under P-D49 this is not large UI work: the Blueprint guidelines apply during implementation and no separate Blueprint prompt runs |
| Security audit | required | High-risk: audit Business update and instant-edit actions, Admin update approval and rejection, self-review, allowlist enforcement and publication leakage. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-56 | B | Before the first affected issue establishes versioning behaviour: Ready: S2-T06 | Consumed; stale-change rejection always tested; strict mismatch rule tested while it applies; exception tested only if selected |
| OQ-14b | B | Ready: S3-T09 (first affected) | Old media preserved; no eligibility before safety |
| OQ-52 | B | Ready: S1-T18 where schema-dependent; otherwise S3-T03 (first affected) | No allowlist invented |
| OQ-11a, OQ-43 | B | As in the dependencies table | Consumed as decided |
| RISK-04 | — | — | At-least-once delivery |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Not applicable — no migration expected |
| Additive changes | New actions; existing published records unaffected |
| Backfills | Not applicable |
| Data integrity | Approvals transactional; stale requests fail without writes |
| Environment and configuration | Permissions seeded via S1-T02 |
| Cache and configuration refresh | Permission cache reset after permission changes |
| Workers and scheduler | Outbox processing, the S1-T19 discovery sweep and media workers must run |
| External side-effect recovery | Outbox retry; promotion compensation per OQ-14b |
| Safe rollback boundary | Hide actions in a forward fix; applied updates are not reverted by code rollback |
| Manual operational verification | On a rehearsal environment, submit and reject an update and confirm the live URL and media are unchanged |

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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [moderation-and-publication.md](../../architecture/moderation-and-publication.md#43-moderation-concurrency-and-instant-edits); [media-and-storage.md](../../architecture/media-and-storage.md#promotion-invariants) |
| Stage plan | [stage-3-moderation-and-media.md](../../plans/stage-3-moderation-and-media.md) |
| Related issues | Prerequisites [S3-T05](S3-T05-content-submission-and-first-publication.md), [S3-T11](S3-T11-moderation-review-interfaces.md); dependents [S3-T13](S3-T13-unpublish-archive-restore-and-slug-redirects.md), [S5-T05](../stage-5/S5-T05-dual-provider-embeddings.md); [S2-T06](../stage-2/S2-T06-catalog-content-foundation.md) (OQ-56 owner); [S3-T10](S3-T10-staged-relations-in-approvals.md) (staged relations) |
| Related specifications | [S2-T06](../stage-2/S2-T06-catalog-content-foundation.md); [`docs/issues/stage-3/S3-T05-content-submission-and-first-publication.md`](S3-T05-content-submission-and-first-publication.md); [`docs/issues/stage-3/S3-T10-staged-relations-in-approvals.md`](S3-T10-staged-relations-in-approvals.md) |
| Pull requests | Unassigned |
| Documentation affected | None expected beyond the per-model allowlist enumeration, as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
