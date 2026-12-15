<?php

// Read only. Target an idle, local SQLite copy. No receipt names are printed.
if (PHP_SAPI !== 'cli' || ! isset($argv[1]) || ! is_file($argv[1])) {
    fwrite(STDERR, "Supply a closed SQLite demo file.\n");
    exit(2);
}
$pdo = new PDO('sqlite:'.realpath($argv[1]));
$pdo->exec('PRAGMA query_only=ON');
$pdo->beginTransaction();
$queries = [
    'integer' => <<<'SQL'
        SELECT s.id FROM subscriptions s JOIN plans p ON p.id=s.plan_id
        WHERE typeof(s.balance)<>'integer' OR typeof(p.fee)<>'integer'
        UNION
        SELECT subscription_id FROM cycles WHERE typeof(fee)<>'integer'
        UNION
        SELECT c.subscription_id FROM payments p JOIN cycles c ON c.id=p.cycle_id
        WHERE typeof(p.amount)<>'integer' OR typeof(p.balance_after)<>'integer'
        SQL,
    // At a renewal's receipt ID, all preceding cycles must already be paid.
    // A later settlement cannot retroactively make that renewal valid.
    'prior_debt' => <<<'SQL'
        SELECT DISTINCT c.subscription_id
        FROM payments p JOIN cycles c ON c.id=p.cycle_id
        WHERE p.purpose='renew' AND EXISTS (
            SELECT 1 FROM cycles previous
            WHERE previous.subscription_id=c.subscription_id AND previous.id<c.id
              AND previous.fee<>COALESCE((
                  SELECT SUM(amount) FROM payments
                  WHERE cycle_id=previous.id AND id<p.id
              ),0)
        )
        SQL,
    'balance' => <<<'SQL'
        WITH fees AS (
            SELECT subscription_id, SUM(fee) AS due FROM cycles GROUP BY subscription_id
        ), received AS (
            SELECT c.subscription_id, SUM(p.amount) AS paid
            FROM payments p JOIN cycles c ON c.id=p.cycle_id GROUP BY c.subscription_id
        )
        SELECT s.id FROM subscriptions s LEFT JOIN fees f ON s.id=f.subscription_id
        LEFT JOIN received r ON r.subscription_id=s.id
        WHERE f.due IS NULL OR s.balance < 0 OR f.due-COALESCE(r.paid,0)<>s.balance
        SQL,
    'period' => <<<'SQL'
        WITH bounds AS (
            SELECT subscription_id, starts_on, ends_on,
                LAG(ends_on) OVER (PARTITION BY subscription_id ORDER BY id) AS previous_end,
                ROW_NUMBER() OVER (PARTITION BY subscription_id ORDER BY id DESC) AS position
            FROM cycles
        )
        SELECT DISTINCT s.id FROM subscriptions s JOIN bounds b ON s.id=b.subscription_id
        WHERE b.starts_on >= b.ends_on OR b.starts_on < b.previous_end
            OR (b.position=1 AND s.ends_on<>b.ends_on)
        SQL,
    'receipt' => <<<'SQL'
        WITH running AS (
            SELECT c.subscription_id, c.fee, p.amount, p.purpose, p.balance_after,
                SUM(p.amount) OVER (PARTITION BY c.id ORDER BY p.id) AS paid,
                MIN(c.id) OVER (PARTITION BY c.subscription_id) AS first_cycle, c.id
            FROM cycles c LEFT JOIN payments p ON c.id=p.cycle_id
        )
        SELECT DISTINCT subscription_id FROM running
        WHERE (id<>first_cycle AND (amount IS NULL OR purpose<>'renew' OR amount<>fee))
        OR (id=first_cycle AND purpose='renew') OR amount<=0
        OR fee-paid<>balance_after OR balance_after<0
        SQL,
];
$bad = count($pdo->query('PRAGMA foreign_key_check')->fetchAll(PDO::FETCH_NUM));
echo "foreign_key violations=$bad\n";
foreach ($queries as $label => $sql) {
    $ids = $pdo->query($sql)->fetchAll(PDO::FETCH_COLUMN);
    echo "$label violations=".count($ids).($ids ? ' subscription_ids='.implode(',', array_slice($ids, 0, 8)) : '')."\n";
    $bad += count($ids);
}
$totals = $pdo->query('SELECT (SELECT COUNT(*) FROM subscriptions), (SELECT COUNT(*) FROM payments), (SELECT SUM(fee) FROM cycles), (SELECT SUM(amount) FROM payments), (SELECT SUM(balance) FROM subscriptions)')->fetch(PDO::FETCH_NUM);
echo 'contracts / receipts / fees / paid / due = '.implode(' / ', $totals)."\n";
$global = (int) (($totals[2] ?? 0) - ($totals[3] ?? 0) !== ($totals[4] ?? 0));
echo "global violations=$global\n";
$bad += $global;
$pdo->rollBack();
exit($bad ? 1 : 0);
