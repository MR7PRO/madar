# Feature 012 · A bounded profile read

**Observation.** The global ledger and dashboard preload nested member relationships. MemberController.show already resolves a single member but uses the same partial for a has-many-through history. The directory query test does not measure that profile.

**Hypothesis.** Resolving payment → cycle → subscription → member per row causes a linear increase when receipts are added to one member. Count SQL statements during the actual response with one and eight receipts. Exclude setup and payment writes.

**Acceptance Q1.** Both requests return 200 and show the correct member and last receipt. Eight receipts must not need more lookups than one. Dashboard and global ledger must continue to display each row's own member.

**Plan.** Measure first. If confirmed, pass the known owner to the member-only include and preserve the preloaded fallback for mixed lists. No monetary, schema or dependency changes.
