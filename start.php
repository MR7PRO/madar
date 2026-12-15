<?php

// Standalone entry point. Even the diagnostics must run without vendor/autoload.php.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
chdir(__DIR__);

function madarStop(string $message, int $code = 1): void
{
    fwrite(STDERR, "\nSTOP | $message\n");
    exit($code);
}

function madarRun(string $command): void
{
    echo "\n> $command\n";
    passthru($command, $code);
    if ($code !== 0) {
        madarStop("The command above exited with $code. Later steps were not run. See docs/installation.md.", $code);
    }
}

function madarProbe(string $path): void
{
    if (! is_dir($path) && ! @mkdir($path, 0775, true) && ! is_dir($path)) {
        madarStop("Cannot create $path. Extract the source into a new writable user directory.", 13);
    }
    $probe = $path.'/.madar-'.bin2hex(random_bytes(8)).'.zip';
    $handle = @fopen($probe, 'xb');
    if ($handle === false) {
        madarStop("Cannot create a temporary ZIP in $path. Choose a new writable user directory. Keep the old project intact.", 13);
    }
    $ok = fwrite($handle, 'probe') === 5;
    fclose($handle);
    if (! @unlink($probe) || ! $ok) {
        madarStop("Write or cleanup failed in $path. Check available space and folder access.", 13);
    }
}

$mode = $argv[1] ?? '--serve';
if (count($argv) > 2 || ! in_array($mode, ['--serve', '--check', '--prepare', '--test', '--setup'], true)) {
    madarStop('Use php start.php [--check | --prepare | --test].');
}
echo 'Madar | '.PHP_OS_FAMILY.' | PHP '.PHP_VERSION."\n".PHP_BINARY."\nini: ".(php_ini_loaded_file() ?: 'none')."\n";
if (version_compare(PHP_VERSION, '8.2.0', '<')) {
    madarStop('PHP 8.2 or later is required. Verify the CLI PATH.');
}
$required = ['ctype', 'dom', 'fileinfo', 'filter', 'hash', 'mbstring', 'openssl', 'pcre', 'PDO', 'pdo_sqlite', 'session', 'tokenizer', 'xml', 'curl'];
if ($mode === '--test') {
    $required = array_merge($required, ['xmlwriter', 'libxml']);
}
$missing = array_filter($required, static fn ($name) => ! extension_loaded($name));
if ($missing) {
    madarStop('Missing PHP extensions: '.implode(', ', $missing).'. Check the CLI ini file above.', 12);
}
if (! function_exists('passthru') || ! function_exists('proc_open')) {
    madarStop('Local CLI process support is required.');
}
if (! extension_loaded('zip')) {
    echo "Note: Composer needs an archive extractor such as unzip or 7-Zip if ext-zip is absent.\n";
}
if (getenv('APP_CONFIG_CACHE') || file_exists('bootstrap/cache/config.php')) {
    madarStop('Cached configuration found. Review the target database and run php artisan config:clear before setup.');
}
foreach (['.', 'vendor/composer', 'bootstrap/cache', 'storage/logs', 'storage/framework/views', 'storage/framework/sessions', 'storage/framework/cache/data', 'database'] as $path) {
    madarProbe($path);
}
echo "PASS | PHP requirements and temporary file writes\n";
$php = escapeshellarg(PHP_BINARY);
if ($mode === '--setup') {
    if (! is_file('vendor/autoload.php')) {
        madarStop('No Composer autoloader. Run php start.php --prepare first.', 14);
    }
    if (! file_exists('.env') && ! copy('.env.example', '.env')) {
        madarStop('Could not initialize .env.');
    }
    if (! file_exists('database/database.sqlite') && ! touch('database/database.sqlite')) {
        madarStop('Could not create database/database.sqlite.');
    }
    madarRun("$php artisan madar:setup");
    exit(0);
}

if (! function_exists('exec')) {
    madarStop('Enable exec for CLI diagnostics.');
}
exec('composer --version --no-ansi 2>&1', $lines, $status);
if ($status !== 0) {
    madarStop('Composer unavailable. Install Composer 2 and open a new terminal with composer on PATH.', 15);
}
$versions = implode(PHP_EOL, $lines);
echo $versions.PHP_EOL;
if (! preg_match('/PHP version (\d+\.\d+)/i', $versions, $match)) {
    madarStop('Cannot identify Composer PHP. Check composer --version or use a recent Composer 2.', 16);
}
if ($match[1] !== PHP_MAJOR_VERSION.'.'.PHP_MINOR_VERSION) {
    madarStop('Composer and CLI use different PHP versions. Align PATH and the Composer launcher.', 16);
}
if ($mode === '--check') {
    exit(0);
}
$test = $mode === '--test';
if ($test || ! is_file('vendor/autoload.php') || ! is_file('vendor/laravel/framework/src/Illuminate/Foundation/Application.php')) {
    $flags = $test ? '' : ' --no-dev';
    madarRun('composer install --prefer-dist --no-interaction --no-progress'.$flags);
}
if (! is_file('vendor/autoload.php')) {
    madarStop('Incomplete install. See docs/installation.md.', 14);
}
madarRun('composer check-platform-reqs'.($test ? '' : ' --no-dev'));
if ($test) {
    madarRun("$php vendor/bin/phpunit");
    madarRun("$php scripts/race.php");
    exit(0);
}
madarRun('composer setup');
if ($mode === '--serve') {
    echo "Demo account: admin@madar.test / Madar!684\n";
    madarRun("$php artisan serve --host=127.0.0.1 --no-reload");
} else {
    echo "READY | php artisan serve\n";
}
