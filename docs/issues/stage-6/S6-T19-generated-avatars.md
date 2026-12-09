# S6-T19 — Generated avatars

> **Specification status: Draft.** This is a planned issue specification. Nothing it describes is implemented, resolved, installed or verified. Readiness, assignment and progress are not recorded here; the external tracker owns live status.

## Issue identity

| Field | Value |
| --- | --- |
| Planning ID | S6-T19 |
| Title | Generated avatars |
| Repository issue | Unassigned |
| Canonical specification path | `docs/issues/stage-6/S6-T19-generated-avatars.md` |
| Stage or milestone | Stage 6 — [Operations and PWA](../../plans/stage-6-operations-and-pwa.md) |
| Task type | feature |
| Risk tier | Standard |
| Classification | Conditional implementation (CI) |
| Specification approval status | Draft |
| Activation decision (CI only) | Conditional implementation: **active only if S6-T12 approves**. When active it requires its own approval, package acceptance, security verification and acceptance evidence, and is required by S6-T16 and STAGE-6-EXIT; when inactive it is not built and blocks nothing ([roadmap §9](../../plans/README.md#9-conditional-dependency-and-activation-rules)) |
| Affected panels | Account (avatar display); Admin (no change) |
| Affected application areas and layers | Generated avatars per the S6-T12 approval: non-identifying seed, precedence relative to the own avatar (OQ-13), rendering and caching |

## Objective and context

- **Desired outcome:** if and only if S6-T12 approves, travelers without an own avatar (or as the approved precedence states) display a generated avatar derived from a non-identifying seed, never the email or another identifier.
- **Relevant existing architecture:** [infrastructure-and-integrations.md §15](../../architecture/infrastructure-and-integrations.md#15-conditional-capabilities); [media-and-storage.md](../../architecture/media-and-storage.md#1-purpose-and-scope).
- **Source authority:** [SPEC][spec] L310 (non-identifying seed, never the email); P-D25, A-06.
- **Behaviour that must be preserved:** own-avatar storage of S4-T07; inactive unless activated.
- **Applicable approved decisions:** P-D25, A-06, P-D49.

## Dependencies and readiness

| Item | Value |
| --- | --- |
| Explicit prerequisites | [S4-T07](../stage-4/S4-T07-traveler-profiles-and-sensitive-preferences.md), [S6-T12](S6-T12-facehash-avatar-review.md) |
| Own stage entry | STAGE-6-ENTRY ([roadmap §6](../../plans/README.md#6-stage-entry-and-stage-exit-semantics)) |
| Conditional dependencies and activation | Activated by S6-T12; when active, a prerequisite of S6-T16 and STAGE-6-EXIT ([roadmap §9](../../plans/README.md#9-conditional-dependency-and-activation-rules)) |
| Directly blocked issues | None |
| Direct Class B decisions | OQ-13 |
| Resolution points | OQ-13: "Storage and moderation: Ready: S3-T08 (first affected). Generated-avatar precedence is an **outcome** of the S6-T12 evaluation (which it does not block) and gates only S6-T19, if activated" |
| Acceptance-only Class C verification | None |
| Evaluation outcomes (not readiness blockers) | Not applicable — not an evaluation |
| VER references | None |
| Other readiness prerequisites | Automated verification in the task worktree on PHP 8.3 with SQLite in-memory and in-process drivers (P-D49); no PostgreSQL or Redis service is needed for Ready. After cherry-pick, the operator's PostgreSQL and Redis verification environment for the manual checks |
| Prerequisite changes present in the authorized base | [S4-T07](../stage-4/S4-T07-traveler-profiles-and-sensitive-preferences.md), [S6-T12](S6-T12-facehash-avatar-review.md) accepted and integrated in the authorized base; to be confirmed at intake, never assumed |
| Inherited blockers | Blocked by inheritance while any prerequisite is not accepted and integrated; not listed as direct decisions |

**Direct decisions — scope for this issue.**

| OQ | Invariant | Component this issue needs | Required future evidence | Boundary pending the decision |
| --- | --- | --- | --- | --- |
| OQ-13 | Own avatar only; generated avatars from a non-identifying seed, never the email | Generated-avatar precedence (S6-T12 outcome) | S6-T12 record | Not Ready; not built |

A documented dependency is not a satisfied dependency.

## Scope

- **Included:**
  - Package acceptance.
  - Seed derived from a non-identifying random value stored for the user.
  - Precedence per the S6-T12 record.
  - Accessible rendering with alternative text.
- **Explicitly excluded:**
  - Changes to own-avatar storage or moderation.
- **Preserved behaviour:** S4-T07.
- **Expected deliverables:** implementation, tests, security-audit record.
- **Authorized documentation changes:** to be fixed by this issue's scope freeze. No architecture change is pre-authorized.
- **Prohibited expansion:** no work belonging to other issues; no unapproved packages, schema or behaviour.

## Functional requirements

| ID | Requirement | Source |
| --- | --- | --- |
| FR-01 | The seed is a non-identifying value; email, name, ID or public ID are never used | [SPEC][spec] L310 |
| FR-02 | Display follows the approved precedence between own and generated avatars | OQ-13; S6-T12 record |
| FR-03 | Generated avatars carry alternative text and meet contrast requirements where applicable | VER-11 |
| FR-04 | The package is installed only after acceptance | VER-01 |

After approval, identifiers are never renumbered or reused; a retired requirement stays listed and is marked **Retired** with its reason and gate reference.

## Technical requirements

### Database and migrations

A nullable seed column on the profile or user if the approval requires it (additive migration).

### Models and casts

Not applicable.

### Relationships

Not applicable.

### Constraints and indexes

Not applicable.

### Services and actions

- Avatar resolver.

### Authorization and ownership

Not applicable.

### Filament resources and UI behaviour

- Avatar component.

### Events and jobs

Not applicable.

### External integrations

Not applicable.

### Cache and consistency

Not applicable.

### Privacy and security

- Seed not derived from identifiers.

### Accessibility

- Alt text; VER-11.

### Localization and formatting

- Alt text translated.

## Ordered implementation tasks

1. Confirm S6-T12 approved with precedence.
2. Run package acceptance (FR-04).
3. Implement seed generation (FR-01).
4. Implement the resolver with precedence (FR-02).
5. Implement accessible rendering (FR-03).
6. Add tests; run the security audit last.

Tasks describe outcomes in prerequisite order; they do not prescribe an algorithm that has not been approved.

## Acceptance criteria

| ID | Observable expected result | Verification method | Required evidence | References |
| --- | --- | --- | --- | --- |
| AC-01 | Two users with the same email domain and name get unrelated avatars; changing the email does not change the avatar | Automated (PHP 8.3, SQLite in-memory): unit tests | Test output | FR-01 |
| AC-02 | With and without an own avatar, display follows the approved precedence | Automated (PHP 8.3, SQLite in-memory): feature tests | Render assertions | FR-02 |
| AC-03 | Rendered avatars include alternative text | Automated (PHP 8.3, SQLite in-memory): feature test | Render assertions | FR-03 |
| AC-04 | The acceptance record exists before installation | Review of the record | Record | FR-04 |

A retired criterion stays listed and is marked **Retired**; its identifier is never reused.

These are this issue's application acceptance criteria, distinct from the PRE-003 documentation criteria.

## Verification plan

| Category | Applies? | Requirement or reason not applicable |
| --- | --- | --- |
| Pure unit tests | yes | Seed independence |
| Architecture tests | yes | No identifier reaches the seed |
| Feature tests (PHP 8.3, SQLite in-memory, in-process drivers) | yes | AC-01…AC-03 |
| PostgreSQL-specific tests (skip unless the driver is `pgsql`) | no | Not applicable |
| Manual PostgreSQL verification (operator, after cherry-pick) | yes | Additive seed migration on PostgreSQL, if required |
| Manual Redis verification (operator, after cherry-pick) | no | Not applicable |
| Filament / Livewire | yes | Account avatar component |
| Concurrency | no | None |
| External integration fakes | no | None |
| Authorized sandbox | no | Not applicable |
| Other manual verification | no | No other manual checks |
| Accessibility | yes | VER-11 |
| Dependency acceptance | yes | Facehash acceptance |
| Filament Blueprint | no | Not large UI work |
| Security audit | yes | Privacy boundary on identifier leakage; the last step of the implementation run |

Automated verification runs on PHP 8.3 with SQLite in-memory and in-process drivers, after the effective-configuration preflight; agents never connect to PostgreSQL or Redis ([testing-and-quality-gates.md](../../development/testing-and-quality-gates.md#5-isolation-and-baseline-rules)). PostgreSQL-only DDL is driver-guarded and its behaviour is never faked on SQLite. The manual PostgreSQL and Redis checks named above are run by the operator after cherry-picking; the issue is not Done until the required ones have passed. This specification does not authorize an environment; the implementation prompt does. Baseline focused tests run before changes, focused and required broader tests after.

## CE outcome record

Not applicable — not an evaluation.

## Risks and unresolved questions

| Reference | Class | Resolution point | Mitigation |
| --- | --- | --- | --- |
| OQ-13 | B | Storage and moderation: Ready: S3-T08 (first affected). Generated-avatar precedence is an **outcome** of the S6-T12 evaluation (which it does not block) and gates only S6-T19, if activated | Not Ready until S6-T12 approves with precedence |

Remaining assumptions: None. An unresolved direct Class B decision component that the register assigns to this issue blocks its readiness until its resolution point; Class C questions block acceptance only. This specification settles no decision.

## Deployment and rollback

| Topic | Requirement or Not applicable |
| --- | --- |
| Migration ordering | Additive seed column if required |
| Additive changes | Package and resolver |
| Backfills | Seeds generated lazily |
| Data integrity | Not applicable |
| Environment and configuration | Flag per environment |
| Cache and configuration refresh | Avatar images cacheable as public assets only if non-identifying |
| Workers and scheduler | Not applicable |
| External side-effect recovery | Not applicable |
| Safe rollback boundary | Disable generated avatars; own avatars unaffected |
| Manual operational verification | Operator runs the seed migration on PostgreSQL if added |

## Verification evidence

Filled in only when a task authorizes it, with executed results. Allowed outcomes: **Not run**, **Passed**, **Failed**, **Unverified**, **Accepted limitation**. An agent reports a manual part as **manual (PostgreSQL)** or **manual (Redis)** — neither an automated pass nor an automated failure — and the operator later records Passed or Failed for it.

| Criterion | Command or manual procedure | Outcome | Result detail | Evidence reference | Remaining limitation | Limitation decision |
| --- | --- | --- | --- | --- | --- | --- |
| AC-01 | Method stated in AC-01 | Not run | — | — | Not yet implemented | Not applicable |
| AC-02 | Method stated in AC-02 | Not run | — | — | Not yet implemented | Not applicable |
| AC-03 | Method stated in AC-03 | Not run | — | — | Not yet implemented | Not applicable |
| AC-04 | Method stated in AC-04 | Not run | — | — | Not yet implemented | Not applicable |

## Related work

| Item | Value |
| --- | --- |
| Architecture references | [infrastructure-and-integrations.md §15](../../architecture/infrastructure-and-integrations.md#15-conditional-capabilities) |
| Stage plan | [stage-6-operations-and-pwa.md](../../plans/stage-6-operations-and-pwa.md) |
| Related issues | [S6-T12](S6-T12-facehash-avatar-review.md), [S4-T07](../stage-4/S4-T07-traveler-profiles-and-sensitive-preferences.md), [S6-T16](S6-T16-deployment-and-recovery-rehearsal.md) |
| Related specifications | [issue index](../README.md) |
| Pull requests | Unassigned |
| Documentation affected | None pre-authorized |

[spec]: <../../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../../decision-gate-template.md>
