# One member across four documents

[Read the brief](spec.md) · [Follow the tasks](../plans/tasks.md) · [Run the evidence](verification.md) · [Return to the project](../README.md)

A staff member has already received 120 against a 30-day plan costing 180. On a later visit the member offers 240. The operator needs to explain the answer before clicking anything. The shortest explanation is that 60 clears the old balance and the other 180 requires a new instruction. This page follows the consequences across the system.

## 1. The opening account

The [first decision](project-memory.md) creates an actual debt when the member chooses a plan. The profile can also be saved without one. The distinction matters when a customer asks to register now and choose later. A blank plan creates neither a period nor a collectible amount.

On 15 December, opening a 30-day plan creates the interval from 15 December through 13 January. The database stores 14 January as the exclusive end. A member can therefore be time-active while owing 180. The relevant implementation is [open](../app/Services/MembershipService.php) and the no-plan path lives in [MemberController](../app/Http/Controllers/MemberController.php).

## 2. The payment record

Amounts below are in ILS. Versions refer to the focused HandoffTest fixture. Receipt numbers are local to that fixture, so the demonstration database will show different IDs.

|Event|Debt|Collected so far|Version|Periods|Receipts|Exclusive end|
|---|---:|---:|---:|---:|---:|---|
|Open|180|0|1|1|0|14 Jan|
|Pay 120|60|120|2|1|1|14 Jan|
|Try a settlement of 240|60|120|2|1|1|14 Jan|
|Settle 60|0|180|3|1|2|14 Jan|
|Read the review twice|0|180|3|1|2|14 Jan|
|Confirm 180|0|360|4|2|3|13 Feb|
|Resubmit version 3|0|360|4|2|3|13 Feb|

Run [the handoff test](../tests/Feature/HandoffTest.php). Point to the tuple compared before and after each GET. A correct final balance alone is weak evidence. A duplicate charge might also leave a zero balance, so the tuple includes receipt count and total collected.

## 3. The receipt and the offer

The [receipt view](../resources/views/payments/show.blade.php) contains two regions. The paper region uses stored payer, plan, historical end, remaining debt and cashier. The screen may also show a follow-up suggestion. Pause the account before following the link, or complete the renewal in another session. The receipt remains readable but the suggestion must no longer lead to a valid confirmation.

This was a product decision. The first implementation led back to the profile, forcing the operator to discover the next action. Ayham chose a visible handoff and separate receipts. The [feature contract](../specs/010-settlement-handoff/spec.md) records the choice. The [controller patch](evidence/offer-fix.diff) explains why only one payment POST remains.

## 4. The next shift

A colleague chooses English and dark mode. When they view the receipt, the label for a cash payment changes. The name saved at the time does not. In the [identity test](../tests/Feature/DisplayTest.php), the payer is deliberately given the spelling of a payment method. A blanket translation would corrupt the display while leaving every database sum correct.

The new employee presses Ctrl K and searches the same phone twice. Selecting members returns the live account. Selecting payments shows all three receipts. The [browser fixture](../scripts/browser_smoke.py) performs both actions and checks their result counts. Clearing the member's debt removed that account from the debt population. It did not promise that no other accounts were overdue.

## Two useful variations for a viva

**The customer leaves after paying 60.** Refresh the receipt and stop. The first period is paid in full and no future period exists. The second amount never entered the application. The account can be revisited later.

**The customer pauses for ten days after prepaying and returns after three.** The first end moves to 17 January, the second to 16 February. The record on the earlier receipt still shows the end known at collection. The [calendar oracle](../tests/Feature/CalendarTest.php) checks the live periods. The [ledger procedure](../.agents/skills/madar-qisttrace/SKILL.md) independently checks the financial relationships.

## 014 · Returning to a passing project

An independent review started with an unchanged 32-test archive. The evidence we needed was the state after a failed write. An event listener returned false without throwing. The subscription and a new cycle survived, yet the desk had no receipt. This suggested a narrow change to save handling. The first set of eleven new examples failed in six places. The four access tests and one longer pause example were already green. The first failure record includes the diagnostic from the test itself when the veto was silently ignored.

The second review asked what happens outside the rendered form. An omitted field after viewing a quote reproduced an unwanted extension. A same-version session fallback closes that path. A different reviewer moved the clock during a directory read and exposed a contradictory badge. We kept the original contract, recorded a fourth specific path separately, and wrote the 44th test. Both reproductions are in [the second red record](evidence/hardening/recheck-red.txt).

The [implementation commits](evidence/hardening/history.txt), [initial observations and rechecks](agent-lab.md) and [release findings](closeout.md) explain the sequence. Task numbers record dependencies without claiming elapsed days.

## 015–017 · What can safely move?

After the first submission, [015](motion-015.md) added restrained motion around the desk. A fresh [baseline](baseline-016.md) made two remaining gaps visible. The selected navigation item jumped between pages, and a user could reduce motion only by changing an operating-system setting. A person entering a payment still needed a stable button and a reliable answer to a different question, whether the money had been recorded.

The later design separates physical gestures from business events. Press feedback belongs to the device. A disabled submit control means a valid request has been sent for processing. Only a server response can present a receipt. Put that distinction under pressure by entering an invalid phone, correcting it, clearing the remaining 60 and pressing the renewal confirmation twice. Compare the resulting requests, the printed receipt and the updated subscription. The expected sequence is still 120, 60 and 180.

## 018–019 · What can another reviewer prove?

The [owner's change of direction](project-memory.md) connects the assessed project and the public walkthrough. They share the same implementation. The older report remains a dated record within Part II of the [journal](../report.pdf). Part I explains the later decisions and shows the newer screens. The [assignment matrix](traceability.md) separates required behavior from additional design work.

The release check moves outside the application. A passing checkout cannot prove that its archive contains the hidden agent definitions or opens in a fresh folder. Likewise, two archives with identical filenames may contain different bytes. Follow the [recorded checks](unified.md), then compare the delivered ZIP against the external digest. Leave platform and publication claims open whenever their own evidence is absent.
