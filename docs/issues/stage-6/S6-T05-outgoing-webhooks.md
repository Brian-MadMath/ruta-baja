# S6-T05 — Outgoing webhooks

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S6-T05 |
| Title | Outgoing webhooks |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-6/S6-T05-outgoing-webhooks.md` |
| Stage or milestone | Stage 6 — [Operations and PWA](../../plans/stage-6-operations-and-pwa.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (System / Webhooks: endpoints and delivery logs) |
| Affected application areas and layers | marjose123/filament-webhook-server adoption; endpoint management; outbox consumer for the five source events; HMAC signing over timestamp, body and event ID; SSRF controls (HTTPS only, approved hosts, no private IPs, safe redirects); retries with backoff; payload stripping |

## Objective and context

- **Desired outcome:** administrators register webhook endpoints on approved HTTPS hosts; committed source events are delivered at least once, signed with HMAC over timestamp, body and event ID, retried with backoff, stripped of secrets and personal data and never sent to private addresses or through unsafe redirects. Plugin signing and host behaviour are verified (OQ-30).
- **Relevant existing architecture:** [infrastructure-and-integrations.md §9](../../architecture/infrastructure-and-integrations.md#9-outgoing-webhooks); [queues-scheduler-and-monitoring.md §6](../../operations/queues-scheduler-and-monitoring.md#6-notifications-mail-logs-and-webhooks).
- **Source authority:** [SPEC][spec] L297 (webhooks, signing, SSRF), L366 (plugin status T: verify signing and SSRF).
- **Behaviour that must be preserved:** at-least-once delivery, never exactly-once; only the five source events; no personal data in deliveries; agents make no real outbound call (P-D49).
- **Applicable approved decisions:** P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S6-T03](S6-T03-queue-workers-and-job-monitoring.md) |
| Own stage entry | STAGE-6-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S6-T16](S6-T16-deployment-and-recovery-rehearsal.md) |
| Direct Class B decisions | OQ-30, OQ-43 |
| Resolution points | OQ-30: "Ready: S6-T05"; OQ-43: "Lifecycle: Ready: S1-T19. Each mapping: Ready of its producer or consumer" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S6-T03](S6-T03-queue-workers-and-job-monitoring.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-30 | HMAC over timestamp, body and event ID; HTTPS, approved hosts, no private IPs, safe redirects | Plugin signing, approved-host and redirect behaviour | Verification record; signing and SSRF tests | No endpoint delivery enabled |
| OQ-43 | Only the five source event names; events never silently discarded; at-least-once processing, never exactly-once external delivery | Consumer registration and late-consumer handling | Decision; consumer tests | Only source events |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Package acceptance and installation.
  - Admin endpoint and delivery-log resources with permissions.
  - Outbox consumer dispatching deliveries.
  - Signing, SSRF checks, retries, payload stripping.
- **Explicitly excluded:**
  - Inbound webhooks.
  - Events beyond the source catalog.
- **Preserved behaviour:** S1-T19 outbox contract.
- **Expected deliverables:** package record, consumer, resources, tests, manual check list, security-audit record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Only the five source events are deliverable | [SPEC][spec] L297 |
| FR-02 | Each delivery is signed with HMAC over timestamp, body and event ID, and the event ID is included for receiver deduplication | [SPEC][spec] L297; OQ-30 |
| FR-03 | Endpoints must be HTTPS on approved hosts; private, loopback and link-local addresses are refused at registration and at delivery time (after DNS resolution) | [SPEC][spec] L297 |
| FR-04 | Redirects are followed only to approved HTTPS hosts or not at all, per OQ-30 | OQ-30 |
| FR-05 | Payloads contain no secrets, tokens or personal data | [SPEC][spec] L297 |
| FR-06 | Failed deliveries retry with backoff and are visible in delivery logs; delivery is at least once | [SPEC][spec] L297 |
| FR-07 | Only admins with permission manage endpoints and view logs | [SPEC][spec] L310 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

Plugin schema (VER-02 review).

### Models and casts

Not applicable.

### Relationships

Not applicable.

### Constraints and indexes

Not applicable.

### Services and actions

- Webhook consumer dispatching deliveries on the `webhooks` queue; host validator with resolved-IP check.

### Authorization and ownership

- Admin permissions.

### Filament resources and UI behaviour

- Admin System / Webhooks.

### Events and jobs

Not applicable.

### External integrations

- Outbound HTTPS to approved hosts only.

### Cache and consistency

Not applicable.

### Privacy and security

- Payload allowlist of safe fields.

### Accessibility

- VER-11.

### Localization and formatting

Not applicable.

## Ordered implementation tasks

1. Confirm OQ-30 and OQ-43; run package acceptance.
2. Implement the consumer (FR-01, FR-06).
3. Verify and configure signing (FR-02).
4. Implement host and redirect controls (FR-03, FR-04).
5. Implement payload stripping (FR-05).
6. Add resources and permissions (FR-07).
7. Add tests and manual checks; run the security audit last.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | A `content.published` event produces a delivery; no other event name does | Automated (PHP 8.3, SQLite in-memory): consumer test with the HTTP fake | Recorded requests | FR-01 |
| AC-02 | The signature verifies with the shared secret over timestamp, body and event ID; altering any one fails verification | Automated (PHP 8.3, SQLite in-memory): unit test | Test output | FR-02 |
| AC-03 | Registering `http://`, `https://10.0.0.1`, `https://localhost` or a host resolving to a private IP fails; a delivery whose host later resolves privately is refused | Automated (PHP 8.3, SQLite in-memory): tests with a resolver fake | Test output | FR-03 |
| AC-04 | A redirect to an unapproved or private host is not followed | Automated (PHP 8.3, SQLite in-memory): test with the HTTP fake | Test output | FR-04 |
| AC-05 | Delivered bodies contain no token, secret or personal sentinel | Automated (PHP 8.3, SQLite in-memory): consumer test | Body assertions | FR-05 |
| AC-06 | A 500 response triggers retries with backoff and a failed log entry; a duplicate event delivery carries the same event ID | Automated (PHP 8.3, SQLite in-memory): tests with the HTTP fake. Manual (Redis), operator, isolated verification environment after cherry-pick: point an endpoint at a test receiver that returns 500, then 200; expected: deliveries retry with backoff until success; the log shows each attempt with one event ID; evidence: worker log, delivery log and receiver log | Test output; operator-recorded log | FR-06 |
| AC-07 | Non-permitted admins, businesses and travelers are denied | Automated (PHP 8.3, SQLite in-memory): Filament tests | Test output | FR-07 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Signing and host validation |
| Architecture tests | yes | No outbound call inside domain transactions |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-07 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | No PostgreSQL-only behaviour |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Plugin migrations on PostgreSQL (VER-02) |
| Manual Redis verification (operator, after cherry-pick) | yes | Retries on the real queue (AC-06) |
| Filament / Livewire | yes | Webhook resources |
| Concurrency | no | At-least-once semantics covered by AC-06 |
| External integration fakes | yes | HTTP and DNS resolver fakes |
| Authorized sandbox | yes | A test receiver on the verification environment, operated by the operator |
| Other manual verification | no | No other manual checks |
| Accessibility | yes | VER-11 |
| Dependency acceptance | yes | Webhook plugin acceptance (VER-01, VER-02) |
| Filament Blueprint | no | Not large UI work |
| Security audit | yes | High-risk SSRF and outbound data boundary; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-30 | B | Ready: S6-T05 | No delivery enabled |
| OQ-43 | B | Lifecycle: Ready: S1-T19. Each mapping: Ready of its producer or consumer | Only source events |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Plugin migrations |
| Additive changes | Package, consumer, resources |
| Backfills | Not applicable |
| Data integrity | Not applicable |
| Environment and configuration | Signing secrets in the environment or plugin storage per OQ-30 |
| Cache and configuration refresh | None |
| Workers and scheduler | Delivery workers |
| External side-effect recovery | Outbound deliveries to approved hosts |
| Safe rollback boundary | Disabling endpoints stops deliveries |
| Manual operational verification | Operator runs AC-06 against a test receiver |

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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [infrastructure-and-integrations.md §9](../../architecture/infrastructure-and-integrations.md#9-outgoing-webhooks) |
| Stage plan | [stage-6-operations-and-pwa.md](../../plans/stage-6-operations-and-pwa.md) |
| Related issues | [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S6-T03](S6-T03-queue-workers-and-job-monitoring.md), [S6-T16](S6-T16-deployment-and-recovery-rehearsal.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
