# Stage 1 — Identity and Authorization

> **Status: approved stage plan.** Nothing in this stage is implemented or verified. Every issue links its written specification; no issue is Ready.

Navigation: ← [Stage 0 — Foundation](stage-0-foundation.md) · [Roadmap](README.md) · [Issue index](../issues/README.md) · [Documentation index](../README.md) · [Stage 2 — Catalog and Taxonomy](stage-2-catalog.md) →

## 1. Identity and objective

Stage 1 establishes the single identity model, three-panel admission and authorization, authentication, early business admission, and the persistence and service foundations that later stages consume: activity logging, settings, value types, the business and category foundation, the `approval_requests` schema and the transactional outbox. 19 mandatory issues.

## 2. Sources and decisions

[SPEC][spec] §2 L71–79, §4 L103–111, §5 L113–136, §18 L387; [identity-and-authorization.md](../architecture/identity-and-authorization.md), [filament-panels-and-resources.md](../architecture/filament-panels-and-resources.md), [data-model.md](../architecture/data-model.md), [infrastructure-and-integrations.md](../architecture/infrastructure-and-integrations.md#transactional-outbox). Decisions: P-D14, P-D15, P-D17, P-D18, P-D20, P-D21, P-D24; A-01, A-02, A-05, A-07; B1-F03, B1-F12.

## 3. Delivered capabilities and exclusions

Delivered: users and roles; protected super-admin authority; panel providers and admission; base resources; all approved authentication methods with abuse protection and logging; default-admin bootstrap; locale resolution; business registration into pending admission; admin user and role management; and the early foundations above.

Excluded: public publication; catalog content; guest claims (Stage 4); admission review (Stage 3); the Settings cluster (Stage 6); any temporary admission or approval mechanism.

## 4. Entry conditions

`STAGE-1-ENTRY` requires `STAGE-0-EXIT`, the Stage 0 changes integrated into the authorized base, and operator authorization. No Stage 1 issue needs to be Ready before entry.

## 5. Issue inventory

Generated from the [canonical graph](README.md#8-canonical-issue-graph) and the [register index](../decisions/open-questions-and-risks.md#4-issue-to-question-index-direct-blockers).

<!-- inventory:start -->
| ID | Title | Class | Type | Risk | Canonical path | Prerequisites | Readiness blockers | Not readiness blockers | Repository issue |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| S1-T01 | User identity | M | feature | High-risk | [`docs/issues/stage-1/S1-T01-user-identity.md`](../issues/stage-1/S1-T01-user-identity.md) | S0-T03, S0-T06 | OQ-53, OQ-55a, OQ-55h | — | Unassigned |
| S1-T02 | Roles permissions and Shield | M | feature | High-risk | [`docs/issues/stage-1/S1-T02-roles-permissions-and-shield.md`](../issues/stage-1/S1-T02-roles-permissions-and-shield.md) | S1-T01, S0-T04, S0-T05 | — | — | Unassigned |
| S1-T03 | Super admin authority | M | feature | High-risk | [`docs/issues/stage-1/S1-T03-super-admin-authority.md`](../issues/stage-1/S1-T03-super-admin-authority.md) | S1-T01, S1-T02, S1-T14 | OQ-45 | — | Unassigned |
| S1-T04 | Panel providers and admission | M | feature | High-risk | [`docs/issues/stage-1/S1-T04-panel-providers-and-admission.md`](../issues/stage-1/S1-T04-panel-providers-and-admission.md) | S1-T01, S1-T02, S1-T17, S0-T05 | — | — | Unassigned |
| S1-T05 | Base resources and shared builders | M | feature | High-risk | [`docs/issues/stage-1/S1-T05-base-resources-and-shared-builders.md`](../issues/stage-1/S1-T05-base-resources-and-shared-builders.md) | S1-T04, S1-T02, S1-T17 | — | — | Unassigned |
| S1-T06 | Core authentication and abuse protection | M | feature | High-risk | [`docs/issues/stage-1/S1-T06-core-authentication-and-abuse-protection.md`](../issues/stage-1/S1-T06-core-authentication-and-abuse-protection.md) | S1-T04, S1-T01, S1-T02, S0-T04, S1-T19 | OQ-38, OQ-53, OQ-36, OQ-46, OQ-42 | OQ-32 (C, acceptance only) | Unassigned |
| S1-T07 | Google sign in | M | feature | High-risk | [`docs/issues/stage-1/S1-T07-google-sign-in.md`](../issues/stage-1/S1-T07-google-sign-in.md) | S1-T06 | OQ-38, OQ-07 | — | Unassigned |
| S1-T08 | Passkeys | M | feature | High-risk | [`docs/issues/stage-1/S1-T08-passkeys.md`](../issues/stage-1/S1-T08-passkeys.md) | S1-T06 | OQ-38 | — | Unassigned |
| S1-T09 | Magic link sign in | M | feature | High-risk | [`docs/issues/stage-1/S1-T09-magic-link-sign-in.md`](../issues/stage-1/S1-T09-magic-link-sign-in.md) | S1-T06, S1-T19 | OQ-05b, OQ-38, OQ-42 | — | Unassigned |
| S1-T10 | Authentication event log | M | feature | High-risk | [`docs/issues/stage-1/S1-T10-authentication-event-log.md`](../issues/stage-1/S1-T10-authentication-event-log.md) | S1-T06, S1-T07, S1-T08, S1-T09 | OQ-05c, OQ-20a (own log retention only) | — | Unassigned |
| S1-T11 | Business registration and pending admission | M | feature | High-risk | [`docs/issues/stage-1/S1-T11-business-registration-and-pending-admission.md`](../issues/stage-1/S1-T11-business-registration-and-pending-admission.md) | S1-T02, S1-T04, S1-T05, S1-T06, S1-T12, S1-T17, S1-T18, S1-T15 | OQ-45, OQ-39, OQ-40, OQ-47, OQ-37, OQ-44b-LOC (own fields only) | — | Unassigned |
| S1-T12 | Locale resolution | M | feature | Standard | [`docs/issues/stage-1/S1-T12-locale-resolution.md`](../issues/stage-1/S1-T12-locale-resolution.md) | S1-T01, S1-T15, S1-T04 | OQ-44b-LOC | — | Unassigned |
| S1-T13 | Admin user and role management | M | feature | High-risk | [`docs/issues/stage-1/S1-T13-admin-user-and-role-management.md`](../issues/stage-1/S1-T13-admin-user-and-role-management.md) | S1-T02, S1-T03, S1-T05, S1-T06, S1-T14 | OQ-36, OQ-45, OQ-46, OQ-50 | — | Unassigned |
| S1-T14 | Activity logging foundation | M | feature | High-risk | [`docs/issues/stage-1/S1-T14-activity-logging-foundation.md`](../issues/stage-1/S1-T14-activity-logging-foundation.md) | S1-T01, S0-T06 | OQ-45, OQ-51, OQ-20a (own log retention only) | — | Unassigned |
| S1-T15 | Persistent settings foundation | M | feature | Standard | [`docs/issues/stage-1/S1-T15-persistent-settings-foundation.md`](../issues/stage-1/S1-T15-persistent-settings-foundation.md) | S0-T03, S0-T06 | — | — | Unassigned |
| S1-T16 | Domain value types and model conventions | M | feature | Standard | [`docs/issues/stage-1/S1-T16-domain-value-types-and-model-conventions.md`](../issues/stage-1/S1-T16-domain-value-types-and-model-conventions.md) | S0-T03, S0-T06 | OQ-06 | — | Unassigned |
| S1-T17 | Business and category foundation | M | feature | High-risk | [`docs/issues/stage-1/S1-T17-business-and-category-foundation.md`](../issues/stage-1/S1-T17-business-and-category-foundation.md) | S1-T01, S1-T02, S1-T16 | OQ-08, OQ-11j, OQ-39, OQ-55a, OQ-55c, OQ-55d, OQ-55h | — | Unassigned |
| S1-T18 | Approval request schema and signup contract | M | feature | High-risk | [`docs/issues/stage-1/S1-T18-approval-request-schema-and-signup-contract.md`](../issues/stage-1/S1-T18-approval-request-schema-and-signup-contract.md) | S1-T17, S1-T16 | OQ-37, OQ-52, OQ-55a, OQ-55h | — | Unassigned |
| S1-T19 | Transactional outbox | M | feature | High-risk | [`docs/issues/stage-1/S1-T19-transactional-outbox.md`](../issues/stage-1/S1-T19-transactional-outbox.md) | S0-T03, S0-T04, S0-T06 | OQ-43, OQ-11h, OQ-55a, OQ-55c, OQ-55h | — | Unassigned |
<!-- inventory:end -->

## 6. Responsibilities

| Issue | Responsibility boundary |
| --- | --- |
| S1-T01 | Canonical `users` schema and model, identity invariants, the public ULID convention (OQ-55a), protected authority fields |
| S1-T02 | Spatie permission/Shield foundation, base-role sync from `type`, stable policy keys, disabled Shield shortcuts. No role-management UI |
| S1-T03 | Audited `app:super-admin` CLI; `Gate::before` for active admin super admins. No writable UI and no MCP path |
| S1-T04 | Three panel providers and admission guards; pending-business screen restrictions; uses the S1-T17 business context |
| S1-T05 | `BaseResource` hierarchy, `PanelContext`, shared builders. Resources own no business logic |
| S1-T06 | Core authentication (password, reset, verification), traveler registration, Turnstile, rate limits, disposable-email and honeypot protection, recent authentication, fail-closed Redis session revocation, and **default-admin seeding** (production install fails without its variables) |
| S1-T07 | Google sign-in for all three panels with verified state and subject; for admins only: verified whitelisted domain (OQ-07) and existing accounts only |
| S1-T08 | Passkeys storing public keys only |
| S1-T09 | Magic links for business and traveler panels only (never admin); hashed, single-use, purpose-bound tokens never in outbox payloads |
| S1-T10 | Authentication event logging across every approved method; no IP or user agent; earlier methods are integrated when it completes |
| S1-T11 | Business registration into pending admission, using S1-T17 and S1-T18; no competing approval mechanism; OQ-40 is resolved before S1-T11 is Ready, and production activation also needs the approved active category data loaded |
| S1-T12 | Locale resolution and the Localization settings it needs (first consumer) |
| S1-T13 | Admin user and role management; display-only super-admin field; protected actions |
| S1-T14 | The single early activity-log foundation, event catalog (OQ-45) and actor anonymization contract (OQ-51) |
| S1-T15 | Persistent settings infrastructure only; domain classes arrive with their first consumers |
| S1-T16 | `DestinationCode`, geography, timezones, shared value types and model conventions, morph aliases |
| S1-T17 | Complete initial `businesses` and `business_categories` schemas, their integrity (cycle prevention, deletion guards) and `BusinessContext` |
| S1-T18 | Complete `approval_requests` schema; only `business_signup` behaviour activated |
| S1-T19 | Transactional outbox: schema, atomic persistence, and a working discovery and recovery mechanism before its first consumer |

One owner per foundational package and schema: later issues reuse these foundations and never reinstall or redefine them.

## 7. Dependency-aware execution order

<!-- waves:start -->
| Wave | Issues (in-stage prerequisites satisfied by earlier waves) |
| --- | --- |
| 1 | S1-T01, S1-T15, S1-T16, S1-T19 |
| 2 | S1-T02, S1-T14 |
| 3 | S1-T03, S1-T17 |
| 4 | S1-T04, S1-T18 |
| 5 | S1-T05, S1-T06, S1-T12 |
| 6 | S1-T07, S1-T08, S1-T09, S1-T11, S1-T13 |
| 7 | S1-T10 |
<!-- waves:end -->

Critical boundaries:

- Foundation issues may proceed independently where the graph allows; S1-T19, S1-T15 and S1-T16 do not depend on S1-T01.
- OQ-55a is resolved before **any** ULID-bearing schema issue becomes Ready, not only S1-T01.
- Signup foundations need no Stage 3 service; authentication needs no Stage 4 visitor service.
- The default-admin seeder is implemented here (S1-T06), not deferred to Stage 7.

## 8. Conditional rules

Optional edge **S1-T11 → S1-T14** applies only if OQ-45 establishes that registration emits a required activity event. It is not active at this baseline.

## 9. Verification

| Category | Requirement |
| --- | --- |
| Environments | Automated: PHP 8.3, SQLite in-memory, in-process drivers (TPL C7, P-D49). Manual: operator PostgreSQL and Redis checks after cherry-picking |
| Deferred verification | VER-05 and VER-17 (S1-T02), VER-14 (S1-T15), VER-15 (S1-T10, S1-T14), VER-16 (S1-T06), VER-02 for package migrations |
| Acceptance-only | OQ-32 (S1-T06, Class C) |

## 10. Handoff to Stage 2

Stage 2 relies on: base resources and builders; value types; the business and category foundation; settings infrastructure; the outbox; activity logging. Stage 3 later relies on S1-T18 and S1-T19.

## 11. Exit criteria

- Direct-route and cross-panel isolation verified.
- Role and type drift grants no access.
- Super-admin flag protected; privileged CLI audited.
- Approved authentication methods with complete logging.
- Fail-closed session revocation.
- Pending businesses confined to their screens.
- Reliable early outbox.
- Schema constraints and first-consumer settings in place.
- No public content exposure.

## 12. Deployment and activation boundary

No production deployment. OQ-40 must be resolved before S1-T11 is Ready; real business registration is activated only once the approved active category data is loaded. No production taxonomy values are invented.

## 13. Risks and limitations

RISK-01 (early decisions from moved foundations), RISK-04. Open readiness decisions are listed per issue above.

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
