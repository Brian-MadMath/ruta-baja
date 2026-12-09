# S6-T02 — Caching and invalidation

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S6-T02 |
| Title | Caching and invalidation |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-6/S6-T02-caching-and-invalidation.md` |
| Stage or milestone | Stage 6 — [Operations and PWA](../../plans/stage-6-operations-and-pwa.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None (infrastructure); no panel or authenticated route is cached |
| Affected application areas and layers | Model caching on public, reference and AI-read models; response caching on explicitly cacheable anonymous public routes; after-commit and dependent invalidation driven by outbox consumers; the OQ-25b eligibility-safe mechanism; permission-cache reset |

## Objective and context

- **Desired outcome:** public and reference reads are served faster through model and response caching without ever extending visibility past a loss of eligibility, caching personal data, or caching any authenticated, session, consent, share, mutation or panel route. Invalidation runs after commit, including dependents, and the approved OQ-25b mechanism guarantees suspension and unpublication take effect immediately.
- **Relevant existing architecture:** [infrastructure-and-integrations.md §8](../../architecture/infrastructure-and-integrations.md#8-caching); [ai-search-and-mcp.md §8](../../architecture/ai-search-and-mcp.md#8-retrieval-and-provider-switching).
- **Source authority:** [SPEC][spec] L295 (caching rules), L258 (no personal data in shared caches), L184 (suspension immediate), L228 (share pages).
- **Behaviour that must be preserved:** no personal data in shared caches; no caching of authenticated, consent, share, mutation or panel routes; eligibility immediacy; the offline PWA cache is a separate exception (S6-T15).
- **Applicable approved decisions:** P-D12, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S0-T04](../stage-0/S0-T04-redis-separation-and-queue-topology.md), [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S4-T04](../stage-4/S4-T04-trip-sharing.md) |
| Own stage entry | STAGE-6-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S6-T16](S6-T16-deployment-and-recovery-rehearsal.md) |
| Direct Class B decisions | OQ-25b, OQ-43 |
| Resolution points | OQ-25b: "Before the affected eligibility or caching contract is implemented: Ready: S3-T07 (first affected); S7 issues verify"; OQ-43: "Lifecycle: Ready: S1-T19. Each mapping: Ready of its producer or consumer" |
| Acceptance-only Class C verification | OQ-25 (Class C): "Verified before S6-T02 acceptance; does not block Ready" |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None owned |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S0-T04](../stage-0/S0-T04-redis-separation-and-queue-topology.md), [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S4-T04](../stage-4/S4-T04-trip-sharing.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-25b | Stale cached results never bypass suspension, unpublication or access restrictions | The eligibility-safe caching and invalidation mechanism | Decision; eligibility-immediacy tests | No eligibility-sensitive content cached |
| OQ-43 | Only the five source event names; events never silently discarded; at-least-once processing, never exactly-once external delivery | Consumer registration and mappings for cache invalidation | Decision; consumer tests | Only source events consumed |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Model caching enabled only on approved public, reference and AI-read models; disabled in panel and privileged requests.
  - Response caching on an explicit allowlist of anonymous public routes, varied by locale, filters, widget and safe parameters.
  - Outbox consumers invalidating after commit, including dependents; explicit invalidation for raw SQL and bulk changes.
  - The OQ-25b mechanism for eligibility-sensitive content.
  - Permission-cache reset after role changes (verified).
  - OQ-25 compatibility verification before acceptance.
- **Explicitly excluded:**
  - The offline PWA cache (S6-T14, S6-T15).
  - CDN purge mechanics owned by S3-T09.
- **Preserved behaviour:** S3-T07 eligibility; S4-T04 share pages never cached.
- **Expected deliverables:** cache configuration, allowlists, consumers, tests, manual check list, security-audit record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Model caching applies only to approved public, reference and AI-read models and never to users, visitors, traveler data, approvals, logs or security models | [SPEC][spec] L295 |
| FR-02 | Model caching is off in panel and privileged requests | [SPEC][spec] L295 |
| FR-03 | Response caching applies only to allowlisted anonymous public routes, varied by locale, filters, widget and safe parameters | [SPEC][spec] L295 |
| FR-04 | Authenticated, session, personal, consent, share (`/t/{token}`), mutation and panel routes are never response-cached | [SPEC][spec] L295; P-D12 |
| FR-05 | Invalidation runs after commit, including dependents; raw SQL and bulk changes invalidate explicitly | [SPEC][spec] L295 |
| FR-06 | Under the OQ-25b mechanism, a suspended business or unpublished record is never served from any cache after the change commits | [SPEC][spec] L184; OQ-25b |
| FR-07 | Permission caches reset after role or permission changes | [SPEC][spec] L295 |
| FR-08 | Consumers process the source events at least once and idempotently | OQ-43 |
| FR-09 | OQ-25 package compatibility and invalidation behaviour are verified before acceptance | OQ-25 (Class C) |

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

- Cache profile classes; invalidation consumers; OQ-25b guard.

### Authorization and ownership

Not applicable.

### Filament resources and UI behaviour

Not applicable.

### Events and jobs

- Consumes `content.*` and `business.*` events.

### External integrations

Not applicable.

### Cache and consistency

- Production store Redis; tests use the array store.

### Privacy and security

- No personal data in shared caches.

### Accessibility

No UI.

### Localization and formatting

- Responses varied by locale.

## Ordered implementation tasks

1. Confirm prerequisites, OQ-25b and OQ-43 decided.
2. Configure model caching scope (FR-01, FR-02).
3. Configure response caching allowlist and exclusions (FR-03, FR-04).
4. Implement invalidation consumers (FR-05, FR-08).
5. Implement the OQ-25b mechanism (FR-06).
6. Verify permission reset (FR-07).
7. Verify OQ-25 compatibility (FR-09).
8. Add tests and manual checks; run the security audit last.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | A query on a traveler, user or approval model is never served from cache; a public model query is | Automated (PHP 8.3, SQLite in-memory): feature tests with the array store | Cache hit/miss assertions | FR-01 |
| AC-02 | Inside a panel request, public model queries bypass the cache | Automated (PHP 8.3, SQLite in-memory): feature test | Test output | FR-02 |
| AC-03 | An allowlisted public route returns cached responses varied by locale; a non-allowlisted route never does | Automated (PHP 8.3, SQLite in-memory): feature tests | Response headers and hits | FR-03 |
| AC-04 | Requests to `/t/{token}`, `/account`, `/admin`, `/business`, consent routes and any POST are never cached, even when anonymous | Automated (PHP 8.3, SQLite in-memory): feature tests | Test output | FR-04 |
| AC-05 | Updating a published record invalidates its cached entries and dependent listings after commit; a rolled-back update invalidates nothing | Automated (PHP 8.3, SQLite in-memory): feature tests | Test output | FR-05 |
| AC-06 | After suspension commits, the next public request does not show the business or its content, even with invalidation jobs pending | Automated (PHP 8.3, SQLite in-memory): feature test with paused consumers. Manual (Redis), operator, isolated verification environment after cherry-pick: with a warm Redis cache and the invalidation consumers paused, suspend a business and request its public pages; expected: no page or record of the business is served after the suspension commits; evidence: response log and cache-key listing | Test output; operator-recorded response | FR-06 |
| AC-07 | Changing a role takes effect on the next request | Automated (PHP 8.3, SQLite in-memory): feature test. Manual (Redis), operator, isolated verification environment after cherry-pick: with the permission cache warm in Redis, change a role and repeat the authorization check at once; expected: the next check reflects the change; evidence: response log and cache-key listing | Test output; operator-recorded result | FR-07 |
| AC-08 | Delivering an event twice invalidates once without error | Automated (PHP 8.3, SQLite in-memory): consumer test | Test output | FR-08 |
| AC-09 | The OQ-25 verification record shows package compatibility and invalidation behaviour | Manual (Redis), operator, isolated verification environment after cherry-pick: run the OQ-25 compatibility checks with the Redis cache store; expected: the model-cache package behaves and invalidates as the verification record requires; evidence: verification record. Automated (PHP 8.3, SQLite in-memory): package behaviour tests | Verification record | FR-09 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Cache-profile selection |
| Architecture tests | yes | No cache use on excluded models or routes |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-09 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | No PostgreSQL-only behaviour |
| Manual PostgreSQL verification (operator, after cherry-pick) | no | No PostgreSQL behaviour |
| Manual Redis verification (operator, after cherry-pick) | yes | Real Redis cache invalidation, eligibility immediacy and permission cache (AC-06, AC-07, AC-09) |
| Filament / Livewire | no | No UI |
| Concurrency | yes | Invalidation racing a public read never serves ineligible content. Automated: paused-consumer tests; Manual (Redis): the operator runs the real check |
| External integration fakes | no | None |
| Authorized sandbox | no | Not applicable |
| Other manual verification | no | No other manual checks |
| Accessibility | no | No UI |
| Dependency acceptance | yes | Model and response cache packages (OQ-25) |
| Filament Blueprint | no | No UI |
| Security audit | yes | High-risk data-exposure surface: caching of public responses next to private routes; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-25b | B | Before the affected eligibility or caching contract is implemented: Ready: S3-T07 (first affected); S7 issues verify | No eligibility-sensitive caching |
| OQ-43 | B | Lifecycle: Ready: S1-T19. Each mapping: Ready of its producer or consumer | Only source events |
| OQ-25 | C | Verified before S6-T02 acceptance; does not block Ready | Verified before acceptance; does not block Ready |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | None |
| Additive changes | Cache configuration |
| Backfills | Not applicable |
| Data integrity | Eligibility immediacy |
| Environment and configuration | Cache store configuration |
| Cache and configuration refresh | Full cache flush on first deployment |
| Workers and scheduler | Invalidation consumers need workers |
| External side-effect recovery | CDN purges by S3-T09 |
| Safe rollback boundary | Disabling caching is always safe |
| Manual operational verification | Operator runs the Redis checks of AC-06, AC-07, AC-09 |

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
| Architecture references | [infrastructure-and-integrations.md §8](../../architecture/infrastructure-and-integrations.md#8-caching) |
| Stage plan | [stage-6-operations-and-pwa.md](../../plans/stage-6-operations-and-pwa.md) |
| Related issues | [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S3-T09](../stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S4-T04](../stage-4/S4-T04-trip-sharing.md), [S5-T06](../stage-5/S5-T06-hybrid-retrieval-and-provider-switching.md), [S6-T15](S6-T15-offline-trip-caching-and-purge.md), [S7-T01](../stage-7/S7-T01-authorization-isolation-verification.md), [S7-T02](../stage-7/S7-T02-privacy-and-data-exposure-verification.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
