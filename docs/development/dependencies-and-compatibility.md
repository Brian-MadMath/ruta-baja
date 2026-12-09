# Dependencies and Compatibility

> **Status: planned dependency inventory and future compatibility register.** No application, `composer.json`, `composer.lock`, `package.json` or installed dependency set exists at the accepted baseline. No package has been resolved, installed, audited or tested. S0-T01 establishes the live compatibility register at implementation time; this document is its approved starting inventory.

## 1. Purpose and scope

The canonical planned inventory of every package and queued capability selected by [SPEC][spec] §17 (L338–380) and the expected tooling from [TPL][tpl], with each item's source status, its first owning implementation issue, its classification and its acceptance gates. It also defines the acceptance procedure every package must pass before adoption.

It does not research or reassess current package availability, and it introduces no package name where the source names only a capability.

## 2. Source authority

[SPEC][spec] §17 L338–380 (manifest, status codes, acceptance gates), §19 L423 (open validations); [TPL][tpl] §2 (stack check, bootstrap tasks), C5, C14; P-D19, P-D25; A-06.

## 3. Status vocabulary

Source status and verification status are separate fields and are never merged.

| Field | Values |
| --- | --- |
| **Source status** (SPEC L340) | **V** — SPEC reports Filament 5 / Laravel 13 support in public package documentation as of 29 Nov 2026. This is a documentation finding, **not** independently verified whole-stack compatibility ("V doesn't prove the whole stack resolves"). **T** — selected; needs a clean Composer resolution and tests. **H** — on hold pending verification, security review or an exact package choice |
| **Source version evidence** | The version SPEC reports alongside a V status, attributed to SPEC; not a target pin |
| **Target constraint** | Only where SPEC states one (`^13`, `^5`); otherwise set by the owning issue at acceptance |
| **Resolved version** | Established only by an actual resolution (VER-01). Currently none |
| **Installation** | Currently not installed |
| **Verification** | Currently not run |
| **Classification** | Required · Conditional evaluation · Conditional implementation · Conditional dependency · Deferred · Tooling |

## 4. Source manifest

For every row: **resolved version — none; installation — not installed; verification — not run.** "Stage" is the stage of the first owning issue.

### 4.1 Selected packages

| Package | Purpose (SPEC) | Source status | Source version evidence | Target constraint | Classification | First owner | Stage | Later owners | Verification / OQ |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| `laravel/framework` | Runtime | V | — | `^13` | Required | S0-T02 | 0 | All | VER-01 |
| `filament/filament` | Panels | V | — | `^5` | Required | S0-T05 | 0 | S1-T04, S1-T05 | VER-01, VER-06 |
| `laravel/ai` | Agents, tools, embeddings | V | — | — | Required | S5-T02 | 5 | S5-T05, S5-T06 | VER-07; OQ-15, OQ-33 |
| `bezhansalleh/filament-shield` | Authorization | V (row "V / T") | — | — | Required | S1-T02 | 1 | S1-T13 | VER-05, VER-17 |
| `spatie/laravel-permission` | Authorization | T (row "V / T") | — | — | Required | S1-T02 | 1 | — | VER-02 |
| `filament/spatie-laravel-media-library-plugin` | Media | T | — | — | Required | S3-T08 | 3 | — | VER-01 |
| `spatie/laravel-medialibrary` | Media | T | — | — | Required | S3-T08 | 3 | S3-T09 | VER-02, VER-08 |
| `filament/spatie-laravel-settings-plugin` | Settings | T | — | — | Required | S6-T01 | 6 | — | VER-14 |
| `spatie/laravel-settings` | Settings | T | — | — | Required | S1-T15 | 1 | Settings consumers, S6-T01 | VER-14; OQ-44a |
| `filament/spatie-laravel-tags-plugin` | Taxonomy | T | — | — | Required | S2-T04 | 2 | — | VER-01 |
| `spatie/laravel-tags` | Taxonomy | T | — | — | Required | S2-T04 | 2 | S3-T10 | VER-02 |
| `spatie/laravel-translatable` | Translation | T (row "T / V") | — | — | Required | S1-T16 | 1 | S1-T17, S2-T02 | VER-01 |
| `abdulmajeed-jamaan/filament-translatable-tabs` | Translation | V (row "T / V") | — | — | Required | S2-T02 | 2 | — | VER-18 |
| `spatie/laravel-model-states` | Lifecycle | T | — | — | Required | S1-T16 | 1 | S1-T17, S1-T18, S2-T06, S3-T03 | VER-01 |
| `spatie/laravel-sluggable` | Slugs | T | — | — | Required | S1-T17 | 1 | S2-T03, S2-T06 | VER-01; OQ-10 |
| `spatie/opening-hours` | Schedules | T | — | — | Required | S2-T01 | 2 | S2-T08, S2-T09 | VER-01 |
| `spatie/laravel-activitylog` | Business events | T | — | — | Required | S1-T14 | 1 | S3-T02 | VER-02, VER-15; OQ-45 |
| `pxlrbt/filament-activity-log` | Business events UI | T | — | — | Required | S3-T02 | 3 | — | VER-15 |
| `owen-it/laravel-auditing` | Field history | T | — | — | Required | S3-T02 | 3 | — | VER-02, VER-15 |
| `tapp/filament-auditing` | Field history UI | T | — | — | Required | S3-T02 | 3 | — | VER-15 |
| `spatie/laravel-responsecache` | Caching (test invalidation) | T | — | — | Required | S6-T02 | 6 | — | OQ-25b |
| `mike-bronner/laravel-model-caching` | Caching (test invalidation) | T | — | — | Required | S6-T02 | 6 | — | OQ-25 (Class C), OQ-25b |
| `spatie/laravel-sitemap` | Future public sitemap | T | — | — | **Deferred** (P-D19) | — | — | Phase 2 or a later approved issue | Must read `PublishedCatalog` when built |
| `brick/money` | Money handling | T | — | — | Required | S2-T01 | 2 | Catalog and traveler money owners | OQ-55b |
| `danihidayatx/image-optimizer` | WebP uploads | V | v2.2.5 | — | Required | S3-T08 | 3 | — | VER-08 |
| `platformcommunity/flysystem-bunnycdn` | Bunny storage | T ("validate private zone and promotion") | — | — | Required | S3-T09 | 3 | S6-T07 | VER-12; OQ-14a, OQ-14b |
| `league/flysystem-aws-s3-v3` | Only if another S3 disk is needed | T | — | — | **Conditional dependency** — never a Bunny replacement (P-D19) | S3-T09 (only if needed) | 3 | — | OQ-14a |
| `interaction-design-foundation/laravel-geoip` | Local GeoIP | V | v4.3.0 | — | Required | S6-T09 | 6 | — | OQ-26 |
| `eduardoribeirodev/filament-leaflet` | Map fields | T | — | — | Required | S2-T02 | 2 | Catalog resources | VER-11 |
| `guava/filament-mcp` | Admin MCP | V (row) | v1.0.0 (row) | — | Required | S5-T08 | 5 | — | OQ-18 |
| `laravel/mcp` | Admin MCP | V (row) | v1.0.0 (row) | — | Required | S5-T08 | 5 | — | OQ-18 |
| `shuvroroy/filament-spatie-laravel-backup` | Backups | V | v4.2.1 | — | Required | S6-T07 | 6 | S6-T16 | VER-10; OQ-20a, OQ-41 |
| `shuvroroy/filament-spatie-laravel-health` | Health checks | V | v3.3.3 | — | Required | S6-T08 | 6 | — | VER-02 |
| `croustibat/filament-jobs-monitor` | Jobs monitor | T | — | — | Required | S6-T03 | 6 | — | OQ-31 |
| `marjose123/filament-webhook-server` | Outgoing webhooks | T ("verify signing, SSRF") | — | — | Required | S6-T05 | 6 | — | OQ-30 |
| `happenv-com/filament-comments` | Admin notes | V ("low adoption, review source") | v2.1.0 | — | Required, source review first | S3-T12 | 3 | — | VER-09; RISK-03 |
| `dutchcodingcompany/filament-socialite` | Google sign-in | T | — | — | Required | S1-T07 | 1 | — | OQ-07 |
| `marcelweidum/filament-passkeys` | Passkeys | T | — | — | Required | S1-T08 | 1 | — | — |
| `l3aro/filament-turnstile` | Turnstile | T | — | — | Required | S1-T06 | 1 | — | OQ-38 |
| `wallacemartinss/filament-security` | Disposable emails, honeypot | T ("no IP persistence") | — | — | Required | S1-T06 | 1 | — | OQ-32 (Class C) |
| `jeffersongoncalves/filament-cookie-consent` | Consent UI | T | — | — | Required | S4-T06 | 4 | S6-T10 | OQ-44b-PRV |
| `jeffersongoncalves/filament-gtm` | Analytics | T ("consent-gated") | — | — | Required capability; provider selection open | S6-T10 | 6 | — | OQ-35, OQ-38 |
| `jeffersongoncalves/filament-umami` | Analytics | T ("consent-gated") | — | — | Required capability; provider selection open | S6-T10 | 6 | — | OQ-35, OQ-38 |
| `saade/filament-facehash` | Avatars | V | v1.0.0 | — | **Conditional implementation** after mandatory evaluation | S6-T12 (evaluation) | 6 | S6-T19 if activated | OQ-13, OQ-29 |
| `mkwebdesign/filament-watchdog-v5` | Security monitoring | V + review gate | 1.0.0 | — | **Conditional implementation** after mandatory evaluation | S6-T11 (evaluation) | 6 | S6-T18 if activated (read-only) | OQ-29 |

`parallax/filament-comments` is replaced by `happenv-com/filament-comments` and must **not** be installed alongside it (L378).

Where SPEC gives one status for a row naming two packages ("V / T", "T / V"), the status is attributed in the order the packages are listed; a single status or version on a paired row ("V (v1.0.0)" for the MCP pair) is attributed to the row, not independently to each package.

### 4.2 Queued capabilities without an exact package

SPEC L376 lists these as "queued features", status **T/H until exact packages are chosen**. No package name is selected here.

| Capability | Source status | Classification | First owner | Open question |
| --- | --- | --- | --- | --- |
| Mail log | T/H | Required | S6-T06 | OQ-05a |
| Passwordless login (magic link) | T/H | Required | S1-T09 | OQ-05b |
| Authentication log | T/H | Required | S1-T10 | OQ-05c |
| Impersonation | T/H | Conditional evaluation, then conditional implementation | S6-T13 (evaluation), S6-T17 if activated | OQ-05d |
| Environment indicator | T/H | Required | S6-T08 | OQ-05e |
| PWA | T/H | Required | S6-T14 | OQ-05f |

### 4.3 Expected tooling

| Tooling | Source | Classification | First owner | Notes |
| --- | --- | --- | --- | --- |
| Livewire 4.x | TPL; SPEC L29 ("as resolved by Filament") | Tooling | S0-T05 | VER-06 |
| Tailwind CSS 4.x | TPL | Tooling | S0-T05 | VER-06 |
| Pest | SPEC L35 | Tooling | S0-T06 | — |
| Larastan | SPEC L35 | Tooling | S0-T06 | — |
| Pint | SPEC L35 | Tooling | S0-T06 | — |
| Laravel Boost (`laravel/boost`) | TPL §2 | Expected development tool | S0-T07 | Never assumed installed |
| Filament Blueprint (`filament/blueprint`) | TPL §2, PROJECT SETTINGS | Expected, **licensed** development tool | S0-T07 | OQ-04, RISK-02 |

## 5. Layered delivery

Dependencies are adopted in layers. Stage 0 does **not** resolve or install every future domain package.

| Layer | Owner | Responsibility |
| --- | --- | --- |
| Register and foundation resolution | S0-T01 | Establish the live compatibility register; resolve the mandatory foundation (framework, Filament, Livewire, Tailwind, quality tooling) under target constraints |
| Foundation integration | S0-T02…S0-T08 | Skeleton (S0-T02), PostgreSQL and extensions (S0-T03), Redis (S0-T04), Filament and frontend toolchain (S0-T05), quality tooling (S0-T06), Boost and Blueprint (S0-T07), CI (S0-T08) |
| Feature-specific acceptance | Each first owner in §4 | Acceptance procedure (§6), resolution, migrations, configuration and tests when the feature is built |
| Conditional evaluation | S6-T11, S6-T12, S6-T13 | A recorded decision (approved, rejected or deferred); no installation is implied |
| Activated optional implementation | S6-T17, S6-T18, S6-T19 | Only after explicit approval; then full acceptance and a prerequisite of S6-T16 and STAGE-6-EXIT |
| Deferred capability | — | Not part of Phase 1 (public sitemap) |
| Release review | S7-T04 | Complete dependency and security review, including `composer audit`, before release |

A required package is never silently replaced by native code or an alternative package; a replacement that changes a decision needs approval (L380).

## 6. Acceptance procedure

**Contract** ([SPEC][spec] L340, L380; [TPL][tpl] C5):

1. Resolve **stable** versions with PHP 8.3 — the minimum supported version and the only agent test version (P-D49; supersedes the PHP 8.4 of SPEC L29 and L380) — and the approved target constraints in a **disposable project** (L380); pin tested stable versions in `composer.lock`; install incrementally (L340). The `php` constraint in `composer.json` must allow 8.3, and a package whose resolved version requires PHP 8.4+ is rejected or held, never forced.
2. Never force compatibility with a development branch.
3. Review maintainer activity, licence, transitive dependencies, upstream migrations and sensitive actions.
4. Verify the installed APIs against installed source (or version-aware Boost documentation), never from memory.
5. Use `composer why-not` where a constraint conflicts; run `composer audit` at each acceptance point and at S7-T04.
6. Run the applicable automated tests on PHP 8.3 with SQLite in-memory and in-process drivers; package behaviour that depends on PostgreSQL or Redis (package migrations, extensions, queues, cache, sessions) is listed as manual (PostgreSQL) or manual (Redis) checks that the operator runs after cherry-picking (P-D49). SQLite results are never presented as PostgreSQL or Redis compatibility evidence (SPEC L380).
7. Inspect installer scripts before running them; never run them blindly.
8. Enable analytics, authentication and security capabilities one at a time behind approved feature flags (OQ-38).
9. Reject abandoned, unsafe or incompatible packages; escalate any material substitution as a decision.

Package-specific gates:

| Gate | Requirement |
| --- | --- |
| `happenv-com/filament-comments` | Source review before adoption (VER-09) |
| `parallax/filament-comments` | Never installed alongside the replacement |
| Bunny adapter | Private-zone and promotion behaviour unverified until VER-12 |
| S3-compatible adapter | Conditional; never an authorized Bunny replacement (OQ-14a) |
| Public sitemap | Deferred |
| Model caching | Compatibility and invalidation verified (OQ-25) before acceptance |
| Analytics | Provider selection OQ-35; consent-gated |
| Watchdog, Facehash | Mandatory review decisions (S6-T11, S6-T12) before any installation |
| Impersonation | Conditional on S6-T13 |
| Blueprint | Expected and licensed. No credential search, workaround or licence bypass. Its absence does not prevent unrelated acceptance work; an alternative verification workflow for affected work needs explicit operator approval (OQ-04) |

## 7. Register maintenance

S0-T01 creates the live register from this inventory. For every package it records the resolved version, the acceptance date, the evidence (resolution output, audit result, tests) and any held or rejected status. A V status from SPEC never substitutes for that evidence.

## 8. Open validations

From [SPEC][spec] L423: Watchdog v5 security controls and retention; exact packages for mail log, passwordless login, auth log, impersonation, environment indicator and PWA; full lockfile resolution; Bunny adapter and region availability; model-cache compatibility; provider embedding models and dimensions; GeoLite2 licensing and refresh; legal retention and transfer review. They map to OQ-29, OQ-05a…OQ-05f, VER-01, OQ-14a/VER-12, OQ-25, OQ-15, OQ-26 and OQ-34 (with OQ-20a) in [open-questions-and-risks.md](../decisions/open-questions-and-risks.md). No Composer install or deployment has been performed.

## 9. Related documents

Specifications citing this document (25): [S0-T01](../issues/stage-0/S0-T01-dependency-compatibility-register.md), [S0-T02](../issues/stage-0/S0-T02-laravel-application-skeleton.md), [S0-T04](../issues/stage-0/S0-T04-redis-separation-and-queue-topology.md), [S0-T05](../issues/stage-0/S0-T05-filament-and-frontend-toolchain.md), [S0-T06](../issues/stage-0/S0-T06-quality-tooling-and-test-harness.md), [S0-T07](../issues/stage-0/S0-T07-boost-and-blueprint-tooling.md), [S1-T02](../issues/stage-1/S1-T02-roles-permissions-and-shield.md), [S1-T06](../issues/stage-1/S1-T06-core-authentication-and-abuse-protection.md), [S1-T07](../issues/stage-1/S1-T07-google-sign-in.md), [S1-T08](../issues/stage-1/S1-T08-passkeys.md), [S1-T09](../issues/stage-1/S1-T09-magic-link-sign-in.md), [S1-T10](../issues/stage-1/S1-T10-authentication-event-log.md), [S1-T14](../issues/stage-1/S1-T14-activity-logging-foundation.md), [S1-T15](../issues/stage-1/S1-T15-persistent-settings-foundation.md), [S1-T16](../issues/stage-1/S1-T16-domain-value-types-and-model-conventions.md), [S1-T17](../issues/stage-1/S1-T17-business-and-category-foundation.md), [S2-T01](../issues/stage-2/S2-T01-money-schedules-and-geospatial-queries.md), [S2-T02](../issues/stage-2/S2-T02-translatable-markdown-and-map-fields.md), [S2-T04](../issues/stage-2/S2-T04-tag-dictionary.md), [S3-T02](../issues/stage-3/S3-T02-field-auditing-and-log-surfaces.md), [S3-T08](../issues/stage-3/S3-T08-media-library-and-image-processing.md), [S3-T12](../issues/stage-3/S3-T12-internal-admin-notes.md), [S4-T06](../issues/stage-4/S4-T06-consent-ledger.md), [S5-T02](../issues/stage-5/S5-T02-ai-provider-configuration.md), [S7-T04](../issues/stage-7/S7-T04-dependency-and-production-security-review.md). All specifications: [issue index](../issues/README.md); documentation map: [docs/README.md](../README.md).

[local-environment.md](local-environment.md) · [testing-and-quality-gates.md](testing-and-quality-gates.md) · [infrastructure-and-integrations.md](../architecture/infrastructure-and-integrations.md) · [decision-traceability.md](../decisions/decision-traceability.md)

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../decision-gate-template.md>
