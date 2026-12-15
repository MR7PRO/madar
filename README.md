# Madar • Workspace subscriptions

**Reviewed release · 014** — [Results and open items](docs/closeout.md) · [Traceability](docs/traceability.md) · [Verification](docs/verification.md) · [Engineering journal](report.pdf). The original 32 cases remain in the 44-test suite. Use a fresh extraction. The demo is for a local, single-desk environment.

**Web Development 3 · Final project · Ayham Ayman Ismail Al-Hour · 120221684**

Madar is a bilingual Arabic and English front desk for one coworking space. It answers two questions before anyone records cash. How much does the member owe, and which date will this payment change?

## Run a local demonstration

Extract the full ZIP into a **new writable folder**. Open a terminal beside `artisan`. Use PHP 8.2 or 8.4 with PDO SQLite, Composer 2 and the extensions in [installation](docs/installation.md). The first install needs package access or a populated Composer cache. The UI ships with local assets. No npm, MySQL, API token or Git checkout is needed.

```sh
php start.php
```

On Windows you can also open `START-MADAR.cmd`. It delegates to that same PHP entry point. The command checks writes before downloading dependencies, prepares the local SQLite demo and starts the loopback server. Use the URL printed in the terminal, normally [127.0.0.1:8000](http://127.0.0.1:8000). Stop with Ctrl+C.

|Local demo only|Value|
|---|---|
|Email|`admin@madar.test`|
|Password|`Madar!684`|
|Starting data|42 synthetic member profiles, 41 subscriptions, 37 receipts|
|Plans in display order|7 days / ILS 55, 30 days / ILS 180, 90 days / ILS 450|

Do not publish this seed account or put real financial records in the demonstration.

## Choose a reading path

- **Operator.** Choose English or Arabic at sign-in. The moon switches the current browser to night mode. From the dashboard, choose a queue and select a name. Press Ctrl K or / to search members or receipts. Escape closes the dialog.
- **Reviewer.** Start with [the same transaction in four documents](docs/journey.md), then [the course mapping](docs/course.md). The [task ledger](plans/tasks.md) records the evidence behind each step.
- **Maintainer.** Use the [agent lab](docs/agent-lab.md) to choose a procedure and challenge its result. The [experience notes](docs/experience.md) explain what may change when translating a receipt.

## Reproduce the decision that changed the project

1. Use the blue header action to add a member with a unique ten-digit phone starting with 059 or 056. Select the middle, 30-day plan.
2. Pay 120 of the 180 due. Follow the member link on the receipt. Only 60 remains and the screen cannot renew.
3. Pay 60. The summary says the balance is zero. The end date is unchanged. Follow the blue link to review 180. You can still leave without recording a new payment.
4. Choose a method and confirm. Compare the two receipt IDs. Reopen the previous receipt. Its payment history remains intact and its live offer has disappeared.
5. Pause for seven days and resume immediately. The original end date returns. An actual day spent on pause would have preserved one extra day.

## Test and review

```sh
php start.php --test
php scripts/challenge.php
```

The first command installs the full test dependencies, executes PHPUnit and runs six two-process contention cases without preparing a demo. The second runs fault controls on throwaway databases and change lists. For an already prepared development copy use `php vendor/bin/phpunit`. The optional browser replay is described in [verification](docs/verification.md).

|Start here|What it answers|
|---|---|
|[Engineering report](report.pdf)|How the design evolved, what failed and what was measured|
|[Specification](docs/spec.md) · [Decision log](docs/project-memory.md)|Which rules came from the brief, which were chosen and why|
|[Architecture](docs/architecture.md) · [Route and test map](docs/features.md)|Where a write happens and what can prove it|
|[Plan](plans/implementation.md) · [Task ledger](plans/tasks.md)|What changed between the first delivery and the revision|
|[Project procedures](AGENTS.md) · [Source evaluation](docs/research.md)|How Codex work was bounded and checked|
|[Review](docs/review.md) · [Incident notes](docs/gotchas.md) · [Local milestones](docs/git-history.md)|Which evidence supports the final state|

The project records a staff-confirmed payment. It makes no bank withdrawal. The review screen is deliberately read-only.
