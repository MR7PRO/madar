# Review record

**[Unified successor · 016–019](unified.md)** — See the current independent comparisons before applying the older findings below.

## Blocking findings addressed

|Finding|Risk|Evidence supporting closure|
|---|---|---|
|The first launch could cascade into missing autoload errors.|The grader may never reach the application.|Nonwritable staging stops at exit 13. Direct setup before install stops at 14. Dependency profiles were tested from clean extractions.|
|Payer name was read from a mutable profile.|A past receipt could change after an edit.|BillingTest saves, edits and verifies the original receipt identity.|
|The settled customer had no direct, clear route to renewal.|A staff member could confuse an installment with new coverage.|HandoffTest covers the old link, the review, freeze, expiry and replay. A separate action is visible only when eligible.|
|The same member was loaded repeatedly.|A full history page ran 32 queries.|ProfileQueryTest measured eight after the fix, both for one and for eight rows.|
|The first procedures were generic.|A reviewer could not see whether the instructions changed outcomes.|Original project checks, seeded controls, feature scopes and retained failure evidence now accompany the instructions.|

## Invariants inspected

- Staff identity comes from the authenticated session. The fee comes from the plan. The request can propose an amount and method, but a hidden field cannot assign an authoritative end date.
- A stale update loses the conditional version write. An exception during receipt creation rolls the increment and preceding cycle changes back. The two-worker test checks actual count and balance.
- A read-only review can become stale. The subsequent POST rechecks state and price. The display date is a preview based on the current local day. There is no time-limited price guarantee.
- The original two-visit example includes a previous 120 receipt. The second visit yields two additional receipts only if renewal is confirmed. The 240 input itself is rejected as a single settlement.
- Display assets are local. The chart is descriptive. Its values come from a daily sum of stored receipts.

## Scope of confidence

The original Windows installation failed during a temporary write. The owner later demonstrated a successful Revision 014 [Windows launch](evidence/hardening/windows-014.md). The screenshots show the server running with PHP 8.2.12. They provide no Windows test count. Local Linux checks used two PHP minors, cached packages and Chromium. [Verification](verification.md) traces the hosted browser failure to a breakpoint focus change and records the passing replay. Print emulation does not establish paper output. A two-writer race does not measure production load.

Before real deployment the demo account would have to be replaced, staff authorization and audit policies defined, and backup, dispute, reversal and external payment flows designed. None is claimed as delivered.

## 014 · Review closure

Read [the finding register](closeout.md), [independent observations](agent-lab.md), [security and change controls](assurance.md) and [the verified paths](traceability.md). Previous command counts describe the earlier implementation only.
