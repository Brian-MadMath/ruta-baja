# S6-T15 — Offline trip caching and purge

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S6-T15 |
| Title | Offline trip caching and purge |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-6/S6-T15-offline-trip-caching-and-purge.md` |
| Stage or milestone | Stage 6 — [Operations and PWA](../../plans/stage-6-operations-and-pwa.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | PWA (owner's minimal offline itinerary view; local "clear offline data" action) |
| Affected application areas and layers | Owner-isolated minimal itinerary cache on the owner's device; purge on logout, owner switch, account deletion, guest claim, TTL expiry, local clear and, for server-side deletion, denial and cleanup when the application next executes with a connection (OQ-48); stale-snapshot labelling and eligibility refresh on reconnection |

## Objective and context

- **Desired outcome:** when the current owner has at least one trip, their minimal itinerary view is available offline on their device, partitioned by owner and without private notes, sensitive fields or tokens. The cache is purged on logout, owner switch, deletion, claim and local clear when they occur in the application; an entry past its TTL is never displayed and is deleted at the next application execution; data of an owner deleted while the device was offline is purged at the next execution with a connection. Physical deletion on a device that stays offline, or where the application does not run, is not claimed. Share pages are never cached.
- **Relevant existing architecture:** [pwa-and-offline-storage.md §4.3](../../architecture/pwa-and-offline-storage.md#43-owner-isolation), [§4.4](../../architecture/pwa-and-offline-storage.md#44-purge-triggers), [§4.5](../../architecture/pwa-and-offline-storage.md#45-disconnected-device-limitation), [§4.6](../../architecture/pwa-and-offline-storage.md#46-share-revocation); [backup-restore-and-data-lifecycle.md §7](../../operations/backup-restore-and-data-lifecycle.md#7-timing-of-lifecycle-effects-and-offline-devices).
- **Source authority:** [SPEC][spec] L303–305 (offline itinerary, purge triggers), L258; P-D12; AD41.
- **Behaviour that must be preserved:** share pages never cached; disconnected devices are not claimed to be erased remotely, and a TTL is not claimed to delete data while the application is not running; cached view is a stale snapshot, never a statement of eligibility.
- **Applicable approved decisions:** P-D12, AD41, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S4-T04](../stage-4/S4-T04-trip-sharing.md), [S4-T09](../stage-4/S4-T09-guest-data-claim.md), [S4-T11](../stage-4/S4-T11-account-deletion-and-erasure.md), [S6-T14](S6-T14-pwa-shell-and-trip-list.md) |
| Own stage entry | STAGE-6-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S6-T16](S6-T16-deployment-and-recovery-rehearsal.md), [S7-T02](../stage-7/S7-T02-privacy-and-data-exposure-verification.md) |
| Direct Class B decisions | OQ-48 |
| Resolution points | OQ-48: "Ready: S6-T15" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-11 |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S4-T04](../stage-4/S4-T04-trip-sharing.md), [S4-T09](../stage-4/S4-T09-guest-data-claim.md), [S4-T11](../stage-4/S4-T11-account-deletion-and-erasure.md), [S6-T14](S6-T14-pwa-shell-and-trip-list.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-48 | Purge on logout, owner switch, deletion and claim; TTL; server-side deletion applied when the application next executes with a connection (SPEC "next connection") | Purge and expiry mechanism, including TTL and the deletion check run when the application executes with a connection | Decision; purge tests | No itinerary cached |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Minimal itinerary payload: trips, days, items with published catalog details; no private notes, sensitive fields or tokens.
  - Owner-partitioned storage and owner-switch handling.
  - Purges for every trigger, including the S4-T09 claim signal and S4-T11 deletion.
  - TTL per OQ-48; a check, when the application executes with a connection, that denies and then removes deleted owners' data.
  - Stale-snapshot label and eligibility refresh on reconnection.
- **Explicitly excluded:**
  - Caching share pages or any excluded route.
  - Remote wipe of disconnected devices.
- **Preserved behaviour:** S6-T14 exclusions; S4-T04 share semantics.
- **Expected deliverables:** cache module, purge handlers, tests, manual check list, security-audit record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | With at least one trip, the owner's minimal itinerary view is cached; with none, nothing beyond the shell | [SPEC][spec] L303 |
| FR-02 | The cached payload excludes private notes, sensitive preferences and every token | [PWA §4.2](../../architecture/pwa-and-offline-storage.md#42-cache-eligibility-and-exclusions) |
| FR-03 | Cache data is partitioned by owner; a different owner on the same device never reads it | [PWA §4.3](../../architecture/pwa-and-offline-storage.md#43-owner-isolation) |
| FR-04 | Logout, owner switch, guest claim, account deletion and the local clear action each purge the owner's cache when they occur in the application; an entry past its TTL is never displayed and is deleted during the next application execution | [SPEC][spec] L305; OQ-48; [PWA §4.4](../../architecture/pwa-and-offline-storage.md#44-purge-triggers) |
| FR-05 | After server-side deletion while the device was offline: online access stays refused on the server at once; when the application next executes with a connection and learns of the deletion, it stops displaying the deleted owner's itinerary immediately and physically removes that data during the same execution's cleanup. A network connection alone is not assumed to run application code, no background execution is required, and no deletion is claimed for a device that stays offline or never runs the application again | [SPEC][spec] L305; [PWA §4.4](../../architecture/pwa-and-offline-storage.md#44-purge-triggers), [§4.5](../../architecture/pwa-and-offline-storage.md#45-disconnected-device-limitation) |
| FR-06 | No `/t/{token}` page is ever stored, including the owner's own shares | P-D12 |
| FR-07 | The offline view is labelled as a snapshot; on reconnection it refreshes with eligibility rechecked | [PWA §4.5](../../architecture/pwa-and-offline-storage.md#45-disconnected-device-limitation) |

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

- Client cache module; server endpoint for minimal itinerary and owner-status check.

### Authorization and ownership

Not applicable.

### Filament resources and UI behaviour

- Offline view; snapshot label; clear action.

### Events and jobs

Not applicable.

### External integrations

Not applicable.

### Cache and consistency

- Device storage per OQ-48.

### Privacy and security

- Minimal payload only.

### Accessibility

- Offline view and clear action accessible; VER-11.

### Localization and formatting

- Labels translated.

## Ordered implementation tasks

1. Confirm OQ-48.
2. Implement the minimal payload endpoint (FR-01, FR-02).
3. Implement owner partitioning (FR-03).
4. Implement purge triggers and the denial-then-cleanup check run when the application executes with a connection (FR-04, FR-05).
5. Verify share exclusion (FR-06).
6. Implement snapshot labelling and refresh (FR-07).
7. Add tests and manual checks; run the security audit last.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | An owner with one trip has the itinerary offline; an owner with none has only the shell | Manual (browser), operator, verification environment over HTTPS after cherry-pick: sign in as an owner with one trip, load the itinerary, go offline and reload; repeat with an owner with no trips; expected: the first sees the itinerary offline; the second sees only the shell; evidence: Cache Storage listings and screenshots. Automated (PHP 8.3, SQLite in-memory): endpoint tests | Operator record; test output | FR-01 |
| AC-02 | The minimal payload contains no private-note, sensitive or token sentinel | Automated (PHP 8.3, SQLite in-memory): endpoint test | Payload assertions | FR-02 |
| AC-03 | After owner switch on one browser, owner B cannot read owner A's cached itinerary | Manual (browser), operator, verification environment over HTTPS after cherry-pick: cache owner A's itinerary, sign out, sign in as owner B and go offline; expected: B cannot read A's itinerary and A's cache partition is gone; evidence: Cache Storage listings and screenshots | Operator record | FR-03 |
| AC-04 | Each in-application trigger (logout, switch, claim, deletion, clear) leaves no cached itinerary for the owner; with the verification build's shortened TTL, reopening the application after expiry shows no itinerary and leaves none in storage | Automated (PHP 8.3, SQLite in-memory): unit tests of the purge module, including expiry evaluation on read. Manual (browser), operator, verification environment over HTTPS after cherry-pick: trigger each purge in turn, then let the shortened TTL pass with the application closed and reopen it offline; expected: no cached itinerary after each trigger; after expiry, nothing is displayed and the entry is gone after that execution; evidence: Cache Storage listing per trigger and before and after the reopen | Operator record; test output | FR-04 |
| AC-05 | For a device offline during account deletion, access denial and physical deletion are verified separately: online requests for the deleted owner are refused at once; when the application is next opened with a connection it does not display the deleted owner's itinerary; after that execution completes, device storage holds none of that owner's itinerary data. The record states that reconnection without the application executing is not claimed to delete anything | Automated (PHP 8.3, SQLite in-memory): endpoint tests that a deleted owner's itinerary requests are refused, and unit tests of the purge module that a deletion signal hides the entries before removing them. Manual (browser), operator, verification environment over HTTPS after cherry-pick: keep a device offline while the account is deleted, reconnect, then open the application; expected: the itinerary is not displayed, and after the execution completes Cache Storage holds none of it; evidence: screenshot after opening, and Cache Storage listings before and after | Test output; operator record | FR-05 |
| AC-06 | After viewing an own share page, Cache Storage holds no `/t/` entry | Manual (browser), operator, verification environment over HTTPS after cherry-pick: view an own share page and list Cache Storage; expected: no `/t/` entry exists; evidence: Cache Storage listing | Operator-recorded cache listing | FR-06 |
| AC-07 | The offline view shows the snapshot label; after reconnection an unpublished item is no longer shown as available | Manual (browser), operator, verification environment over HTTPS after cherry-pick: view the itinerary offline, unpublish one item, then reconnect; expected: the offline view shows the snapshot label; after reconnection the item is no longer shown as available; evidence: screenshots. Automated (PHP 8.3, SQLite in-memory): endpoint eligibility test | Operator record; test output | FR-07 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Purge module |
| Architecture tests | no | No new layer rule |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Endpoint tests (AC-01, AC-02, AC-07) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | Not applicable |
| Manual PostgreSQL verification (operator, after cherry-pick) | no | Not applicable |
| Manual Redis verification (operator, after cherry-pick) | no | Not applicable |
| Filament / Livewire | no | Not Filament |
| Concurrency | no | Client-side |
| External integration fakes | no | None |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | Real-browser offline tests (AC-01, AC-03…AC-07) |
| Accessibility | yes | VER-11 |
| Dependency acceptance | no | No new package beyond S6-T14 |
| Filament Blueprint | no | Not Filament UI |
| Security audit | yes | High-risk on-device personal data and purge boundary; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-48 | B | Ready: S6-T15 | Nothing cached |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | None |
| Additive changes | Client module and endpoint |
| Backfills | Not applicable |
| Data integrity | Not applicable |
| Environment and configuration | HTTPS |
| Cache and configuration refresh | Device storage |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Devices keep snapshots until the application next runs (with a connection, for server-side deletion); an expired snapshot is never displayed |
| Safe rollback boundary | A service-worker update that purges all itinerary data |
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
| AC-07 | Method stated in AC-07 | Not run | — | — | Not yet implemented | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [pwa-and-offline-storage.md §4.4](../../architecture/pwa-and-offline-storage.md#44-purge-triggers) |
| Stage plan | [stage-6-operations-and-pwa.md](../../plans/stage-6-operations-and-pwa.md) |
| Related issues | [S4-T04](../stage-4/S4-T04-trip-sharing.md), [S4-T09](../stage-4/S4-T09-guest-data-claim.md), [S4-T11](../stage-4/S4-T11-account-deletion-and-erasure.md), [S6-T14](S6-T14-pwa-shell-and-trip-list.md), [S7-T02](../stage-7/S7-T02-privacy-and-data-exposure-verification.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
