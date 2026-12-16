# MADAR 014 · The last chart point at 320 px

**U6 · R19 · R20 · R22** · [Requirement](../../../specs/014-hardening/spec.md) · [Task ledger](../../../plans/tasks.md) · [Verification](../../verification.md)

## Reproduction and decision

At the original [20dd4f8 checkout](https://github.com/MR7PRO/madar-revision-014/commit/20dd4f8268ee5363ed2e868e4d389f2030067c6d), a seven-day chart rendered correctly at rest. The [diagnostic replay](https://github.com/MR7PRO/madar-revision-014/actions/runs/49650069437/job/152920127230) recorded the last point receiving focus, followed by the narrow-screen event and focus moving to the menu toggle. Chromium then reported generated content as `none` and width as `auto`. The assertion failed at the original line 43.

The breakpoint callback closed the drawer unconditionally. On a narrow screen, closing even an already closed drawer used to focus the toggle. Whether the callback ran before or after the test focused the point determined the outcome. The same handler could also remove a keyboard user's existing chart focus.

The [application change](../../../public/assets/app.js) checks whether the drawer was open or had focus before updating its state. Only those cases require a focus return to the toggle on mobile. The [regression](../../../scripts/browser_smoke.py) starts with the point focused at 1440 px, resizes to 320 × 844 and checks focus once the sidebar becomes inert. It then runs the existing mobile focus and tooltip assertions. On the original JavaScript the new test failed with `chart focus lost on resize`. No sleep, retry, tolerance or CSS change was introduced.

## Confirmation on the patched lock

The earlier implementation-only [run](https://github.com/MR7PRO/madar-revision-014/actions/runs/49784311953) was blocked by the dependency audit. It did not reach the browser. The owner then approved six existing Symfony packages moving from 7.4.26 to [7.4.27](https://symfony.com/blog/symfony-7-4-27-released). This R22 exception supersedes the original plan only for those six package records in composer.lock. An external reviewer compared every package and produced a separate seal before acceptance. The original guard, path policy and workflow were retained.

- [Full workflow](https://github.com/MR7PRO/madar-revision-014/actions/runs/49784975559) on `5daf33a09822c83232d578645638143b8791147c` passed both PHP jobs and the complete browser script.
- [Version comparison](https://github.com/MR7PRO/madar-revision-014/actions/runs/49784990358) passed the full scenario and 32 desktop-to-phone transitions per browser. The implicit runner override and the bundled engine were tested separately. The diagnostic branch checked out the same source as the release workflow. Its temporary instrumentation is excluded from the submission.
- [Selected logs](tooltip-runs.txt) preserve the original failure and the subsequent audit, PHPUnit, browser and archive outcomes.

To repeat the original scenario, use an isolated checkout with the full locked dependencies, PHP 8.4, Python Playwright 1.66.0 and the installed Chromium build. Run the commands below from the project root on Linux. The second browser command selects the bundled engine. The first uses the runner setting when present.

```sh
python3 scripts/quality.py
python3 scripts/browser_smoke.py
env -u CHROME_BIN python3 scripts/browser_smoke.py
```

For the timing comparison, select seven days and switch from 1440 × 960 to 320 × 844. Focus the last point immediately, read content and horizontal bounds, wait for sidebar inertness and return to desktop until inertness clears. Repeat 32 times. The first eight cycles run directly, then the measurement probe varies the phase of the resize within a frame. These observations do not substitute for the deterministic pre-focused regression in the release.

## Independent reviews

The following notes describe the implementation review before final assembly. The starting seal remains in the original commit.

```text
Independent review · madar_rasmguard · R19, R20, R22
Reference tree 0db2fc913ee35d5f7dcd3631b76ab3445631fd40 · 265 prior file hashes verified.
Hosted diagnostic 49650069437 captured focus moving from the chart point to the menu toggle on Chrome 160. The generated content became none. The new assertion failed on the old handler, then the local 32-resize probe completed without a failure.
Retain public/assets/app.js. Restrict focus restoration to an open menu or focus inside the disappearing sidebar. State, inert handling, shortcuts and form behavior remain unchanged.
Retain scripts/browser_smoke.py. All 29 prior assertions and all original lines survive. The added assertion checks retained chart focus once the sidebar is inert. No artificial delay, retry or skipped check.
Retain the R19 requirement in spec.md and the focused plan.md. Complete the linked evidence at packaging.
Both path checks accepted exactly four paths. The original external guard rejected exactly these four changes. All 44 discovered PHPUnit methods and every tests/ byte are preserved. No PHP, CSS, workflow, schema, dependency or guard changes.
Authorized reference outside the candidate · 194 entries with 190 unchanged · SHA-256 a9a72b921e26ca2bdda057219a5ab14810fc2cd970f7b7d605b862edd5744ad8
The original guard accepted a disposable clone with these four files and this external reference. This approval covers the reviewed scope. Hosted acceptance and final documentation still need their own evidence.
Independent review | madar_miftahdesk | 014 R19, U6, R22

Retain the focused change. The original drawer stole focus from the chart. The revised drawer restores focus only after closing an open drawer or hiding a sidebar that contains focus. The original tooltip and scroll checks remain.

Local Linux, PHP 8.4.28, Playwright 1.66.0, Chromium 158.0.8127.0. Disposable extraction matched the prior ZIP files. An isolated copy received the following candidate files verbatim. No operator data was used.

ad07dc23263503717bf71508b07bd17cb02150b54f47659261dc018ab1b6b1a3  public/assets/app.js
14421f2555bc3b554d86ed57f22134b51335b4daaa7bea72bb3a736502e8fc66  scripts/browser_smoke.py

Focused regression on /?range=7. Start at 1440 px, focus the final point, resize to 320 x 844, wait for #side[inert], inspect activeElement and ::after content. Repeat 16 times in Arabic RTL and 16 in English LTR.
Before    32/32 lost focus to #toggle, tooltip content none. Probe exit 1.
After      0/32 lost focus. The point kept focus and its date and amount. Probe exit 0.
Controls   In both locales, closing the drawer by Escape or clicking the shade restored focus to #toggle. Narrowing with a focused sidebar link did the same. In each case the sidebar became inert, the shell was interactive and aria-expanded was false.

Separate geometry check. Focus the first point and Tab through every remaining point. Inspect the ::after border quad using Chromium DOM.describeNode and DOM.getBoxModel. Test 7, 14 and 30 days at widths 320 and 390, height 844, in both directions. All 204 boxes fit both before and after. The final 7-day point at 320 occupied x=183.11 to 280.31. This check distinguishes missing focus from clipping. As a negative control, injecting 200 px left padding in a disposable page moved the left edge to -6.89 even though the legacy width estimate passed.

Candidate results
python scripts/browser_smoke.py   exit 0. Both languages, keyboard search, theme, print emulation, repeated confirmation, three payment posts and one renewal.
php .agents/skills/madar-miratalign/scripts/catalog.php   178 entries, 174 literals, 0 failures.
php scripts/challenge.php   exit 0 including missing :fee detection.
php vendor/bin/phpunit --filter=DisplayTest   5 tests, 48 assertions passed.

The local browser is distinct from the hosted Chromium 160 run. Physical printing, assistive technology and native Windows were outside this focused recheck.
```

### Owner-authorized patch review

```text
Independent review · madar_rasmguard · R20 and R22
Owner-authorized response to run 49784311953 · Local base 6c84e709608a9d99abf320659d33c507b923eda8.
The original scope and independent prior seal both rejected composer.lock. The signed-off path exception adds that file alone outside the candidate. No guard or workflow change.
Retain exactly these six locked patches from v7.4.26 to v7.4.27
symfony/error-handler, symfony/http-foundation, symfony/http-kernel, symfony/mailer, symfony/mime, symfony/routing
The 106-package inventory is unchanged. All other 100 package records, root lock fields, composer.json, application code and tests stayed identical. The new http-kernel metadata requires the patched foundation version and adds a serializer conflict. Mailer adds a development constraint for http-kernel. All six source and distribution references match.
Composer strict validation, cached clean install, all 44 original method names, the clean scope control and all nine mutation controls passed, including rejection of an unrelated dependency change. Hosted audit and runtime results are separate.
composer.lock SHA-256 046202f3e86ae3f6901b4adb4235fb33bfc3cfe1c132e564b17c7908207b2da0
Reviewed reference SHA-256 33af1d5eca82ab27b7be2c80054f4671e66ce55e9e45029b138049e8d5ec6bfb
The prior verifier accepted a disposable clone using this external reference. Only one of 194 entries changed.
```
