# Phase 1 Issue Index

> **Status: approved backlog index; specifications written, none Ready.** The 94-issue decomposition is approved and every row links its written canonical specification (Batches 4 and 5, reconciled in Batch 6). A written specification is not issue readiness: each issue becomes Ready only through its own intake under the [issue-driven workflow](../development/issue-driven-development.md), after PRE-003 acceptance and operator authorization. No issue is Ready, implemented, verified or Done, and no repository issue exists (PRE-004).

## 1. Purpose and sources

One row per future implementation issue, **derived** from the [canonical graph](../plans/README.md#8-canonical-issue-graph) (identity, classification, path, prerequisites) and the [open-question register](../decisions/open-questions-and-risks.md#4-issue-to-question-index-direct-blockers) (direct questions). It is not an independent backlog: if this index and either source disagree, the source wins. Specification template: [_template.md](_template.md). Synthetic stage gates, PRE-003 and PRE-004 are not implementation issues and are not listed; S3-T01 is retired.

## 2. Column legend

| Column | Meaning |
| --- | --- |
| Class | M — mandatory implementation; CE — mandatory capability evaluation; CI — conditional implementation (activated only by approval) |
| Type, Risk | Planned task type and risk tier; intake may raise a tier, never lower it to avoid verification |
| Prerequisites | Explicit graph prerequisites; every issue also depends on its own stage entry |
| Readiness blockers | Direct Class B questions; inherited blockers are not listed. A parenthetical note limits a scoped question to the component and resolution point the register assigns to that issue; "consumes" marks an answer already resolved at an earlier gate, which the issue applies but does not reopen |
| Not readiness blockers | Class C questions (acceptance only) and evaluation outcomes |

Pending operator decisions are not numbered questions and do not appear in these columns: [P-D52](../decisions/decision-traceability.md#73-pending-operator-decisions) blocks only S4-T11 FR-04 behaviour, and [P-D53](../decisions/decision-traceability.md#73-pending-operator-decisions) blocks only the Widgets aggregate-usage relation (S5-T07 FR-08 until an owner is assigned).
| Repository issue | Unassigned |

## 3. Index

<!-- issue-index:start -->
### Stage 0 ([plan](../plans/stage-0-foundation.md))

| ID | Title | Class | Type | Risk | Canonical path | Prerequisites | Readiness blockers | Not readiness blockers | Repository issue |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| S0-T01 | Dependency compatibility register | M | investigation | Standard | [`docs/issues/stage-0/S0-T01-dependency-compatibility-register.md`](stage-0/S0-T01-dependency-compatibility-register.md) | — | — | — | Unassigned |
| S0-T02 | Laravel application skeleton | M | chore | Standard | [`docs/issues/stage-0/S0-T02-laravel-application-skeleton.md`](stage-0/S0-T02-laravel-application-skeleton.md) | S0-T01 | OQ-53 | — | Unassigned |
| S0-T03 | PostgreSQL baseline and extensions | M | chore | Standard | [`docs/issues/stage-0/S0-T03-postgresql-baseline-and-extensions.md`](stage-0/S0-T03-postgresql-baseline-and-extensions.md) | S0-T02 | OQ-01 | — | Unassigned |
| S0-T04 | Redis separation and queue topology | M | chore | High-risk | [`docs/issues/stage-0/S0-T04-redis-separation-and-queue-topology.md`](stage-0/S0-T04-redis-separation-and-queue-topology.md) | S0-T02 | OQ-02, OQ-31, OQ-53 | — | Unassigned |
| S0-T05 | Filament and frontend toolchain | M | chore | Standard | [`docs/issues/stage-0/S0-T05-filament-and-frontend-toolchain.md`](stage-0/S0-T05-filament-and-frontend-toolchain.md) | S0-T02 | — | — | Unassigned |
| S0-T06 | Quality tooling and test harness | M | chore | Standard | [`docs/issues/stage-0/S0-T06-quality-tooling-and-test-harness.md`](stage-0/S0-T06-quality-tooling-and-test-harness.md) | S0-T02, S0-T03, S0-T04, S0-T05 | — | — | Unassigned |
| S0-T07 | Boost and Blueprint tooling | M | chore | Standard | [`docs/issues/stage-0/S0-T07-boost-and-blueprint-tooling.md`](stage-0/S0-T07-boost-and-blueprint-tooling.md) | S0-T02, S0-T05 | OQ-04 | — | Unassigned |
| S0-T08 | Continuous integration | M | chore | Standard | [`docs/issues/stage-0/S0-T08-continuous-integration.md`](stage-0/S0-T08-continuous-integration.md) | S0-T06 | OQ-03 | — | Unassigned |

### Stage 1 ([plan](../plans/stage-1-identity.md))

| ID | Title | Class | Type | Risk | Canonical path | Prerequisites | Readiness blockers | Not readiness blockers | Repository issue |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| S1-T01 | User identity | M | feature | High-risk | [`docs/issues/stage-1/S1-T01-user-identity.md`](stage-1/S1-T01-user-identity.md) | S0-T03, S0-T06 | OQ-53, OQ-55a, OQ-55h | — | Unassigned |
| S1-T02 | Roles permissions and Shield | M | feature | High-risk | [`docs/issues/stage-1/S1-T02-roles-permissions-and-shield.md`](stage-1/S1-T02-roles-permissions-and-shield.md) | S1-T01, S0-T04, S0-T05 | — | — | Unassigned |
| S1-T03 | Super admin authority | M | feature | High-risk | [`docs/issues/stage-1/S1-T03-super-admin-authority.md`](stage-1/S1-T03-super-admin-authority.md) | S1-T01, S1-T02, S1-T14 | OQ-45 | — | Unassigned |
| S1-T04 | Panel providers and admission | M | feature | High-risk | [`docs/issues/stage-1/S1-T04-panel-providers-and-admission.md`](stage-1/S1-T04-panel-providers-and-admission.md) | S1-T01, S1-T02, S1-T17, S0-T05 | — | — | Unassigned |
| S1-T05 | Base resources and shared builders | M | feature | High-risk | [`docs/issues/stage-1/S1-T05-base-resources-and-shared-builders.md`](stage-1/S1-T05-base-resources-and-shared-builders.md) | S1-T04, S1-T02, S1-T17 | — | — | Unassigned |
| S1-T06 | Core authentication and abuse protection | M | feature | High-risk | [`docs/issues/stage-1/S1-T06-core-authentication-and-abuse-protection.md`](stage-1/S1-T06-core-authentication-and-abuse-protection.md) | S1-T04, S1-T01, S1-T02, S0-T04, S1-T19 | OQ-38, OQ-53, OQ-36, OQ-46, OQ-42 | OQ-32 (C, acceptance only) | Unassigned |
| S1-T07 | Google sign in | M | feature | High-risk | [`docs/issues/stage-1/S1-T07-google-sign-in.md`](stage-1/S1-T07-google-sign-in.md) | S1-T06 | OQ-38, OQ-07 | — | Unassigned |
| S1-T08 | Passkeys | M | feature | High-risk | [`docs/issues/stage-1/S1-T08-passkeys.md`](stage-1/S1-T08-passkeys.md) | S1-T06 | OQ-38 | — | Unassigned |
| S1-T09 | Magic link sign in | M | feature | High-risk | [`docs/issues/stage-1/S1-T09-magic-link-sign-in.md`](stage-1/S1-T09-magic-link-sign-in.md) | S1-T06, S1-T19 | OQ-05b, OQ-38, OQ-42 | — | Unassigned |
| S1-T10 | Authentication event log | M | feature | High-risk | [`docs/issues/stage-1/S1-T10-authentication-event-log.md`](stage-1/S1-T10-authentication-event-log.md) | S1-T06, S1-T07, S1-T08, S1-T09 | OQ-05c, OQ-20a (own log retention only) | — | Unassigned |
| S1-T11 | Business registration and pending admission | M | feature | High-risk | [`docs/issues/stage-1/S1-T11-business-registration-and-pending-admission.md`](stage-1/S1-T11-business-registration-and-pending-admission.md) | S1-T02, S1-T04, S1-T05, S1-T06, S1-T12, S1-T17, S1-T18, S1-T15 | OQ-45, OQ-39, OQ-40, OQ-47, OQ-37, OQ-44b-LOC (own fields only) | — | Unassigned |
| S1-T12 | Locale resolution | M | feature | Standard | [`docs/issues/stage-1/S1-T12-locale-resolution.md`](stage-1/S1-T12-locale-resolution.md) | S1-T01, S1-T15, S1-T04 | OQ-44b-LOC | — | Unassigned |
| S1-T13 | Admin user and role management | M | feature | High-risk | [`docs/issues/stage-1/S1-T13-admin-user-and-role-management.md`](stage-1/S1-T13-admin-user-and-role-management.md) | S1-T02, S1-T03, S1-T05, S1-T06, S1-T14 | OQ-36, OQ-45, OQ-46, OQ-50 | — | Unassigned |
| S1-T14 | Activity logging foundation | M | feature | High-risk | [`docs/issues/stage-1/S1-T14-activity-logging-foundation.md`](stage-1/S1-T14-activity-logging-foundation.md) | S1-T01, S0-T06 | OQ-45, OQ-51, OQ-20a (own log retention only) | — | Unassigned |
| S1-T15 | Persistent settings foundation | M | feature | Standard | [`docs/issues/stage-1/S1-T15-persistent-settings-foundation.md`](stage-1/S1-T15-persistent-settings-foundation.md) | S0-T03, S0-T06 | — | — | Unassigned |
| S1-T16 | Domain value types and model conventions | M | feature | Standard | [`docs/issues/stage-1/S1-T16-domain-value-types-and-model-conventions.md`](stage-1/S1-T16-domain-value-types-and-model-conventions.md) | S0-T03, S0-T06 | OQ-06 | — | Unassigned |
| S1-T17 | Business and category foundation | M | feature | High-risk | [`docs/issues/stage-1/S1-T17-business-and-category-foundation.md`](stage-1/S1-T17-business-and-category-foundation.md) | S1-T01, S1-T02, S1-T16 | OQ-08, OQ-11j, OQ-39, OQ-55a, OQ-55c, OQ-55d, OQ-55h | — | Unassigned |
| S1-T18 | Approval request schema and signup contract | M | feature | High-risk | [`docs/issues/stage-1/S1-T18-approval-request-schema-and-signup-contract.md`](stage-1/S1-T18-approval-request-schema-and-signup-contract.md) | S1-T17, S1-T16 | OQ-37, OQ-52, OQ-55a, OQ-55h | — | Unassigned |
| S1-T19 | Transactional outbox | M | feature | High-risk | [`docs/issues/stage-1/S1-T19-transactional-outbox.md`](stage-1/S1-T19-transactional-outbox.md) | S0-T03, S0-T04, S0-T06 | OQ-43, OQ-11h, OQ-55a, OQ-55c, OQ-55h | — | Unassigned |

### Stage 2 ([plan](../plans/stage-2-catalog.md))

| ID | Title | Class | Type | Risk | Canonical path | Prerequisites | Readiness blockers | Not readiness blockers | Repository issue |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| S2-T01 | Money schedules and geospatial queries | M | feature | Standard | [`docs/issues/stage-2/S2-T01-money-schedules-and-geospatial-queries.md`](stage-2/S2-T01-money-schedules-and-geospatial-queries.md) | S1-T16 | OQ-55b | — | Unassigned |
| S2-T02 | Translatable markdown and map fields | M | feature | Standard | [`docs/issues/stage-2/S2-T02-translatable-markdown-and-map-fields.md`](stage-2/S2-T02-translatable-markdown-and-map-fields.md) | S1-T16, S1-T05, S0-T05 | — | — | Unassigned |
| S2-T03 | Category taxonomies | M | feature | Standard | [`docs/issues/stage-2/S2-T03-category-taxonomies.md`](stage-2/S2-T03-category-taxonomies.md) | S1-T17, S1-T05, S2-T02 | OQ-11j, OQ-40, OQ-55a, OQ-55c, OQ-55h | — | Unassigned |
| S2-T04 | Tag dictionary | M | feature | Standard | [`docs/issues/stage-2/S2-T04-tag-dictionary.md`](stage-2/S2-T04-tag-dictionary.md) | S1-T05, S1-T16, S2-T02 | OQ-63 | — | Unassigned |
| S2-T05 | Accessibility feature catalog | M | feature | Standard | [`docs/issues/stage-2/S2-T05-accessibility-feature-catalog.md`](stage-2/S2-T05-accessibility-feature-catalog.md) | S1-T05, S1-T17, S2-T02 | OQ-40, OQ-55a, OQ-55c, OQ-55h | — | Unassigned |
| S2-T06 | Catalog content foundation | M | feature | High-risk | [`docs/issues/stage-2/S2-T06-catalog-content-foundation.md`](stage-2/S2-T06-catalog-content-foundation.md) | S1-T05, S1-T16, S1-T17, S2-T01, S2-T02 | OQ-11a, OQ-56, OQ-55a | — | Unassigned |
| S2-T07 | Business profiles | M | feature | High-risk | [`docs/issues/stage-2/S2-T07-business-profiles.md`](stage-2/S2-T07-business-profiles.md) | S1-T05, S1-T11, S1-T17, S2-T02, S2-T03, S2-T05 | OQ-08, OQ-47 | — | Unassigned |
| S2-T08 | Places | M | feature | High-risk | [`docs/issues/stage-2/S2-T08-places.md`](stage-2/S2-T08-places.md) | S2-T03, S2-T04, S2-T05, S2-T06, S2-T07 | OQ-11a, OQ-40, OQ-55a, OQ-55d, OQ-55h | — | Unassigned |
| S2-T09 | Experiences | M | feature | High-risk | [`docs/issues/stage-2/S2-T09-experiences.md`](stage-2/S2-T09-experiences.md) | S2-T03, S2-T04, S2-T05, S2-T06, S2-T08 | OQ-11a, OQ-11b, OQ-40, OQ-55a, OQ-55b, OQ-55c, OQ-55d, OQ-55h | — | Unassigned |
| S2-T10 | Events and occurrences | M | feature | High-risk | [`docs/issues/stage-2/S2-T10-events-and-occurrences.md`](stage-2/S2-T10-events-and-occurrences.md) | S2-T01, S2-T03, S2-T04, S2-T05, S2-T06, S2-T08 | OQ-11a, OQ-12, OQ-40, OQ-55a, OQ-55b, OQ-55d, OQ-55h | — | Unassigned |
| S2-T11 | Offers | M | feature | High-risk | [`docs/issues/stage-2/S2-T11-offers.md`](stage-2/S2-T11-offers.md) | S2-T01, S2-T03, S2-T04, S2-T06, S2-T08, S2-T09, S2-T10 | OQ-11a, OQ-11c, OQ-40, OQ-55a, OQ-55b, OQ-55e, OQ-55h | — | Unassigned |

### Stage 3 ([plan](../plans/stage-3-moderation-and-media.md))

| ID | Title | Class | Type | Risk | Canonical path | Prerequisites | Readiness blockers | Not readiness blockers | Repository issue |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| S3-T02 | Field auditing and log surfaces | M | feature | High-risk | [`docs/issues/stage-3/S3-T02-field-auditing-and-log-surfaces.md`](stage-3/S3-T02-field-auditing-and-log-surfaces.md) | S1-T05, S1-T14, S2-T06, S2-T07 | OQ-20a (own log retention only) | — | Unassigned |
| S3-T03 | Approval request lifecycle | M | feature | High-risk | [`docs/issues/stage-3/S3-T03-approval-request-lifecycle.md`](stage-3/S3-T03-approval-request-lifecycle.md) | S1-T14, S1-T15, S1-T18, S2-T06, S1-T19 | OQ-09, OQ-52, OQ-56 (consumes the S2-T06 decision), OQ-44b-MOD, OQ-61, OQ-62 | — | Unassigned |
| S3-T04 | Business signup approval and suspension | M | feature | High-risk | [`docs/issues/stage-3/S3-T04-business-signup-approval-and-suspension.md`](stage-3/S3-T04-business-signup-approval-and-suspension.md) | S1-T06, S2-T07, S1-T19, S3-T02, S3-T03, S3-T07, S3-T09, S3-T10, S3-T11 | OQ-45, OQ-46, OQ-08, OQ-47, OQ-21, OQ-25b, OQ-37, OQ-43, OQ-59 | — | Unassigned |
| S3-T05 | Content submission and first publication | M | feature | High-risk | [`docs/issues/stage-3/S3-T05-content-submission-and-first-publication.md`](stage-3/S3-T05-content-submission-and-first-publication.md) | S2-T08, S2-T09, S2-T10, S2-T11, S1-T19, S3-T02, S3-T03, S3-T04, S3-T07, S3-T08, S3-T09, S3-T10, S3-T11 | OQ-09, OQ-14b, OQ-17, OQ-43, OQ-52, OQ-56 (consumes the S2-T06 decision), OQ-59 | — | Unassigned |
| S3-T06 | Published content updates and instant edits | M | feature | High-risk | [`docs/issues/stage-3/S3-T06-published-content-updates-and-instant-edits.md`](stage-3/S3-T06-published-content-updates-and-instant-edits.md) | S3-T05, S3-T11 | OQ-11a, OQ-14b, OQ-43, OQ-52, OQ-56 (consumes the S2-T06 decision) | — | Unassigned |
| S3-T07 | Published catalog eligibility | M | feature | High-risk | [`docs/issues/stage-3/S3-T07-published-catalog-eligibility.md`](stage-3/S3-T07-published-catalog-eligibility.md) | S1-T17, S2-T07, S2-T08, S2-T09, S2-T10, S2-T11 | OQ-08, OQ-11a, OQ-17, OQ-25b | — | Unassigned |
| S3-T08 | Media library and image processing | M | feature | High-risk | [`docs/issues/stage-3/S3-T08-media-library-and-image-processing.md`](stage-3/S3-T08-media-library-and-image-processing.md) | S0-T04, S1-T15, S1-T17, S1-T18, S2-T07, S2-T08, S2-T09, S2-T10, S2-T11 | OQ-13 (storage and moderation only; not the S6-T12 outcome), OQ-44b-MED, OQ-55a | — | Unassigned |
| S3-T09 | Storage staging promotion and CDN purge | M | feature | High-risk | [`docs/issues/stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md`](stage-3/S3-T09-storage-staging-promotion-and-cdn-purge.md) | S1-T19, S3-T08 | OQ-14a, OQ-14b, OQ-52 | — | Unassigned |
| S3-T10 | Staged relations in approvals | M | feature | High-risk | [`docs/issues/stage-3/S3-T10-staged-relations-in-approvals.md`](stage-3/S3-T10-staged-relations-in-approvals.md) | S2-T04, S2-T05, S3-T03, S3-T09 | OQ-52 | — | Unassigned |
| S3-T11 | Moderation review interfaces | M | feature | High-risk | [`docs/issues/stage-3/S3-T11-moderation-review-interfaces.md`](stage-3/S3-T11-moderation-review-interfaces.md) | S1-T05, S3-T03, S3-T10 | — | — | Unassigned |
| S3-T12 | Internal admin notes | M | feature | High-risk | [`docs/issues/stage-3/S3-T12-internal-admin-notes.md`](stage-3/S3-T12-internal-admin-notes.md) | S1-T05, S2-T07, S2-T08, S2-T09, S2-T10, S2-T11, S3-T02 | OQ-43 | — | Unassigned |
| S3-T13 | Unpublish archive restore and slug redirects | M | feature | High-risk | [`docs/issues/stage-3/S3-T13-unpublish-archive-restore-and-slug-redirects.md`](stage-3/S3-T13-unpublish-archive-restore-and-slug-redirects.md) | S3-T05, S3-T06, S3-T09, S3-T11 | OQ-10, OQ-14b, OQ-25b, OQ-43, OQ-56 (consumes the S2-T06 decision), OQ-20b, OQ-61 | — | Unassigned |

### Stage 4 ([plan](../plans/stage-4-travel-and-privacy.md))

| ID | Title | Class | Type | Risk | Canonical path | Prerequisites | Readiness blockers | Not readiness blockers | Repository issue |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| S4-T01 | Visitor identity and owner context | M | feature | High-risk | [`docs/issues/stage-4/S4-T01-visitor-identity-and-owner-context.md`](stage-4/S4-T01-visitor-identity-and-owner-context.md) | S0-T04, S0-T06, S1-T01, S1-T15 | OQ-50, OQ-44b-PRV (own fields only), OQ-55a, OQ-55h | — | Unassigned |
| S4-T02 | Trips days and items | M | feature | High-risk | [`docs/issues/stage-4/S4-T02-trips-days-and-items.md`](stage-4/S4-T02-trips-days-and-items.md) | S1-T05, S1-T12, S2-T08, S2-T09, S2-T10, S2-T11, S3-T07, S4-T01 | OQ-50, OQ-54, OQ-55a, OQ-55b, OQ-55c, OQ-55g, OQ-55h | — | Unassigned |
| S4-T03 | Saved items | M | feature | High-risk | [`docs/issues/stage-4/S4-T03-saved-items.md`](stage-4/S4-T03-saved-items.md) | S1-T05, S2-T07, S2-T08, S2-T09, S2-T10, S2-T11, S3-T07, S4-T01 | OQ-50, OQ-55a, OQ-55h | — | Unassigned |
| S4-T04 | Trip sharing | M | feature | High-risk | [`docs/issues/stage-4/S4-T04-trip-sharing.md`](stage-4/S4-T04-trip-sharing.md) | S3-T07, S4-T02, S1-T15 | OQ-44b-PRV (own fields only) | — | Unassigned |
| S4-T05 | Conversations storage | M | feature | High-risk | [`docs/issues/stage-4/S4-T05-conversations-storage.md`](stage-4/S4-T05-conversations-storage.md) | S1-T05, S4-T01, S4-T02, S1-T15 | OQ-50, OQ-54, OQ-57, OQ-44b-PRV (own fields only), OQ-55a, OQ-55c, OQ-55h | — | Unassigned |
| S4-T06 | Consent ledger | M | feature | High-risk | [`docs/issues/stage-4/S4-T06-consent-ledger.md`](stage-4/S4-T06-consent-ledger.md) | S1-T01, S4-T01, S1-T15 | OQ-44b-PRV (own fields only), OQ-55f, OQ-55h | — | Unassigned |
| S4-T07 | Traveler profiles and sensitive preferences | M | feature | High-risk | [`docs/issues/stage-4/S4-T07-traveler-profiles-and-sensitive-preferences.md`](stage-4/S4-T07-traveler-profiles-and-sensitive-preferences.md) | S1-T05, S2-T04, S2-T05, S3-T08, S3-T09, S4-T06 | OQ-13 (storage and moderation only; not the S6-T12 outcome), OQ-11e, OQ-11f, OQ-19, OQ-55b, OQ-55c, OQ-55h | — | Unassigned |
| S4-T08 | Anonymous need statistics | M | feature | High-risk | [`docs/issues/stage-4/S4-T08-anonymous-need-statistics.md`](stage-4/S4-T08-anonymous-need-statistics.md) | S2-T05, S4-T06, S4-T07 | OQ-23, OQ-55h | — | Unassigned |
| S4-T09 | Guest data claim | M | feature | High-risk | [`docs/issues/stage-4/S4-T09-guest-data-claim.md`](stage-4/S4-T09-guest-data-claim.md) | S4-T01, S4-T02, S4-T03, S4-T04, S4-T05, S4-T06, S4-T10, S1-T06, S1-T07, S1-T08, S1-T09 | OQ-22, OQ-24, OQ-24b | — | Unassigned |
| S4-T10 | Privacy requests and export | M | feature | High-risk | [`docs/issues/stage-4/S4-T10-privacy-requests-and-export.md`](stage-4/S4-T10-privacy-requests-and-export.md) | S1-T05, S3-T09, S4-T01, S4-T02, S4-T03, S4-T05, S4-T06, S4-T07, S1-T15 | OQ-11k, OQ-20c, OQ-22, OQ-58, OQ-57, OQ-44b-PRV (own fields only), OQ-55a, OQ-55h | — | Unassigned |
| S4-T11 | Account deletion and erasure | M | feature | High-risk | [`docs/issues/stage-4/S4-T11-account-deletion-and-erasure.md`](stage-4/S4-T11-account-deletion-and-erasure.md) | S1-T06, S1-T14, S3-T02, S3-T09, S4-T04, S4-T07, S4-T09, S4-T10 | OQ-46, OQ-51, OQ-21, OQ-20d, OQ-41 | — | Unassigned |
| S4-T12 | Retention policy and purge jobs | M | feature | High-risk | [`docs/issues/stage-4/S4-T12-retention-policy-and-purge-jobs.md`](stage-4/S4-T12-retention-policy-and-purge-jobs.md) | S1-T15, S3-T13, S4-T01, S4-T05, S4-T11 | OQ-20b, OQ-41 | — | Unassigned |

### Stage 5 ([plan](../plans/stage-5-ai-readiness.md))

| ID | Title | Class | Type | Risk | Canonical path | Prerequisites | Readiness blockers | Not readiness blockers | Repository issue |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| S5-T01 | Widgets and widget associations | M | feature | High-risk | [`docs/issues/stage-5/S5-T01-widgets-and-widget-associations.md`](stage-5/S5-T01-widgets-and-widget-associations.md) | S1-T05, S3-T08, S4-T01, S4-T02, S4-T05, S4-T09, S3-T09, S4-T10, S4-T11 | OQ-54, OQ-49, OQ-55a, OQ-55c, OQ-55h | — | Unassigned |
| S5-T02 | AI provider configuration | M | feature | High-risk | [`docs/issues/stage-5/S5-T02-ai-provider-configuration.md`](stage-5/S5-T02-ai-provider-configuration.md) | S0-T02, S1-T15 | OQ-33, OQ-57, OQ-44b-AI | — | Unassigned |
| S5-T03 | Published catalog AI projection | M | feature | High-risk | [`docs/issues/stage-5/S5-T03-published-catalog-ai-projection.md`](stage-5/S5-T03-published-catalog-ai-projection.md) | S2-T03, S2-T04, S2-T05, S3-T07, S3-T12 | OQ-43 | — | Unassigned |
| S5-T04 | Full text search | M | feature | High-risk | [`docs/issues/stage-5/S5-T04-full-text-search.md`](stage-5/S5-T04-full-text-search.md) | S3-T07, S5-T03 | OQ-16 | — | Unassigned |
| S5-T05 | Dual provider embeddings | M | feature | High-risk | [`docs/issues/stage-5/S5-T05-dual-provider-embeddings.md`](stage-5/S5-T05-dual-provider-embeddings.md) | S0-T03, S1-T19, S5-T02, S5-T03, S3-T05, S3-T06, S3-T13 | OQ-54, OQ-43, OQ-15, OQ-33, OQ-57, OQ-55c, OQ-55h | — | Unassigned |
| S5-T06 | Hybrid retrieval and provider switching | M | feature | High-risk | [`docs/issues/stage-5/S5-T06-hybrid-retrieval-and-provider-switching.md`](stage-5/S5-T06-hybrid-retrieval-and-provider-switching.md) | S3-T07, S5-T04, S5-T05 | — | — | Unassigned |
| S5-T07 | Question analytics | M | feature | High-risk | [`docs/issues/stage-5/S5-T07-question-analytics.md`](stage-5/S5-T07-question-analytics.md) | S5-T01, S5-T02 | OQ-54, OQ-11g, OQ-60, OQ-55h | — | Unassigned |
| S5-T08 | Admin MCP server | M | feature | High-risk | [`docs/issues/stage-5/S5-T08-admin-mcp-server.md`](stage-5/S5-T08-admin-mcp-server.md) | S1-T03, S1-T14, S2-T03, S2-T04, S2-T05, S2-T08, S2-T09, S2-T10, S2-T11, S3-T03 | OQ-18 | — | Unassigned |

### Stage 6 ([plan](../plans/stage-6-operations-and-pwa.md))

| ID | Title | Class | Type | Risk | Canonical path | Prerequisites | Readiness blockers | Not readiness blockers | Repository issue |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| S6-T01 | Settings cluster | M | feature | High-risk | [`docs/issues/stage-6/S6-T01-settings-cluster.md`](stage-6/S6-T01-settings-cluster.md) | S1-T05, S1-T12, S1-T14, S1-T15, S3-T03, S3-T08, S4-T12, S5-T02, S6-T10 | OQ-57, OQ-44a, OQ-44b-GEN | — | Unassigned |
| S6-T02 | Caching and invalidation | M | feature | High-risk | [`docs/issues/stage-6/S6-T02-caching-and-invalidation.md`](stage-6/S6-T02-caching-and-invalidation.md) | S0-T04, S1-T19, S3-T07, S4-T04 | OQ-25b, OQ-43 | OQ-25 (C, acceptance only) | Unassigned |
| S6-T03 | Queue workers and job monitoring | M | feature | High-risk | [`docs/issues/stage-6/S6-T03-queue-workers-and-job-monitoring.md`](stage-6/S6-T03-queue-workers-and-job-monitoring.md) | S0-T04, S1-T05 | OQ-27, OQ-31 | — | Unassigned |
| S6-T04 | Scheduler and outbox operations | M | feature | High-risk | [`docs/issues/stage-6/S6-T04-scheduler-and-outbox-operations.md`](stage-6/S6-T04-scheduler-and-outbox-operations.md) | S1-T19, S3-T09, S4-T08, S4-T12, S5-T05, S6-T03, S6-T07, S6-T08, S6-T09 | OQ-43, OQ-23 | — | Unassigned |
| S6-T05 | Outgoing webhooks | M | feature | High-risk | [`docs/issues/stage-6/S6-T05-outgoing-webhooks.md`](stage-6/S6-T05-outgoing-webhooks.md) | S1-T05, S1-T19, S6-T03 | OQ-30, OQ-43 | — | Unassigned |
| S6-T06 | Notifications and mail log | M | feature | High-risk | [`docs/issues/stage-6/S6-T06-notifications-and-mail-log.md`](stage-6/S6-T06-notifications-and-mail-log.md) | S1-T12, S1-T19, S6-T03 | OQ-05a, OQ-43, OQ-20a (own log retention only), OQ-42 | — | Unassigned |
| S6-T07 | Backups and restore | M | feature | High-risk | [`docs/issues/stage-6/S6-T07-backups-and-restore.md`](stage-6/S6-T07-backups-and-restore.md) | S3-T09, S4-T11, S6-T03 | OQ-20a (backup retention only), OQ-41, OQ-57 | — | Unassigned |
| S6-T08 | Health checks and environment indicator | M | feature | Standard | [`docs/issues/stage-6/S6-T08-health-checks-and-environment-indicator.md`](stage-6/S6-T08-health-checks-and-environment-indicator.md) | S0-T03, S0-T04, S1-T05, S6-T03 | OQ-05e | — | Unassigned |
| S6-T09 | GeoIP city detection | M | feature | High-risk | [`docs/issues/stage-6/S6-T09-geoip-city-detection.md`](stage-6/S6-T09-geoip-city-detection.md) | S0-T02 | OQ-26 | — | Unassigned |
| S6-T10 | Consent gated analytics | M | feature | High-risk | [`docs/issues/stage-6/S6-T10-consent-gated-analytics.md`](stage-6/S6-T10-consent-gated-analytics.md) | S1-T15, S4-T06 | OQ-35, OQ-38, OQ-44b-ANA | — | Unassigned |
| S6-T11 | Watchdog security review | CE | investigation | High-risk | [`docs/issues/stage-6/S6-T11-watchdog-security-review.md`](stage-6/S6-T11-watchdog-security-review.md) | S1-T05 | OQ-29 | — | Unassigned |
| S6-T12 | Facehash avatar review | CE | investigation | Standard | [`docs/issues/stage-6/S6-T12-facehash-avatar-review.md`](stage-6/S6-T12-facehash-avatar-review.md) | S1-T01 | OQ-29 | — | Unassigned |
| S6-T13 | Administrative impersonation decision | CE | investigation | High-risk | [`docs/issues/stage-6/S6-T13-administrative-impersonation-decision.md`](stage-6/S6-T13-administrative-impersonation-decision.md) | S1-T13 | — | OQ-05d (evaluation outcome) | Unassigned |
| S6-T14 | PWA shell and trip list | M | feature | High-risk | [`docs/issues/stage-6/S6-T14-pwa-shell-and-trip-list.md`](stage-6/S6-T14-pwa-shell-and-trip-list.md) | S1-T12, S4-T01, S4-T02 | OQ-05f | — | Unassigned |
| S6-T15 | Offline trip caching and purge | M | feature | High-risk | [`docs/issues/stage-6/S6-T15-offline-trip-caching-and-purge.md`](stage-6/S6-T15-offline-trip-caching-and-purge.md) | S4-T04, S4-T09, S4-T11, S6-T14 | OQ-48 | — | Unassigned |
| S6-T16 | Deployment and recovery rehearsal | M | chore | High-risk | [`docs/issues/stage-6/S6-T16-deployment-and-recovery-rehearsal.md`](stage-6/S6-T16-deployment-and-recovery-rehearsal.md) | S6-T01, S6-T02, S6-T03, S6-T04, S6-T05, S6-T06, S6-T07, S6-T08, S6-T09, S6-T10, S6-T14, S6-T15 | OQ-27, OQ-41 | — | Unassigned |
| S6-T17 | Administrative impersonation | CI | feature | High-risk | [`docs/issues/stage-6/S6-T17-administrative-impersonation.md`](stage-6/S6-T17-administrative-impersonation.md) | S1-T13, S1-T14, S6-T13 | OQ-05d | — | Unassigned |
| S6-T18 | Watchdog read only installation | CI | feature | High-risk | [`docs/issues/stage-6/S6-T18-watchdog-read-only-installation.md`](stage-6/S6-T18-watchdog-read-only-installation.md) | S1-T05, S6-T11 | — | — | Unassigned |
| S6-T19 | Generated avatars | CI | feature | Standard | [`docs/issues/stage-6/S6-T19-generated-avatars.md`](stage-6/S6-T19-generated-avatars.md) | S4-T07, S6-T12 | OQ-13 (generated-avatar precedence, from the S6-T12 outcome) | — | Unassigned |

### Stage 7 ([plan](../plans/stage-7-release.md))

| ID | Title | Class | Type | Risk | Canonical path | Prerequisites | Readiness blockers | Not readiness blockers | Repository issue |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| S7-T01 | Authorization isolation verification | M | chore | High-risk | [`docs/issues/stage-7/S7-T01-authorization-isolation-verification.md`](stage-7/S7-T01-authorization-isolation-verification.md) | S1-T05, S1-T13, S3-T11, S4-T02, S4-T09, S5-T08, S6-T16 | OQ-25b (consumes; release verification) | — | Unassigned |
| S7-T02 | Privacy and data exposure verification | M | chore | High-risk | [`docs/issues/stage-7/S7-T02-privacy-and-data-exposure-verification.md`](stage-7/S7-T02-privacy-and-data-exposure-verification.md) | S4-T11, S4-T12, S5-T05, S6-T07, S6-T10, S6-T15, S6-T16 | OQ-25b (consumes; release verification), OQ-34 | — | Unassigned |
| S7-T03 | Accessibility conformance review | M | chore | Standard | [`docs/issues/stage-7/S7-T03-accessibility-conformance-review.md`](stage-7/S7-T03-accessibility-conformance-review.md) | S6-T14, S6-T16 | — | — | Unassigned |
| S7-T04 | Dependency and production security review | M | chore | High-risk | [`docs/issues/stage-7/S7-T04-dependency-and-production-security-review.md`](stage-7/S7-T04-dependency-and-production-security-review.md) | S6-T16, S1-T06, S1-T08 | OQ-28, OQ-25b (consumes; release verification) | — | Unassigned |
| S7-T05 | Release bootstrap and runbook finalization | M | chore | High-risk | [`docs/issues/stage-7/S7-T05-release-bootstrap-and-runbook-finalization.md`](stage-7/S7-T05-release-bootstrap-and-runbook-finalization.md) | S7-T01, S7-T02, S7-T03, S7-T04 | OQ-27, OQ-40 | — | Unassigned |
<!-- issue-index:end -->

## 4. Verification ownership

Deferred verification (VER) is owned as recorded in the [register](../decisions/open-questions-and-risks.md#5-deferred-verification-register). None has run. Each specification separates automated verification (PHP 8.3, SQLite in-memory, in-process drivers) from the operator's manual PostgreSQL and Redis checks after cherry-picking ([testing-and-quality-gates.md §5](../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)).

## 5. Related documents

[plans/README.md](../plans/README.md) · [issue-driven-development.md](../development/issue-driven-development.md) · [testing-and-quality-gates.md](../development/testing-and-quality-gates.md)
