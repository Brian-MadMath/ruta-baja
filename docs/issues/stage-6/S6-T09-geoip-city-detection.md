# S6-T09 — GeoIP city detection

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S6-T09 |
| Title | GeoIP city detection |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-6/S6-T09-geoip-city-detection.md` |
| Stage or milestone | Stage 6 — [Operations and PWA](../../plans/stage-6-operations-and-pwa.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None (service) |
| Affected application areas and layers | Local GeoLite2 lookup via interaction-design-foundation/laravel-geoip; transient city-level detection; database refresh job; licensing per OQ-26 |

## Objective and context

- **Desired outcome:** the application can detect an approximate city from the request IP using a local GeoLite2 database, transiently, without any remote IP API and without storing IP addresses or derived locations. The database is refreshed by a scheduled job under the OQ-26 licensing decision.
- **Relevant existing architecture:** [infrastructure-and-integrations.md §16](../../architecture/infrastructure-and-integrations.md#16-geoip-and-analytics).
- **Source authority:** [SPEC][spec] L306 (local, transient, city-level GeoIP).
- **Behaviour that must be preserved:** no remote IP API; no stored IP or location; city-level only.
- **Applicable approved decisions:** P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S0-T02](../stage-0/S0-T02-laravel-application-skeleton.md) |
| Own stage entry | STAGE-6-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S6-T04](S6-T04-scheduler-and-outbox-operations.md), [S6-T16](S6-T16-deployment-and-recovery-rehearsal.md) |
| Direct Class B decisions | OQ-26 |
| Resolution points | OQ-26: "Ready: S6-T09" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S0-T02](../stage-0/S0-T02-laravel-application-skeleton.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-26 | Local, transient, city-level; no remote IP API; no stored IP or location | GeoLite2 licensing and refresh | Decision; refresh job | No database download; detection disabled |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Package acceptance and configuration with a local database path.
  - `DetectCity` service returning city-level data transiently.
  - Refresh job per OQ-26 (scheduled by S6-T04).
- **Explicitly excluded:**
  - Storing IP or location; personalized analytics.
- **Preserved behaviour:** No other module stores IPs.
- **Expected deliverables:** package record, service, refresh job, tests.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Lookups use only the local GeoLite2 database; no remote IP API is called | [SPEC][spec] L306 |
| FR-02 | Results are city-level at most; coordinates finer than city are not exposed | [SPEC][spec] L306 |
| FR-03 | No IP address or derived location is persisted or logged | [SPEC][spec] L306 |
| FR-04 | The refresh job follows OQ-26 licensing; a missing database degrades to no detection | OQ-26 |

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

- `DetectCity`; refresh job.

### Authorization and ownership

Not applicable.

### Filament resources and UI behaviour

Not applicable.

### Events and jobs

Not applicable.

### External integrations

- GeoLite2 download per OQ-26 (operator credentials in environment).

### Cache and consistency

Not applicable.

### Privacy and security

- Transient only.

### Accessibility

No UI.

### Localization and formatting

City names per locale where available.

## Ordered implementation tasks

1. Confirm OQ-26; run package acceptance.
2. Implement the service (FR-01…FR-03).
3. Implement the refresh job and degradation (FR-04).
4. Add tests.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | With the HTTP fake set to fail every request, lookups still work from a fixture database | Automated (PHP 8.3, SQLite in-memory): unit test | Test output | FR-01 |
| AC-02 | Results contain city, region and country fields only | Automated (PHP 8.3, SQLite in-memory): unit test | Test output | FR-02 |
| AC-03 | After a request with detection, no table or log contains the IP or city sentinel | Automated (PHP 8.3, SQLite in-memory): feature test | Search assertions | FR-03 |
| AC-04 | With the database absent, detection returns null without error; the refresh job follows the decision | Automated (PHP 8.3, SQLite in-memory): unit tests. Manual, operator, verification environment after cherry-pick: run one database refresh with the operator's licence credentials; expected: the refresh completes and lookups use the new database; evidence: refresh log | Test output; operator record | FR-04 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Service |
| Architecture tests | yes | No persistence of IP or location |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-04 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | Not applicable |
| Manual PostgreSQL verification (operator, after cherry-pick) | no | Not applicable |
| Manual Redis verification (operator, after cherry-pick) | no | Not applicable |
| Filament / Livewire | no | No UI |
| Concurrency | no | None |
| External integration fakes | yes | HTTP fake and fixture database |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | Real refresh (AC-04) |
| Accessibility | no | No UI |
| Dependency acceptance | yes | GeoIP package |
| Filament Blueprint | no | No UI |
| Security audit | no | Not an authorization or tenancy change |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-26 | B | Ready: S6-T09 | Detection disabled |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | None |
| Additive changes | Package and service |
| Backfills | Initial database download by the operator |
| Data integrity | Not applicable |
| Environment and configuration | Licence key in the environment |
| Cache and configuration refresh | None |
| Workers and scheduler | Refresh scheduled by S6-T04 |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Disabling detection is safe |
| Manual operational verification | Operator runs the first download |

## Verification evidence

Filled in only when a task authorizes it, with executed results. Allowed outcomes: **Not run**, **Passed**, **Failed**, **Unverified**, **Accepted limitation**. An agent reports a manual part as **manual (PostgreSQL)** or **manual (Redis)** — neither an automated pass nor an automated failure — and the operator later records Passed or Failed for it.

| Criterion | Command or manual procedure | Outcome | Result detail | Evidence reference | Remaining limitation | Limitation decision |
| --- | --- | --- | --- | --- | --- | --- |
| AC-01 | Method stated in AC-01 | Not run | — | — | Not yet implemented | Not applicable |
| AC-02 | Method stated in AC-02 | Not run | — | — | Not yet implemented | Not applicable |
| AC-03 | Method stated in AC-03 | Not run | — | — | Not yet implemented | Not applicable |
| AC-04 | Method stated in AC-04 | Not run | — | — | Not yet implemented | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [infrastructure-and-integrations.md §16](../../architecture/infrastructure-and-integrations.md#16-geoip-and-analytics) |
| Stage plan | [stage-6-operations-and-pwa.md](../../plans/stage-6-operations-and-pwa.md) |
| Related issues | [S0-T02](../stage-0/S0-T02-laravel-application-skeleton.md), [S6-T04](S6-T04-scheduler-and-outbox-operations.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
