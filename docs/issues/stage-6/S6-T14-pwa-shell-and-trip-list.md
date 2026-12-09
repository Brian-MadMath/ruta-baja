# S6-T14 — PWA shell and trip list

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S6-T14 |
| Title | PWA shell and trip list |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-6/S6-T14-pwa-shell-and-trip-list.md` |
| Stage or milestone | Stage 6 — [Operations and PWA](../../plans/stage-6-operations-and-pwa.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Public PWA shell; owner-scoped trip list (traveler or guest) |
| Affected application areas and layers | Minimal first-party PWA per OQ-05f: manifest, icons, service worker scoped to the PWA, app shell, offline fallback page, owner-scoped trip list; exclusions of panels, authentication, conversations, exports, mutations and share pages |

## Objective and context

- **Desired outcome:** travelers and guests can install a minimal PWA whose service worker caches only the app shell and offline fallback and shows the current owner's trip list. Panels, authentication, conversations, exports, mutations, share pages, sensitive fields and tokens are never cached.
- **Relevant existing architecture:** [pwa-and-offline-storage.md §4.1](../../architecture/pwa-and-offline-storage.md#41-offline-by-default-when-there-is-something-to-show), [§4.2](../../architecture/pwa-and-offline-storage.md#42-cache-eligibility-and-exclusions), [§5](../../architecture/pwa-and-offline-storage.md#5-security-and-privacy).
- **Source authority:** [SPEC][spec] L303–306 (PWA, cache exclusions, CSP); P-D12; AD41.
- **Behaviour that must be preserved:** one PWA; no trusted-device opt-in; share pages never cached; the offline itinerary cache is S6-T15.
- **Applicable approved decisions:** P-D12, AD41, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T12](../stage-1/S1-T12-locale-resolution.md), [S4-T01](../stage-4/S4-T01-visitor-identity-and-owner-context.md), [S4-T02](../stage-4/S4-T02-trips-days-and-items.md) |
| Own stage entry | STAGE-6-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S6-T15](S6-T15-offline-trip-caching-and-purge.md), [S6-T16](S6-T16-deployment-and-recovery-rehearsal.md), [S7-T03](../stage-7/S7-T03-accessibility-conformance-review.md) |
| Direct Class B decisions | OQ-05f |
| Resolution points | OQ-05f: "Ready: S6-T14" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-11 (PWA shell and trip list) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T12](../stage-1/S1-T12-locale-resolution.md), [S4-T01](../stage-4/S4-T01-visitor-identity-and-owner-context.md), [S4-T02](../stage-4/S4-T02-trips-days-and-items.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-05f | One PWA; cache exclusions; P-D12 | PWA package or first-party implementation approach | Decision; package acceptance if any | No service worker registered |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Manifest, icons and service worker restricted to the PWA scope.
  - App-shell and offline fallback caching only.
  - Owner-scoped trip list page (no itinerary caching; S6-T15 adds it).
  - Explicit network-only rules for every excluded route.
  - CSP and HTTPS requirements.
- **Explicitly excluded:**
  - Offline itinerary caching and purge (S6-T15).
  - Push notifications.
- **Preserved behaviour:** S4-T01, S4-T02 ownership.
- **Expected deliverables:** manifest, service worker, shell, trip list, tests, manual check list, security-audit record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | The PWA and its service worker are served at `/` with registration scope `/`; because a registration scope cannot exclude sub-paths, the service worker's fetch handling explicitly bypasses every request under `/admin`, `/business` and `/account` (not intercepted, not cached, no offline fallback) | [SPEC][spec] L301, L304, L306; [PWA §4.2](../../architecture/pwa-and-offline-storage.md#42-cache-eligibility-and-exclusions) |
| FR-02 | Only static shell assets and the offline fallback page are cached by this issue | [PWA §4.2](../../architecture/pwa-and-offline-storage.md#42-cache-eligibility-and-exclusions) |
| FR-03 | Authentication routes, conversations and transcripts, privacy exports, every non-GET request and every `/t/{token}` page, including the owner's own shares, are bypassed or network-only: never stored, never answered from cache and never given the offline fallback; responses carrying sensitive fields or tokens are never cached | [SPEC][spec] L304; P-D12 |
| FR-04 | The trip list shows only the current owner's trips (user or visitor) | [SPEC][spec] L303 |
| FR-05 | The PWA ships with a CSP, HTTPS-only operation and manifest icons | [SPEC][spec] L306 |
| FR-06 | Installation requires no trusted-device opt-in | AD41; [SPEC][spec] L13 |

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

- Service worker registered at `/` with an explicit bypass list (path prefixes and non-GET methods) evaluated before any caching rule; owner-scoped trip list query.

### Authorization and ownership

Not applicable.

### Filament resources and UI behaviour

- Shell, trip list and offline fallback (fallback only for shell navigations, never for excluded routes).

### Events and jobs

Not applicable.

### External integrations

Not applicable.

### Cache and consistency

- Cache Storage for shell assets and the fallback page only; S6-T15 adds the owner-isolated itinerary cache.

### Privacy and security

- No personal response cached in this issue.

### Accessibility

- Shell and list accessible; VER-11.

### Localization and formatting

- es, en, fr.

## Ordered implementation tasks

1. Confirm OQ-05f.
2. Implement the manifest and the service worker at `/` with the bypass list (FR-01, FR-05, FR-06).
3. Implement shell caching and the remaining exclusions (FR-02, FR-03).
4. Implement the trip list (FR-04).
5. Add tests and the browser check list; run the security audit last.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The service worker is registered at scope `/`; requests to `/admin`, `/business` and `/account` pages and their Livewire requests are not served by the service worker, nothing from them is stored, and offline they show the browser's network error, not the app's offline fallback | Automated (PHP 8.3, SQLite in-memory): feature test that the manifest and service worker are served at `/` with scope `/`; unit tests of the bypass rules over representative panel, Livewire and asset URLs. Manual (browser), operator, verification environment over HTTPS after cherry-pick: visit each panel online, then go offline and reload; expected: DevTools shows the requests going to the network rather than the service worker, Cache Storage has no entry for them, and offline reloads show the browser error page; evidence: DevTools network export (HAR), Cache Storage listing, screenshots | Test output; operator-recorded HAR, Cache Storage listing and screenshots | FR-01 |
| AC-02 | After visiting the shell, only shell assets and the fallback page are in Cache Storage | Manual (browser), operator, verification environment over HTTPS after cherry-pick: load the shell and the trip list, then list Cache Storage; expected: only shell assets and the fallback page are present; evidence: Cache Storage listing | Operator-recorded Cache Storage listing | FR-02 |
| AC-03 | After visiting login, a conversation, an export, a POST and a `/t/{token}` page (including an own share), none appears in Cache Storage, none is served by the service worker, and offline none shows the offline fallback | Automated (PHP 8.3, SQLite in-memory): unit tests of the bypass rules for authentication, conversation, export, non-GET and `/t/` URLs. Manual (browser), operator, verification environment over HTTPS after cherry-pick: visit each route online and submit one form, then go offline and revisit; expected: no Cache Storage entry, network-only handling in DevTools, browser error offline; evidence: HAR, Cache Storage listing, screenshots | Test output; operator-recorded HAR, Cache Storage listing and screenshots | FR-03 |
| AC-04 | Owner A sees only A's trips; a guest sees only the visitor's trips | Automated (PHP 8.3, SQLite in-memory): feature tests | Test output | FR-04 |
| AC-05 | Responses carry the CSP header; the manifest lists icons | Automated (PHP 8.3, SQLite in-memory): feature tests | Headers; manifest | FR-05 |
| AC-06 | The install prompt appears without any opt-in setting | Manual (browser), operator, verification environment over HTTPS after cherry-pick: open the site in a supporting browser; expected: installation is offered with no opt-in setting; evidence: screenshot | Operator-recorded screenshot | FR-06 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Service-worker route rules |
| Architecture tests | no | No new layer rule |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01, AC-04, AC-05 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | Not applicable |
| Manual PostgreSQL verification (operator, after cherry-pick) | no | Not applicable |
| Manual Redis verification (operator, after cherry-pick) | no | Not applicable |
| Filament / Livewire | no | Not a Filament page |
| Concurrency | no | None |
| External integration fakes | no | None |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | Browser checks of registration scope, bypass handling, Cache Storage and offline behaviour (AC-01…AC-03, AC-06); no PostgreSQL or Redis behaviour |
| Accessibility | yes | VER-11 |
| Dependency acceptance | yes | PWA package if OQ-05f selects one |
| Filament Blueprint | no | Not Filament UI |
| Security audit | yes | High-risk client-side storage boundary; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-05f | B | Ready: S6-T14 | No service worker |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | None |
| Additive changes | Assets and routes |
| Backfills | Not applicable |
| Data integrity | Not applicable |
| Environment and configuration | HTTPS required |
| Cache and configuration refresh | Service-worker versioning for updates |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Old service workers replaced on update |
| Safe rollback boundary | Deploy a self-unregistering service worker |
| Manual operational verification | Operator browser checks |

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
| Architecture references | [pwa-and-offline-storage.md §4.2](../../architecture/pwa-and-offline-storage.md#42-cache-eligibility-and-exclusions) |
| Stage plan | [stage-6-operations-and-pwa.md](../../plans/stage-6-operations-and-pwa.md) |
| Related issues | [S1-T12](../stage-1/S1-T12-locale-resolution.md), [S4-T01](../stage-4/S4-T01-visitor-identity-and-owner-context.md), [S4-T02](../stage-4/S4-T02-trips-days-and-items.md), [S6-T15](S6-T15-offline-trip-caching-and-purge.md), [S7-T03](../stage-7/S7-T03-accessibility-conformance-review.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
