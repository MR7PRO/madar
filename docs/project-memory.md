# Decision log

## D01 • Start on account

**Problem.** If all cycles were prepaid and immutable, no prior debt could exist to demonstrate the central rule. A separate debt-entry screen would introduce another financial write path.

**Choice.** Opening a plan records the price of the first cycle as due. Subsequent renewals are prepaid. The profile can be created without a subscription. A single positive balance is enforceable and the initial cycle can receive multiple installments.

**Consequence.** A time-active contract may still owe money. The dashboard deliberately shows those dimensions separately. This is an academic business model, not an instruction to a real business to extend credit.

## D02 • Two receipts with a visible handoff

**Review question.** What should the operator do when 60 is owed and the member brings 240? The first implementation required navigating back to the profile. Ayham explicitly selected a settlement summary followed by a direct link to review the 180 renewal.

**Resolution.** A settlement posts 60, shows zero debt and preserves the historical end date. A separate review displays the proposed term. Leaving the page incurs no new charge. The confirmation posts to the existing payment endpoint.

**Counterexample.** A bookmark after a later renewal is no longer actionable. Eligibility depends on the latest receipt on that subscription, its original purpose, the current debt and current freeze state. A concurrent change between review and confirmation is resolved by the version guard. See HandoffTest.

## D03 • Store evidence at the time of collection

A first implementation rendered a payer's current name on historical receipts. The regression exposed a mutable record. The receipt now snapshots payer, plan, cashier, debt and end date. The searchable ledger may still navigate to the current member. Suggestions are rendered outside printed receipt facts.

## D04 • Calendar days and pausing

All periods are half-open intervals in Asia/Gaza. A return on the same calendar day consumes zero pause days. The contract's end moves at pause time. Early return removes the unused portion. Prepaid periods move together. This avoids a daily background worker and keeps the original payment history intact.

## D05 • Versioned account changes

A duplicate button click, an old tab and a concurrent operator can present the same version. A conditional write in the transaction admits at most one of them. The token guards state transitions, not a customer's intent across two genuinely fresh operations. A bank transaction idempotency key would be a separate requirement.

## D06 • A dependency-light demonstration

A blocked temporary ZIP prevented the original Windows install. Pint was the package being copied when the error surfaced. Removing the formatter alone cannot make a directory writable. The revised bootstrap tests access first. Four direct tools and two now-unused transitives left the lock. Styling was checked separately. PHPUnit remains available via full mode.

## D07 • Bound a profile read

One member's own history already has an owner. The row renderer accepts that known owner only from the profile. Cross-member lists keep their eager-loaded relationship. Two Blade files and one focused test were sufficient. The observed eight-row response fell from 32 statements to eight.

## D08 · A language is a view of a receipt

The owner requested two languages and light and dark appearances. The implementation chooses Arabic as the entry point and English as the alternate language. Session language follows sign-in and resets at sign-out. The browser remembers appearance independently. Neither value needs an account column. The cost of a server-rendered language change is a reload. A form with edits warns before losing them.

Translating every string produced by a view would be dangerous for a receipt. A payer named with the Arabic word for cash must still have that name in English. The DisplayTest fixture makes this mistake observable. The catalog separately requires an intact price placeholder.

## D09 · Show the next action without inventing priority

The team did not provide a debt ranking policy. The follow-up preview therefore orders debt and upcoming expiries by end date, and pauses by return date. ID breaks ties. The three visible records are a window onto the matching population. The full list retains the directory's usual newest-first order. No member is automatically contacted, charged or granted time.

## D10 · Protect the tests themselves

The first test patch reused an existing filename. A reduced suite count exposed the collision. Recovering the original file and isolating the new class reinstated six directory checks. A path check alone would miss lost assertions inside an allowed file. The scope procedure now explicitly compares baseline and current test discovery. See [the failure notebook](gotchas.md) and [the actual milestones](git-history.md).

## Attribution register · 014

|Issue and decision point|Alternatives and actual provenance|Requirement, change and witness|
|---|---|---|
|D02. What should happen when 240 is offered against 60?|The earlier record identifies the owner's choice of a settlement summary and a route to a separate review. Returning to the profile was more work. A single automatic charge was excluded. The current instructions reaffirm the split.|AC04–06, H1–5, T33–40. PaymentController and HandoffTest preserve the option to stop.|
|D06. Which release opened in CMD?|The first report concerned the previous release. The owner subsequently supplied console evidence for Revision 014 on XAMPP PHP 8.2.12 with the server listening on port 8000.|I1–5, T50–55, T75 and T88. See the [Windows launch](evidence/hardening/windows-014.md) for scope and limitations.|
|D08–09. Which language and appearance?|The owner requested Arabic and English, light and dark modes and a distinctive identity. No separate question about theme persistence was recorded. Session locale and browser theme storage were implementation choices.|U1–6, T56–68. SessionController, app.js, DisplayTest and the browser replay.|
|Report and project-specific procedures|The owner requested a descriptive report name, richer connected records and custom combined procedures. The selected file is report.pdf. Specific procedure names and evaluation design are engineering choices.|R21–22, T69–74, T85–90. Archive checker and [evaluation](skills-evaluation.md).|
|D11. Should a failed save leave an extension?|No new policy decision was needed. Existing AC08 excludes unreceipted changes. The implementer chose transaction rollback and comparison with the reviewed period.|R16, T79. MembershipService, PaymentController and BoundaryTest.|
|D12. Should the schema or staff model change?|The user retained existing business rules. No approval for a schema, permission or pricing change is inferred. Retaining the single staff role, SQLite and version check is a technical decision.|R18–20, T81–84. AccessTest, race.php, seal and the unchanged migrations.|

No verbatim question or rationale is attributed to the owner when the source only establishes the decision. [Decision effects](traceability.md) connect these records to actual behavior.
