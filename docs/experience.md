# The desk in use

[UI contract](../specs/013-desk/spec.md) · [Interface research](research.md) · [Browser replay](../scripts/browser_smoke.py)

## Starting from the operator's question

|What the operator knows|Shortest route|What should be visible|
|---|---|---|
|A name or a phone number|Ctrl K or /, then Members|The live profile and the actions allowed by its status.|
|A receipt number|Open the same dialog and select Payments|The matching receipt or matching phone records. Check the displayed ID before printing.|
|An amount is due|Choose Unpaid on the dashboard and open the person|Amount owed, current coverage and a settlement form.|
|A member is returning|Choose Paused|Scheduled return, followed by the profile's resume action.|
|A payment has just cleared the balance|Read the receipt summary and optionally open the review|The offer amount and dates, with an explicit way to leave.|

The dialog deliberately submits to the existing directories. Enter defaults to members. The payment button selects its own GET target. Escape closes the dialog without navigation. The top bar provides the same function on a touch screen. No background request is made on each keystroke.

## What the numbers mean

The large monthly figure runs from local month start through today. The chart uses a selectable window ending today. A 14-day chart on the fifteenth day of a month can omit collections from the first day. The two totals may differ even when every receipt is correct. A chart data point exposes its date and amount on hover or keyboard focus.

The ring partitions subscription status by time. The follow-up panel is an action list. A paused account with debt can occur in two lists. Ending soon means active with an exclusive end no later than seven days ahead. The ordered preview is capped at three. The full directory displays all matches and retains its normal sort order.

## Visual and language decisions

The [orbital mark](../public/assets/mark.png) combines a double arch, a blue orbit and an orange sun. The [studio poster](../public/assets/studio.png) repeats the arch and sun in a workspace by the sea. Both are locally bundled and generated for this project. The illustration carries no instructions, so cropping it on a phone cannot obscure an amount. IBM Plex Sans Arabic handles both writing systems. The bundled [font](../public/assets/fonts/LICENSE.txt) and [icon](../public/assets/icons/LICENSE.txt) licenses travel with the source.

The sidebar follows the document start edge. Search and profile links follow the reading direction. Numeric dates and phones stay left-to-right. Arabic and English are operator preferences, while stored names stay in their source language. Changing the theme is immediate. Changing language reloads the page and warns about typed form content. Cancel preserves the current inputs. Confirming the switch discards unsaved changes.

## What an independent reviewer should inspect

1. Try a very long name and a mixed-script email at phone width. Confirm the amount and submit action remain reachable.
2. Open the dialog using a keyboard, dismiss it, then use the touch button. Check both destinations.
3. Clear the debt. Print while the follow-up suggestion is visible. Compare the on-screen and print versions.
4. Change to English in the review, toggle night mode and read the dates aloud. Check that the separate action still names the exact amount.
5. Inspect the same receipt after a subsequent renewal. Historical dates and payer remain visible. The old offer is retired.

The automated replay checks selected widths, errors, navigation, form results, keyboard and print media. Visual inspection adds context. Neither establishes a formal accessibility conformance rating, physical printer compatibility or comprehensive usability testing.

## Focus and contrast sample · 014

Using the sRGB luminance ratio for [the desk tokens](../public/assets/desk.css), the sampled pairs were as follows.

|Pair|Foreground|Background|Ratio|
|---|---|---|---|
|Day text|#102349|#ffffff|15.46 to 1|
|Day secondary|#5c6b83|#ffffff|5.40 to 1|
|Night text|#f3f6ff|#122038|15.07 to 1|
|Night secondary|#afbfda|#122038|8.75 to 1|
|Day action|#ffffff|#244acc|7.18 to 1|
|Night action|#ffffff|#355be8|5.51 to 1|

Buttons and inputs have explicit focus styling. Empty list behavior and print output remain server-rendered. Local form feedback focuses the alert summary. A submitted form disables its action while navigation completes, with pageshow restoring the button on return. [Browser findings](evidence/hardening/miftahdesk-recheck.md) supplement this token sample. No complete WCAG, screen-reader or hardware test is claimed.
