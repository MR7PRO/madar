# Calendar design cases

A 30-day period starting 2026-12-15 ends at the beginning of 2027-01-14. A second prepaid period ends on 2027-02-13. Pausing for ten days and resuming after three moves the join to January 17 and the final end to February 16.

Start dates 2024-02-27, 2026-03-26, 2026-10-22 and 2026-12-30 exercise leap, seasonal and year edges. Durations 1, 10, 90 contribute respectively two, three and three distinct return points (immediate, halfway rounded down, scheduled). Four starts × three plans × eight combinations = 96. The test uses a UTC calendar to compute reference dates from the original literal input. It does not reuse the service's date helper.
