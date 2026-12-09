# S1-T06 — Core authentication and abuse protection

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S1-T06 |
| Title | Core authentication and abuse protection |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-1/S1-T06-core-authentication-and-abuse-protection.md` |
| Stage or milestone | Stage 1 — [Identity and Authorization](../../plans/stage-1-identity.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin, Business and Account login surfaces; Account (traveler) registration. Admin registration stays disabled; business registration is S1-T11's |
| Affected application areas and layers | Authentication actions and Filament auth pages, password reset and email verification, traveler registration action, Turnstile, rate limiters, disposable-email and honeypot protection, recent-authentication service, session rotation and the session-revocation mechanism (Redis sessions), feature-flag gating, default-admin seeder, `password_reset_tokens` migration (per OQ-53), authentication mail |

## Objective and context

- **Desired outcome:** users of all three panels can authenticate with a password where their panel permits it; travelers can register, verify their email and reset their password; login and registration are protected by Turnstile, rate limits, CSRF, disposable-email blocking and honeypot protection; sessions rotate on login and privilege change and are revoked on role, type or status change with fail-closed authorization; a recent-authentication service is available to sensitive actions; and a default admin is seeded from `ADMIN_EMAIL` / `ADMIN_PASSWORD`, with production installation failing when either is missing.
- **Relevant existing architecture:** [identity-and-authorization.md §4.5–§4.7, §4.10](../../architecture/identity-and-authorization.md#45-authentication-method-matrix), [§7.1](../../architecture/identity-and-authorization.md#71-login-all-panels), [§8](../../architecture/identity-and-authorization.md#8-failure-and-concurrency-boundaries); [data-model.md §7.2](../../architecture/data-model.md#72-authentication-tables), [users](../../architecture/data-model.md#users); [infrastructure-and-integrations.md §10–§11](../../architecture/infrastructure-and-integrations.md#10-notifications-and-mail-log) and [transactional outbox](../../architecture/infrastructure-and-integrations.md#transactional-outbox); [deployment-and-configuration.md §5](../../operations/deployment-and-configuration.md#5-bootstrap); [privacy-and-security.md §4.5](../../architecture/privacy-and-security.md#45-logging-redaction).
- **Source authority:** [SPEC][spec] §4 L111 (auth tables, Redis sessions), §5 L117 (panel access), L124 (recent authentication), L130–136 (method matrix, abuse protection, default admin, session revocation), §14 L289–290 (Turnstile and Google variables), L297 (outbox), §17 L371 and L380 (security package, feature flags).
- **Behaviour that must be preserved:** panel admission by `type`, active status and verification (S1-T04); base-role synchronization from `type` (S1-T02); Redis-backed sessions with the separation from S0-T04; registration input never assigns roles; Stage 1 authentication works without `visitors` tables or guest-claim services.
- **Applicable approved decisions:** P-D5, P-D17, P-D20/A-01 (outbox foundation in S1-T19), A-07 (guest-claim boundary: Stage 4 only), and the deployment responsibility split: S1-T06 implements the default-admin seeder; S7-T05 only executes and verifies it at release.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T04](S1-T04-panel-providers-and-admission.md), [S1-T01](S1-T01-user-identity.md), [S1-T02](S1-T02-roles-permissions-and-shield.md), [S0-T04](../stage-0/S0-T04-redis-separation-and-queue-topology.md), [S1-T19](S1-T19-transactional-outbox.md) |
| Own stage entry | STAGE-1-ENTRY |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S1-T07](S1-T07-google-sign-in.md), [S1-T08](S1-T08-passkeys.md), [S1-T09](S1-T09-magic-link-sign-in.md), [S1-T10](S1-T10-authentication-event-log.md), [S1-T11](S1-T11-business-registration-and-pending-admission.md), [S1-T13](S1-T13-admin-user-and-role-management.md), [S3-T04](../stage-3/S3-T04-business-signup-approval-and-suspension.md), [S4-T09](../stage-4/S4-T09-guest-data-claim.md), [S4-T11](../stage-4/S4-T11-account-deletion-and-erasure.md), [S7-T04](../stage-7/S7-T04-dependency-and-production-security-review.md) |
| Direct Class B decisions | OQ-38, OQ-53, OQ-36, OQ-46, OQ-42 |
| Resolution points | OQ-38: "Ready: S1-T06 (first affected)". OQ-53: "Ready: S0-T02 (first affected)" — consumed here for `password_reset_tokens` and notifications ownership. OQ-36: "Ready: S1-T06 (first affected)". OQ-46: "Ready: S1-T06 (first affected; establishes the mechanism)". OQ-42: "Ready: S1-T06 (first affected)" |
| Acceptance-only Class C verification | OQ-32 — abuse-protection package privacy behaviour; "Verified before S1-T06 acceptance". Not a readiness blocker |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-16 (Redis session revocation, including failed invalidation), VER-02 (package migrations), VER-01 (package acceptance for `l3aro/filament-turnstile` and `wallacemartinss/filament-security`), VER-11 (manual accessibility of auth pages) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks; fakes for Turnstile and mail |
| Prerequisite changes present in the authorized base | To be confirmed at intake: S1-T01, S1-T02, S1-T04, S1-T19 and S0-T04 changes must be accepted and integrated in the actual authorized base; never assumed from their specifications |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated |

**Decision detail.**

- **OQ-38 (feature-flag mechanism).** Invariant: authentication and security plugins are enabled one at a time behind flags (L380). Component for this issue: the mechanism itself, first needed here for Turnstile and the security package. Evidence: recorded decision; then a flag gating each plugin in tests. Boundary: no flag mechanism is invented; without the decision the issue is not Ready.
- **OQ-53 (consumed component).** Invariant: cache, queue and sessions are Redis-backed. This issue needs the S0-T02 disposition of the default `password_reset_tokens` and notifications migrations; it does not reopen it. Boundary: no duplicate migration.
- **OQ-36 (recent-authentication window).** Invariant: sensitive system actions recheck recent authentication. Component: the window length used by the service this issue provides. Evidence: decision; tests at and beyond the window. Boundary: no duration is invented.
- **OQ-46 (session-revocation mechanism).** Invariant: revocation on role, type or status change and on deletion; authorization fails closed. Component: the mechanism this issue establishes for consumers S1-T13, S3-T04 and S4-T11. Evidence: decision; automated fail-closed tests and manual (Redis) checks including a failed invalidation (VER-16). Boundary: fail-closed authorization (FR-09) holds whatever mechanism is chosen.
- **OQ-42 (authentication mail delivery).** Invariant: the outbox stays in S1-T19; reset and verification secrets never enter `safe_payload`. Component: how verification and reset mail is delivered and whether it uses the outbox. Evidence: decision; tests showing delivery and no secret in persisted payloads. Boundary: no new outbox event name; a need for one is a proposed amendment, not implemented here.

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Password authentication for the three panels (optional for travelers), password hashing and reset through `password_reset_tokens`.
  - Traveler registration (`type=user`) with email verification before admission.
  - Turnstile on login and registration; rate limits on authentication endpoints; CSRF on all forms; disposable-email blocking at registration and honeypot protection through the selected security package after its privacy review.
  - Session rotation on login and privilege change; the OQ-46 session-revocation mechanism and fail-closed authorization.
  - Recent-authentication service with the OQ-36 window.
  - Feature-flag gating of the authentication and security plugins (OQ-38).
  - Default-admin seeder from `ADMIN_EMAIL` / `ADMIN_PASSWORD`, failing in production when either is missing.
  - Authentication mail (verification, reset) as decided by OQ-42.
- **Explicitly excluded:**
  - Google sign-in (S1-T07), passkeys (S1-T08), magic links (S1-T09), the authentication event log (S1-T10).
  - Business registration and pending admission (S1-T11).
  - Guest claims and any `visitors` dependency (S4-T09).
  - Super-admin grant (S1-T03) and release bootstrap execution (S7-T05).
  - Production admin hardening (OQ-28; S7-T04).
- **Preserved behaviour:** S1-T04 admission rules, S1-T02 role sync, S0-T04 Redis separation.
- **Expected deliverables:** authentication flows and pages, registration, verification and reset, abuse protections, revocation mechanism, recent-authentication service, seeder, tests, register entries for the two security packages.
- **Authorized documentation changes:** to be fixed by the scope freeze; expected: package rows in [dependencies-and-compatibility.md](../../development/dependencies-and-compatibility.md) and the OQ-36/OQ-38/OQ-42/OQ-46 outcomes recorded where the gate directs.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | A user authenticates with email and password on the panels whose method matrix allows it; disabled (`disabled_at` set) or unverified users are refused admission | [SPEC][spec] L117, L130–132; [IDN §4.5](../../architecture/identity-and-authorization.md#45-authentication-method-matrix) |
| FR-02 | Travelers can register; registration fixes `type=user`, never accepts role or type input, and admission requires verified email | [SPEC][spec] L132, L136 |
| FR-03 | Password reset uses hashed, expiring `password_reset_tokens`; a used or expired token is rejected; reset and verification secrets never appear in logs or `outbox_events.safe_payload` | [SPEC][spec] L111; A-01; [IDN §10](../../architecture/identity-and-authorization.md#10-security-and-privacy-requirements) |
| FR-04 | Turnstile protects login and registration; a missing or invalid token rejects the attempt | [SPEC][spec] L134 |
| FR-05 | Authentication endpoints are rate-limited; exceeding the limit rejects further attempts for the limit window | [SPEC][spec] L134 |
| FR-06 | Registration rejects disposable email addresses and honeypot-triggered submissions; the security package persists no IP address or user agent (OQ-32 verification) | [SPEC][spec] L134, L371 |
| FR-07 | Every form enforces CSRF; the session identifier rotates on login and on privilege change | [SPEC][spec] L134 |
| FR-08 | A role, type or status change revokes the user's sessions through the OQ-46 mechanism after commit | [SPEC][spec] L136; [IDN §7.2](../../architecture/identity-and-authorization.md#72-type-role-or-status-change) |
| FR-09 | Authorization fails closed: a session that survives a delayed or failed invalidation authorizes nothing the user's current type, active status, verification, roles and permissions would deny | [IDN §4.6](../../architecture/identity-and-authorization.md#46-abuse-protection-and-session-security); OQ-46 invariant |
| FR-10 | A recent-authentication service lets sensitive actions require re-authentication within the OQ-36 window | [SPEC][spec] L124; [IDN §4.7](../../architecture/identity-and-authorization.md#47-recent-authentication) |
| FR-11 | Turnstile and the security package are enabled only behind the OQ-38 feature-flag mechanism, one at a time | [SPEC][spec] L380 |
| FR-12 | A seeder creates the default admin (`type=admin`, not super admin; its verification state is set so it can be admitted under S1-T04, as confirmed at intake) from `ADMIN_EMAIL` / `ADMIN_PASSWORD`; in production the installation fails when either is missing; super-admin authority is never granted by the seeder | [SPEC][spec] L135; [deployment §5](../../operations/deployment-and-configuration.md#5-bootstrap) |
| FR-13 | Verification and reset mail is delivered as decided under OQ-42; if the outbox is used, only source-defined event names and secret-free payloads are allowed | OQ-42; [SPEC][spec] L297 |
| FR-14 | Admin registration is disabled; no route creates an admin account | [SPEC][spec] L130 |
| FR-15 | All authentication flows work with no `visitors` table and no claim service present | A-07; [IDN §7.4](../../architecture/identity-and-authorization.md#74-guest-claim-integration) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- Consumes `users` (S1-T01) and roles tables (S1-T02); creates no new application table.
- `password_reset_tokens` (and any framework notifications table) follows the OQ-53 disposition recorded by S0-T02 ([data-model.md §7.2](../../architecture/data-model.md#72-authentication-tables)); this issue owns it as listed, without duplicating a skeleton migration.
- Any migration shipped by `wallacemartinss/filament-security` or `l3aro/filament-turnstile` is reviewed against the dictionary (VER-02); a migration that persists IP address or user agent is a finding blocking acceptance (OQ-32).
- No sessions table: sessions are Redis-backed (S0-T04).

### Models and casts

`User` password hashing cast and verification state are consumed from S1-T01. No new model is required; any package model is accepted through VER-02.

### Relationships

Not applicable — no new relationship.

### Constraints and indexes

Not applicable — no new application constraint. `users.email` uniqueness and normalization are S1-T01's and are relied on by registration.

### Services and actions

- Registration action: actor unauthenticated; validates Turnstile, honeypot, disposable email, rate limit; creates a `type=user` user in one transaction; base role via S1-T02 sync; dispatches verification mail per OQ-42 after commit.
- Password-reset actions: token issue and consumption; consumption is single-use.
- Session-revocation service (OQ-46): invoked after commit by type, role and status changes; failure is observable and retried; never the only safeguard (FR-09).
- Recent-authentication service (OQ-36): records the last re-authentication; consumers (for example S1-T13) call it.
- Default-admin seeder: production check fails closed when variables are absent.

### Authorization and ownership

Admission rechecks on every request remain S1-T04's; this issue guarantees that authentication never bypasses them and that revocation failure cannot grant stale access. Registration cannot assign roles or `type` beyond `user`.

### Filament resources and UI behaviour

Login, registration, email-verification and password-reset pages for the panels permitted by the method matrix, built on the installed Filament version's authentication pages (APIs confirmed at intake). Admin panel has no registration page.

### Events and jobs

Mail delivery jobs run on the queue topology from S0-T04, post-commit. No new outbox event name is introduced; OQ-42 decides whether authentication mail uses the outbox.

### External integrations

Turnstile (fake in tests; real keys never used in tests), mail transport (fake). No real provider call without separate authorization.

### Cache and consistency

Rate-limiter state and sessions live in Redis; the permission cache reset after role changes is S1-T02's and is invoked alongside revocation.

### Privacy and security

- No IP address or user agent persisted by the security package (OQ-32, Class C) or by these flows.
- Passwords hashed; reset tokens hashed; secrets never logged.
- Generic failure messages that do not reveal account existence where the framework allows.
- Credentials (`TURNSTILE_SECRET_KEY`, `ADMIN_PASSWORD`) only in environment configuration.

### Accessibility

Auth pages meet the WCAG 2.2 AA target checks: labels on every field, errors in text, keyboard operation, visible focus, an accessible Turnstile alternative as provided by the integration, long translated strings (VER-11).

### Localization and formatting

Auth pages and mail are localized through the locale chain (S1-T12 provides resolution later; strings are translatable now).

## Ordered implementation tasks

1. Confirm OQ-36, OQ-38, OQ-42 and OQ-46 decisions and the OQ-53 disposition; confirm prerequisites are integrated.
2. Accept the two security packages (VER-01, VER-02) and verify OQ-32 behaviour.
3. Implement password authentication, reset and verification (FR-01, FR-03).
4. Implement traveler registration with abuse protections (FR-02, FR-04–FR-07, FR-14).
5. Implement feature-flag gating (FR-11).
6. Implement session rotation, the revocation mechanism and fail-closed checks (FR-07–FR-09).
7. Implement the recent-authentication service (FR-10).
8. Implement authentication mail per OQ-42 (FR-13).
9. Implement the default-admin seeder and production failure (FR-12).
10. Add feature, Redis and failure tests; confirm no visitor dependency (FR-15); perform manual accessibility checks.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Valid credentials admit an active, verified user to their own panel; disabled or unverified users, and users of another type, are refused | Feature tests per panel | Test names and results | FR-01 |
| AC-02 | A registration request carrying `type`, `role` or `is_super_admin` input creates a `type=user` user with only the base role | Feature test with forged fields | Persisted user and role rows | FR-02 |
| AC-03 | A reused or expired reset token is rejected; no reset or verification secret appears in logs, mail log metadata or `outbox_events.safe_payload` | Automated (PHP 8.3, SQLite in-memory): feature tests; log and table inspection on SQLite | Test results; inspected rows | FR-03 |
| AC-04 | Login and registration without a valid Turnstile token fail (Turnstile faked) | Feature tests | Results | FR-04 |
| AC-05 | Exceeding the authentication rate limit rejects further attempts within the window | Automated (PHP 8.3, SQLite in-memory): test with in-process drivers and a failing-store fake. Manual (Redis), operator, isolated verification environment after cherry-pick: send requests above the limit to the verification environment configured with the Redis limiter store; expected: requests over the limit are rejected until the window resets; evidence: response log and limiter key TTLs | Results; operator-recorded response log and limiter key TTLs | FR-05 |
| AC-06 | A disposable address and a honeypot-filled submission are rejected; the package persists no IP address or user agent | Feature tests; configuration and schema review (OQ-32) | Results; review record | FR-06; OQ-32 |
| AC-07 | A form post without a CSRF token is rejected; the session identifier differs before and after login and after a privilege change | Feature tests | Results | FR-07 |
| AC-08 | After a role, type or status change commits, the user's existing sessions no longer authenticate | Automated (PHP 8.3, SQLite in-memory): test with in-process drivers and a failing-store fake (VER-16). Manual (Redis), operator, isolated verification environment after cherry-pick: sign in with the Redis session driver, perform the change, then replay the existing session cookie; repeat with the verification build's invalidation-failure toggle enabled where the criterion covers failure; expected: the replayed session is denied in every run and any invalidation failure is logged; evidence: response log and redacted session-key listing | Results; operator-recorded response log and redacted session-key listing | FR-08; OQ-46 |
| AC-09 | With revocation forced to fail, a stale session still cannot reach any panel or action the user's current state denies | Automated (PHP 8.3, SQLite in-memory): test with in-process drivers and a failing-store fake with injected invalidation failure. Manual (Redis), operator, isolated verification environment after cherry-pick: sign in with the Redis session driver, perform the change, then replay the existing session cookie; repeat with the verification build's invalidation-failure toggle enabled where the criterion covers failure; expected: the replayed session is denied in every run and any invalidation failure is logged; evidence: response log and redacted session-key listing | Results; operator-recorded response log and redacted session-key listing | FR-09; VER-16 |
| AC-10 | A sensitive action guarded by the service refuses a session outside the OQ-36 window and allows it after re-authentication | Feature tests at boundary times | Results | FR-10; OQ-36 |
| AC-11 | With a plugin's flag off, its protection is inactive and the flow behaves as decided; enabling one flag does not enable another | Feature tests | Results | FR-11; OQ-38 |
| AC-12 | The seeder creates one admin without super-admin authority, whose verification state matches the intake-confirmed rule so it is admissible under S1-T04; in the production environment a missing `ADMIN_EMAIL` or `ADMIN_PASSWORD` fails the installation with no admin created | Automated (PHP 8.3, SQLite in-memory): seeder tests in a production-configured test environment | Results; created rows | FR-12 |
| AC-13 | Verification and reset mail are delivered (mail faked) by the OQ-42 path; any outbox row uses a source event name and contains no secret | Automated (PHP 8.3, SQLite in-memory): feature tests; table inspection on SQLite | Results | FR-13 |
| AC-14 | No admin registration route exists; a request to a guessed registration URL on `/admin` is refused | Route listing; feature test | Route list; result | FR-14 |
| AC-15 | The full authentication suite passes in an environment with no `visitors` table and no claim service | Test run with Stage 4 artefacts absent | Results | FR-15 |
| AC-16 | Auth pages pass the manual accessibility checks | Manual keyboard, screen-reader, contrast and mobile checks (VER-11) | Per-page results | FR-01, FR-02, FR-04 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Recent-authentication window arithmetic and seeder environment check, where they need no services |
| Architecture tests | yes | Proves registration and auth actions do not read panel state for authorization decisions and that no action assigns roles from input |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Proves login, registration, reset, verification, CSRF, Turnstile, disposable-email, honeypot and admin-registration behaviour (AC-01–AC-04, AC-06, AC-07, AC-10–AC-14) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Proves user and token persistence, rollback and seeder behaviour on real PostgreSQL by the operator |
| Manual Redis verification (operator, after cherry-pick) | yes | Proves rate limits, session rotation, revocation and fail-closed behaviour on real Redis by the operator (VER-16). Automated tests use the in-process drivers, with failing fakes for fail-closed paths |
| Filament / Livewire | yes | Proves the auth pages and their Livewire requests enforce the same rules as HTTP routes |
| Concurrency | yes | Proves a reset token cannot be consumed twice by concurrent requests. Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | yes | Turnstile and mail faked; fakes never replace the manual Redis and PostgreSQL checks |
| Authorized sandbox | no | No provider sandbox is required; Turnstile is faked |
| Other manual verification | yes | Seeder production-failure behaviour reviewed in a production-configured test environment |
| Accessibility | yes | VER-11 manual checks on every auth page (AC-16) |
| Dependency acceptance | yes | `l3aro/filament-turnstile` and `wallacemartinss/filament-security` acceptance (VER-01, VER-02); OQ-32 privacy verification |
| Filament Blueprint | not required | Filament auth pages and registration are substantively planned; read-only Blueprint planning after the scope freeze, or an explicitly approved P-D25 alternative (OQ-04). Under P-D49 this is not large UI work: the Blueprint guidelines apply during implementation and no separate Blueprint prompt runs |
| Security audit | required | High-risk authentication and panel-access work: audit login, registration, reset and verification across the Admin, Business and Account panels, session revocation and recent-authentication boundaries. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-38 | B | Ready: S1-T06 (first affected) | No plugin enabled without a flag |
| OQ-53 | B | Ready: S0-T02 (first affected) | Consumed; no duplicate migration |
| OQ-36 | B | Ready: S1-T06 (first affected) | No invented window |
| OQ-46 | B | Ready: S1-T06 (first affected; establishes the mechanism) | Fail-closed authorization independent of the mechanism |
| OQ-42 | B | Ready: S1-T06 (first affected) | No secret in outbox payloads; no new event name |
| OQ-32 | C | Verified before S1-T06 acceptance | Package privacy review and tests |
| OQ-28 (related; owned by S7-T04) | B | Not a blocker of this issue | No production hardening assumed here |
| RISK-01 | — | — | Early decisions resolved before Ready |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Any package migration and the OQ-53-decided reset-token migration after S1-T01's `users` |
| Additive changes | Additive only |
| Backfills | Not applicable — no existing users at this stage |
| Data integrity | Registration and seeding are transactional; a failure leaves no partial user |
| Environment and configuration | `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY`, `ADMIN_EMAIL`, `ADMIN_PASSWORD` and mail configuration set per environment; never committed |
| Cache and configuration refresh | Configuration cache refreshed after flag and environment changes |
| Workers and scheduler | Workers restarted to pick up mail jobs; no scheduler work |
| External side-effect recovery | Mail failures retried under the OQ-42 path; a lost mail never leaves a reusable secret |
| Safe rollback boundary | Disable plugins by flag; code rollback keeps `users` intact; no destructive rollback |
| Manual operational verification | Production-configured check that the installation fails without the admin variables |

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
| Architecture references | [identity-and-authorization.md](../../architecture/identity-and-authorization.md); [privacy-and-security.md](../../architecture/privacy-and-security.md); [deployment-and-configuration.md](../../operations/deployment-and-configuration.md) |
| Stage plan | [stage-1-identity.md](../../plans/stage-1-identity.md) |
| Related issues | [S1-T07](S1-T07-google-sign-in.md), [S1-T08](S1-T08-passkeys.md), [S1-T09](S1-T09-magic-link-sign-in.md), [S1-T10](S1-T10-authentication-event-log.md) (methods and logging); [S1-T13](S1-T13-admin-user-and-role-management.md) (revocation consumer); [S4-T09](../stage-4/S4-T09-guest-data-claim.md) (guest claims); [S7-T04](../stage-7/S7-T04-dependency-and-production-security-review.md), [S7-T05](../stage-7/S7-T05-release-bootstrap-and-runbook-finalization.md) (release) |
| Related specifications | [S0-T04](../stage-0/S0-T04-redis-separation-and-queue-topology.md); [`docs/issues/stage-1/S1-T19-transactional-outbox.md`](S1-T19-transactional-outbox.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | [dependencies-and-compatibility.md](../../development/dependencies-and-compatibility.md), as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
