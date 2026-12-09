# S4-T02 — Trips days and items

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S4-T02 |
| Title | Trips days and items |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-4/S4-T02-trips-days-and-items.md` |
| Stage or milestone | Stage 4 — [Travel and privacy](../../plans/stage-4-travel-and-privacy.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Account (Travel / Trips: list, view, create and edit in slide-overs; days and items through relation managers); Admin (Travelers / Trips support metadata, read-only); public guest flow |
| Affected application areas and layers | `trips`, `trip_destinations`, `trip_days`, `trip_items` tables and models; owner-scoped trip services; item reorder; catalog-reference eligibility checks through `PublishedCatalog`; encrypted notes; Account Trips resource; Admin Trips support-metadata view |

## Objective and context

- **Desired outcome:** travelers and guests can create trips with optional dates, budget and destinations, organize days and items, add free-form items or references to eligible published catalog records, and reorder items safely. Every trip is owned by exactly one user or visitor; destinations, days and items inherit ownership. Catalog eligibility is rechecked on every read: an item whose target becomes unavailable keeps its title snapshot, is flagged and never shows live details. Private notes are encrypted.
- **Relevant existing architecture:** [travelers-trips-and-sharing.md §4.5](../../architecture/travelers-trips-and-sharing.md#45-trips), [§4.6](../../architecture/travelers-trips-and-sharing.md#46-catalog-references-and-unavailable-items); [data-model.md — trips](../../architecture/data-model.md#trips), [trip_destinations](../../architecture/data-model.md#trip_destinations), [trip_days](../../architecture/data-model.md#trip_days), [trip_items](../../architecture/data-model.md#trip_items); [filament-panels-and-resources.md §9.3](../../architecture/filament-panels-and-resources.md#93-account-panel).
- **Source authority:** [SPEC][spec] L96 (Account / Travel navigation), L218 (trips), L220 (destinations), L222 (days), L224 (items, eligibility recheck, snapshots), L210 (owner XOR), L258 (encryption), L330–336 (resource matrix), L397, L399 (isolation; owner XOR).
- **Behaviour that must be preserved:** owner XOR with exactly one owner; children inherit ownership; references only to eligible published catalog records, rechecked on every read; unavailable items never republished; budget paired with currency; no share columns or `widget_id` behaviour here (S4-T04, S5-T01).
- **Applicable approved decisions:** AD28 (`trip_destinations`), P-D12, A-07, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T12](../stage-1/S1-T12-locale-resolution.md), [S2-T08](../stage-2/S2-T08-places.md), [S2-T09](../stage-2/S2-T09-experiences.md), [S2-T10](../stage-2/S2-T10-events-and-occurrences.md), [S2-T11](../stage-2/S2-T11-offers.md), [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S4-T01](S4-T01-visitor-identity-and-owner-context.md) |
| Own stage entry | STAGE-4-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S4-T04](S4-T04-trip-sharing.md), [S4-T05](S4-T05-conversations-storage.md), [S4-T09](S4-T09-guest-data-claim.md), [S4-T10](S4-T10-privacy-requests-and-export.md), [S5-T01](../stage-5/S5-T01-widgets-and-widget-associations.md), [S6-T14](../stage-6/S6-T14-pwa-shell-and-trip-list.md), [S7-T01](../stage-7/S7-T01-authorization-isolation-verification.md) |
| Direct Class B decisions | OQ-50, OQ-54, OQ-55a, OQ-55b, OQ-55c, OQ-55g, OQ-55h |
| Resolution points | OQ-50: "Ready: each listed issue's admin traveler surface"; OQ-54: "Ready: S4-T02 (first affected schema owner)"; OQ-55a: "Before **any** affected table-owning issue becomes Ready. S1-T19 does not depend on S1-T01, so S1-T01 is not assumed to come first"; OQ-55b: "Ready: S2-T01 (first affected value-type contract)"; OQ-55c: "Ready: each field's table owner"; OQ-55g: "Ready: S4-T02". OQ-55h: "Before the first affected schema-owning issue becomes Ready" (consumed here from the earlier Stage 1 decision) |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None owned |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T12](../stage-1/S1-T12-locale-resolution.md), [S2-T08](../stage-2/S2-T08-places.md), [S2-T09](../stage-2/S2-T09-experiences.md), [S2-T10](../stage-2/S2-T10-events-and-occurrences.md), [S2-T11](../stage-2/S2-T11-offers.md), [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S4-T01](S4-T01-visitor-identity-and-owner-context.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-50 | Admin authority does not justify exposing traveler data | The Admin Trips support-metadata field set | Decision record; rendered-field tests | Admin Trips view shows no field beyond identifiers until decided |
| OQ-54 | Content languages es/en/fr; embeddings per published content locale; no single storage domain preselected | The representation and normalization of `trips.locale` | Decision; migration and validation tests | No locale storage domain chosen |
| OQ-55a | Unique, immutable public ULID on externally addressable records; `event_id` ULID | `trips.public_id` and `trip_items.public_id` | Decision; uniqueness tests | No ULID type chosen |
| OQ-55b | Integer minor units; explicit source types preserved | `trips.budget_minor` and `trip_items.estimated_amount_minor` width | Decision; migration | No integer width chosen |
| OQ-55c | Source-defined `bigint` counters and fixed types not reopened | `trip_destinations.position`, `trip_days.day_number`, `trip_items.position` width | Decision; migration | No integer width chosen |
| OQ-55g | Local times interpreted with an IANA timezone | `trip_items.start_time` and `end_time` representation | Decision; round-trip tests with `timezone` | No civil-time type chosen |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Migrations and models for `trips`, `trip_destinations`, `trip_days` and `trip_items` per the dictionary, excluding share-column behaviour (S4-T04 owns it; the columns may be created here only if the scope freeze places them with the table) and `widget_id` (S5-T01).
  - Owner-scoped services: create, update, archive and delete a trip; manage destinations, days and items; reorder items atomically.
  - Catalog-reference validation on write and eligibility recheck on every read through `PublishedCatalog` (S3-T07); unavailable-item flagging with `title_snapshot`.
  - Encrypted `notes_ciphertext` and `note_ciphertext`.
  - Account Trips resource with relation managers for days and items; Admin Trips support-metadata view.
- **Explicitly excluded:**
  - Sharing, share tokens and the share page (S4-T04).
  - Conversations linked to trips (S4-T05).
  - Guest claims (S4-T09); export (S4-T10); erasure (S4-T11); purge (S4-T12).
  - Offline caching (S6-T15) and the PWA trip list (S6-T14).
  - `widget_id` attribution (S5-T01).
- **Preserved behaviour:** `PublishedCatalog` as the single eligibility path; S4-T01 `OwnerContext`; S1-T16 money and morph conventions.
- **Expected deliverables:** migrations, models, services, eligibility integration, Account and Admin surfaces, tests, Blueprint run, security-audit record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Each trip has exactly one owner: `user_id` or `visitor_id`, enforced by a CHECK equivalent to `num_nonnulls(user_id, visitor_id) = 1`; both columns indexed with `updated_at` | [SPEC][spec] L210, L218, L399; [DM §3.4](../../architecture/data-model.md#34-owner-xor-pattern) |
| FR-02 | `status` is one of `draft`, `planned`, `completed`, `archived`; dates, title and budget are optional; `end_date` ≥ `start_date` when both are set | [SPEC][spec] L218 |
| FR-03 | `budget_minor` is non-negative and set together with `currency`, or both are null; the same pairing applies to `trip_items.estimated_amount_minor` | [SPEC][spec] L218, L224; S2-T01 |
| FR-04 | `trip_destinations` are unique per trip by destination and by position, use `DestinationCode` values and cascade with the trip | [SPEC][spec] L220; AD28 |
| FR-05 | `trip_days.day_number` is positive and unique per trip; `date` is optional so undated itineraries are allowed | [SPEC][spec] L222 |
| FR-06 | Items are unique per day by position; a reorder rewrites positions atomically so no transient unique violation reaches the user and no position is lost or duplicated | [SPEC][spec] L224; [TRV §4.5](../../architecture/travelers-trips-and-sharing.md#45-trips) |
| FR-07 | An item references either nothing (free-form) or an allowlisted catalog alias and ID; the target must be eligible through `PublishedCatalog` when written | [SPEC][spec] L224 |
| FR-08 | Eligibility is rechecked on every read; an item whose target became ineligible shows its `title_snapshot`, is flagged unavailable and shows no live catalog detail | [SPEC][spec] L224; [TRV §4.6](../../architecture/travelers-trips-and-sharing.md#46-catalog-references-and-unavailable-items) |
| FR-09 | Trip notes and item notes are stored encrypted with Laravel encryption and never appear in logs, admin views or shared caches | [SPEC][spec] L258 |
| FR-10 | Children (`trip_destinations`, `trip_days`, `trip_items`) are reachable only through their trip's owner; a child ID from another owner's trip is denied | [SPEC][spec] L210, L397 |
| FR-11 | Start and end times are stored in the OQ-55g representation and interpreted with the item's IANA `timezone` | OQ-55g |
| FR-12 | `trips.locale` follows the OQ-54 decision | OQ-54 |
| FR-13 | Admins see only the OQ-50 trip metadata; notes, item notes and budget details beyond it are never shown; businesses have no access | [SPEC][spec] L121, L330; OQ-50 |
| FR-14 | The Account Trips resource offers the source groups and filters status, destination and dates, the stats total and upcoming, and the days and items relations, all narrowed to the current owner. The source `shared` filter and stat and the share-link relation are completed by S4-T04, and the own-conversations relation by S4-T05, when those capabilities exist; this issue neither stubs nor verifies them | [SPEC][spec] L330; [FIL §9.3](../../architecture/filament-panels-and-resources.md#93-account-panel) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- Application-owned migrations for the four tables per the dictionary; each `id` uses the OQ-55h decision.
- Owner XOR CHECK and the date-order CHECK are PostgreSQL constraints; on SQLite the migration keeps portable equivalents where the driver supports them and driver-guards the rest, never removing them from the PostgreSQL branch.
- Item-position uniqueness with safe reorder: deferrable constraint or two-phase update, chosen at scope freeze; a deferrable constraint is PostgreSQL-only and driver-guarded.

### Models and casts

- `Trip`, `TripDestination`, `TripDay`, `TripItem`; encrypted casts for notes; money casts from S1-T16/S2-T01; `itemable` morph restricted to the allowlist.

### Relationships

- Trip has many destinations and days; day has many items; item morphs to a catalog record without an FK.

### Constraints and indexes

- Owner XOR; status CHECK; date-order CHECK; unique (trip_id, destination), (trip_id, position), (trip_id, day_number), (trip_day_id, position); `day_number` > 0; amount ≥ 0 and pairing; index (itemable_type, itemable_id).

### Services and actions

- `TripService` (owner-scoped): create, update, archive, delete.
- `ReorderTripItems`: locks the day and rewrites positions in one transaction.
- `AddTripItem`: validates the catalog target through `PublishedCatalog`, snapshots the title.

### Authorization and ownership

- Owner only through `OwnerContext`; Account panel uses `AccountResource`; Admin view read-only with the OQ-50 field set.

### Filament resources and UI behaviour

- Account Travel / Trips: list and view; create and edit in slide-overs; days and items relation managers; unavailable items labelled in text, not colour alone.
- Admin Travelers / Trips: support metadata only.

### Events and jobs

None. Trip changes are not source-defined outbox events.

### External integrations

Not applicable.

### Cache and consistency

- Eligibility is never cached across requests for item display; no trip data in shared caches.

### Privacy and security

- Notes encrypted; no precise location stored; no trip content in error reports.

### Accessibility

- Relation-manager reorder must be keyboard-operable with an equivalent non-drag control; VER-11.

### Localization and formatting

- Dates and amounts formatted per the S1-T12 locale; titles are free text.

## Ordered implementation tasks

1. Confirm prerequisites integrated and the six direct decisions recorded; choose the safe-reorder technique at scope freeze.
2. Add migrations and models with constraints (FR-01…FR-05, FR-11, FR-12).
3. Implement owner-scoped services and child-ownership checks (FR-10).
4. Implement catalog-reference validation, eligibility recheck and unavailable flagging (FR-07, FR-08).
5. Implement atomic reorder (FR-06).
6. Implement encrypted notes (FR-09).
7. Build the Account resource and Admin support view (FR-13); run the separate Blueprint prompt first because this is large UI work.
8. Add tests, list manual PostgreSQL checks, run manual accessibility checks and the security audit as the last implementation step.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Inserting a trip with both owners or neither owner fails; creating a trip through the service sets exactly the `OwnerContext` owner | Automated (PHP 8.3, SQLite in-memory): service test; constraint test (PostgreSQL-only CHECK skips on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, insert a trip with both owners null and one with both set; expected: both fail with the owner-XOR CHECK violation (SQLSTATE 23514); a row with exactly one owner succeeds; evidence: redacted psql transcript | Test output; operator-recorded violations | FR-01 |
| AC-02 | A status outside the four values and an `end_date` before `start_date` are rejected; a trip with no dates, title or budget saves | Automated (PHP 8.3, SQLite in-memory): validation and model tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL; expected: each fails with a CHECK violation (SQLSTATE 23514); evidence: redacted psql transcript | Test output; operator-recorded violations | FR-02 |
| AC-03 | A budget without currency, a currency without budget, or a negative amount fails, for both trip budget and item estimate | Automated (PHP 8.3, SQLite in-memory): cast and validation tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL; expected: each fails with a CHECK violation (SQLSTATE 23514); evidence: redacted psql transcript | Test output; operator-recorded violations | FR-03 |
| AC-04 | A duplicate destination or destination position on one trip fails; deleting the trip removes its destinations | Automated (PHP 8.3, SQLite in-memory): constraint and cascade tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, insert a duplicate child row and then delete the parent trip; expected: the duplicate fails with a unique violation and deleting the trip removes its children by cascade; evidence: redacted psql transcript and before/after row counts | Test output; operator-recorded rows | FR-04 |
| AC-05 | `day_number` 0 or a duplicate day number fails; an undated day saves | Automated (PHP 8.3, SQLite in-memory): validation and constraint tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, write the invalid value the criterion lists directly with SQL; expected: it fails with a CHECK violation (SQLSTATE 23514); evidence: redacted psql transcript | Test output | FR-05 |
| AC-06 | Moving the last item of a five-item day to the first position yields positions 1…5 with no gap or duplicate; two concurrent reorders of one day end in one consistent order without a unique-violation error to the user | Automated (PHP 8.3, SQLite in-memory): sequential reorder test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run two reorder transactions for one day from two database sessions, interleaved; expected: positions end unique and contiguous with no lost item; one transaction waits or retries; evidence: interleaving transcript and final positions | Test output; operator-recorded final positions | FR-06 |
| AC-07 | Adding an item that references an unpublished, suspended-owner or non-allowlisted target is rejected; a free-form item and an eligible target are accepted with a title snapshot | Automated (PHP 8.3, SQLite in-memory): feature tests with eligible and ineligible fixtures | Test output | FR-07 |
| AC-08 | After its target is unpublished, the item shows the snapshot title, an unavailable label and no live price, description or media | Automated (PHP 8.3, SQLite in-memory): feature test changing eligibility after creation | Rendered output assertions | FR-08 |
| AC-09 | Stored notes are ciphertext; the decrypted value appears only in the owner's view; no log line or admin view contains it | Automated (PHP 8.3, SQLite in-memory): row inspection on SQLite, log capture and admin-view test | Test output | FR-09, FR-13 |
| AC-10 | Owner A requesting owner B's trip, day or item by ID, through direct URL, Livewire action or relation manager, receives a denial or empty result; a guest cannot reach a user's trip | Automated (PHP 8.3, SQLite in-memory): feature and Livewire tests with two users and two visitors | Test output per path | FR-10 |
| AC-11 | An item with start and end times and a timezone round-trips unchanged in the OQ-55g representation | Automated (PHP 8.3, SQLite in-memory): round-trip test. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inspect the column type of the decided field (`\d+`); expected: the type matches the decision record; evidence: redacted schema listing | Test output; operator-recorded column type | FR-11 |
| AC-12 | `trips.locale` accepts only values valid under the OQ-54 decision | Automated (PHP 8.3, SQLite in-memory): validation test | Test output | FR-12 |
| AC-13 | A permitted admin sees only OQ-50 trip metadata; notes, item notes and budget beyond it are absent; a business user is denied | Automated (PHP 8.3, SQLite in-memory): Filament tests | Rendered field list | FR-13 |
| AC-14 | For owner A the Trips list filters by status, destination and dates, shows the total and upcoming stats counting only A's trips, and the days and items relations show only A's records; no shared, share-link or conversation element is required at this stage | Automated (PHP 8.3, SQLite in-memory): Filament tests with trips of two owners | Test output | FR-14 |
| AC-15 | Each application-owned identity column this issue creates (`trips.id`, `trip_destinations.id`, `trip_days.id`, `trip_items.id`) uses exactly the identity generation recorded in the approved OQ-55h decision record; package-owned tables are not inspected or changed; the same inspection shows every index and unique constraint the [dictionary](../../architecture/data-model.md#5-application-owned-tables) lists for these tables | Migration review: each listed migration declares the identity method the OQ-55h decision record names (SQLite in-memory runs cannot establish PostgreSQL identity behaviour). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and query `information_schema.columns` (`is_identity`, `identity_generation`) and `pg_attribute.attidentity` for the `id` column of `trips`, `trip_destinations`, `trip_days`, `trip_items`; expected: every listed column is an identity column with the generation the OQ-55h decision record names, and none is a plain sequence default; evidence: redacted query output citing the decision record | Review record; operator-recorded identity query output with the OQ-55h decision reference | FR-01; OQ-55h |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Ownership, money pairing and reorder algorithm units |
| Architecture tests | yes | Trip services extend the owner-scoped base |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Ownership, eligibility, notes and Account flows (AC-01…AC-13) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | Owner XOR, date-order CHECK, deferrable position constraint where chosen (AC-01, AC-02, AC-06) |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Owner XOR, CHECKs, cascades, concurrent reorder and production column types (AC-01…AC-06, AC-11); identity generation of `trips.id`, `trip_destinations.id`, `trip_days.id`, `trip_items.id` against the OQ-55h decision record (AC-15) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour |
| Filament / Livewire | yes | Account Trips resource with relation managers; Admin support view |
| Concurrency | yes | Concurrent reorder of one day (AC-06). Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | no | No external integration |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | Unavailable-item presentation review |
| Accessibility | yes | Keyboard reorder and relation managers (VER-11) |
| Dependency acceptance | no | No new package |
| Filament Blueprint | yes | Large UI work under P-D49 (Account resource with two relation managers and an Admin view): a separate read-only Blueprint prompt before implementation |
| Security audit | yes | High-risk ownership boundary across direct routes, Livewire and relation managers; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-50 | B | Ready: each listed issue's admin traveler surface | No admin field beyond identifiers before the decision |
| OQ-54 | B | Ready: S4-T02 (first affected schema owner) | No locale domain chosen |
| OQ-55a | B | Before **any** affected table-owning issue becomes Ready. S1-T19 does not depend on S1-T01, so S1-T01 is not assumed to come first | No ULID type chosen |
| OQ-55b | B | Ready: S2-T01 (first affected value-type contract) | No width chosen |
| OQ-55c | B | Ready: each field's table owner | No width chosen |
| OQ-55g | B | Ready: S4-T02 | No civil-time type chosen |
| [OQ-55h](../../decisions/open-questions-and-risks.md#38-physical-database-representations) | B | Before the first affected schema-owning issue becomes Ready — in practice one of the Stage 1 schema owners (S1-T01, S1-T17, S1-T18, S1-T19); this issue is a direct owner in the register and consumes that earlier answer | This issue owns application bigint identity columns (`trips`, `trip_destinations`, `trip_days`, `trip_items`); it applies the approved identity-generation answer and does not choose `GENERATED ALWAYS` or `GENERATED BY DEFAULT` itself; package-owned tables are not affected. Production identity behaviour is verified manually on PostgreSQL by the identity AC |
| OQ-17 (refined by P-D43; related, not a direct blocker) | B | As registered | An item whose related catalog record later becomes ineligible exposes no related data; parent-record behaviour stays with OQ-17 |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | After `visitors` (S4-T01) and the catalog tables; trips before destinations, days, then items |
| Additive changes | New tables only |
| Backfills | Not applicable |
| Data integrity | Owner XOR and position uniqueness from the first deployment |
| Environment and configuration | `APP_KEY` and `APP_PREVIOUS_KEYS` present for note encryption |
| Cache and configuration refresh | Configuration cache refreshed |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Hiding the resources is safe; dropping tables destroys traveler data and is not a rollback step |
| Manual operational verification | Operator runs the PostgreSQL checks listed in AC-01…AC-06 and AC-11 after cherry-pick |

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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [travelers-trips-and-sharing.md §4.5–§4.6](../../architecture/travelers-trips-and-sharing.md#45-trips); [data-model.md — trips](../../architecture/data-model.md#trips) |
| Stage plan | [stage-4-travel-and-privacy.md](../../plans/stage-4-travel-and-privacy.md) |
| Related issues | [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md) (`PublishedCatalog`), [S4-T01](S4-T01-visitor-identity-and-owner-context.md), [S4-T04](S4-T04-trip-sharing.md) (sharing), [S4-T05](S4-T05-conversations-storage.md) (linked conversations), [S4-T09](S4-T09-guest-data-claim.md), [S4-T10](S4-T10-privacy-requests-and-export.md), [S4-T11](S4-T11-account-deletion-and-erasure.md), [S5-T01](../stage-5/S5-T01-widgets-and-widget-associations.md), [S6-T14](../stage-6/S6-T14-pwa-shell-and-trip-list.md), [S6-T15](../stage-6/S6-T15-offline-trip-caching-and-purge.md), [S7-T01](../stage-7/S7-T01-authorization-isolation-verification.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
