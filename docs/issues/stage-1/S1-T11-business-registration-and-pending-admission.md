# S1-T11 — Business registration and pending admission

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S1-T11 |
| Title | Business registration and pending admission |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-1/S1-T11-business-registration-and-pending-admission.md` |
| Stage or milestone | Stage 1 — [Identity and Authorization](../../plans/stage-1-identity.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Business panel only: the native registration page and the pending-admission surfaces (own application, pending profile, submission and admission status). The Admin and Account panels are not changed; admission review is S3-T04 |
| Affected application areas and layers | A `RegisterBusiness` domain action (name from [identity-and-authorization.md §5](../../architecture/identity-and-authorization.md#5-business-registration-vs-admission-vs-publication)), registration form request validation, the Business panel registration page, the pending-business view of `BusinessResource`, the `business_signup` request creation per OQ-37, localized registration strings. Consumes models, policies and contexts from S1-T01, S1-T02, S1-T17 and S1-T18 |

## Objective and context

- **Desired outcome:** an anonymous visitor can register a business on the Business panel. One database transaction creates the `type=business` user with its synchronized base role, the single `businesses` row in `pending` status and — at the moment OQ-37 decides — the `business_signup` approval request, plus an activity entry only if OQ-45 requires one. After email verification the registrant reaches only their own application, pending profile, submission and admission-status screens. Nothing is published, no admission decision is made, and a failure at any point leaves no partial identity, role, business or request.
- **Relevant existing architecture:** [identity-and-authorization.md §5](../../architecture/identity-and-authorization.md#5-business-registration-vs-admission-vs-publication) (registration vs admission vs publication), [§4.6](../../architecture/identity-and-authorization.md#46-abuse-protection-and-session-security), [§6](../../architecture/identity-and-authorization.md#6-ownership-and-authorization-rules); [moderation-and-publication.md §5.1](../../architecture/moderation-and-publication.md#51-business-registration-and-pending-admission-stage-1) and the [business admission lifecycle](../../architecture/moderation-and-publication.md#business-admission-lifecycle); [filament-panels-and-resources.md §9.2](../../architecture/filament-panels-and-resources.md#92-business-panel) (Stage 1 pending admission surfaces); [data-model.md — businesses](../../architecture/data-model.md#businesses) and [approval_requests](../../architecture/data-model.md#approval_requests); [infrastructure-and-integrations.md §6](../../architecture/infrastructure-and-integrations.md#6-persistent-settings) (Localization settings first consumers).
- **Source authority:** [SPEC][spec] L77 (`BusinessContext`; pending confinement; posted `business_id` never trusted), L109 (`businesses`; own pending profile without public exposure), L131 (Business panel registration creates a pending business), L134 and L136 (abuse protection; registration never assigns roles), L168 (admission lifecycle), L170 (`approval_requests`), L279 (Localization settings).
- **Behaviour that must be preserved:** registration, admission and profile publication stay separate concerns; the S1-T17 schema and S1-T18 request contract are reused, never redefined; `summary` and `description` stay NOT NULL; no temporary admission table or second approval mechanism (A-02); no role, type, status or business ownership comes from input.
- **Applicable approved decisions:** P-D14 (complete business foundation in S1-T17), P-D17 (activity foundation; conditional S1-T11 → S1-T14 edge), P-D21 and A-02 (`approval_requests` in S1-T18; no competing mechanism), A-08 and A-05 (first-consumer data and settings), P-D18/P-D24 (settings introduced by first consumers).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T02](S1-T02-roles-permissions-and-shield.md), [S1-T04](S1-T04-panel-providers-and-admission.md), [S1-T05](S1-T05-base-resources-and-shared-builders.md), [S1-T06](S1-T06-core-authentication-and-abuse-protection.md), [S1-T12](S1-T12-locale-resolution.md), [S1-T15](S1-T15-persistent-settings-foundation.md), [S1-T17](S1-T17-business-and-category-foundation.md), [S1-T18](S1-T18-approval-request-schema-and-signup-contract.md) |
| Own stage entry | STAGE-1-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Optional prerequisite on S1-T14 (activity logging foundation), decided by **OQ-45**: it applies only if the approved activity-event catalog requires registration to emit an activity event. Inactive by default and not an explicit prerequisite at this baseline ([roadmap §9](../../plans/README.md#9-conditional-dependency-and-activation-rules)) |
| Directly blocked issues | [S2-T07](../stage-2/S2-T07-business-profiles.md) |
| Direct Class B decisions | OQ-45, OQ-39, OQ-40, OQ-47, OQ-37, OQ-44b-LOC (own fields only) |
| Resolution points | OQ-45: "Ready: S1-T14 (first affected). If registration requires an activity event, the optional edge S1-T11 → S1-T14 applies". OQ-39: "Ready: S1-T17 (first affected)". OQ-40: "Ready: S1-T11 for business categories; each other taxonomy by its first consumer". OQ-47: "Ready: S1-T11 (first affected)". OQ-37: "Ready: S1-T18 (first affected)". OQ-44b-LOC: "Ready: S1-T12 (first affected)" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None owned. Consumes VER-05/VER-17 (S1-T02), VER-14 (S1-T15) and VER-16 (S1-T06) results |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks; For production activation (not for Ready): the approved active business-category data under OQ-40 loaded |
| Prerequisite changes present in the authorized base | S1-T02, S1-T04, S1-T05, S1-T06, S1-T12, S1-T15, S1-T17 and S1-T18 accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated. Decisions consumed from prerequisites (for example OQ-42 at S1-T06, OQ-08 at S1-T17) are inherited, not direct |

**Direct decision details.**

- **OQ-45** — Invariant: activity entries record explicit business events only and are append-only. Component for this issue: whether business registration is a required activity event. Evidence: the approved catalog. Boundary: if required, the registration transaction writes the entry through the S1-T14 foundation and the optional edge becomes active (S1-T14 must then be accepted and integrated first); if not required, no activity entry and no S1-T14 dependency. No ad hoc logging substitute either way.
- **OQ-39** — Invariant: `summary` and `description` are NOT NULL and never made nullable; no invented default content. Component for this issue: which registration fields the form collects and how input plus system-derived values satisfy the approved `businesses` schema, including address fields. Decided at S1-T17; this issue implements the registration side of the same decision. Boundary: no field set is chosen here.
- **OQ-40** — Invariant: S1-T11 is the first real business-category consumer; factories support isolated tests but do not establish production data; no invented seed values. Component for this issue: the production data source for business categories. Must be resolved before this issue is Ready. Production registration is additionally activated only once the approved active category data is loaded ([Stage 1 plan §12](../../plans/stage-1-identity.md#12-deployment-and-activation-boundary)).
- **OQ-47** — Invariant: pending businesses reach only application, profile and submission screens. Component for this issue: what a pending business may edit before approval. Boundary: until decided, the pending surfaces are view-only; S2-T07 and S3-T04 consume the same decision.
- **OQ-37** — Invariant: no temporary admission table or competing mechanism. Component for this issue: whether the `business_signup` request is created at registration or at application submission (decided at S1-T18). Boundary: this issue implements whichever timing S1-T18 records; it never creates both or neither.
- **OQ-44b-LOC (own fields only)** — Invariant: default `es`, fallback `en`, content languages es/en/fr. Component for this issue: only the Localization settings fields registration itself reads, as decided at S1-T12. Boundary: no new Localization field or default is introduced here.

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - The `RegisterBusiness` action: one transaction creating the user (`type=business`, base role through the S1-T02 synchronization), the pending `businesses` row (S1-T17 schema), the `business_signup` request when OQ-37 says it is created at registration (S1-T18 contract), and an activity entry only if OQ-45 requires it.
  - The Business panel native registration page with the S1-T06 abuse protections applied (Turnstile, rate limits, disposable-email blocking, honeypot, CSRF).
  - Registration validation per OQ-39, including an existing **active** business category (OQ-40) and source-defined value domains (destination, timezone).
  - Post-commit verification mail through the S1-T06 mechanism (delivery semantics decided under OQ-42 at S1-T06).
  - The pending-admission surfaces on `BusinessResource` with the pending restriction: own application, pending profile view, admission status and, if OQ-37 places request creation at submission, the application-submission action.
  - Pending-profile editing exactly as OQ-47 allows (view-only until decided).
  - Localized registration and pending screens (es/en/fr UI strings).
- **Explicitly excluded:**
  - Admission decisions: approve, reject, reapply, suspend, reinstate (S3-T04).
  - Profile publication and any public exposure (S2-T07, S3-T04, S3-T07; OQ-08).
  - Full Business-panel catalog resources and profile management interfaces (S2-T07 onward); media upload (S3-T08, S3-T09).
  - Business and category schema (S1-T17), approval-request schema (S1-T18), category management UI (S2-T03), production category data loading itself (OQ-40 data source).
  - Authentication mechanics, password reset and verification flows (S1-T06), Google, passkey and magic-link sign-in (S1-T07…S1-T09).
  - Guest claims of any kind (S4-T09).
- **Preserved behaviour:** S1-T04 panel admission and pending confinement; S1-T05 `BusinessResource` scoping; S1-T02 role-from-type synchronization; S1-T18 open-request uniqueness and payload-less `business_signup`.
- **Expected deliverables:** registration action and form, pending-admission surfaces, feature, PostgreSQL and Filament tests, localized strings, specification evidence.
- **Authorized documentation changes:** fixed by the scope freeze. Expected: none to architecture unless the OQ-37/OQ-39/OQ-47 decisions require recording; any such change is named at the scope freeze.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | An anonymous visitor on the Business panel registration page can register; one transaction creates a `users` row with `type=business` and its synchronized base role, and the user's single `businesses` row in `pending` status | [SPEC][spec] L109, L131; [IDN §5](../../architecture/identity-and-authorization.md#5-business-registration-vs-admission-vs-publication) |
| FR-02 | The `business_signup` approval request is created exactly once, at the moment OQ-37 decides (registration or application submission), in the state the S1-T18 contract defines, with no payload; no other admission table or mechanism exists | [SPEC][spec] L170; OQ-37; A-02 |
| FR-03 | If OQ-45 requires a registration activity event, it is written in the same transaction through the S1-T14 foundation; otherwise no activity entry is written | OQ-45; P-D17 |
| FR-04 | Any failure inside the registration transaction rolls back every write: no user, role assignment, business, approval request or activity entry remains | [moderation-and-publication.md §5.1](../../architecture/moderation-and-publication.md#51-business-registration-and-pending-admission-stage-1) |
| FR-05 | Role, type, status, `is_super_admin`, `business_id`, `publication_state` and any approval-request field are never taken from input; extra posted fields cannot set them | [SPEC][spec] L77, L136 |
| FR-06 | Registration applies the S1-T06 protections: Turnstile, rate limit, disposable-email blocking, honeypot and CSRF; a failed check creates nothing | [SPEC][spec] L134; [IDN §4.6](../../architecture/identity-and-authorization.md#46-abuse-protection-and-session-security) |
| FR-07 | The email is normalized and must be unused (S1-T01 uniqueness); a duplicate registration is rejected without revealing more than the approved error behaviour | [data-model.md — users](../../architecture/data-model.md#users) |
| FR-08 | Registration fields are validated as OQ-39 decides; together with system-derived values they satisfy every NOT NULL column of `businesses` without invented content; `destination` is a `DestinationCode` and `timezone` an IANA name | OQ-39; [SPEC][spec] L109 |
| FR-09 | The selected business category must exist and be active; when no active category exists, registration is refused with a localized message and nothing is created | OQ-40; [data-model.md — businesses](../../architecture/data-model.md#businesses) |
| FR-10 | Verification mail is sent only after commit, through the S1-T06 mechanism; panel admission requires a verified email | [IDN §5](../../architecture/identity-and-authorization.md#5-business-registration-vs-admission-vs-publication); OQ-42 (consumed) |
| FR-11 | A verified pending business reaches only its own application, pending profile, submission and admission-status screens; every catalog-management resource, direct route and Livewire request outside them is denied server-side | [SPEC][spec] L77; [FIL §9.2](../../architecture/filament-panels-and-resources.md#92-business-panel) |
| FR-12 | The pending business is resolved through `BusinessContext` from the authenticated user; a posted or guessed `business_id` never selects another business | [SPEC][spec] L77; [IDN §6](../../architecture/identity-and-authorization.md#6-ownership-and-authorization-rules) |
| FR-13 | Pending-profile editing follows OQ-47 exactly; until decided, the pending surfaces are view-only | OQ-47 |
| FR-14 | When OQ-37 places request creation at application submission, the pending business can submit its application once; a second submission while a request is open is rejected by the S1-T18 uniqueness rule | OQ-37; [data-model.md — approval_requests](../../architecture/data-model.md#approval_requests) |
| FR-15 | Neither the pending business nor its profile is publicly visible or eligible; no publication path exists | [SPEC][spec] L109; [MOD — business profile publication](../../architecture/moderation-and-publication.md#business-profile-publication) |
| FR-16 | Registration and pending screens are localized (es/en/fr) and use only the Localization settings fields decided at S1-T12 | [SPEC][spec] L279; OQ-44b-LOC |
| FR-17 | The registration form and pending screens meet the WCAG 2.2 AA target checks in [testing-and-quality-gates.md §7](../../development/testing-and-quality-gates.md#7-accessibility-acceptance) | [SPEC][spec] L312 |
| FR-18 | The atomic registration contract is the only way any authenticated person — including one authenticated through Google sign-in (S1-T07) — obtains a business, a business role, ownership and pending admission; this issue is accepted without S1-T07 being present, and when both are integrated the combined behaviour is verified before STAGE-1-EXIT | [SPEC][spec] L130–132; Stage 1 plan |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

No new table and no migration. Writes into tables created by prerequisites: `users` (S1-T01), Spatie role assignment tables (S1-T02), `businesses` (S1-T17), `approval_requests` (S1-T18), `activity_log` (S1-T14, only if OQ-45 requires). Consumes the physical representations already decided for those tables (OQ-55a at their owners). No column is added; if OQ-39 or OQ-47 appears to need a schema change, that is a C1 decision, not part of this issue.

### Models and casts

Uses the S1-T01 `User`, S1-T17 `Business` and `BusinessCategory`, and S1-T18 `ApprovalRequest` models and their state handling. `businesses.status` is set to `pending` through the S1-T17 state configuration; `publication_state` takes the initial value decided under OQ-08 at S1-T17. Protected attributes (role, type, status, `is_super_admin`) are not mass-assignable from registration input.

### Relationships

User has one business (unique `user_id`); business belongs to a business category (RESTRICT); approval request morphs to the business through its allowlisted alias (S1-T18).

### Constraints and indexes

Relies on: unique normalized email (S1-T01); unique `businesses.user_id`, unique `slug`, NOT NULL `summary`/`description` (S1-T17); open-request uniqueness for `business_signup` (S1-T18). Tests must show these database constraints reject violations even when application validation is bypassed.

### Services and actions

`RegisterBusiness` — actor: anonymous registrant. Authorization: public registration route on the Business panel only; refused for authenticated users. Inputs: OQ-39 field set, category, credentials. Validation: FR-06…FR-09. Transaction: user + base-role sync + business (+ request per OQ-37) (+ activity per OQ-45); all or nothing. Post-commit: verification mail (S1-T06). Failure: validation errors return localized messages; database errors roll back fully. If OQ-37 places creation at submission, a separate submission action creates the request under the S1-T18 contract inside its own transaction.

### Authorization and ownership

Panel admission and pending confinement come from S1-T04; scope from S1-T05 `BusinessResource` and `BusinessContext` (S1-T17). Server-side checks on every pending surface, including direct URLs and Livewire actions. No admin capability is exercised here.

### Filament resources and UI behaviour

Business panel native registration page (native auth-page exception, [FIL §6](../../architecture/filament-panels-and-resources.md#6-page-and-interaction-conventions)) and the pending view of `BusinessResource`: view of own application, pending profile and admission status. Groups, filters and stats are not required for the single own record (Open, per the resource matrix). No create or delete. Exact Filament APIs are verified against the installed version at intake.

### Events and jobs

No outbox event: SPEC names none for registration (`business.approved` belongs to S3-T04). The verification mail follows S1-T06's OQ-42 decision. Any queued mail job is idempotent and never carries tokens in outbox payloads.

### External integrations

Turnstile and mail transport through S1-T06's configured integrations; tests use fakes. No real provider call.

### Cache and consistency

No catalog cache is touched. Permission cache is updated through S1-T02 role synchronization after commit.

### Privacy and security

Abuse vectors: mass account creation (Turnstile, rate limit, disposable email, honeypot), privilege injection through extra fields (FR-05), enumeration of existing emails (error behaviour approved at S1-T06), cross-business access by guessed IDs (FR-12). No IP or user agent is persisted. Public contact fields are only collected if OQ-39 includes them, with consent for listing.

### Accessibility

Registration form labels, error text, keyboard flow, Turnstile accessibility fallback and screen-reader announcements are manually verified (VER-11 for this surface).

### Localization and formatting

All strings in es/en/fr; locale resolution from S1-T12; translated `name`, `summary`, `description` stored per the S1-T16 translatable convention; Spanish availability rules for publication do not apply at registration.

## Ordered implementation tasks

1. Confirm at intake that every prerequisite is integrated and that OQ-37, OQ-39, OQ-40, OQ-44b-LOC, OQ-45 and OQ-47 are decided; record whether the OQ-45 optional edge is active.
2. Implement the `RegisterBusiness` transaction and its rollback behaviour (FR-01…FR-05).
3. Apply validation and abuse protections (FR-06…FR-09).
4. Wire post-commit verification mail (FR-10).
5. Implement the pending surfaces and OQ-37 submission behaviour (FR-11…FR-15).
6. Localize and check accessibility (FR-16, FR-17).
7. Add feature, PostgreSQL, Filament and concurrency tests; run the focused and broader suites on SQLite in-memory with in-process drivers; list the PostgreSQL and Redis checks for the operator.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | A valid registration creates exactly one `type=business` user with the base business role and one `pending` business owned by it | Automated (PHP 8.3, SQLite in-memory): feature test | Test output; row counts | FR-01 |
| AC-02 | The `business_signup` request exists exactly once at the OQ-37 moment, with null payload, and never at the other moment | Feature test per decided timing | Test output; request rows | FR-02, FR-14; OQ-37 |
| AC-03 | An activity entry exists after registration if and only if OQ-45 requires it | Feature test | Test output and decision reference | FR-03; OQ-45 |
| AC-04 | Forcing a failure after the business insert (for example a request-creation error) leaves zero new users, role assignments, businesses, requests and activity entries | Automated (PHP 8.3, SQLite in-memory): feature test with injected failure. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the action with the documented failure injection enabled, then without it; expected: with the injection every listed table is unchanged; without it every listed row commits together; evidence: before/after row counts per table | Before/after row counts; operator-recorded before/after row counts per table | FR-04 |
| AC-05 | Posting `type=admin`, a role, `status=approved`, `is_super_admin=true`, another `business_id` or a `publication_state` has no effect on the stored records | Feature tests with forged fields | Stored values | FR-05 |
| AC-06 | A failed Turnstile check, exceeded rate limit, disposable email or filled honeypot creates nothing and returns the approved error | Feature tests with fakes | Responses and row counts | FR-06 |
| AC-07 | Registering an email already used (in any case variation) is rejected; the database unique constraint also rejects a direct duplicate insert | Automated (PHP 8.3, SQLite in-memory): feature test and constraint test (PostgreSQL-only parts skip on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a transaction that is rolled back, insert the duplicate rows the criterion describes; expected: the second row fails with a unique violation (SQLSTATE 23505) naming the expected constraint; evidence: redacted psql transcript with the error | Error output; operator-recorded redacted psql transcript with the error | FR-07 |
| AC-08 | Missing required OQ-39 fields are rejected; a stored business never has null `summary` or `description` and contains no invented content | Feature and constraint tests | Validation errors; constraint error | FR-08; OQ-39 |
| AC-09 | Selecting an inactive or non-existent category, or registering when no active category exists, is refused with a localized message and creates nothing | Feature tests using factories | Responses and row counts | FR-09; OQ-40 |
| AC-10 | The verification mail is queued or sent only after commit, and not at all when the transaction rolls back; an unverified business cannot enter the panel | Feature test with mail fake | Fake assertions; admission response | FR-10 |
| AC-11 | A verified pending business is denied every catalog-management resource, direct URL and Livewire action outside its pending screens | HTTP and Livewire tests | Responses (403/redirect per S1-T04) | FR-11 |
| AC-12 | Business A, while pending, cannot view or change Business B's application by URL, guessed ID or posted `business_id` | HTTP and Livewire tests with two businesses | Responses | FR-12 |
| AC-13 | Pending-profile edits outside the OQ-47 allowance are rejected server-side; until OQ-47 is decided no edit action is exposed | Filament and HTTP tests | Responses; rendered actions | FR-13; OQ-47 |
| AC-14 | A second application submission while a `business_signup` request is open fails, including two concurrent submissions | Automated (PHP 8.3, SQLite in-memory): sequential guard test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the competing operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the invariant stated in the criterion holds: one operation commits and the other blocks, fails or is rejected as stale, with no partial state; evidence: interleaving transcript and final rows | One request row; error on the other; operator-recorded interleaving transcript and final rows | FR-14 |
| AC-15 | The pending business and its profile do not appear in any public read path available at this stage, and no publication action exists | Feature test; resource action listing | Empty public result; action list | FR-15 |
| AC-16 | Registration and pending screens render in es, en and fr with fallback per S1-T12 and read no Localization field beyond those decided | Feature test per locale; settings usage review | Rendered output; review note | FR-16; OQ-44b-LOC |
| AC-17 | Keyboard-only registration, labelled fields, text error messages and screen-reader announcements work on the registration and pending screens | Manual accessibility check (VER-11) | Per-check results | FR-17 |
| AC-18 | When S1-T07 is already integrated in the base (this issue integrated second), a Google-authenticated person completing registration gets exactly the same atomic result (user type, role, business, category, pending admission, approval request) as password registration, and no Google path creates a business outside this contract; when S1-T07 is not yet integrated this check is recorded as not applicable and transfers to S1-T07 | Feature tests at integration | Results, or a not-applicable record naming S1-T07 | FR-18 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | The behaviour is transactional and database-bound; validation rules are covered by feature tests |
| Architecture tests | yes | Proves the registration page calls the domain action and the resource holds no business logic (S0-T06 rules) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Proves registration outcomes, forged-field rejection, abuse protections, verification and pending confinement (AC-01…AC-13, AC-15, AC-16) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Proves rollback atomicity, unique and NOT NULL constraints and open-request uniqueness on real PostgreSQL by the operator (AC-04, AC-07, AC-08, AC-14) |
| Manual Redis verification (operator, after cherry-pick) | yes | Proves rate limiting and session behaviour on real Redis by the operator (AC-06, AC-10). Automated tests use the in-process drivers, with failing fakes for fail-closed paths |
| Filament / Livewire | yes | Proves the registration page and pending surfaces enforce server-side authorization on Livewire requests (AC-11…AC-13) |
| Concurrency | yes | Proves a single `business_signup` request under concurrent submission (AC-14). Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | yes | Turnstile and mail fakes; no real provider (AC-06, AC-10) |
| Authorized sandbox | no | No provider sandbox is needed; fakes cover Turnstile and mail |
| Other manual verification | yes | Pending-screen confinement walkthrough in the Business panel |
| Accessibility | yes | Manual VER-11 checks of registration and pending screens (AC-17) |
| Dependency acceptance | no | No new package; abuse-protection packages are accepted by S1-T06 |
| Filament Blueprint | required | The issue adds a registration page and the pending view of `BusinessResource`; read-only Blueprint planning after the scope freeze, or the explicitly approved alternative under P-D25/OQ-04. Large UI work under P-D49: a separate read-only Blueprint prompt |
| Security audit | required | High-risk Business-panel admission and ownership boundary: registration route, pending confinement, `BusinessContext`, forged-field handling. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| Google–business-registration integration (intake confirmation) | — | Before STAGE-1-EXIT | The integration check runs in whichever of S1-T07 and S1-T11 is integrated second (no edge between them); how a Google-authenticated person enters the S1-T11 registration form is confirmed at intake, without inventing an interim authentication behaviour |
| OQ-45 | B | Ready: S1-T14 (first affected). If registration requires an activity event, the optional edge S1-T11 → S1-T14 applies | Activity entry and edge only if the catalog requires it |
| OQ-39 | B | Ready: S1-T17 (first affected) | No field set or default content invented |
| OQ-40 | B | Ready: S1-T11 for business categories; each other taxonomy by its first consumer | Factories in tests only; production activation needs loaded approved data |
| OQ-47 | B | Ready: S1-T11 (first affected) | View-only until decided |
| OQ-37 | B | Ready: S1-T18 (first affected) | Single creation point implemented |
| OQ-44b-LOC | B | Ready: S1-T12 (first affected) | Own fields only |
| RISK-01 | — | — | Early decisions resolved before Ready; no temporary mechanism |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Not applicable — no migration; prerequisite schemas must already be migrated |
| Additive changes | New routes, page, action and translations only |
| Backfills | Not applicable |
| Data integrity | Registration must not be enabled in an environment until at least one approved active business category exists (OQ-40); otherwise it refuses cleanly |
| Environment and configuration | Turnstile and mail configuration from S1-T06; feature flags per OQ-38 as decided at S1-T06 |
| Cache and configuration refresh | Configuration and route caches refreshed on deployment; permission cache handled by S1-T02 |
| Workers and scheduler | Queue workers must be running for queued verification mail if OQ-42 queues it |
| External side-effect recovery | A failed verification mail is retried or re-requested per the S1-T06 mechanism; registration data is not rolled back for a post-commit mail failure |
| Safe rollback boundary | Disabling the registration route stops new registrations; existing pending rows remain valid data and are never deleted by rollback |
| Manual operational verification | Register a test business in a non-production environment and confirm pending confinement |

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
| AC-17 | Method stated in AC-17 | Not run | — | — | Not yet implemented | Not applicable |
| AC-18 | Method stated in AC-18 | Not run | — | — | Not yet implemented | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [identity-and-authorization.md](../../architecture/identity-and-authorization.md); [moderation-and-publication.md](../../architecture/moderation-and-publication.md); [filament-panels-and-resources.md](../../architecture/filament-panels-and-resources.md); [data-model.md](../../architecture/data-model.md) |
| Stage plan | [stage-1-identity.md](../../plans/stage-1-identity.md) |
| Related issues | [S1-T17](S1-T17-business-and-category-foundation.md) and [S1-T18](S1-T18-approval-request-schema-and-signup-contract.md) (schemas), [S1-T06](S1-T06-core-authentication-and-abuse-protection.md) (authentication), [S1-T04](S1-T04-panel-providers-and-admission.md) (admission), [S1-T14](S1-T14-activity-logging-foundation.md) (conditional), [S2-T07](../stage-2/S2-T07-business-profiles.md) (profile management), [S3-T04](../stage-3/S3-T04-business-signup-approval-and-suspension.md) (admission review) |
| Related specifications | [`docs/issues/stage-1/S1-T17-business-and-category-foundation.md`](S1-T17-business-and-category-foundation.md), [`docs/issues/stage-1/S1-T18-approval-request-schema-and-signup-contract.md`](S1-T18-approval-request-schema-and-signup-contract.md), [`docs/issues/stage-2/S2-T07-business-profiles.md`](../stage-2/S2-T07-business-profiles.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None expected; as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
