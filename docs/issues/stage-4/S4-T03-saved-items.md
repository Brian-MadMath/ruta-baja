# S4-T03 — Saved items

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S4-T03 |
| Title | Saved items |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-4/S4-T03-saved-items.md` |
| Stage or milestone | Stage 4 — [Travel and privacy](../../plans/stage-4-travel-and-privacy.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Account (Travel / Saved items: list and view; save and remove); Admin (Travelers / Saved items support metadata); public guest flow |
| Affected application areas and layers | `saved_items` table and model; owner-scoped save and remove services; target allowlist and availability display through `PublishedCatalog`; Account and Admin surfaces |

## Objective and context

- **Desired outcome:** travelers and guests can save allowlisted published catalog records once per owner and remove them. Saved items are owner-isolated, deduplicated by two partial unique indexes (one per owner column) and show availability from a live eligibility check, never the live details of an ineligible record.
- **Relevant existing architecture:** [travelers-trips-and-sharing.md §4.7](../../architecture/travelers-trips-and-sharing.md#47-saved-items); [data-model.md — saved_items](../../architecture/data-model.md#saved_items); [filament-panels-and-resources.md §9.3](../../architecture/filament-panels-and-resources.md#93-account-panel).
- **Source authority:** [SPEC][spec] L226 (saved items, allowlist, partial unique indexes), L210 (owner XOR), L330–332 (matrix), L397, L399.
- **Behaviour that must be preserved:** owner XOR; deduplication per owner and target; claims later deduplicate against these indexes (S4-T09); eligibility through `PublishedCatalog` only.
- **Applicable approved decisions:** A-07, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S2-T07](../stage-2/S2-T07-business-profiles.md), [S2-T08](../stage-2/S2-T08-places.md), [S2-T09](../stage-2/S2-T09-experiences.md), [S2-T10](../stage-2/S2-T10-events-and-occurrences.md), [S2-T11](../stage-2/S2-T11-offers.md), [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S4-T01](S4-T01-visitor-identity-and-owner-context.md) |
| Own stage entry | STAGE-4-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S4-T09](S4-T09-guest-data-claim.md), [S4-T10](S4-T10-privacy-requests-and-export.md) |
| Direct Class B decisions | OQ-50, OQ-55a, OQ-55h |
| Resolution points | OQ-50: "Ready: each listed issue's admin traveler surface"; OQ-55a: "Before **any** affected table-owning issue becomes Ready. S1-T19 does not depend on S1-T01, so S1-T01 is not assumed to come first". OQ-55h: "Before the first affected schema-owning issue becomes Ready" (consumed here from the earlier Stage 1 decision) |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S2-T07](../stage-2/S2-T07-business-profiles.md), [S2-T08](../stage-2/S2-T08-places.md), [S2-T09](../stage-2/S2-T09-experiences.md), [S2-T10](../stage-2/S2-T10-events-and-occurrences.md), [S2-T11](../stage-2/S2-T11-offers.md), [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S4-T01](S4-T01-visitor-identity-and-owner-context.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-50 | Admin authority does not justify exposing traveler data | The Admin Saved items support-metadata field set | Decision record; rendered-field test | No admin field beyond identifiers |
| OQ-55a | Unique, immutable public ULID on externally addressable records; `event_id` ULID | `saved_items.public_id` | Decision; uniqueness test | No ULID type chosen |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - `saved_items` migration and model per the dictionary.
  - Owner-scoped save (idempotent for an existing pair) and remove services.
  - Target allowlist: published Business, Place, Experience, Event and Offer aliases as the scope freeze confirms from the dictionary.
  - Availability display through `PublishedCatalog`.
  - Account Saved items resource and Admin support-metadata view.
- **Explicitly excluded:**
  - Claim deduplication (S4-T09).
  - Export (S4-T10), erasure (S4-T11), purge (S4-T12).
  - Recommendations or AI use of saved items (Phase 2).
- **Preserved behaviour:** S4-T01 `OwnerContext`; S3-T07 eligibility.
- **Expected deliverables:** migration, model, services, surfaces, tests, security-audit record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Each saved item has exactly one owner (`user_id` or `visitor_id`) | [SPEC][spec] L210, L226 |
| FR-02 | `saveable_type` is an allowlisted catalog alias and the target is eligible through `PublishedCatalog` at save time | [SPEC][spec] L226 |
| FR-03 | A user owns at most one saved item per target and a visitor at most one per target, enforced by partial unique indexes on (user_id, type, id) where user_id is set and (visitor_id, type, id) where visitor_id is set | [SPEC][spec] L226; [DM](../../architecture/data-model.md#saved_items) |
| FR-04 | Saving an already-saved target returns the existing item without error or duplicate | [SPEC][spec] L226 |
| FR-05 | Listing shows availability from a live eligibility check; an ineligible target shows as unavailable without live details | [SPEC][spec] L226; [TRV §4.7](../../architecture/travelers-trips-and-sharing.md#47-saved-items) |
| FR-06 | Only the owner can list or remove their saved items; forged IDs from another owner are denied | [SPEC][spec] L397 |
| FR-07 | Admins see only the OQ-50 field set; businesses have no access | OQ-50 |
| FR-08 | `public_id` is unique and immutable in the OQ-55a representation | OQ-55a |
| FR-09 | The Account Saved items resource offers the source filters target type, destination and age, the stats total, available and unavailable (availability from the live `PublishedCatalog` check) and a target preview, narrowed to the owner; the Admin view shows the same filters and stats over the OQ-50 field set only | [SPEC][spec] L331; [FIL §9.3](../../architecture/filament-panels-and-resources.md#93-account-panel); [FIL §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel); OQ-50 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- Migration per the dictionary; `id` per OQ-55h; two partial unique indexes and owner indexes.
- Partial unique indexes are supported by SQLite and PostgreSQL; the owner XOR CHECK is tested on both where portable and driver-guarded otherwise.

### Models and casts

- `SavedItem` with `saveable` morph restricted to the allowlist.

### Relationships

Morph to catalog record; no FK on the polymorphic target.

### Constraints and indexes

- Owner XOR; two partial unique indexes.

### Services and actions

- `SaveItem` (insert or return existing inside a transaction); `RemoveSavedItem`.

### Authorization and ownership

- Owner through `OwnerContext`; Admin read-only support view.

### Filament resources and UI behaviour

- Account Travel / Saved items list with target preview and availability; Admin support view.

### Events and jobs

Not applicable.

### External integrations

Not applicable.

### Cache and consistency

- No saved-item data in shared caches.

### Privacy and security

- Saved items are personal data; no logging of lists.

### Accessibility

- Availability conveyed in text; VER-11.

### Localization and formatting

- Labels per S1-T12.

## Ordered implementation tasks

1. Confirm prerequisites and OQ-50, OQ-55a decided; confirm the allowlist from the dictionary at scope freeze.
2. Add migration, model and indexes (FR-01, FR-03, FR-08).
3. Implement save and remove services with allowlist and eligibility checks (FR-02, FR-04, FR-06).
4. Implement availability display (FR-05).
5. Build Account and Admin surfaces (FR-07).
6. Add tests, list manual PostgreSQL checks and run the security audit last.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | A saved item with both or neither owner fails to insert; the service always sets the `OwnerContext` owner | Automated (PHP 8.3, SQLite in-memory): service and constraint tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, insert saved items with both owners null and both set; expected: both fail with the owner-XOR CHECK violation; evidence: redacted psql transcript | Test output; operator-recorded violations | FR-01 |
| AC-02 | Saving a non-allowlisted type or an ineligible target is rejected | Automated (PHP 8.3, SQLite in-memory): feature tests | Test output | FR-02 |
| AC-03 | A second insert for the same user and target fails at the database; the same target saved by a different user and by a visitor succeeds | Automated (PHP 8.3, SQLite in-memory): constraint tests on SQLite partial indexes. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, repeat the duplicate saves the criterion describes directly with SQL; expected: the duplicate fails with a unique violation and one row remains; evidence: redacted psql transcript | Test output; operator-recorded output | FR-03 |
| AC-04 | Saving an already-saved target through the service returns the existing row and the row count is unchanged | Automated (PHP 8.3, SQLite in-memory): feature test | Row counts | FR-04 |
| AC-05 | After the target is suspended, the saved item lists as unavailable without live details | Automated (PHP 8.3, SQLite in-memory): feature test changing eligibility | Rendered output assertions | FR-05 |
| AC-06 | Owner A cannot list or remove owner B's saved item through direct URL, Livewire or the service | Automated (PHP 8.3, SQLite in-memory): feature and Livewire tests | Test output | FR-06 |
| AC-07 | A permitted admin sees only OQ-50 fields; a business user is denied | Automated (PHP 8.3, SQLite in-memory): Filament tests | Rendered field list | FR-07 |
| AC-08 | Duplicate `public_id` fails; `public_id` cannot change | Automated (PHP 8.3, SQLite in-memory): model and constraint tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, insert a duplicate `public_id`; expected: it fails with a unique violation (SQLSTATE 23505); evidence: redacted psql transcript | Test output; operator-recorded definition | FR-08 |
| AC-09 | An owner's list filters by each listed field and its stats count only the owner's items, with an unpublished target counted as unavailable and previewed without live details; the Admin view renders no field outside the OQ-50 set | Automated (PHP 8.3, SQLite in-memory): Filament tests for both panels with seeded owners and an unpublished target | Test output | FR-09 |
| AC-10 | Each application-owned identity column this issue creates (`saved_items.id`) uses exactly the identity generation recorded in the approved OQ-55h decision record; package-owned tables are not inspected or changed; the same inspection shows every index and unique constraint the [dictionary](../../architecture/data-model.md#5-application-owned-tables) lists for these tables | Migration review: each listed migration declares the identity method the OQ-55h decision record names (SQLite in-memory runs cannot establish PostgreSQL identity behaviour). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and query `information_schema.columns` (`is_identity`, `identity_generation`) and `pg_attribute.attidentity` for the `id` column of `saved_items`; expected: every listed column is an identity column with the generation the OQ-55h decision record names, and none is a plain sequence default; evidence: redacted query output citing the decision record | Review record; operator-recorded identity query output with the OQ-55h decision reference | FR-01; OQ-55h |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | no | Logic is covered by feature tests |
| Architecture tests | yes | Service extends the owner-scoped base |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-08 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | Owner XOR CHECK where not portable (AC-01) |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | XOR, partial uniqueness and identity on PostgreSQL (AC-01, AC-03, AC-08); identity generation of `saved_items.id` against the OQ-55h decision record (AC-10) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour |
| Filament / Livewire | yes | Account and Admin surfaces |
| Concurrency | yes | Two concurrent saves of the same target by one owner end with one row. Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | no | None |
| Authorized sandbox | no | Not applicable |
| Other manual verification | no | No other manual checks |
| Accessibility | yes | VER-11 checks of the list |
| Dependency acceptance | no | No new package |
| Filament Blueprint | no | Not large UI work (one list resource and a read-only view); the guidelines apply during implementation |
| Security audit | yes | High-risk owner isolation; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-50 | B | Ready: each listed issue's admin traveler surface | No admin field beyond identifiers |
| OQ-55a | B | Before **any** affected table-owning issue becomes Ready. S1-T19 does not depend on S1-T01, so S1-T01 is not assumed to come first | No ULID type chosen |
| [OQ-55h](../../decisions/open-questions-and-risks.md#38-physical-database-representations) | B | Before the first affected schema-owning issue becomes Ready — in practice one of the Stage 1 schema owners (S1-T01, S1-T17, S1-T18, S1-T19); this issue is a direct owner in the register and consumes that earlier answer | This issue owns application bigint identity columns (`saved_items.id`); it applies the approved identity-generation answer and does not choose `GENERATED ALWAYS` or `GENERATED BY DEFAULT` itself; package-owned tables are not affected. Production identity behaviour is verified manually on PostgreSQL by the identity AC |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | After `visitors` and the catalog tables |
| Additive changes | New table only |
| Backfills | Not applicable |
| Data integrity | Partial unique indexes from the first deployment |
| Environment and configuration | None |
| Cache and configuration refresh | None |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Hiding the resource is safe |
| Manual operational verification | Operator runs the PostgreSQL checks of AC-01, AC-03 and AC-08 |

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
| Architecture references | [travelers-trips-and-sharing.md §4.7](../../architecture/travelers-trips-and-sharing.md#47-saved-items); [data-model.md — saved_items](../../architecture/data-model.md#saved_items) |
| Stage plan | [stage-4-travel-and-privacy.md](../../plans/stage-4-travel-and-privacy.md) |
| Related issues | [S3-T07](../stage-3/S3-T07-published-catalog-eligibility.md), [S4-T01](S4-T01-visitor-identity-and-owner-context.md), [S4-T09](S4-T09-guest-data-claim.md) (claim deduplication), [S4-T10](S4-T10-privacy-requests-and-export.md), [S4-T11](S4-T11-account-deletion-and-erasure.md), [S4-T12](S4-T12-retention-policy-and-purge-jobs.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
