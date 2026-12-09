# S1-T12 — Locale resolution

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S1-T12 |
| Title | Locale resolution |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-1/S1-T12-locale-resolution.md` |
| Stage or milestone | Stage 1 — [Identity and Authorization](../../plans/stage-1-identity.md) |
| Task type | feature |
| Risk tier | Standard |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Admin, Business and Account consume the resolved UI locale for their chrome and formatting. No panel page is added; the administrative Settings cluster is S6-T01's |
| Affected application areas and layers | Locale resolution middleware or equivalent request step, a validated locale-change action for `users.locale`, the `Localization` settings class and its settings migration (first consumer on the S1-T15 infrastructure), translation fallback configuration for UI strings |

## Objective and context

- **Desired outcome:** every panel request runs in a UI locale resolved from the authenticated user's `users.locale`, or — for unauthenticated requests — from a request-level preference, falling back variant → base → `en`, with Spanish for users who have not chosen. Only the seven source locales are accepted. The `Localization` settings class exists with exactly the fields approved under OQ-44b-LOC.
- **Relevant existing architecture:** [localization-geography-and-accessibility.md §3.1](../../architecture/localization-geography-and-accessibility.md#31-languages-and-locales); [infrastructure-and-integrations.md §6](../../architecture/infrastructure-and-integrations.md#6-persistent-settings) (first-consumer settings ownership); [data-model.md users](../../architecture/data-model.md#users) (`locale` CHECK and its unresolved default).
- **Source authority:** [SPEC][spec] L42 (content languages es/en/fr), L107 (`users.locale` values), L279 (settings classes; default `es`, fallback `en`, UI fallback variant → base → `en`, Spanish for users who haven't chosen; new content languages only after translation and search migrations).
- **Behaviour that must be preserved:** content stays keyed by the three base languages (`es`, `en`, `fr`); regional variants drive UI strings and formatting only; no settings field or default is invented (A-05).
- **Applicable approved decisions:** P-D18, P-D24, A-05 (settings introduced by their first consumer).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T01](S1-T01-user-identity.md), [S1-T15](S1-T15-persistent-settings-foundation.md), [S1-T04](S1-T04-panel-providers-and-admission.md) |
| Own stage entry | STAGE-1-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S1-T11](S1-T11-business-registration-and-pending-admission.md), [S4-T02](../stage-4/S4-T02-trips-days-and-items.md), [S6-T01](../stage-6/S6-T01-settings-cluster.md), [S6-T06](../stage-6/S6-T06-notifications-and-mail-log.md), [S6-T14](../stage-6/S6-T14-pwa-shell-and-trip-list.md) |
| Direct Class B decisions | OQ-44b-LOC — Localization settings fields |
| Resolution points | OQ-44b-LOC: "Ready: S1-T12 (first affected)" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-14 (settings package compatibility for this consumer's settings class) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | To be confirmed at intake: `users.locale` (S1-T01), settings infrastructure (S1-T15) and panels (S1-T04) integrated |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; OQ-55a and other prerequisite decisions are not direct decisions here |

**OQ-44b-LOC detail.** Invariant: default `es`, fallback `en`, content languages `es`/`en`/`fr` (register row; [SPEC][spec] L279). Component for this issue: which Localization fields exist as editable settings versus fixed source constants, their defaults, and the `users.locale` default value the dictionary leaves open. Required future evidence: the operator's recorded field list and defaults before Ready. Boundary pending the decision: the issue cannot become Ready; no field, key or default is created from assumption. S1-T11 later adds only its own Localization fields, if any.

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - A UI locale resolver: authenticated user → `users.locale`; unauthenticated request → a request-level preference within the seven source locales, without persisting any visitor record; otherwise Spanish.
  - The UI fallback chain variant → base → `en` for translation strings (for example `es_MX` → `es` → `en`).
  - Locale-aware formatting of dates, numbers and currency display driven by the resolved regional locale.
  - A validated locale-change action that sets `users.locale` only to one of the seven source values, for the acting user only.
  - The `Localization` settings class and settings migration with exactly the OQ-44b-LOC-approved fields and defaults.
  - Keeping UI-locale resolution separate from content languages: the content-language configuration (`es`, `en`, `fr`, fallback `en`) is established by S1-T16's translation foundation, which is already integrated through the S1-T04 → S1-T17 → S1-T16 chain; this issue consumes it and never redefines it.
- **Explicitly excluded:**
  - Content translation interfaces and translatable form fields (S2-T02).
  - Any settings class or field other than Localization (owned by their first consumers); the Admin Settings cluster (S6-T01).
  - Profile and preferences pages that expose the locale selector to travelers (Stage 4 owners) — this issue provides the action they call.
  - Locale columns on other tables (OQ-54, Stage 4–5 owners); adding a new content language.
  - Mail templates' localization (S6-T06) and PWA locale handling (S6-T14).
- **Preserved behaviour:** `users.locale` CHECK from S1-T01 unchanged; content storage keyed by base languages.
- **Expected deliverables:** resolver, fallback configuration, locale-change action, Localization settings class and migration, tests.
- **Authorized documentation changes:** to be fixed by the scope freeze; expected none beyond this specification's evidence.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | The supported UI locales are exactly `es`, `es_MX`, `es_419`, `en`, `en_US`, `fr`, `fr_FR`; the content-language set (`es`, `en`, `fr`) is consumed from S1-T16's translation foundation, not redefined here | [SPEC][spec] L42, L107 |
| FR-02 | For an authenticated user, the UI locale is `users.locale` | [LOC §3.1](../../architecture/localization-geography-and-accessibility.md#31-languages-and-locales) |
| FR-03 | For an unauthenticated request, a request-level preference is honoured only if it is one of the supported locales; otherwise the locale is Spanish. No visitor or guest record is created to remember it | [SPEC][spec] L279; Stage 4 boundary |
| FR-04 | Missing UI translation keys fall back variant → base → `en` | [SPEC][spec] L279 |
| FR-05 | Resolving a regional UI locale never changes the content language set or its `en` fallback established by S1-T16; content is read with the base language of the resolved locale, never a regional variant key | [SPEC][spec] L42, L279 |
| FR-06 | The locale-change action accepts only a supported locale, changes only the acting user's `users.locale`, and rejects any other value or target user | [SPEC][spec] L107; [repository-conventions.md §6](../../development/repository-conventions.md#6-actions-transactions-events-and-jobs) |
| FR-07 | Dates, numbers and currency display follow the resolved regional locale without altering stored values (UTC timestamps, integer minor units) | [LOC §3.1](../../architecture/localization-geography-and-accessibility.md#31-languages-and-locales), [§5](../../architecture/localization-geography-and-accessibility.md#5-time-schedules-and-money) |
| FR-08 | The `Localization` settings class contains exactly the fields and defaults approved under OQ-44b-LOC; no secret, provider identifier or unapproved key is present | [INF §6](../../architecture/infrastructure-and-integrations.md#6-persistent-settings); A-05 |
| FR-09 | A fail-safe derived from the fallback chain ([SPEC][spec] L279), confirmed at intake: a corrupt or unsupported persisted locale value (for example after a manual database edit that bypasses validation) resolves through the fallback chain rather than failing the request | [LOC §8](../../architecture/localization-geography-and-accessibility.md#8-failure-boundaries) |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- Consumes `users.locale` (S1-T01; CHECK on the seven values). Its default value is part of OQ-44b-LOC; if the decision sets a database default, the change to S1-T01's column is an additive migration owned here and recorded in the scope freeze.
- Creates the `Localization` settings entries through a settings migration on the S1-T15 infrastructure (package-owned persistence; VER-14).

### Models and casts

The settings class casts each approved field to its declared type. No new Eloquent model.

### Relationships

Not applicable.

### Constraints and indexes

Not applicable beyond the existing `users.locale` CHECK.

### Services and actions

- Locale resolver invoked per request before panel rendering.
- `ChangeLocale`-style action (name decided at intake): actor = authenticated user; input = locale; authorization = self only; validation = supported list; transaction = single update. No outbox event.

### Authorization and ownership

A user may change only their own locale. Admin editing of another user's locale, if ever needed, belongs to S1-T13 and is not provided here. Editing Localization settings in the UI belongs to S6-T01 with its permissions and audit (OQ-44a).

### Filament resources and UI behaviour

No resource or page. Panels pick up the resolved locale for chrome. The locale selector UI is provided by profile pages of later owners.

### Events and jobs

Not applicable.

### External integrations

Not applicable.

### Cache and consistency

Resolved settings values may be cached by the settings package; a settings change must be visible to the resolver without restarting workers (verified with the S1-T15 contract). No cached locale outlives a user's locale change beyond the next request.

### Privacy and security

- The unauthenticated preference is not persisted server-side and is not linked to any identifier.
- Invalid locale input cannot reach translation-file path resolution (no path traversal through locale strings).

### Accessibility

The resolved locale sets the document language attribute so screen readers announce content correctly; long translated strings must not break panel layout (manual check, VER-11).

### Localization and formatting

Covered by FR-01…FR-07.

## Ordered implementation tasks

1. Confirm OQ-44b-LOC is decided and prerequisites are integrated.
2. Create the Localization settings class and migration with the approved fields only (FR-08).
3. Implement the resolver and fallback chain (FR-02…FR-05, FR-09).
4. Implement the locale-change action with validation (FR-06).
5. Configure locale-aware formatting (FR-07).
6. Add unit, feature and settings tests on SQLite in-memory; run manual language-attribute and long-string checks.
7. Record evidence.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | A user with `users.locale = es_MX` sees Admin, Business or Account chrome in `es_MX`; a key missing in `es_MX` renders the `es` string, and one missing in both renders `en` | Feature tests with fixture translation keys | Test results | FR-02, FR-04 |
| AC-02 | An unauthenticated request with a supported preference renders in that locale; with an unsupported or absent preference it renders in Spanish; no visitor row or persisted guest identifier exists afterwards | Feature tests plus database assertion | Test results | FR-03 |
| AC-03 | The locale-change action accepts each of the seven locales for the acting user and rejects `de`, `es-MX` (wrong format), an empty value and a request targeting another user | Feature tests | Test results | FR-01, FR-06 |
| AC-04 | Under `es_MX`, a translatable fixture attribute is read from its `es` value (and from `en` when `es` is missing); no `es_MX` key is read or written | Unit test over a fixture model using S1-T16's translation foundation | Test output | FR-05 |
| AC-05 | A date and an amount display differently under `en_US` and `es_MX` while stored values are unchanged | Unit tests | Test output | FR-07 |
| AC-06 | The Localization settings class exposes exactly the OQ-44b-LOC-approved fields and defaults after its migration runs | Settings test against the decision record | Test output; decision reference | FR-08; VER-14 |
| AC-07 | A `users.locale` value forced to an unsupported string (test-only bypass of validation) results in a rendered page using the fallback chain, not an error | Feature test | Test result | FR-09 |
| AC-08 | Pages declare the resolved document language, and long French and Spanish strings do not overflow panel navigation at mobile width | Manual check (VER-11) | Check record | FR-07 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Fallback chain, validation list and formatting (AC-03…AC-05) |
| Architecture tests | no | No new layer rule; existing S0-T06/S1-T05 rules apply |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Per-request resolution for authenticated and unauthenticated requests across panels (AC-01, AC-02, AC-07) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Settings migration and persisted values on real PostgreSQL by the operator (AC-06), and the `users.locale` CHECK rejecting unsupported values at the database |
| Manual Redis verification (operator, after cherry-pick) | no | Locale is not stored in Redis by this issue; session behaviour is S1-T06's |
| Filament / Livewire | yes | Livewire requests render with the same resolved locale as the initial page (part of AC-01) |
| Concurrency | no | No concurrent behaviour |
| External integration fakes | no | No external service |
| Authorized sandbox | no | Not applicable |
| Other manual verification | yes | Document language and long-string layout (AC-08) |
| Accessibility | yes | VER-11 language attribute and reflow checks |
| Dependency acceptance | yes | First settings consumer: confirm the settings package class and migration behaviour for this class (VER-14); no new package |
| Filament Blueprint | not required | No resource, page, schema, table or action is created |
| Security audit | not required | Standard tier; no panel-access, authorization or tenancy change. Self-only locale change is covered by AC-03 |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-44b-LOC | B | Ready: S1-T12 (first affected) | No field, key or default created before the decision |
| OQ-54 (related; not a blocker of this issue) | B | Ready: S4-T02 (first affected schema owner) | Non-user locale columns untouched |
| RISK-01 | — | — | Early settings decision needed before Stage 1 readiness |

Remaining assumptions: the unauthenticated preference mechanism (for example an HTTP language preference) is chosen at intake within FR-03's constraints; it stores nothing server-side. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | The Localization settings migration runs after S1-T15's settings infrastructure migration |
| Additive changes | New settings entries; an additive default on `users.locale` only if OQ-44b-LOC requires one |
| Backfills | Existing users already carry a non-null locale (S1-T01 NOT NULL); no backfill unless the decision changes stored values, which would need a scope-freeze decision |
| Data integrity | Values outside the seven locales are rejected by the CHECK |
| Environment and configuration | No new environment variable |
| Cache and configuration refresh | Clear the settings cache, configuration cache and translation cache after deployment |
| Workers and scheduler | Workers restarted so queued jobs resolve the same settings (no job depends on locale in this issue) |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Code rollback falls back to the framework default locale; settings rows remain and are harmless |
| Manual operational verification | Load each panel under `es`, `en_US` and `fr_FR` after deployment |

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

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [localization-geography-and-accessibility.md](../../architecture/localization-geography-and-accessibility.md); [infrastructure-and-integrations.md §6](../../architecture/infrastructure-and-integrations.md#6-persistent-settings) |
| Stage plan | [stage-1-identity.md](../../plans/stage-1-identity.md) |
| Related issues | [S1-T01](S1-T01-user-identity.md), [S1-T15](S1-T15-persistent-settings-foundation.md), [S1-T04](S1-T04-panel-providers-and-admission.md) (prerequisites); [S1-T11](S1-T11-business-registration-and-pending-admission.md) (adds own Localization fields), [S4-T02](../stage-4/S4-T02-trips-days-and-items.md), [S6-T01](../stage-6/S6-T01-settings-cluster.md), [S6-T06](../stage-6/S6-T06-notifications-and-mail-log.md), [S6-T14](../stage-6/S6-T14-pwa-shell-and-trip-list.md) (direct dependents); [S2-T02](../stage-2/S2-T02-translatable-markdown-and-map-fields.md) (translatable fields) |
| Related specifications | [`docs/issues/stage-1/S1-T15-persistent-settings-foundation.md`](S1-T15-persistent-settings-foundation.md); [`docs/issues/stage-1/S1-T01-user-identity.md`](S1-T01-user-identity.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None expected |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
