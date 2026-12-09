# Stage 7 — Phase 1 Release

> **Status: approved stage plan.** Nothing in this stage is implemented or verified. PRE-003 authorizes no production deployment. Every issue links its written specification; no issue is Ready.

Navigation: ← [Stage 6 — Operations and PWA](stage-6-operations-and-pwa.md) · [Roadmap](README.md) · [Issue index](../issues/README.md) · [Documentation index](../README.md)

## 1. Identity and objective

Stage 7 verifies the integrated Phase 1 system — authorization isolation, privacy and data exposure, accessibility, dependency and production security — enforces the approved production admin hardening, and finalizes the release bootstrap and runbooks. 5 mandatory issues.

## 2. Sources and decisions

[SPEC][spec] §18 L393–403; [testing-and-quality-gates.md](../development/testing-and-quality-gates.md#9-release-gate), [deployment-and-configuration.md](../operations/deployment-and-configuration.md#9-release-acceptance-checklist). Decisions: A-07 (production admin security), P-D26.

## 3. Delivered capabilities and exclusions

Delivered: release verification and bootstrap. Excluded: legal or accessibility certification; a first implementation of the default-admin seeder (S1-T06 owns it); deferral of all taxonomy requirements to release (OQ-40).

## 4. Entry conditions

`STAGE-7-ENTRY` requires `STAGE-6-EXIT`, the Stage 6 changes integrated, and operator authorization.

## 5. Issue inventory

<!-- inventory:start -->
| ID | Title | Class | Type | Risk | Canonical path | Prerequisites | Readiness blockers | Not readiness blockers | Repository issue |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| S7-T01 | Authorization isolation verification | M | chore | High-risk | [`docs/issues/stage-7/S7-T01-authorization-isolation-verification.md`](../issues/stage-7/S7-T01-authorization-isolation-verification.md) | S1-T05, S1-T13, S3-T11, S4-T02, S4-T09, S5-T08, S6-T16 | OQ-25b (consumes; release verification) | — | Unassigned |
| S7-T02 | Privacy and data exposure verification | M | chore | High-risk | [`docs/issues/stage-7/S7-T02-privacy-and-data-exposure-verification.md`](../issues/stage-7/S7-T02-privacy-and-data-exposure-verification.md) | S4-T11, S4-T12, S5-T05, S6-T07, S6-T10, S6-T15, S6-T16 | OQ-25b (consumes; release verification), OQ-34 | — | Unassigned |
| S7-T03 | Accessibility conformance review | M | chore | Standard | [`docs/issues/stage-7/S7-T03-accessibility-conformance-review.md`](../issues/stage-7/S7-T03-accessibility-conformance-review.md) | S6-T14, S6-T16 | — | — | Unassigned |
| S7-T04 | Dependency and production security review | M | chore | High-risk | [`docs/issues/stage-7/S7-T04-dependency-and-production-security-review.md`](../issues/stage-7/S7-T04-dependency-and-production-security-review.md) | S6-T16, S1-T06, S1-T08 | OQ-28, OQ-25b (consumes; release verification) | — | Unassigned |
| S7-T05 | Release bootstrap and runbook finalization | M | chore | High-risk | [`docs/issues/stage-7/S7-T05-release-bootstrap-and-runbook-finalization.md`](../issues/stage-7/S7-T05-release-bootstrap-and-runbook-finalization.md) | S7-T01, S7-T02, S7-T03, S7-T04 | OQ-27, OQ-40 | — | Unassigned |
<!-- inventory:end -->

## 6. Responsibilities

| Issue | Responsibility boundary |
| --- | --- |
| S7-T01 | Complete authorization-isolation verification across panels, resources, relation managers, bulk actions, Livewire requests, media and MCP (L397) |
| S7-T02 | Privacy and data-exposure verification, the full legal launch review (OQ-34) and lifecycle assurance; consumes approved decisions without reopening them |
| S7-T03 | Accessibility conformance review against the WCAG 2.2 AA target (VER-11) |
| S7-T04 | Full dependency and production security review (VER-01), and **implementation and verification** of the approved production admin hardening (OQ-28) |
| S7-T05 | Release bootstrap execution and verification (seeder implemented in S1-T06; super-admin grant per S1-T03) and runbook finalization |

## 7. Dependency-aware execution order

<!-- waves:start -->
| Wave | Issues (in-stage prerequisites satisfied by earlier waves) |
| --- | --- |
| 1 | S7-T01, S7-T02, S7-T03, S7-T04 |
| 2 | S7-T05 |
<!-- waves:end -->

## 8. Conditional rules

None in this stage. Activated Stage 6 conditional implementations are already inside STAGE-6-EXIT.

## 9. Verification

| Category | Requirement |
| --- | --- |
| Environments | Automated: PHP 8.3, SQLite in-memory, in-process drivers (P-D49). Manual: operator release verification on PostgreSQL and Redis in an approved isolated environment |
| Deferred verification | VER-01, VER-11 |
| Source tests | Every required test in L395–403 actually passing |

## 10. Handoff

Phase 2 work starts only from an accepted Phase 1 release.

## 11. Exit criteria

- Critical source-required automated tests pass.
- Required manual (PostgreSQL) and manual (Redis) checks run by the operator and passed.
- Full dependency and security audit.
- Authorization and privacy isolation verified.
- Required accessibility checks performed.
- Approved provider, privacy, operational and deployment decisions in place.
- Production admin hardening enforced.
- Approved release bootstrap and runbooks.
- No unresolved mandatory release blocker.

## 12. Deployment and activation boundary

Production deployment requires its own operator decision after this exit.

## 13. Risks and limitations

RISK-09: legal review and accessibility review are not certifications.

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
