# MADAR 014 · Native Windows launch

**Outcome** — The owner ran the desk on native Windows. The two supplied console captures and browser visits establish a successful application launch and interactive use. The captures cover startup only.

|Observation|Evidence read directly|Scope|
|---|---|---|
|Runtime|Windows, PHP CLI 8.2.12, executable `C:\xampp\php\php.exe`, configuration `C:\xampp\php\php.ini`|XAMPP PHP. The Windows edition and build do not appear.|
|Composer|Composer 2.10.3 reports the same PHP version and executable. The launcher reports that PHP requirements and temporary file writes passed.|The visible platform check used `composer check-platform-reqs --no-dev`. Only part of its extension list is visible.|
|Database setup|`composer setup` invoked `artisan madar:setup`. The console reported “Nothing to migrate” and “Seeding database”.|The migration state was already current. This does not demonstrate a clean installation.|
|Serving|`artisan serve --host=127.0.0.1 --no-reload` displayed the running server at `http://127.0.0.1:8000`.|The server was active at capture time. No process exit code is inferred.|
|Interactive confirmation|On 15 December 2026 the local browser recorded MADAR login, overview, subscriptions, members and payments, with Arabic and English overview titles between 20:20 and 20:28 UTC.|Page visits corroborate local use. They do not establish a completed payment or any particular test result.|

## Source identification

The release preserves a transcription and SHA-256 identifiers of the original owner-supplied images. Personal browser history, member names and the displayed demonstration password are excluded from this record.

- `image(20261215-204649).webp` · environment and platform check · `aac5604541b47bd60cafa77682340a40c51cf273c61f4000a554d99a062b9b89`
- `image(20261215-204648).webp` · setup and running server · `c2db57603c1872ad4d2fae161a34e3609f111d865a8e0b81e37d8bb3fbd6cb59`

The owner identifies the tested application as Revision 014. Neither screenshot displays a source commit, archive fingerprint, Windows PHPUnit result, race output or coverage report. The documented Linux test count must stay with its own environment. The earlier [installation failure](../install.txt) remains part of the development history. See [verification](../../verification.md) for the final evidence boundaries.
