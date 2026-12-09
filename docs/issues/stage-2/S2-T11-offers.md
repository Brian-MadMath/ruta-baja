# S2-T11 — Offers

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S2-T11 |
| Title | Offers |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-2/S2-T11-offers.md` |
| Stage or milestone | Stage 2 — [Catalog and taxonomy](../../plans/stage-2-catalog.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin (Offers resource: all offers) and Business (Offers resource: own offers, approved businesses only). Not the Account panel |
| Affected application areas and layers | Migration for `offers`; `Offer` model (money pairs, discount fields, optional target references, shared catalog conventions from S2-T06); `Offer` policy; draft create/update actions with target ownership and price/discount consistency validation; derivation of an offer's effective location and timezone from its target or business; Admin and Business Offers resources; offers relation surfaces on Place, Experience and Event view pages; factories for isolated tests |

## Objective and context

- **Desired outcome:** the source-defined `offers` table exists with every constraint and index; admins and approved businesses create and edit offer drafts within their ownership; an offer has at most one target (Place, Experience or Event) or none (business-wide); targets are same-owner except public Places; monetary values are integer minor units with paired currency; discount and amount fields agree according to the decided `discount_type` rule; location and timezone are inherited from the target or the business; nothing is published.
- **Relevant existing architecture:** [data-model.md — offers](../../architecture/data-model.md#offers) and [shared catalog content columns](../../architecture/data-model.md#shared-catalog-content-columns); [catalog-and-taxonomy.md §4.3](../../architecture/catalog-and-taxonomy.md#43-ownership-and-reference-rules), [§4.5](../../architecture/catalog-and-taxonomy.md#45-offers), [§4.8](../../architecture/catalog-and-taxonomy.md#48-monetary-and-price-fields); [localization-geography-and-accessibility.md §5.2](../../architecture/localization-geography-and-accessibility.md#52-money); [filament-panels-and-resources.md §9](../../architecture/filament-panels-and-resources.md#9-resource-matrix).
- **Source authority:** [SPEC][spec] L140, L146 (offers: "Discount and amount fields must agree; at most one target, or business-wide. Location and timezone inherit from the target or business. No cross-owner links except public Places. Commercial terms and dates need review"), L164 (money), L324 (resource groups, filters, stats, relations), L397, L402 (currency normalization tests).
- **Behaviour that must be preserved:** at most one target; no cross-owner targets except public Places; no floats and no conversion assumptions; `conditions` NOT NULL; no own location or timezone columns; Stage 2 content stays non-public; banner media is not processed here.
- **Applicable approved decisions:** P-D13, A-03, A-08, B1-F06, B1-F12.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S2-T01](S2-T01-money-schedules-and-geospatial-queries.md), [S2-T03](S2-T03-category-taxonomies.md), [S2-T04](S2-T04-tag-dictionary.md), [S2-T06](S2-T06-catalog-content-foundation.md), [S2-T08](S2-T08-places.md), [S2-T09](S2-T09-experiences.md), [S2-T10](S2-T10-events-and-occurrences.md) |
| Own stage entry | STAGE-2-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S3-T05](../stage-3/S3-T05-content-submission-and-first-publication.md), [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S3-T08](../stage-3/S3-T08-media-library-and-image-processing.md), [S3-T12](../stage-3/S3-T12-internal-admin-notes.md), [S4-T02](../stage-4/S4-T02-trips-days-and-items.md), [S4-T03](../stage-4/S4-T03-saved-items.md), [S5-T08](../stage-5/S5-T08-admin-mcp-server.md) |
| Direct Class B decisions | OQ-11a, OQ-11c, OQ-40, OQ-55a, OQ-55b, OQ-55e, OQ-55h |
| Resolution points | OQ-11a: "Ready: S2-T06 (first affected)". OQ-11c: "Ready: S2-T11". OQ-40: "Ready: S1-T11 for business categories; each other taxonomy by its first consumer" — S2-T03, a prerequisite of this issue, takes the data-source decision for offer categories; this issue consumes it for readiness and additionally requires approved active offer-category data before real activation. OQ-55a: "Before **any** affected table-owning issue becomes Ready". OQ-55b: "Ready: S2-T01 (first affected value-type contract)". OQ-55e: "Ready: S2-T11 (with OQ-11c)" OQ-55h: "Before the first affected schema-owning issue becomes Ready"; this issue consumes the answer decided before the first affected owner and never selects its own strategy |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-11 (manual accessibility of both Offers resources) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | S2-T01 (money contract), S2-T03, S2-T04, S2-T06, S2-T08, S2-T09 and S2-T10 accepted and integrated; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-11a | Availability is on the instant-edit allowlist | `availability_status` values decided at S2-T06, consumed | S2-T06 decision reference; CHECK matching it | No values invented |
| OQ-11c | Discount and amount fields must agree | The `discount_type` value set, which determines the exact agreement rule | Recorded decision; CHECK and validation matching it | No discount type or agreement formula is chosen; the agreement rule is not implemented before the decision |
| OQ-40 | No invented seed values | Data source for initial **offer categories** | Recorded decision; approved data for real activation | Factories only in tests |
| OQ-55a | Unique, immutable public ULID | Representation of `offers.public_id` | Recorded decision | No storage type chosen |
| OQ-55h | Source-defined `bigint` identifiers preserved; internal `id` distinct from the public ULID (OQ-55a); no rule imposed on upstream package migrations without package verification | The application-owned `bigint` identity-generation strategy (`GENERATED ALWAYS` versus `GENERATED BY DEFAULT`) for the `id` columns of the tables this issue creates | The recorded decision; migrations and tests showing the decided strategy on each created table | The issue cannot become Ready before the decision; no strategy is chosen here |
| OQ-55b | Integer minor units | Width of `amount_minor` and `original_amount_minor`, decided at S2-T01 and consumed | S2-T01 decision reference | No width chosen here |
| OQ-55e | Discount and amount agree | Representation of `discount_value`, decided with OQ-11c | Recorded decision; column matching it | No representation chosen |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - The `offers` table: shared columns under S2-T06 conventions plus every offer-specific column, CHECK and index (including the at-most-one-target CHECK, `ends_at ≥ starts_at`, money constraints, (starts_at, ends_at), (business_id, state)).
  - `Offer` model and canonical `Offer` policy.
  - Draft create and update actions with target ownership validation, money pairing and the OQ-11c agreement rule.
  - Derivation of effective location and timezone from the target or, for a business-wide offer, from the business.
  - Admin and Business Offers resources; offers relation surfaces on the Place (S2-T08), Experience (S2-T09) and Event (S2-T10) view pages.
- **Explicitly excluded:**
  - Offer `banner` media and processing (S3-T08); media relation manager (S3-T08).
  - Review of commercial terms and dates, publication, updates, instant edits, archive (S3-T05, S3-T06, S3-T13); eligibility (S3-T07).
  - Currency conversion, redemption tracking, bookings, payments.
  - Full-text columns (S5-T04).
- **Preserved behaviour:** S2-T08 public-place protection; target issues' ownership; S1-T04 admission; S2-T06 shared semantics.
- **Expected deliverables:** migration, model, policy, draft actions, inheritance logic, resources and relation surfaces, factories, tests in the acceptance criteria.
- **Authorized documentation changes:** to be fixed by the scope freeze; expected only recording of the OQ-11c/OQ-55e decisions where the gate directs. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | `offers` is created with the shared columns and every offer-specific column, NOT NULL rule (`conditions`), CHECK and index from the dictionary | [SPEC][spec] L140, L146; [DM — offers](../../architecture/data-model.md#offers) |
| FR-02 | At most one of `place_id`, `experience_id`, `event_id` is set, enforced by a database CHECK; none set means a business-wide offer | [SPEC][spec] L146 |
| FR-03 | `business_id` is NOT NULL and set server-side from `BusinessContext` for business users; admins choose an existing business; posted IDs are never trusted | [SPEC][spec] L77, L140 |
| FR-04 | A target Experience or Event must belong to the offer's business; a target Place must belong to the offer's business or be a public Place; any other target is rejected | [SPEC][spec] L146; [CAT §4.3](../../architecture/catalog-and-taxonomy.md#43-ownership-and-reference-rules) |
| FR-05 | `amount_minor` and `original_amount_minor` are integers ≥ 0; `amount_minor` is paired with `currency` (MXN/USD/EUR); no floats and no conversion | [SPEC][spec] L164; [LOC §5.2](../../architecture/localization-geography-and-accessibility.md#52-money) |
| FR-06 | `discount_type`, `discount_value` and the amount fields agree according to the OQ-11c rule; an inconsistent combination is rejected | [SPEC][spec] L146; OQ-11c, OQ-55e |
| FR-07 | `starts_at`/`ends_at` are UTC with `ends_at ≥ starts_at` when both are set | [SPEC][spec] L105 |
| FR-08 | An offer has no location or timezone columns; its effective location and timezone are derived from its target, or from its business when business-wide, and are displayed accordingly | [SPEC][spec] L146 |
| FR-09 | Category (active offer category) and tags (existing dictionary) are validated server-side | [SPEC][spec] L154, L156 |
| FR-10 | Offers stay non-public; no submit, publish, archive or state-edit action | [CAT §7](../../architecture/catalog-and-taxonomy.md#7-workflow-responsibilities-by-stage); A-03 |
| FR-11 | Lists provide groups and filters for state, destination, dates and currency and stats total, active and pending, scoped per panel; relation surfaces for target and tags are scoped by parent and policy | [SPEC][spec] L324; [FIL §9](../../architecture/filament-panels-and-resources.md#9-resource-matrix) |
| FR-12 | Business A cannot view, edit, attach or bulk-act on Business B's offers, or target Business B's records, through any vector; pending, rejected and suspended businesses cannot reach the resource | [SPEC][spec] L77, L397 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Created here:** `offers` per [data-model.md — offers](../../architecture/data-model.md#offers).
- **Consumed:** `places` (S2-T08), `experiences` (S2-T09), `events` (S2-T10) via nullable FKs; offer category table (S2-T03); tags (S2-T04); `businesses` (S1-T17).
- **Deferred:** `search_*` columns (S5-T04); `banner` media (S3-T08).
- **Unresolved representations and values:** `public_id` (OQ-55a); `amount_minor`, `original_amount_minor` (OQ-55b); `discount_value` (OQ-55e); `discount_type` values (OQ-11c); `availability_status` values (OQ-11a).

### Models and casts

Shared conventions from S2-T06; translatable `name`, `summary`, `description`, `conditions` (required), `redemption_instructions`; UTC datetime casts; money through the S2-T01 contract; discount fields per OQ-11c/OQ-55e. Protected attributes: `business_id`, `state`, `published_at`, `content_version`.

### Relationships

Belongs to `Business`, an offer category and at most one of `Place`, `Experience`, `Event`; has tags. Accessibility assignments do not apply to offers (the accessibility featurable targets are Business, Place, Experience and Event). Media, approvals and other inverse relations are added by their owners.

### Constraints and indexes

`num_nonnulls(place_id, experience_id, event_id) <= 1`; `ends_at ≥ starts_at`; amounts ≥ 0; `amount_minor` paired with `currency`; currency values; the OQ-11c agreement CHECK where expressible in the database, otherwise in the action; destination and state CHECKs; unique `public_id`/`slug`; (starts_at, ends_at); (business_id, state); shared indexes. Cross-owner target rules are enforced in the action.

### Services and actions

- **Create/update offer draft.** Actor: admin (permission) or approved business user. Validation: FR-02, FR-04…FR-09. Transaction: offer row and tags atomically. Failure: rejection with a text error and no partial rows. No outbox event, no external effect.
- **Effective location and timezone.** A read-side derivation from the target or business; no data is copied onto the offer.

### Authorization and ownership

Canonical `Offer` policy shared by both panels; business scope via `BusinessContext`. The target's ownership is checked in the action; a target the user may not see is treated as non-existent.

### Filament resources and UI behaviour

Admin and Business Offers resources per [filament-panels-and-resources.md §9](../../architecture/filament-panels-and-resources.md#9-resource-matrix): list and view pages, slide-over create/edit, text badges, groups and filters (state, destination, dates, currency), stats (total, active, pending), target and tag relation surfaces; offers relation surfaces on the Place, Experience and Event view pages. Target selectors list only targets the user may link. The "active" stat is computed from dates and state without implying publication. Open presentation details are settled at the scope freeze; component APIs are verified against the installed version.

### Events and jobs

Not applicable — no outbox event or job.

### External integrations

Not applicable — no external service.

### Cache and consistency

No public cache. Inherited location and timezone are derived at read time, so a target's later change is reflected without copying.

### Privacy and security

Business A/B isolation for offers and targets; booking URLs restricted to the link-protocol allowlist recorded at S2-T02's scope freeze (consumed, not redefined); commercial terms remain non-public until reviewed in Stage 3.

### Accessibility

VER-11: labelled money, currency and discount fields; date inputs with timezone stated; target selector usable by keyboard and screen reader; slide-over focus handling; errors in text.

### Localization and formatting

Translatable fields (es/en/fr); money formatted by currency from integer minor units; dates shown in the inherited timezone; Spanish enforced only at publication (S3-T05).

## Ordered implementation tasks

1. Confirm prerequisites integrated and OQ-11a, OQ-11c, OQ-40, OQ-55a, OQ-55b, OQ-55e decided.
2. Create the `offers` migration and verify constraints with automated tests on SQLite in-memory, listing the PostgreSQL-only constraints as manual (PostgreSQL) checks (FR-01, FR-02, FR-05, FR-07).
3. Implement model, casts and policy (FR-03).
4. Implement draft actions with target ownership and the OQ-11c agreement rule (FR-04, FR-06, FR-09, FR-10).
5. Implement effective location and timezone derivation (FR-08).
6. Build the resources and relation surfaces (FR-11, FR-12).
7. Add constraint, ownership, currency, isolation and Filament tests; perform manual accessibility checks.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | The migrated table has every dictionary column, CHECK and index; a null `conditions`, a negative amount, an unpaired amount or currency, an unknown currency and `ends_at < starts_at` each fail at the database; schema inspection shows each application-owned `id` uses the identity generation decided under OQ-55h | Automated (PHP 8.3, SQLite in-memory): constraint test (PostgreSQL-only parts skip on SQLite). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and inspect the definitions (`\d+`, `pg_constraint`, `pg_indexes`); inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; expected: every column, nullability, default, CHECK, FK and index matches data-model.md (and each application-owned identity column matches the OQ-55h decision record where the criterion names it); each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; evidence: redacted schema listing, redacted psql transcript | Failing-insert output; identity-column definition with the OQ-55h decision reference; operator-recorded redacted schema listing, redacted psql transcript | FR-01, FR-05, FR-07; OQ-55h |
| AC-02 | An offer with two targets set fails at the database; an offer with none is accepted as business-wide | Automated (PHP 8.3, SQLite in-memory): feature tests, plus a pgsql-group constraint test that skips on SQLite. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL, then one valid value; expected: each invalid write fails with a CHECK or NOT NULL violation (SQLSTATE 23514 or 23502) and the valid value is accepted; evidence: redacted psql transcript | Test output; operator-recorded redacted psql transcript | FR-02 |
| AC-03 | A business user's offer is stored with its own `business_id` despite a forged value | Feature test | Test output | FR-03 |
| AC-04 | Targeting another business's Experience, Event or Place is rejected; targeting a same-owner record or a public Place is accepted for a draft | Feature tests with forged target IDs | Test output | FR-04 |
| AC-05 | Combinations of `discount_type`, `discount_value` and amounts that violate the OQ-11c rule are rejected and consistent ones accepted | Feature and constraint tests derived from the recorded decision | Test output | FR-06 |
| AC-06 | Currency values are normalized as the S2-T01 contract defines and amounts read back unchanged in minor units | Unit and feature tests | Test output | FR-05; L402 |
| AC-07 | An offer on an event shows the event's timezone; a business-wide offer shows the business's location and timezone; changing the target's timezone changes the offer's displayed timezone | Feature test | Test output | FR-08 |
| AC-08 | Inactive category, forged tag, free-text tag and invalid tag type are rejected | Feature tests | Test output | FR-09 |
| AC-09 | No submit, publish, archive or state-edit action exists; a direct `state` change is rejected | Filament action inventory; feature test | Test output | FR-10 |
| AC-10 | Lists show the source groups, filters and three stats scoped per panel; offers relation surfaces on Place, Experience and Event pages show only permitted offers | Filament interaction tests with two businesses | Test output | FR-11 |
| AC-11 | Business A cannot reach Business B's offers via guessed IDs, direct routes, Livewire requests, relation managers or bulk actions; pending, rejected and suspended businesses are denied | HTTP and Livewire tests | Test output per vector | FR-12; L397 |
| AC-12 | Manual accessibility checks pass on both resources | Manual verification (VER-11) | Checklist results | FR-11 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Money pairing, currency normalization and discount agreement logic (AC-05, AC-06) |
| Architecture tests | yes | Policy and model independence from the panel; target ownership checked in the action |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Ownership, target validation, inheritance, taxonomy and state protection (AC-02…AC-05, AC-07…AC-09) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | At-most-one-target CHECK, money and date CHECKs, FKs on real PostgreSQL by the operator (AC-01, AC-02) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis-dependent behaviour introduced |
| Filament / Livewire | yes | Scoping, relation surfaces and direct Livewire calls (AC-10, AC-11) |
| Concurrency | no | No source-defined concurrent workflow before Stage 3 |
| External integration fakes | no | No external service |
| Authorized sandbox | no | No external service |
| Other manual verification | yes | Accessibility (AC-12) |
| Accessibility | yes | VER-11 (AC-12) |
| Dependency acceptance | no | No new package; the money package is accepted by S2-T01 |
| Filament Blueprint | required | Substantive resources and relation surfaces on three parent pages; read-only planning after the scope freeze, or the P-D25 approved alternative. Large UI work under P-D49: a separate read-only Blueprint prompt |
| Security audit | required | High-risk: Admin and Business Offers resources, `Offer` policy, cross-owner target boundary, direct routes and Livewire. Run as the last step of the implementation run (P-D49); the audit changes nothing, and in-scope fixes are folded into the task commit |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-11a | B | Ready: S2-T06 (first affected) | Consumed |
| OQ-11c | B | Ready: S2-T11 | No discount type or rule invented |
| OQ-40 | B | Ready: S1-T11 for business categories; each other taxonomy by its first consumer | Factories only in tests |
| OQ-55a | B | Before **any** affected table-owning issue becomes Ready | No ULID storage choice |
| OQ-55h | B | Before the first affected schema-owning issue becomes Ready | No identity-generation strategy chosen here; the earlier approved answer is applied |
| OQ-55b | B | Ready: S2-T01 (first affected value-type contract) | Consumed |
| OQ-55e | B | Ready: S2-T11 (with OQ-11c) | No representation chosen |

Remaining assumptions: whether `original_amount_minor` is paired with `currency` is part of the OQ-11c agreement rule and is not assumed here. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; this specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | After `places`, `experiences`, `events` and the taxonomy migrations |
| Additive changes | New table only |
| Backfills | Not applicable |
| Data integrity | Target, money and date constraints enforced at the database; cross-owner rules in the action |
| Environment and configuration | None |
| Cache and configuration refresh | Clear route/configuration caches so the resources register |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Roll back the migration only before production offers exist; afterwards forward fixes only |
| Manual operational verification | Confirm both resources load and cross-owner targeting is refused |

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
| Architecture references | [data-model.md — offers](../../architecture/data-model.md#offers); [catalog-and-taxonomy.md §4.5](../../architecture/catalog-and-taxonomy.md#45-offers) |
| Stage plan | [stage-2-catalog.md](../../plans/stage-2-catalog.md) |
| Related issues | [S2-T08](S2-T08-places.md), [S2-T09](S2-T09-experiences.md), [S2-T10](S2-T10-events-and-occurrences.md) (targets); [S2-T01](S2-T01-money-schedules-and-geospatial-queries.md) (money); [S3-T08](../stage-3/S3-T08-media-library-and-image-processing.md) (banner media); [S3-T05](../stage-3/S3-T05-content-submission-and-first-publication.md), [S3-T06](../stage-3/S3-T06-published-content-updates-and-instant-edits.md) (review of commercial terms and dates) |
| Related specifications | [`docs/issues/stage-2/S2-T08-places.md`](S2-T08-places.md); [`docs/issues/stage-2/S2-T09-experiences.md`](S2-T09-experiences.md); [`docs/issues/stage-2/S2-T10-events-and-occurrences.md`](S2-T10-events-and-occurrences.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None expected; as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
