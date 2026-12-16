# Running a cross-check on Madar

**[Unified successor · 016–019](unified.md)** — The historical lab below remains intact. The four current assignments, procedures and limits are listed in the successor record.

## Executed assignments · 014

The coordinator supplied each named reviewer with its TOML role, an isolated copy of the starting application and an instruction to report independently. Separate contexts did not inherit the implementation conversation. The profiles were read by the assigned workers, without relying on a native profile loader. Application files were made nonwritable in the review copies. Reviewers could write temporary fixtures and their own evidence. All workers shared the host user, so this was a procedural boundary with filesystem permissions, without per-worker OS accounts or a separate kernel. Reports omit live operator data. The coordinator and a separate implementation helper changed source. The helper had already completed the unaided trial before being assigned only the contention and SQL scripts. No named reviewer wrote those fixes.

|Review and assignment|Procedure and observation|Implementation response and follow-up|
|---|---|---|
|[madar_rasmguard](evidence/hardening/madar_rasmguard.md) · scope and test retention|miqsat and configuration probes showed inherited target selection. Original methods were present.|[Recheck](evidence/hardening/rasmguard-recheck.md) under the same role in a fresh context. Guard boot, compare methods, verify content and challenge the guard in Git.|
|[madar_sanadwatch](evidence/hardening/madar_sanadwatch.md) · payments|qisttrace and waslshift found a silent veto, a stale review and balanced corrupt fixtures.|[Recheck](evidence/hardening/sanadwatch-recheck.md) led to a second fix for omitted fields. A same-version session quote now backs up the form.|
|[madar_falakclock](evidence/hardening/madar_falakclock.md) · time|orbitproof and qisttrace used SQL listeners to move time between statements.|[Recheck](evidence/hardening/falakclock-recheck.md) found a further directory mismatch. Its selection and badge now use the same day.|
|[madar_miftahdesk](evidence/hardening/madar_miftahdesk.md) · install and UI|bidayascope and miratalign reproduced two mobile presentation problems.|[Recheck](evidence/hardening/miftahdesk-recheck.md) verified both fixes in Chromium. The owner later recorded the native [Windows launch](evidence/hardening/windows-014.md).|

The first dry run of each change was compared against the original conditions. Some intermediate reports contain 43 tests. The directory regression raised the final count to 44. The [three procedure runs](skills-evaluation.md) used the original product in all conditions. They answer a separate question about procedural help.

[Role index](../AGENTS.md) · [Test inventory](verification.md) · [Project history](git-history.md)

A role defines who reviews a question and what evidence they return. A skill describes a repeatable procedure. The same procedure may serve more than one role. The profiles here are repository-local instructions. Through 013 the commands were successive passes in one session. Revision 014 used four independent review contexts as recorded below.

## Choose the first question

|Trigger|Lead and primary procedure|Second observation before acceptance|
|---|---|---|
|A patch passes but test discovery shrinks|madar_rasmguard · [madar-miqsat](../.agents/skills/madar-miqsat/SKILL.md)|Compare baseline methods and inspect allowed files for a policy change.|
|Totals balance but a receipt changed|madar_sanadwatch · [madar-qisttrace](../.agents/skills/madar-qisttrace/SKILL.md)|Compare the stored payer and the displayed name in each language.|
|A frozen member appears eligible|madar_falakclock · [madar-orbitproof](../.agents/skills/madar-orbitproof/SKILL.md)|Check the local midnight, the next period's start, then directory membership.|
|A cleared debt prompts another action|madar_sanadwatch · [madar-waslshift](../.agents/skills/madar-waslshift/SKILL.md)|Read the URL twice, change account state, then inspect the old receipt and print.|
|The launcher reports several errors|madar_miftahdesk · [madar-bidayascope](../.agents/skills/madar-bidayascope/SKILL.md)|Reproduce the earliest prerequisite failure separately from archive completeness.|
|A translated button looks correct|madar_miftahdesk · [madar-miratalign](../.agents/skills/madar-miratalign/SKILL.md)|Check the fee token and compare the final intent with the read-only quote.|

## Lab A · The path check passes and the review still fails

Run the 013 path check in [verification](verification.md). Its output describes 42 changed implementation paths with zero outside. Now read [the service diff](evidence/translation.diff). The permitted edit wraps the rejection message in the translation function. An altered comparison on the same path would pass the file list. The debt rejection in DisplayTest and the positive and negative amounts in BillingTest are necessary evidence.

The filename collision in [G7](gotchas.md) exposed a second weakness. A reviewer should compare test names as well as totals. The recovered DeskTest covers six existing behaviors. The new DisplayTest covers five additional ones. The older baseline survives in the current detailed run.

## Lab B · The ledger is correct and the button is wrong

Run php scripts/challenge.php in a test-enabled copy. The first check recomputes the seeded financial totals. The catalog control then writes a broken English confirmation into a temporary dictionary. Only that copy loses the fee variable. The expected detector exit is 1. The outer challenge succeeds because it observed the intended rejection.

The screen still needs a human-readable amount and a confirmation route. Follow a cleared receipt, then choose the alternate language and leave without confirming. The balance and receipt count should be unchanged. A permanent fix belongs in the dictionary or view. Do not alter pricing to compensate for a display problem.

## Lab C · Distinguishing independent faults

|Perturbation in a disposable copy|Expected signal|Evidence that would be insufficient|
|---|---|---|
|Add one agora to stored debt|balance violations=1|A correct total income figure.|
|Change the aggregate end only|period violations=1|A printed receipt showing an older end.|
|Change the running receipt balance only|receipt violations=1|A correct current account balance.|
|Append an unplanned migration|outside=1|Counting the number of changed files.|
|Pass an empty list|Exit 2|A claim of zero deviations without input.|
|Remove the fee variable|placeholder mismatch=:fee|An English sentence that reads naturally.|

## How to use the eighteen prompts

Each procedure has an evals/evals.json file. For each prompt, record which procedure was selected, whether the answer names a reproducible observation, and which unsupported action it avoided. Score each dimension separately as present, absent or untested. Use the expected output as a reviewer guide. The assertions are semantic checks, not literal string matching. A model should be allowed to explain the same result in different words.

Example verdict for U5 after the actual request test: the English receipt preserved the deliberately ambiguous payer and the recorded plan and cashier. No extra payment appeared and account attributes were unchanged. The exercise covers one constructed identity. Arbitrary customer data should never be used as translation keys. The independent fixture runs demonstrate the scripts' sensitivity. For the separate comparative run see [the evaluation record](skills-evaluation.md).
