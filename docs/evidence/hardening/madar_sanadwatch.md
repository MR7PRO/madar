# Independent billing review of the supplied baseline

**Decision — hold the stale review case open.** A review left open across local midnight can post a different period. The ordinary two-receipt flow, version replay guard and identity checks passed. Two other risks concern silent write cancellation and incomplete offline detection.

**Reviewer** — madar_sanadwatch, using madar-qisttrace, madar-waslshift and madar-miratalign. Reviewed AGENTS.md, the role profile, constitution, product and 010 contracts, architecture, evidence map, worked lab and the third evaluation case for each procedure. Environment was Linux, PHP 8.4.28, Laravel 12.77.0, SQLite 3.46.1 and Chromium. Amounts below are agorot. The only authored file was this review. The idle demo had no WAL sidecar or cached Laravel configuration. Its SHA-256 remained unchanged. Temporary negative controls used separate databases.

## Findings and smallest regression cases

1. **H3–H5, AC06.** In an isolated HTTP test using the HandoffTest fixture, collect the remaining 60 ILS. Travel to 2027-01-19 23:59:59 Asia/Gaza. GET /payments/2/renewal, POST /language with locale en and GET the review again. Both reviews show Jan 19 to Feb 18. At Jan 20 00:00:00 POST /subscriptions/1/payments with version 3, purpose renew, amount 180 and method cash. Expected an unchanged ledger pending confirmation of the new dates. Actual HTTP 302 to /payments/3, version 4, two cycles, three receipts, zero debt, 36000 collected, coverage until Feb 19. AC06 uses the correct new local day. The staff member accepted a different interval. Date passage alone leaves the version unchanged. Compare a server-issued description of the displayed interval with the fresh interval inside the existing transaction. On a difference, reject and ask for another review. Derive both dates from one local day and cover both renewal forms. Keep the same-version control where the prepaid start remains unchanged across midnight.
2. **AC08.** With the same settlement at v3, register `Payment::creating(fn () => false)` in an isolated test and call `MembershipService::pay` for a 18000 renewal. Expected rollback. Actual returned model had exists=false, version 4, end Feb 13, two cycles and only two receipts totaling 18000. Unreceipted extension was 18000. The relationship create method returns a model even if save returns false. No such listener was found in the default app. A thrown exception already rolls back in BillingTest. Check save results and persisted creation inside the transaction, throwing on failure. Add this false-return control alongside the exception test.
3. **AC04, AC05, AC08 audit limits.** Each of three independent offline fixtures returned exit 0 and zero violations. For subscription 3 change settlement 2 to 17999 and balance_after to 1, set subscription balance to 1 and leave renewal 37 intact. For subscription 2 change settlement 1 to 17999.5 and both balances to 0.5. For the third copy append a synthetic settlement 38 of one agora for missing cycle 99999 using a standalone connection without FK enforcement. The last copy reported 922000 billed, 787501 paid and 134500 due. PRAGMA foreign_key_check identified payment 38. These are detector gaps demonstrated on artificial data. Add negative controls for outstanding prior debt in receipt order, SQLite integer storage classes and foreign keys. Fail on global arithmetic mismatch too. No migration or data correction is required for the checks.

Both red cases ran as temporary RefreshDatabase tests via `php vendor/bin/phpunit --do-not-cache-result "$tmp/AuditTest.php"`. The before/after equality assertions failed in both cases, 14 assertions total. The fixture opened a 30-day plan on Dec 15, 2026 at 09:00, then posted 120 and 60 ILS as separate settlements. Test files were discarded.

## Controls and observed boundaries

Authenticated forms in members/show and payments/renewal send POST /subscriptions/{subscription}/payments. PaymentRequest checks syntax, purpose, method and version. PaymentController uses Money::parse and the session actor. MembershipService::change conditionally increments the version and reloads the subscription in a transaction. Settlement reduces debt. Renewal checks debt, freeze and exact fee before creating the cycle. Receipt fields include payer_name, plan_name, cashier_name, amount, purpose, method, collection time, balance_after and coverage_until. Current eligibility, fee and dates are calculated separately. Payment::canOfferRenewal checks newer payments for this subscription.

| Transition | Receipt and current offer | Ledger effect |
|---|---|---|
| H1 after 120 ILS | #1, 6000 due, no offer | v2, one cycle through Jan 14, 12000 collected. A 240 ILS settlement and a full renewal while in debt each failed without change. |
| H2 settle 60 ILS | #2, zero due, offer shown | v3, one cycle through Jan 14, two receipts totaling 18000 |
| H3 GET review twice | #2 unchanged, still eligible | No delta. Locale switch also preserved the account in the browser replay. |
| H4 confirm 180 ILS | #3, zero due. #2 keeps Jan 14 and loses its action. | v4, second period Jan 14 to Feb 13, three receipts totaling 36000. Replay at v3 rejected. |
| H5 alternate branch after #2 | Seven-day freeze hides offer, old review redirects to #2 | v4, one period through Jan 21, two receipts totaling 18000. Old v3 rejected. |

HandoffTest covered test_operator_can_stop_after_clearing_the_balance and test_separate_renewal_retires_the_old_offer. The obsolete URL redirected to the original receipt. A second instrumented Chromium run used a synthetic 100-character unbroken name and queried the disposable ledger read-only. Subscription 42 stayed at v3 through Arabic and English reviews, then v4 after confirmation. Receipts 38 and 39 retained Jan 14 after receipt 40 recorded Feb 13. Measured page width matched viewport at 390 and 1440 on review and 320, 390, 768 and 1024 on English receipt reloads. H6 print emulation hid the handoff on the settled receipt, hid actions and retained a white surface in dark mode. Keyboard search, Escape and both targets passed. DisplayTest preserved literal payer, plan and cashier while translating method. The negative catalog fixture lost :fee and failed as intended. The visible price and selected route still require runtime checks.

## Commands and results

Run from the disposable demo with dependencies and Chromium configured. Confirm phpunit.xml targets SQLite memory and no configuration cache is present.

```sh
test ! -f bootstrap/cache/config.php || exit 1
export APP_ENV=testing DB_CONNECTION=sqlite DB_DATABASE=:memory: DB_URL=''
unset CAPTURE_DIR
php .agents/skills/madar-qisttrace/scripts/reconcile.php database/database.sqlite
php .agents/skills/madar-miratalign/scripts/catalog.php
php artisan test --filter=BillingTest
php artisan test --filter=HandoffTest
php artisan test --filter=DisplayTest
php scripts/challenge.php
php scripts/race.php
php artisan test
python scripts/browser_smoke.py
```

Seed had 41 contracts, 37 receipts and 922000 billed minus 787500 collected equaling 134500 due. All three violation counts were zero. SQLite integrity_check returned ok and foreign_key_check returned no rows. Challenge identified the isolated balance, period and receipt changes, one violation each, and the missing fee token. Catalog had 176 entries, 172 literal keys and zero failures. Focused tests passed 12/87, 4/53 and 5/48 respectively in tests/assertions. Full suite passed 32/387. Both standard browser smoke groups passed.

Two synchronized PHP workers on subscription 1 produced one acceptance and one stale response, 45000 to 44000, v1 to v2, one receipt added. Config sets a 5000 ms busy timeout. This framework uses IMMEDIATE on PHP 8.4 and falls back to PDO beginTransaction on older PHP. Only the installed runtime and the two-worker settlement were exercised. Neither cash outside the application, historic spelling in arbitrary data, physical printing nor sustained contention was verified. Findings apply to the baseline. No post-fix claims are made.
