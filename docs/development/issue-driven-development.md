# Issue-Driven Development

> **Status: approved planning and execution workflow.** No issue specification, stage plan or external tracker entry exists yet; issue specifications and stage plans are written in later documentation batches. No issue is Ready, in progress or accepted.

## 1. Purpose and scope

The canonical workflow for planning and executing Phase 1 work: how issues are identified, specified and gated; how readiness, acceptance and integration differ; how stages are entered and exited; how conditional capabilities are handled; and what every issue specification must contain. It applies to every Stage 0–7 issue.

## 2. Source authority

[TPL][tpl] §3–§11 and C1–C14; [SPEC][spec] §18 L382–393 (build sequence); P-D4, P-D6–P-D11, P-D25, P-D28, P-D31; A-06, A-08. Traceability: [decision-traceability.md](../decisions/decision-traceability.md).

## 3. Identity, ownership and sources of truth

| Item | Convention |
| --- | --- |
| Planning ID | Stable `S{stage}-T{nn}` (for example `S1-T19`), independent of external issue numbers |
| Canonical specification | `docs/issues/stage-{stage}/{planning-id}-{slug}.md`; never renamed for a tracker number |
| Repository issue | The real URL once one exists; until then `Repository issue: Unassigned`. Issue numbers, URLs, assignments and statuses are never invented |
| Backlog | 94 issues: 88 mandatory (M), 3 required capability evaluations (CE), 3 conditional implementations (CI); stage counts 8 / 19 / 11 / 12 / 12 / 8 / 19 / 5. S3-T01 does not exist; its outbox scope is S1-T19 |

Ownership — no competing sources of truth (TPL §7.1):

| Owner | Owns |
| --- | --- |
| [SPEC][spec] and approved amendments | Architecture baseline |
| `docs/architecture/` | Permanent shared contracts |
| Stage plans (`docs/plans/`) | Sequencing, milestones, entry and exit criteria |
| Issue specifications (`docs/issues/`) | Durable approved scope, requirements, decisions and verification contracts |
| [open-questions-and-risks.md](../decisions/open-questions-and-risks.md) | Unresolved decisions, deferred verification, risks |
| External tracker and board | Live execution status, assignment, scheduling, discussion |

Permanent Markdown never records changing live execution status (progress, assignment, scheduling). An issue specification may receive verification evidence or a gate decision only when a task authorizes that update.

## 4. Stage gates and readiness

The graph model uses synthetic gates `PRE-003-ACCEPTED`, `STAGE-0-ENTRY` … `STAGE-7-ENTRY` and `STAGE-0-EXIT` … `STAGE-7-EXIT`:

| Rule | Detail |
| --- | --- |
| Stage 0 entry | Depends on PRE-003 acceptance and its applicable integration prerequisites |
| Later stage entry | Depends on the preceding stage's exit |
| Issue | Depends on its own stage entry and its explicit prerequisites |
| Stage exit | Requires every mandatory issue of the stage accepted and appropriately integrated, the required verification complete, and — for Stage 6 — the three evaluation outcomes recorded |
| Activated conditional implementation | Becomes a prerequisite of S6-T16 and STAGE-6-EXIT |
| Rejected or deferred optional capability | Inactive; not a prerequisite of anything mandatory |

Stage entry and issue readiness are separate. Entering a stage does **not** require all of its issues to be Ready, and no issue must be Ready before the entry gate it depends on — that would be circular. Each issue has its own readiness blockers.

**Direct and inherited blockers.** An issue is directly blocked by the Class B open questions listed for it in the register (Class C entries block acceptance only; a mandatory evaluation is never blocked by its own outcome). It is blocked by inheritance while any prerequisite is not Accepted. Inherited blocking is not restated as a separate dependence on the original question.

**Conditional edges.** Two optional edges are not part of the 388-edge baseline: S1-T11 → S1-T14 if OQ-45 requires a registration activity event, and S6-T01 → S3-T02 if OQ-44a requires field auditing for settings. OQ-14a may require a separately approved scope change but adds no edge; OQ-42 does not move the outbox foundation.

**S2-T09 acceptance constraint (P-D31).** S2-T09 establishes the Experience schema and authorized draft behaviour. A linked Place must satisfy the source-defined eligibility and ownership rules ([SPEC][spec] L144); until the Stage 3 services exist the nullable `place_id` may stay unset; no temporary eligibility bypass is permitted; no Stage 3 prerequisite is added to S2-T09. S3-T05 and S3-T07 activate the complete eligible-reference behaviour.

## 5. Lifecycle

| State | Meaning | Not to be confused with |
| --- | --- | --- |
| **Planned** | The canonical specification exists | Approved |
| *Specification approved* | The gate accepted the issue contract (a property of the specification, recorded at approval) | Ready |
| **Ready** | Specification approved; own stage entry satisfied; every prerequisite accepted **and its required changes present in the actual authorized base** used to implement this issue; every direct readiness blocker resolved; implementation and verification environment authorized | A written specification |
| **In progress** | A dedicated gate conversation and the task's single worktree exist | — |
| **In review** | Implementation, tests and diff submitted for gate verification | A commit |
| **Accepted** | The gate accepted the implementation and its evidence | Integration into the target branch. An accepted commit that exists only on its own task worktree is not yet available to dependent issues |
| **Done** | The operator integrated the accepted commits, ran the issue's required manual PostgreSQL and Redis checks with passing results, and completed the tracker lifecycle | Gate acceptance |

A written specification is not proof of readiness; Ready is not implemented; implemented is not verified; a commit is not proof of acceptance; gate acceptance is not integration, not Done and not closing the external issue (TPL §7.1).

## 6. Conditional capabilities

| Evaluation (CE, mandatory) | Conditional implementation (CI) | Activation |
| --- | --- | --- |
| S6-T11 — Watchdog security review | S6-T18 — Watchdog read-only installation | Only after S6-T11 approves |
| S6-T12 — Facehash avatar review | S6-T19 — generated avatars | Only after S6-T12 approves |
| S6-T13 — administrative impersonation decision | S6-T17 — administrative impersonation | Only after S6-T13 approves an approach |

- Every evaluation must produce a recorded outcome: approved, rejected or deferred.
- An evaluation does not require the optional capability to be approved before it starts; its outcome is not its own prerequisite.
- Activation is an explicit decision, never a default. An activated implementation needs its own approval, package acceptance, security verification and acceptance evidence.

## 7. Gate workflow

Each independently implementable issue gets one gate conversation (TPL §6, §7.1).

| Step | Contract |
| --- | --- |
| Intake | Identify planning ID, repository issue, specification path, stage, tier, and whether dependencies are satisfied; stop if not |
| Discovery | Uncertain repository facts go into the prompt as numbered assumptions marked adapt if false or stop if false (TPL §2). A read-only discovery prompt (TPL §8.1) is used only when an operator decision depends on repository facts nobody can assume; evidence with path, line range and redacted excerpt |
| Decisions | Product and scope decisions go to the operator in the decision format (TPL §3); the agent never chooses silently |
| Decision log | Numbered and visible; approved decisions stay closed unless evidence contradicts them (TPL §4) |
| Risk tier | Trivial, Standard or High-risk; the lowest tier no High-risk trigger rules out, never lowered to avoid verification (TPL §5) |
| Scope freeze | Must change, must preserve, out of scope, acceptance criteria, assumptions, proposed defaults, tests, automated verification (SQLite in-memory, PHP 8.3), manual PostgreSQL and Redis verification after cherry-pick, documentation, Blueprint, security audit, database impact, commit plan, decision log (TPL §9) |
| Blueprint | A separate read-only Blueprint prompt only for large UI work (a new resource with several pages or relation managers, a new panel, a multi-screen flow) or when the operator asks; otherwise the agent applies the Blueprint guidelines while implementing (TPL §8.5) |
| Implementation prompt | Standard and Trivial tiers: delivered with the scope freeze, and running it approves the freeze. High-risk: only after explicit operator approval, with sequencing and rollback notes. Self-contained; includes the Standing Agent Contract or its guideline confirmation (TPL §8.2) |
| Agent choices | The agent makes ordinary local choices itself and lists them under "Choices made"; it stops only on the hard-stop triggers of C1 |
| Evidence | Each acceptance criterion matched to executed evidence; a criterion without evidence is unverified (TPL §10) |
| Agent report | Implementation report (C10) or discovery report (C11) |
| Review classification | Scope violation · Decision required · Corrective work required · Verification incomplete · Accept (TPL §10) |
| Follow-ups | One follow-up per review round, containing every BLOCKING item, continuing the same agent session by default and the same single worktree and branch, stating the expected HEAD; the agent re-squashes to the commit plan before reporting. Commits are frozen from ACCEPT on (TPL §8.3) |
| Security audit | For High-risk work touching authorization, panel access or tenancy: the last step of the implementation run, not a separate prompt; the audit itself changes nothing, in-scope defects are fixed and folded into the task's commit (TPL §8.6) |
| Review file | Every implementation and follow-up run ends with one review file on the Desktop, `git format-patch --stdout <approved incremental base>..HEAD`, carrying the full commit messages and diff; series patches only when requested (C13, TPL §8.4) |
| Checkpoint | Every agent run ends with a Checkpoint (C12); while a task is open the next prompt continues the same agent session by default (CONTINUE), summarizing only when the session is long |
| Context hygiene | One task per conversation; handoff at phase boundaries (TPL §4) |
| Completion | TPL §11 completion gate |
| Integration | The operator integrates accepted commits manually (cherry-pick) and then runs the manual PostgreSQL and Redis checks the acceptance lists; the agent never pushes, merges, cherry-picks between branches or opens pull requests. A dependent issue's worktree is created from a base that already contains its prerequisites' accepted changes; acceptance alone, or a commit on an unrelated worktree, is not sufficient implementation evidence for a dependent issue |
| Pull request message | Written by the gate on request (TPL §11.1); the reminder repeats until generated or skipped |

## 8. Issue specification contents

Every specification contains the fields below (TPL §7.1). Non-applicable sections are marked explicitly; an unresolved material requirement stays an open decision, never invented behaviour. The template file itself is a later deliverable (`docs/issues/_template.md`).

| Field | Purpose |
| --- | --- |
| Planning ID and title | Stable identity |
| Repository issue | URL or `Unassigned` |
| Stage | Stage of the build sequence |
| Task type and risk tier | Workflow depth |
| Specification approval | Whether the contract is approved |
| Affected panels and areas | Admin, Business, Account, PWA, layers |
| Architecture references | Links to the owning contracts |
| Dependencies and blocked issues | Explicit prerequisites and dependents from the approved graph |
| Objective and context | Why the issue exists |
| Included scope and exclusions | Scope boundary |
| Applicable approved decisions | AG, AD, P-D, A-0n references |
| Functional requirements | Observable behaviour |
| Technical requirements | Services, actions, layers |
| Database impact | Tables, columns, constraints, migrations, sequencing (from [data-model.md](../architecture/data-model.md)) |
| Authorization and ownership | Policies, scopes, contexts |
| UI | Filament resources, pages, actions |
| Domain services and integrations | Events, jobs, external services |
| Privacy, security, accessibility, localization | Applicable constraints |
| Ordered implementation tasks | Outcome-level steps |
| Acceptance criteria | Individually identifiable, stable IDs |
| Automated verification | Tests on PHP 8.3 with SQLite in-memory and in-process drivers, including PostgreSQL-specific tests that skip on SQLite |
| Manual verification | Operator checks, including the issue-specific manual (PostgreSQL) and manual (Redis) checks run after cherry-picking |
| Open questions and risks | OQ, VER and RISK references with their resolution points |
| Deployment and rollback | Sequencing, rollback notes |
| Required evidence | What the agent must report |
| Related issues and documentation | Links |

Future issue behaviour is not invented here; each specification derives it from the architecture and the register.

## 9. Workflow boundaries

- PRE-003 establishes the complete documentation before any application implementation; no Stage 0 implementation prompt is issued before PRE-003 is accepted (TPL §6 Documentation gate).
- PRE-004 owns external planning operations (issues, milestones, boards) and is separately authorized. No external issue, URL, assignment, status, board or milestone is invented.
- Acceptance of a documentation batch does not start Stage 0.

## 10. Related documents

No specification cites this document directly. All specifications: [issue index](../issues/README.md); documentation map: [docs/README.md](../README.md).

[repository-conventions.md](repository-conventions.md) · [testing-and-quality-gates.md](testing-and-quality-gates.md) · [open-questions-and-risks.md](../decisions/open-questions-and-risks.md) · [decision-traceability.md](../decisions/decision-traceability.md) · [overview.md](../architecture/overview.md#111-high-level-stage-sequence)

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../decision-gate-template.md>
