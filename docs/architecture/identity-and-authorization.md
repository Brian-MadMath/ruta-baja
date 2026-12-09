# Identity and Authorization

> **Status: approved planned architecture.** Nothing in this document is implemented. No authentication package has been resolved or installed; Shield multi-panel behaviour (VER-05), Shield shortcut restrictions (VER-17) and Redis session revocation (VER-16) are unverified.

## 1. Purpose and scope

Owns the contracts for identity (one `users` table), user types, roles and permissions, panel admission, super-admin authority, per-panel authentication methods, abuse protection, sessions, recent-authentication, authentication event logging, admin bootstrap, and the integration points of business registration and guest claims with authentication.

Column definitions: [data-model.md](data-model.md#users). Panel/resource conventions: [filament-panels-and-resources.md](filament-panels-and-resources.md). Business admission review: [moderation-and-publication.md](moderation-and-publication.md#business-admission-lifecycle).

## 2. Authority and implementation status

| Contract | Source | Status |
| --- | --- | --- |
| One identity table, user type, Shield and policies, CLI super admin, same-domain panels | [SPEC][spec] §4 L107, §5 L113–136; AG 1–4 | Planned S1-T01, S1-T02, S1-T03, S1-T04 |
| Boolean super admin, base role sync, businesses table | AG 5–8 | Planned S1-T02, S1-T03, S1-T17 |
| Approval registration | AG 9–12 | Planned S1-T11 (+ S1-T18) |
| Panel auth rules | AG 24–27 | Planned S1-T06…S1-T10 |
| Activity logging before first security-sensitive use | P-D17 (amendment) | Planned S1-T14 |
| Production admin hardening enforced at release | A-07 (amendment) | Planned S7-T04/S7-T05; decision OQ-28 |

## 3. Components

| Component | Role | Issue |
| --- | --- | --- |
| `users` table and `User` model | Single identity | S1-T01 |
| `users.type` (`admin`/`business`/`user`) | Panel admission | S1-T01, S1-T04 |
| Spatie Permission + Filament Shield | Roles, permissions, policy generation | S1-T02 |
| `is_super_admin` + `Gate::before` | Super-admin authority | S1-T03 |
| `app:super-admin {email} [--revoke]` | Audited privileged CLI | S1-T03 |
| `AdminPanelProvider`, `BusinessPanelProvider`, `AccountPanelProvider` | Panel admission and auth surfaces | S1-T04 |
| `BusinessContext`, `OwnerContext`, `PanelContext` | Ownership resolution and presentation context | S1-T04/S1-T05; S4-T01 |
| Core auth (password, reset, verification, Turnstile, rate limits, disposable-email blocking, honeypot, CSRF, session rotation) | Authentication foundation | S1-T06 |
| Google sign-in (dutchcodingcompany/filament-socialite, status T) | OAuth | S1-T07 |
| Passkeys (marcelweidum/filament-passkeys, status T) | WebAuthn | S1-T08 |
| Magic link (package OQ-05b; SPEC status T/H "until exact packages are chosen") | Passwordless | S1-T09 |
| Auth event log (package OQ-05c; SPEC status T/H) | Authentication event logging across all methods | S1-T10 |
| Activity log (spatie/laravel-activitylog) | Security and business events | S1-T14 |
| Admin user and role management | Admin surfaces | S1-T13 |

## 4. Technical contracts

### 4.1 One identity model

**Contract** ([SPEC][spec] L107, L40): admins, business logins and travelers are rows in one `users` table, distinguished by `type`. No legal name is required. There is no business staff system and no native Filament tenancy: one business login owns exactly one business (`businesses.user_id` unique).

### 4.2 Roles and permissions

**Contract** ([SPEC][spec] L124):

1. `users.type` decides panel admission.
2. The base Shield role (`admin`, `business`, `user`) is synchronized from `type` **in the same transaction** that sets or changes `type`.
3. Extra roles are additive within the user's own panel and never lift a business or traveler into admin rights.
4. Permission keys are stable per model across panels; no conflicting generated policies (VER-05).
5. Shield's super-admin and panel-user shortcuts are **disabled** (VER-17).
6. One policy per model, plus custom permissions for approval, publication, exports, backup download and other high-risk actions.
7. Sensitive system actions recheck recent authentication (window OQ-36).
8. Hard privacy boundaries live in services, where a Gate hook cannot bypass them.
9. Permission cache (Redis) resets after role changes (L295).

**Role-drift prevention:** a user's effective panel is derived from `type`, never from roles. A role assigned to a user whose `type` does not match the role's panel grants nothing. Type or role drift must not grant panel access (L397).

### 4.3 Panel admission

| Panel | Path | Admission ([SPEC][spec] L117) |
| --- | --- | --- |
| Admin | `/admin` | `type=admin`, active (`disabled_at` null), email verified. Registration disabled. |
| Business | `/business` | `type=business`, active, verified. **Pending status restricts screens**: only application, profile and submission screens. |
| Account | `/account` | `type=user`, active, verified. |

Admission is enforced by the panel provider (`canAccessPanel` or equivalent) and middleware, and rechecked on direct routes and Livewire requests. Cross-panel isolation is a required test (L387, L397).

### 4.4 Super-admin authority

**Contract** ([SPEC][spec] L126):

- `users.is_super_admin` (boolean, default false) is the **only** source of truth. There is **no** `super_admin` Shield role.
- `Gate::before` grants policy permissions only to **active, admin-type** super admins.
- Panel admission, protected fields and non-bypassable invariants are separate from `Gate::before` and are not bypassed by it.
- Grant/revoke only via `app:super-admin {email} [--revoke]` or audited database maintenance. The CLI command writes an activity-log entry (P-D17; S1-T03 depends on S1-T14).
- The column is display-only in UI, guarded against mass assignment, never writable through UI, API or MCP, and never exposed to MCP (L126, L308, L397).
- Even a super-admin MCP token cannot bypass the MCP tool allowlist (L308).

Non-bypassable invariants (examples): traveler data exposure rules, `PublishedCatalog` eligibility, MCP allowlist, no self-review of own submission, encrypted-field restrictions.

### 4.5 Authentication method matrix

| Method | Admin | Business | Traveler |
| --- | --- | --- | --- |
| Password | yes | yes | optional |
| Passkey | yes | yes | yes |
| Google | yes — verified whitelisted domain, **existing account only** | yes | yes |
| Magic link | **no** | yes | yes |
| Registration | **disabled** | yes — creates a pending business | yes |

Source: [SPEC][spec] L130–132. Admin Google-domain whitelist and its configuration: **OQ-07** (no domain is approved).

Method contracts ([SPEC][spec] L111, L134):

- **Google:** OAuth callbacks verify `state` and the provider subject. Social identity is unique on (provider, provider_subject) and never links by unverified email. No long-lived provider tokens are stored.
- **Passkeys:** store public keys only.
- **Magic link:** tokens are hashed, short-lived, single-use and purpose-bound. Package OQ-05b. Delivery semantics and whether mail goes through the outbox: OQ-42. Magic-link URLs and tokens are never persisted in `outbox_events.safe_payload` (A-01).
- **Password:** hashed; password reset via `password_reset_tokens`. Reset secrets never enter the outbox payload.
- **Email verification:** required before panel admission.

### 4.6 Abuse protection and session security

**Contract** ([SPEC][spec] L134, L136):

- Turnstile (l3aro/filament-turnstile, status T) on login and registration.
- Rate limits on authentication endpoints.
- Disposable-email blocking at registration and honeypot protection, both from wallacemartinss/filament-security ([SPEC][spec] L371, status T, "no IP persistence"; privacy verification OQ-32).
- CSRF on all forms; session rotation on login and privilege change.
- Sessions live in Redis.
- **Sessions are revoked on role, type or status change.** Mechanism with Redis sessions: **OQ-46**, verification VER-16.
- **Fail-closed authorization, independent of OQ-46.** Session invalidation is not the only safeguard. A session that survives a delayed or failed invalidation must not authorize anything the user's current `type`, active status, verification, roles and permissions would deny: panel admission is rechecked on direct routes and Livewire requests ([§4.3](#43-panel-admission)), type and role isolation hold ([§4.2](#42-roles-and-permissions)), and the permission cache resets after role changes. No delay in invalidation may grant stale elevated access. OQ-46 selects the mechanism only.
- Registration input can never assign roles.

### 4.7 Recent authentication

Sensitive system actions (e.g. backup download, role changes, exports, super-admin-adjacent operations) recheck recent authentication ([SPEC][spec] L124). Verification window: **OQ-36**.

### 4.8 Authentication event logging

Auth logs are configured not to store IP address or user agent ([SPEC][spec] L111). Package OQ-05c. Admin read surface: Admin / System "auth log" ([SPEC][spec] L92).

Sequencing:

- **S1-T10 completes authentication event logging across all authentication methods** (password, passkey, Google, magic link) for all three panels.
- Earlier authentication issues (S1-T06…S1-T09) do not depend on an unimplemented logging package, and none of them introduces a competing temporary authentication-log implementation.
- The complete Stage 1 authentication system must satisfy the logging requirement (all methods covered, no IP or user agent) before deployment acceptance.

### 4.9 Activity logging foundation (amendment)

**Amendment P-D17:** activity logging (S1-T14) is established before the first security-sensitive operation that requires it — super-admin grant/revoke (S1-T03) and admin user/role management (S1-T13). Field auditing and administrative log interfaces follow in S3-T02. Activity entries record explicit business events only. Event catalog: **OQ-45**. Whether business registration emits an activity event is conditional on OQ-45 (S1-T11 → S1-T14 conditional edge).

### 4.10 Default admin bootstrap

**Contract** ([SPEC][spec] L135): a default admin is seeded from `ADMIN_EMAIL` / `ADMIN_PASSWORD`. Production install fails if either is missing. Super admin is granted separately (CLI). Release bootstrap: S7-T05.

### 4.11 Production admin hardening

**Contract** ([SPEC][spec] L133): no mandatory MFA in this baseline; passkey-only admins should be considered before production.

**Amendment A-07:** the production requirement is **OQ-28**, decided by the operator. The release issues must ensure the decided hardening is actually **implemented and verified**; a decision record alone does not establish enforcement. Graph: S7-T04 depends on S1-T06 and S1-T08 so that enforcement of the decided method set is verified at release.

## 5. Business registration vs admission vs publication

Three distinct concerns, never merged:

| Concern | What it is | Owner |
| --- | --- | --- |
| **Registration** | Creating a `type=business` user and its single `businesses` row in `pending` status, via `RegisterBusiness` | S1-T11 |
| **Admission** | The `approval_requests` row of kind `business_signup` and the `businesses.status` transition pending → approved/rejected, approved ↔ suspended | S1-T18 (schema), S3-T04 (review) |
| **Profile publication** | `businesses.publication_state` and public eligibility of the profile | S2-T07, S3-T04/S3-T05; OQ-08 |

Registration contract:

- Actor: anonymous visitor completing the business registration form.
- Preconditions: Turnstile passed, rate limit not exceeded, email not disposable, email not already registered.
- Writes (one transaction): `users` (type `business`, base role synced), `businesses` (status `pending`), and — depending on **OQ-37** — possibly the `business_signup` approval request. Activity entry if required by OQ-45.
- Never assigns roles from input; never trusts a posted `business_id`.
- Required fields and business address fields: **OQ-39**. A `business_category_id` is required by the schema; at least one active business category must exist (first-consumer requirement under **OQ-40**; Stage 1 verification uses factories).
- What a pending business may edit before approval: **OQ-47**.
- After registration, email verification precedes panel admission; the pending business sees only application, profile and submission screens.
- No temporary admission table or second approval mechanism (A-02).

## 6. Ownership and authorization rules

- `BusinessContext` resolves the business from the authenticated user; never from input ([SPEC][spec] L77).
- `OwnerContext` in the Account panel is always the authenticated user; guest contexts exist only in the public PWA/guest flows ([SPEC][spec] L78).
- Admin authority does not justify exposing traveler data: admins see restricted support metadata only for trips and conversations ([SPEC][spec] L121). Field sets: **OQ-50**.
- Authorization is checked at every layer: panel admission, permission, policy, query scope, action, service invariant.

## 7. Workflows

### 7.1 Login (all panels)

Actor: unauthenticated user. Validate Turnstile and rate limit; authenticate with a panel-allowed method; reject disabled or unverified users; rotate session; record the auth event once S1-T10 provides it ([§4.8](#48-authentication-event-logging)). For **traveler** authentication and registration only, and only from S4-T09 onwards, an eligible guest session triggers the guest claim ([§7.4](#74-guest-claim-integration)). Admin and business authentication never trigger a claim.

### 7.2 Type, role or status change

Actor: authorized admin (S1-T13) or CLI. One transaction: change `type`/`disabled_at`/roles, resync base role, write activity entry. After commit: reset permission cache; revoke the user's sessions (OQ-46).

### 7.3 Super-admin grant/revoke

Actor: CLI operator. Validate target is an active admin-type user; set/clear `is_super_admin`; write activity entry in the same transaction. No UI path exists.

### 7.4 Guest-claim integration

**Amendment A-07.** When a visitor with an active guest session authenticates or registers as a **traveler** (`type=user`; any traveler method: Google, passkey, magic link, password), the authentication flow invokes `ClaimVisitorData` with the verified session token. The claim contract (verification, row locking, atomic transfer, owner XOR, deduplication, single use, idempotent retry, guest-credential invalidation) is owned by [travelers-trips-and-sharing.md](travelers-trips-and-sharing.md#guest-claims).

| Rule | Contract |
| --- | --- |
| Eligible flows | Traveler authentication and traveler registration only |
| Admin and business authentication | Never invoke a claim and never receive traveler-owned records, even when a guest session is present |
| Stage 1 | Authentication (S1-T06…S1-T09) works completely without `visitors` tables or Stage 4 claim services; no claim stub or placeholder is required |
| Stage 4 | S4-T09 introduces the claim integration into the applicable existing traveler authentication and registration flows |
| Graph | S4-T09 depends on S1-T06, S1-T07, S1-T08, S1-T09 (unchanged) |

Consent and share-token effects: OQ-24. Retry and invalidation mechanics: OQ-24b. Privacy-request ownership: OQ-22.

## 8. Failure and concurrency boundaries

- Role sync and type change are atomic; a failure leaves both unchanged.
- Session revocation and permission-cache reset run after commit; their failure must be observable and retried. A delayed or failed invalidation never grants stale elevated access: authorization fails closed on the user's current type, status, verification and roles ([§4.6](#46-abuse-protection-and-session-security)). OQ-46 selects the revocation mechanism, not this guarantee.
- OAuth callback replay is rejected by state verification.
- Magic-link reuse is rejected (single-use).

## 9. Integration dependencies

Google OAuth, Turnstile, mail transport (verification, reset, magic link), Redis (sessions, permission cache, rate limiter). Credentials (`GOOGLE_CLIENT_ID/SECRET`, `TURNSTILE_SITE_KEY/SECRET_KEY`) live in environment configuration ([SPEC][spec] L289–290). Tests use fakes; no real provider calls during PRE-003.

## 10. Security and privacy requirements

- No IP or user agent in auth logs.
- No provider tokens stored long-term.
- Password, reset and magic-link secrets never logged or placed in outbox payloads.
- Super-admin flag never writable outside the CLI/audited maintenance path.
- Admin views of travelers are limited to support metadata.

## 11. Planned verification

From [SPEC][spec] L387, L397: direct-route and cross-panel isolation; guessed IDs, relation managers, bulk actions, Livewire requests and media endpoints across businesses; type or role drift cannot grant panel access; super-admin flag not writable through UI, API or MCP. Plus: Shield keys across panels (VER-05), shortcut restrictions (VER-17), Redis session revocation (VER-16) including fail-closed behaviour when invalidation is delayed or fails, OAuth state/subject verification, magic-link single-use, authentication events recorded for every method without IP or user agent (S1-T10), honeypot and disposable-email protection without IP persistence (OQ-32), admin and business logins never triggering guest claims (S4-T09), and enforcement of the OQ-28 decision at release (S7-T04). None has run.

## 12. Applicable unresolved decisions

| ID | Topic | Affects |
| --- | --- | --- |
| OQ-05b | Magic-link package | S1-T09 |
| OQ-05c | Auth event-log package | S1-T10 |
| OQ-05d | Impersonation approach (outcome of S6-T13) | S6-T17 |
| OQ-07 | Admin Google-domain whitelist and configuration | S1-T07 |
| OQ-24b | Guest-claim retry and guest-credential invalidation mechanics (proposed) | S4-T09 |
| OQ-28 | Production admin authentication hardening | S7-T04, S7-T05 |
| OQ-32 | Abuse-protection package privacy behaviour (disposable email, honeypot; verification) | S1-T06 |
| OQ-36 | Recent-authentication window | S1-T13 and sensitive actions |
| OQ-37 | Business-signup request creation timing | S1-T11, S1-T18 |
| OQ-39 | Registration and business address fields | S1-T11 |
| OQ-40 | Initial taxonomy data / first consumer | S1-T11 |
| OQ-42 | Authentication mail delivery and outbox usage | S1-T06, S1-T09 |
| OQ-45 | Security and business activity-event catalog | S1-T03, S1-T11, S1-T13, S1-T14 |
| OQ-46 | Session revocation with Redis sessions | S1-T06, S1-T13 |
| OQ-47 | Pre-approval business-profile editing | S1-T11, S2-T07 |
| OQ-53 | Skeleton migration ownership | S1-T01, S1-T06 |

## 13. Related documents

Specifications citing this document (23): [S1-T01](../issues/stage-1/S1-T01-user-identity.md), [S1-T02](../issues/stage-1/S1-T02-roles-permissions-and-shield.md), [S1-T03](../issues/stage-1/S1-T03-super-admin-authority.md), [S1-T04](../issues/stage-1/S1-T04-panel-providers-and-admission.md), [S1-T05](../issues/stage-1/S1-T05-base-resources-and-shared-builders.md), [S1-T06](../issues/stage-1/S1-T06-core-authentication-and-abuse-protection.md), [S1-T07](../issues/stage-1/S1-T07-google-sign-in.md), [S1-T08](../issues/stage-1/S1-T08-passkeys.md), [S1-T09](../issues/stage-1/S1-T09-magic-link-sign-in.md), [S1-T10](../issues/stage-1/S1-T10-authentication-event-log.md), [S1-T11](../issues/stage-1/S1-T11-business-registration-and-pending-admission.md), [S1-T13](../issues/stage-1/S1-T13-admin-user-and-role-management.md), [S1-T14](../issues/stage-1/S1-T14-activity-logging-foundation.md), [S1-T17](../issues/stage-1/S1-T17-business-and-category-foundation.md), [S1-T18](../issues/stage-1/S1-T18-approval-request-schema-and-signup-contract.md), [S2-T07](../issues/stage-2/S2-T07-business-profiles.md), [S3-T04](../issues/stage-3/S3-T04-business-signup-approval-and-suspension.md), [S4-T09](../issues/stage-4/S4-T09-guest-data-claim.md), [S6-T13](../issues/stage-6/S6-T13-administrative-impersonation-decision.md), [S6-T17](../issues/stage-6/S6-T17-administrative-impersonation.md), [S7-T01](../issues/stage-7/S7-T01-authorization-isolation-verification.md), [S7-T04](../issues/stage-7/S7-T04-dependency-and-production-security-review.md), [S7-T05](../issues/stage-7/S7-T05-release-bootstrap-and-runbook-finalization.md). All specifications: [issue index](../issues/README.md); documentation map: [docs/README.md](../README.md).

[overview.md](overview.md) · [data-model.md](data-model.md) · [filament-panels-and-resources.md](filament-panels-and-resources.md) · [moderation-and-publication.md](moderation-and-publication.md) · [travelers-trips-and-sharing.md](travelers-trips-and-sharing.md) · [privacy-and-security.md](privacy-and-security.md) · [ai-search-and-mcp.md](ai-search-and-mcp.md)

## 14. Source references

[SPEC][spec] §1 L40; §2 L73–78; §4 L107–111; §5 L113–136; §14 L286–295; §15 L308; §18 L387, L397; §19 AG 1–4, AG 5–8, AG 9–12, AG 24–27. [SUM][sum] L25 (supporting). P-D14, P-D17, P-D21; A-02, A-07.

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
[sum]: <../Travel Assistant — Admin Architecture Summary.md>
