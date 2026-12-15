# Independent billing recheck

**R16 passed for the current forms. One compatibility gap remains.** The review and profile both supply quoted_end. PaymentRequest validates it only when present. A legacy POST omitting it still committed the changed period in the same midnight scenario. If R16 covers every HTTP renewal, require the field for renew and add an omission rejection test. Preserve successful direct request assertions by including a fresh quote in their payloads.

**Method.** madar_sanadwatch repeated madar-qisttrace, madar-waslshift and madar-miratalign on the supplied recheck tree, PHP 8.4.28 and PHPUnit 11.5.58. Configuration was uncached. Tests used SQLite memory or new temporary files. No demo database existed before or after the checks. No source changes.

**Independent reproduction.** Four disposable RefreshDatabase probes passed 55 assertions, including one characterizing the gap. Open a 30-day plan on Dec 15, 2026, post 120 then 60 ILS to subscription 1. Baseline receipt 2 has zero debt, v3, one period ending Jan 14, two receipts and 18000 agorot collected.

- At Jan 19, 2027 23:59:59 Asia/Gaza, view /payments/2/renewal, switch to English and read both forms. Each supplied Feb 18. At midnight POST /subscriptions/1/payments with v3, renew, 180 ILS and cash. With the displayed date, rejection preserved every baseline field. A reviewed Feb 19 confirmation then produced receipt 3, v4, two cycles, zero debt and 36000 collected. Receipt 2 retained Jan 14 and lost the offer. Omitting the date in a separate run immediately reached that same committed state.
- Positive control across Jan 10–11 accepted the unchanged prepaid Feb 13 quote. A false Payment creating callback threw inside the transaction and restored the full baseline. The former unpaid extension was absent.

**Commands and observations.** Run from the recheck root with no cached configuration.

```sh
php vendor/bin/phpunit --do-not-cache-result --filter='BillingTest|HandoffTest|DisplayTest|BoundaryTest'
php scripts/challenge.php
php scripts/race.php
php vendor/bin/phpunit --do-not-cache-result
python scripts/browser_smoke.py
```

Focused tests passed 28/218 and complete suite 43/450. A new temporary seed from scripts/fixture.php passed reconcile.php with 41 contracts, 37 receipts, 922000 billed, 787500 paid and 134500 due. All seven violation counts were zero. Negative controls now detected prior debt, fractional units and the orphan receipt including global drift. Catalog checked 178 entries with zero failures.

R18 passed six two-process races. Duplicate settlements and renewals each produced one accepted write and one stale result. Opening created one contract. Settlement beat a debt-blocked renewal, freeze beat renewal, and resume succeeded while another freeze failed. This run samples one ordering per pair. Browser smoke passed bilingual, phone, print, stale receipt and repeat-click checks. Physical printers, sustained contention and older PHP versions remain unverified.

## Follow-up after session fallback

**Same-session omission resolved.** This supersedes the earlier omission finding for a reviewed renewal. MemberController::show and PaymentController::renewal store the eligible end and version per subscription in the session. PaymentController::store uses the same-version fallback when quoted_end is absent and clears it after success. MembershipService still compares the date inside its transaction.

In the updated copy, `php vendor/bin/phpunit --filter=test_late_quote` passed 1 test and 11 assertions. Independent temporary probes passed 3 tests and 38 assertions. For each of the two pages separately, open the Feb 18 quote before midnight, change locale, then submit without the field at Jan 20 midnight. Rejection retained v3, zero debt, Jan 14 end, one period and two receipts totaling 18000. Reviewing Feb 19 then submitting without the field created receipt 3 once and cleared the session quote. The separate authenticated direct request with no prior review or quoted_end was accepted at the current server dates, v4 and 36000 collected. This compatibility path cannot attest to a previously displayed period. Only the latest quote per subscription is retained. Full PHPUnit passed 44 tests and 457 assertions. No demo database was created.
