# Contributing to MADAR

1. Read [AGENTS.md](AGENTS.md) and the [constitution](docs/constitution.md). Choose one [acceptance case](docs/spec.md). For financial policy, schema or dependency decisions, seek the owner's decision before implementing.
2. Record a reproducible failure or measurable risk, its counterexample, allowed paths and test plan. Use an isolated checkout and synthetic data. Retain the starting test names and historical evidence.
3. Apply the smallest relevant change. Keep business writes behind authenticated server actions. For UI work, check Arabic and English, both directions, keyboard and touch input, reduced motion and narrow layouts.
4. Run the [verification commands](README.md#verify-the-work) and report actual results, environment, changed files and remaining risks. Keep personal data and generated runtime files out of the diff.
5. Request independent review under the [scope procedure](docs/assurance.md). A protected edit will initially fail the old seal. Preserve that observation. Never replace the trusted reference yourself or weaken a check to pass CI.

For a security concern, follow [private reporting](SECURITY.md) before opening a public discussion.
