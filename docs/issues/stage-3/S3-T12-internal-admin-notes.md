# S3-T12 — Internal admin notes

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S3-T12 |
| Title | Internal admin notes |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-3/S3-T12-internal-admin-notes.md` |
| Stage or milestone | Stage 3 — [Moderation and media](../../plans/stage-3-moderation-and-media.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin only (notes on the view pages of Businesses, Places, Experiences, Events and Offers). Business, Account and PWA: none — notes are never shown there |
| Affected application areas and layers | Package adoption of `happenv-com/filament-comments`; the `comments` table with its application-owned extension columns; the `Comment` model extension and policy; the AI-context review action and its domain logic; note sanitization; the Admin view-page note components; activity entries for AI-context decisions; the post-commit refresh signal consumed by S5-T03 |

## Objective and context

- **Desired outcome:** admins can add internal Markdown notes to businesses and catalog records on their Admin view pages; notes never appear publicly, in the Business panel or in any public read. An admin may flag a note for AI context, but the note enters the AI projection only after a **different** admin reviews and approves its sanitized content; any change to an approved note withdraws that approval until it is reviewed again. The package is adopted only after a recorded source review.
- **Relevant existing architecture:** [moderation-and-publication.md §4.5](../../architecture/moderation-and-publication.md#45-internal-notes-and-ai-approved-notes); [data-model.md — comments](../../architecture/data-model.md#comments); [ai-search-and-mcp.md §5](../../architecture/ai-search-and-mcp.md#5-published-catalog-projection) and [§7.2](../../architecture/ai-search-and-mcp.md#72-eligibility-events-and-index-lifecycle); [privacy-and-security.md §4.7](../../architecture/privacy-and-security.md#47-support-metadata-and-admin-notes); [filament-panels-and-resources.md §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel) (Internal notes row); [dependencies-and-compatibility.md §6](../../development/dependencies-and-compatibility.md#6-acceptance-procedure).
- **Source authority:** [SPEC][spec] L204 (comments schema and extension columns; admin-only; second-admin review and sanitization before AI projection; never public, never in the Business panel), L264 (projection never includes private or unapproved notes), L367 (`happenv-com/filament-comments` V, low adoption, review source), L378 (`parallax/filament-comments` replaced, not installed alongside), L176 (no self-review).
- **Behaviour that must be preserved:** notes are internal operational data with admin-only access; the AI projection reads only second-admin-approved, sanitized note content of eligible records (S5-T03 consumes); a note's approval covers only the reviewed content; no embedding or projection is generated here.
- **Applicable approved decisions:** P-D19 (package replacement rule), A-07, B1-F08; [RISK-03](../../decisions/open-questions-and-risks.md#6-risk-register).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S2-T07](../stage-2/S2-T07-business-profiles.md), [S2-T08](../stage-2/S2-T08-places.md), [S2-T09](../stage-2/S2-T09-experiences.md), [S2-T10](../stage-2/S2-T10-events-and-occurrences.md), [S2-T11](../stage-2/S2-T11-offers.md), [S3-T02](S3-T02-field-auditing-and-log-surfaces.md) |
| Own stage entry | STAGE-3-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S5-T03](../stage-5/S5-T03-published-catalog-ai-projection.md) |
| Direct Class B decisions | OQ-43 (only the mapping of AI-approved-note approval, change and withdrawal onto source-defined events) |
| Resolution points | OQ-43: "Lifecycle: Ready: S1-T19. Each mapping: Ready of its producer or consumer" — the note mapping is resolved at this issue's Ready as its producer |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-09 (comments package source review), VER-02 (upstream migration review), VER-11 (manual accessibility of the notes UI) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks; Blueprint planning available or an explicitly approved alternative (P-D25, OQ-04) |
| Prerequisite changes present in the authorized base | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S2-T07](../stage-2/S2-T07-business-profiles.md), [S2-T08](../stage-2/S2-T08-places.md), [S2-T09](../stage-2/S2-T09-experiences.md), [S2-T10](../stage-2/S2-T10-events-and-occurrences.md), [S2-T11](../stage-2/S2-T11-offers.md) and S3-T02 ([`docs/issues/stage-3/S3-T02-field-auditing-and-log-surfaces.md`](S3-T02-field-auditing-and-log-surfaces.md)) accepted and integrated in the authorized base; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decision — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-43 | Only the five source event names; events never silently discarded; at-least-once processing, never exactly-once external delivery | How AI-context approval, change of an approved note and withdrawal map onto source-defined events (or another approved refresh signal) so S5-T03 refreshes the projection | Decision reference; tests showing the decided signal is written in the same transaction as the note decision | No event name is invented; until decided, no refresh signal is emitted and the issue cannot become Ready |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Source review and adoption of `happenv-com/filament-comments` (VER-09) before installation; upstream migration review against the dictionary (VER-02); confirmation that `parallax/filament-comments` is absent.
  - Application-owned extension columns on `comments`: `ai_context` (boolean, default false), `approved_for_ai_at`, `approved_for_ai_by` (FK → users), per [data-model.md — comments](../../architecture/data-model.md#comments).
  - Admin-only note components on the Admin view pages of Businesses, Places, Experiences, Events and Offers: list, add and (where the package and policy allow) edit own notes; Markdown rendered through the single safe renderer from [S2-T02](../stage-2/S2-T02-translatable-markdown-and-map-fields.md).
  - Actions: flag or unflag a note for AI context; **approve for AI** by a second admin after sanitization; withdraw AI approval.
  - Automatic invalidation of AI approval when an approved note's content changes.
  - Activity entries for AI-context approval and withdrawal under the approved S1-T14 catalog (OQ-45, consumed).
  - Writing the OQ-43-decided refresh signal atomically with each AI-context decision.
- **Explicitly excluded:**
  - The AI projection, its reading of notes and any embedding or full-text indexing (S5-T03, S5-T04, S5-T05).
  - Any public display, Business-panel display or MCP exposure of notes.
  - Field auditing of note content (S3-T02 owns audits of approved content fields; notes are not catalog fields).
  - A second comments package or any replacement without approval.
- **Preserved behaviour:** catalog resources' existing scopes and policies; the Business panel's omission of notes ([FIL §9.2](../../architecture/filament-panels-and-resources.md#92-business-panel)).
- **Expected deliverables:** the VER-09 review record, the package installation and migration, the extension migration, model, policy, actions, Admin note components, sanitization, tests, Blueprint record and security-audit findings.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. Expected: the compatibility register row for the comments package; no architecture change.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | `happenv-com/filament-comments` is adopted only after a recorded source review covering code quality, maintenance, licence, upstream migrations and sensitive actions; a finding that blocks adoption is escalated, and no replacement package is chosen without approval | [SPEC][spec] L367; VER-09; RISK-03; [DEP §6](../../development/dependencies-and-compatibility.md#6-acceptance-procedure) |
| FR-02 | `parallax/filament-comments` is not installed, required or present in the lockfile | [SPEC][spec] L378 |
| FR-03 | The `comments` table matches the upstream migration plus the three application-owned extension columns as the dictionary defines them; no other column is added | [SPEC][spec] L204; [data-model.md — comments](../../architecture/data-model.md#comments) |
| FR-04 | Only admins with the notes permission can list, read and add notes, and only on Admin view pages of the five supported subject types; notes never appear in the Business or Account panels, public pages, exports to businesses, MCP responses or any `PublishedCatalog` read | [SPEC][spec] L204, L264; [PRV §4.7](../../architecture/privacy-and-security.md#47-support-metadata-and-admin-notes) |
| FR-05 | Note content is stored as Markdown and rendered only through the safe renderer, which strips raw HTML and unsafe links | [SPEC][spec] L204; [S2-T02](../stage-2/S2-T02-translatable-markdown-and-map-fields.md) |
| FR-06 | Setting `ai_context` does not make a note eligible for the AI projection; eligibility requires `approved_for_ai_by` and `approved_for_ai_at` set by an approve-for-AI action | [SPEC][spec] L204; [MOD §4.5](../../architecture/moderation-and-publication.md#45-internal-notes-and-ai-approved-notes) |
| FR-07 | The approve-for-AI action requires the approve permission, refuses when the actor is the note's author (`approved_for_ai_by` ≠ `author_id`), refuses when `author_id` is null unless the scope freeze records an approved rule for authorless notes, and requires the reviewer to confirm the sanitized content | [SPEC][spec] L176, L204 |
| FR-08 | Sanitization before AI approval removes or blocks content the projection must not contain (secrets, credentials, traveler data and personal data, unsafe markup); the exact sanitization rules are recorded at scope freeze and are not assumed | [SPEC][spec] L204, L264; [AI §5](../../architecture/ai-search-and-mcp.md#5-published-catalog-projection) |
| FR-09 | Any change to the content of an AI-approved note clears its AI approval in the same transaction, so the changed note is not projected until a second admin reviews it again; a prior approval is never reused automatically | [MOD §4.5](../../architecture/moderation-and-publication.md#45-internal-notes-and-ai-approved-notes); [AI §5](../../architecture/ai-search-and-mcp.md#5-published-catalog-projection) |
| FR-10 | An authorized admin can withdraw AI approval; withdrawal clears the approval fields | [AI §7.2](../../architecture/ai-search-and-mcp.md#72-eligibility-events-and-index-lifecycle) |
| FR-11 | AI-context approval, approval invalidation and withdrawal each write their activity entry and the OQ-43-decided refresh signal in the same transaction as the note change; external processing happens only after commit | [SPEC][spec] L297; P-D15; OQ-43 |
| FR-12 | The notes UI meets the WCAG 2.2 AA target checks: labelled editor, keyboard operation, text state for AI-context status, focus handling in slide-overs | [SPEC][spec] L312; VER-11 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Package-owned:** the upstream `comments` migration (`commentable_type`/`commentable_id`, `author_id?` FK, `content` Markdown, `ts`), reviewed against the dictionary before running (VER-02).
- **Application-owned additive migration:** `ai_context` boolean NOT NULL default false; `approved_for_ai_at` timestamptz NULL; `approved_for_ai_by` bigint NULL FK → users with a supporting index.
- Consumed tables: `users`, `businesses`, `places`, `experiences`, `events`, `offers`.
- Unresolved physical representations: none specific; any `public_id` the package does not define is not added.

### Models and casts

`Comment` model (package model extended or wrapped per installed-version discovery): boolean cast for `ai_context`, datetime cast for `approved_for_ai_at`; `approved_for_ai_*` not mass-assignable; derived predicate "approved for AI" = both approval fields set.

### Relationships

Morph `commentable` restricted to the five allowed subject types (morph aliases from [S1-T16](../stage-1/S1-T16-domain-value-types-and-model-conventions.md)); `author` and `approvedForAiBy` belong to `User`.

### Constraints and indexes

- CHECK: `approved_for_ai_at` and `approved_for_ai_by` are both null or both set.
- CHECK or action-enforced rule: `approved_for_ai_by` ≠ `author_id` when both are set; database enforcement is preferred where the upstream schema allows and is confirmed at intake.
- Index on (`commentable_type`, `commentable_id`) as upstream provides; FK index on `approved_for_ai_by`.

### Services and actions

- **AddNote** — actor: admin with notes permission; subject resolved server-side; validates allowed subject type and content; writes the note.
- **FlagForAi / UnflagForAi** — actor: admin with notes permission; toggles `ai_context`; unflagging clears approval.
- **ApproveNoteForAi** — actor: admin with approve-for-AI permission, not the author; loads the current content, applies the recorded sanitization rules, sets approval fields, writes activity and refresh signal in one transaction.
- **WithdrawNoteAiApproval** — clears approval fields, writes activity and signal.
- Content update path (if the package allows editing) clears approval in the same transaction (FR-09).
- Failures roll back the whole transaction; no partial approval persists.

### Authorization and ownership

Canonical `Comment` policy with stable permission keys from [S1-T02](../stage-1/S1-T02-roles-permissions-and-shield.md); admin-only; the Business and Account panels register no note component and their resources' relation lists exclude notes. Direct routes and Livewire calls to note components from non-admin sessions are refused.

### Filament resources and UI behaviour

Note components attached to Admin view pages of the five subject resources, following [FIL §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel) ("add; AI toggle with second-admin approval"). AI-context state shown as a text badge (not flagged, flagged, approved for AI). The approve action is shown only to permitted non-authors and re-authorized server-side. Package component APIs are verified at intake against the installed version.

### Events and jobs

No new event name. The refresh signal is the OQ-43 decision (a mapping onto source-defined events or another approved signal) written in the same transaction; consumers (S5-T03) process it after commit with at-least-once delivery.

### External integrations

None. No AI provider call; no embedding generation.

### Cache and consistency

Notes are read from committed data on admin pages; no response cache. The projection's freshness is S5-T03's, driven by the committed signal.

### Privacy and security

- Notes are internal operational data: admin-only, never public, never in the Business panel, never in exports to businesses.
- AI approval exposes only sanitized, second-admin-reviewed content to the projection; private notes, unapproved notes and changed-unreviewed notes are excluded (L264).
- Self-approval is impossible; a stale approval cannot survive a content change.
- Package source review guards against unsafe upstream behaviour (RISK-03).

### Accessibility

VER-11: keyboard operation of the note list and editor, labelled fields, text badges, screen-reader announcement of approval state, focus trapping and return in slide-overs.

### Localization and formatting

UI labels translatable; note content is stored as written (not a translatable field); timestamps shown in the viewer's locale.

## Ordered implementation tasks

1. Confirm prerequisites integrated and OQ-43's note mapping decided; record the sanitization rules and authorless-note rule proposed at scope freeze.
2. Perform and record the VER-09 source review; obtain the decision to adopt (FR-01, FR-02).
3. Install the package, review its migration (VER-02) and add the extension migration with constraints (FR-03).
4. Extend the model and add the policy and permission keys (FR-04).
5. Implement AddNote and the Admin note components with safe Markdown rendering (FR-04, FR-05, FR-12).
6. Implement flag, approve-for-AI, withdraw and content-change invalidation with activity and signal writes (FR-06…FR-11).
7. Add authorization, isolation, constraint and workflow tests; perform manual accessibility checks.
8. Run Blueprint planning (before implementation) and the security audit (after), recording results.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | A source review record for `happenv-com/filament-comments` exists before installation, covering code, maintenance, licence, migrations and sensitive actions, with its adoption decision | Documentation review | Review record and decision reference | FR-01; VER-09 |
| AC-02 | `composer.lock` and `composer.json` contain no `parallax/filament-comments` | Lockfile inspection | Search output | FR-02 |
| AC-03 | The migrated `comments` table shows the upstream columns plus exactly the three extension columns; a row with only one approval field set is rejected by the database | Automated (PHP 8.3, SQLite in-memory): migration review and constraint test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and inspect the definitions (`\d+`, `pg_constraint`, `pg_indexes`); inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; expected: every column, nullability, default, CHECK, FK and index matches data-model.md (and each application-owned identity column matches the OQ-55h decision record where the criterion names it); each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; evidence: redacted schema listing, redacted psql transcript | Schema listing; constraint violation output; operator-recorded redacted schema listing, redacted psql transcript | FR-03 |
| AC-04 | An admin with notes permission sees and adds notes on each of the five subject types; a business user, a traveler and an admin without the permission are refused on the component, its Livewire calls and direct routes; the Business panel view of the same record shows no note | Filament and HTTP feature tests | Test output per actor and panel | FR-04; L204 |
| AC-05 | `PublishedCatalog` reads, Business-panel relation lists and any business-facing export of a record with notes contain no note content | Feature tests over the read paths available in the integrated base | Test output | FR-04; L264 |
| AC-06 | A note containing raw HTML and a `javascript:` link renders without the HTML or the unsafe link | Unit or feature test | Rendered output | FR-05 |
| AC-07 | A note with `ai_context` true and no approval is not reported as approved for AI | Unit test of the approval predicate | Test output | FR-06 |
| AC-08 | The note's author attempting approve-for-AI is refused, including through a forced Livewire call; a different admin with permission succeeds and the approval fields record that admin | Feature tests | Test output; stored approval fields | FR-07; L176 |
| AC-09 | Content matching the recorded sanitization rules (for example a credential-like string or a traveler's personal data pattern defined at scope freeze) cannot be approved for AI until removed | Feature tests with the recorded rule fixtures | Test output | FR-08 |
| AC-10 | Editing the content of an approved note clears both approval fields in the same transaction; the note is not approved for AI until a second admin approves the new content | Feature test | Field values before and after; test output | FR-09 |
| AC-11 | Withdrawing AI approval clears the approval fields and writes an activity entry | Feature test | Test output; activity row | FR-10 |
| AC-12 | Each AI-context approval, invalidation and withdrawal writes its activity entry and the OQ-43-decided refresh signal in the same transaction; a forced failure after the note write leaves neither the note change nor the signal | Workflow test with a forced failure | Row counts before and after | FR-11 |
| AC-13 | Manual accessibility checks of the note components pass keyboard, labels, text state, focus and contrast | Manual accessibility verification | Checklist results | FR-12; VER-11 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Approval predicate and sanitization rules (AC-07, AC-09) |
| Architecture tests | yes | Note components register only in the Admin panel; actions own all writes |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Authorization per actor and panel, self-approval refusal, invalidation, withdrawal (AC-04, AC-05, AC-08, AC-10, AC-11) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Extension-column constraints, FK and transactional atomicity on real PostgreSQL by the operator (AC-03, AC-12) |
| Manual Redis verification (operator, after cherry-pick) | yes | Sessions and permission cache Redis-backed; authorization tests run on real Redis by the operator. Automated tests use the in-process drivers, with failing fakes for fail-closed paths |
| Filament / Livewire | yes | Component rendering and forced Livewire calls (AC-04, AC-08) |
| Concurrency | yes | An edit racing an approve-for-AI must not leave an approval on unreviewed content; proven with concurrent transactions (AC-10). Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | no | No external integration |
| Authorized sandbox | no | No provider involved |
| Other manual verification | yes | VER-09 source review record and accessibility checks (AC-01, AC-13) |
| Accessibility | yes | VER-11 (AC-13) |
| Dependency acceptance | yes | Package acceptance procedure, `composer audit`, migration review (AC-01, AC-02; VER-02, VER-09) |
| Filament Blueprint | required | Substantive Admin components and actions on five resources; if Blueprint cannot run, an explicitly approved alternative is required before acceptance (P-D25). Large UI work under P-D49: a separate read-only Blueprint prompt |
| Security audit | required | High-risk admin-only data: note access across Admin, Business and Account panels, `Comment` policy, approve-for-AI action, sanitization and projection boundary. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-43 | B | Lifecycle: Ready: S1-T19. Each mapping: Ready of its producer or consumer | No refresh signal or event name invented; Ready waits for the note mapping |
| OQ-45 (consumed) | B | As decided for S1-T14 | Activity entries use the approved catalog only |
| RISK-03 | — | — | Source review before adoption; replacement only by approval; blocks acceptance until reviewed |
| OQ-55h (related, not a direct blocker) | B | Before the first affected schema-owning issue becomes Ready | `comments` is a package-owned table with application columns; the application-owned identity-generation answer applies only as far as actual package verification (VER-02) permits, and no representation is imposed on the upstream migration |
| Intake confirmations | — | Scope freeze | Sanitization rules and the rule for notes without an author are recorded at scope freeze; none is assumed |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Package migration first, then the additive extension migration |
| Additive changes | New table and columns only |
| Backfills | Not applicable — new table |
| Data integrity | Approval-pair CHECK and author-reviewer rule enforced from the first deployment |
| Environment and configuration | Permission keys synchronized before the components are exposed |
| Cache and configuration refresh | Clear permission and configuration caches after deployment |
| Workers and scheduler | Workers process the refresh signal after commit; no scheduled job is introduced |
| External side-effect recovery | Refresh signals are outbox-backed and retried; a failed consumer never undoes a note decision |
| Safe rollback boundary | Hiding the components is safe; dropping the table is not a rollback step because notes are operational records |
| Manual operational verification | Confirm in the Business panel that a record with notes shows none |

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
| Architecture references | [moderation-and-publication.md §4.5](../../architecture/moderation-and-publication.md#45-internal-notes-and-ai-approved-notes); [ai-search-and-mcp.md](../../architecture/ai-search-and-mcp.md); [data-model.md — comments](../../architecture/data-model.md#comments) |
| Stage plan | [stage-3-moderation-and-media.md](../../plans/stage-3-moderation-and-media.md) |
| Related issues | [S3-T02](S3-T02-field-auditing-and-log-surfaces.md) (audits and log surfaces), [S5-T03](../stage-5/S5-T03-published-catalog-ai-projection.md) (projection consumer), [S1-T14](../stage-1/S1-T14-activity-logging-foundation.md) (activity), [S1-T19](../stage-1/S1-T19-transactional-outbox.md) (outbox), [S2-T07](../stage-2/S2-T07-business-profiles.md)…[S2-T11](../stage-2/S2-T11-offers.md) (subjects) |
| Related specifications | [S2-T02](../stage-2/S2-T02-translatable-markdown-and-map-fields.md); [`docs/issues/stage-5/S5-T03-published-catalog-ai-projection.md`](../stage-5/S5-T03-published-catalog-ai-projection.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | Compatibility register row for the comments package |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
