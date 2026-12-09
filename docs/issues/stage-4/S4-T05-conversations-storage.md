# S4-T05 — Conversations storage

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S4-T05 |
| Title | Conversations storage |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-4/S4-T05-conversations-storage.md` |
| Stage or milestone | Stage 4 — [Travel and privacy](../../plans/stage-4-travel-and-privacy.md) |
| Task type | feature |
| Risk tier | High-risk |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Account (Travel / Conversations: list, view own messages, delete, keep; no chat UI); Admin (Travelers / Conversations metadata only) |
| Affected application areas and layers | `conversations` and `conversation_messages` tables and models; owner-scoped append, keep and delete services; encryption; sensitive-context exclusion; provenance fields; the conversation-retention Privacy settings fields; Account and Admin surfaces |

## Objective and context

- **Desired outcome:** the application can store conversations and their messages for later agent use without any chat UI in Phase 1. Messages are encrypted; session-only sensitive context is excluded or redacted before saving; provider and model provenance is recorded as the source requires without deciding its visibility; a linked trip must have the same owner; owners can view, keep and delete their conversations; admins see metadata only.
- **Relevant existing architecture:** [travelers-trips-and-sharing.md §4.8](../../architecture/travelers-trips-and-sharing.md#48-conversations-storage-only); [data-model.md — conversations](../../architecture/data-model.md#conversations), [conversation_messages](../../architecture/data-model.md#conversation_messages); [privacy-and-security.md §10](../../architecture/privacy-and-security.md#10-security-controls) (OQ-57).
- **Source authority:** [SPEC][spec] L232 (conversations, same-owner trip, provenance), L234 (messages, encryption, safe metadata, SDK history), L249 (retention), L23, L301 (no chat UI), L258, L397.
- **Behaviour that must be preserved:** no chat UI; `RemembersConversations` is not used; provenance columns kept as defined; selection of provider and model stays environment-only; no sensitive classification derived from chats without consent.
- **Applicable approved decisions:** A-05, A-07, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S4-T01](S4-T01-visitor-identity-and-owner-context.md), [S4-T02](S4-T02-trips-days-and-items.md), [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md) |
| Own stage entry | STAGE-4-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S4-T09](S4-T09-guest-data-claim.md), [S4-T10](S4-T10-privacy-requests-and-export.md), [S4-T12](S4-T12-retention-policy-and-purge-jobs.md), [S5-T01](../stage-5/S5-T01-widgets-and-widget-associations.md) |
| Direct Class B decisions | OQ-50, OQ-54, OQ-57, OQ-44b-PRV, OQ-55a, OQ-55c, OQ-55h |
| Resolution points | OQ-50: "Ready: each listed issue's admin traveler surface"; OQ-54: "Ready: S4-T02 (first affected schema owner)"; OQ-57: "Ready: S4-T05 (first affected). Release verification (S7-T02, S7-T04) consumes the approved decision; it does not reopen it"; OQ-44b-PRV: "Ready: S4-T01 (first affected)"; OQ-55a: "Before **any** affected table-owning issue becomes Ready. S1-T19 does not depend on S1-T01, so S1-T01 is not assumed to come first"; OQ-55c: "Ready: each field's table owner". OQ-55h: "Before the first affected schema-owning issue becomes Ready" (consumed here from the earlier Stage 1 decision) |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-07 (Laravel AI SDK APIs, where the history contract touches the SDK) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S4-T01](S4-T01-visitor-identity-and-owner-context.md), [S4-T02](S4-T02-trips-days-and-items.md), [S1-T15](../stage-1/S1-T15-persistent-settings-foundation.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-50 | Admin authority does not justify exposing traveler data | Admin Conversations metadata field set | Decision; rendered-field test | No admin field beyond identifiers |
| OQ-54 | Content languages es/en/fr; embeddings per published content locale; no single storage domain preselected | `conversations.locale` representation | Decision; validation test | No locale domain chosen |
| OQ-57 | Source-required provenance fields kept; provider/model selection environment-only; secrets never exposed; no visibility or redaction policy preselected | Whether `provider`, `model` and provider/model in `safe_metadata` are displayed to owners or admins, and with what redaction | Decision; rendered-field tests | Provenance stored as defined but displayed nowhere |
| OQ-44b-PRV | Delivered incrementally by Stage 4 first consumers | Only conversation-retention Privacy fields, if the decision makes any editable | Decision; settings test | The source 90-day rule is used as a constant only if the decision says so |
| OQ-55a | Unique, immutable public ULID on externally addressable records; `event_id` ULID | `conversations.public_id` | Decision; uniqueness test | No ULID type chosen |
| OQ-55c | Source-defined `bigint` counters and fixed types not reopened | `conversation_messages.sequence_no` width | Decision; migration | No width chosen |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Migrations and models per the dictionary (excluding `widget_id`, S5-T01).
  - Owner-scoped services: create conversation, append message (encrypt, next `sequence_no`, sanitized `safe_metadata`), set `retain_until`, keep, delete.
  - Sensitive-context exclusion: session-only sensitive values are removed or redacted before persistence.
  - Same-owner check for a linked trip.
  - History accessor suitable for the SDK's `Conversational::messages()` contract, verified against the installed SDK only when S5-T02 installs it (VER-07).
  - Account Conversations resource; Admin metadata view.
  - Approved conversation-retention Privacy fields.
- **Explicitly excluded:**
  - Any chat UI or agent execution (Phase 2).
  - Purge jobs (S4-T12).
  - Export (S4-T10) and erasure (S4-T11).
  - Provider configuration (S5-T02).
  - `widget_id` (S5-T01).
- **Preserved behaviour:** S4-T01 `OwnerContext`; S4-T02 trip ownership.
- **Expected deliverables:** migrations, models, services, surfaces, settings fields, tests, security-audit record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | Each conversation has exactly one owner (`user_id` or `visitor_id`) | [SPEC][spec] L210, L232 |
| FR-02 | A linked `trip_id` must belong to the same owner; the service rejects a trip of another owner | [SPEC][spec] L232 |
| FR-03 | Message content is stored only as `content_ciphertext` using Laravel encryption | [SPEC][spec] L234, L258 |
| FR-04 | `role` is one of `user`, `assistant`, `tool`, `system`; `sequence_no` is unique per conversation and assigned without gaps or duplicates under concurrent appends | [SPEC][spec] L234 |
| FR-05 | `safe_metadata` holds only provider/model, token counts, timestamps and approved catalog references; any other key is rejected | [SPEC][spec] L234 |
| FR-06 | Session-only sensitive context (accessibility needs, sensitive diets and similar values without active consent) is excluded or redacted before a message is persisted | [SPEC][spec] L234, L260 |
| FR-07 | Titles are never generated automatically from sensitive content | [SPEC][spec] L232 |
| FR-08 | `retain_until` is set from the retention rule; keeping a conversation sets `explicitly_kept_at`; linking to a trip or keeping it exempts it from the 90-day rule (applied by S4-T12) | [SPEC][spec] L249 |
| FR-09 | Owners can view their own messages, keep and delete conversations; deletion removes messages by cascade | [SPEC][spec] L232, L249 |
| FR-10 | `provider` and `model` provenance are recorded as defined; their display, filtering and export follow the OQ-57 decision and are not shown before it | [SPEC][spec] L232, L234; OQ-57 |
| FR-11 | Admins see only the OQ-50 metadata; message bodies are never shown to admins; businesses have no access | [SPEC][spec] L90, L121; OQ-50 |
| FR-12 | `locale` follows OQ-54; `public_id` follows OQ-55a; approved retention fields follow OQ-44b-PRV | OQ-54, OQ-55a, OQ-44b-PRV |
| FR-13 | The Account Conversations resource offers the source filters linked trip, retention and locale, the stats total, kept and expiring and the owner's own messages; the Admin view offers the same filters and stats over metadata only | [SPEC][spec] L332; [FIL §9.3](../../architecture/filament-panels-and-resources.md#93-account-panel); [FIL §9.1](../../architecture/filament-panels-and-resources.md#91-admin-panel); OQ-50 |
| FR-14 | The Account Trips resource gains the own-conversations relation, listing only the current owner's conversations linked to the trip, with message access per this issue's owner rules | [SPEC][spec] L232, L330; [FIL §9.3](../../architecture/filament-panels-and-resources.md#93-account-panel) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- Application-owned migrations per the dictionary; each `id` per OQ-55h; `conversation_messages.conversation_id` CASCADE; unique (conversation_id, sequence_no); indexes (user_id, updated_at), (visitor_id, updated_at), (retain_until).

### Models and casts

- Encrypted cast on `content_ciphertext`; `safe_metadata` cast with a key allowlist.

### Relationships

- Conversation belongs to an optional trip; has many messages.

### Constraints and indexes

- Owner XOR; role CHECK; unique sequence.

### Services and actions

- `AppendConversationMessage`: lock the conversation row, compute the next `sequence_no`, encrypt, insert.
- `KeepConversation`, `DeleteConversation`.
- Sensitive-context sanitizer applied before persistence.

### Authorization and ownership

- Owner-only via `OwnerContext`; Admin metadata view under a dedicated permission.

### Filament resources and UI behaviour

- Account Conversations: list, view own decrypted messages, keep, delete; no input to start a chat.
- Admin metadata view.

### Events and jobs

None.

### External integrations

None in this issue; SDK use is verified with S5-T02.

### Cache and consistency

- No conversation content in shared caches.

### Privacy and security

- No message content in logs or error reports; provenance not displayed before OQ-57.

### Accessibility

- Message list readable by screen readers; VER-11.

### Localization and formatting

- Conversation locale per OQ-54.

## Ordered implementation tasks

1. Confirm prerequisites and the six direct decisions.
2. Add migrations and models (FR-01, FR-03, FR-04, FR-12).
3. Implement the append service with locking, encryption, metadata allowlist and sanitizer (FR-03…FR-06).
4. Implement same-owner trip linking, keep and delete (FR-02, FR-08, FR-09).
5. Implement title rule (FR-07) and provenance handling (FR-10).
6. Build Account and Admin surfaces (FR-11).
7. Add tests and manual checks; run the security audit last.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Both-owner or no-owner conversation rows fail; the service sets the `OwnerContext` owner | Automated (PHP 8.3, SQLite in-memory): service and constraint tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, insert conversations with both owners null and both set; expected: both fail with the owner-XOR CHECK violation; evidence: redacted psql transcript | Test output; operator-recorded violations | FR-01 |
| AC-02 | Linking a trip owned by another user or visitor is rejected; a same-owner trip links | Automated (PHP 8.3, SQLite in-memory): feature tests | Test output | FR-02 |
| AC-03 | The stored `content_ciphertext` is not the plaintext and decrypts to it; plaintext appears in no log line | Automated (PHP 8.3, SQLite in-memory): row inspection on SQLite and log capture | Test output | FR-03 |
| AC-04 | A role outside the four values fails; ten sequential appends produce 1…10; two concurrent appends never produce the same `sequence_no` or a lost message | Automated (PHP 8.3, SQLite in-memory): validation and sequential tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: append messages to one conversation from two database sessions, interleaved; expected: every message is stored once with a unique, ordered position and no gap or duplicate; evidence: interleaving transcript and final rows | Test output; operator-recorded sequences | FR-04 |
| AC-05 | An append whose metadata includes a non-allowlisted key, such as a raw prompt, is rejected or stripped as the scope freeze decides | Automated (PHP 8.3, SQLite in-memory): unit and feature tests | Test output | FR-05 |
| AC-06 | With no `sensitive_preferences` consent, a message containing seeded sensitive-need values is stored without them | Automated (PHP 8.3, SQLite in-memory): feature test with seeded sentinel values | Decrypted stored content assertions | FR-06 |
| AC-07 | A conversation created from content containing a sensitive diet has no title derived from it | Automated (PHP 8.3, SQLite in-memory): feature test | Stored title assertion | FR-07 |
| AC-08 | `retain_until` is set on creation; keeping sets `explicitly_kept_at`; a trip-linked conversation is marked exempt from the 90-day rule | Automated (PHP 8.3, SQLite in-memory): time-controlled feature test | Row state | FR-08 |
| AC-09 | The owner sees own messages, keeps and deletes; deletion leaves no message rows; another owner cannot view or delete | Automated (PHP 8.3, SQLite in-memory): feature and Livewire tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, delete a conversation that has messages; expected: its messages are removed by cascade and no other conversation changes; evidence: before/after row counts | Test output; operator-recorded row counts | FR-09 |
| AC-10 | `provider` and `model` are stored when supplied and appear in no owner or admin view before OQ-57 is decided | Automated (PHP 8.3, SQLite in-memory): feature and Filament tests | Rendered output assertions | FR-10 |
| AC-11 | A permitted admin sees only OQ-50 metadata and never message bodies; a business user is denied | Automated (PHP 8.3, SQLite in-memory): Filament tests | Rendered field list | FR-11 |
| AC-12 | Locale validation follows OQ-54; duplicate `public_id` fails; the Privacy class gains only approved retention fields | Automated (PHP 8.3, SQLite in-memory): validation, constraint and settings tests. Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: inside a rolled-back transaction, insert a duplicate `public_id`; expected: it fails with a unique violation (SQLSTATE 23505); evidence: redacted psql transcript | Test output; operator-recorded definition | FR-12 |
| AC-13 | An owner's list filters by each listed field and its stats count only the owner's conversations; the Admin view shows the filters and stats but never a message body | Automated (PHP 8.3, SQLite in-memory): Filament tests for both panels; render assertions with a sentinel message body | Test output | FR-13 |
| AC-14 | Each application-owned identity column this issue creates (`conversations.id`, `conversation_messages.id`) uses exactly the identity generation recorded in the approved OQ-55h decision record; package-owned tables are not inspected or changed; the same inspection shows every index and unique constraint the [dictionary](../../architecture/data-model.md#5-application-owned-tables) lists for these tables | Migration review: each listed migration declares the identity method the OQ-55h decision record names (SQLite in-memory runs cannot establish PostgreSQL identity behaviour). Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the migrations on an empty verification database and query `information_schema.columns` (`is_identity`, `identity_generation`) and `pg_attribute.attidentity` for the `id` column of `conversations`, `conversation_messages`; expected: every listed column is an identity column with the generation the OQ-55h decision record names, and none is a plain sequence default; evidence: redacted query output citing the decision record | Review record; operator-recorded identity query output with the OQ-55h decision reference | FR-01; OQ-55h |
| AC-15 | For owner A the relation on A's trip lists only A's conversations linked to that trip; a conversation of owner B is never listed, even with a forged trip reference | Automated (PHP 8.3, SQLite in-memory): Filament tests with linked conversations of two owners | Test output | FR-14 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Sanitizer and metadata allowlist |
| Architecture tests | yes | Conversation services extend the owner-scoped base; no use of `RemembersConversations` |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-12 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | Owner XOR CHECK where not portable |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | XOR, cascade, identity and concurrent sequence assignment (AC-01, AC-04, AC-09, AC-12); identity generation of `conversations.id`, `conversation_messages.id` against the OQ-55h decision record (AC-14) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour |
| Filament / Livewire | yes | Account and Admin surfaces |
| Concurrency | yes | Concurrent appends (AC-04). Automated: sequential and guard tests on SQLite; Manual (PostgreSQL), operator, isolated verification environment after cherry-pick: run the described operations from two database sessions with interleaved transactions (both begin, both act, then commit in turn); expected: the stated end state with no partial, lost or duplicated rows; evidence: interleaving transcript and final rows |
| External integration fakes | no | No provider call; SDK integration is verified with S5-T02 |
| Authorized sandbox | no | Not applicable |
| Other manual verification | no | No other manual checks |
| Accessibility | yes | VER-11 checks |
| Dependency acceptance | no | No new package here |
| Filament Blueprint | no | Not large UI work (one list/view resource without editing, and a metadata view) |
| Security audit | yes | High-risk privacy boundary: message access, admin exclusion, sanitizer; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-50 | B | Ready: each listed issue's admin traveler surface | No admin field beyond identifiers |
| OQ-54 | B | Ready: S4-T02 (first affected schema owner) | No locale domain chosen |
| OQ-57 | B | Ready: S4-T05 (first affected). Release verification (S7-T02, S7-T04) consumes the approved decision; it does not reopen it | Provenance stored, displayed nowhere until decided |
| OQ-44b-PRV | B | Ready: S4-T01 (first affected) | Only retention fields |
| OQ-55a | B | Before **any** affected table-owning issue becomes Ready. S1-T19 does not depend on S1-T01, so S1-T01 is not assumed to come first | No ULID type chosen |
| OQ-55c | B | Ready: each field's table owner | No width chosen |
| [OQ-55h](../../decisions/open-questions-and-risks.md#38-physical-database-representations) | B | Before the first affected schema-owning issue becomes Ready — in practice one of the Stage 1 schema owners (S1-T01, S1-T17, S1-T18, S1-T19); this issue is a direct owner in the register and consumes that earlier answer | This issue owns application bigint identity columns (`conversations`, `conversation_messages`); it applies the approved identity-generation answer and does not choose `GENERATED ALWAYS` or `GENERATED BY DEFAULT` itself; package-owned tables are not affected. Production identity behaviour is verified manually on PostgreSQL by the identity AC |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | After `trips` (S4-T02); conversations before messages |
| Additive changes | New tables and settings fields |
| Backfills | Not applicable |
| Data integrity | Owner XOR and sequence uniqueness from the first deployment |
| Environment and configuration | Encryption keys present |
| Cache and configuration refresh | Configuration cache refreshed |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Hiding the resource is safe; dropping tables destroys traveler data |
| Manual operational verification | Operator runs PostgreSQL checks of AC-01, AC-04, AC-09, AC-12 |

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
| Architecture references | [travelers-trips-and-sharing.md §4.8](../../architecture/travelers-trips-and-sharing.md#48-conversations-storage-only) |
| Stage plan | [stage-4-travel-and-privacy.md](../../plans/stage-4-travel-and-privacy.md) |
| Related issues | [S4-T01](S4-T01-visitor-identity-and-owner-context.md), [S4-T02](S4-T02-trips-days-and-items.md), [S4-T09](S4-T09-guest-data-claim.md), [S4-T10](S4-T10-privacy-requests-and-export.md), [S4-T11](S4-T11-account-deletion-and-erasure.md), [S4-T12](S4-T12-retention-policy-and-purge-jobs.md), [S5-T01](../stage-5/S5-T01-widgets-and-widget-associations.md), [S5-T02](../stage-5/S5-T02-ai-provider-configuration.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
