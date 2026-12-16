# U017 review after workspace recovery

The three historical defects were absent in this candidate. During three dashboard reloads and one login check, no non-input shift listed the sidebar footer or login panel as a source. The motion control description followed device reduction off, on and off again. A stored full preference produced zero active effects with device reduction enabled. The reduced preference survived reloading. Pressing 2 and 20 px inside the quick search control held its width at 340 px and opened the dialog. ArrowDown advanced from the search field. Escape restored the trigger. The 320 px drawer also restored keyboard focus.

Same recovered program and Playwright fixture, Linux, PHP 8.4.28 and Chromium 158.0.8127.0. Five alternating cold-cache contexts per profile on a loopback Arabic dashboard. Desktop used 1440 × 960 and mouse. Mobile used 390 × 844 with touch emulation. Median timings in milliseconds.

| Measure | 015 desktop | Candidate desktop | 015 mobile | Candidate mobile |
|---|---:|---:|---:|---:|
| First contentful paint | 292 | 260 | 248 | 232 |
| Load main-thread task duration | 209.819 | 231.890 | 194.823 | 223.482 |
| Interaction main-thread task duration | 190.000 | 196.237 | 165.616 | 178.741 |
| Theme click to second frame | 27.8 | 27.4 | 30.3 | 29.3 |
| Finder click to second frame | 96.9 | 25.9 | 36.3 | 27.7 |
| Per-run p95 of 40 frame gaps | 16.8 | 16.8 | 16.8 | 16.8 |
| Worst non-input shift window | 0.000713 | 0.000702 | 0 | 0 |

Main-thread work increased despite shorter local response proxies. Initial long tasks remained at a median of one. No interaction long tasks, browser or request errors, remote requests or horizontal overflow appeared. Requests stayed at 31 desktop and 30 mobile with two blocking resources each. CSS rose from 37,413 to 47,141 bytes and JavaScript from 3,718 to 9,240. The 56,381 combined bytes stay below 70 KiB. The three measured asset hashes still matched after testing.

These are local lab measurements only. Physical phones, field-user latency and screen readers were outside the run. The Windows launcher was read as text on Linux. Earlier CMD confirmation applies to an older delivery. Current Windows operation and XAMPP compatibility remain to be verified from an exact, independently extracted archive.
