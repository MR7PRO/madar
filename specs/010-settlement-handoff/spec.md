# Feature 010 · The second receipt

**Why this exists.** A member owes ₪60 on a ₪180 plan and offers ₪240. A generic "back to member" link leaves the desk operator guessing whether renewal already happened. Combining both writes also makes it hard to stop after clearing debt.

**Decision by Ayham during review.** Keep two receipts. After clearing the balance, summarize what happened and give the operator a direct way to review the ₪180 renewal. Confirmation must remain separate. The first ₪120 in the worked example was paid earlier.

|ID|Given|When|Then|
|---|---|---|---|
|H1|₪60 outstanding|Operator tries ₪240 in one settlement|Reject, record nothing and leave the version unchanged.|
|H2|₪60 outstanding|Collect exactly ₪60|Show the amount cleared, zero balance, unchanged end and a distinct renewal offer with today's price.|
|H3|The offer is current|Follow it twice|Show an explicit review with price, payment method and period. No writes.|
|H4|An open review|Confirm once|One new period and one separate receipt. Replaying the same version fails.|
|H5|Partial, frozen, previously renewed or outdated receipt|View receipt or follow an old review URL|No actionable offer. A direct stale URL returns to the original receipt.|
|H6|The settled receipt is printed|Switch to print media|Receipt facts remain. Live advice and the action are hidden.|

**Out of scope.** Split tender, banking integration, changing prices, a second account system and automatic background debits. No migration. Web users are authenticated staff.
