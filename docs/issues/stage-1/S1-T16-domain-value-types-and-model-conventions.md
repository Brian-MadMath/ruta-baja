# S1-T16 — Domain value types and model conventions

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S1-T16 |
| Title | Domain value types and model conventions |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-1/S1-T16-domain-value-types-and-model-conventions.md` |
| Stage or milestone | Stage 1 — [Identity and Authorization](../../plans/stage-1-identity.md) |
| Task type | feature |
| Risk tier | Standard |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | None directly. Later Admin and Business resources consume these types through their own issues; Filament fields for them are S2-T02's |
| Affected application areas and layers | Domain value types and enums (`DestinationCode`, geographic point, IANA timezone), casts and validation rules, shared model conventions, the morph-alias map and its enforcement, the translatable and model-states package foundations (first owner per [dependencies-and-compatibility.md §4.1](../../development/dependencies-and-compatibility.md#41-selected-packages)), architecture and unit tests |

## Objective and context

- **Desired outcome:** the shared value domains that Stage 1–2 schemas need exist once and are enforced in code and in PostgreSQL: the `DestinationCode` enum with its eight values in source order and a reusable database CHECK, a longitude-first WGS84 point type with bounds validation and a `geography(Point,4326)` cast, IANA timezone validation, the translatable foundation keyed `es`/`en`/`fr` with `en` fallback, the model-states foundation, the identity-column and morph-alias conventions, and enforced stable morph aliases. No destinations table exists.
- **Relevant existing architecture:** [localization-geography-and-accessibility.md §3.2](../../architecture/localization-geography-and-accessibility.md#32-translatable-content), [§4.1](../../architecture/localization-geography-and-accessibility.md#41-destinationcode), [§4.2](../../architecture/localization-geography-and-accessibility.md#42-geographic-storage-and-validation), [§5.1](../../architecture/localization-geography-and-accessibility.md#51-timezones-and-schedules); [data-model.md §3.1](../../architecture/data-model.md#31-source-abbreviations-and-their-postgresql-meaning), [§3.3](../../architecture/data-model.md#33-shared-value-domains), [§3.5](../../architecture/data-model.md#35-morph-aliases); [repository-conventions.md §5](../../development/repository-conventions.md#5-models-policies-and-filament-resources), [§7](../../development/repository-conventions.md#7-database-conventions), [§11](../../development/repository-conventions.md#11-tooling-ownership).
- **Source authority:** [SPEC][spec] L42 (content languages), L105 (conventions: `tr`, enums as text with CHECK, state classes, UTC, IANA names, morphs), L158 (`DestinationCode` order, labels/colours/icon, no destinations table, geography, bounds, meters), L164 (IANA timezones), L170 and L226 (allowlisted morph aliases).
- **Behaviour that must be preserved:** PostgreSQL-only features used directly (P-D5); the dictionary owns columns (P-D13); `public_id` ULID conventions belong to S1-T01 under OQ-55a; package ownership follows the dependency inventory's first owners.
- **Applicable approved decisions:** P-D5, P-D13, P-D14.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S0-T03](../stage-0/S0-T03-postgresql-baseline-and-extensions.md), [S0-T06](../stage-0/S0-T06-quality-tooling-and-test-harness.md) |
| Own stage entry | STAGE-1-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S1-T17](S1-T17-business-and-category-foundation.md), [S1-T18](S1-T18-approval-request-schema-and-signup-contract.md), [S2-T01](../stage-2/S2-T01-money-schedules-and-geospatial-queries.md), [S2-T02](../stage-2/S2-T02-translatable-markdown-and-map-fields.md), [S2-T04](../stage-2/S2-T04-tag-dictionary.md), [S2-T06](../stage-2/S2-T06-catalog-content-foundation.md) |
| Direct Class B decisions | OQ-06 — `DestinationCode` labels, colours and icon |
| Resolution points | OQ-06: "Ready: S1-T16" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-01 and VER-02 (acceptance of `spatie/laravel-translatable` and `spatie/laravel-model-states` as first owner); VER-03 (PostGIS availability is consumed from S0-T03) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL verification environment for the manual checks |
| Prerequisite changes present in the authorized base | To be confirmed at intake: PostgreSQL baseline with PostGIS (S0-T03) and the test harness (S0-T06) integrated |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated (including OQ-01 decided at S0-T03) |

**OQ-06 detail.** Invariant: eight codes in fixed order, DB CHECK, no destinations table (register row). Component for this issue: the labels, colours and icon SPEC attributes to an "existing" enum that is absent from the repository. Required future evidence: the operator's recorded labels (per supported locale where applicable), colours and icon. Boundary pending the decision: the issue cannot become Ready; no label, colour or icon is invented, and the enum's code values and order — which are source-fixed — are not reopened.

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - `DestinationCode` backed enum: `tijuana`, `rosarito`, `ensenada`, `mexicali`, `tecate`, `san-felipe`, `san-quintin`, `ruta-del-vino`, in that order, with the OQ-06-approved labels, colours and icon; a reusable migration-level CHECK expression over these values for table owners.
  - A geographic point value type: longitude first, latitude in [-90, 90], longitude in [-180, 180], WGS84; a cast to and from PostGIS `geography(Point,4326)`; rejection of out-of-range or swapped input at the action boundary.
  - IANA timezone validation (names only; offsets and abbreviations rejected) and the convention that timezones are stored as text.
  - Translatable foundation: install and accept `spatie/laravel-translatable`; the convention that `tr` columns are `jsonb` keyed only `es`, `en`, `fr` with `en` content fallback; validation rejecting unknown keys.
  - Model-states foundation: install and accept `spatie/laravel-model-states`; the convention that domain owners define their own state classes and transitions.
  - Shared model conventions: strict-mode compatibility, text-backed enums with CHECK, UTC timestamps, recording (not deciding) the application-owned `bigint` identity-generation strategy approved under OQ-55h ([data-model.md §3.1](../../architecture/data-model.md#31-source-abbreviations-and-their-postgresql-meaning)), and the morph-alias naming convention with an enforced alias map.
- **Explicitly excluded:**
  - Money value type and opening-hours schedules (S2-T01); `ST_DWithin` query helpers (S2-T01).
  - Translatable, Markdown and map Filament fields (S2-T02).
  - `spatie/laravel-sluggable` (first owner S1-T17).
  - `public_id` ULID generation and representation (S1-T01; OQ-55a).
  - Any domain state machine, table or column, and `elevation_m` representation (OQ-55d, S1-T17).
  - A destinations table, in any form.
- **Preserved behaviour:** tables created before this issue lands (for example `users` by S1-T01, which does not depend on S1-T16) are not rewritten; historical migrations stay unchanged.
- **Expected deliverables:** enum, value types, casts, validation rules, CHECK helper, package acceptance records, conventions recorded in the scope freeze's documentation location, unit, architecture and PostgreSQL tests.
- **Authorized documentation changes:** to be fixed by the scope freeze; expected: the compatibility register entries for the two packages and, if the freeze authorizes it, the recorded morph-alias and identity conventions in [repository-conventions.md](../../development/repository-conventions.md).
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | `DestinationCode` has exactly the eight source values in source order; its case order is observable and tested | [SPEC][spec] L158 |
| FR-02 | `DestinationCode` labels, colours and icon are exactly those approved under OQ-06; none is added before the decision | [SPEC][spec] L158; OQ-06 |
| FR-03 | A reusable CHECK expression constrains any `destination` text column to the eight values; no destinations table or foreign key exists | [SPEC][spec] L158; [DM §3.3](../../architecture/data-model.md#33-shared-value-domains) |
| FR-04 | The point type stores longitude first in WGS84, rejects latitude outside [-90, 90] and longitude outside [-180, 180], and round-trips through `geography(Point,4326)` without coordinate swap or precision loss beyond PostGIS storage | [SPEC][spec] L158; [LOC §4.2](../../architecture/localization-geography-and-accessibility.md#42-geographic-storage-and-validation) |
| FR-05 | Timezone validation accepts IANA names and rejects offsets, abbreviations and unknown names | [SPEC][spec] L105, L164 |
| FR-06 | `tr` attributes accept only `es`, `en`, `fr` keys; a missing requested language falls back to `en`; Spanish-at-publication enforcement is left to publication owners | [SPEC][spec] L42, L105 |
| FR-07 | `spatie/laravel-translatable` and `spatie/laravel-model-states` pass the acceptance procedure (stable resolution, review, audit, upstream migration review where any) before use | [DEP §6](../../development/dependencies-and-compatibility.md#6-acceptance-procedure); VER-01, VER-02 |
| FR-08 | Polymorphic columns store only aliases from an enforced map; persisting a morph to an unmapped model fails | [SPEC][spec] L170, L226; [DM §3.5](../../architecture/data-model.md#35-morph-aliases) |
| FR-09 | At integration, every morph-target model already present in the authorized base receives its alias; later model owners register their aliases following the recorded convention | [DM §3.5](../../architecture/data-model.md#35-morph-aliases) |
| FR-10 | The model conventions record the identity-generation strategy approved under OQ-55h (this issue does not decide it, and no other schema owner waits for this issue to obtain it) and the alias naming convention for later table owners; existing migrations are not rewritten, and any inconsistency with an already-integrated table is reported as a decision | [DM §3.1](../../architecture/data-model.md#31-source-abbreviations-and-their-postgresql-meaning); [repository-conventions.md §7](../../development/repository-conventions.md#7-database-conventions) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- Creates no domain table. Provides the CHECK expression and the geography column convention consumed by table owners (`businesses` S1-T17, catalog tables S2-T06…S2-T11).
- Any package migration of the two accepted packages is reviewed against the dictionary (VER-02); neither is expected to own application tables.
- PostGIS is consumed from S0-T03; this issue does not create extensions.

### Models and casts

Casts for `DestinationCode` (text), the point type (`geography(Point,4326)`) and translatable attributes; state-class base conventions for owners. Casts reject invalid values before persistence.

### Relationships

Morph-alias map only; no relationships are defined.

### Constraints and indexes

The `destination` CHECK expression; the convention that geography columns get a GiST index where SPEC lists one (created by each table owner).

### Services and actions

Validation rules usable at action boundaries for destination, coordinates, timezone and translation keys; invalid input is rejected in the action, not only in forms ([LOC §8](../../architecture/localization-geography-and-accessibility.md#8-failure-boundaries)).

### Authorization and ownership

Not applicable — value types carry no authorization.

### Filament resources and UI behaviour

Not applicable — UI fields are S2-T02's.

### Events and jobs

Not applicable.

### External integrations

Not applicable; no remote geo API.

### Cache and consistency

Not applicable.

### Privacy and security

- The point type is for venue and place locations; it provides no mechanism to persist traveler precise location (forbidden by [LOC §4.3](../../architecture/localization-geography-and-accessibility.md#43-location-privacy)).
- Morph-map enforcement prevents class-name injection into polymorphic columns.

### Accessibility

Not applicable — no UI. Labels approved under OQ-06 must be textual (not colour-only) when later displayed; that check belongs to the displaying resource.

### Localization and formatting

`DestinationCode` labels are localized as the OQ-06 decision specifies; content-language keys are `es`/`en`/`fr` only.

## Ordered implementation tasks

1. Confirm OQ-06 is decided and S0-T03/S0-T06 are integrated.
2. Accept the translatable and model-states packages through the acceptance procedure (FR-07).
3. Implement `DestinationCode` with approved presentation and the CHECK helper (FR-01…FR-03).
4. Implement the point type, cast and bounds validation (FR-04).
5. Implement timezone and translation-key validation (FR-05, FR-06).
6. Record identity and morph-alias conventions; enforce the alias map and register aliases for models present in the base (FR-08…FR-10).
7. Add unit, architecture and PostgreSQL tests; record evidence.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | `DestinationCode` lists exactly the eight values in source order | Unit test asserting the ordered case list | Test output | FR-01 |
| AC-02 | Each case's label, colour and icon match the OQ-06 decision record; no case lacks one | Unit test against the decision record | Test output; decision reference | FR-02 |
| AC-03 | On PostgreSQL, a fixture table using the CHECK helper accepts each code and rejects `la-paz`, an empty string and wrong case | Automated (PHP 8.3, SQLite in-memory): constraint test (PostgreSQL-only parts skip on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; expected: each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; evidence: redacted psql transcript | Test output; operator-recorded redacted psql transcript | FR-03 |
| AC-04 | No migration creates a destinations table or a foreign key to one | Migration and schema review | Schema listing | FR-03 |
| AC-05 | A point (-116.6, 31.87) round-trips through a fixture `geography(Point,4326)` column unchanged in order; latitude 91, longitude 181 and swapped pairs outside bounds are rejected at the action boundary | Automated (PHP 8.3, SQLite in-memory): unit and pgsql-group tests that skip on SQLite and run in the operator's manual PostgreSQL check. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the stated coordinate round trip and `ST_DWithin` query on PostGIS; expected: stored order, bounds and distances behave as the criterion states; evidence: query output and `EXPLAIN` showing the geography predicate | Test output; operator-recorded query output and `EXPLAIN` showing the geography predicate | FR-04 |
| AC-06 | `America/Tijuana` is accepted; `UTC-8`, `PST` and `Mars/Base` are rejected | Unit tests | Test output | FR-05 |
| AC-07 | A translatable fixture rejects a `de` or `es_MX` key and returns the `en` value when `fr` is missing | Unit tests | Test output | FR-06 |
| AC-08 | Both packages have resolution, licence/maintenance review and audit evidence recorded in the compatibility register | Documentation and command review | Register entries; audit output | FR-07 |
| AC-09 | Persisting a morph relation to a model without an alias fails; persisted `*_type` values are aliases, never class names | Automated (PHP 8.3, SQLite in-memory): unit/pgsql-group tests that skip on SQLite and run in the operator's manual PostgreSQL check with a fixture morph | Test output | FR-08 |
| AC-10 | Every morph-target model present in the base at integration has an alias, and the convention for identity columns and aliases is recorded | Architecture test enumerating models; documentation review | Test output; recorded convention | FR-09, FR-10 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Enum order and presentation, bounds, timezone and translation-key validation (AC-01, AC-02, AC-05…AC-07) |
| Architecture tests | yes | Morph-alias coverage of existing models; value types free of framework UI dependencies (AC-10) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | no | No HTTP surface |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | CHECK enforcement and geography round-trip on real PostgreSQL by the operator (AC-03, AC-05, AC-09) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour |
| Filament / Livewire | no | No UI; fields are S2-T02's |
| Concurrency | no | No concurrent behaviour |
| External integration fakes | no | No external service |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | Review that no destinations table exists and conventions are recorded (AC-04, AC-10) |
| Accessibility | no | No user interface |
| Dependency acceptance | yes | First owner of `spatie/laravel-translatable` and `spatie/laravel-model-states` (AC-08; VER-01, VER-02) |
| Filament Blueprint | not required | No Filament resource, page, schema, table or action |
| Security audit | not required | Standard tier; no authorization, panel access or tenancy surface |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-06 | B | Ready: S1-T16 | No presentation invented; code values and order fixed by source |
| OQ-55h (related; not a blocker of this issue) | B | Before the first affected schema-owning issue becomes Ready | Recorded in conventions as decided; not decided here |
| RISK-01 | — | — | Early Stage 1 decision; S1-T17 and Stage 2 wait on this issue |

Remaining assumptions: S1-T01 may integrate before this issue (no graph edge between them); FR-10 covers consistency without rewriting its migration. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; this specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | No domain migration; package migrations (if any) run before the first consuming table (S1-T17) |
| Additive changes | New code, packages and conventions only |
| Backfills | Not applicable — no existing data uses these types |
| Data integrity | CHECK and casts prevent invalid destinations and coordinates once owners adopt them |
| Environment and configuration | None |
| Cache and configuration refresh | Configuration cache rebuilt after the packages are installed |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Safe until S1-T17 or Stage 2 tables use the types; afterwards rollback would orphan casts and is not isolated |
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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [localization-geography-and-accessibility.md](../../architecture/localization-geography-and-accessibility.md); [data-model.md §3](../../architecture/data-model.md#3-conventions) |
| Stage plan | [stage-1-identity.md](../../plans/stage-1-identity.md) |
| Related issues | [S0-T03](../stage-0/S0-T03-postgresql-baseline-and-extensions.md), [S0-T06](../stage-0/S0-T06-quality-tooling-and-test-harness.md) (prerequisites); [S1-T17](S1-T17-business-and-category-foundation.md), [S1-T18](S1-T18-approval-request-schema-and-signup-contract.md), [S2-T01](../stage-2/S2-T01-money-schedules-and-geospatial-queries.md), [S2-T02](../stage-2/S2-T02-translatable-markdown-and-map-fields.md), [S2-T04](../stage-2/S2-T04-tag-dictionary.md), [S2-T06](../stage-2/S2-T06-catalog-content-foundation.md) (direct dependents); [S1-T01](S1-T01-user-identity.md) (ULID convention, OQ-55a) |
| Related specifications | [S0-T03](../stage-0/S0-T03-postgresql-baseline-and-extensions.md); [S0-T06](../stage-0/S0-T06-quality-tooling-and-test-harness.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | [dependencies-and-compatibility.md](../../development/dependencies-and-compatibility.md) register entries; [repository-conventions.md](../../development/repository-conventions.md) only as the scope freeze authorizes |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
