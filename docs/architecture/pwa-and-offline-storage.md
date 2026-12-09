# PWA and Offline Storage

> **Status: approved planned architecture.** No service worker, manifest or PWA page exists. Service-worker cache exclusions are unverified (VER-19). No PWA package or implementation approach has been chosen (OQ-05f).

## 1. Purpose and scope

Owns the contract for the single installable PWA at `/`: its Phase 1 functionality, what may and may not be cached, owner isolation, purge triggers, expiry, disconnected-device limitations, and the accessible offline fallback.

## 2. Authority and status

| Contract | Source | Planned issue |
| --- | --- | --- |
| One PWA with default offline trips | AG 40–43; AD41; [SPEC][spec] L13, L301–306 | S6-T14, S6-T15 |
| **No offline caching of any share page** | **Amendment P-D12** (supersedes L304 "share pages of other owners") | S6-T15 |

## 3. Components

- PWA entry `/` (start URL), manifest with icons, service worker, `resources/views/pwa/` ([SPEC][spec] L67, L99, L306).
- A minimal **first-party** page listing the current owner's trips (user or visitor) — S6-T14.
- Offline trip caching and purge — S6-T15.
- **No chat UI in Phase 1.**

## 4. Technical contracts

### 4.1 Offline by default when there is something to show

**Contract** ([SPEC][spec] L303; AD41):

- If the current owner (user or visitor) has **at least one trip**, the service worker caches their **minimal itinerary view** for offline reading.
- With **no trips**, nothing beyond the app shell is cached.
- **No trusted-device opt-in** is required (v1.2 removed it, L13).

### 4.2 Cache eligibility and exclusions

| Cacheable | Never cached ([SPEC][spec] L304 + P-D12) |
| --- | --- |
| App shell (static assets, offline fallback page) | `/admin`, `/business`, `/account` (all panels) |
| The current owner's minimal itinerary view (trips, days, items with published catalog details) | Authentication routes and responses |
| | Chat / conversations / transcripts |
| | Privacy exports |
| | Mutations (non-GET requests and their responses) |
| | **Every `/t/{token}` share page — including the current owner's own shares** (P-D12) |
| | Sensitive fields (encrypted notes, sensitive preferences) |
| | Access tokens (visitor token, share tokens, auth tokens) |

Even in the cacheable itinerary view, private notes are excluded unless a later approved decision says otherwise — the minimal view carries no sensitive fields.

**Scope of the exception.** Personal data is otherwise kept out of caches ([SPEC][spec] L258), and shared server-side model and response caches never hold it (L295). The owner-isolated minimal itinerary cache on the owner's own device is the one explicitly authorized, narrowly bounded exception (L303–305). It does not permit caching private notes, transcripts, sensitive preferences, tokens or share pages. No share page is cached, including the owner's own shares (P-D12).

### 4.3 Owner isolation

- Cached data is partitioned by owner; a device switching owner never reads another owner's cache.
- Cache-key scheme, storage API and TTL are implementation decisions of S6-T14/S6-T15 and are **not** chosen here.

### 4.4 Purge triggers

**Contract** ([SPEC][spec] L305):

| Trigger | Effect |
| --- | --- |
| Logout | Clear owner cache |
| Owner switch | Clear previous owner cache |
| Account deletion | Clear owner cache |
| Visitor claim | Clear guest cache (data now belongs to the user) |
| TTL expiry | An entry past its TTL is never displayed: when the application reads it, it is treated as absent and deleted during that execution. A TTL does not delete anything while the application is not running |
| Local "clear offline data" action | User-initiated clear |
| Server-side deletion while device offline | Online access is refused on the server at once. The device's copy is denied — no longer displayed — as soon as the application, running with a connection, learns of the deletion, and it is physically removed during that execution's cleanup. This is how SPEC's "next connection" is met: a network connection alone does not run application code, so no deletion is claimed until the application executes |

Purge mechanism and retention expiry: **OQ-48**.

### 4.5 Disconnected-device limitation

An offline device cannot be remotely and immediately erased. Five effects are distinct:

1. **Immediate online denial.** Server-side revocation (share links, sessions, deletion) is immediate **on the server**: every online request is refused at once.
2. **Expiry-based denial on access.** An itinerary entry past its TTL is never displayed; the application treats it as absent when it reads it.
3. **Denial and cleanup at the next application execution.** Revoked or invalid data is denied — not displayed — when the running application learns of the invalidation, and expired entries when it reads them. Physical removal of expired entries, and of the data of an owner deleted or switched while the device was offline, happens when the application or its applicable cleanup mechanism next executes under the necessary conditions (with a connection, for server-side changes). A network connection alone does not guarantee that application code executes, and no background execution is assumed.
4. **Eventual physical deletion.** Removal from device storage happens through that cleanup or the local clear action; neither TTL nor server-side revocation deletes data while the application is not running.
5. **Disconnected-device limitation.** A device that stays offline, or on which the application never runs again, keeps its local copy; no remote wipe exists.

Owner isolation, the cache exclusions (§4.2) and the exclusion of every share page (P-D12) apply throughout. This limitation is documented for privacy notices (OQ-34) and is not hidden.

**Offline catalog staleness.** A disconnected device cannot perform live eligibility checks. Catalog details in a cached itinerary may refer to items that have since been unpublished, suspended or changed. The cached view is a stale snapshot, never a statement of current eligibility. On reconnection the view refreshes with eligibility rechecked through `PublishedCatalog`, and anything that must be purged is purged.

### 4.6 Share revocation

Server-side share revocation is immediate (share pages are excluded from the response cache and never cached offline), so a revoked `/t/{token}` returns 404 on the next request ([SPEC][spec] L228, L400).

## 5. Security and privacy

- CSP, HTTPS, scope restricted to the PWA, manifest icons (L306).
- No third-party tracker without valid consent; consent-gated analytics (S6-T10) never instruments cached personal content.
- No sensitive fields or tokens in caches.

## 6. Accessibility

Accessible offline fallback page (L306); WCAG 2.2 AA target ([localization-geography-and-accessibility.md](localization-geography-and-accessibility.md#7-accessible-interfaces-wcag-22-aa-target)).

## 7. Failure boundaries

- Cache write failures degrade to online-only; never to caching excluded content.
- A stale cached itinerary may show catalog details that later became unavailable; on reconnection the view refreshes with eligibility rechecked.

## 8. Integration dependencies

Trips (S4-T02), sharing (S4-T04), claims (S4-T09), deletion (S4-T11), locale (S1-T12), visitor identity (S4-T01).

## 9. Planned verification

Offline cache purge on owner switch ([SPEC][spec] L402); service-worker exclusions including all share pages (VER-19); accessible offline fallback (VER-11). None has run.

## 10. Applicable unresolved decisions

OQ-05f (PWA package/approach), OQ-34 (legal review of device limitation notice), OQ-48 (purge mechanism and retention expiry).

## 11. Related documents and sources

Specifications citing this document (5): [S4-T04](../issues/stage-4/S4-T04-trip-sharing.md), [S4-T09](../issues/stage-4/S4-T09-guest-data-claim.md), [S6-T14](../issues/stage-6/S6-T14-pwa-shell-and-trip-list.md), [S6-T15](../issues/stage-6/S6-T15-offline-trip-caching-and-purge.md), [S7-T02](../issues/stage-7/S7-T02-privacy-and-data-exposure-verification.md). All specifications: [issue index](../issues/README.md); documentation map: [docs/README.md](../README.md).

Related: [overview.md](overview.md) · [travelers-trips-and-sharing.md](travelers-trips-and-sharing.md) · [privacy-and-security.md](privacy-and-security.md) · [infrastructure-and-integrations.md](infrastructure-and-integrations.md) · [localization-geography-and-accessibility.md](localization-geography-and-accessibility.md)

Sources: [SPEC][spec] Changes L13; §2 L67; §3 L99; §10 L228; §15 L299–306; §18 L392, L400, L402; AG 40–43; AD41. [SUM][sum] L17 (subordinate wording). P-D12.

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
[sum]: <../Travel Assistant — Admin Architecture Summary.md>
