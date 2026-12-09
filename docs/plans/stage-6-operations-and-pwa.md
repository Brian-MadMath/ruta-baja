# Stage 6 — Operations and PWA

> **Status: approved stage plan.** Nothing in this stage is implemented or verified. No optional capability is activated. Every issue links its written specification; no issue is Ready.

Navigation: ← [Stage 5 — AI Readiness](stage-5-ai-readiness.md) · [Roadmap](README.md) · [Issue index](../issues/README.md) · [Documentation index](../README.md) · [Stage 7 — Phase 1 Release](stage-7-release.md) →

## 1. Identity and objective

Stage 6 completes operations — settings cluster, caching, workers, scheduling and outbox operations, webhooks, notifications, backups, health, GeoIP and analytics — runs the three mandatory capability evaluations, delivers the PWA and offline itinerary cache, and rehearses deployment and recovery. 19 issues: 13 mandatory implementations, 3 mandatory evaluations (CE), 3 conditional implementations (CI).

## 2. Sources and decisions

[SPEC][spec] §14 L277–297, §15 L299–310, §18 L392; [infrastructure-and-integrations.md](../architecture/infrastructure-and-integrations.md), [pwa-and-offline-storage.md](../architecture/pwa-and-offline-storage.md), [queues-scheduler-and-monitoring.md](../operations/queues-scheduler-and-monitoring.md), [backup-restore-and-data-lifecycle.md](../operations/backup-restore-and-data-lifecycle.md), [deployment-and-configuration.md](../operations/deployment-and-configuration.md). Decisions: P-D12, P-D18, P-D19, P-D24, P-D25; A-05, A-06.

## 3. Delivered capabilities and exclusions

Delivered: the Settings cluster; caching and invalidation; supervised workers and job monitoring; centralized scheduling and outbox operations; webhooks; notifications and mail logs; backups and restore; health checks and the environment indicator; GeoIP; consent-gated analytics; three recorded evaluation outcomes; the PWA shell and offline itinerary cache; a deployment and recovery rehearsal; and any conditional implementation that is explicitly activated.

Excluded: the first outbox recovery mechanism (S1-T19 already provides it); invented scheduler frequencies; any optional capability without approval; share-page caching.

## 4. Entry conditions

`STAGE-6-ENTRY` requires `STAGE-5-EXIT`, the Stage 5 changes integrated, and operator authorization.

## 5. Issue inventory

<!-- inventory:start -->
| ID | Title | Class | Type | Risk | Canonical path | Prerequisites | Readiness blockers | Not readiness blockers | Repository issue |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| S6-T01 | Settings cluster | M | feature | High-risk | [`docs/issues/stage-6/S6-T01-settings-cluster.md`](../issues/stage-6/S6-T01-settings-cluster.md) | S1-T05, S1-T12, S1-T14, S1-T15, S3-T03, S3-T08, S4-T12, S5-T02, S6-T10 | OQ-57, OQ-44a, OQ-44b-GEN | — | Unassigned |
| S6-T02 | Caching and invalidation | M | feature | High-risk | [`docs/issues/stage-6/S6-T02-caching-and-invalidation.md`](../issues/stage-6/S6-T02-caching-and-invalidation.md) | S0-T04, S1-T19, S3-T07, S4-T04 | OQ-25b, OQ-43 | OQ-25 (C, acceptance only) | Unassigned |
| S6-T03 | Queue workers and job monitoring | M | feature | High-risk | [`docs/issues/stage-6/S6-T03-queue-workers-and-job-monitoring.md`](../issues/stage-6/S6-T03-queue-workers-and-job-monitoring.md) | S0-T04, S1-T05 | OQ-27, OQ-31 | — | Unassigned |
| S6-T04 | Scheduler and outbox operations | M | feature | High-risk | [`docs/issues/stage-6/S6-T04-scheduler-and-outbox-operations.md`](../issues/stage-6/S6-T04-scheduler-and-outbox-operations.md) | S1-T19, S3-T09, S4-T08, S4-T12, S5-T05, S6-T03, S6-T07, S6-T08, S6-T09 | OQ-43, OQ-23 | — | Unassigned |
| S6-T05 | Outgoing webhooks | M | feature | High-risk | [`docs/issues/stage-6/S6-T05-outgoing-webhooks.md`](../issues/stage-6/S6-T05-outgoing-webhooks.md) | S1-T05, S1-T19, S6-T03 | OQ-30, OQ-43 | — | Unassigned |
| S6-T06 | Notifications and mail log | M | feature | High-risk | [`docs/issues/stage-6/S6-T06-notifications-and-mail-log.md`](../issues/stage-6/S6-T06-notifications-and-mail-log.md) | S1-T12, S1-T19, S6-T03 | OQ-05a, OQ-43, OQ-20a (own log retention only), OQ-42 | — | Unassigned |
| S6-T07 | Backups and restore | M | feature | High-risk | [`docs/issues/stage-6/S6-T07-backups-and-restore.md`](../issues/stage-6/S6-T07-backups-and-restore.md) | S3-T09, S4-T11, S6-T03 | OQ-20a (backup retention only), OQ-41, OQ-57 | — | Unassigned |
| S6-T08 | Health checks and environment indicator | M | feature | Standard | [`docs/issues/stage-6/S6-T08-health-checks-and-environment-indicator.md`](../issues/stage-6/S6-T08-health-checks-and-environment-indicator.md) | S0-T03, S0-T04, S1-T05, S6-T03 | OQ-05e | — | Unassigned |
| S6-T09 | GeoIP city detection | M | feature | High-risk | [`docs/issues/stage-6/S6-T09-geoip-city-detection.md`](../issues/stage-6/S6-T09-geoip-city-detection.md) | S0-T02 | OQ-26 | — | Unassigned |
| S6-T10 | Consent gated analytics | M | feature | High-risk | [`docs/issues/stage-6/S6-T10-consent-gated-analytics.md`](../issues/stage-6/S6-T10-consent-gated-analytics.md) | S1-T15, S4-T06 | OQ-35, OQ-38, OQ-44b-ANA | — | Unassigned |
| S6-T11 | Watchdog security review | CE | investigation | High-risk | [`docs/issues/stage-6/S6-T11-watchdog-security-review.md`](../issues/stage-6/S6-T11-watchdog-security-review.md) | S1-T05 | OQ-29 | — | Unassigned |
| S6-T12 | Facehash avatar review | CE | investigation | Standard | [`docs/issues/stage-6/S6-T12-facehash-avatar-review.md`](../issues/stage-6/S6-T12-facehash-avatar-review.md) | S1-T01 | OQ-29 | — | Unassigned |
| S6-T13 | Administrative impersonation decision | CE | investigation | High-risk | [`docs/issues/stage-6/S6-T13-administrative-impersonation-decision.md`](../issues/stage-6/S6-T13-administrative-impersonation-decision.md) | S1-T13 | — | OQ-05d (evaluation outcome) | Unassigned |
| S6-T14 | PWA shell and trip list | M | feature | High-risk | [`docs/issues/stage-6/S6-T14-pwa-shell-and-trip-list.md`](../issues/stage-6/S6-T14-pwa-shell-and-trip-list.md) | S1-T12, S4-T01, S4-T02 | OQ-05f | — | Unassigned |
| S6-T15 | Offline trip caching and purge | M | feature | High-risk | [`docs/issues/stage-6/S6-T15-offline-trip-caching-and-purge.md`](../issues/stage-6/S6-T15-offline-trip-caching-and-purge.md) | S4-T04, S4-T09, S4-T11, S6-T14 | OQ-48 | — | Unassigned |
| S6-T16 | Deployment and recovery rehearsal | M | chore | High-risk | [`docs/issues/stage-6/S6-T16-deployment-and-recovery-rehearsal.md`](../issues/stage-6/S6-T16-deployment-and-recovery-rehearsal.md) | S6-T01, S6-T02, S6-T03, S6-T04, S6-T05, S6-T06, S6-T07, S6-T08, S6-T09, S6-T10, S6-T14, S6-T15 | OQ-27, OQ-41 | — | Unassigned |
| S6-T17 | Administrative impersonation | CI | feature | High-risk | [`docs/issues/stage-6/S6-T17-administrative-impersonation.md`](../issues/stage-6/S6-T17-administrative-impersonation.md) | S1-T13, S1-T14, S6-T13 | OQ-05d | — | Unassigned |
| S6-T18 | Watchdog read only installation | CI | feature | High-risk | [`docs/issues/stage-6/S6-T18-watchdog-read-only-installation.md`](../issues/stage-6/S6-T18-watchdog-read-only-installation.md) | S1-T05, S6-T11 | — | — | Unassigned |
| S6-T19 | Generated avatars | CI | feature | Standard | [`docs/issues/stage-6/S6-T19-generated-avatars.md`](../issues/stage-6/S6-T19-generated-avatars.md) | S4-T07, S6-T12 | OQ-13 (generated-avatar precedence, from the S6-T12 outcome) | — | Unassigned |
<!-- inventory:end -->

## 6. Responsibilities

| Issue | Responsibility boundary |
| --- | --- |
| S6-T01 | Administrative Settings cluster; reuses S1-T15 and the domain settings already introduced by first consumers (OQ-44a, OQ-44b-GEN) |
| S6-T02 | Model and response caching and invalidation under eligibility and privacy boundaries (OQ-25 Class C, OQ-25b) |
| S6-T03 | Worker supervision and job monitoring (OQ-27, OQ-31) |
| S6-T04 | Centralized scheduling and operational outbox integration; not the first outbox recovery mechanism |
| S6-T05 | Outgoing webhooks: signing, approved hosts, SSRF controls (OQ-30) |
| S6-T06 | Localized notifications and privacy-safe mail logs (OQ-05a, OQ-42) |
| S6-T07 | Encrypted private backups; restore with deletion replay (OQ-20a backup retention, OQ-41, OQ-57) |
| S6-T08 | Health checks and environment indicator (OQ-05e) |
| S6-T09 | Local, transient, city-level GeoIP (OQ-26) |
| S6-T10 | Consent-gated analytics (OQ-35); introduces the Analytics settings fields it needs (OQ-44b-ANA) |
| S6-T11 | **Mandatory evaluation:** Watchdog security review (criteria OQ-29) |
| S6-T12 | **Mandatory evaluation:** Facehash avatar review (criteria OQ-29); its outcome decides generated-avatar precedence (OQ-13) |
| S6-T13 | **Mandatory evaluation:** administrative impersonation decision; the approach (OQ-05d) is its outcome, not its prerequisite |
| S6-T14 | Minimal first-party PWA shell and owner-scoped trip list (OQ-05f) |
| S6-T15 | Owner-isolated offline itinerary cache and purge (OQ-48); no share page cached |
| S6-T16 | Deployment and recovery rehearsal (OQ-27) |
| S6-T17 | **Conditional:** administrative impersonation, only after S6-T13 approves an approach; never via MCP |
| S6-T18 | **Conditional:** Watchdog read-only installation, only after S6-T11 approves; quarantine, external updates and lockdown stay off unless separately approved |
| S6-T19 | **Conditional:** generated avatars, only after S6-T12 approves; non-identifying seed, never the email |

## 7. Dependency-aware execution order

Waves cover mandatory issues and evaluations; conditional implementations appear only once activated.

<!-- waves:start -->
| Wave | Issues (in-stage prerequisites satisfied by earlier waves) |
| --- | --- |
| 1 | S6-T02, S6-T03, S6-T09, S6-T10, S6-T11, S6-T12, S6-T13, S6-T14 |
| 2 | S6-T01, S6-T05, S6-T06, S6-T07, S6-T08, S6-T15 |
| 3 | S6-T04 |
| 4 | S6-T16 |

Conditional implementations, only after activation: S6-T17 (after S6-T13 approves), S6-T18 (after S6-T11 approves), S6-T19 (after S6-T12 approves). Once activated, each precedes S6-T16.
<!-- waves:end -->

## 8. Conditional rules

- Each evaluation records approved, rejected or explicitly deferred. The outcome is mandatory; the implementation is not.
- An activated CI issue becomes a prerequisite of S6-T16 and STAGE-6-EXIT. A rejected or deferred one stays dormant and blocks nothing.
- Optional edge **S6-T01 → S3-T02** applies only if OQ-44a requires field auditing for settings.

## 9. Verification

| Category | Requirement |
| --- | --- |
| Environments | Automated: PHP 8.3, SQLite in-memory, in-process drivers (P-D49). Manual: operator PostgreSQL and Redis checks, and operator-run restore and rehearsal in an approved isolated environment |
| Deferred verification | VER-10 (S6-T07, S6-T16), VER-19 (S6-T15), VER-14 (S6-T01), VER-02 |
| Acceptance-only | OQ-25 (S6-T02, Class C) |

Operational rules carried from the runbooks: source lifecycle durations without invented cron frequencies; restore preserves earlier erasure; an `event_id` alone does not prove deduplication across a restore; a disconnected device cannot be purged remotely, and a TTL does not guarantee physical deletion.

## 10. Handoff to Stage 7

Stage 7 verifies across the integrated system and runs the release reviews; S6-T16 evidence feeds S7-T01…S7-T04.

## 11. Exit criteria

- All 13 mandatory implementations accepted and integrated.
- All three evaluation outcomes recorded.
- All activated conditional implementations accepted and integrated.
- Queue, scheduler and outbox recovery verified.
- Applicable integrations verified.
- Backup restore and deletion replay rehearsed.
- PWA cache exclusions and owner isolation verified.
- Deployment and recovery rehearsal complete.

A rejected or unavailable optional feature never blocks mandatory work by its absence.

## 12. Deployment and activation boundary

Optional capabilities activate only by explicit decision. Production deployment is not authorized by planning.

## 13. Risks and limitations

RISK-04, RISK-05, RISK-08.

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
