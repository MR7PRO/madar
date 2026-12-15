# Local development milestones

This is an export from the local Codex workspace. It records real commits in chronological order up to the evidence revision. The source package excludes Git internals. The two focused patch files below let a reviewer inspect the relevant changes without access to the repository. The earlier report is superseded by the PDF at the root.

|Commit|Change|
|---|---|
|f18f5ac|chore: initialize Laravel 12 with a PHP 8.2 compatible dependency lock|
|1f5d62e|docs: specify payment boundaries, SDD tickets and project review roles|
|166eacf|feat: model workspace and define debt and rollback acceptance tests|
|b98e93b|feat: collect and renew atomically, preserve prepaid days through freezes and expose authenticated web routes|
|d31cd0b|feat: design responsive RTL desk, local charts, subscription history and printable receipts|
|b0b223d|test: cover real browser journey and preserve receipt snapshots after profile edits|
|927a32f|qa: add isolated concurrent writer and archive checks and format implementation|
|e937d3a|docs: link acceptance criteria, review decisions and repeatable verification|
|3fa5f0e|release: include Arabic development report and local milestone history|
|a13888d|spec: separate settlement follow-up from payment and define local install failure cases|
|6a3e56a|test: pin read-only renewal review and stale offer behavior before implementation|
|f36ac95|feat: give the desk a read-only renewal review from a cleared receipt|
|e4a2f42|build: isolate first-run checks and remove six unnecessary locked dependencies|
|0c32c61|qa: replace generic roles with project decision checks and 96 calendar scenarios|
|202d060|test: measure actual member history response for one and eight receipts|
|3baeee8|perf: reuse the known member on single-owner payment history rows|
|633a66e|evidence: retain focused diffs, observed query counts, route list and negative controls|
|6b1bccc|docs: publish English decision records, evidence, installation and review procedures|
|8b7ab26|release: include English engineering journal and set Windows launcher line endings|
|fcc9c46|qa: record the two clean extractions and close the release check|
|eb9e5ef|spec: define bilingual desk, follow-up queue and receipt identity boundaries|
|ff7f0c1|test: isolate the missing locale transition, queue and immutable receipt|
|b1db45f|test: resolve DeskTest filename collision and keep the original six cases|
|794469b|feat: add bilingual desk, persistent light and dark modes, follow-up preview and keyboard finder|
|cbaa16c|review: pair six Madar procedures with cross-checks, role contracts and a missing-price control|

## Code evidence

- [Eligibility and review routing](evidence/offer-fix.diff) is the focused delta from 6a3e56a to f36ac95 for the controller, payment model and router. The other files in the same feature are listed in [handoff.paths](evidence/handoff.paths).
- [History query fix](evidence/profile-fix.diff) is the two-template delta between 202d060 and 3baeee8 after the test reproduced linear growth.
- [Dependency delta](evidence/dependency-delta.txt) lists the six removals from the original lock operation. Composer reported zero changes to retained package versions.

- The presentation pass moved from specification eb9e5ef to failing tests at b1db45f and implementation 794469b. The intermediate test commit had a name collision. Reproduce the red examples from the corrected test revision.
- [Presentation delta](evidence/desk.paths) lists the net source paths between fcc9c46 and 794469b. It excludes planning and packaging. [Service diff](evidence/translation.diff) shows the entire change to the billing service in that interval.

All recorded local milestones are from 15 December 2026. The order describes a sequence of decisions and verification passes.

## Revision 014

[Local implementation subjects](evidence/hardening/history.txt) and [the corresponding delta](evidence/hardening/delta.txt) start after 7d443a4. The independent comparison target is the [original file inventory](evidence/hardening/baseline.json). Packaging and evidence commits follow the implementation measurement. The ZIP omits the .git directory.
