# S2-T01 — Money schedules and geospatial queries

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S2-T01 |
| Title | Money schedules and geospatial queries |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-2/S2-T01-money-schedules-and-geospatial-queries.md` |
| Stage or milestone | Stage 2 — [Catalog and taxonomy](../../plans/stage-2-catalog.md) |
| Task type | feature |
| Risk tier | Standard |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None directly. The value types, casts and validation rules are consumed by the Admin and Business catalog resources of S2-T08…S2-T11 and later by Account-panel trip budgets (S4-T02, S4-T07); this issue creates no resource, page or field |
| Affected application areas and layers | Domain value types for money and schedules; Eloquent casts; validation rules used at the action boundary; reusable CHECK-constraint conventions for money pairs and date ranges; a geospatial query helper (scope or query object) over `geography(Point,4326)` columns; unit and PostgreSQL tests; compatibility-register entries for `brick/money` and `spatie/opening-hours` |

## Objective and context

- **Desired outcome:** the catalog can represent prices as integer minor units paired with an allowed currency (`MXN`, `USD`, `EUR`) through `brick/money` in casts and services, with no float ever stored; weekly opening hours and schedules in local time plus exceptions are validated and evaluated through `spatie/opening-hours` in the record's IANA timezone with correct DST behaviour; and distance queries over geography points use `ST_DWithin` in meters with index support. Every later content owner reuses these contracts instead of defining its own.
- **Relevant existing architecture:** [localization-geography-and-accessibility.md §5.1](../../architecture/localization-geography-and-accessibility.md#51-timezones-and-schedules), [§5.2](../../architecture/localization-geography-and-accessibility.md#52-money), [§4.2](../../architecture/localization-geography-and-accessibility.md#42-geographic-storage-and-validation), [§8](../../architecture/localization-geography-and-accessibility.md#8-failure-boundaries); [catalog-and-taxonomy.md §4.7](../../architecture/catalog-and-taxonomy.md#47-availability-and-schedules), [§4.8](../../architecture/catalog-and-taxonomy.md#48-monetary-and-price-fields); [data-model.md §3.1](../../architecture/data-model.md#31-source-abbreviations-and-their-postgresql-meaning), [§3.6](../../architecture/data-model.md#36-unresolved-physical-representations-oq-55), [§9](../../architecture/data-model.md#9-behavioural-rules-and-invariants-schema-level).
- **Source authority:** [SPEC][spec] L105 (timestamps UTC, civil dates, IANA names), L158 (PostGIS point, `ST_DWithin` in meters), L164 (integer minor units, currency set, Brick Money, CHECKs amount ≥ 0 / paired / end ≥ start, no floats, no conversion, local weekly hours plus exceptions validated with Spatie Opening Hours, event times UTC), L402 (currency normalization, IANA timezones and DST, PostGIS distances as required tests).
- **Behaviour that must be preserved:** no float is used for a stored or computed monetary value; no currency conversion is assumed; amount and currency are both null or both set; event times are UTC; schedules are local; geography stays WGS84 with longitude first (S1-T16); AI never infers unknown prices or schedules (out of scope here, but no helper fills missing values).
- **Applicable approved decisions:** P-D5 (PostgreSQL only), P-D13 (single dictionary), B1-F06, B1-F12.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T16](../stage-1/S1-T16-domain-value-types-and-model-conventions.md) |
| Own stage entry | STAGE-2-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S2-T06](S2-T06-catalog-content-foundation.md), [S2-T10](S2-T10-events-and-occurrences.md), [S2-T11](S2-T11-offers.md) |
| Direct Class B decisions | OQ-55b |
| Resolution points | OQ-55b: "Ready: S2-T01 (first affected value-type contract)" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-01 (acceptance of `brick/money` and `spatie/opening-hours`); VER-02 (upstream migration review, if either package ships migrations); PostGIS distance behaviour builds on S0-T03's verified extensions (VER-03) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL verification environment for the manual checks |
| Prerequisite changes present in the authorized base | S1-T16 (point value type, coordinate validation, IANA timezone validation, model conventions) must be accepted and integrated in the authorized base; STAGE-2-ENTRY requires the Stage 1 changes integrated; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decision — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-55b | Integer minor units; explicit source types preserved (L164) | The width of monetary minor-unit integer columns, so the money value type's range validation and the CHECK/column conventions later owners apply (`experiences.price_amount_minor`, `offers.amount_minor`, `offers.original_amount_minor`, `events.price_amount_minor`, traveler and trip budgets) are fixed consistently | Recorded decision; value-type range validation and convention documentation matching it | No integer width is chosen here; the value type does not assume a range before the decision; the issue cannot become Ready |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Acceptance of `brick/money` and `spatie/opening-hours` under the acceptance procedure (first owner of both).
  - A money value type and cast: integer minor units, a currency limited to `MXN`/`USD`/`EUR`, construction from and persistence to an (amount, currency) column pair, rejection of floats and fractional minor units, rejection of negative amounts, and both-or-neither semantics for the pair.
  - Reusable CHECK conventions for money pairs (`amount >= 0`; amount and currency both null or both set; currency in the allowed set) and for ranges (`end >= start`), documented for the table owners that create the columns.
  - A schedule value type and cast for local weekly hours plus exceptions (`opening_hours`, `schedule`), validated with `spatie/opening-hours`, and evaluation of "open at" questions in the record's IANA timezone, DST-correct.
  - Currency normalization at the input boundary (case and whitespace of a supplied currency code) with rejection of any unsupported code.
  - A geospatial query helper returning records within a distance in meters using `ST_DWithin` on `geography` columns, usable with the GiST indexes table owners create.
- **Explicitly excluded:**
  - Creating any catalog column or table (owners: S1-T17 for business location, S2-T08…S2-T11 for content prices, schedules and locations; S4-T02, S4-T07 for traveler money).
  - Currency conversion or exchange rates; bookings and payments.
  - Event recurrence and occurrence materialization (S2-T10, OQ-12).
  - The point value type, coordinate validation and IANA validation themselves (S1-T16).
  - Translatable, Markdown and map Filament fields (S2-T02); any Filament field for money or schedules is owned by the resource issues using these types.
  - Availability vocabulary (OQ-11a) and `price_basis` values (OQ-11b).
- **Preserved behaviour:** S1-T16's coordinate order, bounds and timezone validation are reused unchanged; UTC storage of timestamps.
- **Expected deliverables:** value types, casts, validation rules, CHECK-convention documentation, the distance query helper, unit and PostgreSQL tests, compatibility-register entries.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze; expected only the compatibility register and the recorded OQ-55b answer reference. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | `brick/money` and `spatie/opening-hours` pass the acceptance procedure, with resolved versions, review and audit recorded, before any code depends on them | [DEP §6](../../development/dependencies-and-compatibility.md#6-acceptance-procedure); VER-01 |
| FR-02 | A monetary value is represented as an integer number of minor units plus a currency; floats, numeric strings with fractional minor units and non-integer inputs are rejected at the action boundary, never rounded silently | [SPEC][spec] L164 |
| FR-03 | The currency is restricted to `MXN`, `USD`, `EUR`; a supplied code is normalized (case, surrounding whitespace) and any other code is rejected | [SPEC][spec] L164, L402 |
| FR-04 | A money pair is both null or both set, and the amount is ≥ 0; the cast refuses to persist a half-set pair or a negative amount, and the documented CHECK convention enforces the same at the database | [SPEC][spec] L164; [DM §9](../../architecture/data-model.md#9-behavioural-rules-and-invariants-schema-level) rule 4 |
| FR-05 | No conversion between currencies is performed or implied; arithmetic and comparison across different currencies are refused | [SPEC][spec] L164 |
| FR-06 | The range convention `end >= start` is provided for date and time ranges and documented for table owners | [SPEC][spec] L164 |
| FR-07 | Weekly hours plus exceptions are validated with `spatie/opening-hours`; malformed structures, overlapping ranges the package rejects and invalid times are rejected at the action boundary | [SPEC][spec] L164; [LOC §8](../../architecture/localization-geography-and-accessibility.md#8-failure-boundaries) |
| FR-08 | Schedules are stored as local times and evaluated in the record's IANA timezone; evaluation is correct across DST transitions (non-existent and repeated local times) | [SPEC][spec] L105, L164, L402 |
| FR-09 | Distance queries use `ST_DWithin` on `geography` values with the radius in meters and return only points within that distance; they never use planar degrees | [SPEC][spec] L158, L402 |
| FR-10 | The value types and helpers do not fill missing prices or schedules with defaults or estimates | [SPEC][spec] L164 |
| FR-11 | The money value type's range validation follows the OQ-55b width decision once recorded | OQ-55b |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Created here:** none. This issue owns no table or column.
- **Created by prerequisites:** geography columns on `businesses` (S1-T17); conventions from S1-T16.
- **Consumed only:** any `geography(Point,4326)` column available in the authorized base, for query tests; otherwise a test-only fixture inside the SQLite in-memory test database.
- **Deferred future columns:** every money, schedule and content location column belongs to its table owner (S2-T08…S2-T11, S4-T02, S4-T07), which applies the CHECK conventions defined here.
- **Unresolved representations:** monetary integer width (OQ-55b).
- **Package migrations:** neither package is expected to ship migrations; if one does, it is reviewed under VER-02 before use.

### Models and casts

- Money cast mapping an (amount minor, currency) column pair to the money value type, refusing half-set pairs and negative amounts.
- Schedule cast mapping a `jsonb` weekly-hours-plus-exceptions structure to the schedule value type, validating on write.
- Casts are framework-level and panel-independent; models never read the current panel.

### Relationships

Not applicable — value types and query helpers introduce no relationship.

### Constraints and indexes

- Documented CHECK conventions: `amount >= 0`; `(amount IS NULL) = (currency IS NULL)`; `currency IN ('MXN','USD','EUR')`; `end >= start` for ranges. Table owners create them with their columns.
- Distance queries rely on GiST indexes on location columns created by the table owners; the helper does not create indexes.

### Services and actions

- No user-facing action. Validation rules are callable from every action that writes money or schedules, so rejection happens at the action boundary and not only in forms ([LOC §8](../../architecture/localization-geography-and-accessibility.md#8-failure-boundaries)).
- The distance helper takes a point (validated through S1-T16) and a non-negative radius in meters; an invalid point or radius is rejected.

### Authorization and ownership

Not applicable — no authorization surface. Callers apply their own scopes (for example `PublishedCatalog` later, or `BusinessContext`); the distance helper never widens a caller's scope.

### Filament resources and UI behaviour

Not applicable — no Filament surface. Money and schedule inputs are built by the resource issues that own the fields, using these types.

### Events and jobs

Not applicable — no events or jobs.

### External integrations

Not applicable — no external service; no exchange-rate source.

### Cache and consistency

Not applicable — no cache.

### Privacy and security

Values are public catalog data. Input validation rejects oversized, malformed or non-integer values before persistence. Traveler budgets (S4-T07) reuse the same type; their privacy classification belongs to their owner.

### Accessibility

Not applicable — no user interface.

### Localization and formatting

Display formatting of money by UI locale (for example `es_MX` vs `en_US`) uses the stored currency without conversion; formatting helpers, if provided, never change the stored value. Schedule display converts to the record's timezone.

## Ordered implementation tasks

1. Confirm at intake that OQ-55b is decided and S1-T16 is integrated.
2. Accept `brick/money` and `spatie/opening-hours` (FR-01).
3. Implement the money value type, normalization and cast (FR-02…FR-05, FR-10, FR-11).
4. Document the money and range CHECK conventions and prove them on a fixture table (portable CHECKs on SQLite; PostgreSQL-only parts as pgsql-only tests and a manual (PostgreSQL) check) (FR-04, FR-06).
5. Implement the schedule value type, validation and timezone-aware evaluation (FR-07, FR-08, FR-10).
6. Implement the distance query helper (FR-09).
7. Add the unit and PostgreSQL tests named in the acceptance criteria.
8. Record package and decision references in the authorized documentation.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Both packages have resolution, review and audit evidence recorded before use | Dependency acceptance review | Register entries with evidence | FR-01; VER-01 |
| AC-02 | Constructing money from a float (for example `12.5`), a fractional minor-unit string or a non-numeric value is rejected; constructing from an integer minor amount succeeds | Unit tests | Test output | FR-02 |
| AC-03 | ` mxn ` normalizes to `MXN`; `GBP`, an empty string and `MX` are rejected | Unit tests | Test output | FR-03 |
| AC-04 | Persisting an amount without a currency, a currency without an amount, or a negative amount fails in the cast; on a fixture table with the documented CHECKs (manual (PostgreSQL) for PostgreSQL-only CHECKs), the same rows are rejected by the database | Automated (PHP 8.3, SQLite in-memory): unit tests; constraint test (PostgreSQL-only parts skip on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; expected: each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; evidence: redacted psql transcript | Test output for both layers; operator-recorded redacted psql transcript | FR-04 |
| AC-05 | Adding or comparing `MXN` and `USD` values is refused; no conversion helper exists | Unit tests; code search | Test output; search result | FR-05 |
| AC-06 | A range with `end < start` is rejected by the documented CHECK on a fixture table; `end = start` is accepted | Automated (PHP 8.3, SQLite in-memory): constraint test (PostgreSQL-only parts skip on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; expected: each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; evidence: redacted psql transcript | Test output; operator-recorded redacted psql transcript | FR-06 |
| AC-07 | Malformed weekly hours, an invalid time and an invalid exception date are rejected with a validation error at the action boundary | Unit tests through the validation rules | Test output | FR-07 |
| AC-08 | In `America/Tijuana`, a schedule evaluated across the spring-forward and fall-back transitions answers "open at" correctly for the skipped and the repeated local hour, and a UTC instant converts to the correct local time on both sides | Unit tests with fixed instants | Test output listing the instants checked | FR-08 |
| AC-09 | With points at known distances (for example 999 m and 1001 m from a reference), a 1000 m query returns only the nearer point; the generated SQL uses `ST_DWithin` on geography | Automated (PHP 8.3, SQLite in-memory): integration test (PostgreSQL-only parts skip on SQLite) on PostGIS; query inspection. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the stated coordinate round trip and `ST_DWithin` query on PostGIS; expected: stored order, bounds and distances behave as the criterion states; evidence: query output and `EXPLAIN` showing the geography predicate | Test output; SQL excerpt; operator-recorded query output and `EXPLAIN` showing the geography predicate | FR-09 |
| AC-10 | Absent price or schedule inputs remain null; no default or estimated value is produced | Unit tests | Test output | FR-10 |
| AC-11 | The value type's accepted range matches the recorded OQ-55b decision; a value outside it is rejected | Unit test against the decision | Test output; decision reference | FR-11; OQ-55b |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Money construction, normalization, pairing, cross-currency refusal, schedule validation and DST evaluation (AC-02…AC-05, AC-07, AC-08, AC-10, AC-11) |
| Architecture tests | yes | Value types and casts do not depend on Filament or the current panel (repository layer rules, S0-T06 suite) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | no | No HTTP surface; boundary validation is covered by unit tests on the rules the actions call |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Money and range CHECK conventions and `ST_DWithin` distances on real PostgreSQL by the operator (AC-04, AC-06, AC-09) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour |
| Filament / Livewire | no | No Filament surface |
| Concurrency | no | Stateless value types and read queries |
| External integration fakes | no | No external service |
| Authorized sandbox | no | No external service |
| Other manual verification | no | No other manual checks beyond review; the manual PostgreSQL and Redis checks are listed above |
| Accessibility | no | No user interface |
| Dependency acceptance | yes | `brick/money` and `spatie/opening-hours` (AC-01) |
| Filament Blueprint | not required | No Filament resource, page, schema, table or action is planned |
| Security audit | not required | Standard tier; no authorization, panel access or tenancy surface |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-55b | B | Ready: S2-T01 (first affected value-type contract) | No width assumed; later money owners apply the recorded decision |
| OQ-12 (related; owned by S2-T10) | B | Ready: S2-T10 | No recurrence logic here |
| OQ-11b (related; owned by S2-T09) | B | Ready: S2-T09 | No `price_basis` values here |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Not applicable — no migrations |
| Additive changes | New value types, casts and helpers only |
| Backfills | Not applicable — no data |
| Data integrity | CHECK conventions are applied by table owners when they create their columns, never retrofitted here |
| Environment and configuration | None expected beyond package configuration, if any |
| Cache and configuration refresh | Not applicable |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Reverting removes unused types before any table owner consumes them; after consumers exist, rollback requires reverting them first |
| Manual operational verification | Not applicable |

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
| Architecture references | [localization-geography-and-accessibility.md §5](../../architecture/localization-geography-and-accessibility.md#5-time-schedules-and-money); [catalog-and-taxonomy.md §4.8](../../architecture/catalog-and-taxonomy.md#48-monetary-and-price-fields); [data-model.md §3.6](../../architecture/data-model.md#36-unresolved-physical-representations-oq-55) |
| Stage plan | [stage-2-catalog.md](../../plans/stage-2-catalog.md) |
| Related issues | [S1-T16](../stage-1/S1-T16-domain-value-types-and-model-conventions.md) (prerequisite); [S2-T06](S2-T06-catalog-content-foundation.md), [S2-T10](S2-T10-events-and-occurrences.md), [S2-T11](S2-T11-offers.md) (dependents); [S2-T08](S2-T08-places.md), [S2-T09](S2-T09-experiences.md) (schedule and price column owners); [S4-T02](../stage-4/S4-T02-trips-days-and-items.md), [S4-T07](../stage-4/S4-T07-traveler-profiles-and-sensitive-preferences.md) (traveler money) |
| Related specifications | [S1-T16](../stage-1/S1-T16-domain-value-types-and-model-conventions.md); [`docs/issues/stage-2/S2-T10-events-and-occurrences.md`](S2-T10-events-and-occurrences.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | Compatibility register entries; OQ-55b decision reference, as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
