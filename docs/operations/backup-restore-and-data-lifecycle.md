# Backup, Restore and Data Lifecycle

> **Status: planned operational runbook.** No backup, restore procedure, purge job, erasure workflow or export storage exists. No restore has been performed and no recovery time is claimed. These are engineering requirements; legal review has **not** occurred (OQ-34) and no legal compliance is certified.

## 1. Purpose and scope

Defines backup confidentiality and retention, the data lifecycle for every personal and catalog data class, erasure and anonymization, deletion replay after restoring an older snapshot, private export storage, offline-device limitations, and a planned restore runbook.

## 2. Source authority

[SPEC][spec] §10 L210–228, §11 L238–240, §12 L244–258, §15 L303–305, §15 L310, §18 L399–403; [privacy-and-security.md](../architecture/privacy-and-security.md), [travelers-trips-and-sharing.md](../architecture/travelers-trips-and-sharing.md), [media-and-storage.md](../architecture/media-and-storage.md), [pwa-and-offline-storage.md](../architecture/pwa-and-offline-storage.md); A-07.

## 3. Backups

**Contract** ([SPEC][spec] L256, L310; [privacy-and-security.md](../architecture/privacy-and-security.md#8-backups-and-deletion-replay)):

| Requirement | Detail |
| --- | --- |
| Confidentiality | Backups hold sensitive data: encrypted, stored in private storage only, never in public paths or the CDN |
| Key access | Segregated from ordinary application access |
| Downloads | Least-privilege, explicit permission, recent authentication (OQ-36) |
| Retention | Bounded; duration **OQ-20a** (no duration is invented) |
| Restores | Tested in an isolated environment by the operator (VER-10, S6-T16); agents never run real backup, restore, replay, queue, scheduler, migration or Redis recovery commands (P-D49) |
| Deletion replay | Deletions are replayed after restore (**OQ-41**) |
| Package | shuvroroy/filament-spatie-laravel-backup (S6-T07) |
| Secrets | No secrets or provider/model selection exposed through backups; provenance treatment **OQ-57** |

## 4. Data lifecycle matrix

Durations are source-defined where stated; otherwise the open question owns the value.

| Data | Source rule (L) | Owner | Operation | Authorization boundary | Exceptions | Open | Verification |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Inactive guests | Purged after **90 days** of inactivity (L248) | S4-T12 | Scheduled purge | System job | Claimed data now belongs to the user | OQ-44b-PRV | Purge test |
| Guest-owned data | Purged with the guest; claims transfer only authorized data (L248) | S4-T12, S4-T09 | Purge or claim transfer | System job; authenticated traveler for claims | — | OQ-22, OQ-24, OQ-24b | Claim and purge tests |
| Conversations | Purged after **90 days** unless linked to a trip or explicitly kept; manual delete anytime; guest expiry overrides (L249) | S4-T05, S4-T12 | Scheduled purge; owner delete | Owner; system job | Trip-linked or kept | OQ-44b-PRV | Retention test |
| Sensitive needs | Session-only unless separately consented; saved values encrypted; **deleted immediately on withdrawal** (L250) | S4-T07 | Null on withdrawal, same transaction | Owner | — | OQ-58 | Consent-withdrawal test |
| Consent ledger | Append-only evidence; transfer, anonymization and erasure only by their owning actions (A-07) | S4-T06, S4-T09, S4-T11 | New rows; authorized lifecycle operations | Owner; system | — | OQ-24, OQ-55f | Ledger tests |
| Need statistics | Anonymous daily counts; buckets under 10 hidden (L251) | S4-T08 | Rollup | System | — | OQ-23 | No person reference |
| Question analytics | Aggregate topic/destination/day counts; no raw question, person ID, sensitive tag or precise location; low counts suppressed (L255) | S5-T07 | Aggregation | System | — | OQ-60 | No raw text |
| Share links | Token hash only; **revocation immediate on the server**; expired links rejected (L252) | S4-T04 | Revoke clears hash and `share_enabled_at` | Owner | None — every share page, including the owner's own, is excluded from caching (P-D12); offline copies never include share pages | OQ-24 | 404 on revoked or expired |
| Voluntary account closure | Access disabled on request (L253), immediately on the server; erasure follows after a reversible grace of **up to 30 days** (L253) | S4-T11 | Grace, then erasure | Owner; authorized admin workflow | Traveler accounts only; business closure **OQ-21** | OQ-20d | Grace and cancel tests |
| Statutory erasure | Follows applicable legal deadlines; then hard delete or irreversible anonymization (L253) | S4-T11 | Erasure | Authorized privacy workflow | Minimal legally required evidence kept separately (L240) | OQ-20c, OQ-34, OQ-51 | Erasure tests |
| Archived catalog | Soft delete and restore; trash purged after **180 days**, subject to integrity holds (L254) | S3-T13, S4-T12 | Scheduled purge | System | Holds | OQ-20b | Purge test |
| Logs | Minimal content, restricted, encrypted, short documented retention (L256) | S1-T10, S1-T14, S3-T02, S6-T06 | Retention per policy; erased actors anonymized | Restricted readers | — | OQ-20a, OQ-51 | VER-15 |
| Backups | §3 | S6-T07 | Bounded retention | Restricted | Deletion replay | OQ-20a, OQ-41 | VER-10 |
| Export artifacts | `result_ref` points to a private, expiring object; never through the public CDN (L240) | S4-T10 | Expiring private storage | Requesting owner | — | OQ-22, OQ-58 | Isolation test |
| Private media | Deleted with the owner (avatar, traveler media) | S4-T11 | Erasure | System | — | OQ-13 | Erasure test |
| Derived data | Removed from caches and derived stores; aggregates remain anonymous | S4-T11, S6-T02 | Invalidation | System | — | OQ-25b | Erasure test |

No unspecified deadline is converted into an approved numeric value.

## 5. Restore runbook

Planned procedure. Exact commands and infrastructure are set by S6-T07 and rehearsed by S6-T16.

1. **Authorize and classify.** The operator authorizes the restore and records the incident class and the target environment.
2. **Identify the backup.** Select the backup; confirm its timestamp, scope and integrity metadata.
3. **Isolate.** Restore first into an isolated recovery environment that sends no external side effects (mail, webhooks, providers, CDN).
4. **Check keys.** Confirm encryption-key access, including `APP_PREVIOUS_KEYS`, under segregated key access.
5. **Verify integrity.** Verify the backup before use.
6. **Restore** using the mechanism approved for S6-T07.
7. **Replay deletions.** Apply the OQ-41 deletion-replay contract so that no data erased after the snapshot is re-exposed. The restore does not proceed without it.
8. **Check privacy and authorization.** Verify erased accounts, revoked shares and withdrawn consents remain effective; no sensitive data reappears.
9. **Reconcile derived data.** Rebuild or repair search and embedding indexes; invalidate caches.
10. **Reconcile media.** Check that referenced media exists and no unapproved object became public.
11. **Reconcile queues and outbox.** Identify events committed but not dispatched in the restored state.
12. **Prevent duplicate side effects.** An `event_id` alone does not prove whether an external effect already happened after an older snapshot is restored; deduplication state and pending events are reviewed across the recovery boundary (OQ-43, OQ-41); external delivery is reviewed before re-enabling.
13. **Secure sessions and tokens.** Invalidate sessions; confirm revoked share and authentication tokens stay revoked.
14. **Verify health and function.** Health checks, smoke checks and authorization isolation.
15. **Release** the restored system only when every safeguard above is satisfied.
16. **Record evidence**, including any unresolved failure, for the operator's decision.

## 6. Deletion replay sequencing

| Issue | Responsibility |
| --- | --- |
| S4-T11 | Owns the deletion-replay contract and its design decision (**OQ-41 must be resolved before S4-T11 becomes Ready**) |
| S4-T12 | Applicable lifecycle and purge implementation |
| S6-T07 | Operational backup and restore procedures |
| S6-T16 | Recovery rehearsal and evidence |

Erasure is designed in Stage 4 so that it survives restoration; this is not discovered in Stage 6. The restore contract requires evidence that previously erased data cannot be re-exposed. No deletion journal, ledger, table, external storage system or replication mechanism is selected here.

## 7. Timing of lifecycle effects and offline devices

| Effect | Timing |
| --- | --- |
| Account access disablement on a deletion request | Immediate on the server (SPEC L253 states "access disabled" as the first step) |
| Share-link revocation | Immediate on the server; the next request returns 404 (L228, L400) |
| Withdrawal of sensitive-preference consent | Saved values deleted immediately, in the same transaction (L250) |
| Account erasure | After the reversible grace period (OQ-20d) or by the applicable statutory deadline (OQ-20c, OQ-34) |

**Offline itinerary copies.** The disconnected-device limitation applies only to the authorized minimal offline itinerary cache (L303–305). Share pages are never cached on any device (P-D12), so share revocation has no offline exception. A disconnected device cannot be remotely or immediately erased: it keeps its itinerary copy until the application next runs with a connection and purges it (L305). A TTL marks cached entries as expired for the application; it does not guarantee physical deletion while the device or application is not running ([pwa-and-offline-storage.md](../architecture/pwa-and-offline-storage.md#45-disconnected-device-limitation); OQ-48; RISK-05). The limitation is disclosed in privacy notices (OQ-34).

## 8. Boundaries

- `DeleteTravelerAccount` covers traveler accounts only; no business-closure workflow is created under traveler deletion (OQ-21).
- Legal review is mandatory before launch (S7-T02, OQ-34); nothing here is a legal certification.

## 9. Planned verification

Erasure deletes child rows, invalidates sessions and caches and anonymizes logs (L399); restore with deletion replay (VER-10); log privacy (VER-15); export isolation; share revocation; purge jobs. None has run.

## 10. Related documents

Specifications citing this document (8): [S3-T13](../issues/stage-3/S3-T13-unpublish-archive-restore-and-slug-redirects.md), [S4-T10](../issues/stage-4/S4-T10-privacy-requests-and-export.md), [S4-T11](../issues/stage-4/S4-T11-account-deletion-and-erasure.md), [S4-T12](../issues/stage-4/S4-T12-retention-policy-and-purge-jobs.md), [S6-T07](../issues/stage-6/S6-T07-backups-and-restore.md), [S6-T15](../issues/stage-6/S6-T15-offline-trip-caching-and-purge.md), [S6-T16](../issues/stage-6/S6-T16-deployment-and-recovery-rehearsal.md), [S7-T02](../issues/stage-7/S7-T02-privacy-and-data-exposure-verification.md). All specifications: [issue index](../issues/README.md); documentation map: [docs/README.md](../README.md).

[deployment-and-configuration.md](deployment-and-configuration.md) · [queues-scheduler-and-monitoring.md](queues-scheduler-and-monitoring.md) · [privacy-and-security.md](../architecture/privacy-and-security.md) · [open-questions-and-risks.md](../decisions/open-questions-and-risks.md)

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
