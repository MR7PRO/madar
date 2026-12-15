---
name: madar-miqsat
description: Pair path containment with a semantic review and a before/after inventory of discovered tests. Use when a small feature might replace existing behavior or checks. Do not invoke for simple lookup or style questions. Require a reference independent of the candidate before calling a release diff safe.
---


## Establish the contract
Read one spec and its scope.json. Write an explicit list of touched paths *before* changing the application. A directory prefix must end in a slash. Keep the list in a reviewable file, independent of the change being measured. Do not edit the allowlist to silence a failed check.

## Inspect the delta
From the repository root, run the supplied example.

```sh
php .agents/skills/madar-miqsat/scripts/check.php specs/010-settlement-handoff/scope.json docs/evidence/handoff.paths
```

For a new slice use `git diff --name-only --no-renames BASE HEAD` plus untracked files before committing. Use a UTF-8 file with one path per line. Include deleted files. If Git is absent, label any supplied path list as historical. The included one represents only the receipt feature.

## Challenge the result
Run `php scripts/challenge.php`. An extra migration must fail even if the happy path passed. Inspect allowed files for unrelated behavior manually. An allowlist cannot see a surprise edit inside an allowed file.

Return one line per deviation with path, acceptance ID, reason to retain or revert, and a separate verdict for semantic review. Stop before making unrelated changes.

## Cross-check and handoff

Look for displaced evidence even if all paths pass. For 013 the new file initially occupied the existing DeskTest path. A passing count of 21 plus four failures did not account for the original 27 tests. Compare method names against the baseline, recover the old suite and give the new cases a distinct class. Require both DisplayTest and DeskTest in the detailed run.

For a localization change inspect MembershipService::reject and its callers. A wrapping translation call is consistent with U6. An altered amount comparison in this same file is a blocking change even when the path is allowed. Pair the path verdict with the two-language debt rejection in DisplayTest.

Use the third example in [the evaluation set](evals/evals.json) to check whether the answer separates the two failure modes. Record observed evidence and one limit.

## Evidence boundary

Report the command or observation, the measured state and anything left untested. Do not invoke for simple lookup or style questions. Require a reference independent of the candidate before calling a release diff safe.
