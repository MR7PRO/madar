---
name: madar-bidayascope
description: Combine earliest-failure diagnosis, dependency mode comparison and artifact integrity. Use for an extracted desk that fails before Artisan or behaves differently on a second launch. Skip unrelated UI, licenses and content questions. Separate the previous Windows confirmation from a current-platform test.
---


## First evidence
Find the earliest failing command. Record the CLI executable, loaded ini, PHP version and exit status. A downstream Artisan failure alone does not identify the cause. Do not request a full .env, credentials or a private path listing.

## Branch on evidence
Run `php start.php --check` from the extracted project on a disposable local copy. It probes ZIP creation and removal and checks CLI prerequisites. It does not download dependencies. See `docs/installation.md` for recovery and `docs/evidence/install.txt` for the controlled reproduction.

- Exit 12 means missing extensions. Check the active CLI ini.
- Exit 13 means a write failed. Preserve the original. Re-extract the ZIP into a new user-owned folder.
- Exit 14 means incomplete dependency installation. Resume from the installer after resolving the first failure.
- For network, TLS or cache errors, preserve the first Composer message and run `composer diagnose`. Do not switch off verification, disable protection or elevate privileges just to make the symptom disappear.

Recheck with `php start.php --prepare`. Only after success attempt the full test mode. Return test platform, failed stage, evidence, next permitted action and the difference between identified symptom and unconfirmed cause.

## Cross-check and handoff

Treat a report of successful CMD launch as evidence for that delivered revision only. Reproduce the next ZIP in a new writable folder with spaces. Record the operating system and PHP minor before running the archive check. Compare a runtime-only setup followed by full tests with a direct full test setup. The extra development packages should not add demo records.

Use php scripts/check-archive.php on the named ZIP. The single report must be report.pdf. A correct archive with a failed write probe is a local readiness problem. A runnable copy missing a role is an incomplete handoff. Return those verdicts separately, plus a planned check on the original device.

Use the third example in [the evaluation set](evals/evals.json) to check whether the answer separates the two failure modes. Record observed evidence and one limit.

## Evidence boundary

Report the command or observation, the measured state and anything left untested. Skip unrelated UI, licenses and content questions. Separate the previous Windows confirmation from a current-platform test.
