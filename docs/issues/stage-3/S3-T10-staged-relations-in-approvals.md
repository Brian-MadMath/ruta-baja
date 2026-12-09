# S3-T10 — Staged relations in approvals

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S3-T10 |
| Title | Staged relations in approvals |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-3/S3-T10-staged-relations-in-approvals.md` |
| Stage or milestone | Stage 3 — [Moderation and media](../../plans/stage-3-moderation-and-media.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None directly. Staged relation input is integrated into the Business update forms by S3-T06; staged relation diffs are displayed by S3-T11 (Admin / Moderation and Business / Workflow) |
| Affected application areas and layers | Domain services that stage, validate and apply tag, accessibility-assignment and media-membership changes inside `update` request payloads; payload schema sections for staged relations (OQ-52); ownership and allowed-type validation; diff data for review; application of approved relation changes inside the S3-T03 approval transaction |

## Objective and context

- **Desired outcome:** an `update` request can carry staged tag, accessibility-assignment and media-membership changes for a published record. Until approval, the record's live relations (`taggables`, `accessibility_featurables`, live media collections) are untouched and public reads see only them. Every staged reference is validated server-side for existence, allowed type and ownership; on approval the staged changes are applied atomically together with the field changes, and on rejection nothing staged reaches the live record and no staged media is promoted.
- **Relevant existing architecture:** [moderation-and-publication.md §4.1](../../architecture/moderation-and-publication.md#41-approval-payload), [§4.2](../../architecture/moderation-and-publication.md#42-approval-transaction-with-amendment-p-d15), [§4.4](../../architecture/moderation-and-publication.md#44-rejection); [media-and-storage.md — promotion invariants](../../architecture/media-and-storage.md#promotion-invariants), [§7 workflow](../../architecture/media-and-storage.md#7-workflow); [data-model.md — accessibility_featurables](../../architecture/data-model.md#accessibility_featurables), [tags and taggables](../../architecture/data-model.md#tags-and-taggables), [media](../../architecture/data-model.md#media), [approval_requests](../../architecture/data-model.md#approval_requests); [catalog-and-taxonomy.md](../../architecture/catalog-and-taxonomy.md).
- **Source authority:** [SPEC][spec] L170 (payload: staged tags, accessibility and media membership; update only), L175 (staged relations never touch public collections before approval; payload prohibitions), L156 (tags), L162 (accessibility: any edit clears verification and goes through approval), L181–182 (validation of related records; atomic application), L186 (tags, media and accessibility require approval), L190 (media ownership derived server-side), L202 (media switching).
- **Behaviour that must be preserved:** payload is update-only; the live record, its relations and its published media remain unchanged while an edit is pending and after rejection; no competing revision schema; network operations never inside the database transaction; staged media stays private until promotion under OQ-14b.
- **Applicable approved decisions:** P-D21/A-02, P-D23/A-04 (media boundary), B1-F05 (OQ-52).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S2-T04](../stage-2/S2-T04-tag-dictionary.md), [S2-T05](../stage-2/S2-T05-accessibility-feature-catalog.md), [S3-T03](S3-T03-approval-request-lifecycle.md), [S3-T09](S3-T09-storage-staging-promotion-and-cdn-purge.md) |
| Own stage entry | STAGE-3-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S3-T04](S3-T04-business-signup-approval-and-suspension.md), [S3-T05](S3-T05-content-submission-and-first-publication.md), [S3-T11](S3-T11-moderation-review-interfaces.md) |
| Direct Class B decisions | OQ-52 |
| Resolution points | OQ-52: "Ready: S1-T18 where schema-dependent; otherwise S3-T03 (first affected)", as refined by the gate (P-D43) into independently timed components, each resolved before its actual first affected implementation. This issue owns **component 3** (staged relation changes for update requests) |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-12 (consumed: private-zone and promotion behaviour verified by S3-T09; this issue relies on it for staged media) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | S2-T04 (tag dictionary), S2-T05 (accessibility catalog), S3-T03 (lifecycle and approval framework), S3-T09 (private staging and promotion) accepted and integrated; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decision — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-52 (refined; component 3) | Payload is update-only; no payload use invented for sign-up or first publication | Component 3: the staged-relation sections of the `update` payload schema — representation of tag, accessibility-assignment and media-membership changes, their allowlists and their `schema_version` — within the component-2 payload schema decided for S3-T03 | Recorded component decision; validation tests against it | No staged-relation representation is invented. Component 4 (media associations for payload-less `business_signup`/`publish` requests) and component 5 (validation and application of approved media references) are decided at their own first consumers and are not chosen here |

Consumes, not direct: OQ-14b (promotion protocol decided at S3-T09), OQ-56 (stale-version rule from S2-T06 through S3-T03), OQ-11f (sensitive diets are traveler data owned by S4-T07; never staged as tags).

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Staging services for `update` payloads: add/remove tag references, add/change/remove accessibility assignments (feature, status, notes), add/remove/reorder media membership in allowed collections, each represented per the OQ-52 schema.
  - Server-side validation at staging and again at approval: referenced tags exist in the dictionary with an allowed type; accessibility features exist and statuses are allowed values; media belongs to the same business (or is admin-managed for public entities), is in an allowed collection for the subject, and meets readiness rules at approval.
  - Base relations captured for diff review (through `base_snapshot` or the decided mechanism) and staged-vs-live diff data for S3-T11.
  - Approval-side application, invoked inside the S3-T03 framework by the `update` handler: apply relation changes atomically with field changes; accessibility assignment changes clear verification; media references switch atomically under the S3-T09 protocol.
  - Rejection side: staged relations discarded with the request; staged media never promoted and left to S3-T09 retirement and S6-T04 cleanup.
- **Explicitly excluded:**
  - The `update` handler, update submission UI and instant edits (S3-T06).
  - Media upload, processing and the promotion protocol itself (S3-T08, S3-T09).
  - Media associations for payload-less `business_signup` and `publish` requests: unresolved under refined OQ-52 component 4 and owned by their first consumers (S3-T04, S3-T05, S3-T09 as applicable).
  - Ordinary authorized initial draft associations of a never-published record (tags, accessibility assignments, media membership saved directly on the draft by its owner, under the S2-T04, S2-T05 and S3-T08 rules); the update-only payload rule does not prohibit them, and they are not staged here.
  - Public activation of approved relations, which follows `PublishedCatalog` eligibility (S3-T07) once the record is published.
  - Review UI and diff rendering (S3-T11).
  - Creating tags or accessibility features (dictionary and catalog are admin-managed by S2-T04 and S2-T05).
  - Traveler preferences, sensitive diets and accessibility needs (Stage 4).
- **Preserved behaviour:** live relations and published media unchanged until approval; admin-only verification of accessibility; business tag selection restricted to existing tags.
- **Expected deliverables:** staging and application services; validation; diff data contract; tests.
- **Authorized documentation changes:** to be fixed by the scope freeze; expected: none beyond recording the staged-relation payload sections if the OQ-52 answer is documented.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Staged tag, accessibility and media changes are recorded only inside an `update` request's payload per the OQ-52 schema; no staged relation is written to `taggables`, `accessibility_featurables` or live media collections before approval | [SPEC][spec] L170, L175 |
| FR-02 | A staged tag reference is accepted only if the tag exists in the dictionary, its type is allowed for the subject, and it is an existing tag (no free-text creation); forged or unknown IDs are refused | [SPEC][spec] L156; [data-model.md](../../architecture/data-model.md#tags-and-taggables) |
| FR-03 | A staged accessibility assignment is accepted only for an existing feature, an allowed `status` value and an allowed subject type; a business cannot stage verification fields | [SPEC][spec] L162; [data-model.md](../../architecture/data-model.md#accessibility_featurables) |
| FR-04 | A staged media reference is accepted only for media owned by the subject's business (ownership derived server-side), in an allowed collection for the subject, and in a staged or ready status; media of another business is refused even with a guessed or forged ID | [SPEC][spec] L190; [MED §6](../../architecture/media-and-storage.md#6-ownership-and-authorization) |
| FR-05 | Staged relations are re-validated at approval inside the approval transaction (references still exist, still owned, still allowed; media meets publication prerequisites such as conversion readiness and localized cover alt text); any failure refuses the approval with no partial application | [SPEC][spec] L181; [MED promotion invariants](../../architecture/media-and-storage.md#promotion-invariants) items 4, 8 |
| FR-06 | On approval, the staged relation changes and the field changes are applied in the same transaction, and approved media references switch atomically under the S3-T09 protocol; no network operation runs inside the transaction | [SPEC][spec] L73, L182, L202; OQ-14b (consumed) |
| FR-07 | Applying a staged accessibility assignment change clears that assignment's verification (`verified_at`, `verified_by`) | [SPEC][spec] L162 |
| FR-08 | On rejection or withdrawal, no staged relation reaches the live record, live media stays published and available, and staged media is not promoted | [SPEC][spec] L184; [MOD §4.4](../../architecture/moderation-and-publication.md#44-rejection); [MED invariant 7](../../architecture/media-and-storage.md#promotion-invariants) |
| FR-09 | Review diff data shows live relations and staged changes side by side for S3-T11; staged media in a diff is served to authorized reviewers only, per request, without a long-lived public URL | [SPEC][spec] L184; [MED §6](../../architecture/media-and-storage.md#6-ownership-and-authorization) |
| FR-10 | Staged relation changes in a request payload are never accepted on `business_signup` or `publish` requests, which carry no payload; this does not prohibit ordinary authorized initial draft associations on a never-published record, and no media-association mechanism for those payload-less kinds is invented here (refined OQ-52 component 4) | [SPEC][spec] L170; OQ-52 |
| FR-11 | A tag representing a sensitive diet (outside the lifestyle `diet` values) cannot be staged | [data-model.md](../../architecture/data-model.md#tags-and-taggables); [PRV sensitive preferences](../../architecture/privacy-and-security.md#sensitive-preferences) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Created here:** none. Staged relations live in `approval_requests.payload` (S1-T18 schema).
- **Consumed:** `tags`/`taggables` (S2-T04), `accessibility_features`/`accessibility_featurables` (S2-T05), `media` with its `status` and `approval_request_id` columns (S3-T08, S3-T09), `approval_requests` (S1-T18, S3-T03).
- **Unresolved:** payload representation of staged relations (OQ-52).

### Models and casts

Typed value objects or validated structures (names indicative) for staged relation changes within the payload; no new model or table.

### Relationships

Reads the subject's live relations for the base and diff; writes the live pivots only through the approval-side application.

### Constraints and indexes

Relies on S2-T04's composite unique pivot, S2-T05's unique (feature, featurable) and S3-T08's media constraints; the application step must respect them atomically (a violation aborts the approval).

### Services and actions

| Service (names indicative) | Actor | Authorization | Validation | Transaction | Failure |
| --- | --- | --- | --- | --- | --- |
| Stage relation change | Business (own) via S3-T06's draft flow | Policy + BusinessContext | FR-02…FR-04, FR-10, FR-11 | Within the draft save | Refused; payload unchanged |
| Re-validate at approval | Approval framework | Admin approval authorization (S3-T03) | FR-05 | Inside the approval transaction | Approval refused; nothing applied |
| Apply staged relations | Approval framework (`update` handler) | As above | — | Same transaction as field changes | Rollback of the whole approval |
| Build relation diff | Review surfaces | Reviewer or owning business | — | Read-only | — |

### Authorization and ownership

Ownership always derived server-side; IDs in input are references to validate, never trusted owners. Businesses cannot stage verification. Admin-managed public entities follow the OQ-09 path decided at S3-T03.

### Filament resources and UI behaviour

Not applicable — no panel surface is created here. S3-T06 integrates staging into the Business update forms; S3-T11 renders diffs. Both may only expose actions backed by existing services (A-03).

### Events and jobs

No outbox event of its own; any `content.updated` emission belongs to the `update` handler (S3-T06) under OQ-43. Media processing and promotion jobs are S3-T08/S3-T09's.

### External integrations

Not applicable — storage operations are S3-T09's and run outside the transaction.

### Cache and consistency

Public reads remain on live relations until commit of the approval; eligibility and cache invalidation follow S3-T07/S6-T02.

### Privacy and security

- Payload prohibitions apply (no file URLs: media is referenced by internal identifier, never by URL).
- No cross-business media exposure through staging or diffs.
- Sensitive traveler data never appears in staged relations.

### Accessibility

Not applicable — no user interface; the accessibility catalog semantics (absent data never implies accessibility) are preserved in staged assignments.

### Localization and formatting

Staged accessibility notes are translatable (`tr` JSON) and validated per the S2-T02 conventions.

## Ordered implementation tasks

1. Confirm prerequisites integrated and the OQ-52 staged-relation schema decided.
2. Implement staging validation for tags, accessibility assignments and media (FR-01…FR-04, FR-10, FR-11).
3. Implement the base capture and diff data (FR-09).
4. Implement approval-side re-validation and atomic application, including verification clearing and media switching under S3-T09 (FR-05…FR-07).
5. Implement rejection/withdrawal behaviour (FR-08).
6. Add negative, rollback and isolation tests on SQLite in-memory, with real concurrency as a manual (PostgreSQL) check.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | After staging tag, accessibility and media changes on a pending update, the live `taggables`, `accessibility_featurables` and live media collections are unchanged and public reads return the old relations | Automated (PHP 8.3, SQLite in-memory): feature and integration test | Before/after relation rows; public-read output | FR-01 |
| AC-02 | Staging an unknown tag ID, a tag of a disallowed type, or a free-text tag is refused | Feature tests | Test output | FR-02 |
| AC-03 | Staging an unknown feature, an invalid status or verification fields is refused | Feature tests | Test output | FR-03 |
| AC-04 | Business A staging Business B's media (guessed or forged ID) is refused; staging media in a disallowed collection is refused | Feature tests | Test output | FR-04 |
| AC-05 | If a staged tag is removed from the dictionary, or staged media lacks conversion readiness or localized cover alt text at approval, the approval is refused and nothing is applied | Automated (PHP 8.3, SQLite in-memory): integration test | Test output; unchanged live rows | FR-05 |
| AC-06 | A successful approval applies field and relation changes together; a forced failure after relation application but before commit leaves neither applied | Rollback test | Before/after rows | FR-06 |
| AC-07 | No network call is made inside the approval transaction while staged media is switched | Test with instrumented storage fake | Instrumentation output | FR-06 |
| AC-08 | Approving a staged accessibility change clears `verified_at`/`verified_by` on that assignment | Feature test | Row before/after | FR-07 |
| AC-09 | After rejection or withdrawal, live relations and published media are unchanged and the staged media remains unpromoted and inaccessible by direct URL | Feature test with storage fake; direct-URL check | Test output | FR-08 |
| AC-10 | The diff shows live vs staged relations; staged media in the diff is reachable only by an authorized reviewer through a per-request authorization, not a public URL | Feature test; URL inspection | Test output | FR-09 |
| AC-11 | A staged relation payload on a `business_signup` or `publish` request is refused and no payload is stored; an owner's ordinary authorized association of an existing permitted tag on its own never-published draft is not refused by this rule | Feature tests | Test output; payload column null | FR-10 |
| AC-12 | Staging a tag outside the lifestyle `diet` values for diets is refused | Feature test | Test output | FR-11 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Staged-change validation rules (AC-02, AC-03, AC-12) |
| Architecture tests | yes | Live pivots written only by the approval-side application; no network client in the transaction path (AC-01, AC-07) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Ownership and type validation, verification clearing, rejection behaviour, kind restriction (AC-02…AC-04, AC-08…AC-12) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Atomic application and rollback, constraint interaction on real PostgreSQL by the operator (AC-01, AC-05, AC-06) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour of its own; media jobs are S3-T08/S3-T09's |
| Filament / Livewire | no | No Filament surface; form and diff integration is tested by S3-T06 and S3-T11 |
| Concurrency | yes | Approval-time re-validation against concurrent dictionary or media changes (AC-05) under the S3-T03 locking. Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | yes | Storage fake proves no in-transaction network call and no promotion on rejection (AC-07, AC-09) |
| Authorized sandbox | no | Real storage behaviour is VER-12, verified by S3-T09 |
| Other manual verification | no | No other manual checks; the manual PostgreSQL and Redis checks are listed above |
| Accessibility | no | No user interface |
| Dependency acceptance | no | No package is first accepted here |
| Filament Blueprint | not required | No Filament resource, page, schema, table or action is created; UI planning belongs to S3-T06 and S3-T11 |
| Security audit | required | High-risk tenancy boundary: audit server-side ownership validation of staged tags, accessibility assignments and media, and the review-time media access path. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-52 | B | Ready: S1-T18 where schema-dependent; otherwise S3-T03 (first affected) | Staged-relation representation not invented |
| OQ-14b (consumed) | B | Ready: S3-T09 (first affected) | Media switching follows S3-T09's approved protocol |
| RISK-04 | — | — | Post-commit effects at-least-once through the outbox |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; this specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Not applicable — no migration |
| Additive changes | Code only |
| Backfills | Not applicable — no existing update payloads carry staged relations before this issue |
| Data integrity | Existing live relations unchanged by deployment |
| Environment and configuration | None expected |
| Cache and configuration refresh | Not applicable |
| Workers and scheduler | Workers restart to load new code; media jobs per S3-T08/S3-T09 |
| External side-effect recovery | Promotion compensation per S3-T09; CDN purge via the outbox |
| Safe rollback boundary | Disabling staging leaves existing requests intact; requests carrying staged relations must not be approved by a version lacking this issue |
| Manual operational verification | Confirm on the target environment that a pending update with staged media does not expose the media publicly |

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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [moderation-and-publication.md](../../architecture/moderation-and-publication.md#41-approval-payload); [media-and-storage.md](../../architecture/media-and-storage.md#promotion-invariants); [data-model.md](../../architecture/data-model.md#approval_requests) |
| Stage plan | [stage-3-moderation-and-media.md](../../plans/stage-3-moderation-and-media.md) |
| Related issues | [S2-T04](../stage-2/S2-T04-tag-dictionary.md), [S2-T05](../stage-2/S2-T05-accessibility-feature-catalog.md), [S3-T03](S3-T03-approval-request-lifecycle.md), [S3-T09](S3-T09-storage-staging-promotion-and-cdn-purge.md) (prerequisites); [S3-T04](S3-T04-business-signup-approval-and-suspension.md), [S3-T05](S3-T05-content-submission-and-first-publication.md), [S3-T11](S3-T11-moderation-review-interfaces.md) (dependents); [S3-T06](S3-T06-published-content-updates-and-instant-edits.md) (update handler and form integration) |
| Related specifications | [S2-T04](../stage-2/S2-T04-tag-dictionary.md); [S2-T05](../stage-2/S2-T05-accessibility-feature-catalog.md); [`docs/issues/stage-3/S3-T03-approval-request-lifecycle.md`](S3-T03-approval-request-lifecycle.md); [`docs/issues/stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md`](S3-T09-storage-staging-promotion-and-cdn-purge.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None expected beyond the OQ-52 record named by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
