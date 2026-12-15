# 013 · One desk, two reading directions

[Product contract](../../docs/spec.md) · [Work ledger](../../plans/tasks.md) · [Implementation](plan.md)

A staff member looks up a member, receives the outstanding 60 and hands the desk to an English-speaking colleague. The colleague must understand which document is complete, preview a new period and be able to walk away. No preference or navigation operation may collect the 180.

|ID|Given and action|Acceptance observation|Counterexample|
|---|---|---|---|
|U1|Start at login. Choose English, authenticate and reopen the form.|English LTR follows the session. Arabic RTL is the default. Invalid choices are refused.|An arbitrary locale becomes a file path or label.|
|U2|Switch appearance before login and navigate after sign-in.|The browser remembers a valid light or dark choice. Print stays readable on white.|A black receipt prints with a second payment link.|
|U3|Choose each follow-up view.|At most three matching contracts are listed. Full results use the identical status scope.|An active member with debt is dropped because time and cash were treated as opposites.|
|U4|Open quick search with a keyboard or pointer. Choose members or payments.|The appropriate existing directory receives a GET. Escape dismisses the dialog.|A search submits a payment or creates a second lookup API.|
|U5|Open a paid receipt and change language.|Headings and methods change. Payer, historical plan, cashier, amounts, version and period do not.|A name that resembles a translatable label gets translated.|
|U6|Review invalid input in both languages. Inspect mobile and print.|Field errors are understandable. Dialog, filters and confirmation fit the phone. Current advice stays outside print.|Raw validation keys or a clipped confirmation.|
