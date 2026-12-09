# S4-T09 — Guest data claim

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S4-T09 |
| Title | Guest data claim |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-4/S4-T09-guest-data-claim.md` |
| Stage or milestone | Stage 4 — [Travel and privacy](../../plans/stage-4-travel-and-privacy.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Account and guest flows only (no new resource); the claim runs inside the existing traveler authentication and registration flows of S1-T06…S1-T09 |
| Affected application areas and layers | `ClaimVisitorData` action; integration hooks in the traveler sign-in and registration flows; row locking; ownership transfer for claimable tables; saved-item deduplication; guest-credential invalidation; idempotent retry recognition; offline-cache purge signal |

## Objective and context

- **Desired outcome:** when a guest authenticates or registers as a traveler (`type=user`) by any traveler method, their unexpired visitor data transfers to the user in one transaction: trips with children, saved items (deduplicated), conversations with messages, and consents, share tokens and privacy requests as OQ-24 and OQ-22 decide. The claim is single use. The same traveler retrying the same claim gets the same success without duplication; any other presentation of the invalidated guest credential transfers and reveals nothing. Admin and business authentication never claim.
- **Relevant existing architecture:** [travelers-trips-and-sharing.md — Guest claims](../../architecture/travelers-trips-and-sharing.md#guest-claims); [§8](../../architecture/travelers-trips-and-sharing.md#8-failure-and-concurrency); [identity-and-authorization.md](../../architecture/identity-and-authorization.md#1-purpose-and-scope).
- **Source authority:** [SPEC][spec] L78, L210, L248, L399; A-07 (guest-claim strengthening); P-D26.
- **Behaviour that must be preserved:** traveler-only claims; owner XOR at every point; S1-T06…S1-T09 authentication works without any claim dependency; only authorized data transfers; no claim journal, visitor field or transfer algorithm preselected (OQ-24b).
- **Applicable approved decisions:** P-D26, A-07, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S4-T01](S4-T01-visitor-identity-and-owner-context.md), [S4-T02](S4-T02-trips-days-and-items.md), [S4-T03](S4-T03-saved-items.md), [S4-T04](S4-T04-trip-sharing.md), [S4-T05](S4-T05-conversations-storage.md), [S4-T06](S4-T06-consent-ledger.md), [S4-T10](S4-T10-privacy-requests-and-export.md), [S1-T06](../stage-1/S1-T06-core-authentication-and-abuse-protection.md), [S1-T07](../stage-1/S1-T07-google-sign-in.md), [S1-T08](../stage-1/S1-T08-passkeys.md), [S1-T09](../stage-1/S1-T09-magic-link-sign-in.md) |
| Own stage entry | STAGE-4-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S4-T11](S4-T11-account-deletion-and-erasure.md), [S5-T01](../stage-5/S5-T01-widgets-and-widget-associations.md), [S6-T15](../stage-6/S6-T15-offline-trip-caching-and-purge.md), [S7-T01](../stage-7/S7-T01-authorization-isolation-verification.md) |
| Direct Class B decisions | OQ-22, OQ-24, OQ-24b |
| Resolution points | OQ-22: "Ready: S4-T10 (first affected)"; OQ-24: "Ready: S4-T09"; OQ-24b: "Ready: S4-T09" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-16 (fail-closed session handling during credential invalidation, where the decided mechanism touches sessions) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S4-T01](S4-T01-visitor-identity-and-owner-context.md), [S4-T02](S4-T02-trips-days-and-items.md), [S4-T03](S4-T03-saved-items.md), [S4-T04](S4-T04-trip-sharing.md), [S4-T05](S4-T05-conversations-storage.md), [S4-T06](S4-T06-consent-ledger.md), [S4-T10](S4-T10-privacy-requests-and-export.md), [S1-T06](../stage-1/S1-T06-core-authentication-and-abuse-protection.md), [S1-T07](../stage-1/S1-T07-google-sign-in.md), [S1-T08](../stage-1/S1-T08-passkeys.md), [S1-T09](../stage-1/S1-T09-magic-link-sign-in.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-22 | No XOR constraint assumed on `privacy_requests` | Claim effect on `privacy_requests` | Decision; claim test for privacy requests | Privacy requests are not transferred until decided |
| OQ-24 | Consent ledger append-only evidence; only authorized data transfers | Claim effects on consents (transfer or re-consent) and on trip share tokens | Decision; claim tests | Consents and share tokens are not transferred until decided |
| OQ-24b | Single use; same traveler's retry succeeds idempotently; replay after invalidation transfers and reveals nothing; no new journal, field or algorithm preselected | How a retry is recognized as the same claim, and how the guest credential is invalidated | Decision; retry and replay tests | No claim journal, visitor field or algorithm chosen |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - `ClaimVisitorData(user, presented guest credential)` invoked after successful traveler authentication or registration only.
  - Verification of the guest credential against `visitors.token_hash` and expiry.
  - Locking of the visitor and its claimable rows before transfer; one transaction transferring `visitor_id` to `user_id` with owner XOR holding throughout.
  - Saved-item deduplication against the user's existing rows.
  - Conversations transfer with linked trips ending same-owner.
  - Consents, share tokens and privacy requests handled exactly as OQ-24 and OQ-22 decide.
  - Single-use marking, guest-credential invalidation and idempotent retry recognition as OQ-24b decides.
  - A post-commit signal for clearing the owner's offline cache (consumed by S6-T15).
- **Explicitly excluded:**
  - New authentication methods or changes to S1-T06…S1-T09 beyond the claim hook.
  - Widget attribution (S5-T01 extends the claim to preserve `widget_id`).
  - Business or admin claims of any kind.
  - Offline cache implementation (S6-T15).
- **Preserved behaviour:** S4-T01…S4-T06 ownership; S4-T10 privacy-request contract.
- **Expected deliverables:** claim action, flow hooks, tests including concurrency and replay, manual check list, security-audit record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | A claim runs only after a successful traveler (`type=user`) authentication or registration, by Google, passkey, magic link or password; admin and business authentication never claim | [SPEC][spec] L78, L210; A-07 |
| FR-02 | The presented guest credential must match `visitors.token_hash` of an unexpired, unclaimed visitor; otherwise nothing transfers | A-07 |
| FR-03 | The visitor and its claimable rows are locked, and every transfer happens in one transaction; on any failure nothing transfers | A-07; [TRV §8](../../architecture/travelers-trips-and-sharing.md#8-failure-and-concurrency) |
| FR-04 | Trips (with destinations, days and items by inheritance) and conversations (with messages) move from `visitor_id` to `user_id` with owner XOR holding at every statement | [SPEC][spec] L399; A-07 |
| FR-05 | Saved items deduplicate against the user's existing rows; a target saved by both ends as one user row | [SPEC][spec] L226; A-07 |
| FR-06 | A conversation's linked trip is same-owner after the claim | [SPEC][spec] L232 |
| FR-07 | Consents, share tokens and privacy requests follow the OQ-24 and OQ-22 decisions exactly; no other table is affected | OQ-24, OQ-22 |
| FR-08 | A visitor can be claimed once; after success the guest credential grants access to none of the transferred records | A-07 |
| FR-09 | The same traveler retrying the same claim receives the same success with no duplicate rows and no second transfer; any other presentation of the invalidated credential transfers nothing and reveals nothing about the claimed records | A-07; OQ-24b |
| FR-10 | Concurrent claims of one visitor result in exactly one transfer | A-07; [TRV §8](../../architecture/travelers-trips-and-sharing.md#8-failure-and-concurrency) |
| FR-11 | After commit, an offline-cache purge signal is emitted for the claiming owner | [pwa-and-offline-storage.md](../../architecture/pwa-and-offline-storage.md#1-purpose-and-scope) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

No new table. Any persistence needed for retry recognition or invalidation exists only if OQ-24b approves it; none is designed here.

### Models and casts

Not applicable.

### Relationships

Not applicable.

### Constraints and indexes

Not applicable.

### Services and actions

- `ClaimVisitorData`: verify, lock (`SELECT … FOR UPDATE` on PostgreSQL), transfer, deduplicate, apply OQ-24/OQ-22 effects, mark single use, commit, then signal.

### Authorization and ownership

- Runs as the authenticated traveler only; never from admin or business guards.

### Filament resources and UI behaviour

No new UI; the flows show their normal success state.

### Events and jobs

No outbox event; the offline-purge signal is client-facing and post-commit.

### External integrations

Not applicable.

### Cache and consistency

- Owner-scoped caches for the visitor are invalidated post-commit; the offline cache purge is S6-T15's.

### Privacy and security

- No claimed record details are revealed to a replaying party; errors are uniform.

### Accessibility

No new UI.

### Localization and formatting

No new strings beyond existing flow messages.

## Ordered implementation tasks

1. Confirm prerequisites and OQ-22, OQ-24, OQ-24b decided.
2. Add the claim hook to each traveler flow and exclude admin and business guards (FR-01).
3. Implement verification, locking and the single transaction (FR-02, FR-03).
4. Implement transfers, deduplication and same-owner checks (FR-04…FR-06).
5. Apply the decided OQ-24 and OQ-22 effects (FR-07).
6. Implement single use, invalidation and retry recognition per OQ-24b (FR-08, FR-09).
7. Add concurrency handling and the post-commit signal (FR-10, FR-11).
8. Add tests and the manual PostgreSQL check list; run the security audit last.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Signing in by each traveler method with a guest cookie triggers the claim; signing in as admin or business with the same cookie transfers nothing | Automated (PHP 8.3, SQLite in-memory): feature tests per method with provider and mail fakes | Test output per method | FR-01 |
| AC-02 | An expired, unknown or already-claimed credential transfers nothing | Automated (PHP 8.3, SQLite in-memory): feature tests | Row ownership unchanged | FR-02 |
| AC-03 | A failure injected after the trips transfer leaves every row owned by the visitor | Automated (PHP 8.3, SQLite in-memory): feature test with injected failure. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run a claim on the verification environment with the documented failure injection after the trips transfer; expected: every row remains owned by the visitor; evidence: before/after ownership query | Row ownership; operator-recorded rows | FR-03 |
| AC-04 | After the claim, the visitor's trips, days, items, conversations and messages belong to the user and every owner-XOR row has exactly one owner | Automated (PHP 8.3, SQLite in-memory): feature test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run a claim with the owner-XOR CHECKs active and query every claimed row; expected: the claim succeeds, every row has exactly one owner and no CHECK violation occurs; evidence: ownership query output | Row state | FR-04 |
| AC-05 | A target saved by both the user and the visitor ends as one user row; other visitor saves transfer | Automated (PHP 8.3, SQLite in-memory): feature test | Row counts | FR-05 |
| AC-06 | A transferred conversation's linked trip is owned by the user | Automated (PHP 8.3, SQLite in-memory): feature test | Row state | FR-06 |
| AC-07 | Consents, share tokens and privacy requests are handled exactly as the OQ-24 and OQ-22 decision records state; no other table changes | Automated (PHP 8.3, SQLite in-memory): feature tests against the decision records | Row diff | FR-07 |
| AC-08 | After the claim, the guest cookie no longer reaches any transferred record | Automated (PHP 8.3, SQLite in-memory): feature test | Responses | FR-08 |
| AC-09 | The same traveler retrying after a simulated timeout gets success with unchanged row counts; another user presenting the old credential gets the uniform failure and no record details | Automated (PHP 8.3, SQLite in-memory): feature tests for retry and replay | Row counts; response bodies | FR-09 |
| AC-10 | Two concurrent claims for one visitor produce one transfer and one idempotent or failed outcome | Automated (PHP 8.3, SQLite in-memory): sequential guard test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: start two claims of one visitor from two sessions with interleaved transactions; expected: exactly one transfers; the other waits and then returns the idempotent or failed outcome with no duplicate rows; evidence: interleaving transcript and final ownership query | Test output; operator-recorded outcome | FR-10 |
| AC-11 | A successful claim emits the purge signal after commit; a rolled-back claim emits none | Automated (PHP 8.3, SQLite in-memory): feature test | Signal assertions | FR-11 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Behaviour is transactional; covered by feature tests |
| Architecture tests | yes | Claim invoked only from traveler flows |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-11 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | Row-locking path (AC-10) |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Rollback, XOR during transfer and concurrent claims (AC-03, AC-04, AC-10) |
| Manual Redis verification (operator, after cherry-pick) | yes | If OQ-24b invalidates through sessions: real session invalidation, including a failed invalidation that still denies access (VER-16) |
| Filament / Livewire | no | No Filament surface |
| Concurrency | yes | Concurrent claims (AC-10). Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | yes | Google provider, passkey ceremony and mail fakes for the flows |
| Authorized sandbox | no | Not applicable |
| Other manual verification | no | No other manual checks |
| Accessibility | no | No new UI |
| Dependency acceptance | no | No new package |
| Filament Blueprint | no | No Filament UI |
| Security audit | yes | High-risk ownership transfer and replay boundary across all traveler authentication flows; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-22 | B | Ready: S4-T10 (first affected) | Privacy requests untouched until decided |
| OQ-24 | B | Ready: S4-T09 | Consents and share tokens untouched until decided |
| OQ-24b | B | Ready: S4-T09 | No journal, field or algorithm chosen |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | None unless OQ-24b approves persistence |
| Additive changes | Hooks in existing flows |
| Backfills | Not applicable |
| Data integrity | Single transaction; XOR throughout |
| Environment and configuration | None |
| Cache and configuration refresh | Owner caches invalidated post-commit |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Offline purge signal only |
| Safe rollback boundary | Disabling the hook leaves guest data with the visitor, which is safe |
| Manual operational verification | Operator runs the PostgreSQL checks of AC-03, AC-04, AC-10 |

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
| Architecture references | [travelers-trips-and-sharing.md — Guest claims](../../architecture/travelers-trips-and-sharing.md#guest-claims) |
| Stage plan | [stage-4-travel-and-privacy.md](../../plans/stage-4-travel-and-privacy.md) |
| Related issues | [S1-T06](../stage-1/S1-T06-core-authentication-and-abuse-protection.md)…[S1-T09](../stage-1/S1-T09-magic-link-sign-in.md), [S4-T01](S4-T01-visitor-identity-and-owner-context.md)…[S4-T06](S4-T06-consent-ledger.md), [S4-T10](S4-T10-privacy-requests-and-export.md), [S5-T01](../stage-5/S5-T01-widgets-and-widget-associations.md) (widget extension), [S6-T15](../stage-6/S6-T15-offline-trip-caching-and-purge.md), [S7-T01](../stage-7/S7-T01-authorization-isolation-verification.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
