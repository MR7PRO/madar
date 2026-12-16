# Independent U6 recheck | madar_miftahdesk

> **Release note · 014.** This historical review predates the [native Windows launch](windows-014.md) and the [GitHub Actions run](actions-014.txt). The owner confirmed startup. The original browser failure was resolved in the [focus review](tooltip-014.md). See [current results](../../verification.md).

**Decision.** Both reported phone-width defects were fixed in the reviewed tree. The review used madar-miratalign on Linux, PHP 8.4.28 and Chromium 158.0.8127.0 with keyboard and pointer input. The test copy had no cached config. Browser data was temporary and PHPUnit used in-memory SQLite. No source edits.

- **Chart at /.** The old last tooltip crossed 320 and 390 px by about 3 and 1 px respectively. After the fix, all 204 focus checks stayed within both viewport edges across Arabic RTL and English LTR, widths 320 and 390, height 844, ranges 7, 14 and 30 days. Tab reached the final dot in every combination. Visual inspection of both 30-day charts confirmed visible last values.
- **Phone at /members/create.** Previously a generic English message blocked localized server feedback. After reload at both widths and in both locales, submitting a valid name with either 123 or a blank phone focused the phone field, matched the visible localized instruction linked by aria-describedby and sent no member request. A valid replacement cleared the warning each time.
- **Regression.** The full browser script exited 0, including a repeated confirmation click yielding one renewal and exactly three payment POST requests across the complete scenario. In a separate 320 px replay, a 100-character name wrapped. Changing Arabic to English, enabling dark and reloading /payments/{payment}/renewal preserved the 180 ILS amount, version 3 and dates. Leaving without confirmation meant one member and two receipts in the two quick-search targets, with no further payment POST. Escape restored search focus. With a live offer, print simulation showed a white receipt and hid the offer and actions.

Commands run from the recheck copy included the following.

```sh
php .agents/skills/madar-miratalign/scripts/catalog.php
php scripts/challenge.php
php artisan test --filter=DisplayTest --display-warnings
vendor/bin/phpunit --filter=DisplayTest --display-warnings
python scripts/browser_smoke.py
```

Catalog 178 entries, 174 literals, zero failures. Challenge passed, including detection of the missing fee placeholder. Artisan exited 0 with five missing .env warnings in this unprepared copy. Direct PHPUnit reported 5 tests and 48 assertions passing without warnings. Supplemental checks used the smoke runner's temporary fixture with an in-memory callback focusing every chart point and submitting the invalid examples above. No physical print, screen reader, Windows launch or new ZIP was assessed. Four role profiles were present in the tree.
