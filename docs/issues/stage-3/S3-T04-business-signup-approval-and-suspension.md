# S3-T04 — Business signup approval and suspension

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S3-T04 |
| Title | Business signup approval and suspension |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-3/S3-T04-business-signup-approval-and-suspension.md` |
| Stage or milestone | Stage 3 — [Moderation and media](../../plans/stage-3-moderation-and-media.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (admission decisions, suspension and reinstatement actions integrated into the S3-T11 review interfaces); Business (the business user's own admission outcome and confinement, read-only). No Account-panel surface |
| Affected application areas and layers | Admission domain actions (approve, reject, reapplication under OQ-59, suspend, reinstate); `businesses` status and approval timestamps; the `business_signup` request decision; coordinated profile publication (OQ-08); activity entries; outbox events `business.approved` and `business.suspended`; session revocation invocation (OQ-46); Filament action integration on existing S3-T11 surfaces |

## Objective and context

- **Desired outcome:** an authorized admin, who is never the registrant, can approve or reject a pending business's sign-up through a locked, transactional action that changes the request and `businesses.status` together with the activity entry and outbox event; can suspend an approved business so that **all** of its content leaves public eligibility at the moment of commit (enforced by `PublishedCatalog` reads, not by asynchronous index removal) and its users' sessions are revoked with authorization failing closed; and can reinstate a suspended business. Reapplication after rejection is implemented only in the form the OQ-59 decision approves; no direct rejected → approved transition exists.
- **Relevant existing architecture:** [moderation-and-publication.md — business admission lifecycle](../../architecture/moderation-and-publication.md#business-admission-lifecycle), [business profile publication](../../architecture/moderation-and-publication.md#business-profile-publication), [§4.4 rejection](../../architecture/moderation-and-publication.md#44-rejection), [§5.2](../../architecture/moderation-and-publication.md#52-admission-review-approval-rejection-reapplication-suspension-stage-3), [§6 action sequencing](../../architecture/moderation-and-publication.md#6-ownership-and-action-sequencing); [identity-and-authorization.md §4.6](../../architecture/identity-and-authorization.md#46-abuse-protection-and-session-security), [§7.2](../../architecture/identity-and-authorization.md#72-type-role-or-status-change); [infrastructure-and-integrations.md — event catalog](../../architecture/infrastructure-and-integrations.md#event-catalog-and-ownership); [media-and-storage.md — promotion invariants](../../architecture/media-and-storage.md#promotion-invariants).
- **Source authority:** [SPEC][spec] L168 (admission states and transitions), L109 (sign-up approval coordinated with profile publication), L176 (approval is an action; no self-review), L184 (rejection and immediate suspension), L136 and L399 (session revocation on status change), L202 (media staging and promotion), L297 (event catalog).
- **Behaviour that must be preserved:** pending businesses stay confined (S1-T04); the complete `businesses` and `approval_requests` schemas remain S1-T17's and S1-T18's; the eligibility rules remain S3-T07's single authority; outbox persistence and recovery remain S1-T19's; review listings remain S3-T11's.
- **Applicable approved decisions:** A-03 (actions introduced only with their safeguards), A-04 (media safety), A-07 (no business-closure lifecycle invented), P-D15 (outbox in the decision transaction), P-D21/A-02 (single approval mechanism).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T06](../stage-1/S1-T06-core-authentication-and-abuse-protection.md), [S2-T07](../stage-2/S2-T07-business-profiles.md), [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S3-T02](S3-T02-field-auditing-and-log-surfaces.md), [S3-T03](S3-T03-approval-request-lifecycle.md), [S3-T07](S3-T07-published-catalog-eligibility.md), [S3-T09](S3-T09-storage-staging-promotion-and-cdn-purge.md), [S3-T10](S3-T10-staged-relations-in-approvals.md), [S3-T11](S3-T11-moderation-review-interfaces.md) |
| Own stage entry | STAGE-3-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S3-T05](S3-T05-content-submission-and-first-publication.md) |
| Direct Class B decisions | OQ-45, OQ-46, OQ-08, OQ-47, OQ-21, OQ-25b, OQ-37, OQ-43, OQ-59 |
| Resolution points | See the table below; each is quoted from the register |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-16 (Redis session revocation, as a revocation consumer); VER-11 (manual accessibility of the integrated actions) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | All nine prerequisites accepted and integrated in the authorized base; to be confirmed at intake, never assumed from the existence of their specifications |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Resolution point (register) | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- | --- |
| OQ-45 | Ready: S1-T14 (first affected). If registration requires an activity event, the optional edge S1-T11 → S1-T14 applies | Explicit activity events for admission decisions | Which admission, rejection, reapplication, suspension and reinstatement events the approved catalog requires | The approved catalog entries this issue writes | No event names or properties invented beyond the catalog |
| OQ-46 | Ready: S1-T06 (first affected; establishes the mechanism) … S3-T04 (business status changes such as suspension) … each needs the resolved mechanism at its own Ready | Revocation on status change; authorization fails closed | Invocation of the established mechanism when a business is suspended (and on any other admission status change that requires it) | Automated fail-closed test with a failing invalidation fake; manual (Redis) check of real revocation, including a failed invalidation | No revocation mechanism designed here |
| OQ-08 | Ready: S1-T17 (first affected) | Sign-up approval and profile publication are coordinated | The approved `publication_state` coordination applied on approval, suspension and reinstatement | Tests showing the decided coordination | No profile publication transition chosen here |
| OQ-47 | Ready: S1-T11 (first affected) | Pre-approval editing is bounded | What the decided pre-approval edit boundary means at decision time (the reviewed profile content) | Review of the decided boundary against the approval action | No new edit permission introduced |
| OQ-21 | Resolved or explicitly deferred before S3-T04 becomes Ready | Closure is not an admission state and is not invented under traveler erasure | Whether a closure lifecycle exists in Phase 1, or its explicit deferral | Recorded decision or deferral | No closure state, action or transition implemented here |
| OQ-25b | Before the affected eligibility or caching contract is implemented: Ready: S3-T07 (first affected); S7 issues verify | Cached results never extend visibility past suspension | The approved invalidation contract invoked by suspension and approval | Test that suspension is reflected immediately in eligibility-safe reads | No cache strategy designed here |
| OQ-37 | Ready: S1-T18 (first affected) | Single signup request; no temporary mechanism | The request creation point (and therefore the request state reviewed here) | Tests aligned with the decided creation point | Review logic does not assume a creation point |
| OQ-43 | Lifecycle: Ready: S1-T19. Each mapping: Ready of its producer or consumer | Only the five source events; reinstatement and reapplication have no dedicated event | The mapping of reinstatement and reapplication onto the source-defined catalog, if any | Recorded mapping; outbox rows match it | No new event name; no mapping chosen here |
| OQ-59 | Ready: S3-T04 (first affected) | Rejection-by-kind contract; no direct rejected-to-approved transition | The reapplication target state and mechanism (return to `pending`, new `business_signup` request, or both) | Recorded decision; tests for the decided transition | No reapplication transition implemented until decided |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Approve sign-up: pending request and pending business → request `approved`, business `approved`, `approved_at` set, coordinated profile publication per OQ-08, activity entry, outbox `business.approved` — one transaction with locks on the request and the business.
  - Reject sign-up: request `rejected`, business `pending` → `rejected`; no public exposure; staged sign-up media never promoted.
  - Reapplication from `rejected`, only as OQ-59 decides.
  - Suspend: `approved` → `suspended`, activity entry, outbox `business.suspended`; immediate loss of eligibility for the business and all of its content through `PublishedCatalog`; session revocation of the business's users after commit, with fail-closed authorization regardless of revocation outcome.
  - Reinstate: `suspended` → `approved`, activity entry; outbox mapping per OQ-43.
  - Media-safety prerequisites for any coordinated profile publication on approval: the profile cannot become publicly eligible while its required media-safety guarantees are unmet.
  - Integration of these actions into the existing S3-T11 Admin review interfaces, shown only to authorized admins and only for valid source states.
- **Explicitly excluded:**
  - Review listings, diffs and filters (S3-T11); the general request lifecycle and locking foundation (S3-T03); staged relations (S3-T10); the eligibility rules themselves (S3-T07); media processing and promotion protocol (S3-T08, S3-T09; OQ-14b).
  - Content submission, first publication, updates and unpublication (S3-T05, S3-T06, S3-T13).
  - Any business-account closure lifecycle (OQ-21); any direct rejected → approved transition; notification, webhook, search and cache consumers (S5-T05, S6-T02, S6-T05, S6-T06).
- **Preserved behaviour:** pending confinement (S1-T04); one open request per (approvable, kind); payload-less `business_signup` requests; live content untouched by rejection of a sign-up.
- **Expected deliverables:** admission actions, their Admin action integration, tests listed below, and recorded OQ answers where the scope freeze names.
- **Authorized documentation changes:** fixed by the scope freeze; expected none beyond recording the OQ-59 and OQ-43 mapping answers where the scope freeze names.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Approving a pending `business_signup` request, by an admin holding the explicit approve permission who is not the registrant, sets the request `approved` (with `reviewed_by`, `decided_at`) and the business `approved` (with `approved_at`) in one transaction that locks the request and the business | [SPEC][spec] L168, L176; [MOD §5.2](../../architecture/moderation-and-publication.md#52-admission-review-approval-rejection-reapplication-suspension-stage-3) |
| FR-02 | Self-review is refused absolutely: the registrant, or any admin who submitted the request, cannot approve or reject it, whatever their permissions | [SPEC][spec] L176 |
| FR-03 | Rejecting a pending sign-up sets the request `rejected` and the business `pending` → `rejected`; no profile or content becomes eligible, and staged sign-up media is never promoted | [MOD §4.4](../../architecture/moderation-and-publication.md#44-rejection); [SPEC][spec] L168, L184 |
| FR-04 | No transition leads directly from `rejected` to `approved`; reapplication exists only in the form the OQ-59 decision approves, and until then no reapplication action is exposed | [MOD — admission lifecycle](../../architecture/moderation-and-publication.md#business-admission-lifecycle); OQ-59 |
| FR-05 | Approval applies the OQ-08 coordination between admission and profile publication; the profile becomes publicly eligible only when the required media-safety guarantees of its referenced media are met | [SPEC][spec] L109; [media promotion invariants](../../architecture/media-and-storage.md#promotion-invariants) item 8; OQ-08 |
| FR-06 | Suspending an approved business sets `suspended` and, from the moment of commit, `PublishedCatalog` excludes the business and all of its content; this does not wait for any asynchronous index, CDN or cache processing | [SPEC][spec] L184; [MOD — PublishedCatalog eligibility](../../architecture/moderation-and-publication.md#publishedcatalog-eligibility); OQ-25b |
| FR-07 | After a suspension (and any other status change the OQ-46 decision covers) commits, the business's users' sessions are revoked through the OQ-46 mechanism; if invalidation is delayed or fails, a surviving session still cannot reach catalog-management capabilities, because panel admission and policies recheck the current business status | [IDN §4.6](../../architecture/identity-and-authorization.md#46-abuse-protection-and-session-security); [SPEC][spec] L136, L399; OQ-46 |
| FR-08 | Reinstating a suspended business returns it to `approved`; eligibility of its content is again decided by read-time `PublishedCatalog` checks | [MOD — admission lifecycle](../../architecture/moderation-and-publication.md#business-admission-lifecycle) |
| FR-09 | Each decision writes its approved activity entry (OQ-45) and, where source-defined, its outbox event — `business.approved` on approval, `business.suspended` on suspension — in the same transaction; reinstatement and reapplication emit only what the OQ-43 mapping approves, and no new event name exists | [MOD §4.6](../../architecture/moderation-and-publication.md#46-activity-audit-and-outbox); [INF event catalog](../../architecture/infrastructure-and-integrations.md#event-catalog-and-ownership); P-D15 |
| FR-10 | External side effects (notifications, cache and CDN purge, index changes) run only after commit through outbox consumers; their failure never rolls back a decision and is recovered by S1-T19's retry and discovery | [INF contract](../../architecture/infrastructure-and-integrations.md#contract-with-amendments-p-d15-p-d20-a-01) items 3–5, 7 |
| FR-11 | Every action validates the source state (approve/reject: request `pending` and business `pending`; suspend: `approved`; reinstate: `suspended`) and refuses otherwise; competing decisions on the same request are serialized so only one applies | [MOD §5.2](../../architecture/moderation-and-publication.md#52-admission-review-approval-rejection-reapplication-suspension-stage-3), [§7](../../architecture/moderation-and-publication.md#7-failure-and-concurrency-boundaries) |
| FR-12 | The actions are exposed on the existing S3-T11 Admin interfaces only to admins with the corresponding permission; direct route, Livewire and bulk invocations are authorized server-side per record; no direct state-editing control exists | [MOD §6](../../architecture/moderation-and-publication.md#6-ownership-and-action-sequencing); A-03 |
| FR-13 | No business-account closure state or action is introduced; closure is handled only as OQ-21 decides or defers | OQ-21; A-07 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Created here:** none. The issue writes existing columns only.
- **Consumed:** `businesses` (`status`, `approved_at`, `publication_state` — schema S1-T17, values OQ-08), `approval_requests` (S1-T18), activity log (S1-T14), `outbox_events` (S1-T19), media records (S3-T08) for the media-safety check.
- **Unresolved representations:** none owned here; OQ-08 values are consumed.
- A schema change found necessary at intake (for example by the OQ-59 or OQ-21 answer) is a new decision, not an implementation choice.

### Models and casts

`Business` admission states and the `ApprovalRequest` states use the S1-T16/S1-T17/S1-T18 state foundations; this issue adds the authorized transitions only, executed by actions. No direct attribute assignment of `status` from input.

### Relationships

Consumed: business ↔ users (S1-T17 unique user → business), business ↔ content (S2-T07…S2-T11) for eligibility, request ↔ business (`approvable` morph and `business_id`).

### Constraints and indexes

Consumed: the one-open-request partial unique index (S1-T18); status CHECK (S1-T17). Locks are row locks on the request and the business inside the decision transaction; the exact lock statements follow the S3-T03 locking foundation.

### Services and actions

| Action | Actor and authorization | Preconditions | Transaction | After commit |
| --- | --- | --- | --- | --- |
| Approve sign-up | Admin, approve permission, ≠ submitter | Request and business `pending` | Lock request + business; validate profile media safety for coordinated publication; set states; activity; outbox `business.approved` | Notifications, cache/CDN purge, indexing via consumers |
| Reject sign-up | Admin, reject permission, ≠ submitter | Request and business `pending` | Lock; set request `rejected`, business `rejected`; activity | Notifications |
| Reapplication | Per OQ-59 | Business `rejected` | Per OQ-59 | Per OQ-59 |
| Suspend | Admin, suspend permission | Business `approved` | Lock business; set `suspended`; activity; outbox `business.suspended` | Session revocation (OQ-46); cache/CDN purge; index removal via consumers |
| Reinstate | Admin, reinstate permission | Business `suspended` | Lock; set `approved`; activity; outbox per OQ-43 | Consumers per OQ-43 mapping |

Failure boundaries: a media-safety prerequisite failure aborts the approval transaction and nothing is written; a post-commit external failure leaves the committed decision intact and is retried.

### Authorization and ownership

Permissions are the stable multi-panel keys (S1-T02); policies (S1-T17) authorize per record; `BusinessContext` is never trusted from input. The absolute self-review rule is enforced in the action, not only in the UI. Business users see only their own business's outcome.

### Filament resources and UI behaviour

Actions are added to the S3-T11 Admin approval and business review surfaces: approve, reject, suspend, reinstate (and reapplication once decided), each with a confirmation, a required reason field where the scope freeze requires one, and visibility limited to valid states and permitted admins. Exact component APIs are established against the installed Filament version at intake.

### Events and jobs

Outbox events `business.approved` and `business.suspended` only; reinstatement and reapplication per OQ-43. Consumers are idempotent on `event_id`; delivery is at-least-once.

### External integrations

None called inside the transaction. Post-commit consumers (notifications, CDN) use fakes in tests.

### Cache and consistency

Eligibility is decided at read time by `PublishedCatalog` (S3-T07); suspension is effective immediately even if cache invalidation lags. The invalidation contract is OQ-25b's; this issue invokes it and proves immediate exclusion.

### Privacy and security

No registrant data beyond what review requires is displayed; reasons recorded in activity entries contain no secrets; outbox payloads contain identifiers only (S1-T19 allowlist). Session revocation failure never grants stale access.

### Accessibility

Action modals and confirmation dialogs: keyboard operation, focus trapping and return, text state indicators, labelled reason fields, errors described in text (VER-11).

### Localization and formatting

Action labels, confirmations and outcome messages are translatable; status labels never rely on colour alone.

## Ordered implementation tasks

1. Confirm at intake that all prerequisites are integrated and that OQ-08, OQ-21, OQ-25b, OQ-37, OQ-43, OQ-45, OQ-46, OQ-47 and OQ-59 are decided (or OQ-21 explicitly deferred).
2. Implement approve and reject actions with locks, self-review enforcement, state validation, media-safety check, activity and outbox writes (FR-01…FR-03, FR-05, FR-09, FR-11).
3. Implement suspension and reinstatement with immediate eligibility effect and post-commit revocation (FR-06…FR-08, FR-10).
4. Implement reapplication only as OQ-59 decides (FR-04); confirm no closure lifecycle (FR-13).
5. Integrate the actions into the S3-T11 Admin surfaces with server-side authorization (FR-12).
6. Add concurrency, eligibility, revocation-failure and outbox-recovery tests; run manual accessibility checks.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Approving a pending sign-up sets request `approved` and business `approved` with timestamps, one activity entry and one `business.approved` outbox row, all committed together | Automated (PHP 8.3, SQLite in-memory): domain workflow test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the action with the documented failure injection enabled, then without it; expected: with the injection every listed table is unchanged; without it every listed row commits together; evidence: before/after row counts per table | Test output; row assertions; operator-recorded before/after row counts per table | FR-01, FR-09 |
| AC-02 | The registrant, or the admin who submitted the request, receives an authorization failure on approve and reject, including via direct action invocation | Feature and Livewire tests | Test output | FR-02; L176 |
| AC-03 | Rejecting a pending sign-up leaves the business `rejected`, the request `rejected`, no eligible profile or content, and no promoted sign-up media | Workflow test with staged media fixtures | Test output; media state assertions | FR-03 |
| AC-04 | No action or state transition moves a `rejected` business to `approved`; before OQ-59 is decided no reapplication action is available; after it, only the decided transition succeeds | State transition tests; UI action visibility test | Test output | FR-04; OQ-59 |
| AC-05 | Approval whose coordinated profile references media lacking required safety guarantees fails, writes nothing, and the business and request stay `pending` | Workflow test with unprocessed media fixture | Test output; unchanged rows | FR-05; A-04 |
| AC-06 | Immediately after a suspension commits, `PublishedCatalog` returns none of the business's records or profile, even with a populated cache and before any consumer runs | Automated (PHP 8.3, SQLite in-memory): integration test with consumers paused. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: seed the listed fixtures on the verification database and run the read or approval the criterion describes; expected: results match the criterion under PostgreSQL query semantics (time zones, JSON, soft-delete scopes, version comparison); evidence: redacted query output. Manual (Redis), operator, isolated verification environment after cherry-pick: with the Redis cache store warm, perform the change and immediately repeat the authorization check or read; run the flow on the verification environment with the Redis queue and a supervised worker; expected: the result reflects the database without waiting for cache expiry; jobs are dispatched only after commit, run on the stated queue, and are retried or recorded as failed as the criterion states; evidence: response log and cache-key listing, worker log and queue and failed-job listings | Test output; operator-recorded redacted query output; response log and cache-key listing, worker log and queue and failed-job listings | FR-06; L184; OQ-25b |
| AC-07 | After suspension, the business user's existing session is revoked; with invalidation forced to fail, the surviving session is still refused on Business-panel direct routes and Livewire requests | Automated (PHP 8.3, SQLite in-memory): test with in-process drivers and a failing-store fake with a simulated invalidation failure. Manual (Redis), operator, isolated verification environment after cherry-pick: sign in with the Redis session driver, perform the change, then replay the existing session cookie; repeat with the verification build's invalidation-failure toggle enabled where the criterion covers failure; expected: the replayed session is denied in every run and any invalidation failure is logged; evidence: response log and redacted session-key listing | Test output; operator-recorded response log and redacted session-key listing | FR-07; VER-16; OQ-46 |
| AC-08 | Reinstatement returns the business to `approved` and eligibility again follows `PublishedCatalog` rules | Workflow and eligibility test | Test output | FR-08 |
| AC-09 | A decision whose transaction is rolled back leaves no activity entry and no outbox row | Rollback test | Test output | FR-09; P-D15 |
| AC-10 | With the notification or CDN consumer forced to fail after commit, the decision stays committed and the event is later processed by S1-T19 discovery and retry | Job and outbox recovery test | Test output; outbox attempt records | FR-10 |
| AC-11 | Two concurrent approve/reject decisions on the same request result in exactly one applied decision; invalid source states are refused | Automated (PHP 8.3, SQLite in-memory): sequential guard test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the competing operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the invariant stated in the criterion holds: one operation commits and the other blocks, fails or is rejected as stale, with no partial state; evidence: interleaving transcript and final rows | Test output; operator-recorded interleaving transcript and final rows | FR-11 |
| AC-12 | Admins without the specific permission do not see the actions and are refused on direct route, Livewire and bulk invocation; no control edits status directly | Filament / Livewire feature tests | Test output | FR-12; A-03 |
| AC-13 | No closure state, action or transition exists in code or UI | Code and UI review against OQ-21's decision or deferral | Review record | FR-13; OQ-21 |
| AC-14 | Action dialogs pass keyboard, focus, screen-reader and text-state checks | Manual accessibility verification | Per-surface checklist results | FR-12; VER-11 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | State-transition guards for admission states, including the absence of rejected → approved (AC-04) |
| Architecture tests | yes | Actions, not resources, perform state transitions; models do not read the current panel |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Authorization, self-review refusal, direct routes (AC-02, AC-12) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Transactional atomicity of decision + activity + outbox, rollback, locking (AC-01, AC-09, AC-11) on real PostgreSQL by the operator |
| Manual Redis verification (operator, after cherry-pick) | yes | Session revocation and fail-closed behaviour (AC-07, VER-16); eligibility with a populated cache (AC-06) on real Redis by the operator. Automated tests use the in-process drivers, with failing fakes for fail-closed paths |
| Filament / Livewire | yes | Action visibility and server-side authorization on S3-T11 surfaces (AC-12) |
| Concurrency | yes | Competing decisions on one request (AC-11). Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | yes | Notification and CDN consumers faked to prove post-commit failure recovery (AC-10) |
| Authorized sandbox | no | No real external provider is exercised |
| Other manual verification | yes | Accessibility of action dialogs (AC-14); OQ-21 review (AC-13) |
| Accessibility | yes | VER-11 checks on integrated actions (AC-14) |
| Dependency acceptance | no | No new package |
| Filament Blueprint | not required | Substantive Filament action integration on Admin review surfaces; if Blueprint cannot run, an explicitly approved alternative workflow is required before acceptance (P-D25). Under P-D49 this is not large UI work: the Blueprint guidelines apply during implementation and no separate Blueprint prompt runs |
| Security audit | required | High-risk authorization and panel-access change: audit the Admin approval and business resources' actions (approve, reject, suspend, reinstate), self-review enforcement, Business-panel confinement after suspension and fail-closed session behaviour. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-59 | B | Ready: S3-T04 (first affected) | No reapplication path until decided |
| OQ-21 | B | Resolved or explicitly deferred before S3-T04 becomes Ready | No closure lifecycle invented |
| OQ-46 | B | Ready: S1-T06 (mechanism); S3-T04 needs it at its own Ready | Fail-closed authorization independent of revocation |
| OQ-08, OQ-25b, OQ-37, OQ-43, OQ-45, OQ-47 | B | As in the dependencies table | Consumed as decided |
| RISK-04 | — | — | At-least-once delivery; idempotent consumers |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Not applicable — no migration expected |
| Additive changes | New actions only; existing pending businesses remain pending until reviewed |
| Backfills | Not applicable |
| Data integrity | Decisions are transactional; no partial decision persists |
| Environment and configuration | Permissions for approve, reject, suspend and reinstate seeded through the S1-T02 mechanism |
| Cache and configuration refresh | Permission cache reset after permission changes; eligibility caches follow OQ-25b |
| Workers and scheduler | Outbox processing and the S1-T19 discovery sweep must run so post-commit effects complete |
| External side-effect recovery | Failed notifications or purges are retried from the outbox; decisions are never rolled back by them |
| Safe rollback boundary | Hiding the actions in a forward fix; decisions already taken are not reversed by code rollback |
| Manual operational verification | Suspend a test business on a rehearsal environment and confirm immediate exclusion and session refusal |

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
| Architecture references | [moderation-and-publication.md](../../architecture/moderation-and-publication.md); [identity-and-authorization.md](../../architecture/identity-and-authorization.md); [media-and-storage.md](../../architecture/media-and-storage.md#promotion-invariants) |
| Stage plan | [stage-3-moderation-and-media.md](../../plans/stage-3-moderation-and-media.md) |
| Related issues | [S1-T06](../stage-1/S1-T06-core-authentication-and-abuse-protection.md), [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S2-T07](../stage-2/S2-T07-business-profiles.md) (prerequisites with specifications); [S3-T02](S3-T02-field-auditing-and-log-surfaces.md), [S3-T03](S3-T03-approval-request-lifecycle.md), [S3-T07](S3-T07-published-catalog-eligibility.md), [S3-T09](S3-T09-storage-staging-promotion-and-cdn-purge.md), [S3-T10](S3-T10-staged-relations-in-approvals.md), [S3-T11](S3-T11-moderation-review-interfaces.md) (prerequisites); [S3-T05](S3-T05-content-submission-and-first-publication.md) (dependent) |
| Related specifications | [S1-T06](../stage-1/S1-T06-core-authentication-and-abuse-protection.md); [S1-T19](../stage-1/S1-T19-transactional-outbox.md); [S2-T07](../stage-2/S2-T07-business-profiles.md); [`docs/issues/stage-3/S3-T03-approval-request-lifecycle.md`](S3-T03-approval-request-lifecycle.md); [`docs/issues/stage-3/S3-T11-moderation-review-interfaces.md`](S3-T11-moderation-review-interfaces.md) |
| Pull requests | Unassigned |
| Documentation affected | None expected beyond recorded OQ answers, as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
