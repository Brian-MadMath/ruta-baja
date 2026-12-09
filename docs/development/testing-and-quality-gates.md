# Testing and Quality Gates

> **Status: approved planned verification policy.** No test suite, test harness, CI pipeline or verification service exists. No application test has run, and no verification described here has passed. PRE-003 performed documentation checks only.

## 1. Purpose and scope

The canonical policy for future verification: the verification layers, the vocabulary for test status, the isolation and baseline rules for PostgreSQL and Redis, the source-required verification matrix with owners, accessibility acceptance, when Blueprint planning or a security audit is required, and the release gate.

## 2. Source authority

[SPEC][spec] §18 L395–403 (required tests), L312 (accessibility), L380 (dependency gates); [TPL][tpl] §5, §7 Testing, §8.5, §8.6, §10, §11, C7; the accepted architecture documents.

## 3. Verification status vocabulary

| Status | Meaning |
| --- | --- |
| **Proposed** | Suggested during analysis; not yet part of any acceptance criteria |
| **Required** | Named by SPEC, an architecture contract or an issue's acceptance criteria |
| **Executed** | Actually run, with command, environment and exit status recorded |
| **Passed** | Executed and met its expected result |
| **Failed** | Executed and did not meet its expected result |
| **Unverified** | Required but not executed — never reported as passed |
| **Accepted limitation** | Not executed, and the operator explicitly accepted the limitation. Acceptance does **not** establish that the untested behaviour works (TPL §11) |

Describing a test, writing it, or listing it here never makes it passed.

## 4. Verification layers

| Layer | Purpose | Services |
| --- | --- | --- |
| Pure unit | Value types, enums, pure functions | None |
| Architecture | Layer rules (models never read the panel; resources call actions) | None |
| PostgreSQL constraint and migration | CHECK, FK, partial unique, XOR, NULLS NOT DISTINCT, PostGIS, pgvector, tsvector, migration up/down | Isolated PostgreSQL |
| Redis integration | Queues, sessions, permission cache, rate limits | Isolated Redis |
| HTTP and authorization feature | Direct routes, policies, scopes, panel admission | PostgreSQL (+ Redis) |
| Filament / Livewire interaction | Resources, relation managers, bulk actions, Livewire requests | PostgreSQL (+ Redis) |
| Domain workflow | Actions, state transitions, transactions, outbox persistence | PostgreSQL |
| Concurrency | Locking, stale versions, competing approvals, claim races | PostgreSQL |
| Job, event and listener | Idempotency, version-awareness, retries | PostgreSQL + Redis |
| Integration fakes | AI providers, Bunny, OAuth, Turnstile, mail, webhooks | Fakes; sandbox only when authorized |
| Manual accessibility | WCAG 2.2 AA target checks (§7) | Running UI |
| Operational rehearsal | Deployment, worker restart, backup restore, deletion replay | Isolated rehearsal environment |
| Static analysis and formatting | Larastan, Pint | None |
| Dependency acceptance | Resolution, audit, review ([dependencies-and-compatibility.md](dependencies-and-compatibility.md#6-acceptance-procedure)) | Disposable project |
| Documentation-only | Link, anchor, table, identifier and scope checks | None |

## 5. Isolation and baseline rules

**Contract** ([TPL][tpl] C7; [local-environment.md](local-environment.md)):

1. PostgreSQL is the only relational database and Redis the supported runtime service; SQLite is never used, including as a fallback.
2. Database- and Redis-writing tests run only against explicitly authorized, verified, disposable environments; a key prefix or logical database alone is not isolation.
3. Before any migration or test run: inspect the effective configuration, verify PostgreSQL and Redis identity non-destructively, and verify the PostgreSQL version, required extensions and permissions ([local-environment.md](local-environment.md#7-preflight-before-migrations-or-integration-tests)).
4. No destructive operation against an unverified or non-disposable environment.
5. **Baseline first:** run the relevant focused tests before changing code, so pre-existing failures are distinguishable.
6. Afterwards run the focused tests, then the broader suite the scope requires.
7. Never skip, delete or weaken a valid test; never weaken a migration or constraint to accommodate another engine.
8. Test real PostgreSQL and Redis behaviour whenever it is part of the acceptance criteria. Mocks and fakes never substitute for a required integration test.
9. Report the verified isolation, versions and extensions, exact commands, exit status, baseline and final results (pass/fail counts, failing test names and messages verbatim), and every check that did not run.

Pure unit tests that use neither service may run without them. Documentation-only tasks never run application tests.

## 6. Source-required verification matrix

Every row is **Required** and **Unverified**. The listed issues own the verification; later release issues re-verify across the system.

| Area | Architecture contract | Owning issues | Layer | Expected observable behaviour | Open questions | VER |
| --- | --- | --- | --- | --- | --- | --- |
| Cross-business isolation | [IDN §11](../architecture/identity-and-authorization.md#11-planned-verification) | S1-T05, S2-T07…S2-T11, S3-T08, S7-T01 | HTTP, Filament | Business A cannot view, edit, delete, attach or export Business B's records (L397) | — | — |
| Cross-traveler isolation | [TRV §11](../architecture/travelers-trips-and-sharing.md#11-planned-verification) | S4-T01…S4-T05, S4-T10, S7-T01 | HTTP, Filament | Traveler A cannot reach Traveler B or guest data | — | — |
| Direct-route authorization | [FIL §7](../architecture/filament-panels-and-resources.md#7-authorization-in-panels) | S1-T04, S1-T05, S7-T01 | HTTP | Hidden navigation never grants access | — | — |
| Relation managers | [FIL §7](../architecture/filament-panels-and-resources.md#7-authorization-in-panels) | S1-T05, resource owners | Filament | Parent scope plus policies enforced | — | — |
| Bulk actions | [FIL §7](../architecture/filament-panels-and-resources.md#7-authorization-in-panels) | Resource owners, S7-T01 | Filament | Per-record policy enforced | — | — |
| Guessed IDs | [IDN §11](../architecture/identity-and-authorization.md#11-planned-verification) | Resource owners, S7-T01 | HTTP | Foreign IDs rejected | OQ-55a | — |
| Livewire requests | [FIL §7](../architecture/filament-panels-and-resources.md#7-authorization-in-panels) | Resource owners, S7-T01 | Filament | Livewire calls authorized independently | — | — |
| Media endpoints | [MED §6](../architecture/media-and-storage.md#6-ownership-and-authorization) | S3-T08, S3-T09, S7-T01 | HTTP | No cross-owner or unapproved media access | OQ-14b | VER-12 |
| Role and type drift | [IDN §4.2](../architecture/identity-and-authorization.md#42-roles-and-permissions) | S1-T02, S1-T04, S1-T13 | HTTP | Drift grants no panel access | — | VER-05, VER-17 |
| Super-admin protected field | [IDN §4.4](../architecture/identity-and-authorization.md#44-super-admin-authority) | S1-T03, S1-T13, S5-T08 | Feature | Not writable through UI, API or MCP | — | — |
| No publication leakage | [MOD](../architecture/moderation-and-publication.md#publishedcatalog-eligibility) | S3-T05, S3-T07, S5-T04, S5-T05, S5-T08, S6-T02, S6-T05 | Workflow, integration | Drafts and pending edits never reach catalog, cache, media, full-text, embeddings, sitemap, share pages, MCP or webhooks (L398) | OQ-17, OQ-25b | — |
| Non-disruptive moderation | [MOD §3](../architecture/moderation-and-publication.md#catalog-content-lifecycle) | S3-T05, S3-T06 | Workflow | Live row stays published while an edit is pending | — | — |
| Rejected updates | [MOD §4.4](../architecture/moderation-and-publication.md#44-rejection) | S3-T04, S3-T05, S3-T06 | Workflow | Rejection by kind; a rejected update keeps the live version and URL | OQ-59 | — |
| Stale approvals | [MOD §4.3](../architecture/moderation-and-publication.md#43-moderation-concurrency-and-instant-edits) | S3-T03, S3-T05, S3-T06 | Concurrency | Stale `base_version` fails; newer edits never overwritten | OQ-56 | — |
| Concurrent instant edits | [MOD §4.3](../architecture/moderation-and-publication.md#43-moderation-concurrency-and-instant-edits) | S3-T06 | Concurrency | Instant-edited availability neither lost nor overwritten | OQ-56 | — |
| Stale asynchronous jobs | [AI §7.2](../architecture/ai-search-and-mcp.md#72-eligibility-events-and-index-lifecycle) | S3-T09, S5-T05, S6-T02 | Job | Version-aware jobs cannot overwrite newer versions | OQ-43 | — |
| Immediate suspension | [MOD §5.2](../architecture/moderation-and-publication.md#52-admission-review-approval-rejection-reapplication-suspension-stage-3) | S3-T04, S3-T07, S6-T02 | Workflow, integration | Suspension removes all content from eligibility immediately, including cached results | OQ-25b | — |
| Media direct-URL protection | [MED §5](../architecture/media-and-storage.md#promotion-invariants) | S3-T08, S3-T09 | Integration | Unapproved objects unreachable, even by direct URL | OQ-14a, OQ-14b | VER-12 |
| Guest claim single use and idempotency | [TRV](../architecture/travelers-trips-and-sharing.md#guest-claims) | S4-T09 | Concurrency | Single transfer; idempotent retry; replay transfers nothing | OQ-24, OQ-24b | — |
| Owner XOR | [DM §3.4](../architecture/data-model.md#34-owner-xor-pattern) | S4-T02, S4-T03, S4-T05, S4-T06, S4-T09 | PostgreSQL constraint | Exactly one owner on trips, saved items, conversations, consents; none assumed on privacy requests | OQ-22 | — |
| Same-owner trip references | [TRV §4.4](../architecture/travelers-trips-and-sharing.md#44-ownership-model) | S4-T05, S4-T09 | Workflow | A conversation's linked trip has the same owner | — | — |
| Session and token revocation | [IDN §4.6](../architecture/identity-and-authorization.md#46-abuse-protection-and-session-security) | S1-T06, S1-T13, S4-T11 | Redis integration | Revoked on role, type or status change; fail-closed | OQ-46 | VER-16 |
| Erasure and anonymization | [PRV §6](../architecture/privacy-and-security.md#6-account-deletion-and-erasure) | S4-T11, S4-T12, S7-T02 | Workflow | Child rows deleted, sessions and caches invalidated, logs anonymized (L399) | OQ-41, OQ-51 | VER-10, VER-15 |
| Sensitive data exclusion | [PRV §4.3](../architecture/privacy-and-security.md#sensitive-preferences) | S4-T07, S4-T10, S5-T05, S6-T05, S7-T02 | Workflow, integration | Never in persisted prompts, indexes, analytics, webhooks, debug output, admin views, audits or backups beyond policy | OQ-58 | VER-15 |
| Share revocation and expiry | [TRV §5](../architecture/travelers-trips-and-sharing.md#5-trip-sharing) | S4-T04, S6-T15 | HTTP | Revoked or expired tokens return 404 immediately; hash-only storage; field exclusions (L400) | — | VER-19 |
| Owner export isolation | [PRV §5](../architecture/privacy-and-security.md#5-privacy-requests-and-export) | S4-T10, S5-T01 | Workflow | Only the requesting owner's records | OQ-22, OQ-58 | — |
| Consent withdrawal | [PRV §4.3](../architecture/privacy-and-security.md#43-consent) | S4-T06, S4-T07 | Workflow | Encrypted needs nulled on withdrawal in the same transaction | — | — |
| Need- and question-stat privacy | [PRV §4.4](../architecture/privacy-and-security.md#44-anonymous-aggregates) | S4-T08, S5-T07 | PostgreSQL, feature | No person reference; NULLS NOT DISTINCT buckets. Need statistics: buckets under 10 hidden in reports (L216, L251). Question analytics: low counts suppressed (L255) at a threshold not set by SPEC (OQ-60); no number is assumed | OQ-23, OQ-60 | VER-13 |
| Authentication, activity and audit log privacy | [IDN §4.8](../architecture/identity-and-authorization.md#48-authentication-event-logging) | S1-T10, S1-T14, S3-T02 | Configuration review, integration | No IP or user agent persisted; approved redaction boundaries | OQ-05c, OQ-20a | VER-15 |
| Currency and amount constraints | [LOC §5.2](../architecture/localization-geography-and-accessibility.md#52-money) | S2-T01, S2-T09…S2-T11 | PostgreSQL, unit | Paired amount and currency; amount ≥ 0 | OQ-55b | — |
| Timezones and DST | [LOC §5.1](../architecture/localization-geography-and-accessibility.md#51-timezones-and-schedules) | S2-T01, S2-T10, S4-T02 | Unit, PostgreSQL | IANA names; correct DST conversion | OQ-55g | — |
| Occurrence materialization | [CAT §4.6](../architecture/catalog-and-taxonomy.md#46-events-and-occurrences) | S2-T10 | Workflow | Concrete occurrences; unique (event_id, start_at) | OQ-12 | — |
| PostGIS distances | [LOC §4.2](../architecture/localization-geography-and-accessibility.md#42-geographic-storage-and-validation) | S2-T01 | PostgreSQL | `ST_DWithin` on geography in meters | — | VER-03 |
| Translation fallback | [LOC §3](../architecture/localization-geography-and-accessibility.md#32-translatable-content) | S1-T12, S2-T02 | Feature | Fallback chain; missing Spanish blocks publication | OQ-54 | VER-18 |
| Safe Markdown | [LOC §3.3](../architecture/localization-geography-and-accessibility.md#33-markdown) | S2-T02 | Unit | Raw HTML and unsafe links stripped | — | — |
| Upload attacks | [MED §4.3](../architecture/media-and-storage.md#43-upload-validation-and-processing) | S3-T08 | Integration | MIME/decode validation; no HTML or SVG; oversized pixels rejected | OQ-44b-MED | VER-08 |
| Dual-provider indexing and fallback | [AI §7–§8](../architecture/ai-search-and-mcp.md#8-retrieval-and-provider-switching) | S5-T05, S5-T06 | Integration (fakes) | Both indexes built; missing vectors fall back to keyword | OQ-15, OQ-33 | VER-07 |
| Version-specific vector retrieval | [AI §7](../architecture/ai-search-and-mcp.md#7-embeddings) | S5-T05, S5-T06 | PostgreSQL | Different profiles never compared | OQ-15 | — |
| Existing-catalog initial indexing | [AI §7.1](../architecture/ai-search-and-mcp.md#71-initial-indexing-amendment) | S5-T05 | Job | Pre-existing eligible content, businesses included, is indexed | OQ-43 | — |
| Cache eligibility | [INF §8](../architecture/infrastructure-and-integrations.md#8-caching) | S6-T02 | Integration | No personal or ineligible content served from cache | OQ-25, OQ-25b | — |
| Offline owner isolation and purge | [PWA §4](../architecture/pwa-and-offline-storage.md#44-purge-triggers) | S6-T14, S6-T15 | Manual, automated | Purge on owner switch (L402); no share pages cached | OQ-48 | VER-19 |
| Restore and deletion replay | [PRV §8](../architecture/privacy-and-security.md#8-backups-and-deletion-replay) | S4-T11 (approved OQ-41 design and erasure-design evidence; no backup infrastructure required), S6-T07, S6-T16 (actual restore and replay verification) | Design review (Stage 4); operational rehearsal (Stage 6) | Erasure design survives restoration (S4-T11); erased data not re-exposed after an actual restore (S6-T07, S6-T16) | OQ-41 | VER-10 |
| Worker restart and recovery | [INF §5.1](../architecture/infrastructure-and-integrations.md#51-queues-and-workers) | S6-T03, S6-T16 | Operational rehearsal | No lost or duplicated effects beyond at-least-once | OQ-27, OQ-31 | — |
| MCP tool allowlist | [AI §11](../architecture/ai-search-and-mcp.md#11-admin-mcp-boundary) | S5-T08, S7-T01 | Feature | Prohibited tools unavailable, even to super-admin tokens | OQ-18 | — |
| Production admin hardening | [IDN §4.11](../architecture/identity-and-authorization.md#411-production-admin-hardening) | S7-T04 | Feature, review | The decided hardening is enforced | OQ-28 | — |
| Outbox atomicity | [INF](../architecture/infrastructure-and-integrations.md#transactional-outbox) | S1-T19 | Workflow | Event row commits or rolls back with the domain change | OQ-11h, OQ-43 | — |
| Dependency and package audit | [DEP §6](dependencies-and-compatibility.md#6-acceptance-procedure) | S0-T01, S7-T04 | Dependency acceptance | Audit passes before release | — | VER-01 |
| Manual checks | [LOC §7](../architecture/localization-geography-and-accessibility.md#7-accessible-interfaces-wcag-22-aa-target) | UI owners, S6-T16, S7-T03 | Manual, rehearsal | Keyboard, screen reader, contrast, mobile, localized forms; restore, worker restart, expired tokens, failover (L403) | — | VER-10, VER-11 |

## 7. Accessibility acceptance

WCAG 2.2 AA is an **implementation target, not a certification** ([SPEC][spec] L312). Each UI-owning issue and S7-T03 perform manual verification (VER-11) of:

- keyboard navigation, including cluster tabs;
- screen-reader behaviour;
- focus trapping on slide-overs and focus return on close;
- visible focus;
- mobile layouts and reflow;
- long translated strings;
- labels on every form field;
- errors described in text;
- text state indicators, never colour alone;
- meaningful headings;
- sufficient contrast;
- map coordinates editable without dragging;
- alt text, including localized cover alt text before publication;
- reduced-motion support;
- the accessible offline fallback page.

Package defaults are never relied on. A manual check that did not run is unverified.

## 8. Blueprint, security audit and decision triggers

From [TPL][tpl] §5, §8.5, §8.6, §10:

| Situation | Requirement |
| --- | --- |
| Task creates or substantially changes Filament resources, pages, schemas, tables or actions (Standard tier) | Filament Blueprint read-only planning after the scope freeze, before implementation |
| High-risk task touching authorization, panel access or tenancy | Security audit (Blueprint's security-audit skill, by the name the installed version uses) after implementation |
| High-risk tier (existing-data migrations, destructive operations, authorization, external integrations, workflow state machines, queue behaviour) | Mandatory discovery; deployment sequencing and rollback notes; broader test run |
| Repository facts needed | Read-only discovery prompt |
| A blueprint or finding chooses between materially different behaviours or exceeds the scope freeze | New operator decision |
| A required check cannot run | Verification limitation; the issue cannot be accepted unless the operator explicitly accepts the limitation (TPL §11). Acceptance does not establish that the untested behaviour works |
| Required Blueprint planning or audit cannot run (OQ-04) | Specific rule (P-D25): an **explicitly approved alternative verification workflow** is required before the affected work is accepted. A generic acceptance of a limitation is not a silent waiver of this requirement |

No Blueprint command is prescribed here: its installed version and skill names are verified by S0-T07.

## 9. Release gate

Phase 1 is released only when the critical source tests (§6), the required PostgreSQL and Redis integration tests, and the dependency and security checks (VER-01, S7-T04) have **actually run and passed**, and the release reviews S7-T01…S7-T04 are accepted ([SPEC][spec] L403). A legal or accessibility target is not evidence of external certification (OQ-34, RISK-09).

No PRE-003 application verification has occurred.

## 10. Related documents

[local-environment.md](local-environment.md) · [issue-driven-development.md](issue-driven-development.md) · [dependencies-and-compatibility.md](dependencies-and-compatibility.md) · [open-questions-and-risks.md](../decisions/open-questions-and-risks.md)

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../decision-gate-template-filament5-boost.md>
