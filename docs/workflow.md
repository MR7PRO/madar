# Working with Codex

## Division of responsibility

Ayham supplied the installation observation and decided that an operator should see two separate receipts with an explicit transition after settlement. Codex translated those constraints into examples, wrote and reviewed implementation changes, ran local commands and prepared the evidence. The suggested operator scenario was accepted during the revision. The owner later supplied the [Windows launch](evidence/hardening/windows-014.md). [Verification](verification.md) records the separate GitHub Actions run. This early workflow describes the original collaboration.

## How the first release was revisited

The first implementation already contained service transactions, profile management, tests and a printable receipt. Its five-page report and three very short procedures did not explain the decision path. The follow-up started by reproducing a local write failure and identifying an unresolved product choice. These were handled separately so an installer repair could not silently modify the payment rule.

|Stage|Artifact|Question used to stop or proceed|
|---|---|---|
|Constraints|constitution.md|Which operations require a deliberate confirmation?|
|Specification|spec.md and specs/010-settlement-handoff|What is owed before the next 180 can be accepted?|
|Clarification|project-memory.md D02|Should the operator remain free to stop after clearing 60?|
|Plan|plans/implementation.md and feature plan|Can an existing POST and one read-only route cover the case?|
|Breakdown|plans/tasks.md|Which test or measurement closes each item?|
|Consistency|features.md and scope contracts|Does every behavior have a path and a corresponding negative case?|
|Implementation|Local commit pairs in git-history.md|Can the failing example be observed before the patch?|
|Verification|verification.md and evidence/|Does the same result survive a fresh extraction and a second PHP minor?|
|Review|review.md|Which claims are supported and which still need an environment-specific test?|

## Reusable work requests

These are condensed instructions reconstructed from the work. They are not a verbatim transcript.

### Billing handoff

> Start from the known 60 balance. Specify the effect of a 240 settlement, a 60 settlement and an independent 180 renewal. Record version, receipt count, end and debt after each step. Do not add another charge endpoint. Demonstrate that reviewing twice writes nothing.

### Performance review

> Trace the row component used by the profile and the mixed ledger. Count queries with one receipt and eight. Keep data creation outside the measured interval. Fix only the repeated lookup and prove that different owners remain visible on the global list.

### Local installation

> Classify the first error in the Windows log. Reproduce the failed write on a throwaway extraction. Make the CLI stop before Artisan, preserve old data, then compare runtime and test dependencies.

## Interpreting the skill evaluation files

Six SKILL.md files describe when to act, how to execute and when to stop. Each has three evaluation prompts. Reviewers can compare future runs using the same inputs. The negative controls demonstrate that the project scripts detect known bad data. They do not prove that a particular AI system always selects the correct procedure.

## Latest revision

Ayham confirmed opening the earlier package through CMD, requested a descriptive PDF name, asked for a distinctive bilingual desk and wanted the procedures to combine checks. Codex selected session locale, browser appearance, a bounded queue, an original visual identity and the local review names. Those implementation choices are documented in [experience](experience.md) and [agent lab](agent-lab.md). The [course guide](course.md) relates the observed sequence to the nine manual stages. The review passes used the same workspace. The history records their order and the evidence files preserve the command results.
