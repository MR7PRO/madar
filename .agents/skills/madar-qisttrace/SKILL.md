---
name: madar-qisttrace
description: Combine independent installment arithmetic, historical payer identity and rollback review. Use for a cash discrepancy, receipt correction or change to an account projection. Skip translations with no monetary or payer identity concern. Distinguish the snapshots stored at payment from current labels.
---


## Safeguards and input
Use a closed demo database, never a production file or an active WAL database. Read `docs/architecture.md`. No patch, migration, export of names or balance correction is authorized by this procedure.

## Run the independent calculation
```sh
php .agents/skills/madar-qisttrace/scripts/reconcile.php database/database.sqlite
```

The script opens an existing database and enables SQLite query-only mode. Interpret results in agorot. First aggregate the fee once per cycle and receipts once per payment. Joining before summing the fees multiplies a price by the number of partial payments.

1. Compare charges minus collections with each stored balance.
2. Inspect invalid ranges, overlapping cycles and a latest end different from the subscription. A gap after expiry is legitimate.
3. Rebuild the running balance per cycle. Require one full-price renewal for a later cycle. A partially paid first cycle is legitimate.
4. Run `php scripts/challenge.php` to exercise the detector against deliberate inconsistencies in disposable copies.

For any exception, identify subscription ID, invariant and a focused test. Return totals, violations and remaining uncertainty. A perfectly balanced data set cannot prove cash changed hands outside this system.

## Cross-check and handoff

Use two independent units of observation. For a 180 plan with settlements of 120 and 60, the first period must have two receipts totalling 18000 agorot. A new 180 invoice belongs to a second period. Never accept a period fee repeated twice by a join. Run BillingTest for failed inserts and DisplayTest for the distinction between a translated label and an unchanged payer.

If aggregate totals are correct but a payer changed, isolate the snapshot column and inspect payments/show.blade.php. The SQL detector cannot establish the historic spelling of a name. Pass a stale link to madar-waslshift with the observed payment ID and account version. Do not hand off the name itself.

Use the third example in [the evaluation set](evals/evals.json) to check whether the answer separates the two failure modes. Record observed evidence and one limit.

## Evidence boundary

Report the command or observation, the measured state and anything left untested. Skip translations with no monetary or payer identity concern. Distinguish the snapshots stored at payment from current labels.
