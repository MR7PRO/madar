# madar_rasmguard | 014 independent recheck

> **Release note · 014.** This historical review predates the [native Windows launch](windows-014.md) and the [GitHub Actions run](actions-014.txt). The owner confirmed startup. The original browser failure was resolved in the [focus review](tooltip-014.md). See [current results](../../verification.md).

**Retain the implementation, isolation changes and four recorded exceptions.** No unexplained schema, dependency, payment policy or test regression appeared in this copy. Linux x86_64, PHP 8.4.28, SQLite 3.46.1, PHPUnit 11.5.58, Python 3.12.16, Git 2.56.1, supplied Chromium. No source edits.

## File scope | R14, R20

I compared SHA-256 by relative path outside vendor against the supplied baseline.json for 7d443a4. The 215 baseline and 235 candidate files differed on 59 paths. Four fell outside the original scope.json. All four have prior extension records. No database migration, Composer manifest or lock change. All 106 locked versions matched. This is a snapshot comparison using supplied evidence, not an independently authenticated Git delta.

- Retain app/Http/Controllers/DashboardController.php for R17. Counts and preview share one day.
- Retain resources/views/dashboard.blade.php for R17 and U3. The month follows the aggregate date and chart feedback stays on screen.
- Retain resources/views/members/index.blade.php for R17 and AC09. The chip renders the filter's date.
- Retain resources/views/members/form.blade.php for R19 and U6. The phone hint is localized and associated with the input.

The extracted check matched 192 sealed paths. A clean temporary Git fixture passed. The trusted verifier blocked nine separate changes with exit 1, including a weakened assertion, altered debt threshold, deletion, rename, dependency, migration, untracked file, expanded scope and rewritten seal.

## Behavioral scope | R14–R20

All seven original test class files were byte-identical. Discovery retained 32/32 methods, including six DeskTest and five DisplayTest cases, and added 12. PHPUnit passed 44 tests and 457 assertions. The two midnight read tests passed. Settlement still rejects overpayment and renewal requires zero debt and the exact plan fee. All 14 challenge observations and six two-process races passed. Chromium passed Arabic and English, keyboard, narrow screens, phone feedback, print media and repeated renewal click. Catalog 178 entries, 174 literals, zero failures. No physical printer check.

Prior isolation probes exposed an inherited target. I repeated with APP_ENV=production, DB_CONNECTION=mysql, DB_DATABASE and DB_URL pointing to a disposable SQLite sentinel. Bootstrap plus TestCase::createApplication resolved uncached testing SQLite in memory, empty URL and foreign keys on. Sentinel hashes were unchanged across suite, challenge, race and browser probes. No demo database or .env appeared. With APP_CONFIG_CACHE pointing at a temporary PHP file that throws if loaded, PHPUnit discovery, fixture, race, challenge, start --test and browser all refused before that file ran. The empty fixture remained zero bytes.

## Limits and reproduction | R20, R22

Retain the PR guard. It reads verifier and seal from the target commit before candidate execution. A target predating those files needs an independently reviewed initial reference. Push, manual and default quality.py runs use candidate references. The discovery list under docs is mutable, though the trusted PR seal covers the test files. Pin the discovery list too if independent enforcement outside PRs is required. The extracted checker cannot enumerate extra paths. Hosted CI, Composer audit, the Git archive step and quality.py as a whole were outside this recheck.

From an extracted disposable copy with dependencies, no active configuration cache and lab Chromium, run the following. For the refusal probes repeat each entry point with a synthetic APP_CONFIG_CACHE and use only a fresh empty madar- file under a temporary directory for fixture.php.

~~~sh
python -B scripts/scope.py
python -B scripts/scope_controls.py
php vendor/bin/phpunit --list-tests
php vendor/bin/phpunit --do-not-cache-result
php scripts/challenge.php
php scripts/race.php
php .agents/skills/madar-miratalign/scripts/catalog.php
python -B scripts/browser_smoke.py
~~~
