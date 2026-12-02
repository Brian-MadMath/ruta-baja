# Phase 1 Roadmap and Dependency Graph

> **Status: approved planning baseline.** This document plans work; it records no implementation. No issue is Ready, in progress, accepted or integrated, and no application, dependency or service exists. Individual issue specifications are written in later documentation batches; their paths below are plain text until the files exist.

## 1. Purpose and source authority

The canonical Phase 1 roadmap: the stage structure, the stage-gate and readiness semantics, the **canonical issue dependency graph**, the conditional dependency and activation rules, the validation procedure, the coverage inventory and the original-to-final issue mapping.

| Source | Role here |
| --- | --- |
| [SPEC][spec] v1.2 §18 (L382–403) | Build sequence and required tests |
| Approved PRE-003 decisions (P-D1…P-D36), gates, amendments A-01…A-08 | Decomposition, amendments, this batch |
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

Operator-approved decisions recorded here as a **temporary planning reference**. Their incorporation into [decision-traceability.md](../decisions/decision-traceability.md) is deferred to Batch 6; this section is not a competing decision register.

| ID | Decision |
| --- | --- |
| P-D33 | Batch 2, including its corrective commit, is accepted at `5e8fce9`; the ten decision, development and operations documents are accepted |
| P-D34 | OQ-60's canonical scope is `question_logs` bucket composition **and** low-count suppression threshold; neither answer is approved. Narrower OQ-60 wording in the architecture documents is reconciled in Batch 6 |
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

Machine-checkable rules, kept separate from the base graph. Schema: `OPTIONAL|issue|prerequisite|deciding question` (the edge exists only when the question establishes it) and `ACTIVATION|implementation|evaluation` (the conditional implementation exists in the dependency structure only after the evaluation approves it).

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

The procedure below runs with the Python standard library, writes nothing, and reads only this document and the register. Run it from the repository root:

```bash
python3 -I - docs/plans/README.md docs/decisions/open-questions-and-risks.md < <(sed -n '/^<!-- validator:start -->$/,/^<!-- validator:end -->$/p' docs/plans/README.md | sed '1,2d;$d' | sed '$d')
```

<!-- validator:start -->
```python
import sys, re, json, itertools, graphlib
readme, register = sys.argv[1], sys.argv[2]
doc = open(readme, encoding='utf-8').read()
def block(name):
    m = re.search(r'<!-- %s:start -->\n```text\n(.*?)\n```\n<!-- %s:end -->' % (name, name), doc, re.S)
    return [l for l in m.group(1).splitlines() if l.strip()]
rows = [l.split('|') for l in block('canonical-graph')]
issue = {}
for i, c, slug, deps in rows:
    assert i not in issue, 'duplicate ' + i
    issue[i] = dict(id=i, stage=int(i[1]), classification=c, slug=slug,
                    path='docs/issues/stage-%s/%s-%s.md' % (i[1], i, slug),
                    depends_on=[] if deps == '-' else deps.split(','),
                    conditional_dependencies=[], blocking_decisions=[],
                    acceptance_only=[], evaluation_outcomes=[])
stage_counts = [sum(1 for v in issue.values() if v['stage'] == s) for s in range(8)]
edges = {(i, d) for i, v in issue.items() for d in v['depends_on']}
assert len(edges) == sum(len(v['depends_on']) for v in issue.values()), 'duplicate edge'
for i, d in edges:
    assert d in issue and d != i and issue[d]['stage'] <= issue[i]['stage'], (i, d)
assert 'S3-T01' not in issue
optional, activation = [], {}
for l in block('conditional-rules'):
    k = l.split('|')
    if k[0] == 'OPTIONAL':
        optional.append((k[1], k[2], k[3])); issue[k[1]]['conditional_dependencies'].append('%s if %s' % (k[2], k[3]))
    else:
        activation[k[1]] = k[2]
reg = open(register, encoding='utf-8').read().split('<!-- issue-index:start -->')[0]
for line in reg.splitlines():
    m = re.match(r'^\| (OQ-[0-9A-Za-z-]+) \|', line)
    if not m: continue
    cells = [x.strip() for x in line.strip().strip('|').split('|')]
    for i in re.findall(r'S\d-T\d\d', cells[5]):
        assert i in issue, (m.group(1), i)
        if cells[6] == 'C': issue[i]['acceptance_only'].append(m.group(1))
        elif (m.group(1), i) == ('OQ-05d', 'S6-T13'): issue[i]['evaluation_outcomes'].append(m.group(1))
        else: issue[i]['blocking_decisions'].append(m.group(1))
CI = sorted(i for i, v in issue.items() if v['classification'] == 'CI')
CE = sorted(i for i, v in issue.items() if v['classification'] == 'CE')
def gated(active, opt):
    g = {i: set(v['depends_on']) | {'STAGE-%d-ENTRY' % v['stage']} for i, v in issue.items()}
    g['PRE-003-ACCEPTED'] = set()
    for s in range(8):
        g['STAGE-%d-ENTRY' % s] = {'PRE-003-ACCEPTED' if s == 0 else 'STAGE-%d-EXIT' % (s - 1)}
        g['STAGE-%d-EXIT' % s] = {i for i, v in issue.items() if v['stage'] == s and v['classification'] == 'M'}
    g['STAGE-6-EXIT'] |= set(CE)
    for c in active: g['S6-T16'].add(c); g['STAGE-6-EXIT'].add(c)
    for (i, d, q), on in zip(optional, opt):
        if on: g[i].add(d)
    return g
results = []
for flags in itertools.product([False, True], repeat=len(CI) + len(optional)):
    active = [c for c, f in zip(CI, flags) if f]
    g = gated(active, flags[len(CI):])
    tuple(graphlib.TopologicalSorter(g).static_order())
    results.append((len(active), sum(flags[len(CI):]), len(g), sum(len(v) for v in g.values())))
print('issues', len(issue), 'per stage', stage_counts,
      'classes', {c: sum(1 for v in issue.values() if v['classification'] == c) for c in ('M', 'CE', 'CI')})
print('explicit edges', len(edges), 'nodes', results[0][2], 'scenarios acyclic', len(results))
print('gated edges by activated CI (no optional edges):',
      sorted({(a, e) for a, o, n, e in results if o == 0}))
reverse = {i: sorted(j for j, v in issue.items() if i in v['depends_on']) for i in issue}
order = list(graphlib.TopologicalSorter(gated([], (False, False))).static_order())
print('example order (all CI dormant, no optional edges), issues only:', [n for n in order if n in issue][:12], '...')
print('dependents of S1-T19:', reverse['S1-T19'])
print('issues with blocking decisions:', sum(1 for v in issue.values() if v['blocking_decisions']))
json.dump(issue['S1-T19'], sys.stdout, indent=1); print()
```
<!-- validator:end -->

The code prints counts, scenario results, a deterministic topological order for one explicitly selected scenario, a reverse-dependency sample and a machine-readable object. It produces the per-issue objects (`id`, `stage`, `classification`, `path`, `depends_on`, `conditional_dependencies`, `blocking_decisions`) in memory, keeping Class C entries (`acceptance_only`) and evaluation outcomes (`evaluation_outcomes`) out of `blocking_decisions`. No generated file is committed.

Any topological order is one valid order among many; planning-ID order is **not** an execution order.

## 11. Graph verification results and limitations

Results of the procedure above, executed against this document when it was written:

| Check | Result |
| --- | --- |
| Issues, per stage | 94; 8 / 19 / 11 / 12 / 12 / 8 / 19 / 5 |
| Classifications | 88 M, 3 CE, 3 CI |
| Explicit edges | 388; no duplicates, self-references, missing references or backward-stage edges |
| S3-T01 | Absent |
| Nodes with gates | 111 |
| Gated edges | 581 / 583 / 585 / 587 for 0–3 activated CI; each optional edge adds one |
| Scenarios | All 2^(3+2) = 32 combinations of the three activation flags and two optional edges acyclic |
| Register references | Every directly mapped issue exists in the graph |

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

- Batch 3 produces the roadmap, eight stage plans, the issue index and the specification template. Individual specifications follow in Batches 4 (Stages 0–3, 50 issues) and 5 (Stages 4–7, 44 issues); navigation and cross-link integration in Batch 6.
- No application implementation, dependency installation or service provisioning is authorized. Stage 0 starts only after the complete PRE-003 task is accepted and integrated and the operator authorizes it.
- External issues, boards and milestones belong to PRE-004.

[spec]: <../BajaTravel — Phase 1 Architecture Specification.2.md>
[tpl]: <../../decision-gate-template-filament5-boost.md>
