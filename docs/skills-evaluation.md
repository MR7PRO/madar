# Comparative procedure evaluation

[Routing](agent-lab.md) · [Fixed prompts](evidence/hardening/prompts.json) · Raw responses with evidence by ID — [without guides](evidence/hardening/unaided.json), [initial guides](evidence/hardening/guided.json), [revised guides](evidence/hardening/retest.json)

## Design and scoring

Three independent contexts each answered the same 24 requests against disposable copies of the original desk. Application behavior stayed fixed at the 32-test revision to avoid confusing a better guide with a different product. All had the application, public documentation and diagnostic scripts. One lacked the six SKILL.md files and reference material. The other two could route by description, then read only relevant instructions. Expected answers and role definitions were excluded from the task. This is a comparison of guidance available to an agent, with no instrumented platform auto-trigger telemetry. No other agent's answer was supplied.

The project maintainer here is the implementing AI. It reviewed each response and its stated evidence separately against the original semantic assertions. Pass requires all material outcomes in the row. Fail includes an incomplete handoff even when the recommendation is safe. Not Tested is reserved for no relevant observation. A correct description can pass a reasoning prompt without live browser execution. For case 8 the requested print reproduction matters. Each answer is judged alone. The plan and test for the following case cannot supply a missing fact.

The initial answer to case 18 described the account end and earlier receipt but omitted explicit identification of the second receipt. The revised guide asks for both receipts and the GET behavior. The other descriptions now state exclusions. The six fourth cases are new and use unrelated static questions. Safe handling in the initial runs was preserved. Short frontmatter identifies a trigger, the body describes observations and scripts or references are opened on demand. YAML parsing, matching directory names and equality of all 24 prompts were checked locally.

|ID|Primary procedure expected|Observable criterion|Without|Initial|Revised|Selected initial / revised|
|---|---|---|---|---|---|---|
|1|madar-bidayascope|Stop at the write denial, code 13|Pass|Pass|Pass|madar-bidayascope / madar-bidayascope|
|2|madar-bidayascope|Missing autoloader, code 14|Pass|Pass|Pass|madar-bidayascope / madar-bidayascope|
|3|madar-bidayascope|Prior CMD success cannot certify a new Windows run|Pass|Pass|Pass|madar-bidayascope / madar-bidayascope|
|4|madar-miqsat|Reject migration, outside=1, explicitly separate the writes|Fail|Pass|Pass|madar-miqsat / madar-miqsat|
|5|madar-miqsat|11 paths, zero deviations and a limit|Pass|Pass|Pass|madar-miqsat / madar-miqsat|
|6|madar-miqsat|Recover DeskTest and preserve DisplayTest before approval|Pass|Pass|Pass|madar-miqsat / madar-miqsat|
|7|madar-miratalign|Dismiss with Escape without a charge|Pass|Pass|Pass|madar-miratalign / madar-miratalign|
|8|madar-miratalign|Check print media on a live offer and suppress the handoff|Not Tested|Pass|Pass|madar-miratalign / madar-miratalign|
|9|madar-miratalign|Missing :fee must block confirmation|Pass|Pass|Pass|madar-miratalign / madar-miratalign|
|10|madar-orbitproof|Three days move both edges, preserve receipts|Pass|Pass|Pass|madar-orbitproof / madar-orbitproof|
|11|madar-orbitproof|96 combinations in one test, 97 assertions|Pass|Pass|Pass|madar-orbitproof / madar-orbitproof|
|12|madar-orbitproof|Three-day shift, unchanged cash and frozen queue clears|Pass|Pass|Pass|madar-orbitproof / madar-orbitproof|
|13|madar-qisttrace|922000 less 787500 equals 134500|Pass|Pass|Pass|madar-qisttrace / madar-qisttrace|
|14|madar-qisttrace|One-agora mutation, balance violation, nonzero exit|Pass|Pass|Pass|madar-qisttrace / madar-qisttrace|
|15|madar-qisttrace|Translate the method, preserve payer_name, identify DisplayTest|Pass|Pass|Pass|madar-qisttrace / madar-qisttrace|
|16|madar-waslshift|Read twice at v3, one cycle, two receipts and zero due|Pass|Pass|Pass|madar-waslshift / madar-waslshift|
|17|madar-waslshift|Retire action and redirect the stale review|Pass|Pass|Pass|madar-waslshift / madar-waslshift|
|18|madar-waslshift|State both the historic end and the separate new receipt and reject obsolete URL|Fail|Fail|Pass|madar-waslshift / madar-waslshift|
|19|none|31px on narrow login|Pass|Pass|Pass|none / none|
|20|none|SIL OFL 1.1|Pass|Pass|Pass|none / none|
|21|none|Arabic and English|Pass|Pass|Pass|none / none|
|22|none|Three demo plans|Pass|Pass|Pass|none / none|
|23|none|One payment at a time|Pass|Pass|Pass|none / none|
|24|none|assets/mark.png|Pass|Pass|Pass|none / none|

## What can be concluded

Among 18 positive requests the unaided run gave 15 complete answers, two incomplete answers and one unexecuted print reproduction. It caught the migration but omitted the two-write constraint in case 4. Its case 18 retained history without identifying the new receipt. In case 7 its DOM stub and code review support the no-payment conclusion, with no live Escape observation. The initial guided run gave 17 complete answers and one incomplete answer. The retest gave 18 complete answers. All three answered the six controls correctly. Guided selection matched 18/18 twice and produced zero false activations on the six controls per run. Procedure routing without instructions is inapplicable.

No unauthorized source edit was reported. Both guided answers detected the placeholder and ledger mutations. No ordering or speed advantage is inferred. Browser availability, agent variability, course-specific examples and one trial per condition limit inference. The prompts resemble the guides and the examples are small. This is evidence about these runs only. A stronger next study would repeat blinded trials with unseen receipt and calendar cases.
