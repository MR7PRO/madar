# Applying the manual specification workflow

[Journey](journey.md) · [Workflow](workflow.md) · [Task ledger](../plans/tasks.md) · [Agent exercises](agent-lab.md)

The supplied Professional Vibe Coding knowledge base, version 1.0, identifies the manual sequence in LECTURE_018.S02.H02. This mapping uses the lecture identifiers so a reader with the course notes can locate the original discussion. The nine stages organize decisions. They do not imply one day per stage or the use of a particular CLI.

|Course stage|Question asked in this project|Artifact that answers it|
|---|---|---|
|1. Specification|What counts as a payment, and what must never happen while debt exists?|[AC04–AC08](spec.md) define amounts, version changes and failure outcomes.|
|2. Planning|Which part of the old flow can be retained?|[Feature 010 plan](../specs/010-settlement-handoff/plan.md) keeps one payment writer.|
|3. Analysis|What might fail if a form is reopened, translated or printed?|[Task ledger](../plans/tasks.md) separates stale actions, visual feedback, translation and physical output.|
|4. Clarification|Does 240 authorize the desk to collect both amounts immediately?|[D02](project-memory.md) records the owner's explicit handoff choice.|
|5. Implementation|Which change can be reviewed in isolation?|[Local history](git-history.md) separates the read-only review, dependency repair, profile lookup and bilingual revision.|
|6. Testing|What observations would distinguish accidental success from correct behavior?|[Verification](verification.md) includes HTTP, independent arithmetic, process contention and screen replay.|
|7. Debugging|What failed first and what was merely downstream?|[G3 and G5](gotchas.md) separate the write failure from autoload errors and profile lookups from the directory.|
|8. Review|How can a plausible but wrong implementation pass a narrow check?|[Agent lab](agent-lab.md) pairs independent measures, including a control that removes a price token.|
|9. Documentation|Can another reader reproduce the decision from the archive alone?|[Walkthrough](journey.md), evidence files and [engineering report](../report.pdf) provide three entry points.|

## Keeping context useful

The course discussions of context, project memory and specialized procedures motivated a distinction between short instructions and durable examples. AGENTS.md routes work. The constitution constrains it. A single feature folder supplies local decisions. The reviewer loads unrelated feature notes only if an invariant crosses that boundary.

For example, a request to change the receipt's language needs U5, D03 and the receipt template. Loading every installation command first would distract from identity preservation. A report of a missing autoloader should start with the CLI check and G3. It should not trigger a rewrite of MembershipService.

## A consistency exercise

Choose H3. Underline the word “review” in the brief for that feature. Find the GET route and identify the point at which the application checks current eligibility. Then locate the payment POST. Before executing the request, predict whether balance, receipt count, end and version change. Compare the prediction with the [focused test](../tests/Feature/HandoffTest.php).

Now introduce a hypothetical change that registers a payment on the GET route. The screen might still show the correct price and the final account might still show zero. The second read and the receipt count expose the mistake. The smallest change is to restore a read-only GET and leave the transaction behind deliberate confirmation.

## Feedback versus implementation choices

The assignment supplied the application scope and submission constraints. Ayham chose the two-receipt handoff, reported the installation experience and requested two languages, two appearances, an original identity and a more connected engineering record. The implementation selected the preview size, ordering, session scope and language pair. Those choices can be revisited without reopening the financial policy. Codex assisted with specification refinement, code, tests, visual assets, review and documentation. See [the milestone sequence](git-history.md) for the local commit order.

## The nineteen lectures in the final review

The examples below use the supplied Professional Vibe Coding v1.0 numbering. The distinction in the last column matters when presenting this as a teaching example.

|Lecture|Application or comparison|Evidence and boundary|
|---|---|---|
|001 · Agent foundations|Define the operator's decision before proposing a feature.|[D02](project-memory.md) preserves the owner's choice.|
|002 · Setup|One short entry point routes work to local specialists.|[AGENTS.md](../AGENTS.md) and [compatibility entry](../CLAUDE.md).|
|003 · Context|Start with one contract, counterexample and expected observation.|[014](../specs/014-hardening/spec.md) complements the earlier functional specification.|
|004 · Tools and permissions|Reviewers worked on separate copies. Temporary databases could be changed.|[Execution boundaries](agent-lab.md) distinguish file modes from OS isolation.|
|005 · Modes|Write acceptance examples before implementing.|[Plan](../specs/014-hardening/plan.md) and [ordered commits](evidence/hardening/history.txt).|
|006 · Commands and skills|A question about money can require a ledger check and a display check.|[Cases 13–15](skills-evaluation.md) connect arithmetic to historical identity.|
|007 · Subagents|Independent reviews produced different failure mechanisms.|[Assignments](agent-lab.md) link to separate evidence.|
|008 · MCP|A potential external service integration was unnecessary for the local ledger.|[Architecture](architecture.md) keeps payment handling local. No application MCP server is claimed.|
|009 · Hooks|Automate repeatable checks at the release boundary.|[CI](../.github/workflows/madar.yml) is the chosen analogue. No local agent hook was installed.|
|010 · Team coordination|A reviewer can reopen an issue after the first fix.|[Calendar recheck](evidence/hardening/falakclock-recheck.md) led to one more test.|
|011 · UI patterns|A desk operator needs keyboard search and a printable historical record.|[Live browser record](evidence/hardening/miftahdesk-recheck.md).|
|012 · Scope|A passing filename check can hide a weaker assertion.|[Real Git mutations](../scripts/scope_controls.py) test the stop condition.|
|013 · Memory|Keep rationale, uncertainty and source together.|[Attribution register](project-memory.md).|
|014 · Multiple projects|Separate disposable checkouts prevented evidence and application changes from mixing.|[Baseline](evidence/hardening/baseline.json). This is one project with multiple working copies.|
|015 · Reliable testing|Count queries and compare committed rows after contention.|[Local output](evidence/hardening/gates.txt).|
|016 · Architecture|Route, request, injected service and Eloquent transaction have different responsibilities.|[Design review](assurance.md) covers the Laravel implementation.|
|017 · Debugging|Force midnight during a query instead of guessing about a timing bug.|[Regression](../tests/Feature/BoundaryTest.php) and [failures](evidence/hardening/red.txt).|
|018 · SPEC|Link every story to acceptance, implementation and evidence.|[Traceability](traceability.md) extends the nine stages above.|
|019 · Roadmap|Draw a boundary around the next workshop and evidence still needed.|[Closeout](closeout.md) records the hosted result and the limits of simulated printing.|

The lecture map explains the development process. [External verification references](assurance.md) informed concrete security and SQLite decisions. The [Agent Skills evaluation guide](https://agentskills.io/skill-creation/evaluating-skills) informed the paired procedure trials. The numerical results come from MADAR runs.

## Applying the course again in 016–019

The lecture numbers above follow the supplied *Professional Vibe Coding for Software Engineers*, unified knowledge base v1.0, entries LECTURE_001 through LECTURE_019. Lecture 018, section S02.H02, anchors the manual process. The private reference is cited by identifier, without copying its text into the distribution. The original assignment asks for a web project, AI-assisted engineering, project-specific review and testing procedures, protection against unnecessary edits and a documented submission. The portfolio, performance budget and release comparison are extensions chosen for MADAR. See the [brief-to-evidence matrix](traceability.md).

**A second worked example.** An operator moves from a laptop to a narrow window while a chart point owns focus. Lecture 011 suggests examining what the user sees. Lecture 017 asks which event first changes the state. In the [014 investigation](evidence/hardening/tooltip-014.md), the breakpoint handler moved focus even though the drawer was already shut. Adjusting the tooltip's color would not have restored keyboard ownership. This is why 016 can change the sidebar's appearance while 017 retains the resize assertion.

**A review exercise.** For lectures 003, 007, 010 and 012, give a reviewer only the [016 paths](../specs/016-orbit/scope.json), the [017 acceptance case](../specs/017-access/spec.md), the observed focus sequence and the original tests. Ask whether disabling a CSS animation proves the financial request still occurs once. The reviewer needs a second observation, the outbound requests in [browser smoke](../scripts/browser_smoke.py), and a third for persisted consequences, the replay case in [BillingTest](../tests/Feature/BillingTest.php). The distinction connects lectures 015 and 016 to a practical responsibility boundary.

**A handoff exercise.** Use [D14](project-memory.md) to reconstruct the change of direction. A new report may describe later work. Its existence cannot establish that a remote run passed or that an earlier submission contained those changes. The [release record](unified.md) draws the line between project memory and new measurements.
