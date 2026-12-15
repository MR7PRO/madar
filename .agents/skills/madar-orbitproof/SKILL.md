---
name: madar-orbitproof
description: Cross-check calendar boundaries against the cash ledger, return schedule and queue status. Use when prepaid days, freeze dates or the ending-soon filter change. Skip plan counts and static naming. Compare a calendar witness, a frozen filter and a receipt before accepting a pause.
---


## Model the dates first
Use a half-open interval. Write down current end, next start and remaining paid days before reading the implementation. Pick the smallest distinguishing case from `references/cases.md`. Arithmetic uses days on a calendar. Never multiply a day by 86,400 seconds.

## Exercise the production service
Check `phpunit.xml` targets SQLite :memory: and no cached production configuration is present. Run `php artisan test --filter=CalendarTest` followed by `php artisan test --filter=BillingTest`. The first suite drives MembershipService using a local clock, then compares it with date-only UTC arithmetic in PHP. Its loops cover 96 combinations in **one test**.

If any example fails, report the printed start, duration, used days and plan length. Reduce that tuple to one reproducible case. Inspect shiftCoverage and stateIs separately. Avoid changing the clock globally outside the test.

Return the expected and actual two period boundaries, state and paid total. The simulation covers prepaid cycles. The named expiry and midnight tests provide distinct evidence.

## Cross-check and handoff

Cross the calendar result with money and discovery. Before resuming capture the current fee total and receipt count. Immediately after return, both must match. At the scheduled local midnight the member should leave the frozen queue without a background write. The soon queue only includes active coverage ending within seven days. An outstanding balance can still appear in either list.

Run DisplayTest for directory parity and BillingTest for the midnight boundary. If the service preserves days but the preview disagrees, compare DashboardController with stateIs before proposing a database column. Hand off any actual receipt change to madar-qisttrace.

Use the third example in [the evaluation set](evals/evals.json) to check whether the answer separates the two failure modes. Record observed evidence and one limit.

## Evidence boundary

Report the command or observation, the measured state and anything left untested. Skip plan counts and static naming. Compare a calendar witness, a frozen filter and a receipt before accepting a pause.
