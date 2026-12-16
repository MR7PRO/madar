# Independent review | madar_miftahdesk

> **Release note · 014.** This historical review predates the [native Windows launch](windows-014.md) and the [GitHub Actions run](actions-014.txt). The owner confirmed startup. The original browser failure was resolved in the [focus review](tooltip-014.md). See [current results](../../verification.md).

**Decision.** The original submission passed the Linux installation, archive and core desk checks. Two presentation issues remain in the baseline. The last chart tooltip crosses the phone viewport. The browser can prevent an Arabic form from showing its helpful phone-format message. Neither observation indicates a second payment.

**Scope.** This review used the repository's madar_miftahdesk role, madar-bidayascope for I1–I5 and madar-miratalign for U1–U6, AC09 and the H6 print boundary. I read AGENTS.md, the constitution, product and 011/013 specs, evidence map, agent lab and installation record. The sole review output is this record. No source or operator data was changed. Browser fixtures, clean installs and controls used temporary directories. The preinstalled test copy had no cached configuration, external database or application overrides were cleared, and PHPUnit used SQLite in memory. The Playwright runner used a private temporary SQLite file on loopback.

## Package and readiness

- The original 120221684.zip had SHA-256 `ea0f7bde5fe6350d252a49d99db383487068ac8d6cb95cb9407be19245e6e5a8`. Python ZipFile.testzip found no CRC error. Every archived file matched the disposable review copy byte for byte after testing.
- Both PHP versions returned 0 from `php scripts/check-archive.php ../../handoff/120221684.zip`. There were 286 paths, six skills, four role profiles and one report.pdf. No prohibited dependency directory or runtime file was reported. This verifies the checker's inventory and PDF signature only.
- Linux 6.18.64 x86_64 with Composer 2.11.4, cached dependencies and network disabled for Composer. Relative to the lab workspace base, PHP 8.4.28 used `runtime/usr/bin/php8.4` with `php.ini`, and PHP 8.2.32 used `r82/usr/bin/php8.2` with `r82/php.ini`. Each install came from a fresh extraction in a writable path containing spaces.
- I1–I2 controls used independent extractions. A nonwritable vendor/composer returned 13 on both runtimes before any framework command. Direct setup without an autoloader returned 14 on both. Neither produced an environment file or database. A separate 8.4 run without the ini returned 12 for missing extensions. Each failed invocation stopped at its own prerequisite. These controls distinguish a local write denial from an independent packaging failure.
- I3–I5 comparisons produced the same observations on both runtimes. Check, prepare, repeat prepare, full test and a final prepare each exited 0. The first install used --no-dev. The full test added PHPUnit, and the final prepare retained it. A second extraction went straight from check to full test, both exit 0. Each of the four full runs passed 32 tests with 387 assertions and the two-worker race accepted one transaction, rejected one stale request and added one receipt.
- Each prepared copy held 42 members, 41 contracts and 37 receipts. Fees, payments and debt remained 922000, 787500 and 134500 agorot. The application key stayed identical across repeated runs within each extraction. The comparison never emitted the key. A separate fresh 8.4 default launch served /login with HTTP 200 and Arabic RTL. I deliberately stopped that foreground server with SIGTERM after the response, producing exit -15.
- During this earlier review, evaluation 3 relied on CMD feedback from a preceding package. The subsequent [Windows record](windows-014.md) confirms the 014 launch. A cold dependency download and the original permission issue remain outside that evidence. On that device, verify the digest, extract into an empty user-owned path with spaces, identify CLI PHP and Composer, run the check and only after success launch START-MADAR.cmd. Preserve the original folder if the check fails.

## Bilingual and accessible operation

- U1–U6. The catalog returned 176 entries, 172 literals and zero failures, exit 0. The negative-control suite exited 0 and detected a missing `:fee` token in a temporary dictionary with inner exit 1. For display evaluation 3, a missing fee blocks confirmation. Restore the placeholder, then compare the rendered amount with the review input before confirming. DisplayTest passed five tests and 48 assertions, including rejected locale, bounded queues, unchanged receipt identity and localized server rejections.
- Chromium 158.0.8127.0 via Playwright, PHP 8.4.28. The supplied browser replay exited 0. It covered login, search, queues, payment, review, confirmation, stale link, freeze, resume, logout and print simulation. Viewports included 1440 × 960 and widths 320, 390, 768 and 1024 at 844 px height. The stock scenario found one member and three receipt rows after renewal.
- Additional keyboard and pointer replay at 320 × 844 used a synthetic uninterrupted 100-character name. The profile heading, receipt payer and renewal summary wrapped within the viewport. Manual review of the dark English panel showed both dates and both actions fully visible. At /payments/{payment}/renewal, switching Arabic RTL to English LTR, choosing dark and reloading preserved displayed and submitted 180 ILS, version 3, purpose renew and both dates. A 120 ILS partial payment followed by a 60 ILS settlement remained exactly two receipt rows when leaving the review without confirmation. Navigation and both directory searches issued GET requests. The only observed POST after settlement was /language.
- Ctrl+K and slash opened quick search. Escape returned focus to the search button. Opening the phone menu focused the sidebar while the page shell was inert. Escape restored focus to the toggle. Searches reached /members and /payments. The active offer remained available on screen. In emulated print, the dark English receipt background computed to white and the handoff, actions, header and sidebar were hidden. No physical printer, real touch device or screen reader was tested.

## Reproduced gaps and narrow fixes

1. **U6, focused chart point.** On /, focus the last .dot at 320 or 390 px with each of 7, 14 and 30 days selected. The tooltip's right edge reached about 323 or 391 px respectively in both languages. English document width grew to 323 or 391 px. Arabic document width alone masked the issue. The usual unloaded-focus width test passes. The centered pseudo-element at public/assets/app.css line 549 needs edge alignment. In a temporary live stylesheet, `.chart .dot:nth-last-of-type(-n+4)::after {left:auto;right:-4px;transform:none}` kept the measured right edges inside all twelve combinations on seeded data. The rule was never saved into the source. Add a focused-edge regression and include larger values before generalizing the fix.
2. **U6, phone error.** At /members/create, enter a valid name and 123 for the phone, then submit using an English-configured Chromium browser. Both page locales produced the native generic English format warning. The pattern at resources/views/members/form.blade.php lines 18–19 blocked the request before the localized Laravel error could be shown. The HTTP test passes independently. Add a visible local-language format instruction associated with the field via aria-describedby, and align invalid-field feedback with the selected language. Keep the server check. Exercise the browser's actual invalid submission in both locales and verify that valid input clears the warning.

## Reproduction

Run each branch on a distinct disposable extraction, preserving the original package. Use the same PHP executable and ini for the launcher and Composer, and stop a branch on an unexpected failure. The archive command below assumes the review workspace layout.

```sh
sha256sum ../../handoff/120221684.zip
php --ini
php -v
composer --version
php scripts/check-archive.php ../../handoff/120221684.zip

# Runtime first, comparing demo counts and key equality between invocations
php start.php --check && php start.php --prepare && php start.php --prepare
php start.php --test && php start.php --prepare

# Direct full mode, fresh extraction
php start.php --check && php start.php --test

# Independent negative controls, one per extraction
php -n start.php --check
mkdir -p vendor/composer && chmod 0555 vendor/composer && php start.php --check
php start.php --setup

# Fresh 8.4 foreground launch with the default loopback port available
php start.php

# Full test copy, isolated configuration, Playwright and Chromium available
php .agents/skills/madar-miratalign/scripts/catalog.php
php scripts/challenge.php
php artisan test --filter=DisplayTest
python scripts/browser_smoke.py
```

For the extra browser checks, repeat the supplied setup with a new temporary database. Replace the short member name with 100 consecutive W characters, stop before accepting the renewal and record requests without query strings. For the chart, measure the focused tooltip's right edge as well as document width. For the phone error, inspect the input's validationMessage and whether a form submission reaches the server. These supplemental checks ran in memory and are not part of the shipped smoke script.
