# Queues, Scheduler and Monitoring

> **Status: planned operational contract.** No queue worker, scheduler, outbox processor, webhook delivery, notification channel or monitoring surface exists. Exact frequencies, command names, alert thresholds and dashboards are not defined here and must not be assumed.

## 1. Purpose and scope

Operational contracts for Redis queues and workers, the transactional outbox at runtime, scheduled responsibilities, notifications, mail logs and webhooks, and the monitoring and incident-response procedures for failures.

## 2. Source authority

[SPEC][spec] §8 L180–186, §13 L271–273, §14 L293–297, §17 L365–366; [infrastructure-and-integrations.md](../architecture/infrastructure-and-integrations.md), [ai-search-and-mcp.md](../architecture/ai-search-and-mcp.md), [moderation-and-publication.md](../architecture/moderation-and-publication.md); P-D15, P-D20; A-01, A-07.

## 3. Redis queues and workers

**Contract** ([SPEC][spec] L293):

| Item | Requirement |
| --- | --- |
| Queues | `default`, `webhooks`, `media`, `ai`, `maintenance` |
| Separation | Queue, cache, session and permission cache each use their own Redis database and prefix; no cross-environment collision |
| Supervision | Supervised workers; supervisor product **OQ-27** |
| Timeouts | Default worker timeout **60** seconds; Redis `retry_after` **90** seconds (`config/redis-topology.php`, `config/queue.php`). Worker timeout must stay **strictly shorter** than `retry_after`. This **reduces** duplicate concurrent execution risk; it does not guarantee exactly-once delivery, so idempotency remains required |
| Retries | Retry with backoff |
| Failures | Visible failures and alerts; failed-job and job-monitor persistence **OQ-31** (croustibat/filament-jobs-monitor) |
| Idempotency | Every job is idempotent; delivery is at-least-once. Jobs acting on versioned records (for example embedding, index or CDN refresh) check the record's `content_version`; jobs keyed on content compare `source_hash` for equality and treat a mismatch as stale. A stale job is a no-op. No universal version requirement is imposed on unversioned jobs |
| Payload privacy | Job payloads carry identifiers, not personal content, secrets or tokens; queue logs exclude prompts and payloads wherever configurable (L258) |

### 3.1 Restart, pause and recovery

- Workers restart after every deployment and every configuration change so they load new code and configuration; provider switching restarts workers after caching configuration (L273).
- A queue may be paused only where its jobs are safe to delay; resumption reprocesses pending jobs idempotently.
- A worker crash never loses committed domain decisions: outbox events are persisted inside the domain transaction and rediscovered by the S1-T19 recovery mechanism after a crash.
- Exact restart and pause commands are defined by S6-T03 for the chosen supervisor.

Owner: **S6-T03** (workers and monitoring), with queue topology from **S0-T04**.

## 4. Outbox operations

**S1-T19 owns** the `outbox_events` schema, atomic event persistence, and a **working, reliable discovery and recovery mechanism** for committed but undispatched events (P-D20, A-01). That mechanism is available before the first producer or consumer relies on it; earlier consumers never depend on the not-yet-implemented S6-T04 scheduler. Its exact dispatch and scheduling mechanics remain **OQ-43**. These responsibilities are not moved back into Stage 3 or Stage 6.

**S6-T04** completes the centralized scheduled operations, monitoring and recovery integration for the outbox; it does not provide the first operational recovery capability. Producers and consumers own their events.

| Concern | Contract |
| --- | --- |
| Atomic writes | Domain change, required activity entry and required outbox event commit or roll back together |
| External processing | Only after commit; never inside the domain transaction |
| Discovery and relay | Committed but undispatched events are found through `(status, available_at)` by the S1-T19 mechanism; S6-T04 later integrates it into centralized scheduling |
| Retry | Attempts tracked; backoff |
| Delivery | **At-least-once**; exactly-once external delivery is never claimed; consumers deduplicate on `event_id` within the retained processing state |
| Restore and replay boundary | Deduplication must remain effective across a restore. After an older snapshot is restored, an `event_id` alone does not prove whether an external effect already happened; replay is reviewed before external delivery resumes ([backup-restore-and-data-lifecycle.md](backup-restore-and-data-lifecycle.md#5-restore-runbook)). The mechanism is OQ-43 together with OQ-41 |
| Payload protection | `safe_payload` contains no secrets, credentials, authentication tokens, magic-link URLs, reset secrets, sensitive notification payloads or personal data |
| Unregistered and late consumers | Events committed before a required consumer exists are **never silently discarded**; replay from retained events, initial backfill or both — **OQ-43** |
| Retention, deduplication and replay boundaries | **OQ-43** |
| Status values | **OQ-11h** |
| Authentication mail | Whether it uses the outbox: **OQ-42** (does not move S1-T19) |
| Monitoring | Stuck, failed or ageing events are visible (§7) |

No dispatcher algorithm, deduplication structure, delivery ledger, lock scheme or new status enum is selected here.

### 4.1 Event catalog and eligibility refresh

Only the five source-defined event names are used ([SPEC][spec] L297): `content.published`, `content.updated`, `content.unpublished`, `business.approved`, `business.suspended`.

| Change | Required effect | Event |
| --- | --- | --- |
| Content published | Index; cache and CDN refresh; notifications; webhooks | `content.published` |
| Content updated by an approved update | Refresh; discard stale chunks | `content.updated` |
| Content unpublished or archived | Remove from indexes; CDN purge | `content.unpublished` |
| Business approved | Index the business and its eligible content | `business.approved` |
| Business suspended | Remove from indexes and caches | `business.suspended` |
| Business reinstated | Re-index | Mapping **OQ-43** |
| Published profile change | Refresh the business projection | Mapping **OQ-43** |
| Taxonomy change | Dependent refresh | Mapping **OQ-43** |
| Accessibility assignment change | Dependent refresh | Mapping **OQ-43** |
| AI-approved note approved, changed or withdrawn | Refresh; a changed note leaves the projection until re-approved | Mapping **OQ-43** |
| Instant edit changing projected data | Refresh | Mapping **OQ-43** (with OQ-56) |

Eligibility never depends on these asynchronous effects: `PublishedCatalog` rechecks eligibility and version on every read, so suspension and unpublication take effect immediately ([ai-search-and-mcp.md](../architecture/ai-search-and-mcp.md#72-eligibility-events-and-index-lifecycle)).

**Full-text versus embeddings.** The `search_es`, `search_en`, `search_fr` tsvector columns are maintained synchronously by PostgreSQL triggers (S5-T04) and need no queue. Embeddings are generated asynchronously on the `ai` queue (S5-T05). Initial indexing backfills all already-eligible content, businesses included (A-07).

## 5. Scheduled responsibilities

SPEC L293 lists the scheduler's responsibilities. No frequency, cron expression or command name is defined here; S6-T04 schedules them, and each owning issue implements the operation.

| Responsibility | Source rule | Implemented by | Scheduled by |
| --- | --- | --- | --- |
| Guest expiry | Inactive visitors and their data purged after 90 days (L248) | S4-T12 | S6-T04 |
| Conversation retention | 90 days unless linked to a trip or explicitly kept; guest expiry overrides (L249) | S4-T12 | S6-T04 |
| Other expiry purges (archived-catalog trash after 180 days subject to holds) | L254 | S4-T12, S3-T13 | S6-T04 |
| Backups | Encrypted, private, bounded retention (L310; OQ-20a) | S6-T07 | S6-T04 |
| Health checks | L293 | S6-T08 | S6-T04 |
| Orphan media cleanup | Never removes media referenced by live data or required by a pending edit (L190, L202) | S6-T04, under the S3-T09 storage rules | S6-T04 |
| Embedding repair | Missing, stale or orphaned vectors (L273) | S5-T05 | S6-T04 |
| Outbox processing | Discovery and relay of committed events | S1-T19 (working recovery mechanism before its first consumer) | S6-T04 (centralized scheduling and monitoring integration) |
| GeoLite refresh | Local database (OQ-26) | S6-T09 | S6-T04 |
| Need-stat rollups | Anonymous daily totals (OQ-23) | S4-T08 | S6-T04 |

A duration fixed by the source is a lifecycle rule, not a scheduler frequency. Expired share links are rejected at read time (L252); the source defines no share-link purge job.

## 6. Notifications, mail logs and webhooks

| Integration | Contract | Owner | Open |
| --- | --- | --- | --- |
| Notifications | Localized ([SPEC][spec] L297) | S6-T06 | — |
| Mail log | Metadata only, never sensitive bodies | S6-T06 | OQ-05a |
| Authentication mail | Delivery semantics unresolved; tokens never in outbox payloads | S1-T06, S1-T09, S6-T06 | OQ-42 |
| Webhooks | marjose123/filament-webhook-server; HMAC-signed over timestamp, body and event ID; retried with backoff; deduplicated by `event_id`; stripped of secrets and personal data; SSRF checks: HTTPS only, approved hosts, no private IPs, safe redirects; queue `webhooks` | S6-T05 | OQ-30 |

Plugin signing, host and redirect behaviour is verified before acceptance; it is not assumed.

## 7. Monitoring and incident response

Procedure-level contracts. No threshold or dashboard exists yet.

| Failure | Observable | Required evidence | Safe containment | Recovery prerequisites | Escalate when | Verification |
| --- | --- | --- | --- | --- | --- | --- |
| Queue backlog | Growing pending jobs per queue | Queue sizes, worker status | Scale or restart workers; never drop jobs | Healthy Redis and workers | Backlog affects privacy deadlines or eligibility removal | Backlog drains; no duplicate effects |
| Failed jobs | Failed-job records (OQ-31) | Exception, job class, identifiers (no payload content) | Fix cause; retry idempotently | Root cause addressed | Repeated failure or data-integrity risk | Retried job succeeds once |
| Stuck outbox events | Ageing undispatched or failed events | Event IDs, types, attempts | Keep events; never delete to clear | Consumer healthy | Required consumer missing (OQ-43) | Events processed; consumers idempotent |
| Media conversion failure | Media stays not ready | Media ID, failure reason | Approval refuses non-ready media | Conversion fixed | Repeated failures for valid uploads | Media reaches `ready` |
| A. Media safety prerequisite or promotion failure | Conversion, verification or promotion of media required for a publication failed | Request ID, media IDs, step, error | No new public eligibility begins before the required media-safety guarantees hold; the previously approved live state and media stay in place where applicable; approved compensation and recovery apply. Whether the publication decision proceeds, waits or is reversed is defined by OQ-14b — not assumed here | OQ-14b protocol | Any possible exposure of unapproved media | Invariants of [media-and-storage.md](../architecture/media-and-storage.md#promotion-invariants) hold |
| B. External processing failure after a valid committed publication | CDN invalidation, index refresh, webhook or notification failed | Event ID, consumer, error | Reliable retry and recovery through the outbox; eligibility stays decided by committed database state and the approved public-access boundaries — asynchronous success never establishes eligibility | Consumer healthy | Repeated failure, or a stale public cache that could outlive loss of eligibility (OQ-25b) | Consumer completes idempotently |
| Stale search index | Index version behind `content_version` | Affected records | Retrieval rechecks eligibility; keyword fallback | Repair job available | Ineligible content returned | Repair completes; no stale results |
| Provider outage | Embedding or query failures | Provider, error class | Degrade to keyword search; never use the wrong vector space | Provider restored | Prolonged outage | Index readiness reported |
| Backup failure | Missing or failed backup | Job result, storage status | Retry; report the gap before further data-changing operations | Storage and keys available | No valid backup within retention policy (OQ-20a) | Successful verified backup |
| Privacy lifecycle job failure | Purge, retention or erasure job failed | Job, scope (no personal content) | Retry idempotently; resumable erasure | Root cause fixed | Legal deadline at risk (OQ-34) | Purge or erasure completed; no orphaned personal rows |

## 8. Planned verification

Worker restart and failover (L403); outbox atomicity and late-consumer handling; webhook signature and SSRF; stale-job no-ops; scheduled purges. Owners S1-T19, S6-T03…S6-T06, S6-T16. None has run.

## 9. Related documents

Specifications citing this document (10): [S0-T04](../issues/stage-0/S0-T04-redis-separation-and-queue-topology.md), [S1-T14](../issues/stage-1/S1-T14-activity-logging-foundation.md), [S1-T19](../issues/stage-1/S1-T19-transactional-outbox.md), [S2-T10](../issues/stage-2/S2-T10-events-and-occurrences.md), [S3-T09](../issues/stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md), [S6-T03](../issues/stage-6/S6-T03-queue-workers-and-job-monitoring.md), [S6-T04](../issues/stage-6/S6-T04-scheduler-and-outbox-operations.md), [S6-T05](../issues/stage-6/S6-T05-outgoing-webhooks.md), [S6-T06](../issues/stage-6/S6-T06-notifications-and-mail-log.md), [S6-T08](../issues/stage-6/S6-T08-health-checks-and-environment-indicator.md). All specifications: [issue index](../issues/README.md); documentation map: [docs/README.md](../README.md).

[deployment-and-configuration.md](deployment-and-configuration.md) · [backup-restore-and-data-lifecycle.md](backup-restore-and-data-lifecycle.md) · [infrastructure-and-integrations.md](../architecture/infrastructure-and-integrations.md) · [open-questions-and-risks.md](../decisions/open-questions-and-risks.md)

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
