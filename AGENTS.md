# Madar repository contract

Start with [the constitution](docs/constitution.md), [the product spec](docs/spec.md) and only the relevant feature folder. Identify the business decision, entry route, invariant and a falsifiable observation. Work on the smallest slice that can demonstrate it. Keep the customer interface bilingual in Arabic and English and the engineering record English.

## Routing

|Question|Role|Procedure|
|---|---|---|
|What can this change touch?|[madar_rasmguard](.codex/agents/madar_rasmguard.toml)|[.agents/skills/madar-miqsat/SKILL.md](.agents/skills/madar-miqsat/SKILL.md)|
|Do fees and receipts reconcile?|[madar_sanadwatch](.codex/agents/madar_sanadwatch.toml)|[.agents/skills/madar-qisttrace/SKILL.md](.agents/skills/madar-qisttrace/SKILL.md)|
|Is a receipt being mistaken for a quote?|[madar_sanadwatch](.codex/agents/madar_sanadwatch.toml)|[.agents/skills/madar-waslshift/SKILL.md](.agents/skills/madar-waslshift/SKILL.md)|
|Did a freeze create an extra paid day?|[madar_falakclock](.codex/agents/madar_falakclock.toml)|[.agents/skills/madar-orbitproof/SKILL.md](.agents/skills/madar-orbitproof/SKILL.md)|
|Where did the local install stop?|[madar_miftahdesk](.codex/agents/madar_miftahdesk.toml)|[.agents/skills/madar-bidayascope/SKILL.md](.agents/skills/madar-bidayascope/SKILL.md)|
|Did language, print or direction change an action?|[madar_miftahdesk](.codex/agents/madar_miftahdesk.toml)|[.agents/skills/madar-miratalign/SKILL.md](.agents/skills/madar-miratalign/SKILL.md)|

Role profiles are in .codex/agents. These profiles are reusable instructions, not permission to spawn processes. When working in one session, use separate passes and keep the evidence for each. Do not say a profile ran unless it was actually invoked.

## Implementation boundaries

- Keep dates, prices, versions and identity decisions on the server. Use existing service transactions and account relationships. No financial or membership writes on GET. A review may remember its displayed quote in the session. Blade displays loaded data.
- Keep the write set within the feature plan. Stop for an unplanned schema, payment policy or dependency decision. A scope exception must name the acceptance case it protects.
- Use temporary or in-memory databases. Never read secrets into a report or edit an operator's SQLite file to reproduce a case. Check configuration isolation before running tests.
- Log the failing example first. Run the focused case, its counterexample and the complete suite. When a receipt or profile changes, exercise desktop, mobile and print.
- Finish with a decision, observations, remaining risk, reproducible commands and the paths changed. Update docs/verification.md and the relevant spec. A style pass alone does not establish billing correctness.

## Returning a review

Use [the worked exercise](docs/agent-lab.md) and [the evidence map](docs/features.md). Report the acceptance ID, exact procedure, environment, before and after, one counterexample, and the smallest next action. A proposed test stays open until a command produces an observation.

Read [014](specs/014-hardening/spec.md) and the [scope procedure](docs/assurance.md) before touching sealed source. A candidate cannot authorize a changed guard or seal. Compare discovered tests with the starting inventory.
