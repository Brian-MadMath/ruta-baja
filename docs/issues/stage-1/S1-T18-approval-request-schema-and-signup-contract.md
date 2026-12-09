# S1-T18 — Approval request schema and signup contract

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S1-T18 |
| Title | Approval request schema and signup contract |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-1/S1-T18-approval-request-schema-and-signup-contract.md` |
| Stage or milestone | Stage 1 — [Identity and authorization](../../plans/stage-1-identity.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None directly. The signup creation contract is consumed by business registration on the Business panel (S1-T11); review interfaces are S3-T11 |
| Affected application areas and layers | Migration for `approval_requests`; `ApprovalRequest` model, request `kind` and `state` values and state classes; morph-alias allowlist for `approvable_type`; a domain service or action contract that creates a `business_signup` request inside a caller's transaction; database-level guards |

## Objective and context

- **Desired outcome:** the single, complete, source-defined `approval_requests` table exists with all columns, constraints and indexes — including the partial unique index enforcing one open request per record and kind — and the only behaviour activated in Stage 1 is the creation of a payload-less `business_signup` request at the point OQ-37 decides, inside the registration transaction. Nothing else in the moderation lifecycle (submission of content, review, approval, rejection, supersession, withdrawal) is executable.
- **Relevant existing architecture:** [data-model.md — approval_requests](../../architecture/data-model.md#approval_requests); [moderation-and-publication.md — approval-request states](../../architecture/moderation-and-publication.md#approval-request-states), [§4.1](../../architecture/moderation-and-publication.md#41-approval-payload), [§5.1](../../architecture/moderation-and-publication.md#51-business-registration-and-pending-admission-stage-1); [identity-and-authorization.md §5](../../architecture/identity-and-authorization.md#5-business-registration-vs-admission-vs-publication).
- **Source authority:** [SPEC][spec] L170 (schema, single table replacing `content_revisions`), L174 (draft; immutable submitted payload), L175 (payload prohibitions), L176 (no self-review; approval is an action), L190 (media columns that may associate with a request).
- **Behaviour that must be preserved:** `payload` is **update only**; `business_signup` and `publish` requests carry no update payload; no `content_revisions` table; no temporary signup or admission table and no second approval mechanism (A-02); one open (`draft`/`pending`) request per (approvable, kind), enforced by the database; approval is an action, never direct state editing.
- **Applicable approved decisions:** P-D21 and A-02 (complete schema in Stage 1), P-D13, B1-F05 (payload boundaries).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T17](S1-T17-business-and-category-foundation.md), [S1-T16](S1-T16-domain-value-types-and-model-conventions.md) |
| Own stage entry | STAGE-1-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S1-T11](S1-T11-business-registration-and-pending-admission.md), [S3-T03](../stage-3/S3-T03-approval-request-lifecycle.md), [S3-T08](../stage-3/S3-T08-media-library-and-image-processing.md) |
| Direct Class B decisions | OQ-55h (application-owned `bigint` identity generation); OQ-37, OQ-52, OQ-55a |
| Resolution points | OQ-37: "Ready: S1-T18 (first affected)". OQ-52: "Ready: S1-T18 where schema-dependent; otherwise S3-T03 (first affected)". OQ-55a: "Before **any** affected table-owning issue becomes Ready". OQ-55h: "Before the first affected schema-owning issue becomes Ready" (this issue is one of several Stage 1 schema owners with no edge between them, so none is assumed to come first and none waits on S1-T16). |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None directly; the state foundation package is accepted by S1-T16 |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL verification environment for the manual checks |
| Prerequisite changes present in the authorized base | S1-T17 (`businesses`, `BusinessContext`) and S1-T16 (morph aliases, state foundation, model conventions) accepted and integrated in the authorized base; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-37 | No temporary admission table or competing mechanism | Whether the `business_signup` request is created at registration or at application submission, and therefore in which transaction and in which initial state | Recorded decision; the creation contract and tests follow it | No creation point is chosen; the contract cannot be implemented until decided |
| OQ-52 | Payload is update-only; no payload use invented for sign-up or first publication | Refined OQ-52 (refinement P-D43), **component 1 only**: the initial approval-request schema and the permitted `schema_version` representation, including anything the decision requires of the `approval_requests` columns or constraints (for example, whether a database CHECK forbids a non-null payload on `business_signup`/`publish`). Components 2–5 — update payload schema, allowlists and validation (S3-T03); staged relation changes for update requests (S3-T10); permitted media associations for payload-less signup and first-publication requests and the validation/application of approved media references (their first affected consumer, for example S3-T09) — are each resolved before their own first implementation and are not selected here because this issue owns the foundational schema | Recorded schema-dependent answer; migration matching it | No payload schema or allowlist is defined; no association mechanism for payload-less requests is invented |
| OQ-55a | Unique, immutable public ULID | Physical representation of `approval_requests.public_id` | Recorded decision | No storage choice here |

Consumed, not direct: OQ-09 (self-review is absolute; admin-authored workflow at S3-T03), OQ-51 (actor anonymization of `requested_by`/`reviewed_by`), OQ-56 (`base_version` interaction with instant edits, decided before S2-T06).

A documented dependency is not a satisfied dependency.

**OQ-55h detail.** Invariant: source-defined `bigint` internal identifiers are preserved; internal `id` values stay distinct from public ULIDs (OQ-55a, a separate decision); no explicitly source-defined identifier type is reopened; upstream package migrations are not subjected to the application rule without package verification. Component for this issue: the identity-generation strategy (`GENERATED ALWAYS` versus `GENERATED BY DEFAULT`) applied to `approval_requests`. Evidence: [data-model.md §3.1](../../architecture/data-model.md#31-source-abbreviations-and-their-postgresql-meaning) (the `id` abbreviation). Required future evidence: the recorded operator decision before Ready, then migration and catalog evidence that the created tables use it. Boundary: no strategy is chosen here; a later schema owner uses the already approved answer instead of choosing independently; no graph edge to S1-T16 exists or is added.

## Scope

- **Included:**
  - The complete `approval_requests` table exactly as the dictionary defines it: every column, the `kind` and `state` CHECKs, FKs (`business_id`, `requested_by`, `assigned_to`, `reviewed_by`), and the indexes — partial unique (approvable_type, approvable_id, kind) `WHERE state IN ('draft','pending')`, (state, submitted_at), (kind, state), (business_id, state).
  - The `ApprovalRequest` model, state values and allowed state transitions as a declarative foundation, with no executable review transition.
  - The `approvable_type` allowlist for the moderated entities (Business, Place, Experience, Offer, Event) using S1-T16's morph aliases, with only `Business` resolvable in Stage 1 because the catalog models do not exist yet.
  - The signup creation contract: a domain operation, callable only within an open database transaction by the registration flow, that creates exactly one `business_signup` request for the given business at the OQ-37 point, with null `payload`, null `base_version`, `requested_by` set to the registering user and `business_id` set from `BusinessContext`-equivalent server-side resolution.
  - Database-level protection against a second open request for the same record and kind.
- **Explicitly excluded:**
  - The general moderation lifecycle: submission, withdrawal, supersession, approval, rejection, self-review enforcement at review time, locking and stale-version handling (S3-T03 and the action-owning issues S3-T04, S3-T05, S3-T06, S3-T13).
  - Review interfaces (S3-T11); staged relations (S3-T10); media association and promotion (S3-T08, S3-T09; OQ-14b).
  - Business registration itself (S1-T11); admission decisions (S3-T04).
  - Any `content_revisions` table, temporary signup table or alternative approval store.
  - Inventing a payload, snapshot or media association for `business_signup` or `publish` requests.
- **Preserved behaviour:** the business remains `pending`; no public exposure results from a request.
- **Expected deliverables:** migration, model and states, morph allowlist, signup creation contract, tests listed below.
- **Authorized documentation changes:** to be fixed by the scope freeze; none expected beyond recording the OQ-37 and schema-dependent OQ-52 answers where the scope freeze names.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | `approval_requests` is created with the complete source-defined column set, nullability and FKs of the dictionary and the indexes (state, submitted_at), (kind, state) and (business_id, state), with no soft delete | [SPEC][spec] L170, L173; [DM approval_requests](../../architecture/data-model.md#approval_requests) |
| FR-02 | `kind` is constrained to `business_signup`/`publish`/`update`, and `state` to `draft`/`pending`/`approved`/`rejected`/`withdrawn`/`superseded` | [SPEC][spec] L170 |
| FR-03 | A partial unique index guarantees at most one request in `draft` or `pending` per (approvable_type, approvable_id, kind); closed requests do not count | [DM §9](../../architecture/data-model.md#9-behavioural-rules-and-invariants-schema-level) rule 3 |
| FR-04 | `approvable_type` accepts only the allowlisted morph aliases of the five moderated entities; class names are never stored | [SPEC][spec] L170; [DM §3.5](../../architecture/data-model.md#35-morph-aliases) |
| FR-05 | `payload` is reserved for `update` requests: the signup creation contract never writes a payload; `base_version` and `base_snapshot` stay null for signup because no live content version exists ([MOD §4.1](../../architecture/moderation-and-publication.md#41-approval-payload)), to be confirmed at OQ-37/OQ-52 intake; and any schema-level enforcement required by the OQ-52 schema-dependent answer is in place | [SPEC][spec] L170; [MOD §4.1](../../architecture/moderation-and-publication.md#41-approval-payload); OQ-52 |
| FR-06 | The signup creation contract creates exactly one `business_signup` request at the OQ-37-decided point, only inside an open transaction supplied by the caller, with `business_id` and `requested_by` derived server-side; a caller-supplied business identifier is never trusted | OQ-37; [SPEC][spec] L77; [MOD §5.1](../../architecture/moderation-and-publication.md#51-business-registration-and-pending-admission-stage-1) |
| FR-07 | If the surrounding transaction rolls back, no request row remains | [MOD §5.1](../../architecture/moderation-and-publication.md#51-business-registration-and-pending-admission-stage-1) |
| FR-08 | No review, approval, rejection, withdrawal or supersession transition is executable in Stage 1; states cannot be set by direct attribute assignment from user input | [SPEC][spec] L176; stage plan S1-T18 |
| FR-09 | No `content_revisions` table, temporary signup table or second approval store exists | [SPEC][spec] L170; A-02 |
| FR-10 | `public_id` is unique and immutable | OQ-55a; [DM §9](../../architecture/data-model.md#9-behavioural-rules-and-invariants-schema-level) rule 1 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Created here:** `approval_requests`, complete. Migrates after `businesses` (S1-T17) and `users` (S1-T01).
- **Consumed:** `businesses`, `users`.
- **Later references:** `media.approval_request_id` (S3-T08) references this table, which is why this issue precedes S3-T08.
- **Unresolved:** `public_id` representation (OQ-55a); schema-dependent OQ-52 answer. `base_version` carries the `bigint` type of `content_version` (dictionary note); no additional version or snapshot column is introduced (OQ-56 is decided at S2-T06).
- No `deleted_at` column (the dictionary states no soft delete).

### Models and casts

`ApprovalRequest` with `payload` and `base_snapshot` as JSON casts, `kind` as a backed value, `state` via the state foundation; `kind`, `state`, `business_id`, `requested_by`, `reviewed_by`, `decided_at` and `approvable_*` protected from mass assignment by user input.

### Relationships

Morph-to `approvable`; belongs to `Business` (`business_id`), `User` (`requested_by`, `assigned_to`, `reviewed_by`). `Business` has many approval requests.

### Constraints and indexes

CHECKs on `kind` and `state`; partial unique index on open requests; (state, submitted_at), (kind, state), (business_id, state); FKs with the dictionary's deletion behaviour (RESTRICT by default; actor references subject to OQ-51 later). Any OQ-52 schema-dependent CHECK.

### Services and actions

One domain operation: create the signup request. Actor: the registration flow on behalf of the registering user. Input: the business resolved server-side. Validation: the business has no open `business_signup` request; the business is in its pending admission state (derived from the OQ-37 creation point, confirmed at intake). Transaction: the caller's; the operation refuses to run outside an open transaction. Failure: a uniqueness violation or validation failure aborts the caller's transaction. No external side effect.

### Authorization and ownership

The operation is not exposed to any HTTP route or panel. Only the registration flow invokes it. No admin or business user can create, edit or transition a request in Stage 1.

### Filament resources and UI behaviour

Not applicable — no resource or page. Review interfaces are S3-T11.

### Events and jobs

Not applicable — no outbox event is emitted for signup creation; `business.approved` is emitted later by S3-T04.

### External integrations

Not applicable — no external service.

### Cache and consistency

Not applicable — no cache.

### Privacy and security

`payload` must never contain secrets, traveler data, arbitrary keys or file URLs (L175); in Stage 1 it is always null. `review_notes` are admin-only. No request exposes the registrant's personal data beyond the FK references.

### Accessibility

Not applicable — no user interface.

### Localization and formatting

Not applicable — no user-facing text.

## Ordered implementation tasks

1. Confirm at intake that OQ-37, the schema-dependent part of OQ-52 and OQ-55a are decided, and that S1-T16 and S1-T17 are integrated.
2. Create the `approval_requests` migration with constraints and indexes (FR-01…FR-04, FR-10).
3. Implement the model, states and morph allowlist; ensure no transition is executable (FR-04, FR-08).
4. Implement the signup creation contract inside a caller transaction (FR-05…FR-07).
5. Confirm no competing table or store exists (FR-09).
6. Add PostgreSQL, unit and feature tests per the acceptance criteria.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The migrated table matches the dictionary column by column, has the indexes (state, submitted_at), (kind, state) and (business_id, state), and has no `deleted_at`; schema inspection shows each application-owned `id` uses the identity generation decided under OQ-55h | Automated (PHP 8.3, SQLite in-memory): migration review. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and inspect the definitions (`\d+`, `pg_constraint`, `pg_indexes`); expected: every column, nullability, default, CHECK, FK and index matches data-model.md (and each application-owned identity column matches the OQ-55h decision record where the criterion names it); evidence: redacted schema listing | Schema listing and comparison; identity-column definition with the OQ-55h decision reference; operator-recorded redacted schema listing | FR-01; OQ-55h |
| AC-02 | Inserting a `kind` or `state` outside the source sets fails | Automated (PHP 8.3, SQLite in-memory): constraint test (PostgreSQL-only parts skip on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; expected: each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; evidence: redacted psql transcript | Test output; operator-recorded redacted psql transcript | FR-02 |
| AC-03 | A second `draft` or `pending` request for the same record and kind is rejected; a new request is accepted once the earlier one is `rejected`, `withdrawn`, `superseded` or `approved` | Automated (PHP 8.3, SQLite in-memory): constraint test (PostgreSQL-only parts skip on SQLite), including two concurrent inserts. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a transaction that is rolled back, insert the duplicate rows the criterion describes; run the competing operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the second row fails with a unique violation (SQLSTATE 23505) naming the expected constraint; the invariant stated in the criterion holds: one operation commits and the other blocks, fails or is rejected as stale, with no partial state; evidence: redacted psql transcript with the error, interleaving transcript and final rows | Test output for each case; operator-recorded redacted psql transcript with the error, interleaving transcript and final rows | FR-03 |
| AC-04 | An `approvable_type` that is not an allowlisted alias (including a PHP class name) is rejected | Unit or feature test | Test output | FR-04 |
| AC-05 | A signup request created through the contract has null `payload`, `base_version` and `base_snapshot`; any attempt through the contract to supply a payload is rejected; any schema-level OQ-52 enforcement rejects a non-null payload on a `business_signup` row | Automated (PHP 8.3, SQLite in-memory): feature test; pgsql-group tests that skip on SQLite and run in the operator's manual PostgreSQL check if a CHECK is decided. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; expected: each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; evidence: redacted psql transcript | Test output; operator-recorded redacted psql transcript | FR-05; OQ-52 |
| AC-06 | Within a registration-like transaction, exactly one `business_signup` request is created at the OQ-37 point with `business_id` and `requested_by` derived server-side, even when the input carries another business identifier | Domain workflow test | Test output | FR-06; OQ-37 |
| AC-07 | Calling the contract outside an open transaction fails; rolling back the surrounding transaction leaves no request row | Domain workflow test | Test output | FR-06, FR-07 |
| AC-08 | No route, Livewire action or panel resource can create or transition a request; mass-assigning `state` from input has no effect | Route listing; feature test | Listing; test output | FR-08 |
| AC-09 | The schema contains no `content_revisions` table or other approval store | Automated (PHP 8.3, SQLite in-memory): migration review. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and inspect the definitions (`\d+`, `pg_constraint`, `pg_indexes`); expected: every column, nullability, default, CHECK, FK and index matches data-model.md (and each application-owned identity column matches the OQ-55h decision record where the criterion names it); evidence: redacted schema listing | Table list; operator-recorded redacted schema listing | FR-09 |
| AC-10 | `public_id` is unique and cannot be changed after insert | Feature test | Test output | FR-10 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Morph allowlist and state definitions (AC-04) |
| Architecture tests | yes | The creation contract lives in the domain layer and is not referenced from panels or routes (supports AC-08) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Creation contract, payload rejection, absence of endpoints, `public_id` immutability (AC-05, AC-06, AC-08, AC-10) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | CHECKs, partial unique index, FKs and transaction rollback on real PostgreSQL by the operator (AC-01…AC-03, AC-07, AC-09) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour |
| Filament / Livewire | no | No Filament surface |
| Concurrency | yes | Two concurrent creations for the same business and kind result in one row (AC-03). Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | no | No external service |
| Authorized sandbox | no | No external service |
| Other manual verification | no | No other manual checks; the manual PostgreSQL and Redis checks are listed above |
| Accessibility | no | No user interface |
| Dependency acceptance | no | No package is first accepted here; the state foundation is S1-T16's |
| Filament Blueprint | not required | No Filament resource, page, schema, table or action is created; review UI is planned by S3-T11 |
| Security audit | not required | No panel, route or authorization surface is introduced; the integrity guarantees are verified by AC-03, AC-06 and AC-08. The audits of S1-T11 (registration) and S3-T11 (review) cover the surfaces that use this table |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-55h | B | Before the first affected schema-owning issue becomes Ready | No identity-generation strategy chosen; the approved answer is applied to `approval_requests` |
| OQ-37 | B | Ready: S1-T18 (first affected) | No creation point chosen before the decision |
| OQ-52 | B | Ready: S1-T18 where schema-dependent; otherwise S3-T03 (first affected) | Only the schema-dependent part is needed here; no payload schema invented |
| OQ-61 (related; not a blocker of this issue) | B | Before S3-T03's affected lifecycle/handler decisions and before S3-T13 implementation | This issue implements only the three source-defined kinds (`business_signup`, `publish`, `update`); no fourth kind or extra approval mechanism. If the eventual OQ-61 decision requires a schema amendment, that amendment is assessed before this issue's implementation where it applies |
| OQ-55a | B | Before any affected table-owning issue becomes Ready | No storage choice here |
| OQ-56 (consumed; not a blocker of this issue) | B | "Before the first affected issue establishes versioning behaviour: Ready: S2-T06" | No extra version field added |
| RISK-01 | — | — | Early decisions resolved before Ready; no temporary mechanism |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | After `users` and `businesses`; before S1-T11 activates registration and before S3-T08 adds `media.approval_request_id` |
| Additive changes | New table only |
| Backfills | Not applicable — no existing businesses at Stage 1. If businesses existed before this table (not expected), a backfill would require an operator decision |
| Data integrity | Partial unique index created with the table |
| Environment and configuration | None |
| Cache and configuration refresh | Not applicable |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Rollback is safe only while the table is empty and no later migration references it; afterwards it requires an operator decision |
| Manual operational verification | Not applicable |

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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [data-model.md](../../architecture/data-model.md#approval_requests); [moderation-and-publication.md](../../architecture/moderation-and-publication.md#approval-request-states) |
| Stage plan | [stage-1-identity.md](../../plans/stage-1-identity.md) |
| Related issues | [S1-T17](S1-T17-business-and-category-foundation.md), [S1-T16](S1-T16-domain-value-types-and-model-conventions.md) (prerequisites); [S1-T11](S1-T11-business-registration-and-pending-admission.md), [S3-T03](../stage-3/S3-T03-approval-request-lifecycle.md), [S3-T08](../stage-3/S3-T08-media-library-and-image-processing.md) (dependents); [S3-T04](../stage-3/S3-T04-business-signup-approval-and-suspension.md), [S3-T05](../stage-3/S3-T05-content-submission-and-first-publication.md), [S3-T06](../stage-3/S3-T06-published-content-updates-and-instant-edits.md), [S3-T10](../stage-3/S3-T10-staged-relations-in-approvals.md), [S3-T11](../stage-3/S3-T11-moderation-review-interfaces.md), [S3-T13](../stage-3/S3-T13-unpublish-archive-restore-and-slug-redirects.md) (later lifecycle and action owners) |
| Related specifications | [`docs/issues/stage-1/S1-T11-business-registration-and-pending-admission.md`](S1-T11-business-registration-and-pending-admission.md); [`docs/issues/stage-3/S3-T03-approval-request-lifecycle.md`](../stage-3/S3-T03-approval-request-lifecycle.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None expected, unless the scope freeze names a location for the OQ-37 and OQ-52 answers |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
