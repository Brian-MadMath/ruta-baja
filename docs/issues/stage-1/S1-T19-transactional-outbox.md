# S1-T19 — Transactional outbox

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S1-T19 |
| Title | Transactional outbox |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-1/S1-T19-transactional-outbox.md` |
| Stage or milestone | Stage 1 — [Identity and authorization](../../plans/stage-1-identity.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None. Outbox monitoring surfaces are S6-T03 and S6-T04 |
| Affected application areas and layers | Migration for `outbox_events`; `OutboxEvent` model; an outbox writer usable only inside an open transaction; a post-commit processor; a discovery and recovery mechanism for committed but undispatched events; retry and attempt tracking; consumer registration contract with idempotency on `event_id`; queued job(s) on the S0-T04 queue topology |

## Objective and context

- **Desired outcome:** domain changes can record outbox events atomically in the same database transaction; committed events are processed only after commit, at least once, with attempts tracked and backoff applied; a **working** discovery and recovery mechanism finds committed but undispatched events — including those left behind by a crash between commit and dispatch — and relays them, before any producer or consumer relies on the outbox. Consumers are idempotent on `event_id`. Exactly-once external delivery is never claimed.
- **Relevant existing architecture:** [data-model.md — outbox_events](../../architecture/data-model.md#outbox_events); [infrastructure-and-integrations.md — transactional outbox](../../architecture/infrastructure-and-integrations.md#transactional-outbox), [contract](../../architecture/infrastructure-and-integrations.md#contract-with-amendments-p-d15-p-d20-a-01), [consumer lifecycle](../../architecture/infrastructure-and-integrations.md#consumer-lifecycle), [event catalog](../../architecture/infrastructure-and-integrations.md#event-catalog-and-ownership), [§17](../../architecture/infrastructure-and-integrations.md#17-failure-and-concurrency); [queues-scheduler-and-monitoring.md §4](../../operations/queues-scheduler-and-monitoring.md#4-outbox-operations), [§3](../../operations/queues-scheduler-and-monitoring.md#3-redis-queues-and-workers).
- **Source authority:** [SPEC][spec] L297 (`outbox_events`; reliable post-commit processing with idempotent consumers; the five event names), L293 (Redis queues, retries, timeouts).
- **Behaviour that must be preserved:** only the five source event names — `content.published`, `content.updated`, `content.unpublished`, `business.approved`, `business.suspended`; no external call inside a domain transaction; `safe_payload` without secrets, credentials, tokens, magic-link URLs, reset secrets, sensitive notification payloads or personal data; events committed before a required consumer exists are never silently discarded; the first working recovery capability is here, not in S6-T04.
- **Applicable approved decisions:** P-D15 (outbox in the same transaction), P-D20 and A-01 (early outbox in Stage 1), A-07 (late consumers), B1-F08.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S0-T03](../stage-0/S0-T03-postgresql-baseline-and-extensions.md), [S0-T04](../stage-0/S0-T04-redis-separation-and-queue-topology.md), [S0-T06](../stage-0/S0-T06-quality-tooling-and-test-harness.md) |
| Own stage entry | STAGE-1-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S1-T06](S1-T06-core-authentication-and-abuse-protection.md), [S1-T09](S1-T09-magic-link-sign-in.md), [S3-T03](../stage-3/S3-T03-approval-request-lifecycle.md), [S3-T04](../stage-3/S3-T04-business-signup-approval-and-suspension.md), [S3-T05](../stage-3/S3-T05-content-submission-and-first-publication.md), [S3-T09](../stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S5-T05](../stage-5/S5-T05-dual-provider-embeddings.md), [S6-T02](../stage-6/S6-T02-caching-and-invalidation.md), [S6-T04](../stage-6/S6-T04-scheduler-and-outbox-operations.md), [S6-T05](../stage-6/S6-T05-outgoing-webhooks.md), [S6-T06](../stage-6/S6-T06-notifications-and-mail-log.md) |
| Direct Class B decisions | OQ-55h (application-owned `bigint` identity generation); OQ-43, OQ-11h, OQ-55a, OQ-55c |
| Resolution points | OQ-43: "Lifecycle: Ready: S1-T19. Each mapping: Ready of its producer or consumer" — this issue needs the **lifecycle** component only. OQ-11h: "Ready: S1-T19". OQ-55a: "Before **any** affected table-owning issue becomes Ready. S1-T19 does not depend on S1-T01, so S1-T01 is not assumed to come first". OQ-55c: "Ready: each field's table owner" (here `outbox_events.attempts`). OQ-55h: "Before the first affected schema-owning issue becomes Ready" (this issue is one of several Stage 1 schema owners with no edge between them, so none is assumed to come first and none waits on S1-T16). |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-04 (Redis isolation for the queue-backed processing tests, using the S0-T06 harness) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | S0-T03 (PostgreSQL baseline), S0-T04 (Redis queue topology, worker timeout invariant, failed-job persistence) and S0-T06 (test harness) accepted and integrated; to be confirmed at intake. S1-T01 is **not** a prerequisite |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-43 | Only the five source event names; events never silently discarded; at-least-once processing, never exactly-once external delivery | The **lifecycle**: status lifecycle, the discovery/relay and recovery mechanics, handling of events with no registered consumer and of late consumers, retention and deduplication boundaries. Event-mapping components (reinstatement, profile, taxonomy, accessibility, AI-approved notes) are decided at their producers and consumers | Recorded decision; implementation and tests following it | No dispatcher, locking, scheduling, deduplication structure, delivery ledger or retention period is chosen; the issue cannot become Ready |
| OQ-11h | Reliable post-commit processing | The `status` value set | Recorded decision; CHECK and state handling matching it | No status enum is invented |
| OQ-55a | Unique, immutable ULID | Physical representation of `event_id` | Recorded decision | No storage choice here |
| OQ-55c | Fixed source types not reopened | Width (and any default) of `attempts`; SPEC states no default | Recorded decision | No width or default chosen here |

Consumed or related, not direct: OQ-42 (whether authentication mail uses the outbox — decided at S1-T06; does not relocate this outbox), OQ-41 (restore and replay boundary, Stage 4/6).

A documented dependency is not a satisfied dependency.

**OQ-55h detail.** Invariant: source-defined `bigint` internal identifiers are preserved; internal `id` values stay distinct from public ULIDs (OQ-55a, a separate decision); no explicitly source-defined identifier type is reopened; upstream package migrations are not subjected to the application rule without package verification. Component for this issue: the identity-generation strategy (`GENERATED ALWAYS` versus `GENERATED BY DEFAULT`) applied to `outbox_events`. Evidence: [data-model.md §3.1](../../architecture/data-model.md#31-source-abbreviations-and-their-postgresql-meaning) (the `id` abbreviation). Required future evidence: the recorded operator decision before Ready, then migration and catalog evidence that the created tables use it. Boundary: no strategy is chosen here; a later schema owner uses the already approved answer instead of choosing independently; no graph edge to S1-T16 exists or is added.

## Scope

- **Included:**
  - The source-defined `outbox_events` table with all columns, NOT NULL rules, unique `event_id` and the (status, available_at) index.
  - An outbox writer that records an event only inside an open database transaction, so the event commits or rolls back with the domain change, and that accepts only the five source event names, an allowlisted subject morph alias and id, and a `safe_payload` validated against the payload prohibitions.
  - A post-commit processor that hands committed events to registered consumers through the S0-T04 queue topology, never inside the domain transaction.
  - The source-defined discovery mechanism: a periodic **scheduled sweep** over the (status, available_at) index ([INF contract](../../architecture/infrastructure-and-integrations.md#contract-with-amendments-p-d15-p-d20-a-01) item 4) that finds committed but undispatched or retryable events — including after a crash between commit and dispatch — and relays them with attempts tracked and backoff applied. This issue implements the sweep and makes it run operationally without S6-T04 (which later integrates scheduling centrally). Only claiming, deduplication, retention and lifecycle details remain under OQ-43.
  - The consumer contract: consumers are registered per event name and must be idempotent on `event_id`; the processing behaviour for events with no registered consumer follows the OQ-43 lifecycle decision and never silently discards them.
- **Explicitly excluded:**
  - Domain producers (S3-T04, S3-T05, S3-T06, S3-T13) and consumers (S3-T09, S5-T05, S6-T02, S6-T05, S6-T06).
  - Mapping of non-catalog changes (reinstatement, profile, taxonomy, accessibility, notes) onto the catalog (OQ-43 mapping components at their owners).
  - Centralized scheduling integration, monitoring dashboards and operational alerts (S6-T04, S6-T03).
  - Authentication mail design (OQ-42 at S1-T06); webhook delivery (S6-T05).
  - Any new event name or schema change to accommodate subject-less or payload-less events (that would be a proposed architecture amendment).
- **Preserved behaviour:** worker timeout shorter than `retry_after` (S0-T04) still requires idempotency; failed jobs remain visible through the OQ-31 store.
- **Expected deliverables:** migration, model, writer, processor, discovery/recovery mechanism, consumer contract, tests.
- **Authorized documentation changes:** to be fixed by the scope freeze; expected only where the OQ-43 lifecycle and OQ-11h answers are recorded. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | `outbox_events` is created with the complete source-defined columns: `event_id` unique, `event_type`, `subject_type`/`subject_id` NOT NULL, `safe_payload` NOT NULL, `status`, `available_at` NOT NULL, `published_at` nullable, `attempts`, timestamps; index (status, available_at) | [SPEC][spec] L297; [DM outbox_events](../../architecture/data-model.md#outbox_events) |
| FR-02 | The writer refuses to record an event outside an open database transaction; an event recorded inside a transaction exists if and only if the transaction commits | P-D15; [INF contract](../../architecture/infrastructure-and-integrations.md#contract-with-amendments-p-d15-p-d20-a-01) item 2 |
| FR-03 | The writer accepts only the five source event names and allowlisted subject morph aliases; any other name or a class name is rejected | [SPEC][spec] L297 |
| FR-04 | `safe_payload` honours the source prohibitions (no secrets, credentials, authentication tokens, magic-link URLs, password-reset secrets, sensitive notification payloads or personal data) through an approved per-event payload allowlist and validation: keys outside the event's allowlist are rejected and nothing is written. The enforcement mechanism is recorded at intake; no content-scanning algorithm is prescribed | [INF contract](../../architecture/infrastructure-and-integrations.md#contract-with-amendments-p-d15-p-d20-a-01) item 6 |
| FR-05 | No external call or queue dispatch happens inside the domain transaction; processing starts only after commit | [INF contract](../../architecture/infrastructure-and-integrations.md#contract-with-amendments-p-d15-p-d20-a-01) item 3 |
| FR-06 | A committed event whose immediate dispatch did not happen or did not complete (for example a crash between commit and dispatch, or a worker crash mid-processing) is found by the discovery mechanism and processed, without manual intervention and without S6-T04 | [QSM §4](../../operations/queues-scheduler-and-monitoring.md#4-outbox-operations); P-D20 |
| FR-07 | Each processing attempt increments `attempts`; failures are retried with backoff as the OQ-43 lifecycle decides; `status` and `published_at` follow the OQ-11h values and lifecycle | [INF contract](../../architecture/infrastructure-and-integrations.md#contract-with-amendments-p-d15-p-d20-a-01) item 5; OQ-11h |
| FR-08 | Delivery is at-least-once: a consumer may receive the same `event_id` more than once, and the consumer contract requires idempotency keyed on `event_id`; no exactly-once claim is made anywhere | [INF contract](../../architecture/infrastructure-and-integrations.md#contract-with-amendments-p-d15-p-d20-a-01) item 7; RISK-04 |
| FR-09 | An event with no registered consumer, or committed before a required consumer exists, is never silently discarded; it is handled as the OQ-43 lifecycle decides | A-07; [INF consumer lifecycle](../../architecture/infrastructure-and-integrations.md#consumer-lifecycle) |
| FR-10 | A failing consumer does not roll back or alter the committed domain change; failures are visible (failed processing and failed jobs) | [MOD §4.2](../../architecture/moderation-and-publication.md#42-approval-transaction-with-amendment-p-d15) step 6; OQ-31 |
| FR-11 | Job payloads for outbox processing carry identifiers only, not event content or personal data | [QSM §3](../../operations/queues-scheduler-and-monitoring.md#3-redis-queues-and-workers) |
| FR-12 | `event_id` is generated at write time, unique and immutable | OQ-55a; [SPEC][spec] L297 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Created here:** `outbox_events`, complete. It has no FK prerequisite and does not depend on `users` existing.
- **Unresolved:** `event_id` representation (OQ-55a); `status` values (OQ-11h) and lifecycle (OQ-43); `attempts` width and default (OQ-55c — SPEC states no default).
- Retention and any purge of processed events are OQ-43; no purge is implemented without that decision.

### Models and casts

`OutboxEvent` with `safe_payload` as a JSON cast, `status` per OQ-11h, timestamps as UTC. No mass assignment from user input; events are created only through the writer.

### Relationships

Morph-to `subject` through the allowlisted aliases; no FK (subjects of several types).

### Constraints and indexes

unique(event_id); (status, available_at); NOT NULL on `subject_type`, `subject_id`, `safe_payload`, `available_at`; CHECK on `event_type` for the five names; CHECK on `status` per OQ-11h.

### Services and actions

- **Writer:** actor is any domain action of a later producer issue; input event name, subject, safe payload; validation per FR-03/FR-04; refuses outside a transaction.
- **Processor and recovery:** after commit, dispatches processing through the queue topology; the discovery mechanism selects due events through (status, available_at); concurrency between several processors must not lose events, and duplicate processing is tolerated by idempotent consumers. Discovery is the source-defined periodic sweep over (status, available_at), implemented and made operational here; the claiming, deduplication, retention and lifecycle details are OQ-43's and are not chosen here.

### Authorization and ownership

Not applicable at the user level: no route, panel or tool writes or reads outbox events. Producers write only through domain actions that already enforce their own authorization.

### Filament resources and UI behaviour

Not applicable — no UI. Visibility of stuck or failed events is delivered by S6-T03/S6-T04.

### Events and jobs

- Event names: only `content.published`, `content.updated`, `content.unpublished`, `business.approved`, `business.suspended`. No production producer exists in Stage 1; tests use these names with factory subjects.
- Jobs run on the S0-T04 topology; the queue chosen for outbox relay follows the topology and is recorded at intake. Worker timeout below `retry_after` is preserved; idempotency remains required.

### External integrations

Not applicable — no external consumer exists in this issue; the processor is tested with fake consumers.

### Cache and consistency

Eligibility never depends on outbox processing; later consumers recheck eligibility at read time. No cache is introduced here.

### Privacy and security

`safe_payload` prohibitions enforced at write time (FR-04); job payloads carry identifiers only (FR-11); logs of processing failures carry event IDs, types and attempts, not payload content.

### Accessibility

Not applicable — no user interface.

### Localization and formatting

Not applicable — no user-facing text.

## Ordered implementation tasks

1. Confirm at intake that the OQ-43 lifecycle component, OQ-11h, OQ-55a and OQ-55c are decided, and that S0-T03, S0-T04 and S0-T06 are integrated.
2. Create the `outbox_events` migration and model (FR-01, FR-12).
3. Implement the transactional writer with name, subject and payload validation (FR-02…FR-04).
4. Implement post-commit processing through the queue topology (FR-05, FR-11).
5. Implement the decided discovery and recovery mechanism with attempts and backoff (FR-06, FR-07).
6. Define the consumer contract and no-consumer handling (FR-08, FR-09).
7. Ensure consumer failures stay isolated and visible (FR-10).
8. Add PostgreSQL, Redis, crash-recovery and idempotency tests per the acceptance criteria.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The migrated table matches the dictionary; inserting a duplicate `event_id`, a null subject or a null `safe_payload` fails; schema inspection shows each application-owned `id` uses the identity generation decided under OQ-55h | Automated (PHP 8.3, SQLite in-memory): migration review and constraint tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and inspect the definitions (`\d+`, `pg_constraint`, `pg_indexes`); inside a transaction that is rolled back, insert the duplicate rows the criterion describes; inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; expected: every column, nullability, default, CHECK, FK and index matches data-model.md (and each application-owned identity column matches the OQ-55h decision record where the criterion names it); the second row fails with a unique violation (SQLSTATE 23505) naming the expected constraint; each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; evidence: redacted schema listing, redacted psql transcript with the error, redacted psql transcript | Schema listing; test output; identity-column definition with the OQ-55h decision reference; operator-recorded redacted schema listing, redacted psql transcript with the error, redacted psql transcript | FR-01, FR-12; OQ-55h |
| AC-02 | A domain change plus an outbox event recorded in one transaction: on commit both rows exist; on rollback neither exists | Automated (PHP 8.3, SQLite in-memory): domain workflow test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the action with the documented failure injection enabled, then without it; expected: with the injection every listed table is unchanged; without it every listed row commits together; evidence: before/after row counts per table | Test output for commit and rollback; operator-recorded before/after row counts per table | FR-02 |
| AC-03 | Calling the writer outside a transaction fails and writes nothing | Feature test | Test output | FR-02 |
| AC-04 | An event name outside the five, or a subject class name instead of an alias, is rejected | Automated (PHP 8.3, SQLite in-memory): feature and CHECK test (PostgreSQL-only parts skip on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; expected: each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; evidence: redacted psql transcript | Test output; operator-recorded redacted psql transcript | FR-03 |
| AC-05 | A payload carrying a key outside the event's approved allowlist (for example a token, magic-link URL or email field) is rejected and no row is written | Feature test with representative prohibited keys and values | Test output | FR-04 |
| AC-06 | No consumer runs and no job is dispatched before the transaction commits; a rolled-back transaction dispatches nothing | Automated (PHP 8.3, SQLite in-memory): workflow test with a fake consumer and a queue fake plus a sync-queue test. Manual (Redis), operator, isolated verification environment after cherry-pick: run the flow on the verification environment with the Redis queue and a supervised worker; expected: jobs are dispatched only after commit, run on the stated queue, and are retried or recorded as failed as the criterion states; evidence: worker log and queue and failed-job listings | Test output; operator-recorded worker log and queue and failed-job listings | FR-05 |
| AC-07 | After a simulated crash between commit and dispatch (dispatch suppressed), the discovery mechanism processes the committed event without S6-T04 and without manual action | Automated (PHP 8.3, SQLite in-memory): recovery test. Manual (Redis), operator, isolated verification environment after cherry-pick: run the flow on the verification environment with the Redis queue and a supervised worker; expected: jobs are dispatched only after commit, run on the stated queue, and are retried or recorded as failed as the criterion states; evidence: worker log and queue and failed-job listings | Test output showing the event processed; operator-recorded worker log and queue and failed-job listings | FR-06 |
| AC-08 | A consumer that fails twice and then succeeds leaves `attempts` and `status` as the OQ-43/OQ-11h decisions specify, with backoff between attempts; the domain change remains committed | Workflow test with a failing fake consumer | Test output; status history | FR-07, FR-10 |
| AC-09 | Delivering the same `event_id` twice to an idempotent fake consumer produces one effect; documentation and code contain no exactly-once claim | Idempotency test; review | Test output; review note | FR-08 |
| AC-10 | An event with no registered consumer remains retrievable as the OQ-43 lifecycle decides and is not deleted or marked processed silently | Workflow test | Test output | FR-09 |
| AC-11 | Two processors running concurrently over the same due events lose none of them; any duplicate processing is absorbed by idempotency | Automated (PHP 8.3, SQLite in-memory): sequential guard test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a transaction that is rolled back, insert the duplicate rows the criterion describes; run the competing operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the second row fails with a unique violation (SQLSTATE 23505) naming the expected constraint; the invariant stated in the criterion holds: one operation commits and the other blocks, fails or is rejected as stale, with no partial state; evidence: redacted psql transcript with the error, interleaving transcript and final rows | Test output; operator-recorded redacted psql transcript with the error, interleaving transcript and final rows | FR-06, FR-08 |
| AC-12 | Queued job payloads for outbox processing contain only identifiers | Payload inspection in tests | Test output showing serialized job contents | FR-11 |
| AC-13 | A failing consumer's failure is visible through the OQ-31 failed-job store or the decided failed status | Failure test | Failed-job or status evidence | FR-10 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Event-name and payload validation rules (AC-04, AC-05) |
| Architecture tests | yes | No domain transaction code dispatches jobs or calls external services directly; outbox writes go through the writer (supports AC-03, AC-06) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Writer behaviour outside transactions, validation (AC-03…AC-05) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Constraints, atomic commit and rollback, discovery through (status, available_at) on real PostgreSQL by the operator (AC-01, AC-02, AC-07, AC-11) |
| Manual Redis verification (operator, after cherry-pick) | yes | Queue-backed post-commit processing, retries and recovery on real Redis by the operator (AC-06…AC-08, AC-11); a key prefix alone is not isolation. Automated tests use the in-process drivers, with failing fakes for fail-closed paths |
| Filament / Livewire | no | No Filament surface |
| Concurrency | yes | Competing processors and crash-between-commit-and-dispatch recovery (AC-07, AC-11). Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | yes | Fake consumers stand in for later consumers; they never replace the real PostgreSQL and Redis tests above |
| Authorized sandbox | no | No external provider is contacted |
| Other manual verification | no | No other manual checks; the manual PostgreSQL and Redis checks are listed above |
| Accessibility | no | No user interface |
| Dependency acceptance | no | No package is first accepted here unless intake selects one, which would require its own acceptance |
| Filament Blueprint | not required | No Filament resource, page, schema, table or action |
| Security audit | not required | No panel, route or authorization surface; payload-privacy and atomicity are verified directly by AC-02, AC-05 and AC-12. High-risk tier still requires mandatory discovery, deployment sequencing and rollback notes, and a broader test run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-55h | B | Before the first affected schema-owning issue becomes Ready | No identity-generation strategy chosen; the approved answer is applied to `outbox_events` |
| OQ-43 | B | Lifecycle: Ready: S1-T19. Each mapping: Ready of its producer or consumer | No dispatcher, lock, deduplication or ledger chosen here |
| OQ-11h | B | Ready: S1-T19 | No status enum invented |
| OQ-55a | B | Before any affected table-owning issue becomes Ready | No storage choice here |
| OQ-55c | B | Ready: each field's table owner | No width or default chosen here |
| OQ-42 (related; decided at S1-T06) | B | Ready: S1-T06 (first affected) | Does not relocate this outbox; no subject-less event added |
| RISK-04 | — | — | Idempotent consumers on `event_id`; exactly-once not claimed |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Independent of `users`; before any producer (S3-T04 and later) and before S1-T06/S1-T09 if OQ-42 routes authentication mail through it |
| Additive changes | New table only |
| Backfills | Not applicable |
| Data integrity | Unique `event_id` and NOT NULL rules from creation |
| Environment and configuration | Queue connection and relay configuration on the S0-T04 topology; no secret added |
| Cache and configuration refresh | Configuration cache refreshed if processing configuration changes |
| Workers and scheduler | Workers must be running for processing; the periodic discovery sweep is made operational by this issue and does not depend on S6-T04, which later integrates it into central scheduling. Workers restart after deployment to load new code |
| External side-effect recovery | Committed events are rediscovered after any interruption; idempotent consumers absorb repeats |
| Safe rollback boundary | Disabling processing stops relay without losing events (they remain stored); dropping the table is not a safe rollback once producers exist |
| Manual operational verification | After deployment, confirm that a test event in the authorized environment is processed and that a suppressed dispatch is recovered |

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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [infrastructure-and-integrations.md](../../architecture/infrastructure-and-integrations.md#transactional-outbox); [data-model.md](../../architecture/data-model.md#outbox_events); [queues-scheduler-and-monitoring.md](../../operations/queues-scheduler-and-monitoring.md#4-outbox-operations) |
| Stage plan | [stage-1-identity.md](../../plans/stage-1-identity.md) |
| Related issues | [S0-T03](../stage-0/S0-T03-postgresql-baseline-and-extensions.md), [S0-T04](../stage-0/S0-T04-redis-separation-and-queue-topology.md), [S0-T06](../stage-0/S0-T06-quality-tooling-and-test-harness.md) (prerequisites); [S1-T06](S1-T06-core-authentication-and-abuse-protection.md), [S1-T09](S1-T09-magic-link-sign-in.md), [S3-T03](../stage-3/S3-T03-approval-request-lifecycle.md), [S3-T04](../stage-3/S3-T04-business-signup-approval-and-suspension.md), [S3-T05](../stage-3/S3-T05-content-submission-and-first-publication.md), [S3-T09](../stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S5-T05](../stage-5/S5-T05-dual-provider-embeddings.md), [S6-T02](../stage-6/S6-T02-caching-and-invalidation.md), [S6-T04](../stage-6/S6-T04-scheduler-and-outbox-operations.md), [S6-T05](../stage-6/S6-T05-outgoing-webhooks.md), [S6-T06](../stage-6/S6-T06-notifications-and-mail-log.md) (dependents) |
| Related specifications | [S0-T04](../stage-0/S0-T04-redis-separation-and-queue-topology.md); [S0-T06](../stage-0/S0-T06-quality-tooling-and-test-harness.md); [`docs/issues/stage-6/S6-T04-scheduler-and-outbox-operations.md`](../stage-6/S6-T04-scheduler-and-outbox-operations.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None expected, unless the scope freeze names a location for the OQ-43 lifecycle and OQ-11h answers |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
