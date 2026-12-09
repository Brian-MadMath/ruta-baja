# S6-T06 — Notifications and mail log

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S6-T06 |
| Title | Notifications and mail log |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-6/S6-T06-notifications-and-mail-log.md` |
| Stage or milestone | Stage 6 — [Operations and PWA](../../plans/stage-6-operations-and-pwa.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (System / Mail log: metadata only) |
| Affected application areas and layers | Localized notifications for the source events and approved operational messages; mail-log package per OQ-05a keeping metadata, not sensitive bodies; authentication-mail delivery per OQ-42; log retention per OQ-20a |

## Objective and context

- **Desired outcome:** recipients receive notifications in their locale; mail logs keep metadata (recipient reference, template, timestamps, status) and never sensitive bodies, tokens or magic-link URLs; authentication mail follows OQ-42 without relocating the outbox; mail-log retention follows the OQ-20a decision for that log.
- **Relevant existing architecture:** [infrastructure-and-integrations.md §10](../../architecture/infrastructure-and-integrations.md#10-notifications-and-mail-log); [queues-scheduler-and-monitoring.md §6](../../operations/queues-scheduler-and-monitoring.md#6-notifications-mail-logs-and-webhooks).
- **Source authority:** [SPEC][spec] L297 (localized notifications; mail logs without sensitive bodies), L136.
- **Behaviour that must be preserved:** no tokens or sensitive payloads in `safe_payload` or logs; S1-T19 outbox location unchanged; no invented retention.
- **Applicable approved decisions:** P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T12](../stage-1/S1-T12-locale-resolution.md), [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S6-T03](S6-T03-queue-workers-and-job-monitoring.md) |
| Own stage entry | STAGE-6-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S6-T16](S6-T16-deployment-and-recovery-rehearsal.md) |
| Direct Class B decisions | OQ-05a, OQ-43, OQ-20a, OQ-42 |
| Resolution points | OQ-05a: "Ready: S6-T06"; OQ-43: "Lifecycle: Ready: S1-T19. Each mapping: Ready of its producer or consumer"; OQ-20a: "**Log retention:** decided per log by its first owner — S1-T14 (activity log), S1-T10 (authentication log), S3-T02 (field audits), S6-T06 (mail log) — at that owner's Ready. **Backup retention:** Ready: S6-T07. Backup retention is never a prerequisite of the logging issues"; OQ-42: "Ready: S1-T06 (first affected)" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T12](../stage-1/S1-T12-locale-resolution.md), [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S6-T03](S6-T03-queue-workers-and-job-monitoring.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-05a | Mail logs keep metadata, not sensitive bodies | Mail-log package | Decision; package acceptance | No mail log |
| OQ-43 | Only the five source event names; events never silently discarded; at-least-once processing, never exactly-once external delivery | Consumer registration for notifications | Decision | Only source events |
| OQ-20a | Minimal, restricted, encrypted, short documented retention; no IP or user agent in auth and audit logs; no invented duration | Mail-log retention duration | Decision | No purge of mail logs |
| OQ-42 | Does not relocate the S1-T19 outbox; tokens and sensitive notification payloads never in `safe_payload` | Authentication mail delivery and outbox use | Decision (S1-T06) | Authentication mail unchanged |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Notification classes for business events (approved, suspended) and other approved operational messages, localized.
  - Mail-log package per OQ-05a with body storage disabled.
  - Admin mail-log view with permission.
  - Mail-log retention per OQ-20a.
- **Explicitly excluded:**
  - Authentication mail implementation (S1-T06…S1-T09) beyond OQ-42 alignment.
  - Marketing mail.
- **Preserved behaviour:** S1-T19 outbox; S1-T12 locales.
- **Expected deliverables:** notifications, mail-log integration, view, tests.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Notifications render in the recipient's locale with fallback per S1-T12 | [SPEC][spec] L297 |
| FR-02 | Business owners are notified of approval and suspension through the outbox consumer | [SPEC][spec] L297 |
| FR-03 | Mail logs store metadata only; bodies, tokens and magic-link URLs are never stored | [SPEC][spec] L297; OQ-42 |
| FR-04 | Authentication mail follows the OQ-42 decision; the outbox location is unchanged | OQ-42 |
| FR-05 | Mail-log retention follows OQ-20a | OQ-20a |
| FR-06 | Only permitted admins view mail logs | [SPEC][spec] L310 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

Mail-log package schema (VER-02).

### Models and casts

Not applicable.

### Relationships

Not applicable.

### Constraints and indexes

Not applicable.

### Services and actions

- Notification classes; consumer.

### Authorization and ownership

- Admin permission.

### Filament resources and UI behaviour

- Admin mail log.

### Events and jobs

Not applicable.

### External integrations

- Mail transport per environment; tests use the array mailer.

### Cache and consistency

Not applicable.

### Privacy and security

- Bodies not stored.

### Accessibility

- Mail templates accessible; VER-11 for the view.

### Localization and formatting

- es, en, fr templates.

## Ordered implementation tasks

1. Confirm the four direct decisions.
2. Implement localized notifications (FR-01, FR-02).
3. Integrate the mail log with body storage disabled (FR-03).
4. Align authentication mail with OQ-42 (FR-04).
5. Add retention (FR-05).
6. Add the view and permissions (FR-06).
7. Add tests.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | A French-locale owner receives the French approval notification; a missing translation falls back as configured | Automated (PHP 8.3, SQLite in-memory): notification tests with the array mailer | Captured mail | FR-01 |
| AC-02 | `business.approved` and `business.suspended` each produce one notification to the owner | Automated (PHP 8.3, SQLite in-memory): consumer tests | Captured mail | FR-02 |
| AC-03 | After sending a magic-link email, the mail log contains no URL, token or body | Automated (PHP 8.3, SQLite in-memory): feature test | Row assertions | FR-03, FR-04 |
| AC-04 | Logs older than the decided retention are purged; newer ones remain | Automated (PHP 8.3, SQLite in-memory): time-controlled test | Row state | FR-05 |
| AC-05 | Non-permitted admins, businesses and travelers are denied the mail log | Automated (PHP 8.3, SQLite in-memory): Filament tests | Test output | FR-06 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Covered by feature tests |
| Architecture tests | yes | No token or URL reaches mail-log storage |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-05 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | No PostgreSQL-only behaviour |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Mail-log migrations on PostgreSQL |
| Manual Redis verification (operator, after cherry-pick) | yes | Notification jobs on the real queue |
| Filament / Livewire | yes | Mail-log view |
| Concurrency | no | None |
| External integration fakes | yes | Array mailer |
| Authorized sandbox | yes | Operator sends real mail through the configured transport on the verification environment |
| Other manual verification | no | No other manual checks |
| Accessibility | yes | VER-11 |
| Dependency acceptance | yes | Mail-log package (OQ-05a) |
| Filament Blueprint | no | Not large UI work |
| Security audit | no | Not an authorization or tenancy change; privacy covered by AC-03 |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-05a | B | Ready: S6-T06 | No mail log |
| OQ-43 | B | Lifecycle: Ready: S1-T19. Each mapping: Ready of its producer or consumer | Only source events |
| OQ-20a | B | **Log retention:** decided per log by its first owner — S1-T14 (activity log), S1-T10 (authentication log), S3-T02 (field audits), S6-T06 (mail log) — at that owner's Ready. **Backup retention:** Ready: S6-T07. Backup retention is never a prerequisite of the logging issues | No purge |
| OQ-42 | B | Ready: S1-T06 (first affected) | Authentication mail unchanged |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Mail-log package migrations |
| Additive changes | Notifications and view |
| Backfills | Not applicable |
| Data integrity | Not applicable |
| Environment and configuration | Mail transport configured by the operator |
| Cache and configuration refresh | None |
| Workers and scheduler | Notification workers |
| External side-effect recovery | Real mail sent in production |
| Safe rollback boundary | Disabling notifications is safe |
| Manual operational verification | Operator sends real mail on the verification environment |

## Verification evidence

Filled in only when a task authorizes it, with executed results. Allowed outcomes: **Not run**, **Passed**, **Failed**, **Unverified**, **Accepted limitation**. An agent reports a manual part as **manual (PostgreSQL)** or **manual (Redis)** — neither an automated pass nor an automated failure — and the operator later records Passed or Failed for it.

| Criterion | Command or manual procedure | Outcome | Result detail | Evidence reference | Remaining limitation | Limitation decision |
| --- | --- | --- | --- | --- | --- | --- |
| AC-01 | Method stated in AC-01 | Not run | — | — | Not yet implemented | Not applicable |
| AC-02 | Method stated in AC-02 | Not run | — | — | Not yet implemented | Not applicable |
| AC-03 | Method stated in AC-03 | Not run | — | — | Not yet implemented | Not applicable |
| AC-04 | Method stated in AC-04 | Not run | — | — | Not yet implemented | Not applicable |
| AC-05 | Method stated in AC-05 | Not run | — | — | Not yet implemented | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [infrastructure-and-integrations.md §10](../../architecture/infrastructure-and-integrations.md#10-notifications-and-mail-log) |
| Stage plan | [stage-6-operations-and-pwa.md](../../plans/stage-6-operations-and-pwa.md) |
| Related issues | [S1-T06](../stage-1/S1-T06-core-authentication-and-abuse-protection.md), [S1-T12](../stage-1/S1-T12-locale-resolution.md), [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S6-T03](S6-T03-queue-workers-and-job-monitoring.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
