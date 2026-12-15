# Reproduction and verification

## Current run · 014

[Local gate output](evidence/hardening/gates.txt) · [Discovered tests](evidence/hardening/test-inventory.txt) · [Control extract](evidence/hardening/baseline.txt) · [New failures](evidence/hardening/red.txt) · [Review regressions](evidence/hardening/recheck-red.txt)

|Executed check|Result and interpretation|
|---|---|
|[Linux 8.2.32](evidence/hardening/install82.txt) and [8.4.28](evidence/hardening/install84.txt)|44 PHPUnit tests with 457 assertions per run. The original 32 methods remain. The 96 calendar combinations are still one test. The profile used 8 statements with either 1 or 8 receipts.|
|Integration and negative checks|Six pairs use 12 PHP workers. Fourteen challenge signals include both success and intentional rejection. Nine unauthorized changes and one clean Git control were checked.|
|[Browser](evidence/hardening/browser.txt) and [independent review](evidence/hardening/miftahdesk-recheck.md)|Chromium keyboard, print media, bilingual corrections, 204 tooltip positions and one accepted renewal after double activation. The catalog has 178 entries and 174 scanned literals.|
|Delivery|The internal logs describe the tested implementation before binding the new journal and records. Release-Verification.md outside the ZIP identifies the exact final extraction. Hosted Actions, native Windows, physical print and assistive technology remain unverified.|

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

The source candidate was extracted twice using locally cached packages. [Revision 013 runtime](evidence/runtime.txt) records these runs. [Earlier release](evidence/release.txt) is retained only as a historical comparison. The current 32 tests include five DisplayTest cases. The separate [browser evidence](evidence/browser.txt) includes an Arabic payment sequence, English night mode, keyboard search and six English views at each of four widths. The browser script can emit screenshots to CAPTURE_DIR. Keep them outside the submission tree.

The [task ledger](../plans/tasks.md) includes two environment-specific follow-ups. A passing source test cannot tell us whether a particular paper tray or Windows policy works.

[Complete evidence index](evidence-index.md) · [Second PHP 8.2 gates](evidence/hardening/latest82.txt) · [Second PHP 8.4 extraction](evidence/hardening/latest84.txt)
