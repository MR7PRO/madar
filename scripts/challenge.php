<?php

// Run synthetic negative controls on temporary files. Never edit the application DB.
use Symfony\Component\Process\Process;

chdir(dirname(__DIR__));
require 'vendor/autoload.php';
if (getenv('APP_CONFIG_CACHE') !== false || file_exists('bootstrap/cache/config.php')) {
    throw new RuntimeException('Cannot guarantee database isolation with cached configuration.');
}
$directory = realpath(sys_get_temp_dir()).DIRECTORY_SEPARATOR.'madar-'.bin2hex(random_bytes(12));
if (! mkdir($directory, 0700)) {
    throw new RuntimeException('Could not create isolated workspace.');
}
$file = $directory.DIRECTORY_SEPARATOR.'madar-demo.sqlite';
$probe = '.agents/skills/madar-qisttrace/scripts/reconcile.php';
$paths = '.agents/skills/madar-miqsat/scripts/check.php';
$scope = 'specs/010-settlement-handoff/scope.json';
$list = 'docs/evidence/handoff.paths';
function expectEvidence(array $args, int $exit, string $signal): void
{
    $process = new Process([PHP_BINARY, ...$args]);
    $result = $process->run();
    if ($result !== $exit || ! str_contains($process->getOutput(), $signal)) {
        throw new RuntimeException("Expected $signal and exit $exit. ".$process->getOutput().$process->getErrorOutput());
    }
    echo "PASS | exit=$exit | ".($signal ?: 'empty evidence rejected')."\n";
}
try {
    fclose(fopen($file, 'xb'));
    (new Process([PHP_BINARY, 'scripts/fixture.php', $file]))->mustRun();
    expectEvidence([$probe, $file], 0, '922000 / 787500 / 134500');
    foreach ([
        'balance' => 'UPDATE subscriptions SET balance=balance+1 WHERE id=1',
        'period' => "UPDATE subscriptions SET ends_on='2099-01-01' WHERE id=2",
        'receipt' => 'UPDATE payments SET balance_after=balance_after+1 WHERE id=1',
        'prior_debt' => [
            'UPDATE payments SET amount=17999, balance_after=1 WHERE id=2',
            'UPDATE subscriptions SET balance=1 WHERE id=3',
        ],
        'integer' => [
            'UPDATE payments SET amount=17999.5, balance_after=0.5 WHERE id=1',
            'UPDATE subscriptions SET balance=0.5 WHERE id=2',
        ],
        'foreign_key' => <<<'SQL'
            INSERT INTO payments (cycle_id,user_id,payer_name,plan_name,cashier_name,
                                  purpose,method,amount,balance_after,coverage_until)
            VALUES (99999,1,'fixture','fixture','fixture','settle','cash',1,0,'2027-01-01')
            SQL,
    ] as $label => $sql) {
        $copy = $directory."/$label.sqlite";
        copy($file, $copy);
        $db = new PDO('sqlite:'.$copy);
        if ($label === 'foreign_key') {
            $db->exec('PRAGMA foreign_keys=OFF');
        }
        foreach ((array) $sql as $statement) {
            if ($db->exec($statement) !== 1) {
                throw new RuntimeException('Fixture mismatch.');
            }
        }
        unset($db);
        expectEvidence([$probe, $copy], 1, "$label violations=1");
        if ($label === 'foreign_key') {
            expectEvidence([$probe, $copy], 1, 'global violations=1');
        }
    }
    expectEvidence([$paths, $scope, $list], 0, 'paths=11 outside=0');
    $bad = $directory.'/delta.txt';
    file_put_contents($bad, file_get_contents($list)."database/migrations/unplanned.php\n");
    expectEvidence([$paths, $scope, $bad], 1, 'outside=1');
    file_put_contents($bad, '');
    expectEvidence([$paths, $scope, $bad], 2, '');

    $catalog = '.agents/skills/madar-miratalign/scripts/catalog.php';
    expectEvidence([$catalog], 0, 'failures=0');
    $entries = json_decode(file_get_contents('lang/en.json'), true, 512, JSON_THROW_ON_ERROR);
    $broken = $directory.'/labels.json';
    $entries['تأكيد استلام :fee ₪ والتجديد'] = 'Confirm and renew';
    file_put_contents($broken, json_encode($entries));
    expectEvidence([$catalog, $broken], 1, 'placeholder mismatch=:fee');
    expectEvidence([$paths, 'specs/013-desk/scope.json', 'docs/evidence/desk.paths'], 0, 'outside=0');
} finally {
    unset($db);
    foreach (glob($directory.'/*') as $item) {
        unlink($item);
    }
    rmdir($directory);
}
