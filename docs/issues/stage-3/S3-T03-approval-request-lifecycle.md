# S3-T03 — Approval request lifecycle

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S3-T03 |
| Title | Approval request lifecycle |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-3/S3-T03-approval-request-lifecycle.md` |
| Stage or milestone | Stage 3 — [Moderation and media](../../plans/stage-3-moderation-and-media.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None directly. The lifecycle services are later surfaced by S3-T11 (Admin / Moderation Approvals; Business / Workflow "My submissions") and executed for specific kinds by S3-T04, S3-T05, S3-T06 and S3-T13 |
| Affected application areas and layers | Domain actions and services for the general approval-request lifecycle (save draft, submit, withdraw, assign, supersede, and the generic approval and rejection transaction framework); `ApprovalRequest` state transitions on the S1-T18 state definitions; payload validation framework (update-only, `schema_version`, allowlists); locking and stale-version checks; policies for request actions; the Moderation settings class with only its own decided fields (OQ-44b-MOD); activity and outbox persistence inside transactions |

## Objective and context

- **Desired outcome:** the general request lifecycle runs on the single `approval_requests` table created by S1-T18. Businesses can save an `update` draft, submit, withdraw and resubmit (as a new request) their own requests; the system supersedes requests only under the rule decided for OQ-62; admins with permission can be assigned. A generic, kind-agnostic approval and rejection transaction framework exists — locking the request and subject, enforcing the absolute self-review prohibition, checking `base_version` and `schema_version`, applying only what a kind-specific handler declares, and persisting activity and outbox rows in the same transaction — but **no kind-specific approve or reject action is executable** until its owning issue delivers it (A-03).
- **Relevant existing architecture:** [moderation-and-publication.md — approval-request states](../../architecture/moderation-and-publication.md#approval-request-states), [§4.1 payload](../../architecture/moderation-and-publication.md#41-approval-payload), [§4.2 approval transaction](../../architecture/moderation-and-publication.md#42-approval-transaction-with-amendment-p-d15), [§4.3 concurrency](../../architecture/moderation-and-publication.md#43-moderation-concurrency-and-instant-edits), [§4.4 rejection](../../architecture/moderation-and-publication.md#44-rejection), [§5.5 withdrawal](../../architecture/moderation-and-publication.md#55-withdrawal-and-resubmission), [§6 sequencing](../../architecture/moderation-and-publication.md#6-ownership-and-action-sequencing), [§7 failure](../../architecture/moderation-and-publication.md#7-failure-and-concurrency-boundaries); [data-model.md — approval_requests](../../architecture/data-model.md#approval_requests); [infrastructure-and-integrations.md §6 settings](../../architecture/infrastructure-and-integrations.md#6-persistent-settings).
- **Source authority:** [SPEC][spec] L170 (single table, states, update-only payload), L172 (one open request per record and kind), L174 (draft; immutable submitted payload), L175 (payload prohibitions), L176 (no self-review; approval is an action), L178–183 (approval transaction, as amended by P-D15), L180 (stale versions rejected), L186 (approval applies only its explicit fields), L279 (Moderation settings).
- **Behaviour that must be preserved:** S1-T18's complete schema (no column added, no `content_revisions`, no second revision table); payload is **update only**; a submitted payload is immutable; the self-review prohibition is absolute; approval is an action, never direct state editing; activity and outbox rows are written atomically with the domain change (P-D15), and external effects run after commit through S1-T19.
- **Applicable approved decisions:** P-D15/A-01 (outbox inside the transaction), P-D21/A-02 (S1-T18 owns the schema; Stage 3 owns the lifecycle), P-D22/A-03 (interfaces vs actions), P-D18/P-D24/A-05 (settings introduced by first consumers), B1-F01 (OQ-56), B1-F05 (OQ-52).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T14](../stage-1/S1-T14-activity-logging-foundation.md), [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md), [S1-T18](../stage-1/S1-T18-approval-request-schema-and-signup-contract.md), [S2-T06](../stage-2/S2-T06-catalog-content-foundation.md), [S1-T19](../stage-1/S1-T19-transactional-outbox.md) |
| Own stage entry | STAGE-3-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S3-T04](S3-T04-business-signup-approval-and-suspension.md), [S3-T05](S3-T05-content-submission-and-first-publication.md), [S3-T10](S3-T10-staged-relations-in-approvals.md), [S3-T11](S3-T11-moderation-review-interfaces.md), [S5-T08](../stage-5/S5-T08-admin-mcp-server.md), [S6-T01](../stage-6/S6-T01-settings-cluster.md) |
| Direct Class B decisions | OQ-09, OQ-52, OQ-56, OQ-44b-MOD, OQ-61, OQ-62 — OQ-61 and OQ-62 are approved new questions (added by P-D43) |
| Resolution points | OQ-09: "Ready: S3-T03 (first affected)". OQ-52: "Ready: S1-T18 where schema-dependent; otherwise S3-T03 (first affected)". OQ-56: "Before the first affected issue establishes versioning behaviour: Ready: S2-T06. Stage 7 release verification consumes the approved decision; it does not reopen it". OQ-44b-MOD: "Ready: S3-T03". OQ-61: before S3-T03's affected lifecycle and handler decisions and before S3-T13 implementation; unrelated S3-T03 behaviour does not wait on it. OQ-62: before S3-T03 becomes Ready for the affected lifecycle behaviour |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-14 (settings consumer: the Moderation settings class on the installed package) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | S1-T18 (schema, state definitions, signup creation contract), S1-T19 (outbox persistence and recovery), S1-T14 (activity foundation and catalog), S1-T15 (settings infrastructure), S2-T06 (`content_version` behaviour per OQ-56) accepted and integrated; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-09 | An admin never reviews their own submission; this question cannot authorize a self-review bypass | How admin-authored content and public places enter the request lifecycle (who submits, which kind, who may review) | Recorded decision; lifecycle tests for admin-authored requests | No admin-authored request path is built; the self-review check is absolute regardless |
| OQ-52 | Payload is update-only; no payload use invented for sign-up or first publication | The non-schema part: `update` payload schemas, `schema_version` handling and per-model field allowlists for the generic validation framework (the schema-dependent part was settled at S1-T18). The media association for payload-less requests stays with S3-T05/S3-T09 | Recorded schemas and allowlists; validation tests against them | No payload schema or allowlist is invented; `update` drafts cannot be validated until decided |
| OQ-56 | Stale moderated changes are always rejected; newer edits never silently overwritten; no stale-version merge algorithm or extra version field is invented | **Consumed** as resolved at S2-T06: the stale-check rule and the resulting state of a stale request that the approved decision defines. This issue implements the generic stale check that the decision requires and reopens nothing | The S2-T06 decision reference; concurrency tests matching it | Three cases are kept distinct: (1) rejection of a stale moderated change is mandatory in every case; (2) while no exception is approved, any `base_version` ≠ current `content_version` is rejected as stale (interim strict rule); (3) an availability-only preservation behaviour applies **only if** the S2-T06 OQ-56 decision explicitly approves it — no exception is approved at PRE-003, and (2) and (3) are never mandatory at the same time |
| OQ-61 (added by P-D43) | Existing three request kinds (`business_signup`, `publish`, `update`) and all approval safeguards preserved; no fourth kind and no additional approval mechanism; restoration alone never bypasses publication approval; self-review absolute | Only the lifecycle and handler aspects S3-T03 owns that restore or republication would use: whether republication reuses `publish` (a candidate only), how a restore action relates to a request, open-request and concurrency handling, request and payload constraints, and rejection semantics for previously published archived content (first-publication rejection semantics are not assumed to apply) | The recorded OQ-61 decision; handler registration and lifecycle tests matching it | No restore or republication handler or lifecycle path is registered here before the decision; every other S3-T03 behaviour proceeds without it. A decision needing a schema amendment is assessed against S1-T18 first |
| OQ-62 (added by P-D43) | Source states and the one-open-request-per-(approvable, kind) constraint preserved; supersession is distinct from stale `base_version` rejection, explicit withdrawal, rejection, resubmission after withdrawal, and reapplication or resubmission after rejection; OQ-56 stale handling is not a complete answer | When a newer request supersedes an existing one; which actor or system process may trigger it; which states are affected; atomicity and concurrency behaviour; interaction with the open-request uniqueness constraint; required audit evidence. It is not assumed that every newer request supersedes an existing one | The recorded OQ-62 decision; supersession, uniqueness and concurrency tests matching it | No supersession transition is executable before the decision; the `superseded` state stays defined but unused |
| OQ-44b-MOD | No invented keys or defaults | The Moderation settings fields this issue actually consumes, if any, and their approved defaults | Recorded field list and defaults; settings class tests | No Moderation settings field or default is created until decided; the admin Settings cluster remains S6-T01's |

Consumes, not direct: OQ-45 (activity-event catalog decided at S1-T14), OQ-43 (outbox lifecycle decided at S1-T19; event mappings decided by each producer), OQ-59 (resubmission after rejection — S3-T04/S3-T05), OQ-14b (media promotion — S3-T09).

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Generic, kind-agnostic lifecycle services that kind owners invoke: save a draft (only where the kind uses drafts — `update`), submit (draft → pending, or new → pending), withdraw own draft/pending request (→ withdrawn); resubmission after withdrawal creates a new request (L174; [MOD §5.5](../../architecture/moderation-and-publication.md#55-withdrawal-and-resubmission)). Kind-specific entry points and their UI belong to S3-T05 (`publish`), S3-T06 (`update`) and S3-T04 (`business_signup` review); this issue proves the services with a test-only handler.
  - System supersession (draft/pending → superseded) under the rule decided for OQ-62 (the MOD state table assigns its definition and implementation to S3-T03); the rule must preserve one open request per (approvable, kind).
  - Admin assignment of a pending request to an admin holding review permission (`assigned_to`); assignment never changes `state`.
  - The generic approval transaction framework per [MOD §4.2](../../architecture/moderation-and-publication.md#42-approval-transaction-with-amendment-p-d15): lock request and subject; check actor, permission, ownership scope, state, `base_version`, `schema_version`; delegate validation and application to a registered kind handler; set `reviewed_by`, `decided_at`, `review_notes`; persist activity and the handler's declared outbox events in the same transaction; commit.
  - The generic rejection framework: request → `rejected` with reviewer and notes; the subject effect is delegated to the kind handler ([MOD §4.4](../../architecture/moderation-and-publication.md#44-rejection)).
  - Payload validation for `update` requests: allowlisted keys only, `schema_version`, prohibitions (no secrets, traveler data, arbitrary keys, file URLs); immutability after submission.
  - The Moderation settings class with only the fields OQ-44b-MOD decides.
- **Explicitly excluded:**
  - Kind-specific handlers and executable approve/reject actions: `business_signup` (S3-T04), `publish` (S3-T05), `update` (S3-T06), archive/restore (S3-T13).
  - Staged tag, accessibility and media relations (S3-T10); media promotion (S3-T09).
  - Review interfaces, diffs and "My submissions" UI (S3-T11).
  - Any reapplication or resubmission-after-rejection transition (OQ-59, S3-T04/S3-T05); any rejected → approved transition.
  - Schema changes to `approval_requests`; `content_revisions` or any second revision table.
  - The admin Settings cluster UI (S6-T01).
- **Preserved behaviour:** S1-T18's `business_signup` creation contract during registration; S1-T19 recovery; S1-T14 activity semantics; S2-T06 `content_version` behaviour.
- **Expected deliverables:** lifecycle actions and policies; the generic approval/rejection framework with a kind-handler contract; payload validation; locking and stale checks; the Moderation settings class (decided fields only); automated tests.
- **Authorized documentation changes:** to be fixed by the scope freeze; expected: recording the approved supersession rule and the OQ-09/OQ-52/OQ-44b-MOD answers where the scope freeze names.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | The generic lifecycle services let a business save a draft and submit a request only for its own subject; a business cannot create or act on a request for another business's record (ownership resolved server-side through BusinessContext, never from input). Kind-specific submission entry points are added by their owners | [SPEC][spec] L170, L174; [MOD states](../../architecture/moderation-and-publication.md#approval-request-states) |
| FR-02 | A submitted payload is immutable: any attempt to change `payload`, `base_version` or `base_snapshot` of a `pending` or decided request is refused | [SPEC][spec] L174 |
| FR-03 | A business can withdraw its own `draft` or `pending` request (→ `withdrawn`); resubmission creates a new request; no action reopens a withdrawn request | L174; [MOD §5.5](../../architecture/moderation-and-publication.md#55-withdrawal-and-resubmission) |
| FR-04 | `payload` is accepted only on `update` requests; any non-null payload on `business_signup` or `publish` is refused | [SPEC][spec] L170; OQ-52 |
| FR-05 | `update` payloads are validated against the OQ-52 schema for their `schema_version` and the per-model allowlist; arbitrary keys, secrets, traveler data and file URLs are refused | [SPEC][spec] L175; OQ-52 |
| FR-06 | Supersession follows the rule decided for OQ-62 and nothing broader (not every newer request supersedes an existing one; supersession is distinct from stale rejection, withdrawal, rejection and resubmission): the superseded request becomes `superseded` (actor: as the OQ-62 decision defines), never more than one open request per (approvable, kind) exists, and a request already locked by an approval or rejection is never superseded mid-decision | [MOD states](../../architecture/moderation-and-publication.md#approval-request-states); L172 |
| FR-07 | An admin with review permission can assign a `pending` request to an admin who holds review permission; assignment does not change state or grant review rights | [filament-panels-and-resources.md](../../architecture/filament-panels-and-resources.md); L170 |
| FR-08 | No request can be approved or rejected by its requester, for every kind and every actor including super admins; admin-authored requests follow the OQ-09 decision without any self-review exception | [SPEC][spec] L176; OQ-09 |
| FR-09 | The approval framework locks the request and its subject, then checks actor permission, scope, current state (`pending` only), `schema_version`, and `base_version` against the subject's `content_version`. A stale moderated change is always rejected and nothing is applied; while no OQ-56 exception is approved, any mismatch is rejected (interim strict rule); an availability-only preservation behaviour applies only if the S2-T06 OQ-56 decision explicitly selects it | [SPEC][spec] L180; [MOD §4.2–§4.3](../../architecture/moderation-and-publication.md#43-moderation-concurrency-and-instant-edits); OQ-56 |
| FR-10 | Of two competing approvals of different requests on the same subject against the same base, at most one applies; the other fails as stale | [MOD §7](../../architecture/moderation-and-publication.md#7-failure-and-concurrency-boundaries); L398 |
| FR-11 | The framework applies only what the registered kind handler declares (its explicit allowlisted fields and relation changes); fields outside the allowlist and instant-edited availability values are never written | [SPEC][spec] L186 |
| FR-12 | Approval and rejection persist the request decision (`state`, `reviewed_by`, `decided_at`, `review_notes`), the activity entry from the approved catalog and any outbox events the handler declares in one transaction; a failure anywhere rolls all of them back | P-D15/A-01; [MOD §4.6](../../architecture/moderation-and-publication.md#46-activity-audit-and-outbox) |
| FR-13 | No network I/O occurs inside the approval or rejection transaction; external effects are dispatched after commit by S1-T19 and their failure never rolls back the decision | [SPEC][spec] L73; [MOD §7](../../architecture/moderation-and-publication.md#7-failure-and-concurrency-boundaries) |
| FR-14 | Decided requests (`approved`, `rejected`, `withdrawn`, `superseded`) are terminal: no transition leaves them, and in particular no rejected → approved transition exists | [MOD states](../../architecture/moderation-and-publication.md#approval-request-states); OQ-59 invariant |
| FR-15 | Until a kind's owning issue registers its handler and action, approval or rejection of that kind is refused by the framework; no stub, bypass or temporary handler exists | A-03; [MOD §6](../../architecture/moderation-and-publication.md#6-ownership-and-action-sequencing) |
| FR-16 | The Moderation settings class contains exactly the fields and defaults OQ-44b-MOD approves, with no secret or provider identifier | [SPEC][spec] L279; OQ-44b-MOD |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Created here:** none. `approval_requests` is S1-T18's complete schema ([data-model.md](../../architecture/data-model.md#approval_requests)); this issue adds no column, table or index.
- **Consumed:** `approval_requests` (S1-T18), the subject tables' `content_version` (S2-T06 convention, S2-T08…S2-T11 and `businesses`), `activity_log` (S1-T14), `outbox_events` (S1-T19), the settings store (S1-T15).
- **Settings migration:** only the Moderation settings migration for OQ-44b-MOD-decided fields, following S1-T15's convention.
- **Unresolved:** payload schemas (OQ-52); stale-request resulting state and any availability-only exception (OQ-56, consumed from S2-T06); supersession rule (OQ-62); restore and republication lifecycle and handler aspects (OQ-61).

### Models and casts

- `ApprovalRequest` transitions implemented as state-class transitions on S1-T18's definitions; direct assignment of `state` outside the actions is prevented.
- `payload` and `base_snapshot` cast as structured JSON; `payload` write-protected once submitted.
- A kind-handler contract (name indicative; final naming follows repository conventions) declaring per kind: validation, the explicit fields/relations to apply, subject effects on approval and rejection, activity entry and outbox events.

### Relationships

Polymorphic `approvable` through the S1-T18 morph-alias allowlist (Business, Place, Experience, Offer, Event); `business`, `requester`, `assignee`, `reviewer` (users).

### Constraints and indexes

Relies on S1-T18's partial unique index (one open request per approvable and kind) and state CHECK. Supersession and submission must cooperate with that index: a race between two submissions yields exactly one open request and a clean failure for the other, never a partial write.

### Services and actions

| Action (names indicative) | Actor | Authorization | Validation | Transaction | Failure |
| --- | --- | --- | --- | --- | --- |
| Save draft | Business (own) | Policy + BusinessContext scope | Allowlist, schema_version, prohibitions | Single transaction | Validation error; nothing written |
| Submit | Business (own) | As above | Draft valid; one-open-request index | Single transaction; activity entry per catalog | Index violation → clean error |
| Withdraw | Business (own) | As above | State draft/pending | Single transaction; activity per catalog | State conflict → refused |
| Supersede | System (or the actor OQ-62 decides) | Internal only | OQ-62 rule | Inside the transaction creating the replacement | Locked request never superseded |
| Assign | Admin with permission | Policy; assignee holds review permission | State pending | Single transaction | Refused for decided requests |
| Approve (framework) | Admin with approve permission, ≠ requester | Permission, scope, self-review, kind handler registered | Lock; state; base/schema version; handler validation | One transaction incl. activity and outbox | Stale/refused → nothing applied |
| Reject (framework) | Admin with reject permission, ≠ requester | As above | Lock; state; handler | One transaction incl. activity | Refused → nothing changed |

### Authorization and ownership

- Policies for each action; permissions via S1-T02 keys; business scope via BusinessContext; requester identity from the authenticated user, never from input.
- Self-review prohibition is enforced in the action, not only in the UI, and has no permission or role that overrides it.
- Pending businesses gain no request capability for catalog content by this issue.

### Filament resources and UI behaviour

Not applicable — no panel surface. S3-T11 builds the review interfaces and "My submissions" and may expose only actions whose services exist; kind-specific actions are integrated by S3-T04, S3-T05, S3-T06 and S3-T13.

### Events and jobs

- Activity entries for lifecycle steps follow the S1-T14 catalog (OQ-45); no new activity event type is invented.
- Outbox events are declared only by kind handlers owned by later issues, using only the source names (`content.published`, `content.updated`, `content.unpublished`, `business.approved`, `business.suspended`); this issue writes none of its own.
- At-least-once post-commit processing through S1-T19; no exactly-once claim.

### External integrations

Not applicable — no external service is contacted; external effects are outbox consumers owned elsewhere.

### Cache and consistency

Decisions are read from committed data. No response or model cache covers approvals ([privacy-and-security.md §4.1a](../../architecture/privacy-and-security.md#41a-caches)).

### Privacy and security

- Payload prohibitions enforced server-side (FR-05).
- Approvals are internal operational data: admin permissions only; never public.
- `review_notes` and payloads are excluded from logs beyond what the activity catalog allows.

### Accessibility

Not applicable — no user interface; validation and stale-version failures are returned as text messages that S3-T11 and the action owners surface accessibly.

### Localization and formatting

Validation and refusal messages are translatable (es/en/fr) through the application's translation files; timestamps stored in UTC.

## Ordered implementation tasks

1. Confirm prerequisites integrated and OQ-09, OQ-52 (non-schema part) and OQ-44b-MOD decided, the S2-T06 OQ-56 decision integrated, OQ-62 decided, and OQ-61 decided for any restore or republication lifecycle aspect in scope.
2. Implement the generic draft, submit and withdraw services with policies and immutability, proven through a test-only handler (FR-01…FR-05, FR-14).
3. Implement supersession and assignment (FR-06, FR-07).
4. Implement the generic approval and rejection framework with locking, self-review prohibition, stale and schema checks, handler registration and refusal for unregistered kinds (FR-08…FR-11, FR-15).
5. Wire activity and outbox persistence into the transaction; confirm no network I/O inside it (FR-12, FR-13).
6. Add the Moderation settings class with decided fields only (FR-16).
7. Add concurrency, rollback and negative tests on SQLite in-memory, with real concurrency as a manual (PostgreSQL) check; update the documentation the scope freeze names.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Through a test-only kind handler, a business saves and submits a request for its own subject; the same call by Business A for Business B's subject (forged `approvable_id` or `business_id`) is refused and nothing is written | Feature tests with a test-only handler | Test output; row counts before and after | FR-01 |
| AC-02 | After submission, attempts to change `payload`, `base_version` or `base_snapshot` are refused | Feature tests | Test output | FR-02 |
| AC-03 | Withdrawal of own draft/pending request yields `withdrawn`; resubmission creates a new request; no action reopens the withdrawn one | Feature tests | Test output with request IDs and states | FR-03, FR-14 |
| AC-04 | A non-null payload on a `business_signup` or `publish` request is refused | Feature test | Test output | FR-04 |
| AC-05 | An `update` payload with a key outside the allowlist, an unknown `schema_version`, a file URL or a secret-like field is refused | Feature tests with representative values | Test output | FR-05 |
| AC-06 | Supersession happens only as the OQ-62 decision defines (a newer request outside that rule supersedes nothing); at no time do two open requests exist for one (approvable, kind); a request locked by an in-flight decision is not superseded | Automated (PHP 8.3, SQLite in-memory): feature and pgsql-group sequential guard tests that skip on SQLite and run in the operator's manual PostgreSQL check. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a transaction that is rolled back, insert the duplicate rows the criterion describes; run the competing operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the second row fails with a unique violation (SQLSTATE 23505) naming the expected constraint; the invariant stated in the criterion holds: one operation commits and the other blocks, fails or is rejected as stale, with no partial state; evidence: redacted psql transcript with the error, interleaving transcript and final rows | Test output; index-violation handling evidence; operator-recorded redacted psql transcript with the error, interleaving transcript and final rows | FR-06 |
| AC-07 | Assignment sets `assigned_to` to a review-permitted admin without changing state; assignment to a non-reviewer is refused | Feature tests | Test output | FR-07 |
| AC-08 | The requester cannot approve or reject their own request for any kind, including as super admin or via a direct action call or Livewire request | Feature tests per kind with a test-only handler | Test output | FR-08 |
| AC-09 | A stale moderated change is rejected and applies nothing; while no OQ-56 exception is approved, every `base_version` ≠ `content_version` is rejected; a `schema_version` mismatch fails likewise. An availability-only case is tested only if the S2-T06 decision selects it | Automated (PHP 8.3, SQLite in-memory): integration test (PostgreSQL-only parts skip on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: seed the listed fixtures on the verification database and run the read or approval the criterion describes; expected: results match the criterion under PostgreSQL query semantics (time zones, JSON, soft-delete scopes, version comparison); evidence: redacted query output | Test output; subject unchanged; operator-recorded redacted query output | FR-09 |
| AC-10 | Two concurrent approvals of different requests on the same subject and base: exactly one applies, the other fails as stale | Automated (PHP 8.3, SQLite in-memory): sequential guard test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the competing operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); seed the listed fixtures on the verification database and run the read or approval the criterion describes; expected: the invariant stated in the criterion holds: one operation commits and the other blocks, fails or is rejected as stale, with no partial state; results match the criterion under PostgreSQL query semantics (time zones, JSON, soft-delete scopes, version comparison); evidence: interleaving transcript and final rows, redacted query output | Test output with timings and final state; operator-recorded interleaving transcript and final rows, redacted query output | FR-10 |
| AC-11 | A handler-declared approval writes only its explicit fields and never writes instant-edited availability values; if, and only if, the S2-T06 OQ-56 decision approves an availability-only exception, an instant-edited availability value set after `base_version` survives the approval unchanged | Automated (PHP 8.3, SQLite in-memory): integration test with a test-only handler | Before/after field values | FR-11 |
| AC-12 | A forced failure after the decision write but before commit leaves no decided request, no activity entry and no outbox row | Rollback test | Row counts in all three tables | FR-12 |
| AC-13 | With the outbox consumer forced to fail, the approval stays committed and the event remains recoverable; no external call is made inside the transaction | Test with failing fake consumer; instrumentation of the transaction | Test output; committed state; outbox row status | FR-13 |
| AC-14 | No transition leaves a decided state; an attempt to approve a `rejected` request is refused | Feature tests | Test output | FR-14 |
| AC-15 | Approving or rejecting a kind with no registered handler is refused, and no approve/reject entry point exists for `business_signup`, `publish` or `update` in this issue's deliverable | Feature test; code review of registered handlers | Test output; handler registry listing | FR-15 |
| AC-16 | The Moderation settings class contains exactly the decided fields and defaults, none secret | Settings tests on the installed package; review against the decision | Test output; field list | FR-16; VER-14 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Transition rules and payload allowlist validation logic (AC-05, AC-14) |
| Architecture tests | yes | State changes only through actions; no network client used inside the decision transaction code path; models never read the panel (AC-13, AC-15) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Ownership, immutability, withdrawal, self-review across actors and entry points, refused kinds (AC-01…AC-05, AC-07, AC-08, AC-14, AC-15) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Partial unique index interaction, stale checks, rollback atomicity on real PostgreSQL by the operator (AC-06, AC-09, AC-11, AC-12) |
| Manual Redis verification (operator, after cherry-pick) | no | The decision path is database-only; post-commit dispatch through Redis queues is S1-T19's verified behaviour and is exercised here only through its fake consumer (AC-13) |
| Filament / Livewire | no | No Filament surface; Livewire entry points are tested by S3-T11 and the action owners |
| Concurrency | yes | Competing approvals, submission races and supersession during a decision (AC-06, AC-10). Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | yes | A failing fake outbox consumer proves post-commit independence (AC-13) |
| Authorized sandbox | no | No external service |
| Other manual verification | no | No other manual checks; the manual PostgreSQL and Redis checks are listed above |
| Accessibility | no | No user interface |
| Dependency acceptance | no | No package is first accepted here; settings is S1-T15's, states is S1-T16's |
| Filament Blueprint | not required | No Filament resource, page, schema, table or action is created; review UI planning belongs to S3-T11 |
| Security audit | required | High-risk workflow-authorization boundary: audit the request policies, the self-review prohibition, ownership scoping through BusinessContext and the refusal of unregistered kinds; the Admin / Moderation and Business / Workflow surfaces are audited again with S3-T11. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-09 | B | Ready: S3-T03 (first affected) | No admin-authored path before the decision; self-review absolute |
| OQ-52 | B | Ready: S1-T18 where schema-dependent; otherwise S3-T03 (first affected) | No payload schema invented |
| OQ-56 | B | Before the first affected issue establishes versioning behaviour: Ready: S2-T06. Stage 7 release verification consumes the approved decision; it does not reopen it | Consumed; interim stale rule until integrated |
| OQ-44b-MOD | B | Ready: S3-T03 | No invented keys or defaults |
| OQ-61 (added by P-D43) | B | Before S3-T03's affected lifecycle and handler decisions and before S3-T13 implementation | No restore or republication handler before the decision; no fourth kind; unrelated behaviour proceeds |
| OQ-62 (added by P-D43) | B | Before S3-T03 becomes Ready for the affected lifecycle behaviour | No supersession transition before the decision; one-open-request invariant preserved |
| RISK-04 | — | — | At-least-once outbox processing; idempotent consumers |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; this specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Only the Moderation settings migration, if OQ-44b-MOD defines fields; it runs after S1-T15's settings infrastructure |
| Additive changes | Additive; no change to `approval_requests` |
| Backfills | Not applicable — Stage 1 `business_signup` requests already exist and keep their state; no backfill of payloads |
| Data integrity | Existing open `business_signup` requests remain valid under the new lifecycle; verified at intake against the S1-T18 data |
| Environment and configuration | No new environment variable expected |
| Cache and configuration refresh | Configuration cache refreshed on deploy if settings classes are registered in configuration |
| Workers and scheduler | Workers restart to load new handler code; no scheduled task introduced |
| External side-effect recovery | Post-commit effects recover through S1-T19 |
| Safe rollback boundary | Forward-fix preferred; disabling the new actions leaves existing requests intact; no destructive rollback of request data |
| Manual operational verification | Confirm on the target environment that no kind-specific approve/reject action is reachable before its owner is deployed |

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
| Architecture references | [moderation-and-publication.md](../../architecture/moderation-and-publication.md); [data-model.md](../../architecture/data-model.md#approval_requests); [infrastructure-and-integrations.md](../../architecture/infrastructure-and-integrations.md#transactional-outbox) |
| Stage plan | [stage-3-moderation-and-media.md](../../plans/stage-3-moderation-and-media.md) |
| Related issues | [S1-T14](../stage-1/S1-T14-activity-logging-foundation.md), [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md), [S1-T18](../stage-1/S1-T18-approval-request-schema-and-signup-contract.md), [S2-T06](../stage-2/S2-T06-catalog-content-foundation.md), [S1-T19](../stage-1/S1-T19-transactional-outbox.md) (prerequisites); [S3-T04](S3-T04-business-signup-approval-and-suspension.md), [S3-T05](S3-T05-content-submission-and-first-publication.md), [S3-T10](S3-T10-staged-relations-in-approvals.md), [S3-T11](S3-T11-moderation-review-interfaces.md), [S5-T08](../stage-5/S5-T08-admin-mcp-server.md), [S6-T01](../stage-6/S6-T01-settings-cluster.md) (dependents); [S3-T06](S3-T06-published-content-updates-and-instant-edits.md), [S3-T13](S3-T13-unpublish-archive-restore-and-slug-redirects.md) (later kind owners) |
| Related specifications | [S1-T18](../stage-1/S1-T18-approval-request-schema-and-signup-contract.md); [S1-T19](../stage-1/S1-T19-transactional-outbox.md); [S2-T06](../stage-2/S2-T06-catalog-content-foundation.md); [`docs/issues/stage-3/S3-T11-moderation-review-interfaces.md`](S3-T11-moderation-review-interfaces.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | As fixed by the scope freeze (supersession rule; OQ-09, OQ-52, OQ-44b-MOD answers) |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
