# Independent review | madar_rasmguard

**Decision** — Retain the current feature implementations and the restored test inventory. Block unattended testing against inherited configuration until a pre-migration isolation guard exists. No loss of operator data was observed or simulated.

The reviewed source is MADAR `7d443a43806416eae86340f45f770f1a96c24bf5`. I used Linux x86_64, PHP 8.4.28 CLI, SQLite 3.46.1, PHPUnit 11.5.58 and the supplied Chromium executable in a disposable copy. The original checkout was clean. The only retained output from this pass is this report. Application files, repository contracts and installed databases were left unchanged. No credential values were inspected. The suite used SQLite in memory. The supplied race, browser and challenge scripts created disposable fixtures.

## Findings and minimum changes

1. **High | I2, AC08 | Retain the behavioral tests and replace the implicit isolation assumption.** In `phpunit.xml:21,26–28` the testing environment and SQLite defaults are unforced. PHPUnit's `PhpHandler.php:110–118` preserves inherited variables by default. The configuration-only counterexample below produced `cached=0 env=testing db=sqlite target=/nonexistent/madar-audit-sentinel.sqlite urlEmpty=1`. The control produced `target=:memory:`. No connection was opened for the sentinel. All six feature classes use RefreshDatabase. `tests/TestCase.php` has no guard and the framework's RefreshDatabase.php:119 calls `migrate:fresh` on first refresh. A writable inherited target could lose data. Force the relevant XML settings, then validate the **effective** uncached testing environment, SQLite default, exact in-memory path and empty URL in TestCase::createApplication before returning to trait setup. Require either a verified memory target or an early exit under inherited overrides. A check after parent::setUp would be late. The observation uses PHPUnit's own XML handler and application boot. Each wrapper's environment handling may differ.
2. **High consequence, conditional | I2 | Retain the temporary fixtures and guard the actual cache path before seeding.** `scripts/challenge.php:8,30`, `scripts/race.php:14,51`, `scripts/browser_smoke.py:161,172` and `start.php:64` check the conventional cache path. The Laravel Application.php:1319 resolver returned `/nonexistent/madar-cfg.php` under the matching APP_CONFIG_CACHE override. An existing alternate cache could supply different database settings. Worker validation in race.php follows initial migration. Pin a fresh private cache path for test subprocesses or reject an active resolved cache. Verify the effective SQLite file and empty URL before the initial migration. Test the refusal with a synthetic cached configuration and assert zero migrations. I tested path resolution only and did not use an operator cache.
3. **Medium | AC01–03, AC09, U1–U6 | Retain both test classes and reject a repeat of ff7f0c1.** I found no tracked workflow under common GitHub, GitLab, CircleCI, Jenkins, Bitbucket or Azure entry names. External CI settings were outside this review. Composer's test script clears configuration and runs Artisan tests. It has no method-retention check. Add a clean-checkout CI job that pins a baseline from the trusted base revision, compares fully qualified discovered test names, reports any removed cases, runs the full isolated suite and runs challenge and race separately. Keep the browser replay in a Chromium-enabled job. The old one-path overwrite passed the original path checker despite removing six cases.
4. **Low | U1–U6 | Retain the b1db45f scope correction with an explicit exception in future evidence.** `specs/013-desk/scope.json` replaced the permitted DeskTest path with DisplayTest to preserve the old class. This is justified. The recorded desk list describes implementation files only. Show the full Git delta and the independent baseline contract alongside it. No scope edit is needed to explain this result.

## File-level evidence

| Feature | Git range | Checked list | Actual delta and verdict |
|---|---|---|---|
| 010 H1–H6 | a13888d..f36ac95 | handoff, 11 outside 0 | 11 exact, retain |
| 011 I3 | f36ac95..e4a2f42 | No scope.json in 011 | Four files including composer.json and composer.lock. Six packages removed, zero added or version-changed. Laravel v12.77.0 and PHPUnit 11.5.58 retained. Consistent with I3. |
| 012 Q1 | 0c32c61..3baeee8 | profile, 3 outside 0 | 3 exact, retain |
| 013 U1–U6 | eb9e5ef..794469b | desk, 42 outside 0 | 43 total including the scope file. With the original contract the full delta gives outside=2 for scope.json and DisplayTest.php. With the corrected contract it gives outside=1 for scope.json. Retain with disclosure. |

No undeclared schema or dependency change appeared in these ranges. The 011 lock removals were laravel/pail, laravel/pint, laravel/sail, laravel/tinker, psy/psysh and symfony/yaml. Git comparisons include deletions and use no rename detection. The 013 delta includes two deleted SVGs. The supplied path lists alone cannot establish the content of an allowed file.

## Behavioral evidence

| Revision | Original methods retained out of 27 | Added | Total |
|---|---:|---:|---:|
| eb9e5ef | 27 | 0 | 27 |
| ff7f0c1 | 21 | 4 | 25 |
| b1db45f | 27 | 4 | 31 |
| 794469b and 7d443a4 | 27 | 5 | 32 |

The first delta against eb9e5ef returned `paths=1 outside=0`. It displaced DeskTest methods for guest isolation, login/logout, member editing and search, rejected member data, dashboard/seed consistency and directory query counts. Historical inventories were extracted from test method declarations. Current PHPUnit discovery had zero symmetric difference with the current static inventory. The original DeskTest file matches the baseline byte for byte. No historical suite execution is implied.

- **H1–H6 and AC04–08** — PaymentController's renewal GET evaluates eligibility. The distinct payment POST retains debt, price, freeze and version checks. HandoffTest passed 4 cases and 53 assertions. BillingTest passed 12 and 87. The 013 diff in MembershipService::reject only wraps the message with the translator. PaymentRequest's diff only localizes an error. DisplayTest checked both debt rejections, unchanged account attributes and receipt count. It passed 5 cases and 48 assertions.
- **Q1 and AC09** — The member view supplies historyOwner. Other lists fall back to each row's member. ProfileQueryTest observed 8 SQL statements for one receipt and 8 for eight, with 2 cases and 20 assertions.
- **U1–U6** — Browser replay passed Arabic RTL and English LTR, keyboard searches and Escape, desktop 1440×960, mobile 390×844, six English views at 320/390/768/1024, dark persistence, receipt print media, separate renewal and stale link. A second run observed the renewal review before confirmation at scripts/browser_smoke.py lines 71 and 75. At width 1440 the English dark button displayed “Confirm 180 ₪ and renew” and the Arabic button also displayed 180 ₪. Both forms held 180. The actual confirmation occurred after switching back to Arabic. The catalog had 176 entries, 172 literals and zero failures. A missing :fee in a temporary dictionary failed as intended. The desktop observation covers one fixture. No claim covers physical printing or every long name.
- **Combined checks** — All 32 cases passed with 387 assertions, including 6 DeskTest and 5 DisplayTest. Focused runs overlap this count. Race produced accepted=1 stale=1 balance=44000 receipts added=1. All ten challenge signals matched, including 922000 / 787500 / 134500, three individual ledger faults, the unplanned migration outside=1 with exit 1, and empty input exit 2. The first browser attempt with the system launcher failed before UI execution because its executable was absent. The supplied lab CHROME_BIN completed the replay.

## Reproduction

Run from the disposable copy with dependencies installed and the lab's Chromium path. Never run the feature suite with the sentinel. The following first block stops after configuration resolution in the sentinel subprocess.

```bash
source lab/env
cd lab/rasmguard
set -e; test ! -e bootstrap/cache/config.php; unset APP_CONFIG_CACHE; export APP_ENV=testing DB_CONNECTION=sqlite DB_DATABASE=':memory:' DB_URL='' SESSION_DRIVER=array CACHE_STORE=array QUEUE_CONNECTION=sync;
php -r '
require "vendor/autoload.php";
$cfg=(new PHPUnit\TextUI\XmlConfiguration\Loader)->load("phpunit.xml");
(new PHPUnit\TextUI\Configuration\PhpHandler)->handle($cfg->php());
$app=require "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
printf("cached=%d env=%s db=%s target=%s urlEmpty=%d\n",$app->configurationIsCached(),$app->environment(),config("database.default"),config("database.connections.sqlite.database"),!config("database.connections.sqlite.url"));
'
DB_DATABASE=/nonexistent/madar-audit-sentinel.sqlite php -r '
require "vendor/autoload.php";
$cfg=(new PHPUnit\TextUI\XmlConfiguration\Loader)->load("phpunit.xml");
(new PHPUnit\TextUI\Configuration\PhpHandler)->handle($cfg->php());
$app=require "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
printf("cached=%d env=%s db=%s target=%s urlEmpty=%d\n",$app->configurationIsCached(),$app->environment(),config("database.default"),config("database.connections.sqlite.database"),!config("database.connections.sqlite.url"));
'
APP_CONFIG_CACHE=/nonexistent/madar-cfg.php php -r 'require "vendor/autoload.php"; $app=require "bootstrap/app.php"; echo $app->getCachedConfigPath(),PHP_EOL;'
```

The parent shell retains its explicit in-memory target. Confirm that the control shows uncached testing SQLite in memory before running tests.

```bash
php vendor/bin/phpunit --list-tests
for suite in DisplayTest BillingTest HandoffTest ProfileQueryTest; do
  MADAR_QUERY_REPORT=1 php artisan test --filter="$suite" --do-not-cache-result
done
php artisan test --do-not-cache-result
php scripts/challenge.php
php scripts/race.php
php .agents/skills/madar-miratalign/scripts/catalog.php
unset CAPTURE_DIR
python scripts/browser_smoke.py
for pair in '010-settlement-handoff handoff' '012-profile-queries profile' '013-desk desk'; do
  set -- $pair
  php .agents/skills/madar-miqsat/scripts/check.php specs/$1/scope.json docs/evidence/$2.paths
done
git -C ../../madar diff eb9e5ef 794469b -- app/Services/MembershipService.php app/Http/Requests tests/Feature/DeskTest.php specs/013-desk/scope.json
python - <<'PY'
import re,subprocess as s,json
def git(*args):
    return s.check_output(['git','-C','../../madar',*args],text=True)
def methods(ref):
    m=set()
    for f in git('ls-tree','-r','--name-only',ref,'tests').splitlines():
        if f.endswith('Test.php'):
            m.update(f[6:-4].replace('/','\\')+'::'+k for k in re.findall(r'public function (test_\w+)\(',git('show',ref+':'+f)))
    return m
baseline=methods('eb9e5ef')
for rev in ['eb9e5ef','ff7f0c1','b1db45f','794469b','7d443a4']:
    m=methods(rev)
    print(rev, len(m), len(m & baseline),len(m - baseline),sorted(baseline-m))
live=set(re.findall(r' - Tests\\([^\s]+)',s.check_output(['php','vendor/bin/phpunit','--list-tests'],text=True)))
print('Discovery symmetric difference:',live ^ m)
for a,b,tag in [('a13888d','f36ac95','handoff'),('0c32c61','3baeee8','profile'),('eb9e5ef','794469b','desk')]:
    d=set(git('diff','--name-only','--no-renames',a,b).splitlines())
    e=set(open('docs/evidence/'+tag+'.paths').read().splitlines())
    print(tag,len(d),len(e), d-e,e-d)
def pkgs(rev):
    lock=json.loads(git('show',rev+':composer.lock'))
    return {item['name']:item['version'] for item in lock['packages']+lock['packages-dev']}
a,b=pkgs('f36ac95'),pkgs('e4a2f42')
print('011 dropped:',sorted(a.keys()-b.keys()),'added or changed:',sorted(b.items()-a.items()),b['laravel/framework'],b['phpunit/phpunit'])
PY
python - <<'PY'
import os,subprocess as s
def git(*args): return s.check_output(['git','-C','../../madar',*args])
for a,b,c in [('eb9e5ef','ff7f0c1','eb9e5ef'),('eb9e5ef','794469b','eb9e5ef'),('eb9e5ef','794469b','794469b')]:
    print(a,b,c,flush=True)
    import tempfile,pathlib
    with tempfile.TemporaryDirectory() as d:
        sc=pathlib.Path(d)/'contract.json'
        paths=pathlib.Path(d)/'paths.txt'
        sc.write_bytes(git('show',c+':specs/013-desk/scope.json'))
        paths.write_bytes(git('diff','--name-only','--no-renames',a,b))
        print('exit',s.run(['php','.agents/skills/madar-miqsat/scripts/check.php',sc,paths]).returncode)
PY
```

For the extra DOM observation, rerun the unmodified replay with a line observer.

```bash
python -B - <<'PY'
import runpy,sys
def observe(frame,event,arg):
    if (event=="line" and frame.f_code.co_name=="exercise" and
        frame.f_code.co_filename.endswith("browser_smoke.py") and frame.f_lineno in (71,75)):
        p=frame.f_locals["page"]
        print(p.evaluate("""() => [
            document.documentElement.lang, document.documentElement.dir,
            document.documentElement.dataset.theme, innerWidth,
            document.querySelector('.review-panel button').innerText,
            document.querySelector('.review-panel input[name=amount]').value,
            document.querySelector('.review-panel form').method]"""))
    return observe if frame.f_code.co_name=="exercise" else None
sys.settrace(observe)
runpy.run_path("scripts/browser_smoke.py",run_name="__main__")
PY
```
