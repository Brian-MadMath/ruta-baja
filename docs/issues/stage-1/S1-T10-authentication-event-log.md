# S1-T10 — Authentication event log

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S1-T10 |
| Title | Authentication event log |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-1/S1-T10-authentication-event-log.md` |
| Stage or milestone | Stage 1 — [Identity and Authorization](../../plans/stage-1-identity.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Records events from the Admin, Business and Account authentication flows. Read surface: Admin panel only (System "auth log"). No Business or Account read access |
| Affected application areas and layers | Authentication event-log package chosen under OQ-05c and its migration, event recording hooks for password, passkey, Google and magic-link flows, redaction configuration, retention configuration (OQ-20a log component), Admin read-only log page |

## Objective and context

- **Desired outcome:** every authentication method delivered in Stage 1 — password (S1-T06), Google (S1-T07), passkey (S1-T08) and magic link (S1-T09) — records its sign-in, failure and sign-out events for all three panels in one authentication log that stores no IP address or user agent, keeps no secrets, is readable only by authorized admins and is retained under the approved own-log retention.
- **Relevant existing architecture:** [identity-and-authorization.md §4.8](../../architecture/identity-and-authorization.md#48-authentication-event-logging); [privacy-and-security.md §4.5](../../architecture/privacy-and-security.md#45-logging-redaction), [§7](../../architecture/privacy-and-security.md#7-retention); [filament-panels-and-resources.md §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel); [dependencies-and-compatibility.md §4.2](../../development/dependencies-and-compatibility.md#42-queued-capabilities-without-an-exact-package).
- **Source authority:** [SPEC][spec] L92 (Admin / System auth log), L111 (auth events from verified package migrations; no IP or user agent), L258 (logging redaction), L376 (authentication log T/H until a package is chosen).
- **Behaviour that must be preserved:** the earlier authentication issues contain no temporary competing log; the activity log (S1-T14) and field audits (S3-T02) remain separate logs.
- **Applicable approved decisions:** P-D17 (activity logging separate and earlier); the sequencing rule in [IDN §4.8](../../architecture/identity-and-authorization.md#48-authentication-event-logging): logging is completed here, not deferred to Stage 4.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T06](S1-T06-core-authentication-and-abuse-protection.md), [S1-T07](S1-T07-google-sign-in.md), [S1-T08](S1-T08-passkeys.md), [S1-T09](S1-T09-magic-link-sign-in.md) |
| Own stage entry | STAGE-1-ENTRY |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | None |
| Direct Class B decisions | OQ-05c, OQ-20a |
| Resolution points | OQ-05c: "Ready: S1-T10". OQ-20a — **log-retention component only**: "decided per log by its first owner — … S1-T10 (authentication log) … at that owner's Ready". The backup-retention component ("Ready: S6-T07") is never a prerequisite of this issue |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-15 (authentication-log privacy: no IP or user agent; approved redaction), VER-01, VER-02 (package acceptance and migration review), VER-11 (manual accessibility of the Admin log page) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | To be confirmed at intake: S1-T06…S1-T09 accepted and integrated |
| Inherited blockers | Blocked by inheritance while any of S1-T06…S1-T09 is not accepted and integrated |

**Decision detail.**

- **OQ-05c (authentication event-log package).** Invariant: no IP or user agent; covers every method. Component: the exact package. Evidence: selection, acceptance (VER-01, VER-02), configuration showing IP and user agent disabled, tests per method. Boundary: no package installed before the decision; if no candidate can be configured without IP or user-agent persistence, that is escalated, not worked around.
- **OQ-20a (authentication-log retention only).** Invariant: minimal, restricted, short documented retention; no invented duration. Component: the retention duration for the authentication log. Evidence: the decision, then configuration and a test showing entries beyond the period are removable by the approved mechanism. Boundary: no duration invented; backup retention is out of scope.

A documented dependency is not a satisfied dependency.

## Scope

- **Included:** package acceptance; recording successful sign-in, failed sign-in and sign-out for each Stage 1 method on each panel; IP and user-agent exclusion; redaction of secrets; authentication-log retention configuration; an Admin read-only auth-log page restricted by permission.
- **Explicitly excluded:** activity logging (S1-T14); field auditing and the broader admin log surfaces (S3-T02); mail log (S6-T06); backup retention (S6-T07); erasure-time anonymization of logs (S4-T11); scheduler wiring for operational purge beyond configuring the retention (S6-T03 owns scheduling infrastructure).
- **Preserved behaviour:** S1-T06…S1-T09 flows behave identically apart from recording events; a logging failure never grants access.
- **Expected deliverables:** package acceptance record, configuration, recording integration for all methods, Admin page, tests.
- **Authorized documentation changes:** to be fixed by the scope freeze; expected: OQ-05c and OQ-20a outcomes and the package row in [dependencies-and-compatibility.md](../../development/dependencies-and-compatibility.md).
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Successful sign-in, failed sign-in and sign-out are recorded for password, passkey, Google and magic-link flows on every panel where the method is allowed | [IDN §4.8](../../architecture/identity-and-authorization.md#48-authentication-event-logging); [SPEC][spec] L111 |
| FR-02 | No log entry stores an IP address or user agent, in any column or serialized property | [SPEC][spec] L111; VER-15 |
| FR-03 | No log entry stores a password, token, magic link, OAuth code or other secret | [SPEC][spec] L258 |
| FR-04 | Entries are readable only on the Admin panel by admins holding the auth-log permission; no create, edit or delete action exists in the UI | [SPEC][spec] L92 |
| FR-05 | Retention of authentication-log entries follows the OQ-20a authentication-log decision | OQ-20a |
| FR-06 | A failure to write a log entry is observable and never changes the authentication outcome into a success | [IDN §8](../../architecture/identity-and-authorization.md#8-failure-and-concurrency-boundaries) |
| FR-07 | The authentication log is a single implementation; no earlier authentication issue keeps a temporary competing log | [IDN §4.8](../../architecture/identity-and-authorization.md#48-authentication-event-logging) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

Authentication-event persistence comes from the OQ-05c package migration, reviewed against the dictionary (VER-02). The review must confirm whether the migration defines IP or user-agent columns; if it does, configuration must guarantee they are never populated, and the finding is recorded (an application migration that alters a package table needs gate approval). Consumes `users`.

### Models and casts

The package's event model references the authenticating user when known; failed attempts for unknown accounts store no submitted secret.

### Relationships

Event belongs to user (nullable for unknown accounts, as the package allows).

### Constraints and indexes

As defined by the accepted package; reviewed for an index supporting retention by time.

### Services and actions

Recording hooks attached to each method's success, failure and sign-out points; retention mechanism configured per OQ-20a.

### Authorization and ownership

A permission for viewing the auth log, assigned through S1-T02 roles; Business and Account panels have no route to it; direct URLs are refused.

### Filament resources and UI behaviour

Admin / System "auth log": read-only list with filters by user, method, outcome and date; no create, edit, delete or bulk actions. Exact component APIs confirmed at intake.

### Events and jobs

Not applicable — entries are written synchronously with the authentication outcome or by the package's own mechanism; no outbox event.

### External integrations

Not applicable.

### Cache and consistency

Not applicable — no caching of log entries.

### Privacy and security

Main risks: personal-data over-collection (IP, user agent), secret leakage and unauthorized reading. FR-02–FR-04 address them. Entries are personal data subject to later erasure anonymization (S4-T11).

### Accessibility

The Admin log table and filters meet the VER-11 checks (labels, keyboard, contrast, text state indicators).

### Localization and formatting

Event labels translatable; timestamps shown in the viewer's locale and timezone formatting.

## Ordered implementation tasks

1. Confirm OQ-05c and the OQ-20a authentication-log decision; confirm S1-T06…S1-T09 are integrated.
2. Accept the package (VER-01) and review its migration (VER-02).
3. Configure IP and user-agent exclusion and redaction (FR-02, FR-03).
4. Attach recording to each method (FR-01, FR-06) and remove any temporary competing logging (FR-07).
5. Configure retention (FR-05).
6. Build the Admin read-only page and permission (FR-04).
7. Run feature, PostgreSQL and privacy tests; manual accessibility checks.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | For each allowed method and panel, a successful sign-in, a failed sign-in and a sign-out each produce exactly one entry with the correct outcome | Feature tests per method and panel | Results; entry listing | FR-01 |
| AC-02 | No entry contains an IP address or user agent in any column or JSON property, including when requests carry them | Automated (PHP 8.3, SQLite in-memory): row inspection on SQLite after the test run; schema review (VER-15) | Inspection record | FR-02 |
| AC-03 | No entry contains a submitted password, token, link or OAuth code | Search of persisted entries after tests submitting known secret values | Search results | FR-03 |
| AC-04 | An admin without the permission, a business user and a traveler cannot open the auth log, including by direct URL and Livewire request; no mutation action exists | Feature and Livewire tests | Results | FR-04 |
| AC-05 | Entries older than the OQ-20a period are removed or anonymized by the approved mechanism, and newer entries remain | Automated (PHP 8.3, SQLite in-memory): test with controlled time | Results | FR-05 |
| AC-06 | With log writing forced to fail, a failed authentication stays failed and the failure is reported | Feature test with injected failure | Results; reported error | FR-06 |
| AC-07 | A repository search finds no other authentication-log implementation | Code search | Search output | FR-07 |
| AC-08 | The Admin log page passes the manual accessibility checks | Manual checks (VER-11) | Results | FR-04 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Behaviour depends on persistence and the auth flows |
| Architecture tests | yes | Proves no code path writes authentication events outside the accepted package |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Proves per-method recording, access restriction and failure handling (AC-01, AC-04, AC-06) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Proves privacy of persisted rows and retention behaviour on real PostgreSQL by the operator (AC-02, AC-03, AC-05) |
| Manual Redis verification (operator, after cherry-pick) | no | The log is not stored in Redis; session behaviour is S1-T06's |
| Filament / Livewire | yes | Proves the read-only page and its Livewire requests are permission-guarded |
| Concurrency | no | Appending entries has no shared-state race relevant to acceptance |
| External integration fakes | yes | Google and mail fakes are reused to drive the method flows |
| Authorized sandbox | no | Not required |
| Other manual verification | yes | Schema and configuration review for IP and user-agent exclusion (VER-15) |
| Accessibility | yes | VER-11 checks of the Admin log page |
| Dependency acceptance | yes | OQ-05c package (VER-01, VER-02) |
| Filament Blueprint | not required | An Admin read-only log page with table and filters is planned; read-only Blueprint planning after the scope freeze, or an explicitly approved P-D25 alternative. Under P-D49 this is not large UI work: the Blueprint guidelines apply during implementation and no separate Blueprint prompt runs |
| Security audit | required | High-risk: Admin panel log access and the privacy boundary of authentication data across all three panels' flows. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-05c | B | Ready: S1-T10 | No package installed before the decision |
| OQ-20a (authentication-log component) | B | Decided by S1-T10 at its Ready | No invented duration; backup retention (Ready: S6-T07) excluded |
| VER-15 | — | — | Privacy review and row inspection |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Package migration after `users` |
| Additive changes | Additive only |
| Backfills | Not applicable — no historical events are reconstructed |
| Data integrity | Entries are append-only through the UI |
| Environment and configuration | Retention and redaction settings committed as non-secret configuration |
| Cache and configuration refresh | Configuration cache refreshed |
| Workers and scheduler | Retention purge scheduling registered with the scheduler infrastructure when it exists (S6-T03); until then the mechanism is runnable and tested |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Disabling recording stops new entries; existing entries are kept, never dropped by rollback |
| Manual operational verification | Inspect a sample of production-like entries for IP and user-agent absence after enabling |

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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [identity-and-authorization.md §4.8](../../architecture/identity-and-authorization.md#48-authentication-event-logging); [privacy-and-security.md](../../architecture/privacy-and-security.md) |
| Stage plan | [stage-1-identity.md](../../plans/stage-1-identity.md) |
| Related issues | [S1-T06](S1-T06-core-authentication-and-abuse-protection.md), [S1-T07](S1-T07-google-sign-in.md), [S1-T08](S1-T08-passkeys.md), [S1-T09](S1-T09-magic-link-sign-in.md) (prerequisites); [S1-T14](S1-T14-activity-logging-foundation.md) (activity log); [S3-T02](../stage-3/S3-T02-field-auditing-and-log-surfaces.md) (field audits and log surfaces); [S4-T11](../stage-4/S4-T11-account-deletion-and-erasure.md) (erasure anonymization); [S6-T07](../stage-6/S6-T07-backups-and-restore.md) (backup retention) |
| Related specifications | [`docs/issues/stage-1/S1-T06-core-authentication-and-abuse-protection.md`](S1-T06-core-authentication-and-abuse-protection.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | [dependencies-and-compatibility.md](../../development/dependencies-and-compatibility.md), as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
