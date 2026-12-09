# Phase 1 Roadmap and Dependency Graph

> **Status: approved planning baseline.** This document plans work; it records no implementation. No issue is Ready, in progress, accepted or integrated. At the accepted repository baseline no application and no resolved application dependency set exist, and no project-specific operational PostgreSQL or Redis service environment has been verified (this records what has been verified, not that local services are absent). All 94 issue specifications are written and listed in the [issue index](../issues/README.md); a written specification is not readiness.

## 1. Purpose and source authority

The canonical Phase 1 roadmap: the stage structure, the stage-gate and readiness semantics, the **canonical issue dependency graph**, the conditional dependency and activation rules, the validation procedure, the coverage inventory and the original-to-final issue mapping.

| Source | Role here |
| --- | --- |
| [SPEC][spec] v1.2 §18 (L382–403) | Build sequence and required tests |
| Approved PRE-003 decisions (P-D1…P-D55; P-D52 and P-D53 pending), gates, amendments A-01…A-08 | Decomposition, amendments, this batch |
| Accepted architecture ([overview.md](../architecture/overview.md)) | Domain contracts |
| [decision-traceability.md](../decisions/decision-traceability.md) | Decision landing points |
| [open-questions-and-risks.md](../decisions/open-questions-and-risks.md) | **Canonical** open questions, direct question mappings, VER and RISK |
| [issue-driven-development.md](../development/issue-driven-development.md) | Lifecycle and readiness contract |
| [TPL][tpl] §6, §7.1 | Documentation gate and issue conventions |

Ownership: this document owns sequencing and dependencies; the register owns question definitions and direct mappings; architecture owns contracts; issue specifications will own issue scope; the external tracker owns live status.

## 2. Phase 1 objective and exclusions

**Objective** ([SPEC][spec] L23): the administrative and data foundation of a destination-specific AI travel assistant — one Laravel application, three Filament panels, publishing workflows, privacy controls, search infrastructure and a minimal offline PWA page.

**Excluded** (L23, L268–275, L427): public chat UI, public planner, itinerary and maps UI, routing, public API, external or business-specific embeds, bookings and payments, third-party inventory, public reviews, and the public sitemap (deferred, P-D19).

## 3. Stage navigation

| Stage | Plan | Issues | Focus |
| --- | --- | --- | --- |
| 0 | [stage-0-foundation.md](stage-0-foundation.md) | 8 | Runtime, data services, toolchain, quality harness, CI |
| 1 | [stage-1-identity.md](stage-1-identity.md) | 19 | Identity, panels, authentication, early business and approval foundations, outbox |
| 2 | [stage-2-catalog.md](stage-2-catalog.md) | 11 | Catalog and taxonomy as draft/internal foundations |
| 3 | [stage-3-moderation-and-media.md](stage-3-moderation-and-media.md) | 12 | Admission, publication, media safety, eligibility |
| 4 | [stage-4-travel-and-privacy.md](stage-4-travel-and-privacy.md) | 12 | Traveler data, sharing, consent, privacy lifecycle |
| 5 | [stage-5-ai-readiness.md](stage-5-ai-readiness.md) | 8 | Projection, search, embeddings, analytics, MCP |
| 6 | [stage-6-operations-and-pwa.md](stage-6-operations-and-pwa.md) | 19 | Operations, integrations, evaluations, PWA |
| 7 | [stage-7-release.md](stage-7-release.md) | 5 | Release verification and bootstrap |

Issue index: [../issues/README.md](../issues/README.md). Specification template: [../issues/_template.md](../issues/_template.md).

## 4. Approved planning baseline

| Item | Value |
| --- | --- |
| Implementation issues | 94 (88 mandatory M, 3 mandatory capability evaluations CE, 3 conditional implementations CI) |
| Per stage | 8 / 19 / 11 / 12 / 12 / 8 / 19 / 5 |
| Explicit base edges | 388 |
| Nodes including synthetic gates | 111 |
| Gated edges (no optional edges) | 581 / 583 / 585 / 587 with 0 / 1 / 2 / 3 activated CI |
| Optional edges | 2 (OQ-45, OQ-44a), excluded from the 388 |
| Final documentation inventory | 129 new files |
| Retired identifier | S3-T01 (relocated to S1-T19) |

## 5. Planning-baseline amendments P-D33–P-D36

Operator-approved decisions summarized here for planning context. Their canonical record is [decision-traceability.md §7.1](../decisions/decision-traceability.md#71-decision-log); this section is not a competing decision register.

| ID | Decision |
| --- | --- |
| P-D33 | Batch 2, including its corrective commit, is accepted at `5e8fce9`; the ten decision, development and operations documents are accepted |
| P-D34 | OQ-60's canonical scope is `question_logs` bucket composition **and** low-count suppression threshold; neither answer is approved. The architecture documents and the [register](../decisions/open-questions-and-risks.md#36-ai-search-and-integrations) use this scope |
| P-D35 | The 94-issue, 388-explicit-edge baseline, the conditional activation rules and the 129-file final inventory are preserved |
| P-D36 | Batch 3 authorized: eleven documentation files, one planned commit |

## 6. Stage-entry and stage-exit semantics

The graph adds synthetic nodes `PRE-003-ACCEPTED`, `STAGE-0-ENTRY` … `STAGE-7-ENTRY` and `STAGE-0-EXIT` … `STAGE-7-EXIT`. They are gates, not implementation issues, and never receive specifications.

**Stage entry** requires:

1. the preceding stage's exit — or, for Stage 0, acceptance of the complete PRE-003 task with the documentation baseline integrated;
2. the required earlier changes present in the actual authorized implementation base;
3. any actual stage-wide prerequisite;
4. operator authorization.

Stage entry never requires any issue of that stage to be Ready: an issue depends on its own stage entry, so requiring readiness first would be circular. PRE-004 (external planning operations) is separately authorized and is not a graph node.

**Stage exit** requires:

1. every mandatory issue of the stage accepted **and** integrated;
2. the required evidence complete;
3. for Stage 6, the three evaluation outcomes recorded;
4. every activated conditional implementation accepted and integrated;
5. the remaining required verification complete;
6. no unresolved blocking decision preventing a required deliverable.

Gate acceptance is not integration. A commit that exists only on an unrelated worktree satisfies no implementation dependency. A stage exit is never inferred from documentation completion.

## 7. Individual issue readiness

An issue is **Ready** only when ([issue-driven-development.md](../development/issue-driven-development.md#5-lifecycle)):

- its canonical specification is approved;
- its stage entry is satisfied;
- every direct **Class B** decision mapped to it in the register is resolved — **only the component and resolution point the register assigns to this issue** (see below);
- every explicit prerequisite is accepted and its changes are present in the actual authorized base;
- its scope and verification environment are authorized;
- for a conditional implementation, its activation decision is approved.

**Scoped questions.** Some questions have separately timed components or several consumers (for example OQ-13, OQ-20a, OQ-44b-*). An issue waits only for the component the register assigns to it at its resolution point: S3-T08 and S4-T07 need OQ-13's storage and moderation answer, never the later S6-T12 Facehash outcome; each log owner needs only its own OQ-20a log retention, never backup retention; each settings consumer needs only its own fields of a settings class. The inventories annotate such scoped entries.

Not readiness blockers: **Class C** entries (OQ-25, OQ-32) block acceptance only; an **evaluation outcome** (OQ-05d for S6-T13) is produced by the evaluation, not required before it; an **inherited** blocker is an unsatisfied prerequisite, not a separate dependence on the original decision. A decision consumed by several later issues is resolved once; consumers do not reopen it.

## 8. Canonical issue graph

**Schema** — one row per implementation issue: `id|classification|slug|prerequisites`.

- `id`: `S{stage}-T{nn}`; the stage is the digit after `S`.
- `classification`: `M`, `CE` or `CI`.
- `slug`: canonical slug; the specification path is `docs/issues/stage-{stage}/{id}-{slug}.md`.
- `prerequisites`: comma-separated explicit prerequisite IDs, or `-`. An edge means the row's issue requires the listed issue.
- Every issue additionally depends on its own stage-entry gate (§6).

This block is the single canonical dependency table. Other documents show derived subsets only.

<!-- canonical-graph:start -->
```text
S0-T01|M|dependency-compatibility-register|-
S0-T02|M|laravel-application-skeleton|S0-T01
S0-T03|M|postgresql-baseline-and-extensions|S0-T02
S0-T04|M|redis-separation-and-queue-topology|S0-T02
S0-T05|M|filament-and-frontend-toolchain|S0-T02
S0-T06|M|quality-tooling-and-test-harness|S0-T02,S0-T03,S0-T04,S0-T05
S0-T07|M|boost-and-blueprint-tooling|S0-T02,S0-T05
S0-T08|M|continuous-integration|S0-T06
S1-T01|M|user-identity|S0-T03,S0-T06
S1-T02|M|roles-permissions-and-shield|S1-T01,S0-T04,S0-T05
S1-T03|M|super-admin-authority|S1-T01,S1-T02,S1-T14
S1-T04|M|panel-providers-and-admission|S1-T01,S1-T02,S1-T17,S0-T05
S1-T05|M|base-resources-and-shared-builders|S1-T04,S1-T02,S1-T17
S1-T06|M|core-authentication-and-abuse-protection|S1-T04,S1-T01,S1-T02,S0-T04,S1-T19
S1-T07|M|google-sign-in|S1-T06
S1-T08|M|passkeys|S1-T06
S1-T09|M|magic-link-sign-in|S1-T06,S1-T19
S1-T10|M|authentication-event-log|S1-T06,S1-T07,S1-T08,S1-T09
S1-T11|M|business-registration-and-pending-admission|S1-T02,S1-T04,S1-T05,S1-T06,S1-T12,S1-T17,S1-T18,S1-T15
S1-T12|M|locale-resolution|S1-T01,S1-T15,S1-T04
S1-T13|M|admin-user-and-role-management|S1-T02,S1-T03,S1-T05,S1-T06,S1-T14
S1-T14|M|activity-logging-foundation|S1-T01,S0-T06
S1-T15|M|persistent-settings-foundation|S0-T03,S0-T06
S1-T16|M|domain-value-types-and-model-conventions|S0-T03,S0-T06
S1-T17|M|business-and-category-foundation|S1-T01,S1-T02,S1-T16
S1-T18|M|approval-request-schema-and-signup-contract|S1-T17,S1-T16
S1-T19|M|transactional-outbox|S0-T03,S0-T04,S0-T06
S2-T01|M|money-schedules-and-geospatial-queries|S1-T16
S2-T02|M|translatable-markdown-and-map-fields|S1-T16,S1-T05,S0-T05
S2-T03|M|category-taxonomies|S1-T17,S1-T05,S2-T02
S2-T04|M|tag-dictionary|S1-T05,S1-T16,S2-T02
S2-T05|M|accessibility-feature-catalog|S1-T05,S1-T17,S2-T02
S2-T06|M|catalog-content-foundation|S1-T05,S1-T16,S1-T17,S2-T01,S2-T02
S2-T07|M|business-profiles|S1-T05,S1-T11,S1-T17,S2-T02,S2-T03,S2-T05
S2-T08|M|places|S2-T03,S2-T04,S2-T05,S2-T06,S2-T07
S2-T09|M|experiences|S2-T03,S2-T04,S2-T05,S2-T06,S2-T08
S2-T10|M|events-and-occurrences|S2-T01,S2-T03,S2-T04,S2-T05,S2-T06,S2-T08
S2-T11|M|offers|S2-T01,S2-T03,S2-T04,S2-T06,S2-T08,S2-T09,S2-T10
S3-T02|M|field-auditing-and-log-surfaces|S1-T05,S1-T14,S2-T06,S2-T07
S3-T03|M|approval-request-lifecycle|S1-T14,S1-T15,S1-T18,S2-T06,S1-T19
S3-T04|M|business-signup-approval-and-suspension|S1-T06,S2-T07,S1-T19,S3-T02,S3-T03,S3-T07,S3-T09,S3-T10,S3-T11
S3-T05|M|content-submission-and-first-publication|S2-T08,S2-T09,S2-T10,S2-T11,S1-T19,S3-T02,S3-T03,S3-T04,S3-T07,S3-T08,S3-T09,S3-T10,S3-T11
S3-T06|M|published-content-updates-and-instant-edits|S3-T05,S3-T11
S3-T07|M|published-catalog-eligibility|S1-T17,S2-T07,S2-T08,S2-T09,S2-T10,S2-T11
S3-T08|M|media-library-and-image-processing|S0-T04,S1-T15,S1-T17,S1-T18,S2-T07,S2-T08,S2-T09,S2-T10,S2-T11
S3-T09|M|storage-staging-promotion-and-cdn-purge|S1-T19,S3-T08
S3-T10|M|staged-relations-in-approvals|S2-T04,S2-T05,S3-T03,S3-T09
S3-T11|M|moderation-review-interfaces|S1-T05,S3-T03,S3-T10
S3-T12|M|internal-admin-notes|S1-T05,S2-T07,S2-T08,S2-T09,S2-T10,S2-T11,S3-T02
S3-T13|M|unpublish-archive-restore-and-slug-redirects|S3-T05,S3-T06,S3-T09,S3-T11
S4-T01|M|visitor-identity-and-owner-context|S0-T04,S0-T06,S1-T01,S1-T15
S4-T02|M|trips-days-and-items|S1-T05,S1-T12,S2-T08,S2-T09,S2-T10,S2-T11,S3-T07,S4-T01
S4-T03|M|saved-items|S1-T05,S2-T07,S2-T08,S2-T09,S2-T10,S2-T11,S3-T07,S4-T01
S4-T04|M|trip-sharing|S3-T07,S4-T02,S1-T15
S4-T05|M|conversations-storage|S1-T05,S4-T01,S4-T02,S1-T15
S4-T06|M|consent-ledger|S1-T01,S4-T01,S1-T15
S4-T07|M|traveler-profiles-and-sensitive-preferences|S1-T05,S2-T04,S2-T05,S3-T08,S3-T09,S4-T06
S4-T08|M|anonymous-need-statistics|S2-T05,S4-T06,S4-T07
S4-T09|M|guest-data-claim|S4-T01,S4-T02,S4-T03,S4-T04,S4-T05,S4-T06,S4-T10,S1-T06,S1-T07,S1-T08,S1-T09
S4-T10|M|privacy-requests-and-export|S1-T05,S3-T09,S4-T01,S4-T02,S4-T03,S4-T05,S4-T06,S4-T07,S1-T15
S4-T11|M|account-deletion-and-erasure|S1-T06,S1-T14,S3-T02,S3-T09,S4-T04,S4-T07,S4-T09,S4-T10
S4-T12|M|retention-policy-and-purge-jobs|S1-T15,S3-T13,S4-T01,S4-T05,S4-T11
S5-T01|M|widgets-and-widget-associations|S1-T05,S3-T08,S4-T01,S4-T02,S4-T05,S4-T09,S3-T09,S4-T10,S4-T11
S5-T02|M|ai-provider-configuration|S0-T02,S1-T15
S5-T03|M|published-catalog-ai-projection|S2-T03,S2-T04,S2-T05,S3-T07,S3-T12
S5-T04|M|full-text-search|S3-T07,S5-T03
S5-T05|M|dual-provider-embeddings|S0-T03,S1-T19,S5-T02,S5-T03,S3-T05,S3-T06,S3-T13
S5-T06|M|hybrid-retrieval-and-provider-switching|S3-T07,S5-T04,S5-T05
S5-T07|M|question-analytics|S5-T01,S5-T02
S5-T08|M|admin-mcp-server|S1-T03,S1-T14,S2-T03,S2-T04,S2-T05,S2-T08,S2-T09,S2-T10,S2-T11,S3-T03
S6-T01|M|settings-cluster|S1-T05,S1-T12,S1-T14,S1-T15,S3-T03,S3-T08,S4-T12,S5-T02,S6-T10
S6-T02|M|caching-and-invalidation|S0-T04,S1-T19,S3-T07,S4-T04
S6-T03|M|queue-workers-and-job-monitoring|S0-T04,S1-T05
S6-T04|M|scheduler-and-outbox-operations|S1-T19,S3-T09,S4-T08,S4-T12,S5-T05,S6-T03,S6-T07,S6-T08,S6-T09
S6-T05|M|outgoing-webhooks|S1-T05,S1-T19,S6-T03
S6-T06|M|notifications-and-mail-log|S1-T12,S1-T19,S6-T03
S6-T07|M|backups-and-restore|S3-T09,S4-T11,S6-T03
S6-T08|M|health-checks-and-environment-indicator|S0-T03,S0-T04,S1-T05,S6-T03
S6-T09|M|geoip-city-detection|S0-T02
S6-T10|M|consent-gated-analytics|S1-T15,S4-T06
S6-T11|CE|watchdog-security-review|S1-T05
S6-T12|CE|facehash-avatar-review|S1-T01
S6-T13|CE|administrative-impersonation-decision|S1-T13
S6-T14|M|pwa-shell-and-trip-list|S1-T12,S4-T01,S4-T02
S6-T15|M|offline-trip-caching-and-purge|S4-T04,S4-T09,S4-T11,S6-T14
S6-T16|M|deployment-and-recovery-rehearsal|S6-T01,S6-T02,S6-T03,S6-T04,S6-T05,S6-T06,S6-T07,S6-T08,S6-T09,S6-T10,S6-T14,S6-T15
S6-T17|CI|administrative-impersonation|S1-T13,S1-T14,S6-T13
S6-T18|CI|watchdog-read-only-installation|S1-T05,S6-T11
S6-T19|CI|generated-avatars|S4-T07,S6-T12
S7-T01|M|authorization-isolation-verification|S1-T05,S1-T13,S3-T11,S4-T02,S4-T09,S5-T08,S6-T16
S7-T02|M|privacy-and-data-exposure-verification|S4-T11,S4-T12,S5-T05,S6-T07,S6-T10,S6-T15,S6-T16
S7-T03|M|accessibility-conformance-review|S6-T14,S6-T16
S7-T04|M|dependency-and-production-security-review|S6-T16,S1-T06,S1-T08
S7-T05|M|release-bootstrap-and-runbook-finalization|S7-T01,S7-T02,S7-T03,S7-T04
```
<!-- canonical-graph:end -->

## 9. Conditional dependency and activation rules

Machine-checkable rules, kept separate from the base graph. Schema: `OPTIONAL|issue|prerequisite|deciding question` (the edge exists only when the question establishes it) and `ACTIVATION|implementation|evaluation` (the conditional implementation is activated only after the evaluation approves it). Dormant conditional implementations remain nodes of the **structural** graph with their own prerequisite and stage-entry edges; what activation adds is their place in the mandatory path (S6-T16 and STAGE-6-EXIT) and in the executable order.

<!-- conditional-rules:start -->
```text
OPTIONAL|S1-T11|S1-T14|OQ-45
OPTIONAL|S6-T01|S3-T02|OQ-44a
ACTIVATION|S6-T17|S6-T13
ACTIVATION|S6-T18|S6-T11
ACTIVATION|S6-T19|S6-T12
```
<!-- conditional-rules:end -->

Rules:

- The two optional edges are excluded from the 388 base edges and are never shown as already active.
- OQ-42 does not move the outbox (S1-T19). OQ-14a may need a separately approved scope amendment but adds no edge.
- S6-T11, S6-T12 and S6-T13 are mandatory evaluations; each records approved, rejected or explicitly deferred, and none requires its own outcome before it starts.
- An activated CI issue becomes a prerequisite of **S6-T16** and **STAGE-6-EXIT**. A rejected or deferred CI issue stays dormant: it keeps its own prerequisite and stage-entry edges, but nothing mandatory depends on it.
- No conditional implementation is approved at this baseline.

## 10. Dependency validation procedure

The procedure below runs with the Python standard library, is **read-only** (it writes no file) and reads only this document and the register. Run it from the repository root:

```bash
python3 -I - docs/plans/README.md docs/decisions/open-questions-and-risks.md < <(sed -n '/^<!-- validator:start -->$/,/^<!-- validator:end -->$/p' docs/plans/README.md | sed '1,2d;$d' | sed '$d')
```

Optional arguments, appended after the register path, select one scenario and the output form:

| Argument | Effect |
| --- | --- |
| `--activate S6-T17` (repeatable) | Treats that conditional implementation as activated; any CI not named stays dormant |
| `--optional OQ-45` (repeatable) | Treats the optional edge decided by that question as established |
| `--json` | Writes the complete machine-readable representation (all 94 issue objects and the selected scenario) to standard output instead of the summary |

The default scenario has every CI dormant and no optional edge. Redirecting standard output is the operator's choice; no generated file is committed.

<!-- validator:start -->
```python
import sys, re, json, heapq, itertools
# Approved planning baseline (P-D1...P-D36). Changing any value requires a gate decision.
BASELINE = dict(
    issues=94, per_stage=[8, 19, 11, 12, 12, 8, 19, 5], classes={'M': 88, 'CE': 3, 'CI': 3},
    edges=388, nodes=111, scenarios=32, gated_base=581,
    optional={('S1-T11', 'S1-T14', 'OQ-45'), ('S6-T01', 'S3-T02', 'OQ-44a')},
    activation={'S6-T17': 'S6-T13', 'S6-T18': 'S6-T11', 'S6-T19': 'S6-T12'},
    evaluation_outcomes={('OQ-05d', 'S6-T13')})
USAGE = 'arguments: README REGISTER [--activate CI-ID]... [--optional OQ-ID]... [--json]'
args = sys.argv[1:]
if len(args) < 2:
    sys.exit(USAGE)
readme, register, rest = args[0], args[1], args[2:]
sel_activate, sel_optional, emit_json, k = [], [], False, 0
while k < len(rest):
    if rest[k] == '--json':
        emit_json, k = True, k + 1
    elif rest[k] in ('--activate', '--optional') and k + 1 < len(rest):
        (sel_activate if rest[k] == '--activate' else sel_optional).append(rest[k + 1]); k += 2
    else:
        sys.exit('unknown argument %r; %s' % (rest[k], USAGE))
errors = []
def check(ok, msg):
    if not ok: errors.append(msg)
def stop_on_errors():
    if errors:
        print('VALIDATION FAILED (%d violation(s)):' % len(errors), file=sys.stderr)
        for e in errors: print('  - ' + e, file=sys.stderr)
        sys.exit(1)
doc = open(readme, encoding='utf-8').read()
def block(name):
    found = re.findall(r'<!-- %s:start -->\n```text\n(.*?)\n```\n<!-- %s:end -->' % (name, name), doc, re.S)
    if len(found) != 1:
        errors.append('expected exactly one %s block, found %d' % (name, len(found))); stop_on_errors()
    return [l for l in found[0].splitlines() if l.strip()]
# 1. Canonical graph rows
issue = {}
for line in block('canonical-graph'):
    f = line.split('|')
    if (len(f) != 4 or not re.fullmatch(r'S[0-7]-T\d\d', f[0]) or f[1] not in ('M', 'CE', 'CI')
            or not re.fullmatch(r'[a-z0-9]+(-[a-z0-9]+)*', f[2])
            or not re.fullmatch(r'-|S[0-7]-T\d\d(,S[0-7]-T\d\d)*', f[3])):
        errors.append('malformed graph row: ' + line); continue
    i, c, slug, deps = f
    check(i not in issue, 'duplicate issue ' + i)
    dl = [] if deps == '-' else deps.split(',')
    check(len(dl) == len(set(dl)), 'duplicate prerequisite listed in ' + i)
    issue[i] = dict(id=i, stage=int(i[1]), classification=c, slug=slug,
                    path='docs/issues/stage-%s/%s-%s.md' % (i[1], i, slug),
                    depends_on=dl, dependents=[], conditional_dependencies=[], conditional_dependents=[],
                    activation=None, blocking_decisions=[], acceptance_only=[], evaluation_outcomes=[])
stop_on_errors()
B = BASELINE
stage_counts = [sum(1 for v in issue.values() if v['stage'] == s) for s in range(8)]
classes = {c: sum(1 for v in issue.values() if v['classification'] == c) for c in ('M', 'CE', 'CI')}
check(len(issue) == B['issues'], 'issue count %d, approved %d' % (len(issue), B['issues']))
check(stage_counts == B['per_stage'], 'per-stage counts %s, approved %s' % (stage_counts, B['per_stage']))
check(classes == B['classes'], 'classifications %s, approved %s' % (classes, B['classes']))
paths = [v['path'] for v in issue.values()]
check(len(set(paths)) == len(paths), 'duplicate canonical path')
check('S3-T01' not in issue, 'retired S3-T01 present')
edges = {(i, d) for i, v in issue.items() for d in v['depends_on']}
check(len(edges) == B['edges'], 'explicit base edges %d, approved %d' % (len(edges), B['edges']))
for i, d in sorted(edges):
    if d not in issue:
        errors.append('missing prerequisite %s of %s' % (d, i)); continue
    check(d != i, 'self-dependency ' + i)
    check(issue[d]['stage'] <= issue[i]['stage'], 'backward-stage dependency %s -> %s' % (i, d))
    check(issue[d]['classification'] != 'CI', 'base edge %s -> %s depends on a conditional implementation' % (i, d))
    issue[d]['dependents'].append(i)
# 2. Conditional rules
optional, activation = [], {}
for line in block('conditional-rules'):
    f = line.split('|')
    if f[0] == 'OPTIONAL' and len(f) == 4:
        check(tuple(f[1:]) not in optional, 'duplicate optional rule ' + line); optional.append(tuple(f[1:]))
    elif f[0] == 'ACTIVATION' and len(f) == 3:
        check(f[1] not in activation, 'duplicate activation rule for ' + f[1]); activation[f[1]] = f[2]
    else:
        errors.append('malformed conditional rule: ' + line)
check(set(optional) == B['optional'] and len(optional) == len(B['optional']),
      'optional edges %s, approved %s' % (sorted(optional), sorted(B['optional'])))
check(activation == B['activation'], 'activation mappings %s, approved %s' % (sorted(activation.items()), sorted(B['activation'].items())))
for i, d, q in optional:
    check(i in issue and d in issue, 'optional edge references unknown issue: %s -> %s' % (i, d))
    if i in issue and d in issue:
        check((i, d) not in edges, 'optional edge %s -> %s is already a base edge' % (i, d))
        check(i != d and issue[d]['stage'] <= issue[i]['stage'], 'optional edge %s -> %s is self or backward-stage' % (i, d))
CI = sorted(i for i, v in issue.items() if v['classification'] == 'CI')
CE = sorted(i for i, v in issue.items() if v['classification'] == 'CE')
for ci, ce in sorted(activation.items()):
    check(ci in issue and issue[ci]['classification'] == 'CI', 'activation target %s is not a CI issue' % ci)
    check(ce in issue and issue[ce]['classification'] == 'CE', 'activation evaluation %s is not a CE issue' % ce)
    check(ce in issue.get(ci, {}).get('depends_on', []), 'evaluation %s is not a prerequisite of %s' % (ce, ci))
check(sorted(activation) == CI, 'every CI issue needs exactly one activation rule')
check(sorted(activation.values()) == CE, 'every CE issue must activate exactly one CI issue')
stop_on_errors()
# 3. Register mapping (direct references only; the register's resolution point defines each question's scope)
reg = open(register, encoding='utf-8').read().split('<!-- issue-index:start -->')[0]
known = set()
for line in reg.splitlines():
    m = re.match(r'^\| (OQ-[0-9A-Za-z-]+) \|', line)
    if not m: continue
    q = m.group(1); known.add(q)
    cells = [x.strip() for x in line.strip().strip('|').split('|')]
    if len(cells) != 10:
        errors.append('register row %s has %d cells, expected 10' % (q, len(cells))); continue
    ref = dict(id=q, register_class=cells[6], resolution_point=cells[7])
    for i in sorted(set(re.findall(r'S\d-T\d\d', cells[5]))):
        if i not in issue:
            errors.append('register %s maps unknown issue %s' % (q, i)); continue
        if cells[6] == 'C': issue[i]['acceptance_only'].append(ref)
        elif (q, i) in B['evaluation_outcomes']: issue[i]['evaluation_outcomes'].append(ref)
        else: issue[i]['blocking_decisions'].append(ref)
for i, d, q in optional:
    check(q in known, 'optional edge deciding question %s not in register' % q)
for q, i in sorted(B['evaluation_outcomes']):
    check(i in CE and q in [r['id'] for r in issue[i]['evaluation_outcomes']], 'evaluation outcome %s not mapped to CE %s' % (q, i))
stop_on_errors()
for i, d, q in optional:
    issue[i]['conditional_dependencies'].append(dict(prerequisite=d, deciding_question=q))
    issue[d]['conditional_dependents'].append(dict(dependent=i, deciding_question=q))
for ci, ce in activation.items():
    issue[ci]['activation'] = dict(role='conditional implementation', evaluation=ce,
                                   when_active_required_by=['S6-T16', 'STAGE-6-EXIT'])
    issue[ce]['activation'] = dict(role='mandatory capability evaluation', activates=ci)
for v in issue.values(): v['dependents'].sort()
# 4. Gated graph and every conditional scenario
def gated(active, opt_on):
    g = {i: set(v['depends_on']) | {'STAGE-%d-ENTRY' % v['stage']} for i, v in issue.items()}
    g['PRE-003-ACCEPTED'] = set()
    for s in range(8):
        g['STAGE-%d-ENTRY' % s] = {'PRE-003-ACCEPTED' if s == 0 else 'STAGE-%d-EXIT' % (s - 1)}
        g['STAGE-%d-EXIT' % s] = {i for i, v in issue.items() if v['stage'] == s and v['classification'] == 'M'}
    g['STAGE-6-EXIT'] |= set(CE)
    for c in active: g['S6-T16'].add(c); g['STAGE-6-EXIT'].add(c)
    for i, d, q in opt_on: g[i].add(d)
    return g
def topo(g):  # deterministic: always takes the lexicographically smallest ready node
    indeg = {n: len(p) for n, p in g.items()}
    succ = {n: [] for n in g}
    for n, p in g.items():
        for d in p: succ[d].append(n)
    ready = [n for n, c in indeg.items() if c == 0]; heapq.heapify(ready); out = []
    while ready:
        n = heapq.heappop(ready); out.append(n)
        for s in succ[n]:
            indeg[s] -= 1
            if indeg[s] == 0: heapq.heappush(ready, s)
    return out if len(out) == len(g) else None
scenarios = []
for flags in itertools.product([False, True], repeat=len(CI) + len(optional)):
    active = [c for c, f in zip(CI, flags) if f]
    opt_on = [o for o, f in zip(optional, flags[len(CI):]) if f]
    g = gated(active, opt_on)
    n_edges = sum(len(p) for p in g.values())
    expected = B['gated_base'] + 2 * len(active) + len(opt_on)
    label = 'CI %s, optional %s' % (active or '-', [o[2] for o in opt_on] or '-')
    check(len(g) == B['nodes'], '%s: %d nodes, approved %d' % (label, len(g), B['nodes']))
    check(n_edges == expected, '%s: %d gated edges, expected %d' % (label, n_edges, expected))
    check(topo(g) is not None, '%s: cycle' % label)
    scenarios.append((len(active), len(opt_on), n_edges))
check(len(scenarios) == B['scenarios'], 'scenarios %d, approved %d' % (len(scenarios), B['scenarios']))
stop_on_errors()
# 5. Explicitly selected scenario (default: every CI dormant, no optional edge)
for c in sel_activate: check(c in CI, '--activate %s is not a CI issue %s' % (c, CI))
for q in sel_optional: check(q in [o[2] for o in optional], '--optional %s is not a deciding question of an optional edge' % q)
stop_on_errors()
active = sorted(set(sel_activate)); opt_on = [o for o in optional if o[2] in sel_optional]
dormant = [c for c in CI if c not in active]
g = gated(active, opt_on); order = topo(g)
executable = [n for n in order if n in issue and n not in dormant]
for i, v in issue.items():
    v['scenario_depends_on'] = sorted(g[i])
    v['scenario_dependents'] = sorted(n for n, p in g.items() if i in p)
    if v['classification'] == 'CI': v['activation']['active_in_scenario'] = i in active
    for cd in v['conditional_dependencies']: cd['active_in_scenario'] = (i, cd['prerequisite'], cd['deciding_question']) in opt_on
scenario = dict(activated_ci=active, dormant_ci=dormant, optional_edges_on=[dict(issue=i, prerequisite=d, deciding_question=q) for i, d, q in opt_on],
                nodes=len(g), gated_edges=sum(len(p) for p in g.values()),
                order=[dict(node=n, kind='gate' if n not in issue else ('dormant' if n in dormant else 'issue')) for n in order],
                executable_issue_order=executable,
                gates={n: sorted(p) for n, p in g.items() if n not in issue})
if emit_json:
    json.dump(dict(question_scope_authority='docs/decisions/open-questions-and-risks.md: a bare OQ identifier does not define the scope of a multi-part decision; the register resolution point does',
                   scenario=scenario, issues=[issue[i] for i in sorted(issue)]), sys.stdout, indent=1)
    print()
else:
    print('VALIDATION PASSED')
    print('issues', len(issue), 'per stage', stage_counts, 'classes', classes, 'unique paths', len(set(paths)))
    print('explicit base edges', len(edges), '| optional edges (inactive unless decided)', sorted(optional))
    print('activation (CI <- CE, CE is a prerequisite of its CI)', sorted(activation.items()))
    print('nodes', B['nodes'], '| scenarios', len(scenarios), 'all acyclic with expected gated-edge counts')
    print('gated edges by (activated CI, optional edges on):', sorted(set(scenarios)))
    print('selected scenario: activated CI', active or '-', '| optional edges on', [o[2] for o in opt_on] or '-', '| dormant CI (excluded from order)', dormant or '-')
    print('deterministic order, gates in brackets:', ' '.join('[%s]' % e['node'] if e['kind'] == 'gate' else e['node'] for e in scenario['order'] if e['kind'] != 'dormant'))
    print('executable issues in order:', len(executable))
    print('issues with direct blocking decisions:', sum(1 for v in issue.values() if v['blocking_decisions']))
    print('dependents of S1-T19:', issue['S1-T19']['dependents'])
```
<!-- validator:end -->

What the validator enforces — any violation prints every finding and exits non-zero:

- **Structure:** well-formed rows; unique issue IDs and canonical paths; no duplicate, missing, self or backward-stage prerequisite; no base edge onto a conditional implementation; S3-T01 absent.
- **Approved baseline values** (`BASELINE`): 94 issues, per-stage counts, 88 M / 3 CE / 3 CI, 388 explicit base edges, exactly the two approved optional edges with their deciding questions, exactly the three approved activation mappings, 111 nodes, 32 scenarios and 581 gated edges plus 2 per activated CI and 1 per established optional edge.
- **Activation integrity:** every mapping joins a valid CI to a valid CE, the evaluation is a prerequisite of its implementation, and each CE activates exactly one CI.
- **Scenarios:** every one of the 32 combinations is built and checked for node count, gated-edge count and acyclicity.
- **Register references:** every directly mapped issue exists, every deciding question exists, and the evaluation outcome is attached to its CE.

The validator does **not** compare the graph with a separately approved historical edge list: it proves the baseline's structural invariants, not that every individual edge is the approved one. Exact equality with an approved revision is a separate comparison (for example a byte comparison of the `canonical-graph` block with that revision), performed when a gate requires it.

Generated representation (in memory, or on standard output with `--json`):

- Top level: `question_scope_authority` (the statement below), `scenario` and `issues` (all 94 issue objects).
- Per issue: `id`, `stage`, `classification`, `slug`, `path`, `depends_on`, `dependents` (complete reverse mapping), `conditional_dependencies` (on the dependent issue: `prerequisite`, `deciding_question` and `active_in_scenario`, whether the selected scenario establishes the optional edge), `conditional_dependents` (on the prerequisite issue: `dependent` and `deciding_question` only; the established state is read from the dependent's `conditional_dependencies`), `activation` (on a CI: `role`, `evaluation`, `when_active_required_by` and `active_in_scenario`; on a CE: `role` and `activates`, with no scenario flag; `null` for M issues), `blocking_decisions`, `acceptance_only` (Class C), `evaluation_outcomes`, and `scenario_depends_on` and `scenario_dependents` (including gates and scenario edges).
- Each question reference carries the register's class and **resolution point** text. A bare OQ identifier is not sufficient authority for the scope of a multi-part decision; the register's resolution point is, and the register stays the only decision register.
- Per scenario (`scenario`): `activated_ci`, `dormant_ci`, `optional_edges_on`, `nodes`, `gated_edges`, `gates` (each gate's prerequisites), `order` (a deterministic topological order, the lexicographically smallest ready node first, with each node marked `gate`, `issue` or `dormant`) and `executable_issue_order`, which excludes dormant CI while the structural graph keeps them.

Any topological order is one valid order among many; planning-ID order is **not** an execution order.

## 11. Graph verification results and limitations

Results of the procedure above, executed against this document when it was last revised:

| Check | Result |
| --- | --- |
| Issues, per stage | 94; 8 / 19 / 11 / 12 / 12 / 8 / 19 / 5 |
| Classifications | 88 M, 3 CE, 3 CI |
| Explicit edges | 388; no duplicates, self-references, missing references or backward-stage edges |
| S3-T01 | Absent |
| Nodes with gates | 111 |
| Gated edges | 581 / 583 / 585 / 587 for 0–3 activated CI; each optional edge adds one |
| Scenarios | All 2^(3+2) = 32 combinations of the three activation flags and two optional edges acyclic |
| Activation and optional rules | Exactly the 3 approved activation mappings (each evaluation a prerequisite of its CI) and the 2 approved optional edges |
| Default-scenario order | 91 executable issues (the three dormant CI excluded) in a deterministic order |
| Register references | Every directly mapped issue exists in the graph; 81 issues have direct blocking decisions (S6-T13 maps only its evaluation outcome; Class C entries block acceptance only) |
| Negative checks | Removing one base edge (387 edges) or remapping an activation (`S6-T17` to `S6-T11`) is rejected with a non-zero exit |

Limitations: acyclicity does not prove that sequencing is functionally sufficient; the stage plans review the actual contracts. Validation results are evidence at the time of writing, not a status.

## 12. Inventory by stage and classification

| Stage | M | CE | CI | Total |
| --- | --- | --- | --- | --- |
| 0 | 8 | 0 | 0 | 8 |
| 1 | 19 | 0 | 0 | 19 |
| 2 | 11 | 0 | 0 | 11 |
| 3 | 12 | 0 | 0 | 12 |
| 4 | 12 | 0 | 0 | 12 |
| 5 | 8 | 0 | 0 | 8 |
| 6 | 13 | 3 | 3 | 19 |
| 7 | 5 | 0 | 0 | 5 |
| **Total** | **88** | **3** | **3** | **94** |

## 13. Coverage overview

Source coverage, not implementation status: every row is **planned**.

| Domain | SPEC | Architecture | Owning issues | Expected outcome | Verification | Open decisions | Deferrals |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Identity and three panels | §3–§5 | [identity](../architecture/identity-and-authorization.md), [panels](../architecture/filament-panels-and-resources.md) | S1-T01…S1-T13 | One identity, isolated panels, approved auth methods | L387, L397; VER-05, VER-16, VER-17 | OQ-07, OQ-36, OQ-46 | — |
| Catalog and taxonomy | §6–§7 | [catalog](../architecture/catalog-and-taxonomy.md), [localization](../architecture/localization-geography-and-accessibility.md) | S1-T16, S1-T17, S2-T01…S2-T11 | Draft catalog with constraints | L402; VER-18 | OQ-06, OQ-11a–c, OQ-12, OQ-40 | Publication to Stage 3 |
| Moderation and publication | §8 | [moderation](../architecture/moderation-and-publication.md) | S1-T18, S3-T03…S3-T07, S3-T11, S3-T13 | Non-disruptive moderation; single eligibility projection | L389, L398 | OQ-09, OQ-17, OQ-52, OQ-56, OQ-59 | — |
| Media processing and storage | §9 | [media](../architecture/media-and-storage.md) | S3-T08, S3-T09, S3-T10 | Private staging; safe promotion | L402; VER-08, VER-12 | OQ-13, OQ-14a, OQ-14b | — |
| Audits and internal notes | §9 | [moderation](../architecture/moderation-and-publication.md) | S1-T14, S3-T02, S3-T12 | Activity, audits, reviewed notes | VER-09, VER-15 | OQ-45, OQ-51 | — |
| Traveler ownership | §10 | [travelers](../architecture/travelers-trips-and-sharing.md) | S4-T01, S4-T09 | Owner XOR; claims | L399 | OQ-22, OQ-24, OQ-24b | — |
| Trips and sharing | §10 | [travelers](../architecture/travelers-trips-and-sharing.md) | S4-T02…S4-T05 | Trips, saved items, conversations, revocable shares | L400 | OQ-54, OQ-55g | — |
| Consents and sensitive preferences | §10–§11 | [privacy](../architecture/privacy-and-security.md) | S4-T06, S4-T07, S4-T08 | Consent-gated encrypted needs; anonymous stats | L401; VER-13 | OQ-11f, OQ-23, OQ-55f | — |
| Privacy requests and retention | §11–§12 | [privacy](../architecture/privacy-and-security.md), [backup runbook](../operations/backup-restore-and-data-lifecycle.md) | S4-T10, S4-T11, S4-T12 | Isolated exports; erasure; retention | L399; VER-10 | OQ-20a–d, OQ-21, OQ-34, OQ-41, OQ-58 | Restore verification to Stage 6 |
| Widgets | §11 | [ai-search](../architecture/ai-search-and-mcp.md) | S5-T01 | Admin widgets; additive FKs | — | OQ-49 | Public embeds to Phase 2 |
| Search and AI | §13 | [ai-search](../architecture/ai-search-and-mcp.md) | S5-T02…S5-T07 | Projection, full-text, dual embeddings, analytics | L391, L402; VER-07, VER-13 | OQ-15, OQ-16, OQ-33, OQ-57, OQ-60 | Chat UI to Phase 2 |
| MCP | §15 | [ai-search](../architecture/ai-search-and-mcp.md) | S5-T08 | Admin-only allowlisted tools | L397 | OQ-18 | — |
| Settings | §14 | [infrastructure](../architecture/infrastructure-and-integrations.md) | S1-T15, first consumers, S6-T01 | First-consumer settings; cluster | VER-14 | OQ-44a, OQ-44b-* | — |
| Infrastructure | §1, §14 | [infrastructure](../architecture/infrastructure-and-integrations.md), [local environment](../development/local-environment.md) | S0-T01…S0-T08, S1-T19, S6-T02, S6-T03, S6-T04 | Foundation, outbox, caching, workers | VER-01…VER-04, VER-06 | OQ-01…OQ-04, OQ-25, OQ-25b, OQ-27, OQ-31, OQ-43 | — |
| Operational integrations | §14–§15 | [queues runbook](../operations/queues-scheduler-and-monitoring.md) | S6-T05…S6-T10 | Webhooks, notifications, backups, health, GeoIP, analytics | VER-10 | OQ-05a, OQ-05e, OQ-26, OQ-30, OQ-35 | — |
| Optional capabilities | §15, §17 | [infrastructure](../architecture/infrastructure-and-integrations.md#15-conditional-capabilities) | S6-T11…S6-T13, S6-T17…S6-T19 | Recorded evaluation outcomes; activation only if approved | — | OQ-05d, OQ-13, OQ-29 | Sitemap deferred |
| PWA | §15 | [pwa](../architecture/pwa-and-offline-storage.md) | S6-T14, S6-T15 | Owner-scoped offline itinerary; no share-page caching | L402; VER-19 | OQ-05f, OQ-48 | — |
| Release verification | §18 | [testing](../development/testing-and-quality-gates.md) | S6-T16, S7-T01…S7-T05 | Authorization, privacy, accessibility, security, bootstrap | L397–L403; VER-11 | OQ-28, OQ-34 | — |

## 14. Original-to-final issue mapping

The original discovery proposal had **85** issues; the approved decomposition has **94**. The growth comes only from approved splits, not feature expansion.

| Original stage | Original IDs | Count |
| --- | --- | --- |
| 0 | S0-T01…S0-T08 | 8 |
| 1 | S1-T01…S1-T13 | 13 |
| 2 | S2-T01…S2-T11 | 11 |
| 3 | S3-T01…S3-T12 | 12 |
| 4 | S4-T01…S4-T12 | 12 |
| 5 | S5-T01…S5-T08 | 8 |
| 6 | S6-T01…S6-T16 | 16 |
| 7 | S7-T01…S7-T05 | 5 |
| **Total** | | **85** |

Introduced by approved splits (9): S1-T14, S1-T15, S1-T16, S1-T17, S1-T18, S3-T13, S6-T17, S6-T18, S6-T19. Relocated (count unchanged): original **S3-T01 → S1-T19** (`docs/issues/stage-1/S1-T19-transactional-outbox.md`); S3-T01 is retained only for historical traceability and has no specification. Every other original ID maps to itself, though many received approved scope or dependency refinements:

| Final ID | Scope movement |
| --- | --- |
| S0-T01 | Compatibility verification became the compatibility register and foundation-only resolution; feature-package acceptance moved to feature owners |
| S0-T02 | Skeleton scope and default-migration ownership clarified |
| S0-T03, S0-T04 | Early lightweight service verification; integration tests backfilled by S0-T06; no prerequisite on an unimplemented harness |
| S0-T08 | CI requires S0-T06, not a completed licensed Blueprint outcome |
| S1-T01 | Owns the foundational public ULID convention |
| S1-T02 | Role and permission foundation; administrative role UI moved to S1-T13 |
| S1-T03 | Super-admin authority; read-only UI display moved to S1-T13; requires S1-T14 |
| S1-T04 | Uses the early business context from S1-T17 |
| S1-T05 | Uses S1-T17, not business-registration completion |
| S1-T06 | Includes traveler registration, session revocation, recent-auth service and default-admin seeding |
| S1-T10 | Covers all approved authentication methods |
| S1-T11 | Uses the foundations split to S1-T17 and S1-T18 |
| S1-T12 | Includes required Localization settings |
| S1-T13 | Includes the read-only super-admin display |
| S1-T14 | **New** — activity-logging foundation split from S3-T02 |
| S1-T15 | **New** — persistent-settings foundation split from S6-T01 |
| S1-T16 | **New** — value types and model conventions split from S2-T01 and S2-T02 |
| S1-T17 | **New** — business and category foundation split from S1-T11, S2-T03 and S2-T07 |
| S1-T18 | **New** — approval-request schema and signup contract split from S3-T03 |
| S1-T19 | **Relocated** original S3-T01 transactional outbox |
| S2-T01 | Destination, timezone and point contracts moved to S1-T16 |
| S2-T02 | Core domain/package foundation moved to S1-T16 |
| S2-T03 | `business_categories` schema delivered by S1-T17 |
| S2-T06 | Draft-only catalog state foundation |
| S2-T07 | Profile behaviour and UI; initial schema belongs to S1-T17 |
| S3-T02 | Early activity foundation belongs to S1-T14 |
| S3-T03 | Complete initial schema belongs to S1-T18 |
| S3-T04, S3-T05 | Admission and first publication require all necessary safeguards |
| S3-T06 | Archive and restore moved to S3-T13 |
| S3-T13 | **New** — unpublish, archive, restore and slug redirects |
| S4-T09 | Explicitly includes consents and privacy-request ownership handling |
| S4-T12 | Does not claim complete operational scheduling before Stage 6 |
| S5-T01 | Additive nullable associations; preserves claim, export and deletion contracts |
| S6-T01 | Early settings foundation and domain classes belong to first consumers |
| S6-T04 | Completes operational integration; not the first outbox recovery capability |
| S6-T11 | Original Watchdog feature split into evaluation S6-T11 and conditional S6-T18 (**new**) |
| S6-T12 | Original generated avatars split into evaluation S6-T12 and conditional S6-T19 (**new**) |
| S6-T13 | Original impersonation split into evaluation S6-T13 and conditional S6-T17 (**new**) |

Accounting: 85 original identities (84 unchanged IDs + S3-T01 relocated) + 9 introduced = 94. No issue was removed or merged.

## 15. Documentation and implementation boundaries

- Batch 3 produces the roadmap, eight stage plans, the issue index and the specification template. Individual specifications followed in Batches 4 (Stages 0–3, 50 issues) and 5 (Stages 4–7, 44 issues); Batch 6 completed reconciliation, navigation and the [documentation index](../README.md).
- Reconciled in Batch 6 (P-D55): P-D33…P-D55 recorded in [decision-traceability.md](../decisions/decision-traceability.md) (P-D52 and P-D53 pending); the OQ-60 scope (P-D34) in the architecture documents; and widget-association ownership — S5-T01 adds `widget_id` to `visitors`, `trips` and `conversations`, while S5-T07 creates `question_logs` with `widget_id` in its initial schema ([data-model.md](../architecture/data-model.md#widgets), [Stage 5 plan](stage-5-ai-readiness.md#6-responsibilities)).
- No application implementation, dependency installation or service provisioning is authorized. Stage 0 starts only after the complete PRE-003 task is accepted and integrated and the operator authorizes it.
- External issues, boards and milestones belong to PRE-004.

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../decision-gate-template.md>
