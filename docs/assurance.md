# Assurance review · 014

[Register](closeout.md) · [Reproduction](verification.md) · [Course](course.md) · [Independent reviews](agent-lab.md)

## What makes a payment final

An authenticated operator submits amount, purpose, method and observed version. MemberRequest and PaymentRequest own recurring field constraints. The smaller session, range and directory validations remain local because their validation shapes differ. The controller passes integer minor units to the injected service. The opening cycle is due. Each installment reduces that debt. Even the full next fee cannot renew a positive balance. On a cleared subscription, one complete renewal extends the later of the current end or local day. The cashier and payer snapshot come from the authenticated user and the linked record.

The version increment is conditional and runs first inside the transaction. A conflicting version affects no row. A domain rejection or failed receipt must roll back the increment. Every dependent service save now checks both save success and model existence, including the case where an observer returns false. Throwing a runtime error blocks a false success even though an unexpected storage failure may still show the default error screen. Check the receipt history before retrying any ambiguous local failure.

An open operation has no subscription version yet. A no-op update on the member acquires the SQLite writer before reading the relationship on runtimes with deferred transactions. The unique member foreign key prevents a second contract. This design assumes one local SQLite database. Foreign keys establish references but cannot prove that a receipt was affordable or that a prior period was paid in time. SQLite can retain noninteger storage in an ordinary integer-affinity column. The independent [auditor](../.agents/skills/madar-qisttrace/scripts/reconcile.php) checks types, references, running amounts, aggregate totals, scheduled periods and prior debt at the renewal receipt ID. A coordinated rewrite of every consistent value would require evidence outside this database.

[Six synchronized pairs](../scripts/race.php) release two ready processes together, read final rows with PDO and compare the result against the accepted intent. Settlement versus renewal begins with debt. The loser may see the debt or a stale version. Renewal versus pause begins clear. Either winner is legal. Pause versus resume begins frozen. The second freeze must fail. Replaying an old POST is covered separately by BillingTest and HandoffTest. A fresh version and a fresh confirmation can intentionally buy another cycle. A processor callback or retryable external charge would require a persistent intent identifier before extending this design. There is no processor today.

The day is sampled after claiming the write. A reviewed end is checked against the server calculation. Both forms include it and the latest review for the same subscription version is retained in the session as a fallback. A direct request with neither context still uses the server calculation. A quote is not a price override or a signed reservation. A read can change session state without changing the ledger. Reads pin the directory, preview and header day but do not claim snapshot isolation across simultaneous unrelated transactions.

## Access and local data

The design uses a single trusted desk role. Anyone authenticated at that desk can view and operate every desk account. No member portal, tenant separation or differentiated administrator permission is claimed. Public deployment requires a separate permissions and operational review.

|Area|Enforcement and evidence|Limit|
|---|---|---|
|Authentication and throttling|[SessionController](../app/Http/Controllers/SessionController.php) authenticates and regenerates the session. [AccessTest](../tests/Feature/AccessTest.php) observes the seventh attempt returning 429 and subsequent recovery after 61 seconds.|A local throttle is no assessment of distributed abuse.|
|Authorization|[Web routes](../routes/web.php) group business endpoints under auth. DeskTest and HandoffTest check guest denial and an expired session.|The demo covers a shared staff capability.|
|CSRF|Forms carry Laravel tokens. AccessTest temporarily selects local middleware behavior in an already isolated application, then restores testing. A missing token returns 419 and a matching token changes locale.|This explicitly avoids relying on the ordinary test bypass.|
|Rendering and search|Blade escapes stored names. AccessTest reads a literal name containing apostrophe and markup. Eloquent binds search values. Raw date aggregates use static expressions and bound dates.|LIKE wildcards may broaden a staff search. No comprehensive penetration test was performed.|
|Assignment and validation|Validated fields are selected before writing. Extra identifiers, balances and dates cannot set the tested fields. Fee, version, intent and state are rechecked server-side.|Eloquent fillable lists alone are not authority.|
|Session and exposure|Logout invalidates the session and rotates its token. Defaults include HttpOnly and SameSite Lax. The example disables debug. Demo seeding returns before creating users outside local/testing.|Secure cookies need HTTPS configuration in a hosted setting. Use synthetic names. Never publish this demo account or reuse its database.|
|Supply chain|The [baseline](evidence/hardening/baseline.json) and [earlier audit](evidence/hardening/audit.json) precede the six Symfony 7.4.27 patches. The [focus review](evidence/hardening/tooltip-014.md) records the owner-authorized exception. Composer validation and the fresh locked audit passed. Laravel remained at 12.77.0.|An empty advisory result is time-bound. Re-run before using the code. A major upgrade needs its own dependency and compatibility plan.|

This review uses the [OWASP ASVS](https://owasp.org/www-project-application-security-verification-standard/) as a checklist source, without certification or an ASVS level claim. The [Laravel testing](https://laravel.com/docs/12.x/testing), [CSRF](https://laravel.com/docs/12.x/csrf), [release support](https://laravel.com/docs/12.x/releases), [SQLite isolation](https://www.sqlite.org/isolation.html) and [Composer CLI](https://getcomposer.org/doc/03-cli.md#audit) references informed the checks. The recorded local output establishes the actual versions and observed outcomes.

## Reproduction and trust

Use an uncached disposable checkout, PHP, Composer, Git, Python 3 and the full locked installation. The direct launcher remains usable without Python. The browser replay adds Python Playwright and Chromium. The Git workflow assumes an initialized base that already contains the guard and seal. For the first installation review those files separately. A ZIP recipient should compare the independently supplied archive checksum before running anything.

```sh
composer install --prefer-dist --no-interaction
python -B scripts/quality.py
python scripts/browser_smoke.py
```

In a history-bearing checkout, pass the trusted parent commit to quality.py to display the entire staged, committed and working delta. The [gate runner](../scripts/quality.py) stops on validation, audit, syntax, scope, discovery, PHPUnit, race, synthetic control, catalog or candidate archive failure. It archives HEAD. Commit the exact reviewed tree before making a release. The [hosted push](https://github.com/MR7PRO/madar-revision-014/actions/runs/49784975559) passed both quality steps and the browser check. The [focus review](evidence/hardening/tooltip-014.md) records the independent checks against the original reference and the change that resolved the earlier failure. The pull request comparison was skipped for this push. [The workflow](../.github/workflows/madar.yml) assigns only content read permission. A failure returns a failing job. Required-check branch protection must be configured by the repository owner. Pint was run separately on changed PHP files. Larastan would introduce dependency and configuration changes, so it remains outside this contract.

The [initial scope](../specs/014-hardening/scope.json) was recorded before code. [Three reviewed additions](../specs/014-hardening/review-extension.json) and [the directory follow-up](../specs/014-hardening/directory-extension.json) were captured separately before their changes. The implementation compared the original declarations from Git, the seven original test classes, migrations and Composer files before generating the [content seal](../specs/014-hardening/seal.json). Original sources are identified by hashes in the baseline manifest. The final seal covers executable source, test content, policies and workflow files. The CMD line endings are normalized. The PDF and narrative evidence have a separate archive checksum.

A trusted reviewer runs the guard and seal from the protected target, outside the candidate. In a PR the workflow retrieves both from the base commit. A candidate cannot authorize itself by widening the local scope file when this trusted check runs. The [Git controls](../scripts/scope_controls.py) introduce a threshold change, weaker assertion, deletion, rename, migration, dependency edit, untracked file, policy expansion and substituted seal. Exact hashes deliberately reject even legitimate source edits until reviewed. They do not infer business meaning. The regression examples and independent review supply that judgment.

On a push or a standalone extraction the verifier checks local consistency. It cannot establish authorship if both reference and candidate are supplied together. The standalone mode checks listed paths only. The ZIP validator also checks additional entries. Protect workflow changes separately, because a repository writer who can replace the entire workflow can disable a job.

**Exceptions.** Record the affected requirement, proposed paths, failed example and preservation checks in a separate review. The owner must decide any new payment rule, dependency set or schema. A maintainer independently inspects the proposed content and publishes an authorized reference outside the candidate before accepting a new baseline. A changed candidate seal alone is never an exception. Re-run all gates and keep the old reference. No remote approval or branch setting is implied here.

Following the independent scope recheck, the final reference also pins the original test-name inventory and baseline manifest. The browser fixture sets its session and cache connections to SQLite so an inherited connection name cannot redirect those stores. This explains the difference between the interim 192-file seal and the final 194-file seal.

The [runtime module record](evidence/hardening/runtime.txt) documents the missing coverage drivers. The [contrast sample](experience.md) complements the browser probes.
