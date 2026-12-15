# Research log and adoption decisions

Reviewed 15 December 2026. The question was which practice could produce verifiable evidence for a small Laravel membership desk. The following were used as references. No community skill package, remote hook or third-party installer was imported into this repository.

|Source consulted|Useful idea|Application and boundary|
|---|---|---|
|[GitHub Spec Kit workflow](https://github.com/github/spec-kit/blob/main/docs/reference/agentic-sdd.md)|Separate decisions, clarification, plan, tasks, consistency review and implementation.|Used an explicit decision and acceptance table for 010. Retained plain files and local Git commits. The Spec Kit CLI was not invoked.|
|[Official Laravel agent collection](https://github.com/laravel/agent-skills)|Focus simplification on recently changed code and preserve behavior.|Changed the shared row and its caller. Did not introduce a repository layer or a new framework.|
|[Skills directory entry](https://skills.sh/laravel/boost/laravel-best-practices) and [Laravel Boost source](https://github.com/laravel/boost/blob/main/.ai/laravel/skill/laravel-best-practices/SKILL.md)|Use the directory to discover a candidate, then check the upstream rule. Watch for queries hidden in views.|Traced the profile partial and measured a real query increase. A single directory test was insufficient.|
|[LaraClaude](https://github.com/edulazaro/laraclaude)|Follow model relationships across controllers and templates.|Inspected the owner chain separately for mixed and single-member tables. Used the existing query log instead of installing an analyzer.|
|[CarianLabs LaravelAgentSkills](https://github.com/CarianLabs/LaravelAgentSkills)|Use different checks for the current feature and the release.|Focused handoff tests run first, then the complete suite, concurrency check, browser and cold extraction. We did not adopt a platform-specific stack.|
|[AI Olympus](https://github.com/pekral/ai-olympus)|Keep specialist roles distinct from reusable procedures.|Four role profiles reference six repository-local procedures. A single Codex session did the work in successive passes.|
|[Agent Skills format](https://agentskills.io/specification) and [evaluation guidance](https://agentskills.io/skill-creation/evaluating-skills)|Use small entry instructions, supporting files and a case with an observable assertion.|Each skill includes three example evaluations. The scripts challenge financial and scope rules. No controlled comparison of model quality was conducted.|
|[Codex skills](https://developers.openai.com/codex/skills/) and [custom agents](https://developers.openai.com/codex/subagents/)|Describe when a role or skill should be used and what evidence it returns.|The TOML profiles carry role instructions. They do not change tool permissions or install anything into a personal account.|
|[Laravel database](https://laravel.com/docs/12.x/database#database-transactions), [testing](https://laravel.com/docs/12.x/database-testing) and [time control](https://laravel.com/docs/12.x/mocking#interacting-with-time)|Use transaction rollback, query assertions and fixed clocks.|A failed receipt creation exercises rollback. The calendar oracle uses a separate UTC date calculation. SQL is measured at the request boundary.|
|[Composer CLI](https://getcomposer.org/doc/03-cli.md#install-i) and [Laravel Pint](https://laravel.com/docs/12.x/pint)|Distinguish tools used during development from dependencies needed to run the application.|The launcher has separate demo and test modes. Pint was run by the authoring environment and is absent from the submitted lock.|

## Why no wholesale adoption?

A skill that asks for an external service, an unrelated ecosystem or unrestricted writes has a poor fit here. The practical acceptance question is whether it can isolate a stale offer, a one-agora discrepancy, a shifted date or an unexpected migration using the existing project. A short procedure with an executable counterexample provides stronger local evidence than an imported checklist with no matching test.

The decisions on debt, payment intent and freeze periods belong to this project. None of the references above was used as authority for those business rules.

## Interface study for feature 013

|Reference|What mattered at the desk|Local adaptation and trade-off|
|---|---|---|
|[Stripe Dashboard search](https://docs.stripe.com/dashboard/search)|A staff member may begin with a payment or a customer.|One keyboard dialog reuses two existing GET directories. The employee explicitly picks a target. There is no remote type-ahead or duplicate search backend.|
|[OfficeRnD Flex overview](https://help.officernd.com/en/articles/271498-welcome-to-officernd-flex) and [membership types](https://help.officernd.com/en/articles/248687-flex-fixed-and-month-to-month-memberships)|Workspace operators need to see contract timing and billing context together.|The current plan, amount due and return or expiry date remain separate. Fixed-day plans keep the exercise testable. Recurring collection and booking are outside the brief.|
|[Spec Kit task guidance](https://github.com/github/spec-kit/blob/main/templates/commands/tasks.md)|A task should point to a story, a bounded change and an observable result.|The expanded ledger groups work by the question a reviewer must resolve. Phase numbers describe order, without assigning unsupported durations.|
|[Laravel Boost](https://laravel.com/docs/12.x/boost) and [Agent Skills specification](https://agentskills.io/specification)|A narrow trigger should load an actionable procedure and only the support it needs.|Each local directory has a matching name, procedure and three evaluations. Scripts appear only where a deterministic check adds value.|

All ten current identifiers in [the role index](../AGENTS.md) were searched individually as quoted terms on 15 December 2026. No exact matching project procedure surfaced in the results returned. An unrelated dictionary match for the Miqsat search was discarded. Search coverage cannot establish worldwide uniqueness. The project-specific content is the linked combination of financial examples, competing explanations, counterexamples and handoffs. No vendor skill or product artwork was copied. The symbol and studio illustration were generated specifically for this revision.
