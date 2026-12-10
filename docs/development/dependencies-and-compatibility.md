# Dependencies and Compatibility

> **Status: live compatibility register with planned inventory snapshot.** The application manifests and lockfiles (`composer.json`, `composer.lock`, `package.json`, `package-lock.json`) are committed; `vendor/`, `node_modules/` and build output are not. The live register is [§10](#10-live-compatibility-register-s0-t01) with S0-T01 evidence in [§11](#11-s0-t01-verification-evidence) and later owner evidence in §11.17 onward. §4 retains the approved starting inventory snapshot.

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
| **Resolved version** | Established only by actual dependency resolution (VER-01 for Composer packages; applicable frontend lockfile resolution for frontend packages). Candidate metadata is not a resolved version |
| **Installation** | not installed until an owning issue installs the package in the application worktree |
| **Verification** | not run until VER evidence is recorded by the owning issue (foundation evidence in §11 for S0-T01) |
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

S0-T01 created the live register in §10 from the §4 inventory. For every package it records resolved version, acceptance date, evidence (resolution output, audit result, tests) and any held or rejected status when updated by owning issues. A V status from SPEC never substitutes for verified compatibility.

## 10. Live compatibility register (S0-T01)

> **Established:** 2026-12-09; **corrected:** 2026-12-09 (corrective #1 D14; corrective #2 repository and excerpts). Source inventory snapshot remains in §4. Field semantics per [§3](#3-status-vocabulary). **Resolved version** is established only by actual dependency resolution (VER-01); lockfile-only disposable resolution counts as resolved, not installed. V/T/H source status never implies verified whole-application compatibility.

### 10.1 Packages

| Package | Source status | Source version evidence | Target constraint | Resolved version | Installation | Verification | Classification | First owner | Notes |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| `laravel/framework` | V | — | `^13` | v13.46.0 | installed (application skeleton) | lockfile resolved (§11.3); skeleton `composer audit` (§11.17) | Required | S0-T02 | VER-01 |
| `filament/filament` | V | — | `^5` | v5.12.5 | installed (S0-T05; no panel) | lockfile resolved (§11.3); composer audit (§11.6); application lockfile, platform check and audit (§11.19) | Required | S0-T05 | VER-01, VER-06 |
| `laravel/ai` | V | — | — | — | not installed | not run | Required | S5-T02 | VER-07; OQ-15, OQ-33 |
| `bezhansalleh/filament-shield` | V (row "V / T") | — | — | — | not installed | not run | Required | S1-T02 | VER-05, VER-17 |
| `spatie/laravel-permission` | T (row "V / T") | — | — | — | not installed | not run | Required | S1-T02 | VER-02 |
| `filament/spatie-laravel-media-library-plugin` | T | — | — | — | not installed | not run | Required | S3-T08 | VER-01 |
| `spatie/laravel-medialibrary` | T | — | — | — | not installed | not run | Required | S3-T08 | VER-02, VER-08 |
| `filament/spatie-laravel-settings-plugin` | T | — | — | — | not installed | not run | Required | S6-T01 | VER-14 |
| `spatie/laravel-settings` | T | — | — | — | not installed | not run | Required | S1-T15 | VER-14; OQ-44a |
| `filament/spatie-laravel-tags-plugin` | T | — | — | — | not installed | not run | Required | S2-T04 | VER-01 |
| `spatie/laravel-tags` | T | — | — | — | not installed | not run | Required | S2-T04 | VER-02 |
| `spatie/laravel-translatable` | T (row "T / V") | — | — | — | not installed | not run | Required | S1-T16 | VER-01 |
| `abdulmajeed-jamaan/filament-translatable-tabs` | V (row "T / V") | — | — | — | not installed | not run | Required | S2-T02 | VER-18 |
| `spatie/laravel-model-states` | T | — | — | — | not installed | not run | Required | S1-T16 | VER-01 |
| `spatie/laravel-sluggable` | T | — | — | — | not installed | not run | Required | S1-T17 | VER-01; OQ-10 |
| `spatie/opening-hours` | T | — | — | — | not installed | not run | Required | S2-T01 | VER-01 |
| `spatie/laravel-activitylog` | T | — | — | — | not installed | not run | Required | S1-T14 | VER-02, VER-15; OQ-45 |
| `pxlrbt/filament-activity-log` | T | — | — | — | not installed | not run | Required | S3-T02 | VER-15 |
| `owen-it/laravel-auditing` | T | — | — | — | not installed | not run | Required | S3-T02 | VER-02, VER-15 |
| `tapp/filament-auditing` | T | — | — | — | not installed | not run | Required | S3-T02 | VER-15 |
| `spatie/laravel-responsecache` | T | — | — | — | not installed | not run | Required | S6-T02 | OQ-25b |
| `mike-bronner/laravel-model-caching` | T | — | — | — | not installed | not run | Required | S6-T02 | OQ-25 (Class C), OQ-25b |
| `spatie/laravel-sitemap` | T | — | — | — | not installed | not run | **Deferred** (P-D19) | — | Must read `PublishedCatalog` when built; Deferred P-D19 |
| `brick/money` | T | — | — | — | not installed | not run | Required | S2-T01 | OQ-55b |
| `danihidayatx/image-optimizer` | V | v2.2.5 | — | — | not installed | not run | Required | S3-T08 | VER-08 |
| `platformcommunity/flysystem-bunnycdn` | T ("validate private zone and promotion") | — | — | — | not installed | not run | Required | S3-T09 | VER-12; OQ-14a, OQ-14b |
| `league/flysystem-aws-s3-v3` | T | — | — | — | not installed | not run | **Conditional dependency** — never a Bunny replacement (P-D19) | S3-T09 (only if needed) | OQ-14a; Never a Bunny replacement (P-D19) |
| `interaction-design-foundation/laravel-geoip` | V | v4.3.0 | — | — | not installed | not run | Required | S6-T09 | OQ-26 |
| `eduardoribeirodev/filament-leaflet` | T | — | — | — | not installed | not run | Required | S2-T02 | VER-11 |
| `guava/filament-mcp` | V (row) | v1.0.0 (row) | — | — | not installed | not run | Required | S5-T08 | OQ-18 |
| `laravel/mcp` | V (row) | v1.0.0 (row) | — | — | not installed | not run | Required | S5-T08 | OQ-18 |
| `shuvroroy/filament-spatie-laravel-backup` | V | v4.2.1 | — | — | not installed | not run | Required | S6-T07 | VER-10; OQ-20a, OQ-41 |
| `shuvroroy/filament-spatie-laravel-health` | V | v3.3.3 | — | — | not installed | not run | Required | S6-T08 | VER-02 |
| `croustibat/filament-jobs-monitor` | T | — | — | — | not installed | not run | Required | S6-T03 | OQ-31 |
| `marjose123/filament-webhook-server` | T ("verify signing, SSRF") | — | — | — | not installed | not run | Required | S6-T05 | OQ-30 |
| `happenv-com/filament-comments` | V ("low adoption, review source") | v2.1.0 | — | — | not installed | not run | Required, source review first | S3-T12 | VER-09; RISK-03 |
| `dutchcodingcompany/filament-socialite` | T | — | — | — | not installed | not run | Required | S1-T07 | OQ-07 |
| `marcelweidum/filament-passkeys` | T | — | — | — | not installed | not run | Required | S1-T08 | — |
| `l3aro/filament-turnstile` | T | — | — | — | not installed | not run | Required | S1-T06 | OQ-38 |
| `wallacemartinss/filament-security` | T ("no IP persistence") | — | — | — | not installed | not run | Required | S1-T06 | OQ-32 (Class C) |
| `jeffersongoncalves/filament-cookie-consent` | T | — | — | — | not installed | not run | Required | S4-T06 | OQ-44b-PRV |
| `jeffersongoncalves/filament-gtm` | T ("consent-gated") | — | — | — | not installed | not run | Required capability; provider selection open | S6-T10 | OQ-35, OQ-38 |
| `jeffersongoncalves/filament-umami` | T ("consent-gated") | — | — | — | not installed | not run | Required capability; provider selection open | S6-T10 | OQ-35, OQ-38 |
| `saade/filament-facehash` | V | v1.0.0 | — | — | not installed | not run | **Conditional implementation** after mandatory evaluation | S6-T12 (evaluation) | OQ-13, OQ-29; Mandatory evaluation before installation |
| `mkwebdesign/filament-watchdog-v5` | V + review gate | 1.0.0 | — | — | not installed | not run | **Conditional implementation** after mandatory evaluation | S6-T11 (evaluation) | OQ-29; Mandatory evaluation before installation |

### 10.2 Queued capabilities

| Capability | Source status | Source version evidence | Target constraint | Resolved version | Installation | Verification | Classification | First owner | Notes |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| Mail log | T/H | — | — | — | not installed | not run | Required | S6-T06 | OQ-05a |
| Passwordless login (magic link) | T/H | — | — | — | not installed | not run | Required | S1-T09 | OQ-05b |
| Authentication log | T/H | — | — | — | not installed | not run | Required | S1-T10 | OQ-05c |
| Impersonation | T/H | — | — | — | not installed | not run | Conditional evaluation, then conditional implementation | S6-T13 (evaluation), S6-T17 if activated | OQ-05d |
| Environment indicator | T/H | — | — | — | not installed | not run | Required | S6-T08 | OQ-05e |
| PWA | T/H | — | — | — | not installed | not run | Required | S6-T14 | OQ-05f |

### 10.3 Tooling and expected development tools

| Tooling | Source status | Source version evidence | Target constraint | Resolved version | Installation | Verification | Classification | First owner | Notes |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| Livewire 4.x | TPL; SPEC L29 | — | 4.x | v4.4.12 | installed (S0-T05; transitive via `filament/support` `^4.4.9`, no direct constraint) | lockfile resolved via Filament graph (§11.7); application lockfile (§11.19); VER-06 verified | Tooling | S0-T05 | VER-06 |
| Tailwind CSS 4.x | TPL | — | 4.x | 4.3.5 | installed (S0-T05; with `@tailwindcss/vite` 4.3.5, Vite 8.4.2) | npm lockfile resolved (§11.8); application `package-lock.json`, `npm ci`, production build (§11.19); VER-06 verified | Tooling | S0-T05 | VER-06 |
| Pest | SPEC L35 | — | `^4.7.8` | v4.7.8 | installed (S0-T06; `require-dev` `pestphp/pest`; PHPUnit locked at 12.5.33) | lockfile resolved in joint foundation graph (§11.3, §11.5); application lockfile, audit and suite run (§11.20) | Tooling | S0-T06 | Pest 5.x requires PHP 8.4 (D15) |
| Larastan | SPEC L35 | — | `^3.16.0` | v3.16.0 | installed (S0-T06; `require-dev` `larastan/larastan`; PHPStan 2.4.0) | lockfile resolved (§11.3); application lockfile, audit and analysis run (§11.20) | Tooling | S0-T06 | — |
| Pint | SPEC L35 | — | `^1.32.3` | v1.32.3 | installed (S0-T06; `require-dev` `laravel/pint`) | lockfile resolved (§11.3); application lockfile, audit and `pint --test` run (§11.20) | Tooling | S0-T06 | — |
| Laravel Boost (`laravel/boost`) | TPL §2 | — | `^2.11.1` | v2.11.1 | installed (S0-T07; `require-dev`; with `laravel/mcp` v1.3.0, `laravel/roster` v1.1.0) | Packagist metadata (§11.10); application lockfile, audit, MCP and generation verification (§11.21) | Expected development tool | S0-T07 | Never required at runtime; `config/boost.php` excludes tinker and database tools; MCP registration disabled by default (D44) |
| Filament Blueprint (`filament/blueprint`) | TPL §2, PROJECT SETTINGS | — | `^2.0` (S0-T01 attempt only; not in `composer.json`) | — | **not installed** — licensed availability limitation (D42) | Unauthenticated licensed attempt — HTTP 401 (§11.9); S0-T07 disposition (§11.21) | Expected, **licensed** development tool | S0-T07 | OQ-04, RISK-02; Blueprint-required work needs an approved P-D25 alternative before acceptance |

**Register completeness:** see [§11.12](#1112-inventory-row-by-row-comparison-ac-01-ac-10).

**Never-install (AC-10):** `parallax/filament-comments` is excluded from the register ([SPEC][spec] L378).

## 11. S0-T01 verification evidence

**Investigation dates:** 2026-12-09 (initial metadata); 2026-12-09 corrective #1 (D14 foundation); **2026-12-09 corrective #2** (Blueprint URL correction, durable excerpts).

### 11.1 Scope and decision supersession

Decision **D14** supersedes **D13** for isolated disposable resolution. Corrective #2 corrects the licensed Blueprint repository base URL ([§11.9](#119-licensed-filamentblueprint-attempt-fr-07-ac-08-b07)) and supplements execution excerpts; foundation resolution was re-executed only to capture durable logs (identical graph to corrective #1). No application-root manifests or installed dependencies were committed ([§11.16](#1116-disposable-cleanup)).

### 11.2 Environment and execution (PHP 8.3)

| Item | Value |
| --- | --- |
| PHP 8.3 executable | `/Users/omarg/Library/Application Support/Herd/bin/php83` |
| PHP version | **8.3.37** |
| Composer invocation | `php83 /Users/omarg/Library/Application Support/Herd/bin/composer` |
| Composer version | **2.10.2** |
| Node.js | **v22.23.2** |
| npm | **10.9.8** |

Isolation: `env -i` with disposable `HOME`, `COMPOSER_HOME`, `COMPOSER_CACHE_DIR`, and npm cache paths; no inherited authentication variables; no `auth.json` created.

### 11.3 Foundation Composer resolution (FR-03, AC-03, B01)

**Disposable root (corrective #2, removed):** `.disposable/s0-t01-cw2-foundation/`

**Investigation constraints (not application pins):** `php: ^8.3`, `laravel/framework: ^13`, `filament/filament: ^5`, `pestphp/pest: *`, `larastan/larastan: *`, `laravel/pint: *`, `minimum-stability: stable`.

**Command:** `composer update --no-install --no-plugins --no-scripts --no-interaction`

| Field | Result |
| --- | --- |
| Execution date | 2026-12-09 (corrective #2) |
| Exit code | **0** |
| Lockfile packages | **158** |
| Change vs corrective #1 | **None** (same resolved foundation versions) |

**PHP version excerpt (actual):**

```text
PHP 8.3.37 (cli) (built: Nov 19 2026 15:20:14) (NTS clang 17.0.0)
```

**Resolver excerpt (actual, sanitized):**

```text
Updating dependencies
Lock file operations: 158 installs, 0 updates, 0 removals
  - Locking laravel/framework (v13.46.0)
  - Locking filament/filament (v5.12.5)
  - Locking livewire/livewire (v4.4.12)
  - Locking pestphp/pest (v4.7.8)
  - Locking larastan/larastan (v3.16.0)
  - Locking laravel/pint (v1.32.3)
Writing lock file
No security vulnerability advisories found.
```

**Resolved mandatory foundation versions:**

| Package | Resolved version | Stability |
| --- | --- | --- |
| `laravel/framework` | v13.46.0 | stable |
| `filament/filament` | v5.12.5 | stable |
| `livewire/livewire` | v4.4.12 | stable |
| `pestphp/pest` | v4.7.8 | stable |
| `larastan/larastan` | v3.16.0 | stable |
| `laravel/pint` | v1.32.3 | stable |

### 11.4 Constraint conflicts and `why-not` (FR-04, AC-05, B02)

The mandatory foundation set resolved **without constraint conflict** on PHP 8.3.37. **`composer why-not` not applicable.**

**Pest (D15):** Resolver selected **`pestphp/pest` v4.7.8** (`php: ^8.3.0`), not Pest 5.x (`php: ^8.4`). Not an application pin (S0-T06).

### 11.5 Foundation package acceptance evidence (FR-06, AC-07, B03)

Lockfile-derived (2026-12-09 graph). **Installation:** not installed.

| Package | Resolved | Licence | Packagist `time` (UTC) | Direct requires (lockfile summary) | Transitive highlights | Covered by §11.6 audit |
| --- | --- | --- | --- | --- | --- | --- |
| `laravel/framework` | v13.46.0 | MIT | 2026-12-08T15:33:02+00:00 | `php: ^8.3`; Symfony 7.4 / 8.0 components; Guzzle 8.x allowed | Symfony 7.4.x, Carbon 3.15.x, Flysystem 3.36.x in graph | yes |
| `filament/filament` | v5.12.5 | MIT | 2026-12-06T12:50:23+00:00 | `filament/support` + forms/tables/actions at `self.version`; `php: ^8.2` | Locks `filament/*` **v5.12.5** set | yes |
| `livewire/livewire` | v4.4.12 | MIT | 2026-12-07T16:18:20+00:00 | `illuminate/support: ^10\|^11\|^12\|^13`; `php: ^8.1` | Required by `filament/support` `^4.4.9` | yes |
| `pestphp/pest` | v4.7.8 | MIT | 2026-08-03T20:49:44+00:00 | `phpunit/phpunit: ^12.5.33`; `php: ^8.3.0`; Pest plugins 4.x | PHPUnit **12.5.33**, Collision 8.9.6 | yes |
| `larastan/larastan` | v3.16.0 | MIT | 2026-12-04T11:33:53+00:00 | `phpstan/phpstan: ^2.4.0`; `illuminate/*: ^13` paths; `php: ^8.2` | Locks `phpstan/phpstan` **2.4.0** | yes |
| `laravel/pint` | v1.32.3 | MIT | 2026-11-11T16:45:13+00:00 | `php: ^8.3.0` | No additional packages in lock beyond Pint | yes |

Feature packages appearing only transitively are not accepted (FR-09).

### 11.6 Composer audit (FR-06, AC-07)

**Command:** `composer audit --locked --no-interaction`

| Field | Result |
| --- | --- |
| Exit code | **0** |
| Security advisories | **0** |
| Abandoned packages | **none** |
| Graph scope | **158** packages |

**Audit excerpt (actual):**

```text
No security vulnerability advisories found.
```

### 11.7 Livewire and VER-06 input (AC-06, B08)

| Item | Evidence |
| --- | --- |
| Resolved Livewire | **v4.4.12** |
| Requiring chain | `filament/filament` v5.12.5 → `filament/support` v5.12.5 → `livewire/livewire` **^4.4.9** |
| 4.x target | **Met** |
| VER-06 | Input recorded — S0-T05 owns build verification |

### 11.8 Tailwind CSS resolution and review (B08)

**Disposable roots (removed):** `.disposable/s0-t01-cw2-tailwind/` (corrective #2); `.disposable/s0-t01-cw3-tailwind-b/` (corrective #3 — resolver excerpt only; same resolved graph).

| Item | Value |
| --- | --- |
| Temporary constraint | `"tailwindcss": "^4.0"` |
| Command | `npm install --package-lock-only --ignore-scripts --no-fund --no-audit` (isolated `env -i`, disposable npm cache) |
| Exit code | **0** |
| Resolved `tailwindcss` | **4.3.5** (stable; confirmed in `package-lock.json` → `packages["node_modules/tailwindcss"].version`) |
| Licence | **MIT** (lockfile + npm registry) |
| `engines` | **Not declared** for `tailwindcss@4.3.5` in the lockfile |
| Dependencies | **None** (single top-level package; zero transitive entries) |
| npm audit command | `npm audit --package-lock-only` |
| npm audit exit | **0** |

**npm resolver excerpt (actual, sanitized — corrective #3, 2026-12-10):**

```text
up to date in 726ms
EXIT=0
```

(Lockfile generation on a clean disposable cache resolved **`tailwindcss` 4.3.5** under `^4.0`; npm reported exit **0**.)

**Maintenance / release activity (authoritative public metadata):**

| Field | Evidence |
| --- | --- |
| Source | npm registry package `tailwindcss` — `https://registry.npmjs.org/tailwindcss` |
| Resolved version | **4.3.5** |
| **Release date (`time["4.3.5"]`)** | **2026-11-06T15:16:02.164Z** |
| Prior 4.3.x releases (same major line) | 4.3.4 — 2026-11-02; 4.3.3 — 2026-07-16 (registry `time` map) |
| Maintainers (registry) | `malfaitrobin`, `adamwathan`, `reinink` (Tailwind Labs) |
| Observation date | **2026-12-10** |
| Assessment | Active **4.3.x** patch releases in 2026, including **4.3.5** within ~34 days of observation; maintainer list matches the official Tailwind npm package |

**npm audit excerpt (actual, preserved from corrective #2):**

```text
found 0 vulnerabilities
```

S0-T05 owns Vite/Filament integration and build verification.

### 11.9 Licensed `filament/blueprint` attempt (FR-07, AC-08, B07)

**Official Composer repository (Filament 5 documentation):** `https://packages.filamentphp.com/composer`

**Temporary constraint:** `filament/blueprint: ^2.0`
**Disposable root (corrective #2, removed):** `.disposable/s0-t01-cw2-blueprint/`

Executed **after** foundation work, in a **separate** disposable project (foundation manifest had **no** licensed repository).

**Commands (PHP 8.3.37, isolated env, no credentials):**

1. `composer update --no-install --no-plugins --no-scripts --no-interaction`
2. `composer require filament/blueprint:^2.0 --no-plugins --no-scripts --no-interaction --no-install`

| Field | Result |
| --- | --- |
| Exit code | **100** (both) |
| `vendor/` | **not created** |
| `auth.json` / `COMPOSER_AUTH` | **not created / not used** |

**Sanitized authentication excerpt (actual):**

```text
The 'https://packages.filamentphp.com/composer/packages.json' URL required
authentication (HTTP 401).
You must be using the interactive console to authenticate
```

**Outcome:** Licensed package **unavailable without credentials**. OQ-04 installation remains **S0-T07**. Foundation resolution remained independent (**AC-09**).

### 11.10 Boost availability (recording only)

`laravel/boost` **v2.11.1** on public Packagist (`php: ^8.2`). Not installed (S0-T07).

### 11.11 Prior metadata pass (traceability)

Packagist/npm candidates from the pre-D14 pass are superseded by lockfile resolution for foundation components.

### 11.12 Inventory row-by-row comparison (AC-01, AC-10)

| # | Inventory source | Identity | Register presence | Field correspondence |
| --- | --- | --- | --- | --- |
| 1 | §4.1 | `laravel/framework` | present | source status, classification, first owner preserved |
| 2 | §4.1 | `filament/filament` | present | source status, classification, first owner preserved |
| 3 | §4.1 | `laravel/ai` | present | source status, classification, first owner preserved |
| 4 | §4.1 | `bezhansalleh/filament-shield` | present | source status, classification, first owner preserved |
| 5 | §4.1 | `spatie/laravel-permission` | present | source status, classification, first owner preserved |
| 6 | §4.1 | `filament/spatie-laravel-media-library-plugin` | present | source status, classification, first owner preserved |
| 7 | §4.1 | `spatie/laravel-medialibrary` | present | source status, classification, first owner preserved |
| 8 | §4.1 | `filament/spatie-laravel-settings-plugin` | present | source status, classification, first owner preserved |
| 9 | §4.1 | `spatie/laravel-settings` | present | source status, classification, first owner preserved |
| 10 | §4.1 | `filament/spatie-laravel-tags-plugin` | present | source status, classification, first owner preserved |
| 11 | §4.1 | `spatie/laravel-tags` | present | source status, classification, first owner preserved |
| 12 | §4.1 | `spatie/laravel-translatable` | present | source status, classification, first owner preserved |
| 13 | §4.1 | `abdulmajeed-jamaan/filament-translatable-tabs` | present | source status, classification, first owner preserved |
| 14 | §4.1 | `spatie/laravel-model-states` | present | source status, classification, first owner preserved |
| 15 | §4.1 | `spatie/laravel-sluggable` | present | source status, classification, first owner preserved |
| 16 | §4.1 | `spatie/opening-hours` | present | source status, classification, first owner preserved |
| 17 | §4.1 | `spatie/laravel-activitylog` | present | source status, classification, first owner preserved |
| 18 | §4.1 | `pxlrbt/filament-activity-log` | present | source status, classification, first owner preserved |
| 19 | §4.1 | `owen-it/laravel-auditing` | present | source status, classification, first owner preserved |
| 20 | §4.1 | `tapp/filament-auditing` | present | source status, classification, first owner preserved |
| 21 | §4.1 | `spatie/laravel-responsecache` | present | source status, classification, first owner preserved |
| 22 | §4.1 | `mike-bronner/laravel-model-caching` | present | source status, classification, first owner preserved |
| 23 | §4.1 | `spatie/laravel-sitemap` | present | source status, classification, first owner preserved |
| 24 | §4.1 | `brick/money` | present | source status, classification, first owner preserved |
| 25 | §4.1 | `danihidayatx/image-optimizer` | present | source status, classification, first owner preserved |
| 26 | §4.1 | `platformcommunity/flysystem-bunnycdn` | present | source status, classification, first owner preserved |
| 27 | §4.1 | `league/flysystem-aws-s3-v3` | present | source status, classification, first owner preserved |
| 28 | §4.1 | `interaction-design-foundation/laravel-geoip` | present | source status, classification, first owner preserved |
| 29 | §4.1 | `eduardoribeirodev/filament-leaflet` | present | source status, classification, first owner preserved |
| 30 | §4.1 | `guava/filament-mcp` | present | source status, classification, first owner preserved |
| 31 | §4.1 | `laravel/mcp` | present | source status, classification, first owner preserved |
| 32 | §4.1 | `shuvroroy/filament-spatie-laravel-backup` | present | source status, classification, first owner preserved |
| 33 | §4.1 | `shuvroroy/filament-spatie-laravel-health` | present | source status, classification, first owner preserved |
| 34 | §4.1 | `croustibat/filament-jobs-monitor` | present | source status, classification, first owner preserved |
| 35 | §4.1 | `marjose123/filament-webhook-server` | present | source status, classification, first owner preserved |
| 36 | §4.1 | `happenv-com/filament-comments` | present | source status, classification, first owner preserved |
| 37 | §4.1 | `dutchcodingcompany/filament-socialite` | present | source status, classification, first owner preserved |
| 38 | §4.1 | `marcelweidum/filament-passkeys` | present | source status, classification, first owner preserved |
| 39 | §4.1 | `l3aro/filament-turnstile` | present | source status, classification, first owner preserved |
| 40 | §4.1 | `wallacemartinss/filament-security` | present | source status, classification, first owner preserved |
| 41 | §4.1 | `jeffersongoncalves/filament-cookie-consent` | present | source status, classification, first owner preserved |
| 42 | §4.1 | `jeffersongoncalves/filament-gtm` | present | source status, classification, first owner preserved |
| 43 | §4.1 | `jeffersongoncalves/filament-umami` | present | source status, classification, first owner preserved |
| 44 | §4.1 | `saade/filament-facehash` | present | source status, classification, first owner preserved |
| 45 | §4.1 | `mkwebdesign/filament-watchdog-v5` | present | source status, classification, first owner preserved |
| 46 | §4.2 | Mail log | present (§10.2) | capability-only; no package invented |
| 47 | §4.2 | Passwordless login (magic link) | present (§10.2) | capability-only; no package invented |
| 48 | §4.2 | Authentication log | present (§10.2) | capability-only; no package invented |
| 49 | §4.2 | Impersonation | present (§10.2) | capability-only; no package invented |
| 50 | §4.2 | Environment indicator | present (§10.2) | capability-only; no package invented |
| 51 | §4.2 | PWA | present (§10.2) | capability-only; no package invented |
| 52 | §4.3 | Livewire 4.x | present (§10.3) | tooling row preserved |
| 53 | §4.3 | Tailwind CSS 4.x | present (§10.3) | tooling row preserved |
| 54 | §4.3 | Pest | present (§10.3) | tooling row preserved |
| 55 | §4.3 | Larastan | present (§10.3) | tooling row preserved |
| 56 | §4.3 | Pint | present (§10.3) | tooling row preserved |
| 57 | §4.3 | Laravel Boost (`laravel/boost`) | present (§10.3) | tooling row preserved |
| 58 | §4.3 | Filament Blueprint (`filament/blueprint`) | present (§10.3) | tooling row preserved |

**Totals recalculated:** §4.1 **45** packages, §4.2 **6** capabilities, §4.3 **7** tooling rows → **58** live register rows. **`parallax/filament-comments`:** intentionally absent (never-install alongside replacement). **Duplicates / omissions:** none.

**AC-10 spot checks:**
- `league/flysystem-aws-s3-v3`: classification `**Conditional dependency** — never a Bunny replacement (P-D19)`; notes include required gate text.
- `spatie/laravel-sitemap`: classification `**Deferred** (P-D19)`; notes include required gate text.
- `mkwebdesign/filament-watchdog-v5`: classification `**Conditional implementation** after mandatory evaluation`; notes include required gate text.
- `saade/filament-facehash`: classification `**Conditional implementation** after mandatory evaluation`; notes include required gate text.


### 11.13 VER-01 foundation portion closure (S0-T01 scope)

| VER-01 element (foundation) | Status |
| --- | --- |
| Stable PHP 8.3 resolution with quality tooling | **Executed** (§11.3) |
| Conflict diagnostics | **None required** (§11.4) |
| Licence / maintenance / transitive review | **Recorded** (§11.5) |
| `composer audit` | **Passed** (§11.6) |
| Livewire 4.x evidence | **Recorded** (§11.7) |
| Tailwind 4.x evidence | **Recorded** (§11.8) |
| Later VER-01 obligations | Package owners; S7-T04 |

### 11.14 Evidence cross-reference verification (B05)

Method: review of each `§11.x` reference in [§10](#10-live-compatibility-register-s0-t01) verification columns and the S0-T01 verification-evidence table.

| Pointer in §10 | Target | Evidence at target | Result |
| --- | --- | --- | --- |
| Foundation lockfile | §11.3 | Resolver excerpts | pass |
| Composer audit | §11.6 | Audit excerpt | pass |
| Livewire | §11.7 | Lockfile + Filament chain | pass |
| Tailwind | §11.8 | npm lockfile + audit | pass |
| Blueprint attempt | §11.9 | HTTP 401 excerpt | pass |
| Boost | §11.10 | Packagist note | pass |

### 11.15 PostgreSQL and Redis

Not contacted (out of scope).

### 11.16 Disposable cleanup

Removed before commit (corrective #2): `.disposable/s0-t01-cw2-foundation/`, `.disposable/s0-t01-cw2-blueprint/`, `.disposable/s0-t01-cw2-tailwind/`. Verified: no disposable manifests, lockfiles, `vendor/`, `node_modules/`, or credential files in the task worktree.

### 11.17 Application skeleton lockfile audit (S0-T02, VER-01)

**Context:** Official Laravel 13.11.0 project scaffold (`laravel/laravel` v13.11.0) resolved in the S0-T02 task worktree on PHP **8.3.37** (`/Users/omarg/Library/Application Support/Herd/bin/php83`). This graph is the committed application skeleton lockfile, distinct from the S0-T01 disposable foundation graph (158 packages). **Corrective #1 (2026-12-10):** removed later-owner dev tools (`laravel/pint`, `laravel/pail`, `laravel/pao` and transitive `laravel/agent-detector`).

**Root manifest (authorized S0-T02 set):**

| Section | Package | Justification |
| --- | --- | --- |
| `require` | `php: ^8.3` | Architecture minimum (P-D49) |
| `require` | `laravel/framework: ^13.17` | Application runtime (FR-01) |
| `require` | `laravel/tinker` | Stock skeleton REPL; no feature inventory package |
| `require-dev` | `fakerphp/faker` | `UserFactory` / smoke tests |
| `require-dev` | `mockery/mockery` | PHPUnit mocks (stock scaffold) |
| `require-dev` | `nunomaduro/collision` | PHPUnit error reporting (stock scaffold) |
| `require-dev` | `phpunit/phpunit` | Boot and migration verification (AC-08) |

**Recorded versions (application `composer.lock`):**

| Package | Locked version |
| --- | --- |
| `laravel/framework` | v13.46.0 |
| `laravel/tinker` | v3.2.0 |

**Commands (PHP 8.3, task worktree, corrective #1):**

| Command | Exit | Result |
| --- | --- | --- |
| `composer validate --strict` | 0 | Valid |
| `composer check-platform-reqs` | 0 | PHP 8.3.37 and required extensions satisfied |
| `composer audit --locked` | 0 | No security vulnerability advisories |

**Difference from S0-T01 foundation graph:** The skeleton lockfile contains **107** locked packages (78 runtime + 29 dev, after corrective #1), not the full Stage 0 foundation graph that included Filament, Pest, Larastan, and Pint. `laravel/pint` remains owned by **S0-T06** and is not installed in the skeleton. Later owners add their packages under the acceptance procedure (§6).

### 11.18 Redis PhpRedis runtime acceptance (S0-T04, OQ-02 / D27)

**Target:** Redis server **8.2.x** (operator-provisioned); PHP **8.3** extension **`redis`** (PhpRedis), not Predis.

| Check | Agent run (configuration / extension inspect only) | Live server |
| --- | --- | --- |
| PhpRedis loaded | `php -m \| grep redis` on PHP **8.3.37** (`/Users/omarg/Library/Application Support/Herd/bin/php83`) — **passed** | — |
| Application client config | `database.redis.client=phpredis` in production-style configuration probe | Manual `PING` via [redis-operator-verification.md](redis-operator-verification.md) §1 |
| Redis server version | Not claimed (no server contact) | Manual `INFO server` |

Predis is not a Composer dependency; cluster mode is disabled in application configuration (`REDIS_CLUSTER=false`).

### 11.19 Filament and frontend toolchain acceptance (S0-T05, VER-06)

**Context:** S0-T05 task worktree on PHP **8.3.37** (`/Users/omarg/Library/Application Support/Herd/bin/php83`), Composer **2.10.2**, Node.js **v22.23.2**, npm **10.9.8** (2026-12-10). Anonymous public distribution only (Packagist metadata with `api.github.com` dist archives, as for the existing lockfile; `registry.npmjs.org`), isolated `COMPOSER_HOME` and npm user configuration; no credentials.

**Composer (scoped installation):**

| Item | Value |
| --- | --- |
| Root constraint added | `"filament/filament": "^5"` (canonical target constraint; no direct Livewire constraint) |
| Command | `composer require 'filament/filament:^5' --no-update`, then `composer update filament/filament --with-dependencies --no-scripts` (no `-W`; root `laravel/framework` kept locked) |
| Lockfile effect | **36** additions, **0** updates, **0** removals (runtime 78 → 114; dev 29 unchanged); `platform` `php: ^8.3` and `minimum-stability: stable` unchanged |
| `laravel/framework` | **v13.46.0** (unchanged) |
| `filament/filament` | **v5.12.5** (stable; matches S0-T01 §11.3) with `filament/actions`, `forms`, `infolists`, `notifications`, `query-builder`, `schemas`, `support`, `tables`, `widgets` at v5.12.5 |
| `livewire/livewire` | **v4.4.12** — satisfies the 4.x target; required by `filament/support` `^4.4.9` (matches S0-T01 §11.7) |
| PHP compatibility | Every added package admits PHP 8.3 (`filament/*` `^8.2`; `league/csv` `^8.3.0`; `openspout/openspout` `~8.3.0 \|\| …`) |
| Composer scripts | Installed with `--no-scripts`, then run explicitly under safe testing configuration: `post-autoload-dump` (`package:discover`, `filament:upgrade`) and `post-update-cmd` (`vendor:publish --tag=laravel-assets`, no publishable resources) |
| Filament integration | Equivalent of `filament:install` without `--panels` or `--scaffold`: `@php artisan filament:upgrade` appended to `post-autoload-dump`; `/public/css/filament`, `/public/fonts/filament`, `/public/js/filament` added to `.gitignore`. `filament:upgrade` publishes the precompiled Filament assets (`filament:assets`) and clears file-based configuration, route and view caches only |
| Package migrations | `filament/actions` offers publishable `create_imports_table`, `create_exports_table`, `create_failed_import_rows_table`; not auto-loaded, not published, not adopted (first import/export owner reviews them under VER-02) |

| Command (PHP 8.3) | Exit | Result |
| --- | --- | --- |
| `composer validate --strict` | 0 | Valid |
| `composer check-platform-reqs` (vendor and `--lock`) | 0 | PHP 8.3.37 and required extensions (including `ext-intl`, `ext-zip`) satisfied |
| `composer audit --locked` | 0 | No security vulnerability advisories (baseline before the change: none) |

**Frontend (npm):**

| Item | Value |
| --- | --- |
| Manifest | Existing S0-T02 `package.json` unchanged: `tailwindcss ^4.0.0`, `@tailwindcss/vite ^4.0.0`, `vite ^8.0.0`, `laravel-vite-plugin ^3.1`, `concurrently ^10.0.3`; optional `@laravel/multiplex ^0.4.1` |
| Lockfile | `package-lock.json` (lockfileVersion 3, 139 entries) generated with `npm install --package-lock-only`; all `resolved` URLs on `registry.npmjs.org` |
| Resolved versions | `tailwindcss` **4.3.5**, `@tailwindcss/vite` **4.3.5**, `vite` **8.4.2**, `laravel-vite-plugin` **3.2.1** (bundler `rolldown` 1.4.0, `lightningcss` 1.33.0) |
| Engine requirements | Strictest: `@laravel/multiplex` `>=22.13.0` (optional), `vite`/`laravel-vite-plugin`/`rolldown` `^20.19.0 \|\| >=22.12.0`, `concurrently` `>=22`; Node v22.23.2 satisfies all |
| Lifecycle scripts | Only `fsevents` declares an install script; repository `.npmrc` sets `ignore-scripts=true` |
| `npm ci` | Exit 0 (97 packages); a clean reinstall leaves `package-lock.json` byte-identical (SHA-256 unchanged) |
| `npm audit` | Exit 0; 0 vulnerabilities |

**Production build:** `npm run build` (`vite build`) exit **0**. `public/build/manifest.json` lists the entries `resources/css/app.css` → `assets/app-*.css` (Tailwind CSS v4.3.5 banner) and `resources/js/app.js` → `assets/app-*.js`, plus the self-hosted font assets; every referenced file exists. Build output (`/public/build`) and published Filament assets stay Git-ignored and are regenerated from the committed lockfiles (`composer install` runs `filament:upgrade`; `npm ci && npm run build`).

**Negative check (S0-T05 AC-04):** a temporary `@import './s0-t05-negative-check-missing.css';` in `resources/css/app.css` made `npm run build` exit **1** (`Can't resolve './s0-t05-negative-check-missing.css'`); the file was restored byte-identical before commit.

**Filament theme pipeline:** no panel exists, so no custom theme is registered. A supplementary, uncommitted check compiled `vendor/filament/filament/resources/css/theme.css` with the installed `@tailwindcss/vite` and Vite (exit 0, Tailwind CSS v4.3.5 output) to confirm that S1-T04 can add a panel theme on this toolchain.

**Findings:** the S0-T02 `vite.config.js` font configuration (`bunny('Instrument Sans')`) downloads font files from `fonts.bunny.net` during the build and serves them from `public/build`; the build also notes that optional `fontaine` is absent (font-fallback optimisation skipped). Neither is changed by S0-T05.

**Deferred:** panel providers and themes (S1-T04); Pest, Larastan, Pint (S0-T06); Boost and Blueprint (S0-T07); CI (S0-T08).

### 11.20 Quality tooling and test harness acceptance (S0-T06)

**Context:** S0-T06 task worktree on PHP **8.3.37** (`/Users/omarg/Library/Application Support/Herd/bin/php83`), Composer **2.10.2** (2026-12-10). Anonymous public distribution only, with isolated `HOME`, `COMPOSER_HOME` and cache directories; no credentials. Composer scripts were disabled during resolution, then run explicitly under the testing environment with in-process drivers.

| Item | Value |
| --- | --- |
| Root constraints added (`require-dev`) | `"pestphp/pest": "^4.7.8"`, `"larastan/larastan": "^3.16.0"`, `"laravel/pint": "^1.32.3"` (the S0-T01 resolved versions as lower bounds) |
| Command | `composer require --dev … --no-update --no-scripts`, then `composer update pestphp/pest larastan/larastan laravel/pint phpunit/phpunit --with-dependencies --no-scripts` (no `-W`; `laravel/framework` and `nunomaduro/collision` kept locked). A dry run without `phpunit/phpunit` failed: `pestphp/pest v4.7.8 conflicts with phpunit/phpunit >12.5.33` |
| Lockfile effect | **20** additions, **1** change, **0** removals. Runtime packages 114 → 114 (unchanged); dev 29 → 49. `platform`, `platform-dev`, `minimum-stability` and `prefer-stable` unchanged |
| Changed existing package | `phpunit/phpunit` **12.5.48 → 12.5.33**: required by Pest 4.7.8's conflict rule. The root constraint `^12.5.12` already allows it and was not edited |
| Added | `pestphp/pest` v4.7.8, `pestphp/pest-plugin` v4.0.0, `pestphp/pest-plugin-arch` v4.0.2, `pestphp/pest-plugin-mutate` v4.0.1, `pestphp/pest-plugin-profanity` v4.2.1, `brianium/paratest` v7.20.0, `ta-tikoma/phpunit-architecture-test` 0.8.7, `larastan/larastan` v3.16.0, `phpstan/phpstan` 2.4.0, `phpstan/phpdoc-parser` 2.6.1, `iamcal/sql-parser` v0.7, `laravel/pint` v1.32.3, `phpdocumentor/reflection-common` 2.2.1, `phpdocumentor/reflection-docblock` 6.0.3, `phpdocumentor/type-resolver` 2.1.0, `doctrine/deprecations` 1.2.0, `webmozart/assert` 2.6.0, `composer/xdebug-handler` 3.1.0, `fidry/cpu-core-counter` 1.5.0, `jean85/pretty-package-versions` 2.1.1 |
| PHP compatibility | Every added package admits PHP 8.3 (`pestphp/*` `^8.3`; `brianium/paratest` `~8.3.0 \|\| ~8.4.0 \|\| ~8.5.0`; `larastan/larastan` `^8.2`; `laravel/pint` `^8.3.0`; others `^7.x \|\| ^8.0` or wider). Licences: MIT; PHPUnit BSD-3-Clause |
| Unchanged | `laravel/framework` v13.46.0, `filament/filament` v5.12.5, `livewire/livewire` v4.4.12 and every other runtime package; `package.json`, `package-lock.json`, `vite.config.js` |
| Not added | `pestphp/pest-plugin-laravel` (not required: Pest runs with `Tests\TestCase` through `tests/Pest.php`, and `php artisan test` runs Pest through Collision) |
| Composer scripts | `post-autoload-dump` (`package:discover`, `filament:upgrade`) and `post-update-cmd` (`vendor:publish --tag=laravel-assets`, no publishable resources) run explicitly with `APP_ENV=testing`, SQLite `:memory:` and in-process drivers; exit 0 |

| Command (PHP 8.3) | Exit | Result |
| --- | --- | --- |
| `composer validate --strict` | 0 | Valid |
| `composer check-platform-reqs` (vendor and `--lock`) | 0 | PHP 8.3.37 and required extensions satisfied |
| `composer audit --locked` | 0 | No security vulnerability advisories (baseline before the change: none) |

**S0-T06 corrective run (D39, D40, 2026-12-10).** The guard correction, count-limited analysis exceptions and formatting normalization changed no dependency: `composer.json` and `composer.lock` are byte-identical to the first S0-T06 commit, and the installed versions are unchanged (Pest 4.7.8, PHPUnit 12.5.33, Larastan 3.16.0, PHPStan 2.4.0, Pint 1.32.3). `composer audit --locked` was re-run: exit 0, no advisories.

Harness, gate commands and results: [testing-and-quality-gates.md §5.5–§5.7](testing-and-quality-gates.md#55-test-harness-and-postgresql-only-test-group-s0-t06); S0-T06 verification evidence in its [specification](../issues/stage-0/S0-T06-quality-tooling-and-test-harness.md#verification-evidence).

### 11.21 Boost and Blueprint tooling acceptance (S0-T07)

**Context:** S0-T07 task worktree on PHP **8.3.37**, Composer **2.10.2** (2026-12-10). Anonymous public distribution only, with isolated `HOME`, `COMPOSER_HOME` and cache directories; no `auth.json`, `COMPOSER_AUTH` or other credential was created, read or used. Operator decisions D41 and D42 ([decision-traceability.md §8.19](../decisions/decision-traceability.md#819-boost-contract-guideline-and-blueprint-availability-d41-d42-s0-t07)) and D44 ([§8.20](../decisions/decision-traceability.md#820-boost-mcp-safety-strategy-d44-s0-t07)).

| Item | Value |
| --- | --- |
| Root constraint added (`require-dev`) | `"laravel/boost": "^2.11.1"` (latest stable on Packagist, the version S0-T01 recorded in §11.10) |
| Command | `composer require --dev "laravel/boost:^2.11.1" --no-update --no-scripts`, then `composer update laravel/boost --no-scripts` (no `--with-dependencies`). A dry run with `--with-dependencies` would have upgraded `symfony/console`, `symfony/mime`, `symfony/process` and `symfony/string`; it was rejected |
| Lockfile effect | **6** additions, **0** changes, **0** removals. Runtime packages 114 → 114 (unchanged); dev 49 → 55. `platform`, `platform-dev`, `minimum-stability` and `prefer-stable` unchanged |
| Added (dev) | `laravel/boost` v2.11.1, `laravel/mcp` v1.3.0, `laravel/roster` v1.1.0, `orchestra/sidekick` v1.2.23, `composer/semver` 3.6.0, `symfony/yaml` v7.4.26 |
| PHP compatibility | `laravel/boost`, `laravel/mcp`, `laravel/roster` `^8.2`; `orchestra/sidekick` `^8.1`; `symfony/yaml` `>=8.2`; `composer/semver` `^5.3.2 \|\| ^7.0 \|\| ^8.0`. Laravel 13 admitted (`illuminate/*` `^12.41.1\|^13.0`). Licences: MIT |
| Unchanged | `laravel/framework` v13.46.0, `filament/filament` v5.12.5, `livewire/livewire` v4.4.12, Pest 4.7.8, PHPUnit 12.5.33, Larastan 3.16.0, PHPStan 2.4.0, Pint 1.32.3 and every runtime package; `package.json`, `package-lock.json`, `vite.config.js`, `phpunit.xml`, `phpstan.neon`, `pint.json` |
| Composer scripts | `package:discover` and `filament:upgrade` run explicitly on PHP 8.3; exit 0 |
| Runtime behaviour | Boost's service provider registers nothing when `APP_ENV` is `testing`, and nothing outside `local` unless debug is on. With `config/boost.php` the browser logger is off, so no route or middleware is added (`route:list` shows no `_boost` route) |

| Command (PHP 8.3) | Exit | Result |
| --- | --- | --- |
| `composer validate --strict` | 0 | Valid |
| `composer check-platform-reqs` (vendor and `--lock`) | 0 | PHP 8.3.37 and required extensions satisfied |
| `composer audit --locked` | 0 | No security vulnerability advisories (baseline before the change: none) |
| `composer quality` | 0 | 103 passed, 4 skipped (`pgsql` group), 727 assertions; Larastan and Pint passed |

**Generation.** `php artisan boost:install` (interactive; features: guidelines, skills, MCP; third-party: `filament/filament` skills; integrations: none; agent: Claude Code only), then `php artisan boost:update --no-discover` after `config/boost.php` excluded the `deployments` guideline and the `infer-conventions` skill. A second `boost:update` and a full `boost:install --guidelines --skills --mcp --no-interaction` left all 37 generated and source files byte-identical (initial round, before D44). Generation contacts no network: the commands ran with outbound IP traffic denied. Inventory and ownership: [local-environment.md §6.1](local-environment.md#61-laravel-boost-and-agent-guidelines-s0-t07).

**MCP verification (historical, accepted by D44).** A stdio probe of `php artisan boost:mcp` (protocol `2025-06-18`) from the task worktree, with outbound IP traffic denied and unresolvable PostgreSQL and Redis hosts: initialization succeeded (`Laravel Boost`); `tools/list` returned `browser-logs`, `database-connections`, `get-absolute-url`, `last-error`, `read-log-entries`, `search-docs` (no `tinker`, `database-query`, `database-schema` or `record-rule`); the server's working directory was the task worktree; `application-info` reported PHP 8.3, Laravel 13.46.0 and `laravel/boost` 2.11.1, which the primary checkout does not have. The same result was obtained with a temporary worktree `.env` (since deleted). `search-docs` returned version-specific Boost documentation from `https://boost.laravel.com` in a third startup that ran **outside** the network sandbox; Boost v2.11.1 disables TLS certificate verification when `APP_ENV` is `local` or `testing`, so that request ran unverified. Both are historical observations; D44 forbids repeating them.

**Default MCP state (D44).** MCP activation is disabled by default: the supported interactive `boost:install` (features AI Guidelines and Agent Skills only, agent Claude Code, package `filament/filament`) rewrote `boost.json` without the MCP feature and dropped the generated MCP tool and documentation-search guidance from `CLAUDE.md`; the generated `.mcp.json` was removed. `boost:update --no-discover` and `boost:install --guidelines --skills --no-interaction` then left every generated file byte-identical and created no `.mcp.json`. `boost:install --mcp` and `boost:mcp` require prior operator authorization of a safe startup procedure, which is pending. Claude Code's loading of the regenerated guidelines in a new session, and any MCP client activation, were not verified by S0-T07.

**Blueprint (D42).** `filament/blueprint` was not installed. The S0-T01 anonymous attempt (§11.9) already established that `https://packages.filamentphp.com/composer` requires authentication (HTTP 401); D42 permits installation only through an approved, stable, compatible and reproducible anonymous channel, and none exists, so the attempt was not repeated. No licensed repository, `auth.json` or credential was added, and `composer install` from the committed lockfile stays reproducible without credentials. Unavailable as a result: Blueprint's planning guidelines and its security-audit skill, whose exact names cannot be verified from installed source. Boost-generated guidance is not a substitute for them. Activation stays an operator action: the operator obtains a licence, provides credentials outside the repository through an approved channel, and a separately approved task adds the repository and package, verifies PHP 8.3 and Filament 5 compatibility and records the installed skill names (FR-04). Until then, each issue whose scope freeze requires Blueprint planning or a security audit needs an explicitly approved alternative verification workflow before acceptance (P-D25; [testing-and-quality-gates.md §8](testing-and-quality-gates.md#8-blueprint-security-audit-and-decision-triggers)).

## 8. Open validations

From [SPEC][spec] L423: Watchdog v5 security controls and retention; exact packages for mail log, passwordless login, auth log, impersonation, environment indicator and PWA; full lockfile resolution; Bunny adapter and region availability; model-cache compatibility; provider embedding models and dimensions; GeoLite2 licensing and refresh; legal retention and transfer review. They map to OQ-29, OQ-05a…OQ-05f, VER-01, OQ-14a/VER-12, OQ-25, OQ-15, OQ-26 and OQ-34 (with OQ-20a) in [open-questions-and-risks.md](../decisions/open-questions-and-risks.md). S0-T02 committed the application skeleton and lockfile with installed dependencies in the task worktree (`vendor/` is ignored). S0-T01 foundation disposable resolution evidence remains in §11.3–§11.8.

## 9. Related documents

Specifications citing this document (25): [S0-T01](../issues/stage-0/S0-T01-dependency-compatibility-register.md), [S0-T02](../issues/stage-0/S0-T02-laravel-application-skeleton.md), [S0-T04](../issues/stage-0/S0-T04-redis-separation-and-queue-topology.md), [S0-T05](../issues/stage-0/S0-T05-filament-and-frontend-toolchain.md), [S0-T06](../issues/stage-0/S0-T06-quality-tooling-and-test-harness.md), [S0-T07](../issues/stage-0/S0-T07-boost-and-blueprint-tooling.md), [S1-T02](../issues/stage-1/S1-T02-roles-permissions-and-shield.md), [S1-T06](../issues/stage-1/S1-T06-core-authentication-and-abuse-protection.md), [S1-T07](../issues/stage-1/S1-T07-google-sign-in.md), [S1-T08](../issues/stage-1/S1-T08-passkeys.md), [S1-T09](../issues/stage-1/S1-T09-magic-link-sign-in.md), [S1-T10](../issues/stage-1/S1-T10-authentication-event-log.md), [S1-T14](../issues/stage-1/S1-T14-activity-logging-foundation.md), [S1-T15](../issues/stage-1/S1-T15-persistent-settings-foundation.md), [S1-T16](../issues/stage-1/S1-T16-domain-value-types-and-model-conventions.md), [S1-T17](../issues/stage-1/S1-T17-business-and-category-foundation.md), [S2-T01](../issues/stage-2/S2-T01-money-schedules-and-geospatial-queries.md), [S2-T02](../issues/stage-2/S2-T02-translatable-markdown-and-map-fields.md), [S2-T04](../issues/stage-2/S2-T04-tag-dictionary.md), [S3-T02](../issues/stage-3/S3-T02-field-auditing-and-log-surfaces.md), [S3-T08](../issues/stage-3/S3-T08-media-library-and-image-processing.md), [S3-T12](../issues/stage-3/S3-T12-internal-admin-notes.md), [S4-T06](../issues/stage-4/S4-T06-consent-ledger.md), [S5-T02](../issues/stage-5/S5-T02-ai-provider-configuration.md), [S7-T04](../issues/stage-7/S7-T04-dependency-and-production-security-review.md). All specifications: [issue index](../issues/README.md); documentation map: [docs/README.md](../README.md).

[local-environment.md](local-environment.md) · [testing-and-quality-gates.md](testing-and-quality-gates.md) · [infrastructure-and-integrations.md](../architecture/infrastructure-and-integrations.md) · [decision-traceability.md](../decisions/decision-traceability.md)

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../decision-gate-template.md>
