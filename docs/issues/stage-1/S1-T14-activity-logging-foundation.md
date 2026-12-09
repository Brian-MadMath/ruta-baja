# S1-T14 — Activity logging foundation

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S1-T14 |
| Title | Activity logging foundation |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-1/S1-T14-activity-logging-foundation.md` |
| Stage or milestone | Stage 1 — [Identity and Authorization](../../plans/stage-1-identity.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None directly. No log surface is created (S3-T02 owns Admin activity and audit surfaces). Consumers in Stage 1 are the S1-T03 command and S1-T13 Admin user and role management |
| Affected application areas and layers | `spatie/laravel-activitylog` package acceptance and configuration, its upstream migration (`activity_log`), an application recording service used by domain actions, the activity-event catalog (OQ-45), the actor-anonymization contract (OQ-51), retention for the activity log (OQ-20a), architecture and integration tests |

## Objective and context

- **Desired outcome:** a single canonical activity-log foundation exists before the first audited operation. Domain actions can record an explicit business event from the approved catalog, in the same database transaction as the change it describes. Ordinary users cannot alter or delete entries, no IP address or user agent is stored, erased actors can be anonymized through a defined contract, and the activity log's own retention is applied as decided.
- **Relevant existing architecture:** [identity-and-authorization.md §4.9](../../architecture/identity-and-authorization.md#49-activity-logging-foundation-amendment); [moderation-and-publication.md §4.6](../../architecture/moderation-and-publication.md#46-activity-audit-and-outbox); [data-model.md — activity_log](../../architecture/data-model.md#activity_log); [privacy-and-security.md §4.5](../../architecture/privacy-and-security.md#45-logging-redaction) and [§7](../../architecture/privacy-and-security.md#7-retention).
- **Source authority:** [SPEC][spec] L206 (explicit business events only; erased actors anonymized; append-only for ordinary users; tightly controlled read access), L258 (logging redaction), L380 (package acceptance).
- **Behaviour that must be preserved:** one activity package only; activity entries are explicit business events, not every save; field auditing is a separate concern (S3-T02); authentication events are a separate log (S1-T10); outbox events (S1-T19) are not activity events.
- **Applicable approved decisions:** P-D17 (early activity logging before S1-T03 and S1-T13; conditional S1-T11 → S1-T14 edge), RISK-01.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S0-T06](../stage-0/S0-T06-quality-tooling-and-test-harness.md), [S1-T01](S1-T01-user-identity.md) |
| Own stage entry | STAGE-1-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Conditional reverse dependency: S1-T11 requires this issue only if **OQ-45** establishes that business registration emits a required activity event. Inactive by default ([roadmap §9](../../plans/README.md#9-conditional-dependency-and-activation-rules)) |
| Directly blocked issues | [S1-T03](S1-T03-super-admin-authority.md), [S1-T13](S1-T13-admin-user-and-role-management.md), [S3-T02](../stage-3/S3-T02-field-auditing-and-log-surfaces.md), [S3-T03](../stage-3/S3-T03-approval-request-lifecycle.md), [S4-T11](../stage-4/S4-T11-account-deletion-and-erasure.md), [S5-T08](../stage-5/S5-T08-admin-mcp-server.md), [S6-T01](../stage-6/S6-T01-settings-cluster.md), [S6-T17](../stage-6/S6-T17-administrative-impersonation.md) |
| Direct Class B decisions | OQ-45, OQ-51, OQ-20a (own activity-log retention only) |
| Resolution points | OQ-45: "Ready: S1-T14 (first affected). If registration requires an activity event, the optional edge S1-T11 → S1-T14 applies". OQ-51: "Ready: S1-T14 (first affected)". OQ-20a: "**Log retention:** decided per log by its first owner — S1-T14 (activity log) … at that owner's Ready. **Backup retention:** Ready: S6-T07. Backup retention is never a prerequisite of the logging issues" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-02 (upstream `activity_log` migration), VER-15 (activity-log privacy: no IP or user agent; redaction), VER-01 (package resolution and audit at acceptance) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL verification environment for the manual checks |
| Prerequisite changes present in the authorized base | S0-T06 and S1-T01 accepted and integrated in the authorized base; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while S0-T06 or S1-T01 is not accepted and integrated |

**Direct decision details.**

- **OQ-45** — Invariant: explicit business events only, not every save; append-only. Component for this issue: the complete required security and business activity-event catalog, as first affected owner. Required evidence: the approved catalog. Boundary: no event name is invented here; the recording service accepts only catalog events. The catalog also decides whether registration (S1-T11) records an event, which activates the optional edge.
- **OQ-51** — Invariant: erased actors are anonymized in logs. Component for this issue: the actor anonymization mechanism, as first affected owner. Boundary: this issue defines and tests the contract; S4-T11 invokes it during erasure. No mechanism is chosen in this specification.
- **OQ-20a (own activity-log retention only)** — Invariant: minimal, restricted, short documented retention; no invented duration. Component for this issue: the activity log's retention duration. Backup retention is decided at S6-T07 and is never a prerequisite here.

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Acceptance of `spatie/laravel-activitylog` under the acceptance procedure: stable resolution, upstream migration review against the dictionary (VER-02), licence and maintenance review, `composer audit`.
  - Configuration that disables automatic logging of every model save and any storage of IP address or user agent.
  - An application recording service through which domain actions record catalog events with actor, subject, event and redacted safe properties, participating in the caller's transaction.
  - Enforcement of append-only behaviour for ordinary application paths.
  - The actor-anonymization contract (OQ-51) as an invocable operation with tests.
  - Retention of the activity log as decided under OQ-20a.
  - Recording the approved catalog in the architecture documentation as the scope freeze authorizes.
- **Explicitly excluded:**
  - Field auditing and the `owen-it/laravel-auditing` package (S3-T02).
  - Admin activity and audit log interfaces, including `pxlrbt/filament-activity-log` (S3-T02).
  - Authentication event logging (S1-T10).
  - Mail log (S6-T06) and the transactional outbox (S1-T19).
  - Invoking anonymization during account erasure (S4-T11).
  - Backup retention (S6-T07).
- **Preserved behaviour:** S1-T01 user identity and protected fields; no activity entries outside the catalog.
- **Expected deliverables:** accepted package and migration, recording service, configuration, tests, catalog documentation, register entry update.
- **Authorized documentation changes:** fixed by the scope freeze. Expected: the approved OQ-45 catalog and OQ-51 contract recorded in [identity-and-authorization.md §4.9](../../architecture/identity-and-authorization.md#49-activity-logging-foundation-amendment) or the location the scope freeze names; the compatibility register entry.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | `spatie/laravel-activitylog` is the single activity-log package; it is accepted under the acceptance procedure and its upstream migration is reviewed against the dictionary before use | [DEP §6](../../development/dependencies-and-compatibility.md#6-acceptance-procedure); [data-model.md — activity_log](../../architecture/data-model.md#activity_log); VER-02 |
| FR-02 | Automatic logging of every model save is not enabled; entries are written only for catalog events | [SPEC][spec] L206; OQ-45 |
| FR-03 | A recording service accepts only events from the approved OQ-45 catalog and records actor, subject and event; any other event name is rejected | OQ-45 |
| FR-04 | When called inside a domain transaction, the entry commits or rolls back with that transaction; no entry exists for a rolled-back change, and no change commits without its required entry | P-D17; [MOD §4.6](../../architecture/moderation-and-publication.md#46-activity-audit-and-outbox) |
| FR-05 | Ordinary application paths provide no update or delete of activity entries; entries are append-only for ordinary users, and read access is permission-controlled | [SPEC][spec] L206 |
| FR-06 | No IP address or user agent is persisted in activity entries; properties exclude passwords, tokens, secrets and sensitive traveler data | [SPEC][spec] L206, L258; VER-15 |
| FR-07 | An actor-anonymization operation exists, per OQ-51, that removes the identification of an erased actor from activity entries while keeping the business event | OQ-51; [PRV §6](../../architecture/privacy-and-security.md#6-account-deletion-and-erasure) |
| FR-08 | The activity log's retention follows the OQ-20a activity-log decision; no duration is invented and backup retention is not handled here | OQ-20a |
| FR-09 | The foundation does not depend on S3-T02 field auditing; S1-T03 and S1-T13 can record their events with only this issue integrated | P-D17 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

Creates the package-owned `activity_log` table through the upstream migration (columns are upstream, pending VER-02; the dictionary adds no column). Migration ordering: after S1-T01 `users`. No application column is added. If an anonymization or retention decision needs a schema change, it is raised as a decision at intake.

### Models and casts

Uses the package's activity model as installed; any application subclass is decided at intake from installed source. Properties are stored as the package defines; the recording service filters them before writing.

### Relationships

Causer and subject are polymorphic references using the S1-T16 morph-alias conventions where those apply; causer is the authenticated actor or the system actor approved under OQ-45.

### Constraints and indexes

Upstream indexes as installed (VER-02). No additional constraint is invented. Append-only behaviour is enforced in application paths; whether a database-level protection is added is a decision raised at intake, not assumed.

### Services and actions

Recording service — callers: domain actions (S1-T03, S1-T13 first; later Stage 3 and Stage 4 issues). Input: catalog event, actor, subject, safe properties. Validation: event in catalog; properties redacted. Transaction: joins the caller's transaction. Failure: if the entry cannot be written, the caller's transaction fails. Anonymization operation — caller: S4-T11 erasure workflow; idempotent; transactional.

### Authorization and ownership

No user-facing access in this issue. Reading entries requires an explicit permission defined with S1-T02 conventions; surfaces are S3-T02's. Ordinary users have no write path.

### Filament resources and UI behaviour

Not applicable — no panel surface; S3-T02 provides Admin activity and audit surfaces.

### Events and jobs

Activity entries are not outbox events and do not dispatch external effects. A retention pruning job, if the OQ-20a decision requires scheduled pruning, is defined here and scheduled through the central scheduler integration owned later by S6-T04 ([QSM §5](../../operations/queues-scheduler-and-monitoring.md#5-scheduled-responsibilities)); any interim execution before then needs an operator decision.

### External integrations

Not applicable — no external service.

### Cache and consistency

Not applicable — entries are written synchronously in the database transaction.

### Privacy and security

Risks: logs leaking credentials or traveler data through properties; IP/user-agent capture by package defaults; tampering by ordinary users; actor identity persisting after erasure. Mitigations: FR-05…FR-07 and the VER-15 configuration review.

### Accessibility

Not applicable — no user interface.

### Localization and formatting

Event identifiers are stable keys, not translated text; any human-readable labels belong to the S3-T02 surfaces.

## Ordered implementation tasks

1. Confirm at intake that OQ-45, OQ-51 and the OQ-20a activity-log component are decided.
2. Accept the package and review its upstream migration (FR-01).
3. Configure explicit-event-only logging without IP or user agent (FR-02, FR-06).
4. Implement the recording service with catalog validation and transaction participation (FR-03, FR-04).
5. Enforce append-only access and read permission (FR-05).
6. Implement the anonymization contract and retention (FR-07, FR-08).
7. Add architecture, PostgreSQL and privacy tests; record the catalog in the documentation the scope freeze names (FR-09).

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The package resolves to a stable version, `composer audit` is clean or findings are recorded, and its migration is reviewed against the dictionary | Dependency acceptance procedure; migration review | Resolution and audit output; migration review notes | FR-01; VER-01, VER-02 |
| AC-02 | Saving a model without calling the recording service creates no activity entry | Automated (PHP 8.3, SQLite in-memory): feature test | Entry count unchanged | FR-02 |
| AC-03 | Recording a catalog event stores actor, subject and event; recording a non-catalog event name fails | Feature test | Stored row; error | FR-03 |
| AC-04 | A transaction that records an event and then fails leaves no entry; a committed change that requires an event has exactly one entry | Automated (PHP 8.3, SQLite in-memory): transaction test (PostgreSQL-only parts skip on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the action with the documented failure injection enabled, then without it; expected: with the injection every listed table is unchanged; without it every listed row commits together; evidence: before/after row counts per table | Row counts; operator-recorded before/after row counts per table | FR-04 |
| AC-05 | No application route, action or model path lets an ordinary user update or delete an entry; reading without the permission is denied | Feature and architecture tests | Responses; test output | FR-05 |
| AC-06 | Entries recorded during authenticated requests contain no IP address or user agent and no password, token or secret in properties | Automated (PHP 8.3, SQLite in-memory): feature test inspecting stored rows; configuration review (VER-15) | Row inspection; configuration excerpt | FR-06; VER-15 |
| AC-07 | Running the anonymization operation for an erased actor removes their identification from existing entries, keeps the events, and is idempotent | Automated (PHP 8.3, SQLite in-memory): feature test | Before/after rows | FR-07; OQ-51 |
| AC-08 | Entries older than the decided retention are removed by the retention mechanism and newer entries remain | Feature test with controlled timestamps | Row counts and decision reference | FR-08; OQ-20a |
| AC-09 | With only S1-T14 integrated (no field-auditing package installed), a recording call from an S1-T03-style action succeeds | Architecture or dependency check plus feature test | Package list; test output | FR-09 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Proves catalog validation and property redaction rules independently of storage |
| Architecture tests | yes | Proves domain actions record through the service and that no ordinary path updates or deletes entries (AC-05) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Proves explicit-event recording, permission-controlled reads and privacy (AC-02, AC-03, AC-05, AC-06) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Proves transactional atomicity, anonymization and retention on real PostgreSQL by the operator (AC-04, AC-07, AC-08) |
| Manual Redis verification (operator, after cherry-pick) | no | Activity logging does not use Redis |
| Filament / Livewire | no | No panel surface (S3-T02) |
| Concurrency | no | Entries are append-only inserts inside the caller's transaction; concurrency of callers is tested by their owners |
| External integration fakes | no | No external service |
| Authorized sandbox | no | No external service |
| Other manual verification | yes | VER-15 configuration review of the installed package |
| Accessibility | no | No user interface |
| Dependency acceptance | yes | Package acceptance and upstream migration review (AC-01; VER-01, VER-02) |
| Filament Blueprint | not required | No Filament resource, page, schema, table or action |
| Security audit | not required | No panel access or tenancy surface; the security-relevant privacy and append-only rules are verified by AC-05 and AC-06 and audited again with the S3-T02 surfaces |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-45 | B | Ready: S1-T14 (first affected). If registration requires an activity event, the optional edge S1-T11 → S1-T14 applies | No invented event names |
| OQ-51 | B | Ready: S1-T14 (first affected) | Contract tested here, invoked by S4-T11 |
| OQ-20a | B | Log retention: S1-T14 (activity log) at its Ready; backup retention: S6-T07 | Own log only; no invented duration |
| RISK-01 | — | — | Decisions resolved before Ready; no temporary logging mechanism |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Upstream `activity_log` migration after `users` (S1-T01) and before any consumer (S1-T03, S1-T13) is deployed |
| Additive changes | New table and configuration only |
| Backfills | Not applicable — no historical events are fabricated |
| Data integrity | Entries are never edited or deleted outside the approved retention and anonymization operations |
| Environment and configuration | Package configuration committed; no secret involved |
| Cache and configuration refresh | Configuration cache refreshed on deployment |
| Workers and scheduler | Retention pruning, if the OQ-20a decision requires it, is scheduled when S6-T04 integrates central scheduling; any interim execution before then needs an operator decision |
| External side-effect recovery | Not applicable — no external effects |
| Safe rollback boundary | Code rollback leaves the table and entries in place; the table is never dropped by rollback |
| Manual operational verification | Inspect stored entries for absent IP and user agent after deployment to a non-production environment |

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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [identity-and-authorization.md §4.9](../../architecture/identity-and-authorization.md#49-activity-logging-foundation-amendment); [data-model.md — activity_log](../../architecture/data-model.md#activity_log); [privacy-and-security.md](../../architecture/privacy-and-security.md) |
| Stage plan | [stage-1-identity.md](../../plans/stage-1-identity.md) |
| Related issues | [S1-T03](S1-T03-super-admin-authority.md), [S1-T13](S1-T13-admin-user-and-role-management.md) (first consumers), [S1-T11](S1-T11-business-registration-and-pending-admission.md) (conditional), [S3-T02](../stage-3/S3-T02-field-auditing-and-log-surfaces.md) (surfaces and field auditing), [S4-T11](../stage-4/S4-T11-account-deletion-and-erasure.md) (erasure), [S1-T10](S1-T10-authentication-event-log.md) (separate authentication log) |
| Related specifications | [`docs/issues/stage-1/S1-T03-super-admin-authority.md`](S1-T03-super-admin-authority.md), [`docs/issues/stage-3/S3-T02-field-auditing-and-log-surfaces.md`](../stage-3/S3-T02-field-auditing-and-log-surfaces.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | Catalog and anonymization contract recording, as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
