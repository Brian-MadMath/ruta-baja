# S3-T09 — Storage staging promotion and CDN purge

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S3-T09 |
| Title | Storage staging promotion and CDN purge |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md` |
| Stage or milestone | Stage 3 — [Moderation and media](../../plans/stage-3-moderation-and-media.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Business (own-media upload and previews become available once this issue's safeguards exist). Admin (staging status in the Media library; authorized per-request viewing of staged media for review). Account: none |
| Affected application areas and layers | Storage configuration (native Bunny adapter with separate public and private zones; local disks mirroring the same boundaries); package acceptance of the Bunny adapter; private-serving endpoint for authorized viewers; the promotion service implementing the decided OQ-14b protocol; compensation and recovery; versioned immutable public paths; post-commit CDN purge consumer of the outbox; orphan identification rules for S6-T04 |

## Objective and context

- **Desired outcome:** media files live in private storage until approval; authorized reviewers can view staged media per request without any long-lived public URL; unapproved objects are unreachable by anyone else, including through a directly obtained URL; promotion to immutable, versioned public keys follows the protocol decided under OQ-14b and satisfies all nine promotion invariants; promotion failures are compensated and recoverable; CDN invalidation runs after commit as an idempotent outbox consumer and never widens reachability; the orphan rules S6-T04 will schedule are defined. The issue provides the safeguards that the publication actions (S3-T04, S3-T05, S3-T06, S3-T13) rely on; it does not itself publish content.
- **Relevant existing architecture:** [media-and-storage.md §5](../../architecture/media-and-storage.md#5-storage-flow-and-publication-boundary) and its [promotion invariants](../../architecture/media-and-storage.md#promotion-invariants), [§5.1 orphan cleanup](../../architecture/media-and-storage.md#51-orphan-cleanup), [§5.2 CDN invalidation](../../architecture/media-and-storage.md#52-cdn-invalidation), [§6 ownership](../../architecture/media-and-storage.md#6-ownership-and-authorization), [§8 failure and concurrency](../../architecture/media-and-storage.md#8-failure-and-concurrency); [moderation-and-publication.md §4.2](../../architecture/moderation-and-publication.md#42-approval-transaction-with-amendment-p-d15), [§7](../../architecture/moderation-and-publication.md#7-failure-and-concurrency-boundaries); [infrastructure-and-integrations.md — transactional outbox](../../architecture/infrastructure-and-integrations.md#transactional-outbox); [queues-scheduler-and-monitoring.md §5](../../operations/queues-scheduler-and-monitoring.md#5-scheduled-responsibilities).
- **Source authority:** [SPEC][spec] L34 and L202 (Bunny native adapter, private staging, promotion to immutable public keys, atomic reference switch, compensation, garbage collection, versioned paths, CDN purge on unpublication, backups private, no traveler data in public paths), L73 (no network I/O inside transactions), L287–288 (Bunny environment variables), L297 (outbox), L358–359 (adapter status T; conditional S3 disk), L397–398.
- **Behaviour that must be preserved:** no network upload, copy or purge inside a domain transaction; old approved media stays available while an edit is pending and after it is rejected; a record never becomes publicly eligible referencing media whose safety guarantees are unmet; immediate database eligibility stays separate from asynchronous CDN invalidation; Bunny is not silently replaced by S3-compatible storage; exactly-once external delivery is not claimed.
- **Applicable approved decisions:** P-D19 (S3-compatible adapter conditional, never a Bunny replacement), P-D23 / A-04 (strict media-publication boundary, nine invariants), P-D15 / A-01 (outbox), P-D22 / A-03 (exposure only once safeguards exist), B1-F05.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T19](../stage-1/S1-T19-transactional-outbox.md), [S3-T08](S3-T08-media-library-and-image-processing.md) |
| Own stage entry | STAGE-3-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S3-T04](S3-T04-business-signup-approval-and-suspension.md), [S3-T05](S3-T05-content-submission-and-first-publication.md), [S3-T10](S3-T10-staged-relations-in-approvals.md), [S3-T13](S3-T13-unpublish-archive-restore-and-slug-redirects.md), [S4-T07](../stage-4/S4-T07-traveler-profiles-and-sensitive-preferences.md), [S4-T10](../stage-4/S4-T10-privacy-requests-and-export.md), [S4-T11](../stage-4/S4-T11-account-deletion-and-erasure.md), [S5-T01](../stage-5/S5-T01-widgets-and-widget-associations.md), [S6-T04](../stage-6/S6-T04-scheduler-and-outbox-operations.md), [S6-T07](../stage-6/S6-T07-backups-and-restore.md) |
| Direct Class B decisions | OQ-14a, OQ-14b, OQ-52 |
| Resolution points | OQ-14a: "Ready: S3-T09; may require a separately approved scope change (no graph edge)". OQ-14b: "Ready: S3-T09 (first affected)". OQ-52: "Ready: S1-T18 where schema-dependent; otherwise S3-T03 (first affected)" — as refined by the gate (P-D43) into independently timed components: the components this issue's implementation requires (component 4, media associations for payload-less `business_signup` and `publish` requests, and component 5, validation and application of approved media references, as applicable) are decided before this issue becomes Ready. This issue does not depend on S3-T03 executing first; the gate can settle those components before their first consumer, and no graph edge is added |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-12 (Bunny adapter: private zone denied, promotion behaviour), VER-01 and VER-02 (adapter acceptance), VER-11 (manual accessibility of the staged-media review and upload surfaces) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks; VER-12 requires an explicitly authorized Bunny **test** zone — no production zone, credential or endpoint is used, and none is assumed to exist |
| Prerequisite changes present in the authorized base | S1-T19 (working outbox and recovery) and S3-T08 (media model, private staging on local disk, processing) accepted and integrated; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-14a | The S3-compatible adapter is not an approved Bunny replacement; a material storage substitution needs separate approval | Bunny private-zone and region availability; whether an additional S3 disk is needed for any purpose | The recorded decision; if a substitution or additional disk is proposed, a separately approved scope change | The Bunny adapter is configured only for an approved zone; no S3 disk is added without approval |
| OQ-14b | Private staging; shared subject/media concurrency protection; atomic approved references; external processing outside DB transactions; compensation; no direct-URL exposure; no eligibility before media safety | The complete promotion protocol relative to the database transaction, the concurrency protection for shared subject and media records, and the compensation and recovery contracts | The recorded protocol, then tests proving each of the nine invariants | No promotion is implemented and the issue cannot become Ready; pre-copying to an unprotected public key is not an acceptable protocol (invariant 2); no lock implementation, persistence structure or storage product is chosen here |
| OQ-52 (refined; components 4 and 5 as applicable) | Payload is update-only; no payload use invented for sign-up or first publication | Component 4: how payload-less `business_signup` and `publish` requests identify the media they review, so promotion promotes exactly those media; component 5: validation and application of approved media references, as this issue's promotion requires | The recorded decision; tests for each request kind | Promotion for payload-less requests is not implemented before the decision; no payload is invented for them |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Acceptance of `platformcommunity/flysystem-bunnycdn` (status T) with VER-12; separate public and private zone configuration; local disks mirroring the same boundaries in development and tests.
  - Moving S3-T08's private staging onto the approved private zone; staged objects never written to the public zone.
  - An authorized per-request private-serving endpoint for reviewers and owners, issuing no long-lived public URL.
  - The promotion service implementing the decided OQ-14b protocol: external copy and verification outside any transaction; atomic switch of approved references inside the approval transaction (called by the action owners); concurrency protection for shared subject and media records; compensation and recovery.
  - Versioned immutable public paths.
  - CDN invalidation as an idempotent post-commit outbox consumer (including unpublication purges).
  - Orphan identification rules (what counts as unreferenced and never removable) that S6-T04 schedules.
  - Enabling the Business own-media upload and preview surfaces prepared by S3-T08, once the safeguards above are in place.
- **Explicitly excluded:**
  - The approval transactions themselves and their publication checks (S3-T04, S3-T05, S3-T06, S3-T13).
  - Staged media membership in update payloads (S3-T10).
  - Scheduling orphan cleanup (S6-T04); backups (S6-T07).
  - Any S3-compatible disk unless approved under OQ-14a.
  - Widget media (S5-T01); avatars beyond the OQ-13 rule applied by S3-T08.
- **Preserved behaviour:** S3-T08 processing and validation; Stage 2 draft-only content.
- **Expected deliverables:** storage configuration, adapter acceptance, private-serving endpoint, promotion service with compensation and recovery, CDN purge consumer, orphan rules, enabled upload surfaces, tests.
- **Authorized documentation changes:** to be fixed by the scope freeze; expected: the recorded OQ-14b protocol and OQ-14a outcome in the media architecture and register entry for the adapter, if authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | The Bunny native adapter is accepted under the acceptance procedure and configured with separate public and private zones for an approved zone and region; local disks mirror the same public/private boundary | [SPEC][spec] L34, L202, L358; OQ-14a; VER-12 |
| FR-02 | No S3-compatible disk is added and Bunny is not replaced unless OQ-14a's separately approved scope change authorizes it | [SPEC][spec] L359; P-D19; OQ-14a |
| FR-03 | Staged and ready (unapproved) objects live only in the private zone; nobody without authorization can read them, including through a directly obtained object or CDN URL | A-04 invariants 1–2; [SPEC][spec] L202 |
| FR-04 | Authorized reviewers and owners can view staged media through a per-request authorized endpoint; no long-lived public URL is issued | [MED §6](../../architecture/media-and-storage.md#6-ownership-and-authorization) |
| FR-05 | Promotion follows the decided OQ-14b protocol; external uploads, copies and verification never run inside a database transaction | OQ-14b; A-04 invariant 3; [SPEC][spec] L73 |
| FR-06 | Approved media references switch atomically inside the approval transaction through a service the action owners call; a partially switched set is impossible | A-04 invariant 4; [SPEC][spec] L202 |
| FR-07 | A promotion failure triggers the decided compensation and recovery; the decision's visibility never exposes unapproved objects; failed work is recoverable after a crash | A-04 invariant 5; OQ-14b |
| FR-08 | Concurrency protection covers the shared subject and shared media records: two approvals referencing the same subject or media cannot both apply conflicting promotions; locking a single approval request is not relied on as that protection | A-04 invariant 9; [MOD §7](../../architecture/moderation-and-publication.md#7-failure-and-concurrency-boundaries) |
| FR-09 | Old approved media remains served while an edit is pending and after it is rejected; replacement media becomes public only through approval | A-04 invariant 7 |
| FR-10 | The promotion service refuses to make references eligible for media whose safety guarantees are unmet (not processed, not metadata-stripped, not decode-validated, not verified, or — for covers — missing localized alt text) | A-04 invariant 8 |
| FR-11 | Public objects use versioned, immutable keys; a new approved version never overwrites an existing public key | [SPEC][spec] L202 |
| FR-12 | CDN invalidation (including purge on unpublication) is an idempotent post-commit outbox consumer reacting only to source-defined events; its lag never makes unapproved content reachable, and eligibility is decided by committed data independently of it | A-04 invariant 6; [MED §5.2](../../architecture/media-and-storage.md#52-cdn-invalidation); [SPEC][spec] L297 |
| FR-13 | Payload-less `business_signup` and `publish` requests identify their reviewed media as decided under OQ-52; no payload is used for them | OQ-52; [SPEC][spec] L170, L190 |
| FR-14 | The orphan rules define unreferenced objects and protect media referenced by live data or required by a pending edit; S6-T04 schedules the cleanup under these rules | [MED §5.1](../../architecture/media-and-storage.md#51-orphan-cleanup); [QSM §5](../../operations/queues-scheduler-and-monitoring.md#5-scheduled-responsibilities) |
| FR-15 | The Business own-media upload and preview surfaces prepared by S3-T08 are enabled only when FR-03 and FR-04 are in place; businesses never choose a disk or path | A-03; [SPEC][spec] L190 |
| FR-16 | No traveler data and no backup is written to a public path | [SPEC][spec] L202 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Created here:** none pre-decided. If the OQ-14b protocol requires additional persistence (for example a promotion record), it is part of that decision and its schema is approved with it; nothing is invented here.
- **Consumed:** `media` and its extension columns (S3-T08), `approval_requests` (S1-T18), `outbox_events` (S1-T19).

### Models and casts

Uses the Media model; `status` transitions `ready` → `published` and `published` → `retired` occur only through the promotion and retirement services under the decided protocol.

### Relationships

Media ↔ subject, approval request (`approval_request_id` use governed by OQ-52).

### Constraints and indexes

Any constraint needed by the decided OQ-14b protocol (for example uniqueness of a public key version) is defined with that decision.

### Services and actions

- **Promotion service:** called by approval actions; actor is the approving admin's workflow; external steps outside transactions; reference switch inside the caller's transaction; concurrency protection per OQ-14b; failure → compensation (FR-05…FR-10).
- **Private serving:** authorizes per request (owner or reviewer with permission); returns content without a durable public URL.
- **CDN purge consumer:** idempotent on outbox `event_id`; retries via the outbox; never rolls back a decision.
- **Orphan rules:** a query contract S6-T04 uses; no deletion job here.

### Authorization and ownership

Private serving uses media policies (owner or authorized reviewer); Business A/B isolation applies to every media endpoint; no disk or path parameter from clients.

### Filament resources and UI behaviour

Business own-media: upload and previews enabled (via private serving). Admin Media library: staging status and authorized previews. Exact component APIs follow the installed Filament version, verified at intake.

### Events and jobs

Consumes the source events relevant to purging (for example `content.unpublished`, `content.updated`); mapping of other changes onto source events is OQ-43 and is not decided here. Promotion and compensation jobs on the `media` queue are idempotent and version-aware.

### External integrations

Bunny storage and CDN through the native adapter; credentials only from environment variables (`BUNNY_STORAGE_ZONE`, `BUNNY_STORAGE_KEY`, `BUNNY_PUBLIC_BASE_URL`); fakes in automated tests; real behaviour only in an explicitly authorized Bunny test zone (VER-12).

### Cache and consistency

Immediate database eligibility; CDN caches are invalidated asynchronously after commit (FR-12); versioned paths bust caches.

### Privacy and security

Direct-URL protection, per-request private serving, no traveler data or backups in public paths, no credentials in logs or outbox payloads.

### Accessibility

Upload and preview surfaces keep labels, keyboard operation, text status for staged/ready/published, and alt-text inputs (VER-11).

### Localization and formatting

Not applicable beyond preserving translated alt text and captions on promoted media.

## Ordered implementation tasks

1. Confirm prerequisites integrated, OQ-14a, OQ-14b and OQ-52 decided, and a Bunny test zone authorized for VER-12.
2. Accept the Bunny adapter and configure public and private zones and mirrored local disks (FR-01, FR-02).
3. Move staging to the private zone and add the authorized private-serving endpoint (FR-03, FR-04).
4. Implement the decided promotion protocol with atomic reference switching, concurrency protection, safety checks and compensation and recovery (FR-05…FR-11, FR-13).
5. Implement the CDN purge outbox consumer (FR-12).
6. Define the orphan rules for S6-T04 (FR-14).
7. Enable the Business upload and preview surfaces (FR-15) and confirm no public path carries traveler data (FR-16).
8. Run focused and broader tests, the authorized VER-12 checks and manual accessibility checks; record evidence.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The adapter passes the acceptance procedure; in the authorized Bunny test zone, an object written to the private zone is denied to an unauthenticated request and an object in the public zone is served | Dependency acceptance; VER-12 checks in the authorized test zone | Resolution and audit output; redacted request/response evidence | FR-01; VER-12 |
| AC-02 | Configuration contains no S3-compatible disk unless an approved OQ-14a scope change is referenced | Configuration review | Disk list; decision reference if any | FR-02 |
| AC-03 | A staged or ready object cannot be fetched without authorization through its storage key, a guessed CDN URL or a URL captured from an authorized preview after it expires | Integration tests (fakes and test zone) | Test output | FR-03, FR-04; A-04 |
| AC-04 | An owner and an authorized reviewer can preview staged media; Business B cannot preview Business A's staged media through guessed IDs, direct routes or Livewire requests | Feature and Filament tests | Test output | FR-04, FR-15 |
| AC-05 | Architecture tests show no storage write, copy or purge call inside a database transaction | Architecture tests | Test output | FR-05 |
| AC-06 | After a successful promotion, approved references change all at once: a read during promotion sees either the old set or the new set, never a mix | Automated (PHP 8.3, SQLite in-memory): sequential guard test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the competing operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the invariant stated in the criterion holds: one operation commits and the other blocks, fails or is rejected as stale, with no partial state; evidence: interleaving transcript and final rows | Test output; operator-recorded interleaving transcript and final rows | FR-06 |
| AC-07 | A forced failure at each external step leaves no unapproved object publicly reachable, leaves the live references unchanged, and is compensated or recovered after a simulated crash | Fault-injection tests with fakes | Test output per step | FR-07 |
| AC-08 | Two approvals referencing the same subject or the same media record, run concurrently, cannot both apply conflicting promotions; the protection holds even though each locks its own request | Automated (PHP 8.3, SQLite in-memory): sequential guard tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the competing operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the invariant stated in the criterion holds: one operation commits and the other blocks, fails or is rejected as stale, with no partial state; evidence: interleaving transcript and final rows | Test output; operator-recorded interleaving transcript and final rows | FR-08; A-04 invariant 9 |
| AC-09 | While an edit with replacement media is pending and after it is rejected, the old approved media is still served and the replacement is not public | Workflow test | Test output | FR-09 |
| AC-10 | Promotion refuses media that is not processed, still carries metadata, failed decode validation, is unverified, or is a cover without localized alt text | Feature tests | Test output per condition | FR-10 |
| AC-11 | Publishing a new version creates a new versioned key and never overwrites an existing public key | Integration test | Key listing | FR-11 |
| AC-12 | After an unpublication commit, the record is ineligible immediately while the purge runs later; a purge failure retries through the outbox, and re-delivery of the same event causes no duplicate effect | Automated (PHP 8.3, SQLite in-memory): outbox consumer tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: seed the listed fixtures on the verification database and run the read or approval the criterion describes; expected: results match the criterion under PostgreSQL query semantics (time zones, JSON, soft-delete scopes, version comparison); evidence: redacted query output. Manual (Redis), operator, isolated verification environment after cherry-pick: run the flow on the verification environment with the Redis queue and a supervised worker; expected: jobs are dispatched only after commit, run on the stated queue, and are retried or recorded as failed as the criterion states; evidence: worker log and queue and failed-job listings | Test output; operator-recorded redacted query output; worker log and queue and failed-job listings | FR-12 |
| AC-13 | For each payload-less request kind, promotion promotes exactly the media the decided OQ-52 mechanism identifies, and no payload is written | Feature tests | Test output | FR-13 |
| AC-14 | The orphan rule returns unreferenced objects and never returns media referenced by live data or required by a pending edit | Feature test with fixtures | Query results | FR-14 |
| AC-15 | No traveler data and no backup object appears under a public path | Storage review and test | Path listing | FR-16 |
| AC-16 | Upload and preview surfaces pass manual keyboard, screen-reader, label and status checks | Manual accessibility verification | Per-surface checklist | FR-15; VER-11 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Safety-precondition checks and versioned key derivation (AC-10, AC-11) |
| Architecture tests | yes | No network I/O inside transactions (AC-05) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Authorization of private serving, safety refusal, payload-less identification, orphan rules (AC-04, AC-10, AC-13, AC-14) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Atomic reference switching, shared-record concurrency and outbox atomicity on real PostgreSQL by the operator (AC-06, AC-08, AC-12) |
| Manual Redis verification (operator, after cherry-pick) | yes | Promotion, compensation and purge jobs and retries on real Redis by the operator (AC-07, AC-12). Automated tests use the in-process drivers, with failing fakes for fail-closed paths |
| Filament / Livewire | yes | Business upload and preview surfaces, Livewire requests (AC-04) |
| Concurrency | yes | Competing approvals on shared subject and media; reads during promotion (AC-06, AC-08). Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | yes | Bunny fakes for fault injection and automated tests (AC-03, AC-07); fakes never prove private-zone behaviour |
| Authorized sandbox | yes | VER-12 private-zone denial and promotion behaviour only in an explicitly authorized Bunny test zone (AC-01, AC-03); if none is authorized, the limitation is reported and needs an operator decision |
| Other manual verification | yes | Accessibility checks (AC-16) and VER-12 observations |
| Accessibility | yes | VER-11 on upload and preview surfaces (AC-16) |
| Dependency acceptance | yes | Bunny adapter (AC-01; VER-01, VER-02) |
| Filament Blueprint | not required | Upload, preview and staging-status surfaces and their actions are substantively changed; if it cannot run, the P-D25 explicitly approved alternative is required before acceptance. Under P-D49 this is not large UI work: the Blueprint guidelines apply during implementation and no separate Blueprint prompt runs |
| Security audit | required | High-risk storage and exposure boundary: audit the private-serving endpoint, Business own-media and Admin Media library surfaces, direct-URL protection, promotion authorization and cross-business media access. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-14a | B | Ready: S3-T09; may require a separately approved scope change (no graph edge) | Bunny only; no silent substitution |
| OQ-14b | B | Ready: S3-T09 (first affected) | Nine invariants tested; no protocol chosen here |
| OQ-52 (refined) | B | Ready: S1-T18 where schema-dependent; otherwise S3-T03 (first affected); refined: each component before its actual first affected implementation — components 4 and 5, as this issue requires them, before this issue's Ready | Settled by the gate before its first consumer without waiting for S3-T03; no payload invented; no graph change |
| OQ-43 (related; not a direct blocker here) | B | Lifecycle: Ready: S1-T19. Each mapping: Ready of its producer or consumer | Consumes only source event names; no new mapping decided here |
| RISK-04 | — | — | Idempotent purge consumer; at-least-once delivery |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; this specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Only if the OQ-14b decision adds persistence: its migration precedes the promotion code |
| Additive changes | Storage configuration and code; any approved additive schema |
| Backfills | Not applicable unless intake finds staged media created before this issue (S3-T08 keeps upload disabled). Any such media needs an approved, non-destructive move, verified before local copies are removed by an approved procedure |
| Data integrity | References switch only atomically; no partially promoted set |
| Environment and configuration | Bunny variables set per environment from the secret store; never committed; zones per environment, never shared with production during testing |
| Cache and configuration refresh | Configuration cache refreshed after disk changes |
| Workers and scheduler | `media` workers and outbox processing restarted; orphan cleanup scheduling belongs to S6-T04 |
| External side-effect recovery | Promotion compensation and recovery per OQ-14b; purge retries through the outbox |
| Safe rollback boundary | Disabling uploads and promotion keeps media private; reverting after public keys exist must not delete public objects referenced by live data |
| Manual operational verification | In the authorized environment, confirm private-zone denial, a promotion and an unpublication purge |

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
| AC-12 | Method stated in AC-12 | Not run | — | — | Not yet implemented | Not applicable |
| AC-13 | Method stated in AC-13 | Not run | — | — | Not yet implemented | Not applicable |
| AC-14 | Method stated in AC-14 | Not run | — | — | Not yet implemented | Not applicable |
| AC-15 | Method stated in AC-15 | Not run | — | — | Not yet implemented | Not applicable |
| AC-16 | Method stated in AC-16 | Not run | — | — | Not yet implemented | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [media-and-storage.md](../../architecture/media-and-storage.md); [moderation-and-publication.md](../../architecture/moderation-and-publication.md); [infrastructure-and-integrations.md](../../architecture/infrastructure-and-integrations.md) |
| Stage plan | [stage-3-moderation-and-media.md](../../plans/stage-3-moderation-and-media.md) |
| Related issues | Prerequisites [S1-T19](../stage-1/S1-T19-transactional-outbox.md) and [S3-T08](S3-T08-media-library-and-image-processing.md); consumers [S3-T04](S3-T04-business-signup-approval-and-suspension.md), [S3-T05](S3-T05-content-submission-and-first-publication.md), [S3-T06](S3-T06-published-content-updates-and-instant-edits.md), [S3-T10](S3-T10-staged-relations-in-approvals.md), [S3-T13](S3-T13-unpublish-archive-restore-and-slug-redirects.md); [S6-T04](../stage-6/S6-T04-scheduler-and-outbox-operations.md) (orphan cleanup scheduling), [S6-T07](../stage-6/S6-T07-backups-and-restore.md) (backups) |
| Related specifications | [`docs/issues/stage-3/S3-T08-media-library-and-image-processing.md`](S3-T08-media-library-and-image-processing.md); [`docs/issues/stage-6/S6-T04-scheduler-and-outbox-operations.md`](../stage-6/S6-T04-scheduler-and-outbox-operations.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | [media-and-storage.md](../../architecture/media-and-storage.md) for the recorded OQ-14b protocol, if the scope freeze authorizes it |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
