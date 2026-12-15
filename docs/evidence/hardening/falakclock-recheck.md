# madar_falakclock runtime recheck

The original AC03, AC07 and dashboard count failures are resolved in the reviewed copy. I used madar-orbitproof and madar-qisttrace. I inspected the service, subscription scopes, controllers, quote validation and views. The service now passes one immutable local date through the write, and the dashboard reuses its date for the chart, scopes and totals.

After `source lab/env` and `cd lab/re-falakclock`, I verified that phpunit.xml and tests/bootstrap.php force SQLite in memory, with no cached configuration. PHP 8.4.28 and PHPUnit 11.5.58 produced the following.

- `php vendor/bin/phpunit` passed 43 tests and 450 assertions.
- `php vendor/bin/phpunit --filter='CalendarTest|BillingTest|DisplayTest|BoundaryTest'` passed 25 tests and 262 assertions.

I replayed the previous report's inline PHP cases using tests/bootstrap.php and in-memory migrations. I changed the Asia/Gaza clock after each indicated SQL statement, then compared dates with independent UTC calendar additions.

|Case|Observed after correction|
|---|---|
|Dec 15, 2026 opening across midnight after subscription insert|Dec 15 through exclusive Jan 14, exactly 30 days.|
|Jan 13 at 23:59:59, one-day freeze crossing midnight after freeze insert|Cycle and contract both end Jan 15. Active at Jan 14 midnight, one receipt for 18000 agorot.|
|Same freeze crossing during first cycle update with two prepaid periods|Join Jan 15 on both edges. Final Feb 14, two receipts for 36000.|
|Immediate return crossing after freeze lookup|Jan 13 recorded return, zero days used, end Jan 14.|
|Four cycles, three pauses using 3, 2 and 0 days|All ten checks passed. Jan 17, Feb 18, Mar 20 and Apr 19 match offsets 33, 65, 95 and 125. Four receipt rows unchanged, 72000 charged and collected, zero due. Soon from Apr 12 until exclusive Apr 19.|
|Dec 15 frozen dashboard crossing after preview query|Preview/count 1/1, then 0/0 on refresh. The next directory request correctly sees zero frozen contracts.|

**Remaining presentation issue in this copy.** For a one-day Dec 15 pause I moved the clock from 23:59:59 to Dec 16 midnight after the members query with limit 10. An authenticated GET /subscriptions?status=frozen returned HTTP 200 with a selected frozen option and an active chip. In a separate dashboard replay the header showed Dec 16 over a chart ending Dec 15 and a frozen count of one. A common as-of day for the directory scope, row state and layout header would align each response. No billing drift resulted. The quote mismatch test covers forms sending quoted_end. The field remains optional for legacy callers.

No application edits or operator data changes were made. This review covers simulated midnight transitions on SQLite, without estimating how often a real request crosses midnight.

## Directory follow-up — resolved

After `source lab/env` and `cd lab/re-directory`, I rechecked the in-memory configuration and ran `php vendor/bin/phpunit --filter=test_directory_does`. PHPUnit 11.5.58 on PHP 8.4.28 passed 1 test with 4 assertions. The refreshed frozen filter no longer includes the resumed contract.

MemberController now passes the same immutable asOf day to the directory scope and view. The row uses state(asOf), and the shared header uses asOf when present. I independently replayed both authenticated HTTP requests across Dec 15–16 midnight in Asia/Gaza. Both returned 200. The directory retained a frozen selection, a frozen chip and a Dec 15 header. The dashboard retained a Dec 15 header, a chart ending Dec 15 and one frozen result while the simulated clock was already Dec 16. This resolves the earlier presentation finding. No source edits were made.
