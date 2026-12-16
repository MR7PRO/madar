# Architecture and transaction boundaries

## One deployable application

The chosen architecture is Laravel 12 with server-rendered Blade, local JavaScript and CSS, Eloquent and a file-backed SQLite database. The code uses the routing, forms, migrations, relationships and middleware patterns taught with Laravel 10. Framework bootstrapping follows the installed version. The application has no JavaScript build step or external payment service.

```mermaid
erDiagram
    MEMBER ||--o| SUBSCRIPTION : owns
    PLAN ||--o{ SUBSCRIPTION : prices
    SUBSCRIPTION ||--|{ CYCLE : contains
    SUBSCRIPTION ||--o{ FREEZE : pauses
    CYCLE ||--o{ PAYMENT : receives
    USER ||--o{ PAYMENT : records
    USER ||--o{ FREEZE : starts
```

|Model|Authority|Important constraints|
|---|---|---|
|Member|Identity and contact details|Unique phone, optional email, zero or one contract|
|Plan|Offered duration and price|Seeded offers, money in agorot|
|Subscription|Current end, freeze boundary, balance and version|Unique member foreign key. Version starts at 1.|
|Cycle|A dated interval and its agreed fee|One initial charge, then prepaid renewals. Gaps after expiry are valid.|
|Payment|Immutable collection facts in the application|One cycle and one staff actor. No edit or delete route.|
|Freeze|Start, scheduled return and actual early return|History remains after automatic resumption.|
|User|Session identity|Restricted local demo account. No public registration.|

## A write traced through the application

1. The web route applies CSRF and session middleware. Authenticated model binding selects a subscription. PaymentRequest validates purpose, channel, decimal syntax and version.
2. PaymentController converts the text amount to integer minor units. The active user comes from the session. The client supplies no authoritative fee or date.
3. MembershipService.change opens a database transaction. The first SQL update increments the version where both ID and expected version match. Zero affected rows is a stale proposal. A rejection later in the same transaction rolls back the increment.
4. Settlement requires a positive amount at most equal to current debt. Renewal checks debt, pause and the server-side fee. Renewal creates a cycle and advances the end. Both paths post a receipt inside the same transaction.
5. The response redirects to a read-only receipt. The next offer is a view of the current account, not part of the financial record. Direct review navigation rechecks it. Only the subsequent POST can extend coverage.

## Independent invariants

For each subscription, sum its cycle fees once and subtract its receipt amounts. The result must equal the stored balance. Aggregate both streams before joining them. An installment must not multiply the fee. For a later cycle exactly one full-price renewal is permitted. Validate the balance after each installment in payment ID order. Snapshot dates are intentionally independent of a future freeze.

For an active contract, shift the current end by the duration of a pause. Move both edges of later prepaid cycles. If the member resumes early, subtract the unused part from the same edges. The latest cycle end must equal the contract end. A later start following an expired period can legitimately leave a gap.

## Query ownership

Dashboard and global payment lists span multiple members. They preload cycle.subscription.member. The profile is already scoped by its route-bound owner. Passing that object to the payment include eliminates three relationship lookups per displayed payment. The regression test measures the HTTP response, including rendering.

## Limits

SQLite is suitable for this local exercise. There is one staff role, no bank reconciliation, and no distributed clock. Application routes preserve history, but this does not constitute database-level tamper-proof accounting. The release has no live hosting or third-party secrets.

## What happens when the screen changes language

1. The language button submits its own CSRF-protected form. It sits outside the active payment or member form. A dirty form gets a confirmation prompt when JavaScript is available.
2. SessionController accepts ar or en and returns to the previous page. The next web request applies DeskLocale after the session is available. Sign-out invalidates that session.
3. A Blade component picks direction, labels and localized date names. A plan on the live form uses the display catalog. On a receipt, the stored plan name remains exactly as collected. Member and staff names never enter the translation function.
4. The browser remembers the theme and motion keys for presentation. A storage exception still permits a single-page toggle. The print stylesheet stays independent of dark appearance.

The dashboard loads a single preview by state and eager loads the owners. The queue is a current snapshot. The chart is a sequence of past collections. A paused member may have debt, so the three follow-up totals must never be added to infer unique membership. [UI decisions](experience.md) include the example and [U1–U6](../specs/013-desk/spec.md) state what could falsify it.

## 014 · Consistency boundaries

The controller prepares the review and keeps the most recent proposed end per subscription in the session. Only the service calculates and commits a new cycle. Session memory cannot grant eligibility. Directory and dashboard predicates receive immutable dates from their controllers. See [the design review](assurance.md) for tradeoffs and remaining risks.
