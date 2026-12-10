# Infrastructure and Integrations

> **Status: approved planned architecture.** No service is provisioned, no package is resolved or installed, and no version has been chosen. This document defines application-level infrastructure contracts; deployment instructions, runbooks and the full dependency compatibility register belong to later documentation batches (S0-T01 owns the register at implementation time).

## 1. Purpose and scope

Owns the runtime stack contract, PostgreSQL and Redis responsibilities, queues and workers, persistent settings, environment and secret boundaries, caching, the transactional outbox, outgoing webhooks, notifications and mail logs, feature flags, scheduled tasks, health and job monitoring, backups and restore, environment indicator, conditional capabilities (Watchdog, Facehash, impersonation, S3 adapter), the deferred sitemap, GeoIP and consent-gated analytics.

## 2. Authority and status

| Contract | Source | Planned issue |
| --- | --- | --- |
| PostgreSQL | AG 9–12; [SPEC][spec] L30 | S0-T03 |
| Caching | AG 24–27; L295 | S6-T02 |
| Notifications, webhooks and outbox | AG 40–43; AD43; L297 | S1-T19, S6-T04…S6-T06 |
| Redis; settings vs secrets | AG 44–47; L279, L293 | S0-T04, S1-T15, S6-T01 |
| Transactional outbox in Stage 1 | **Amendments P-D15, P-D20, A-01** | S1-T19 |
| Settings first-consumer ownership | **Amendments P-D18, P-D24, A-05** | S1-T15 + consumers |
| Conditional capabilities | **Amendments P-D19, P-D25, A-06** | S6-T11…S6-T13, S6-T17…S6-T19 |

## 3. Runtime stack and dependency status

| Item | Expected | Decision / verification |
| --- | --- | --- |
| PHP | 8.3 — minimum supported and only agent test version (P-D49; SPEC L29 states 8.4) | S0-T01, S0-T02 |
| Laravel | 13.x | VER-01 |
| Filament | 5.x | VER-01 |
| Livewire, Tailwind | as resolved by Filament (expected 4.x) | VER-06 |
| PostgreSQL | with PostGIS, pgvector, unaccent | Version OQ-01; extensions VER-03; NULLS NOT DISTINCT VER-13 |
| Redis | — | Version/client OQ-02; verification-environment isolation VER-04 |
| CI | GitHub Actions, GitHub-hosted Linux runners (D45) | OQ-03 resolved; hosted runs pending operator verification |
| Boost / Blueprint | expected dev tools | OQ-04 |

Dependency status codes from [SPEC][spec] §17 (V/T/H) are **documentation findings, not resolution results** (L340). No Composer resolution, `composer audit` or install has occurred (L423). Acceptance gates (L380): disposable-project resolution with PHP 8.3 (P-D49), `composer why-not`, `composer audit`, maintainer/licence/transitive/migration/sensitive-action review, verification on real PostgreSQL and Redis — performed by the operator's manual checks after cherry-picking, while agent tests run on SQLite in-memory and never count as PostgreSQL or Redis evidence (P-D49), no blind installer scripts, reject abandoned/unsafe packages, a native replacement that changes a decision needs approval, enable analytics/auth/security plugins one at a time behind feature flags. `parallax/filament-comments` must not be installed alongside `happenv-com/filament-comments` (L378).

**Blueprint (A-06):** Filament Blueprint remains an expected development tool. Licensing or credential limits do not prevent unrelated dependency verification or CI setup. A mandatory tooling requirement is never waived silently; if Blueprint is unavailable, any alternative verification workflow needs an explicit operator decision before affected work is accepted (OQ-04). PRE-003 requires no Blueprint.

## 4. PostgreSQL

System of record for all application and package tables, PostGIS geography, pgvector, tsvector/GIN full-text and the outbox. PostgreSQL is the only production database (P-D5). Agent tests run on SQLite in-memory with PostgreSQL-only DDL driver-guarded; PostgreSQL behaviour is verified manually by the operator on real PostgreSQL after cherry-picking ([SPEC][spec] L35; TPL C7; P-D49).

## 5. Redis

**Contract** ([SPEC][spec] L293, L295):

| Use | Separation |
| --- | --- |
| Cache | Own database + prefix |
| Queue | Own database + prefix |
| Session | Own database + prefix |
| Permission cache | Own database + prefix |

No cross-environment collisions. Redis is not a system of record; no database-backed replacement for these services.

### 5.1 Queues and workers

- Queues: `default`, `webhooks`, `media`, `ai`, `maintenance`.
- Supervised workers (supervisor product **OQ-27**); **timeouts shorter than `retry_after`**; retry with backoff; visible failures and alerts.
- Failed-job and job-monitor persistence: **OQ-31** (croustibat/filament-jobs-monitor, status T).
- Issue S6-T03.

## 6. Persistent settings

**Contract** ([SPEC][spec] L279): Spatie settings classes **General, Localization, AI, Privacy, Moderation, Media, Analytics** live under the Admin / Settings cluster with explicit permissions and audit (audit mechanism **OQ-44a**). Secrets and provider/model identifiers stay in env, never in Filament, exports, MCP or backups. Public analytics IDs may be settings; consent applies.

This governs provider/model **selection**: no setting can choose or display the live provider or model. SPEC separately requires provider/model **provenance** on processed records (L232, L234, L264) and provider/model filters for embedding status (L333). That source tension is unresolved as **OQ-57**; the provenance fields stay as defined and no exposure, filtering or backup-redaction policy is introduced here.

**Amendments P-D18, P-D24, A-05 — first-consumer ownership.** S1-T15 installs the settings infrastructure once. Each settings class and field is introduced alongside its first actual consumer; S6-T01 completes the administrative Settings cluster. No settings key, default or editable field is invented; unresolved fields remain under their OQ.

| Settings class | First consumer(s) | Fields |
| --- | --- | --- |
| Localization | S1-T12 locale resolution (also registration S1-T11) | OQ-44b-LOC (source values: default `es`, fallback `en`, content languages es/en/fr) |
| Moderation | S3-T03 approval lifecycle | OQ-44b-MOD |
| Media | S3-T08 media processing | OQ-44b-MED |
| Privacy | S4-T01 (guest expiry), S4-T05 (conversation retention), S4-T06 (consent/policy version), S4-T04 (sharing), S4-T10 (privacy requests) — before S4-T12 retention jobs | OQ-44b-PRV |
| AI (non-secret) | S5-T02 provider configuration | OQ-44b-AI |
| Analytics | S6-T10 consent-gated analytics | OQ-44b-ANA |
| General | S6-T01 (unless an earlier consumer is identified at issue specification time) | OQ-44b-GEN |

Whether each listed consumer actually needs an editable setting (versus a source-fixed constant, e.g. the 90-day retention) is part of the corresponding OQ-44b decision. Graph edges from S1-T15 to these consumers ensure the infrastructure exists first. Settings package compatibility: VER-14.

## 7. Environment and secrets

Source-listed environment variables ([SPEC][spec] L282–290): `AI_PROVIDER`, `OPENAI_API_KEY`, `GEMINI_API_KEY`, `OPENAI_CHAT_MODEL`, `GEMINI_CHAT_MODEL`, `OPENAI_EMBED_MODEL`, `GEMINI_EMBED_MODEL`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`, `BUNNY_STORAGE_ZONE`, `BUNNY_STORAGE_KEY`, `BUNNY_PUBLIC_BASE_URL`, `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY`; plus `APP_PREVIOUS_KEYS` for key rotation (L258). Hosting and secret-management products: **OQ-27**. No real environment file or credential is created or committed during PRE-003.

## 8. Caching

**Contract** ([SPEC][spec] L295):

- **Model caching** (mike-bronner/laravel-model-caching) only on public, reference and AI-read models; **never** on users, visitors, traveler data, approvals, logs or security models; switched off in panel and privileged requests. Compatibility: **OQ-25** (verification task).
- Invalidation **after commit**, including dependents; raw SQL and bulk changes invalidate explicitly.
- Permission cache resets after role changes.
- **Response cache** (spatie/laravel-responsecache) only on explicitly cacheable anonymous public routes, varied by locale, filters, widget and safe parameters; **never** authenticated, session, personal, consent, share, mutation or panel routes.
- **No personal data in shared caches** (L258). The owner-isolated minimal offline itinerary cache on the owner's device is a separate, narrowly bounded PWA exception ([pwa-and-offline-storage.md](pwa-and-offline-storage.md#42-cache-eligibility-and-exclusions)); it is not a server-side cache and never holds share pages (P-D12).
- **Eligibility immediacy.** Caching must never extend public visibility past the loss of eligibility: suspension hides all of a business's content immediately (L184), and unpublished content must not be served. Asynchronous invalidation lag is therefore not an acceptable window for eligibility-sensitive cached content. The precise mechanism is unresolved: **OQ-25b** (related to OQ-25 compatibility verification and OQ-43 event mapping). No mechanism is selected here.
- Issue S6-T02 (consumes outbox for invalidation).

## Transactional outbox

### Schema

`outbox_events` — [data-model.md](data-model.md#outbox_events).

### Contract with amendments (P-D15, P-D20, A-01)

S1-T19 (Stage 1) owns:

1. The source-defined `outbox_events` schema.
2. **Atomic persistence:** an outbox writer usable only inside an open database transaction; the event row commits or rolls back with the domain change.
3. **Post-commit processing:** a processor publishes committed events after commit; no external call inside the domain transaction.
4. **Reliable discovery** of committed but undispatched events (index (status, available_at); scheduled sweep).
5. **Foundational retry and idempotency:** `event_id` ULID is the idempotency key; consumers must be idempotent; attempts tracked; backoff.
6. **Payload isolation:** `safe_payload` contains no secrets, credentials, authentication tokens, magic-link URLs, password-reset secrets or sensitive notification payloads, and no personal data.
7. **No exactly-once claim:** external delivery is at-least-once.

Unresolved: status values (OQ-11h); status lifecycle, unregistered consumers, retention and deduplication (**OQ-43**); whether and how authentication mail uses the outbox (**OQ-42** — this does not affect S1-T19's location). S1-T06 and S1-T09 depend on S1-T19.

### Consumer lifecycle

**Amendment A-07.** Events may be committed before their consumer exists (e.g. `content.published` in Stage 3 before embeddings in Stage 5). The contract requires that such events are **not silently discarded** when a required consumer is later registered; the exact mechanism (replay from retained events, initial backfill, or both) is OQ-43. Consumers that also need pre-existing state (embeddings) perform an initial backfill ([ai-search-and-mcp.md](ai-search-and-mcp.md)).

### Event catalog and ownership

| Event ([SPEC][spec] L297) | Producer | Consumers |
| --- | --- | --- |
| `content.published` | S3-T05 | search/embeddings (S5-T05), cache/CDN (S6-T02, S3-T09), webhooks (S6-T05), notifications (S6-T06) |
| `content.updated` | S3-T06 | same |
| `content.unpublished` | S3-T13 | same, plus removal |
| `business.approved` | S3-T04 | search/embeddings — index the business and its eligible content (S5-T05), notifications, webhooks, cache |
| `business.suspended` | S3-T04 | removal from search/embeddings (S5-T05) and cache, notifications, webhooks |

These five names are the complete source-defined catalog (L297); no event name is added. Business reinstatement, published business-profile changes, approved taxonomy and accessibility changes, AI-approved note changes and other dependent refreshes have no dedicated source event; their mapping onto this catalog is **OQ-43** together with the owning issues ([ai-search-and-mcp.md](ai-search-and-mcp.md#72-eligibility-events-and-index-lifecycle)). Asynchronous consumers never determine eligibility: read-time `PublishedCatalog` checks do.

Stage 3 owns moderation-specific event creation and applicable media/publication consumers. Stage 6 completes notification, webhook, cache, scheduling, monitoring and recovery capabilities (S6-T04 scheduler and outbox operations).

## 9. Outgoing webhooks

**Contract** ([SPEC][spec] L297): marjose123/filament-webhook-server; endpoints and delivery logs use the plugin's schema. Deliveries are **HMAC-signed over timestamp, body and event ID**, retried with backoff, stripped of secrets and personal data, and checked against **SSRF**: HTTPS only, approved hosts, no private IPs, safe redirects. Plugin signing/host behaviour: **OQ-30** (status T: verify signing, SSRF). Issue S6-T05; queue `webhooks`.

## 10. Notifications and mail log

Notifications are localized; mail logs keep metadata, not sensitive bodies ([SPEC][spec] L297). Mail-log package **OQ-05a**. Issue S6-T06. Authentication mail delivery: OQ-42.

## 11. Feature flags

Analytics, auth and security plugins are enabled one at a time behind feature flags (L380). Mechanism: **OQ-38**.

## 12. Scheduled tasks

**Contract** ([SPEC][spec] L293): expiry purges, backups, health, orphan media, embedding repair, outbox, GeoLite refresh, need-stat rollups. Issue S6-T04 (depends on the owning domain issues).

## 13. Health, jobs and environment indicator

- Health checks: shuvroroy/filament-spatie-laravel-health (S6-T08).
- Jobs monitor (S6-T03; OQ-31).
- Environment indicator marks non-production without exposing secrets (L310); package **OQ-05e** (S6-T08).
- System surfaces are admin-only with explicit Shield permissions (L310).

## 14. Backups and restore

**Contract** ([SPEC][spec] L310, L256): shuvroroy/filament-spatie-laravel-backup; backups encrypted, private, segregated key access, least-privilege download (recent authentication), tested restores, bounded retention (**OQ-20a**). **Deletions replayed after restore — mechanism OQ-41** (must be resolved before S4-T11 is Ready; verification VER-10 in S6-T07). Deployment and recovery rehearsals: S6-T16.

## 15. Conditional capabilities

**Amendments P-D19, P-D25, A-06.** Evaluations are **mandatory**; implementations are **conditional**.

| Evaluation (CE, required outcome) | Conditional implementation (CI) | Activation |
| --- | --- | --- |
| S6-T11 Watchdog security review (criteria OQ-29) | S6-T18 Watchdog read-only installation | Only if S6-T11 approves |
| S6-T12 Facehash avatar review (criteria OQ-29; avatar precedence OQ-13) | S6-T19 generated avatars | Only if S6-T12 approves |
| S6-T13 administrative impersonation decision (approach OQ-05d is an outcome) | S6-T17 administrative impersonation | Only if S6-T13 approves an approach |

- An evaluation may conclude **approved, rejected or deferred**; it does not require its own approval outcome as a prerequisite for beginning.
- An activated implementation needs its own approval, package acceptance, security verification and acceptance evidence, and becomes a prerequisite of S6-T16 and Stage 6 exit.
- A rejected or explicitly deferred capability is inactive and does not block mandatory Phase 1 release.
- Watchdog: read-only until its security review; automatic quarantine, external signature updates and lockdown stay off until explicitly approved ([SPEC][spec] L310).
- Facehash: avatars from a non-identifying seed, not the email (L310).
- Impersonation is never available through MCP (L308).

Other conditional / deferred items:

- **S3-compatible adapter** (league/flysystem-aws-s3-v3): only if another S3 disk is needed; a conditional storage dependency, not an authorized replacement for Bunny (OQ-14a).
- **Public sitemap** (spatie/laravel-sitemap): deferred (P-D19); when built it must read `PublishedCatalog`.

## 16. GeoIP and analytics

- GeoIP: local GeoLite2 via interaction-design-foundation/laravel-geoip; transient, city-level; refresh scheduled; licensing **OQ-26**. Issue S6-T09.
- Analytics: jeffersongoncalves/filament-gtm, jeffersongoncalves/filament-umami — consent-gated; no third-party tracker without valid consent (L306, L373). Provider selection **OQ-35**; settings **OQ-44b-ANA**. Issue S6-T10.

## 17. Failure and concurrency

- Worker timeout < `retry_after` prevents duplicate concurrent execution of the same job.
- Outbox processing tolerates crashes between dispatch and status update by idempotent consumers keyed on `event_id`.
- Cache invalidation runs after commit. A missed invalidation of ordinary cached data may be repaired by explicit invalidation or TTL, never by caching personal routes. TTL expiry is **not** an acceptable safeguard for loss of eligibility (suspension, unpublication), which must take effect immediately (OQ-25b).

## 18. Security and privacy

No secrets in settings, exports, MCP or backups; webhook SSRF controls; mail-log metadata only; outbox payloads without personal data; system surfaces admin-only.

## 19. Planned verification

Cache isolation; worker restart; failover; backup restore; dependency audit (L402–403); outbox atomicity; webhook signature and SSRF; VER-01, VER-02, VER-03, VER-04, VER-06, VER-10, VER-13, VER-14. None has run.

## 20. Applicable unresolved decisions

OQ-01, OQ-02, OQ-03, OQ-04, OQ-05a, OQ-05d, OQ-05e, OQ-11h, OQ-13, OQ-14a, OQ-20a, OQ-25, OQ-25b (eligibility-safe cache invalidation), OQ-26, OQ-27, OQ-29, OQ-30, OQ-31, OQ-35, OQ-38, OQ-41, OQ-42, OQ-43 (including event mapping for reinstatement and dependent refreshes), OQ-44a, OQ-44b-*, OQ-53, OQ-57 (provider/model provenance boundaries).

## 21. Related documents and sources

Specifications citing this document (41): [S0-T01](../issues/stage-0/S0-T01-dependency-compatibility-register.md), [S0-T02](../issues/stage-0/S0-T02-laravel-application-skeleton.md), [S0-T03](../issues/stage-0/S0-T03-postgresql-baseline-and-extensions.md), [S0-T04](../issues/stage-0/S0-T04-redis-separation-and-queue-topology.md), [S0-T05](../issues/stage-0/S0-T05-filament-and-frontend-toolchain.md), [S0-T06](../issues/stage-0/S0-T06-quality-tooling-and-test-harness.md), [S0-T07](../issues/stage-0/S0-T07-boost-and-blueprint-tooling.md), [S0-T08](../issues/stage-0/S0-T08-continuous-integration.md), [S1-T06](../issues/stage-1/S1-T06-core-authentication-and-abuse-protection.md), [S1-T09](../issues/stage-1/S1-T09-magic-link-sign-in.md), [S1-T11](../issues/stage-1/S1-T11-business-registration-and-pending-admission.md), [S1-T12](../issues/stage-1/S1-T12-locale-resolution.md), [S1-T15](../issues/stage-1/S1-T15-persistent-settings-foundation.md), [S1-T19](../issues/stage-1/S1-T19-transactional-outbox.md), [S3-T03](../issues/stage-3/S3-T03-approval-request-lifecycle.md), [S3-T04](../issues/stage-3/S3-T04-business-signup-approval-and-suspension.md), [S3-T05](../issues/stage-3/S3-T05-content-submission-and-first-publication.md), [S3-T06](../issues/stage-3/S3-T06-published-content-updates-and-instant-edits.md), [S3-T07](../issues/stage-3/S3-T07-published-catalog-eligibility.md), [S3-T08](../issues/stage-3/S3-T08-media-library-and-image-processing.md), [S3-T09](../issues/stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S4-T01](../issues/stage-4/S4-T01-visitor-identity-and-owner-context.md), [S5-T02](../issues/stage-5/S5-T02-ai-provider-configuration.md), [S5-T04](../issues/stage-5/S5-T04-full-text-search.md), [S6-T01](../issues/stage-6/S6-T01-settings-cluster.md), [S6-T02](../issues/stage-6/S6-T02-caching-and-invalidation.md), [S6-T03](../issues/stage-6/S6-T03-queue-workers-and-job-monitoring.md), [S6-T04](../issues/stage-6/S6-T04-scheduler-and-outbox-operations.md), [S6-T05](../issues/stage-6/S6-T05-outgoing-webhooks.md), [S6-T06](../issues/stage-6/S6-T06-notifications-and-mail-log.md), [S6-T07](../issues/stage-6/S6-T07-backups-and-restore.md), [S6-T08](../issues/stage-6/S6-T08-health-checks-and-environment-indicator.md), [S6-T09](../issues/stage-6/S6-T09-geoip-city-detection.md), [S6-T10](../issues/stage-6/S6-T10-consent-gated-analytics.md), [S6-T11](../issues/stage-6/S6-T11-watchdog-security-review.md), [S6-T12](../issues/stage-6/S6-T12-facehash-avatar-review.md), [S6-T13](../issues/stage-6/S6-T13-administrative-impersonation-decision.md), [S6-T16](../issues/stage-6/S6-T16-deployment-and-recovery-rehearsal.md), [S6-T17](../issues/stage-6/S6-T17-administrative-impersonation.md), [S6-T18](../issues/stage-6/S6-T18-watchdog-read-only-installation.md), [S6-T19](../issues/stage-6/S6-T19-generated-avatars.md). All specifications: [issue index](../issues/README.md); documentation map: [docs/README.md](../README.md).

Related: [overview.md](overview.md) · [data-model.md](data-model.md) · [moderation-and-publication.md](moderation-and-publication.md) · [media-and-storage.md](media-and-storage.md) · [privacy-and-security.md](privacy-and-security.md) · [ai-search-and-mcp.md](ai-search-and-mcp.md) · [pwa-and-offline-storage.md](pwa-and-offline-storage.md)

Sources: [SPEC][spec] Changes L12, L19; §1 L29–35; §12 L256–258; §14 L277–297; §15 L306–310; §17 L338–380; §18 L386, L392, L402–403; §19 L423; AG 9–12, AG 24–27, AG 40–43, AG 44–47; AD43. [TPL][tpl] C5, C7 (current guidelines, P-D49). P-D5, P-D15, P-D18–P-D20, P-D24, P-D25; A-01, A-05, A-06.

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../decision-gate-template.md>
