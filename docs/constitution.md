# Engineering rules for Madar

1. **Prove changes to money.** Work in integer agorot. Every successful payment has one receipt. A rejected request changes no receipt, balance, period, date or version.
2. **Separate intent.** Settling debt and buying time are different business events. The operator must be able to stop after the first. A link may display a quote but cannot collect funds.
3. **Preserve history.** A printed receipt states the facts at collection. A current recommendation is transient and must disappear from print. Correction of today's member name cannot rewrite yesterday's receipt.
4. **Respect the calendar.** Dates are local calendar boundaries in Asia/Gaza. The end is exclusive. Test a boundary before adding a new status or scheduled job.
5. **Keep the desk usable.** The interface defaults to Arabic RTL and also supports English LTR. Keep names and receipt snapshots literal in both languages. All engineering records and diagnostic messages are English. Use semantic forms, local assets and explicit decisions. Include the phone width in the handoff.
6. **Make failures local.** Test against in-memory or disposable databases. Stop on the first failed prerequisite. Never erase a user's install or change machine security settings to pass a check.
7. **Change by evidence.** Declare the affected paths before editing. Attach a case, a red observation or a measurable risk, then a result. A passing script proves only its own checks.

Applicability: these are project decisions, not course mandates. A change to billing intent needs the owner's decision and a new acceptance example.

## Revision 014

Do not migrate until the effective target has been checked. Treat a cancelled ORM save as a failed financial operation. Separate the display day of a review from the transaction day. Keep business data unchanged on GET. Session-only presentation state may remember a quote. Use the [trusted reference procedure](assurance.md) whenever the change touches executable source.
