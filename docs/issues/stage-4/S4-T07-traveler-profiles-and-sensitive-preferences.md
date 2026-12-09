# S4-T07 — Traveler profiles and sensitive preferences

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S4-T07 |
| Title | Traveler profiles and sensitive preferences |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-4/S4-T07-traveler-profiles-and-sensitive-preferences.md` |
| Stage or milestone | Stage 4 — [Travel and privacy](../../plans/stage-4-travel-and-privacy.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Account (Profile & privacy / native profile page: optional profile fields, interest and lifestyle-diet tags, sensitive preferences with active consent, own avatar); Admin: no view of sensitive arrays |
| Affected application areas and layers | `traveler_profiles` table and model; encrypted `accessibility_needs` and `sensitive_diets`; consent-gated write and withdrawal nulling; interest and diet tags through taggables; own-avatar storage and moderation boundary (OQ-13); venue matching helper |

## Objective and context

- **Desired outcome:** a registered traveler can keep an optional profile (budget range, pace, party type and size), interest and lifestyle-diet tags, and — only with active `sensitive_preferences` consent — encrypted accessibility needs and sensitive diets. Withdrawing that consent nulls both arrays in the same transaction. Sensitive arrays are never indexed, cached, audited, embedded or exported to admins. Guests have no persistent profile.
- **Relevant existing architecture:** [privacy-and-security.md — Sensitive preferences](../../architecture/privacy-and-security.md#sensitive-preferences); [data-model.md — traveler_profiles](../../architecture/data-model.md#traveler_profiles); [travelers-trips-and-sharing.md §4.4](../../architecture/travelers-trips-and-sharing.md#44-ownership-model); [media-and-storage.md](../../architecture/media-and-storage.md#1-purpose-and-scope).
- **Source authority:** [SPEC][spec] L214 (profiles, encrypted needs, lifestyle tags), L250 (session-only without consent; deleted on withdrawal), L260 (no sensitive classification from chats without consent), L401 (encrypted needs tests); AD29, AD34, AD50.
- **Behaviour that must be preserved:** lifestyle diets are plain tags, not sensitive data; sensitive arrays only with consent; no birth date, address, phone or legal name; `learned` defaults to `{}` and is never a sensitive classification without consent; avatar generation precedence is not decided here (S6-T12/S6-T19).
- **Applicable approved decisions:** AD29, AD34, AD50, A-07, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S2-T04](../stage-2/S2-T04-tag-dictionary.md), [S2-T05](../stage-2/S2-T05-accessibility-feature-catalog.md), [S3-T08](../stage-3/S3-T08-media-library-and-image-processing.md), [S3-T09](../stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S4-T06](S4-T06-consent-ledger.md) |
| Own stage entry | STAGE-4-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S4-T08](S4-T08-anonymous-need-statistics.md), [S4-T10](S4-T10-privacy-requests-and-export.md), [S4-T11](S4-T11-account-deletion-and-erasure.md), [S6-T19](../stage-6/S6-T19-generated-avatars.md) |
| Direct Class B decisions | OQ-13, OQ-11e, OQ-11f, OQ-19, OQ-55b, OQ-55c, OQ-55h |
| Resolution points | OQ-13: "Storage and moderation: Ready: S3-T08 (first affected). Generated-avatar precedence is an **outcome** of the S6-T12 evaluation (which it does not block) and gates only S6-T19, if activated"; OQ-11e: "Ready: S4-T07"; OQ-11f: "Ready: S4-T07"; OQ-19: "Ready: S4-T07"; OQ-55b: "Ready: S2-T01 (first affected value-type contract)"; OQ-55c: "Ready: each field's table owner". OQ-55h: "Before the first affected schema-owning issue becomes Ready" (consumed here from the earlier Stage 1 decision) |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-11 (profile page accessibility) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S2-T04](../stage-2/S2-T04-tag-dictionary.md), [S2-T05](../stage-2/S2-T05-accessibility-feature-catalog.md), [S3-T08](../stage-3/S3-T08-media-library-and-image-processing.md), [S3-T09](../stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S4-T06](S4-T06-consent-ledger.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-13 | Own avatar only; generated avatars from a non-identifying seed, never the email | Storage and moderation of the traveler's own avatar only; generated-avatar precedence is the S6-T12 outcome, not this issue's | Decision; upload and moderation tests | No avatar upload until decided |
| OQ-11e | Optional profile fields | `pace` and `party_type` value sets | Decision; validation tests | Fields hidden until decided |
| OQ-11f | Encrypted, consent-gated | The full `SensitiveDiet` and allergy code list | Decision; enum test | No code list invented; the field is not offered until decided |
| OQ-19 | Default `{}`; no sensitive classification without consent (L260) | `learned` semantics | Decision; tests that nothing writes sensitive classifications | `learned` stays `{}`; nothing writes to it |
| OQ-55b | Integer minor units; explicit source types preserved | `budget_min_minor`, `budget_max_minor` width | Decision; migration | No width chosen |
| OQ-55c | Source-defined `bigint` counters and fixed types not reopened | `party_size` width | Decision; migration | No width chosen |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - `traveler_profiles` migration and model per the dictionary (user-owned, `user_id` unique).
  - Profile page fields with OQ-11e and OQ-55 values once decided; budget pairing with currency; whether min ≤ max is enforced is decided at scope freeze (SPEC does not state it).
  - Interest (`interest`) and lifestyle diet (`diet`) tags through taggables using approved S2-T04 tags.
  - Sensitive preferences: `accessibility_needs` as encrypted accessibility-feature IDs (S2-T05) and `sensitive_diets` as encrypted `SensitiveDiet` codes; written only with active consent; nulled on withdrawal through the S4-T06 hook.
  - Session-only handling of sensitive needs without consent.
  - Matching helper: decrypt one traveler's IDs in PHP, filter venues in SQL against `accessibility_featurables`.
  - Own avatar upload under the decided OQ-13 storage and moderation rules, using S3-T08 and S3-T09.
- **Explicitly excluded:**
  - Generated avatars and their precedence (S6-T12, S6-T19).
  - Need statistics (S4-T08).
  - Export handling of sensitive arrays (S4-T10, OQ-58).
  - Erasure (S4-T11).
  - Learned-preference inference (OQ-19; none implemented).
- **Preserved behaviour:** S4-T06 consent semantics; S2-T05 accessibility features; S3-T08/S3-T09 media pipeline.
- **Expected deliverables:** migration, model, page, services, withdrawal handler, matching helper, tests, security-audit record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Only registered travelers have a profile; `user_id` is unique; guests have none and no visitor-owned profile row can exist | [SPEC][spec] L214 |
| FR-02 | Optional fields (budget range with currency, pace, party type, party size) use the decided value sets and representations; amounts non-negative and paired with currency; party size non-negative | [SPEC][spec] L214; OQ-11e, OQ-55b, OQ-55c |
| FR-03 | Interests and lifestyle diets are plain approved tags of types `interest` and `diet`, not sensitive data | [SPEC][spec] L214; AD34 |
| FR-04 | `accessibility_needs` and `sensitive_diets` are stored only as Laravel-encrypted arrays of accessibility-feature IDs and decided `SensitiveDiet` codes | [SPEC][spec] L214; OQ-11f |
| FR-05 | Sensitive arrays are written only while the owner has active `sensitive_preferences` consent; without it, needs stay in the session only | [SPEC][spec] L214, L250 |
| FR-06 | Withdrawing `sensitive_preferences` consent nulls both arrays in the same transaction as the withdrawal row | [SPEC][spec] L250; [PRV §11](../../architecture/privacy-and-security.md#11-failure-and-concurrency) |
| FR-07 | Sensitive arrays are never indexed, cached, audited, embedded, logged or shown to admins | [SPEC][spec] L214, L401 |
| FR-08 | Venue matching decrypts one traveler's needs in PHP and filters venues in SQL against unencrypted `accessibility_featurables` | [PRV — Sensitive preferences](../../architecture/privacy-and-security.md#sensitive-preferences) |
| FR-09 | `learned` defaults to `{}` and nothing in this issue writes a sensitive classification into it | [SPEC][spec] L260; OQ-19 |
| FR-10 | The owner's own avatar is stored and moderated as OQ-13 decides; generated-avatar precedence is not implemented here | OQ-13 |
| FR-11 | Only the owner reads or edits the profile; the Account page has no legal name, birth date, address or phone fields | [SPEC][spec] L214; L397 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- Migration per the dictionary; `id` per OQ-55h; `user_id` unique FK; encrypted text columns with no index.

### Models and casts

- `TravelerProfile` with encrypted array casts; `learned` jsonb default `{}`; audit exclusion for the sensitive attributes (S3-T02 owns auditing and must never record them).

### Relationships

- Belongs to user; taggables for interests and diets.

### Constraints and indexes

- Unique `user_id`; amount ≥ 0; pairing.

### Services and actions

- `UpdateTravelerProfile`; `SetSensitivePreferences` (checks current consent); withdrawal handler registered on the S4-T06 hook; `MatchAccessibleVenues`.

### Authorization and ownership

- Owner only; admins have no access to sensitive arrays in any surface.

### Filament resources and UI behaviour

- Native Account profile page; sensitive section shown only with active consent and with a clear explanation.

### Events and jobs

None.

### External integrations

Not applicable.

### Cache and consistency

- Sensitive arrays never cached; matching results not cached across owners.

### Privacy and security

- No sensitive values in logs, audits, exceptions, embeddings or exports to admins.

### Accessibility

- Consent-gated section announced; VER-11.

### Localization and formatting

- Feature and diet labels translated.

## Ordered implementation tasks

1. Confirm prerequisites and the six direct decisions.
2. Add migration and model (FR-01, FR-02, FR-09).
3. Implement tags and the profile page (FR-02, FR-03, FR-11).
4. Implement consent-gated sensitive preferences and the withdrawal handler (FR-04…FR-07).
5. Implement the matching helper (FR-08).
6. Implement own-avatar storage per OQ-13 (FR-10).
7. Add tests and manual checks; run the security audit last.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | A second profile for one user fails; no profile can be created for a visitor | Automated (PHP 8.3, SQLite in-memory): constraint and service tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, insert a second profile for the same `user_id`; expected: it fails with a unique violation (SQLSTATE 23505); evidence: redacted psql transcript | Test output; operator-recorded violation | FR-01 |
| AC-02 | Values outside the decided pace and party-type sets, negative amounts, unpaired amounts and negative party sizes are rejected | Automated (PHP 8.3, SQLite in-memory): validation tests | Test output | FR-02 |
| AC-03 | Saving a lifestyle diet adds a `diet` tag and leaves `sensitive_diets` untouched | Automated (PHP 8.3, SQLite in-memory): feature test | Row state | FR-03 |
| AC-04 | Stored sensitive arrays are ciphertext that decrypts to the submitted IDs and codes; a code outside OQ-11f is rejected | Automated (PHP 8.3, SQLite in-memory): row inspection on SQLite; validation test | Test output | FR-04 |
| AC-05 | Without active consent, submitting needs persists nothing and keeps them in the session; with consent they persist | Automated (PHP 8.3, SQLite in-memory): feature tests for both states | Row state; session assertion | FR-05 |
| AC-06 | Withdrawing consent leaves both arrays null and a withdrawal row present; a forced failure after nulling rolls back both | Automated (PHP 8.3, SQLite in-memory): feature test with injected failure | Row state | FR-06 |
| AC-07 | After setting sensitive arrays, no audit row, log line, cache entry or admin view contains their values | Automated (PHP 8.3, SQLite in-memory): feature test searching audits, captured logs, the array cache store and admin responses for sentinel values | Search assertions | FR-07 |
| AC-08 | Matching returns exactly the venues whose featurables cover the traveler's needs | Automated (PHP 8.3, SQLite in-memory): feature test with fixtures | Result set | FR-08 |
| AC-09 | `learned` is `{}` after every profile operation in this issue | Automated (PHP 8.3, SQLite in-memory): feature test | Row state | FR-09 |
| AC-10 | Own-avatar upload follows the decided moderation path; no generated avatar is produced | Automated (PHP 8.3, SQLite in-memory): feature test with storage fakes | Test output | FR-10 |
| AC-11 | Another traveler, an admin or a business cannot read or edit the profile; the page renders no legal name, birth date, address or phone field | Automated (PHP 8.3, SQLite in-memory): feature and Filament tests | Test output | FR-11 |
| AC-12 | Each application-owned identity column this issue creates (`traveler_profiles.id`) uses exactly the identity generation recorded in the approved OQ-55h decision record; package-owned tables are not inspected or changed; the same inspection shows every index and unique constraint the [dictionary](../../architecture/data-model.md#5-application-owned-tables) lists for these tables | Migration review: each listed migration declares the identity method the OQ-55h decision record names (SQLite in-memory runs cannot establish PostgreSQL identity behaviour). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and query `information_schema.columns` (`is_identity`, `identity_generation`) and `pg_attribute.attidentity` for the `id` column of `traveler_profiles`; expected: every listed column is an identity column with the generation the OQ-55h decision record names, and none is a plain sequence default; evidence: redacted query output citing the decision record | Review record; operator-recorded identity query output with the OQ-55h decision reference | FR-01; OQ-55h |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Consent gate and matching helper |
| Architecture tests | yes | No audit, cache or embedding path touches sensitive attributes |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-11 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | No PostgreSQL-only behaviour beyond uniqueness |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Unique `user_id` and identity column (AC-01); identity generation of `traveler_profiles.id` against the OQ-55h decision record (AC-12) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour; the array cache store is inspected in AC-07 |
| Filament / Livewire | yes | Native profile page |
| Concurrency | yes | Concurrent withdrawal and preference write end with null arrays. Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | yes | Storage fakes for the avatar |
| Authorized sandbox | no | Not applicable |
| Other manual verification | no | No other manual checks |
| Accessibility | yes | Profile page (VER-11) |
| Dependency acceptance | no | No new package |
| Filament Blueprint | no | Not large UI work (one native page) |
| Security audit | yes | High-risk sensitive-data boundary; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-13 | B | Storage and moderation: Ready: S3-T08 (first affected). Generated-avatar precedence is an **outcome** of the S6-T12 evaluation (which it does not block) and gates only S6-T19, if activated | No avatar upload until decided; no precedence decided |
| OQ-11e | B | Ready: S4-T07 | Fields hidden until decided |
| OQ-11f | B | Ready: S4-T07 | No code list invented |
| OQ-19 | B | Ready: S4-T07 | `learned` stays `{}` |
| OQ-55b | B | Ready: S2-T01 (first affected value-type contract) | No width chosen |
| OQ-55c | B | Ready: each field's table owner | No width chosen |
| [OQ-55h](../../decisions/open-questions-and-risks.md#38-physical-database-representations) | B | Before the first affected schema-owning issue becomes Ready — in practice one of the Stage 1 schema owners (S1-T01, S1-T17, S1-T18, S1-T19); this issue is a direct owner in the register and consumes that earlier answer | This issue owns application bigint identity columns (`traveler_profiles.id`); it applies the approved identity-generation answer and does not choose `GENERATED ALWAYS` or `GENERATED BY DEFAULT` itself; package-owned tables are not affected. Production identity behaviour is verified manually on PostgreSQL by the identity AC |
| OQ-58 (owned by S4-T10) | B | Ready: S4-T10 | This issue stores the arrays; their owner-export handling is not decided here |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | After S4-T06 and S2-T05 |
| Additive changes | New table |
| Backfills | Not applicable |
| Data integrity | Consent gate enforced from the first deployment |
| Environment and configuration | Encryption keys present |
| Cache and configuration refresh | None |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Hiding the sensitive section is safe; arrays are never copied elsewhere |
| Manual operational verification | Operator confirms on the deployed admin panel that no sensitive value is visible |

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
| Architecture references | [privacy-and-security.md — Sensitive preferences](../../architecture/privacy-and-security.md#sensitive-preferences) |
| Stage plan | [stage-4-travel-and-privacy.md](../../plans/stage-4-travel-and-privacy.md) |
| Related issues | [S4-T06](S4-T06-consent-ledger.md), [S4-T08](S4-T08-anonymous-need-statistics.md), [S4-T10](S4-T10-privacy-requests-and-export.md) (OQ-58), [S4-T11](S4-T11-account-deletion-and-erasure.md), [S6-T12](../stage-6/S6-T12-facehash-avatar-review.md), [S6-T19](../stage-6/S6-T19-generated-avatars.md), [S3-T02](../stage-3/S3-T02-field-auditing-and-log-surfaces.md) (audit exclusions) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
