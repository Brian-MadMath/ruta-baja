# S4-T06 — Consent ledger

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S4-T06 |
| Title | Consent ledger |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-4/S4-T06-consent-ledger.md` |
| Stage or milestone | Stage 4 — [Travel and privacy](../../plans/stage-4-travel-and-privacy.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Account (Profile & privacy / Consents: list and view; grant and withdraw); Admin (Travelers / Consent metadata, read-only); guest flow (visitors record consent) |
| Affected application areas and layers | `consents` table and model; `RecordConsent` service; current-consent resolver per owner and purpose; consent UI package adoption (jeffersongoncalves/filament-cookie-consent, status T); the consent and policy-version Privacy settings fields |

## Objective and context

- **Desired outcome:** every consent decision by a user or visitor is recorded as a new, append-only row with purpose, decision, policy version, timestamp and optional expiry. The current state for an owner and purpose is the latest unexpired decision. Sensitive-preference consent is separate from analytics and necessary processing. Rows are never edited in place; ownership transfer, anonymization and erasure happen only through their owning actions (S4-T09, S4-T11, S4-T12).
- **Relevant existing architecture:** [privacy-and-security.md §4.3](../../architecture/privacy-and-security.md#43-consent); [data-model.md — consents](../../architecture/data-model.md#consents); [filament-panels-and-resources.md §9.3](../../architecture/filament-panels-and-resources.md#93-account-panel).
- **Source authority:** [SPEC][spec] L238 (consents, purposes, policy version, owner XOR), L214 (sensitive-preference consent), L355 (cookie-consent package, status T), L279.
- **Behaviour that must be preserved:** append-only evidence with the A-07 lifecycle exceptions; the ledger never justifies collecting optional fields; consent purposes are exactly the five source values.
- **Applicable approved decisions:** A-05, A-07, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T01](../stage-1/S1-T01-user-identity.md), [S4-T01](S4-T01-visitor-identity-and-owner-context.md), [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md) |
| Own stage entry | STAGE-4-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S4-T07](S4-T07-traveler-profiles-and-sensitive-preferences.md), [S4-T08](S4-T08-anonymous-need-statistics.md), [S4-T09](S4-T09-guest-data-claim.md), [S4-T10](S4-T10-privacy-requests-and-export.md), [S6-T10](../stage-6/S6-T10-consent-gated-analytics.md) |
| Direct Class B decisions | OQ-44b-PRV, OQ-55f, OQ-55h |
| Resolution points | OQ-44b-PRV: "Ready: S4-T01 (first affected)"; OQ-55f: "Ready: S4-T06". OQ-55h: "Before the first affected schema-owning issue becomes Ready" (consumed here from the earlier Stage 1 decision) |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-01 and VER-02 for the consent UI package; VER-14 |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T01](../stage-1/S1-T01-user-identity.md), [S4-T01](S4-T01-visitor-identity-and-owner-context.md), [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-44b-PRV | Delivered incrementally by Stage 4 first consumers | Only consent and policy-version Privacy fields (for example the current policy version) | Decision; settings test | No Privacy field added |
| OQ-55f | Recorded with each consent decision | `consents.policy_version` representation | Decision; migration and validation tests | No representation chosen |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - `consents` migration and model per the dictionary.
  - `RecordConsent(OwnerContext, purpose, decision, policy_version, expires_at?)` inserting a new row; no update or delete path in ordinary code.
  - Current-consent resolver: latest unexpired decision per owner and purpose; `granted` only counts while unexpired.
  - Account Consents list and grant/withdraw actions; Admin consent-metadata view.
  - Adoption of the consent UI package after the dependency acceptance procedure, or a native equivalent only with approval.
  - Approved consent and policy-version Privacy fields.
- **Explicitly excluded:**
  - Nulling sensitive arrays on withdrawal (S4-T07 consumes the withdrawal event).
  - Analytics gating (S6-T10).
  - Claim transfer (S4-T09), anonymization and erasure (S4-T11), purge (S4-T12).
- **Preserved behaviour:** S4-T01 `OwnerContext`; S1-T15 settings foundation.
- **Expected deliverables:** migration, model, service, resolver, UI, settings fields, package acceptance record, tests, security-audit record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Each consent row has exactly one owner (`user_id` or `visitor_id`) | [SPEC][spec] L210, L238 |
| FR-02 | `purpose` is one of `analytics`, `personalization`, `sensitive_preferences`, `ai_improvement`, `marketing`; `decision` is one of `granted`, `withdrawn`, `denied` | [SPEC][spec] L238 |
| FR-03 | Every decision records `policy_version` (OQ-55f representation), `recorded_at` and optional `expires_at` | [SPEC][spec] L238; OQ-55f |
| FR-04 | A decision change inserts a new row; application code offers no update or delete of consent rows outside the owning lifecycle actions of S4-T09, S4-T11 and S4-T12 | [SPEC][spec] L238; A-07 |
| FR-05 | The current state for an owner and purpose is the latest decision; an expired grant counts as not granted | [SPEC][spec] L238 |
| FR-06 | Sensitive-preference consent is recorded and resolved independently of analytics and necessary processing | [SPEC][spec] L214, L238 |
| FR-07 | A withdrawal of `sensitive_preferences` is committed in a way S4-T07 can act on in the same transaction (an in-process domain event or a service hook decided at scope freeze) | [PRV §Sensitive preferences](../../architecture/privacy-and-security.md#sensitive-preferences); [PRV §11](../../architecture/privacy-and-security.md#11-failure-and-concurrency) |
| FR-08 | Owners see and change only their own consents; admins see consent metadata only and cannot edit ledger rows; businesses have no access | [SPEC][spec] L89–90; [FIL §9.3](../../architecture/filament-panels-and-resources.md#93-account-panel) |
| FR-09 | The consent UI package is accepted through the dependency procedure before installation, and the approved policy-version Privacy fields exist with their defaults | [SPEC][spec] L355; OQ-44b-PRV; [DEP §6](../../development/dependencies-and-compatibility.md#6-acceptance-procedure) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- Migration per the dictionary; `id` per OQ-55h; indexes (user_id, purpose, recorded_at), (visitor_id, purpose, recorded_at).

### Models and casts

- `Consent` model with no mass-assignable owner fields; ordinary update and delete guarded (throw) outside lifecycle actions.

### Relationships

Belongs to user or visitor.

### Constraints and indexes

- Owner XOR; purpose and decision CHECKs.

### Services and actions

- `RecordConsent`; `CurrentConsent` resolver; withdrawal hook for S4-T07.

### Authorization and ownership

- Owner-only actions; admin metadata view under a dedicated permission with no edit.

### Filament resources and UI behaviour

- Account Consents list with grant and withdraw actions; cookie-consent banner from the accepted package; Admin metadata view.

### Events and jobs

No outbox event; the withdrawal hook is in-process and transactional.

### External integrations

None.

### Cache and consistency

- Current consent may be memoized per request only; never in shared caches.

### Privacy and security

- Consent rows are personal data; no IP or user agent recorded with them.

### Accessibility

- Consent banner and actions keyboard-operable and announced; VER-11.

### Localization and formatting

- Purpose labels translated; policy version shown as recorded.

## Ordered implementation tasks

1. Confirm prerequisites and OQ-44b-PRV, OQ-55f decided; run the dependency acceptance procedure for the consent package.
2. Add migration and model (FR-01…FR-03).
3. Implement `RecordConsent`, the resolver and the withdrawal hook (FR-04…FR-07).
4. Build Account and Admin surfaces and the consent banner (FR-08, FR-09).
5. Add approved settings fields (FR-09).
6. Add tests and manual checks; run the security audit last.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Rows with both owners or neither fail; the service sets the `OwnerContext` owner | Automated (PHP 8.3, SQLite in-memory): service and constraint tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, insert consents with both owners null and both set; expected: both fail with the owner-XOR CHECK violation; evidence: redacted psql transcript | Test output; operator-recorded violations | FR-01 |
| AC-02 | Purpose or decision values outside the source sets are rejected | Automated (PHP 8.3, SQLite in-memory): validation tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, write each invalid value the criterion lists directly with SQL; expected: each fails with a CHECK violation (SQLSTATE 23514); evidence: redacted psql transcript | Test output; operator-recorded violations | FR-02 |
| AC-03 | A recorded decision has `policy_version` in the OQ-55f representation and a `recorded_at`; a missing policy version is rejected | Automated (PHP 8.3, SQLite in-memory): feature test | Row state | FR-03 |
| AC-04 | Granting then withdrawing creates two rows and leaves the first unchanged; an attempted model update or delete of a consent row outside a lifecycle action throws | Automated (PHP 8.3, SQLite in-memory): feature and model tests | Row counts; exception assertion | FR-04 |
| AC-05 | After grant, withdraw and grant, the resolver returns granted; a grant whose `expires_at` passed resolves as not granted | Automated (PHP 8.3, SQLite in-memory): time-controlled unit test | Test output | FR-05 |
| AC-06 | Granting analytics leaves `sensitive_preferences` not granted, and the reverse | Automated (PHP 8.3, SQLite in-memory): feature test | Resolver output | FR-06 |
| AC-07 | Withdrawing `sensitive_preferences` invokes the hook inside the same transaction; a failure in the hook rolls back the withdrawal row | Automated (PHP 8.3, SQLite in-memory): feature test with a failing hook | Row counts | FR-07 |
| AC-08 | Owner A cannot read or record consent for owner B; an admin sees metadata only with no edit action; a business user is denied | Automated (PHP 8.3, SQLite in-memory): feature and Filament tests | Test output | FR-08 |
| AC-09 | The consent package acceptance record exists before installation; the Privacy class gains only the approved fields | Review of the acceptance record. Automated (PHP 8.3, SQLite in-memory): settings test | Acceptance record; test output | FR-09; VER-01 |
| AC-10 | Each application-owned identity column this issue creates (`consents.id`) uses exactly the identity generation recorded in the approved OQ-55h decision record; package-owned tables are not inspected or changed; the same inspection shows every index and unique constraint the [dictionary](../../architecture/data-model.md#5-application-owned-tables) lists for these tables | Migration review: each listed migration declares the identity method the OQ-55h decision record names (SQLite in-memory runs cannot establish PostgreSQL identity behaviour). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and query `information_schema.columns` (`is_identity`, `identity_generation`) and `pg_attribute.attidentity` for the `id` column of `consents`; expected: every listed column is an identity column with the generation the OQ-55h decision record names, and none is a plain sequence default; evidence: redacted query output citing the decision record | Review record; operator-recorded identity query output with the OQ-55h decision reference | FR-01; OQ-55h |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Resolver logic (AC-05) |
| Architecture tests | yes | Consent rows are written only by `RecordConsent` and the lifecycle actions |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-09 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | Owner XOR CHECK where not portable |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | XOR and CHECK violations on PostgreSQL (AC-01, AC-02); identity generation of `consents.id` against the OQ-55h decision record (AC-10) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour |
| Filament / Livewire | yes | Account and Admin surfaces |
| Concurrency | no | Inserts only; ordering by `recorded_at` and ID |
| External integration fakes | no | None |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | Package acceptance review (AC-09) |
| Accessibility | yes | Consent banner and actions (VER-11) |
| Dependency acceptance | yes | Consent UI package through the acceptance procedure (VER-01, VER-02) |
| Filament Blueprint | no | Not large UI work |
| Security audit | yes | High-risk privacy evidence boundary: append-only enforcement and admin access; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-44b-PRV | B | Ready: S4-T01 (first affected) | Only consent and policy-version fields |
| OQ-55f | B | Ready: S4-T06 | No representation chosen |
| [OQ-55h](../../decisions/open-questions-and-risks.md#38-physical-database-representations) | B | Before the first affected schema-owning issue becomes Ready — in practice one of the Stage 1 schema owners (S1-T01, S1-T17, S1-T18, S1-T19); this issue is a direct owner in the register and consumes that earlier answer | This issue owns application bigint identity columns (`consents.id`); it applies the approved identity-generation answer and does not choose `GENERATED ALWAYS` or `GENERATED BY DEFAULT` itself; package-owned tables are not affected. Production identity behaviour is verified manually on PostgreSQL by the identity AC |
| RISK-03 | — | — | The consent package is status T; acceptance procedure before installation, no replacement without approval |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | After `visitors` |
| Additive changes | New table, package and settings fields |
| Backfills | Not applicable |
| Data integrity | Append-only from the first deployment |
| Environment and configuration | Current policy version set through the approved setting |
| Cache and configuration refresh | Configuration cache refreshed |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Hiding the banner is safe only if no consent-dependent processing remains enabled; rows are never dropped |
| Manual operational verification | Operator checks the banner on the deployed site |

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
| Architecture references | [privacy-and-security.md §4.3](../../architecture/privacy-and-security.md#43-consent) |
| Stage plan | [stage-4-travel-and-privacy.md](../../plans/stage-4-travel-and-privacy.md) |
| Related issues | [S4-T07](S4-T07-traveler-profiles-and-sensitive-preferences.md) (withdrawal hook), [S4-T08](S4-T08-anonymous-need-statistics.md), [S4-T09](S4-T09-guest-data-claim.md) (OQ-24), [S4-T10](S4-T10-privacy-requests-and-export.md), [S4-T11](S4-T11-account-deletion-and-erasure.md), [S4-T12](S4-T12-retention-policy-and-purge-jobs.md), [S6-T10](../stage-6/S6-T10-consent-gated-analytics.md) (analytics gating) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
