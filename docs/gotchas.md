# Failure notebook

## G1 · A valid red test can still be weak evidence

The first two tests failed before MembershipService existed. A missing class proves that the harness reached the boundary, but it says nothing about a debt bug. After implementation the two cases passed with 12 assertions. More persuasive evidence came from reproducing existing behavior in G2 and G5.

## G2 · Receipt changed after an edit

**Reproduce.** Collect a partial payment, edit the member name and reopen that receipt. The initial template read the live member relation. The historical name changed with the profile.

**Resolution.** Persist printed identity alongside amount, end and remaining balance at collection. The test checks the original name is present and the revised one is absent. Current profile links still resolve by ID.

## G3 · A ZIP that would not write

**First symptom.** The owner's Composer output reported a denied temporary ZIP inside vendor/composer while fetching Pint. The next commands failed on missing autoload.php. Treating those errors as three independent Laravel problems would waste time.

**Control.** In an isolated Linux extraction, remove write access from the empty Composer staging directory. The cached original install exited 1 on copy. With the revised launcher the probe stopped earlier with code 13. A direct setup without an autoloader exited 14. The underlying Windows mechanism remains unknown. See [the controlled observations](evidence/install.txt).

## G4 · A receipt was a dead end

Following settlement, the original member link required the operator to rediscover the renewal form. Four new tests failed for missing offer markup or HTTP 404 before the feature was added. A direct review now gives the operator the option to stop, confirm or return. The suggested next action is excluded from print.

## G5 · A list passed its budget while the detail page regressed

The directory preloaded a plan, but that said nothing about payment rows inside one profile. The shared table traversed three relationships for every row. A comparison of one receipt and eight receipts returned 11 and 32 statements respectively. The route-bound owner was already known. Passing it into the profile partial reduced both counts to eight. The mixed lists retain eager loading. [Test output](evidence/profile-query.txt) and [actual patch](evidence/profile-fix.diff).

## G6 · The phone hid important columns

The first wide table put the amount and receipt beyond the first phone viewport. Small screens now display grouped rows and leave the relevant actions accessible. The workflow checks document width at 390 CSS pixels and the receipt link in Chromium. That does not cover every device or assistive technology.

## G7 · Four failures with the wrong denominator

The pre-change run contained 27 tests. Adding four should have produced 31. The first combined attempt instead reported 21 passes and four failures. The new class had taken the path of the six existing DeskTest cases. That run was unsuitable as evidence for a preserved baseline. The file was restored unchanged, the four examples were moved to DisplayTest and a focused run captured the actual [red state](evidence/display-red.txt). A later two-language rejection test brought the final suite to 32. Compare method names as well as totals after renames.

## G8 · A translated button could lose its price

A translator could keep a grammatical sentence while dropping the variable that shows how much the operator is confirming. The [catalog script](../.agents/skills/madar-miratalign/scripts/catalog.php) compares sorted placeholder lists so word order can change. A separate temporary copy with the fee removed must fail. Literal scanning cannot prove that a dynamic method or a stored name was handled correctly. That is why the HTTP test gives a payer a name that also appears in the translation dictionary.
