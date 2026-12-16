# Installation and recovery

**[Unified successor · 016–019](unified.md)** — The native Windows observations below belong to 014. Use a new extraction for this release. The installer, lock and CMD file are unchanged. Never copy a live database into a verification folder.

## Known runtime

MADAR uses the checked-in Laravel 12 lock and requires PHP 8.2 or later. A native [Windows launch](evidence/hardening/windows-014.md) succeeded on XAMPP PHP 8.2.12 with Composer 2.10.3. The console identified `C:\xampp\php\php.exe` and `C:\xampp\php\php.ini`. The preflight passed, the current schema required no migrations, seeding ran and Artisan served `http://127.0.0.1:8000`. The owner reached the desk in the browser.

The captured platform check used `--no-dev`. The images do not establish a clean download or a Windows PHPUnit run. To check the full suite on another device, use `php start.php --test` and retain its console output and exit code. See [verification](verification.md) for the Linux results and the separate hosted browser check.

Use a recent Composer 2. Enable ctype, DOM, fileinfo, filter, hash, mbstring, OpenSSL, PCRE, PDO, pdo_sqlite, session, tokenizer, XML and cURL. Full testing also uses XMLWriter and libxml. ZipArchive is recommended and is required for the archive audit. Composer can also use an available extraction utility. The desk does not connect to a separate database server.

## Windows with XAMPP

1. Extract the ZIP, including dotfiles, into an empty user-owned directory. Avoid merging the previous vendor tree or database into it.
2. In PowerShell, run `Get-Command php, composer`, `php --ini` and `php -m`. The CLI and Apache can use different settings. For XAMPP the intended CLI is often `C:\xampp\php\php.exe`. Use the ini path actually reported.
3. Run `php start.php --check`. It checks CLI requirements, writes and removes harmless uniquely named probe files, and prints the Composer version. It may create missing local runtime folders.
4. Run `php start.php` for a fresh demo. Normal installation keeps the terminal open while serving. The batch wrapper will try the conventional XAMPP PHP directory if php is absent from PATH. Composer must still be available.
5. Use a second terminal only when needed. For test mode stop the server first. Launch `php start.php --test` from that same folder.

## Recover from a refused temporary ZIP

Keep the failed folder. The original message identified vendor/composer as the blocked write site. The missing Laravel autoloader came afterward. A failed download message can still have a local destination error. We do not know which Windows permission or file lock was responsible.

From a PowerShell terminal **inside the extracted source**, the following creates a fresh directory and copies source material only. This is appropriate for a new demonstration. It intentionally leaves local keys, runtime data and dependency folders behind.

```powershell
$destination = Join-Path $env:LOCALAPPDATA ("Madar-" + [guid]::NewGuid().ToString("N"))
robocopy . $destination /E /XD vendor node_modules .git /XF .env *.sqlite *.log | Out-Null
if ($LASTEXITCODE -ge 8) { throw "Copy failed. Keep the original directory." }
Set-Location $destination
php start.php
```

If access is still refused, keep the error and involve the device administrator for that path. No step asks for global permission changes. Avoid erasing Composer's cache, which may already contain the other packages.

## Exit interpretation

|Signal|Meaning|Action|
|---|---|---|
|12|A required PHP extension is absent|Read the printed CLI ini, enable the named extension, reopen the terminal and repeat the check.|
|13|A local probe could not create, write or remove a file|Check the exact folder, free space and access. Try a fresh extraction.|
|14|The autoloader is absent during direct setup|Return to the installation step, which must succeed first.|
|Composer connection or certificate error|Different failure class|Run `composer diagnose` and inspect the first message. Keep TLS verification enabled.|
|SQLite driver missing|CLI lacks pdo_sqlite|Check `php -m`. The separate sqlite3 extension alone does not supply PDO SQLite.|
|Port occupied|Installation may already be complete|Run `php artisan serve --port=8010` and open that port.|

## Manual equivalent

Run each line only after the previous command succeeds. Use the full dependency mode if you intend to run PHPUnit.

```sh
composer install --prefer-dist --no-interaction
composer setup
php artisan serve
```

For a fresh runtime-only install add `--no-dev` to the first command. The launcher uses this mode on a fresh demo and leaves an existing full install intact. If an existing vendor tree is incomplete, run a normal `composer install` to reconcile it. Setup checks for an autoloader, supplies missing local files and runs the local-only migration and demo seeding command. It never invokes migrate:fresh.

An extracted application contains no personal .env, local database or vendor. This is a source delivery. A cold computer must obtain the dependencies at least once.

## Isolated test mode in 014

Use a recent Composer 2 that reports its PHP version. The launcher compares major and minor versions. Exit 15 indicates an absent or failing Composer command. Exit 16 means it did not report a matching interpreter. Check both PATH entries, then run the diagnostic again. The Windows wrapper returns 11 if it cannot locate PHP. These checks do not establish identical extension sets. The launcher also uses Composer platform checks.

A new test extraction may go directly to `php start.php --test`. It installs development dependencies and runs PHPUnit plus six pairs. It creates neither .env nor the demo. To start the app afterward use `php start.php`. The demo requires local SQLite in database/database.sqlite, no database URL and uncached configuration. Avoid a shared working directory. Stop if the setup target cannot be identified. Never delete an operator database as a recovery step. The test launcher does not need a copy of a live configuration.

[Linux 8.2](evidence/hardening/install82.txt) and [8.4](evidence/hardening/install84.txt) include spaces and Arabic path characters. PHP 8.1 in each log is a deliberately mismatched version banner from a temporary mock Composer. All successful runs used the named actual interpreters and a populated dependency cache.

### How the release controls were run

An external Linux harness extracted the candidate to a temporary folder named **مدار Final (1)**. Each runtime started from a separate archive extraction. It checked ZIP CRCs and the embedded seal first. No application configuration was imported.

1. Use PHP without the normal ini for the missing-extension case. Try direct setup before Composer installation. For the missing Composer case launch the absolute PHP binary from a child process with a disposable empty PATH. For the version mismatch supply a temporary version-only stub in that child. A nonwritable temporary vendor/composer directory supplies the write-failure case. Restore the disposable directory before installing.
2. In the temporary directory outside the application create a sacrificial SQLite file with an untouched table and a single number. Hold the bytes in memory. Launch the full test mode with inherited production, non-SQLite driver, database path and URL overrides referring only to that marker. Assert that neither .env nor database/database.sqlite appears. Repeat the fault checks. Supply a separate dummy APP_CONFIG_CACHE override and require rejection from the test entry points. Compare all marker bytes before proceeding.
3. With the overrides removed, prepare the local demo. Read the aggregate money fields, then insert one synthetic member into this temporary demo only. Prepare again. Compare the environment bytes without printing a key. Check the member count is 43 and the money fields remain 922000, 787500 and 134500. Run the full unit and feature suite again. Finally run the browser replay against its own fresh fixture. Discard the test directory.

This describes an external release exercise. Production settings, an operator database and globally modified PHP permissions have no place in it.
