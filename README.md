[![MADAR · مدار — bilingual coworking desk](docs/portfolio/banner.png)](docs/portfolio/case-study.md)

# MADAR · A coworking desk that keeps the balance and the calendar separate

[![Madar release checks](https://github.com/MR7PRO/madar/actions/workflows/madar.yml/badge.svg?branch=main)](https://github.com/MR7PRO/madar/actions/workflows/madar.yml)
[![Laravel 12](https://img.shields.io/badge/Laravel-12-C73526)](composer.lock)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-3547AE)](composer.json)
[![SQLite](https://img.shields.io/badge/SQLite-local-0B6473)](docs/installation.md)

**[العربية](README.ar.md) · [Try it locally](#try-it-locally) · [Interaction preview](docs/portfolio/previews/tour.gif) · [Walkthrough video](docs/portfolio/previews/walkthrough.mp4) · [Case study](docs/portfolio/case-study.md) · [Academic report](report.pdf) · [Release evidence](docs/unified.md) · [Releases](https://github.com/MR7PRO/madar/releases)**

## Local demo · حساب التجربة

[github.com/MR7PRO/madar](https://github.com/MR7PRO/madar) · [Installation](docs/installation.md)

| Username (email) · اسم المستخدم | Password · كلمة المرور |
| --- | --- |
| `admin@madar.test` | `Madar!684` |

Use these public credentials only on a fresh local demo. Setup preserves an existing account’s password.

A member owes **₪60** and brings **₪240**. Should the desk extend access? MADAR lets the operator clear the debt, hand over a receipt and stop there. The remaining **₪180** buys another period only after a separate confirmation.

![Arabic overview with collections, follow-up queue, subscription status and receipt history](docs/portfolio/screenshots/dashboard.png)

## Take a tour

| [English · night](docs/portfolio/screenshots/night.png) | [Quick search](docs/portfolio/screenshots/finder.png) |
|---|---|
| ![English dashboard with dark surfaces](docs/portfolio/screenshots/night.png) | ![Search field with separate member and payment actions](docs/portfolio/screenshots/finder.png) |

| What the operator needs | What to try |
|---|---|
| Open the desk | [Sign in](docs/portfolio/screenshots/login.png). Switch between [Arabic on mobile](docs/portfolio/screenshots/phone.png) and [English on mobile](docs/portfolio/screenshots/phone-en.png). Language follows the session. Appearance and motion preferences stay in the browser when storage is available. |
| Find a person or receipt | Press **Ctrl+K** or **/** outside a field. Use **↓** and **↑** to move between the field and destinations. Press **Escape** to dismiss. Create or edit a profile, then attach a plan now or later. |
| Decide whom to contact | [Check the queue](docs/portfolio/screenshots/english.png) for outstanding debt, upcoming ends or frozen accounts. A member may appear in multiple groups. The chart covers past collections. |
| Manage access | Freeze an active subscription for 1–90 days. An early return gives back the unused pause. The scheduled return takes effect from the local date. |
| Record a collection | Take [an installment](docs/portfolio/screenshots/debt.png), settle the remainder, then [review renewal](docs/portfolio/screenshots/review.png). A confirmed eligible renewal automatically adds one paid cycle. Print the [receipt](docs/portfolio/screenshots/receipt.png) without the live offer. |

Staff record payments already authorized at the desk. MADAR has no bank integration, automatic debit, public registration or tenant separation. The included data is synthetic. This is a local, single-workspace application.

## Try it locally

Use **PHP 8.2+**, recent **Composer 2**, and a writable directory. Enable ctype, DOM, fileinfo, filter, hash, mbstring, OpenSSL, PCRE, PDO, pdo_sqlite, session, tokenizer, XML and cURL. Tests also need XMLWriter and libxml. Enable ZIP for archive checks. First installation needs package access or a populated Composer cache. Fonts, icons and browser code ship locally. No npm build or database server is required.

Extract the complete **120221684.zip** into an empty folder and open a terminal beside `artisan`. Alternatively, clone the source with Git.

```sh
git clone https://github.com/MR7PRO/madar.git
cd madar
```

**Linux or Windows**

```sh
php start.php --check
php start.php
```

Windows also supports [START-MADAR.cmd](START-MADAR.cmd). The launcher checks PHP and write access, installs locked packages, prepares SQLite and starts a loopback server. Use the **demo credentials and address printed in the terminal**, normally [127.0.0.1:8000](http://127.0.0.1:8000). Stop with **Ctrl+C**. Keep the seeded account off public networks.

A fresh demo has **42 profiles, 41 subscriptions and 37 receipts**. Try a new synthetic profile with a unique 10-digit phone beginning with 056 or 059. Select the 30-day plan. Pay ₪120 of ₪180, then ₪60. Compare the end date before and after opening the renewal review. Only confirming the next ₪180 should move that date. Reopen the second receipt and compare its original coverage with today's profile.

**Trouble starting?** Check `php --ini`, `php -m` and `composer --version`. Exit 12 points to a missing extension, 13 to a blocked write and 16 to different PHP versions. Preserve the original folder and follow [installation and recovery](docs/installation.md).

## How a payment reaches the ledger

Laravel MVC keeps request handling, financial decisions and rendering in separate places. The [route table](routes/web.php) requires a staff session for desk operations. [PaymentRequest](app/Http/Requests/PaymentRequest.php) validates the submitted fields. The [controller](app/Http/Controllers/PaymentController.php) converts amounts to integer agorot. [MembershipService](app/Services/MembershipService.php) owns the transaction. Eloquent relationships and migration constraints bind each receipt to a cycle and a staff member.

```mermaid
flowchart LR
    Browser[Blade pages · local JS and CSS] -->|HTTP| Web[Laravel web routes]
    Web --> Session[Session and CSRF checks]
    Session --> Controller[Controller and validation]
    Controller -->|Writes| Service[MembershipService]
    Controller -->|Reads| Models[Eloquent]
    Service --> Models
    Models --> DB[(SQLite)]
    Controller -->|View or redirect| Browser
```

<details>
<summary><strong>Trace a request, a subscription and the write transaction</strong></summary>

### Request lifecycle

```mermaid
sequenceDiagram
    actor Desk
    participant Web as Laravel
    participant S as MembershipService
    participant D as SQLite
    Desk->>Web: GET renewal review
    Web->>D: Read receipt and current subscription
    Web-->>Desk: Eligible quote or redirect
    Desk->>Web: POST confirmed payment and version
    Web->>S: Validated data and authenticated operator
    S->>D: Claim expected version in transaction
    alt Eligible and persisted
        S->>D: Save renewal and receipt, commit
        D-->>S: New payment ID
        S-->>Web: Payment
        Web-->>Desk: Redirect to receipt
    else Stale version or rule violation
        S->>D: Roll back
        S-->>Web: Validation error
        Web-->>Desk: Return for review
    end
```

### Subscription lifecycle

```mermaid
stateDiagram-v2
    [*] --> Profile
    Profile --> Active: Open first cycle with fee due
    Active --> Frozen: Reserve pause days
    Frozen --> Active: Scheduled return or early resume
    Active --> Expired: Reach exclusive end
    Active --> Active: Eligible renewal extends from end
    Expired --> Active: Eligible renewal starts today
```

Debt is independent of access status. The first cycle may be active while money is due. Time is evaluated on calendar dates in Asia/Gaza. See [the data model and relationships](docs/architecture.md).

### Financial transaction

```mermaid
flowchart TD
    V{Version matches?} -->|No| R[Roll back]
    V -->|Yes| P{Purpose}
    P -->|Settle| A{Positive amount within debt?}
    A -->|Yes| B[Reduce debt only]
    A -->|No| R
    P -->|Renew| E{Clear debt, unfrozen, full fee and current quote if supplied?}
    E -->|No| R
    E -->|Yes| C[Add one cycle]
    B --> H[Save account and receipt snapshot]
    C --> H
    H -->|Failure| R
    H -->|Success| K[Commit]
```

A stale form cannot spend the same version twice. Two fresh confirmations can deliberately buy two periods. [Reconciliation](.agents/skills/madar-qisttrace/scripts/reconcile.php) compares fees, payments and balances independently of the screen.

</details>

### Movement with a boundary

[Blade](resources/views/layout.blade.php) renders real links, forms and a native dialog. [CSS](public/assets/desk.css) handles the orbital artwork, navigation and chart reveal. [JavaScript](public/assets/app.js) adds pointer, touch and keyboard feedback. Choose system, full or reduced motion at sign-in or in the sidebar. System reduction takes priority. Amounts, chart focus points and receipt facts stay stable. [Compare the baseline](docs/baseline-016.md) with the [accessibility and performance checks](docs/unified.md).

## How Ayham directed AI-assisted development

**Web Development 3 · Final project · [Ayham Ayman Ismail Al-Hour](https://github.com/MR7PRO)**

The assignment joined two problems. Build a coworking subscription application and demonstrate how an engineer directs coding agents, tests their work and prevents unrelated edits. Ayham chose the two-receipt handoff, reported Windows installation behavior and directed the bilingual design. Codex assisted with specification, implementation, testing, review, artwork and documentation. [Professional Vibe Coding](docs/course.md) connects the work to 19 lectures, including the manual specification workflow in lecture 18.

```mermaid
flowchart LR
    Decision[Owner decision] --> Spec[Acceptance example and counterexample]
    Spec --> Plan[Declare paths and test inventory]
    Plan --> Build[Implement on disposable data]
    Build --> Review[Independent checks]
    Review -->|Finding| Build
    Review -->|New business question| Decision
    Review -->|Evidence accepted| Package[Verify exact archive]
```

[AGENTS.md](AGENTS.md) routes a question to the smallest relevant spec and procedure. [CLAUDE.md](CLAUDE.md) points to that same contract. A profile supplies instructions, never new permissions. Reviewers use isolated fixtures. An executable change must pass [scope review](docs/assurance.md) against a reference held outside the candidate. The review compares both the paths and the actual behavior, including test names.

| Reviewer | Local procedures and the question they answer |
|---|---|
| [madar_rasmguard](.codex/agents/madar_rasmguard.toml) | [madar-miqsat](.agents/skills/madar-miqsat/SKILL.md) checks changed paths and whether a passing total hides a lost test. |
| [madar_sanadwatch](.codex/agents/madar_sanadwatch.toml) | [madar-qisttrace](.agents/skills/madar-qisttrace/SKILL.md) recomputes the ledger. [madar-waslshift](.agents/skills/madar-waslshift/SKILL.md) distinguishes a historical receipt from a current offer. |
| [madar_falakclock](.codex/agents/madar_falakclock.toml) | [madar-orbitproof](.agents/skills/madar-orbitproof/SKILL.md) checks dates against independent arithmetic across pauses and prepaid periods. |
| [madar_miftahdesk](.codex/agents/madar_miftahdesk.toml) | [madar-bidayascope](.agents/skills/madar-bidayascope/SKILL.md) finds the first failed prerequisite. [madar-miratalign](.agents/skills/madar-miratalign/SKILL.md) checks translated actions, keyboard access and printed facts. |

In the [recorded procedure comparison](docs/skills-evaluation.md), complete answers rose from **15/18** without the guides to **17/18** with the original guides and **18/18** after revision. The missing detail was a second receipt. All three runs handled six unrelated controls correctly. These were single trials on the earlier 32-test build, with AI grading and familiar tasks. They measure those answers only.

## Verify the work

Stop the server first. From a fresh extraction, run the PHP suite and six two-process races, then the challenge cases.

```sh
php start.php --test
php scripts/challenge.php
```

For the full checks, use a clean **Git checkout** with development dependencies, PHP ZIP and Python 3. Install Playwright in a separate Python environment for the browser tests.

```sh
composer install --prefer-dist --no-interaction
python3 scripts/quality.py
python3 -m pip install playwright
python3 -m playwright install chromium
python3 -B scripts/browser_smoke.py
python3 -B scripts/interaction.py
```

| Check | Evidence |
|---|---|
| PHP and concurrency | [Local starting run](docs/baseline-016.md) on Linux PHP 8.4 passed **44 tests / 457 assertions** and all six contention pairs. All 32 original test names were retained. |
| Data and scope | Seed totals in agorot reconciled to **922,000 − 787,500 = 134,500**. Nine unauthorized Git changes were rejected. The clean control passed. Composer's locked audit found no advisories at that run. |
| Browser and installation | Baseline Chromium 158 passed the 320 px keyboard tooltip, bilingual flow and print emulation. The [native Windows launch](docs/evidence/hardening/windows-014.md) belongs to 014 only. |
| Unified candidate | [Results by environment](docs/unified.md) distinguish local checks, hosted jobs, motion, keyboard, installation and remaining gaps. [GitHub Actions](https://github.com/MR7PRO/madar/actions/workflows/madar.yml) reports branch status. A branch badge cannot attest to ZIP contents. |

Use the [release listing](https://github.com/MR7PRO/madar/releases) and compare the named archive with its external **Release-Verification.md**. The record binds testing to a commit and SHA-256. A GitHub-generated source download has different packaging. Browser emulation provides no assurance about a physical phone, printer or screen reader.

## Read the engineering record

| Start with | Follow through |
|---|---|
| **Academic review** | [report.pdf](report.pdf) · [Requirements traceability](docs/traceability.md) · [Journey](docs/journey.md) · [Course](docs/course.md) |
| **Decisions** | [Constitution](docs/constitution.md) · [Product specification](docs/spec.md) · [Project memory and decisions](docs/project-memory.md) · [Tasks](plans/tasks.md) |
| **Implementation** | [Architecture](docs/architecture.md) · [Route map](docs/features.md) · [Plan](plans/implementation.md) · [Review lab](docs/agent-lab.md) |
| **Specifications** | [010 handoff](specs/010-settlement-handoff/spec.md) · [011 install](specs/011-local-install/spec.md) · [012 profile](specs/012-profile-queries/spec.md) · [013 desk](specs/013-desk/spec.md) · [014 assurance](specs/014-hardening/spec.md) · [015 motion](specs/015-motion/spec.md) |
| **This cycle** | [016 interaction](specs/016-orbit/spec.md) · [017 access](specs/017-access/spec.md) · [018 presentation](specs/018-portfolio/spec.md) · [019 release](specs/019-release/spec.md) |
| **Reproduction** | [Test strategy](docs/assurance.md) · [Historical verification](docs/verification.md) · [Installation](docs/installation.md) · [Release notes](CHANGELOG.md) · [Security](SECURITY.md) · [Contributing](CONTRIBUTING.md) |

**Credits.** [IBM Plex Sans Arabic](public/assets/fonts/LICENSE.txt) and [Lucide icons](public/assets/icons/LICENSE.txt) retain their own license notices. The original code and documentation use the [MIT license](LICENSE). The [orbital mark and studio illustration](docs/experience.md) were generated for MADAR. See the [case study](docs/portfolio/case-study.md) for design decisions and limits. A hosted service would require a separate permissions model, operational controls and security review.
