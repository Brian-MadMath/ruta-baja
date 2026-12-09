# S3-T13 — Unpublish archive restore and slug redirects

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S3-T13 |
| Title | Unpublish archive restore and slug redirects |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-3/S3-T13-unpublish-archive-restore-and-slug-redirects.md` |
| Stage or milestone | Stage 3 — [Moderation and media](../../plans/stage-3-moderation-and-media.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (unpublish, restore, republication review and redirect management on Places, Experiences, Events, Offers and the Approvals resource) and Business (archive of own published content where the policy allows, per the [FIL §9.2](../../architecture/filament-panels-and-resources.md#92-business-panel) "archive per S3-T13" rows). Account and PWA: none |
| Affected application areas and layers | Catalog state transitions `published → archived` and controlled republication; soft-delete and restore handling for archived catalog records; the unpublish and redirect actions and the restore/republication workflow decided under OQ-61; outbox and activity writes; post-commit CDN purge and cache invalidation consumers' inputs; the redirect mechanism decided under OQ-10; UI integration through the S3-T11 action slot |

## Objective and context

- **Desired outcome:** an authorized actor can unpublish a published catalog record so that it stops being publicly eligible **immediately** at read time, with `content.unpublished` and the activity entry committed atomically and CDN purge and cache invalidation following after commit with recovery. Archived records are soft-deleted and restorable within the retention window, subject to integrity holds. Restoration alone never grants renewed public eligibility, which always passes through a validated approval action with the publication prerequisites; how restoration and republication are carried out (the action sequence and their relation to approval requests) is unresolved under OQ-61. Slugs stay stable after publication, and admins can create redirects through the mechanism decided under OQ-10.
- **Relevant existing architecture:** [moderation-and-publication.md §5.6](../../architecture/moderation-and-publication.md#56-unpublish-archive-restore-slug-redirects), [catalog content lifecycle](../../architecture/moderation-and-publication.md#catalog-content-lifecycle), [PublishedCatalog eligibility](../../architecture/moderation-and-publication.md#publishedcatalog-eligibility), [§4.3](../../architecture/moderation-and-publication.md#43-moderation-concurrency-and-instant-edits), [§4.6](../../architecture/moderation-and-publication.md#46-activity-audit-and-outbox), [§7](../../architecture/moderation-and-publication.md#7-failure-and-concurrency-boundaries); [catalog-and-taxonomy.md §4.12](../../architecture/catalog-and-taxonomy.md#412-slugs); [media-and-storage.md §5.2](../../architecture/media-and-storage.md#52-cdn-invalidation) and [promotion invariants](../../architecture/media-and-storage.md#promotion-invariants); [backup-restore-and-data-lifecycle.md §4](../../operations/backup-restore-and-data-lifecycle.md#4-data-lifecycle-matrix); [privacy-and-security.md §7](../../architecture/privacy-and-security.md#7-retention).
- **Source authority:** [SPEC][spec] L140 (shared columns, soft delete, slugs stable after publication unless an admin creates a redirect), L168 (published content can be archived and republished under control), L184 (eligibility; suspension hides content immediately), L202 (unpublishing purges the CDN; versioned paths), L206 (restores happen only through a validated approval action), L254 (archived catalog: soft delete and restore; trash purged after 180 days subject to integrity holds), L297 (event names), L398 (no leakage; stale jobs).
- **Behaviour that must be preserved:** eligibility is decided by committed data at read time and never extended by caches or asynchronous invalidation; network I/O never occurs inside the domain transaction; `content_version` behaviour follows the approved OQ-56 decision from S2-T06; no direct state editing; no self-review; only the five source event names; no exactly-once external delivery claim.
- **Applicable approved decisions:** A-01 and P-D15 (outbox atomicity), P-D20 (outbox foundation in S1-T19), A-03 (actions integrated by their owning issue), A-04 (no direct-URL exposure), B1-F01, B1-F08.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S3-T05](S3-T05-content-submission-and-first-publication.md), [S3-T06](S3-T06-published-content-updates-and-instant-edits.md), [S3-T09](S3-T09-storage-staging-promotion-and-cdn-purge.md), [S3-T11](S3-T11-moderation-review-interfaces.md) |
| Own stage entry | STAGE-3-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S4-T12](../stage-4/S4-T12-retention-policy-and-purge-jobs.md), [S5-T05](../stage-5/S5-T05-dual-provider-embeddings.md) |
| Direct Class B decisions | OQ-10, OQ-14b, OQ-25b, OQ-43, OQ-20b, OQ-61, OQ-56 (the S2-T06 decision, consumed without reopening) |
| Resolution points | OQ-10: "Ready: S3-T13". OQ-14b: "Ready: S3-T09 (first affected)". OQ-25b: "Before the affected eligibility or caching contract is implemented: Ready: S3-T07 (first affected); S7 issues verify". OQ-43: "Lifecycle: Ready: S1-T19. Each mapping: Ready of its producer or consumer" (here the unpublish, archive, restore and republication mappings, at this issue's Ready). OQ-20b: "Ready: S3-T13 (first affected)". OQ-61: before S3-T03's affected lifecycle and handler decisions and before S3-T13 implementation. OQ-56: "Before the first affected issue establishes versioning behaviour: Ready: S2-T06" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-11 (manual accessibility of the actions and redirect management); VER-12 consumed from S3-T09 for purge behaviour on the real adapter |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks; storage fakes, and an authorized storage test zone only if explicitly authorized; Blueprint planning available or an explicitly approved alternative (P-D25, OQ-04) |
| Prerequisite changes present in the authorized base | S3-T05 ([`docs/issues/stage-3/S3-T05-content-submission-and-first-publication.md`](S3-T05-content-submission-and-first-publication.md)), S3-T06 ([`docs/issues/stage-3/S3-T06-published-content-updates-and-instant-edits.md`](S3-T06-published-content-updates-and-instant-edits.md)), S3-T09 ([`docs/issues/stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md`](S3-T09-storage-staging-promotion-and-cdn-purge.md)) and S3-T11 ([`docs/issues/stage-3/S3-T11-moderation-review-interfaces.md`](S3-T11-moderation-review-interfaces.md)) accepted and integrated in the authorized base; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-10 | Slugs stable after publication; no redirect table approved | The redirect mechanism (persistence, scope, resolution order, loop prevention) | Decision reference; tests of redirect resolution under the decided mechanism | No redirect table or route is created; slugs never change automatically |
| OQ-14b | Private staging; atomic approved references; external processing outside DB transactions; compensation; no direct-URL exposure; no eligibility before media safety | How unpublished, archived and restored records' media are handled under the approved promotion protocol, including republication media checks | Decision reference (made at S3-T09); tests that unpublish never leaves media reachable beyond the decided protocol and that republication re-checks media safety | No media path is changed beyond what the decided protocol and S3-T09 provide |
| OQ-25b | Stale cached results never bypass suspension, unpublication or access restrictions | The eligibility-safe caching rule as it applies to unpublication | Decision reference (made at S3-T07); tests that a cached read cannot return unpublished content | No response cache is enabled on affected reads by this issue |
| OQ-43 | Only the five source event names; never silently discarded; at-least-once | Mapping of archive, restore and republication onto source events (unpublish already maps to `content.unpublished`) | Decision reference; tests of the decided events written atomically | No event invented for restore or republication; until decided the issue cannot become Ready |
| OQ-20b | Archived trash purged after 180 days subject to holds; a held record is protected against purge (L254) | What an integrity or legal hold is, how it is recorded, and any broader effect beyond purge protection (for example on soft deletion, restore or other transitions) | Decision reference; tests that a held record is not purgeable and that any broader restriction the decision adopts is enforced in this issue's paths | No hold representation is invented; no broader restriction is assumed; purge itself is S4-T12's and no permanent deletion path exists here |
| OQ-61 | Restoration happens only through a validated approval action (L206); republication is controlled (L168); the three request kinds `business_signup`, `publish`, `update` (L170) are preserved; self-review is prohibited; restoration alone never grants eligibility | Whether republication reuses `publish` (leading candidate only); how the restore action relates to an approval request; the action sequence; state and authorization guards; rejection semantics for previously published archived content; concurrency and open-request handling; applicable request and payload constraints | Decision reference; tests of the decided sequence, guards, rejection and concurrency behaviour | No restore or republication action, handler, request use or new kind is implemented before the decision; first-publication rejection semantics are not assumed for archived content; a decision needing a schema amendment is assessed before the affected schema owner (including S1-T18) |
| OQ-56 (consumed) | Stale versions rejected; newer edits never silently overwritten | The approved `content_version` behaviour for archive, restore and republication | Decision reference from S2-T06; tests that republication based on a stale version fails | Not reopened; no extra version field |

**OQ-61 boundary.** The restore and republication workflow is unresolved under OQ-61 (added by P-D43). This specification preserves the approved invariants only: the archive and soft-delete contract ([MOD §5.6](../../architecture/moderation-and-publication.md#56-unpublish-archive-restore-slug-redirects): archived catalog is soft-deleted and restorable), validated approval for restoration, controlled renewed eligibility, immediate eligibility restrictions, media safety and the activity and outbox contracts. It does not select separate restore and republication actions, reuse of `publish`, a fourth request kind or an additional approval mechanism.

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - **Unpublish:** `published → archived` through an authorized action, writing activity and `content.unpublished` in the same transaction, making the record ineligible immediately at read time; post-commit CDN purge and cache invalidation via outbox consumers with retry and recovery.
  - **Archive and soft delete** of archived catalog records as SPEC L140, L254 and MOD §5.6 define (archived catalog is soft-deleted and restorable); the exact transition sequence is part of the OQ-61 decision.
  - **Restoration and controlled republication** of archived content through the workflow decided under OQ-61: restoration only through a validated approval action, restoration alone never grants public eligibility, and renewed eligibility re-checks every publication prerequisite of S3-T05 (Spanish translation, media safety, cover alt text, accessibility, terms, reference eligibility) and the OQ-56 version rule.
  - **Slug redirects** created by admins under the OQ-10 mechanism; slug stability enforcement after publication.
  - Integrity holds: no path owned here purges a held record (L254); any broader hold restriction is enforced only as the OQ-20b decision defines.
  - UI integration of these actions through the S3-T11 action slot and on the catalog resources.
- **Explicitly excluded:**
  - The scheduled 180-day trash purge (S4-T12).
  - Business suspension and its eligibility effect (S3-T04).
  - First publication and update workflows (S3-T05, S3-T06); media promotion protocol (S3-T09).
  - Any universal restore, undelete or republish shortcut; any direct state edit; any bulk unpublish or bulk restore unless approved with per-record authorization.
  - Account closure or business deletion workflows (OQ-21).
- **Preserved behaviour:** live records not being unpublished are unaffected; rejection semantics by kind stay S3-T03…S3-T06's; old approved media rules from the promotion invariants.
- **Expected deliverables:** actions and their policies, transition classes, redirect mechanism per OQ-10, outbox and activity integration, UI integration, tests, Blueprint record and security-audit findings.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. Expected: none to architecture beyond recording the OQ-10, OQ-20b and OQ-43 decisions where the gate directs.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Unpublishing a published record moves it to `archived` through an authorized action that locks the subject, checks permission and ownership, and never edits state directly | [SPEC][spec] L168, L176; [MOD §5.6](../../architecture/moderation-and-publication.md#56-unpublish-archive-restore-slug-redirects) |
| FR-02 | From the moment the unpublish transaction commits, every `PublishedCatalog` read excludes the record under the S3-T07/OQ-25b eligibility contract; real response and query caches honour that contract from S6-T02, which verifies their invalidation | [SPEC][spec] L184, L398; OQ-25b |
| FR-03 | The unpublish transaction writes the activity entry and the `content.unpublished` outbox event atomically with the state change; a rolled-back unpublish leaves neither | [SPEC][spec] L297; P-D15; [MOD §4.6](../../architecture/moderation-and-publication.md#46-activity-audit-and-outbox) |
| FR-04 | CDN purge and cache invalidation for an unpublished record run after commit through outbox consumers, are idempotent, retry on failure and never roll back or delay the eligibility change; no network call occurs inside the transaction | [SPEC][spec] L73, L202; [MED §5.2](../../architecture/media-and-storage.md#52-cdn-invalidation) |
| FR-05 | Archived catalog records are soft-deleted and restorable as SPEC and MOD §5.6 define, with the exact transition sequence set by the OQ-61 decision; soft-deleted records are never publicly eligible | [SPEC][spec] L140, L254 |
| FR-06 | Restoring a soft-deleted archived record happens only through a validated approval action, implemented as the OQ-61 decision defines, with no self-review; restoration alone never grants public eligibility | [SPEC][spec] L176, L206 |
| FR-07 | Renewed public eligibility of archived content is granted only by a validated approval action, implemented as the OQ-61 decision defines, that re-checks all publication prerequisites, applies the OQ-56 version rule and writes the outbox event OQ-43 decides; its rejection semantics follow OQ-61, not first-publication rejection by assumption | [SPEC][spec] L168, L181, L206; OQ-56; OQ-43 |
| FR-08 | No action, bulk action, console command or direct update offers a universal restore or republish path that bypasses FR-06 and FR-07, and no fourth request kind or additional approval mechanism is introduced | [SPEC][spec] L176, L206 |
| FR-09 | A published slug does not change automatically; an admin can create a redirect only through the OQ-10 mechanism, and the redirect never exposes a non-eligible record | [SPEC][spec] L140; [CAT §4.12](../../architecture/catalog-and-taxonomy.md#412-slugs); OQ-10 |
| FR-10 | A record under an integrity or legal hold, as defined by the OQ-20b decision, is not purged by any path this issue owns (L254); any broader restriction (for example on soft deletion or other transitions) is enforced only as the OQ-20b decision defines; this issue introduces no permanent deletion, and the scheduled purge remains S4-T12's | [SPEC][spec] L254; OQ-20b |
| FR-11 | Media handling on unpublish and republication follows the approved OQ-14b protocol: unpublished media is not reachable beyond what that protocol and CDN purge allow, and republication cannot grant eligibility while media-safety guarantees are unmet | [SPEC][spec] L202; [MED promotion invariants](../../architecture/media-and-storage.md#promotion-invariants); OQ-14b |
| FR-12 | Business users act only on their own records as the policy permits; posted IDs never select another business's record; admins act by permission | [SPEC][spec] L77, L397 |
| FR-13 | The actions are attached through the S3-T11 action slot and the catalog resources only once their services exist, are re-authorized server-side and meet the WCAG 2.2 AA target checks | A-03; [SPEC][spec] L312; VER-11 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Consumed:** `places`, `experiences`, `events`, `offers` with their shared columns (`state`, `published_at`, `content_version`, `slug`, `deleted_at`) from S2-T06…S2-T11; `approval_requests` (S1-T18, S3-T03); `outbox_events` (S1-T19); activity log (S1-T14).
- **Created here:** only what the OQ-10 decision requires for redirects and what the OQ-20b decision requires for holds; the dictionary currently defines neither ([data-model.md §8](../../architecture/data-model.md#8-explicit-exclusions) lists the redirect table as unresolved). Any such migration is additive and recorded in the dictionary through the scope freeze.
- No change to slug uniqueness or `content_version` columns.

### Models and casts

Spatie state transitions `published → archived` and the republication and restoration transitions the OQ-61 decision defines, as transition classes; soft-delete handling on the four catalog models; no new state value.

### Relationships

Redirect relations as the OQ-10 decision defines; any relation between restoration or republication and `approval_requests` as the OQ-61 decision defines, within the existing three request kinds.

### Constraints and indexes

Slug uniqueness preserved; redirect integrity (no redirect to itself, no loop) as the OQ-10 mechanism requires; hold enforcement as OQ-20b defines.

### Services and actions

- **UnpublishContent** — actor: admin by permission, or the owning business where the policy allows; locks subject; checks state `published`; writes state, activity and `content.unpublished` in one transaction; post-commit purge via outbox consumers.
- **Archive and soft-delete handling** — per the OQ-61 sequence; never purges a held record; broader hold restrictions only as OQ-20b decides.
- **Restoration and republication** — implemented as the OQ-61 decision defines (names, number of actions and request use not chosen here): validated approval, no self-review, S3-T05's prerequisite checks and the OQ-56 version rule for renewed eligibility, media references switched only per OQ-14b, events as OQ-43 decides; restoration alone grants no eligibility.
- **CreateSlugRedirect** — actor: admin; per OQ-10.
- Failure handling: any validation or lock failure aborts the transaction with no partial state; post-commit failures retry and are visible through outbox status.

### Authorization and ownership

Canonical catalog policies extended with unpublish, restore, republish and redirect abilities and stable permission keys; `BusinessContext` scoping for business actors; no self-review on republication; direct routes and Livewire calls re-authorized.

### Filament resources and UI behaviour

Actions on the Admin and Business catalog resources ([FIL §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel), [§9.2](../../architecture/filament-panels-and-resources.md#92-business-panel)) and on the S3-T11 Approvals resource via its action slot; confirmation dialogs stating the eligibility effect; redirect management page or relation as the OQ-10 mechanism implies; text state badges. Component APIs verified at intake.

### Events and jobs

`content.unpublished` on unpublish (source-defined). Events for archive, restore and republication only as OQ-43 decides, using the five source names. Purge and invalidation consumers are version-aware and idempotent; a stale purge job cannot re-expose or overwrite a newer state.

### External integrations

Bunny CDN purge through S3-T09's consumer; fakes in tests; real adapter behaviour proven by VER-12 at S3-T09 or an explicitly authorized storage test zone.

### Cache and consistency

Eligibility is decided at read time from committed data; caches follow OQ-25b and never extend visibility after unpublication; CDN invalidation may lag without widening reachability.

### Privacy and security

Unpublished and archived content and its media never remain publicly reachable beyond the decided protocol; holds protect integrity; redirects cannot be used to reach non-eligible records; activity entries carry no personal data beyond actor references.

### Accessibility

VER-11: keyboard-operable actions and confirmation dialogs, labelled redirect fields, text state badges, focus return after slide-overs.

### Localization and formatting

Action labels and confirmations translatable; slugs and redirects are locale-independent as stored.

## Ordered implementation tasks

1. Confirm prerequisites integrated, OQ-10, OQ-20b, OQ-61 and the OQ-43 mappings decided, and OQ-14b, OQ-25b and OQ-56 decisions available.
2. Run Blueprint planning after the scope freeze (or the approved alternative).
3. Implement transition classes and UnpublishContent with atomic activity and outbox writes (FR-01, FR-03).
4. Verify immediate read-time ineligibility and post-commit purge and invalidation (FR-02, FR-04, FR-11).
5. Implement archive and soft-delete handling with purge protection and any OQ-20b-decided hold restriction (FR-05, FR-10).
6. Implement restoration and republication as the OQ-61 decision defines (FR-06…FR-08).
7. Implement the redirect mechanism (FR-09).
8. Integrate actions through the S3-T11 slot and catalog resources; add authorization, workflow, concurrency and accessibility verification (FR-12, FR-13).
9. Run the security audit and record findings.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | An authorized actor unpublishes a published record and its state becomes `archived`; an actor without permission, or a business acting on another business's record through a forged ID, is refused and the state is unchanged | Feature tests | Test output; state before and after | FR-01, FR-12; L397 |
| AC-02 | Immediately after the unpublish commit, `PublishedCatalog` list, detail and slug lookups exclude the record, and a fake cache consumer that honours the S3-T07/OQ-25b eligibility contract (as in S3-T07 AC-08) no longer serves it; real cache invalidation is verified by S6-T02 | Feature test with a contract-honouring fake consumer | Read results before and after; fake-consumer result | FR-02; OQ-25b |
| AC-03 | A committed unpublish writes exactly one activity entry and one `content.unpublished` outbox row; a forced failure before commit leaves no state change, activity or outbox row | Workflow test with forced failure | Row counts | FR-03 |
| AC-04 | With the CDN fake failing, the unpublish still commits and the record is ineligible; the purge retries and completes when the fake recovers; no network call is observed inside the transaction | Job and integration-fake test | Fake call log with timestamps relative to commit; retry evidence | FR-04; L73 |
| AC-05 | A soft-deleted archived record is never returned by `PublishedCatalog` and is restorable within the window through the OQ-61-decided workflow | Feature tests under the OQ-61 decision | Read results; restore result | FR-05; OQ-61 |
| AC-06 | A restore through the OQ-61-decided validated approval path does not by itself make the record publicly eligible; any other restore attempt (direct model call through an exposed path, bulk action, Livewire call) is refused | Feature tests | Test output; eligibility after restore | FR-06, FR-08; L206 |
| AC-07 | Renewed eligibility is granted only through the OQ-61-decided validated approval path when all publication prerequisites hold; missing Spanish text, unsafe media or missing cover alt text blocks it; a stale `content_version` fails under the OQ-56 rule; rejection behaves as OQ-61 decides | Automated (PHP 8.3, SQLite in-memory): workflow and sequential guard tests under the OQ-61 decision. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the competing operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); seed the listed fixtures on the verification database and run the read or approval the criterion describes; expected: the invariant stated in the criterion holds: one operation commits and the other blocks, fails or is rejected as stale, with no partial state; results match the criterion under PostgreSQL query semantics (time zones, JSON, soft-delete scopes, version comparison); evidence: interleaving transcript and final rows, redacted query output | Test output per failing prerequisite; operator-recorded interleaving transcript and final rows, redacted query output | FR-07, FR-11; OQ-56; OQ-61 |
| AC-08 | The actor who initiates a restoration or republication cannot also approve it | Feature test | Test output | FR-06, FR-07; L176 |
| AC-09 | Editing a published record cannot change its slug; an admin-created redirect under the OQ-10 mechanism resolves to an eligible target and never to a non-eligible record, and a loop is rejected | Feature tests under the decided mechanism | Test output | FR-09; OQ-10 |
| AC-10 | A record under a hold, as OQ-20b defines it, is not purged through any path owned here; any broader restriction the OQ-20b decision adopts (for example on soft deletion) is enforced, and none is enforced that the decision does not adopt | Feature tests with a held fixture | Test output | FR-10; OQ-20b; L254 |
| AC-11 | After unpublish, the record's public media URLs are purged through the consumer and no staged or unapproved object becomes reachable; republication does not switch media references while safety guarantees are unmet | Integration-fake tests; VER-12 evidence consumed from S3-T09 | Fake call log; reachability checks | FR-11; OQ-14b |
| AC-12 | A stale purge or invalidation job processed after a later republication does not remove the newer state's eligibility or media | Job test with out-of-order processing | Test output | FR-04, FR-11; L398 |
| AC-13 | The actions appear only through the S3-T11 slot and catalog resources, are refused when invoked directly without permission, and pass manual keyboard, label, focus and text-state checks | Filament tests; manual accessibility verification | Test output; checklist | FR-13; VER-11 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Transition guards and redirect loop detection (AC-09) |
| Architecture tests | yes | State changes only through transition classes and actions; no network client inside the transaction boundary |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Authorization, ownership, restore and republication paths (AC-01, AC-05, AC-06, AC-08) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Atomic outbox and activity writes, soft delete, holds and redirect constraints on real PostgreSQL by the operator (AC-03, AC-10) |
| Manual Redis verification (operator, after cherry-pick) | yes | Queue processing of purge and invalidation and any Redis-backed cache path under OQ-25b, on real Redis by the operator (AC-02, AC-04). Automated tests use the in-process drivers, with failing fakes for fail-closed paths |
| Filament / Livewire | yes | Action visibility and forced Livewire calls (AC-06, AC-13) |
| Concurrency | yes | Stale republication and out-of-order jobs (AC-07, AC-12). Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | yes | CDN purge fake with failure injection (AC-04, AC-11) |
| Authorized sandbox | no | Real Bunny behaviour is VER-12 at S3-T09; a storage test zone is used here only if explicitly authorized |
| Other manual verification | yes | Accessibility and confirmation wording (AC-13) |
| Accessibility | yes | VER-11 (AC-13) |
| Dependency acceptance | no | No new package unless the OQ-10 decision requires one, which would then follow the acceptance procedure |
| Filament Blueprint | not required | Substantive actions and redirect management on Admin and Business resources; if Blueprint cannot run, an explicitly approved alternative is required before acceptance (P-D25). Under P-D49 this is not large UI work: the Blueprint guidelines apply during implementation and no separate Blueprint prompt runs |
| Security audit | required | High-risk: unpublish, restore and republish actions on Admin and Business catalog resources and the Approvals resource, catalog policies, `BusinessContext` scoping, redirect management and hold enforcement. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-10 | B | Ready: S3-T13 | No redirect table or route before the decision |
| OQ-14b | B | Ready: S3-T09 (first affected) | Media handling only per the decided protocol |
| OQ-25b | B | Before the affected eligibility or caching contract is implemented: Ready: S3-T07 (first affected); S7 issues verify | No cache extends visibility |
| OQ-43 | B | Lifecycle: Ready: S1-T19. Each mapping: Ready of its producer or consumer | No invented event for restore or republication |
| OQ-20b | B | Ready: S3-T13 (first affected) | No hold representation invented; no permanent deletion here |
| OQ-56 | B | Before the first affected issue establishes versioning behaviour: Ready: S2-T06 | Consumed, not reopened |
| OQ-61 | B | Before S3-T03's affected lifecycle and handler decisions and before S3-T13 implementation | No workflow, kind or sequence chosen; `publish` reuse is a candidate only |
| OQ-55h (related; not a direct blocker) | B | Before the first affected schema-owning issue becomes Ready | If OQ-10 selects a redirect table, its creation consumes the approved identity-generation answer |
| RISK-04 | — | — | Idempotent consumers; at-least-once; no exactly-once claim |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Any redirect or hold migration required by OQ-10 or OQ-20b runs before the actions are exposed |
| Additive changes | Only additive tables or columns the decisions require |
| Backfills | Not applicable unless the OQ-10 decision requires recording existing slugs; any backfill is non-destructive and recorded |
| Data integrity | No path purges a held record from the first deployment; broader hold restrictions only as OQ-20b decides; no permanent deletion path |
| Environment and configuration | CDN credentials stay in environment variables owned by S3-T09; permission keys synchronized before exposure |
| Cache and configuration refresh | Clear permission and configuration caches; the OQ-25b cache path is verified after deployment |
| Workers and scheduler | `media` and default queue workers restarted to load purge consumers; no scheduled job introduced (purge of trash is S4-T12) |
| External side-effect recovery | Failed purges remain in the outbox for retry by the S1-T19 recovery mechanism; operational visibility arrives with S6-T03/S6-T04; eligibility is already removed |
| Safe rollback boundary | Hiding actions is safe; reverting state changes is done only through the authorized actions, never by direct SQL |
| Manual operational verification | Unpublish a test record and confirm ineligibility and eventual CDN purge on the authorized environment |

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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [moderation-and-publication.md](../../architecture/moderation-and-publication.md); [catalog-and-taxonomy.md §4.12](../../architecture/catalog-and-taxonomy.md#412-slugs); [media-and-storage.md](../../architecture/media-and-storage.md); [backup-restore-and-data-lifecycle.md](../../operations/backup-restore-and-data-lifecycle.md) |
| Stage plan | [stage-3-moderation-and-media.md](../../plans/stage-3-moderation-and-media.md) |
| Related issues | [S3-T05](S3-T05-content-submission-and-first-publication.md), [S3-T06](S3-T06-published-content-updates-and-instant-edits.md) (publication paths), [S3-T09](S3-T09-storage-staging-promotion-and-cdn-purge.md) (purge), [S3-T11](S3-T11-moderation-review-interfaces.md) (action slot), [S3-T07](S3-T07-published-catalog-eligibility.md) (eligibility), [S4-T12](../stage-4/S4-T12-retention-policy-and-purge-jobs.md) (trash purge), [S5-T05](../stage-5/S5-T05-dual-provider-embeddings.md) (index refresh) |
| Related specifications | S4-T12 ([`docs/issues/stage-4/S4-T12-retention-policy-and-purge-jobs.md`](../stage-4/S4-T12-retention-policy-and-purge-jobs.md)) is the later purge owner; [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | data-model.md for any redirect or hold structure the decisions approve, as authorized by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
