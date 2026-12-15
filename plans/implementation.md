# Implementation plan and review sequence

## Baseline

A single staff desk needs a small relational model and predictable financial behavior. The first delivery established the member, plan, cycle, payment and freeze relationships. Its central regression was a debt-blocked renewal followed by a separate allowed one. Because a transaction failure can leave an unreceipted period, the second test forced a failure at receipt creation.

## Revision sequence

1. **Preserve the starting point.** Keep the first release and its history. Read the failing console output in order and separate the first filesystem failure from later framework errors.
2. **Clarify the operator decision.** Ask what should happen on an offer of 240 against 60 due. Record the chosen handoff before changing code. Define H1–H6 and a set of permitted files.
3. **Implement one slice.** Write the new request tests first. Inspect their failures. Add one authenticated GET and reuse the existing POST, then check mobile and print behavior.
4. **Repair delivery independently.** Remove unused direct tools with a targeted lock operation. Compare every retained package version. Test write access and autoload prerequisites before invoking Artisan.
5. **Review by failure mode.** Verify the ledger outside the application service. Exercise date edges and a two-worker conflict. Challenge the controls using known bad copies.
6. **Follow the newly discovered issue.** Measure the profile path separately from the directory. Require both the performance test and the mixed-list correctness check to pass.
7. **Rebuild the handoff.** Replace the short notes with an English engineering record, retain the focused patches, and repeat the installation from the final ZIP.

Exit criteria are defined in [the task ledger](tasks.md). A failed check reopens only the affected slice. A platform gap remains explicit in the final review.

## Presentation revision

The [013 plan](../specs/013-desk/plan.md) separates session language, local appearance, follow-up data and the search dialog from payment intent. Its tests started with an unavailable language route and missing preview. A fifth case was added after the first four passed to exercise the localized rejection path. The implementation touched the rejection message in one service. There was no migration or new payment endpoint.

Review the [net implementation list](../docs/evidence/desk.paths) separately from the role and documentation work. The last phase checks the ZIP from an empty directory so the development copy cannot hide a missing file.

## 014 · Review before release

[The implementation sequence](../specs/014-hardening/plan.md) follows the original behavior from login to printed receipt. The [matrix](../docs/traceability.md) connects this original plan and subsequent feature plans to regression evidence. Preserve the starting commits and compare their test method names in every replay.
