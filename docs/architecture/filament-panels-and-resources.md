# Filament Panels and Resources

> **Status: approved planned architecture.** No panel provider, resource, page or widget exists. Filament 5, Shield multi-panel keys (VER-05), Shield shortcut restrictions (VER-17) and translatable tabs (VER-18) are unverified. Filament 3 patterns must not be applied.

## 1. Purpose and scope

Owns the planned Filament architecture: three panels, their providers, clusters and navigation, the base resource hierarchy, context objects, shared builders, list/view/slide-over conventions, table conventions, statistics, action-level authorization, server-side scoping, and the resource matrix covering every source-defined panel surface.

Domain rules behind each resource are owned by the domain documents; this document defines how the panels expose them.

## 2. Authority and status

| Contract | Source | Planned issue |
| --- | --- | --- |
| Same-domain panels | AG 1–4; [SPEC][spec] L99 | S1-T04 |
| Abstract resource scoping | AG 5–8; L71 | S1-T05 |
| Thin resources with shared schemas | AG 9–12; L71 | S1-T05 |
| Translatable tabs | AG 13–15 | S2-T02 |
| Panel auth rules | AG 24–27 | S1-T06…S1-T09 |
| Slide-over forms | AG 48–51; L99 | S1-T05 |
| Panels, navigation, defaults | L81–101 | S1-T04, S1-T05 |
| Resource matrix | L314–336 | per-resource issues below |
| Interface/action sequencing | **Amendment P-D22 / A-03** | S3-T11 and action issues |

## 3. Panels and providers

| Panel | Path | Provider | Admission | Registration |
| --- | --- | --- | --- | --- |
| Admin | `/admin` | `Providers/Filament/AdminPanelProvider` | `type=admin`, active, verified | Disabled |
| Business | `/business` | `BusinessPanelProvider` | `type=business`, active, verified; pending restricted | Enabled — creates a pending business |
| Account | `/account` | `AccountPanelProvider` | `type=user`, active, verified | Enabled |

Public PWA at `/`; share pages at `/t/{token}` — outside the panels ([SPEC][spec] L99). Authentication surfaces per panel: [identity-and-authorization.md](identity-and-authorization.md#45-authentication-method-matrix).

## 4. Base resource hierarchy and contexts

```text
BaseResource            common listing behaviour (pagination, stats contract, badges, slide-over defaults)
├── AdminResource       admin query restrictions + permission checks
├── BusinessResource    BusinessContext scope (own business only; pending restrictions)
└── AccountResource     OwnerContext scope (authenticated user only)
```

- Every resource extends a per-panel base class ([SPEC][spec] L71; [SUM][sum] L35).
- `PanelContext` (`Filament/Support/PanelContext.php`) is passed to shared builders to vary fields/actions per panel. **Presentation only, never authorization.**
- `BusinessContext` resolves the business server-side; a posted `business_id` is never trusted.
- `OwnerContext` in the Account panel is the authenticated user.
- Models never read the current panel.

## 5. Shared builders

`Filament/Shared/{Model}/Forms`, `Tables`, `Infolists`, `RelationManagers` ([SPEC][spec] L60). Resources declare model, navigation, scopes, allowed actions and which shared builders they use. Builders never authorize through UI visibility alone. Form hooks are adapters to actions; validation and authorization are repeated in the action.

## 6. Page and interaction conventions

**Contract** ([SPEC][spec] L99–101; [SUM][sum] L36):

| Convention | Rule |
| --- | --- |
| Pages | Phase 1 uses **list and view** pages |
| Create / edit | Open in **slide-overs** (focus trapped and returned) |
| Relation managers | On **view** pages; include every legitimate relation, not sensitive or circular internal links; use parent scope plus policies |
| Clusters | Top sub-navigation tabs, keyboard-operable, reflow on mobile |
| Native exceptions | Settings, auth and profile pages are native Filament pages, not CRUD |
| States | Text badges |
| Labels | Every form field has an accessible label |
| Statistics | Three compact stat widgets per substantive resource — total in scope, state/availability, recent activity — from cheap, authorized, scoped aggregates (expensive ones may be batched) |
| Tables | At least one meaningful grouping, relevant filters, sorting, pagination, search and toggleable columns; date-range, category, state and destination filters wherever they apply (L316) |
| Column visibility | Business and traveler panels show only necessary fields; a toggleable column **never bypasses authorization** |
| System resources | Show available safe metrics rather than forcing meaningless groups or columns (L336) |

**Not source-approved (issue-level decisions):** exact default-visible columns, searchable and sortable field lists beyond those implied by the filters below, column order and the exact wording of statistics. Each resource issue specifies them; this document does not select them.

## 7. Authorization in panels

- Create, edit, delete, bulk, attach and detach are **action-level policy checks** ([SPEC][spec] L101).
- Bulk actions are restricted to what the policy allows per record; bulk actions that would bypass per-record workflows (bulk approve, bulk publish, bulk state change) are not offered unless an issue specification approves them with per-record authorization.
- Server-side ownership scoping in every resource query (`getEloquentQuery` per base class), relation manager, global search, select options and stat aggregate.
- **Direct-route access** and **Livewire requests** are authorized independently of navigation visibility (L397).
- Sensitive fields (encrypted traveler data, support metadata) are never added to admin tables or infolists; admin traveler surfaces show restricted support metadata only (field sets **OQ-50**).
- Pending businesses reach only application, profile and submission screens; ordinary catalog-management resources are inaccessible to them even though the resources exist.
- **A-03:** a review interface may only show actions whose underlying service exists ([moderation-and-publication.md](moderation-and-publication.md#6-ownership-and-action-sequencing)).

## 8. Navigation map

| Panel / cluster | Surfaces ([SPEC][spec] L83–97) |
| --- | --- |
| Admin / Catalog | Places, Experiences, Offers, Events, event occurrences |
| Admin / Businesses | Businesses, profiles, assigned content |
| Admin / Moderation | Approvals (sign-ups, new content, edits) |
| Admin / Taxonomy | Business, Place, Experience, Offer, Event categories; Tags; Accessibility features |
| Admin / Travelers | Users, Visitors, Trips, Saved items, Conversations, Privacy requests; consent metadata only |
| Admin / AI & Embeds | Widgets, embedding status, question and need analytics; no personal prompt browsing by default |
| Admin / Media | Media library, ownership, staging status, orphan cleanup |
| Admin / System | Mail log, jobs and failures, backups, health, webhooks, activity log, audits, auth log, roles |
| Admin / Settings | General, Localization, AI, Privacy, Moderation, Media, Analytics |
| Business / Business | My business profile, Places, Experiences, Offers, Events |
| Business / Workflow | My submissions (read-only except withdrawal and resubmission), own Media |
| Account / Travel | Trips (with sharing), Saved items, Conversations |
| Account / Profile & privacy | Profile and preferences, consents, exports, deletion requests |

SUM describes the admin panel as 9 menu groups (SUM L17), consistent with the nine Admin clusters above.

## 9. Resource matrix

Legend — **Groups/filters** and **Stats / key relations** are source-defined ([SPEC][spec] L318–334). Issue = owning implementation issue (resource); action issues in brackets.

### 9.1 Admin panel

| Resource | Cluster | Model / base | Scope | Groups / filters | Stats | Relation managers | Permitted actions | Restricted | Issue |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| Businesses | Businesses | Business / AdminResource | all, by permission | Status, destination, category | Total, pending, approved | Owner, all catalog types, media, approvals, notes | view, edit (via workflows), notes | Direct status/state editing; deletion workflow (OQ-21) | S2-T07 [S3-T04 approve/reject/suspend] |
| Places | Catalog | Place / AdminResource | all | Destination, category, state, business | Total, published, pending | Experiences, offers, events, media, accessibility, approvals | create public places, edit drafts | Direct state editing; publication before S3-T05 (OQ-09) | S2-T08 [S3-T05, S3-T06, S3-T13] |
| Experiences | Catalog | Experience / AdminResource | all | Destination, category, state, availability | Total, published, pending | Place, offers, media, accessibility, approvals | as above | as above | S2-T09 |
| Offers | Catalog | Offer / AdminResource | all | State, destination, dates, currency | Total, active, pending | Target, media, approvals | as above | as above | S2-T11 |
| Events | Catalog | Event / AdminResource | all | State, destination, category, date | Total, upcoming, pending | Venue, occurrences, offers, media, accessibility, approvals | as above | as above | S2-T10 |
| Event occurrences | Catalog | EventOccurrence | via event | (event, date) | — | — | view; moderated date changes | — | S2-T10 |
| Categories (×5) | Taxonomy | per category model | all | Parent, active | Total, active, usage | Children, usage records | CRUD | Delete while referenced; cycles | S2-T03 (business categories foundation S1-T17) |
| Tags | Taxonomy | Tag | all | Type, active | Total, active, usage | Usage records | CRUD within allowed types | Invalid types | S2-T04 |
| Accessibility features | Taxonomy | AccessibilityFeature | all | Group, active | Total, active, verification coverage | Linked entities | CRUD; verify assignments | — | S2-T05 |
| Approvals | Moderation | ApprovalRequest | by permission | Kind, state, submission age | Pending, reviewed, overdue | Subject and payload diff | view, assign, diff; actions only when their service exists | Approve/reject before owning service; self-review | S3-T11 [S3-T04, S3-T05, S3-T06, S3-T13] |
| Internal notes | (on catalog view pages) | Comment | admin only | — | — | — | add; AI toggle with second-admin approval | Visible to business | S3-T12 |
| Users | Travelers | User | by permission | Type, status, locale, age | Totals, active, expiring | Limited owner metadata, account actions | type/role/status changes via actions | Writing `is_super_admin` | S1-T13 |
| Visitors | Travelers | Visitor | support metadata | Type, status, locale, age (as applicable) | Totals, active, expiring | Limited owner metadata | view metadata | Token values; personal content | S4-T01 |
| Trips | Travelers | Trip | support metadata only | Status, destination, dates, shared | Total, upcoming, shared | — (metadata) | view metadata | Notes, item notes, budget details beyond OQ-50 | S4-T02 |
| Saved items | Travelers | SavedItem | support metadata | Target type, destination, age | Total, available, unavailable | Target preview | view | — | S4-T03 |
| Conversations | Travelers | Conversation | metadata only | Linked trip, retention, locale | Total, kept, expiring | Admin sees metadata | view metadata | Message bodies | S4-T05 |
| Privacy requests | Travelers | PrivacyRequest | restricted permission | Type, status, due date | Open, due soon, completed | Workflow events | process via actions | Unredacted case notes | S4-T10 [S4-T11] |
| Consent metadata | Travelers | Consent | metadata only | — | — | — | view | Editing ledger rows | S4-T06 |
| Widgets | AI & Embeds | Widget | admin only | Status | Active, coverage, failed or stale | Aggregate usage | CRUD | Business widgets | S5-T01 |
| Embedding status | AI & Embeds | Embedding | admin | Status, provider, model, locale | Active, coverage, failed or stale | Job status | reindex/repair | Vector values exposure | S5-T05 |
| Question analytics | AI & Embeds | QuestionLog | aggregate | (day, topic, destination) | — (safe metrics) | — | view | Buckets below suppression | S5-T07 |
| Need analytics | AI & Embeds | TravelerNeedStat | aggregate | (day, feature, diet, destination) | — | — | view | Buckets < 10 | S4-T08 |
| Media library | Media | Media | all | Collection, status, owner | Total, processing, storage used | Owner, subject, approval | view, retire | Serving unapproved media publicly | S3-T08 [S3-T09 staging/promotion; S6-T04 orphan cleanup] |
| Mail log | System | (package) | admin | safe metrics | safe metrics | — | view metadata | Bodies | S6-T06 |
| Jobs and failures | System | (package) | admin | — | — | — | retry, inspect | Payload secrets | S6-T03 |
| Backups | System | (package) | admin | — | — | — | create, download (recent auth) | Download without permission | S6-T07 |
| Health | System | (package) | admin | — | — | — | view | — | S6-T08 |
| Webhooks | System | (package) | admin | — | — | — | manage endpoints, view deliveries | Non-HTTPS / private hosts | S6-T05 |
| Activity log, audits | System | (package) | restricted | — | — | — | view | Editing | S3-T02 (activity foundation S1-T14) |
| Auth log | System | (package) | restricted | — | — | — | view | — | S1-T10 |
| Roles | System | Role (Shield) | super admin / permission | — | — | — | manage additive roles | Cross-panel elevation; super_admin role | S1-T13 (S1-T02) |
| Settings | Settings | Spatie settings pages (native) | permission per class | — | — | — | edit non-secret fields | Secrets, provider/model IDs | S6-T01 (classes from first consumers) |
| MCP tokens | (System, per OQ-18) | — | per admin | — | — | — | issue/revoke own scoped tokens | — | S5-T08 |

### 9.2 Business panel

| Resource | Cluster | Scope | Permitted | Restricted | Issue |
| --- | --- | --- | --- | --- | --- |
| Registration / application page | — | anonymous → own pending business | register; view own application | Assign roles; choose type | S1-T11 |
| My business profile | Business | own business (BusinessContext) | view; edit via approval | Create, delete; edits that bypass approval; editing before approval beyond OQ-47 | S2-T07 [S3-T04, S3-T06] |
| Places, Experiences, Offers, Events | Business | own business; **not available while pending** | create/edit drafts; submit (from S3-T05); instant edits on allowlisted fields (S3-T06) | Claim public places; cross-owner references; tag creation; direct publication | S2-T08…S2-T11 [S3-T05, S3-T06, S3-T13] |
| My submissions | Workflow | own requests | view; withdraw; resubmit | Editing a submitted payload; deciding | S3-T11 (lifecycle S3-T03) |
| Own Media | Workflow | own business media | upload, manage own | Browse others' media; choose disk/path; exposure before S3-T09 | S3-T08 / S3-T09 |

Business view of published content shows published data plus the pending diff (L184).

### 9.3 Account panel

| Resource | Cluster | Scope | Permitted | Relation managers | Issue |
| --- | --- | --- | --- | --- | --- |
| Trips (with sharing) | Travel | own (OwnerContext = user) | CRUD; share, rotate, revoke | Days, items (via relation managers), own conversations, share link | S4-T02, S4-T04 |
| Saved items | Travel | own | save, remove | Target preview | S4-T03 |
| Conversations | Travel | own | view own messages, delete, keep | Own messages only | S4-T05 |
| Profile and preferences | Profile & privacy | own (native page) | edit profile, tags, sensitive preferences with consent | — | S4-T07 |
| Consents | Profile & privacy | own | grant/withdraw | — | S4-T06 |
| Exports | Profile & privacy | own | dedicated authenticated action | — | S4-T10 |
| Deletion requests | Profile & privacy | own | dedicated authenticated action | — | S4-T11 |

## 10. Failure and concurrency

Slide-over saves call actions; stale-version failures (moderation) surface as validation errors, never silent overwrites. Stats tolerate batched/approximate aggregates where SPEC permits.

## 11. Security, privacy and accessibility

- No authorization by visibility; direct routes and Livewire requests authorized.
- No sensitive fields in admin views; support metadata only (OQ-50).
- Accessible labels, keyboard-operable tabs, focus management on slide-overs, text badges, WCAG 2.2 AA target ([localization-geography-and-accessibility.md](localization-geography-and-accessibility.md)).

## 12. Planned verification

Business A vs Business B through guessed IDs, relation managers, bulk actions, Livewire requests and media endpoints; Traveler A vs Traveler B; type/role drift; super-admin flag not writable ([SPEC][spec] L397); cross-panel isolation (L387); keyboard and screen-reader checks (VER-11). None has run.

## 13. Applicable unresolved decisions

OQ-08, OQ-09, OQ-18, OQ-21, OQ-44a, OQ-47, OQ-50, OQ-52; presentation details (default columns, search/sort lists) are issue-level decisions.

## 14. Related documents and sources

Related: [overview.md](overview.md) · [identity-and-authorization.md](identity-and-authorization.md) · [moderation-and-publication.md](moderation-and-publication.md) · [catalog-and-taxonomy.md](catalog-and-taxonomy.md) · [travelers-trips-and-sharing.md](travelers-trips-and-sharing.md) · [media-and-storage.md](media-and-storage.md) · [infrastructure-and-integrations.md](infrastructure-and-integrations.md)

Sources: [SPEC][spec] §2 L55–62, L71; §3 L81–101; §5 L115–124; §16 L314–336; §18 L387, L397; AG 1–4, AG 5–8, AG 9–12, AG 13–15, AG 24–27, AG 48–51. [SUM][sum] L13–17, L35–36. P-D22; A-03.

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
[sum]: <../Travel Assistant — Admin Architecture Summary.md>
