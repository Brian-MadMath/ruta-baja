# S7-T01 — Authorization isolation verification

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S7-T01 |
| Title | Authorization isolation verification |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-7/S7-T01-authorization-isolation-verification.md` |
| Stage or milestone | Stage 7 — [Release](../../plans/stage-7-release.md) |
| Task type | chore |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | All panels (Admin, Business, Account), public routes, share pages, media, MCP — verification only |
| Affected application areas and layers | Release verification of authorization isolation across panels, resources, relation managers, bulk actions, Livewire requests, global search, exports, media URLs, share pages and MCP; cache boundaries under OQ-25b |

## Objective and context

- **Desired outcome:** before release, a complete authorization-isolation suite proves that no actor reaches another tenant's or owner's data or a forbidden action through any panel surface, Livewire request, bulk action, relation manager, global search, export, media URL, share page, cache or MCP tool. Gaps found are fixed in their owning issues or recorded as release blockers.
- **Relevant existing architecture:** [identity-and-authorization.md §6](../../architecture/identity-and-authorization.md#6-ownership-and-authorization-rules); [filament-panels-and-resources.md §7](../../architecture/filament-panels-and-resources.md#7-authorization-in-panels); [ai-search-and-mcp.md §11](../../architecture/ai-search-and-mcp.md#11-admin-mcp-boundary).
- **Source authority:** [SPEC][spec] L397 (authorization isolation tests), L398, L400.
- **Behaviour that must be preserved:** verification consumes approved decisions; it does not reopen them; fixes land in owning issues.
- **Applicable approved decisions:** P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T13](../stage-1/S1-T13-admin-user-and-role-management.md), [S3-T11](../stage-3/S3-T11-moderation-review-interfaces.md), [S4-T02](../stage-4/S4-T02-trips-days-and-items.md), [S4-T09](../stage-4/S4-T09-guest-data-claim.md), [S5-T08](../stage-5/S5-T08-admin-mcp-server.md), [S6-T16](../stage-6/S6-T16-deployment-and-recovery-rehearsal.md) |
| Own stage entry | STAGE-7-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S7-T05](S7-T05-release-bootstrap-and-runbook-finalization.md) |
| Direct Class B decisions | OQ-25b |
| Resolution points | OQ-25b: "Before the affected eligibility or caching contract is implemented: Ready: S3-T07 (first affected); S7 issues verify" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T13](../stage-1/S1-T13-admin-user-and-role-management.md), [S3-T11](../stage-3/S3-T11-moderation-review-interfaces.md), [S4-T02](../stage-4/S4-T02-trips-days-and-items.md), [S4-T09](../stage-4/S4-T09-guest-data-claim.md), [S5-T08](../stage-5/S5-T08-admin-mcp-server.md), [S6-T16](../stage-6/S6-T16-deployment-and-recovery-rehearsal.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-25b | Stale cached results never bypass suspension, unpublication or access restrictions | The eligibility-safe cache mechanism whose isolation is verified | Decision (consumed) | Cache isolation not verifiable; release blocked |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - An actor-by-surface matrix: super admin, admin with and without each permission, business owner and member of another business, traveler A and B, guest A and B, anonymous.
  - Tests for every resource, relation manager, bulk action, Livewire endpoint, global search, export, media URL, share page and MCP tool.
  - Cache isolation checks.
  - A findings record with owning-issue references.
- **Explicitly excluded:**
  - Fixes (made in owning issues under their own specifications).
- **Preserved behaviour:** All authorization contracts.
- **Expected deliverables:** isolation suite, matrix, findings record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Every panel resource, page and action denies actors without the required permission, including by direct URL | [SPEC][spec] L397 |
| FR-02 | Business users never read or write another business's records through resources, relation managers, bulk actions, global search or exports | [SPEC][spec] L397 |
| FR-03 | Livewire requests replayed with altered component state cannot reach another tenant's or owner's records | [SPEC][spec] L397 |
| FR-04 | Travelers and guests never reach another owner's trips, saved items, conversations, consents or exports | [SPEC][spec] L397, L399 |
| FR-05 | Private media URLs are not reachable without authorization; revoked share links return 404 | [SPEC][spec] L398, L400 |
| FR-06 | MCP tools never exceed the allowlist, including for super admins | [SPEC][spec] L308 |
| FR-07 | No shared cache returns one actor's data to another or serves ineligible content | [SPEC][spec] L295; OQ-25b |
| FR-08 | Each finding is recorded with severity and the owning issue; release is blocked while any high-severity finding is open | Stage 7 plan |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

None.

### Models and casts

Not applicable.

### Relationships

Not applicable.

### Constraints and indexes

Not applicable.

### Services and actions

Test suites only.

### Authorization and ownership

Not applicable.

### Filament resources and UI behaviour

None.

### Events and jobs

None.

### External integrations

Not applicable.

### Cache and consistency

Not applicable.

### Privacy and security

Not applicable.

### Accessibility

No UI.

### Localization and formatting

Not applicable.

## Ordered implementation tasks

1. Confirm prerequisites done and OQ-25b decided.
2. Build the actor-by-surface matrix (FR-01…FR-07).
3. Write isolation tests per surface.
4. Run automated suites; operator runs manual checks.
5. Record findings (FR-08).

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Every row of the matrix has a passing test for each panel surface | Automated (PHP 8.3, SQLite in-memory): Filament and feature tests | Matrix with test references | FR-01 |
| AC-02 | Cross-business attempts through each surface fail | Automated (PHP 8.3, SQLite in-memory): tests per surface | Test output | FR-02 |
| AC-03 | Tampered Livewire payloads fail authorization | Automated (PHP 8.3, SQLite in-memory): Livewire tests | Test output | FR-03 |
| AC-04 | Cross-owner attempts for each traveler-owned type fail for users and guests | Automated (PHP 8.3, SQLite in-memory): feature tests | Test output | FR-04 |
| AC-05 | Private media and revoked shares are unreachable | Automated (PHP 8.3, SQLite in-memory): feature tests with storage fakes. Manual, operator, verification environment after cherry-pick: request private-storage URLs and CDN paths without authorization, and a revoked share link; expected: every request is refused or returns 404; evidence: response log | Test output; operator record | FR-05 |
| AC-06 | MCP calls outside the allowlist fail for every admin, super admin included | Automated (PHP 8.3, SQLite in-memory): feature tests | Test output | FR-06 |
| AC-07 | Two actors requesting cached routes never receive each other's data; suspended content is not served | Automated (PHP 8.3, SQLite in-memory): feature tests with the array store. Manual (Redis), operator, isolated verification environment after cherry-pick: repeat the cache-isolation tests against the Redis cache with two actors; expected: no actor receives another actor's data and suspended content is not served; evidence: response logs and cache-key listing | Test output; operator record | FR-07 |
| AC-08 | The findings record exists and no high-severity finding is open | Review of the record | Findings record | FR-08 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Verification suite |
| Architecture tests | yes | Every resource extends the base resource hierarchy with policies |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-07 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | No PostgreSQL-only behaviour |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | The operator reruns the isolation suite against PostgreSQL on the verification environment |
| Manual Redis verification (operator, after cherry-pick) | yes | Cache isolation with the production cache (AC-07) |
| Filament / Livewire | yes | Every panel surface |
| Concurrency | no | Not applicable |
| External integration fakes | yes | Storage fakes |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | Real private storage and CDN (AC-05) |
| Accessibility | no | Covered by S7-T03 |
| Dependency acceptance | no | No new package |
| Filament Blueprint | no | No UI |
| Security audit | yes | This issue is the release authorization audit; its findings record is the audit evidence |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-25b | B | Before the affected eligibility or caching contract is implemented: Ready: S3-T07 (first affected); S7 issues verify | Release blocked until decided and verified |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | None |
| Additive changes | Tests only |
| Backfills | Not applicable |
| Data integrity | Not applicable |
| Environment and configuration | Verification environment |
| Cache and configuration refresh | Production cache used in manual checks |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Not applicable |
| Manual operational verification | Operator runs PostgreSQL, cache and storage checks |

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
| Architecture references | [identity-and-authorization.md §6](../../architecture/identity-and-authorization.md#6-ownership-and-authorization-rules) |
| Stage plan | [stage-7-release.md](../../plans/stage-7-release.md) |
| Related issues | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T13](../stage-1/S1-T13-admin-user-and-role-management.md), [S3-T11](../stage-3/S3-T11-moderation-review-interfaces.md), [S4-T02](../stage-4/S4-T02-trips-days-and-items.md), [S4-T09](../stage-4/S4-T09-guest-data-claim.md), [S5-T08](../stage-5/S5-T08-admin-mcp-server.md), [S6-T16](../stage-6/S6-T16-deployment-and-recovery-rehearsal.md), [S7-T05](S7-T05-release-bootstrap-and-runbook-finalization.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
