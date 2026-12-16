# Reporting a security concern

MADAR is a local teaching application for a trusted staff member. The seeded login is intentionally discoverable in the source and terminal. Anyone with that staff session can manage the entire demo workspace. Keep the server on loopback and use only synthetic data.

## Private reporting

Use **Security → Report a vulnerability** on the GitHub repository if available. If that option is absent, request a private reporting channel from [the maintainer](https://github.com/MR7PRO) without disclosing details publicly. Never put exploit details, credentials, cookies, database files, real names or unredacted logs in an issue.

Include the commit or ZIP digest, PHP and operating system versions, affected action, expected behavior and observed impact. Describe the smallest reproduction using a disposable copy and fictional records. State whether the issue affects authorization, collection accuracy, receipt history or local files. There is no guaranteed response time or supported production branch.

## Limits and safeguards

- Store local configuration, keys, SQLite files and logs outside Git. If a secret escapes, revoke or rotate it before treating cleanup as complete.
- Keep the lockfile. Run `composer validate --strict` and `composer audit --locked` in a clean development checkout. An earlier audit says nothing about advisories published later.
- Use isolated tests. Never resolve setup problems by relaxing global write permissions or resetting an existing database.
- A suspected duplicate payment needs a receipt and balance check before another attempt. Preserve evidence privately.

Read the [authorization and transaction review](docs/assurance.md), [access tests](tests/Feature/AccessTest.php) and [current limitations](docs/unified.md) before considering any deployment beyond the local demo.
