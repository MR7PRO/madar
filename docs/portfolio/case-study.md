# The two receipts behind one visit

**[MADAR](../../README.md) · [Interaction preview](previews/tour.gif) · [Walkthrough](previews/walkthrough.mp4) · [Report](../../report.pdf) · [الخلاصة بالعربية](#الخلاصة-بالعربية)**

## Why the first receipt matters

At a coworking desk, a member can be active today and still owe money. A single green “active” badge cannot tell a cashier whether the member can renew. Nor can the amount tendered tell the cashier what the member intends to buy.

The university brief asked for memberships, temporary freezing, payments, automatic extension on renewal and a debt restriction. A concrete example exposed the missing decision. After a ₪120 installment on a ₪180 plan, a member brings ₪240. Ayham chose a handoff with a visible stopping point. The desk can finish the original obligation even if the customer changes their mind about another month.

| Event | Due afterward | Receipt count | Coverage |
|---|---:|---:|---|
| Open the first 30 days | ₪180 | 0 | Initial period |
| Record ₪120 | ₪60 | 1 | Unchanged |
| Record ₪60 | ₪0 | 2 | Unchanged |
| Open the review twice | ₪0 | 2 | Unchanged |
| Confirm ₪180 | ₪0 | 3 | One new 30-day period |

[The remaining balance](screenshots/debt.png) · [The offer](screenshots/review.png) · [The receipt](screenshots/receipt.png)

A useful test came from asking what should survive the rest of the visit. Receipt two must keep its original payer, balance and end date. Its offer to renew must disappear once a later transaction makes it obsolete. The [handoff specification](../../specs/010-settlement-handoff/spec.md) and [HTTP tests](../../tests/Feature/HandoffTest.php) capture both obligations.

## Why one service owns the write

A Blade form can disable its submit button. It cannot see what another operator did in a separate tab. [MembershipService](../../app/Services/MembershipService.php) claims the version seen by the operator, checks current eligibility, then saves the account, any new period and the receipt in one SQLite transaction. A rejected or cancelled save rolls the change back. Only a fresh intent may buy another term. This boundary covers a local ledger. A payment processor with retries would need a separate way to identify the external intent.

Time has a different failure mode. Consider two prepaid periods with a shared boundary. Pause for ten days and return after three. Extending only the final expiry would distort the next period. The service shifts both sides of the join together, then removes the seven unused days. Earlier receipts remain accurate statements of what was sold. [Calendar tests](../../tests/Feature/CalendarTest.php) and [boundary cases](../../tests/Feature/BoundaryTest.php) separate date arithmetic from database state.

## Three defects that shaped the design

| Observation | What changed | How to challenge it |
|---|---|---|
| An installer mentioned a missing autoloader after a temporary archive write failed. | [011](../../specs/011-local-install/spec.md) tests writable paths before installing. | A denied write must stop with code 13. Regenerating an autoloader cannot fix permissions. |
| Rendering eight profile receipts took 32 SQL statements. | [012](../../specs/012-profile-queries/spec.md) reused the already loaded owner for that profile. Global lists still load the corresponding owner per receipt. | [ProfileQueryTest](../../tests/Feature/ProfileQueryTest.php) measured eight statements with both one and eight receipts in the local baseline. Check mixed-owner lists separately. |
| A tooltip sometimes vanished at 320 px after a resize. | A pending drawer callback had moved keyboard focus. [014](../evidence/hardening/tooltip-014.md) restricted focus restoration to the drawer context. | Focus the last point before crossing the breakpoint. Assert focus and visible bounds afterward. Also open and dismiss the drawer to verify intentional focus restoration. |

## Make motion explain state

[013](../../specs/013-desk/spec.md) introduced the bilingual desk. [015](../motion-015.md) animated headings and plot artwork. Its navigation marker still jumped between pages, and an operator using a shared device could only reduce motion through system settings.

| Before · 015 | After · unified desk |
|---|---|
| [![Arabic overview before the interaction pass](screenshots/before.png)](screenshots/before.png) | [![Arabic overview with revised surfaces and active navigation](screenshots/dashboard.png)](screenshots/dashboard.png) |

The [recorded interaction](previews/tour.gif) shows what a static comparison misses. The orbital artwork ties [sign-in](screenshots/login.png) to the dashboard. A card responds to a pointer, a pressed action responds immediately on touch, and the active destination retains a visible marker. The staff member can move through the [native search dialog](screenshots/finder.png) with a keyboard. Search still routes to the two existing directories.

The key constraint for [016](../../specs/016-orbit/spec.md) was to keep hit targets and amounts stable. [017](../../specs/017-access/spec.md) adds a browser preference with an upper bound set by the device. Reducing motion must leave the underlying experience usable. Printed receipts omit the temporary recommendation and the decoration.

The [starting measurements](../baseline-016.md) put the two CSS files and the JavaScript at 41,131 bytes combined. The project set a 70 KiB budget and a 0.02 layout-shift investigation threshold. These are limits for a local comparison. The [verification record](../unified.md) separates measured results from targets and identifies the browser and device coverage.

## What the AI review changed

Ayham set the business boundary and selected a unified successor to the academic submission. Codex worked from a restricted set of paths and explicit acceptance examples. The [four reviewer profiles](../../AGENTS.md) separate money, time, scope and the operator experience. Their six guides specify which counterexample to try and which evidence another reviewer needs.

The first guided review of an obsolete receipt link described the original end date but omitted the new receipt. The [revised guide](../../.agents/skills/madar-waslshift/SKILL.md) asks for both. In the [recorded comparison](../skills-evaluation.md), complete responses to 18 relevant requests rose from 15 without guides to 17 with the original guides and 18 with revisions. All six unrelated controls passed in each condition. The prompts closely resembled the examples, and there was one trial per condition. The lasting improvement is a check the next reviewer can reproduce.

Automated checks supplement those reviews. The local 015 baseline passed 44 tests with 457 assertions and six two-process races. A second control deliberately changed a test expectation. The trusted scope check rejected it. The same guard can reject legitimate UI work, so a reviewer must inspect the actual diff before a new reference can be accepted. [Assurance notes](../assurance.md) explain why a hash supplied only by the candidate cannot establish independent review.

## Delivering one project

[018](../../specs/018-portfolio/spec.md) connects the source, synthetic screen captures and academic journal. [019](../../specs/019-release/spec.md) requires clean extraction, hosted checks and a separately recorded checksum. The original submission remains history. Review the [current evidence](../unified.md) before inferring what ran on Windows, which commit was tested or whether a release asset matches a local copy.

The strongest design lesson came from the stopping point after ₪60. An operator should be able to walk away with a correct receipt, a correct balance and no commitment to another month. Every later enhancement has to preserve that option.

## الخلاصة بالعربية

بدأت أصعب مسألة بسؤال بسيط عن مشترك عليه 60 شيكلًا ويريد دفع 240. اختار أيهم أن يحصل المشترك على وصل تسوية مستقل، ثم يراجع الموظف التجديد قبل تأكيد 180 شيكلًا أخرى. يمكن إغلاق المراجعة دون تسجيل دفعة أو تغيير تاريخ. ويحافظ التجميد على حدود الدورات المدفوعة مسبقًا دون تعديل الإيصالات السابقة.

أظهر اختبار بعرض 320 بكسل أن انتقال التركيز إلى زر القائمة كان يخفي تلميح الرسم. لذلك تُفحص حركة الواجهة مع لوحة المفاتيح والطباعة وتثبيت المبالغ، مع احترام إعداد تقليل الحركة في الجهاز. تربط [نتائج التحقق](../unified.md) هذه الحالات بالإصدار الجاري، وتحتفظ [الرحلة](../journey.md) بأدلة الإصدارات السابقة.
