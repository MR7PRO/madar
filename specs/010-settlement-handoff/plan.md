# Implementation plan and consistency check

**Existing contract.** A settlement receipt already carries purpose, balance_after, amount and coverage_until. The subscription owns a version and a plan. Reuse these facts. Do not duplicate payment writes or introduce a settlement table.

**Why a review route?** A fragment link to the profile could still display the ordinary payment form after the account had moved on. A read-only review tied to one receipt can recheck eligibility before showing an amount. The existing POST continues to enforce policy and reject stale versions.

1. Add feature tests for H1–H5 first. Run only the new group on the unchanged project. Keep the first meaningful failure.
2. Compute offer eligibility once for display and recheck it on direct navigation. Use the latest payment ID on the same subscription, a zero balance now and at settlement, and a non-frozen state.
3. Share the period calculation between profile, review and write. Controller fetches relationships. Blade displays data. No queries from the template.
4. Link to the review only after a qualifying settlement. Keep the receipt printable without that prompt. Confirm with the existing POST, not a second write path.
5. Extend the browser path for H6, mobile and stale links. Review the diff against scope.json. Rerun the complete suite and two-worker check.

**Before implementation.** A financial POST with a fresh version is intentionally still available on the member page. This feature does not require every renewal to originate from an offer. A frozen customer can settle. A historical receipt must remain readable when its offer expires. An expired but clear subscription may renew from today.
