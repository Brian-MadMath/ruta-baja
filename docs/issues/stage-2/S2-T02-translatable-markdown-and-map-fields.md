# S2-T02 — Translatable markdown and map fields

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S2-T02 |
| Title | Translatable markdown and map fields |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-2/S2-T02-translatable-markdown-and-map-fields.md` |
| Stage or milestone | Stage 2 — [Catalog and taxonomy](../../plans/stage-2-catalog.md) |
| Task type | feature |
| Risk tier | Standard |
| Classification | Mandatory implementation (M) |
| Specification approval status | Draft |
| Activation decision (CI only) | Not applicable — mandatory implementation |
| Affected panels | Implementation surface: shared Filament field components under the shared-builder layer. Consuming panels: Admin (taxonomy and catalog resources, S2-T03…S2-T11) and Business (own business profile and catalog resources, S2-T07…S2-T11). The Account panel does not use these fields in Phase 1 |
| Affected application areas and layers | Shared Filament form components (translatable tabs wrapper, Markdown editor field, map field with typed coordinates); the single server-side Markdown renderer used for all display of Markdown description fields; validation rules for translated input and coordinates; Filament/Livewire tests with a test-only form fixture; compatibility-register entries for the two Filament field packages |

## Objective and context

- **Desired outcome:** every later resource can edit translated text in `es`/`en`/`fr` through accessible tabs, edit Markdown descriptions that are always stored as data and rendered by one server-side sanitizing renderer that strips raw HTML and unsafe links, and edit locations through a map field bound to normalized, typed coordinates that can be entered entirely without dragging. The packages behind these fields are accepted, and their accessibility is verified rather than assumed.
- **Relevant existing architecture:** [localization-geography-and-accessibility.md §3.2](../../architecture/localization-geography-and-accessibility.md#32-translatable-content), [§3.3](../../architecture/localization-geography-and-accessibility.md#33-markdown), [§4.2](../../architecture/localization-geography-and-accessibility.md#42-geographic-storage-and-validation), [§7](../../architecture/localization-geography-and-accessibility.md#7-accessible-interfaces-wcag-22-aa-target); [filament-panels-and-resources.md §5](../../architecture/filament-panels-and-resources.md#5-shared-builders), [§6](../../architecture/filament-panels-and-resources.md#6-page-and-interaction-conventions); [privacy-and-security.md](../../architecture/privacy-and-security.md).
- **Source authority:** [SPEC][spec] L42 (content languages), L101 (labelled fields), L105 (`tr` columns), L140 (Markdown descriptions), L158 (Leaflet fields bound to normalized coordinates, typable without dragging), L260 (Markdown is data; raw HTML and unsafe links stripped; approved link protocols), L312 (WCAG 2.2 AA target; no reliance on package defaults), L350 (translation packages), L402 (translation fallback and safe Markdown tests).
- **Behaviour that must be preserved:** S1-T16's translatable foundation (`es`/`en`/`fr` keys, `en` fallback) is reused, not reinstalled; coordinates remain longitude-first WGS84 with S1-T16's bounds; Markdown is never trusted as HTML in any language; no HTML or SVG upload path is created.
- **Applicable approved decisions:** P-D13, B1-F06; A-03 (no premature publication controls).

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S1-T16](../stage-1/S1-T16-domain-value-types-and-model-conventions.md), [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S0-T05](../stage-0/S0-T05-filament-and-frontend-toolchain.md) |
| Own stage entry | STAGE-2-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Not applicable — no optional edge or activation rule involves this issue |
| Directly blocked issues | [S2-T03](S2-T03-category-taxonomies.md), [S2-T04](S2-T04-tag-dictionary.md), [S2-T05](S2-T05-accessibility-feature-catalog.md), [S2-T06](S2-T06-catalog-content-foundation.md), [S2-T07](S2-T07-business-profiles.md) |
| Direct Class B decisions | None in the register |
| Resolution points | Not applicable — no direct decision |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | VER-18 (translatable tabs on Filament 5); VER-11 (manual accessibility of the three fields); VER-01 and VER-02 (acceptance and upstream migration review of `abdulmajeed-jamaan/filament-translatable-tabs` and `eduardoribeirodev/filament-leaflet`) |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL verification environment for the manual checks |
| Prerequisite changes present in the authorized base | S0-T05 (Filament and frontend build), S1-T05 (shared builders and base resources) and S1-T16 (translatable foundation, point type, coordinate validation) must be accepted and integrated in the authorized base; to be confirmed at intake |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Acceptance of `abdulmajeed-jamaan/filament-translatable-tabs` (VER-18) and `eduardoribeirodev/filament-leaflet` under the acceptance procedure (first owner of both).
  - A shared translatable-tabs field wrapper that edits only `es`, `en` and `fr`, with an accessible label per tab and per field, keyboard-operable tabs and long translated strings that reflow.
  - A shared Markdown description field that stores Markdown text unchanged, and the single server-side sanitizing renderer used for every display of Markdown descriptions: raw HTML is stripped, and links with protocols other than the approved ones are removed.
  - A shared map field bound to the normalized point type: separate, labelled, typed longitude and latitude inputs that work without the map, validated against S1-T16's bounds; the map view is an optional visual aid.
  - Validation rules at the action boundary for translated payloads (only allowed language keys) and coordinates.
- **Explicitly excluded:**
  - Reinstalling or reconfiguring `spatie/laravel-translatable` or the point type (S1-T16).
  - Spanish-required-at-publication enforcement (publication owners, S3-T05 and S3-T06).
  - Business contact-link validation for `website_url` and similar fields (written by S1-T11 and S2-T07; this issue's renderer only governs links inside Markdown).
  - Any domain resource, table or column; geospatial queries (S2-T01).
  - Media, HTML or SVG uploads (S3-T08 rejects them).
- **Preserved behaviour:** the shared-builder conventions of S1-T05 (presentation only through `PanelContext`; authorization repeated in actions).
- **Expected deliverables:** three shared field components, the renderer, validation rules, Filament/Livewire and unit tests, manual accessibility results, compatibility-register entries.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze; expected only the compatibility register and the record of the approved link protocols and renderer configuration. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour. If the renderer needs a package that is not already in the resolved foundation set or the approved inventory, that is a dependency change requiring an approved decision.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | `abdulmajeed-jamaan/filament-translatable-tabs` and `eduardoribeirodev/filament-leaflet` pass the acceptance procedure, with Filament 5 compatibility verified on the installed versions, before use | [DEP §6](../../development/dependencies-and-compatibility.md#6-acceptance-procedure); VER-01, VER-02, VER-18 |
| FR-02 | The translatable-tabs field edits exactly the `es`, `en` and `fr` languages; a submitted payload containing any other language key is rejected at the action boundary | [SPEC][spec] L42, L105 |
| FR-03 | Each language tab and each translated input has an accessible label; tabs are keyboard-operable and long translations reflow on mobile widths | [SPEC][spec] L101, L312 |
| FR-04 | Markdown description input is stored as entered (Markdown text in each language), never converted to stored HTML | [SPEC][spec] L140, L260 |
| FR-05 | One server-side renderer renders every Markdown description; raw HTML (including `<script>`, event-handler attributes and inline HTML blocks) is stripped from output | [SPEC][spec] L260; [LOC §3.3](../../architecture/localization-geography-and-accessibility.md#33-markdown) |
| FR-06 | The renderer removes links whose protocol is not in the approved set (for example `javascript:` and `data:` URLs are never emitted as links); the approved protocol set is recorded at the scope freeze | [SPEC][spec] L260 |
| FR-07 | The map field binds to the normalized point type and offers typed longitude and latitude inputs that set the location without any drag interaction; values outside [-180, 180] / [-90, 90] are rejected | [SPEC][spec] L158; [LOC §4.2](../../architecture/localization-geography-and-accessibility.md#42-geographic-storage-and-validation) |
| FR-08 | Coordinates submitted through the map component are re-validated at the action boundary; a swapped or out-of-range pair submitted directly (bypassing the map) is rejected | [LOC §8](../../architecture/localization-geography-and-accessibility.md#8-failure-boundaries) |
| FR-09 | The three fields are built as shared components that resources compose; they make no authorization decision and do not read the current panel for access | [FIL §5](../../architecture/filament-panels-and-resources.md#5-shared-builders) |
| FR-10 | Translation fallback on read uses S1-T16's chain; the fields never write a fallback value into a missing language | [SPEC][spec] L279, L402 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

- **Created here:** none.
- **Created by prerequisites:** none required; fields operate on `jsonb` `tr` columns and geography columns owned by table owners.
- **Package migrations:** neither Filament field package is expected to create tables; any migration they ship is reviewed under VER-02 before acceptance.

### Models and casts

Not applicable — no model. The fields use S1-T16's translatable attributes and point cast.

### Relationships

Not applicable — no relationship.

### Constraints and indexes

Not applicable — no schema. Database-level language and coordinate integrity remains the table owners' and S1-T16's.

### Services and actions

- Validation rules for translated payloads and coordinates are reusable by every action that writes these fields.
- The renderer is a server-side service with no network access; it is the only code path that turns Markdown into HTML for display.

### Authorization and ownership

Not applicable — no authorization surface. Fields are presentation components; resources and actions authorize ([FIL §5](../../architecture/filament-panels-and-resources.md#5-shared-builders)).

### Filament resources and UI behaviour

- Shared form components: translatable tabs wrapper, Markdown editor field, map field with typed coordinate inputs. Exact component APIs are verified against the installed Filament 5 and package versions; no API is assumed from memory or Filament 3 patterns.
- No resource or page is created; a test-only form fixture exercises the fields in Filament/Livewire tests.

### Events and jobs

Not applicable — no events or jobs.

### External integrations

The map component may load map tiles in the browser; the tile source is recorded at the scope freeze, and no server-side request or API key is introduced by this issue without approval. Typed coordinates work when tiles fail to load.

### Cache and consistency

Not applicable — no cache. Rendered Markdown is not cached by this issue.

### Privacy and security

- Markdown output is the main XSS boundary for business-authored text in every language; sanitization is tested with hostile input.
- Approved link protocols only; no auto-linking of unsafe URLs.
- Coordinates are public venue data; no traveler location is collected by these fields.

### Accessibility

Manual VER-11 checks on the fixture form: keyboard navigation between language tabs and fields, visible focus, screen-reader announcement of tab names and field labels, errors described in text, reflow of long translations on mobile widths, and setting a location using only typed coordinates. Package defaults are not relied on.

### Localization and formatting

Tab labels and field labels are translated UI strings; editing languages are the three content languages regardless of the UI locale.

## Ordered implementation tasks

1. Confirm at intake that S0-T05, S1-T05 and S1-T16 are integrated, and record the approved link-protocol set and map tile source in the scope freeze.
2. Accept the translatable-tabs and Leaflet packages on Filament 5 (FR-01).
3. Build the translatable-tabs wrapper and language-key validation (FR-02, FR-03, FR-10).
4. Build the Markdown field and the single sanitizing renderer (FR-04…FR-06).
5. Build the map field with typed coordinates and boundary validation (FR-07, FR-08).
6. Compose the three as shared builder components (FR-09) and add the Filament/Livewire, unit and security-focused tests.
7. Perform the manual accessibility checks and record results.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Both field packages have resolution, Filament 5 compatibility, review and audit evidence recorded; translatable tabs render and save on the installed Filament version | Dependency acceptance review; Filament/Livewire test on the fixture form | Register entries; test output | FR-01; VER-01, VER-18 |
| AC-02 | Submitting the fixture form with a `de` key (or any key outside `es`/`en`/`fr`) is rejected and nothing is saved; `es`/`en`/`fr` values save | Filament/Livewire test; action-level validation test | Test output | FR-02 |
| AC-03 | Each tab and translated input exposes an accessible name; tabs can be switched by keyboard alone; a 500-character translation reflows at a mobile viewport | Manual accessibility check; Filament/Livewire assertion on labels | Per-check results; test output | FR-03; VER-11 |
| AC-04 | Saved Markdown equals the submitted Markdown byte for byte; no HTML is stored | Feature test on the fixture | Test output | FR-04 |
| AC-05 | Rendering input containing `<script>`, `<img onerror=…>`, an inline HTML block and a `<iframe>` produces output with none of them, in each content language | Unit tests with a hostile corpus | Test output and corpus list | FR-05 |
| AC-06 | Links with `javascript:`, `data:` and other non-approved protocols are not emitted as links; approved-protocol links render | Unit tests | Test output | FR-06 |
| AC-07 | A location set solely by typing longitude and latitude (no map interaction) saves correctly longitude-first; out-of-range values show a text error and do not save | Filament/Livewire test; manual keyboard-only check | Test output; manual result | FR-07; VER-11 |
| AC-08 | A Livewire request that submits swapped or out-of-range coordinates directly, bypassing the map UI, is rejected by the action | Livewire request test | Test output | FR-08 |
| AC-09 | Architecture tests show the shared components contain no authorization logic and no current-panel access checks | Architecture test | Test output | FR-09 |
| AC-10 | Reading a field missing its `fr` value returns the `en` fallback, while the stored `fr` value remains absent after a save that did not provide it | Feature test | Test output | FR-10 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Renderer sanitization and protocol filtering (AC-05, AC-06) |
| Architecture tests | yes | Shared components hold no authorization or panel-access logic (AC-09) |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | Storage of Markdown as data and fallback behaviour (AC-04, AC-10) |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | yes | The PostgreSQL-only behaviour below is covered by tests in the suite that skip on SQLite; portable behaviour is proved by the automated tests |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Fixture saves of `jsonb` translations and geography values on real PostgreSQL by the operator (AC-04, AC-07, AC-10) |
| Manual Redis verification (operator, after cherry-pick) | no | No Redis behaviour |
| Filament / Livewire | yes | Tabs, Markdown and map fields on the fixture form, including direct Livewire submissions that bypass the UI (AC-01, AC-02, AC-07, AC-08) |
| Concurrency | no | No shared mutable state |
| External integration fakes | no | Map tiles are a browser concern; typed input is verified without tiles |
| Authorized sandbox | no | No external service |
| Other manual verification | yes | VER-11 keyboard, screen-reader, reflow and typed-coordinate checks (AC-03, AC-07) |
| Accessibility | yes | VER-11 on the three fields; package defaults are not relied on |
| Dependency acceptance | yes | Both field packages; VER-18 (AC-01) |
| Filament Blueprint | not required | The issue creates reusable Filament schema components that every catalog resource composes; read-only Blueprint planning after the scope freeze, or an explicitly approved alternative under P-D25 if Blueprint cannot run. Under P-D49 this is not large UI work: the Blueprint guidelines apply during implementation and no separate Blueprint prompt runs |
| Security audit | not required | Standard tier; no authorization, panel access or tenancy surface. XSS protection is proved by AC-05 and AC-06, not by an audit label |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| VER-18 | — | S2-T02 acceptance | Translatable tabs unverified on Filament 5 until installed and tested; a failure is escalated, not worked around with another package |
| OQ-04 (related; owned by S0-T07) | B | Ready: S0-T07. Alternative verification: decided before acceptance of any issue whose scope freeze requires Blueprint | Blueprint is required here; if unavailable, an explicitly approved alternative is needed before acceptance |
| Approved link protocols and tile source | — | This issue's scope freeze | Recorded at the scope freeze; no protocol or tile provider assumed here |

Remaining assumptions: None. This issue has no direct Class B decision; an unresolved direct Class B decision component that the register assigns to an issue blocks its readiness until its resolution point. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Not applicable — no migrations |
| Additive changes | New packages and shared components only |
| Backfills | Not applicable |
| Data integrity | Existing `tr` values are read unchanged; no stored Markdown is rewritten |
| Environment and configuration | Package configuration and the recorded tile source, if any; no secret introduced |
| Cache and configuration refresh | Frontend assets rebuilt with the S0-T05 toolchain after adding the field packages |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Reverting removes the components before resources consume them; after consumers exist, they must be reverted first. No data is changed |
| Manual operational verification | Asset build output reviewed; fixture form opens in each panel's theme |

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
| Architecture references | [localization-geography-and-accessibility.md §3](../../architecture/localization-geography-and-accessibility.md#3-localization), [§4.2](../../architecture/localization-geography-and-accessibility.md#42-geographic-storage-and-validation), [§7](../../architecture/localization-geography-and-accessibility.md#7-accessible-interfaces-wcag-22-aa-target); [filament-panels-and-resources.md](../../architecture/filament-panels-and-resources.md#5-shared-builders) |
| Stage plan | [stage-2-catalog.md](../../plans/stage-2-catalog.md) |
| Related issues | [S0-T05](../stage-0/S0-T05-filament-and-frontend-toolchain.md), [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T16](../stage-1/S1-T16-domain-value-types-and-model-conventions.md) (prerequisites); [S2-T03](S2-T03-category-taxonomies.md), [S2-T04](S2-T04-tag-dictionary.md), [S2-T05](S2-T05-accessibility-feature-catalog.md), [S2-T06](S2-T06-catalog-content-foundation.md), [S2-T07](S2-T07-business-profiles.md) (dependents); [S2-T08](S2-T08-places.md)…[S2-T11](S2-T11-offers.md) (later field consumers); [S3-T05](../stage-3/S3-T05-content-submission-and-first-publication.md), [S3-T06](../stage-3/S3-T06-published-content-updates-and-instant-edits.md) (Spanish-at-publication) |
| Related specifications | [S1-T05](../stage-1/S1-T05-base-resources-and-shared-builders.md); [S1-T16](../stage-1/S1-T16-domain-value-types-and-model-conventions.md); [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | Compatibility register entries; recorded link protocols and tile source, as fixed by the scope freeze |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
