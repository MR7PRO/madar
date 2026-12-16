# MADAR 014 · The last chart point at 320 px

**U6 · R19 · R20 · R22** · [Requirement](../../../specs/014-hardening/spec.md) · [Task ledger](../../../plans/tasks.md) · [Verification](../../verification.md)

## Reproduction and decision

At the original [20dd4f8 checkout](https://github.com/MR7PRO/madar-revision-014/commit/20dd4f8268ee5363ed2e868e4d389f2030067c6d), a seven-day chart rendered correctly at rest. The [diagnostic replay](https://github.com/MR7PRO/madar-revision-014/actions/runs/49650069437/job/152920127230) recorded the last point receiving focus, followed by the narrow-screen event and focus moving to the menu toggle. Chromium then reported generated content as `none` and width as `auto`. The assertion failed at the original line 43.

The breakpoint callback closed the drawer unconditionally. On a narrow screen, closing even an already closed drawer used to focus the toggle. Whether the callback ran before or after the test focused the point determined the outcome. The same handler could also remove a keyboard user's existing chart focus.

The [application change](../../../public/assets/app.js) checks whether the drawer was open or had focus before updating its state. Only those cases require a focus return to the toggle on mobile. The [regression](../../../scripts/browser_smoke.py) starts with the point focused at 1440 px, resizes to 320 × 844 and checks focus once the sidebar becomes inert. It then runs the existing mobile focus and tooltip assertions. On the original JavaScript the new test failed with `chart focus lost on resize`. No sleep, retry, tolerance or CSS change was introduced.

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
