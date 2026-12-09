# S1-T07 — Google sign in

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S1-T07 |
| Title | Google sign in |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-1/S1-T07-google-sign-in.md` |
| Stage or milestone | Stage 1 — [Identity and Authorization](../../plans/stage-1-identity.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin, Business and Account login surfaces (Google is allowed on all three, with an admin-only restriction) |
| Affected application areas and layers | Google OAuth integration through `dutchcodingcompany/filament-socialite`, social-identity persistence (package migration), OAuth callback handling, account-linking service, admin domain-whitelist configuration (OQ-07), feature flag (OQ-38) |

## Objective and context

- **Desired outcome:** users can sign in with Google on all three panels; callbacks verify `state` and the provider subject; social identities are unique on (provider, provider_subject) and never link by unverified email; no long-lived provider tokens are stored; for the **Admin panel only**, Google sign-in requires a verified email in an approved whitelisted domain and an **existing** admin account. Business and traveler Google flows keep their own approved registration and admission behaviour.
- **Relevant existing architecture:** [identity-and-authorization.md §4.5](../../architecture/identity-and-authorization.md#45-authentication-method-matrix), [§8](../../architecture/identity-and-authorization.md#8-failure-and-concurrency-boundaries), [§9](../../architecture/identity-and-authorization.md#9-integration-dependencies); [data-model.md §7.2](../../architecture/data-model.md#72-authentication-tables).
- **Source authority:** [SPEC][spec] L111 (social identity uniqueness, no long-lived tokens), L117 (admin: Google only for whitelisted domains), L130–132 (method matrix), L134 (state and subject verification), L289 (`GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`), §17 L338–380 (package manifest status T, acceptance gates).
- **Behaviour that must be preserved:** S1-T06 admission, verification, rotation, revocation and abuse protections; registration never assigns roles; S1-T11 business registration remains the only business-creation path; admin registration stays disabled.
- **Applicable approved decisions:** A-07 (no guest claim before S4-T09), P-D17.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T06](S1-T06-core-authentication-and-abuse-protection.md) |
| Own stage entry | STAGE-1-ENTRY |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S1-T10](S1-T10-authentication-event-log.md), [S4-T09](../stage-4/S4-T09-guest-data-claim.md) |
| Direct Class B decisions | OQ-38, OQ-07 |
| Resolution points | OQ-38: "Ready: S1-T06 (first affected)" — the mechanism is decided there; this issue needs it applied to the Google plugin. OQ-07: "Ready: S1-T07" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-01 and VER-02 (package acceptance and social-identity migration review), VER-11 (manual accessibility of the sign-in control) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks; an OAuth provider fake; no real Google credentials in tests |
| Prerequisite changes present in the authorized base | To be confirmed at intake: S1-T06 accepted and integrated |
| Inherited blockers | Blocked by inheritance while S1-T06 (and through it S1-T01, S1-T02, S1-T04, S1-T19, S0-T04) is not accepted and integrated |

**Decision detail.**

- **OQ-07 (admin Google-domain whitelist and its configuration).** Invariant: verified whitelisted domain; existing accounts only. Component: which domains, and where the whitelist is configured. Evidence: recorded decision; tests for an allowed domain, a disallowed domain and an unverified email. Boundary: no domain is approved; until decided the admin Google path is not Ready (business and traveler paths are part of the same issue and also wait).
- **OQ-38 (feature-flag mechanism, consumed).** The mechanism decided at S1-T06 gates this plugin; this issue does not choose another.

A documented dependency is not a satisfied dependency.

## Scope

- **Included:** Google OAuth sign-in on the three panels; callback `state` and subject verification; social-identity persistence unique on (provider, provider_subject); safe linking to an existing user only through a verified provider email or an authenticated linking flow; no long-lived provider token storage; admin domain whitelist and existing-account rule; feature flag.
- **Explicitly excluded:** other OAuth providers; guest claims (S4-T09); authentication event logging (S1-T10); business registration and pending-business creation (S1-T11) — a Google-authenticated business must still pass the S1-T11 flow and admission rules; production admin hardening (OQ-28).
- **Preserved behaviour:** S1-T06 flows; S1-T04 admission; base-role sync.
- **Expected deliverables:** package acceptance record, configuration, callback and linking behaviour, tests.
- **Authorized documentation changes:** to be fixed by the scope freeze; expected: the package row in [dependencies-and-compatibility.md](../../development/dependencies-and-compatibility.md).
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Google sign-in is available on the Admin, Business and Account panels, gated by the OQ-38 flag | [SPEC][spec] L130–132, L380 |
| FR-02 | The OAuth callback verifies `state`; a missing, mismatched or replayed `state` is rejected without authenticating | [SPEC][spec] L134; [IDN §8](../../architecture/identity-and-authorization.md#8-failure-and-concurrency-boundaries) |
| FR-03 | The callback verifies the provider subject; a social identity is unique on (provider, provider_subject) at database level | [SPEC][spec] L111 |
| FR-04 | An identity never links to an existing user by an unverified provider email | [SPEC][spec] L111 |
| FR-05 | No long-lived provider access or refresh token is persisted | [SPEC][spec] L111 |
| FR-06 | **Admin panel only:** sign-in succeeds only when the provider email is verified, belongs to an OQ-07 whitelisted domain and matches an existing active admin account; it never creates an admin | [SPEC][spec] L117, L130 |
| FR-07 | Business and traveler Google flows do not apply the admin existing-account or domain restriction; they follow their approved admission rules: a traveler may be created as `type=user` with no role input, and a business account is created only through the S1-T11 registration flow | [SPEC][spec] L131–132, L136 |
| FR-08 | After Google authentication, the S1-T06 rules still apply: disabled or unverified users and users of another type are refused panel admission; the session rotates | [SPEC][spec] L117, L134 |
| FR-09 | Google client credentials come only from environment configuration and are never logged | [SPEC][spec] L289; [privacy-and-security.md §10](../../architecture/privacy-and-security.md#10-security-controls) |
| FR-10 | Google authentication is distinct from business registration: no Google flow creates a business, assigns a business role, sets ownership or grants pending admission; a Google-authenticated person obtains a business only through the S1-T11 atomic registration contract (category, role, ownership and pending admission included). This issue is accepted without S1-T11 being present, and when both are integrated the combined behaviour is verified before STAGE-1-EXIT | [SPEC][spec] L130–132; [IDN §4](../../architecture/identity-and-authorization.md); Stage 1 plan |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

Social-identity persistence comes from the package's migration, reviewed against [data-model.md §7.2](../../architecture/data-model.md#72-authentication-tables) (VER-02). The review must confirm a unique constraint on (provider, provider_subject) and no column storing long-lived tokens; a gap is added by an additive application migration or reported as a finding. Consumes `users`.

### Models and casts

The package's social-identity model belongs to `User`; any token-bearing attribute is not persisted or is cleared (FR-05).

### Relationships

`User` has many social identities; each identity belongs to one user.

### Constraints and indexes

Unique (provider, provider_subject); foreign key to `users` with the deletion behaviour consistent with account deletion being a workflow (L111).

### Services and actions

Callback handling and an account-linking service: actor unauthenticated (or authenticated for explicit linking); validation of state, subject, email verification; admin branch enforces FR-06; transaction for identity creation; no role assignment.

### Authorization and ownership

Admission remains S1-T04's; the admin branch must refuse before any session is established for a non-whitelisted or non-existing admin.

### Filament resources and UI behaviour

A Google sign-in control on the panels' login pages through the accepted plugin; APIs confirmed against installed source at intake.

### Events and jobs

Not applicable — no events or jobs; authentication events are recorded once S1-T10 exists.

### External integrations

Google OAuth through the accepted package; tests use a provider fake. Real Google calls only in a separately authorized sandbox, never against production credentials.

### Cache and consistency

OAuth `state` is stored in the session (Redis) and is single-use.

### Privacy and security

Account takeover through email collision is the main abuse risk: FR-04 and FR-06 prevent linking by unverified email and admin creation. No provider tokens retained. No IP or user agent stored.

### Accessibility

The Google control has an accessible name, keyboard access and visible focus (VER-11).

### Localization and formatting

Control labels and error messages translatable.

## Ordered implementation tasks

1. Confirm OQ-07 and the S1-T06 flag mechanism; confirm S1-T06 is integrated.
2. Accept `dutchcodingcompany/filament-socialite` (VER-01) and review its migration (VER-02).
3. Configure Google for the three panels behind the flag (FR-01, FR-09).
4. Implement state and subject verification and identity uniqueness (FR-02, FR-03).
5. Implement linking rules and token non-retention (FR-04, FR-05).
6. Implement the admin branch and keep business and traveler branches on their own rules (FR-06, FR-07).
7. Add feature, PostgreSQL and fake-provider tests, and manual accessibility checks.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | With the flag on, each panel offers Google sign-in; with it off, the callback route is refused | Feature tests | Results | FR-01 |
| AC-02 | A callback with a missing, mismatched or reused `state` authenticates no one | Feature tests with the provider fake | Results | FR-02 |
| AC-03 | Inserting a second identity with the same (provider, provider_subject) fails at the database | Automated (PHP 8.3, SQLite in-memory): constraint test (PostgreSQL-only parts skip on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a transaction that is rolled back, insert the duplicate rows the criterion describes; expected: the second row fails with a unique violation (SQLSTATE 23505) naming the expected constraint; evidence: redacted psql transcript with the error | Results; operator-recorded redacted psql transcript with the error | FR-03 |
| AC-04 | A provider response with an unverified email matching an existing user does not link to or sign in as that user | Feature test | Results | FR-04 |
| AC-05 | After sign-in, no provider access or refresh token is present in any persisted row | Automated (PHP 8.3, SQLite in-memory): table inspection on SQLite | Inspected rows | FR-05 |
| AC-06 | Admin Google sign-in is refused for a non-whitelisted domain, an unverified email and a whitelisted email with no existing admin; no admin row is created; it succeeds for an existing active admin in a whitelisted domain | Feature tests | Results; `users` counts | FR-06; OQ-07 |
| AC-07 | A traveler signing in with a new Google identity becomes `type=user` with only the base role; Google sign-in never creates a business or bypasses S1-T11 | Feature tests | Results | FR-07 |
| AC-08 | A disabled or unverified user, or a user of another panel's type, is refused admission after Google authentication; the session identifier rotates on success | Feature tests | Results | FR-08 |
| AC-09 | Google credentials are read from environment configuration and do not appear in logs | Configuration and log review | Review record | FR-09 |
| AC-10 | With S1-T11 absent from the base, a Google sign-in on the Business panel by a person without a business creates no `businesses` row, assigns no business role and grants no business admission (fails closed) | Feature tests | Results; row and role counts | FR-10 |
| AC-11 | When S1-T11 is already integrated in the base (this issue integrated second), a Google-authenticated person can create a business only through the S1-T11 atomic contract, and an attempted bypass (forged business fields or direct route) creates nothing; when S1-T11 is not yet integrated this check is recorded as not applicable and transfers to S1-T11 | Feature tests at integration | Results, or a not-applicable record naming S1-T11 | FR-10 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | The rules depend on persistence and the callback; covered by feature tests |
| Architecture tests | no | No new layer rule beyond those S0-T06 enforces |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Proves callback validation, linking, admin restriction and admission (AC-01, AC-02, AC-04, AC-06–AC-08) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Proves identity uniqueness and token non-retention on real PostgreSQL by the operator (AC-03, AC-05) |
| Manual Redis verification (operator, after cherry-pick) | yes | Proves single-use `state` held on real Redis by the operator session on real Redis by the operator. Automated tests use the in-process drivers, with failing fakes for fail-closed paths |
| Filament / Livewire | yes | Proves the sign-in control and callback behave identically through the panel pages |
| Concurrency | yes | Proves two concurrent callbacks for the same subject cannot create duplicate identities. Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | yes | Google provider faked; fakes do not prove real provider acceptance |
| Authorized sandbox | no | Only if separately authorized; not required for acceptance |
| Other manual verification | yes | Review that credentials are environment-only (AC-09) |
| Accessibility | yes | VER-11 checks of the sign-in control |
| Dependency acceptance | yes | `dutchcodingcompany/filament-socialite` (VER-01, VER-02) |
| Filament Blueprint | not required | Adds a sign-in control to existing auth pages through a plugin; no resource, schema, table or action is planned. If the scope freeze adds custom Filament pages, Blueprint becomes required (or a P-D25 alternative) |
| Security audit | required | High-risk authentication on the Admin, Business and Account panels: account linking, admin restriction and callback handling. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| Google–business-registration integration (intake confirmation) | — | Before STAGE-1-EXIT | The integration check runs in whichever of S1-T07 and S1-T11 is integrated second (no edge between them); how a Google-authenticated person enters the S1-T11 registration form is confirmed at intake, without inventing an interim authentication behaviour |
| OQ-07 | B | Ready: S1-T07 | No domain assumed; admin path refused by default |
| OQ-38 | B | Ready: S1-T06 (first affected) | Plugin enabled only behind the decided flag |
| OQ-28 (related; owned by S7-T04) | B | Not a blocker of this issue | No admin hardening assumed |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Social-identity migration after `users` (S1-T01) |
| Additive changes | Additive only |
| Backfills | Not applicable |
| Data integrity | Identity creation is transactional; uniqueness enforced by the database |
| Environment and configuration | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` and the OQ-07 whitelist configured per environment; never committed |
| Cache and configuration refresh | Configuration cache refreshed after enabling the flag |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable — no outgoing side effects |
| Safe rollback boundary | Turn the flag off; identity rows remain and are harmless; no destructive rollback |
| Manual operational verification | Redirect URIs registered for the environment before enabling the flag |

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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [identity-and-authorization.md](../../architecture/identity-and-authorization.md); [data-model.md §7.2](../../architecture/data-model.md#72-authentication-tables) |
| Stage plan | [stage-1-identity.md](../../plans/stage-1-identity.md) |
| Related issues | [S1-T06](S1-T06-core-authentication-and-abuse-protection.md) (prerequisite); [S1-T10](S1-T10-authentication-event-log.md) (logging); [S1-T11](S1-T11-business-registration-and-pending-admission.md) (business registration); [S4-T09](../stage-4/S4-T09-guest-data-claim.md) (guest claims) |
| Related specifications | [`docs/issues/stage-1/S1-T06-core-authentication-and-abuse-protection.md`](S1-T06-core-authentication-and-abuse-protection.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | [dependencies-and-compatibility.md](../../development/dependencies-and-compatibility.md), as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
