# Requirements and evidence map

Use the route **name** to find the controller in [the router export](evidence/routes.json). The names below are stable even if the paths change.

|ID|Named route or action|Decision point|Regression evidence|
|---|---|---|---|
|AC01|login.store, logout|SessionController, guest/auth middleware and login throttle|DeskTest guest, login failure, success and logout|
|AC02|members.store, update, index|MemberRequest and MemberController.directory|DeskTest invalid phone, duplicate, later subscription and search|
|AC03|subscriptions.store|MembershipService.open and unique member FK|DeskTest later subscription and duplicate attempt|
|AC04|payments.store, payments.show|PaymentRequest, Money and MembershipService.pay|MoneyTest, BillingTest invalid amounts and receipt snapshot|
|AC05|payments.store|Debt guard before period creation|BillingTest debt_blocks and HandoffTest stop after clearing|
|AC06|payments.store, payments.renewal|Shared start/end calculation and full fee check|BillingTest expired, fee, HandoffTest late review|
|AC07|subscriptions.freeze, subscriptions.resume|shiftCoverage, state and stateIs|CalendarTest plus named BillingTest cases|
|AC08|All subscription mutations|Conditional version update in change, receipt inside transaction|BillingTest rollback and replay, scripts/race.php|
|AC09|home, members.show, payments.index|Aggregate dashboard, owner-aware history and frozen receipt fields|ProfileQueryTest, DeskTest and browser replay|

## Mapping the follow-up decision

H1 and H2 share the first case in HandoffTest. H3 follows the link twice before checking the aggregate snapshot. H4 confirms then resubmits the same version. H5 checks partial, frozen and obsolete contexts. H6 uses Chromium print media on the live offer. The browser check is outside PHPUnit.

The scope of trigger 010 is recorded in [the original path contract](../specs/010-settlement-handoff/scope.json) and [the observed paths](evidence/handoff.paths). Later profile optimization has its own [three-path record](evidence/profile.paths). These files do not describe the entire project.

## View inventory

The layout, login, dashboard, member directory, create/edit form, plan selector, member detail, payment directory, shared table, receipt and renewal review live under resources/views. Arabic is the source language. English text comes from [the display catalog](../lang/en.json) and Laravel validation messages. All documentation is in English. The mark and the workspace poster are original AI-generated PNG assets. IBM Plex Sans Arabic from Fontsource and Lucide Static icons include their license texts in public/assets.

## Presentation evidence

|Requirement|Source and rule|Proof|
|---|---|---|
|U1|[Locale middleware](../app/Http/Middleware/DeskLocale.php) reads the value validated by [SessionController](../app/Http/Controllers/SessionController.php).|[DisplayTest](../tests/Feature/DisplayTest.php) switches before login, authenticates and rejects a third language.|
|U2|[Layout](../resources/views/layout.blade.php) applies appearance before CSS. [Theme rules](../public/assets/desk.css) isolate screen and print.|[Browser replay](../scripts/browser_smoke.py) reopens dark pages and reads the computed paper background.|
|U3|[Dashboard](../app/Http/Controllers/DashboardController.php) calls the same scope as the directory and loads three owners.|The queue test compares the ordered IDs. Browser replay retains the chart selection.|
|U4|The dialog has two native GET destinations.|One phone yields one person and three receipt rows in the browser fixture.|
|U5|[Receipt](../resources/views/payments/show.blade.php) translates labels and method codes only. Recorded names and plan text stay literal.|A payer has the same spelling as a cash label. DisplayTest keeps the original value.|
|U6|[Service diff](evidence/translation.diff) localizes the rejection after the decision.|One phone error and one rejected renewal per locale. [Catalog challenge](evidence/controls.txt) removes a price token.|
