# Deployment and Configuration

> **Status: planned operational contract.** No application, deployment environment, hosting provider, secret manager, process supervisor or production infrastructure exists or has been chosen (OQ-27). Procedures below are requirements for future implementation; exact commands, service names and configuration keys are set by the owning issues and are not invented here.

## 1. Purpose and scope

Defines how Phase 1 is configured and deployed: environment separation, configuration and secret ownership, bootstrap of the default admin, the required activation sequence, migration and service prerequisites, health and smoke verification, and the deployment and rollback contract. Queues and the scheduler are in [queues-scheduler-and-monitoring.md](queues-scheduler-and-monitoring.md); backups and the data lifecycle in [backup-restore-and-data-lifecycle.md](backup-restore-and-data-lifecycle.md).

## 2. Source authority

[SPEC][spec] §1 L25–35, §5 L133–136, §12 L258, §14 L279–295, §15 L310, §17 L380, §18 L386–393; [overview.md](../architecture/overview.md), [identity-and-authorization.md](../architecture/identity-and-authorization.md), [infrastructure-and-integrations.md](../architecture/infrastructure-and-integrations.md), [media-and-storage.md](../architecture/media-and-storage.md); P-D15, P-D18, P-D19, A-05…A-07.

## 3. Deployment architecture

**Contract** ([SPEC][spec] L25): one Laravel application and one deployment; one PostgreSQL database with PostGIS, pgvector and unaccent; Redis with separate databases and prefixes for cache, queue, session and permission cache; supervised queue workers and a scheduler; Bunny storage with separate public and private zones in production and a local disk mirroring the same boundaries in development; three Filament panels at `/admin`, `/business`, `/account`; the PWA at `/` and share pages at `/t/{token}`.

| Environment | Separation |
| --- | --- |
| Development | Own services, storage, key and credentials ([local-environment.md](../development/local-environment.md)) |
| Test and CI | Disposable, per task or job |
| Staging (if used) | Own services, storage and credentials; never shared with production |
| Production | Own services, storage, keys and credentials; never reached from development or tests |

No hosting topology, region, service version, RPO or RTO is decided here.

## 4. Configuration ownership

| Kind | Where it lives | Rule |
| --- | --- | --- |
| Secrets | Environment only | Never in Filament, settings, exports, MCP, backups, logs or the repository ([SPEC][spec] L279) |
| Provider and model **selection** | Environment only | `AI_PROVIDER` and model variables |
| Non-secret editable settings | Spatie settings classes | Introduced by their first consumers; Settings cluster completed by S6-T01; audited (OQ-44a) |
| Stored provider/model **provenance** | Records (`conversations`, `conversation_messages.safe_metadata`, `embeddings`) | Source-required; visibility, export and backup treatment **OQ-57** |
| Public analytics IDs | May be settings | Consent applies |

### 4.1 Source-defined environment variables

Placeholders only ([SPEC][spec] L281–290); no value is recorded anywhere in the repository:

```text
AI_PROVIDER=openai|gemini
OPENAI_API_KEY=...       GEMINI_API_KEY=...
OPENAI_CHAT_MODEL=...    GEMINI_CHAT_MODEL=...
OPENAI_EMBED_MODEL=...   GEMINI_EMBED_MODEL=...
ADMIN_EMAIL=...          ADMIN_PASSWORD=...
BUNNY_STORAGE_ZONE=...   BUNNY_STORAGE_KEY=...
BUNNY_PUBLIC_BASE_URL=...
GOOGLE_CLIENT_ID=...     GOOGLE_CLIENT_SECRET=...
TURNSTILE_SITE_KEY=...   TURNSTILE_SECRET_KEY=...
```

Plus `APP_PREVIOUS_KEYS` for encryption-key rotation (L258). Any further variable name is defined by its owning issue, not here.

### 4.2 Secrets and key rotation

- Secrets are rotated through the secret-management mechanism chosen under OQ-27; rotation never requires committing or logging a value.
- The application encryption key is rotated with `APP_PREVIOUS_KEYS` so that encrypted columns (messages, sensitive needs, private notes) stay readable; the rotation procedure is verified before production.
- Provider, storage, OAuth and Turnstile credentials are rotatable without a code change.

### 4.3 Transport and request security

TLS everywhere; trusted proxies and hosts; secure cookies (visitor cookie secure, HttpOnly, scoped, SameSite per deployment, L212); CSRF; CSP; rate limits ([SPEC][spec] L258–260). Exact proxy, host and CSP values are deployment configuration of S6-T16 and S7-T04.

## 5. Bootstrap

| Step | Contract | Owner |
| --- | --- | --- |
| Default admin | Seeded from `ADMIN_EMAIL` / `ADMIN_PASSWORD`; **production install fails if either is missing** (L135). Implemented by S1-T06 (core authentication); executed and verified for release by S7-T05 | S1-T06 (implementation), S7-T05 (release execution and verification) |
| Super admin | Granted separately with `app:super-admin {email} [--revoke]` or audited database maintenance; writes an activity entry (L126, P-D17) | S1-T03 |
| Production admin hardening | The OQ-28 decision is **enforced and verified** before release; a decision record alone is insufficient | S7-T04 |
| Initial taxonomy | Real business registration requires active business-category data; its source is OQ-40; factories never establish production data; no seed values are invented | S1-T11, S7-T05 |

## 6. Activation sequence

Operational capabilities are activated in this order. Acceptance of an earlier stage never permits an incomplete production deployment.

1. Foundation services and required PostgreSQL extensions verified (VER-03) before dependent code runs.
2. Approved identity, panel admission and authorization before any panel is exposed.
3. Required active business-category data before real business registration (OQ-40).
4. Activity logging (S1-T14) before audited privileged operations.
5. Reliable outbox infrastructure (S1-T19) before its first producer or consumer.
6. Private staging and publication safeguards (S3-T09, A-04) before any publication path.
7. Required traveler privacy contracts (consent, retention, erasure, OQ-41) before the corresponding Stage 4 traveler-data features are enabled in production. Stage 1 identity processing follows its own contracts (no IP or user agent in auth logs, secrets in env).
8. Phase 1 provider review (OQ-33) before real external catalog-embedding processing.
9. Initial indexing completed and index readiness verified before retrieval relies on it.
10. Applicable retention, backup and recovery services (S4-T12, S6-T07, S6-T16) before production launch.
11. Conditional capabilities (S6-T17…S6-T19) only after explicit activation.
12. Production admin hardening enforced (S7-T04) before release.

## 7. Database and Redis prerequisites

- Migrations run only after the target database's identity, version, extensions and permissions are verified.
- Migrations are additive and sequenced so the running code and the new schema stay compatible during deployment ([repository-conventions.md](../development/repository-conventions.md#7-database-conventions)). Lock-sensitive or long-running migrations are flagged in their issue.
- Redis databases and prefixes for cache, queue, session and permission cache are separated per environment with no cross-environment collision (L293).

### 7.1 S0-T04 Redis and failed-job rollout (documentation only)

1. Confirm approved **PHP 8.3 + PhpRedis**, **Redis 8.2.x**, and PostgreSQL baselines on the target environment.
2. Apply the **`failed_jobs` migration** on PostgreSQL **before** activating workers that persist failures.
3. Deploy configuration with four Redis logical databases and environment-qualified prefixes without `FLUSHDB` / `FLUSHALL`.
4. When changing prefixes or database numbers on a live instance, plan a drain/transition — do not orphan existing queued jobs or sessions.
5. Refresh framework configuration caches through the approved deployment procedure.
6. Run [redis-operator-verification.md](../development/redis-operator-verification.md) and applicable [postgresql-operator-verification.md](../development/postgresql-operator-verification.md) checks.
7. Start supervised workers only through **S6-T03**, using `queue:work --timeout=60` (or the environment's configured `QUEUE_WORKER_TIMEOUT`) with `retry_after` **90** on the Redis connection.

Rollback must **not** drop populated `failed_jobs`, discard active queue payloads, or flush session data. The `failed_jobs` migration `down()` refuses removal while rows remain.

## 8. Deployment and rollback contract

| Phase | Requirement |
| --- | --- |
| Pre-deployment evidence | Accepted commits; passing required automated tests (PHP 8.3, SQLite in-memory); the operator's passing manual PostgreSQL and Redis checks for the deployed issues; dependency audit for changed packages; migration review, including the production PostgreSQL branch of every driver-guarded migration; configuration diff reviewed |
| Backup | *Proposed practice, to be decided by S6-T16 / S7-T05 (not a source requirement):* a verified backup before migrations that change existing data |
| Migration review | Nullability, defaults, constraints, locks, backfills and reversibility reviewed |
| Ordering | Schema changes compatible with both old and new code are applied first; code that depends on them follows |
| Queues and scheduler | Workers drained or paused according to the change; restarted after deployment so they load new code and configuration; scheduler coordinated |
| Configuration and caches | Configuration and other framework caches refreshed after configuration changes; provider switching follows the cache-config, restart, verify-index sequence (L273) |
| Health verification | Health checks (S6-T08) pass for database, Redis, queues, storage and scheduler |
| Smoke verification | Panel admission, a public eligibility read and a queued job verified without touching personal data |
| Rollback criteria | Failed health or smoke checks, data-integrity errors or security regressions |
| Data-loss prevention | Rollback never discards data written after deployment without an explicit recovery decision; destructive rollback is not a default |
| Escalation | Any rollback that would lose, re-expose or corrupt data is a recovery decision for the operator ([backup-restore-and-data-lifecycle.md](backup-restore-and-data-lifecycle.md#5-restore-runbook)) |
| Post-deployment monitoring | Queue backlog, failed jobs, outbox backlog and error rates watched ([queues-scheduler-and-monitoring.md](queues-scheduler-and-monitoring.md#7-monitoring-and-incident-response)) |

The deployment provider, secret manager, supervisor and exact rollback mechanism remain **OQ-27**.

## 9. Release acceptance checklist

- [ ] Every mandatory issue accepted and integrated; activated conditional implementations accepted.
- [ ] Critical source tests passed in the automated environment, and the required manual PostgreSQL and Redis checks passed ([testing-and-quality-gates.md](../development/testing-and-quality-gates.md#9-release-gate)).
- [ ] Dependency and security review (S7-T04) passed, including `composer audit`.
- [ ] Production admin hardening enforced and verified (OQ-28).
- [ ] Default admin bootstrap fails without its variables; super admin granted separately.
- [ ] Required taxonomy data present (OQ-40).
- [ ] Backup, restore and deletion-replay rehearsal passed (VER-10).
- [ ] Privacy (S7-T02) and accessibility (S7-T03) reviews completed; legal review (OQ-34) completed; no certification claimed.
- [ ] Runbooks finalized (S7-T05).

## 10. Responsibilities

| Issue | Responsibility |
| --- | --- |
| S6-T03 | Queue workers and job monitoring |
| S6-T04 | Scheduler and outbox operations |
| S6-T07 | Backups and restore |
| S6-T08 | Health checks and environment indicator (OQ-05e) |
| S6-T16 | Deployment and recovery rehearsal |
| S7-T04 | Dependency and production security review |
| S1-T06 | Default admin bootstrap implementation (seeding; production install fails without its variables) |
| S1-T03 | Separate, audited super-admin grant |
| S7-T05 | Release bootstrap execution and verification; runbook finalization |

## 11. Planned verification

Deployment and restore rehearsals (S6-T16, SPEC L392); worker restart and failover (L403); VER-01, VER-03, VER-04, VER-10. None has run.

## 12. Related documents

Specifications citing this document (7): [S0-T03](../issues/stage-0/S0-T03-postgresql-baseline-and-extensions.md), [S0-T04](../issues/stage-0/S0-T04-redis-separation-and-queue-topology.md), [S1-T03](../issues/stage-1/S1-T03-super-admin-authority.md), [S1-T06](../issues/stage-1/S1-T06-core-authentication-and-abuse-protection.md), [S6-T16](../issues/stage-6/S6-T16-deployment-and-recovery-rehearsal.md), [S7-T04](../issues/stage-7/S7-T04-dependency-and-production-security-review.md), [S7-T05](../issues/stage-7/S7-T05-release-bootstrap-and-runbook-finalization.md). All specifications: [issue index](../issues/README.md); documentation map: [docs/README.md](../README.md).

[queues-scheduler-and-monitoring.md](queues-scheduler-and-monitoring.md) · [backup-restore-and-data-lifecycle.md](backup-restore-and-data-lifecycle.md) · [infrastructure-and-integrations.md](../architecture/infrastructure-and-integrations.md) · [open-questions-and-risks.md](../decisions/open-questions-and-risks.md)

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
