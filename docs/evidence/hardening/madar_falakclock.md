# madar_falakclock — independent calendar review

**Decision** — The supplied baseline passes the existing tests. AC03 and AC07 still fail if one write spans local midnight. AC09/U3 has a separate display inconsistency at that boundary. No application source, working database, or seed was changed. This is evidence from the original isolated review copy, before remediation.

## Scope and preparation

I used madar-orbitproof for coverage and queue checks, then madar-qisttrace for immutable collection facts and rollback. I read AGENTS.md, the reviewer profile, constitution, product spec, architecture, evidence map, agent lab, corresponding feature 010 and 013 contracts, both evaluation sets and the calendar reference cases. Entry points were subscriptions.store, subscriptions.freeze, subscriptions.resume, payments.store, home and subscriptions.index.

I used PHP 8.4.28 CLI, Laravel, Asia/Gaza, SQLite and the installed dependencies. From the workspace I ran `source lab/env` and `cd lab/falakclock`. I checked phpunit.xml for testing, SQLite, :memory: and empty DB_URL and checked bootstrap/cache for absence of config.php. Inline PHP used the same testing environment and in-memory migrations. Concurrent workers used disposable, individually migrated SQLite files. No operation required an operator database.

## Failing observations

The independent oracle adds whole dates using DateTimeImmutable in UTC and the literal opening day. Each period includes its start and excludes its end. The test clock changes after one specified SQL statement with DB::listen. A single operation must preserve a consistent day across its calculations.

|Case and local time|Expected|Actual|
|---|---|---|
|AC07. Paid 18000 agorot on 2026-12-15, 30 days. Freeze for one day at 2027-01-13 23:59:59. Advance to Jan 14 00:00:00 after inserting the pause.|Both latest cycle and aggregate end Jan 15. One day of coverage remains.|Contract Jan 15, cycle Jan 14, state active, version 3, one receipt, 18000 collected. The expired-cycle filter used tomorrow.|
|AC07. Same dates, two prepaid cycles. Advance after the first cycle update.|Both join edges Jan 15, final end Feb 14.|First end Jan 15, second start Jan 14. Overlap of one day. Final end Feb 14 and two receipts totaling 36000 still look correct.|
|AC03. Open at 2026-12-15 23:59:59. Advance to Dec 16 after inserting the subscription.|Dec 15 to Jan 14, 30 days, or a consistent new-day interval.|Dec 16 to Jan 14, only 29 days for 18000 due.|
|AC07. Start a ten-day pause Jan 13, resume Jan 13 at 23:59:59, advance after selecting the freeze.|A Jan 13 recorded return implies zero days used. A Jan 14 recorded return implies one day used.|resumed_on Jan 14, end Jan 14. The calculation used zero days and the recorded dates show one.|
|AC09/U3. One Dec 15 pause ending Dec 16. Advance after the frozen preview query at 23:59:59.|One dashboard response should use one date for preview and totals.|Before midnight preview/count/directory 1/1/1, crossing response 1/0 with subsequent directory 0, refreshed 0/0/0. The ledger retained one receipt and a matching Jan 15 end. This is a transient display issue.|

**Smallest fix** — Capture one immutable local calendar date per transaction attempt, after acquisition of the write lock. Use it for open, state, pause start and scheduled end, actual return, unused days, cycle selection and each start comparison in MembershipService. Compute renewal end from the already chosen start. Pass the same day to all date scopes on a single dashboard, including nested active and soon comparisons. Add deterministic regressions before accepting the change. No schema or payment-policy change is needed.

## Passing controls

|Command|Observed|
|---|---|
|`php artisan test --filter=CalendarTest`|1 test, 97 assertions. Includes 96 tuples across leap, seasonal and year boundaries.|
|`php artisan test --filter=BillingTest`|12 tests, 87 assertions, including test_prepaid_boundaries_survive_early_resume, auto-resume, late renewal and failed receipt rollback.|
|`php artisan test --filter=DisplayTest`|5 tests, 48 assertions. Includes unchanged payer_name with a translated method. The queue test calculates expected IDs with the same scope, so it cannot independently catch all scope errors.|
|`php scripts/challenge.php`|10 controls passed. Disposable seeded reconciliation billed/collected/due 922000 / 787500 / 134500. The independent balance, period and receipt corruptions each returned exit 1 and one violation.|
|`php scripts/race.php`|Two workers. One accepted, one stale, balance 44000, one additional receipt.|
|`php artisan test`|32 tests passed, 387 assertions.|

- Two paid 30-day periods starting 2026-12-15 normally end Jan 14 and Feb 13. A ten-day pause and a return after three days moved both join edges to Jan 17 and final end to Feb 16 as expected. The historical receipt still says Feb 13.
- I also exercised four paid periods starting Dec 15 and three pauses. Across ten checkpoints the production service matched independent UTC day offsets. After the three-day return the boundaries were Jan 17, Feb 16, Mar 18, Apr 17. At the Jan 17 join I scheduled a two-day pause. At Jan 18 23:59:59 the frozen queue held one contract. At Jan 19 00:00:00 it held none with unchanged version 8. A same-day 90-day pause and immediate return left the final edges Jan 17, Feb 18, Mar 20, Apr 19. The first completed period stayed fixed. Charges and collections both stayed 72000, zero due, with four identical raw receipt rows. The soon scope switched from 0 to 1 at Apr 12 00:00:00 and back to 0 on exclusive expiry Apr 19.
- In a separate inline Python harness, I launched two PHP workers after both read version 2 on a paid 30-day plan. One requested freeze(10), the other renew(18000). Two ordered releases and two simultaneous releases each produced exactly one winner and one version rejection. A freeze win left Jan 24, one receipt, one pause. A renewal win left Feb 13, two receipts, no pause. Both yielded version 3 and zero balance. In the first harness attempt raw SQLite timestamps included midnight so a date-string assertion failed. I used SQLite date() for the comparison and reran all four trials.

## Exact minimal reproduction

Run in a disposable project with its normal test dependencies and no cached configuration. The last line of the snapshot shows the actual cycle and subscription dates.

```sh
APP_ENV=testing DB_CONNECTION=sqlite DB_DATABASE=:memory: DB_URL='' SESSION_DRIVER=array CACHE_STORE=array BCRYPT_ROUNDS=4 php <<'PHP'
<?php
use App\Models\{Subscription,Payment,Member,User,Plan,Freeze};
use App\Services\MembershipService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Contracts\Console\Kernel;
require 'vendor/autoload.php';
$app=require 'bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
if (!$app->environment('testing')||config('database.default')!=='sqlite'||config('database.connections.sqlite.database')!==':memory:')throw new RuntimeException;
$app->make(Kernel::class)->call('migrate');
function clockAt($str){Carbon::setTestNow(Carbon::parse($str,'Asia/Gaza'));}
function utcAdd($initial,$days){return (new DateTimeImmutable($initial,new DateTimeZone('UTC')))->modify("+$days days")->format('Y-m-d');}
clockAt('2026-12-15 09:00:00');
$service=app(MembershipService::class);
$user=User::factory()->create();
$member=Member::create(['phone'=>'0590000001','name'=>'Fixture']);
$plan=Plan::create(['name'=>'Fixture','days'=>30,'fee'=>18000]);
$s=$service->open($member,$plan);
$service->pay($s,1,'settle',18000,'cash',$user);
function snapshot($s){$s->refresh(); echo json_encode(['clock'=>now()->toIso8601String(),'state'=>$s->state(),'version'=>$s->version,'end'=>$s->ends_on->toDateString(),'periods'=>$s->cycles()->orderBy('id')->get(['starts_on','ends_on']),'fee'=>$s->cycles()->sum('fee'),'cash'=>$s->payments()->sum('amount'),'receipts'=>$s->payments()->count(),'frozen'=>Subscription::stateIs('frozen')->count(),'soon'=>Subscription::stateIs('soon')->count()])."\n";}
clockAt('2027-01-13 23:59:59');
snapshot($s);
DB::listen(function($e){ if (str_contains($e->sql,'insert into "freezes"'))clockAt('2027-01-14 00:00:00'); });
$service->freeze($s,2,1,$user);
snapshot($s);
echo 'expected end='.utcAdd('2026-12-15',31)."\n";
echo json_encode($s->freezes()->get(['starts_on','until']))."\n";
PHP
```

For the prepaid variant replace the block beginning with `clockAt('2027-01-13 23:59:59')` through the end of the PHP body with the following.

```php
$service->pay($s,2,'renew',18000,'cash',$user);
clockAt('2027-01-13 23:59:59');
DB::listen(function($e){ if (str_contains($e->sql,'update "cycles"'))clockAt('2027-01-14 00:00:00'); });
$service->freeze($s,3,1,$user);snapshot($s);
echo 'expected join='.utcAdd('2026-12-15',31).' final='.utcAdd('2026-12-15',61)."\n";```

## Limits and handoff

The forced SQL boundary demonstrates the failure deterministically, without estimating its real-world frequency. The controlled worker races are samples on local SQLite. Network databases, every timezone transition, prolonged write contention, and actual cash transfer are outside these observations. The date drift between two separate requests for a late renewal quote and confirmation is a separate product question. No revised code was tested in this read-only review. The only authored path is `../records/madar_falakclock.md`.
