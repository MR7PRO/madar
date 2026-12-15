---
name: madar-waslshift
description: Join read-only route review, stale version testing, printable facts and bilingual intent. Use when a cleared receipt points to another financial action. Skip asset and title lookups. Compare the earlier settlement, the new receipt and both GET responses before advising on another charge.
---


## Decide what is historical
Read the H1–H6 table in `specs/010-settlement-handoff/spec.md`. Mark every field either immutable at receipt time or live at review time. Locate the current payment for this subscription, not the most recent payment for the entire desk.

## Run the counterexample
1. Start with 180, pay 120 and attempt 240 against a balance of 60. Rejection must leave both totals and version intact.
2. Record 60. Follow the review link twice. Compare totals before and after navigation. A GET must not register cash.
3. Confirm 180. Reopen the prior receipt and the old review address. Repeat after freezing an eligible membership.
4. Run `php artisan test --filter=HandoffTest` and `python scripts/browser_smoke.py`. Inspect the screen and print variants separately. Capture only synthetic examples.

Keep pricing and actor lookup on the server. If the proposed fix creates a second charge endpoint, run madar-miqsat first. Return route, method, state before/after, failing assertion and a blocking verdict if any write occurs during preview.

## Cross-check and handoff

Record a three-column trace for each transition. Capture the immutable balance on the receipt, the current offer eligibility and the actual ledger delta. At the 60 settlement they read zero, yes and plus one receipt. At preview they read zero, yes and no change. After confirmation the old receipt still says zero and the offer disappears.

Change to English on the review route. A locale POST may change session data but cannot increment the subscription version. Try closing the page. Use DisplayTest for immutable fields and HandoffTest for stale forms. If a printed suggestion survives, route the CSS evidence to madar-miratalign. Do not declare a second payment from an HTTP 200 alone.

Use the third example in [the evaluation set](evals/evals.json) to check whether the answer separates the two failure modes. Record observed evidence and one limit.

## Evidence boundary

Report the command or observation, the measured state and anything left untested. Skip asset and title lookups. Compare the earlier settlement, the new receipt and both GET responses before advising on another charge.
