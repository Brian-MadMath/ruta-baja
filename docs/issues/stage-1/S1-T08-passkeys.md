# S1-T08 — Passkeys

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S1-T08 |
| Title | Passkeys |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-1/S1-T08-passkeys.md` |
| Stage or milestone | Stage 1 — [Identity and Authorization](../../plans/stage-1-identity.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin, Business and Account (passkeys are permitted on all three) |
| Affected application areas and layers | Passkey registration and assertion through `marcelweidum/filament-passkeys`, passkey persistence (package migration), WebAuthn challenge handling, passkey management UI for the signed-in user, feature flag (OQ-38) |

## Objective and context

- **Desired outcome:** signed-in users of any panel can register passkeys and later authenticate with them; only public keys and non-secret credential metadata are stored; challenges are single-use and bound to the session and relying party, so replayed or foreign assertions fail; each credential belongs to exactly one user; S1-T06 admission, rotation and revocation rules still apply after a passkey sign-in.
- **Relevant existing architecture:** [identity-and-authorization.md §4.5](../../architecture/identity-and-authorization.md#45-authentication-method-matrix), [§4.11](../../architecture/identity-and-authorization.md#411-production-admin-hardening); [data-model.md §7.2](../../architecture/data-model.md#72-authentication-tables).
- **Source authority:** [SPEC][spec] L111 (passkeys store public keys only), L130–132 (method matrix), L133 (no mandatory MFA; passkey-only admins to be considered before production), L134 (session rotation), §17 L338–380 (package manifest status T; acceptance gates).
- **Behaviour that must be preserved:** S1-T06 flows and fail-closed authorization; S1-T04 admission.
- **Applicable approved decisions:** A-07 (production admin hardening is OQ-28, enforced at S7-T04; not decided here).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T06](S1-T06-core-authentication-and-abuse-protection.md) |
| Own stage entry | STAGE-1-ENTRY |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S1-T10](S1-T10-authentication-event-log.md), [S4-T09](../stage-4/S4-T09-guest-data-claim.md), [S7-T04](../stage-7/S7-T04-dependency-and-production-security-review.md) |
| Direct Class B decisions | OQ-38 |
| Resolution points | OQ-38: "Ready: S1-T06 (first affected)" — the mechanism is decided there; this issue applies it to the passkey plugin |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-01, VER-02 (package acceptance and migration review), VER-11 (manual accessibility) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks; an authorized browser environment able to run real WebAuthn ceremonies (virtual or platform authenticator) for verification |
| Prerequisite changes present in the authorized base | To be confirmed at intake: S1-T06 accepted and integrated |
| Inherited blockers | Blocked by inheritance while S1-T06 is not accepted and integrated |

**OQ-38 (consumed mechanism).** Invariant: auth plugins enabled one at a time behind flags. This issue applies the S1-T06 mechanism; it does not choose one.

A documented dependency is not a satisfied dependency.

## Scope

- **Included:** passkey registration for an authenticated user; passkey sign-in on the three panels; user management of own passkeys (list, rename where supported, delete); credential uniqueness and user isolation; challenge and replay protection; feature flag.
- **Explicitly excluded:** any decision or enforcement of passkey-only admins or mandatory MFA (OQ-28, S7-T04); authentication event logging (S1-T10); guest claims (S4-T09); admin management of other users' passkeys beyond what S1-T13 later scopes.
- **Preserved behaviour:** S1-T06 rules; base-role sync; admission.
- **Expected deliverables:** package acceptance record, configuration, registration and assertion flows, management UI, tests and browser-ceremony evidence.
- **Authorized documentation changes:** to be fixed by the scope freeze; expected: the package row in [dependencies-and-compatibility.md](../../development/dependencies-and-compatibility.md).
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Passkeys are available on the Admin, Business and Account panels behind the OQ-38 flag | [SPEC][spec] L130–132, L380 |
| FR-02 | Only an authenticated user can register a passkey, and it is bound to that user | [IDN §4.5](../../architecture/identity-and-authorization.md#45-authentication-method-matrix) |
| FR-03 | The application persists public keys and non-secret credential metadata only; no private key material | [SPEC][spec] L111 |
| FR-04 | A credential identifier is unique; a credential registered to one user can never authenticate another | [SPEC][spec] L111 |
| FR-05 | Registration and assertion challenges are single-use, expire, and are bound to the session and the configured relying party; a replayed, expired or foreign-origin response is rejected | WebAuthn requirements as implemented by the accepted package |
| FR-06 | After a passkey sign-in, S1-T06 admission and session rules apply: disabled, unverified or wrong-type users are refused; the session rotates | [SPEC][spec] L117, L134 |
| FR-07 | A user can delete their own passkeys and cannot view or delete another user's passkeys | [IDN §6](../../architecture/identity-and-authorization.md#6-ownership-and-authorization-rules) |
| FR-08 | No production admin authentication policy (passkey-only, mandatory MFA) is enforced or assumed by this issue | [SPEC][spec] L133; OQ-28 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

Passkey persistence comes from the package's migration, reviewed against [data-model.md §7.2](../../architecture/data-model.md#72-authentication-tables) (VER-02): confirm no private-key column, a unique credential identifier and a foreign key to `users`. Gaps are added additively or reported.

### Models and casts

The package's passkey model belongs to `User`; the public key and metadata are stored in the package's representation; no secret attribute exists.

### Relationships

`User` has many passkeys.

### Constraints and indexes

Unique credential identifier; foreign key to `users`.

### Services and actions

Registration (actor: authenticated user) and assertion (actor: unauthenticated user) flows provided by the package; application code verifies the user's panel admission after assertion. Package APIs are confirmed against installed source at intake; none is assumed here.

### Authorization and ownership

Passkey management is scoped to the authenticated owner; direct requests for another user's passkey are refused.

### Filament resources and UI behaviour

Passkey sign-in on login pages and an own-passkeys management surface in each panel's profile area, as the accepted plugin provides.

### Events and jobs

Not applicable — no events or jobs.

### External integrations

None beyond the browser's WebAuthn API; no external service.

### Cache and consistency

Challenges are stored in the Redis session and consumed once.

### Privacy and security

Replay and credential-substitution attacks are the main risks (FR-04, FR-05). No private key or biometric data reaches the application. No IP or user agent stored.

### Accessibility

Passkey prompts and management controls have accessible names, keyboard access and errors described in text (VER-11).

### Localization and formatting

Labels and errors translatable.

## Ordered implementation tasks

1. Confirm S1-T06 is integrated and the flag mechanism exists.
2. Accept `marcelweidum/filament-passkeys` (VER-01) and review its migration (VER-02).
3. Configure relying party and panels behind the flag (FR-01).
4. Enable registration and sign-in with ownership and admission checks (FR-02, FR-04, FR-06).
5. Verify persistence holds public keys only (FR-03) and challenge handling (FR-05).
6. Enable own-passkey management (FR-07).
7. Run automated tests and an authorized real browser ceremony; manual accessibility checks.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | With the flag on, each panel offers passkey sign-in; with it off, the passkey endpoints are refused | Feature tests | Results | FR-01 |
| AC-02 | An unauthenticated request to register a passkey is refused; a registered passkey belongs to the registering user | Feature tests | Results | FR-02 |
| AC-03 | Persisted passkey rows contain public keys and metadata only | Automated (PHP 8.3, SQLite in-memory): schema and row inspection on SQLite | Inspection record | FR-03 |
| AC-04 | A duplicate credential identifier is rejected by the database; an assertion for user A's credential cannot sign in user B | Automated (PHP 8.3, SQLite in-memory): constraint test (PostgreSQL-only parts skip on SQLite); feature test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a transaction that is rolled back, insert the duplicate rows the criterion describes; expected: the second row fails with a unique violation (SQLSTATE 23505) naming the expected constraint; evidence: redacted psql transcript with the error | Results; operator-recorded redacted psql transcript with the error | FR-04 |
| AC-05 | A replayed assertion, an expired challenge and a response for another relying party are rejected | Real browser ceremony in an authorized environment plus automated tests where the package allows | Ceremony log; results | FR-05 |
| AC-06 | A disabled, unverified or wrong-type user is refused after a valid passkey assertion; the session rotates on success | Feature tests | Results | FR-06 |
| AC-07 | A user cannot list or delete another user's passkey by guessed identifier or direct request | Feature and Livewire tests | Results | FR-07 |
| AC-08 | No configuration or code enforces passkey-only admins or mandatory MFA | Configuration review | Review record | FR-08 |
| AC-09 | A real registration and sign-in ceremony succeeds in an authorized browser environment | Authorized browser ceremony | Recorded steps and outcome | FR-01, FR-02 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Cryptographic verification belongs to the accepted package; application rules need persistence |
| Architecture tests | no | No new layer rule |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Proves flag gating, ownership, admission and management boundaries (AC-01, AC-02, AC-04, AC-06, AC-07) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Proves credential uniqueness and public-key-only persistence on real PostgreSQL by the operator (AC-03, AC-04) |
| Manual Redis verification (operator, after cherry-pick) | yes | Proves single-use challenges held on real Redis by the operator sessions on real Redis by the operator. Automated tests use the in-process drivers, with failing fakes for fail-closed paths |
| Filament / Livewire | yes | Proves management actions are authorized on Livewire requests (AC-07) |
| Concurrency | no | No shared mutable state beyond single-use challenges covered above |
| External integration fakes | no | No external service; WebAuthn is exercised for real |
| Authorized sandbox | yes | An authorized browser environment for real ceremonies (AC-05, AC-09); not a provider sandbox |
| Other manual verification | yes | Configuration review for FR-08 |
| Accessibility | yes | VER-11 checks of passkey prompts and management |
| Dependency acceptance | yes | `marcelweidum/filament-passkeys` (VER-01, VER-02) |
| Filament Blueprint | not required | Plugin-provided auth and profile surfaces; no custom resource, schema, table or action planned. Required (or a P-D25 alternative) if the scope freeze adds custom Filament pages |
| Security audit | required | High-risk authentication on all three panels: credential binding, replay protection, ownership of management actions. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-38 | B | Ready: S1-T06 (first affected) | Plugin enabled only behind the decided flag |
| OQ-28 (related; owned by S7-T04) | B | Not a blocker of this issue | No hardening enforced or assumed (FR-08) |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Passkey migration after `users` |
| Additive changes | Additive only |
| Backfills | Not applicable |
| Data integrity | Credential uniqueness enforced by the database |
| Environment and configuration | Relying-party identifier and origin configured per environment; changing them later invalidates existing passkeys, so they are fixed before enabling the flag |
| Cache and configuration refresh | Configuration cache refreshed after enabling the flag |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Turn the flag off; stored public keys are harmless; users keep other methods |
| Manual operational verification | One real ceremony per environment before enabling |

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
| Architecture references | [identity-and-authorization.md](../../architecture/identity-and-authorization.md); [data-model.md §7.2](../../architecture/data-model.md#72-authentication-tables) |
| Stage plan | [stage-1-identity.md](../../plans/stage-1-identity.md) |
| Related issues | [S1-T06](S1-T06-core-authentication-and-abuse-protection.md) (prerequisite); [S1-T10](S1-T10-authentication-event-log.md) (logging); [S4-T09](../stage-4/S4-T09-guest-data-claim.md) (guest claims); [S7-T04](../stage-7/S7-T04-dependency-and-production-security-review.md) (production admin hardening, OQ-28) |
| Related specifications | [`docs/issues/stage-1/S1-T06-core-authentication-and-abuse-protection.md`](S1-T06-core-authentication-and-abuse-protection.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | [dependencies-and-compatibility.md](../../development/dependencies-and-compatibility.md), as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
