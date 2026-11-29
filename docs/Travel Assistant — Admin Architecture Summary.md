# Travel Assistant — Admin Architecture Summary

Nov 29, 2026 · @Uriel

## Overview

All 51 decisions for the admin side are locked: three Filament panels on one domain, PostgreSQL with PostGIS and pgvector, and a privacy-first data model ready for the phase-2 AI bot embed.

- **Stack:** Laravel 13, Filament 5, PHP 8.4, PostgreSQL, Redis.
- **AI:** one provider at a time, OpenAI or Gemini, switched with `AI_PROVIDER` in `.env`. Every published record is embedded with both, so switching is instant.
- **Languages:** content in es, en and fr. Each user picks a regional variant (es\_MX, es\_419, en\_US, fr\_FR) for the interface.

## Panels and menu groups

&#91;embedded content: panels and menu groups · 3 panels, 1 offline page\]

The admin panel sees every record across 9 menu groups. Businesses see only their own rows, travelers only their own trips, and the offline page caches only the owner's saved trips.

## Tables by area

About 40 tables in 7 areas. Package-owned tables (Shield, settings, webhooks, mail log, jobs, health, backups) are listed by purpose.

| Area | Tables |
| --- | --- |
| Users and logins | users, Shield roles and permissions, passkeys, login log, social logins, consents, privacy\_requests |
| Businesses | businesses, business\_categories |
| Content | places, experiences, offers, events, event\_occurrences, a category table per content type, tags, accessibility\_features, accessibility\_featurables, media (with `business_id`) |
| Moderation | approval\_requests, internal notes (comments), audits, activity\_log |
| Travelers | traveler\_profiles, visitors, trips, trip\_days, trip\_items, saved\_items, conversations, conversation\_messages |
| AI and search | embeddings (both providers), question\_logs, widgets |
| System | settings, webhooks, mail log, jobs monitor, health checks, backups |

## Rules that apply everywhere

- **Base classes:** every resource extends a per-panel base class. Business resources are filtered to the current business.
- **Panel conventions:** list and view pages only in phase 1. Create and edit open in slide-overs. Each list page has 3 stat widgets. Every table has at least one grouping, filters, and toggleable columns. Every possible relation manager sits on the view pages.
- **Data formats:** translated fields are JSON (es/en/fr) written in Markdown. Public records carry a ULID. Money is integer cents in MXN, USD or EUR. Locations are PostGIS points. Timestamps are UTC.
- **Approval:** everything a business publishes goes through approval, except a short list of availability fields per model. The published version stays live while an edit waits for review.
- **Privacy first:** no stored IPs or live location. Sensitive needs only with opt-in consent, encrypted. Chat transcripts deleted after 90 days. Real deletion of personal data.
- **Accessibility:** panels follow WCAG 2.2 AA. Businesses describe venue accessibility; travelers can record their needs with opt-in consent.

## Defaults assumed

These apply unless you change them.

- PHP 8.4 (the GeoIP package requires it), Laravel 13, Filament 5.
- Pest for tests, Larastan for static analysis, Pint for code style.
- Laravel's strict model mode on, to catch slow lazy-loaded queries and attribute-name typos.
- PHP backed enums for every status and type.

## Still open

- [ ] Confirm `mkwebdesign/filament-watchdog-v5` and `saade/filament-facehash`: neither could be found. Share links before they are added.
- [ ] Track Filament 5 compatibility for all \~35 packages in the full spec.

## Next step

Write the full architecture spec: every table with its columns, indexes and relationships, the base classes, the panel and menu map, the package list, and a build order in phases.

Full specification: Phase 1 Spec v1.2
