# Product specification • Revision 3

## Job and constraints

A staff member manages access to a single workspace. The operator needs to distinguish what the customer already owes from what the customer intends to buy next. The account must still be intelligible if the operator closes the browser between those actions.

The core assignment asks for members, subscriptions, payment management, temporary freezing, renewal on payment and refusal of renewal while debt exists. The selected implementation adds authenticated staff access, bilingual views, local plans, printable receipts, a date-aware dashboard and repeatable review procedures. Those are design decisions.

|ID|Observable outcome|Disallowed outcome|
|---|---|---|
|AC01|Staff can enter and leave a session, guests are redirected.|A guest reaches a private list or write.|
|AC02|An operator can create, search and edit a member with a unique local phone.|A duplicate number or unrecognized plan creates a partial member.|
|AC03|Opening a plan creates one contract and one cycle due today. A profile may wait for a plan.|Two contracts on the same member.|
|AC04|A settlement from one agora to the outstanding amount reduces debt exactly and produces a receipt.|Overpayment, silent rounding or extra coverage.|
|AC05|Any positive debt blocks renewal, including a request offering a full plan price.|A charge, version increment or new period survives rejection.|
|AC06|One valid full-price renewal creates one cycle and receipt. The later of today and current end is the start.|Backdating a late renewal or wasting prepaid days.|
|AC07|A pause of 1–90 days preserves coverage. Scheduled and early returns use local calendar days.|Renewing while frozen, or gaining unused pause days.|
|AC08|A stale version or failed insert leaves the original ledger unchanged.|A duplicate charge or unreceipted extension.|
|AC09|Metrics and lists reflect persisted data. Profile history stays bounded and receipt facts are stable.|A live recommendation appears on a printed receipt or one member is shown on another's row.|

## Worked example

With an initial ILS 180 cycle, ILS 120 collected and ILS 60 due, accepting ILS 240 as an ordinary settlement would obscure the boundary between events. The revised design rejects that input. A separate ILS 60 settlement may be followed by a review of an ILS 180 renewal. The amount collected over the whole scenario is ILS 360, spread across three receipts, including the original partial payment. The second visit creates exactly two receipts if the member confirms the renewal.

## Detailed feature contracts

- [010 · Two receipts and a review](../specs/010-settlement-handoff/spec.md) records the owner's decision, including the stale-link case.
- [011 · Installer](../specs/011-local-install/spec.md) defines failure location and repeatability.
- [012 · History reads](../specs/012-profile-queries/spec.md) defines a performance regression with an observable budget.

- [013 · Bilingual desk](../specs/013-desk/spec.md) adds U1–U6. The current appearance belongs to the browser. Language belongs to the session. Neither is payment intent.

Excluded from the current contract are online acquiring, automatic debits, refunds, partial renewal credit, seat booking, self-registration, plan switching and multi-branch accounting. New requirements in these areas must specify their own ledger effects.

## Verification revision 014

[Requirements R14–R22](../specs/014-hardening/spec.md) extend verification. [Traceability](traceability.md) covers the nine core criteria and four prior slices. A user reviewing a late renewal must see the new proposed date if midnight changes the purchase. The version still protects other staff writes. A request without any review uses the current server date under the pre-existing direct payment contract.
