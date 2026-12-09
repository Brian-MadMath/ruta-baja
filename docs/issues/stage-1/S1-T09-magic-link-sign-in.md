# S1-T09 — Magic link sign in

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S1-T09 |
| Title | Magic link sign in |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-1/S1-T09-magic-link-sign-in.md` |
| Stage or milestone | Stage 1 — [Identity and Authorization](../../plans/stage-1-identity.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Business and Account only. The Admin panel never offers or accepts magic links |
| Affected application areas and layers | Magic-link request and consumption flows through the package chosen under OQ-05b, token persistence (package migration), authentication mail delivery under OQ-42, feature flag (OQ-38), rate limiting and Turnstile reuse from S1-T06 |

## Objective and context

- **Desired outcome:** business and traveler users can request a sign-in link by email and use it once; tokens are hashed, short-lived, single-use and purpose-bound; replayed, expired, cross-purpose and admin-targeted links are rejected; the link and token never appear in logs, mail-log bodies or `outbox_events.safe_payload`.
- **Relevant existing architecture:** [identity-and-authorization.md §4.5](../../architecture/identity-and-authorization.md#45-authentication-method-matrix), [§8](../../architecture/identity-and-authorization.md#8-failure-and-concurrency-boundaries), [§10](../../architecture/identity-and-authorization.md#10-security-and-privacy-requirements); [infrastructure-and-integrations.md §10](../../architecture/infrastructure-and-integrations.md#10-notifications-and-mail-log) and [transactional outbox](../../architecture/infrastructure-and-integrations.md#transactional-outbox); [data-model.md outbox_events](../../architecture/data-model.md#outbox_events); [dependencies-and-compatibility.md §4.2](../../development/dependencies-and-compatibility.md#42-queued-capabilities-without-an-exact-package).
- **Source authority:** [SPEC][spec] L111 (magic tokens hashed, short-lived, single-use, purpose-bound), L130–132 (no admin magic link; business and traveler yes), L134, L297 (outbox payload safety), L376 (passwordless package T/H until chosen), L380.
- **Behaviour that must be preserved:** S1-T06 admission, rotation, revocation, abuse protections; S1-T19 outbox contract; no new outbox event name.
- **Applicable approved decisions:** A-01 (tokens never in outbox payloads), A-07 (no guest claim before S4-T09).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T06](S1-T06-core-authentication-and-abuse-protection.md), [S1-T19](S1-T19-transactional-outbox.md) |
| Own stage entry | STAGE-1-ENTRY |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S1-T10](S1-T10-authentication-event-log.md), [S4-T09](../stage-4/S4-T09-guest-data-claim.md) |
| Direct Class B decisions | OQ-05b, OQ-38, OQ-42 |
| Resolution points | OQ-05b: "Ready: S1-T09". OQ-38: "Ready: S1-T06 (first affected)" — applied here to the chosen package. OQ-42: "Ready: S1-T06 (first affected)" — the delivery decision is made there and consumed here for magic-link mail |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-01, VER-02 (package acceptance and migration review), VER-11 (manual accessibility) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks; mail fake |
| Prerequisite changes present in the authorized base | To be confirmed at intake: S1-T06 and S1-T19 accepted and integrated |
| Inherited blockers | Blocked by inheritance while S1-T06 or S1-T19 is not accepted and integrated |

**Decision detail.**

- **OQ-05b (magic-link package).** Invariant: tokens hashed, short-lived, single-use, purpose-bound; none in outbox payloads. Component: the exact package. Evidence: recorded selection, then acceptance (VER-01, VER-02) and tests of each token property. Boundary: no package is installed before the decision; no token lifetime is invented — the lifetime is part of the approved package configuration recorded at intake.
- **OQ-42 (authentication mail delivery, consumed).** The S1-T06 decision on whether authentication mail uses the outbox applies; if it does, magic-link mail uses only source-defined event names and secret-free payloads, and a need for a new event name or subject-less event is a proposed amendment, not implemented here.
- **OQ-38 (consumed mechanism).** The S1-T06 flag mechanism gates this capability.

A documented dependency is not a satisfied dependency.

## Scope

- **Included:** magic-link request (Turnstile and rate limit from S1-T06) and consumption for the Business and Account panels; token hashing, expiry, single use and purpose binding; mail delivery per OQ-42; flag gating; refusal on the Admin panel.
- **Explicitly excluded:** admin magic links (prohibited); magic-link registration that creates businesses (S1-T11 owns business creation); guest claims (S4-T09); the mail log (S6-T06); authentication event logging (S1-T10).
- **Preserved behaviour:** S1-T06 rules, the outbox contract.
- **Expected deliverables:** package acceptance, request and consumption flows, mail, tests.
- **Authorized documentation changes:** to be fixed by the scope freeze; expected: the OQ-05b outcome and package row in [dependencies-and-compatibility.md](../../development/dependencies-and-compatibility.md).
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Magic-link sign-in is available on the Business and Account panels behind the OQ-38 flag | [SPEC][spec] L131–132, L380 |
| FR-02 | The Admin panel offers no magic-link request, and a magic link can never admit a user to the Admin panel | [SPEC][spec] L130 |
| FR-03 | Only a hash of each token is persisted | [SPEC][spec] L111 |
| FR-04 | A token is valid only until its configured expiry and only once; an expired or already-used token is rejected | [SPEC][spec] L111 |
| FR-05 | A token is bound to its purpose (sign-in for a specific user and panel); a token issued for another purpose or user is rejected | [SPEC][spec] L111 |
| FR-06 | Requests are protected by S1-T06's Turnstile and rate limits, and the response does not reveal whether the email exists | [SPEC][spec] L134 |
| FR-07 | Link delivery follows the OQ-42 decision; the link and token never appear in application logs, mail-log bodies or `outbox_events.safe_payload` | A-01; [SPEC][spec] L297 |
| FR-08 | After consumption, S1-T06 admission and session rules apply: disabled, unverified or wrong-type users are refused; the session rotates | [SPEC][spec] L117, L134 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

Token persistence comes from the OQ-05b package's migration, reviewed against the dictionary (VER-02): it must store hashes only, with expiry, consumption and purpose fields or equivalent. Consumes `users` and `outbox_events` (S1-T19). Any gap is added additively or reported.

### Models and casts

The package's token model belongs to `User`; no plaintext token attribute is persisted.

### Relationships

`User` has many magic-link tokens.

### Constraints and indexes

Whatever the accepted package defines for hash lookup and expiry; reviewed, not invented here.

### Services and actions

Request action (actor unauthenticated): validate Turnstile and rate limit, issue token, deliver after commit. Consumption action: validate hash, expiry, purpose and unused state, mark consumed atomically, then authenticate and rotate the session.

### Authorization and ownership

Admin panel excluded at the request and consumption levels; admission rechecked after consumption.

### Filament resources and UI behaviour

A request form on the Business and Account login pages as provided by the accepted package; none on the Admin panel.

### Events and jobs

Mail delivery job post-commit on the S0-T04 queue topology. No new outbox event name.

### External integrations

Mail transport only (fake in tests).

### Cache and consistency

Rate-limiter state in Redis.

### Privacy and security

Threats: link replay, interception, enumeration and admin escalation. Single use, short expiry, purpose binding, no plaintext persistence, generic responses and the admin exclusion address them. Tokens never logged.

### Accessibility

Request form labelled, errors in text, keyboard operation (VER-11).

### Localization and formatting

Mail and form text localized.

## Ordered implementation tasks

1. Confirm OQ-05b is decided and S1-T06/S1-T19 are integrated; confirm the OQ-42 path.
2. Accept the chosen package (VER-01) and review its migration (VER-02).
3. Implement request and delivery with abuse protections (FR-01, FR-06, FR-07).
4. Implement consumption with hashing, expiry, single use and purpose binding (FR-03–FR-05, FR-08).
5. Exclude the Admin panel (FR-02).
6. Add feature, PostgreSQL, Redis and concurrency tests; inspect logs and payloads; manual accessibility checks.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | With the flag on, Business and Account panels offer magic links; with it off, request and consumption are refused | Feature tests | Results | FR-01 |
| AC-02 | No magic-link form exists on `/admin`; a valid link for an admin user does not admit them to the Admin panel | Route listing; feature test | Results | FR-02 |
| AC-03 | The persisted token value differs from the emailed token and matches only its hash | Automated (PHP 8.3, SQLite in-memory): row inspection on SQLite | Inspection record | FR-03 |
| AC-04 | A second use of a consumed token and a use after expiry are rejected | Feature tests with controlled time | Results | FR-04 |
| AC-05 | A token used for another user or purpose is rejected | Feature tests | Results | FR-05 |
| AC-06 | Requests without Turnstile or above the rate limit are rejected; responses for existing and unknown emails are indistinguishable | Automated (PHP 8.3, SQLite in-memory): feature and test with in-process drivers and a failing-store fakes. Manual (Redis), operator, isolated verification environment after cherry-pick: send requests above the limit to the verification environment configured with the Redis limiter store; expected: requests over the limit are rejected until the window resets; evidence: response log and limiter key TTLs | Results; response comparison; operator-recorded response log and limiter key TTLs | FR-06 |
| AC-07 | The link and token are absent from application logs, any mail-log body and every `outbox_events.safe_payload` | Automated (PHP 8.3, SQLite in-memory): log and table inspection on SQLite after a test run | Inspection record | FR-07 |
| AC-08 | Two concurrent consumptions of one token authenticate at most once | Automated (PHP 8.3, SQLite in-memory): sequential guard test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the competing operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the invariant stated in the criterion holds: one operation commits and the other blocks, fails or is rejected as stale, with no partial state; evidence: interleaving transcript and final rows | Results; operator-recorded interleaving transcript and final rows | FR-04 |
| AC-09 | A disabled, unverified or wrong-type user is refused after consumption; the session rotates on success | Feature tests | Results | FR-08 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Token properties depend on persistence and time; covered by feature tests |
| Architecture tests | no | No new layer rule |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Proves panel restriction, single use, expiry, purpose binding and admission (AC-01, AC-02, AC-04–AC-06, AC-09) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Proves hash-only persistence and atomic consumption on real PostgreSQL by the operator (AC-03, AC-08) |
| Manual Redis verification (operator, after cherry-pick) | yes | Proves rate limiting on real Redis by the operator (AC-06). Automated tests use the in-process drivers, with failing fakes for fail-closed paths |
| Filament / Livewire | yes | Proves the request form behaves the same through the panel's Livewire request |
| Concurrency | yes | Proves single consumption under concurrent use (AC-08). Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | yes | Mail faked; captured mail used to obtain the token in tests |
| Authorized sandbox | no | No provider sandbox required |
| Other manual verification | yes | Log and payload inspection (AC-07) |
| Accessibility | yes | VER-11 checks of the request form |
| Dependency acceptance | yes | OQ-05b package (VER-01, VER-02) |
| Filament Blueprint | not required | Adds a request form to existing auth pages; no resource, schema, table or action planned. Required (or a P-D25 alternative) if the scope freeze adds custom pages |
| Security audit | required | High-risk passwordless authentication on the Business and Account panels and its exclusion from the Admin panel. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-05b | B | Ready: S1-T09 | No package installed before the decision |
| OQ-38 | B | Ready: S1-T06 (first affected) | Enabled only behind the decided flag |
| OQ-42 | B | Ready: S1-T06 (first affected) | Consumed; no token in outbox payloads; no new event name |
| RISK-04 | — | — | If mail uses the outbox, at-least-once delivery may send a duplicate link; single use limits the effect |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Token migration after `users` |
| Additive changes | Additive only |
| Backfills | Not applicable |
| Data integrity | Consumption is atomic |
| Environment and configuration | Mail configuration per environment; token lifetime as recorded in the approved package configuration |
| Cache and configuration refresh | Configuration cache refreshed after enabling the flag |
| Workers and scheduler | Workers process mail jobs; expired-token cleanup, if the package needs it, is scheduled by its owning operational issue |
| External side-effect recovery | Failed mail retried; a resent link is a new token or the same single-use token, as the package defines; never a reusable token |
| Safe rollback boundary | Turn the flag off; outstanding tokens become unusable |
| Manual operational verification | Mail delivery verified in a non-production environment before enabling |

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
| Architecture references | [identity-and-authorization.md](../../architecture/identity-and-authorization.md); [infrastructure-and-integrations.md](../../architecture/infrastructure-and-integrations.md) |
| Stage plan | [stage-1-identity.md](../../plans/stage-1-identity.md) |
| Related issues | [S1-T06](S1-T06-core-authentication-and-abuse-protection.md), [S1-T19](S1-T19-transactional-outbox.md) (prerequisites); [S1-T10](S1-T10-authentication-event-log.md) (logging); [S4-T09](../stage-4/S4-T09-guest-data-claim.md) (guest claims); [S6-T06](../stage-6/S6-T06-notifications-and-mail-log.md) (mail log) |
| Related specifications | [`docs/issues/stage-1/S1-T06-core-authentication-and-abuse-protection.md`](S1-T06-core-authentication-and-abuse-protection.md); [`docs/issues/stage-1/S1-T19-transactional-outbox.md`](S1-T19-transactional-outbox.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | [dependencies-and-compatibility.md](../../development/dependencies-and-compatibility.md), as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
