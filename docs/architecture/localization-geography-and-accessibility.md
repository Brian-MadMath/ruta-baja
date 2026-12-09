# Localization, Geography and Accessibility

> **Status: approved planned architecture.** Nothing here is implemented. Accessibility conformance has **not** been verified (VER-11); translatable tabs on Filament 5 are unverified (VER-18).

## 1. Purpose and scope

Owns contracts for content languages and UI locales, translation fields and fallback, Markdown rendering, the fixed `DestinationCode` enum, PostGIS geography, timezones and schedules, money, the venue accessibility catalog, and the WCAG 2.2 AA implementation target for panels and PWA.

## 2. Authority and status

| Contract | Source | Issue (planned) |
| --- | --- | --- |
| es/en/fr content, translatable tabs | AG 13–15; [SPEC][spec] L42, L105, L279 | S1-T12 (locale), S2-T02 (fields) |
| Regional locales, Markdown | AG 20–23; L107, L260 | S1-T12, S2-T02 |
| Fixed destinations | AG 16–19; L158 | S1-T16 |
| MXN/USD/EUR minor units | AG 28–31; L164 | S1-T16, S2-T01 |
| Opening hours and occurrences | AG 36–39; L164, L150 | S2-T01, S2-T10 |
| Accessibility catalog and pivot | AG 48–51; L160–162 | S2-T05 |
| WCAG 2.2 AA | L312; SUM L40 | All UI issues; review S7-T03 |

## 3. Localization

### 3.1 Languages and locales

| Aspect | Contract ([SPEC][spec]) |
| --- | --- |
| Content languages | `es`, `en`, `fr` (L42) |
| UI locales | `es`, `es_MX`, `es_419`, `en`, `en_US`, `fr`, `fr_FR` (L107) |
| Default locale | `es` (L279) |
| Content fallback | `en` (L279) |
| UI fallback | variant → base → `en`; Spanish for users who haven't chosen (L279) |
| New content languages | Only after translation and search migrations (L279) |

Regional variants drive UI strings and formatting (dates, numbers, currency display); content stays keyed by the three base languages.

Locale resolution (S1-T12): authenticated user → `users.locale`; otherwise request/guest preference; fallback chain as above. Which localization settings are editable and their defaults: **OQ-44b-LOC** (introduced by S1-T12 as first consumer, A-05). Value domain of non-user locale columns: **OQ-54**.

### 3.2 Translatable content

- `tr` columns are `jsonb` keyed `es`/`en`/`fr` via spatie/laravel-translatable ([SPEC][spec] L105).
- Filament editing via abdulmajeed-jamaan/filament-translatable-tabs (VER-18).
- **Approved Spanish is required at publication**; other languages optional with fallback.
- Business-owned public text is moderated in every language (L42).
- Translation safety: translations are content like any other field — moderated, sanitized, never trusted as HTML.

### 3.3 Markdown

Description fields are Markdown ([SPEC][spec] L140). Markdown is data, rendered with raw HTML and unsafe links stripped (L260). Business contact links allow approved protocols and reviewed URLs only. No HTML or SVG uploads. Rendering is performed server-side by a single sanitizing renderer owned by S2-T02.

## 4. Destinations and geography

### 4.1 DestinationCode

**Contract** ([SPEC][spec] L158): the existing `DestinationCode` enum, unchanged and in this order:

| Order | Code |
| --- | --- |
| 1 | `tijuana` |
| 2 | `rosarito` |
| 3 | `ensenada` |
| 4 | `mexicali` |
| 5 | `tecate` |
| 6 | `san-felipe` |
| 7 | `san-quintin` |
| 8 | `ruta-del-vino` |

Stored as indexed text with a DB CHECK. **No destinations table.** SPEC refers to the enum "with its labels, colors and icon"; the enum is not present in this repository, so labels, colours and icon are **OQ-06**. Implementation must not invent them.

### 4.2 Geographic storage and validation

- PostGIS `geography(Point,4326)` in WGS84, **longitude first** ([SPEC][spec] L158).
- Latitude validated to [-90, 90]; longitude to [-180, 180].
- `elevation_m`: optional altitude for suitable places.
- `ST_DWithin` on geography uses meters.
- GiST indexes on location columns.
- Map input: eduardoribeirodev/filament-leaflet bound to normalized coordinates; coordinates can be typed without dragging (accessible alternative).

### 4.3 Location privacy

- City-level GeoIP is optional and **transient**, from a locally refreshed GeoLite2 database (interaction-design-foundation/laravel-geoip); no remote IP API; no stored IP or location ([SPEC][spec] L158). Licensing/refresh: OQ-26. Issue S6-T09.
- Browser location is always asked for, never required.
- No persistent precise traveler location anywhere.

## 5. Time, schedules and money

### 5.1 Timezones and schedules

- Timestamps UTC; civil dates as `date`; timezones as IANA names ([SPEC][spec] L105).
- `opening_hours` and `schedule` hold **local** weekly hours plus exceptions, validated with spatie/opening-hours (L164).
- Event times are UTC (L164); display converts using the record's IANA timezone.
- DST correctness is a required test (L402).
- AI never infers unknown prices or schedules (L164).
- Event recurrence and materialization horizon: **OQ-12**.

### 5.2 Money

- Integer minor units with currency `MXN`/`USD`/`EUR`; brick/money in casts and services ([SPEC][spec] L164).
- CHECKs: amount ≥ 0; amount and currency paired; end ≥ start.
- No floats; no conversion assumptions.
- Currency normalization is a required test (L402).

## 6. Venue accessibility

- Catalog: `accessibility_features` grouped `mobility`/`vision`/`hearing`/`cognitive`/`sensory` ([SPEC][spec] L160). Examples from SPEC: step-free entrance, accessible toilet, tactile signage, sensory-friendly hours, assistance-animal policy. Initial data source: OQ-40.
- Assignment: `accessibility_featurables` morph to Business, Place, Experience, Event with status `yes`/`partial`/`no`/`unknown` (L162).
- **Businesses describe; admins verify.** **Any edit** to an assignment clears verification and goes through approval ([SPEC][spec] L162), whoever makes it; for published content it is staged in the `update` payload. Verification itself (setting `verified_at`/`verified_by`) is a distinct admin act, not an edit of the assignment.
- **Absent data never implies accessibility.** "Unknown" and absent are both "not known", never "accessible".
- Traveler accessibility needs are stored separately and encrypted — see [privacy-and-security.md](privacy-and-security.md#sensitive-preferences). Venue data stays separate from traveler needs (L312).

Columns: [data-model.md](data-model.md#accessibility_features), [data-model.md](data-model.md#accessibility_featurables).

## 7. Accessible interfaces (WCAG 2.2 AA target)

**Contract** ([SPEC][spec] L312) for all three panels and the PWA:

- labelled inputs (every form field has an accessible label, L101);
- keyboard navigation; cluster sub-navigation tabs keyboard-operable and reflowing on mobile (L99);
- focus trapping and focus return on slide-overs;
- visible focus; meaningful headings;
- text state indicators (states as text badges, never colour alone, L101);
- sufficient contrast;
- errors described in text;
- map coordinates editable without dragging;
- alt text (localized cover alt text required before publication, L200);
- reduced-motion support;
- accessible offline fallback page (L306).

Testing must cover long translations, mobile layout and screen readers; do not rely on package defaults (L312). WCAG 2.2 AA is an **implementation target**; conformance is not claimed until S7-T03 and VER-11 manual verification pass.

## 8. Failure boundaries

- Invalid coordinates, timezone names, currency codes or schedule JSON are rejected at the action boundary, not only in forms.
- Missing translations fall back; missing Spanish blocks publication.

## 9. Integration dependencies

GeoLite2 database (local file, refreshed by scheduler, S6-T04/S6-T09). No remote geo API.

## 10. Security and privacy

No IP or precise location stored; Markdown sanitization; safe link protocols; venue accessibility unencrypted (public), traveler needs encrypted (private).

## 11. Planned verification

Currency normalization, IANA timezones and DST, occurrences, PostGIS distances, translation fallback, safe Markdown ([SPEC][spec] L402); manual keyboard, screen reader, contrast, mobile, localized forms (L403; VER-11); translatable tabs on Filament 5 (VER-18). None has run.

## 12. Applicable unresolved decisions

OQ-06 (DestinationCode labels, colours, icon), OQ-12 (recurrence horizon), OQ-26 (GeoLite2), OQ-40 (initial taxonomy and accessibility data), OQ-44b-LOC (localization settings fields), OQ-54 (locale column domains).

## 13. Related documents

Specifications citing this document (11): [S1-T12](../issues/stage-1/S1-T12-locale-resolution.md), [S1-T16](../issues/stage-1/S1-T16-domain-value-types-and-model-conventions.md), [S2-T01](../issues/stage-2/S2-T01-money-schedules-and-geospatial-queries.md), [S2-T02](../issues/stage-2/S2-T02-translatable-markdown-and-map-fields.md), [S2-T05](../issues/stage-2/S2-T05-accessibility-feature-catalog.md), [S2-T06](../issues/stage-2/S2-T06-catalog-content-foundation.md), [S2-T08](../issues/stage-2/S2-T08-places.md), [S2-T09](../issues/stage-2/S2-T09-experiences.md), [S2-T10](../issues/stage-2/S2-T10-events-and-occurrences.md), [S2-T11](../issues/stage-2/S2-T11-offers.md), [S7-T03](../issues/stage-7/S7-T03-accessibility-conformance-review.md). All specifications: [issue index](../issues/README.md); documentation map: [docs/README.md](../README.md).

[overview.md](overview.md) · [data-model.md](data-model.md) · [catalog-and-taxonomy.md](catalog-and-taxonomy.md) · [privacy-and-security.md](privacy-and-security.md) · [filament-panels-and-resources.md](filament-panels-and-resources.md) · [pwa-and-offline-storage.md](pwa-and-offline-storage.md)

## 14. Source references

[SPEC][spec] §1 L42; §4 L105, L107; §7 L158–164; §12 L260; §14 L279; §15 L306, L312; §18 L402–403; AG 13–15, AG 16–19, AG 20–23, AG 28–31, AG 36–39, AG 48–51. [SUM][sum] L11, L37, L40.

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
[sum]: <../Travel Assistant — Admin Architecture Summary.md>
