# Open Questions, Deferred Verification and Risks

> **Status: approved planning register.** Every open question here is **unresolved**. Recording a question, a proposal or a resolution point is not a decision. Every verification item is **deferred**: none has run, and none passes because it is written down. No issue named here is implemented.

## 1. Purpose and scope

This is the canonical register of:

- unresolved implementation decisions and open validations (**OQ**);
- deferred verification requirements (**VER**);
- identified risks (**RISK**).

For each open question it records the source evidence, the approved invariant that any answer must preserve, the exact unresolved choice, the issues it directly blocks, its class and its resolution point. Contracts themselves are owned by the architecture documents; decisions already made are traced in [decision-traceability.md](decision-traceability.md).

## 2. Source authority and conventions

Authority: [SPEC][spec] v1.2; approved PRE-003 decisions (P-D1…P-D55 except the pending P-D52 and P-D53) and amendments A-01…A-08, including the approved register entries (P-D30), the OQ-60 scope (P-D34) and the P-D43 additions and refinements; the accepted architecture documents; [TPL][tpl] §6 and §7.1 for readiness semantics.

### 2.1 Classes

| Class | Meaning | Effect |
| --- | --- | --- |
| **A** | Required before documentation can be coherent | Blocks the documentation batch. **None is currently open** |
| **B** | Unresolved material decision | Blocks each directly affected issue from becoming **Ready** at the stated resolution point. It is not a PRE-003 blocker (P-D7) |
| **C** | Verification deferred until suitable infrastructure, packages or implementation exist | Blocks **acceptance** of the affected issue until the check runs, not its readiness. It never requires guessing a package behaviour in advance |
| **D** | Non-blocking observation or risk | Tracked; blocks nothing by itself |

A mandatory capability evaluation (S6-T11, S6-T12, S6-T13) produces a decision as its **outcome**. That outcome is never an entry prerequisite of the evaluation itself.

### 2.2 Direct and inherited blockers

- **Direct blocker** — the issue must itself resolve, or consume the resolution of, the question before it can become Ready. Only direct blockers are listed in the register.
- **Inherited blocker** — an issue whose prerequisite is not yet Accepted is blocked through the dependency graph, whatever the reason. Inherited blocking is never listed as a separate dependence on the original product decision. A register row may list an issue together with one of its graph ancestors only when each issue independently consumes the answer (for example, separate table owners of OQ-55a fields); the later issue is then a direct blocker in its own right, not by inheritance. For example, OQ-55d directly blocks S1-T17; S1-T18, S1-T04 and every later issue that depends on S1-T17 are blocked only by inheritance until S1-T17 is Accepted.

The approved graph (94 issues, 388 explicit edges) is the reference for inheritance; see [issue-driven-development.md](../development/issue-driven-development.md#4-stage-gates-and-readiness).

### 2.3 Parent identifiers

**OQ-44b** and **OQ-55** are parent references. They group the actionable entries OQ-44b-LOC…OQ-44b-GEN and OQ-55a…OQ-55h and are not additional independent decisions or readiness blockers.

### 2.4 Document keys

| Key | Document |
| --- | --- |
| OVR | [overview.md](../architecture/overview.md) |
| DM | [data-model.md](../architecture/data-model.md) |
| IDN | [identity-and-authorization.md](../architecture/identity-and-authorization.md) |
| FIL | [filament-panels-and-resources.md](../architecture/filament-panels-and-resources.md) |
| CAT | [catalog-and-taxonomy.md](../architecture/catalog-and-taxonomy.md) |
| MOD | [moderation-and-publication.md](../architecture/moderation-and-publication.md) |
| MED | [media-and-storage.md](../architecture/media-and-storage.md) |
| TRV | [travelers-trips-and-sharing.md](../architecture/travelers-trips-and-sharing.md) |
| PRV | [privacy-and-security.md](../architecture/privacy-and-security.md) |
| AI | [ai-search-and-mcp.md](../architecture/ai-search-and-mcp.md) |
| LOC | [localization-geography-and-accessibility.md](../architecture/localization-geography-and-accessibility.md) |
| INF | [infrastructure-and-integrations.md](../architecture/infrastructure-and-integrations.md) |
| PWA | [pwa-and-offline-storage.md](../architecture/pwa-and-offline-storage.md) |
| ENV | [local-environment.md](../development/local-environment.md) |
| DEP | [dependencies-and-compatibility.md](../development/dependencies-and-compatibility.md) |
| TST | [testing-and-quality-gates.md](../development/testing-and-quality-gates.md) |
| DPL | [deployment-and-configuration.md](../operations/deployment-and-configuration.md) |
| QSM | [queues-scheduler-and-monitoring.md](../operations/queues-scheduler-and-monitoring.md) |
| BRL | [backup-restore-and-data-lifecycle.md](../operations/backup-restore-and-data-lifecycle.md) |

"Ready: X" means the question must be resolved before X becomes Ready. "First affected" means the earliest listed issue in graph order that reaches readiness.

## 3. Open-question register

Every entry below has status **Open — unresolved**. Proposals previously discussed for any entry are proposals, not decisions; none is recorded as approved.

### 3.1 Foundation, tooling and packages

| ID | Subject — exact unresolved choice | Source evidence | Invariant to preserve | Docs | Direct issues | Class | Resolution point / blocking condition | Related | Status |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| OQ-01 | PostgreSQL version and confirmation of required features (PostGIS, pgvector, unaccent, `NULLS NOT DISTINCT`) | SPEC L30, L216, L266, L386 | PostgreSQL only; required extensions; NULLS NOT DISTINCT buckets | OVR, INF, ENV, DEP | S0-T03 | B | Ready: S0-T03 | VER-03, VER-13 | **Resolved** (D23 / S0-T03 — PostgreSQL **18.x** baseline; live extension and capability checks remain **manual (PostgreSQL)**) |
| OQ-02 | Redis version and PHP client | SPEC L30, L293 | Redis for cache, queues, sessions, permission cache with separated databases and prefixes | INF, ENV, DEP | S0-T04 | B | **Resolved (D27, S0-T04):** [decision-traceability.md §8.16](decision-traceability.md#816-oq-02-redis-baseline-d27-s0-t04) | VER-04, VER-16 | Resolved |
| OQ-03 | CI platform | SPEC L386; TPL C7 | Automated CI runs on PHP 8.3 with SQLite in-memory and in-process drivers and never contacts PostgreSQL or Redis; PostgreSQL and Redis behaviour stays an operator manual check (P-D49, which supersedes the historical "isolated PostgreSQL and Redis; never SQLite" invariant). Platform resolved by D45; workflow established by S0-T08 | OVR, TST | S0-T08 | B | **Resolved (D45, S0-T08):** [decision-traceability.md §8.21](decision-traceability.md#821-continuous-integration-platform-and-verification-boundary-d45d48-s0-t08) | VER-04 | **Resolved** (D45 — GitHub Actions on GitHub-hosted Linux runners; workflow `.github/workflows/ci.yml`, [testing-and-quality-gates.md §5.8](../development/testing-and-quality-gates.md#58-continuous-integration-s0-t08)). The required real CI runs on the platform remain **pending operator verification** (D47) |
| OQ-04 | Blueprint licensing and the installed Boost guideline/contract strategy | TPL PROJECT SETTINGS, C5, C14; P-D25 | Blueprint is expected tooling; licensing never blocks unrelated resolution or CI; mandatory verification is never silently waived; an alternative needs an explicit gate decision before affected acceptance | INF, DEP, TST | S0-T07 | B | Ready: S0-T07. Alternative verification: decided before acceptance of any issue whose scope freeze requires Blueprint | RISK-02 | **Resolved for S0-T07 (D41, D42):** [decision-traceability.md §8.19](decision-traceability.md#819-boost-contract-guideline-and-blueprint-availability-d41-d42-s0-t07) — contract installed as a Boost custom guideline (with the D44 MCP safety amendment, [§8.20](decision-traceability.md#820-boost-mcp-safety-strategy-d44-s0-t07): live MCP disabled by default); Blueprint **not installed** (licensed availability limitation, activation pending operator licensing). The P-D25 alternative-verification component stays **Open** for each issue whose scope freeze requires Blueprint |
| OQ-05a | Mail-log package | SPEC L376, L297 | Mail logs keep metadata, not sensitive bodies | INF, DM, QSM | S6-T06 | B | Ready: S6-T06 | OQ-42 | Open |
| OQ-05b | Magic-link / passwordless package | SPEC L376, L111 | Tokens hashed, short-lived, single-use, purpose-bound; none in outbox payloads | IDN, DM | S1-T09 | B | Ready: S1-T09 | OQ-42 | Open |
| OQ-05c | Authentication event-log package | SPEC L376, L111 | No IP or user agent; covers every method (S1-T10) | IDN, DM | S1-T10 | B | Ready: S1-T10 | VER-15 | Open |
| OQ-05d | Administrative impersonation approach | SPEC L376; P-D19; A-06 | Conditional capability; never through MCP (L308); evaluation may approve, reject or defer | INF, DEP | S6-T13, S6-T17 | B | S6-T13: **not blocked** — the approach is its outcome. S6-T17: Ready only after an approved approach, and only if activated | OQ-29 | Open |
| OQ-05e | Environment-indicator package | SPEC L310, L376 | Marks non-production without exposing secrets | INF, DPL | S6-T08 | B | Ready: S6-T08 | — | Open |
| OQ-05f | PWA package or implementation approach | SPEC L376, L301–306 | One PWA; cache exclusions; P-D12 | PWA, DEP | S6-T14 | B | Ready: S6-T14 | VER-19 | Open |
| OQ-25 | Model-cache package compatibility and invalidation behaviour | SPEC L354 ("test invalidation"), L295 | Model caching only on public, reference and AI-read models; off in panel and privileged requests | INF, DEP | S6-T02 | C | Verified before S6-T02 acceptance; does not block Ready | OQ-25b | Open |
| OQ-26 | GeoLite2 licensing and refresh | SPEC L158, L360, L423 | Local, transient, city-level; no remote IP API; no stored IP or location | LOC, INF, QSM | S6-T09 | B | Ready: S6-T09 | — | Open |
| OQ-27 | Hosting, secret management and worker supervision | SPEC L293, L423 | Secrets in env only; supervised workers; timeouts shorter than `retry_after` | OVR, INF, DPL, QSM | S6-T03, S6-T16, S7-T05 | B | Ready: S6-T03 (first affected) | — | Open |
| OQ-29 | Review criteria for the Watchdog and Facehash evaluations | SPEC L310, L374–375; A-06 | Defines what the evaluations examine without approving either capability in advance; Watchdog read-only until reviewed | INF, DEP | S6-T11, S6-T12 | B | Ready: S6-T11 and S6-T12 (criteria only, not outcomes) | OQ-13, RISK-08 | Open |
| OQ-30 | Webhook plugin signing, approved-host and redirect behaviour | SPEC L297, L366 | HMAC over timestamp, body and event ID; HTTPS, approved hosts, no private IPs, safe redirects | INF, QSM | S6-T05 | B | Ready: S6-T05 | — | Open |
| OQ-31 | Failed-job and job-monitor persistence | SPEC L365, L293 | Visible failures; Redis is not a system of record | INF, DM, QSM | S0-T04, S6-T03 | B | **Resolved (D28, S0-T04):** PostgreSQL `failed_jobs` with Laravel `database-uuids` provider for failed-job persistence; future job-monitor persistence on PostgreSQL per [decision-traceability.md §8.17](decision-traceability.md#817-oq-31-failed-job-persistence-d28-s0-t04). Package install, monitor schema and Admin UI remain **S6-T03** (deferred implementation, not an open persistence decision) | OQ-53 | Resolved |
| OQ-32 | Abuse-protection package privacy behaviour (disposable email, honeypot) | SPEC L371 ("no IP persistence"), L134 | No unapproved persistent IP or user-agent storage | IDN, PRV | S1-T06 | C | Verified before S1-T06 acceptance | — | Open |
| OQ-35 | Consent-gated analytics provider selection | SPEC L373, L306 | No tracker without valid consent | INF | S6-T10 | B | Ready: S6-T10 | OQ-44b-ANA | Open |
| OQ-38 | Feature-flag mechanism | SPEC L380 | Analytics, auth and security plugins enabled one at a time behind flags | OVR, INF, DEP | S1-T06, S1-T07, S1-T08, S1-T09, S6-T10 | B | Ready: S1-T06 (first affected) | — | Open |
| OQ-53 | Laravel skeleton migration ownership (users, password reset, notifications, failed jobs, cache/queue/session tables) | SPEC L111, L293; DM §7.6 | Cache, queue and sessions are Redis-backed; no database replacement | OVR, DM, ENV | S0-T02 (disposition recorded), S0-T04, S1-T01, S1-T06 | B | **Resolved (D16, S0-T02):** [decision-traceability.md §8.14](decision-traceability.md#814-oq-53-skeleton-migration-disposition-d16-s0-t02); [S0-T02 OQ-53 / D16 matrix](../issues/stage-0/S0-T02-laravel-application-skeleton.md#oq-53--d16--skeleton-migration-disposition-recorded) | OQ-31 | Resolved |

### 3.2 Identity and access

| ID | Subject — exact unresolved choice | Source evidence | Invariant to preserve | Docs | Direct issues | Class | Resolution point / blocking condition | Related | Status |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| OQ-07 | Admin Google-domain whitelist and its configuration | SPEC L117, L130 | Verified whitelisted domain; existing accounts only | IDN | S1-T07 | B | Ready: S1-T07 | — | Open |
| OQ-28 | Production admin authentication hardening | SPEC L133; A-07 | The decision must result in actual enforcement and verification; a written decision alone is insufficient | IDN, DPL | S7-T04 | B | Ready: S7-T04; enforcement verified before release | — | Open |
| OQ-36 | Recent-authentication verification window | SPEC L124 | Sensitive system actions recheck recent authentication | IDN | S1-T06, S1-T13 | B | Ready: S1-T06 (first affected) | — | Open |
| OQ-45 | Required security and business activity-event catalog | SPEC L206; P-D17 | Explicit business events only, not every save; append-only | IDN, MOD, DM | S1-T03, S1-T11, S1-T13, S1-T14, S3-T04 | B | Ready: S1-T14 (first affected). If registration requires an activity event, the optional edge S1-T11 → S1-T14 applies | VER-15 | Open |
| OQ-46 | Redis-backed session revocation mechanism | SPEC L136, L399 | Revocation on role, type or status change and on account deletion; authorization fails closed — a delayed or failed Redis invalidation never grants stale elevated access | IDN, PRV | S1-T06, S1-T13, S3-T04, S4-T11 | B | Ready: S1-T06 (first affected; establishes the mechanism). S1-T13 (role and type changes), S3-T04 (business status changes such as suspension) and S4-T11 (account deletion) are direct consumers that invoke revocation; each needs the resolved mechanism at its own Ready. Issues that merely depend on these are blocked by inheritance, not directly | VER-16 | Open |
| OQ-50 | Admin support-metadata field sets | SPEC L89, L121, L332 | Admin authority does not justify exposing traveler data | IDN, FIL, TRV, PRV | S1-T13, S4-T01, S4-T02, S4-T03, S4-T05 | B | Ready: each listed issue's admin traveler surface | — | Open |
| OQ-51 | Actor anonymization mechanism | SPEC L206 | Erased actors anonymized in logs | DM, PRV, BRL | S1-T14, S4-T11 | B | Ready: S1-T14 (first affected) | VER-15 | Open |

### 3.3 Catalog, taxonomy and localization

| ID | Subject — exact unresolved choice | Source evidence | Invariant to preserve | Docs | Direct issues | Class | Resolution point / blocking condition | Related | Status |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| OQ-06 | `DestinationCode` labels, colours and icon | SPEC L158 | Eight codes, fixed order, DB CHECK, no destinations table | LOC, DM | S1-T16 | B | Ready: S1-T16 | — | Open |
| OQ-08 | `businesses.publication_state` values and coordination with admission | SPEC L109, L168 | Admission status and profile publication are separate and coordinated | CAT, MOD, DM | S1-T17, S2-T07, S3-T04, S3-T07 | B | Ready: S1-T17 (first affected) | — | Open |
| OQ-11a | `availability_status` values | SPEC L142–150, L186 | Availability on the instant-edit allowlist | CAT, DM | S2-T06, S2-T08, S2-T09, S2-T10, S2-T11, S3-T06, S3-T07 | B | Ready: S2-T06 (first affected) | OQ-17 | Open |
| OQ-11b | `price_basis` values | SPEC L144 | Integer minor units | CAT, DM | S2-T09 | B | Ready: S2-T09 | — | Open |
| OQ-11c | `discount_type` values | SPEC L146 | Discount and amount fields must agree | CAT, DM | S2-T11 | B | Ready: S2-T11 | OQ-55e | Open |
| OQ-11j | Category icon and colour representation | SPEC L154 | Optional fields | CAT, DM | S1-T17, S2-T03 | B | Ready: S1-T17 (first affected) | — | Open |
| OQ-12 | Recurrence format and materialization horizon | SPEC L148, L150 | Concrete occurrences; unique (event_id, start_at) | CAT, LOC, DM | S2-T10 | B | Ready: S2-T10 | — | Open |
| OQ-39 | Registration fields and business address fields | SPEC L109 | `summary` and `description` NOT NULL; never made nullable; no invented default content | IDN, CAT, DM | S1-T11, S1-T17 | B | Ready: S1-T17 (first affected) | OQ-47 | Open |
| OQ-40 | Initial taxonomy and accessibility-feature data source | A-08; CAT §4.9 | S1-T11 is the first real business-category consumer; factories support isolated tests but do not establish production data; no invented seed values; not all deferred to Stage 7 | CAT, DM, DPL | S1-T11, S2-T03, S2-T05, S2-T08, S2-T09, S2-T10, S2-T11, S7-T05 | B | Ready: S1-T11 for business categories; each other taxonomy by its first consumer | — | Open |
| OQ-47 | What a pending business may edit before approval | SPEC L77, L109 | Pending businesses reach only application, profile and submission screens | IDN, MOD, FIL | S1-T11, S2-T07, S3-T04 | B | Ready: S1-T11 (first affected) | OQ-39 | Open |
| OQ-54 | Exact representation and normalization of non-user locale columns | SPEC L42, L105, L272, L279 | Content languages es/en/fr; embeddings per published content locale; no single storage domain preselected | DM, LOC, AI | S4-T02, S4-T05, S5-T01, S5-T05, S5-T07 | B | Ready: S4-T02 (first affected schema owner) | OQ-60 | Open |
| OQ-63 | Tag active-state representation and in-use deletion (P-D43): whether and how the selected package represents active and inactive tags; how permitted selection excludes disallowed or inactive tags; what happens when an administrator deletes an in-use tag; whether package extensions or schema changes are needed | SPEC L156; S2-T04 intake findings | Authorized administrator tag management; businesses select only existing permitted tags; server-side validation of forged identifiers and invalid types; source tag-type boundaries; sensitive preferences never stored as lifestyle tags; no accidental deletion of catalog content; no unapproved tag column, pivot or competing dictionary, and no unapproved seeding; package discovery and upstream migration inspection at intake | CAT, DM | S2-T04 | B | Before S2-T04 becomes Ready for the affected implementation | VER-02 | Open |

### 3.4 Moderation, media and eligibility

| ID | Subject — exact unresolved choice | Source evidence | Invariant to preserve | Docs | Direct issues | Class | Resolution point / blocking condition | Related | Status |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| OQ-09 | Workflow for admin-authored content and public places | SPEC L140, L176 | An admin never reviews their own submission; this question cannot authorize a self-review bypass | MOD, CAT | S3-T03, S3-T05 | B | Ready: S3-T03 (first affected) | — | Open |
| OQ-10 | Slug redirect mechanism | SPEC L140 | Slugs stable after publication; no redirect table approved | MOD, CAT, DM | S3-T13 | B | Ready: S3-T13 | — | Open |
| OQ-13 | Avatar storage and moderation; generated-avatar precedence | SPEC L120, L197, L310 | Own avatar only; generated avatars from a non-identifying seed, never the email | MED, DM | S3-T08, S4-T07, S6-T19 | B | Storage and moderation: Ready: S3-T08 (first affected). Generated-avatar precedence is an **outcome** of the S6-T12 evaluation (which it does not block) and gates only S6-T19, if activated | OQ-29 | Open |
| OQ-14a | Bunny private-zone and region availability; conditional additional S3 disk | SPEC L34, L358–359; P-D19 | The S3-compatible adapter is not an approved Bunny replacement; a material storage substitution needs separate approval | MED, INF, DEP | S3-T09 | B | Ready: S3-T09; may require a separately approved scope change (no graph edge) | VER-12 | Open |
| OQ-14b | Secure media-promotion protocol and concurrency protection | SPEC L73, L202; A-04; B1-F05 | Private staging; shared subject/media concurrency protection; atomic approved references; external processing outside DB transactions; compensation; no direct-URL exposure; no eligibility before media safety | MED, MOD | S3-T05, S3-T06, S3-T09, S3-T13 | B | Ready: S3-T09 (first affected) | VER-12, OQ-52 | Open |
| OQ-17 | `PublishedCatalog` date and availability eligibility rules, and (refinement P-D43) related-record eligibility: a related catalog record that was valid when referenced and later becomes ineligible, as distinct from an invalid cross-owner reference at creation or update, from the parent record's own eligibility and from exposure of the now-ineligible related record | SPEC L79, L144 | One eligibility projection for every public reader; invalid cross-owner references refused at creation or update; no data of an ineligible related record is exposed; no temporary ownership or public-eligibility bypass; the parent record's behaviour stays unresolved until decided | MOD, OVR, CAT | S3-T05, S3-T07 | B | Ready: S3-T07 (first affected) | OQ-11a | Open |
| OQ-21 | Business-account closure lifecycle | A-07 | Not invented under traveler erasure; distinct from admission, rejection and suspension | MOD, PRV | S3-T04, S4-T11 | B | Resolved or explicitly deferred before S3-T04 becomes Ready | — | Open |
| OQ-25b | Eligibility-safe caching and invalidation mechanism | SPEC L184, L272, L295; B1-F08 | Stale cached results never bypass suspension, unpublication or access restrictions | MOD, AI, INF | S3-T04, S3-T07, S3-T13, S6-T02, S7-T01, S7-T02, S7-T04 | B | Before the affected eligibility or caching contract is implemented: Ready: S3-T07 (first affected); S7 issues verify | OQ-25, OQ-43 | Open |
| OQ-37 | When the `business_signup` request is created (registration or application submission) | SPEC L170 | No temporary admission table or competing mechanism | MOD, IDN, DM | S1-T11, S1-T18, S3-T04 | B | Ready: S1-T18 (first affected) | — | Open |
| OQ-43 | Outbox status lifecycle, unregistered and late consumers, retention, deduplication, and mapping of reinstatement, profile, taxonomy, accessibility and AI-approved-note changes onto source events | SPEC L297; A-01; A-07; B1-F08 | Only the five source event names; events never silently discarded; at-least-once processing, never exactly-once external delivery | INF, AI, MOD, QSM | S1-T19, S3-T04, S3-T05, S3-T06, S3-T12, S3-T13, S5-T03, S5-T05, S6-T02, S6-T04, S6-T05, S6-T06 | B | Lifecycle: Ready: S1-T19. Each mapping: Ready of its producer or consumer | OQ-11h, OQ-42 | Open |
| OQ-52 | Approval payload and association decisions, in five independently timed components (refinement P-D43): (1) initial `approval_requests` schema and permitted `schema_version` representation; (2) update payload schema, allowlists and validation; (3) staged relation changes for update requests; (4) permitted media associations for payload-less sign-up and first-publication requests; (5) validation and application of approved media references | SPEC L170, L190; B1-F05 | Payload is update-only; no payload use invented for sign-up or first publication; S1-T18 selects no later association algorithm; S3-T10 owns staged relation changes; no added issue or dependency edge | MOD, MED, DM | S1-T18, S3-T03, S3-T05, S3-T06, S3-T09, S3-T10 | B | Each component before its own first affected implementation: component 1 Ready: S1-T18; component 2 Ready: S3-T03; component 3 Ready: S3-T10; components 4 and 5 Ready of their first consumer (S3-T09 may consume them before S3-T03 executes) | OQ-14b | Open |
| OQ-56 | Moderated-update concurrency versus concurrent availability-only instant edits | SPEC L168, L180, L186, L398; B1-F01 | Stale versions rejected; newer edits never silently overwritten; approval never overwrites instant-edited availability; no stale-version merge or extra version field authorized | MOD, DM, OVR | S2-T06, S3-T03, S3-T05, S3-T06, S3-T13 | B | Before the first affected issue establishes versioning behaviour: Ready: S2-T06. Stage 7 release verification consumes the approved decision; it does not reopen it | Stage 7 functional verification | Open |
| OQ-59 | Reapplication and resubmission after rejection | SPEC L168, L95; B1-F02 | Rejection-by-kind contract; no direct rejected-to-approved transition | MOD | S3-T04, S3-T05 | B | Ready: S3-T04 (first affected) | — | Open |
| OQ-61 | Restore and republication workflow (P-D42, P-D43): whether republication reuses `publish` (a candidate only); how a restore action relates to an approval request; the action sequence; state and authorization guards; rejection semantics for previously published archived content; concurrency and open-request handling; request and payload constraints | SPEC L168, L170, L206; MOD §5.6 | The three request kinds (`business_signup`, `publish`, `update`) and every approval safeguard preserved; no fourth kind or additional approval mechanism; self-review absolute; auditing and outbox behaviour; immediate database-backed eligibility; media and related-record safeguards; restoration alone never bypasses publication approval; first-publication rejection semantics not assumed. A schema amendment, if the decision needs one, is assessed before the affected schema owner (S1-T18 where applicable) | MOD | S3-T03, S3-T13 | B | Before S3-T03's affected lifecycle and handler decisions and before S3-T13 implementation; unrelated S3-T03 behaviour does not wait on it | OQ-56, OQ-20b | Open |
| OQ-62 | Approval-request supersession (P-D43): when a newer request supersedes an existing one; which actor or system process may trigger it; which states are affected; atomicity and concurrency; interaction with the one-open-request uniqueness constraint; required audit evidence | MOD state table (supersession assigned to S3-T03) | Source states and the one-open-request-per-(approvable, kind) constraint preserved; supersession is distinct from stale `base_version` rejection, explicit withdrawal, rejection, resubmission after withdrawal, and reapplication or resubmission after rejection; not every newer request supersedes; OQ-56 stale handling is not a complete answer | MOD | S3-T03 | B | Before S3-T03 becomes Ready for the affected lifecycle behaviour | OQ-56 | Open |

### 3.5 Travel, privacy and lifecycle

| ID | Subject — exact unresolved choice | Source evidence | Invariant to preserve | Docs | Direct issues | Class | Resolution point / blocking condition | Related | Status |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| OQ-11e | `pace` and `party_type` values | SPEC L214 | Optional profile fields | TRV, DM | S4-T07 | B | Ready: S4-T07 | — | Open |
| OQ-11f | `SensitiveDiet` and allergy code list | SPEC L214 | Encrypted, consent-gated | PRV, DM | S4-T07 | B | Ready: S4-T07 | OQ-23 | Open |
| OQ-11k | `privacy_requests.status` values | SPEC L240 | Restricted access; case notes redacted | PRV, DM | S4-T10 | B | Ready: S4-T10 | — | Open |
| OQ-19 | `traveler_profiles.learned` semantics | SPEC L214 | Default `{}`; no sensitive classification without consent (L260) | TRV, DM | S4-T07 | B | Ready: S4-T07 | — | Open |
| OQ-20a | Retention durations for each log and for backups (two separable decisions) | SPEC L111, L206, L256 | Minimal, restricted, encrypted, short documented retention; no IP or user agent in auth and audit logs; no invented duration | PRV, BRL, IDN | S1-T10, S1-T14, S3-T02, S6-T06, S6-T07 | B | **Log retention:** decided per log by its first owner — S1-T14 (activity log), S1-T10 (authentication log), S3-T02 (field audits), S6-T06 (mail log) — at that owner's Ready. **Backup retention:** Ready: S6-T07. Backup retention is never a prerequisite of the logging issues | OQ-34, OQ-41, VER-15 | Open |
| OQ-20b | Integrity and legal holds | SPEC L240, L254 | Archived trash purged after 180 days subject to holds | PRV, BRL, MOD | S3-T13, S4-T12 | B | Ready: S3-T13 (first affected) | OQ-34 | Open |
| OQ-20c | Privacy-request due-date rules | SPEC L240, L244 | Legal deadlines validated by counsel | PRV, BRL | S4-T10 | B | Ready: S4-T10 | OQ-34 | Open |
| OQ-20d | Exact voluntary-closure grace period | SPEC L253 ("up to 30 days") | Reversible grace no longer than 30 days | PRV, BRL | S4-T11 | B | Ready: S4-T11 | OQ-34 | Open |
| OQ-22 | Privacy-request ownership semantics and claim effects | SPEC L240 | No XOR constraint assumed on `privacy_requests` | PRV, TRV, DM | S4-T09, S4-T10 | B | Ready: S4-T10 (first affected) | — | Open |
| OQ-23 | Need-stat increment, bucket composition and rollup | SPEC L216 | Anonymous; buckets under 10 hidden; UNIQUE bucket NULLS NOT DISTINCT; exact composition unresolved | PRV, DM, QSM | S4-T08, S6-T04 | B | Ready: S4-T08 (first affected) | VER-13 | Open |
| OQ-24 | Guest-claim effects on consents and share tokens | SPEC L228, L238 | Consent ledger append-only evidence; only authorized data transfers | TRV, PRV | S4-T09 | B | Ready: S4-T09 | OQ-24b | Open |
| OQ-24b | Idempotent claim retry versus replay of an invalidated guest credential | SPEC L78, L399; B1-F03 | Single use; same traveler's retry succeeds idempotently; replay after invalidation transfers and reveals nothing; no new journal, field or algorithm preselected | TRV, IDN | S4-T09 | B | Ready: S4-T09 | OQ-24 | Open |
| OQ-34 | Legal privacy review | SPEC L244 | Engineering baseline, not certification; no legal compliance claimed | OVR, PRV, BRL | S7-T02 | B | **Full launch review:** release gate (S7-T02), never a prerequisite of earlier issues. **Specific legal inputs:** required only where a grounded privacy decision needs them — through OQ-20a (log and backup retention), OQ-20c (request deadlines, S4-T10), OQ-20d and statutory erasure (S4-T11) and OQ-58 (sensitive preferences in owner exports, S4-T10) — before the affected behaviour's issue becomes Ready | OQ-20a, OQ-20c, OQ-20d, OQ-58, RISK-09 | Open |
| OQ-41 | Deletion replay after backup restoration | SPEC L256; A-07 | Restored snapshots never re-expose erased data; no journal, ledger, table or storage system preselected | PRV, BRL | S4-T11, S4-T12, S6-T07, S6-T16 | B | Ready: S4-T11 — a Stage 4 erasure-design prerequisite, not deferred to Stage 6 | VER-10 | Open |
| OQ-48 | Offline purge and expiry mechanism | SPEC L305 | Purge on logout, owner switch, deletion and claim; TTL; server-side deletion applied when the application next executes with a connection (SPEC "next connection") | PWA, BRL | S6-T15 | B | Ready: S6-T15 | VER-19, RISK-05 | Open |
| OQ-58 | Encrypted sensitive preferences in verified owner access and export requests | SPEC L214, L240, L260, L401; B1-F11 | Unconditional administrator exclusion; owner isolation; authorized request handling | PRV, DM | S4-T10 | B | Ready: S4-T10 (coordinated with S4-T07 and OQ-34) | OQ-34 | Open |

### 3.6 AI, search and integrations

| ID | Subject — exact unresolved choice | Source evidence | Invariant to preserve | Docs | Direct issues | Class | Resolution point / blocking condition | Related | Status |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| OQ-11g | `topic_code` taxonomy | SPEC L266 | Questions classified transiently; free text discarded | AI, DM | S5-T07 | B | Ready: S5-T07 | OQ-60 | Open |
| OQ-11h | `outbox_events.status` values | SPEC L297 | Reliable post-commit processing | INF, DM, QSM | S1-T19 | B | Ready: S1-T19 | OQ-43 | Open |
| OQ-15 | Embedding models, dimensions and profiles | SPEC L264, L272–273 | Vectors from different profiles never compared; config verified before index creation | AI, DM | S5-T05 | B | Ready: S5-T05 | VER-07, OQ-01 | Open |
| OQ-16 | Full-text column ownership and search configurations | SPEC L271 | Trigger-maintained tsvector columns for es/en/fr; GIN | AI | S5-T04 | B | Ready: S5-T04 | — | Open |
| OQ-18 | MCP token mechanism and persistence | SPEC L308 | Per-admin, revocable, scoped, expiring; allowlist not bypassable | AI, DM | S5-T08 | B | Ready: S5-T08 | — | Open |
| OQ-33 | Provider contractual and data-handling review (processing region, retention, training controls) for OpenAI and Gemini | SPEC L258, L273; A-07 | Mandatory before authorized real catalog embedding processing; a Phase 1 requirement; mocks do not establish acceptance; no real provider calls in PRE-003 | AI, PRV, DPL | S5-T02, S5-T05 | B | Recorded by S5-T02; required before any authorized real external processing by S5-T05 | RISK-06 | Open |
| OQ-42 | Authentication mail delivery and whether it uses the outbox | SPEC L297; A-01 | Does not relocate the S1-T19 outbox; tokens and sensitive notification payloads never in `safe_payload` | IDN, INF, QSM | S1-T06, S1-T09, S6-T06 | B | Ready: S1-T06 (first affected) | OQ-43 | Open |
| OQ-49 | `widget_id` FK delete behaviour | SPEC L236 | Additive nullable FKs in Stage 5 | DM, AI | S5-T01 | B | Ready: S5-T01 | — | Open |
| OQ-57 | Provider/model provenance visibility, export and backup treatment | SPEC L232, L234, L264, L279, L333; B1-F10 | Source-required provenance fields kept; provider/model selection environment-only; secrets never exposed; no visibility or redaction policy preselected | PRV, AI, INF, DPL, BRL | S4-T05, S4-T10, S5-T02, S5-T05, S6-T01, S6-T07 | B | Ready: S4-T05 (first affected). Release verification (S7-T02, S7-T04) consumes the approved decision; it does not reopen it | — | Open |
| OQ-60 | `question_logs` bucket column composition and low-count suppression threshold | SPEC L255, L266; B1-F06 | Aggregate only; UNIQUE bucket NULLS NOT DISTINCT; low counts suppressed (L255) — SPEC sets **no** numeric threshold, and the need-statistics threshold of 10 (L216, L251) is not transferred | AI, DM, PRV | S5-T07 | B | Ready: S5-T07 (with OQ-11g, OQ-54) | VER-13 | Open |

### 3.7 Settings

OQ-44b is the parent of the seven class entries; settings keys are introduced by their first actual consumers, never all at once in the Settings cluster, and privacy settings are not deferred to S4-T12 (A-05).

| ID | Subject — exact unresolved choice | Source evidence | Invariant to preserve | Docs | Direct issues | Class | Resolution point / blocking condition | Related | Status |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| OQ-44a | Settings audit mechanism | SPEC L279 | Settings mutations audited; no secrets in settings | INF | S6-T01 | B | Ready: the first issue that performs an audited settings mutation, and S6-T01. If it requires field auditing, the optional edge S6-T01 → S3-T02 applies | — | Open |
| OQ-44b-LOC | Localization settings fields | SPEC L279 | Default `es`, fallback `en`, content languages es/en/fr | INF, LOC | S1-T11, S1-T12 | B | Ready: S1-T12 (first affected) | — | Open |
| OQ-44b-MOD | Moderation settings fields | SPEC L279 | No invented keys or defaults | INF | S3-T03 | B | Ready: S3-T03 | — | Open |
| OQ-44b-MED | Media settings fields (including pixel and size limits) | SPEC L200, L279 | Oversized pixel counts rejected | INF, MED | S3-T08 | B | Ready: S3-T08 | — | Open |
| OQ-44b-PRV | Privacy settings fields | SPEC L279; A-05 | Delivered incrementally by Stage 4 first consumers | INF, PRV | S4-T01, S4-T04, S4-T05, S4-T06, S4-T10 | B | Ready: S4-T01 (first affected) | — | Open |
| OQ-44b-AI | Non-secret AI settings fields | SPEC L279 | No provider/model selection or secret in settings | INF, AI | S5-T02 | B | Ready: S5-T02 | OQ-57 | Open |
| OQ-44b-ANA | Analytics settings fields | SPEC L279 | Public analytics IDs may be settings; consent applies | INF | S6-T10 | B | Ready: S6-T10 | OQ-35 | Open |
| OQ-44b-GEN | General settings fields | SPEC L279 | No invented keys | INF | S6-T01 | B | Ready: S6-T01, unless an earlier consumer is identified | — | Open |

### 3.8 Physical database representations

OQ-55 is the parent of these entries (OQ-55a…OQ-55h) ([DM §3.6](../architecture/data-model.md#36-unresolved-physical-representations-oq-55)). Explicit source types are not reopened.

| ID | Subject — exact unresolved choice | Source evidence | Invariant to preserve | Docs | Direct issues | Class | Resolution point / blocking condition | Related | Status |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| OQ-55a | Physical ULID representation | SPEC L43, L105 | Unique, immutable public ULID on externally addressable records; `event_id` ULID | DM | S1-T01, S1-T17, S1-T18, S1-T19, S2-T03, S2-T05, S2-T06, S2-T08, S2-T09, S2-T10, S2-T11, S3-T08, S4-T01, S4-T02, S4-T03, S4-T05, S4-T10, S5-T01 | B | **Resolved (D52, S1-T01):** `char(26)` lowercase Crockford base32 ULID with a format CHECK and a unique constraint; assigned at insert, immutable ([decision-traceability.md §8.22](decision-traceability.md#822-stage-1-entry-and-canonical-user-identity-d49d54-s1-t01)) | — | Resolved |
| OQ-55b | Width of monetary minor-unit integers | SPEC L164 | Integer minor units; explicit source types preserved | DM, LOC | S2-T01, S2-T09, S2-T10, S2-T11, S4-T02, S4-T07 | B | Ready: S2-T01 (first affected value-type contract) | — | Open |
| OQ-55c | Width of positions, sort orders, attempts and similar integers (field-to-owner map in DM §3.6) | SPEC L140–297 | Source-defined `bigint` counters and fixed types not reopened | DM | S1-T17, S1-T19, S2-T03, S2-T05, S2-T09, S4-T02, S4-T05, S4-T07, S5-T01, S5-T05 | B | Ready: each field's table owner | — | Open |
| OQ-55d | Elevation representation | SPEC L109, L142–148 | Optional altitude | DM, LOC | S1-T17, S2-T08, S2-T09, S2-T10 | B | Ready: S1-T17 | — | Open |
| OQ-55e | Discount-value representation | SPEC L146 | Discount and amount agree | DM | S2-T11 | B | Ready: S2-T11 (with OQ-11c) | OQ-11c | Open |
| OQ-55f | Policy-version representation | SPEC L238 | Recorded with each consent decision | DM, PRV | S4-T06 | B | Ready: S4-T06 | — | Open |
| OQ-55g | Trip-item civil-time representation | SPEC L224 | Local times interpreted with an IANA timezone | DM, TRV | S4-T02 | B | Ready: S4-T02 | — | Open |
| OQ-55h | Application-owned `bigint` identity generation: `GENERATED ALWAYS` versus `GENERATED BY DEFAULT` (P-D43) | SPEC L105 (`bigint` identity `id`); DM §4.1 (all 31 application-owned tables) | Source-defined `bigint` identifiers preserved; internal `id` distinct from the public ULID (OQ-55a, decided separately); explicit source types not reopened; package-owned migrations not changed without package verification; coordinated with OQ-53 for any kept skeleton migration; later owners apply the recorded answer; each owner verifies its identity columns manually on PostgreSQL; no dependency on S1-T16 | DM | S1-T01, S1-T17, S1-T18, S1-T19, S2-T03, S2-T05, S2-T08, S2-T09, S2-T10, S2-T11, S4-T01, S4-T02, S4-T03, S4-T05, S4-T06, S4-T07, S4-T08, S4-T10, S5-T01, S5-T05, S5-T07 | B | **Resolved (D53, S1-T01):** `GENERATED BY DEFAULT AS IDENTITY` for application-owned `bigint` keys; the skeleton `users.id` is converted ([decision-traceability.md §8.22](decision-traceability.md#822-stage-1-entry-and-canonical-user-identity-d49d54-s1-t01)) | OQ-53, OQ-55a | Resolved |

### 3.9 Inventory

| Count | Value |
| --- | --- |
| Actionable open questions | 96 |
| Parent references | 2 (OQ-44b, OQ-55) |
| Class A | 0 |
| Class B | 94 |
| Class C | 2 (OQ-25, OQ-32) |
| Class D | 0 open questions (risks are tracked in §6) |

Identifiers OQ-11d and OQ-11i do not exist and are not created.

OQ-55h, OQ-61, OQ-62 and OQ-63 were added and OQ-17 and OQ-52 refined under P-D43 ([decision-traceability.md §8.13](decision-traceability.md#813-p-d43-and-p-d44--register-additions-refinements-and-ownership-clarifications)); OQ-60's scope follows P-D34. No other open question was added.

### 3.10 Pending operator decisions (not numbered questions)

These gate-intake decisions are recorded in [decision-traceability.md §7.3](decision-traceability.md#73-pending-operator-decisions). They are **not** numbered open questions, are not counted above, and are not approved. Each blocks readiness only of the behaviour named.

| ID | Pending decision | Readiness boundary | Status |
| --- | --- | --- | --- |
| P-D52 | Credential lifecycle during reversible voluntary account closure (passkey and OAuth identity retention or removal, and what cancellation restores) | S4-T11 FR-04 behaviour | Pending |
| P-D53 | Ownership of the Widgets aggregate-usage relation | The issue that implements the relation (S5-T07 FR-08 until assigned) | Pending |

## 4. Issue-to-question index (direct blockers)

Generated from the register tables above; it lists only **direct** dependence. Annotations: *(C, acceptance only)* — a Class C verification that blocks acceptance, not readiness; *(outcome)* — the issue is a mandatory evaluation that produces the answer and is not blocked by it. Issues not listed have no direct open question; they may still be blocked by inheritance.

<!-- issue-index:start -->
| Issue | Direct open questions |
| --- | --- |
| S0-T03 | OQ-01 |
| S0-T04 | OQ-02, OQ-31 |
| S0-T07 | OQ-04 |
| S0-T08 | OQ-03 |
| S1-T01 | OQ-55a, OQ-55h |
| S1-T03 | OQ-45 |
| S1-T06 | OQ-32 *(C, acceptance only)*, OQ-38, OQ-36, OQ-46, OQ-42 |
| S1-T07 | OQ-38, OQ-07 |
| S1-T08 | OQ-38 |
| S1-T09 | OQ-05b, OQ-38, OQ-42 |
| S1-T10 | OQ-05c, OQ-20a |
| S1-T11 | OQ-45, OQ-39, OQ-40, OQ-47, OQ-37, OQ-44b-LOC |
| S1-T12 | OQ-44b-LOC |
| S1-T13 | OQ-36, OQ-45, OQ-46, OQ-50 |
| S1-T14 | OQ-45, OQ-51, OQ-20a |
| S1-T16 | OQ-06 |
| S1-T17 | OQ-08, OQ-11j, OQ-39, OQ-55a, OQ-55c, OQ-55d, OQ-55h |
| S1-T18 | OQ-37, OQ-52, OQ-55a, OQ-55h |
| S1-T19 | OQ-43, OQ-11h, OQ-55a, OQ-55c, OQ-55h |
| S2-T01 | OQ-55b |
| S2-T03 | OQ-11j, OQ-40, OQ-55a, OQ-55c, OQ-55h |
| S2-T04 | OQ-63 |
| S2-T05 | OQ-40, OQ-55a, OQ-55c, OQ-55h |
| S2-T06 | OQ-11a, OQ-56, OQ-55a |
| S2-T07 | OQ-08, OQ-47 |
| S2-T08 | OQ-11a, OQ-40, OQ-55a, OQ-55d, OQ-55h |
| S2-T09 | OQ-11a, OQ-11b, OQ-40, OQ-55a, OQ-55b, OQ-55c, OQ-55d, OQ-55h |
| S2-T10 | OQ-11a, OQ-12, OQ-40, OQ-55a, OQ-55b, OQ-55d, OQ-55h |
| S2-T11 | OQ-11a, OQ-11c, OQ-40, OQ-55a, OQ-55b, OQ-55e, OQ-55h |
| S3-T02 | OQ-20a |
| S3-T03 | OQ-09, OQ-52, OQ-56, OQ-61, OQ-62, OQ-44b-MOD |
| S3-T04 | OQ-45, OQ-46, OQ-08, OQ-47, OQ-21, OQ-25b, OQ-37, OQ-43, OQ-59 |
| S3-T05 | OQ-09, OQ-14b, OQ-17, OQ-43, OQ-52, OQ-56, OQ-59 |
| S3-T06 | OQ-11a, OQ-14b, OQ-43, OQ-52, OQ-56 |
| S3-T07 | OQ-08, OQ-11a, OQ-17, OQ-25b |
| S3-T08 | OQ-13, OQ-44b-MED, OQ-55a |
| S3-T09 | OQ-14a, OQ-14b, OQ-52 |
| S3-T10 | OQ-52 |
| S3-T12 | OQ-43 |
| S3-T13 | OQ-10, OQ-14b, OQ-25b, OQ-43, OQ-56, OQ-61, OQ-20b |
| S4-T01 | OQ-50, OQ-44b-PRV, OQ-55a, OQ-55h |
| S4-T02 | OQ-50, OQ-54, OQ-55a, OQ-55b, OQ-55c, OQ-55g, OQ-55h |
| S4-T03 | OQ-50, OQ-55a, OQ-55h |
| S4-T04 | OQ-44b-PRV |
| S4-T05 | OQ-50, OQ-54, OQ-57, OQ-44b-PRV, OQ-55a, OQ-55c, OQ-55h |
| S4-T06 | OQ-44b-PRV, OQ-55f, OQ-55h |
| S4-T07 | OQ-13, OQ-11e, OQ-11f, OQ-19, OQ-55b, OQ-55c, OQ-55h |
| S4-T08 | OQ-23, OQ-55h |
| S4-T09 | OQ-22, OQ-24, OQ-24b |
| S4-T10 | OQ-11k, OQ-20c, OQ-22, OQ-58, OQ-57, OQ-44b-PRV, OQ-55a, OQ-55h |
| S4-T11 | OQ-46, OQ-51, OQ-21, OQ-20d, OQ-41 |
| S4-T12 | OQ-20b, OQ-41 |
| S5-T01 | OQ-54, OQ-49, OQ-55a, OQ-55c, OQ-55h |
| S5-T02 | OQ-33, OQ-57, OQ-44b-AI |
| S5-T03 | OQ-43 |
| S5-T04 | OQ-16 |
| S5-T05 | OQ-54, OQ-43, OQ-15, OQ-33, OQ-57, OQ-55c, OQ-55h |
| S5-T07 | OQ-54, OQ-11g, OQ-60, OQ-55h |
| S5-T08 | OQ-18 |
| S6-T01 | OQ-57, OQ-44a, OQ-44b-GEN |
| S6-T02 | OQ-25 *(C, acceptance only)*, OQ-25b, OQ-43 |
| S6-T03 | OQ-27, OQ-31 |
| S6-T04 | OQ-43, OQ-23 |
| S6-T05 | OQ-30, OQ-43 |
| S6-T06 | OQ-05a, OQ-43, OQ-20a, OQ-42 |
| S6-T07 | OQ-20a, OQ-41, OQ-57 |
| S6-T08 | OQ-05e |
| S6-T09 | OQ-26 |
| S6-T10 | OQ-35, OQ-38, OQ-44b-ANA |
| S6-T11 | OQ-29 |
| S6-T12 | OQ-29 |
| S6-T13 | OQ-05d *(outcome)* |
| S6-T14 | OQ-05f |
| S6-T15 | OQ-48 |
| S6-T16 | OQ-27, OQ-41 |
| S6-T17 | OQ-05d |
| S6-T19 | OQ-13 |
| S7-T01 | OQ-25b |
| S7-T02 | OQ-25b, OQ-34 |
| S7-T04 | OQ-28, OQ-25b |
| S7-T05 | OQ-27, OQ-40 |

Issues with no direct open question (12): S0-T01, S0-T05, S0-T06, S1-T02, S1-T04, S1-T05, S1-T15, S2-T02, S3-T11, S5-T06, S6-T18, S7-T03.
<!-- issue-index:end -->

## 5. Deferred verification register

Every VER item is a deferred application or package verification. None has run. "Evidence" is what an issue must report for the item to count as verified.

| ID | Verification | Source requirement | Owning issues | Prerequisites | Method | Evidence required |
| --- | --- | --- | --- | --- | --- | --- |
| VER-01 | Composer resolution and audit | SPEC L340, L380 | S0-T01, each package-owning issue, S7-T04 | Approved target constraints; PHP 8.3 (P-D49; supersedes the PHP 8.4 of L380); a disposable project (L380) | `composer` resolution with stable versions; `composer why-not`; `composer audit`. **S0-T07 portion:** `laravel/boost` v2.11.1 resolved and audited (no advisories); `filament/blueprint` unavailable without credentials and not installed ([dependencies-and-compatibility.md §11.21](../development/dependencies-and-compatibility.md#1121-boost-and-blueprint-tooling-acceptance-s0-t07)). **S0-T08 portion:** CI runs `composer validate --strict`, a locked `composer install`, `composer check-platform-reqs` and `composer audit --locked` (fails on any advisory or abandoned package) on every pull request and push to `main` ([testing-and-quality-gates.md §5.8](../development/testing-and-quality-gates.md#58-continuous-integration-s0-t08)); verified locally on PHP 8.3 (no advisories), hosted run pending operator verification | Resolved versions, audit output, rejected or held packages |
| VER-02 | Actual package migration schemas | SPEC L105, L380; DM §6–§7 | Every package-owning issue | Package installed in an authorized worktree | Upstream migration review against the dictionary | Reviewed migration list and any conflicts |
| VER-03 | PostgreSQL extension support (PostGIS, pgvector, unaccent) | SPEC L30 | S0-T03 (+ later extension-dependent issues) | OQ-01 resolved (D23); operator-approved PostgreSQL 18.x verification environment | **manual (PostgreSQL)**: [postgresql-operator-verification.md](../development/postgresql-operator-verification.md) §1.4–§3 after cherry-pick, plus the S0-T06 `pgsql` test group (§7; skipped on SQLite in agent runs); agents never connect (P-D49). **Not closed** until operator records extension versions | Redacted `pg_extension` / `pg_available_extensions` output; live idempotence via `PostgresExtensionEnabler` (§3) |
| VER-04 | Test and verification isolation for Redis | TPL C7; SPEC L293 | S0-T06, S0-T08, later Redis-dependent issues | OQ-02 resolved for the manual part | Automated (S0-T04): effective test configuration and production-style configuration probes without connections. Automated (S0-T06): fail-closed suite preflight and guards installed before bootstrap (in-process drivers only; Redis manager resolution refused on every attempt; negative runs with forced Redis stores refused before any test) and production-style topology assertions ([testing-and-quality-gates.md §5.5](../development/testing-and-quality-gates.md#55-test-harness-and-postgresql-only-test-group-s0-t06)). Automated (S0-T08): the CI workflow defines no database or cache service and runs the same preflight in a standalone step before `composer quality` ([testing-and-quality-gates.md §5.8](../development/testing-and-quality-gates.md#58-continuous-integration-s0-t08)); verified locally, hosted run log pending operator verification. **manual (Redis), pending:** [redis-operator-verification.md](../development/redis-operator-verification.md) — isolated instance identity; PhpRedis `PING`; logical DB/prefix separation; queue placement; **AC-04 cache-clear isolation mandatory** on an operator-authorized disposable Redis instance (pending until that instance is available; not optional) | S0-T04 implementation report; operator-recorded instance identity |
| VER-05 | Shield multi-panel permission keys | SPEC L124 | S1-T02 | Shield installed | Generated keys and policies across three panels | Key listing; no conflicting policies |
| VER-06 | Livewire and Tailwind compatibility | TPL §2 Filament 5 | S0-T05 | Filament resolved | Installed versions and build. **Verified (S0-T05):** Filament v5.12.5 and Livewire v4.4.12 (resolved by Filament, satisfies 4.x) installed on PHP 8.3; Tailwind CSS 4.3.5 with `@tailwindcss/vite` 4.3.5 and Vite 8.4.2 from the committed `package-lock.json`; `npm ci` and `npm run build` exit 0 ([dependencies-and-compatibility.md §11.19](../development/dependencies-and-compatibility.md#1119-filament-and-frontend-toolchain-acceptance-s0-t05-ver-06)) | Lock versions; successful asset build |
| VER-07 | Laravel AI SDK APIs and package migrations | SPEC L33, L234 | S5-T02, S5-T05 | Package installed; providers mocked | Installed-source API review | Confirmed APIs and migrations |
| VER-08 | WebP output and EXIF/GPS stripping | SPEC L200 | S3-T08 | Image pipeline implemented | Automated tests on sample uploads | Output format, size and stripped metadata |
| VER-09 | Comments package source review | SPEC L367 | S3-T12 | Package selected | Source and migration review | Review record and findings |
| VER-10 | Backup restoration with deletion replay | SPEC L256, L310 | S4-T11 (approved OQ-41 design and erasure-design evidence); S6-T07, S6-T16 (actual restore and replay verification) | S4-T11: approved OQ-41 design only — no backup infrastructure required and no Stage 6 dependency. S6-T07, S6-T16: implemented backups | Erasure-design review (S4-T11); restore and replay rehearsal run by the operator in an approved isolated environment (S6-T07, S6-T16); agents never run real backup or restore commands (P-D49) | Erased data not re-exposed after restore |
| VER-11 | Manual accessibility | SPEC L312, L403 | UI-owning issues, S7-T03 | UI implemented | Manual keyboard, screen-reader, contrast, mobile checks | Per-surface results and failures |
| VER-12 | Bunny adapter behaviour (private zone, promotion) | SPEC L358 | S3-T09 | OQ-14a resolved; authorized test zone | Integration verification | Private access denied; promotion behaviour |
| VER-13 | `NULLS NOT DISTINCT` support | SPEC L216, L266 | S0-T03 (capability baseline); S4-T08, S5-T07 (constraint behaviour on real buckets) | OQ-01 resolved (D23); pgsql skip harness established by S0-T06 (`tests/PostgreSql`, group `pgsql`) | **manual (PostgreSQL)**: S0-T03 capability probe in [postgresql-operator-verification.md](../development/postgresql-operator-verification.md) §5 and the S0-T06 `pgsql` group test (§7); bucket constraint behaviour remains S4-T08 / S5-T07. Agents never connect (P-D49). **Not closed** until operator records SQLSTATE `23505` | Redacted §5 transaction output |
| VER-14 | Settings package compatibility | SPEC L348 | S1-T15, settings consumers | Package installed | Install and settings-class tests | Versions and test results |
| VER-15 | Authentication, activity and audit log privacy | SPEC L111, L206 | S1-T10 (authentication log), S1-T14 (activity log), S3-T02 (field audits) | Packages installed | Configuration review and tests | No IP or user agent persisted; approved redaction boundaries |
| VER-16 | Redis session revocation | SPEC L136 | S1-T06 and revocation consumers | OQ-46 resolved | Automated: fail-closed handling with in-process drivers and a failing fake. **manual (Redis)**: operator checks of real revocation, including failed invalidation (P-D49) | Automated test output; operator-recorded revocation and fail-closed results |
| VER-17 | Shield shortcut restrictions | SPEC L124 | S1-T02 | Shield installed | Configuration and authorization tests | Shortcuts disabled |
| VER-18 | Translatable tabs on Filament 5 | SPEC L350 | S2-T02 | Package installed | Integration and accessibility checks | Working tabs; labels |
| VER-19 | Service-worker exclusions | SPEC L304; P-D12 | S6-T15 | PWA implemented | Automated and manual cache inspection | No excluded route cached, including any share page |

## 6. Risk register

No probabilities, dates or named personnel are recorded.

| ID | Risk | Trigger | Potential consequence | Mitigation requirement | Owner | References | Blocking | Remaining limitation |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| RISK-01 | Early Stage 1 decisions from moved foundations | S1-T17, S1-T18, S1-T19, S1-T14, S1-T15 need decisions earlier than SPEC's sequence | Stage 1 readiness delayed | Resolve their direct OQs before Ready; no temporary mechanisms | Stage 1 gate | OQ-08, OQ-11h, OQ-37, OQ-39, OQ-45, OQ-55a, OQ-55d | Non-blocking (OQs block) | Inherited delay across Stage 1 |
| RISK-02 | Blueprint licensing or availability | Credentialed install fails | Blueprint-dependent verification cannot run | Never bypass licensing; explicit gate decision on any alternative | S0-T07 | OQ-04 | Blocks only affected acceptance | Alternatives need approval |
| RISK-03 | Comments package adoption and source quality | Low adoption (SPEC L367) | Security or maintenance defects | Source review before adoption; replacement only by approval | S3-T12 | VER-09 | Blocks S3-T12 acceptance until reviewed | Upstream maintenance |
| RISK-04 | At-least-once delivery and consumer deduplication | Retries after crashes | Duplicate external effects | Idempotent consumers keyed on `event_id` | S1-T19, consumers | OQ-43 | Non-blocking | Exactly-once not claimed |
| RISK-05 | Disconnected-device cache retention | Device offline during revocation or deletion | Local copy persists until reconnection or TTL | Purge on reconnection; TTL; documented notice | S6-T15 | OQ-48, OQ-34 | Non-blocking | Cannot remotely erase |
| RISK-06 | Dual-provider cost and index drift | Both providers indexed | Cost; one index stale | Readiness reporting; repair; keyword fallback | S5-T05, S5-T06 | OQ-15, OQ-33 | Non-blocking | Provider pricing outside control |
| RISK-07 | Documentation volume and context pressure | Large batches | Inconsistency or omissions | Batched delivery, validation, independent review | PRE-003 batches | — | Non-blocking | Review is sampling, not proof |
| RISK-08 | Rejection or deferral of optional capabilities | Evaluation rejects or defers | Capability absent in Phase 1 | Mandatory evaluation outcome recorded; no dependency on activation | S6-T11…S6-T13 | OQ-05d, OQ-29 | Non-blocking for mandatory release | Feature gap |
| RISK-09 | Legal and accessibility conformance not certified | Launch | Compliance or accessibility gaps | Counsel review (OQ-34); manual accessibility verification (VER-11) | S7-T02, S7-T03 | OQ-34, VER-11 | Blocks release until reviews complete | No certification claimed |
| RISK-10 | Stage-gate exposure from unresolved mandatory blockers | Class B questions unresolved at their resolution points | Stage exit delayed | Track resolution points per issue; resolve before Ready | Stage gates | §3 | Non-blocking itself | Depends on operator decisions |

## 7. Register validation

The register is checked against:

- every OQ and VER identifier referenced in `docs/architecture/` (each resolves to an actionable entry or a recognized parent);
- the approved 94-issue graph (every directly affected issue exists; S3-T01 is not an active issue);
- the absence of invented identifiers.

Validation evidence is reported at each documentation gate; it is not a status recorded here.

## 8. Related documents

[decision-traceability.md](decision-traceability.md) · [issue-driven-development.md](../development/issue-driven-development.md) · [testing-and-quality-gates.md](../development/testing-and-quality-gates.md) · [overview.md](../architecture/overview.md)

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../decision-gate-template.md>
