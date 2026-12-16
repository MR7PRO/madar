# MADAR · Unified release record

[Academic matrix](traceability.md) · [Journal](../report.pdf) · [Decisions](project-memory.md) · [Before](baseline-016.md) · [Tasks](../plans/tasks.md) · [Case study](portfolio/case-study.md) · [Earlier reviews](review.md)

Engineering run on 16 December 2026. One tree serves both readers. The owner authorized the successor, public exposure of name and university ID, and MIT for original work. No university upload, grade, third-party endorsement or live deployment is claimed. Keep the separate 014 and 015 packages intact.

|Acceptance|Outcome and counterexample|Status|
|---|---|---|
|[AC-016](../specs/016-orbit/spec.md) · operator feedback|The artwork, light, navigation rail and icons respond while actual values and control edges stay fixed. Search at x+2 opens. Two settlement posts and one renewal survived a repeated click. Print removes the live offer. [Original replay](evidence/unified/smoke.txt)|Verified|
|[AC-017](../specs/017-access/spec.md) · accessible motion|System reduction overrides Full. Reduced survives navigation. Both directions fit at 320, 390, 768, 1024 and 1440. The chart kept focus through resize. [New cases](evidence/unified/interaction.txt) · [Measurements](evidence/unified/performance.md) · [015 data](evidence/unified/before.json) · [Current data](evidence/unified/after.json)|Verified in Chromium|
|[AC-018](../specs/018-portfolio/spec.md) · evidence|A01–A11 and [19 course links](course.md), English and Arabic guides, 11 stills, [GIF](portfolio/previews/tour.gif), [MP4](portfolio/previews/walkthrough.mp4) and [social card](portfolio/social.png). The 54-page PDF has eight current pages and 46 older pages visually matched at 72 dpi. The film samples real screens with pauses for reading. It is not a timing measurement.|Verified locally|
|[AC-019](../specs/019-release/spec.md) · acceptance|[8.2.32](evidence/unified/linux-82.txt) and [8.4.28](evidence/unified/linux-84.txt) from fresh Linux clones. [Independent decision](evidence/unified/scope.md). Packaging, extraction, hosted result, publication and download comparison belong to the external record.|Partially Verified|

## What moves and why

CSS in [desk.css](../public/assets/desk.css) sets the spring, press scale, direction, glow and the original 150/220/330/520 ms hierarchy. Stagger stops at 180 ms. The 610 ms orbit settles once. The [interaction code](../public/assets/app.js) schedules at most one pointer frame for the active illustrated surface. A new press cancels its predecessor. Exit, cancellation, print and hidden document states stop decoration. A one-shot observer adds a line below a heading. Entries remain visible without it.

The rail reads a same-origin previous path and moves its background. A local radial wash starts at the actual theme control. Full-document snapshots were rejected because the same shell serves login, printing, session redirects and POST confirmations. No link or POST waits for paint. The dialog keeps two real search destinations. Arrows move focus, Enter submits the focused action, Escape returns immediately. No invented results. Form errors and server confirmations remain distinct. Device motion reduction takes priority even over a saved Full choice. The prepaint script reads only local preferences. A blocked store, absent animation API and missing observer were exercised. Desktop login and dashboard content also worked with JavaScript disabled. The enhanced drawer and dialog require JavaScript.

The checks addressed [WCAG 2.2](https://www.w3.org/TR/WCAG22/) keyboard, focus visibility, motion from interactions and target-size considerations. They do not certify conformance. Chart hit geometry remains intentionally unchanged. Physical printers, native phones, screen readers, Firefox, WebKit and current Windows are unverified. The earlier XAMPP launch did not establish a Windows test run. No Lighthouse score or field latency is inferred.

## Independent checks

|Assignment|Procedure, finding and response|
|---|---|
|madar_miftahdesk · high|madar-miratalign and madar-bidayascope. The earlier whole-button scale lost a click 2 px inside search. Icon-only motion held the width at 340 px and both 2 and 20 px opened. Reserving preference space corrected a 0.033121 desktop shift. The accessible description now follows device reduction off, on, off. [Recheck](evidence/unified/performance.md)|
|madar_sanadwatch · no new defect|madar-qisttrace and madar-waslshift on the isolated 015 base. Receipt 2 cleared 120 + 60 without a new cycle. Two previews changed nothing. Receipt 3 extended January 14 to February 13 with another 180. Replay and stale requests failed. The retained service and restored replay agree.|
|madar_falakclock · no new defect|madar-orbitproof and madar-qisttrace on the isolated base. Three used pause days moved January 14 and February 13 to January 17 and February 16, 2027. Three receipts still totalled 36,000 agorot. Seven UTC comparisons supplemented the local date cases. The same tests passed on the successor.|
|madar_rasmguard · blocking until reviewed|madar-miqsat paired with interface review. Original guard rejected 32 protected differences. An independent external reference pinned 218 files after comparison of all 44 discovered methods and protected content. The original guard then passed. [Scope decision](evidence/unified/scope.md)|

The saved procedures and earlier [evaluation](skills-evaluation.md) are unchanged. Their path and translation checks alone cannot detect a shrinking control, stale accessible description, or unmatched uploaded archive. The new interaction suite, measured lab and external release check cover those gaps. Reviewers shared a machine, not the implementation role.

## Reproduce

Use a clean checkout, the [local setup](installation.md), Composer with development dependencies, PHP ZipArchive, Python 3 and Playwright with Chromium. Use the demo only on loopback.

```sh
composer install --prefer-dist --no-interaction
python -B scripts/quality.py
python -B scripts/browser_smoke.py
python -B scripts/interaction.py
python scripts/package.py ../120221684.zip
php scripts/check-archive.php ../120221684.zip
```

Clean clones at local 65cdde4 passed Composer strict validation, locked audit, 80 syntax checks, all nine negative scope controls, 44 tests and 457 assertions per PHP version, six synchronized worker pairs, 14 procedure controls and 184 translations with zero failures. The independent synthetic totals were 922000 billed, 787500 received and 134500 due in agorot. The following changes bind narrative evidence only. [Access and transaction model](assurance.md) and [security reporting](../SECURITY.md) still apply. Laravel 12 is in its [security support period](https://laravel.com/docs/12.x/releases#support-policy) through February 24, 2027. Advisory results are time-bound.

## Public boundary and recovery

The owner confirmed publication is permitted by the course. The ZIP name and report expose 120221684. Original code and authored documentation use [MIT](../LICENSE). IBM Plex uses the [OFL](../public/assets/fonts/LICENSE.txt), Lucide retains [its notices](../public/assets/icons/LICENSE.txt), and the studio and mark were created for this project. Lock metadata lists 72 MIT, 31 BSD-3-Clause, two with alternative BSD/GPL terms and one Apache-2.0. Third-party packages are installed locally and excluded from the archive. Course concepts are referenced without redistributing the lecture collection.

Checks covered tracked and hidden paths, text patterns, report metadata and extracted text, synthetic fixtures, setup, screenshots, film and CI excerpts. The historical remote review found three branches, twelve distinct commits, no tags or releases. The diagnostic branch stays historical. The local text sweep covered four report versions and found no matching private-key, embedded credential or token signatures. Public dependency attribution, runner paths, synthetic skill scenarios and deliberately public local demo credentials were classified separately. No personal customer data was needed. Pattern checks cannot prove absence of every secret. Do not expose this shared-role demo as a service.

The workspace rollback left 015 intact. The successor was restored from recorded changes and checked again. Recovery commits are local identifiers. Compare the Git tree and external record when the hosted commit has different ancestry. The ZIP uses fixed metadata, stored entries and Git attributes, including CMD line endings. Existing paths are never overwritten. The final digest and remote observations stay outside this tree to avoid a circular checksum.
