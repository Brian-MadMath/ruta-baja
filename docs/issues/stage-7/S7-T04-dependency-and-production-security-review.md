# S7-T04 — Dependency and production security review

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S7-T04 |
| Title | Dependency and production security review |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-7/S7-T04-dependency-and-production-security-review.md` |
| Stage or milestone | Stage 7 — [Release](../../plans/stage-7-release.md) |
| Task type | chore |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin authentication (hardening enforcement); all dependencies — review and enforcement |
| Affected application areas and layers | Full dependency and production security review (VER-01): versions, advisories, licences, abandoned packages; transport and header security; secrets placement; implementation and verification of the approved production admin hardening (OQ-28) |

## Objective and context

- **Desired outcome:** before release, every dependency is reviewed for version, advisories, licence and maintenance; production security settings (HTTPS, HSTS, secure cookies, CSP, headers, secrets in environment only) are verified; and the production admin hardening chosen under OQ-28 is implemented and verified as enforced for every admin login method.
- **Relevant existing architecture:** [identity-and-authorization.md §4.11](../../architecture/identity-and-authorization.md#411-production-admin-hardening); [dependencies-and-compatibility.md §6](../../development/dependencies-and-compatibility.md#6-acceptance-procedure); [deployment-and-configuration.md §4.3](../../operations/deployment-and-configuration.md#43-transport-and-request-security).
- **Source authority:** [SPEC][spec] L133 (admin hardening before production), L306, L310, L403 (release only when critical tests and the package audit pass); A-07.
- **Behaviour that must be preserved:** a written decision alone is not enforcement; provenance and selection rules (OQ-57) consumed; cache rules (OQ-25b) consumed.
- **Applicable approved decisions:** A-07, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S6-T16](../stage-6/S6-T16-deployment-and-recovery-rehearsal.md), [S1-T06](../stage-1/S1-T06-core-authentication-and-abuse-protection.md), [S1-T08](../stage-1/S1-T08-passkeys.md) |
| Own stage entry | STAGE-7-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S7-T05](S7-T05-release-bootstrap-and-runbook-finalization.md) |
| Direct Class B decisions | OQ-28, OQ-25b |
| Resolution points | OQ-28: "Ready: S7-T04; enforcement verified before release"; OQ-25b: "Before the affected eligibility or caching contract is implemented: Ready: S3-T07 (first affected); S7 issues verify" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-01 |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S6-T16](../stage-6/S6-T16-deployment-and-recovery-rehearsal.md), [S1-T06](../stage-1/S1-T06-core-authentication-and-abuse-protection.md), [S1-T08](../stage-1/S1-T08-passkeys.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-28 | The decision must result in actual enforcement and verification; a written decision alone is insufficient | Production admin authentication hardening | Decision; enforcement tests | Release blocked |
| OQ-25b | Stale cached results never bypass suspension, unpublication or access restrictions | Cache mechanism reviewed for security | Decision (consumed) | Release blocked |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Dependency review of every Composer and npm package against advisories, licences and maintenance status.
  - Production configuration review: HTTPS, HSTS, secure and HttpOnly cookies, SameSite, CSP, security headers, debug off, secrets only in environment.
  - Implementation of the OQ-28 hardening (for example a restricted admin method set) and its enforcement tests across S1-T06 and S1-T08 flows.
  - A findings record.
- **Explicitly excluded:**
  - Unrelated feature changes.
- **Preserved behaviour:** S1-T06, S1-T08 flows except the approved hardening.
- **Expected deliverables:** dependency review, configuration review, hardening implementation, tests, findings record, security-audit record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Every dependency has a recorded version, advisory status, licence and maintenance assessment; none has an unresolved high advisory | VER-01 |
| FR-02 | Production configuration enforces HTTPS, HSTS, secure cookies, CSP and security headers with debug off | [SPEC][spec] L306; [OPS-D §4.3](../../operations/deployment-and-configuration.md#43-transport-and-request-security) |
| FR-03 | No secret is committed, cached, logged or present in settings | [SPEC][spec] L279 |
| FR-04 | The OQ-28 hardening is implemented: admin accounts can authenticate only by the approved methods | [SPEC][spec] L133; OQ-28 |
| FR-05 | Enforcement is verified for each admin login path, including fallback and recovery flows | A-07 |
| FR-06 | Findings are recorded; release is blocked while any high-severity finding is open | Stage 7 plan |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

Not applicable.

### Models and casts

Not applicable.

### Relationships

Not applicable.

### Constraints and indexes

Not applicable.

### Services and actions

- Admin method policy per OQ-28.

### Authorization and ownership

- Admin authentication restrictions.

### Filament resources and UI behaviour

Not applicable.

### Events and jobs

Not applicable.

### External integrations

Not applicable.

### Cache and consistency

Not applicable.

### Privacy and security

- No secrets in logs.

### Accessibility

No new UI unless the approved method adds one.

### Localization and formatting

Messages translated.

## Ordered implementation tasks

1. Confirm OQ-28 and OQ-25b decided.
2. Run the dependency review (FR-01).
3. Review production configuration (FR-02, FR-03).
4. Implement the hardening (FR-04).
5. Verify enforcement per path (FR-05).
6. Record findings (FR-06); run the security audit last.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The dependency review lists every package with status; advisory tooling reports no unresolved high advisory | Automated (PHP 8.3, SQLite in-memory): audit tooling run offline against the lockfiles where possible. Manual, operator, verification environment after cherry-pick: review the advisory tool output and each package's licence and maintenance status; expected: no unresolved high advisory and no unacceptable licence; evidence: dependency review record | Review record | FR-01 |
| AC-02 | Production responses carry HSTS, CSP and security headers; cookies are Secure and HttpOnly; debug is off | Manual, operator, verification environment after cherry-pick: inspect response headers and cookies on the verification environment with production configuration; expected: HSTS, CSP and security headers are present, cookies are Secure and HttpOnly, and debug is off; evidence: header and cookie captures. Automated (PHP 8.3, SQLite in-memory): middleware tests | Operator record; test output | FR-02 |
| AC-03 | A secret scan of the repository and built artifacts finds nothing | Secret-scan run | Scan output | FR-03 |
| AC-04 | An admin attempting a non-approved method is refused; approved methods succeed | Automated (PHP 8.3, SQLite in-memory): feature tests with provider and passkey fakes | Test output | FR-04 |
| AC-05 | Password reset, magic link, OAuth and passkey fallback paths cannot bypass the restriction for admins | Automated (PHP 8.3, SQLite in-memory): feature tests. Manual, operator, verification environment after cherry-pick: attempt each fallback path (password reset, magic link, OAuth, passkey) for an admin account; expected: no path signs the admin in by a non-approved method; evidence: response log | Test output; operator record | FR-05 |
| AC-06 | The findings record exists with no open high-severity finding | Review of the record | Findings record | FR-06 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Method policy |
| Architecture tests | yes | Admin guard uses the method policy |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-02, AC-04, AC-05 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | Not applicable |
| Manual PostgreSQL verification (operator, after cherry-pick) | no | No schema unless the hardening requires one |
| Manual Redis verification (operator, after cherry-pick) | yes | Session security with the production session store |
| Filament / Livewire | yes | Admin login |
| Concurrency | no | None |
| External integration fakes | yes | Provider and passkey fakes |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | Headers, cookies, enforcement and dependency review (AC-01, AC-02, AC-05) |
| Accessibility | no | Unless new UI |
| Dependency acceptance | yes | Full dependency review (VER-01) |
| Filament Blueprint | no | No large UI |
| Security audit | yes | This issue is the release security audit; its findings record is the audit evidence |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-28 | B | Ready: S7-T04; enforcement verified before release | Release blocked |
| OQ-25b | B | Before the affected eligibility or caching contract is implemented: Ready: S3-T07 (first affected); S7 issues verify | Release blocked |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Only if the hardening requires one |
| Additive changes | Configuration and policy |
| Backfills | Admins on non-approved methods must enrol in an approved method before release |
| Data integrity | Not applicable |
| Environment and configuration | Production security configuration by the operator |
| Cache and configuration refresh | Configuration cache refreshed |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Admins notified of method changes |
| Safe rollback boundary | Reverting the hardening is a security regression and requires operator approval |
| Manual operational verification | Operator header, cookie and enforcement checks |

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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [identity-and-authorization.md §4.11](../../architecture/identity-and-authorization.md#411-production-admin-hardening) |
| Stage plan | [stage-7-release.md](../../plans/stage-7-release.md) |
| Related issues | [S1-T06](../stage-1/S1-T06-core-authentication-and-abuse-protection.md), [S1-T08](../stage-1/S1-T08-passkeys.md), [S6-T16](../stage-6/S6-T16-deployment-and-recovery-rehearsal.md), [S7-T05](S7-T05-release-bootstrap-and-runbook-finalization.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
