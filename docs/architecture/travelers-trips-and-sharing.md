# Travelers, Trips and Sharing

> **Status: approved planned architecture.** No visitor, trip, conversation or share mechanism exists. Nothing has been tested.

## 1. Purpose and scope

Owns the contracts for guest usage, visitor identity and `OwnerContext`, traveler profiles, trips and their destinations/days/items, saved items, conversation storage, ownership inheritance, catalog references, trip sharing, guest claims, and the attribution hooks later used by widgets.

Columns: [data-model.md](data-model.md). Consent, sensitive preferences, privacy requests and erasure: [privacy-and-security.md](privacy-and-security.md). Offline behaviour: [pwa-and-offline-storage.md](pwa-and-offline-storage.md).

## 2. Authority and status

| Contract | Source | Planned issue |
| --- | --- | --- |
| Trips/days/items with sharing and `trip_destinations` | AG 28–31; AD28; [SPEC][spec] L218–228 | S4-T02, S4-T04 |
| Optional profiles and tags | AG 28–31; L214 | S4-T07 |
| Claimable guests, admin widgets | AG 32–35; L210–212, L236 | S4-T01, S4-T09, S5-T01 |
| Custom conversations | AG 36–39; L232–234 | S4-T05 |
| Guest-claim strengthening | **Amendment P-D26 / A-07** | S4-T09 |
| Widget associations in Stage 5 | **Amendment P-D16** | S5-T01 |

## 3. Components

| Component | Issue |
| --- | --- |
| `visitors` + guest cookie + `OwnerContext` | S4-T01 |
| `trips`, `trip_destinations`, `trip_days`, `trip_items` | S4-T02 |
| `saved_items` | S4-T03 |
| Trip sharing (`ShareTrip`, `RevokeTripShare`, `/t/{token}`) | S4-T04 |
| `conversations`, `conversation_messages` (storage only) | S4-T05 |
| `consents` | S4-T06 |
| `traveler_profiles` | S4-T07 |
| `ClaimVisitorData` | S4-T09 |
| `widget_id` on visitors, trips, conversations | S5-T01 |

## 4. Technical contracts

### 4.1 Guest usage

A guest can plan without registering, a profile, precise location, dates or budget ([SPEC][spec] L41). Guests are represented by a `visitors` row.

### 4.2 Visitor identity

**Contract** ([SPEC][spec] L212):

- A high-entropy token is issued in a cookie; **only its hash** (`token_hash`, unique) is persisted. The raw value is never stored.
- Cookie: secure, HttpOnly, scoped; SameSite set per deployment.
- No IP, user agent, fingerprint, email or location.
- `last_seen_at`, `expires_at`; inactive visitors and their data are purged after 90 days (L248; S4-T12).
- Phase 2 uses a first-party guest flow or a controlled cross-origin token, never third-party cookies.

### 4.3 OwnerContext

An explicit user **or** visitor identity resolved server-side ([SPEC][spec] L78). The Account panel always uses the authenticated user. Every traveler-owned read and write goes through an access-controlled service with an explicit `OwnerContext` (L210). Posted owner IDs or trip IDs are never trusted.

### 4.4 Ownership model

| Table | Ownership |
| --- | --- |
| `trips`, `saved_items`, `conversations`, `consents` | Direct: owner XOR (`user_id` / `visitor_id`) |
| `trip_destinations`, `trip_days` | Inherit from `trips` |
| `trip_items` | Inherit from `trip_days` → `trips` |
| `conversation_messages` | Inherit from `conversations` |
| `traveler_profiles` | **User only** (`user_id` unique) — guests have no persistent profile |
| `privacy_requests` | Carries `user_id?` and `visitor_id?`; XOR not stated; ownership semantics **OQ-22** |

Same-owner relationship checks: a conversation's linked trip must have the same owner, checked in the service (L232). Owner XOR always holds (L399).

### 4.5 Trips

- `status`: `draft`/`planned`/`completed`/`archived`; dates and budget optional; CHECK date order ([SPEC][spec] L218).
- `trip_destinations`: unique per trip by destination and position; cascades with the trip (L220).
- `trip_days`: positive `day_number`, optional `date`; undated itineraries allowed (L222).
- `trip_items`: optional catalog morph (`itemable`), position, local times + timezone, `title_snapshot`, encrypted note, optional estimated amount (L224).
- `notes_ciphertext` and `note_ciphertext` are encrypted private notes.
- **Reordering:** unique (trip_day_id, position) with safe reorder — position changes are performed atomically by the service without transient unique violations.
- **Optional budget:** `budget_minor` + `currency` paired; never shown on share pages unless `share_show_budget`.

### 4.6 Catalog references and unavailable items

- Catalog references point to published catalog entities. **Eligibility is rechecked on every read** through `PublishedCatalog` (L224).
- If a referenced item becomes unavailable (unpublished, suspended owner, deleted), the trip item keeps its `title_snapshot` and is **flagged**; it is **never republished** and its live catalog details are not shown.
- Free-form items (no catalog reference) are allowed.

### 4.7 Saved items

Allowlisted catalog targets; unique per owner and target via two partial indexes (L226). Availability is shown via eligibility checks.

### 4.8 Conversations (storage only)

- Phase 1 stores conversations; there is no chat UI ([SPEC][spec] L23, L301).
- Messages: encrypted `content_ciphertext`, `role`, `sequence_no`, `safe_metadata` (provider/model, tokens, timestamps, approved catalog refs only) (L234).
- Session-only sensitive context is excluded or redacted before saving.
- History reaches agents through the SDK's `Conversational::messages()`; `RemembersConversations` is **not** used.
- Tool writes use the authenticated owner context; tool responses never expose system instructions or personal data.
- Retention: purged after 90 days unless linked to a trip or explicitly kept; manual delete anytime; guest expiry overrides (L249).
- Titles never auto-generate sensitive names.

## 5. Trip sharing

**Contract** ([SPEC][spec] L228, L400; AD28):

| Aspect | Rule |
| --- | --- |
| Who | Owners — users **and** visitors |
| Link | Read-only `/t/{token}` |
| Storage | Only `share_token_hash` (unique) |
| Rotation | Issue a new token; old hash replaced; old link stops working |
| Revocation | Clears `share_token_hash` and `share_enabled_at`; **immediate** |
| Expiry | Optional `share_expires_at`; expired links rejected |
| Response | Revoked or expired → **404 immediately** |
| Shown | Days, items, **published** catalog details only |
| Never shown | Private notes, conversations/transcripts, owner identity, budget (unless `share_show_budget`) |
| Indexing | `noindex` |
| Rate limiting | Yes |
| Caching | Excluded from the response cache (so revocation is immediate); **never cached offline by the PWA, including the owner's own shares** (P-D12). The owner-isolated offline itinerary cache is a separate, narrowly bounded exception that never includes share pages ([pwa-and-offline-storage.md](pwa-and-offline-storage.md#42-cache-eligibility-and-exclusions)) |

Share pages read catalog data through `PublishedCatalog`. Sharing settings (e.g. defaults) are introduced by S4-T04 as a first consumer of persistent settings (A-05) only if source-required fields are approved; no keys are invented.

## Guest claims

**Contract** ([SPEC][spec] L78, L210, L399) **strengthened by A-07**:

| Aspect | Contract |
| --- | --- |
| Trigger | A visitor with a guest session authenticates or registers as a **traveler** (`type=user`), via any traveler method (Google, passkey, magic link, password). S4-T09 integrates the claim into those existing traveler flows, which S1-T06…S1-T09 deliver without any claim dependency |
| Exclusions | Admin and business authentication never claim traveler-owned records |
| Verification | The session token is verified against `visitors.token_hash`; the visitor must be unexpired |
| Locking | Guest rows locked before transfer |
| Atomicity | One transaction transfers ownership (`visitor_id` → `user_id`) for every claimable record; owner XOR holds at every point |
| Deduplication | Saved items deduplicated against the user's existing rows (partial unique indexes) |
| Single use | A claimed visitor cannot be claimed again |
| Guest-credential invalidation | After a successful claim, the guest credential no longer grants access to any transferred record |
| Idempotent retry | The **same** authenticated traveler retrying the **same** claim (for example after a timeout) receives the same successful outcome, with no duplication and no second transfer |
| Unauthorized replay | Presenting the guest credential after the claim has completed and the credential was invalidated — by anyone other than the claiming traveler, or by that traveler outside an idempotent retry of the same claim — transfers nothing and reveals nothing about the claimed records |
| Scope | Only authorized data transfers (L248) |

How a retry is recognized as the same claim, and how the guest credential is invalidated, are unresolved: **OQ-24b** (sub-question of OQ-24). No claim journal, visitor field, token-persistence structure or transfer algorithm is selected here.

**Claimable inventory** (guest-owned tables and children):

| Record | Claim effect |
| --- | --- |
| `trips` (+ `trip_destinations`, `trip_days`, `trip_items` by inheritance) | Ownership transfers |
| `saved_items` | Transfer with deduplication |
| `conversations` (+ `conversation_messages`) | Ownership transfers; linked trip must end up same-owner |
| `consents` | Effect **OQ-24** (transfer vs re-consent) |
| Trip share tokens | Effect **OQ-24** |
| `privacy_requests` | Effect **OQ-22** |
| `traveler_profiles` | Not applicable — guests have no persistent profile |
| `widget_id` attribution (Stage 5) | Preserved on transferred rows; S5-T01 **extends** the existing claim contract rather than creating a new one |

Claim effects on offline storage: the local owner cache is cleared on visitor claim ([pwa-and-offline-storage.md](pwa-and-offline-storage.md)).

## 6. Authorization

- Travelers reach only their own records (Account panel or guest flow).
- Admins see **restricted support metadata** only for trips and conversations (L121, L332); field sets **OQ-50**; no personal prompt browsing by default (L90).
- Businesses have no access to traveler data.

## 7. Workflows (summary)

| Action | Actor | Transaction | Post-commit |
| --- | --- | --- | --- |
| Create/update trip, days, items | Owner | Owner check, eligibility check of catalog refs, write | Offline cache refresh client-side |
| Reorder items | Owner | Lock day, rewrite positions atomically | — |
| Save item | Owner | Insert with partial-unique dedup | — |
| `ShareTrip` / rotate | Owner | Generate token, store hash, set `share_enabled_at`/expiry | Return raw token once |
| `RevokeTripShare` | Owner | Clear hash and `share_enabled_at` | Response cache never held it |
| `ClaimVisitorData` | Authenticating traveler | Verify, lock, transfer, dedupe, mark claimed | Clear owner offline cache |
| Conversation append | Owner (via agent tools in Phase 2) | Encrypt, sequence, write | — |

## 8. Failure and concurrency

- Concurrent claims of the same visitor: the row lock and the single-use rule allow exactly one transfer. A concurrent or repeated attempt by the same traveler resolves as an idempotent retry; any other attempt after invalidation is an unauthorized replay and fails without disclosure (mechanics OQ-24b).
- Owner XOR holds at every point inside the claim transaction.
- Revocation is effective as soon as the transaction commits.

## 9. Integration dependencies

Authentication flows (S1-T06…S1-T09), `PublishedCatalog` (S3-T07), retention jobs (S4-T12), offline storage (S6-T15), widgets (S5-T01).

## 10. Security and privacy

- Hash-only tokens (visitor, share).
- Encrypted notes and messages.
- Share pages never expose notes, transcripts, identity or unapproved budget.
- No precise location stored.

## 11. Planned verification

Guest claims single-use and idempotent; successful retry distinguished from unauthorized replay; admin and business logins never claim; owner XOR always holds; linked trip same owner (L399); share links revoked/expired → 404; share page field exclusions; tokens stored only as hashes (L400); Traveler A cannot reach Traveler B or guest data (L397). None has run.

## 12. Applicable unresolved decisions

OQ-11e (pace, party_type), OQ-19 (learned semantics), OQ-22 (privacy-request ownership, claim effects), OQ-24 (claim effects on consents and share tokens), OQ-24b (claim retry and guest-credential invalidation mechanics), OQ-48 (offline purge), OQ-49 (widget FK deletion), OQ-50 (admin support metadata), OQ-54 (locale domains).

## 13. Related documents

Specifications citing this document (8): [S4-T01](../issues/stage-4/S4-T01-visitor-identity-and-owner-context.md), [S4-T02](../issues/stage-4/S4-T02-trips-days-and-items.md), [S4-T03](../issues/stage-4/S4-T03-saved-items.md), [S4-T04](../issues/stage-4/S4-T04-trip-sharing.md), [S4-T05](../issues/stage-4/S4-T05-conversations-storage.md), [S4-T07](../issues/stage-4/S4-T07-traveler-profiles-and-sensitive-preferences.md), [S4-T09](../issues/stage-4/S4-T09-guest-data-claim.md), [S5-T01](../issues/stage-5/S5-T01-widgets-and-widget-associations.md). All specifications: [issue index](../issues/README.md); documentation map: [docs/README.md](../README.md).

[overview.md](overview.md) · [data-model.md](data-model.md) · [identity-and-authorization.md](identity-and-authorization.md) · [privacy-and-security.md](privacy-and-security.md) · [pwa-and-offline-storage.md](pwa-and-offline-storage.md) · [ai-search-and-mcp.md](ai-search-and-mcp.md)

## 14. Source references

[SPEC][spec] Changes L14–15; §1 L41; §2 L73, L78; §3 L89, L96; §5 L121; §10 L208–228; §11 L230–236; §12 L248–252; §16 L330–332; §18 L397–400; AG 28–31, AG 32–35, AG 36–39; AD28. P-D12, P-D16, P-D26; A-07.

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
