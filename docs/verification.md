# Reproduction and verification

**[Unified successor · 016–019](unified.md)** — The 015 and 014 runs below remain historical. The external Release-Verification.md identifies the exact package and records the hosted outcome.

## 015 · Post-submission motion

[Release and verification](motion-015.md) · [Acceptance criteria](../specs/015-motion/spec.md). The academic report and records below remain the frozen 014 history.

## Academic run · 014

[Local gate output](evidence/hardening/gates.txt) · [Discovered tests](evidence/hardening/test-inventory.txt) · [Control extract](evidence/hardening/baseline.txt) · [New failures](evidence/hardening/red.txt) · [Review regressions](evidence/hardening/recheck-red.txt)

|Executed check|Result and interpretation|
|---|---|
|[Linux 8.2.32](evidence/hardening/install82.txt) and [8.4.28](evidence/hardening/install84.txt)|44 PHPUnit tests with 457 assertions per run. The original 32 methods remain. The 96 calendar combinations are still one test. The profile used 8 statements with either 1 or 8 receipts.|
|Integration and negative checks|Six pairs use 12 PHP workers. Fourteen challenge signals include both success and intentional rejection. Nine unauthorized changes and one clean Git control were checked.|
|[Local browser](evidence/hardening/browser.txt) and [independent review](evidence/hardening/miftahdesk-recheck.md)|Chromium keyboard, print media, bilingual corrections, 204 tooltip positions and one accepted renewal after double activation. The catalog has 178 entries and 174 scanned literals.|
|Native [Windows launch](evidence/hardening/windows-014.md)|The owner reached the application with XAMPP PHP 8.2.12 and Composer 2.10.3. The executable was `C:\xampp\php\php.exe` and the loaded configuration was `C:\xampp\php\php.ini`. Write checks passed. Setup found no migrations due, seeded the database and started `http://127.0.0.1:8000`.|
|[GitHub Actions](https://github.com/MR7PRO/madar-revision-014/actions/runs/49784975559)|**Passed** on the corrected implementation. Both Ubuntu jobs completed the quality script. The PHP 8.4 browser step passed the new retained-focus assertion and the original 320 px test.|
|Final submission|**120221684.zip** passed CRC, archive policy and both clean Linux extractions. It contains **267 files** and **75 directory entries**. [report.pdf](../report.pdf) has 46 pages.|

### Why the 320 px test failed

On 15 December the [earlier workflow](https://github.com/MR7PRO/madar-revision-014/actions/runs/49646204925) failed at the original line 43. Its download log identified Playwright's bundled browser, but did not record the running executable. The [diagnostic run](https://github.com/MR7PRO/madar-revision-014/actions/runs/49650069437) measured both. Under Playwright 1.66.0, the runner used Chrome 158.0.8127.88 through CHROME_BIN. Launching the bundled engine explicitly selected Chromium 160.0.8195.19.

On Chromium 160, the seven-day chart gained focus first. A pending breakpoint callback moved it to the menu toggle. At the assertion, the last point's generated content was `none`. The same failure appeared in 6 of 32 timed transitions on the runner browser and 4 of 32 on the bundled browser. The [original logs](evidence/hardening/actions-014.txt) remain historical evidence.

The handler now checks whether the drawer was open or contained focus before restoring focus to its toggle. The new regression failed against the original JavaScript and passed with the fix. All 29 previous browser assertions remain, including the original content and horizontal bounds check. The independent [focus review](evidence/hardening/tooltip-014.md) covers actual rendered border coordinates, both reading directions, Escape and shade clicks.

### Hosted acceptance · 16 December 2026

The [initial push after the focus fix](https://github.com/MR7PRO/madar-revision-014/actions/runs/49784311953) stopped at Composer audit before PHPUnit. A new advisory set affected six Symfony packages. The owner approved just those six patch upgrades to 7.4.27. The previous scope and seal caught the lock change. A separate reviewer checked the new package records before issuing an updated reference. The audit stayed enabled.

The source commit `5daf33a09822c83232d578645638143b8791147c` ran on [main](https://github.com/MR7PRO/madar-revision-014/actions/runs/49784975559) in the private repository `MR7PRO/madar-revision-014`. The [original workflow](../.github/workflows/madar.yml) ran unchanged. See the [hosted excerpts](evidence/hardening/tooltip-runs.txt) for UTC observations.

|Ubuntu 26.04 · Composer 2.11.4|Completed checks|Conclusion|
|---|---|---|
|[PHP 8.2.36](https://github.com/MR7PRO/madar-revision-014/actions/runs/49784975559/job/153377554141)|44 PHPUnit tests, 457 assertions, six two-worker cases, 14 challenge controls, catalog and source archive.|Passed. Browser assigned to 8.4 only.|
|[PHP 8.4.28](https://github.com/MR7PRO/madar-revision-014/actions/runs/49784975559/job/153377554752)|The same quality checks and the complete browser replay, including the 1440 to 320 px transition, payment and renewal checks.|Passed. The test now prints the running browser version.|
|[Additional browser replay](https://github.com/MR7PRO/madar-revision-014/actions/runs/49784990358/job/153377605772)|The same source under Playwright 1.66.0 on runner Chrome and bundled Chromium. Full scenario and 32 timed transitions per browser.|Passed on both. Zero failures in 64 transitions.|

### Submitted archive

The implementation run checked 341 entries. The hosted excerpts added one file for a total of **342 unique paths**. CRC and decompression, the archive checker, all local Markdown references and PDF navigation passed. Two fresh extractions in paths containing Arabic text and spaces passed PHPUnit, six concurrency cases, the synthetic controls and repeat setup under Linux PHP 8.2.32 and 8.4.28 with cached Composer packages. The 8.4 extraction also completed the browser script.

The independent reviewer checked the previous 194-path seal and test inventory. Only the JavaScript, browser script, 014 specification and plan, six-package patch in composer.lock, and task ledger received new sealed hashes. The other 188 stayed identical. The external `Release-Verification.md` records the final packaging commit, final workflow and archive digest. Each runtime reruns the same 44 tests.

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

The [task ledger](../plans/tasks.md) closes T75 for native launch. T76 still requires a physical printer. T83 and T87 now link the original failure to the independently verified correction.

[Complete evidence index](evidence-index.md) · [Second PHP 8.2 gates](evidence/hardening/latest82.txt) · [Second PHP 8.4 extraction](evidence/hardening/latest84.txt)
