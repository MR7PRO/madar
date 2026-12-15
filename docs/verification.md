# Reproduction and verification

## Current run · 014

[Local gate output](evidence/hardening/gates.txt) · [Discovered tests](evidence/hardening/test-inventory.txt) · [Control extract](evidence/hardening/baseline.txt) · [New failures](evidence/hardening/red.txt) · [Review regressions](evidence/hardening/recheck-red.txt)

|Executed check|Result and interpretation|
|---|---|
|[Linux 8.2.32](evidence/hardening/install82.txt) and [8.4.28](evidence/hardening/install84.txt)|44 PHPUnit tests with 457 assertions per run. The original 32 methods remain. The 96 calendar combinations are still one test. The profile used 8 statements with either 1 or 8 receipts.|
|Integration and negative checks|Six pairs use 12 PHP workers. Fourteen challenge signals include both success and intentional rejection. Nine unauthorized changes and one clean Git control were checked.|
|[Local browser](evidence/hardening/browser.txt) and [independent review](evidence/hardening/miftahdesk-recheck.md)|Chromium keyboard, print media, bilingual corrections, 204 tooltip positions and one accepted renewal after double activation. The catalog has 178 entries and 174 scanned literals.|
|Native [Windows launch](evidence/hardening/windows-014.md)|The owner reached the application with XAMPP PHP 8.2.12 and Composer 2.10.3. The executable was `C:\xampp\php\php.exe` and the loaded configuration was `C:\xampp\php\php.ini`. Write checks passed. Setup found no migrations due, seeded the database and started `http://127.0.0.1:8000`.|
|[GitHub Actions](https://github.com/MR7PRO/madar-revision-014/actions/runs/49644663965)|**Failed at the browser step.** Both Ubuntu jobs passed PHPUnit and package validation. The [Actions log excerpts](evidence/hardening/actions-014.txt) include the hosted failure and the retry.|
|Final submission|**120221684.zip** passed CRC, archive policy and both clean Linux extractions. It contains **265 files** and **75 directory entries**. The one report is [report.pdf](../report.pdf) with 45 pages.|

### Reading the hosted result

GitHub checked out `90f54a370ab7971396e2e83f9c52015b6f8d22f2` in the private repository `MR7PRO/madar-revision-014` on 15 December 2026. The Git tree `1b43288567df38adc27ab8ad1a5ccb5a8b557c36` matches the received Revision 014 files before the documentation update. The following observations come from **Madar release checks** on a push to main.

|Hosted job on Ubuntu 26.04|Completed checks|Conclusion|
|---|---|---|
|[PHP 8.2.36](https://github.com/MR7PRO/madar-revision-014/actions/runs/49644663965/job/152900669974) · Composer 2.11.4|44 tests, 457 assertions, six two-worker cases, 14 challenge checks, catalog and candidate ZIP passed.|Success. The workflow assigns browser testing to 8.4 only.|
|[PHP 8.4.28](https://github.com/MR7PRO/madar-revision-014/actions/runs/49644663965/job/152900670574) · Composer 2.11.4|The same quality checks passed, including 44 tests and 457 assertions.|Failure. Playwright 1.66.0 with Chrome Headless Shell 160.0.8195.19 stopped at [browser_smoke.py](../scripts/browser_smoke.py) line 43.|
|[8.4 retry](https://github.com/MR7PRO/madar-revision-014/actions/runs/49644663965/job/152902693068)|The failed job repeated all quality checks successfully, including 44 tests and 457 assertions.|Failure at the same tooltip assertion on line 43. GitHub retained the successful 8.2 result.|

The browser test focused the last chart point at 320 × 844. It checked both the tooltip content and its horizontal bounds. GitHub reported an assertion failure with exit 1. The log does not identify which condition failed. Later browser steps cannot be credited to that attempt. Local Chromium 158.0.8127.0 completed the same script. The difference in environments alone cannot establish a cause. The two jobs exercised the same 44 tests, so the count is per runtime.

### What the submitted copy contains

The earlier 338-path ZIP in the hosted logs predates the two evidence files. The submitted ZIP has **340 unique entries**. Every file passed decompression and CRC verification, the archive checker accepted six skills, four roles and one PDF, and Markdown links resolved. Two clean extractions under a path containing Arabic text and spaces passed the full PHPUnit suite, the concurrency checks, the challenge controls and a repeat setup on Linux PHP 8.2.32 and 8.4.28 using cached packages. The 8.4 local browser replay passed.

The release changes written records and the report. The seal updates only the checksum for [plans/tasks.md](../plans/tasks.md). The other 193 entries and the verifier remain unchanged. The external `Release-Verification.md` identifies the packaged bytes and records the post-packaging checks. Its digest stays outside the archive.

### Limits

The Windows captures show a running application and part of a `--no-dev` check. Windows edition, a cold installation, byte identity with the submitted ZIP and full automated execution on that device are undocumented. The push skipped the pull-request-only base comparison. Branch protection, physical printing, screen readers and load capacity were outside this review.

Use [assurance](assurance.md) for trust assumptions and [the matrix](traceability.md) for task references. The logs below preserve observations at their original stages. No line or branch coverage percentage was measured.

## Core checks

From a fresh extraction run `php start.php --test`. This selects full dependencies, skips demo setup, runs PHPUnit and executes six two-worker cases. Run `php scripts/challenge.php` for the synthetic fault controls. Use `php start.php --check` for a preflight without installing packages.

## Historical measurements through 013

|Check|Observed result|Primary evidence|
|---|---|---|
|CLI PHP 8.2.32 and 8.4.28|32 tests, 387 assertions on each|[runtime log](evidence/runtime.txt)|
|Feature 010|4 failing tests before implementation. 4 passing, 53 assertions afterward.|[red](evidence/handoff-red.txt) and [green](evidence/handoff-green.txt)|
|Profile budget|11 → 8 for one receipt and 32 → 8 for eight|[profile output](evidence/profile-query.txt)|
|Calendar|96 date combinations plus one count assertion within one PHPUnit test|[case design](../.agents/skills/madar-orbitproof/references/cases.md)|
|Concurrency|Two workers, one accepted, one stale. 45000 → 44000 agorot and one new receipt.|[runtime log](evidence/runtime.txt)|
|Independent reconciliation|922000 billed, 787500 received, 134500 outstanding. Three synthetic errors detected.|[controls](evidence/controls.txt)|
|Feature scope|11 planned files for the handoff and three for the profile fix. Extra migration and empty evidence rejected.|[handoff paths](evidence/handoff.paths) and [profile paths](evidence/profile.paths)|
|Browser|Desktop 1440×960, phone 390×844, screen and print media|[browser log](evidence/browser.txt)|
|Feature 013|4 failing examples before implementation. A fifth test was added for localized invalid input. All 5 pass with 48 assertions.|[red](evidence/display-red.txt) and [green](evidence/display-green.txt)|
|Catalog|176 entries and 172 distinct scanned source literals. A removed fee token is detected.|[checks](evidence/controls.txt)|
|Routes|19 application entries with middleware|[router export](evidence/routes.json)|

The [full suite log](test-run.txt) includes all focused PHPUnit groups. Do not add the focused groups or the 96 loop cases to the 32-test total. Each runtime repeats the same suite. Elapsed times come from local runs and are not a performance guarantee.

## Focused commands

```sh
php artisan test --filter=DisplayTest
php .agents/skills/madar-miratalign/scripts/catalog.php
php .agents/skills/madar-miqsat/scripts/check.php specs/013-desk/scope.json docs/evidence/desk.paths
php artisan test --filter=HandoffTest
php artisan test --filter=BillingTest
php artisan test --filter=CalendarTest
php artisan test --filter=ProfileQueryTest
php scripts/race.php
php .agents/skills/madar-qisttrace/scripts/reconcile.php database/database.sqlite
php .agents/skills/madar-miqsat/scripts/check.php specs/010-settlement-handoff/scope.json docs/evidence/handoff.paths
php .agents/skills/madar-miqsat/scripts/check.php specs/012-profile-queries/scope.json docs/evidence/profile.paths
```

For the query report set `$env:MADAR_QUERY_REPORT = "1"` in PowerShell before running ProfileQueryTest. The exact number can vary with extra middleware. The test compares requests within the same environment.

## Optional browser replay

After application setup, use a local Python environment with Playwright and Chromium available. These tools are needed only for this optional replay.

```sh
python -m pip install playwright
python -m playwright install chromium
python scripts/browser_smoke.py
```

The browser script creates a separate temporary database, runs a loopback server and checks login, chart range, member creation, the payment sequence, the obsolete offer, printing, freezing, resuming, phone layout and logout. Set CHROME_BIN for an existing Chromium executable or CAPTURE_DIR for local synthetic evidence. These are environment variables. The script does not send a physical print job.

## Source archive

With PHP zip enabled run `php scripts/check-archive.php ../120221684.zip`, substituting the actual path. It inspects the name, forbidden paths, PDF, project files, six procedures and four role profiles. Separately verify that a clean extraction can install using the lock. An archive audit cannot establish runtime behavior on its own.

## Preserve the evidence boundary

The source candidate was extracted twice using locally cached packages. [Revision 013 runtime](evidence/runtime.txt) records these runs. [Earlier release](evidence/release.txt) is retained only as a historical comparison. Those 32 baseline tests include five DisplayTest cases. The separate [browser evidence](evidence/browser.txt) includes an Arabic payment sequence, English night mode, keyboard search and six English views at each of four widths. The browser script can emit screenshots to CAPTURE_DIR. Keep them outside the submission tree.

The [task ledger](../plans/tasks.md) closes T75 for native launch. T76 still requires a physical printer. T83 and T87 record the separate hosted browser failure.

[Complete evidence index](evidence-index.md) · [Second PHP 8.2 gates](evidence/hardening/latest82.txt) · [Second PHP 8.4 extraction](evidence/hardening/latest84.txt)
