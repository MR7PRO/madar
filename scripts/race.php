<?php

// Two real processes read the same initial state before a shared start signal.
// The parent observes committed rows via PDO, independent of Eloquent.
use App\Models\Member;
use App\Models\Plan;
use App\Models\User;
use App\Services\MembershipService;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Process\Process;

chdir(dirname(__DIR__));
if (PHP_SAPI !== 'cli' || getenv('APP_CONFIG_CACHE') !== false || file_exists('bootstrap/cache/config.php')) {
    throw new RuntimeException('Run from CLI with uncached configuration.');
}
require 'vendor/autoload.php';

// Each row identifies the seeded member, the expected initial version and two intents.
// Member 1 owes 45000, 13 is clear, 12 is frozen and 36 has no subscription.
const PAIRS = [
    [1, 1, 'settle', 'settle'],
    [13, 2, 'renew', 'renew'],
    [36, null, 'open', 'open'],
    [1, 1, 'settle', 'renew'],
    [13, 2, 'renew', 'freeze'],
    [12, 3, 'freeze', 'resume'],
];

function worker(string $file, int $case, int $index, string $day): void
{
    if (! is_file($file) || is_link($file) || realpath($file) !== $file || stat($file)['nlink'] !== 1) {
        throw new RuntimeException('Invalid worker fixture.');
    }
    foreach ([
        'APP_ENV' => 'testing', 'APP_KEY' => 'base64:'.base64_encode(random_bytes(32)),
        'APP_CONFIG_CACHE' => getcwd().'/bootstrap/cache/config.php',
        'DB_CONNECTION' => 'sqlite', 'DB_URL' => '', 'DB_DATABASE' => $file,
        'DB_FOREIGN_KEYS' => 'true', 'CACHE_STORE' => 'array', 'SESSION_DRIVER' => 'array',
        'QUEUE_CONNECTION' => 'sync',
    ] as $key => $value) {
        $_SERVER[$key] = $_ENV[$key] = $value;
        putenv("$key=$value");
    }
    $app = require 'bootstrap/app.php';
    $app->make(Kernel::class)->bootstrap();
    if ($app->configurationIsCached() || ! $app->environment('testing') ||
        config('database.default') !== 'sqlite' || config('database.connections.sqlite.url') ||
        config('database.connections.sqlite.driver') !== 'sqlite' ||
        config('database.connections.sqlite.database') !== $file ||
        $app['db']->connection()->getDatabaseName() !== $file) {
        throw new RuntimeException('Unsafe effective worker database.');
    }

    Carbon::setTestNow(Carbon::parse("$day 12:00:00"));
    [$id, $version] = PAIRS[$case];
    $intent = PAIRS[$case][2 + $index];
    $member = Member::findOrFail($id);
    $s = $member->subscription;
    $plan = $s?->plan ?? Plan::findOrFail(2);
    $user = User::firstOrFail();
    $service = app(MembershipService::class);
    if ($s?->version !== $version || ($id === 1 && $s->balance !== 45000)) {
        throw new RuntimeException('Unexpected seed state.');
    }
    touch($file.'.'.$index);
    $limit = microtime(true) + 15;
    while (! file_exists($file.'.start')) {
        if (microtime(true) > $limit) {
            throw new RuntimeException('Worker barrier timeout.');
        }
        usleep(10000);
    }
    try {
        match ($intent) {
            'open' => $service->open($member, $plan),
            'settle' => $service->pay($s, $version, 'settle', 1000, 'cash', $user),
            'renew' => $service->pay($s, $version, 'renew', $plan->fee, 'transfer', $user),
            'freeze' => $service->freeze($s, $version, 7, $user),
            'resume' => $service->resume($s, $version),
        };
        echo 'accepted';
    } catch (ValidationException $e) {
        $errors = $e->errors();
        echo match (true) {
            isset($errors['version']) => 'stale',
            isset($errors['plan_id']) => 'duplicate',
            ($errors['amount'][0] ?? null) === __('تعذّر التجديد. سدّد المستحقات السابقة أولًا.') => 'debt',
            ($errors['days'][0] ?? null) === __('يمكن تجميد الاشتراك النشط فقط من يوم إلى 90 يومًا.') => 'already-frozen',
            default => throw $e,
        };
    }
}

function race(string $file, string $token, int $case, string $day): array
{
    $workers = [];
    try {
        foreach ([0, 1] as $index) {
            $process = new Process([PHP_BINARY, __FILE__, 'worker', $case, $index, $day], getcwd(), ['MADAR_RACE' => $token]);
            $process->start();
            $workers[] = $process;
        }
        $limit = microtime(true) + 15;
        while (! file_exists($file.'.0') || ! file_exists($file.'.1')) {
            foreach ($workers as $process) {
                if (! $process->isRunning()) {
                    throw new RuntimeException('Worker exited before barrier. '.$process->getErrorOutput().$process->getOutput());
                }
            }
            if (microtime(true) > $limit) {
                throw new RuntimeException('Workers failed to reach the barrier.');
            }
            usleep(10000);
        }
        touch($file.'.start');
        $results = [];
        foreach ($workers as $process) {
            if ($process->wait() !== 0) {
                throw new RuntimeException($process->getErrorOutput().$process->getOutput());
            }
            $results[] = trim($process->getOutput());
        }

        return $results;
    } finally {
        foreach ($workers as $process) {
            $process->stop();
        }
    }
}

// Check the full set of cycles and receipt snapshots as well as aggregate totals.
function observe(PDO $db, int $member): array
{
    $subscription = "SELECT id FROM subscriptions WHERE member_id=$member";
    $cycles = "SELECT id FROM cycles WHERE subscription_id IN ($subscription)";
    $rows = fn ($sql) => $db->query($sql)->fetchAll(PDO::FETCH_NUM);
    $account = $rows("SELECT balance, version, date(ends_on), date(frozen_until)
        FROM subscriptions WHERE member_id=$member");
    $periods = $rows("SELECT date(starts_on), date(ends_on), fee FROM cycles WHERE id IN ($cycles) ORDER BY id");
    $receipts = $rows("SELECT purpose, amount, balance_after, date(coverage_until)
        FROM payments WHERE cycle_id IN ($cycles) ORDER BY id");
    $pauses = $rows("SELECT date(starts_on), date(until), date(resumed_on)
        FROM freezes WHERE subscription_id IN ($subscription) ORDER BY id");

    return [$account, $periods, $receipts, $pauses, array_sum(array_column($receipts, 1))];
}

function verify(PDO $db, int $case, string $day, array $results): void
{
    [$member, , $left, $right] = PAIRS[$case];
    // A rejected operation may arrive before the winning write or after its version increment.
    $winner = match ([$left, $right, ...$results]) {
        ['settle', 'settle', 'accepted', 'stale'],
        ['settle', 'settle', 'stale', 'accepted'],
        ['settle', 'renew', 'accepted', 'debt'],
        ['settle', 'renew', 'accepted', 'stale'] => 'settle',
        ['renew', 'renew', 'accepted', 'stale'],
        ['renew', 'renew', 'stale', 'accepted'],
        ['renew', 'freeze', 'accepted', 'stale'] => 'renew',
        ['open', 'open', 'accepted', 'duplicate'],
        ['open', 'open', 'duplicate', 'accepted'] => 'open',
        ['renew', 'freeze', 'stale', 'accepted'] => 'freeze',
        ['freeze', 'resume', 'already-frozen', 'accepted'],
        ['freeze', 'resume', 'stale', 'accepted'] => 'resume',
        default => throw new RuntimeException("Unexpected outcomes for $left/$right: ".json_encode($results)),
    };
    $origin = new DateTimeImmutable($day, new DateTimeZone('UTC'));
    $date = fn (int $n) => $origin->modify("$n days")->format('Y-m-d');
    $expected = match ($winner) {
        'settle' => [[[44000, 2, $date(42), null]], [[$date(-48), $date(42), 45000]],
            [['settle', 1000, 44000, $date(42)]], [], 1000],
        'open' => [[[18000, 1, $date(30), null]], [[$day, $date(30), 18000]], [], [], 0],
        'renew' => [[[0, 3, $date(35), null]], [[$date(-25), $date(5), 18000], [$date(5), $date(35), 18000]],
            [['settle', 18000, 0, $date(5)], ['renew', 18000, 0, $date(35)]], [], 36000],
        'freeze' => [[[0, 3, $date(12), $date(7)]], [[$date(-25), $date(12), 18000]],
            [['settle', 18000, 0, $date(5)]], [[$day, $date(7), null]], 18000],
        'resume' => [[[0, 4, $date(6), null]], [[$date(-26), $date(6), 18000]],
            [['settle', 18000, 0, $date(4)]], [[$date(-2), $date(5), $day]], 18000],
    };
    $actual = observe($db, $member);
    if ($actual !== $expected) {
        throw new RuntimeException("Failed $left/$right. Expected ".json_encode($expected).' got '.json_encode($actual));
    }
    // Also catch stray writes outside the target subscription.
    $totals = $db->query('SELECT (SELECT COUNT(*) FROM subscriptions), (SELECT COUNT(*) FROM cycles),
        (SELECT COUNT(*) FROM payments), (SELECT SUM(amount) FROM payments),
        (SELECT SUM(balance) FROM subscriptions)')->fetch(PDO::FETCH_NUM);
    $expectedTotals = match ($winner) {
        'settle' => [41, 42, 38, 788500, 133500],
        'open' => [42, 43, 37, 787500, 152500],
        'renew' => [41, 43, 38, 805500, 134500],
        'freeze', 'resume' => [41, 42, 37, 787500, 134500],
    };
    if ($totals !== $expectedTotals) {
        throw new RuntimeException("Unexpected global totals for $left/$right. ".json_encode($totals));
    }
    [$accounts, $cycles, $receipts, , $sum] = $actual;
    [$balance, $version, $end] = $accounts[0];
    echo "PASS | 2 PHP workers | $left=$results[0] $right=$results[1] | balance=$balance version=$version ".
        'receipts='.count($receipts)." paid=$sum cycles=".count($cycles)." end=$end\n";
}

$child = ($argv[1] ?? '') === 'worker';
$token = $child ? getenv('MADAR_RACE') : bin2hex(random_bytes(16));
if (! preg_match('/^[a-f0-9]{32}$/D', $token)) {
    throw new RuntimeException('Missing disposable race workspace.');
}
$directory = realpath(sys_get_temp_dir()).DIRECTORY_SEPARATOR.'madar-'.$token;
$prefix = $directory.DIRECTORY_SEPARATOR.'madar-';
if ($child) {
    worker($prefix.(int) $argv[2].'.sqlite', (int) $argv[2], (int) $argv[3], $argv[4]);
    exit;
}
if (! mkdir($directory, 0700)) {
    throw new RuntimeException('Cannot create race workspace.');
}
try {
    $seed = $prefix.'seed.sqlite';
    fclose(fopen($seed, 'xb'));
    (new Process([PHP_BINARY, 'scripts/fixture.php', $seed]))->mustRun();
    foreach (array_keys(PAIRS) as $case) {
        $file = $prefix.$case.'.sqlite';
        if (! copy($seed, $file)) {
            throw new RuntimeException('Could not copy the test fixture.');
        }
        $db = new PDO('sqlite:'.$file);
        $db->exec('PRAGMA query_only=ON');
        // Anchor both clocks to the same local day, even if the run crosses midnight.
        $day = $db->query("SELECT date(starts_on, '+48 days') FROM cycles WHERE subscription_id=1")->fetchColumn();
        verify($db, $case, $day, race($file, $token, $case, $day));
        unset($db);
    }
} finally {
    unset($db);
    foreach (glob($directory.'/*') as $path) {
        unlink($path);
    }
    rmdir($directory);
}
