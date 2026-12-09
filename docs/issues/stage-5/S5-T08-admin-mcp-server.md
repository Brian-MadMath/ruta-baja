# S5-T08 — Admin MCP server

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S5-T08 |
| Title | Admin MCP server |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-5/S5-T08-admin-mcp-server.md` |
| Stage or milestone | Stage 5 — [AI readiness](../../plans/stage-5-ai-readiness.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin panel only (MCP server registered on the Admin panel) |
| Affected application areas and layers | guava/filament-mcp and laravel/mcp adoption; admin-only MCP registration; tool allowlist (catalog, category, tag and accessibility read tools; validated draft-producing create and update tools); denied-by-default tools; per-admin scoped, revocable, expiring tokens (OQ-18); rate limiting; payload-free logging |

## Objective and context

- **Desired outcome:** administrators can connect an MCP client to the Admin panel with a personal, scoped, revocable and expiring token and use only allowlisted tools: catalog, category, tag and accessibility reads and validated create or update tools that produce drafts. Every other action — deletes, super-admin, role or permission edits, impersonation, approvals, publication, personal data, consents, privacy requests, backups, secrets, transcripts — is denied, including for super admins. Tools call application actions and policies with an explicit actor, are rate limited and logged without payload.
- **Relevant existing architecture:** [ai-search-and-mcp.md §11](../../architecture/ai-search-and-mcp.md#11-admin-mcp-boundary); [data-model.md §7.7](../../architecture/data-model.md#77-mcp-tokens).
- **Source authority:** [SPEC][spec] L308 (MCP boundary), L345, L362 (packages), L398 (drafts never leak through MCP).
- **Behaviour that must be preserved:** `is_super_admin` never exposed or writable; `business_id` from a tool never trusted; new resources and actions denied by default; no personal data through MCP.
- **Applicable approved decisions:** P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T03](../stage-1/S1-T03-super-admin-authority.md), [S1-T14](../stage-1/S1-T14-activity-logging-foundation.md), [S2-T03](../stage-2/S2-T03-category-taxonomies.md), [S2-T04](../stage-2/S2-T04-tag-dictionary.md), [S2-T05](../stage-2/S2-T05-accessibility-feature-catalog.md), [S2-T08](../stage-2/S2-T08-places.md), [S2-T09](../stage-2/S2-T09-experiences.md), [S2-T10](../stage-2/S2-T10-events-and-occurrences.md), [S2-T11](../stage-2/S2-T11-offers.md), [S3-T03](../stage-3/S3-T03-approval-request-lifecycle.md) |
| Own stage entry | STAGE-5-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S7-T01](../stage-7/S7-T01-authorization-isolation-verification.md) |
| Direct Class B decisions | OQ-18 |
| Resolution points | OQ-18: "Ready: S5-T08" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-01, VER-02 (packages and any token persistence) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T03](../stage-1/S1-T03-super-admin-authority.md), [S1-T14](../stage-1/S1-T14-activity-logging-foundation.md), [S2-T03](../stage-2/S2-T03-category-taxonomies.md), [S2-T04](../stage-2/S2-T04-tag-dictionary.md), [S2-T05](../stage-2/S2-T05-accessibility-feature-catalog.md), [S2-T08](../stage-2/S2-T08-places.md), [S2-T09](../stage-2/S2-T09-experiences.md), [S2-T10](../stage-2/S2-T10-events-and-occurrences.md), [S2-T11](../stage-2/S2-T11-offers.md), [S3-T03](../stage-3/S3-T03-approval-request-lifecycle.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-18 | Per-admin, revocable, scoped, expiring; allowlist not bypassable | Token mechanism and persistence | Decision; token tests | No MCP endpoint enabled until decided |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Package acceptance and installation of guava/filament-mcp and laravel/mcp.
  - Admin-panel-only registration.
  - Explicit allowlist of read tools and draft-producing create/update tools that call existing actions and policies.
  - Denied-by-default registry: unlisted resources and actions are not exposed.
  - Per-admin tokens per OQ-18: scoped, revocable, expiring.
  - Per-call rate limiting; logging of tool, subject, outcome and request ID without payload.
- **Explicitly excluded:**
  - Any publication, approval or deletion tool.
  - Business or traveler MCP access.
  - Phase 2 public AI tools.
- **Preserved behaviour:** S1-T03 super-admin rules; S1-T14 activity; S2/S3 actions and policies.
- **Expected deliverables:** package records, registration, allowlist, tokens, logging, tests, security-audit record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | The MCP server is registered only on the Admin panel and accepts only admin tokens | [SPEC][spec] L308 |
| FR-02 | Only allowlisted tools exist: catalog, category, tag and accessibility reads, and validated create/update tools whose result is a draft | [SPEC][spec] L308 |
| FR-03 | Deletes, super-admin changes, role or permission edits, impersonation, approvals, direct publication, personal data, consents, privacy requests, backup downloads, settings secrets, transcripts and arbitrary actions are unavailable | [SPEC][spec] L308 |
| FR-04 | A super-admin token cannot reach any non-allowlisted tool; `is_super_admin` is never exposed or writable | [SPEC][spec] L308 |
| FR-05 | Tools call application actions and policies with an explicit actor, sanitize inputs and never trust a supplied `business_id` | [SPEC][spec] L308 |
| FR-06 | Tokens are per-admin, scoped, revocable and expiring under OQ-18; a revoked or expired token is rejected | [SPEC][spec] L308; OQ-18 |
| FR-07 | Each call is rate limited and logged with tool, subject, outcome and request ID only | [SPEC][spec] L308 |
| FR-08 | New resources and actions are denied by default until explicitly allowlisted | [SPEC][spec] L308 |
| FR-09 | Drafts and pending content never leak through read tools; reads return only what the admin's permissions allow | [SPEC][spec] L398 |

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

- MCP tool classes wrapping existing actions; allowlist registry; token service per OQ-18.

### Authorization and ownership

- Admin guard; per-tool permission checks; super-admin non-bypass.

### Filament resources and UI behaviour

Not applicable.

### Events and jobs

Not applicable.

### External integrations

- MCP clients connect over the transport the packages support; no outbound calls.

### Cache and consistency

- Rate limiter store.

### Privacy and security

- No personal data in tools or logs.

### Accessibility

No UI beyond token management, if any.

### Localization and formatting

Not applicable.

## Ordered implementation tasks

1. Confirm prerequisites and OQ-18 decided; run package acceptance.
2. Register the server on the Admin panel only (FR-01).
3. Implement the allowlist and denied-by-default registry (FR-02, FR-03, FR-08).
4. Implement actor-bound execution and sanitization (FR-04, FR-05, FR-09).
5. Implement tokens per OQ-18 (FR-06).
6. Add rate limiting and logging (FR-07).
7. Add tests and manual checks; run the security audit last.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | A business or traveler credential cannot connect; the endpoint is absent from other panels | Automated (PHP 8.3, SQLite in-memory): feature tests | Test output | FR-01 |
| AC-02 | The tool list equals the recorded allowlist; a create tool produces a draft, never a published record | Automated (PHP 8.3, SQLite in-memory): feature tests | Tool list; row state | FR-02 |
| AC-03 | Invoking delete, approve, publish, role-edit or privacy-request operations fails because no such tool exists | Automated (PHP 8.3, SQLite in-memory): feature tests | Test output | FR-03 |
| AC-04 | A super-admin token cannot reach a non-allowlisted tool and cannot read or write `is_super_admin` | Automated (PHP 8.3, SQLite in-memory): feature tests | Test output | FR-04 |
| AC-05 | A create call with another business's `business_id` is rejected or ignored by the policy; malicious input is sanitized | Automated (PHP 8.3, SQLite in-memory): feature tests | Test output | FR-05 |
| AC-06 | A revoked or expired token is rejected; a token's scope limits its tools | Automated (PHP 8.3, SQLite in-memory): feature tests against the OQ-18 mechanism. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: applies only if OQ-18 uses an application table: inside a rolled-back transaction, insert a duplicate token identifier and an expired token, then use it; expected: the duplicate fails with a unique violation and the expired token is refused; evidence: redacted psql transcript and response log | Test output | FR-06 |
| AC-07 | Calls beyond the limit are throttled; log entries contain no payload | Automated (PHP 8.3, SQLite in-memory): feature tests with in-process limiter and log capture. Manual (Redis), operator, isolated verification environment after cherry-pick: send MCP calls above the limit with the production limiter store; expected: calls over the limit are throttled until the window resets; evidence: response log and limiter key TTLs | Test output; operator-recorded result | FR-07 |
| AC-08 | A newly added Filament resource is not exposed through MCP until allowlisted | Automated (PHP 8.3, SQLite in-memory): architecture or feature test | Test output | FR-08 |
| AC-09 | Read tools never return drafts or pending edits to the reader | Automated (PHP 8.3, SQLite in-memory): feature test | Test output | FR-09 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Allowlist registry |
| Architecture tests | yes | Tools wrap actions; no tool writes models directly |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-09 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | No PostgreSQL-only behaviour |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Token persistence if OQ-18 uses a table (AC-06) |
| Manual Redis verification (operator, after cherry-pick) | yes | Rate limiting with the production limiter store (AC-07) |
| Filament / Livewire | yes | Admin-panel registration |
| Concurrency | no | None |
| External integration fakes | no | None |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | Connect a real MCP client to a verification environment |
| Accessibility | no | No new UI unless token management is added; then VER-11 |
| Dependency acceptance | yes | guava/filament-mcp and laravel/mcp acceptance (VER-01, VER-02) |
| Filament Blueprint | no | Not large UI work |
| Security audit | yes | High-risk authorization surface: allowlist, super-admin non-bypass, tokens; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-18 | B | Ready: S5-T08 | No endpoint until decided |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Token persistence only if OQ-18 requires it |
| Additive changes | Packages and registration |
| Backfills | Not applicable |
| Data integrity | Not applicable |
| Environment and configuration | MCP enabled per environment by the operator |
| Cache and configuration refresh | Permission cache refreshed |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Disabling the MCP route is safe |
| Manual operational verification | Operator connects a real client and confirms denied tools |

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
| Architecture references | [ai-search-and-mcp.md §11](../../architecture/ai-search-and-mcp.md#11-admin-mcp-boundary) |
| Stage plan | [stage-5-ai-readiness.md](../../plans/stage-5-ai-readiness.md) |
| Related issues | [S1-T03](../stage-1/S1-T03-super-admin-authority.md), [S1-T14](../stage-1/S1-T14-activity-logging-foundation.md), [S2-T03](../stage-2/S2-T03-category-taxonomies.md)…[S2-T11](../stage-2/S2-T11-offers.md), [S3-T03](../stage-3/S3-T03-approval-request-lifecycle.md), [S7-T01](../stage-7/S7-T01-authorization-isolation-verification.md), [S7-T04](../stage-7/S7-T04-dependency-and-production-security-review.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
