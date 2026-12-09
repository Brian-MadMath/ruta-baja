# Privacy and Security

> **Status: approved planned architecture.** No privacy control, encryption, retention job or export exists. These are engineering requirements intended to support GDPR principles, Mexico's LFPDPPP, ARCO rights and applicable cross-border rules. They are **not** a legal certification, and **no legal review has occurred** (OQ-34). Activity/audit-log privacy behaviour is unverified (VER-15).

## 1. Purpose and scope

Owns data classification, least-privilege boundaries, encryption, consent, sensitive preferences, logging redaction, aggregate analytics, location handling, privacy requests and export, account deletion and erasure, retention and holds, backup and deletion replay, external-provider data boundaries, secret management and key rotation.

Ownership of traveler records: [travelers-trips-and-sharing.md](travelers-trips-and-sharing.md). Columns: [data-model.md](data-model.md).

## 2. Authority and status

| Contract | Source | Planned issue |
| --- | --- | --- |
| Encrypted opt-in needs with anonymous totals; privacy lifecycle | AG 32–35; AD29, AD34, AD50; [SPEC][spec] L214–216 | S4-T06, S4-T07, S4-T08 |
| Deletion lifecycle | AG 40–43; L253 | S4-T11 |
| Settings vs secrets | AG 44–47; L279 | S1-T15, S6-T01 |
| Privacy baseline | L244–260 | S4-T10…S4-T12, S7-T02 |
| Consent ledger, claims, deletion replay, exports, provider review, business closure | **Amendment P-D26 / A-07** | S4-T06, S4-T09–S4-T11, S5-T02, S6-T07 |

## 3. Data classification

| Class | Examples | Handling |
| --- | --- | --- |
| Public catalog | Published content, public business contacts (consented) | `PublishedCatalog` only |
| Internal operational | Drafts, approvals, admin notes, logs | Admin permissions; never public |
| Personal | Email, name, owner links, trips, saved items, consents, privacy requests | Owner-only; admin support metadata only (OQ-50) |
| Sensitive (special category) | Accessibility needs, sensitive diets | Opt-in consent, encrypted, never indexed/cached/audited/embedded/exported to admins |
| Private content | Trip notes, item notes, conversation messages | Encrypted at rest |
| Secret-derived | Token hashes, password hashes | Hash only |
| Secrets | API keys, storage keys, OAuth secrets, Turnstile secret, app keys | Environment only |
| Prohibited | Raw IP, user agent, fingerprint, precise location, raw question text | Never persisted |

## 4. Technical contracts

### 4.1 Least privilege and boundaries

- Admin authority does not justify exposing traveler data ([SPEC][spec] L44).
- Traveler-owned tables are reached only through access-controlled services (L210).
- Hard privacy boundaries live in services, not in Gate hooks (L124).
- Personal data stays out of embeddings, MCP, webhooks, media metadata, caches and error reports (L258).

### 4.1a Caches

| Cache | Rule |
| --- | --- |
| Shared or server-side caches (model cache, response cache, query results) | **No personal data.** Model caching never covers users, visitors, traveler data, approvals, logs or security models; response caching never covers authenticated, session, personal, consent, share, mutation or panel routes ([SPEC][spec] L258, L295) |
| Owner-isolated offline itinerary cache on the owner's device | The **one explicitly authorized exception** (L303–305): the current owner's minimal itinerary view, partitioned by owner and purged on logout, owner switch, deletion and claim |

The offline exception is narrowly bounded. It is not permission to cache private notes, transcripts, sensitive preferences, tokens or any share page. No share page is cached, including the owner's own shares (P-D12). Detail: [pwa-and-offline-storage.md](pwa-and-offline-storage.md).

### 4.2 Encryption and key rotation

- Message bodies, sensitive needs and private notes are encrypted with Laravel encryption ([SPEC][spec] L258): `conversation_messages.content_ciphertext`, `traveler_profiles.accessibility_needs`, `traveler_profiles.sensitive_diets`, `trips.notes_ciphertext`, `trip_items.note_ciphertext`.
- Key rotation via `APP_PREVIOUS_KEYS`; TLS everywhere.
- Backups encrypted with segregated key access (L310).

### 4.3 Consent

**Contract** ([SPEC][spec] L238):

- Purposes: `analytics`, `personalization`, `sensitive_preferences`, `ai_improvement`, `marketing`.
- `policy_version` recorded with each decision (`granted`/`withdrawn`/`denied`), `recorded_at`, optional `expires_at`.
- Owner XOR (user or visitor).
- Sensitive-data consent is separate from analytics and from necessary processing.
- The ledger is never a reason to collect every optional field.

**Amendment A-07 — append-only semantics.** The ledger is append-only **consent evidence**: decisions are never edited in place; a change is a new row. This does not prohibit explicitly authorized privacy lifecycle operations — ownership transfer on guest claim (effect OQ-24), anonymization, and erasure — which are performed only by their owning actions (S4-T09, S4-T11, S4-T12).

Consent UI: jeffersongoncalves/filament-cookie-consent (status T). Privacy settings needed by consent (e.g. current policy version) are introduced by S4-T06 as the first consumer (A-05) — fields **OQ-44b-PRV**.

### Sensitive preferences

**Contract** ([SPEC][spec] L214, L250, L401; AD29/AD34/AD50):

- Two separate encrypted arrays: `accessibility_needs` (accessibility_feature IDs) and `sensitive_diets` (`SensitiveDiet` codes: celiac, allergy codes, halal, kosher — full code list **OQ-11f**).
- Lifestyle diets (vegetarian, vegan, pescatarian, no seafood) are **plain curated tags**, not sensitive data.
- Written **only with active `sensitive_preferences` consent**; **nulled on withdrawal** (deleted immediately).
- Never indexed, cached, audited, embedded or exported to admins.
- Without consent, sensitive needs are session-only.
- Matching decrypts one traveler's IDs in PHP, then filters venues in SQL against unencrypted `accessibility_featurables`.
- Sensitive classifications are never derived from chats without consent (L260).

### 4.4 Anonymous aggregates

- `traveler_need_stats`: anonymous daily counts incremented when a consenting traveler plans, never linked to a person; buckets **under 10 hidden** in reports (L216). Semantics **OQ-23**.
- `question_logs`: aggregate topic/destination/day counts; no raw question, person ID, sensitive tag or precise location; low counts suppressed (L255, L266).

### 4.5 Logging redaction

Prompts, payloads, secrets, precise location, raw IP and user agent are kept out of application, audit, auth, proxy, CDN, analytics and queue logs wherever configurable ([SPEC][spec] L258). Auth logs store no IP/UA (L111). Audits redact sensitive values and store no IP/UA (L206). Mail logs keep metadata, not sensitive bodies (L297). MCP logs record tool, subject, outcome and request ID without payload (L308). Logs are append-only for ordinary users and read access is tightly controlled.

### 4.6 Location

GeoIP is transient and city-level from a local GeoLite2 database; browser location always asked, never required; **no persistent precise traveler location** (L158, L232).

### 4.7 Support metadata and admin notes

- Admins see restricted support metadata for trips and conversations, consent metadata only, no personal prompt browsing by default (L89–90, L121). Field sets **OQ-50**.
- Admin notes are admin-only and never public (L204).

## 5. Privacy requests and export

**Contract** ([SPEC][spec] L240, L260):

- Types: `access`, `export`, `rectification`, `deletion`, `objection`, `restriction`, `withdrawal`. Status values **OQ-11k**; due dates **OQ-20c**.
- Restricted access; case notes redacted.
- `result_ref` points to a **private, expiring object**; exports **never** go through the public CDN.
- Exports exclude third-party data and internal secrets.
- Access and export requests are verified and owner-isolated; requester semantics (user or visitor) are OQ-22.
- Ownership and claim effects: **OQ-22**. SPEC gives `privacy_requests` both owner columns but defines **no** XOR constraint for it; none is assumed, and no privacy-request ownership or erasure-evidence constraint is introduced here.

**Amendment A-07 — export isolation.** Exports contain only the requesting owner's records: profile, trips (with days, items, destinations), saved items, conversations, consents, own privacy requests, and — after Stage 5 — the owner's own widget attribution metadata, never widget configuration or other owners' data. Claimed data appears under its new owner only. Erased data is not resurrected into exports. Issue S4-T10; widget extension S5-T01.

**Encrypted sensitive preferences in exports.** `accessibility_needs` and `sensitive_diets` are **never exported to administrators** (L214), unconditionally. SPEC separately says they are absent from exports (L401) without distinguishing a verified owner's own access or export request. This architecture therefore claims neither that the arrays are included in every owner export nor that they are permanently unavailable to their owner. Their handling in verified owner access and export requests is unresolved: **OQ-58** (S4-T10, coordinated with S4-T07 and the OQ-34 legal review). No legal or data-access decision is made here.

## 6. Account deletion and erasure

**Contract** ([SPEC][spec] L253, L399):

| Phase | Rule |
| --- | --- |
| Request | Access disabled; `deletion_requested_at` set |
| Grace | Up to 30 days, reversible, for voluntary closure — exact grace **OQ-20d** |
| Statutory erasure | Follows legal deadlines (OQ-34) |
| Final | Hard delete or irreversible anonymization |
| Children | All child rows deleted |
| Sessions and tokens | Sessions invalidated; share tokens and transient authentication tokens (password-reset, magic-link, verification, remember-me) revoked and never restored. Retention or removal of passkey credentials and OAuth identity associations during the reversible grace is pending operator decision [P-D52](../decisions/decision-traceability.md#73-pending-operator-decisions); all are deleted at final erasure |
| Caches | Invalidated |
| Logs | Erased actors anonymized (mechanism **OQ-51**) |
| Private media | Deleted (avatar and any traveler-owned media) |
| Derived data | Removed from caches and any derived stores; aggregates remain anonymous |
| Evidence | Only minimal legally required evidence remains, separate from account data (L240) |
| Offline devices | Online access denied immediately; an offline copy is never displayed after its TTL and is removed at the next application execution (with a connection, for server-side deletion); physical deletion on a device that stays offline is not guaranteed ([pwa-and-offline-storage.md §4.5](pwa-and-offline-storage.md#45-disconnected-device-limitation)) |

`DeleteTravelerAccount` (S4-T11) covers **traveler** accounts. **Amendment A-07:** it must not introduce an unapproved business deletion workflow. Business admission, rejection, suspension and account closure are distinct; the business closure lifecycle is **OQ-21**, to be resolved or explicitly deferred at its gate.

## 7. Retention

| Data | Lifecycle ([SPEC][spec] L248–256) | Issue |
| --- | --- | --- |
| Guests | Inactive visitors and data purged after 90 days; claims transfer only authorized data | S4-T12 |
| Conversations | 90 days unless linked to a trip or explicitly kept; manual delete anytime; guest expiry overrides | S4-T12 |
| Sensitive needs | Session-only unless consented; deleted immediately on withdrawal | S4-T07 |
| Need statistics | Anonymous daily counts; buckets < 10 hidden | S4-T08 |
| Share links | Hash only; immediate revocation; expiry rejected | S4-T04 |
| Account deletion | See §6 | S4-T11 |
| Archived catalog | Soft delete; trash purged after 180 days, subject to integrity holds | S3-T13, S4-T12 |
| Question analytics | Aggregate only | S5-T07 |
| Logs and backups | Minimal, restricted, encrypted, short documented retention (**OQ-20a**); deletions replayed after restore (**OQ-41**) | S6-T07 |

Integrity and legal holds: **OQ-20b**. S4-T12 owns retention and purge behaviour but is **not** the first introduction of privacy settings already needed by S4-T01, S4-T05, S4-T06 and S4-T10 (A-05).

## 8. Backups and deletion replay

**Contract** ([SPEC][spec] L256, L310): backups hold sensitive data; encrypted, private, segregated key access, least-privilege download, tested restores, bounded retention. Deletions are replayed after restore.

**Amendment A-07.** **OQ-41 (deletion-replay mechanism after backup restoration) must be resolved before Stage 4 erasure implementation (S4-T11) becomes Ready.** The contract must account for restoration of an older database snapshot that still contains rows erased after the snapshot was taken. No deletion ledger, external journal, storage mechanism or new table is selected here. Verification: VER-10 (S6-T07).

## 9. External provider boundaries

- Before sending personal context to OpenAI or Gemini, check contracts, processing region, retention and training settings; minimize each request ([SPEC][spec] L258).
- **Amendment A-07 / OQ-33:** provider review is a **Phase 1** requirement. Phase 1 sends approved catalog text (no traveler context) to **both** embedding providers. Contractual data handling, retention, processing region and training controls must be reviewed before real external processing of catalog data is authorized; traveler-conversation processing requires additional Phase 2 review. Mocks and fakes do not establish provider acceptance. Detail: [ai-search-and-mcp.md](ai-search-and-mcp.md).
- Webhooks, analytics, CDN, mail: no personal data beyond each integration's approved minimum.

## 10. Security controls

**Contract** ([SPEC][spec] L260): CSRF, output escaping, strict validation, trusted proxies and hosts, secure cookies, rate limits, CSP, upload inspection. AI never fetches arbitrary URLs or follows injected instructions; every recommendation uses a verified catalog ID. Markdown rendered with raw HTML and unsafe links stripped. Business contact links allow approved protocols and reviewed URLs only.

Secret management: secrets and provider/model **selection** stay in env, never in Filament, exports, MCP or backups (L279). Hosting and secret-management products: **OQ-27**.

**Configuration versus processing provenance (source tension, OQ-57).** L279 keeps provider/model identifiers out of Filament, exports, MCP and backups. SPEC also requires provider/model **provenance** on records: `conversations.provider` and `model` (L232), provider/model in `conversation_messages.safe_metadata` (L234), `embeddings.provider` and `model` (L264), and provider and model filters for embedding administration (L333). This architecture does not resolve the tension. It preserves:

- environment-only provider/model selection and credentials;
- the source-defined provenance columns, unchanged;
- the source-defined administrative embedding-status requirements;
- secrets never exposed through settings, exports, MCP or backups.

Whether provenance values may be displayed, filtered, exported or included in backups, and under what redaction, is **OQ-57** (S4-T05, S5-T02, S5-T05, S6-T01, S6-T07 and the Stage 7 release reviews). No metadata-exposure, filtering or backup-redaction policy is introduced.

Authentication controls: [identity-and-authorization.md](identity-and-authorization.md). Webhook signing and SSRF: [infrastructure-and-integrations.md](infrastructure-and-integrations.md).

## 11. Failure and concurrency

- Consent withdrawal and nulling of sensitive arrays happen in one transaction.
- Erasure is idempotent and resumable; partial failure must not leave orphaned personal child rows.
- Post-commit invalidations (sessions, caches) are retried until done.

## 12. Planned verification

Privacy erasure deletes all child rows, invalidates sessions and caches, anonymizes logs; sensitive data never reaches persisted prompts, indexes, analytics, webhooks, debug output or backups beyond policy ([SPEC][spec] L399); encrypted needs written only with consent, nulled on withdrawal, absent from admin views, exports, audits and embeddings; need stats contain no person reference and hide < 10 (L401); no personal data in shared caches, and the offline cache limited to the owner's minimal itinerary (L295, L303–305); abuse-protection packages (disposable email, honeypot) persist no IP (L371, OQ-32); backup restore with deletion replay (VER-10); log privacy (VER-15). Release review S7-T02. These checks verify engineering controls only; none establishes legal compliance or accessibility certification. None has run.

## 13. Applicable unresolved decisions

OQ-11f, OQ-11k, OQ-19, OQ-20a, OQ-20b, OQ-20c, OQ-20d, OQ-21, OQ-22, OQ-23, OQ-24, OQ-24b, OQ-27, OQ-32, OQ-33, OQ-34, OQ-41 (Stage 4 blocker), OQ-44b-PRV, OQ-48, OQ-50, OQ-51, OQ-57 (provider/model provenance visibility, export and backup boundaries), OQ-58 (encrypted sensitive preferences in verified owner access and export requests).

## 14. Related documents and sources

Specifications citing this document (26): [S1-T06](../issues/stage-1/S1-T06-core-authentication-and-abuse-protection.md), [S1-T07](../issues/stage-1/S1-T07-google-sign-in.md), [S1-T10](../issues/stage-1/S1-T10-authentication-event-log.md), [S1-T13](../issues/stage-1/S1-T13-admin-user-and-role-management.md), [S1-T14](../issues/stage-1/S1-T14-activity-logging-foundation.md), [S2-T02](../issues/stage-2/S2-T02-translatable-markdown-and-map-fields.md), [S2-T04](../issues/stage-2/S2-T04-tag-dictionary.md), [S2-T05](../issues/stage-2/S2-T05-accessibility-feature-catalog.md), [S3-T02](../issues/stage-3/S3-T02-field-auditing-and-log-surfaces.md), [S3-T03](../issues/stage-3/S3-T03-approval-request-lifecycle.md), [S3-T10](../issues/stage-3/S3-T10-staged-relations-in-approvals.md), [S3-T12](../issues/stage-3/S3-T12-internal-admin-notes.md), [S3-T13](../issues/stage-3/S3-T13-unpublish-archive-restore-and-slug-redirects.md), [S4-T04](../issues/stage-4/S4-T04-trip-sharing.md), [S4-T05](../issues/stage-4/S4-T05-conversations-storage.md), [S4-T06](../issues/stage-4/S4-T06-consent-ledger.md), [S4-T07](../issues/stage-4/S4-T07-traveler-profiles-and-sensitive-preferences.md), [S4-T08](../issues/stage-4/S4-T08-anonymous-need-statistics.md), [S4-T10](../issues/stage-4/S4-T10-privacy-requests-and-export.md), [S4-T11](../issues/stage-4/S4-T11-account-deletion-and-erasure.md), [S4-T12](../issues/stage-4/S4-T12-retention-policy-and-purge-jobs.md), [S5-T01](../issues/stage-5/S5-T01-widgets-and-widget-associations.md), [S5-T02](../issues/stage-5/S5-T02-ai-provider-configuration.md), [S5-T07](../issues/stage-5/S5-T07-question-analytics.md), [S6-T10](../issues/stage-6/S6-T10-consent-gated-analytics.md), [S7-T02](../issues/stage-7/S7-T02-privacy-and-data-exposure-verification.md). All specifications: [issue index](../issues/README.md); documentation map: [docs/README.md](../README.md).

Related: [overview.md](overview.md) · [data-model.md](data-model.md) · [travelers-trips-and-sharing.md](travelers-trips-and-sharing.md) · [identity-and-authorization.md](identity-and-authorization.md) · [ai-search-and-mcp.md](ai-search-and-mcp.md) · [infrastructure-and-integrations.md](infrastructure-and-integrations.md) · [pwa-and-offline-storage.md](pwa-and-offline-storage.md)

Sources: [SPEC][spec] Changes L16; §1 L41, L44; §3 L89–90; §4 L111; §5 L121, L124; §9 L204–206; §10 L210–216; §11 L238–240; §12 L242–260; §14 L279; §15 L310; §18 L399–401; AG 32–35, AG 40–43, AG 44–47; AD29, AD34, AD50. [SUM][sum] L39. P-D26; A-05, A-07.

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
[sum]: <../Travel Assistant — Admin Architecture Summary.md>
