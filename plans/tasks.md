# Engineering task ledger

[Start here](../README.md) · [Product rules](../docs/spec.md) · [Decision log](../docs/project-memory.md) · [Course walkthrough](../docs/course.md) · [Verification](../docs/verification.md)

This is a reconstruction of work items from the feature decisions, source history, owner feedback and tests. It expands the former thirteen summary rows. Task numbers identify deliverables and dependencies. They do not stand for commits, elapsed days or separate conversations. Each section ends with a reason to reopen the work.

**Reading a row.** Follow the ID in the contract column, repeat the action, then compare the observation with the linked evidence for that section. Checked rows describe delivered work. Owner feedback and remaining checks are called out separately. The evidence used for an older defect may describe a deliberately broken version.

## 01 · Define what the desk can promise

[Constitution](../docs/constitution.md) · [Product specification](../docs/spec.md) · [Source history](../docs/git-history.md)

|ID|Contract|Action|Exit observation|
|---|---|---|---|
|[x] T01|Brief|Extract the five operator actions from the assignment and identify the blocking rule.|Adding a member, opening a plan, collecting, pausing and renewing all have a route. Prior debt prevents renewal.|
|[x] T02|D01|Find an example that makes previous debt possible.|The first 180 is billed on account. A future renewal must be prepaid.|
|[x] T03|AC03|Separate a person from a contract.|The demonstration starts with 42 people and 41 subscriptions. One can start later.|
|[x] T04|AC04|Define a smallest collectible unit.|One agora is representable. Extra precision fails before insertion.|
|[x] T05|D04|Decide which day the member loses access.|The end is exclusive in Asia/Gaza. A late renewal begins on the date of payment.|
|[x] T06|D05|List the data the browser may propose.|Method, amount, intent and version are checked. Staff identity and coverage come from the server.|

**Exit question.** Could one valid action mean either reducing a balance or extending time? If so, return to D02 before adding UI.

## 02 · Reach a usable account

[Directory cases](../tests/Feature/DeskTest.php) · [Member form](../app/Http/Requests/MemberRequest.php) · [Route inventory](../docs/evidence/routes.json)

|ID|Contract|Action|Exit observation|
|---|---|---|---|
|[x] T07|AC01|Visit private routes as a guest.|A login redirect precedes access to member information.|
|[x] T08|AC01|Attempt a bad password and then a valid session.|Invalid credentials leave the desk private. The accepted user reaches the dashboard.|
|[x] T09|AC02|Create an identity with no plan.|The profile appears under the no-membership filter.|
|[x] T10|AC02|Supply a malformed or repeated phone.|The request fails and the existing member count does not grow.|
|[x] T11|AC03|Propose an unknown plan while creating a profile.|No orphan member remains from the rejected combined operation.|
|[x] T12|AC03|Activate a waiting profile and try again.|One subscription exists and one opening period is due.|
|[x] T13|AC02|Edit the name and repeat the phone search.|The live directory finds the revised profile. Historical receipts have their own identity check.|
|[x] T14|AC09|Compare a one-row filter with a full directory page.|The membership and plan lookups stay bounded as the result expands.|

**Reopen when** a new identity field is searchable. Repeat both the directory query check and the historical receipt case.

## 03 · Charge one intent at a time

[Money parser](../app/Support/Money.php) · [Service](../app/Services/MembershipService.php) · [Billing tests](../tests/Feature/BillingTest.php)

|ID|Contract|Action|Exit observation|
|---|---|---|---|
|[x] T15|AC04|Parse amounts without floating-point ledger arithmetic.|The service receives integer agorot. A fractional cent is rejected.|
|[x] T16|AC04|Pay 120 against 180.|One settlement leaves 60. Neither the period count nor its end changes.|
|[x] T17|AC05|Attempt to renew with positive debt.|A full fee still fails. Compare version, balance, cycle count and receipt count.|
|[x] T18|AC04|Leave one agora outstanding, then settle it.|The remaining debt is exact at both steps.|
|[x] T19|AC05|Offer more than the debt as a settlement.|The request is rejected without automatically purchasing coverage.|
|[x] T20|AC06|Offer less than the plan price as a renewal.|The period is unchanged. No deposit is held for a future renewal.|
|[x] T21|AC06|Pay the exact fee before expiry.|The new period starts at the current end. A new receipt records the extension.|
|[x] T22|AC06|Repeat the case after expiry.|The period starts today. The lapsed interval is left uncovered.|
|[x] T23|AC08|Submit an old version after a valid write.|The second request fails and cannot duplicate the payment.|
|[x] T24|AC08|Force a receipt insert failure after a cycle change.|The enclosing transaction restores the account and period.|
|[x] T25|D03|Edit a payer after collection.|The old spelling remains on the receipt while the profile changes.|

**Stop condition.** An accepted payment without one new receipt, or any rejected payment with a changed account, blocks delivery.

## 04 · Preserve days already paid for

[Calendar oracle](../tests/Feature/CalendarTest.php) · [Boundary examples](../.agents/skills/madar-orbitproof/references/cases.md) · [Account model](../app/Models/Subscription.php)

|ID|Contract|Action|Exit observation|
|---|---|---|---|
|[x] T26|AC07|Attempt an invalid pause duration or resume an active contract.|The invalid request leaves the existing end unchanged.|
|[x] T27|AC07|Pause for ten days with a prepaid future period.|The current end and both future edges shift together.|
|[x] T28|AC07|Return on day three of ten.|Seven unused days are removed and only three are retained.|
|[x] T29|AC07|Resume immediately on the last covered day.|The original end returns. No day is created or lost.|
|[x] T30|AC07|Move the test clock across the scheduled return.|The derived state becomes active without another extension.|
|[x] T31|AC05|Settle a frozen account and try to renew it.|The balance can clear. A new period waits until return.|
|[x] T32|AC07|Repeat the oracle for four starts, three plans and eight return combinations.|96 date scenarios run inside one PHPUnit test, including leap and year boundaries.|

**Review point.** Compare the shared boundary of both periods. Checking only the final account date can conceal a gap or overlap.

## 05 · Turn the second visit into a decision

[H1–H6](../specs/010-settlement-handoff/spec.md) · [Before](../docs/evidence/handoff-red.txt) · [After](../docs/evidence/handoff-green.txt) · [Patch](../docs/evidence/offer-fix.diff)

|ID|Contract|Action|Exit observation|
|---|---|---|---|
|[x] T33|D02|Clarify the 240 offer with the owner.|The chosen workflow records 60 first and offers a separate review for 180.|
|[x] T34|H1|Reproduce the ambiguous single submission.|The rejected 240 does not change the earlier 120 receipt or the 60 debt.|
|[x] T35|H2|Run the new handoff examples against the older application.|Four failures expose missing offer markup and missing review routing.|
|[x] T36|H2|Expose a summary on the eligible settlement.|The operator sees zero outstanding, the unchanged end and a separate price.|
|[x] T37|H3|Open the review twice and compare snapshots.|Navigation creates no payment. Closing the page remains safe.|
|[x] T38|H4|Choose a method and confirm 180 once.|A single renewal uses the existing payment endpoint. Across both visits, three receipts total 360.|
|[x] T39|H5|Return through the previous receipt and its bookmarked review.|The old suggestion is gone. A stale URL returns to the receipt.|
|[x] T40|H5|Pause between viewing the settlement and opening the review.|Eligibility is checked again before displaying an actionable price.|
|[x] T41|H6|Inspect print media while an offer is visible on screen.|The receipt survives. Live advice, navigation and buttons disappear.|

**Why this phase exists.** The old profile link technically allowed a second payment. It did not tell the operator what had already occurred. The new summary resolves that ambiguity.

## 06 · Challenge the evidence

[Race](../scripts/race.php) · [Controls](../docs/evidence/controls.txt) · [Measured reads](../docs/evidence/profile-query.txt) · [Profile patch](../docs/evidence/profile-fix.diff)

|ID|Contract|Action|Exit observation|
|---|---|---|---|
|[x] T42|AC08|Race two workers using one observed version.|One is accepted and one is stale. The remaining balance is 44000 agorot.|
|[x] T43|AC09|Recompute fees and collections outside the service.|922000 less 787500 leaves 134500 agorot. Independent streams avoid double-counting.|
|[x] T44|D03|Change the running receipt balance by one agora on a copy.|The receipt control identifies a violation despite unchanged aggregate income.|
|[x] T45|AC07|Move only the subscription end on a second copy.|The period check rejects the disagreement.|
|[x] T46|AC04|Change stored debt independently of receipts.|The balance check rejects the extra agora.|
|[x] T47|Q1|Compare one and eight receipts on a real profile response.|The original 11 and 32 statements expose three extra lookups per additional row.|
|[x] T48|Q1|Pass the known owner only in the profile.|Both responses now take eight statements. A separate test checks mixed owners.|
|[x] T49|Scope|Challenge a path list with a migration and then no evidence.|The extra file returns 1 and an empty list returns 2. Neither is accepted.|

**Reopen when** a shared partial starts to traverse another relation. Run both the global-list and single-owner examples.

## 07 · Recover from an installation failure

[Installer specification](../specs/011-local-install/spec.md) · [Failure evidence](../docs/evidence/install.txt) · [Lock comparison](../docs/evidence/dependency-delta.txt)

|ID|Contract|Action|Exit observation|
|---|---|---|---|
|[x] T50|D06|Read the original Windows failure in execution order.|A denied temporary file precedes the missing autoloader. The Windows-specific cause remains unknown.|
|[x] T51|I1|Reproduce a blocked write in a disposable directory.|The new probe stops at exit 13 before Composer proceeds.|
|[x] T52|I2|Try setup without a usable autoloader.|The launcher stops at 14 with a recovery path.|
|[x] T53|I3|Compare retained packages after removing unnecessary tools.|Six packages leave the lock. Existing retained versions are preserved.|
|[x] T54|I4|Run preparation twice in the same extraction.|The environment stays intact and the seed remains repeatable.|
|[x] T55|I5|Record the owner's subsequent CMD launch.|Ayham reported that the preceding package opened. This is revision-specific feedback.|

**Follow-up.** T55 records the earlier package. T75 records Revision 014 on the owner’s Windows device.

## 08 · Rebuild the daily desk

[U1–U6](../specs/013-desk/spec.md) · [UI decisions](../docs/experience.md) · [Failing examples](../docs/evidence/display-red.txt) · [Passing examples](../docs/evidence/display-green.txt)

|ID|Contract|Action|Exit observation|
|---|---|---|---|
|[x] T56|U1|Write the language, queue and identity examples before changing routes.|Four new examples fail on the existing desk.|
|[x] T57|Scope|Compare the discovered suite with the 27-test baseline.|A filename collision displaced six tests. Restore DeskTest and keep DisplayTest separate.|
|[x] T58|U1|Switch before login and authenticate.|The session retains English and the document direction becomes LTR. Arabic restores RTL.|
|[x] T59|U1|Submit an unsupported locale.|The validation error leaves the previous language intact.|
|[x] T60|U2|Toggle night mode and navigate to another page.|Appearance persists in the browser. Print uses a white surface.|
|[x] T61|U3|Reuse each directory scope and cap the preview.|The ordered first three IDs match the chosen predicate. Full-list links carry the status.|
|[x] T62|U3|Change the queue and chart range in sequence.|Both selections survive. The queue is independent of the revenue window.|
|[x] T63|U4|Open search with Ctrl K and a slash. Dismiss with Escape.|The dialog closes without a write. The same phone finds one profile and three payments.|
|[x] T64|U5|Give a payer the exact Arabic spelling of a translated payment method.|Only the method becomes English. The payer and snapshot remain literal.|
|[x] T65|U6|Reject bad phone input and a renewal with debt in both languages.|Localized messages surface with no change to the account or payment count.|
|[x] T66|U6|Cancel a language switch on a partially filled form.|The existing value survives cancellation. No saved draft is promised.|
|[x] T67|U6|Inspect six English views at 320, 390, 768 and 1024 pixels plus Arabic phone flows.|The browser checks document width, keyboard flow and simulated print.|
|[x] T68|U6|Remove the price token from a disposable English confirmation.|The catalog check fails on the missing fee placeholder.|

**Exit question.** Can a language switch change the meaning of the receipt? A translated user name, missing price or extra write reopens this phase.

## 09 · Make the work independently reviewable

[Role index](../AGENTS.md) · [Worked review](../docs/agent-lab.md) · [Verification](../docs/verification.md) · [Report](../report.pdf)

|ID|Contract|Action|Exit observation|
|---|---|---|---|
|[x] T69|Review|Assign each role an overlap with another check.|A green financial sum cannot excuse a translated payer or a stale receipt action.|
|[x] T70|Review|Supply three evaluation prompts per procedure.|Six procedures have 18 evaluation inputs. These are review fixtures, counted separately from PHPUnit.|
|[x] T71|Scope|Compare the 013 implementation delta with its declared paths.|42 implementation paths are in scope. Service review finds only translation of rejection text.|
|[x] T72|Handoff|Remove the numeric PDF name and change the archive validator.|The ZIP keeps the student number. Its one PDF is named report.pdf.|
|[x] T73|I5|Compare two clean local PHP environments.|Both ran the same 32 baseline tests before the 014 additions. The race and independent controls are separate checks.|
|[x] T74|Evidence|Cross-check the Markdown links, role names, skill metadata and report.|The artifact inspection checks that a reviewer can reach the referenced files.|
|[x] T75|I5|Confirm the owner can start Revision 014 on native Windows.|[Console evidence](../docs/evidence/hardening/windows-014.md) shows XAMPP PHP 8.2.12 and Artisan on port 8000. The owner reached the login and overview. No Windows PHPUnit result was supplied.|
|[ ] T76|Hardware follow-up|Print an example on a physical desk printer.|Open. Inspect margins and paper size. The browser run emulates print only.|

T75 covers native use. T76 remains open for physical printing. For an independent walkthrough, start with [one member across four documents](../docs/journey.md).

## 014 · From independent observations to a tested handoff

[Specification](../specs/014-hardening/spec.md) · [Plan](../specs/014-hardening/plan.md) · [Traceability](../docs/traceability.md) · [Findings](../docs/closeout.md)

|Task|Contract|Action|Exit evidence|
|---|---|---|---|
|[x] T77|R14|Re-run the original ZIP and inventory its tested surface|Baseline run, hashes and package list|
|[x] T78|R15|Separate the demo, force the environment and verify the resolved target|External canary unchanged and no new demo after test mode|
|[x] T79|R16|Reproduce the veto and stale late quote before changing the writer|Both rendered forms and the same-session omission case reject drift|
|[x] T80|R17|Inject date changes mid-query and inspect two pauses across three cycles|Calendar joins, frozen directory, header and dashboard remain consistent|
|[x] T81|R18|Synchronize six pairs and reconcile each winner independently|Global and per-account state match the expected branch|
|[x] T82|R19|Run actual token checks and verify the shared staff boundary|419, seventh-attempt 429, later authentication and empty production seed|
|[x] T83|R19|Revisit mobile tips, phone errors and repeated confirmation|The new focus regression failed before the fix. All 204 rendered positions fit. The original tooltip check, local phone feedback, one renewal and three payment requests passed. See [finding 17](../docs/closeout.md).|
|[x] T84|R20|Compare Git changes, baseline test bytes and a trusted content seal|Clean control passes and nine mutations fail|
|[x] T85|R21|Collect four independent reviews, route findings and request a recheck|Each report has a linked response in the review lab|
|[x] T86|R21|Assess 18 original prompts and six exclusions three times|Compare 72 recorded answers and document the limits|
|[x] T87|R22|Run the local checks and inspect the hosted workflow|[Both PHP jobs](https://github.com/MR7PRO/madar-revision-014/actions/runs/49784975559) passed 44 tests and 457 assertions each. The complete browser step passed. [Separate dual-browser replay](https://github.com/MR7PRO/madar-revision-014/actions/runs/49784990358) confirmed the 320 px result. [Original failure](../docs/evidence/hardening/actions-014.txt).|
|[x] T88|R22|Exercise two fresh Linux extractions in Arabic paths and check dependency failures|Both PHP minors passed. T75 provides separate native Windows startup evidence.|
|[x] T89|R22|Bind requirements to their implementation and update the journal|Verify the references, bookmarks and the PDF embedded in the ZIP|
|[x] T90|R22|Inspect the submitted ZIP and run both extracted copies|[Verification](../docs/verification.md) records 267 files, 75 directory entries, passing CRC and clean Linux runs. The external Release-Verification.md holds the archive digest.|

The original implementation plan excluded dependency changes. On 16 December 2026 the owner authorized a narrow R22 exception after the first post-fix push hit 25 security advisories across six packages. Only those six Symfony records moved from 7.4.26 to 7.4.27. The original path policy and seal rejected the lock change before independent review. [Release evidence](../docs/evidence/hardening/tooltip-runs.txt) records the subsequent audit.

T83 and T87 closed after the [focus regression and independent recheck](../docs/evidence/hardening/tooltip-014.md). Reopen T83 if a breakpoint steals desk focus, a tooltip clips or closing an open drawer no longer returns focus. T76 requires a physical printer. Reopen T79 if another endpoint can renew without the service, T81 if the storage engine changes and T84 if the trusted comparison source changes.

## Unified successor · 016–019

The preceding ledger records historical work. [Current results](../docs/unified.md) carry observations, corrections, release boundaries and evidence. The academic 014 and 015 archives are unchanged.

|ID|Acceptance and work|Checkpoint|
|---|---|---|
|U016a/b|Restore orbital desk and stable targets. Verify pointer, touch, history and native dialog.|Restored desk and reserved preference layout. Catalog 184 keys, 180 literals, no failures. Chromium smoke and edge press passed.|
|U017a/b|Respect device reduction, test bilingual controls and compare performance.|Passed bilingual touch at five widths, OS override, no errors, 56,381 bytes and zero mobile shift. PHP 44 tests, 457 assertions, six races, 14 controls.|
|U018a/b|Reconcile academic traceability, presentation, rights, report and media.|Verified 54-page journal, 11 portfolio screenshots and 97 sampled frames. Local link check recorded with the release.|
|U019a/b|Independent reference, gates, clean extraction, remote verification and asset comparison.|Follow [local gate evidence](../docs/unified.md) and the external record for exact ZIP and remote status.|
