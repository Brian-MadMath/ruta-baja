# Stage 4 — Travel and Privacy

> **Status: approved stage plan.** Nothing in this stage is implemented or verified. Every issue links its written specification; no issue is Ready.

Navigation: ← [Stage 3 — Moderation and Media](stage-3-moderation-and-media.md) · [Roadmap](README.md) · [Issue index](../issues/README.md) · [Documentation index](../README.md) · [Stage 5 — AI Readiness](stage-5-ai-readiness.md) →

## 1. Identity and objective

Stage 4 establishes owner-isolated traveler data and guest ownership, trips and sharing, saved items, conversations, consent, sensitive preferences, anonymous need statistics, guest claims, privacy requests, erasure with its deletion-replay design, and retention. 12 mandatory issues.

## 2. Sources and decisions

[SPEC][spec] §10 L208–228, §11 L230–240, §12 L242–260, §18 L390, L399–401; [travelers-trips-and-sharing.md](../architecture/travelers-trips-and-sharing.md), [privacy-and-security.md](../architecture/privacy-and-security.md), [backup-restore-and-data-lifecycle.md](../operations/backup-restore-and-data-lifecycle.md). Decisions: P-D12, P-D26; A-05, A-07; B1-F03, B1-F04, B1-F11.

## 3. Delivered capabilities and exclusions

Delivered: visitors and `OwnerContext`; trips, destinations, days and items; saved items; trip sharing; encrypted conversations; consent ledger; traveler profiles with encrypted sensitive preferences; need statistics; guest claims; privacy requests and exports; erasure; retention and purge jobs.

Excluded: chat UI; business-account closure (OQ-21); operational backup restore (Stage 6); share-page caching; Stage 6 scheduling assumed complete.

## 4. Entry conditions

`STAGE-4-ENTRY` requires `STAGE-3-EXIT`, the Stage 3 changes integrated, and operator authorization.

## 5. Issue inventory

<!-- inventory:start -->
| ID | Title | Class | Type | Risk | Canonical path | Prerequisites | Readiness blockers | Not readiness blockers | Repository issue |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| S4-T01 | Visitor identity and owner context | M | feature | High-risk | [`docs/issues/stage-4/S4-T01-visitor-identity-and-owner-context.md`](../issues/stage-4/S4-T01-visitor-identity-and-owner-context.md) | S0-T04, S0-T06, S1-T01, S1-T15 | OQ-50, OQ-44b-PRV (own fields only), OQ-55a, OQ-55h | — | Unassigned |
| S4-T02 | Trips days and items | M | feature | High-risk | [`docs/issues/stage-4/S4-T02-trips-days-and-items.md`](../issues/stage-4/S4-T02-trips-days-and-items.md) | S1-T05, S1-T12, S2-T08, S2-T09, S2-T10, S2-T11, S3-T07, S4-T01 | OQ-50, OQ-54, OQ-55a, OQ-55b, OQ-55c, OQ-55g, OQ-55h | — | Unassigned |
| S4-T03 | Saved items | M | feature | High-risk | [`docs/issues/stage-4/S4-T03-saved-items.md`](../issues/stage-4/S4-T03-saved-items.md) | S1-T05, S2-T07, S2-T08, S2-T09, S2-T10, S2-T11, S3-T07, S4-T01 | OQ-50, OQ-55a, OQ-55h | — | Unassigned |
| S4-T04 | Trip sharing | M | feature | High-risk | [`docs/issues/stage-4/S4-T04-trip-sharing.md`](../issues/stage-4/S4-T04-trip-sharing.md) | S3-T07, S4-T02, S1-T15 | OQ-44b-PRV (own fields only) | — | Unassigned |
| S4-T05 | Conversations storage | M | feature | High-risk | [`docs/issues/stage-4/S4-T05-conversations-storage.md`](../issues/stage-4/S4-T05-conversations-storage.md) | S1-T05, S4-T01, S4-T02, S1-T15 | OQ-50, OQ-54, OQ-57, OQ-44b-PRV (own fields only), OQ-55a, OQ-55c, OQ-55h | — | Unassigned |
| S4-T06 | Consent ledger | M | feature | High-risk | [`docs/issues/stage-4/S4-T06-consent-ledger.md`](../issues/stage-4/S4-T06-consent-ledger.md) | S1-T01, S4-T01, S1-T15 | OQ-44b-PRV (own fields only), OQ-55f, OQ-55h | — | Unassigned |
| S4-T07 | Traveler profiles and sensitive preferences | M | feature | High-risk | [`docs/issues/stage-4/S4-T07-traveler-profiles-and-sensitive-preferences.md`](../issues/stage-4/S4-T07-traveler-profiles-and-sensitive-preferences.md) | S1-T05, S2-T04, S2-T05, S3-T08, S3-T09, S4-T06 | OQ-13 (storage and moderation only; not the S6-T12 outcome), OQ-11e, OQ-11f, OQ-19, OQ-55b, OQ-55c, OQ-55h | — | Unassigned |
| S4-T08 | Anonymous need statistics | M | feature | High-risk | [`docs/issues/stage-4/S4-T08-anonymous-need-statistics.md`](../issues/stage-4/S4-T08-anonymous-need-statistics.md) | S2-T05, S4-T06, S4-T07 | OQ-23, OQ-55h | — | Unassigned |
| S4-T09 | Guest data claim | M | feature | High-risk | [`docs/issues/stage-4/S4-T09-guest-data-claim.md`](../issues/stage-4/S4-T09-guest-data-claim.md) | S4-T01, S4-T02, S4-T03, S4-T04, S4-T05, S4-T06, S4-T10, S1-T06, S1-T07, S1-T08, S1-T09 | OQ-22, OQ-24, OQ-24b | — | Unassigned |
| S4-T10 | Privacy requests and export | M | feature | High-risk | [`docs/issues/stage-4/S4-T10-privacy-requests-and-export.md`](../issues/stage-4/S4-T10-privacy-requests-and-export.md) | S1-T05, S3-T09, S4-T01, S4-T02, S4-T03, S4-T05, S4-T06, S4-T07, S1-T15 | OQ-11k, OQ-20c, OQ-22, OQ-58, OQ-57, OQ-44b-PRV (own fields only), OQ-55a, OQ-55h | — | Unassigned |
| S4-T11 | Account deletion and erasure | M | feature | High-risk | [`docs/issues/stage-4/S4-T11-account-deletion-and-erasure.md`](../issues/stage-4/S4-T11-account-deletion-and-erasure.md) | S1-T06, S1-T14, S3-T02, S3-T09, S4-T04, S4-T07, S4-T09, S4-T10 | OQ-46, OQ-51, OQ-21, OQ-20d, OQ-41 | — | Unassigned |
| S4-T12 | Retention policy and purge jobs | M | feature | High-risk | [`docs/issues/stage-4/S4-T12-retention-policy-and-purge-jobs.md`](../issues/stage-4/S4-T12-retention-policy-and-purge-jobs.md) | S1-T15, S3-T13, S4-T01, S4-T05, S4-T11 | OQ-20b, OQ-41 | — | Unassigned |
<!-- inventory:end -->

## 6. Responsibilities

| Issue | Responsibility boundary |
| --- | --- |
| S4-T01 | Visitors (hash-only token) and explicit `OwnerContext`; introduces the guest-expiry fields of the Privacy settings class it needs |
| S4-T02 | Trips, destinations, days and items: owner XOR, optional planning fields, eligible catalog references, safe reorder |
| S4-T03 | Saved items with per-owner partial-unique deduplication |
| S4-T04 | Revocable, rotatable, optionally expiring read-only sharing; no share-page caching; adds only the sharing-related Privacy settings fields it needs |
| S4-T05 | Encrypted conversations and messages; no persisted unauthorized sensitive context; provenance (OQ-57); adds only the conversation-retention Privacy settings fields it needs |
| S4-T06 | Consent ledger: purposes, append-only evidence with authorized lifecycle exceptions; adds only the consent/policy-version Privacy settings fields it needs |
| S4-T07 | Optional profiles, lifestyle tags, consent-gated encrypted sensitive preferences |
| S4-T08 | Anonymous need statistics; buckets under 10 hidden (L216, L251) |
| S4-T09 | Atomic, traveler-only guest claim integrated into existing traveler auth; single use; idempotent retry distinct from replay (OQ-24, OQ-24b) |
| S4-T10 | Privacy requests and owner-isolated exports (OQ-22, OQ-57, OQ-58); adds only the privacy-request Privacy settings fields it needs |
| S4-T11 | Traveler deletion and erasure: session and share invalidation, anonymization, and the **deletion-replay design** (OQ-41) |
| S4-T12 | Retention policy and the applicable purge jobs, without claiming Stage 6 scheduling exists |

## 7. Dependency-aware execution order

<!-- waves:start -->
| Wave | Issues (in-stage prerequisites satisfied by earlier waves) |
| --- | --- |
| 1 | S4-T01 |
| 2 | S4-T02, S4-T03, S4-T06 |
| 3 | S4-T04, S4-T05, S4-T07 |
| 4 | S4-T08, S4-T10 |
| 5 | S4-T09 |
| 6 | S4-T11 |
| 7 | S4-T12 |
<!-- waves:end -->

Critical boundaries:

- Stage 1 auth already works; S4-T09 integrates claims into the traveler flows only.
- No XOR is assumed on `privacy_requests`.
- The Privacy settings class is one coherent class on the S1-T15 foundation: each Stage 4 consumer adds only its own fields and approved defaults (OQ-44b-PRV); none introduces the whole class, and S4-T12 is not the first introducer. S6-T01 later exposes the class in the administrative cluster.
- Access disablement and share revocation are immediate; erasure follows the grace period or statutory deadlines.
- S4-T11 needs an approved OQ-41 design, not Stage 6 backup infrastructure.
- Full legal launch review (S7-T02) is not an early blocker; specific legal inputs flow through OQ-20c, OQ-20d and OQ-58.

## 8. Conditional rules

None in this stage.

## 9. Verification

| Category | Requirement |
| --- | --- |
| Environments | Automated: PHP 8.3, SQLite in-memory, in-process drivers (P-D49). Manual: operator PostgreSQL (owner XOR, uniqueness, concurrent claims) and Redis (session and cache revocation) checks after cherry-picking |
| Deferred verification | VER-10 design evidence (S4-T11), VER-13 (S4-T08) |
| Source tests | Traveler isolation (L397); claims, owner XOR, erasure (L399); share links (L400); encrypted needs and stats (L401) |

## 10. Handoff to Stages 5–6

Stage 5 extends claim, export and erasure contracts with widget attribution (S5-T01). Stage 6 verifies restore and replay (S6-T07, S6-T16) and the offline cache (S6-T15).

## 11. Exit criteria

- Owner isolation and database constraints.
- Share revocation and expiry.
- Consent-gated sensitive data.
- Single-use, idempotent claims.
- Export isolation.
- Approved erasure and anonymization.
- Retention verification.
- Approved deletion-replay design and erasure-design evidence.
- No claim that operational restore was tested.

## 12. Deployment and activation boundary

Traveler personal-data features are enabled in production only after their privacy contracts are accepted.

## 13. Risks and limitations

RISK-05, RISK-09. OQ-34 legal review remains open.

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
