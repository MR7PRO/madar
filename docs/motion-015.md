# MADAR 015 · Post-submission motion

The [015 specification](../specs/015-motion/spec.md) builds on academic commit `020524c65a20fd4d210c9159b65edb8937459b55`. Keep its report and ZIP as the academic record. This separate source package uses the same installer.

## Design and review

- **M1.** Screen-only CSS uses 150 ms controls, 220 ms panels, 330 ms entrances, 45 ms steps capped at 180 ms and a 520 ms plot reveal. The card frames and headings enter around fixed amounts. Only the plot SVG is clipped. The focus targets, ledger, receipt and error alerts stay still.
- **M2.** Native dialog and sidebar events remain in place. The theme transition starts on explicit choice. Independent review caught a chart replay on blur. Removing the hover override stopped it. Escape, drawer focus, native search and the 320 px last point passed on recheck.
- **M3.** A polite status accompanies the existing disabled-button lock. Native validation prevents premature feedback. The initial literal failed catalog validation. One reviewed English key now supplies the localized message through Blade. The catalog passed with 179 entries and 175 scanned literals. The missing-placeholder negative control still fails as intended.
- **M4.** Reduced motion and printing suppress decorative animation. The original browser scenario passed on 014. The extended 015 scenario retains all original assertions. A separate Chromium check covered both directions at 320, 390, 768, 1024 and 1440 px, search, drawer controls, persisted dark mode, invalid login and valid localized submissions. No console errors or horizontal overflow were observed. All 204 tooltip border checks fit at phone widths.

## Reproduction

Use a disposable checkout with locked Composer dependencies and Chromium installed. Run the following commands from the root.

```sh
python3 scripts/quality.py
python3 scripts/browser_smoke.py
php .agents/skills/madar-miratalign/scripts/catalog.php
php scripts/challenge.php
```

The [scope record](../specs/015-motion/scope.json) identifies the permitted paths. The original verifier rejected the protected delta before independent review. The reviewed external reference preserves the original guard, seals the new SPEC and changes only the approved frontend and smoke files. The workflow, Composer files, PHP business code, agents and skills remain byte-identical to 014.

See the accompanying release verification for the exact artifact hash, executed jobs and extraction results. Browser print emulation cannot confirm paper output. Native Windows and screen readers were outside this run.
