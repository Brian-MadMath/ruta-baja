# S2-T10 — Events and occurrences

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S2-T10 |
| Title | Events and occurrences |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-2/S2-T10-events-and-occurrences.md` |
| Stage or milestone | Stage 2 — [Catalog and taxonomy](../../plans/stage-2-catalog.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (Events resource and event occurrences, all events) and Business (Events resource with occurrences, own events, approved businesses only). Not the Account panel |
| Affected application areas and layers | Migrations for `events` and `event_occurrences`; `Event` and `EventOccurrence` models (UTC times, IANA timezone, geography, money pair, shared catalog conventions from S2-T06); `Event` policy; draft create/update actions with venue ownership validation; an occurrence materialization service implementing the OQ-12 decision; Admin and Business Events resources with an occurrences relation manager; an events relation surface on the Place view page; factories for isolated tests |

## Objective and context

- **Desired outcome:** the source-defined `events` and `event_occurrences` tables exist with every constraint and index; admins and approved businesses create and edit event drafts within their ownership, with a venue that is same-owner or a public Place; event times are stored in UTC and interpreted through the event's IANA timezone, so recurring local times stay correct across DST transitions; recurring events materialize concrete occurrences according to the decided recurrence format and horizon, with `(event_id, start_at)` unique; nothing is published.
- **Relevant existing architecture:** [data-model.md — events](../../architecture/data-model.md#events) and [event_occurrences](../../architecture/data-model.md#event_occurrences); [catalog-and-taxonomy.md §4.3](../../architecture/catalog-and-taxonomy.md#43-ownership-and-reference-rules), [§4.6](../../architecture/catalog-and-taxonomy.md#46-events-and-occurrences); [localization-geography-and-accessibility.md §5.1](../../architecture/localization-geography-and-accessibility.md#51-timezones-and-schedules), [§5.2](../../architecture/localization-geography-and-accessibility.md#52-money); [filament-panels-and-resources.md §9](../../architecture/filament-panels-and-resources.md#9-resource-matrix).
- **Source authority:** [SPEC][spec] L140, L148 (events; "Recurring events materialize concrete occurrences. Scheduling is moderated"), L150 (occurrences; unique (event_id, start_at); cascade on event purge; public date changes through approval; no booking inventory), L158, L164 (UTC event times), L325 (resource groups, filters, stats, relations), L397, L402 (DST and occurrence tests).
- **Behaviour that must be preserved:** concrete occurrences, never an implicit rule evaluated at read time as the only representation; no recurrence format or horizon chosen before OQ-12; venue same-owner or public; integer minor units with paired currency; no booking inventory; Stage 2 content stays non-public.
- **Applicable approved decisions:** P-D13, A-03, A-08, B1-F06, B1-F12.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S2-T01](S2-T01-money-schedules-and-geospatial-queries.md), [S2-T03](S2-T03-category-taxonomies.md), [S2-T04](S2-T04-tag-dictionary.md), [S2-T05](S2-T05-accessibility-feature-catalog.md), [S2-T06](S2-T06-catalog-content-foundation.md), [S2-T08](S2-T08-places.md) |
| Own stage entry | STAGE-2-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S2-T11](S2-T11-offers.md), [S3-T05](../stage-3/S3-T05-content-submission-and-first-publication.md), [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S3-T08](../stage-3/S3-T08-media-library-and-image-processing.md), [S3-T12](../stage-3/S3-T12-internal-admin-notes.md), [S4-T02](../stage-4/S4-T02-trips-days-and-items.md), [S4-T03](../stage-4/S4-T03-saved-items.md), [S5-T08](../stage-5/S5-T08-admin-mcp-server.md) |
| Direct Class B decisions | OQ-11a, OQ-12, OQ-40, OQ-55a, OQ-55b, OQ-55d, OQ-55h |
| Resolution points | OQ-11a: "Ready: S2-T06 (first affected)". OQ-12: "Ready: S2-T10". OQ-40: "Ready: S1-T11 for business categories; each other taxonomy by its first consumer" — S2-T03, a prerequisite of this issue, takes the data-source decision for event categories; this issue consumes it for readiness and additionally requires approved active event-category data before real activation. OQ-55a: "Before **any** affected table-owning issue becomes Ready". OQ-55b: "Ready: S2-T01 (first affected value-type contract)". OQ-55d: "Ready: S1-T17" OQ-55h: "Before the first affected schema-owning issue becomes Ready"; this issue consumes the answer decided before the first affected owner and never selects its own strategy |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-11 (manual accessibility of the Events resources and occurrence views) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | S2-T01 (timezone, schedule, money and geography contracts), S2-T03, S2-T04, S2-T05, S2-T06 and S2-T08 accepted and integrated; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-11a | Availability is on the instant-edit allowlist | `availability_status` values decided at S2-T06, consumed for `events` and `event_occurrences` (both NOT NULL) | S2-T06 decision reference; CHECKs matching it | No values invented |
| OQ-12 | Concrete occurrences; unique (event_id, start_at) | The `recurrence_rule` format and the materialization horizon (including whether and how the horizon is extended over time) | Recorded decision; materialization tests matching it | No recurrence format, parser or horizon is chosen; `recurrence_rule` is not given a format before the decision |
| OQ-40 | No invented seed values | Data source for initial **event categories** | Recorded decision; approved data for real activation | Factories only in tests |
| OQ-55a | Unique, immutable public ULID | Representation of `events.public_id` (`event_occurrences` has no `public_id`) | Recorded decision | No storage type chosen |
| OQ-55h | Source-defined `bigint` identifiers preserved; internal `id` distinct from the public ULID (OQ-55a); no rule imposed on upstream package migrations without package verification | The application-owned `bigint` identity-generation strategy (`GENERATED ALWAYS` versus `GENERATED BY DEFAULT`) for the `id` columns of the tables this issue creates | The recorded decision; migrations and tests showing the decided strategy on each created table | The issue cannot become Ready before the decision; no strategy is chosen here |
| OQ-55b | Integer minor units | Width of `events.price_amount_minor`, decided at S2-T01 and consumed | S2-T01 decision reference | No width chosen here |
| OQ-55d | Optional altitude | Representation of `events.elevation_m`, decided at S1-T17 and consumed | S1-T17 decision reference | Column stays nullable |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - `events` (shared columns under S2-T06 conventions plus every event-specific column, CHECK and index) and `event_occurrences` (every column, the unique (event_id, start_at), the (start_at, availability_status) index and CASCADE on event purge).
  - `Event` and `EventOccurrence` models; canonical `Event` policy (occurrences are authorized through their event).
  - Draft create and update actions for events, with venue ownership, taxonomy, time, money and geography validation.
  - An occurrence materialization service implementing the OQ-12 decision for draft events, idempotent for the same event and rule.
  - Admin and Business Events resources with an occurrences relation manager (view of occurrences; occurrence changes on drafts only through the event's draft actions), and an events relation surface on the S2-T08 Place view page (events at a venue).
- **Explicitly excluded:**
  - Moderation of scheduling and of public date changes (S3-T05 first publication, S3-T06 updates); availability instant edits on published events and occurrences (S3-T06).
  - Publication, eligibility (S3-T07), archive/restore (S3-T13).
  - Booking inventory, capacity, ticketing or payments.
  - Media (`cover`, `gallery`) and processing (S3-T08); offers targeting events (S2-T11); full-text columns (S5-T04).
  - A scheduled job that periodically extends the horizon: if the OQ-12 decision needs one, intake records it as a finding, because no such responsibility is listed in [QSM §5](../../operations/queues-scheduler-and-monitoring.md#5-scheduled-responsibilities); it is not invented here.
- **Preserved behaviour:** S2-T08 public-place protection; S1-T04 admission; S2-T06 shared semantics.
- **Expected deliverables:** two migrations, models, policy, draft actions, materialization service, resources and relation surfaces, factories, tests in the acceptance criteria.
- **Authorized documentation changes:** to be fixed by the scope freeze; expected only recording of the OQ-12 decision where the gate directs. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | `events` is created with the shared columns and every event-specific column, CHECK (`end_at ≥ start_at`, money) and index (GiST on `location`, (state, start_at), shared) from the dictionary | [SPEC][spec] L140, L148; [DM — events](../../architecture/data-model.md#events) |
| FR-02 | `event_occurrences` is created with `event_id` NOT NULL FK, `start_at` NOT NULL, optional `end_at ≥ start_at`, `availability_status` NOT NULL, timestamps, no `public_id` and no soft delete; unique (event_id, start_at); index (start_at, availability_status); CASCADE on event purge | [SPEC][spec] L150; [DM — event_occurrences](../../architecture/data-model.md#event_occurrences) |
| FR-03 | `business_id` is set server-side from `BusinessContext` for business users; admins choose an existing business; posted IDs are never trusted | [SPEC][spec] L77, L140 |
| FR-04 | `venue_place_id`, when set, references a Place owned by the same business or a public Place; a cross-owner Place is rejected | [SPEC][spec] L148; [CAT §4.3](../../architecture/catalog-and-taxonomy.md#43-ownership-and-reference-rules) |
| FR-05 | `start_at`/`end_at` and occurrence times are stored in UTC; `timezone` is a required IANA name used to interpret local input and display | [SPEC][spec] L105, L164 |
| FR-06 | Recurring events materialize concrete occurrences according to the OQ-12 format and horizon, interpreted in the event's IANA timezone as that format defines and stored in UTC; DST correctness is verified across a transition. Preserving local wall-clock time is the expected consequence, confirmed at OQ-12 intake, not an independent requirement | [SPEC][spec] L148, L402; OQ-12 |
| FR-07 | Materialization is idempotent: re-running it for the same event and rule creates no duplicate occurrence, relying on unique (event_id, start_at) | [SPEC][spec] L150 |
| FR-08 | `price_amount_minor` is an integer ≥ 0 paired with `currency` (MXN/USD/EUR); no floats | [SPEC][spec] L164 |
| FR-09 | `location` follows the geography rules (longitude first, bounds, typed entry without dragging) | [SPEC][spec] L158 |
| FR-10 | Category (active event category), tags (existing dictionary) and accessibility assignments (S2-T05 contract) are validated server-side | [SPEC][spec] L154, L156 |
| FR-11 | Events and occurrences stay non-public; no submit, publish, archive or state-edit action, and no booking or inventory field | [CAT §7](../../architecture/catalog-and-taxonomy.md#7-workflow-responsibilities-by-stage); L150 |
| FR-12 | Lists provide groups and filters for state, destination, category and date and stats total, upcoming and pending, scoped per panel; relation surfaces for venue, occurrences, accessibility and tags are scoped by parent and policy | [SPEC][spec] L324; [FIL §9](../../architecture/filament-panels-and-resources.md#9-resource-matrix) |
| FR-13 | Business A cannot view, edit, attach or bulk-act on Business B's events or occurrences through any vector; pending, rejected and suspended businesses cannot reach the resource | [SPEC][spec] L77, L397 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Created here:** `events` and `event_occurrences` per the dictionary.
- **Consumed:** `places` (S2-T08) via `venue_place_id`; event category table (S2-T03); tags (S2-T04); accessibility tables (S2-T05); `businesses` (S1-T17).
- **Deferred:** `search_*` columns (S5-T04).
- **Unresolved representations and values:** `public_id` (OQ-55a), `price_amount_minor` (OQ-55b), `elevation_m` (OQ-55d), `recurrence_rule` format (OQ-12), `availability_status` values (OQ-11a).
- `event_occurrences` migration follows `events`; the CASCADE applies on event **purge** (hard delete), not on soft delete.

### Models and casts

Shared conventions from S2-T06; translatable `name`, `summary`, `description`, `venue_name`, `conditions`; UTC datetime casts with display conversion through `timezone`; geography cast; money through the S2-T01 contract; availability values from OQ-11a. Protected attributes: `business_id`, `state`, `published_at`, `content_version`.

### Relationships

`Event` belongs to `Business`, an event category and an optional venue `Place`; has many `EventOccurrence`; has tags and accessibility features. `EventOccurrence` belongs to `Event`. Offers, media, approvals and other inverse relations are added by their owners.

### Constraints and indexes

`events`: `end_at ≥ start_at`; amount ≥ 0 and paired with currency; currency values; destination and state CHECKs; unique `public_id`/`slug`; GiST(`location`); (state, start_at); shared indexes. `event_occurrences`: unique (event_id, start_at); (start_at, availability_status); `end_at ≥ start_at`; FK CASCADE on event purge.

### Services and actions

- **Create/update event draft.** Actor: admin (permission) or approved business user. Validation: FR-04, FR-05, FR-08…FR-10. Transaction: event row, tags, accessibility assignments and, where the OQ-12 decision requires synchronous materialization, the occurrences — atomically. Failure: no partial event or occurrence rows.
- **Materialize occurrences.** Input: a draft event with its rule and timezone. Behaviour: produce concrete UTC occurrences within the OQ-12 horizon, interpreting local times in the IANA zone; idempotent. Whether it runs synchronously or as a queued job is decided with OQ-12 at intake; if queued, it uses the existing queue topology (S0-T04) and is version-aware so a stale run cannot overwrite a newer rule.
- No outbox event (nothing is published).

### Authorization and ownership

Canonical `Event` policy shared by both panels; occurrences authorized through their event. Ownership is checked in the action for the event and the venue Place.

### Filament resources and UI behaviour

Admin and Business Events resources per [filament-panels-and-resources.md §9](../../architecture/filament-panels-and-resources.md#9-resource-matrix): list and view pages, slide-over create/edit, text badges, groups and filters (state, destination, category, date), stats (total, upcoming, pending), relation managers for venue, occurrences, accessibility and tags; an events relation surface on the Place view page. Occurrences are shown read-only in Stage 2 except through the event's draft edit; moderated public date changes are Stage 3. Open presentation details are settled at the scope freeze; component APIs are verified against the installed version.

### Events and jobs

No outbox event. A materialization job exists only if the OQ-12 decision makes materialization asynchronous; then it is idempotent and version-aware, runs on an existing queue, and its retries cannot create duplicates (unique constraint).

### External integrations

Not applicable — no external service.

### Cache and consistency

No public cache. "Upcoming" stats are computed from scoped occurrence or event data at read time.

### Privacy and security

Business A/B isolation for events, occurrences and venue references; booking URLs restricted to the link-protocol allowlist recorded at S2-T02's scope freeze (consumed, not redefined); no traveler data.

### Accessibility

VER-11: date and time inputs operable by keyboard with the timezone stated in text; typed coordinates; occurrence list readable by screen readers; slide-over focus handling; errors in text.

### Localization and formatting

Translatable fields (es/en/fr); dates and times displayed in the event's timezone and the viewer's UI locale; Spanish enforced only at publication (S3-T05).

## Ordered implementation tasks

1. Confirm prerequisites integrated and OQ-11a, OQ-12, OQ-40, OQ-55a, OQ-55b, OQ-55d decided.
2. Create both migrations and verify constraints, cascade and uniqueness with automated tests on SQLite in-memory, listing the PostgreSQL-only constraints as manual (PostgreSQL) checks (FR-01, FR-02).
3. Implement models, casts and policy (FR-03, FR-05, FR-09).
4. Implement draft actions with venue ownership validation (FR-04, FR-08, FR-10, FR-11).
5. Implement the OQ-12 materialization service with DST-correct, idempotent behaviour (FR-06, FR-07).
6. Build the resources and relation surfaces (FR-12, FR-13).
7. Add constraint, DST, idempotency, isolation and Filament tests; perform manual accessibility checks.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | `events` rejects `end_at < start_at`, a negative price, an unpaired amount or currency and an unknown currency at the database; schema inspection shows each application-owned `id` uses the identity generation decided under OQ-55h | Automated (PHP 8.3, SQLite in-memory): constraint test (PostgreSQL-only parts skip on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and inspect the definitions (`\d+`, `pg_constraint`, `pg_indexes`); inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; expected: every column, nullability, default, CHECK, FK and index matches data-model.md (and each application-owned identity column matches the OQ-55h decision record where the criterion names it); each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; evidence: redacted schema listing, redacted psql transcript | Failing-insert output; identity-column definition with the OQ-55h decision reference; operator-recorded redacted schema listing, redacted psql transcript | FR-01, FR-08; OQ-55h |
| AC-02 | Inserting two occurrences with the same (event_id, start_at) fails; purging an event deletes its occurrences; soft-deleting an event does not | Automated (PHP 8.3, SQLite in-memory): pgsql-group tests that skip on SQLite and run in the operator's manual PostgreSQL check. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a transaction that is rolled back, insert the duplicate rows the criterion describes; inside a rolled-back transaction, delete the referenced and unreferenced rows the criterion describes; expected: the second row fails with a unique violation (SQLSTATE 23505) naming the expected constraint; the referenced delete fails with a foreign-key violation (SQLSTATE 23503) or cascades exactly as stated, and the unreferenced delete succeeds; evidence: redacted psql transcript with the error, redacted psql transcript and before/after row counts | Test output; row counts; operator-recorded redacted psql transcript with the error, redacted psql transcript and before/after row counts | FR-02 |
| AC-03 | A business user's event is stored with its own `business_id` despite a forged value | Feature test | Test output | FR-03 |
| AC-04 | A `venue_place_id` of another business's Place is rejected; a same-owner Place and a public Place are accepted for a draft | Feature tests | Test output | FR-04 |
| AC-05 | A recurring event in `America/Tijuana` spanning a DST transition materializes occurrences whose stored UTC values and displayed local times match the OQ-12 format's defined interpretation in the event's timezone (expected: unchanged local wall-clock time, as confirmed at OQ-12 intake) | DST test with the decided OQ-12 format | Test output listing local and UTC values | FR-05, FR-06; L402 |
| AC-06 | Re-running materialization for an unchanged event creates no additional occurrence | Feature test | Occurrence counts before and after | FR-07 |
| AC-07 | No occurrence is created beyond the decided horizon | Feature test against the OQ-12 horizon | Test output | FR-06 |
| AC-08 | Location bounds and typed entry behave as for places | Feature test | Test output | FR-09 |
| AC-09 | Inactive category, forged tag, free-text tag and invalid tag type are rejected; accessibility edits clear verification per S2-T05 | Feature tests | Test output | FR-10 |
| AC-10 | No submit, publish, archive or state-edit action exists; a direct `state` change is rejected; no booking or capacity field exists | Filament action inventory; schema review; feature test | Test output; schema listing | FR-11 |
| AC-11 | Lists show the source groups, filters and three stats scoped per panel; occurrences appear only under events the viewer may see | Filament interaction tests with two businesses | Test output | FR-12 |
| AC-12 | Business A cannot reach Business B's events or occurrences via guessed IDs, direct routes, Livewire requests, relation managers or bulk actions; pending, rejected and suspended businesses are denied | HTTP and Livewire tests | Test output per vector | FR-13; L397 |
| AC-13 | Manual accessibility checks pass on the Events resources and occurrence views | Manual verification (VER-11) | Checklist results | FR-05, FR-12 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Local-to-UTC conversion and DST behaviour of the materialization logic (AC-05, AC-07) |
| Architecture tests | yes | Policy and model independence from the panel; materialization in a service, not the UI |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Ownership, venue validation, idempotency, taxonomy and state protection (AC-03, AC-04, AC-06, AC-08…AC-10) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | CHECKs, unique (event_id, start_at), cascade on purge and GiST on real PostgreSQL by the operator (AC-01, AC-02) |
| Manual Redis verification (operator, after cherry-pick) | yes | Conditional on intake: if the OQ-12 decision makes materialization a queued job, retry idempotency is proved on real Redis by the operator; otherwise intake records this row as not applicable with the evidence. Automated tests use the in-process drivers, with failing fakes for fail-closed paths |
| Filament / Livewire | yes | Scoping and relation managers, direct Livewire calls (AC-11, AC-12) |
| Concurrency | yes | Two concurrent materialization runs for the same event produce no duplicates, relying on the unique constraint. Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | no | No external service |
| Authorized sandbox | no | No external service |
| Other manual verification | yes | Accessibility (AC-13) |
| Accessibility | yes | VER-11 (AC-13) |
| Dependency acceptance | no | No new package is selected; a recurrence library, if the OQ-12 decision requires one, becomes a dependency decision at intake |
| Filament Blueprint | required | Substantive resources with occurrence relation managers; read-only planning after the scope freeze, or the P-D25 approved alternative. Large UI work under P-D49: a separate read-only Blueprint prompt |
| Security audit | required | High-risk: Admin and Business Events resources, `Event` policy, venue ownership boundary, occurrence access through the parent, direct routes and Livewire. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-11a | B | Ready: S2-T06 (first affected) | Consumed |
| OQ-12 | B | Ready: S2-T10 | No format, parser or horizon chosen before the decision |
| OQ-40 | B | Ready: S1-T11 for business categories; each other taxonomy by its first consumer | Factories only in tests |
| OQ-55a | B | Before **any** affected table-owning issue becomes Ready | No ULID storage choice |
| OQ-55h | B | Before the first affected schema-owning issue becomes Ready | No identity-generation strategy chosen here; the earlier approved answer is applied |
| OQ-55b | B | Ready: S2-T01 (first affected value-type contract) | Consumed |
| OQ-55d | B | Ready: S1-T17 | Consumed |
| Horizon extension scheduling (observation) | — | — | If OQ-12 needs periodic extension, intake reports it because QSM §5 lists no such responsibility; nothing is invented |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; this specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | `events` after `places` and taxonomy migrations; `event_occurrences` after `events` |
| Additive changes | New tables only |
| Backfills | Not applicable |
| Data integrity | Unique occurrence constraint and cascade on purge enforced at the database |
| Environment and configuration | None, unless the OQ-12 decision introduces configuration for the horizon |
| Cache and configuration refresh | Clear route/configuration caches so the resources register |
| Workers and scheduler | Only if materialization is queued: workers restart after deployment; any horizon-extension schedule is an intake finding, not part of this issue |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Roll back migrations only before production events exist; afterwards forward fixes only |
| Manual operational verification | Confirm resources load and a recurring draft materializes the expected occurrences |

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
| Architecture references | [data-model.md — events](../../architecture/data-model.md#events); [catalog-and-taxonomy.md §4.6](../../architecture/catalog-and-taxonomy.md#46-events-and-occurrences); [localization-geography-and-accessibility.md §5.1](../../architecture/localization-geography-and-accessibility.md#51-timezones-and-schedules) |
| Stage plan | [stage-2-catalog.md](../../plans/stage-2-catalog.md) |
| Related issues | [S2-T01](S2-T01-money-schedules-and-geospatial-queries.md) (time and money contracts); [S2-T08](S2-T08-places.md) (venues); [S2-T11](S2-T11-offers.md) (offers targeting events); [S3-T05](../stage-3/S3-T05-content-submission-and-first-publication.md), [S3-T06](../stage-3/S3-T06-published-content-updates-and-instant-edits.md) (moderated scheduling and date changes) |
| Related specifications | [`docs/issues/stage-2/S2-T08-places.md`](S2-T08-places.md); [`docs/issues/stage-2/S2-T01-money-schedules-and-geospatial-queries.md`](S2-T01-money-schedules-and-geospatial-queries.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None expected; as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
